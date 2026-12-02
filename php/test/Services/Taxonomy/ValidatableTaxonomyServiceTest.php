<?php

namespace Kinintel\Test\Services\Taxonomy;

use Exception;
use Kinintel\Services\Taxonomy\Exceptions\EmptyTaxonomySchemaException;
use Kinintel\Services\Taxonomy\Exceptions\InvalidTaxonomySchemaException;
use Kinintel\Services\Taxonomy\Exceptions\TaxonomyAlreadyExistsException;
use Kinintel\Services\Taxonomy\ValidatableTaxonomyService;
use Kinikit\Core\DependencyInjection\Container;
use Kinikit\Persistence\ORM\Exception\ObjectNotFoundException;
use Kinintel\TestBase;

include_once "autoloader.php";

class ValidatableTaxonomyServiceTest extends TestBase {

    private ValidatableTaxonomyService $validateableSchemaService;

    public function setUp(): void {
        $this->validateableSchemaService = Container::instance()->get(ValidatableTaxonomyService::class);
    }

    /**
     * @throws ObjectNotFoundException
     */
    public function tearDown(): void {

        $allSchemas = $this->validateableSchemaService->getAllValidatableTaxonomies();

        // delete all created taxonomy schemas
        foreach ($allSchemas as $schema) {
            $this->validateableSchemaService->removeValidatableTaxonomy($schema->getTaxonomyKey());
        }
    }

    // Validatable schemas creation tests

    /**
     * @throws Exception
     */
    public function testCanCreateAndRetrieveATaxonomySchemaWithANameValidationFieldValidator() {

        $schemaKey = $this->validateableSchemaService->createValidatableTaxonomy(
            taxonomyKey: "nameValidationTest",
            taxonomyGroupId: 1,
            taxonomySchema: [
                [
                    "name" => "nameValidationTest",
                    "nameValidation" => true,
                ],
            ]
        );

        $this->assertEquals("nameValidationTest", $schemaKey);

        $schema = $this->validateableSchemaService->getValidatableTaxonomy("nameValidationTest");

        $this->assertEquals("nameValidationTest", $schema->getTaxonomyKey());
        $this->assertEquals(1, $schema->getTaxonomyGroupId());
        $this->assertEquals(
            [
                [
                    "name" => "nameValidationTest",
                    "nameValidation" => "true",
                ],
            ],
            $schema->getTaxonomySchema()
        );
    }

    /**
     * @throws Exception
     */
    public function testCanCreateAndRetrieveATaxonomySchemaWithANumericFieldValidator() {

        $schemaKey = $this->validateableSchemaService->createValidatableTaxonomy(
            taxonomyKey: "numericTest",
            taxonomyGroupId: 1,
            taxonomySchema: [
                [
                    "name" => "numericTest",
                    "numeric" => true
                ],
            ]
        );

        $this->assertEquals("numericTest", $schemaKey);

        $schema = $this->validateableSchemaService->getValidatableTaxonomy("numericTest");

        $this->assertEquals("numericTest", $schema->getTaxonomyKey());
        $this->assertEquals(1, $schema->getTaxonomyGroupId());
        $this->assertEquals(
            [
                [
                    "name" => "numericTest",
                    "numeric" => true
                ],
            ],
            $schema->getTaxonomySchema()
        );
    }

    /**
     * @throws Exception
     */
    public function testCanCreateAndRetrieveATaxonomySchemaWithAnAlphanumericFieldValidator() {

        $schemaKey = $this->validateableSchemaService->createValidatableTaxonomy(
            taxonomyKey: "alphanumericTest",
            taxonomyGroupId: 1,
            taxonomySchema: [
                [
                    "name" => "alphanumericTest",
                    "alphanumeric" => true
                ],
            ]
        );

        $this->assertEquals("alphanumericTest", $schemaKey);

        $schema = $this->validateableSchemaService->getValidatableTaxonomy("alphanumericTest");

        $this->assertEquals("alphanumericTest", $schema->getTaxonomyKey());
        $this->assertEquals(1, $schema->getTaxonomyGroupId());
        $this->assertEquals(
            [
                [
                    "name" => "alphanumericTest",
                    "alphanumeric" => true
                ],
            ],
            $schema->getTaxonomySchema()
        );
    }

    /**
     * @throws Exception
     */
    public function testCanCreateAndRetrieveATaxonomySchemaWithAMultipleFieldValidator() {

        $schemaKey = $this->validateableSchemaService->createValidatableTaxonomy(
            taxonomyKey: "multipleTest",
            taxonomyGroupId: 1,
            taxonomySchema: [
                [
                    "name" => "multipleTest",
                    "multiple" => true
                ],
            ]
        );

        $this->assertEquals("multipleTest", $schemaKey);

        $schema = $this->validateableSchemaService->getValidatableTaxonomy("multipleTest");

        $this->assertEquals("multipleTest", $schema->getTaxonomyKey());
        $this->assertEquals(1, $schema->getTaxonomyGroupId());
        $this->assertEquals(
            [
                [
                    "name" => "multipleTest",
                    "multiple" => true
                ],
            ],
            $schema->getTaxonomySchema()
        );
    }

