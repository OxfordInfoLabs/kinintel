<?php

namespace Kinintel\Test\Objects\Datasource;

use Kinikit\Persistence\ORM\Exception\ObjectNotFoundException;
use Kinintel\Objects\Datasource\DatasourceDataValidator;
use Kinintel\Objects\Datasource\UpdatableDatasource;
use Kinintel\Services\Taxonomy\ValidatableTaxonomyService;
use Kinintel\ValueObjects\Dataset\Field;
use Kinintel\ValueObjects\Datasource\Update\DatasourceUpdateField;
use Kinintel\ValueObjects\Datasource\Update\DatasourceUpdateResultItemValidationErrors;
use PHPUnit\Framework\TestCase;

include_once "autoloader.php";

class DatasourceDataValidatorTest extends TestCase {

    public function testDataReturnedWithNoValidationErrorsForValidatorConfiguredWithRegularFields() {

        $validator = new DatasourceDataValidator([
            new Field("name"),
            new Field("age", "Age", null, Field::TYPE_INTEGER)
        ]);

        $data = [
            ["name" => "Bob", "age" => 44],
            ["name" => "Jane", "age" => "Fifty Five"],
            ["name" => "Anne", "age" => 22]
        ];

        $expectedData = $data;

        $validationErrors = $validator->validateUpdateData($data, UpdatableDatasource::UPDATE_MODE_ADD);
        $this->assertEquals($expectedData, $data);
        $this->assertEquals([], $validationErrors);

    }

    public function testValidationErrorsReturnedForValidatorConfiguredWithDatasourceUpdateFields() {

        $validator = new DatasourceDataValidator([
            new DatasourceUpdateField("name"),
            new DatasourceUpdateField("age", "Age", null, Field::TYPE_INTEGER)
        ]);

        $data = [
            ["name" => "Bob", "age" => 44],
            ["name" => "Jane", "age" => "Fifty Five"],
            ["name" => "Anne", "age" => 22],
            ["name" => "David", "age" => false]
        ];

        $expectedData = $data;

        $validationErrors = $validator->validateUpdateData($data, UpdatableDatasource::UPDATE_MODE_ADD);
        $this->assertEquals($expectedData, $data);
        $this->assertEquals(
            [
                new DatasourceUpdateResultItemValidationErrors(
                    1,
                    ["age" => "Invalid integer value supplied for age"]
                ),
                new DatasourceUpdateResultItemValidationErrors(
                    3,
                    ["age" => "Invalid integer value supplied for age"]
                )
            ],
            $validationErrors
        );
    }

    public function testRequiredValidationErrorReturnedGenerallyForOperationsForRowsWithInsufficientExplicitPrimaryKey(){

        $validator = new DatasourceDataValidator([
            new DatasourceUpdateField("name",null,null, Field::TYPE_STRING,true),
            new DatasourceUpdateField("age", "Age", null, Field::TYPE_INTEGER, true)
        ]);

        $data = [
            ["name" => "Bob"],
            ["name" => "Jane", "age" => 44],
            ["name" => "Anne"],
            ["name" => "David", "age" => 25]
        ];

        $expectedData = $data;

        $validationErrors = $validator->validateUpdateData($data, UpdatableDatasource::UPDATE_MODE_ADD);
        $this->assertEquals($expectedData, $data);
        $this->assertEquals(
            [
                new DatasourceUpdateResultItemValidationErrors(
                    0,
                    ["age" => "Value required for age as it is a key field"]
                ),
                new DatasourceUpdateResultItemValidationErrors(
                    2,
                    ["age" => "Value required for age as it is a key field"])
            ],
            $validationErrors
        );

    }

