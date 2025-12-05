<?php
namespace Jaapp\JaappRentals\ViewHelpers;

use Jaapp\JaappRentals\Domain\Repository\OwnerRepository;
use Jaapp\JaappRentals\Domain\Repository\ConversationRepository;
use Jaapp\JaappRentals\Helpers\ConversationControllerHelper;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3Fluid\Fluid\Core\Rendering\RenderingContextInterface;
use TYPO3Fluid\Fluid\Core\ViewHelper\AbstractViewHelper;
use TYPO3\CMS\Core\Context\Context;

class ConversationExistsViewHelper extends AbstractViewHelper
{
    public function initializeArguments()
    {
        $this->registerArgument('listing', 'mixed', 'The Listing object', true);
        $this->registerArgument('type', 'string', 'Type of action to be performed by function', false, 'isExist');
    }

    public static function renderStatic(
        array $arguments,
        \Closure $renderChildrenClosure,
        RenderingContextInterface $renderingContext
    )
    {
        $listing = $arguments['listing'];
        $type = $arguments['type'];
        $conversationControllerHelper = GeneralUtility::makeInstance(ConversationControllerHelper::class);
        return $conversationControllerHelper->conversationExists($listing, $type);
    }
}