    /**
     * @throws Exception
     */
    public function testCanCreateAndRetrieveATaxonomySchemaWithADateFieldValidator() {

        $schemaKey = $this->validateableSchemaService->createValidatableTaxonomy(
            taxonomyKey: "dateTest",
            taxonomyGroupId: 1,
            taxonomySchema: [
                [
                    "name" => "dateTest",
                    "date" => "Y-m-d"
                ],
            ]
        );

        $this->assertEquals("dateTest", $schemaKey);

        $schema = $this->validateableSchemaService->getValidatableTaxonomy("dateTest");

        $this->assertEquals("dateTest", $schema->getTaxonomyKey());
        $this->assertEquals(1, $schema->getTaxonomyGroupId());
        $this->assertEquals(
            [
                [
                    "name" => "dateTest",
                    "date" => "Y-m-d"
                ],
            ],
            $schema->getTaxonomySchema()
        );
    }

    /**
     * @throws Exception
     */
    public function testCanCreateAndRetrieveATaxonomySchemaWithAnEqualsFieldValidator() {

        $schemaKey = $this->validateableSchemaService->createValidatableTaxonomy(
            taxonomyKey: "equalsTest",
            taxonomyGroupId: 1,
            taxonomySchema: [
                [
                    "name" => "equalsTest",
                    "equals" => true
                ],
            ]
        );

        $this->assertEquals("equalsTest", $schemaKey);

        $schema = $this->validateableSchemaService->getValidatableTaxonomy("equalsTest");

        $this->assertEquals("equalsTest", $schema->getTaxonomyKey());
        $this->assertEquals(1, $schema->getTaxonomyGroupId());
        $this->assertEquals(
            [
                [
                    "name" => "equalsTest",
                    "equals" => true
                ],
            ],
            $schema->getTaxonomySchema()
        );
    }

    /**
     * @throws Exception
     */
    public function testCanCreateAndRetrieveATaxonomySchemaWithALengthFieldValidator() {

        $schemaKey = $this->validateableSchemaService->createValidatableTaxonomy(
            taxonomyKey: "lengthTest",
            taxonomyGroupId: 1,
            taxonomySchema: [
                [
                    "name" => "minLengthTest",
                    "minLength" => 10
                ],
                [
                    "name" => "maxLengthTest",
                    "maxLength" => 20
                ],
            ]
        );

        $this->assertEquals("lengthTest", $schemaKey);

        $schema = $this->validateableSchemaService->getValidatableTaxonomy("lengthTest");

        $this->assertEquals("lengthTest", $schema->getTaxonomyKey());
        $this->assertEquals(1, $schema->getTaxonomyGroupId());
        $this->assertEquals(
            [
                [
                    "name" => "minLengthTest",
                    "minLength" => 10
                ],
                [
                    "name" => "maxLengthTest",
                    "maxLength" => 20
                ],
            ],
            $schema->getTaxonomySchema()
        );
    }

    /**
     * @throws Exception
     */
    public function testCanCreateAndRetrieveATaxonomySchemaWithARangeFieldValidator() {

        $schemaKey = $this->validateableSchemaService->createValidatableTaxonomy(
            taxonomyKey: "rangeTest",
            taxonomyGroupId: 1,
            taxonomySchema: [
                [
                    "name" => "rangeTest",
                    "range" => [18, 65]
                ],
                [
                    "name" => "minRangeTest",
                    "min" => 18
                ],
                [
                    "name" => "maxRangeTest",
                    "max" => 65
                ]
            ]
        );

        $this->assertEquals("rangeTest", $schemaKey);

        $schema = $this->validateableSchemaService->getValidatableTaxonomy("rangeTest");

        $this->assertEquals("rangeTest", $schema->getTaxonomyKey());
        $this->assertEquals(1, $schema->getTaxonomyGroupId());
        $this->assertEquals(
            [
                [
                    "name" => "rangeTest",
                    "range" => [18, 65]
                ],
                [
                    "name" => "minRangeTest",
                    "min" => 18
                ],
                [
                    "name" => "maxRangeTest",
                    "max" => 65
                ]
            ],
            $schema->getTaxonomySchema()
        );
    }