    public function testRequiredValidationErrorReturnedForUpdateAndDeleteOperationsForIdPrimaryKey(){

        $validator = new DatasourceDataValidator([
            new DatasourceUpdateField("identifier",null,null,Field::TYPE_ID),
            new DatasourceUpdateField("name",null,null, Field::TYPE_STRING,true),
            new DatasourceUpdateField("age", "Age", null, Field::TYPE_INTEGER, true)
        ]);

        $data = [
            ["name" => "Bob", "age" => 22],
            ["name" => "Jane", "age" => 44],
        ];

        $expectedData = $data;

        // No validation errors expected for adds.
        $validationErrors = $validator->validateUpdateData($data, UpdatableDatasource::UPDATE_MODE_ADD);
        $this->assertEquals($expectedData, $data);
        $this->assertEquals([], $validationErrors);

        // Validation errors expected for updates.
        $validationErrors = $validator->validateUpdateData($data, UpdatableDatasource::UPDATE_MODE_UPDATE);
        $this->assertEquals($expectedData, $data);
        $this->assertEquals(
            [
                new DatasourceUpdateResultItemValidationErrors(
                    0,
                    ["identifier" => "Value required for identifier for update of items"]
                ),
                new DatasourceUpdateResultItemValidationErrors(
                    1,
                    ["identifier" => "Value required for identifier for update of items"]
                )
            ],
            $validationErrors
        );

        // Validation errors expected for replaces.
        $validationErrors = $validator->validateUpdateData($data, UpdatableDatasource::UPDATE_MODE_REPLACE);
        $this->assertEquals($expectedData, $data);
        $this->assertEquals(
            [
                new DatasourceUpdateResultItemValidationErrors(
                    0,
                    ["identifier" => "Value required for identifier for replace of items"]
                ),
                new DatasourceUpdateResultItemValidationErrors(
                        1,
                        ["identifier" => "Value required for identifier for replace of items"]
                )
            ],
            $validationErrors
        );

        // Validation errors expected for deleted.
        $validationErrors = $validator->validateUpdateData($data, UpdatableDatasource::UPDATE_MODE_DELETE);
        $this->assertEquals($expectedData, $data);
        $this->assertEquals(
            [
                new DatasourceUpdateResultItemValidationErrors(
                    0,
                    ["identifier" => "Value required for identifier for delete of items"]
                ),
                new DatasourceUpdateResultItemValidationErrors(
                    1,
                    ["identifier" => "Value required for identifier for delete of items"]
                )
            ],
            $validationErrors
        );


        // Conversely, no id should be permitted when adding new items.
        $data = [
            ["identifier" => 5, "name" => "Bob", "age" => 22],
            ["identifier" => 7, "name" => "Jane", "age" => 44],
        ];

        $expectedData = $data;

        // Validation errors expected for updates.
        $validationErrors = $validator->validateUpdateData($data, UpdatableDatasource::UPDATE_MODE_ADD);
        $this->assertEquals($expectedData, $data);
        $this->assertEquals(
            [
                new DatasourceUpdateResultItemValidationErrors(
                    0,
                    ["identifier" => "Value should not be supplied for identifier when adding new items"]
                ),
                new DatasourceUpdateResultItemValidationErrors(
                    1,
                    ["identifier" => "Value should not be supplied for identifier when adding new items"]
                )
            ],
            $validationErrors
        );

    }

    public function testValidationErrorsReturnedAndDataPrunedForValidatorConfiguredWithDatasourceUpdateFieldsAndPruneInvalidItemsSet() {

        $validator = new DatasourceDataValidator([
            new DatasourceUpdateField("name"),
            new DatasourceUpdateField("age", "Age", null, Field::TYPE_INTEGER)
        ]);

        $data = [
            ["name" => "Bob", "age" => 44],
            ["name" => "Jane", "age" => "Fifty Five"],
            ["name" => "Anne", "age" => 22],
            ["name" => "David", "age" => false]
        ];

        $expectedData = $data;
        array_splice($expectedData, 3, 1);
        array_splice($expectedData, 1, 1);

        $validationErrors = $validator->validateUpdateData($data, UpdatableDatasource::UPDATE_MODE_ADD, true);
        $this->assertEquals($expectedData, $data);
        $this->assertEquals(
            [
                new DatasourceUpdateResultItemValidationErrors(
                    1,
                    ["age" => "Invalid integer value supplied for age"]
                ),
                new DatasourceUpdateResultItemValidationErrors(
                    3,
                    ["age" => "Invalid integer value supplied for age"]
                )
            ],
            $validationErrors
        );
    }

