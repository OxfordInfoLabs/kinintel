<?php

namespace Kinintel\Test\Objects\FieldValidator;


use Kinintel\Objects\FieldValidator\JSONFieldValidator;
use Kinintel\Services\Taxonomy\ValidatableTaxonomyService;
use Kinintel\ValueObjects\Datasource\Update\DatasourceUpdateField;
use PHPUnit\Framework\TestCase;
use RuntimeException;

include_once "autoloader.php";

class JSONFieldValidatorTest extends TestCase {

    private DatasourceUpdateField $field;

    protected function setUp(): void {
        $this->field = new DatasourceUpdateField("bingo");
    }

    public function testValidJSONValuesAreAcceptedWithoutTaxonomyValidation() {

        $validator = new JSONFieldValidator();

        $this->assertTrue($validator->validateValue('"hello"', $this->field));
        $this->assertTrue($validator->validateValue('3', $this->field));
        $this->assertTrue($validator->validateValue('{"name": "Mark", "age": 12}', $this->field));
        $this->assertTrue($validator->validateValue('[{"name": "Mark", "age": 12}, "James", 5]', $this->field));

        // Already decoded JSON values
        $this->assertTrue($validator->validateValue(["name" => "mark", "age" => 12], $this->field));
        $this->assertTrue($validator->validateValue((object)["name" => "Mark"], $this->field));
        $this->assertTrue($validator->validateValue(null, $this->field));
    }

    public function testInvalidJSONStringsAreRejectedWithoutTaxonomyValidation() {

        $validator = new JSONFieldValidator();

        $expectedError = "Invalid json value supplied for bingo. Please ensure that the data is well formed with keys and string values quoted with double quotes.";

        $this->assertSame($expectedError, $validator->validateValue("Mark", $this->field));
        $this->assertSame($expectedError, $validator->validateValue('{Mark', $this->field));
        $this->assertSame($expectedError, $validator->validateValue('{"key": Mark}', $this->field));
        $this->assertSame($expectedError, $validator->validateValue('{key: "Mark"}', $this->field));
    }

    public function testNonStringScalarValuesAreRejected() {

        $validator = new JSONFieldValidator();

        $this->assertSame(
            "Invalid json value supplied for bingo. Expected a json object.",
            $validator->validateValue(3, $this->field)
        );

        $this->assertSame(
            "Invalid json value supplied for bingo. Expected a json object.",
            $validator->validateValue(true, $this->field)
        );
    }

    public function testTaxonomyValidationIsSkippedWhenNoTaxonomyKeysAreConfigured() {

        $validatableTaxonomyService = $this->createMock(ValidatableTaxonomyService::class);

        $validatableTaxonomyService->expects($this->never())
            ->method('validateArrayAgainstValidatableTaxonomies');

        $validator = new JSONFieldValidator(
            taxonomyKeys: null,
        );

        $validator->setValidatableTaxonomyService($validatableTaxonomyService);

        $this->assertTrue($validator->validateValue('{"name": "Mark"}', $this->field));
    }

    public function testTaxonomyValidationReturnsTrueWhenDataPassesSchemaValidation() {

        $taxonomyKeys = ["people"];
        $data = ["name" => "Mark", "age" => 12];

        $validatableTaxonomyService = $this->createMock(ValidatableTaxonomyService::class);

        $validatableTaxonomyService->expects($this->once())
            ->method('validateArrayAgainstValidatableTaxonomies')
            ->with(
                dataArray: $data,
                taxonomyKeys: $taxonomyKeys
            )
            ->willReturn([]);

        $validator = new JSONFieldValidator(
            taxonomyKeys: $taxonomyKeys,
        );

        $validator->setValidatableTaxonomyService($validatableTaxonomyService);

        $this->assertTrue($validator->validateValue(json_encode($data), $this->field));
    }

    public function testTaxonomyKeysFromJSONAreMergedWithConfiguredKeysAndDeduplicated() {

        $configuredTaxonomyKeys = ["people", "organisations"];

        $data = [
            "name" => "Mark",
            "age" => 12,
            "taxonomy_keys" => ["addresses", "people", "locations"]
        ];

        $expectedData = [
            "name" => "Mark",
            "age" => 12,
        ];

        $expectedTaxonomyKeys = [
            "people",
            "organisations",
            "addresses",
            "locations"
        ];

        $validatableTaxonomyService = $this->createMock(ValidatableTaxonomyService::class);

        $validatableTaxonomyService->expects($this->once())
            ->method('validateArrayAgainstValidatableTaxonomies')
            ->with(
                dataArray: $expectedData,
                taxonomyKeys: $expectedTaxonomyKeys
            )
            ->willReturn([]);

        $validator = new JSONFieldValidator(
            taxonomyKeys: $configuredTaxonomyKeys,
        );

        $validator->setValidatableTaxonomyService($validatableTaxonomyService);

        $this->assertTrue($validator->validateValue(json_encode($data), $this->field));
    }

