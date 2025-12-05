<?php
namespace Jaapp\JaappRentals\ViewHelpers;

use TYPO3Fluid\Fluid\Core\Rendering\RenderingContextInterface;
use TYPO3Fluid\Fluid\Core\ViewHelper\AbstractViewHelper;

class GetNumberOfRentalsForOwnerViewHelper extends AbstractViewHelper
{
    public function initializeArguments()
    {
        $this->registerArgument('listings', 'mixed', 'Car Listings for the owner', true);
    }

    public static function renderStatic(
        array $arguments,
        \Closure $renderChildrenClosure,
        RenderingContextInterface $renderingContext
    ) {
        $totalNumberOfRentals = 0;
        foreach ($arguments['listings'] as $listing){
            $totalNumberOfRentals += $listing->getNumberOfTrips();
        }

        return $totalNumberOfRentals;
    }
}
