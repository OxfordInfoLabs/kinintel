<?php

namespace Kinintel\Services\Taxonomy;

use Kinintel\Objects\Taxonomy\ValidatableSchema;

class ValidatableSchemaService {

    public function __construct() {
    }

    public function getTaxonomy(string $taxonomyKey): ValidatableSchema {
        return ValidatableSchema::fetch($taxonomyKey);
    }

    public function getMultipleTaxonomySchemas(array $taxonomyKeys): array {
        return ValidatableSchema::multiFetch($taxonomyKeys);
    }

    public function getCombinedTaxonomySchema(array $taxonomyKeys): array {
        $taxonomySchemas = $this->getMultipleTaxonomySchemas($taxonomyKeys);

        return array_reduce($taxonomySchemas, function ($carry, $item) {
            return array_merge($carry, $item->getTaxonomySchema());
        }, []);
    }

    public function getTaxonomySchemasForGroupId(int $taxonomyGroupId): array {
        return ValidatableSchema::filter(
            "WHERE taxonomyGroupId = ?",
            [$taxonomyGroupId]
        );
    }

    public function getAllTaxonomySchemas(): array {
        return ValidatableSchema::filter();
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
     */
    public function createTaxonomySchema(string $taxonomyKey, int $taxonomyGroupId, array $taxonomySchema): string {

        $validateableSchema = new ValidatableSchema(
            taxonomyKey: $taxonomyKey,
            taxonomyGroupId: $taxonomyGroupId,
            taxonomySchema: $taxonomySchema
        );

        $validateableSchema->save();

        return $validateableSchema->getTaxonomyKey();
    }

    public function removeTaxonomySchema(string $taxonomyKey): void {
        $schema = $this->getTaxonomy($taxonomyKey);
        $schema->remove();
    }

}