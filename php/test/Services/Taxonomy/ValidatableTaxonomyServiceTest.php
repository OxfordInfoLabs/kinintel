<?php

namespace Kinintel\Test\Services\Taxonomy;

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

    public function testCanCreateAndRetrieveATaxonomySchema() {

        $schemaKey = $this->validateableSchemaService->createValidatableTaxonomy(
            taxonomyKey:  "test",
            taxonomyGroupId:  1,
            taxonomySchema: []
        );

        $this->assertEquals("test", $schemaKey);

        $schema = $this->validateableSchemaService->getValidatableTaxonomy("test");

        $this->assertEquals("test", $schema->getTaxonomyKey());
        $this->assertEquals(1, $schema->getTaxonomyGroupId());
        $this->assertEquals([], $schema->getTaxonomySchema());
    }

    public function testCanCreateAndRetrieveATaxonomySchemaWithADateFieldValidator() {

        $schemaKey = $this->validateableSchemaService->createValidatableTaxonomy(
            taxonomyKey: "test",
            taxonomyGroupId: 1,
            taxonomySchema: [
                [
                    "name" => "testDate",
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
                    "name" => "testDate",
                    "date" => "Y-m-d"
                ],
            ],
            $schema->getTaxonomySchema()
        );
    }

    public function testCanCreateAndRetrieveATaxonomySchemaWithAnEqualsFieldValidator() {

        $schemaKey = $this->validateableSchemaService->createValidatableTaxonomy(
            taxonomyKey: "test",
            taxonomyGroupId: 1,
            taxonomySchema: [
                [
                    "name" => "testEquals",
                    "equals" => "equalsTrue"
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
                    "name" => "testEquals",
                    "equals" => "equalsTrue"
                ],
            ],
            $schema->getTaxonomySchema()
        );
    }

    public function testCanCreateAndRetrieveATaxonomySchemaWithALengthFieldValidator() {

        $schemaKey = $this->validateableSchemaService->createValidatableTaxonomy(
            taxonomyKey: "test",
            taxonomyGroupId: 1,
            taxonomySchema: [
                [
                    "name" => "testMinLength",
                    "minLength" => 10
                ],
                [
                    "name" => "testMaxLength",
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
                    "name" => "testMinLength",
                    "minLength" => 10
                ],
                [
                    "name" => "testMaxLength",
                    "maxLength" => 20
                ],
            ],
            $schema->getTaxonomySchema()
        );
    }

    public function testCanCreateAndRetrieveATaxonomySchemaWithAnObjectFieldValidator() {

        $schemaKey = $this->validateableSchemaService->createValidatableTaxonomy(
            taxonomyKey: "test",
            taxonomyGroupId: 1,
            taxonomySchema: [
                [
                    "name" => "testObject",
                    "object" => true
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
                    "name" => "testObject",
                    "object" => true
                ]
            ],
            $schema->getTaxonomySchema()
        );
    }

    public function testCanCreateAndRetrieveATaxonomySchemaWithARangeFieldValidator() {

        $schemaKey = $this->validateableSchemaService->createValidatableTaxonomy(
            taxonomyKey: "test",
            taxonomyGroupId: 1,
            taxonomySchema: [
                [
                    "name" => "testRange",
                    "range" => [18, 65]
                ],
                [
                    "name" => "testMinRange",
                    "min" => 18
                ],
                [
                    "name" => "testMaxRange",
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
                    "name" => "testRange",
                    "range" => [18, 65]
                ],
                [
                    "name" => "testMinRange",
                    "min" => 18
                ],
                [
                    "name" => "testMaxRange",
                    "max" => 65
                ]
            ],
            $schema->getTaxonomySchema()
        );
    }

    public function testCanCreateAndRetrieveATaxonomySchemaWithARegexpFieldValidator() {

        $schemaKey = $this->validateableSchemaService->createValidatableTaxonomy(
            taxonomyKey: "test",
            taxonomyGroupId: 1,
            taxonomySchema: [
                [
                    "name" => "testRegexp",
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
                    "name" => "testRegexp",
                    "regexp" => "[0-9a-z]"
                ]
            ],
            $schema->getTaxonomySchema()
        );
    }

    public function testCanCreateAndRetrieveATaxonomySchemaWithARequiredEitherValidator() {

        $schemaKey = $this->validateableSchemaService->createValidatableTaxonomy(
            taxonomyKey: "test",
            taxonomyGroupId: 1,
            taxonomySchema: [
                [
                    "name" => "testEither",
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
                    "name" => "testEither",
                    "requiredEither" => true
                ]
            ],
            $schema->getTaxonomySchema()
        );
    }

    public function testCanCreateAndRetrieveATaxonomySchemaWithARequiredFieldValidator() {

        $schemaKey = $this->validateableSchemaService->createValidatableTaxonomy(
            taxonomyKey: "test",
            taxonomyGroupId: 1,
            taxonomySchema: [
                [
                    "name" => "testField",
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
                    "name" => "testField",
                    "required" => true
                ]
            ],
            $schema->getTaxonomySchema()
        );
    }

    public function testCanCreateAndRetrieveATaxonomySchemaWithAValuesFieldValidator() {

        $schemaKey = $this->validateableSchemaService->createValidatableTaxonomy(
            taxonomyKey: "test",
            taxonomyGroupId: 1,
            taxonomySchema: [
                [
                    "name" => "testValues",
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
                    "name" => "testValues",
                    "values" => [
                        ["label" => "Red", "value" => "red"],
                        ["label" => "Blue", "value" => "blue"]
                    ]
                ]
            ],
            $schema->getTaxonomySchema()
        );
    }

    public function testCanRetrieveAllTaxonomySchemasForAGroupId() {

        $this->validateableSchemaService->createValidatableTaxonomy(
            taxonomyKey: "test", taxonomyGroupId: 1, taxonomySchema: []
        );
        $this->validateableSchemaService->createValidatableTaxonomy(
            taxonomyKey: "test2", taxonomyGroupId: 1, taxonomySchema: []
        );
        $this->validateableSchemaService->createValidatableTaxonomy(
            taxonomyKey: "test3", taxonomyGroupId: 2, taxonomySchema: []
        );

        $schemas = $this->validateableSchemaService->getValidatableTaxonomiesForGroupId(1);

        $this->assertCount(2, $schemas);
        $this->assertEquals("test", $schemas[0]->getTaxonomyKey());
        $this->assertEquals("test2", $schemas[1]->getTaxonomyKey());
    }

    public function testCanDeleteATaxonomySchema() {

        $this->validateableSchemaService->createValidatableTaxonomy(
            taxonomyKey: "test", taxonomyGroupId: 1, taxonomySchema: []
        );

        $this->validateableSchemaService->removeValidatableTaxonomy("test");

        $this->expectException(ObjectNotFoundException::class);
        $this->validateableSchemaService->getValidatableTaxonomy("test");
    }

}