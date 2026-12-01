<?php

namespace Kinintel\ValueObjects\Dataset\TypeConfig;

/**
 * Pick one field type config
 */
class JSONFieldTypeConfig implements FieldTypeConfig {

    /**
     * @param ?array $taxonomyKeys
     * @param ?array $taxonomyKeysProperty
     */
    public function __construct(
        private ?array $taxonomyKeys = null,
        private ?array $taxonomyKeysProperty = null
    ) {}

    public function getTaxonomyKeys(): ?array {
        return $this->taxonomyKeys;
    }

    public function setTaxonomyKeys(?array $taxonomyKeys): void {
        $this->taxonomyKeys = $taxonomyKeys;
    }

    public function getTaxonomyKeysProperty(): ?array {
        return $this->taxonomyKeysProperty;
    }

    public function setTaxonomyKeysProperty(?array $taxonomyKeysProperty): void {
        $this->taxonomyKeysProperty = $taxonomyKeysProperty;
    }


    
}