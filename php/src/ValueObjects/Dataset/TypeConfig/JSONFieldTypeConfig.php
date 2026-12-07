<?php

namespace Kinintel\ValueObjects\Dataset\TypeConfig;

use Kinintel\Services\Taxonomy\ValidatableTaxonomyService;

/**
 * Pick one field type config
 */
class JSONFieldTypeConfig implements FieldTypeConfig {

    /**
     * @param ?array $taxonomyKeys
     */
    public function __construct(
        private ?array $taxonomyKeys = null,
    ) {}

    /**
     * @return array|null
     */
    public function getTaxonomyKeys(): ?array {
        return $this->taxonomyKeys;
    }

    /**
     * @param array|null $taxonomyKeys
     * @return void
     */
    public function setTaxonomyKeys(?array $taxonomyKeys): void {
        $this->taxonomyKeys = $taxonomyKeys;
    }
    
}