    public function testSignalDataReturnedWithNoValidationErrorsForValidatorConfiguredWithExtraDataFieldWithNoTaxonomyKeys() {

        // should not call getCombinedValidatableTaxonomySchema
        $validatableSchemasService = $this->createMock(ValidatableTaxonomyService::class);
        $validatableSchemasService
            ->expects($this->never())
            ->method("getCombinedValidatableTaxonomySchema");

        $validator = new DatasourceDataValidator(
            [
                new DatasourceUpdateField("signal", "Signal", null, Field::TYPE_STRING, true),
                new DatasourceUpdateField("report_date", "Report Date", null, Field::TYPE_DATE_TIME, true),
                new DatasourceUpdateField("abuse_type", "Abuse Type", null, Field::TYPE_STRING, true),
                new DatasourceUpdateField("signal_type", "Signal Type", null, Field::TYPE_STRING),
                new DatasourceUpdateField("predictive", "Predictive", null, Field::TYPE_BOOLEAN),
                new DatasourceUpdateField("confidence_score", "Confidence Score", null, Field::TYPE_INTEGER),
                new DatasourceUpdateField("extra_data", "Extra Data", null, Field::TYPE_JSON)
            ],
            $validatableSchemasService
        );

        $data = [
            [
                "signal" => "https://www.alice.org",
                "report_date" => date("Y-m-d H:i:s"),
                "abuse_type" => "malware",
                "signal_type" => "url",
                "predictive" => true,
                "confidence_score" => 50,
                "extra_data" => json_encode([
                    "name" => "Alice",
                    "age" => 25,
                ]),
            ],
            [
                "signal" => "bob.com",
                "report_date" => date("Y-m-d H:i:s"),
                "abuse_type" => "phishing",
                "signal_type" => "domain name",
                "predictive" => false,
                "confidence_score" => 100,
                "extra_data" => json_encode([
                    "name" => "Bob",
                    "age" => 32,
                ]),
            ],
            [
                "signal" => "clark.gov.uk",
                "report_date" => date("Y-m-d H:i:s"),
                "abuse_type" => "phishing",
                "signal_type" => "hostname",
                "predictive" => false,
                "confidence_score" => 0,
                "extra_data" => json_encode([
                    "name" => "Clark",
                    "age" => 77,
                ]),
            ],
        ];

        $expectedData = $data;

        $validationErrors = $validator->validateUpdateData($data, UpdatableDatasource::UPDATE_MODE_ADD);
        $this->assertEquals($expectedData, $data);
        $this->assertEquals([], $validationErrors);
    }

