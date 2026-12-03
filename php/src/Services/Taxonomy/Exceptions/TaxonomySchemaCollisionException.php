<?php


namespace Kinintel\Services\Taxonomy\Exceptions;


use Exception;

class TaxonomySchemaCollisionException extends Exception {

    public function __construct(string $nameField, string $validatorKey) {
        parent::__construct("Taxonomy schema collision: field '$nameField' for validator '$validatorKey'");
    }
}