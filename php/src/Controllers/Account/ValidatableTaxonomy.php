<?php


namespace Kinintel\Controllers\Account;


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
     * @param int $taxonomyGroupId
     * @param array $validatableTaxonomy
     *
     * @return string
     */
    public function createNewValidatableTaxonomy(
        string  $taxonomyKey,
        int     $taxonomyGroupId,
        array   $validatableTaxonomy
    ): string {
        return $this->validatableTaxonomyService->createValidatableTaxonomy(
            taxonomyKey: $taxonomyKey,
            taxonomyGroupId: $taxonomyGroupId,
            taxonomySchema: $validatableTaxonomy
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
     */
    public function deleteValidatableTaxonomy(string $taxonomyKey): void {
        $this->validatableTaxonomyService->removeValidatableTaxonomy(
            taxonomyKey: $taxonomyKey
        );
    }


}