    public function testValidationErrorsReturnedForSignalDataWithMalformedExtraData() {

        // should not call getCombinedValidatableTaxonomySchema
        $validatableSchemasService = $this->createMock(ValidatableTaxonomyService::class);
        $validatableSchemasService
            ->expects($this->never())
            ->method("getCombinedValidatableTaxonomySchema");

        $validator = new DatasourceDataValidator(
            [
                new DatasourceUpdateField("signal", "Signal", null, Field::TYPE_STRING, true),
                new DatasourceUpdateField("report_date", "Report Date", null, Field::TYPE_DATE_TIME, true),
                new DatasourceUpdateField("abuse_type", "Abuse Type", null, Field::TYPE_STRING, true),
                new DatasourceUpdateField("signal_type", "Signal Type", null, Field::TYPE_STRING),
                new DatasourceUpdateField("predictive", "Predictive", null, Field::TYPE_BOOLEAN),
                new DatasourceUpdateField("confidence_score", "Confidence Score", null, Field::TYPE_INTEGER),
                new DatasourceUpdateField("extra_data", "Extra Data", null, Field::TYPE_JSON)
            ],
            $validatableSchemasService
        );

        $data = [
            [
                "signal" => "https://www.alice.org",
                "report_date" => date("Y-m-d H:i:s"),
                "abuse_type" => "malware",
                "signal_type" => "url",
                "predictive" => true,
                "confidence_score" => 50,
                "extra_data" => "{invalid json",
            ]
        ];

        $expectedData = $data;

        $validationErrors = $validator->validateUpdateData($data, UpdatableDatasource::UPDATE_MODE_ADD);
        $this->assertEquals($expectedData, $data);
        $this->assertEquals(
            [
                new DatasourceUpdateResultItemValidationErrors(
                    0,
                    ["extra_data" => "Invalid json value supplied for extra_data.  Please ensure that the data is well formed with keys and string values quoted with double quotes."]
                ),
            ],
            $validationErrors
        );
    }

    public function testSignalDataReturnedWithNoValidationErrorsForValidatorConfiguredWithSingleValidateableExtraDataField() {

        $combinedTaxonomySchema = [
            [
                "name" => "name",
                "required" => true,
                "alphanumeric" => true,
                "maxLength" => 10
            ],
            [
                "name" => "age",
                "required" => true,
                "numeric" => true,
                "range" => [0, 100]
            ]
        ];

        $validatableSchemasService = $this->createMock(ValidatableTaxonomyService::class);
        $validatableSchemasService
            ->expects($this->exactly(3))
            ->method("getCombinedValidatableTaxonomySchema")
            ->with(["test"])
            ->willReturn($combinedTaxonomySchema);

        $validator = new DatasourceDataValidator(
            [
                new DatasourceUpdateField("signal", "Signal", null, Field::TYPE_STRING, true),
                new DatasourceUpdateField("report_date", "Report Date", null, Field::TYPE_DATE_TIME, true),
                new DatasourceUpdateField("abuse_type", "Abuse Type", null, Field::TYPE_STRING, true),
                new DatasourceUpdateField("signal_type", "Signal Type", null, Field::TYPE_STRING),
                new DatasourceUpdateField("predictive", "Predictive", null, Field::TYPE_BOOLEAN),
                new DatasourceUpdateField("confidence_score", "Confidence Score", null, Field::TYPE_INTEGER),
                new DatasourceUpdateField("extra_data", "Extra Data", null, Field::TYPE_JSON)
            ],
            $validatableSchemasService
        );

        $data = [
            [
                "signal" => "https://www.alice.org",
                "report_date" => date("Y-m-d H:i:s"),
                "abuse_type" => "malware",
                "signal_type" => "url",
                "predictive" => true,
                "confidence_score" => 50,
                "extra_data" => json_encode([
                    "taxonomy_keys" => ["test"],
                    "name" => "Alice",
                    "age" => 25,
                ]),
            ],
            [
                "signal" => "bob.com",
                "report_date" => date("Y-m-d H:i:s"),
                "abuse_type" => "phishing",
                "signal_type" => "domain name",
                "predictive" => false,
                "confidence_score" => 100,
                "extra_data" => json_encode([
                    "taxonomy_keys" => ["test"],
                    "name" => "Bob",
                    "age" => 32,
                ]),
            ],
            [
                "signal" => "clark.gov.uk",
                "report_date" => date("Y-m-d H:i:s"),
                "abuse_type" => "phishing",
                "signal_type" => "hostname",
                "predictive" => false,
                "confidence_score" => 0,
                "extra_data" => json_encode([
                    "taxonomy_keys" => ["test"],
                    "name" => "Clark",
                    "age" => 77,
                ]),
            ],
        ];

        $expectedData = $data;

        $validationErrors = $validator->validateUpdateData($data, UpdatableDatasource::UPDATE_MODE_ADD);
        $this->assertEquals($expectedData, $data);
        $this->assertEquals([], $validationErrors);
    }