    public function testNonArrayTaxonomyKeysFromJSONThrowsException() {

        $data = [
            "name" => "Mark",
            "age" => 12,
            "taxonomy_keys" => "invalid"
        ];

        $validatableTaxonomyService = $this->createMock(ValidatableTaxonomyService::class);

        $validatableTaxonomyService->expects($this->never())
            ->method('validateArrayAgainstValidatableTaxonomies');

        $validator = new JSONFieldValidator();

        $validator->setValidatableTaxonomyService($validatableTaxonomyService);

        $this->assertEquals(
            "Invalid json value supplied for bingo. Supplied taxonomy_keys to be an array.",
            $validator->validateValue(json_encode($data), $this->field)
        );
    }

    public function testNonStringTaxonomyKeysFromJSONAreIgnored() {

        $data = [
            "name" => "Mark",
            "age" => 12,
            "taxonomy_keys" => ["people", 123, true]
        ];

        $expectedData = [
            "name" => "Mark",
            "age" => 12,
        ];

        $expectedTaxonomyKeys = [
            "people"
        ];

        $validatableTaxonomyService = $this->createMock(ValidatableTaxonomyService::class);

        $validatableTaxonomyService->expects($this->once())
            ->method('validateArrayAgainstValidatableTaxonomies')
            ->with(
                dataArray: $expectedData,
                taxonomyKeys: $expectedTaxonomyKeys
            )
            ->willReturn([]);

        $validator = new JSONFieldValidator();

        $validator->setValidatableTaxonomyService($validatableTaxonomyService);

        $this->assertTrue($validator->validateValue(json_encode($data), $this->field));
    }

    public function testTaxonomyValidationReturnsErrorsWhenDataFailsSchemaValidation() {

        $taxonomyKeys = ["people"];
        $data = ["name" => "Mark", "age" => "not numeric"];

        $validationErrors = [
            "age" => [
                "numeric" => "Value must be numeric"
            ]
        ];

        $validatableTaxonomyService = $this->createMock(ValidatableTaxonomyService::class);

        $validatableTaxonomyService->expects($this->once())
            ->method('validateArrayAgainstValidatableTaxonomies')
            ->with(
                dataArray: $data,
                taxonomyKeys: $taxonomyKeys
            )
            ->willReturn($validationErrors);

        $validator = new JSONFieldValidator(
            taxonomyKeys: $taxonomyKeys,
        );

        $validator->setValidatableTaxonomyService($validatableTaxonomyService);

        $this->assertSame(
            "Invalid json data supplied for bingo: " . json_encode($validationErrors),
            $validator->validateValue(json_encode($data), $this->field)
        );
    }

    public function testTaxonomyValidationRequiresAnObjectWhenTaxonomyKeysAreConfigured() {

        $validatableTaxonomyService = $this->createMock(ValidatableTaxonomyService::class);

        $validatableTaxonomyService->expects($this->never())
            ->method('validateArrayAgainstValidatableTaxonomies');

        $validator = new JSONFieldValidator(
            taxonomyKeys: ["people"],
        );

        $validator->setValidatableTaxonomyService($validatableTaxonomyService);

        $expectedError = "Invalid json value supplied for bingo. Expected an object.";

        $this->assertSame($expectedError, $validator->validateValue('["Mark", 12]', $this->field));
        $this->assertSame($expectedError, $validator->validateValue('"Mark"', $this->field));
        $this->assertSame($expectedError, $validator->validateValue('[]', $this->field));
    }

    public function testTaxonomyValidationCannotRunWithoutATaxonomyService() {

        $validator = new JSONFieldValidator(
            taxonomyKeys: ["people"]
        );

        $this->assertSame(
            "Taxonomy validation is not configured for bingo.",
            $validator->validateValue('{"name": "Mark"}', $this->field)
        );
    }

    public function testTaxonomyServiceExceptionsAreReturnedAsValidationErrors() {

        $validatableTaxonomyService = $this->createMock(ValidatableTaxonomyService::class);

        $validatableTaxonomyService->expects($this->once())
            ->method('validateArrayAgainstValidatableTaxonomies')
            ->willThrowException(new RuntimeException("Taxonomy schema could not be loaded."));

        $validator = new JSONFieldValidator(
            taxonomyKeys: ["people"],
        );

        $validator->setValidatableTaxonomyService($validatableTaxonomyService);

        $this->assertSame(
            "Unable to validate json data for bingo: Taxonomy schema could not be loaded.",
            $validator->validateValue('{"name": "Mark"}', $this->field)
        );
    }

    public function testNullIsAcceptedEvenWhenTaxonomyValidationIsConfigured() {

        $validatableTaxonomyService = $this->createMock(ValidatableTaxonomyService::class);

        $validatableTaxonomyService->expects($this->never())
            ->method('validateArrayAgainstValidatableTaxonomies');

        $validator = new JSONFieldValidator(
            taxonomyKeys: ["people"],
        );

        $validator->setValidatableTaxonomyService($validatableTaxonomyService);

        $this->assertTrue($validator->validateValue(null, $this->field));
    }

}