    /**
     * @throws Exception
     */
    public function testCanCreateAndRetrieveATaxonomySchemaWithARegexpFieldValidator() {

        $schemaKey = $this->validateableSchemaService->createValidatableTaxonomy(
            taxonomyKey: "regexpTest",
            taxonomyGroupId: 1,
            taxonomySchema: [
                [
                    "name" => "regexpTest",
                    "regexp" => "[0-9a-z]"
                ],
                [
                    "name" => "regexpQuantifierTest",
                    "regexp" => "[0-9a-z]*"
                ]
            ]
        );

        $this->assertEquals("regexpTest", $schemaKey);

        $schema = $this->validateableSchemaService->getValidatableTaxonomy("regexpTest");

        $this->assertEquals("regexpTest", $schema->getTaxonomyKey());
        $this->assertEquals(1, $schema->getTaxonomyGroupId());
        $this->assertEquals(
            [
                [
                    "name" => "regexpTest",
                    "regexp" => "[0-9a-z]"
                ],
                [
                    "name" => "regexpQuantifierTest",
                    "regexp" => "[0-9a-z]*"
                ]
            ],
            $schema->getTaxonomySchema()
        );
    }

    /**
     * @throws Exception
     */
    public function testCanCreateAndRetrieveATaxonomySchemaWithARequiredEitherFieldValidator() {

        $schemaKey = $this->validateableSchemaService->createValidatableTaxonomy(
            taxonomyKey: "eitherTest",
            taxonomyGroupId: 1,
            taxonomySchema: [
                [
                    "name" => "eitherTest",
                    "requiredEither" => true
                ]
            ]
        );

        $this->assertEquals("eitherTest", $schemaKey);

        $schema = $this->validateableSchemaService->getValidatableTaxonomy("eitherTest");

        $this->assertEquals("eitherTest", $schema->getTaxonomyKey());
        $this->assertEquals(1, $schema->getTaxonomyGroupId());
        $this->assertEquals(
            [
                [
                    "name" => "eitherTest",
                    "requiredEither" => true
                ]
            ],
            $schema->getTaxonomySchema()
        );
    }

    /**
     * @throws Exception
     */
    public function testCanCreateAndRetrieveATaxonomySchemaWithARequiredFieldValidator() {

        $schemaKey = $this->validateableSchemaService->createValidatableTaxonomy(
            taxonomyKey: "requiredFieldTest",
            taxonomyGroupId: 1,
            taxonomySchema: [
                [
                    "name" => "requiredFieldTest",
                    "required" => true
                ]
            ]
        );

        $this->assertEquals("requiredFieldTest", $schemaKey);

        $schema = $this->validateableSchemaService->getValidatableTaxonomy("requiredFieldTest");

        $this->assertEquals("requiredFieldTest", $schema->getTaxonomyKey());
        $this->assertEquals(1, $schema->getTaxonomyGroupId());
        $this->assertEquals(
            [
                [
                    "name" => "requiredFieldTest",
                    "required" => true
                ]
            ],
            $schema->getTaxonomySchema()
        );
    }

    /**
     * @throws Exception
     */
    public function testCanCreateAndRetrieveATaxonomySchemaWithAValuesFieldValidator() {

        $schemaKey = $this->validateableSchemaService->createValidatableTaxonomy(
            taxonomyKey: "valuesTest",
            taxonomyGroupId: 1,
            taxonomySchema: [
                [
                    "name" => "valuesTest",
                    "values" => [
                        "red",
                        "blue",
                        "green"
                    ]
                ],
                [
                    "name" => "valuesStructuredTest",
                    "values" => [
                        ["label" => "Red", "value" => "red"],
                        ["label" => "Blue", "value" => "blue"]
                    ]
                ]
            ]
        );

        $this->assertEquals("valuesTest", $schemaKey);

        $schema = $this->validateableSchemaService->getValidatableTaxonomy("valuesTest");

        $this->assertEquals("valuesTest", $schema->getTaxonomyKey());
        $this->assertEquals(1, $schema->getTaxonomyGroupId());
        $this->assertEquals(
            [
                [
                    "name" => "valuesTest",
                    "values" => [
                        "red",
                        "blue",
                        "green"
                    ]
                ],
                [
                    "name" => "valuesStructuredTest",
                    "values" => [
                        ["label" => "Red", "value" => "red"],
                        ["label" => "Blue", "value" => "blue"]
                    ]
                ]
            ],
            $schema->getTaxonomySchema()
        );
    }

