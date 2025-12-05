<?php
namespace Jaapp\JaappRentals\Domain\Model\FormElements;

use TYPO3\CMS\Core\Database\ConnectionPool;
use TYPO3\CMS\Core\Database\Query\Restriction\FrontendRestrictionContainer;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3\CMS\Form\Domain\Model\FormElements\GenericFormElement;

class VehicleFeatures extends GenericFormElement
{
    public function setProperty(string $key, $value)
    {
        if ($key === 'optionsFromDatabase') {
            $properties = $this->getProperties();
            $this->setProperty('options', $this->getOptions($properties['listType']));
            return;
        }
        parent::setProperty($key, $value);
    }

    protected function getOptions(string $listType = '') : array
    {
        $options = [];

        $items = $this->getVehicleFeatures($listType);
        foreach ($items as $item) {
            $options[$item['uid']] = $item['name'];
        }

        asort($options);
        return $options;
    }

    protected function getVehicleFeatures(string $listType) : array
    {
        if ($listType) {
            $table = 'tx_jaapprentals_domain_model_rentalconditions';
        } else {
            $table = 'tx_jaapprentals_domain_model_feature';
        }

        $queryBuilder = GeneralUtility::makeInstance(ConnectionPool::class)
            ->getQueryBuilderForTable($table);
        $queryBuilder->setRestrictions(
            GeneralUtility::makeInstance(FrontendRestrictionContainer::class)
        );

        return $queryBuilder
            ->select('name', 'uid')
            ->from($table)
            ->execute()
            ->fetchAll();
    }
}
