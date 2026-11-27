<?php

namespace Kinintel\Services\Taxonomy;

use Kinintel\Objects\Taxonomy\ValidatableTaxonomy;

class ValidatableTaxonomyService {

    public function __construct() {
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
     */
    public function createValidatableTaxonomy(string $taxonomyKey, int $taxonomyGroupId, array $taxonomySchema): string {

        $validateableSchema = new ValidatableTaxonomy(
            taxonomyKey: $taxonomyKey,
            taxonomyGroupId: $taxonomyGroupId,
            taxonomySchema: $taxonomySchema
        );

        $validateableSchema->save();

        return $validateableSchema->getTaxonomyKey();
    }

    public function removeValidatableTaxonomy(string $taxonomyKey): void {
        $schema = $this->getValidatableTaxonomy($taxonomyKey);
        $schema->remove();
    }

}