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
                        !isset($validatorData["fields"]) ||
                        !is_array($validatorData["fields"]) ||
                        !$this->verifyTaxonomySchema($validatorData["fields"])
                    ) {
                        return false;
                    }

                    continue;
                }

                if ($validatorKey === "nameValidation") {
                    $validatorKey = "name";
                }

                if (!$this->validator->getValidator($validatorKey)) {
                    return false;
                }
            }
        }

        return true;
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