<?php

namespace Kinintel\Services\Taxonomy;

use Exception;
use Kinikit\Core\DependencyInjection\Container;
use Kinikit\Core\Validation\Validator;
use Kinikit\Persistence\ORM\Exception\ObjectNotFoundException;
use Kinintel\Objects\Taxonomy\ValidatableTaxonomy;

class ValidatableTaxonomyService {

    private Validator $validator;

    public function __construct(Validator $validator) {
        $this->validator = $validator ?? Container::instance()->get(Validator::class);
    }

    public function getValidatableTaxonomy(string $taxonomyKey): ValidatableTaxonomy {
        return ValidatableTaxonomy::fetch($taxonomyKey);
    }

    public function getMultipleValidatableTaxonomies(array $taxonomyKeys): array {
        return ValidatableTaxonomy::multiFetch($taxonomyKeys);
    }

    public function getCombinedValidatableTaxonomySchema(array $taxonomyKeys): array {
        $taxonomySchemas = $this->getMultipleValidatableTaxonomies($taxonomyKeys);

        return array_reduce($taxonomySchemas, function ($carry, $item) {
            return array_merge($carry, $item->getTaxonomySchema());
        }, []);
    }

    public function getValidatableTaxonomiesForGroupId(int $taxonomyGroupId): array {
        return ValidatableTaxonomy::filter(
            "WHERE taxonomyGroupId = ?",
            [$taxonomyGroupId]
        );
    }

    public function getAllValidatableTaxonomies(): array {
        return ValidatableTaxonomy::filter();
    }

    /**
     * Function to create a new taxonomy schema object
     *
     * Provide the taxonomy schema as an array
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
    private function verifyTaxonomySchema(array $taxonomySchema): bool {

        foreach ($taxonomySchema as $schemaItem) {

            if(
                !is_array($schemaItem) ||
                !array_key_exists("name", $schemaItem) ||
                !is_string($schemaItem["name"]) ||
                trim($schemaItem["name"]) === ""
            ) {
                return false;
            }

            foreach ($schemaItem as $validatorKey => $validatorData) {

                // special case validation keys we ignore
                if (in_array($validatorKey, ["name", "multiple"], true)) {
                    continue;
                }

                // special case itemType contains nested fields that need to be validated recursively
                if ($validatorKey === "itemType") {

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

    public function removeValidatableTaxonomy(string $taxonomyKey): void {
        $schema = $this->getValidatableTaxonomy($taxonomyKey);
        $schema->remove();
    }

}