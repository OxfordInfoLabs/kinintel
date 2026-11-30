<?php

namespace Kinintel\Objects\Taxonomy;

use Kinikit\Persistence\ORM\ActiveRecord;

/**
 * @table ki_validatable_taxonomy
 * @generate
 */
class ValidatableTaxonomy extends ActiveRecord {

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
     * @var array
     * @json
     * @sqlType LONGTEXT
     */
    private array $taxonomySchema;

    /**
     * ValidatableSchema constructor.
     *
     * @param string $taxonomyKey
     * @param int $taxonomyGroupId
     * @param array $taxonomySchema
     */
    public function __construct(
        string $taxonomyKey = "",
        int $taxonomyGroupId = 0,
        array $taxonomySchema = []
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

    public function getTaxonomySchema(): array {
        return $this->taxonomySchema;
    }

    public function setTaxonomySchema(array $taxonomySchema): void {
        $this->taxonomySchema = $taxonomySchema;
    }

}