    /**
     * @throws Exception
     */
    public function testCanCreateAndRetrieveATaxonomySchemaWithAnItemTypeFieldValidator() {

        $schemaKey = $this->validateableSchemaService->createValidatableTaxonomy(
            taxonomyKey: "itemTypeTest",
            taxonomyGroupId: 1,
            taxonomySchema: [
                [
                    "name" => "itemTypeTest",
                    "itemType" => [
                        "ref" => "sub-item",
                        "fields" => [
                            [
                                "name" => "title",
                                "required" => true
                            ],
                            [
                                "name" => "subItems",
                                "required" => false,
                                "itemType" => "#sub-item"
                            ]
                        ]
                    ]
                ]
            ]
        );

        $this->assertEquals("itemTypeTest", $schemaKey);

        $schema = $this->validateableSchemaService->getValidatableTaxonomy("itemTypeTest");

        $this->assertEquals("itemTypeTest", $schema->getTaxonomyKey());
        $this->assertEquals(1, $schema->getTaxonomyGroupId());
        $this->assertEquals(
            [
                [
                    "name" => "itemTypeTest",
                    "itemType" => [
                        "ref" => "sub-item",
                        "fields" => [
                            [
                                "name" => "title",
                                "required" => true
                            ],
                            [
                                "name" => "subItems",
                                "required" => false,
                                "itemType" => "#sub-item"
                            ]
                        ]
                    ]
                ]
            ],
            $schema->getTaxonomySchema()
        );
    }

    /**
     * @throws Exception
     */
    public function testCanCreateAndRetrieveATaxonomySchemaWithSpecialCaseFieldValidators() {

        $schemaKey = $this->validateableSchemaService->createValidatableTaxonomy(
            taxonomyKey: "specialCaseTest",
            taxonomyGroupId: 1,
            taxonomySchema: [
                [
                    "name" => "emailTest",
                    "email" => true
                ],
                [
                    "name" => "passwordTest",
                    "password" => true
                ]
            ]
        );

        $this->assertEquals("specialCaseTest", $schemaKey);

        $schema = $this->validateableSchemaService->getValidatableTaxonomy("specialCaseTest");

        $this->assertEquals("specialCaseTest", $schema->getTaxonomyKey());
        $this->assertEquals(1, $schema->getTaxonomyGroupId());
        $this->assertEquals(
            [
                [
                    "name" => "emailTest",
                    "email" => true
                ],
                [
                    "name" => "passwordTest",
                    "password" => true
                ]
            ],
            $schema->getTaxonomySchema()
        );
    }

    /**
     * @throws Exception
     */
    public function testCanCreateAndRetrieveATaxonomySchemaWithAMixtureOfFieldValidators() {


        // use a schema with a mixture of field validators
        $validationDefinition = [
            [
                "name" => "id",
                "required" => true,
                "numeric" => true
            ],
            [
                "name" => "username",
                "required" => true,
                "alphanumeric" => true,
                "minLength" => 3
            ],
            [
                "name" => "name",
                "required" => true,
                "nameValidation" => true
            ],
            [
                "name" => "password",
                "regexp" => "[0-9a-z]*",
                "minLength" => 8,
                "maxLength" => 16
            ],
            [
                "name" => "confirmPassword",
                "equals" => "password"
            ],
            [
                "name" => "age",
                "range" => [
                    18,
                    65
                ]
            ],
            [
                "name" => "shoeSize",
                "min" => 3,
                "max" => 11
            ],
            [
                "name" => "emailAddress",
                "email" => true
            ],
            [
                "name" => "standardDate",
                "date" => true
            ],
            [
                "name" => "customDate",
                "date" => "d-m-Y"
            ],
            [
                "name" => "pickOne",
                "values" => [
                    "Green",
                    "Blue",
                    "Silk"
                ]
            ],
            [
                "name" => "pickOneStructured",
                "values" => [
                    [
                        "label" => "Green",
                        "value" => "green"
                    ],
                    [
                        "label" => "Blue",
                        "value" => "blue"
                    ],
                    [
                        "label" => "Silk",
                        "value" => "silk"
                    ]
                ]
            ],
            [
                "name" => "pickMany",
                "values" => [
                    "Green",
                    "Blue",
                    "Silk"
                ],
                "multiple" => true
            ],
            [
                "name" => "pickManyStructured",
                "values" => [
                    [
                        "label" => "Green",
                        "value" => "green"
                    ],
                    [
                        "label" => "Blue",
                        "value" => "blue"
                    ],
                    [
                        "label" => "Silk",
                         "value" => "silk"
                    ]
                ],
                "multiple" => true
            ],
            [
                "name" => "indexes",
                "multiple" => true,
                "numeric" => true
            ],
            [
                "name" => "subItems",
                "multiple" => true,
                "itemType" => [
                    "ref" => "sub-item",
                    "fields" => [
                        [
                            "name" => "title",
                            "required" => true
                        ],
                        [
                            "name" => "subItems",
                            "multiple" => true,
                            "itemType" => "#sub-item"
                        ]
                    ]
                ]
            ]
        ];

        $schemaKey = $this->validateableSchemaService->createValidatableTaxonomy(
            taxonomyKey: "mixtureTest",
            taxonomyGroupId: 1,
            taxonomySchema: $validationDefinition
        );

        $this->assertEquals("mixtureTest", $schemaKey);

        $schema = $this->validateableSchemaService->getValidatableTaxonomy("mixtureTest");

        $this->assertEquals("mixtureTest", $schema->getTaxonomyKey());
        $this->assertEquals(1, $schema->getTaxonomyGroupId());
        $this->assertEquals(
            $validationDefinition,
            $schema->getTaxonomySchema()
        );
    }

