<?php

namespace Kinintel\Test\ValueObjects\Datasource\Update;

use Kinikit\Core\Testing\MockObjectProvider;
use Kinintel\Exception\UnsupportedDatasetException;
use Kinintel\Objects\Dataset\Tabular\ArrayTabularDataset;
use Kinintel\Objects\FieldValidator\PickFromSourceFieldValidator;
use Kinintel\Services\Dataset\DatasetService;
use Kinintel\Services\Datasource\DatasourceService;
use Kinintel\Services\Taxonomy\ValidatableTaxonomyService;
use Kinintel\ValueObjects\Dataset\Field;
use Kinintel\ValueObjects\Dataset\TypeConfig\NumericFieldTypeConfig;
use Kinintel\ValueObjects\Datasource\Update\DatasourceUpdateField;
use Kinintel\ValueObjects\Datasource\Update\DatasourceUpdateFieldValidatorConfig;
use PHPUnit\Framework\TestCase;

include_once "autoloader.php";

class DatasourceUpdateFieldTest extends TestCase {

    public function setUp(): void {
        PickFromSourceFieldValidator::$allowedValuesBySource = [];
    }

    public function testExplicitValidatorConfigsAreUsedToValidateFieldValues() {

        $datasourceUpdateField = new DatasourceUpdateField("test");
        $datasourceUpdateField->setValidatorConfigs([
            new DatasourceUpdateFieldValidatorConfig("required", []),
            new DatasourceUpdateFieldValidatorConfig("numeric", ["allowDecimals" => true])
        ]);

        $this->assertTrue($datasourceUpdateField->validateValue("12"));
        $this->assertTrue($datasourceUpdateField->validateValue("12.5"));
        $this->assertSame(
            "Invalid numeric value supplied for test",
            $datasourceUpdateField->validateValue("Pink")
        );
        $this->assertSame("Value required for test",
            $datasourceUpdateField->validateValue("")
        );

    }

    public function testIntegerFieldsOnlyAcceptIntegerValues() {

        $datasourceUpdateField = new DatasourceUpdateField(
            "test",
            "Test",
            null,
            Field::TYPE_INTEGER
        );

        $this->assertSame(true, $datasourceUpdateField->validateValue("12"));
        $this->assertSame(
            "Invalid integer value supplied for test",
            $datasourceUpdateField->validateValue("12.5")
        );
        $this->assertSame(
            "Invalid integer value supplied for test",
            $datasourceUpdateField->validateValue("abc")
        );
    }

    public function testIntegerFieldsApplyConfiguredMinimumValues() {

        $datasourceUpdateField = new DatasourceUpdateField(
            "test",
            "Test",
            null,
            Field::TYPE_INTEGER
        );
        $datasourceUpdateField->setTypeConfig(new NumericFieldTypeConfig(0));

        $this->assertSame(true, $datasourceUpdateField->validateValue(0));
        $this->assertSame(true, $datasourceUpdateField->validateValue(55));
        $this->assertSame(
            "Invalid value supplied for test.  Must be greater than or equal to 0",
            $datasourceUpdateField->validateValue(-5)
        );
    }

    public function testIntegerFieldsApplyConfiguredMaximumValues() {

        $datasourceUpdateField = new DatasourceUpdateField(
            "test",
            "Test",
            null,
            Field::TYPE_INTEGER
        );
        $datasourceUpdateField->setTypeConfig(new NumericFieldTypeConfig(null, 100));

        $this->assertSame(true, $datasourceUpdateField->validateValue(100));
        $this->assertSame(true, $datasourceUpdateField->validateValue(55));
        $this->assertSame(
            "Invalid value supplied for test.  Must be less than or equal to 100",
            $datasourceUpdateField->validateValue(101)
        );
    }

    public function testFloatFieldsAcceptIntegersAndDecimalsButRejectNonNumericValues() {

        $datasourceUpdateField = new DatasourceUpdateField(
            "test",
            "Test",
            null,
            Field::TYPE_FLOAT
        );

        $this->assertTrue($datasourceUpdateField->validateValue("12"));
        $this->assertTrue($datasourceUpdateField->validateValue("12.5"));
        $this->assertSame(
            "Invalid numeric value supplied for test",
            $datasourceUpdateField->validateValue("Bad")
        );
    }

