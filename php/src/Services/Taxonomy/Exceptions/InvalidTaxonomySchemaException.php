<?php


namespace Kinintel\Services\Taxonomy\Exceptions;


use Exception;

class InvalidTaxonomySchemaException extends Exception {

    private string $field;
    private ?string $validator;
    private string $reason;

    public function __construct(
        string $field,
        string $reason,
        ?string $validator = null
    ) {
        $this->field = $field;
        $this->validator = $validator;
        $this->reason = $reason;

        $message = "Invalid taxonomy schema at field '$field'";

        if ($validator !== null) {
            $message .= " [$validator]";
        }

        $message .= ": $reason";

        parent::__construct($message);
    }

    public function getField(): string {
        return $this->field;
    }

    public function getValidator(): ?string {
        return $this->validator;
    }

    public function getReason(): string {
        return $this->reason;
    }
}