<?php

namespace Kinintel\Services\Hook\Hook\BigQueryTransformer;

interface BigQueryDataTransformer {

    /**
     * Function to transform supplied data into the format required by Google BigQuery
     *
     * @param array $data
     *
     * @return array
     */
    public function transform(array $data): array;

}