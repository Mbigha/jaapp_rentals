<?php

namespace Jaapp\JaappRentals\Helpers;

use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3\CMS\Extbase\Configuration\ConfigurationManager;
use TYPO3\CMS\Extbase\Configuration\ConfigurationManagerInterface;
use TYPO3\CMS\Extbase\Utility\LocalizationUtility;

class Utility
{
    public function getTypoScriptSettings() {
        $configurationManager = GeneralUtility::makeInstance(ConfigurationManager::class);
        return $configurationManager->getConfiguration(ConfigurationManagerInterface::CONFIGURATION_TYPE_FULL_TYPOSCRIPT);
    }

    public function localize(string $key, string $extension = 'JaappSitePackage', array $arguments = null) {
        if ($extension == '') {
            $extension = 'JaappSitePackage';
        }
        return LocalizationUtility::translate($key, $extension, $arguments);
    }
}
