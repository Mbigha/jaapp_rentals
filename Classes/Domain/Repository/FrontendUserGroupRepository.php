<?php
namespace Jaapp\JaappRentals\Domain\Repository;

use TYPO3\CMS\Extbase\Domain\Repository\FrontendUserGroupRepository as ExtbaseFrontendUserGroupRepository;
use TYPO3\CMS\Extbase\Persistence\Generic\Typo3QuerySettings;

class FrontendUserGroupRepository extends ExtbaseFrontendUserGroupRepository
{
    /**
     * @var Typo3QuerySettings
     */
    protected $querySettings;

    /**
     * @param Typo3QuerySettings $typo3QuerySettings
     */
    public function injectTypo3QuerySettings(Typo3QuerySettings $typo3QuerySettings)
    {
        $this->querySettings = $typo3QuerySettings;
    }

    /**
     * Disable respecting of a storage pid within queries globally.
     */
    public function initializeObject()
    {
        $this->querySettings->setRespectStoragePage(false);
        $this->setDefaultQuerySettings($this->querySettings);
    }
}
