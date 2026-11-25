<?php

namespace Kinintel\Objects\Taxonomy;

use Kinikit\Persistence\ORM\ActiveRecord;

/**
 * @table ki_validateable_schema
 * @generate
 */
class ValidateableSchema extends ActiveRecord {

    /**
     * @primaryKey
     * @var string
     */
    private string $taxonomyKey;

    /**
     * @var int
     */
    private int $taxonomyGroupId;

    /**
     * @var mixed
     * @json
     * @sqlType JSON
     */
    private mixed $taxonomySchema;

    /**
     * ValidateableSchema constructor.
     *
     * @param string $taxonomyKey
     * @param int $taxonomyGroupId
     * @param mixed $taxonomySchema
     */
    public function __construct(
        string $taxonomyKey = "",
        int $taxonomyGroupId = 0,
        mixed $taxonomySchema = []
    ) {
        $this->taxonomyKey = $taxonomyKey;
        $this->taxonomyGroupId = $taxonomyGroupId ;
        $this->taxonomySchema = $taxonomySchema;
    }

    public function getTaxonomyKey(): string {
        return $this->taxonomyKey;
    }

    public function setTaxonomyKey(string $taxonomyKey): void {
        $this->taxonomyKey = $taxonomyKey;
    }

    public function getTaxonomyGroupId(): int {
        return $this->taxonomyGroupId;
    }

    public function setTaxonomyGroupId(int $taxonomyGroupId): void {
        $this->taxonomyGroupId = $taxonomyGroupId;
    }

    public function getTaxonomySchema(): mixed {
        return $this->taxonomySchema;
    }

    public function setTaxonomySchema(mixed $taxonomySchema): void {
        $this->taxonomySchema = $taxonomySchema;
    }

}