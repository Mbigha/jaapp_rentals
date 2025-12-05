<?php
namespace Jaapp\JaappRentals\Domain\Model\FormElements;

use TYPO3\CMS\Core\Database\ConnectionPool;
use TYPO3\CMS\Core\Database\Query\Restriction\FrontendRestrictionContainer;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3\CMS\Form\Domain\Model\FormElements\GenericFormElement;

class VehicleModelOptions extends GenericFormElement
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

        $items = $this->getVehicleModels();
        foreach ($items as $item) {
            $options[$item['name']] = $item['name'];
        }

        asort($options);
        return $options;
    }

    protected function getVehicleModels() : array
    {
        $queryBuilder = GeneralUtility::makeInstance(ConnectionPool::class)
            ->getQueryBuilderForTable('tx_jaapprentals_domain_model_vehiclemodel');
        $queryBuilder->setRestrictions(
            GeneralUtility::makeInstance(FrontendRestrictionContainer::class)
        );

        return $queryBuilder
            ->select('name')
            ->from('tx_jaapprentals_domain_model_vehiclemodel')
            ->execute()
            ->fetchAll();
    }
}
