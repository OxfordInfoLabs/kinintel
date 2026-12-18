<?php

namespace Kinintel\Test\Services\Taxonomy;

use Exception;
use Kinikit\Core\Validation\Validator;
use Kinintel\Services\Taxonomy\Exceptions\EmptyTaxonomySchemaException;
use Kinintel\Services\Taxonomy\Exceptions\InvalidDataFormatForTaxonomyValidationException;
use Kinintel\Services\Taxonomy\Exceptions\InvalidTaxonomySchemaException;
use Kinintel\Services\Taxonomy\Exceptions\TaxonomyAlreadyExistsException;
use Kinintel\Services\Taxonomy\Exceptions\TaxonomySchemaCollisionException;
use Kinintel\Services\Taxonomy\ValidatableTaxonomyService;
use Kinikit\Persistence\ORM\Exception\ObjectNotFoundException;
use Kinintel\TestBase;
use stdClass;

include_once "autoloader.php";

class ValidatableTaxonomyServiceTest extends TestBase {

    private ValidatableTaxonomyService $validateableSchemaService;
    private Validator $validator;
    private array $createdTaxonomyKeys = [];

    public function setUp(): void {

        $this->validator = $this->createMock(Validator::class);

        $supportedKeys = [
            'required', 'requiredEither', 'regexp', 'equals',
            'minLength', 'maxLength', 'min', 'max', 'range',
            'numeric', 'alphanumeric', 'name', 'email', 'date',
            'values', 'password'
        ];

        $this->validator->method('getValidator')
            ->willReturnCallback(function ($key) use ($supportedKeys) {
                return in_array($key, $supportedKeys, true)
                    ? new stdClass()
                    : null;
            });

        $this->validateableSchemaService = new ValidatableTaxonomyService(
            $this->validator
        );

        $this->createdTaxonomyKeys = [];
    }

    /**
     * @throws ObjectNotFoundException
     */
    public function tearDown(): void {

        // delete all created taxonomy schemas
        foreach ($this->createdTaxonomyKeys as $taxonomyKey) {
            $this->validateableSchemaService->removeValidatableTaxonomy($taxonomyKey);
        }
    }

    // Validatable schemas creation tests

    /**
     * @throws Exception
     */
    public function testCanCreateAndRetrieveATaxonomySchemaWithANameValidationFieldValidator() {

        $schemaKey = $this->validateableSchemaService->createValidatableTaxonomy(
            taxonomyKey: "nameValidationTest",
            taxonomySchema: [
                [
                    "name" => "nameValidationTest",
                    "nameValidation" => true,
                ],
            ]
        );

        $this->createdTaxonomyKeys[] = $schemaKey;

        $this->assertEquals("nameValidationTest", $schemaKey);

        $schema = $this->validateableSchemaService->getValidatableTaxonomy("nameValidationTest");

        $this->assertEquals("nameValidationTest", $schema->getTaxonomyKey());
        $this->assertEquals(null, $schema->getTaxonomyGroupId());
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
            taxonomySchema: [
                [
                    "name" => "numericTest",
                    "numeric" => true
                ],
            ]
        );

        $this->createdTaxonomyKeys[] = $schemaKey;

        $this->assertEquals("numericTest", $schemaKey);

        $schema = $this->validateableSchemaService->getValidatableTaxonomy("numericTest");