    public function testBooleanFieldsOnlyAcceptBooleanValues() {

        $datasourceUpdateField = new DatasourceUpdateField(
            "test",
            "Test",
            null,
            Field::TYPE_BOOLEAN
        );

        $this->assertSame(true, $datasourceUpdateField->validateValue(true));
        $this->assertSame(
            "Invalid boolean value supplied for test",
            $datasourceUpdateField->validateValue("12.5")
        );
    }

    public function testDateFieldsOnlyAcceptDateValues() {

        $datasourceUpdateField = new DatasourceUpdateField(
            "test",
            "Test",
            null,
            Field::TYPE_DATE
        );

        $this->assertTrue($datasourceUpdateField->validateValue("1996-01-02"));
        $this->assertSame(
            "Invalid date value supplied for test",
            $datasourceUpdateField->validateValue("2024-01-01 10:00:00")
        );
    }

    public function testDateTimeFieldsOnlyAcceptDateTimeValues() {

        $datasourceUpdateField = new DatasourceUpdateField(
            "test",
            "Test",
            null,
            Field::TYPE_DATE_TIME
        );

        $this->assertTrue($datasourceUpdateField->validateValue("1996-01-02 10:00:00"));
        $this->assertSame(
            "Invalid date time value supplied for test",
            $datasourceUpdateField->validateValue("2024-01-01")
        );
    }

    public function testJsonFieldsOnlyAcceptWellFormedJsonValues() {

        $datasourceUpdateField = new DatasourceUpdateField(
            "test",
            "Test",
            null,
            Field::TYPE_JSON
        );

        $this->assertTrue($datasourceUpdateField->validateValue('{"name": "Mark"}'));
        $this->assertSame(
            "Invalid json value supplied for test. Please ensure that the data is well formed with keys and string values quoted with double quotes.",
            $datasourceUpdateField->validateValue("2024-01-01")
        );
    }

    public function testJsonFieldsUseTheConfiguredValidatableTaxonomyService() {

        $taxonomyKeys = ["person"];

        $validatableTaxonomyService = MockObjectProvider::mock(
            ValidatableTaxonomyService::class
        );

        $validatableTaxonomyService->returnValue(
            "validateArrayAgainstValidatableTaxonomies",
            [],
            [
                [
                    "name" => "Mark"
                ],
                $taxonomyKeys
            ]
        );

        $datasourceUpdateField = new DatasourceUpdateField(
            "test",
            "Test",
            null,
            Field::TYPE_JSON,
            false,
            false,
            false,
            false,
            ["taxonomyKeys" => $taxonomyKeys]
        );

        $datasourceUpdateField->setValidatableTaxonomyService(
            $validatableTaxonomyService
        );

        $this->assertTrue(
            $datasourceUpdateField->validateValue('{"name": "Mark"}')
        );
    }

    public function testJsonFieldsRejectValuesThatFailTaxonomyValidation() {

        $taxonomyKeys = ["person"];
        $data = ["name" => "Mark", "age" => "not numeric"];

        $validationErrors = [
            "age" => [
                "numeric" => "Value must be numeric"
            ]
        ];

        $validatableTaxonomyService = $this->createMock(ValidatableTaxonomyService::class);

        $validatableTaxonomyService->expects($this->once())
            ->method("validateArrayAgainstValidatableTaxonomies")
            ->with(
                dataArray: $data,
                taxonomyKeys: $taxonomyKeys
            )
            ->willReturn($validationErrors);

        $datasourceUpdateField = new DatasourceUpdateField(
            "test",
            "Test",
            null,
            Field::TYPE_JSON,
            false,
            false,
            false,
            false,
            ["taxonomyKeys" => $taxonomyKeys]
        );

        $datasourceUpdateField->setValidatableTaxonomyService($validatableTaxonomyService);

        $this->assertSame(
            "Invalid json data supplied for test: " . json_encode($validationErrors),
            $datasourceUpdateField->validateValue(json_encode($data))
        );

    }

    public function testRequiredFieldsRejectEmptyAndNullValues() {

        $datasourceUpdateField = new DatasourceUpdateField(
            "test",
            "Test",
            null,
            Field::TYPE_STRING,
            false,
            true
        );

        $this->assertTrue($datasourceUpdateField->validateValue("Hello"));
        $this->assertSame(
            "Value required for test",
            $datasourceUpdateField->validateValue("")
        );
        $this->assertSame(
            "Value required for test",
            $datasourceUpdateField->validateValue(null)
        );
    }

