<?php
namespace Jaapp\JaappRentals\Domain\Model\FormElements;

use TYPO3\CMS\Core\Database\ConnectionPool;
use TYPO3\CMS\Core\Database\Query\Restriction\FrontendRestrictionContainer;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3\CMS\Form\Domain\Model\FormElements\GenericFormElement;
use TYPO3\CMS\Extbase\Utility\LocalizationUtility;

class VehicleColorsOptions extends GenericFormElement
{
    public function setProperty(string $key, $value)
    {
        if ($key === 'optionsFromDatabase') {
            $this->setProperty('options', $this->getOptions());
            return;
        }

        parent::setProperty($key, $value);
    }

    protected function getOptions() : array
    {
        $options = [];

        $items = $this->getVehicleColors();
        foreach ($items as $item) {
            $options[$item['uid']] = $item['name'] . '|' . $item['code'];
        }

        asort($options);
        $localisationKey = 'LLL:EXT:jaapp_rentals/Resources/Private/Language/locallang_plugin.xlf:carListing.otherColor';
//        $options += ['other' => LocalizationUtility::translate($localisationKey, 'JaappRentals')];
        return $options;
    }

    protected function getVehicleColors() : array
    {
        $queryBuilder = GeneralUtility::makeInstance(ConnectionPool::class)
            ->getQueryBuilderForTable('tx_jaapprentals_domain_model_vehiclecolor');
        $queryBuilder->setRestrictions(
            GeneralUtility::makeInstance(FrontendRestrictionContainer::class)
        );

        return $queryBuilder
            ->select('uid', 'name', 'code')
            ->from('tx_jaapprentals_domain_model_vehiclecolor')
            ->execute()
            ->fetchAll();
    }
}
