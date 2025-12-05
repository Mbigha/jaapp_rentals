<?php

declare(strict_types=1);

namespace Jaapp\JaappRentals\Domain\Repository;

use Jaapp\JaappRentals\Domain\Model\ListingDemand;
use TYPO3\CMS\Core\Database\ConnectionPool;
use TYPO3\CMS\Core\Database\Query\QueryBuilder;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3\CMS\Core\Database\Connection;

/***
 *
 * This file is part of the "Jaapp Rentals" Extension for TYPO3 CMS.
 *
 * For the full copyright and license information, please read the
 * LICENSE.txt file that was distributed with this source code.
 *
 *  (c) 2020
 *
 ***/

/**
 * The repository for CarListings
 */
class CarListingRepository extends \TYPO3\CMS\Extbase\Persistence\Repository
{
    private $searchDistance = 25;
    protected function getSearchDistance()
    {
        return $this->searchDistance;
    }

    /**
     * @param ListingDemand $demand
     * @param array $featuresFilter
     * @param int $numberOfItemsPerPage
     * @param $get
     * @param int $offset
     */
    public function getDemandedCarListings(
    ListingDemand $demand, 
    array $featuresFilter = [], 
    int $numberOfItemsPerPage, 
    $get = [], 
    int $offset = 0
    )
    {
        $connection = GeneralUtility::makeInstance(ConnectionPool::class)->getConnectionForTable('tx_jaapprentals_domain_model_carlisting');

        // Distance in miles.
        $distance = '( 3959 * acos( cos( radians(' . $demand->getLatitude() . ') ) * cos( radians( lattitude ) ) * cos( radians( longitude ) - radians(' . $demand->getLongitude() . ') ) + sin( radians(' . $demand->getLatitude() . ') ) * sin( radians( lattitude ) ) ) ) AS distance';
        $queryBuilder = $connection->createQueryBuilder();
        $searchDistance = 26;

        // 26 miles
        $whereExpressions = [
        $queryBuilder->expr()->eq('l.deleted', 0), 
        $queryBuilder->expr()->eq('l.status', 1), 
        $queryBuilder->expr()->eq('l.availability', 1), 
        $queryBuilder->expr()->eq('l.hidden', 0)
        ];

        // Remove all restrictions
        $queryBuilder->getRestrictions()->removeAll();
        $queryBuilder->select('l.uid')->addSelectLiteral($distance)->from('tx_jaapprentals_domain_model_carlisting', 'l')->join(
        'l', 
        'tx_jaapprentals_domain_model_notavailabledate', 
        'd', 
        (string) $queryBuilder->expr()->andX(
        $queryBuilder->expr()->eq('l.uid', $queryBuilder->quoteIdentifier('d.carlisting')), 
        $queryBuilder->expr()->in(
        'd.date', 
        $queryBuilder->createNamedParameter(
        $this->getDatesFromRange($demand->getPickupDate(), $demand->getReturnDate()), 
        Connection::PARAM_STR_ARRAY
        )
        )
        )
        )->join(
        'd', 
        'tx_jaapprentals_domain_model_booking', 
        'b', 
        $queryBuilder->expr()->eq('b.uid', $queryBuilder->quoteIdentifier('d.booking'))
        )->where(...$whereExpressions)->andWhere(
        $queryBuilder->expr()->orX(
        $queryBuilder->expr()->eq('d.booking', $queryBuilder->createNamedParameter(0, \PDO::PARAM_INT)), 
        $queryBuilder->expr()->andX(
        $queryBuilder->expr()->gt('d.booking', $queryBuilder->createNamedParameter(0, \PDO::PARAM_INT)), 
        $queryBuilder->expr()->eq('b.status', $queryBuilder->createNamedParameter('accepted'))
        )
        )
        )->add('having', 'distance <= ' . $searchDistance)->groupBy('l.uid');
        $results = $queryBuilder->execute()->fetchAllAssociative();
        $notAvailableListingIds = [];
        foreach ($results as $item) {
            $notAvailableListingIds[] = $item['uid'];
        }

        // Fetch available listings
        $queryBuilder = $connection->createQueryBuilder();
        $queryBuilder->select('l.uid')->addSelectLiteral($distance)->from('tx_jaapprentals_domain_model_carlisting', 'l')->add('having', 'distance <= ' . $searchDistance)->groupBy('l.uid');
        if (!empty($notAvailableListingIds)) {
            $whereExpressions[] = $queryBuilder->expr()->notIn(
            'l.uid', 
            $queryBuilder->createNamedParameter(
            $notAvailableListingIds, 
            Connection::PARAM_INT_ARRAY
            )
            );
        }

        // Features filter
        if (!empty($featuresFilter)) {
            $queryBuilder->addSelectLiteral($queryBuilder->expr()->count('f.uid_local', 'count'))->join(
            'l', 
            'tx_jaapprentals_carlisting_feature_mm', 
            'f', 
            (string) $queryBuilder->expr()->andX(
            $queryBuilder->expr()->eq('l.uid', $queryBuilder->quoteIdentifier('f.uid_local')), 
            $queryBuilder->expr()->in(
            'f.uid_foreign', 
            $queryBuilder->createNamedParameter(
            $featuresFilter, 
            Connection::PARAM_INT_ARRAY
            )
            )
            )
            );
            $queryBuilder->add(
            'having', 
            'distance <= ' . $searchDistance . ' AND COUNT(`l`.`uid`) = ' . count($featuresFilter)
            );
        }

        // Sortby filter
        if ($get['sortBy']) {
            $sortBy = $get['sortBy'];
            if ($sortBy == 'priceLowToHigh') {
                $queryBuilder->orderBy('l.price_per_day');
            }
            if ($sortBy == 'priceHighToLow') {
                $queryBuilder->orderBy('l.price_per_day', 'DESC');
            }
            if ($sortBy == 'rating') {
                $queryBuilder->orderBy('l.rating_value', 'DESC');
            }
            if ($sortBy == 'distanceAway') {
                $queryBuilder->orderBy('distance');
            }
        }

        // Price range filter
        if ((int) $get['priceRangeChanged'] == 0) {
            $get['priceRange'] = '';
        } else {
            $price = (int) $get['priceRange'];
            if ($price == 10000) {
                $whereExpressions[] = $queryBuilder->expr()->lte(
                'l.price_per_day', 
                $queryBuilder->createNamedParameter($price)
                );
            }
            if ($price > 10000) {
                $whereExpressions[] = $queryBuilder->expr()->gte(
                'l.price_per_day', 
                $queryBuilder->createNamedParameter($price)
                );
            }
        }

        // Vehicle make filter
        if ($demand->getMake()) {
            $whereExpressions[] = $queryBuilder->expr()->eq(
            'l.make', 
            $queryBuilder->createNamedParameter($demand->getMake())
            );
        }

        // Vehicle make filter
        if ($demand->getModel()) {
            $whereExpressions[] = $queryBuilder->expr()->eq(
            'l.model', 
            $queryBuilder->createNamedParameter($demand->getModel())
            );
        }

        // Transmission filter
        if ($demand->getTransmission()) {
            $whereExpressions[] = $queryBuilder->expr()->eq(
            'l.transmission', 
            $queryBuilder->createNamedParameter($demand->getTransmission())
            );
        }

        // Year filter
        if ($demand->getYear()) {
            $whereExpressions[] = $queryBuilder->expr()->eq(
            'l.year', 
            $queryBuilder->createNamedParameter($demand->getYear())
            );
        }

        // Fuel type filter
        if ($demand->getFuelType()) {
            $whereExpressions[] = $queryBuilder->expr()->eq(
            'l.fuel_type', 
            $queryBuilder->createNamedParameter($demand->getFuelType())
            );
        }
        if ($get['instantBooking']) {
            $whereExpressions[] = $queryBuilder->expr()->eq(
            'l.instant_booking', 
            $queryBuilder->createNamedParameter(1)
            );
        }

        // Color filter
        if ($demand->getColor()) {
            $whereExpressions[] = $queryBuilder->expr()->eq(
            'l.color', 
            $queryBuilder->createNamedParameter($demand->getColor())
            );
        }

        // Seats filter
        if ($get['numberOfSeats']) {
            $numberOfSeats = (int) $get['numberOfSeats'];
            if ($numberOfSeats == 11) {
                $whereExpressions[] = $queryBuilder->expr()->gte(
                'l.number_of_seats', 
                $queryBuilder->createNamedParameter($numberOfSeats)
                );
            } else {
                $whereExpressions[] = $queryBuilder->expr()->eq(
                'l.number_of_seats', 
                $queryBuilder->createNamedParameter($numberOfSeats)
                );
            }
        }

        // Vehicle type filter
        if (!empty($get['vehicleTypes'])) {
            $vehicleTypes = array_map('intval', $_GET['vehicleTypes']);
            $whereExpressions[] = $queryBuilder->expr()->in(
            'l.type', 
            $queryBuilder->createNamedParameter($vehicleTypes, Connection::PARAM_INT_ARRAY)
            );
        }
        $totalCount = count($queryBuilder->where(...$whereExpressions)->execute()->fetchAll());
        $queryBuilder->where(...$whereExpressions)->setMaxResults($numberOfItemsPerPage)->setFirstResult($offset);
        $results = $queryBuilder->execute()->fetchAll();
        $resultsWithCount = [
        'listings' => $this->getListingObjects($results), 
        'count' => $totalCount
        ];
        return $resultsWithCount;
    }

