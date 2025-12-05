<?php
namespace Jaapp\JaappRentals\ViewHelpers\Booking;

use Jaapp\JaappRentals\Domain\Model\Owner;
use Jaapp\JaappRentals\Domain\Repository\OwnerRepository;
use TYPO3\CMS\Core\Context\Context;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3Fluid\Fluid\Core\Rendering\RenderingContextInterface;
use TYPO3Fluid\Fluid\Core\ViewHelper\AbstractViewHelper;

class UserLoggedInAndIsVerifiedViewHelper extends AbstractViewHelper
{
    private static $ownerRepository;
    public function injectOwnerRepository(OwnerRepository $ownerRepository)
    {
        self::$ownerRepository = $ownerRepository;
    }

    public static function renderStatic(
        array $arguments,
        \Closure $renderChildrenClosure,
        RenderingContextInterface $renderingContext
    ) {
        $ownerRepository = GeneralUtility::makeInstance(OwnerRepository::class);
        $context = GeneralUtility::makeInstance(Context::class);
        $loggedInUserId = $context->getPropertyFromAspect('frontend.user', 'id');
        if ($loggedInUserId) {
            $user = $ownerRepository->findByUid($loggedInUserId);
            if ($user->getAccountVerificationStatus() == 'verified') {
                return true;
            } else {
                return false;
            }
        } else {
            return false;
        }
    }
}
