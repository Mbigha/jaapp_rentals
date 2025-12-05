<?php
namespace Jaapp\JaappRentals\ViewHelpers;

use TYPO3Fluid\Fluid\Core\Rendering\RenderingContextInterface;
use TYPO3Fluid\Fluid\Core\ViewHelper\AbstractViewHelper;

class ListingFullNameViewHelper extends AbstractViewHelper
{
    public function initializeArguments()
    {
        $this->registerArgument('listing', 'mixed', 'The Listing object', true);
    }

    public static function renderStatic(
        array $arguments,
        \Closure $renderChildrenClosure,
        RenderingContextInterface $renderingContext
    )
    {
        $listing = $arguments['listing'];
        return $listing->getMake() . ' ' . $listing->getModel() . ' ' . $listing->getYear();
    }
}
