<?php


namespace Kinintel\Services\Taxonomy\Exceptions;


use Exception;

class TaxonomyAlreadyExistsException extends Exception {

    public function __construct(string $taxonomyKey) {
        parent::__construct("Taxonomy with key $taxonomyKey already exists");
    }
}