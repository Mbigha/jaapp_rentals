<?php

declare(strict_types=1);

namespace Jaapp\JaappRentals\Controller;

use Jaapp\JaappRentals\Domain\Model\Booking;
use Jaapp\JaappRentals\Domain\Model\CarListing;
use Jaapp\JaappRentals\Domain\Model\Conversation;
use Jaapp\JaappRentals\Domain\Model\NotAvailableDate;
use Jaapp\JaappRentals\Domain\Model\Owner;
use Jaapp\JaappRentals\Domain\Repository\ConversationRepository;
use Jaapp\JaappRentals\Helpers\Utility;
use TYPO3\CMS\Extbase\Persistence\Generic\PersistenceManager;
use Jaapp\JaappRentals\Domain\Repository\CarListingRepository;
use Jaapp\JaappRentals\Domain\Repository\ReviewRepository;
use Jaapp\JaappRentals\Domain\Repository\OwnerRepository;
use Jaapp\JaappRentals\Helpers\CarListingControllerHelper;
use Jaapp\JaappRentals\Helpers\BookingControllerHelper;
use Jaapp\JaappRentals\Helpers\ConversationControllerHelper;
use Jaapp\JaappRentals\Helpers\SmsSender;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3\CMS\Core\Context\Context;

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
 * BookingController
 */
class BookingController extends \TYPO3\CMS\Extbase\Mvc\Controller\ActionController
{
    protected $bookingStatuses = null;
    protected $bookingRepository = null;
    protected $carListingRepository = null;
    protected $conversationRepository = null;
    protected $carListingControllerHelper = null;
    protected $conversationControllerHelper = null;
    protected $bookingControllerHelper = null;
    protected $ownerRepository = null;
    protected $reviewRepository = null;
    protected $persistenceManager = null;
    protected $utility = null;
    protected $context = null;
    protected $bookingsPerPage = null;

    /**
     * @param \Jaapp\JaappRentals\Domain\Repository\BookingRepository $bookingRepository
     * @param CarListingRepository $carListingRepository
     * @param OwnerRepository $ownerRepository
     * @param ReviewRepository $reviewRepository
     * @param ConversationRepository $conversationRepository
     * @param CarListingControllerHelper $carListingControllerHelper
     * @param BookingControllerHelper $bookingControllerHelper
     * @param ConversationControllerHelper $conversationControllerHelper
     * @param Utility $utility
     * @param PersistenceManager $persistenceManager
     */
    public function __construct(
    \Jaapp\JaappRentals\Domain\Repository\BookingRepository $bookingRepository, 
    CarListingRepository $carListingRepository, 
    OwnerRepository $ownerRepository, 
    ReviewRepository $reviewRepository, 
    ConversationRepository $conversationRepository, 
    CarListingControllerHelper $carListingControllerHelper, 
    BookingControllerHelper $bookingControllerHelper, 
    ConversationControllerHelper $conversationControllerHelper, 
    Utility $utility, 
    PersistenceManager $persistenceManager
    )
    {
        $this->bookingRepository = $bookingRepository;
        $this->carListingRepository = $carListingRepository;
        $this->carListingControllerHelper = $carListingControllerHelper;
        $this->bookingControllerHelper = $bookingControllerHelper;
        $this->conversationControllerHelper = $conversationControllerHelper;
        $this->context = GeneralUtility::makeInstance(Context::class);
        $this->bookingStatuses = [
        'pending' => 'pending', 
        'accepted' => 'accepted', 
        'rejected' => 'rejected', 
        'cancelled' => 'cancelled'
        ];
        $this->ownerRepository = $ownerRepository;
        $this->reviewRepository = $reviewRepository;
        $this->conversationRepository = $conversationRepository;
        $this->persistenceManager = $persistenceManager;
        $this->utility = $utility;
        $this->bookingsPerPage = 5;
    }

