<?php

namespace Kinintel\Services\Taxonomy;

use Kinikit\Core\Validation\Validator;
use Kinikit\Persistence\ORM\Exception\ObjectNotFoundException;
use Kinintel\Objects\Taxonomy\ValidatableTaxonomy;
use Kinintel\Services\Taxonomy\Exceptions\InvalidDataFormatForTaxonomyValidationException;
use Kinintel\Services\Taxonomy\Exceptions\InvalidTaxonomySchemaException;
use Kinintel\Services\Taxonomy\Exceptions\EmptyTaxonomySchemaException;
use Kinintel\Services\Taxonomy\Exceptions\TaxonomyAlreadyExistsException;
use Kinintel\Services\Taxonomy\Exceptions\TaxonomySchemaCollisionException;

class ValidatableTaxonomyService {

    /**
     * Kinikit-Core validator
     *
     * @var Validator
     */
    private Validator $validator;

    public function __construct(Validator $validator) {
        $this->validator = $validator;
    }

    /**
     * Function to get a validatable taxonomy by key.
     *
     * @param string $taxonomyKey
     *
     * @return ValidatableTaxonomy
     * @throws ObjectNotFoundException
     */
    public function getValidatableTaxonomy(string $taxonomyKey): ValidatableTaxonomy {
        return ValidatableTaxonomy::fetch($taxonomyKey);
    }

    /**
     * Function to get multiple validatable taxonomies by array of keys.
     *
     * @param array $taxonomyKeys
     *
     * @return array
     * @throws ObjectNotFoundException
     */
    public function getMultipleValidatableTaxonomies(array $taxonomyKeys): array {
        return ValidatableTaxonomy::multiFetch($taxonomyKeys);
    }

    /**
     * Function to get multiple validatable taxonomy schemas by array of key,
     * and then return their schemas combined as a single array.
     *
     * Throws an exception if a schema item field is defined multiple times with different configurations.
     *
     * @param array $taxonomyKeys
     *
     * @return array
     * @throws ObjectNotFoundException|TaxonomySchemaCollisionException
     */
    public function getCombinedValidatableTaxonomySchema(array $taxonomyKeys): array {
        $validatableTaxonomies = $this->getMultipleValidatableTaxonomies($taxonomyKeys);
        $combinedSchema = [];

        foreach ($validatableTaxonomies as $validatableTaxonomy) {
            foreach ($validatableTaxonomy->getTaxonomySchema() as $schemaItem) {

                $nameField = $schemaItem['name'];

                // Add a new schema item definition the first time its seen
                if (!array_key_exists($nameField, $combinedSchema)) {
                    $combinedSchema[$nameField] = $schemaItem;
                    continue;
                }

                // Merge additional validators for an existing schema item field.
                // Throw exception for attempting to overwrite an existing validator configuration.
                foreach ($schemaItem as $validator => $config) {

                    if (
                        array_key_exists($validator, $combinedSchema[$nameField]) &&
                        $combinedSchema[$nameField][$validator] !== $config
                    ) {
                        throw new TaxonomySchemaCollisionException($nameField, $validator);
                    }

                    $combinedSchema[$nameField][$validator] = $config;
                }
            }
        }

        return array_values($combinedSchema);
    }

    /**
     * Function to get all validatable taxonomies for a given group ID.
     *
     * @param int $taxonomyGroupId
     *
     * @return array
     * @throws ObjectNotFoundException
     */
    public function getValidatableTaxonomiesForGroupId(int $taxonomyGroupId): array {
        return ValidatableTaxonomy::filter(
            "WHERE taxonomyGroupId = ?",
            [$taxonomyGroupId]
        );
    }

    /**
     * Function to get all validatable taxonomies (For test purposes only).
     *
     * @return array
     * @throws ObjectNotFoundException
     */
    public function getAllValidatableTaxonomies(): array {
        return ValidatableTaxonomy::filter();
    }

