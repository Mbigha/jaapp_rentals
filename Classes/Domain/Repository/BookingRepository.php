<?php

declare(strict_types=1);

namespace Jaapp\JaappRentals\Domain\Repository;

use Jaapp\JaappRentals\Domain\Model\Booking;
use Jaapp\JaappRentals\Domain\Model\CarListing;
use Jaapp\JaappRentals\Domain\Model\Owner;
use TYPO3\CMS\Core\Database\Connection;
use TYPO3\CMS\Core\Database\ConnectionPool;
use TYPO3\CMS\Core\Utility\GeneralUtility;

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
 * The repository for Bookings
 */
class BookingRepository extends \TYPO3\CMS\Extbase\Persistence\Repository
{
    protected $bookingsPerPage = 5;

    /**
     * Find bookings for a guest
     *
     * @param Owner $guest
     * @param string $bookingStatus
     * @param int $offset
     */
    public function findGuestBookings(Owner $guest, string $bookingStatus, int $offset = 0)
    {
        $query = $this->createQuery();
        $constraints = [];
        $constraints[] = $query->equals('guest', $guest);
        if ($bookingStatus == 'pending') {
            $constraints[] = $query->equals('status', 'pending');
            $constraints[] = $query->greaterThan('startTimestamp', time());
        } else {
            $constraints[] = $query->equals('status', 'accepted');
        }
        $query->matching($query->logicalAnd($constraints));
        $query->setOrderings(['crdate' => \TYPO3\CMS\Extbase\Persistence\QueryInterface::ORDER_DESCENDING]);
        $query->setOffset($offset);
        $query->setLimit($this->bookingsPerPage);
        return $query->execute();
    }

    /**
     * @param Owner $user
     */
    public function getPastBookings(Owner $user)
    {
        $query = $this->createQuery();
        $constraints = [];
        $constraints[] = $query->logicalNot($query->equals('status', 'pending'));
        $constraints[] = $query->logicalOr(
        [
        $query->lessThan('startTimestamp', time()), 
        $query->greaterThan('startTimestamp', strtotime('-3 days'))
        ]
        );
        $constraints[] = $query->logicalOr(
        [
        $query->equals('guest', $user), 
        $query->equals('owner', $user)
        ]
        );
        $query->matching($query->logicalAnd($constraints));
        $query->setOrderings(['crdate' => \TYPO3\CMS\Extbase\Persistence\QueryInterface::ORDER_DESCENDING]);
        $query->setLimit($this->bookingsPerPage);
        return $query->execute();
    }

    /**
     * Find Bookings for an owner
     *
     * @param Owner $owner
     * @param string $bookingStatus
     * @param int $offset
     */
    public function findOwnerBookings(Owner $owner, string $bookingStatus, int $offset = 0)
    {
        $query = $this->createQuery();
        $constraints = [];
        $constraints[] = $query->equals('owner', $owner);
        if ($bookingStatus == 'pending') {
            $constraints[] = $query->equals('status', 'pending');
            $constraints[] = $query->greaterThan('startTimestamp', time());
        } else {
            $constraints[] = $query->equals('status', 'accepted');
        }
        $query->matching($query->logicalAnd($constraints));
        $query->setOrderings(['crdate' => \TYPO3\CMS\Extbase\Persistence\QueryInterface::ORDER_DESCENDING]);

        //        $query->setOffset($offset);
        //        $query->setLimit($this->bookingsPerPage);
        return $query->execute();
    }

    /**
     * Count all bookings for an owner to be used for pagination
     *
     * @param Owner $user
     * @param string $bookingStatus
     * @param string $forWho
     */
    public function countBookings(Owner $user, string $bookingStatus, string $forWho)
    {
        $query = $this->createQuery();
        $constraints = [];
        if ($forWho == 'owner') {
            $constraints[] = $query->equals('owner', $user);
        } else {
            $constraints[] = $query->equals('guest', $user);
        }
        if ($bookingStatus == 'pending') {
            $constraints[] = $query->equals('status', 'pending');
            $constraints[] = $query->greaterThan('startTimestamp', new \DateTime());
        } else {
            $constraints[] = $query->equals('status', 'accepted');
        }
        $query->matching($query->logicalAnd($constraints));
        return count($query->execute());
    }

    /**
     * Checks if currently logged in user has already booked a listing and it is still pending
     *
     * @param CarListing $listing
     * @param Owner $guest
     */
    public function guestAlreadyBookedCar(CarListing $listing, Owner $guest)
    {
        $query = $this->createQuery();
        $query->matching(
        $query->logicalAnd(
        [
        $query->equals('guest', $guest), 
        $query->equals('listing', $listing), 
        $query->equals('status', 'pending'), 
        $query->greaterThan('startTimestamp', new \DateTime())
        ]
        )
        );
        $count = $query->execute()->count();
        return $count > 0;
    }

