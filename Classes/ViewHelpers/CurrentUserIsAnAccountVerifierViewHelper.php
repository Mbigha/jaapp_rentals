<?php
namespace Jaapp\JaappRentals\ViewHelpers;

use TYPO3\CMS\Core\Context\Context;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3Fluid\Fluid\Core\Rendering\RenderingContextInterface;
use TYPO3Fluid\Fluid\Core\ViewHelper\AbstractViewHelper;

class CurrentUserIsAnAccountVerifierViewHelper extends AbstractViewHelper
{

    public static function renderStatic(
        array $arguments,
        \Closure $renderChildrenClosure,
        RenderingContextInterface $renderingContext
    ) {
        $context = GeneralUtility::makeInstance(Context::class);
        $loggedInUserId = $context->getPropertyFromAspect('frontend.user', 'id');
        if ($loggedInUserId) {
            $user = $GLOBALS['TSFE']->fe_user->user;
            $verifierUserGroupId = 2;
            if (str_contains($user['usergroup'], $verifierUserGroupId)) {
                return true;
            } else {
                return false;
            }
        } else {
            return false;
        }
    }
}
