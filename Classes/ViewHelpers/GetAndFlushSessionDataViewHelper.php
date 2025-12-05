<?php

namespace Jaapp\JaappRentals\ViewHelpers;

use TYPO3Fluid\Fluid\Core\Rendering\RenderingContextInterface;
use TYPO3Fluid\Fluid\Core\ViewHelper\AbstractViewHelper;

class GetAndFlushSessionDataViewHelper extends AbstractViewHelper
{
    public function initializeArguments()
    {
        $this->registerArgument('key', 'string', 'Key of session data to fetch', true);
    }

    public static function renderStatic(
        array $arguments,
        \Closure $renderChildrenClosure,
        RenderingContextInterface $renderingContext
    ) {
        $key = $arguments['key'];
        $data = $GLOBALS["TSFE"]->fe_user->getKey("ses", $key);
        $GLOBALS["TSFE"]->fe_user->setKey('ses', $key, null);
        $GLOBALS['TSFE']->fe_user->storeSessionData();

        return $data;
    }
}
