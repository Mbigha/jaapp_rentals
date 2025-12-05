<?php
namespace Jaapp\JaappRentals\Helpers;

use Jaapp\JaappRentals\Domain\Model\Booking;
use Jaapp\JaappRentals\Domain\Model\CarListing;
use Jaapp\JaappRentals\Domain\Model\Owner;
use Jaapp\JaappRentals\Domain\Repository\OwnerRepository;
use TYPO3\CMS\Core\Core\Environment;
use TYPO3\CMS\Core\Database\ConnectionPool;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3\CMS\Extbase\Mvc\Web\Routing\UriBuilder;
use Jaapp\JaappRentals\Domain\Model\ShortLink;
use Jaapp\JaappRentals\Domain\Repository\BookingRepository;
use Jaapp\JaappRentals\Domain\Repository\ShortLinkRepository;
use TYPO3\CMS\Extbase\Persistence\Generic\PersistenceManager;

class BookingControllerHelper
{
    private $bookingStatuses = null;
    private $smsToApi;
    private $uriBuilder;
    private $bookingRepository;
    private $shortlinkRepository;
    private $persistenceManager;
    private $utility;

    public function __construct()
    {
        $this->bookingStatuses = [
            'pending' => 'pending',
            'accepted' => 'accepted'
        ];
        $this->smsToApi = 'ABkLZlP86jI9cmSYOslDBF5ZbS2Z8ZCd';
    }

    /**
     * @param UriBuilder $uriBuilder
     */
    public function injectUriBuilder(UriBuilder $uriBuilder)
    {
        $this->uriBuilder = $uriBuilder;
    }

    /**
     * @param BookingRepository $bookingRepository
     */
    public function injectBookingRepository(BookingRepository $bookingRepository)
    {
        $this->bookingRepository = $bookingRepository;
    }

    /**
     * @param ShortLinkRepository $shortlinkRepository
     */
    public function injectShortLinkRepository(ShortLinkRepository $shortlinkRepository)
    {
        $this->shortlinkRepository = $shortlinkRepository;
    }

    /**
     * @param PersistenceManager $persistenceManager
     */
    public function injectPersistenceManager(PersistenceManager $persistenceManager)
    {
        $this->persistenceManager = $persistenceManager;
    }

    public function injectUtility(Utility $utility) {
        $this->utility = $utility;
    }

    /**
     * Sends SMS notification to Car owner for a booking request
     */
    public function sendSMSToOwner(CarListing $carListing, int $smsLinkPageId){
        $carListingName = $carListing->getMake() . ' ' . $carListing->getModel() . ' ' . $carListing->getYear();
        $phoneNumber = $carListing->getOwner()->getUsername();

        if (Environment::getContext() == 'Development') {
            $smsUrl = $this->getShortLink('ListingsRequestsDev');
        } else {
            $smsUrl = $this->getShortLink('ListingsRequestsLive');
        }

        if ($carListing->getInstantBooking()) {
            $message = $this->utility->localize('hostNewInstantBookingSMS', '', [$carListingName, $smsUrl]);
        } else {
            $message = $this->utility->localize('hostNewBookingSMS', '', [$carListingName, $smsUrl]);
        }

//        $message = "You have a new booking request for your $carListingName. \n";
//        $message .= "Click $smsUrl to view the request and accept or reject the request";

        SmsSender::sendSMS($phoneNumber, $message);
    }

    /**
     * Get shortlink to use in the SMS.
     */
    public function getShortLink(string $shortLinkName)
    {
        $response = SmsSender::getShortLinks($this->smsToApi);
        $response = json_decode($response, true);
        foreach ($response['data'] as $shortlink) {
            if ($shortlink['name'] == $shortLinkName){
                $link = $shortlink['fullLink'];
                break;
            }
        }

        return $link;
    }

    public function createSMSShortlink(Booking $booking)
    {
        $shortLinkName = 'ReviewBooking' . $booking->getUid();

        $shortLinkUrl = $this->createBookingReviewUrl($booking->getUid());
        // $shortLinkUrl = '/bookings/booking-open-for-review?booking=' . $booking->getUid();
//        $shortLinkUrl = 'https://www.google.com/';

        $curl = curl_init();
        curl_setopt_array($curl, array(
            CURLOPT_URL => "https://sms.to/api/v1/shortlink/",
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "POST",
            CURLOPT_POSTFIELDS =>"{\n\t\"name\": \"" . $shortLinkName . "\",\n\t\"url\": \"" . $shortLinkUrl . "\"\n}",
            CURLOPT_HTTPHEADER => array(
                "Accept: application/json",
                "Content-Type: application/json",
                "Authorization: Bearer " . $this->smsToApi
            ),
        ));

        $response = curl_exec($curl);
        curl_close($curl);

        $response = json_decode($response);
        if ($response->success) {
            $shortLink = GeneralUtility::makeInstance(ShortLink::class);
            $shortLink->setShorlinkId($response->data->id);
            $shortLink->setFullLink($response->data->fullLink);
            $this->shortlinkRepository->add($shortLink);

            $booking->setShortlink($shortLink);
            $this->bookingRepository->update($booking);
            $this->persistenceManager->persistAll();
        }
    }