    public function testKeyFieldsAreRequiredExceptForIdFields() {

        $keyField = new DatasourceUpdateField(
            "test",
            "Test",
            null,
            Field::TYPE_STRING,
            true
        );
        $idField = new DatasourceUpdateField(
            "id",
            "ID",
            null,
            Field::TYPE_ID,
            true
        );

        $this->assertSame(
            "Value required for test as it is a key field",
            $keyField->validateValue(null)
        );
        $this->assertTrue($idField->validateValue(null));
    }

    /**
     * @throws UnsupportedDatasetException
     */
    public function testPickFromDatasetFieldsValidateValuesAgainstTheConfiguredDataset() {

        $dataset = new ArrayTabularDataset(
            [
                new Field("id"),
                new Field("name")
            ],
            [
                ["id" => 3, "name" => "Bonzo"],
                ["id" => 5, "name" => "Bingo"],
                ["id" => 7, "name" => "Grumpy"]
            ]
        );

        $datasetService = MockObjectProvider::mock(DatasetService::class);
        $datasetService->returnValue("getEvaluatedDataSetForDataSetInstanceById",
            $dataset, [99, [], [], 0, PHP_INT_MAX]
        );


        $datasourceUpdateField = new DatasourceUpdateField(
            "test",
            "Test",
            null,
            Field::TYPE_PICK_FROM_SOURCE,
            false,
            false,
            false,
            false,
            [
                "labelFieldName" => "name",
                "valueFieldName" => "id",
                "datasetInstanceId" => 99
            ]
        );

        $datasourceUpdateField->setDatasetService($datasetService);

        $this->assertTrue($datasourceUpdateField->validateValue(3));
        $this->assertTrue($datasourceUpdateField->validateValue(5));
        $this->assertSame(
            "Invalid value supplied for test",
            $datasourceUpdateField->validateValue("11")
        );
        $this->assertSame(
            "Invalid value supplied for test",
            $datasourceUpdateField->validateValue("Other")
        );
    }

    /**
     * @throws UnsupportedDatasetException
     */
    public function testPickFromDatasourceFieldsValidateValuesAgainstTheConfiguredDatasource() {

        $dataset = new ArrayTabularDataset(
            [
                new Field("id"),
                new Field("name")
            ],
            [
                ["id" => 3, "name" => "Bonzo"],
                ["id" => 5, "name" => "Bingo"],
                ["id" => 7, "name" => "Grumpy"]
            ]
        );

        $datasourceService = MockObjectProvider::mock(DatasourceService::class);
        $datasourceService->returnValue("getEvaluatedDataSourceByInstanceKey",
            $dataset, ["example", [], [], 0, PHP_INT_MAX]
        );


        $datasourceUpdateField = new DatasourceUpdateField(
            "test",
            "Test",
            null,
            Field::TYPE_PICK_FROM_SOURCE,
            false,
            false,
            false,
            false,
            [
                "labelFieldName" => "name",
                "valueFieldName" => "id",
                "datasourceInstanceKey" => "example"
            ]
        );

        $datasourceUpdateField->setDatasourceService($datasourceService);

        $this->assertTrue($datasourceUpdateField->validateValue(3));
        $this->assertTrue($datasourceUpdateField->validateValue(5));
        $this->assertSame(
            "Invalid value supplied for test",
            $datasourceUpdateField->validateValue("11")
        );
        $this->assertSame(
            "Invalid value supplied for test",
            $datasourceUpdateField->validateValue("Other")
        );
    }

    public function testExplicitValidatorsAreAppliedBeforeImplicitTypeValidators() {

        $datasourceUpdateField = new DatasourceUpdateField(
            "test",
            "Test",
            null,
            Field::TYPE_INTEGER
        );

        $datasourceUpdateField->setValidatorConfigs([
            new DatasourceUpdateFieldValidatorConfig("required", [])
        ]);

        // required validator returns before int validator
        $this->assertSame(
            "Value required for test",
            $datasourceUpdateField->validateValue("")
        );

    }

}