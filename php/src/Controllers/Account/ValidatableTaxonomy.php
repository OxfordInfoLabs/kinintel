<?php


namespace Kinintel\Controllers\Account;


use Kinikit\Persistence\ORM\Exception\ObjectNotFoundException;
use Kinintel\Services\Taxonomy\Exceptions\EmptyTaxonomySchemaException;
use Kinintel\Services\Taxonomy\Exceptions\InvalidTaxonomySchemaException;
use Kinintel\Services\Taxonomy\Exceptions\TaxonomyAlreadyExistsException;
use Kinintel\Services\Taxonomy\ValidatableTaxonomyService;

/**
 * ValidatableTaxonomy Controller class.
 */
class ValidatableTaxonomy {

    private ValidatableTaxonomyService $validatableTaxonomyService;

    /**
     * Validatable Taxonomy Controller
     *
     * @param ValidatableTaxonomyService $validatableTaxonomyService
     */
    public function __construct(ValidatableTaxonomyService $validatableTaxonomyService) {
        $this->validatableTaxonomyService = $validatableTaxonomyService;
    }


    /**
     * Get all validatable taxonomies for a given group ID
     *
     * @http GET /taxonomyGroup
     *
     * @param int $taxonomyGroupId
     *
     * @return ValidatableTaxonomy[]
     * @throws ObjectNotFoundException
     */
    public function getValidatableTaxonomyByGroupId(int $taxonomyGroupId): array {
        return $this->validatableTaxonomyService->getValidatableTaxonomiesForGroupId(
            taxonomyGroupId:  $taxonomyGroupId
        );
    }

    /**
     * Create a new validatable taxonomy
     *
     * @http POST /validatableTaxonomy
     *
     * @param string $taxonomyKey
     * @param array $validatableTaxonomy
     * @param ?int $taxonomyGroupId
     *
     * @return string
     * @throws TaxonomyAlreadyExistsException|EmptyTaxonomySchemaException|InvalidTaxonomySchemaException
     */
    public function createNewValidatableTaxonomy(
        string  $taxonomyKey,
        array   $validatableTaxonomy,
        ?int     $taxonomyGroupId = null
    ): string {
        return $this->validatableTaxonomyService->createValidatableTaxonomy(
            taxonomyKey: $taxonomyKey,
            taxonomySchema: $validatableTaxonomy,
            taxonomyGroupId: $taxonomyGroupId,
        );
    }

    /**
     * Delete a validatable taxonomy
     *
     * @http DELETE /validatableTaxonomy
     *
     * @param string $taxonomyKey
     *
     * @return void
     * @throws ObjectNotFoundException
     */
    public function deleteValidatableTaxonomy(string $taxonomyKey): void {
        $this->validatableTaxonomyService->removeValidatableTaxonomy(
            taxonomyKey: $taxonomyKey
        );
    }


}