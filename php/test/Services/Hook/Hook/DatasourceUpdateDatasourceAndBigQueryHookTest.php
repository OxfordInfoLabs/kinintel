<?php

namespace Kinintel\Test\Services\Hook\Hook;

use Exception;
use Google\Cloud\BigQuery\BigQueryClient;
use Google\Cloud\BigQuery\Dataset;
use Google\Cloud\BigQuery\Table;
use Kinikit\Core\Testing\MockObjectProvider;
use Kinintel\Objects\Hook\DatasourceHookInstance;
use Kinintel\Services\Datasource\DatasourceService;
use Kinintel\Services\Hook\Hook\DatasourceUpdateDatasourceAndBigQueryHook;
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

    /**
     * @var Table
     */
    private Table $bigQueryTable;


    public function setUp(): void {
        $this->datasourceService = MockObjectProvider::mock(DatasourceService::class);

        $this->bigQueryClient = $this->createMock(BigQueryClient::class);
        $bigQueryDataset = $this->createMock(Dataset::class);
        $this->bigQueryTable = $this->createMock(Table::class);

        $this->bigQueryClient->method('dataset')
            ->with("testDataset","testProject")
            ->willReturn($bigQueryDataset);

        $bigQueryDataset->method('table')
            ->with("testTable")
            ->willReturn($this->bigQueryTable);

        $this->hook = new DatasourceUpdateDatasourceAndBigQueryHook(
            datasourceService: $this->datasourceService,
            bigQueryClient: $this->bigQueryClient
        );
    }

    /**
     * @throws Exception
     */
    public function testTargetDatasourceAndBigQueryUpdatedWithPassedDataWhenNoFieldsPassed() {

        $config = new DatasourceUpdateDatasourceAndBigQueryHookConfig(
            targetDatasourceKey: "target",
            bigQueryTableName: "testTable",
            bigQueryDatasetId: "testDataset",
            bigQueryProjectId: "testProject",
            fields: [],
        );

        $this->bigQueryTable->expects($this->once())
            ->method('insertRows')
            ->with([
                ['data' => ['name' => 'Mark', 'age' => 22]],
                ['data' => ['name' => 'John', 'age' => 33]]
            ]);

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
    }

    /**
     * @throws Exception
     */
    public function testTargetDatasourceAndBigQueryUpdatedWithDataProcessedViaInterimDatasetIfFieldsSupplied() {

        $config = new DatasourceUpdateDatasourceAndBigQueryHookConfig(
            targetDatasourceKey: "target",
            bigQueryTableName: "testTable",
            bigQueryDatasetId: "testDataset",
            bigQueryProjectId: "testProject",
            fields: [
                new Field("name"),
                new Field("age"),
                new Field("shoeSize", null, "[[age | subtract 10]]")
            ],
        );

        $this->bigQueryTable->expects($this->once())
            ->method('insertRows')
            ->with([
                ['data' => ['name' => 'Mark', 'age' => 22, 'shoeSize' => 12]],
                ['data' => ['name' => 'John', 'age' => 33, 'shoeSize' => 23]]
            ]);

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
    }

    /**
     * @throws Exception
     */
    public function testConfiguredTransformerIsUsedForBigQueryButOriginalDataIsSendToDatasource() {

        $originalData = [
            [
                "name" => "Mark",
                "age" => 22
            ],
            [
                "name" => "John",
                "age" => 33
            ]
        ];

        $transformedData = [
            [
                "name" => "Mark",
                "age" => 22
            ],
            [
                "name" => "John",
                "age" => 33
            ]
        ];

        $config = new DatasourceUpdateDatasourceAndBigQueryHookConfig(
            targetDatasourceKey: "target",
            bigQueryTableName: "testTable",
            bigQueryDatasetId: "testDataset",
            bigQueryProjectId: "testProject",
            fields: [],
            bigQueryDataTransformer: "Kinintel\Test\Services\Hook\Hook\BigQueryDataTransformer\TestBigQueryDataTransformer"
        );

        $this->bigQueryTable->expects($this->once())
            ->method('insertRows')
            ->with([
                ['data' => $transformedData[0]],
                ['data' => $transformedData[1]],
            ]);

        $this->hook->processHook(
            $config,
            DatasourceHookInstance::HOOK_MODE_ADD,
            $originalData
        );

        $this->assertTrue($this->datasourceService->methodWasCalled(
            "updateDatasourceInstanceByKey",
            [
                "target",
                new DatasourceUpdate($originalData),
                true
            ])
        );
    }

    /**
     * @throws Exception
     */
    public function testTargetDatasourceUpdatedButBigQueryNotCalledWhenNoDataPassed() {

        $config = new DatasourceUpdateDatasourceAndBigQueryHookConfig(
            targetDatasourceKey: "target",
            bigQueryTableName: "testTable",
            bigQueryDatasetId: "testDataset",
            bigQueryProjectId: "testProject",
            fields: [],
        );

        $this->bigQueryTable->expects($this->never())
            ->method('insertRows');

        $this->hook->processHook(
            $config,
            DatasourceHookInstance::HOOK_MODE_ADD,
            []
        );

        $this->assertTrue($this->datasourceService->methodWasCalled(
            "updateDatasourceInstanceByKey",
            [
                "target",
                new DatasourceUpdate([]),
                true
            ])
        );
    }
}