    private function getBaseUrl() {
        $pageIdentifier = 1;
        $siteFinder = GeneralUtility::makeInstance(SiteFinder::class);
        $site = $siteFinder->getSiteByPageId($pageIdentifier);

        $uri = $site->getRouter()->generateUri($pageIdentifier);
        return $uri->__toString();
    }

    // Delete shortlinks
    public function deleteShortLink(int $shortLinkId)
    {
        $curl = curl_init();

        curl_setopt_array($curl, array(
        CURLOPT_URL => "https://sms.to/api/v1/shortlinks/" . $shortLinkId . "/delete",
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => "",
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => "POST",
        CURLOPT_POSTFIELDS =>"",
        CURLOPT_HTTPHEADER => array(
            "Accept: application/json",
            "Content-Type: application/json",
            "Authorization: Bearer " . $this->smsToApi
        ),
        ));

        curl_exec($curl);
        curl_close($curl);
    }


    private function createBookingReviewUrl(int $bookingId)
    {
        $bookingsOpenForReviewPageId = 24;
        $uri = $this->uriBuilder->reset()->setTargetPageUid($bookingsOpenForReviewPageId);
        // $getArgs = [
        //     'booking' => $bookingId,
        // ];
        $uri = $this->uriBuilder
            ->reset()
            ->setTargetPageUid($bookingsOpenForReviewPageId)
            ->uriFor('bookingsOpenForReview', null, 'Booking', 'JaappRentals', 'Rentals');

        return $uri;
    }

    public function sendSMSToGuest(Booking $booking, bool $isABookingAcceptedNotification)
    {
        $carListing = $booking->getListing();
        $carListingName = $carListing->getMake() . ' ' . $carListing->getModel() . ' ' . $carListing->getYear();
        $phoneNumber = $booking->getGuest()->getUsername();

        if ($isABookingAcceptedNotification){
            $smsShortLink = $this->getShortLink('BookingRequestsForOtherListings');
            $message = $this->utility->localize('bookingApprovedSMS', '', [$carListingName]);
        } else {
            $message = $this->utility->localize('bookingRejectedSMS', '', [$carListingName]);
        }

        SmsSender::sendSMS($phoneNumber, $message);
    }

    public function numberOfHoursToPickup(Booking $booking)
    {
        $pickupDateAndTime = $booking->getStartDate() . ' ' . $booking->getStartTime() . ':00';
        $pickupTimestamp = strtotime($pickupDateAndTime);
        return abs($pickupTimestamp - time())/(60*60);
    }

    // Send 'accepted' booking cancellation SMS to owner/guest
    public function sendBookingCancellationSMS(Booking $booking, string $toWho, bool $reconfirmation = false)
    {
        $carListing = $booking->getListing();
        $carListingName = $carListing->getMake() . ' ' . $carListing->getModel() . ' ' . $carListing->getYear();

        if ($toWho == 'toGuest'){
            $phoneNumber = $booking->getGuest()->getUsername();
            $message = $this->utility->localize('bookingCancelledSMSToGuest', '', [$carListingName]);
        }

        if ($toWho == 'toOwner') {
            $phoneNumber = $booking->getOwner()->getUsername();
            $message = $this->utility->localize('bookingCancelledSMSToHost', '', [$carListingName]);
        }

        if ($reconfirmation) {
            $message = "The booking for your $carListingName has been automatically cancelled and deleted because the guest did not re-confirm the booking";
        }

        SmsSender::sendSMS($phoneNumber, $message);
    }

    public function countNewBookingNotifications(Owner $userObject, string $forWho)
    {
        $table = 'tx_jaapprentals_domain_model_booking';
        $queryBuilder = GeneralUtility::makeInstance(ConnectionPool::class)
            ->getQueryBuilderForTable($table);

        // Build where() expression of QueryBuilder
        $whereExpressions = [];
        if ($forWho == 'owner') {
            $whereExpressions[] = $queryBuilder->expr()->gt('crdate', $queryBuilder->createNamedParameter($userObject->getBookingsLastRead(), \PDO::PARAM_INT));
            $whereExpressions[] = $queryBuilder->expr()->eq('owner', $queryBuilder->createNamedParameter($userObject->getUid(), \PDO::PARAM_INT));
            $whereExpressions[] = $queryBuilder->expr()->eq('status', $queryBuilder->createNamedParameter($this->bookingStatuses['pending']));
            $whereExpressions[] = $queryBuilder->expr()->gt('start_timestamp', time());
        }
        if ($forWho == 'guest') {
            $whereExpressions[] = $queryBuilder->expr()->gt('timestamp_booking_accepted', $queryBuilder->createNamedParameter($userObject->getBookingsLastRead(), \PDO::PARAM_INT));
            $whereExpressions[] = $queryBuilder->expr()->eq('guest', $queryBuilder->createNamedParameter($userObject->getUid(), \PDO::PARAM_INT));
            $whereExpressions[] = $queryBuilder->expr()->eq('status', $queryBuilder->createNamedParameter($this->bookingStatuses['accepted']));
        }

        return $queryBuilder
            ->count('uid')
            ->from($table)
            ->where(...$whereExpressions)
            ->execute()
            ->fetchColumn(0);
    }

}