    /**
     * Function to create a new taxonomy schema object.
     *
     * Provide the taxonomy schema as an array following the
     * format expected of the Kinikit-Core validator.
     *
     * @param string    $taxonomyKey
     * @param array     $taxonomySchema
     * @param ?int      $taxonomyGroupId
     *
     * @return string
     * @throws TaxonomyAlreadyExistsException|EmptyTaxonomySchemaException|InvalidTaxonomySchemaException
     */
    public function createValidatableTaxonomy(
        string $taxonomyKey,
        array $taxonomySchema,
        ?int $taxonomyGroupId = null
    ): string {

        // verify taxonomy key is not already in use
        $taxonomyKeyCheck = $this->verifyTaxonomyKeyIsUnique($taxonomyKey);

        if ($taxonomyKeyCheck) {
            throw new TaxonomyAlreadyExistsException($taxonomyKey);
        }

        // verify the taxonomy schema isn't empty
        if (empty($taxonomySchema)) {
            throw new EmptyTaxonomySchemaException();
        }

        // validate the taxonomy schema
        $this->verifyTaxonomySchema($taxonomySchema);

        $validateableSchema = new ValidatableTaxonomy(
            taxonomyKey: $taxonomyKey,
            taxonomySchema: $taxonomySchema,
            taxonomyGroupId: $taxonomyGroupId,
        );

        $validateableSchema->save();

        return $validateableSchema->getTaxonomyKey();
    }

    /**
     * Function to verify that a taxonomy key isn't already in use.
     *
     * @param string $taxonomyKey
     *
     * @return bool
     */
    private function verifyTaxonomyKeyIsUnique(string $taxonomyKey): bool {

        try {
            $this->getValidatableTaxonomy($taxonomyKey);
            return true;
        } catch (ObjectNotFoundException) {
            return false;
        }
    }

