<?php

declare(strict_types=1);

namespace Jaapp\JaappRentals\Domain\Repository;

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
 * The repository for Reviews
 */
class ReviewRepository extends \TYPO3\CMS\Extbase\Persistence\Repository
{
    protected $table = 'tx_jaapprentals_domain_model_review';

    /**
     * @param array $reviewData
     */
    public function createReview(array $reviewData)
    {
        $table = 'tx_jaapprentals_domain_model_review';
        $connectionPool = GeneralUtility::makeInstance(ConnectionPool::class);
        $connection = $connectionPool->getConnectionForTable($table);
        $connection->insert(
        $table, 
        $reviewData
        );
        return (int) $connection->lastInsertId($table);
    }

    /**
     * @param CarListing $carListing
     * @param int $offset
     * @param bool $count
     * @param int $itemsPerPage
     */
    public function getListingReviews(CarListing $carListing, int $offset = 0, bool $count = false, int $itemsPerPage = -1)
    {
        $query = $this->createQuery();
        $query->matching(
        $query->logicalAnd(
        [
        $query->equals('carlisting', $carListing), 
        $query->equals('showReview', 1)
        ]
        )
        );
        if ($count) {
            return $query->count();
        } else {
            $query->setOffset($offset);
            if ($itemsPerPage != -1) {
                $query->setLimit($itemsPerPage);
            }
            return $query->execute();
        }
    }

    /**
     * @param CarListing $carListing
     */
    public function getReviewsAverageRating(CarListing $carListing)
    {
        $queryBuilder = GeneralUtility::makeInstance(ConnectionPool::class)->getQueryBuilderForTable($this->table);
        $result = $queryBuilder->addSelectLiteral($queryBuilder->expr()->avg('rating', 'averageRating'))->from($this->table)->where(
        $queryBuilder->expr()->eq('carlisting', $queryBuilder->createNamedParameter($carListing->getUid(), \PDO::PARAM_INT)), 
        $queryBuilder->expr()->eq('show_review', $queryBuilder->createNamedParameter(1, \PDO::PARAM_INT)), 
        $queryBuilder->expr()->neq('rating', $queryBuilder->createNamedParameter(0, \PDO::PARAM_INT))
        )->execute()->fetch();
        if ($result['averageRating']) {
            $rating = substr($result['averageRating'], 0, 3);
        } else {
            $rating = 0;
        }
        return $rating;
    }

    /**
     * @param Owner $owner
     */
    public function getOwnerReviewsCount(Owner $owner)
    {
        $listings = $owner->getCarListings();
        $count = 0;
        foreach ($listings as $listing) {
            $count += $this->getListingReviews($listing, 0, true);
        }
        return $count;
    }
}
