<?php

namespace Kinintel\Services\Taxonomy;

use Exception;
use Kinikit\Core\Validation\Validator;
use Kinikit\Persistence\ORM\Exception\ObjectNotFoundException;
use Kinintel\Objects\Taxonomy\ValidatableTaxonomy;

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
     * Function to get a validatable taxonomy by key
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
     * Function to get multiple validatable taxonomies by key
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
     * Function to get multiple validatable taxonomy schemas by key,
     * and then return their schemas combined into a single array
     *
     * @param array $taxonomyKeys
     *
     * @return array
     * @throws ObjectNotFoundException
     */
    public function getCombinedValidatableTaxonomySchema(array $taxonomyKeys): array {
        $taxonomySchemas = $this->getMultipleValidatableTaxonomies($taxonomyKeys);

        return array_reduce($taxonomySchemas, function ($carry, $item) {
            return array_merge($carry, $item->getTaxonomySchema());
        }, []);
    }

    /**
     * Function to get validatable taxonomies for a given group ID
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
     * Function to get all validatable taxonomies (For test purposes only)
     *
     * @return array
     * @throws ObjectNotFoundException
     */
    public function getAllValidatableTaxonomies(): array {
        return ValidatableTaxonomy::filter();
    }

    /**
     * Function to create a new taxonomy schema object
     *
     * Provide the taxonomy schema as an array following the
     * format expected of the Kinikit-Core validator.
     *
     * @param string $taxonomyKey
     * @param int $taxonomyGroupId
     * @param array $taxonomySchema
     *
     * @return string
     * @throws Exception
     */
    public function createValidatableTaxonomy(string $taxonomyKey, int $taxonomyGroupId, array $taxonomySchema): string {

        // verify taxonomy key is not already in use
        $taxonomyKeyCheck = $this->verifyTaxonomyKeyIsUnique($taxonomyKey);

        if ($taxonomyKeyCheck) {
            throw new Exception("Taxonomy with key $taxonomyKey already exists");
        }

        // verify the taxonomy schema isn't empty
        if (empty($taxonomySchema)) {
            throw new Exception("Taxonomy schema cannot be empty");
        }

        // validate the taxonomy schema
        $taxonomySchemaCheck = $this->verifyTaxonomySchema($taxonomySchema);

        if (!$taxonomySchemaCheck) {
            throw new Exception("Taxonomy schema provided is invalid");
        }

        $validateableSchema = new ValidatableTaxonomy(
            taxonomyKey: $taxonomyKey,
            taxonomyGroupId: $taxonomyGroupId,
            taxonomySchema: $taxonomySchema
        );

        $validateableSchema->save();

        return $validateableSchema->getTaxonomyKey();
    }

    /**
     * Function to verify that a taxonomy key is unique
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
     * Function to verify that a taxonomy schema contains correctly formatted validators
     *
     * @param array $taxonomySchema
     * @param array $itemTypeRefs
     * @param array $activeItemTypes
     * 
     * @return bool
     */
    private function verifyTaxonomySchema(
        array $taxonomySchema,
        array &$itemTypeRefs = [],
        array &$activeItemTypes = []
    ): bool {

        // A schema must be a sequential list of field definitions
        if (!$this->isListArray($taxonomySchema)) {
            return false;
        }

        $fieldNames = [];

        foreach ($taxonomySchema as $schemaItem) {

            // Every field must have a valid name
            if(
                !is_array($schemaItem) ||
                !array_key_exists("name", $schemaItem) ||
                !is_string($schemaItem["name"]) ||
                trim($schemaItem["name"]) === ""
            ) {
                return false;
            }

            $fieldName = trim($schemaItem["name"]);

            // prevent duplicate field names at the same level
            if(isset($fieldNames[$fieldName])) {
                return false;
            }

            $fieldNames[$fieldName] = true;

            // special case for Multiple validator key
            if (
                array_key_exists("multiple", $schemaItem) &&
                !is_bool($schemaItem["multiple"])
            ) {
                return false;
            }

            foreach ($schemaItem as $validatorKey => $validatorData) {

                // all validator keys must be strings
                if (!is_string($validatorKey)) {
                    return false;
                }

                // Special case validation keys we ignore
                if (in_array($validatorKey, ["name", "multiple"], true)) {
                    continue;
                }

                // Case itemType contains nested fields that need to be validated recursively
                if ($validatorKey === "itemType") {

                    // handle cases where we are referencing another item (#<itemType>)
                    if (is_string($validatorData)) {

                        if (
                            strlen($validatorData) < 2 ||
                            $validatorData[0] !== "#"
                        ) {
                            return false;
                        }

                        $referenceName = substr($validatorData, 1);

                        // Reference must exist and not be circular
                        if (
                            trim($referenceName) === "" ||
                            !array_key_exists($referenceName, $itemTypeRefs) ||
                            isset($activeItemTypes[$referenceName])
                        ) {
                            return false;
                        }

                        continue;
                    }

                    // Otherwise, itemType must be an array containing fields

                    if (
                        !is_array($validatorData) ||
                        !array_key_exists("fields", $validatorData) ||
                        !is_array($validatorData["fields"]) ||
                        !$this->isListArray($validatorData["fields"])
                    ) {
                        return false;
                    }

                    // Only ref and fields are supported itemType properties
                    foreach (array_keys($validatorData) as $itemTypeKey) {
                        if (!in_array($itemTypeKey, ["ref", "fields"], true)) {
                            return false;
                        }
                    }

                    $referenceName = null;

                    // Register a reference if one has been provided
                    if (array_key_exists("ref", $validatorData)) {

                        // reject invalid or duplicate references
                        if (
                            !is_string($validatorData["ref"]) ||
                            trim($validatorData["ref"]) === "" ||
                            array_key_exists($validatorData["ref"], $itemTypeRefs)
                        ) {
                            return false;
                        }

                        $referenceName = $validatorData["ref"];

                        // register before validating nested fields
                        $itemTypeRefs[$referenceName] = $validatorData;
                        $activeItemTypes[$referenceName] = true;
                    }

                    // Recursively validate nested fields
                    $validNestedSchema = $this->verifyTaxonomySchema(
                        $validatorData["fields"],
                        $itemTypeRefs,
                        $activeItemTypes
                    );

                    // the reference is no longer actively being defined
                    if ($referenceName !== null) {
                        unset($activeItemTypes[$referenceName]);
                    }

                    if(!$validNestedSchema) {
                        return false;
                    }

                    continue;
                }

                // nameValidation is an alias for the name validator
                $registeredValidatorKey = $validatorKey === "nameValidation"
                    ? "name"
                    : $validatorKey;

                // Ensure the validator exists
                if (!$this->validator->getValidator($validatorKey)) {
                    return false;
                }

                // Ensure its data is valid
                if (
                    !$this->isValidValidatorData(
                        $registeredValidatorKey,
                        $validatorData
                    )
                ) {
                    return false;
                }
            }
        }

        return true;
    }

    /**
     * Function to check the data supplied to the keys of the schema are what is expected.
     *
     * @param string $validatorKey
     * @param array $validatorData
     *
     * @return bool
     */
    private function isValidValidatorData(string $validatorKey, mixed $validatorData): bool {

        // The core validator treats boolean false as disabled and boolean true
        // as enabled with no arguments.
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
                return false;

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
                    @preg_match($validatorData, "") !== false;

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
                    !$this->isListArray($validatorData) ||
                    empty($validatorData)
                ) {
                    return false;
                }

                foreach ($validatorData as $allowedValue) {

                    if (
                        !is_scalar($allowedValue) &&
                        $allowedValue !== null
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
     * Function to remove a validatable taxonomy by key
     *
     * @param string $taxonomyKey
     * @return void
     *
     * @throws ObjectNotFoundException
     */
    public function removeValidatableTaxonomy(string $taxonomyKey): void {
        $schema = $this->getValidatableTaxonomy($taxonomyKey);
        $schema->remove();
    }

}