    /**
     * action list
     *
     * @return void
     */
    public function listAction()
    {
        $userId = $this->context->getPropertyFromAspect('frontend.user', 'id');
        $userObject = $this->ownerRepository->findByUid($userId);
        $this->view->assign('pendingBookings', $this->bookingRepository->findOwnerBookings($userObject, 'pending'));
        $this->view->assign('pendingBookingsMadeByYou', $this->bookingRepository->findGuestBookings($userObject, 'pending'));
        $this->view->assign('pastBookings', $this->bookingRepository->getPastBookings($userObject));
    }

    /**
     * @param $userId
     */
    private function haveUnseenAcceptedBookingAndIsGuest($userId)
    {
        $guestObject = $this->ownerRepository->findByUid($userId);
        return $this->bookingControllerHelper->countNewBookingNotifications($guestObject, 'guest');
    }

    /**
     * action show
     *
     * @param \Jaapp\JaappRentals\Domain\Model\Booking $booking
     * @return void
     */
    public function showAction()
    {
        session_start();
        if (!isset($_SESSION['listingId'])) {
            $this->redirectToUri('/');
        }
        $carListing = $this->carListingRepository->findByUid((int) $_SESSION['listingId']);
        $pickupDropoffDatesAndTime = [
        'pickupDate' => $_SESSION['pickupDate'], 
        'pickupTime' => $_SESSION['pickupTime'], 
        'dropoffDate' => $_SESSION['dropoffDate'], 
        'dropoffTime' => $_SESSION['dropoffTime']
        ];
        $numberOfDays = $this->carListingControllerHelper->getNumberOfDays($pickupDropoffDatesAndTime);
        $price = (int) str_replace(',', '', $carListing->getPricePerDay());
        $this->view->assign('listing', $carListing);
        $this->view->assign('numberOfDays', $numberOfDays);
        $this->view->assign('totalAmount', $price * $numberOfDays);
        $this->view->assign('pickupDropoffDatesAndTime', $pickupDropoffDatesAndTime);
    }

    /**
     * action confirmBooking
     */
    public function confirmBookingAction()
    {
        session_start();
        $result = [];
        if (!isset($_SESSION['listingId'])) {
            echo json_encode($result);
            exit;
        }
        $booking = GeneralUtility::makeInstance(Booking::class);
        $carListing = $this->carListingRepository->findByUid((int) $_SESSION['listingId']);
        $bookingsPageId = (int) $this->settings['bookingsPageId'];
        $booking = $this->setBookingObjectData($booking, $carListing);

        // Prevents multiple booking of a car by the-same person
        if ($this->bookingRepository->guestAlreadyBookedCar($carListing, $booking->getGuest()) || $carListing->getStatus() == 0) {
            $result['status'] = 'failed';
            $result['statusMessage'] = $this->utility->localize('bookingFailed');
            if ($carListing->getStatus() == 0) {
                $result['message'] = $this->utility->localize('alreadyBookedCar');
            } else {
                $result['message'] = $this->utility->localize('alreadyBookedCarResponsePending');
            }
        } else {
            $result['instantBooking'] = $booking->getStatus() == 'accepted';
            $this->bookingRepository->add($booking);
            $this->persistenceManager->persistAll();

            // Set listing as unavailable if the vehicle supports instant booking.
            if ($result['instantBooking']) {

                //                $carListing->setStatus(0);
                $this->carListingRepository->update($carListing);
            }
            $this->setNotAvailableDates($booking);
            $this->bookingControllerHelper->sendSMSToOwner($carListing, $bookingsPageId);
            $result['status'] = 'success';
            if ($result['instantBooking']) {
                $result['message'] = $this->utility->localize('vehicleSuccessfullyBooked');
                $result['statusMessage'] = $this->utility->localize('bookingSuccessful');
            } else {
                $result['message'] = $this->utility->localize('hostBookingRequestNotified');
                $result['statusMessage'] = $this->utility->localize('bookingRequestSent');
            }
        }
        echo json_encode($result);
        exit;

        //        if (!isset($_SESSION['confirmedBookingExecutedCount'])) {
        //
        //        }
        // Prevents this controller action from executing twice. Could not find out why action was executing twice
        // so code below written to prevent the double execution
        //        if (!isset($_SESSION['confirmedBookingExecutedCount'])) {
        //            $_SESSION['confirmedBookingExecutedCount'] = 1;
        //        } else {
        //            $_SESSION['confirmedBookingExecutedCount']++;
        //        }
        //        if ($_SESSION['confirmedBookingExecutedCount'] == 2) {
        //            unset($_SESSION['confirmedBookingExecutedCount']);
        //        }
    }

