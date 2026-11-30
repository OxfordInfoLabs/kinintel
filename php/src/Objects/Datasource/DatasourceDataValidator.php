<?php

namespace Kinintel\Objects\Datasource;

use Exception;
use Kinikit\Core\DependencyInjection\Container;
use Kinikit\Core\Validation\Validator;
use Kinintel\Services\Taxonomy\ValidatableTaxonomyService;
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
     * @var ValidatableTaxonomyService
     */
    private ValidatableTaxonomyService $validateableSchemaService;

    private Validator $validator;

    /**
     * Construct with an array of validation fields
     *
     * @param array|null $fields
     * @param ValidatableTaxonomyService|null $validateableSchemaService
     * @param Validator|null $validator
     */
    public function __construct(
        ?array                      $fields = [],
        ?ValidatableTaxonomyService $validateableSchemaService = null,
        ?Validator                  $validator = null
    ) {
        $this->validator = $validator ?? Container::instance()->get(Validator::class);
        $this->validateableSchemaService = $validateableSchemaService ?? new ValidatableTaxonomyService(
            $this->validator
        );

        foreach ($fields ?? [] as $field) {
            if (($field instanceof DatasourceUpdateField) && sizeof($field->returnValidators()))
                $this->validationFields[] = $field;

            // Stash id field if we have one
            if ($field->getType() === Field::TYPE_ID)
                $this->idField = $field;
        }

    }


    /**
     * Validate an array of data items for update using the identified validation fields.
     * for efficiency reasons we doctor the passed array directly to remove
     * items which fail validation and return an array of validation errors.
     *
     * @param array $data
     * @param $updateMode
     * @param bool $pruneInvalidItems
     *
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

                        // handle all formats for extra_data field
                        if (is_string($extraData)) {
                            $decodedExtraData = json_decode($extraData, true);
                        }
                        else if (is_array($extraData)) {
                            $decodedExtraData = $extraData;
                        }
                        else {
                            $errors[$fieldName] = [
                                "extra_data" => "Invalid format for extra_data field"
                            ];
                            continue;
                        }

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

    /**
     * Function to validate Extra data using a validatable taxonomy schema
     *
     * @param array $extraData
     *
     * @return array|string[]
     */
    private function validateTaxonomyData(array $extraData): array {

        $errors = [];

        if (!isset($extraData["taxonomy_keys"])) {
            return $errors;
        }

        $taxonomyKeys = $extraData["taxonomy_keys"];

        if (empty($taxonomyKeys)) {
            return [
                "taxonomy_keys" => "Taxonomy keys cannot be empty"
            ];
        }

        if (!is_array($taxonomyKeys)) {
            return [
                "taxonomy_keys" => "Taxonomy keys must be an array"
            ];
        }

        try {
            $combinedValidatableSchema = $this->validateableSchemaService
                ->getCombinedValidatableTaxonomySchema($taxonomyKeys);
        } catch (Exception) {
            return [
                "taxonomy_keys" => "Taxonomy keys contain invalid keys"
            ];
        }

        // remove the taxonomy keys from the extra data
        unset($extraData["taxonomy_keys"]);

        // validate the rest of the extra data using the combined validated schema
        $errorCheck = $this->validator->validateArray($extraData, $combinedValidatableSchema);

        // Flatten the error objects to their messages
        foreach ($errorCheck as $fieldName => $fieldErrors) {
            foreach ($fieldErrors as $rule => $fieldError) {
                $errors[$fieldName][$rule] = $fieldError->getErrorMessage();
            }
        }

        return $errors;
    }

}