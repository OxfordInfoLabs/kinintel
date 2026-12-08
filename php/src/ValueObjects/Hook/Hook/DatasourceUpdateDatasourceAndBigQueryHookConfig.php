<?php

namespace Kinintel\ValueObjects\Hook\Hook;

use Kinintel\ValueObjects\Dataset\Field;
use Kinintel\ValueObjects\Hook\DatasourceHookConfig;

class DatasourceUpdateDatasourceAndBigQueryHookConfig implements DatasourceHookConfig {

    /**
     * @param string $targetDatasourceKey
     * @param string $bigQueryTableName
     * @param string $bigQueryDatasetId
     * @param string $bigQueryProjectId
     * @param Field[] $fields
     * @param string|null $bigQueryDataTransformer
     */
    public function __construct(
        private string $targetDatasourceKey,
        private string $bigQueryTableName,
        private readonly string $bigQueryDatasetId,
        private readonly string $bigQueryProjectId,
        private array $fields = [],
        private ?string $bigQueryDataTransformer = null
    ) {
    }

    /**
     * @return string
     */
    public function getTargetDatasourceKey(): string {
        return $this->targetDatasourceKey;
    }

    /**
     * @param string $targetDatasourceKey
     *
     * @return void
     */
    public function setTargetDatasourceKey(string $targetDatasourceKey): void {
        $this->targetDatasourceKey = $targetDatasourceKey;
    }

    /**
     * @return string
     */
    public function getBigQueryTableName(): string {
        return $this->bigQueryTableName;
    }

    /**
     * @param string $bigQueryTableName
     *
     * @return void
     */
    public function setBigQueryTableName(string $bigQueryTableName): void {
        $this->bigQueryTableName = $bigQueryTableName;
    }

    /**
     * @return string
     */
    public function getBigQueryDatasetId(): string {
        return $this->bigQueryDatasetId;
    }

    /**
     * @return string
     */
    public function getBigQueryProjectId(): string {
        return $this->bigQueryProjectId;
    }

    /**
     * @return array
     */
    public function getFields(): array {
        return $this->fields;
    }

    /**
     * @param array $fields
     *
     * @return void
     */
    public function setFields(array $fields): void {
        $this->fields = $fields;
    }

    /**
     * @return string|null
     */
    public function getBigQueryDataTransformer(): ?string {
        return $this->bigQueryDataTransformer;
    }

    /**
     * @param string|null $bigQueryDataTransformer
     *
     * @return void
     */
    public function setBigQueryDataTransformer(?string $bigQueryDataTransformer): void {
        $this->bigQueryDataTransformer = $bigQueryDataTransformer;
    }

}