    public function testSignalDataReturnedWithNoValidationErrorsForValidatorConfiguredWithMultipleValidateableExtraDataField() {

        $combinedTaxonomySchema = [
            [
                "name" => "name",
                "required" => true,
                "alphanumeric" => true,
                "maxLength" => 10
            ],
            [
                "name" => "age",
                "required" => true,
                "numeric" => true,
                "range" => [0, 100]
            ]
        ];

        $validatableSchemasService = $this->createMock(ValidatableTaxonomyService::class);
        $validatableSchemasService
            ->expects($this->exactly(3))
            ->method("getCombinedValidatableTaxonomySchema")
            ->with(["test1", "test2"])
            ->willReturn($combinedTaxonomySchema);

        $validator = new DatasourceDataValidator(
            [
                new DatasourceUpdateField("signal", "Signal", null, Field::TYPE_STRING, true),
                new DatasourceUpdateField("report_date", "Report Date", null, Field::TYPE_DATE_TIME, true),
                new DatasourceUpdateField("abuse_type", "Abuse Type", null, Field::TYPE_STRING, true),
                new DatasourceUpdateField("signal_type", "Signal Type", null, Field::TYPE_STRING),
                new DatasourceUpdateField("predictive", "Predictive", null, Field::TYPE_BOOLEAN),
                new DatasourceUpdateField("confidence_score", "Confidence Score", null, Field::TYPE_INTEGER),
                new DatasourceUpdateField("extra_data", "Extra Data", null, Field::TYPE_JSON)
            ],
            $validatableSchemasService
        );

        $data = [
            [
                "signal" => "https://www.alice.org",
                "report_date" => date("Y-m-d H:i:s"),
                "abuse_type" => "malware",
                "signal_type" => "url",
                "predictive" => true,
                "confidence_score" => 50,
                "extra_data" => json_encode([
                    "taxonomy_keys" => ["test1", "test2"],
                    "name" => "Alice",
                    "age" => 25,
                ]),
            ],
            [
                "signal" => "bob.com",
                "report_date" => date("Y-m-d H:i:s"),
                "abuse_type" => "phishing",
                "signal_type" => "domain name",
                "predictive" => false,
                "confidence_score" => 100,
                "extra_data" => json_encode([
                    "taxonomy_keys" => ["test1", "test2"],
                    "name" => "Bob",
                    "age" => 32,
                ]),
            ],
            [
                "signal" => "clark.gov.uk",
                "report_date" => date("Y-m-d H:i:s"),
                "abuse_type" => "phishing",
                "signal_type" => "hostname",
                "predictive" => false,
                "confidence_score" => 0,
                "extra_data" => json_encode([
                    "taxonomy_keys" => ["test1", "test2"],
                    "name" => "Clark",
                    "age" => 77,
                ]),
            ],
        ];

        $expectedData = $data;

        $validationErrors = $validator->validateUpdateData($data, UpdatableDatasource::UPDATE_MODE_ADD);
        $this->assertEquals($expectedData, $data);
        $this->assertEquals([], $validationErrors);
    }

