<?php

namespace Kinintel\Test\Services\Taxonomy;

use Exception;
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

    public function tearDown(): void {

        $allSchemas = $this->validateableSchemaService->getAllValidatableTaxonomies();

        // delete all created taxonomy schemas
        foreach ($allSchemas as $schema) {
            $this->validateableSchemaService->removeValidatableTaxonomy($schema->getTaxonomyKey());
        }
    }

    /**
     * @throws Exception
     */
    public function testCanCreateAndRetrieveATaxonomySchemaWithANumericFieldValidator() {

        $schemaKey = $this->validateableSchemaService->createValidatableTaxonomy(
            taxonomyKey: "test",
            taxonomyGroupId: 1,
            taxonomySchema: [
                [
                    "name" => "numericTest",
                    "numeric" => true
                ],
            ]
        );

        $this->assertEquals("test", $schemaKey);

        $schema = $this->validateableSchemaService->getValidatableTaxonomy("test");

        $this->assertEquals("test", $schema->getTaxonomyKey());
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
            taxonomyKey: "test",
            taxonomyGroupId: 1,
            taxonomySchema: [
                [
                    "name" => "alphanumericTest",
                    "alphanumeric" => true
                ],
            ]
        );

        $this->assertEquals("test", $schemaKey);

        $schema = $this->validateableSchemaService->getValidatableTaxonomy("test");

        $this->assertEquals("test", $schema->getTaxonomyKey());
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
    public function testCanCreateAndRetrieveATaxonomySchemaWithADateFieldValidator() {

        $schemaKey = $this->validateableSchemaService->createValidatableTaxonomy(
            taxonomyKey: "test",
            taxonomyGroupId: 1,
            taxonomySchema: [
                [
                    "name" => "dateTest",
                    "date" => "Y-m-d"
                ],
            ]
        );

        $this->assertEquals("test", $schemaKey);

        $schema = $this->validateableSchemaService->getValidatableTaxonomy("test");

        $this->assertEquals("test", $schema->getTaxonomyKey());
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
            taxonomyKey: "test",
            taxonomyGroupId: 1,
            taxonomySchema: [
                [
                    "name" => "equalsTest",
                    "equals" => true
                ],
            ]
        );

        $this->assertEquals("test", $schemaKey);

        $schema = $this->validateableSchemaService->getValidatableTaxonomy("test");

        $this->assertEquals("test", $schema->getTaxonomyKey());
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
            taxonomyKey: "test",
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

        $this->assertEquals("test", $schemaKey);

        $schema = $this->validateableSchemaService->getValidatableTaxonomy("test");

        $this->assertEquals("test", $schema->getTaxonomyKey());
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
            taxonomyKey: "test",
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

        $this->assertEquals("test", $schemaKey);

        $schema = $this->validateableSchemaService->getValidatableTaxonomy("test");

        $this->assertEquals("test", $schema->getTaxonomyKey());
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
            taxonomyKey: "test",
            taxonomyGroupId: 1,
            taxonomySchema: [
                [
                    "name" => "regexpTest",
                    "regexp" => "[0-9a-z]"
                ]
            ]
        );

        $this->assertEquals("test", $schemaKey);

        $schema = $this->validateableSchemaService->getValidatableTaxonomy("test");

        $this->assertEquals("test", $schema->getTaxonomyKey());
        $this->assertEquals(1, $schema->getTaxonomyGroupId());
        $this->assertEquals(
            [
                [
                    "name" => "regexpTest",
                    "regexp" => "[0-9a-z]"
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
            taxonomyKey: "test",
            taxonomyGroupId: 1,
            taxonomySchema: [
                [
                    "name" => "eitherTest",
                    "requiredEither" => true
                ]
            ]
        );

        $this->assertEquals("test", $schemaKey);

        $schema = $this->validateableSchemaService->getValidatableTaxonomy("test");

        $this->assertEquals("test", $schema->getTaxonomyKey());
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
            taxonomyKey: "test",
            taxonomyGroupId: 1,
            taxonomySchema: [
                [
                    "name" => "fieldTest",
                    "required" => true
                ]
            ]
        );

        $this->assertEquals("test", $schemaKey);

        $schema = $this->validateableSchemaService->getValidatableTaxonomy("test");

        $this->assertEquals("test", $schema->getTaxonomyKey());
        $this->assertEquals(1, $schema->getTaxonomyGroupId());
        $this->assertEquals(
            [
                [
                    "name" => "fieldTest",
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
            taxonomyKey: "test",
            taxonomyGroupId: 1,
            taxonomySchema: [
                [
                    "name" => "valuesTest",
                    "values" => [
                        ["label" => "Red", "value" => "red"],
                        ["label" => "Blue", "value" => "blue"]
                    ]
                ]
            ]
        );

        $this->assertEquals("test", $schemaKey);

        $schema = $this->validateableSchemaService->getValidatableTaxonomy("test");

        $this->assertEquals("test", $schema->getTaxonomyKey());
        $this->assertEquals(1, $schema->getTaxonomyGroupId());
        $this->assertEquals(
            [
                [
                    "name" => "valuesTest",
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
    public function testCanCreateAndRetrieveATaxonomySchemaWithSpecialCaseFieldValidators() {

        $schemaKey = $this->validateableSchemaService->createValidatableTaxonomy(
            taxonomyKey: "test",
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

        $this->assertEquals("test", $schemaKey);

        $schema = $this->validateableSchemaService->getValidatableTaxonomy("test");

        $this->assertEquals("test", $schema->getTaxonomyKey());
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
    public function testSavingAnTaxonomySchemaWithAndExistingKeyThrowsAnException() {

        $this->validateableSchemaService->createValidatableTaxonomy(
            taxonomyKey: "testExisting",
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
                taxonomyKey: "testExisting",
                taxonomyGroupId: 2,
                taxonomySchema: [
                    [
                        "name" => "dateTest",
                        "date" => "Y-m-d"
                    ]
                ]
            );
            $this->fail("Expected an exception to be thrown");
        } catch (Exception $e) {
            $this->assertEquals("Taxonomy with key testExisting already exists", $e->getMessage());
        }

        // make sure it wasn't changed
        $taxonomy = $this->validateableSchemaService->getValidatableTaxonomy("testExisting");

        $this->assertEquals("testExisting", $taxonomy->getTaxonomyKey());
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

    public function testSavingAnEmptyTaxonomySchemaThrowsAnException() {


        try {
            $this->validateableSchemaService->createValidatableTaxonomy(
                taxonomyKey: "testEmpty",
                taxonomyGroupId: 1,
                taxonomySchema: []
            );
            $this->fail("Expected an exception to be thrown");
        } catch (Exception $e) {
            $this->assertEquals("Taxonomy schema cannot be empty", $e->getMessage());
        }

        // make sure it wasn't created
        $this->expectException(ObjectNotFoundException::class);
        $this->validateableSchemaService->getValidatableTaxonomy("testEmpty");
    }

    public function testSavingATaxonomySchemaWithNoFieldNameThrowsAnException() {


        try {
            $this->validateableSchemaService->createValidatableTaxonomy(
                taxonomyKey: "testNoName",
                taxonomyGroupId: 1,
                taxonomySchema: [
                    [
                        "required" => true
                    ]
                ]
            );
            $this->fail("Expected an exception to be thrown");
        } catch (Exception $e) {
            $this->assertEquals("Taxonomy schema provided is invalid", $e->getMessage());
        }

        // make sure it wasn't created
        $this->expectException(ObjectNotFoundException::class);
        $this->validateableSchemaService->getValidatableTaxonomy("testNoName");
    }

    public function testSavingATaxonomySchemaWithAnEmptyFieldNameThrowsAnException() {


        try {
            $this->validateableSchemaService->createValidatableTaxonomy(
                taxonomyKey: "testEmptyName",
                taxonomyGroupId: 1,
                taxonomySchema: [
                    [
                        "name" => "",
                        "required" => true
                    ]
                ]
            );
            $this->fail("Expected an exception to be thrown");
        } catch (Exception $e) {
            $this->assertEquals("Taxonomy schema provided is invalid", $e->getMessage());
        }

        // make sure it wasn't created
        $this->expectException(ObjectNotFoundException::class);
        $this->validateableSchemaService->getValidatableTaxonomy("testEmptyName");
    }

    public function testSavingATaxonomySchemaWithANullFieldNameThrowsAnException() {


        try {
            $this->validateableSchemaService->createValidatableTaxonomy(
                taxonomyKey: "testNullName",
                taxonomyGroupId: 1,
                taxonomySchema: [
                    [
                        "name" => null,
                        "required" => true
                    ]
                ]
            );
            $this->fail("Expected an exception to be thrown");
        } catch (Exception $e) {
            $this->assertEquals("Taxonomy schema provided is invalid", $e->getMessage());
        }

        // make sure it wasn't created
        $this->expectException(ObjectNotFoundException::class);
        $this->validateableSchemaService->getValidatableTaxonomy("testNullName");
    }

    public function testRetrievingANonExistentTaxonomyThrowsAnException() {

        $this->expectException(ObjectNotFoundException::class);

        $this->validateableSchemaService->getValidatableTaxonomy("non_existent_taxonomy");
    }

    /**
     * @throws Exception
     */
    public function testCanRetrieveAllTaxonomySchemasForAGroupId() {

        $this->validateableSchemaService->createValidatableTaxonomy(
            taxonomyKey: "test",
            taxonomyGroupId: 1,
            taxonomySchema: [
                [
                    "name" => "groupTest",
                    "required" => true
                ]
            ]
        );
        $this->validateableSchemaService->createValidatableTaxonomy(
            taxonomyKey: "test2",
            taxonomyGroupId: 1,
            taxonomySchema: [
                [
                    "name" => "groupTest",
                    "required" => true
                ]
            ]
        );
        $this->validateableSchemaService->createValidatableTaxonomy(
            taxonomyKey: "test3",
            taxonomyGroupId: 2,
            taxonomySchema: [
                [
                    "name" => "groupTest",
                    "required" => true
                ]
            ]
        );

        $schemas = $this->validateableSchemaService->getValidatableTaxonomiesForGroupId(1);

        $this->assertCount(2, $schemas);
        $this->assertEquals("test", $schemas[0]->getTaxonomyKey());
        $this->assertEquals("test2", $schemas[1]->getTaxonomyKey());
    }

    /**
     * @throws Exception
     */
    public function testCanDeleteATaxonomySchema() {

        $this->validateableSchemaService->createValidatableTaxonomy(
            taxonomyKey: "test",
            taxonomyGroupId: 1,
            taxonomySchema: [
                [
                    "name" => "deleteTest",
                    "required" => true
                ]
            ]
        );

        $this->validateableSchemaService->removeValidatableTaxonomy("test");

        $this->expectException(ObjectNotFoundException::class);
        $this->validateableSchemaService->getValidatableTaxonomy("test");
    }

}