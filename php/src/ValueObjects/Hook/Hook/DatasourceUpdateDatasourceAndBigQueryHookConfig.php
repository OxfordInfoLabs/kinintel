<?php

namespace Kinintel\ValueObjects\Hook\Hook;

use Kinintel\ValueObjects\Dataset\Field;
use Kinintel\ValueObjects\Hook\DatasourceHookConfig;

class DatasourceUpdateDatasourceAndBigQueryHookConfig implements DatasourceHookConfig {

    /**
     * @param string $targetDatasourceKey
     * @param Field[] $fields
     * @param string $bigQueryTableName
     * @param int $bigQueryDatasetId
     * @param int $bigQueryProjectId
     */
    public function __construct(
        private string $targetDatasourceKey,
        private array $fields = [],
        private string $bigQueryTableName,
        private readonly int $bigQueryDatasetId,
        private readonly int $bigQueryProjectId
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
     * @return int
     */
    public function getBigQueryDatasetId(): int {
        return $this->bigQueryDatasetId;
    }

    /**
     * @return int
     */
    public function getBigQueryProjectId(): int {
        return $this->bigQueryProjectId;
    }

}