    public function testValidationErrorsReturnedWithSignalDataForValidatorConfiguredWithValidateableExtraDataField() {

        $combinedTaxonomySchema = [
            [
                "name" => "name",
                "required" => true,
                "alphanumeric" => true,
                "maxLength" => 10
            ],
            [
                "name" => "age",
                "required" => true,
                "numeric" => true,
                "range" => [0, 100]
            ]
        ];

        $validatableSchemasService = $this->createMock(ValidatableTaxonomyService::class);
        $validatableSchemasService
            ->expects($this->exactly(3))
            ->method("getCombinedValidatableTaxonomySchema")
            ->with(["test"])
            ->willReturn($combinedTaxonomySchema);

        $validator = new DatasourceDataValidator(
            [
                new DatasourceUpdateField("signal", "Signal", null, Field::TYPE_STRING, true),
                new DatasourceUpdateField("report_date", "Report Date", null, Field::TYPE_DATE_TIME, true),
                new DatasourceUpdateField("abuse_type", "Abuse Type", null, Field::TYPE_STRING, true),
                new DatasourceUpdateField("signal_type", "Signal Type", null, Field::TYPE_STRING),
                new DatasourceUpdateField("predictive", "Predictive", null, Field::TYPE_BOOLEAN),
                new DatasourceUpdateField("confidence_score", "Confidence Score", null, Field::TYPE_INTEGER),
                new DatasourceUpdateField("extra_data", "Extra Data", null, Field::TYPE_JSON)
            ],
            $validatableSchemasService
        );

        $data = [
            [
                "signal" => "https://www.alice.org",
                "report_date" => date("Y-m-d H:i:s"),
                "abuse_type" => "malware",
                "signal_type" => "url",
                "predictive" => true,
                "confidence_score" => 50,
                "extra_data" => json_encode([
                    "taxonomy_keys" => ["test"],
                    "name" => "Alice",
                    "age" => -1, // bad age
                ]),
            ],
            [
                "signal" => "bob.com",
                "report_date" => date("Y-m-d H:i:s"),
                "abuse_type" => "phishing",
                "signal_type" => "domain name",
                "predictive" => false,
                "confidence_score" => 100,
                "extra_data" => json_encode([
                    "taxonomy_keys" => ["test"],
                    // missing name
                    "age" => 32,
                ]),
            ],
            [
                "signal" => "clark.gov.uk",
                "report_date" => date("Y-m-d H:i:s"),
                "abuse_type" => "phishing",
                "signal_type" => "hostname",
                "predictive" => false,
                "confidence_score" => 0,
                "extra_data" => json_encode([
                    "taxonomy_keys" => ["test"],
                    "name" => "ReallyLongName", // bad name
                    "age" => "seventy-seven", // bad age
                ]),
            ],
        ];

        $expectedData = $data;

        $validationErrors = $validator->validateUpdateData($data, UpdatableDatasource::UPDATE_MODE_ADD);
        $this->assertEquals($expectedData, $data);
        $this->assertEquals(
            [
                new DatasourceUpdateResultItemValidationErrors(
                    0,
                    [
                        "extra_data" => [
                            "age" => [
                                "numeric" => "Value must be numeric",
                                "range" => "Value must be between 0 and 100"
                            ]
                        ]
                    ]
                ),
                new DatasourceUpdateResultItemValidationErrors(
                    1,
                    [
                        "extra_data" => [
                            "name" => [
                               "required" =>"This field is required"
                            ]
                        ]
                    ]
                ),
                new DatasourceUpdateResultItemValidationErrors(
                    2,
                    [
                        "extra_data" => [
                            "age" => [
                                "numeric" => "Value must be numeric",
                                "range" => "Value must be between 0 and 100",
                            ],
                            "name" => [
                                "maxLength" => "Value must be no greater than 10 characters",
                            ]
                        ]
                    ]
                ),
            ],
            $validationErrors
        );
    }

