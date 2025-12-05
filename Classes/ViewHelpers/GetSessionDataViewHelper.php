<?php

namespace Jaapp\JaappRentals\ViewHelpers;

use TYPO3Fluid\Fluid\Core\Rendering\RenderingContextInterface;
use TYPO3Fluid\Fluid\Core\ViewHelper\AbstractViewHelper;

class GetSessionDataViewHelper extends AbstractViewHelper
{
    public function initializeArguments()
    {
        $this->registerArgument('sessionKey', 'string', 'Key of session data to fetch', true);
    }

    public static function renderStatic(
        array $arguments,
        \Closure $renderChildrenClosure,
        RenderingContextInterface $renderingContext
    ) {
        return $GLOBALS["TSFE"]->fe_user->getKey("ses", $arguments['sessionKey']);
    }
}
