<?php

namespace Kinintel\Services\Hook\Hook;

use Google\Cloud\BigQuery\BigQueryClient;
use InvalidArgumentException;
use Kinintel\Exception\UnsupportedDatasetException;
use Kinintel\Objects\Dataset\Tabular\ArrayTabularDataset;
use Kinintel\Objects\Datasource\UpdatableDatasource;
use Kinintel\Services\Datasource\DatasourceService;
use Kinintel\Services\Hook\DatasourceHook;
use Kinintel\Services\Hook\Hook\BigQueryTransformer\BigQueryDataTransformer;
use Kinintel\ValueObjects\Datasource\Update\DatasourceUpdate;
use Kinintel\ValueObjects\Hook\Hook\DatasourceUpdateDatasourceAndBigQueryHookConfig;
use Kinintel\ValueObjects\Hook\Hook\DatasourceUpdateDatasourceHookConfig;

class DatasourceUpdateDatasourceAndBigQueryHook implements DatasourceHook {


    /**
     * @param DatasourceService $datasourceService
     */
    public function __construct(
        private DatasourceService   $datasourceService,
        private BigQueryClient      $bigQueryClient
    ) {
    }


    /**
     * Get the config class for this datasource hook.
     *
     * @return string
     */
    public function getConfigClass() {
        return DatasourceUpdateDatasourceAndBigQueryHookConfig::class;
    }

    /**
     * Process the hook
     *
     * @param DatasourceUpdateDatasourceAndBigQueryHookConfig $hookConfig
     * @param string $updateMode
     * @param array $updateData
     *
     * @return void
     * @throws UnsupportedDatasetException
     */
    public function processHook($hookConfig, $updateMode, $updateData): void {

        if ($hookConfig->getFields()) {
            $datasourceData = (new ArrayTabularDataset($hookConfig->getFields(), $updateData))->getAllData();
        } else {
            $datasourceData = $updateData;
        }

        // Update the target datasource
        $this->datasourceService->updateDatasourceInstanceByKey(
            $hookConfig->getTargetDatasourceKey(),
            new DatasourceUpdate(
                $updateMode == UpdatableDatasource::UPDATE_MODE_ADD ? $datasourceData : [],
                $updateMode == UpdatableDatasource::UPDATE_MODE_UPDATE ? $datasourceData : [],
                $updateMode == UpdatableDatasource::UPDATE_MODE_DELETE ? $datasourceData : [],
                $updateMode == UpdatableDatasource::UPDATE_MODE_REPLACE ? $datasourceData : []
            ),
            true
        );

        // If a bigQuery transformer is configured, then transform the data
        $bigQueryData = $updateData;
        $transformerClass = $hookConfig->getBigQueryDataTransformer();

        if ($transformerClass) {
            if (!is_a($transformerClass, BigQueryDataTransformer::class, true)) {
                throw new InvalidArgumentException(
                    "Configured BigQuery data transformer must implement " . BigQueryDataTransformer::class
                );
            }

            $transformer = new $transformerClass();
            $bigQueryData = $transformer->transform($bigQueryData);
        }

        // get the table we want to send the data to in bigQuery
        $bigQueryDataset = $this->bigQueryClient->dataset(
            $hookConfig->getBigQueryDatasetId(),
            $hookConfig->getBigQueryProjectId()
        );

        $bigQueryTable = $bigQueryDataset->table($hookConfig->getBigQueryTableName());

        // reformat to bigQuery expected format
        $formattedData = array_map(
            fn($data) => ["data" => $data],
            $bigQueryData
        );

        if ($formattedData) {
            $bigQueryTable->insertRows($formattedData);
        }
    }
}