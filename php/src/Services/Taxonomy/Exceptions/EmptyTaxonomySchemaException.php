<?php


namespace Kinintel\Services\Taxonomy\Exceptions;


use Exception;

class EmptyTaxonomySchemaException extends Exception {

    public function __construct() {
        parent::__construct("Taxonomy schema cannot be empty");
    }
}