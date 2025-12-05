<?php

namespace Jaapp\JaappRentals\ViewHelpers;

use Jaapp\JaappRentals\Domain\Repository\OwnerRepository;
use TYPO3\CMS\Core\Context\Context;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3\CMS\Extbase\Domain\Repository\FrontendUserRepository;
use TYPO3Fluid\Fluid\Core\Rendering\RenderingContextInterface;
use TYPO3Fluid\Fluid\Core\ViewHelper\AbstractViewHelper;

class GetLoggedInUserDataViewHelper extends AbstractViewHelper
{
    public static function renderStatic(
        array $arguments,
        \Closure $renderChildrenClosure,
        RenderingContextInterface $renderingContext
    ) {
        $context = GeneralUtility::makeInstance(Context::class);
        $loggedInUserId = $context->getPropertyFromAspect('frontend.user', 'id');
        $userRepository = GeneralUtility::makeInstance(OwnerRepository::class);
        return $userRepository->findByUid($loggedInUserId);
    }
}
