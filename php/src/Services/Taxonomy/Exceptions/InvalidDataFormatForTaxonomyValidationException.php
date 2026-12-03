<?php


namespace Kinintel\Services\Taxonomy\Exceptions;


use Exception;

class InvalidDataFormatForTaxonomyValidationException extends Exception {

    public function __construct() {
        parent::__construct("Data provided is formatted incorrectly");
    }
}