    /**
     * @param Booking $booking
     * @param CarListing $carListing
     */
    private function setBookingObjectData(Booking $booking, CarListing $carListing)
    {
        $userId = (int) $this->context->getPropertyFromAspect('frontend.user', 'id');
        if ($carListing->getInstantBooking()) {
            $booking->setStatus($this->bookingStatuses['accepted']);
            $booking->setTimestampBookingAccepted(time());
        } else {
            $booking->setStatus($this->bookingStatuses['pending']);
        }
        $duration = $this->carListingControllerHelper->getNumberOfDays($_SESSION);
        $totalAmount = $carListing->getPricePerDay() * $duration;
        $booking->setStartDate($_SESSION['pickupDate']);
        $booking->setStartTime($_SESSION['pickupTime']);
        $booking->setEndTime($_SESSION['dropoffTime']);
        $booking->setEndDate($_SESSION['dropoffDate']);
        $booking->setLocation($carListing->getAddress());
        $booking->setGuest($this->ownerRepository->findByUid($userId));
        $booking->setOwner($carListing->getOwner());
        $booking->setListing($carListing);
        $booking->setDuration((string) $duration);
        $booking->setTotalAmount(number_format($totalAmount));
        $booking->setCrdate(time());
        $endDateString = $_SESSION['dropoffDate'] . ' ' . $_SESSION['dropoffTime'] . ':00';
        $startDateString = $_SESSION['pickupDate'] . ' ' . $_SESSION['pickupTime'] . ':00';
        $booking->setEndTimestamp(new \DateTime($endDateString));
        $booking->setStartTimestamp(new \DateTime($startDateString));
        $booking->setPid((int) $this->settings['mainDataStoragePid']);
        $conversation = $this->conversationControllerHelper->conversationExists($carListing, 'getConversation');
        if (!$conversation) {
            $conversation = $this->createConversation($booking);
        }
        $booking->setConversation($conversation);
        return $booking;
    }

    // Creates a new conversation
    /**
     * @param Booking $booking
     */
    private function createConversation(Booking $booking)
    {
        $conversation = GeneralUtility::makeInstance(Conversation::class);
        $conversation->setListing($booking->getListing());
        $conversation->setHost($booking->getOwner());
        $conversation->setGuest($booking->getGuest());
        $conversation->setHostIsTyping('no');
        $conversation->setGuestIsTyping('no');
        $this->conversationRepository->add($conversation);
        return $conversation;
    }

    /**
     * action bookingRequestsForYourListings
     */
    public function bookingRequestsForYourListingsAction()
    {
        $ownerId = (int) $this->context->getPropertyFromAspect('frontend.user', 'id');
        $ownerObject = $this->ownerRepository->findByUid($ownerId);
        $this->view->assign('previousLastViewedBookingsTimestamp', $ownerObject->getBookingsLastRead());
        $this->view->assign('pendingBookings', $this->bookingRepository->findOwnerBookings($ownerObject, 'pending'));
        $this->view->assign('fiveDaysAgo', new \DateTime('06/23/2021 09:00:00'));
        $this->view->assign('itemsPerPage', $this->bookingsPerPage);
        $this->view->assign('confirmedBookings', $this->bookingRepository->findOwnerBookings($ownerObject, 'accepted'));
        $this->view->assign('countAllAccepted', $this->bookingRepository->countBookings($ownerObject, 'accepted', 'owner'));
        $this->view->assign('countAllPending', $this->bookingRepository->countBookings($ownerObject, 'pending', 'owner'));
        $this->view->assign('newPendingCount', $this->bookingControllerHelper->countNewBookingNotifications($ownerObject, 'owner'));
        $this->updateLastViewedBookingsTimestamp($ownerObject);
    }

