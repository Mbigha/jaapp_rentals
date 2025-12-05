<?php
namespace Jaapp\JaappRentals\ViewHelpers\Conversation;

use TYPO3\CMS\Core\Context\Context;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3Fluid\Fluid\Core\Rendering\RenderingContextInterface;
use TYPO3Fluid\Fluid\Core\ViewHelper\AbstractViewHelper;

class GetToUserViewHelper extends AbstractViewHelper
{
    public function initializeArguments()
    {
        $this->registerArgument('conversation', 'mixed', 'The Conversation object', true);
    }

    public static function renderStatic(
        array $arguments,
        \Closure $renderChildrenClosure,
        RenderingContextInterface $renderingContext
    )
    {
        $conversation = $arguments['conversation'];
        $context = GeneralUtility::makeInstance(Context::class);
        $loggedInUserId = $context->getPropertyFromAspect('frontend.user', 'id');
        $host = $conversation->getHost();
        $guest = $conversation->getGuest();

        if ($host->getUid() == $loggedInUserId) {
            return $guest;
        }
        if ($guest->getUid() == $loggedInUserId) {
            return $host;
        }
    }
}
