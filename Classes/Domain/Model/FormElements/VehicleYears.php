<?php
namespace Jaapp\JaappRentals\Domain\Model\FormElements;

use TYPO3\CMS\Form\Domain\Model\FormElements\GenericFormElement;

class VehicleYears extends GenericFormElement
{
    public function setProperty(string $key, $value)
    {
//        if ($key === 'autogenerateOptions') {
//            $this->setProperty('options', $this->getOptions());
//            return;
//        }

        parent::setProperty($key, $value);
    }

    protected function getOptions() : array
    {
        $options = [];

        $currentYear = (int)date('Y');
        for ($i = $currentYear - 1; $i > 1996; $i--) {
            $options[$i] = $i;
        }

        return $options;
    }
}