    /**
     * action infiniteScrollForOwner
     *
     * @return void
     */
    public function infiniteScrollForOwnerAction()
    {
        $type = $_POST['type'];
        $offset = (int) $_POST['offset'];
        $previousLastViewedBookingsTimestamp = (int) $_POST['previousLastViewedBookingsTimestamp'];
        $ownerId = (int) $this->context->getPropertyFromAspect('frontend.user', 'id');
        $ownerObject = $this->ownerRepository->findByUid($ownerId);
        $this->view->assign('bookings', $this->bookingRepository->findOwnerBookings($ownerObject, $type, $offset));
        $this->view->assign('type', $type);
        $this->view->assign('previousLastViewedBookingsTimestamp', $previousLastViewedBookingsTimestamp);
    }

    /**
     * action bookingRequestsToOthers
     */
    public function bookingRequestsToOthersAction()
    {
        $guestId = (int) $this->context->getPropertyFromAspect('frontend.user', 'id');
        $guestObject = $this->ownerRepository->findByUid($guestId);
        $this->view->assign('previousLastViewedBookingsTimestamp', $guestObject->getBookingsLastRead());
        $this->view->assign('newAcceptedCount', $this->bookingControllerHelper->countNewBookingNotifications($guestObject, 'guest'));
        $this->view->assign('pendingBookings', $this->bookingRepository->findGuestBookings($guestObject, 'pending'));
        $this->view->assign('confirmedBookings', $this->bookingRepository->findGuestBookings($guestObject, 'accepted'));
        $this->view->assign('itemsPerPage', $this->bookingsPerPage);
        $this->view->assign('countAllAccepted', $this->bookingRepository->countBookings($guestObject, 'accepted', 'guest'));
        $this->view->assign('countAllPending', $this->bookingRepository->countBookings($guestObject, 'pending', 'guest'));
        $this->updateLastViewedBookingsTimestamp($guestObject);
    }

    /**
     * action infiniteScrollForGuest
     *
     * @return void
     */
    public function infiniteScrollForGuestAction()
    {
        $type = $_POST['type'];
        $offset = (int) $_POST['offset'];
        $previousLastViewedBookingsTimestamp = $_POST['previousLastViewedBookingsTimestamp'];
        $userId = (int) $this->context->getPropertyFromAspect('frontend.user', 'id');
        $userObject = $this->ownerRepository->findByUid($userId);
        $this->view->assign('bookings', $this->bookingRepository->findGuestBookings($userObject, $type, $offset));
        $this->view->assign('type', $type);
        $this->view->assign('previousLastViewedBookingsTimestamp', $previousLastViewedBookingsTimestamp);
    }

    /**
     * action bookingOpenForReview
     *
     * @return void
     */
    public function bookingsOpenForReviewAction()
    {
        $userId = (int) $this->context->getPropertyFromAspect('frontend.user', 'id');
        $loggedInUser = $this->ownerRepository->findByUid($userId);
        $this->view->assign('bookings', $this->bookingRepository->getBookingsOpenForReviewing('', 0, $loggedInUser));
        $this->view->assign('totalCount', $this->bookingRepository->getBookingsOpenForReviewing('getCount', 0, $loggedInUser));
        $this->view->assign('itemsPerPage', $this->bookingsPerPage);
    }

    /**
     * action loadMoreBookingsForReview
     *
     * @return void
     */
    public function loadMoreBookingsForReviewAction()
    {
        $row = (int) $_POST['row'];
        $userId = (int) $this->context->getPropertyFromAspect('frontend.user', 'id');
        $loggedInUser = $this->ownerRepository->findByUid($userId);
        $this->view->assign('bookings', $this->bookingRepository->getBookingsOpenForReviewing('', $row, $loggedInUser));
    }

