<?php

namespace Kinintel\Services\Taxonomy;

use Kinintel\Objects\Taxonomy\ValidateableSchema;

class ValidateableSchemaService {

    public function __construct() {
    }

    public function getTaxonomy(string $taxonomyKey): ValidateableSchema {
        return ValidateableSchema::fetch($taxonomyKey);
    }

    public function getTaxonomySchemasForGroupId(int $taxonomyGroupId): array {
        return ValidateableSchema::filter(
            "WHERE taxonomyGroupId = ?",
            [$taxonomyGroupId]
        );
    }

    public function getAllTaxonomySchemas(): array {
        return ValidateableSchema::filter();
    }

    public function createTaxonomySchema(string $taxonomyKey, int $taxonomyGroupId, mixed $taxonomySchema): string {

        $validateableSchema = new ValidateableSchema(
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