<?php

declare(strict_types=1);

namespace Jaapp\JaappRentals\Controller;

use Jaapp\JaappRentals\Domain\Model\Booking;
use Jaapp\JaappRentals\Domain\Model\Review;
use Jaapp\JaappRentals\Domain\Repository\BookingRepository;
use Jaapp\JaappRentals\Domain\Repository\CarListingRepository;
use Jaapp\JaappRentals\Helpers\SmsSender;
use TYPO3\CMS\Core\Context\Context;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3\CMS\Extbase\Persistence\Generic\PersistenceManager;

/***
 *
 * This file is part of the "Jaapp Rentals" Extension for TYPO3 CMS.
 *
 * For the full copyright and license information, please read the
 * LICENSE.txt file that was distributed with this source code.
 *
 *  (c) 2021
 *
 ***/

/**
 * ReviewController
 */
class ReviewController extends \TYPO3\CMS\Extbase\Mvc\Controller\ActionController
{

    /**
     * reviewRepository
     *
     * @var \Jaapp\JaappRentals\Domain\Repository\ReviewRepository
     */
    protected $reviewRepository = null;
    protected $bookingRepository = null;
    protected $carListingRepository = null;
    protected $context = null;
    protected $persistenceManager = null;

    /**
     * @param \Jaapp\JaappRentals\Domain\Repository\ReviewRepository $reviewRepository
     */
    public function injectReviewRepository(\Jaapp\JaappRentals\Domain\Repository\ReviewRepository $reviewRepository)
    {
        $this->reviewRepository = $reviewRepository;
    }

    /**
     * @param BookingRepository $bookingRepository
     * @param CarListingRepository $carListingRepository
     * @param PersistenceManager $persistenceManager
     */
    public function __construct(
    BookingRepository $bookingRepository, 
    CarListingRepository $carListingRepository, 
    PersistenceManager $persistenceManager
    )
    {
        $this->bookingRepository = $bookingRepository;
        $this->context = GeneralUtility::makeInstance(Context::class);
        $this->persistenceManager = $persistenceManager;
        $this->carListingRepository = $carListingRepository;
    }

    /**
     * action createReview
     *
     * @return void
     */
    public function createReviewAction()
    {
        $bookingId = (int) $_POST['bookingId'];
        $booking = $this->bookingRepository->findByUid($bookingId);
        $userId = $this->context->getPropertyFromAspect('frontend.user', 'id');
        $reviewData = [
        'pid' => 12, 
        'crdate' => time(), 
        'rating' => (int) $_POST['rating'], 
        'content' => $_POST['content'], 
        'booking' => $bookingId, 
        'reviewer' => $userId, 
        'date_submitted' => time(), 
        'review_window_close_timestamp' => $booking->getReviewWindowCloseTimestamp()
        ];
        if (!$this->currentUserIsOwner($booking)) {
            $reviewData['carlisting'] = $booking->getListing()->getUid();
        }
        $review = $this->reviewRepository->createReview($reviewData);
        $review = $this->reviewRepository->findByUid($review);
        $booking->addReview($review);

        // Sends SMS notification to either parties when the other writes a review
        if ($this->currentUserIsOwner($booking)) {
            if ($booking->getGuestHasWrittenReview() == 0) {
                $message = 'The host of the ' . $this->listingFullName($booking) . ' booking has left you a review. \\n Click ' . $booking->getShortlink()->getFullLink() . ' to also leave him/her a review';
                SmsSender::sendSMS($booking->getGuest()->getUsername(), $message);
            }
        } else {
            if ($booking->getOwnerHasWrittenReview() == 0) {
                $message = 'The guest of the ' . $this->listingFullName($booking) . ' booking has left you a review. Click ' . $booking->getShortlink()->getFullLink() . ' to also leave him/her a review';
                SmsSender::sendSMS($booking->getGuest()->getUsername(), $message);
            }
        }

        // Set review status of the booking
        if ($this->currentUserIsOwner($booking)) {
            $booking->setOwnerHasWrittenReview(1);
            $review->setGuest($booking->getGuest());
            $this->reviewRepository->update($review);
            if ($booking->getGuestHasWrittenReview() == 0) {
                $message = 'The host of the ' . $this->listingFullName($booking) . ' booking has left you a review. Click ' . $booking->getShortlink()->getFullLink() . ' to also leave him/her a review';
                SmsSender::sendSMS($booking->getGuest()->getUsername(), $message);
            }
        } else {
            $booking->setGuestHasWrittenReview(1);
        }
        $this->bookingRepository->update($booking);
        $this->persistenceManager->persistAll();

        // Set booking review status for displaying in the frontend
        $guestHasWrittenReview = $booking->getGuestHasWrittenReview();
        $ownerHasWrittenReview = $booking->getOwnerHasWrittenReview();
        $reviewStatus = '';
        if ($guestHasWrittenReview == 1 && $ownerHasWrittenReview == 0) {
            $reviewStatus = 'waitingOwner';
        }
        if ($guestHasWrittenReview == 0 && $ownerHasWrittenReview == 1) {
            $reviewStatus = 'waitingGuest';
        }
        if ($guestHasWrittenReview == 1 && $ownerHasWrittenReview == 1) {
            $reviews = $booking->getReviews();
            $booking->setReviewReadyForPosting(1);
            foreach ($reviews as $review) {
                $review->setShowReview(1);
                $this->reviewRepository->update($review);
                $this->persistenceManager->persistAll();
            }
            $this->bookingRepository->update($booking);
            $reviewStatus = 'reviewVisible';
        }
        $this->persistenceManager->persistAll();
        echo $reviewStatus;
        exit;
    }

    /**
     * @param Booking $booking
     */
    private function currentUserIsOwner(Booking $booking)
    {
        $userId = (int) $this->context->getPropertyFromAspect('frontend.user', 'id');
        if ($userId == (int) $booking->getOwner()->getUid()) {
            return true;
        } else {
            return false;
        }
    }

    /**
     * Returns full name of a car listing
     *
     * @param Booking $booking
     */
    private function listingFullName(Booking $booking)
    {
        $listingName = $booking->getListing()->getMake() . ' ' . $booking->getListing()->getModel() . ' ' . $booking->getListing()->getYear();
        return $listingName;
    }

    /**
     * action loadMoreListingReviews
     *
     * @return void
     */
    public function loadMoreListingReviewsAction()
    {
        $row = (int) $_POST['row'];
        $itemsPerPage = (int) $_POST['itemsPerPage'];
        $carListing = $this->carListingRepository->findByUid($_POST['listingId']);
        $this->view->assign('reviews', $this->reviewRepository->getListingReviews($carListing, $row, false, $itemsPerPage));
    }
}