    // Fetch vehicle listing objects from the query result
    /**
     * @param array $queryResult
     */
    private function getListingObjects(array $queryResult)
    {
        $listingObjects = [];
        foreach ($queryResult as $item) {
            $listingObject = $this->findByUid($item['uid']);
            $listingObject->setDistanceFromChoosenLocation($item['distance']);
            $listingObjects[] = $listingObject;
        }
        return $listingObjects;
    }

    // Gets Dates from a date range
    /**
     * @param $start
     * @param $end
     */
    public function getDatesFromRange($start, $end)
    {
        $datesArray = [];
        $interval = new \DateInterval('P1D');
        $realEnd = new \DateTime($end);
        $realEnd->add($interval);
        $period = new \DatePeriod(
        new \DateTime($start), 
        $interval, 
        $realEnd
        );
        foreach ($period as $date) {
            $datesArray[] = $date->format('Y-m-d');
        }
        return $datesArray;
    }

    /**
     * Checks the availability of a single listing for a given date range.
     *
     * @param int $listingId
     * @param string $pickupDate
     * @param string $dropoffDate
     */
    public function checkListingAvailability(int $listingId, string $pickupDate, string $dropoffDate)
    {
        $table = 'tx_jaapprentals_domain_model_notavailabledate';
        $queryBuilder = $this->getQueryBuilder($table);
        $whereExpressions = [
        $queryBuilder->expr()->eq('d.carlisting', $queryBuilder->createNamedParameter($listingId, \PDO::PARAM_INT)), 
        $queryBuilder->expr()->in(
        'd.date', 
        $queryBuilder->createNamedParameter(
        $this->getDatesFromRange($pickupDate, $dropoffDate), 
        Connection::PARAM_STR_ARRAY
        )
        )
        ];
        $count = $queryBuilder->count('d.carlisting')->from($table, 'd')->where(...$whereExpressions)->andWhere($queryBuilder->expr()->eq('d.booking', $queryBuilder->createNamedParameter(0, \PDO::PARAM_INT)))->execute()->fetchColumn(0);

        // Count number of listing with the not available date in the given range and booking status is 'accepted'
        $queryBuilderTwo = $this->getQueryBuilder($table);
        $countConsideringBookingStatus = $queryBuilderTwo->count('d.carlisting')->from($table, 'd')->join(
        'd', 
        'tx_jaapprentals_domain_model_booking', 
        'booking', 
        (string) $queryBuilderTwo->expr()->eq('booking.uid', $queryBuilderTwo->quoteIdentifier('d.booking'))
        )->where(
        $queryBuilderTwo->expr()->eq('d.carlisting', $queryBuilderTwo->createNamedParameter($listingId, \PDO::PARAM_INT)), 
        $queryBuilderTwo->expr()->in(
        'd.date', 
        $queryBuilderTwo->createNamedParameter(
        $this->getDatesFromRange($pickupDate, $dropoffDate), 
        Connection::PARAM_STR_ARRAY
        )
        ), 
        $queryBuilderTwo->expr()->eq('booking.status', $queryBuilderTwo->createNamedParameter('accepted'))
        )->execute()->fetchColumn(0);
        $listing = $this->findByUid($listingId);
        $listingStatus = $listing->getStatus();
        $returnString = '';
        if ($count > 0 || $countConsideringBookingStatus > 0) {
            $returnString = 'not-available';
        }
        if ($count + $countConsideringBookingStatus == 0 && $listingStatus == 1) {
            $returnString = 'available';
        }
        return $returnString;
    }

    /**
     * @param $table
     */
    private function getQueryBuilder($table)
    {
        return GeneralUtility::makeInstance(ConnectionPool::class)->getQueryBuilderForTable($table);
    }
}
