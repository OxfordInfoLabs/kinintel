<?php

namespace Kinintel\Objects\Datasource;

use Exception;
use Kinikit\Core\DependencyInjection\Container;
use Kinikit\Core\Validation\Validator;
use Kinintel\Services\Taxonomy\ValidatableSchemaService;
use Kinintel\ValueObjects\Dataset\Field;
use Kinintel\ValueObjects\Datasource\Update\DatasourceUpdateField;
use Kinintel\ValueObjects\Datasource\Update\DatasourceUpdateResultItemValidationErrors;

/**
 * External validator for validating datasource items
 */
class DatasourceDataValidator {


    /**
     * @var Field
     */
    private $idField = null;

    /**
     * @var DatasourceUpdateField[]
     */
    private $validationFields = [];

    /**
     * @var ValidatableSchemaService
     */
    private ValidatableSchemaService $validateableSchemaService;

    private Validator $validator;

    /**
     * Construct with an array of validation fields
     *
     * @param array $fields
     */
    public function __construct(
        ?array $fields = [],
        ?ValidatableSchemaService $validateableSchemaService = null,
        ?Validator $validator = null
    ) {
        $this->validateableSchemaService = $validateableSchemaService ?? new ValidatableSchemaService();

        foreach ($fields ?? [] as $field) {
            if (($field instanceof DatasourceUpdateField) && sizeof($field->returnValidators()))
                $this->validationFields[] = $field;

            // Stash id field if we have one
            if ($field->getType() === Field::TYPE_ID)
                $this->idField = $field;
        }

        $this->validator = $validator ?? Container::instance()->get(Validator::class);
    }


    /**
     * Validate an array of data items for update using the identified validation fields.
     * for efficiency reasons we doctor the passed array directly to remove
     * items which fail validation and return an array of validation errors.
     *
     * @param mixed[] $data
     * @param $updateMode
     * @return DatasourceUpdateResultItemValidationErrors[]
     */
    public function validateUpdateData(&$data, $updateMode, $pruneInvalidItems = false) {

        $validationErrors = [];

        if (sizeof($this->validationFields)) {

            // Run through the items
            for ($i = sizeof($data) - 1; $i >= 0; $i--) {
                $dataItem = $data[$i];
                $errors = [];
                foreach ($this->validationFields as $validationField) {
                    $fieldName = $validationField->getName();

                    // special case handling for extra_data field
                    if ($fieldName === 'extra_data') {
                        $extraData = $dataItem[$fieldName] ?? null;

                        // initial validation (make sure it is a valid JSON string)
                        $validation = $validationField->validateValue($extraData);

                        // move on if initial validation fails
                        if ($validation !== true) {
                            $errors[$fieldName] = $validation;
                            continue;
                        }

                        $decodedExtraData = json_decode($extraData, true);

                        $extraDataErrors = $this->validateTaxonomyData($decodedExtraData);

                        if ($extraDataErrors) {
                            $errors[$fieldName] = $extraDataErrors;
                        }

                        continue;
                    }

                    $validation = $validationField->validateValue($dataItem[$fieldName] ?? null);
                    if ($validation !== true) {
                        $errors[$fieldName] = $validation;
                    }

                }

                if ($this->idField){
                    $idFieldName = $this->idField->getName();
                    $idFieldHasValue = isset($dataItem[$idFieldName]);
                    if (($updateMode == UpdatableDatasource::UPDATE_MODE_ADD) && $idFieldHasValue )
                        $errors[$idFieldName] = "Value should not be supplied for $idFieldName when adding new items";
                    if (($updateMode !== UpdatableDatasource::UPDATE_MODE_ADD) && !$idFieldHasValue)
                        $errors[$idFieldName] = "Value required for $idFieldName for $updateMode of items";
                }

                // If validation errors,
                if (sizeof($errors)) {
                    if ($pruneInvalidItems)
                        array_splice($data, $i, 1);
                    $validationErrors[] = new DatasourceUpdateResultItemValidationErrors($i, $errors);
                }
            }
        }

        return array_reverse($validationErrors);
    }

    private function validateTaxonomyData($extraData): array {

        $errors = [];

        if (!isset($extraData["taxonomy_keys"])) {
            return $errors;
        }

        $taxonomyKeys = $extraData["taxonomy_keys"];

        if (!is_array($taxonomyKeys)) {
            return [
                "taxonomy_keys" => "Taxonomy keys must be an array"
            ];
        }

        try {
            $combinedValidatableSchema = $this->validateableSchemaService
                ->getCombinedTaxonomySchema($taxonomyKeys);
        } catch (Exception) {
            return [
                "taxonomy_keys" => "Taxonomy keys contain invalid keys"
            ];
        }

        // remove the taxonomy keys from the extra data
        unset($extraData["taxonomy_keys"]);

        // validate the rest of the extra data using the combined validated schema
        $errorCheck = $this->validator->validateArray($extraData, $combinedValidatableSchema);

        if ($errorCheck) {
            $errors[] = $errorCheck;
        }

        return $errors;
    }

}