    /**
     * Function to verify that a taxonomy schema contains correctly formatted validators.
     *
     * @param array     $taxonomySchema
     * @param array     $itemTypeRefs
     * @param string    $parentPath
     *
     * @return void
     * @throws InvalidTaxonomySchemaException
     */
    private function verifyTaxonomySchema(
        array $taxonomySchema,
        array &$itemTypeRefs = [],
        string $parentPath = ""
    ): void {

        // A schema must be a sequential list of field definitions
        if (!$this->isListArray($taxonomySchema)) {
            throw new InvalidTaxonomySchemaException(
                reason: "Expected a list of field items."
            );
        }

        $fieldNames = [];

        foreach ($taxonomySchema as $index => $schemaItem) {

            // set the exception path to the current index until we define the field name
            $itemPath = $parentPath !== ""
                ? $parentPath . ".[" . $index . "]"
                : "[" . $index . "]";

            // Each schema item must be an array
            if (!is_array($schemaItem)) {
                throw new InvalidTaxonomySchemaException(
                    reason: "Expected a field definition array.",
                    field: $itemPath,
                );
            }

            // Each schema item must have a name
            if (!array_key_exists("name", $schemaItem)) {
                throw new InvalidTaxonomySchemaException(
                    reason: "Missing field name.",
                    field: $itemPath,
                );
            }

            if (!is_string($schemaItem["name"]) || trim($schemaItem["name"]) === "") {
                throw new InvalidTaxonomySchemaException(
                    reason: "Field name must be a non-empty string.",
                    field: $itemPath,
                );
            }

            $fieldName = trim($schemaItem["name"]);

            $fieldPath = $parentPath !== ""
                ? $parentPath . "." . $fieldName
                : $fieldName;

            // prevent duplicate field names at the same level
            if (array_key_exists($fieldName, $fieldNames)) {
                throw new InvalidTaxonomySchemaException(
                    reason: "Duplicate field name.",
                    field: $fieldPath,
                );
            }

            $fieldNames[$fieldName] = true;

            // The "multiple" validator key must be a boolean
            if (array_key_exists("multiple", $schemaItem) && !is_bool($schemaItem["multiple"])) {
                throw new InvalidTaxonomySchemaException(
                    reason: "'multiple' must be boolean.",
                    field: $fieldPath,
                );
            }

            foreach ($schemaItem as $validatorKey => $validatorConfig) {

                // all validator keys must be strings
                if (!is_string($validatorKey)) {
                    throw new InvalidTaxonomySchemaException(
                        reason: "Validator keys must be strings.",
                        field: $fieldPath,
                    );
                }

                // These keys describe the field itself and are not validators
                if (in_array($validatorKey, ["name", "multiple"], true)) {
                    continue;
                }

                // 'itemType' contains nested fields that need to be validated recursively
                if ($validatorKey === "itemType") {

                    // handle cases where we are referencing another item (#<itemType>)
                    if (is_string($validatorConfig)) {

                        if (strlen($validatorConfig) < 2 || $validatorConfig[0] !== "#") {
                            throw new InvalidTaxonomySchemaException(
                                reason:"Reference must use '#name' format.",
                                field: $fieldPath,
                                validator: "itemType"
                            );
                        }

                        $referenceName = substr($validatorConfig, 1);

                        // Reference must be non-empty and exist
                        if (trim($referenceName) === "") {
                            throw new InvalidTaxonomySchemaException(
                                reason:"Reference name is empty.",
                                field: $fieldPath,
                                validator: "itemType"
                            );
                        }

                        if (!array_key_exists($referenceName, $itemTypeRefs)) {
                            throw new InvalidTaxonomySchemaException(
                                reason:"Undefined itemType reference '#" . $referenceName . "'.",
                                field: $fieldPath,
                                validator: "itemType"
                            );
                        }

                        continue;
                    }

                    // Otherwise, itemType must be an array containing fields
                    if (
                        !is_array($validatorConfig) ||
                        !array_key_exists("fields", $validatorConfig) ||
                        !is_array($validatorConfig["fields"]) ||
                        !$this->isListArray($validatorConfig["fields"])
                    ) {
                        throw new InvalidTaxonomySchemaException(
                            reason: "Expected itemType 'fields' to be a list.",
                            field: $fieldPath,
                            validator: "itemType"
                        );
                    }

                    // Only ref and fields are supported itemType properties
                    foreach (array_keys($validatorConfig) as $itemTypeKey) {
                        if (!in_array($itemTypeKey, ["ref", "fields"], true)) {
                            throw new InvalidTaxonomySchemaException(
                                reason: "Unsupported itemType property '" . $itemTypeKey . "'.",
                                field: $fieldPath,
                                validator: "itemType"
                            );
                        }
                    }

                    // Register a reference if one has been provided
                    if (array_key_exists("ref", $validatorConfig)) {

                        // reject invalid or duplicate references
                        if (
                            !is_string($validatorConfig["ref"]) ||
                            trim($validatorConfig["ref"]) === ""
                        ) {
                            throw new InvalidTaxonomySchemaException(
                                reason: "Reference name must be a non-empty string.",
                                field: $fieldPath,
                                validator: "itemType"
                            );
                        }

                        $referenceName = trim($validatorConfig["ref"]);

                        if (array_key_exists($referenceName, $itemTypeRefs)) {
                            throw new InvalidTaxonomySchemaException(
                                reason: "Duplicate itemType reference '" . $referenceName . "'.",
                                field: $fieldPath,
                                validator: "itemType"
                            );
                        }

                        // register before validating nested fields
                        $itemTypeRefs[$referenceName] = $validatorConfig;
                    }

                    // Recursively validate nested fields
                    $this->verifyTaxonomySchema(
                        $validatorConfig["fields"],
                        $itemTypeRefs,
                        $fieldPath
                    );

                    continue;
                }

                // nameValidation is an alias for the name validator
                $registeredValidatorKey = $validatorKey === "nameValidation"
                    ? "name"
                    : $validatorKey;

                // Ensure the validator exists
                if (!$this->validator->getValidator($registeredValidatorKey)) {
                    throw new InvalidTaxonomySchemaException(
                        reason: "Unknown field validator key.",
                        field: $fieldPath,
                        validator: $validatorKey
                    );
                }

                // Ensure its data is valid
                if (!$this->isValidValidatorData($registeredValidatorKey, $validatorConfig)) {
                    throw new InvalidTaxonomySchemaException(
                        reason: "Invalid validator configuration.",
                        field: $fieldPath,
                        validator: $validatorKey
                    );
                }
            }
        }
    }