    // Saving taxonomies exception handling tests

    /**
     * @throws Exception
     */
    public function testSavingAnTaxonomySchemaWithAndExistingKeyThrowsAnException() {

        $this->validateableSchemaService->createValidatableTaxonomy(
            taxonomyKey: "existingKeyTest",
            taxonomyGroupId: 1,
            taxonomySchema: [
                [
                    "name" => "equalsTest",
                    "equals" => true
                ]
            ]
        );

        try {
            $this->validateableSchemaService->createValidatableTaxonomy(
                taxonomyKey: "existingKeyTest",
                taxonomyGroupId: 2,
                taxonomySchema: [
                    [
                        "name" => "dateTest",
                        "date" => "Y-m-d"
                    ]
                ]
            );
            $this->fail("Expected an exception to be thrown");
        } catch (TaxonomyAlreadyExistsException $e) {
            $this->assertEquals("Taxonomy with key existingKeyTest already exists", $e->getMessage());
        }

        // make sure it wasn't changed
        $taxonomy = $this->validateableSchemaService->getValidatableTaxonomy("existingKeyTest");

        $this->assertEquals("existingKeyTest", $taxonomy->getTaxonomyKey());
        $this->assertEquals(1, $taxonomy->getTaxonomyGroupId());
        $this->assertEquals(
            [
                [
                    "name" => "equalsTest",
                    "equals" => "true"
                ]
            ],
            $taxonomy->getTaxonomySchema()
        );
    }

    /**
     * @throws Exception
     */
    public function testSavingAnEmptyTaxonomySchemaThrowsAnException() {


        try {
            $this->validateableSchemaService->createValidatableTaxonomy(
                taxonomyKey: "emptySchemaTest",
                taxonomyGroupId: 1,
                taxonomySchema: []
            );
            $this->fail("Expected an exception to be thrown");
        } catch (EmptyTaxonomySchemaException $e) {
            $this->assertEquals("Taxonomy schema cannot be empty", $e->getMessage());
        }

        // make sure it wasn't created
        $this->expectException(ObjectNotFoundException::class);
        $this->validateableSchemaService->getValidatableTaxonomy("emptySchemaTest");
    }

    /**
     * @throws Exception
     */
    public function testSavingATaxonomySchemaWithANonListArrayThrowsAnException() {


        try {
            $this->validateableSchemaService->createValidatableTaxonomy(
                taxonomyKey: "nonListArrayTest",
                taxonomyGroupId: 1,
                taxonomySchema: [
                    "name" => "nonListArrayTest"
                ]
            );
            $this->fail("Expected an exception to be thrown");
        } catch (InvalidTaxonomySchemaException $e) {
            $this->assertEquals(
                "Invalid taxonomy schema at field '<root>': Expected a list of field items.",
                $e->getMessage()
            );
        }

        // make sure it wasn't created
        $this->expectException(ObjectNotFoundException::class);
        $this->validateableSchemaService->getValidatableTaxonomy("nonListArrayTest");
    }

    /**
     * @throws Exception
     */
    public function testSavingATaxonomySchemaWithANonArrayFieldDefinitionThrowsAnException() {


        try {
            $this->validateableSchemaService->createValidatableTaxonomy(
                taxonomyKey: "nonArrayFieldTest",
                taxonomyGroupId: 1,
                taxonomySchema: [
                    "not-a-field-array"
                ]
            );
            $this->fail("Expected an exception to be thrown");
        } catch (InvalidTaxonomySchemaException $e) {
            $this->assertEquals(
                "Invalid taxonomy schema at field '[0]': Expected a field definition array.",
                $e->getMessage()
            );
        }

        // make sure it wasn't created
        $this->expectException(ObjectNotFoundException::class);
        $this->validateableSchemaService->getValidatableTaxonomy("nonArrayFieldTest");
    }

    /**
     * @throws Exception
     */
    public function testSavingATaxonomySchemaWithNoNameFieldThrowsAnException() {


        try {
            $this->validateableSchemaService->createValidatableTaxonomy(
                taxonomyKey: "noNameTest",
                taxonomyGroupId: 1,
                taxonomySchema: [
                    [
                        "required" => true
                    ]
                ]
            );
            $this->fail("Expected an exception to be thrown");
        } catch (InvalidTaxonomySchemaException $e) {
            $this->assertEquals(
                "Invalid taxonomy schema at field '[0]': Missing field name.",
                $e->getMessage()
            );
        }

        // make sure it wasn't created
        $this->expectException(ObjectNotFoundException::class);
        $this->validateableSchemaService->getValidatableTaxonomy("noNameTest");
    }

