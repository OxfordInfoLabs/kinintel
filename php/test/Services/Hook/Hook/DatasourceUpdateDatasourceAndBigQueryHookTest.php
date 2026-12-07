<?php

namespace Kinintel\Test\Services\Hook\Hook;

use Google\Cloud\BigQuery\BigQueryClient;
use Kinikit\Core\Testing\MockObjectProvider;
use Kinintel\Objects\Hook\DatasourceHookInstance;
use Kinintel\Services\Datasource\DatasourceService;
use Kinintel\Services\Hook\Hook\DatasourceUpdateDatasourceAndBigQueryHook;
use Kinintel\Services\Hook\Hook\DatasourceUpdateDatasourceHook;
use Kinintel\ValueObjects\Dataset\Field;
use Kinintel\ValueObjects\Datasource\Update\DatasourceUpdate;
use Kinintel\ValueObjects\Hook\Hook\DatasourceUpdateDatasourceAndBigQueryHookConfig;
use PHPUnit\Framework\TestCase;

include_once "autoloader.php";

class DatasourceUpdateDatasourceAndBigQueryHookTest extends TestCase {


    /**
     * @var DatasourceService
     */
    private DatasourceService $datasourceService;

    /**
     * @var DatasourceUpdateDatasourceAndBigQueryHook
     */
    private DatasourceUpdateDatasourceAndBigQueryHook $hook;

    /**
     * @var BigQueryClient 
     */
    private BigQueryClient $bigQueryClient;


    public function setUp(): void {
        $this->datasourceService = MockObjectProvider::mock(DatasourceService::class);
        $this->bigQueryClient = MockObjectProvider::mock(BigQueryClient::class);
        
        $this->hook = new DatasourceUpdateDatasourceAndBigQueryHook(
            datasourceService: $this->datasourceService,
            bigQueryClient: $this->bigQueryClient
        );
    }

    public function testTargetDatasourceAndBigQueryUpdatedWithPassedDataWhenNoFieldsPassed() {

        $config = new DatasourceUpdateDatasourceAndBigQueryHookConfig(
            targetDatasourceKey: "target",
            fields: [],
            bigQueryTableName: "test",
            bigQueryDatasetId: 1,
            bigQueryProjectId: 1
        );

        $this->hook->processHook(
            $config,
            DatasourceHookInstance::HOOK_MODE_ADD,
            [
                [
                    "name" => "Mark",
                    "age" => 22
                ],
                [
                    "name" => "John",
                    "age" => 33
                ]
            ]
        );

        $this->assertTrue($this->datasourceService->methodWasCalled(
            "updateDatasourceInstanceByKey",
            [
                "target",
                new DatasourceUpdate([
                    [
                        "name" => "Mark",
                        "age" => 22
                    ],
                    [
                        "name" => "John",
                        "age" => 33
                    ]
                ]),
                true
            ])
        );

        $this->assertTrue($this->bigQueryClient->methodWasCalled("insertRows"));
    }


    public function testTargetDatasourceAndBigQueryUpdatedWithDataProcessedViaInterimDatasetIfFieldsSupplied() {

        $config = new DatasourceUpdateDatasourceAndBigQueryHookConfig(
            targetDatasourceKey: "target",
            fields: [
                new Field("name"),
                new Field("age"),
                new Field("shoeSize", null, "[[age | subtract 10]]")
            ],
            bigQueryTableName: "test",
            bigQueryDatasetId: 1,
            bigQueryProjectId: 1
        );

        $this->hook->processHook(
            $config,
            DatasourceHookInstance::HOOK_MODE_ADD,
            [
                [
                    "name" => "Mark",
                    "age" => 22
                ],
                [
                    "name" => "John",
                    "age" => 33
                ]
            ]
        );

        $this->assertTrue($this->datasourceService->methodWasCalled(
            "updateDatasourceInstanceByKey",
            [
                "target",
                new DatasourceUpdate([
                    [
                        "name" => "Mark",
                        "age" => 22,
                        "shoeSize" => 12
                    ],
                    [
                        "name" => "John",
                        "age" => 33,
                        "shoeSize" => 23
                    ]
                ]),
                true
            ])
        );

        $this->assertTrue($this->bigQueryClient->methodWasCalled("insertRows"));
    }

}