    public function testRegularFieldAndTaxonomyErrorsAreReturnedTogether() {

        $combinedTaxonomySchema = [
            [
                "name" => "age",
                "required" => true,
                "numeric" => true,
                "range" => [0, 100]
            ]
        ];

        $validatableSchemasService = $this->createMock(ValidatableTaxonomyService::class);

        $validatableSchemasService->expects($this->once())
            ->method("getCombinedValidatableTaxonomySchema")
            ->with(["test"])
            ->willReturn($combinedTaxonomySchema);

        $validator = new DatasourceDataValidator([
            new DatasourceUpdateField("signal", "Signal", null, Field::TYPE_STRING, true),
            new DatasourceUpdateField("extra_data", "Extra Data", null, Field::TYPE_JSON)
        ], $validatableSchemasService);

        $data = [[
            "signal" => null,
            "extra_data" => json_encode([
                "taxonomy_keys" => ["test"],
                "age" => "not numeric"
            ])
        ]];

        $expectedData = $data;

        $validationErrors = $validator->validateUpdateData(
            $data,
            UpdatableDatasource::UPDATE_MODE_ADD
        );

        $this->assertEquals($expectedData, $data);
        $this->assertCount(1, $validationErrors);

        // Both regular field validation and extra_data validation should be present.
        $this->assertEquals(
            [
                new DatasourceUpdateResultItemValidationErrors(
                    0,
                    [
                        "signal" => "Value required for signal as it is a key field",
                        "extra_data" => [
                            "age" => [
                                "numeric" => "Value must be numeric",
                                "range" => "Value must be between 0 and 100"
                            ]
                        ]
                    ]
                ),
            ],
            $validationErrors
        );
    }

    public function testReturnsErrorForSignalDataWithValidatableExtraDataFieldWhereTaxonomyKeyIsInvalid() {

        $validatableSchemasService = $this->createMock(ValidatableTaxonomyService::class);
        $validatableSchemasService
            ->method("getCombinedValidatableTaxonomySchema")
            ->with(["doesNotExist"])
            ->willThrowException(new ObjectNotFoundException("ValidatableTaxonomy", "doesNotExist"));

        $validator = new DatasourceDataValidator(
            [
                new DatasourceUpdateField("signal", "Signal", null, Field::TYPE_STRING, true),
                new DatasourceUpdateField("report_date", "Report Date", null, Field::TYPE_DATE_TIME, true),
                new DatasourceUpdateField("abuse_type", "Abuse Type", null, Field::TYPE_STRING, true),
                new DatasourceUpdateField("signal_type", "Signal Type", null, Field::TYPE_STRING),
                new DatasourceUpdateField("predictive", "Predictive", null, Field::TYPE_BOOLEAN),
                new DatasourceUpdateField("confidence_score", "Confidence Score", null, Field::TYPE_INTEGER),
                new DatasourceUpdateField("extra_data", "Extra Data", null, Field::TYPE_JSON)
            ],
            $validatableSchemasService
        );

        $data = [
            [
                "signal" => "https://www.alice.org",
                "report_date" => date("Y-m-d H:i:s"),
                "abuse_type" => "malware",
                "signal_type" => "url",
                "predictive" => true,
                "confidence_score" => 50,
                "extra_data" => json_encode([
                    "taxonomy_keys" => ["doesNotExist"], // invalid taxonomy key
                    "name" => "Alice",
                    "age" => 25,
                ]),
            ]
        ];

        $expectedData = $data;

        $validationErrors = $validator->validateUpdateData($data, UpdatableDatasource::UPDATE_MODE_ADD);
        $this->assertEquals($expectedData, $data);
        $this->assertEquals(
            [
                new DatasourceUpdateResultItemValidationErrors(
                    0,
                    [
                        "extra_data" => [
                            "taxonomy_keys" => "Taxonomy keys contain invalid keys"
                        ]
                    ]
                ),
            ],
            $validationErrors
        );
    }