    /**
     * @throws Exception
     */
    public function testSavingATaxonomySchemaWithAnEmptyNameFieldThrowsAnException() {


        try {
            $this->validateableSchemaService->createValidatableTaxonomy(
                taxonomyKey: "emptyNameTest",
                taxonomyGroupId: 1,
                taxonomySchema: [
                    [
                        "name" => "",
                        "required" => true
                    ]
                ]
            );
            $this->fail("Expected an exception to be thrown");
        } catch (InvalidTaxonomySchemaException $e) {
            $this->assertEquals(
                "Invalid taxonomy schema at field '[0]': Field name must be a non-empty string.",
                $e->getMessage()
            );
        }

        // make sure it wasn't created
        $this->expectException(ObjectNotFoundException::class);
        $this->validateableSchemaService->getValidatableTaxonomy("emptyNameTest");
    }

    /**
     * @throws Exception
     */
    public function testSavingATaxonomySchemaWithANonStringNameFieldThrowsAnException() {

        try {
            $this->validateableSchemaService->createValidatableTaxonomy(
                taxonomyKey: "nonStringNameTest",
                taxonomyGroupId: 1,
                taxonomySchema: [
                    [
                        "name" => 123,
                        "required" => true
                    ]
                ]
            );
            $this->fail("Expected an exception to be thrown");
        } catch (InvalidTaxonomySchemaException $e) {
            $this->assertEquals(
                "Invalid taxonomy schema at field '[0]': Field name must be a non-empty string.",
                $e->getMessage()
            );
        }

        $this->expectException(ObjectNotFoundException::class);
        $this->validateableSchemaService->getValidatableTaxonomy("nonStringNameTest");
    }

    /**
     * @throws Exception
     */
    public function testSavingATaxonomySchemaWithDuplicateNameFieldsThrowsAnException() {


        try {
            $this->validateableSchemaService->createValidatableTaxonomy(
                taxonomyKey: "duplicateFieldsTest",
                taxonomyGroupId: 1,
                taxonomySchema: [
                    [
                        "name" => "duplicateFieldsTest",
                        "equals" => true,
                    ],
                    [
                        "name" => "duplicateFieldsTest",
                        "equals" => true,
                    ]
                ]
            );
            $this->fail("Expected an exception to be thrown");
        } catch (InvalidTaxonomySchemaException $e) {
            $this->assertEquals(
                "Invalid taxonomy schema at field 'duplicateFieldsTest': Duplicate field name.",
                $e->getMessage()
            );
        }

        // make sure it wasn't created
        $this->expectException(ObjectNotFoundException::class);
        $this->validateableSchemaService->getValidatableTaxonomy("duplicateFieldsTest");
    }

    /**
     * @throws Exception
     */
    public function testSavingATaxonomySchemaWithAMisconfiguredMultipleFieldThrowsAnException() {


        try {
            $this->validateableSchemaService->createValidatableTaxonomy(
                taxonomyKey: "misconfiguredMultipleTest",
                taxonomyGroupId: 1,
                taxonomySchema: [
                    [
                        "name" => "misconfiguredMultipleTest",
                        "multiple" => "bad",
                    ]
                ]
            );
            $this->fail("Expected an exception to be thrown");
        } catch (InvalidTaxonomySchemaException $e) {
            $this->assertEquals(
                "Invalid taxonomy schema at field 'misconfiguredMultipleTest': 'multiple' must be boolean.",
                $e->getMessage()
            );
        }

        // make sure it wasn't created
        $this->expectException(ObjectNotFoundException::class);
        $this->validateableSchemaService->getValidatableTaxonomy("misconfiguredMultipleTest");
    }

    /**
     * @throws Exception
     */
    public function testSavingATaxonomySchemaWithANonStringFieldNameThrowsAnException() {


        try {
            $this->validateableSchemaService->createValidatableTaxonomy(
                taxonomyKey: "nonStringFieldNameTest",
                taxonomyGroupId: 1,
                taxonomySchema: [
                    [
                        "name" => "nonStringFieldNameTest",
                        123 => "bad",
                    ]
                ]
            );
            $this->fail("Expected an exception to be thrown");
        } catch (InvalidTaxonomySchemaException $e) {
            $this->assertEquals(
                "Invalid taxonomy schema at field 'nonStringFieldNameTest': Validator keys must be strings.",
                $e->getMessage()
            );
        }

        // make sure it wasn't created
        $this->expectException(ObjectNotFoundException::class);
        $this->validateableSchemaService->getValidatableTaxonomy("nonStringFieldNameTest");
    }