    /**
     * Updates the field which stores the last currently logged in user viewed the bookings
     *
     * @param Owner $userObject
     */
    private function updateLastViewedBookingsTimestamp(Owner $userObject)
    {
        $userObject->setBookingsLastRead(time());
        $this->ownerRepository->update($userObject);
        $this->persistenceManager->persistAll();
    }

    /**
     * action acceptBooking
     *
     * @return void
     */
    public function acceptBookingAction()
    {
        if (isset($_POST['id'])) {
            $booking = $this->bookingRepository->findByUid((int) $_POST['id']);
            $listing = $booking->getListing();
            $booking->setStatus($this->bookingStatuses['accepted']);
            $booking->setTimestampBookingAccepted(time());

            //            $listing->setStatus(0);
            $this->bookingRepository->update($booking);
            $this->persistenceManager->persistAll();

            //            $this->setNotAvailableDates($booking);
            $this->bookingControllerHelper->sendSMSToGuest($booking, true);
            echo 1;
            exit;
        }
        echo 0;
        exit;
    }

    /**
     * @param Booking $booking
     */
    private function setNotAvailableDates(Booking $booking)
    {
        $dates = $this->carListingRepository->getDatesFromRange($booking->getStartDate(), $booking->getEndDate());
        $this->bookingRepository->insertNotAvailableDates($booking, $dates);
    }

    /**
     * action rejectBooking
     *
     * @return void
     */
    public function rejectBookingAction()
    {
        if (isset($_POST['id'])) {
            $booking = $this->bookingRepository->findByUid((int) $_POST['id']);
            $booking->setStatus($this->bookingStatuses['rejected']);
            $this->bookingRepository->update($booking);
            $this->persistenceManager->persistAll();
            $this->bookingControllerHelper->sendSMSToGuest($booking, false);
            echo 1;
            exit;
        }
        echo 0;
        exit;
    }

    /**
     * @param \Jaapp\JaappRentals\Domain\Repository\BookingRepository $bookingRepository
     */
    public function injectBookingRepository(\Jaapp\JaappRentals\Domain\Repository\BookingRepository $bookingRepository)
    {
        $this->bookingRepository = $bookingRepository;
    }

    /**
     * action ajaxFetchBookings
     *
     * @return void
     */
    public function ajaxFetchBookingsAction()
    {
        $userId = (int) $this->context->getPropertyFromAspect('frontend.user', 'id');
        $userObject = $this->ownerRepository->findByUid($userId);
        if ($_GET['userStatus'] == 'owner') {
            if ($_GET['requestType'] == 'accepted') {
                $bookings = $this->bookingRepository->findOwnerBookings($userObject, $this->bookingStatuses['accepted']);
            }
            if ($_GET['requestType'] == 'pending') {
                $bookings = $this->bookingRepository->findOwnerBookings($userObject, $this->bookingStatuses['pending']);
            }
        }
        if ($_GET['userStatus'] == 'guest') {
            if ($_GET['requestType'] == 'accepted') {
                $bookings = $this->bookingRepository->findGuestBookings($userObject, $this->bookingStatuses['accepted']);
            }
            if ($_GET['requestType'] == 'pending') {
                $bookings = $this->bookingRepository->findGuestBookings($userObject, $this->bookingStatuses['pending']);
            }
        }
        $this->view->assign('bookings', $bookings);
        $this->view->assign('requestType', $_GET['requestType']);
        $this->view->assign('userStatus', $_GET['userStatus']);
    }

