<?php

namespace Kinintel\Test\Services\Hook\Hook\BigQueryDataTransformer;

use Kinintel\Services\Hook\Hook\BigQueryTransformer\BigQueryDataTransformer;

class TestBigQueryDataTransformer implements BigQueryDataTransformer{

    /**
     * Test transformer implementation
     *
     * @param array $data
     * @return array
     */
    public function transform(array $data): array {
        return $data;
    }

}