    /**
     * @throws Exception
     */
    public function testSavingATaxonomySchemaWithAnInvalidItemTypeReferenceFormatThrowsAnException() {

        try {
            $this->validateableSchemaService->createValidatableTaxonomy(
                taxonomyKey: "invalidItemTypeReferenceFormatTest",
                taxonomyGroupId: 1,
                taxonomySchema: [
                    [
                        "name" => "child",
                        "itemType" => "child"
                    ]
                ]
            );
            $this->fail("Expected an exception to be thrown");
        } catch (InvalidTaxonomySchemaException $e) {
            $this->assertEquals(
                "Invalid taxonomy schema at 'child' [itemType]: Reference must use '#name' format.",
                $e->getMessage()
            );
        }

        $this->expectException(ObjectNotFoundException::class);
        $this->validateableSchemaService->getValidatableTaxonomy("invalidItemTypeReferenceFormatTest");
    }

    /**
     * @throws Exception
     */
    public function testSavingATaxonomySchemaWithAnEmptyItemTypeReferenceThrowsAnException() {

        try {
            $this->validateableSchemaService->createValidatableTaxonomy(
                taxonomyKey: "emptyItemTypeReferenceTest",
                taxonomyGroupId: 1,
                taxonomySchema: [
                    [
                        "name" => "child",
                        "itemType" => "# "
                    ]
                ]
            );
            $this->fail("Expected an exception to be thrown");
        } catch (InvalidTaxonomySchemaException $e) {
            $this->assertEquals(
                "Invalid taxonomy schema at field 'child' [itemType]: Reference name is empty.",
                $e->getMessage()
            );
        }

        $this->expectException(ObjectNotFoundException::class);
        $this->validateableSchemaService->getValidatableTaxonomy("emptyItemTypeReferenceTest");
    }

    /**
     * @throws Exception
     */
    public function testSavingATaxonomySchemaWithAnUndefinedItemTypeReferenceThrowsAnException() {

        try {
            $this->validateableSchemaService->createValidatableTaxonomy(
                taxonomyKey: "undefinedItemTypeReferenceTest",
                taxonomyGroupId: 1,
                taxonomySchema: [
                    [
                        "name" => "child",
                        "itemType" => "#undefined"
                    ]
                ]
            );
            $this->fail("Expected an exception to be thrown");
        } catch (InvalidTaxonomySchemaException $e) {
            $this->assertEquals(
                "Invalid taxonomy schema at field 'child' [itemType]: Undefined itemType reference '#undefined'.",
                $e->getMessage()
            );
        }

        $this->expectException(ObjectNotFoundException::class);
        $this->validateableSchemaService->getValidatableTaxonomy("undefinedItemTypeReferenceTest");
    }

    /**
     * @throws Exception
     */
    public function testSavingATaxonomySchemaWithAnInvalidItemTypeFieldThrowsAnException() {


        try {
            $this->validateableSchemaService->createValidatableTaxonomy(
                taxonomyKey: "invalidItemTypeTest",
                taxonomyGroupId: 1,
                taxonomySchema: [
                    [
                        "name" => "invalidItemTypeTest",
                        "itemType" => [
                            "fields" => "badFields"
                        ],
                    ],
                ]
            );
            $this->fail("Expected an exception to be thrown");
        } catch (InvalidTaxonomySchemaException $e) {
            $this->assertEquals(
                "Invalid taxonomy schema at field 'invalidItemTypeTest' [itemType]: Expected itemType 'fields' to be a list.",
                $e->getMessage()
            );
        }

        // make sure it wasn't created
        $this->expectException(ObjectNotFoundException::class);
        $this->validateableSchemaService->getValidatableTaxonomy("invalidItemTypeTest");
    }

    /**
     * @throws Exception
     */
    public function testSavingATaxonomySchemaWithUnknownItemTypeFieldThrowsAnException() {


        try {
            $this->validateableSchemaService->createValidatableTaxonomy(
                taxonomyKey: "unknownItemTypeFieldsTest",
                taxonomyGroupId: 1,
                taxonomySchema: [
                    [
                        "name" => "unknownItemTypeFieldsTest",
                        "itemType" => [
                            "unknown" => "badFields",
                            "fields" => [
                                ["name" => "hello"]
                            ]
                        ],
                    ],
                ]
            );
            $this->fail("Expected an exception to be thrown");
        } catch (InvalidTaxonomySchemaException $e) {
            $this->assertEquals(
                "Invalid taxonomy schema at field 'unknownItemTypeFieldsTest' [itemType]: Unsupported itemType property 'unknown'.",
                $e->getMessage()
            );
        }

        // make sure it wasn't created
        $this->expectException(ObjectNotFoundException::class);
        $this->validateableSchemaService->getValidatableTaxonomy("unknownItemTypeFieldsTest");
    }