    /**
     * Function to check the data supplied to the keys of the schema are what is expected.
     *
     * @param string    $validatorKey
     * @param array     $validatorData
     *
     * @return bool
     */
    private function isValidValidatorData(string $validatorKey, mixed $validatorData): bool {

        // Validator treats boolean false as disabled
        // And boolean true as enabled with no arguments.
        if (is_bool($validatorData)) {
            return true;
        }

        switch ($validatorKey) {

            // These validators do not require configuration arguments.
            case "required":
            case "numeric":
            case "alphanumeric":
            case "name":
            case "email":
                return is_string($validatorData) &&
                    in_array(strtolower(trim($validatorData)), ["true", "false"], true);

            case "requiredEither":
                if (is_string($validatorData)) {
                    return trim($validatorData) !== "";
                }

                if (
                    !is_array($validatorData) ||
                    !$this->isListArray($validatorData) ||
                    empty($validatorData)
                ) {
                    return false;
                }

                foreach ($validatorData as $fieldName) {
                    if (
                        !is_string($fieldName) ||
                        trim($fieldName) === ""
                    ) {
                        return false;
                    }
                }

                return true;

            case "regexp":

                return is_string($validatorData) &&
                    trim($validatorData) !== "" &&
                    @preg_match(
                        "~" . str_replace("~", "\\~", $validatorData) . "~",
                        ""
                    ) !== false;

            case "equals":
            case "date":

                return is_string($validatorData) &&
                    trim($validatorData) !== "";

            case "minLength":
            case "maxLength":
            case "min":
            case "max":

                return is_int($validatorData) ||
                    is_float($validatorData) ||
                    (
                        is_string($validatorData) &&
                        is_numeric($validatorData)
                    );

            case "range":

                return is_array($validatorData) &&
                    $this->isListArray($validatorData) &&
                    count($validatorData) === 2 &&
                    (
                        is_int($validatorData[0]) ||
                        is_float($validatorData[0]) ||
                        is_numeric($validatorData[0])
                    ) &&
                    (
                        is_int($validatorData[1]) ||
                        is_float($validatorData[1]) ||
                        is_numeric($validatorData[1])
                    ) &&
                    $validatorData[0] <= $validatorData[1];

            case "values":

                if (
                    !is_array($validatorData) ||
                    empty($validatorData)
                ) {
                    return false;
                }

                foreach ($validatorData as $allowedValue) {

                    // Allow simple scalar values
                    if (is_scalar($allowedValue) || $allowedValue === null) {
                        continue;
                    }

                    // Allow structured values containing label and value
                    if (
                        !is_array($allowedValue) ||
                        !array_key_exists("label", $allowedValue) ||
                        !array_key_exists("value", $allowedValue) ||
                        !is_scalar($allowedValue["label"]) ||
                        !is_scalar($allowedValue["value"])
                    ) {
                        return false;
                    }
                }

                return true;

            default:

                return false;

        }
    }

    /**
     * Function to check whether an array is a zero-based sequential list.
     *
     * @param array $value
     *
     * @return bool
     */
    private function isListArray(array $value): bool {
        return $value === [] ||
            array_keys($value) === range(0, count($value) - 1);
    }

    /**
     * Function to validate an array against a combined validatable taxonomy.
     * Use the taxonomy keys to request a combined validatable taxonomy schema to validate the array against.
     * Returns an array of validation errors, or empty array if no errors are found.
     *
     * @param array $dataArray
     * @param array $taxonomyKeys
     *
     * @return array
     * @throws ObjectNotFoundException|InvalidDataFormatForTaxonomyValidationException|TaxonomySchemaCollisionException
     */
    public function validateArrayAgainstValidatableTaxonomies(array $dataArray, array $taxonomyKeys): array {

        // use the schema combined of all the taxonomy referenced
        $combinedSchema = $this->getCombinedValidatableTaxonomySchema($taxonomyKeys);

        // we only expect a key value array with fields and data to validate
        if ($this->isListArray($dataArray)) {
            throw new InvalidDataFormatForTaxonomyValidationException();
        }

        return $this->validator->validateArray($dataArray, $combinedSchema);
    }

    /**
     * Function to remove a validatable taxonomy by key
     *
     * @param string $taxonomyKey
     *
     * @return void
     * @throws ObjectNotFoundException
     */
    public function removeValidatableTaxonomy(string $taxonomyKey): void {
        $schema = $this->getValidatableTaxonomy($taxonomyKey);
        $schema->remove();
    }

}