    /**
     * action cancelBooking
     *
     * @return void
     */
    public function cancelBookingAction()
    {
        if (isset($_POST['id'])) {
            $booking = $this->bookingRepository->findByUid((int) $_POST['id']);

            //            if (!$this->currentUserIsOwner($booking)) {
            //                if ($booking->getStatus() == $this->bookingStatuses['pending']) {
            //                    $booking->setStatus($this->bookingStatuses['cancelled']);
            //                    $this->persistenceManager->persistAll();
            //                }
            //            }
            if ($booking->getStatus() == $this->bookingStatuses['accepted']) {
                $carListing = $booking->getListing();
                $hoursToPickup = $this->bookingControllerHelper->numberOfHoursToPickup($booking);
                if ($hoursToPickup < 24) {
                    $reviewData = [
                    'pid' => $this->settings['mainDataStoragePid'], 
                    'crdate' => time(), 
                    'rating' => 1, 
                    'content' => '', 
                    'booking' => $_POST['id'], 
                    'reviewer' => 0, 
                    'show_review' => 1, 
                    'date_submitted' => time()
                    ];
                    if ($this->currentUserIsOwner($booking)) {
                        $subject = strtolower($this->utility->localize('host'));
                        $reviewData['carlisting'] = $booking->getListing()->getUid();
                    } else {
                        $subject = strtolower($this->utility->localize('guest'));
                        $reviewData['guest'] = $booking->getGuest()->getUid();
                    }
                    $reviewContent = $this->utility->localize('bookingCancelledLessThanTwentFourHoursReview', '', [$subject]);
                    $reviewData['content'] = $reviewContent;
                    $this->reviewRepository->createReview($reviewData);
                }
            }
            $booking->setStatus($this->bookingStatuses['cancelled']);
            $this->bookingRepository->update($booking);
            $this->persistenceManager->persistAll();
            if ($this->currentUserIsOwner($booking)) {
                $this->bookingControllerHelper->sendBookingCancellationSMS($booking, 'toGuest');
            } else {
                $this->bookingControllerHelper->sendBookingCancellationSMS($booking, 'toOwner');
            }
            echo 1;
            exit;
        }
        echo 0;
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
     * action reviewWindowIsOpen
     *
     * @return void
     */
    public function reviewWindowIsOpenAction()
    {
        $bookingId = $_POST['booking'];
        $loggedInUserId = (int) $this->context->getPropertyFromAspect('frontend.user', 'id');
        $booking = $this->bookingRepository->findByUid($bookingId);
        $returnData = [];
        if ($booking) {
            $returnData['bookingFound'] = 1;
            foreach ($booking->getReviews() as $review) {
                if ($review->getReviewer()->getUid() == $loggedInUserId) {
                    $returnData['userHasAlreadyWrittenReview'] = 1;
                    echo json_encode($returnData);
                    exit;
                }
            }
            $reviewWindowCloseTimestamp = $booking->getReviewWindowCloseTimestamp();
            if ($reviewWindowCloseTimestamp > time()) {
                $returnData['windowIsOpen'] = 1;
                $returnData['listingName'] = $booking->getListing()->getMake() . ' ' . $booking->getListing()->getModel() . ' ' . $booking->getListing()->getYear();
                $returnData['subject'] = $booking->getOwner()->getFirstName();
                $returnData['isOwner'] = $this->currentUserIsOwner($booking) ? 1 : 0;
            } else {
                $returnData['windowIsOpen'] = 0;
            }
            $returnData['userHasAlreadyWrittenReview'] = 0;
        } else {
            $returnData['bookingFound'] = 0;
        }
        echo json_encode($returnData);
        exit;
    }

    /**
     * action detail
     *
     * @param Booking $booking
     * @TYPO3\CMS\Extbase\Annotation\IgnoreValidation("booking")
     * @return void
     */
    public function detailAction(Booking $booking)
    {
        $this->view->assign('booking', $booking);
        $conversation = $booking->getConversation();
        if ($conversation) {
            $messages = $this->conversationRepository->getGroupedMessages($conversation);
            $this->view->assign('messages', $messages);
        }
    }

    /**
     * action reconfirmBooking
     *
     * @return void
     */
    public function reconfirmBookingAction()
    {
        if (isset($_POST['id'])) {
            $booking = $this->bookingRepository->findByUid((int) $_POST['id']);
            $booking->setReconfirmationStatus('re-confirmed');
            $this->bookingRepository->update($booking);
            $this->persistenceManager->persistAll();
            echo 1;
            exit;
        }
        echo 0;
        exit;
    }
}