    public function testReturnsErrorForSignalDataWithValidatableExtraDataFieldWhereTaxonomyKeysAreEmpty() {

        $validatableSchemasService = $this->createMock(ValidatableTaxonomyService::class);
        $validatableSchemasService
            ->method("getCombinedValidatableTaxonomySchema")
            ->with(["doesNotExist"])
            ->willThrowException(new ObjectNotFoundException("ValidatableTaxonomy", "doesNotExist"));

        $validator = new DatasourceDataValidator(
            [
                new DatasourceUpdateField("signal", "Signal", null, Field::TYPE_STRING, true),
                new DatasourceUpdateField("report_date", "Report Date", null, Field::TYPE_DATE_TIME, true),
                new DatasourceUpdateField("abuse_type", "Abuse Type", null, Field::TYPE_STRING, true),
                new DatasourceUpdateField("signal_type", "Signal Type", null, Field::TYPE_STRING),
                new DatasourceUpdateField("predictive", "Predictive", null, Field::TYPE_BOOLEAN),
                new DatasourceUpdateField("confidence_score", "Confidence Score", null, Field::TYPE_INTEGER),
                new DatasourceUpdateField("extra_data", "Extra Data", null, Field::TYPE_JSON)
            ],
            $validatableSchemasService
        );

        $data = [
            [
                "signal" => "https://www.alice.org",
                "report_date" => date("Y-m-d H:i:s"),
                "abuse_type" => "malware",
                "signal_type" => "url",
                "predictive" => true,
                "confidence_score" => 50,
                "extra_data" => json_encode([
                    "taxonomy_keys" => [], // no taxonomy keys
                    "name" => "Alice",
                    "age" => 25,
                ]),
            ]
        ];

        $expectedData = $data;

        $validationErrors = $validator->validateUpdateData($data, UpdatableDatasource::UPDATE_MODE_ADD);
        $this->assertEquals($expectedData, $data);
        $this->assertEquals(
            [
                new DatasourceUpdateResultItemValidationErrors(
                    0,
                    [
                        "extra_data" => [
                            "taxonomy_keys" => "Taxonomy keys cannot be empty"
                        ]
                    ]
                ),
            ],
            $validationErrors
        );
    }

    public function testReturnsErrorForSignalDataWithValidatableExtraDataFieldWhereTaxonomyKeysAreNotAnArray() {

        $validatableSchemasService = $this->createMock(ValidatableTaxonomyService::class);
        $validatableSchemasService
            ->method("getCombinedValidatableTaxonomySchema")
            ->with(["doesNotExist"])
            ->willThrowException(new ObjectNotFoundException("ValidatableTaxonomy", "doesNotExist"));

        $validator = new DatasourceDataValidator(
            [
                new DatasourceUpdateField("signal", "Signal", null, Field::TYPE_STRING, true),
                new DatasourceUpdateField("report_date", "Report Date", null, Field::TYPE_DATE_TIME, true),
                new DatasourceUpdateField("abuse_type", "Abuse Type", null, Field::TYPE_STRING, true),
                new DatasourceUpdateField("signal_type", "Signal Type", null, Field::TYPE_STRING),
                new DatasourceUpdateField("predictive", "Predictive", null, Field::TYPE_BOOLEAN),
                new DatasourceUpdateField("confidence_score", "Confidence Score", null, Field::TYPE_INTEGER),
                new DatasourceUpdateField("extra_data", "Extra Data", null, Field::TYPE_JSON)
            ],
            $validatableSchemasService
        );

        $data = [
            [
                "signal" => "https://www.alice.org",
                "report_date" => date("Y-m-d H:i:s"),
                "abuse_type" => "malware",
                "signal_type" => "url",
                "predictive" => true,
                "confidence_score" => 50,
                "extra_data" => json_encode([
                    "taxonomy_keys" => "doesNotExist", // keys not an array
                    "name" => "Alice",
                    "age" => 25,
                ]),
            ]
        ];

        $expectedData = $data;

        $validationErrors = $validator->validateUpdateData($data, UpdatableDatasource::UPDATE_MODE_ADD);
        $this->assertEquals($expectedData, $data);
        $this->assertEquals(
            [
                new DatasourceUpdateResultItemValidationErrors(
                    0,
                    [
                        "extra_data" => [
                            "taxonomy_keys" => "Taxonomy keys must be an array"
                        ]
                    ]
                ),
            ],
            $validationErrors
        );
    }

}