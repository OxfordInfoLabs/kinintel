<?php

namespace Kinintel\Objects\FieldValidator;

use Kinintel\Services\Taxonomy\ValidatableTaxonomyService;
use throwable;

class JSONFieldValidator implements FieldValidator {

    private ?ValidatableTaxonomyService $taxonomyService = null;

    public function __construct(private readonly ?array $taxonomyKeys = null) {
    }

    public function setValidatableTaxonomyService(ValidatableTaxonomyService $taxonomyService): void {
        $this->taxonomyService = $taxonomyService;
    }

    /**
     * Validate JSON field value - ensure it's json encodable.
     *
     * @param $value
     * @param $field
     *
     * @return string|bool
     */
    public function validateValue($value, $field): bool|string {

        if ($value === null)
            return true;

        if (is_string($value)) {

            try {
                $decodedValue = json_decode($value, true, 512, JSON_THROW_ON_ERROR);
            } catch (throwable) {
                return "Invalid json value supplied for "
                    . $field->getName()
                    . ". Please ensure that the data is well formed with keys and string values quoted with double quotes.";
            }
        }

        else if (is_object($value)) {
            $decodedValue = (array)$value;
        }

        else if (is_array($value)) {
            $decodedValue = $value;
        }

        else {
            return "Invalid json value supplied for " . $field->getName() . ". Expected a json object.";
        }

        $taxonomyKeys = $this->taxonomyKeys ?? [];

        // Include any taxonomy keys found in the JSON itself
        if(isset($decodedValue["taxonomy_keys"])) {

            if (!is_array($decodedValue["taxonomy_keys"])) {
                return "Invalid json value supplied for " . $field->getName() . ". Supplied taxonomy_keys to be an array.";
            }

            $taxonomyKeys = array_merge(
                $taxonomyKeys,
                array_filter($decodedValue["taxonomy_keys"], "is_string")
            );
        }

        $taxonomyKeys = array_values(array_unique($taxonomyKeys));

        // Make sure if taxonomy keys exist, then they are removed before validation
        if (is_array($decodedValue)) unset($decodedValue["taxonomy_keys"]);

        // move on if no taxonomy keys are set
        if (empty($taxonomyKeys)) {
            return true;
        }

        if (!$this->taxonomyService) {
            return "Taxonomy validation is not configured for " . $field->getName() . ".";
        }

        // Taxonomy validation expects an object
        if (!is_array($decodedValue) || $decodedValue === [] || array_is_list($decodedValue)) {
            return "Invalid json value supplied for " . $field->getName() . ". Expected an object.";
        }

        try {
            $validationErrors = $this->taxonomyService->validateArrayAgainstValidatableTaxonomies(
                dataArray: $decodedValue,
                taxonomyKeys: $taxonomyKeys
            );
        } catch (Throwable $e) {
            return "Unable to validate json data for " . $field->getName() . ": " . $e->getMessage();
        }

        if (!empty($validationErrors)) {
            return "Invalid json data supplied for " . $field->getName() . ": " . json_encode($validationErrors);
        }

        return true;
    }
}