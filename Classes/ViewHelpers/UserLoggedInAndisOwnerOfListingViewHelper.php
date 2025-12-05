<?php
namespace Jaapp\JaappRentals\ViewHelpers;

use TYPO3\CMS\Core\Context\Context;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3Fluid\Fluid\Core\Rendering\RenderingContextInterface;
use TYPO3Fluid\Fluid\Core\ViewHelper\AbstractViewHelper;

class UserLoggedInAndisOwnerOfListingViewHelper extends AbstractViewHelper
{
    public function initializeArguments()
    {
        $this->registerArgument('listing', 'mixed', 'Car Listing', true);
    }

    public static function renderStatic(
        array $arguments,
        \Closure $renderChildrenClosure,
        RenderingContextInterface $renderingContext
    ) {
        $listing = $arguments['listing'];
        $context = GeneralUtility::makeInstance(Context::class);
        $loggedInUserId = $context->getPropertyFromAspect('frontend.user', 'id');
        if ($loggedInUserId) {
            if ($loggedInUserId == $listing->getOwner()->getUid()) {
                return true;
            } else {
                return false;
            }
        } else {
            return false;
        }
    }
}
