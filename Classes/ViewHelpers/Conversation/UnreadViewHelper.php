<?php
namespace Jaapp\JaappRentals\ViewHelpers\Conversation;

use TYPO3\CMS\Core\Context\Context;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3Fluid\Fluid\Core\Rendering\RenderingContextInterface;
use TYPO3Fluid\Fluid\Core\ViewHelper\AbstractViewHelper;
use Jaapp\JaappRentals\Domain\Repository\MessageRepository;

class UnreadViewHelper extends AbstractViewHelper
{
    public function initializeArguments()
    {
        $this->registerArgument('message', 'mixed', 'The Message object', true);
    }

    public static function renderStatic(
        array $arguments,
        \Closure $renderChildrenClosure,
        RenderingContextInterface $renderingContext
    )
    {
        $message = $arguments['message'];
        $context = GeneralUtility::makeInstance(Context::class);
        $loggedInUserId = $context->getPropertyFromAspect('frontend.user', 'id');

        if (
            $message->getReciever()->getUid() == $loggedInUserId &&
            $message->getUnread() == 1
        ) {
            return true;
        } else {
            return false;
        }
    }
}
