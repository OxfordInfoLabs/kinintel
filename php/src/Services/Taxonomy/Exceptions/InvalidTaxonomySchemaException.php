<?php


namespace Kinintel\Services\Taxonomy\Exceptions;


use Exception;

class InvalidTaxonomySchemaException extends Exception {

    private string $field;
    private ?string $validator;
    private string $reason;

    public function __construct(
        string $reason,
        string $field = "",
        ?string $validator = null
    ) {
        $this->validator = $validator;
        $this->field = $field;
        $this->reason = $reason;

        $message = "Invalid taxonomy schema";

        if ($field !== "") {
            $message .= " at field '$field'";
        }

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