    /**
     * @throws Exception
     */
    public function testSavingATaxonomySchemaWithAnUnknownFieldThrowsAnException() {


        try {
            $this->validateableSchemaService->createValidatableTaxonomy(
                taxonomyKey: "unknownValidatorTest",
                taxonomyGroupId: 1,
                taxonomySchema: [
                    [
                        "name" => "unknownValidatorTest",
                        "unknownValidator" => true
                    ]
                ]
            );
            $this->fail("Expected an exception to be thrown");
        } catch (InvalidTaxonomySchemaException $e) {
            $this->assertEquals(
                "Invalid taxonomy schema at field 'unknownValidatorTest' [unknownValidator]: Unknown field validator key.",
                $e->getMessage()
            );
        }

        // make sure it wasn't created
        $this->expectException(ObjectNotFoundException::class);
        $this->validateableSchemaService->getValidatableTaxonomy("unknownValidatorTest");
    }

    /**
     * @throws Exception
     */
    public function testSavingATaxonomySchemaWithAnInvalidRangeThrowsAnException() {


        try {
            $this->validateableSchemaService->createValidatableTaxonomy(
                taxonomyKey: "invalidRangeTest",
                taxonomyGroupId: 1,
                taxonomySchema: [
                    [
                        "name" => "invalidRangeTest",
                        "range" => ["bad", "range"]
                    ]
                ]
            );
            $this->fail("Expected an exception to be thrown");
        } catch (InvalidTaxonomySchemaException $e) {
            $this->assertEquals(
                "Invalid taxonomy schema at field 'invalidRangeTest' [range]: Invalid validator configuration.",
                $e->getMessage()
            );
        }

        // make sure it wasn't created
        $this->expectException(ObjectNotFoundException::class);
        $this->validateableSchemaService->getValidatableTaxonomy("invalidRangeTest");
    }

    public function testRetrievingANonExistentTaxonomyThrowsAnException() {

        $this->expectException(ObjectNotFoundException::class);

        $this->validateableSchemaService->getValidatableTaxonomy("nonExistentTest");
    }

    // Group ID tests

    /**
     * @throws Exception
     */
    public function testCanRetrieveAllTaxonomySchemasForAGroupId() {

        $this->validateableSchemaService->createValidatableTaxonomy(
            taxonomyKey: "groupIdTest",
            taxonomyGroupId: 1,
            taxonomySchema: [
                [
                    "name" => "groupTest",
                    "required" => true
                ]
            ]
        );
        $this->validateableSchemaService->createValidatableTaxonomy(
            taxonomyKey: "groupIdTest2",
            taxonomyGroupId: 1,
            taxonomySchema: [
                [
                    "name" => "groupTest",
                    "required" => true
                ]
            ]
        );
        $this->validateableSchemaService->createValidatableTaxonomy(
            taxonomyKey: "groupIdTest3",
            taxonomyGroupId: 2,
            taxonomySchema: [
                [
                    "name" => "groupTest",
                    "required" => true
                ]
            ]
        );

        // get all schemas for group id 1
        $schemas = $this->validateableSchemaService->getValidatableTaxonomiesForGroupId(1);

        $this->assertCount(2, $schemas);
        $this->assertEquals("groupIdTest", $schemas[0]->getTaxonomyKey());
        $this->assertEquals("groupIdTest2", $schemas[1]->getTaxonomyKey());

        // get all schemas for group id 2
        $schemas = $this->validateableSchemaService->getValidatableTaxonomiesForGroupId(2);

        $this->assertCount(1, $schemas);
        $this->assertEquals("groupIdTest3", $schemas[0]->getTaxonomyKey());
    }

    // Validatable schema deletion tests

    /**
     * @throws Exception
     */
    public function testCanDeleteATaxonomySchema() {

        $this->validateableSchemaService->createValidatableTaxonomy(
            taxonomyKey: "deleteTest",
            taxonomyGroupId: 1,
            taxonomySchema: [
                [
                    "name" => "deleteTest",
                    "required" => true
                ]
            ]
        );

        $this->validateableSchemaService->removeValidatableTaxonomy("deleteTest");

        // make sure it was removed
        $this->expectException(ObjectNotFoundException::class);
        $this->validateableSchemaService->getValidatableTaxonomy("deleteTest");
    }

    public function testCannotDeleteANonExistentTaxonomySchema() {

        $this->expectException(ObjectNotFoundException::class);
        $this->validateableSchemaService->removeValidatableTaxonomy("nonExistentDeleteTest");
    }

}