        $this->assertEquals("numericTest", $schema->getTaxonomyKey());
        $this->assertEquals(null, $schema->getTaxonomyGroupId());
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
            taxonomySchema: [
                [
                    "name" => "alphanumericTest",
                    "alphanumeric" => true
                ],
            ]
        );

        $this->createdTaxonomyKeys[] = $schemaKey;

        $this->assertEquals("alphanumericTest", $schemaKey);

        $schema = $this->validateableSchemaService->getValidatableTaxonomy("alphanumericTest");

        $this->assertEquals("alphanumericTest", $schema->getTaxonomyKey());
        $this->assertEquals(null, $schema->getTaxonomyGroupId());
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
            taxonomySchema: [
                [
                    "name" => "multipleTest",
                    "multiple" => true
                ],
            ]
        );

        $this->createdTaxonomyKeys[] = $schemaKey;

        $this->assertEquals("multipleTest", $schemaKey);

        $schema = $this->validateableSchemaService->getValidatableTaxonomy("multipleTest");

        $this->assertEquals("multipleTest", $schema->getTaxonomyKey());
        $this->assertEquals(null, $schema->getTaxonomyGroupId());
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
            taxonomySchema: [
                [
                    "name" => "dateTest",
                    "date" => "Y-m-d"
                ],
            ]
        );

        $this->createdTaxonomyKeys[] = $schemaKey;

        $this->assertEquals("dateTest", $schemaKey);

        $schema = $this->validateableSchemaService->getValidatableTaxonomy("dateTest");

        $this->assertEquals("dateTest", $schema->getTaxonomyKey());
        $this->assertEquals(null, $schema->getTaxonomyGroupId());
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
            taxonomySchema: [
                [
                    "name" => "equalsTest",
                    "equals" => true
                ],
            ]
        );

        $this->createdTaxonomyKeys[] = $schemaKey;

        $this->assertEquals("equalsTest", $schemaKey);

        $schema = $this->validateableSchemaService->getValidatableTaxonomy("equalsTest");

        $this->assertEquals("equalsTest", $schema->getTaxonomyKey());
        $this->assertEquals(null, $schema->getTaxonomyGroupId());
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

        $this->createdTaxonomyKeys[] = $schemaKey;

        $this->assertEquals("lengthTest", $schemaKey);

        $schema = $this->validateableSchemaService->getValidatableTaxonomy("lengthTest");

        $this->assertEquals("lengthTest", $schema->getTaxonomyKey());
        $this->assertEquals(null, $schema->getTaxonomyGroupId());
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

        $this->createdTaxonomyKeys[] = $schemaKey;

        $this->assertEquals("rangeTest", $schemaKey);

        $schema = $this->validateableSchemaService->getValidatableTaxonomy("rangeTest");

        $this->assertEquals("rangeTest", $schema->getTaxonomyKey());
        $this->assertEquals(null, $schema->getTaxonomyGroupId());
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

        $this->createdTaxonomyKeys[] = $schemaKey;

        $this->assertEquals("regexpTest", $schemaKey);

        $schema = $this->validateableSchemaService->getValidatableTaxonomy("regexpTest");

        $this->assertEquals("regexpTest", $schema->getTaxonomyKey());
        $this->assertEquals(null, $schema->getTaxonomyGroupId());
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
            taxonomySchema: [
                [
                    "name" => "eitherTest",
                    "requiredEither" => true
                ]
            ]
        );

        $this->createdTaxonomyKeys[] = $schemaKey;

        $this->assertEquals("eitherTest", $schemaKey);

        $schema = $this->validateableSchemaService->getValidatableTaxonomy("eitherTest");

        $this->assertEquals("eitherTest", $schema->getTaxonomyKey());
        $this->assertEquals(null, $schema->getTaxonomyGroupId());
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
            taxonomySchema: [
                [
                    "name" => "requiredFieldTest",
                    "required" => true
                ]
            ]
        );

        $this->createdTaxonomyKeys[] = $schemaKey;

        $this->assertEquals("requiredFieldTest", $schemaKey);

        $schema = $this->validateableSchemaService->getValidatableTaxonomy("requiredFieldTest");

        $this->assertEquals("requiredFieldTest", $schema->getTaxonomyKey());
        $this->assertEquals(null, $schema->getTaxonomyGroupId());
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

        $this->createdTaxonomyKeys[] = $schemaKey;

        $this->assertEquals("valuesTest", $schemaKey);

        $schema = $this->validateableSchemaService->getValidatableTaxonomy("valuesTest");

        $this->assertEquals("valuesTest", $schema->getTaxonomyKey());
        $this->assertEquals(null, $schema->getTaxonomyGroupId());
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

        $this->createdTaxonomyKeys[] = $schemaKey;

        $this->assertEquals("itemTypeTest", $schemaKey);

        $schema = $this->validateableSchemaService->getValidatableTaxonomy("itemTypeTest");

        $this->assertEquals("itemTypeTest", $schema->getTaxonomyKey());
        $this->assertEquals(null, $schema->getTaxonomyGroupId());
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
    public function testCanCreateAndRetrieveATaxonomySchemaReferencingAPreciouslyDefinedItemType() {

        $schemaKey = $this->validateableSchemaService->createValidatableTaxonomy(
            taxonomyKey: "itemTypeReferenceTest",
            taxonomySchema: [
                [
                    "name" => "items",
                    "itemType" => [
                        "ref" => "item",
                        "fields" => [
                            [
                                "name" => "title",
                                "required" => true
                            ]
                        ]
                    ]
                ],
                [
                    "name" => "anotherItem",
                    "itemType" => "#item"
                ]
            ]
        );

        $this->createdTaxonomyKeys[] = $schemaKey;

        $this->assertEquals("itemTypeReferenceTest", $schemaKey);

        $schema = $this->validateableSchemaService->getValidatableTaxonomy("itemTypeReferenceTest");

        $this->assertEquals("itemTypeReferenceTest", $schema->getTaxonomyKey());
        $this->assertEquals(null, $schema->getTaxonomyGroupId());
        $this->assertEquals(
            [
                [
                    "name" => "items",
                    "itemType" => [
                        "ref" => "item",
                        "fields" => [
                            [
                                "name" => "title",
                                "required" => true
                            ]
                        ]
                    ]
                ],
                [
                    "name" => "anotherItem",
                    "itemType" => "#item"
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

        $this->createdTaxonomyKeys[] = $schemaKey;

        $this->assertEquals("specialCaseTest", $schemaKey);

        $schema = $this->validateableSchemaService->getValidatableTaxonomy("specialCaseTest");

        $this->assertEquals("specialCaseTest", $schema->getTaxonomyKey());
        $this->assertEquals(null, $schema->getTaxonomyGroupId());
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
            taxonomySchema: $validationDefinition
        );

        $this->createdTaxonomyKeys[] = $schemaKey;

        $this->assertEquals("mixtureTest", $schemaKey);

        $schema = $this->validateableSchemaService->getValidatableTaxonomy("mixtureTest");

        $this->assertEquals("mixtureTest", $schema->getTaxonomyKey());
        $this->assertEquals(null, $schema->getTaxonomyGroupId());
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

        $schemaKey = $this->validateableSchemaService->createValidatableTaxonomy(
            taxonomyKey: "existingKeyTest",
            taxonomySchema: [
                [
                    "name" => "equalsTest",
                    "equals" => true
                ]
            ]
        );

        $this->createdTaxonomyKeys[] = $schemaKey;

        try {
            $this->validateableSchemaService->createValidatableTaxonomy(
                taxonomyKey: "existingKeyTest",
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
        $this->assertEquals(null, $taxonomy->getTaxonomyGroupId());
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
                taxonomySchema: [
                    "name" => "nonListArrayTest"
                ]
            );
            $this->fail("Expected an exception to be thrown");
        } catch (InvalidTaxonomySchemaException $e) {
            $this->assertEquals(
                "Invalid taxonomy schema: Expected a list of field items.",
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
                "Invalid taxonomy schema at field 'child' [itemType]: Reference must use '#name' format.",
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
    public function testSavingATaxonomySchemaWithDuplicateItemTypeReferenceFieldThrowsAnException() {

        try {
            $this->validateableSchemaService->createValidatableTaxonomy(
                taxonomyKey: "duplicateItemTypeReferenceTest",
                taxonomySchema: [
                    [
                        "name" => "firstChild",
                        "itemType" => [
                            "ref" => "sub-item",
                            "fields" => []
                        ],
                    ],
                    [
                        "name" => "secondChild",
                        "itemType" => [
                            "ref" => "sub-item",
                            "fields" => []
                        ],
                    ],
                ]
            );
            $this->fail("Expected an exception to be thrown");
        } catch (InvalidTaxonomySchemaException $e) {
            $this->assertEquals(
                "Invalid taxonomy schema at field 'secondChild' [itemType]: Duplicate itemType reference 'sub-item'.",
                $e->getMessage()
            );
        }

        // make sure it wasn't created
        $this->expectException(ObjectNotFoundException::class);
        $this->validateableSchemaService->getValidatableTaxonomy("duplicateItemTypeReferenceTest");
    }

    /**
     * @throws Exception
     */
    public function testSavingATaxonomySchemaWithInvalidNestedItemTypeFieldThrowsAnException() {

        try {
            $this->validateableSchemaService->createValidatableTaxonomy(
                taxonomyKey: "invalidNestedItemTypeTest",
                taxonomySchema: [
                    [
                        "name" => "parent",
                        "itemType" => [
                            "fields" => [
                                [
                                    "name" => "child",
                                    "unknownValidator" => true
                                ]
                            ]
                        ],
                    ],
                ]
            );
            $this->fail("Expected an exception to be thrown");
        } catch (InvalidTaxonomySchemaException $e) {
            $this->assertEquals(
                "Invalid taxonomy schema at field 'parent.child' [unknownValidator]: Unknown field validator key.",
                $e->getMessage()
            );
        }

        // make sure it wasn't created
        $this->expectException(ObjectNotFoundException::class);
        $this->validateableSchemaService->getValidatableTaxonomy("invalidNestedItemTypeTest");
    }

    /**
     * @throws Exception
     */
    public function testSavingATaxonomySchemaWithDuplicateNestedItemTypeFieldThrowsAnException() {

        try {
            $this->validateableSchemaService->createValidatableTaxonomy(
                taxonomyKey: "duplicateNestedItemTypeTest",
                taxonomySchema: [
                    [
                        "name" => "parent",
                        "itemType" => [
                            "fields" => [
                                [
                                    "name" => "child",
                                    "required" => true
                                ],
                                [
                                    "name" => "child",
                                    "numeric" => true
                                ],
                            ]
                        ],
                    ],
                ]
            );
            $this->fail("Expected an exception to be thrown");
        } catch (InvalidTaxonomySchemaException $e) {
            $this->assertEquals(
                "Invalid taxonomy schema at field 'parent.child': Duplicate field name.",
                $e->getMessage()
            );
        }

        // make sure it wasn't created
        $this->expectException(ObjectNotFoundException::class);
        $this->validateableSchemaService->getValidatableTaxonomy("duplicateNestedItemTypeTest");
    }

    /**
     * @throws Exception
     */
    public function testSavingATaxonomySchemaWithAnUnknownFieldThrowsAnException() {

        try {
            $this->validateableSchemaService->createValidatableTaxonomy(
                taxonomyKey: "unknownValidatorTest",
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
    public function testSavingATaxonomySchemaWithAnInvalidRangeFieldThrowsAnException() {

        try {
            $this->validateableSchemaService->createValidatableTaxonomy(
                taxonomyKey: "invalidRangeTest1",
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

        try {
            $this->validateableSchemaService->createValidatableTaxonomy(
                taxonomyKey: "invalidRangeTest2",
                taxonomySchema: [
                    [
                        "name" => "invalidRangeTest",
                        "range" => [100, 50]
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

        // make sure they weren't created
        try {
            $this->validateableSchemaService->getValidatableTaxonomy("invalidRangeTest1");
            $this->fail("Expected an exception to be thrown");
        } catch (ObjectNotFoundException) {}

        try {
            $this->validateableSchemaService->getValidatableTaxonomy("invalidRangeTest2");
            $this->fail("Expected an exception to be thrown");
        } catch (ObjectNotFoundException) {}
    }


    /**
     * @throws Exception
     */
    public function testSavingATaxonomySchemaWithAnInvalidMinOrMaxFieldThrowsAnException() {

        try {
            $this->validateableSchemaService->createValidatableTaxonomy(
                taxonomyKey: "invalidMinTest",
                taxonomySchema: [
                    [
                        "name" => "invalidMinTest",
                        "min" => "bad"
                    ]
                ]
            );
            $this->fail("Expected an exception to be thrown");
        } catch (InvalidTaxonomySchemaException $e) {
            $this->assertEquals(
                "Invalid taxonomy schema at field 'invalidMinTest' [min]: Invalid validator configuration.",
                $e->getMessage()
            );
        }

        try {
            $this->validateableSchemaService->createValidatableTaxonomy(
                taxonomyKey: "invalidMaxTest",
                taxonomySchema: [
                    [
                        "name" => "invalidMaxTest",
                        "max" => "bad"
                    ]
                ]
            );
            $this->fail("Expected an exception to be thrown");
        } catch (InvalidTaxonomySchemaException $e) {
            $this->assertEquals(
                "Invalid taxonomy schema at field 'invalidMaxTest' [max]: Invalid validator configuration.",
                $e->getMessage()
            );
        }

        // make sure they weren't created
        try {
            $this->validateableSchemaService->getValidatableTaxonomy("invalidMinTest");
            $this->fail("Expected an exception to be thrown");
        } catch (ObjectNotFoundException) {}

        try {
            $this->validateableSchemaService->getValidatableTaxonomy("invalidMaxTest");
            $this->fail("Expected an exception to be thrown");
        } catch (ObjectNotFoundException) {}
    }

    /**
     * @throws Exception
     */
    public function testSavingATaxonomySchemaWithAnInvalidRegexpFieldThrowsAnException() {

        try {
            $this->validateableSchemaService->createValidatableTaxonomy(
                taxonomyKey: "invalidRegexpTest",
                taxonomySchema: [
                    [
                        "name" => "invalidRegexpTest",
                        "regexp" => 123
                    ]
                ]
            );
            $this->fail("Expected an exception to be thrown");
        } catch (InvalidTaxonomySchemaException $e) {
            $this->assertEquals(
                "Invalid taxonomy schema at field 'invalidRegexpTest' [regexp]: Invalid validator configuration.",
                $e->getMessage()
            );
        }

        // make sure it wasn't created
        $this->expectException(ObjectNotFoundException::class);
        $this->validateableSchemaService->getValidatableTaxonomy("invalidRegexpTest");
    }

    /**
     * @throws Exception
     */
    public function testSavingATaxonomySchemaWithAnInvalidValuesFieldThrowsAnException() {

        try {
            $this->validateableSchemaService->createValidatableTaxonomy(
                taxonomyKey: "invalidValuesTest1",
                taxonomySchema: [
                    [
                        "name" => "invalidValuesTest",
                        "values" => [
                            ["label" => "Red"],
                            ["label" => "Blue"],
                            ["label" => "Green"]
                        ]
                    ]
                ]
            );
            $this->fail("Expected an exception to be thrown");
        } catch (InvalidTaxonomySchemaException $e) {
            $this->assertEquals(
                "Invalid taxonomy schema at field 'invalidValuesTest' [values]: Invalid validator configuration.",
                $e->getMessage()
            );
        }

        try {
            $this->validateableSchemaService->createValidatableTaxonomy(
                taxonomyKey: "invalidValuesTest2",
                taxonomySchema: [
                    [
                        "name" => "invalidValuesTest",
                        "values" => [
                            ["label" => "invalid"],
                            "value" => "valid"
                        ]
                    ]
                ]
            );
            $this->fail("Expected an exception to be thrown");
        } catch (InvalidTaxonomySchemaException $e) {
            $this->assertEquals(
                "Invalid taxonomy schema at field 'invalidValuesTest' [values]: Invalid validator configuration.",
                $e->getMessage()
            );
        }

        // make sure they weren't created
        try {
            $this->validateableSchemaService->getValidatableTaxonomy("invalidValuesTest1");
            $this->fail("Expected an exception to be thrown");
        } catch (ObjectNotFoundException) {}

        try {
            $this->validateableSchemaService->getValidatableTaxonomy("invalidValuesTest2");
            $this->fail("Expected an exception to be thrown");
        } catch (ObjectNotFoundException) {}

    }

    /**
     * @throws Exception
     */
    public function testSavingATaxonomySchemaWithAnInvalidRequiredEitherFieldThrowsAnException() {

        try {
            $this->validateableSchemaService->createValidatableTaxonomy(
                taxonomyKey: "invalidRequiredEitherTest1",
                taxonomySchema: [
                    [
                        "name" => "invalidRequiredEitherTest",
                        "requiredEither" => []
                    ]
                ]
            );
            $this->fail("Expected an exception to be thrown");
        } catch (InvalidTaxonomySchemaException $e) {
            $this->assertEquals(
                "Invalid taxonomy schema at field 'invalidRequiredEitherTest' [requiredEither]: Invalid validator configuration.",
                $e->getMessage()
            );
        }

        try {
            $this->validateableSchemaService->createValidatableTaxonomy(
                taxonomyKey: "invalidRequiredEitherTest2",
                taxonomySchema: [
                    [
                        "name" => "invalidRequiredEitherTest",
                        "requiredEither" => [
                            ["name", ""]
                        ]
                    ]
                ]
            );
            $this->fail("Expected an exception to be thrown");
        } catch (InvalidTaxonomySchemaException $e) {
            $this->assertEquals(
                "Invalid taxonomy schema at field 'invalidRequiredEitherTest' [requiredEither]: Invalid validator configuration.",
                $e->getMessage()
            );
        }

        try {
            $this->validateableSchemaService->createValidatableTaxonomy(
                taxonomyKey: "invalidRequiredEitherTest3",
                taxonomySchema: [
                    [
                        "name" => "invalidRequiredEitherTest",
                        "requiredEither" => [
                            ["name", 123]
                        ]
                    ]
                ]
            );
            $this->fail("Expected an exception to be thrown");
        } catch (InvalidTaxonomySchemaException $e) {
            $this->assertEquals(
                "Invalid taxonomy schema at field 'invalidRequiredEitherTest' [requiredEither]: Invalid validator configuration.",
                $e->getMessage()
            );
        }

        // make sure they weren't created
        try{
            $this->validateableSchemaService->getValidatableTaxonomy("invalidRequiredEitherTest1");
            $this->fail("Expected an exception to be thrown");
        } catch (ObjectNotFoundException) {}

        try{
            $this->validateableSchemaService->getValidatableTaxonomy("invalidRequiredEitherTest2");
            $this->fail("Expected an exception to be thrown");
        } catch (ObjectNotFoundException) {}

        try{
            $this->validateableSchemaService->getValidatableTaxonomy("invalidRequiredEitherTest3");
            $this->fail("Expected an exception to be thrown");
        } catch (ObjectNotFoundException) {}
    }

    // Validate Array Against Validatable Taxonomies test

    /**
     * @throws Exception
     */
    public function testCanValidateDataArrayAgainstSingleValidatableTaxonomy() {

        $schemaKey = $this->validateableSchemaService->createValidatableTaxonomy(
            taxonomyKey: "validateDataArrayTaxonomyTest",
            taxonomySchema: [
                [
                    "name" => "test",
                    "required" => true
                ]
            ]
        );

        $this->createdTaxonomyKeys[] = $schemaKey;

        $this->assertEquals("validateDataArrayTaxonomyTest", $schemaKey);

        $dataArray = [
            "test" => "hello"
        ];

        $expectedSchema = [
            [
                "name" => "test",
                "required" => true
            ]
        ];

        $this->validator
            ->expects($this->once())
            ->method("validateArray")
            ->with($dataArray, $expectedSchema)
            ->willReturn([]);

        // validate against an expected data array
        $results = $this->validateableSchemaService->validateArrayAgainstValidatableTaxonomies(
            dataArray: $dataArray,
            taxonomyKeys: [$schemaKey]
        );

        // should be empty if no errors are found
        $this->assertEmpty($results);
    }

    /**
     * @throws Exception
     */
    public function testCanValidateDataArrayAgainstMultipleValidatableTaxonomies() {

        $schemaKey1 = $this->validateableSchemaService->createValidatableTaxonomy(
            taxonomyKey: "multipleValidateTaxonomyTest1",
            taxonomySchema: [
                [
                    "name" => "test",
                    "required" => true
                ]
            ]
        );

        $this->assertEquals("multipleValidateTaxonomyTest1", $schemaKey1);

        $schemaKey2 = $this->validateableSchemaService->createValidatableTaxonomy(
            taxonomyKey: "multipleValidateTaxonomyTest2",
            taxonomySchema: [
                [
                    "name" => "anotherTest",
                    "required" => true
                ]
            ]
        );

        $this->createdTaxonomyKeys[] = $schemaKey1;
        $this->createdTaxonomyKeys[] = $schemaKey2;

        $this->assertEquals("multipleValidateTaxonomyTest2", $schemaKey2);

        $dataArray = [
            "test" => "hello",
            "anotherTest" => 123
        ];

        $expectedSchema = [
            [
                "name" => "test",
                "required" => true
            ],
            [
                "name" => "anotherTest",
                "required" => true
            ]
        ];

        $this->validator
            ->expects($this->once())
            ->method("validateArray")
            ->with($dataArray, $expectedSchema)
            ->willReturn([]);


        // validate against an expected data array
        $results = $this->validateableSchemaService->validateArrayAgainstValidatableTaxonomies(
            dataArray: $dataArray,
            taxonomyKeys: [$schemaKey1, $schemaKey2]
        );

        // should be empty if no errors are found
        $this->assertEmpty($results);
    }

    /**
     * @throws Exception
     */
    public function testValidatingInvalidDataArrayAgainstValidatableTaxonomiesProducesErrors() {

        $schemaKey = $this->validateableSchemaService->createValidatableTaxonomy(
            taxonomyKey: "validateInvalidDataArrayTaxonomyTest",
            taxonomySchema: [
                [
                    "name" => "test",
                    "required" => true,
                    "numeric" => true
                ]
            ]
        );

        $this->createdTaxonomyKeys[] = $schemaKey;

        $this->assertEquals("validateInvalidDataArrayTaxonomyTest", $schemaKey);

        $dataArray = [
            "test" => "invalid"
        ];

        $expectedSchema = [
            [
                "name" => "test",
                "required" => true,
                "numeric" => true
            ]
        ];

        // Simulate the errors returned by the validator
        $expectedErrors = [
            "test" => [
                "numeric" => "Value must be numeric"
            ]
        ];

        $this->validator
            ->expects($this->once())
            ->method('validateArray')
            ->with($dataArray, $expectedSchema)
            ->willReturn($expectedErrors);

        $results = $this->validateableSchemaService->validateArrayAgainstValidatableTaxonomies(
            dataArray: $dataArray,
            taxonomyKeys: [$schemaKey]
        );

        // The service should return the validator's errors unchanged
        $this->assertSame($expectedErrors, $results);
    }

    /**
     * @throws Exception
     */
    public function testValidatingInvalidDataAcrossMultipleFieldsReturnsAllValidationErrors() {

        $schemaKey = $this->validateableSchemaService->createValidatableTaxonomy(
            taxonomyKey: "validateMultipleInvalidFieldsTest",
            taxonomySchema: [
                [
                    "name" => "age",
                    "numeric" => true
                ],
                [
                    "name" => "email",
                    "email" => true
                ],
                [
                    "name" => "username",
                    "minLength" => 5
                ]
            ]
        );

        $this->createdTaxonomyKeys[] = $schemaKey;

        $this->assertEquals("validateMultipleInvalidFieldsTest", $schemaKey);

        $dataArray = [
            "age" => "invalid",
            "email" => "invalid",
            "username" => "a"
        ];

        $expectedSchema = [
            [
                "name" => "age",
                "numeric" => true
            ],
            [
                "name" => "email",
                "email" => true
            ],
            [
                "name" => "username",
                "minLength" => 5
            ]
        ];

        // Simulate the errors returned by the validator
        $expectedErrors = [
            "age" => [
                "numeric" => "Value must be numeric"
            ],
            "email" => [
                "email" => "Invalid email address"
            ],
            "username" => [
                "minLength" => "Value is too short"
            ]
        ];

        $this->validator
            ->expects($this->once())
            ->method('validateArray')
            ->with($dataArray, $expectedSchema)
            ->willReturn($expectedErrors);

        $results = $this->validateableSchemaService->validateArrayAgainstValidatableTaxonomies(
            dataArray: $dataArray,
            taxonomyKeys: [$schemaKey]
        );

        // The service should return the validator's errors unchanged
        $this->assertSame($expectedErrors, $results);
    }

    /**
     * @throws Exception
     */
    public function testCannotValidateMultipleDataArrayItemsAtOnceAgainstValidatableTaxonomies() {

        $schemaKey = $this->validateableSchemaService->createValidatableTaxonomy(
            taxonomyKey: "validateDataArrayTaxonomyTest",
            taxonomySchema: [
                [
                    "name" => "test",
                    "required" => true
                ]
            ]
        );

        $this->createdTaxonomyKeys[] = $schemaKey;

        $this->assertEquals("validateDataArrayTaxonomyTest", $schemaKey);

        $dataArray = [
            ["test" => "hello"],
            ["test" => "world"],
            ["test" => "!"]
        ];

        $this->validator
            ->expects($this->never())
            ->method("validateArray");

        $this->expectException(InvalidDataFormatForTaxonomyValidationException::class);

        // validate against an expected data array
        $this->validateableSchemaService->validateArrayAgainstValidatableTaxonomies(
            dataArray: $dataArray,
            taxonomyKeys: [$schemaKey]
        );
    }

    // Retrieval Tests

    /**
     * @throws Exception
     */
    public function testCanGetTheCombinedSchemaOfMultipleTaxonomyObjects() {

        $schemaKey1 = $this->validateableSchemaService->createValidatableTaxonomy(
            taxonomyKey: "combinedSchemaTest1",
            taxonomySchema: [
                [
                    "name" => "test1",
                    "required" => true
                ]
            ]
        );

        $schemaKey2 = $this->validateableSchemaService->createValidatableTaxonomy(
            taxonomyKey: "combinedSchemaTest2",
            taxonomySchema: [
                [
                    "name" => "test2",
                    "required" => true
                ]
            ],
        );

        $this->createdTaxonomyKeys[] = $schemaKey1;
        $this->createdTaxonomyKeys[] = $schemaKey2;

        $combinedSchema = $this->validateableSchemaService->getCombinedValidatableTaxonomySchema(
            [$schemaKey1, $schemaKey2]
        );

        $this->assertEquals(
            [
                [
                    "name" => "test1",
                    "required" => true
                ],
                [
                    "name" => "test2",
                    "required" => true
                ]
            ],
            $combinedSchema
        );
    }

    /**
     * @throws Exception
     */
    public function testCanGetTheCombinedSchemaOfMultipleTaxonomyObjectsReferencingTheSameNameField() {

        $schemaKey1 = $this->validateableSchemaService->createValidatableTaxonomy(
            taxonomyKey: "combinedSameNameFieldSchemaTest1",
            taxonomySchema: [
                [
                    "name" => "test1",
                    "numeric" => true
                ]
            ]
        );

        $schemaKey2 = $this->validateableSchemaService->createValidatableTaxonomy(
            taxonomyKey: "combinedSameNameFieldSchemaTest2",
            taxonomySchema: [
                [
                    "name" => "test1",
                    "required" => true
                ]
            ],
        );

        $this->createdTaxonomyKeys[] = $schemaKey1;
        $this->createdTaxonomyKeys[] = $schemaKey2;

        $combinedSchema = $this->validateableSchemaService->getCombinedValidatableTaxonomySchema(
            [$schemaKey1, $schemaKey2]
        );

        $this->assertEquals(
            [
                [
                    "name" => "test1",
                    "numeric" => true,
                    "required" => true
                ]
            ],
            $combinedSchema
        );
    }

    /**
     * @throws Exception
     */
    public function testThrowsAnExceptionWhenADirectCollisionOccursWhenRetrievingCombinedSchema() {

        $schemaKey1 = $this->validateableSchemaService->createValidatableTaxonomy(
            taxonomyKey: "combinedSchemaCollisionTest1",
            taxonomySchema: [
                [
                    "name" => "test1",
                    "required" => true,
                    "numeric" => true
                ]
            ]
        );

        $schemaKey2 = $this->validateableSchemaService->createValidatableTaxonomy(
            taxonomyKey: "combinedSchemaCollisionTest2",
            taxonomySchema: [
                [
                    "name" => "test1",
                    "required" => false // direct collision
                ]
            ],
        );

        $this->createdTaxonomyKeys[] = $schemaKey1;
        $this->createdTaxonomyKeys[] = $schemaKey2;

        $this->expectException(TaxonomySchemaCollisionException::class);
        $this->expectExceptionMessage("Taxonomy schema collision: field 'test1' for validator 'required'");
        $this->validateableSchemaService->getCombinedValidatableTaxonomySchema(
            [$schemaKey1, $schemaKey2]
        );
    }

    /**
     * @throws Exception
     */
    public function testCanCombineTaxonomySchemasWithIdenticalValidatorDefinitions() {

        $schemaKey1 = $this->validateableSchemaService->createValidatableTaxonomy(
            taxonomyKey: "combinedIdenticalTest1",
            taxonomySchema: [
                [
                    "name" => "test1",
                    "numeric" => true
                ]
            ]
        );

        $schemaKey2 = $this->validateableSchemaService->createValidatableTaxonomy(
            taxonomyKey: "combinedIdenticalTest2",
            taxonomySchema: [
                [
                    "name" => "test1",
                    "numeric" => true
                ]
            ],
        );

        $this->createdTaxonomyKeys[] = $schemaKey1;
        $this->createdTaxonomyKeys[] = $schemaKey2;

        $combinedSchema = $this->validateableSchemaService->getCombinedValidatableTaxonomySchema(
            [$schemaKey1, $schemaKey2]
        );

        $this->assertEquals(
            [
                [
                    "name" => "test1",
                    "numeric" => true,
                ]
            ],
            $combinedSchema
        );
    }

    public function testRetrievingANonExistentTaxonomyThrowsAnException() {

        $this->expectException(ObjectNotFoundException::class);
        $this->validateableSchemaService->getValidatableTaxonomy("nonExistentTest");
    }

    public function testRetrievingMultipleNonExistentTaxonomiesThrowsAnException() {

        $this->expectException(ObjectNotFoundException::class);
        $this->validateableSchemaService->getMultipleValidatableTaxonomies(
            ["nonExistentMultipleTest1", "nonExistentMultipleTest2"]
        );
    }

    /**
     * @throws Exception
     */
    public function testRetrievingMultipleExistentAndNonExistentTaxonomiesThrowsAnException() {

        $schemaKey = $this->validateableSchemaService->createValidatableTaxonomy(
            taxonomyKey:  "existentTest",
            taxonomySchema: [
                [
                    "name" => "existentTest",
                    "required" => true
                ]
            ]
        );

        $this->createdTaxonomyKeys[] = $schemaKey;

        $this->assertEquals("existentTest", $schemaKey);

        $this->expectException(ObjectNotFoundException::class);
        $this->validateableSchemaService->getMultipleValidatableTaxonomies(
            [$schemaKey, "nonExistentTest"]
        );
    }

    /**
     * @throws Exception
     */
    public function testCanRetrieveAllTaxonomySchemasForAGroupId() {

        $schemaKey1 = $this->validateableSchemaService->createValidatableTaxonomy(
            taxonomyKey: "groupIdTest",
            taxonomySchema: [
                [
                    "name" => "groupTest",
                    "required" => true
                ]
            ],
            taxonomyGroupId: 1,
        );
        $schemaKey2 = $this->validateableSchemaService->createValidatableTaxonomy(
            taxonomyKey: "groupIdTest2",
            taxonomySchema: [
                [
                    "name" => "groupTest",
                    "required" => true
                ]
            ],
            taxonomyGroupId: 1,
        );
        $schemaKey3 = $this->validateableSchemaService->createValidatableTaxonomy(
            taxonomyKey: "groupIdTest3",
            taxonomySchema: [
                [
                    "name" => "groupTest",
                    "required" => true
                ]
            ],
            taxonomyGroupId: 2,
        );

        $this->createdTaxonomyKeys[] = $schemaKey1;
        $this->createdTaxonomyKeys[] = $schemaKey2;
        $this->createdTaxonomyKeys[] = $schemaKey3;

        // get all schemas for group id 1
        $schemas = $this->validateableSchemaService->getValidatableTaxonomiesForGroupId(1);

        $this->assertCount(2, $schemas);
        $this->assertEquals($schemaKey1, $schemas[0]->getTaxonomyKey());
        $this->assertEquals($schemaKey2, $schemas[1]->getTaxonomyKey());

        // get all schemas for group id 2
        $schemas = $this->validateableSchemaService->getValidatableTaxonomiesForGroupId(2);

        $this->assertCount(1, $schemas);
        $this->assertEquals($schemaKey3, $schemas[0]->getTaxonomyKey());
    }

    /**
     * @throws Exception
     */
    public function testEmptyArrayReturnedForGroupIdWithNoValidatableTaxonomies() {

        // get all schemas for group id 1
        $schemas = $this->validateableSchemaService->getValidatableTaxonomiesForGroupId(1);

        $this->assertEmpty($schemas);
    }

    // Validatable schema deletion tests

    /**
     * @throws Exception
     */
    public function testCanDeleteATaxonomySchema() {

        $this->validateableSchemaService->createValidatableTaxonomy(
            taxonomyKey: "deleteTest",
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