    /**
     * @param string $function
     * @param int $offset
     * @param Owner $loggedInUser
     */
    public function getBookingsOpenForReviewing(string $function = '', int $offset = 0, Owner $loggedInUser = null)
    {
        $query = $this->createQuery();
        $query->getQuerySettings()->setRespectStoragePage(FALSE);
        $constraints = [
        $query->equals('status', 'accepted'), 
        $query->lessThan('endTimestamp', time()), 
        $query->equals('reviewOpen', 1), 
        $query->equals('reviewReadyForPosting', 0), 
        $query->greaterThan('reviewWindowCloseTimestamp', time())
        ];
        if ($function == 'getAllToSendSMSAfterOpeningReviewWindow') {
            $constraints[] = $query->equals('shortlink', 0);
        }
        if ($loggedInUser) {
            $constraints[] = $query->logicalOr(
            [
            $query->equals('guest', $loggedInUser), 
            $query->equals('owner', $loggedInUser)
            ]
            );
        }
        $query->matching($query->logicalAnd($constraints));
        if ($function == 'getCount') {
            return $query->execute()->count();
        } elseif ($function == 'getAll' || $function == 'getAllToSendSMSAfterOpeningReviewWindow') {
            return $query->execute();
        } else {
            $query->setOrderings(['crdate' => \TYPO3\CMS\Extbase\Persistence\QueryInterface::ORDER_DESCENDING]);
            $query->setOffset($offset);

            //            $query->setLimit($this->bookingsPerPage);
            return $query->execute();
        }
    }

    /**
     * Get bookings to send reminders to write reviews 2 days after end of the booking.
     */
    public function getBookingsForSendingRemindersTwoDaysAfterBookingEnd()
    {
        $query = $this->createQuery();
        $query->getQuerySettings()->setRespectStoragePage(FALSE);
        $daysAgoTimestamp = strtotime('-2 days');
        $constraints = [
        $query->equals('reviewOpen', 1), 
        $query->equals('afterTwoDaysReviewReminderSent', 0), 
        $query->lessThan('endTimestamp', $daysAgoTimestamp), 
        $query->logicalOr(
        [
        $query->equals('guestHasWrittenReview', 0), 
        $query->equals('ownerHasWrittenReview', 0)
        ]
        )
        ];
        $query->matching($query->logicalAnd($constraints));
        return $query->execute();
    }

    /**
     * Gets bookings whose shortlinks are to be deleted both from the database and usin the API.
     */
    public function getBookingsToDeleteShortlinks()
    {
        $query = $this->createQuery();
        $query->getQuerySettings()->setRespectStoragePage(FALSE);
        $constraints = [
        $query->equals('reviewOpen', 1), 
        $query->lessThan('reviewWindowCloseTimestamp', time())
        ];
        $query->matching($query->logicalAnd($constraints));
        return $query->execute();
    }

    /**
     * Get bookings which must be reconfirmed.
     */
    public function getBookingsToBeReconfirmed()
    {
        $query = $this->createQuery();
        $query->getQuerySettings()->setRespectStoragePage(FALSE);
        $twoDaysAgoTimestamp = strtotime('-2 days');
        $threeDaysAheadTimestamp = strtotime('+3 days');
        $constraints = [
        $query->equals('status', 'accepted'), 
        $query->equals('reconfirmationStatusSetTimestamp', 0), 
        $query->greaterThan('startTimestamp', $threeDaysAheadTimestamp), 
        $query->lessThan('crdate', $twoDaysAgoTimestamp)
        ];
        $query->matching($query->logicalAnd($constraints));
        return $query->execute();
    }

    /**
     * @param Booking $booking
     * @param array $dates
     */
    public function insertNotAvailableDates(Booking $booking, array $dates)
    {
        $pid = 14;
        $insertRows = [];
        foreach ($dates as $date) {
            $row = [
            (int) $booking->getUid(), 
            (int) $booking->getListing()->getUid(), 
            (string) $date, 
            14
            ];
            $insertRows[] = $row;
        }
        $table = 'tx_jaapprentals_domain_model_notavailabledate';
        GeneralUtility::makeInstance(ConnectionPool::class)->getConnectionForTable($table)->bulkInsert(
        $table, 
        $insertRows, 
        ['booking', 'carlisting', 'date', 'pid'], 
        [
        Connection::PARAM_INT, 
        Connection::PARAM_STR
        ]
        );
    }
}
