<?php


namespace Jaapp\JaappRentals\Domain\Repository;

use TYPO3\CMS\Core\Database\Connection;
use TYPO3\CMS\Core\Database\ConnectionPool;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3\CMS\Core\Database\Query\Restriction\HiddenRestriction;

class RegisteredUserRepository extends OwnerRepository
{
    private $tableName = 'fe_users';

    public static function findUserByPhoneNumber(string $phoneNumber) {
        $tableName = 'fe_users';
        $queryBuilder = GeneralUtility::makeInstance(ConnectionPool::class)
            ->getConnectionForTable($tableName)->createQueryBuilder();
        $queryBuilder
            ->getRestrictions()
            ->removeByType(HiddenRestriction::class);

        return $queryBuilder
            ->count('uid')
            ->from($tableName)
            ->where(
                $queryBuilder->expr()->eq('username', $queryBuilder->createNamedParameter($phoneNumber)),
            )
            ->execute()
            ->fetchColumn(0);
    }

    /**
     * Sets forgot hash for passed phone number.
     *
     * @param string $phoneNumber
     * @param string $hash
     */
    public static function updateForgotHashForUserByPhoneNumber(string $phoneNumber, string $hash): void
    {
        $tableName = 'fe_users';
        $queryBuilder = GeneralUtility::makeInstance(ConnectionPool::class)
            ->getConnectionForTable($tableName)->createQueryBuilder();
        $query = $queryBuilder
            ->update($tableName)
            ->where(
                $queryBuilder->expr()->eq(
                    'username',
                    $queryBuilder->createNamedParameter($phoneNumber)
                )
            )
            ->set('felogin_forgotHash', $hash)
        ;
        $query->execute();
    }

    /**
     * Inserts the Facebook user id for a user signing up using Facebook.
     *
     * @param int $userId
     * @param string $facebookUserId
     */
    public static function insertFacebookUserId(int $userId, string $facebookUserId) {
        $tableName = 'fe_users';
        GeneralUtility::makeInstance(ConnectionPool::class)
            ->getConnectionForTable($tableName)
            ->update(
                $tableName,
                ['tx_jaapprentals_facebookUserId' => $facebookUserId],
                ['uid' => $userId]
            );
    }

    /**
     * Inserts the social user identifier for a user signing up using social sign-in.
     *
     * @param int $userId
     * @param string $socialIdentifier
     */
    public static function insertSocialUserIdentifier(int $userId, string $socialIdentifier) {
        $tableName = 'fe_users';
        GeneralUtility::makeInstance(ConnectionPool::class)
            ->getConnectionForTable($tableName)
            ->update(
                $tableName,
                ['tx_jaapprentals_socialidentifier' => $socialIdentifier],
                ['uid' => $userId]
            );
    }

    /**
     * Checks if a Facebook user is present in the database
     *
     * @param string $facebookUserId
     */
    public static function getUserUidIdFromFacebookuserId(string $facebookUserId) {
        $tableName = 'fe_users';
        $queryBuilder = GeneralUtility::makeInstance(ConnectionPool::class)->getQueryBuilderForTable($tableName);
        $queryBuilder
            ->getRestrictions()
            ->removeByType(HiddenRestriction::class);

        $resultRow = $queryBuilder
            ->select('uid')
            ->from($tableName)
            ->where(
                $queryBuilder->expr()->eq('tx_jaapprentals_facebookUserId', $queryBuilder->createNamedParameter($facebookUserId))
            )
            ->execute()
            ->fetch();

        return $resultRow['uid'];
    }

    public static function getUserUidIdFromSocialIdentifier(string $identifier) {
        $tableName = 'fe_users';
        $queryBuilder = GeneralUtility::makeInstance(ConnectionPool::class)->getQueryBuilderForTable($tableName);
        $queryBuilder
            ->getRestrictions()
            ->removeByType(HiddenRestriction::class);

        $resultRow = $queryBuilder
            ->select('uid')
            ->from($tableName)
            ->where(
                $queryBuilder->expr()->eq('tx_jaapprentals_socialidentifier', $queryBuilder->createNamedParameter($identifier))
            )
            ->execute()
            ->fetch();

        return $resultRow['uid'];
    }

    public static function socialUserExists(string $identifier, string $additionalCondition) {
        $tableName = 'fe_users';
        $queryBuilder = GeneralUtility::makeInstance(ConnectionPool::class)->getQueryBuilderForTable($tableName);
        $queryBuilder
            ->getRestrictions()
            ->removeByType(HiddenRestriction::class);

        $whereExpressions = [
            $queryBuilder->expr()->eq('tx_jaapprentals_socialidentifier', $queryBuilder->createNamedParameter($identifier))
        ];
        switch ($additionalCondition) {
            case 'andHasNoPhoneNumber':
                $whereExpressions[] = $queryBuilder->expr()->eq('username', $queryBuilder->createNamedParameter(''));
                break;
            case 'andhasPhoneNumberButAccountIsDisabled':
                $whereExpressions[] = $queryBuilder->expr()->neq('username', $queryBuilder->createNamedParameter(''));
                $whereExpressions[] = $queryBuilder->expr()->eq('disable', $queryBuilder->createNamedParameter(1, \PDO::PARAM_INT));
                break;
            case 'hasPhoneNumberAndAccountIsNotDisabled':
                $whereExpressions[] = $queryBuilder->expr()->neq('username', $queryBuilder->createNamedParameter(''));
                $whereExpressions[] = $queryBuilder->expr()->eq('disable', $queryBuilder->createNamedParameter(0, \PDO::PARAM_INT));
                break;
            default:

        }

        $count = $queryBuilder
            ->count('uid')
            ->from($tableName)
            ->where(...$whereExpressions)
            ->execute()
            ->fetchColumn(0);

        return ($count == 1) ? true : false;
    }

    /**
     * Find user by uid and phone number.
     *
     * @param string $phoneNumber
     * @param int $userUid
     */
    public static function findUserByPhoneNumberAndUid(string $phoneNumber, int $userUid) {
        $tableName = 'fe_users';
        $queryBuilder = GeneralUtility::makeInstance(ConnectionPool::class)
            ->getConnectionForTable($tableName)->createQueryBuilder();
        $queryBuilder
            ->getRestrictions()
            ->removeByType(HiddenRestriction::class);

        $count = $queryBuilder
            ->count('uid')
            ->from($tableName)
            ->where(
                $queryBuilder->expr()->eq('username', $queryBuilder->createNamedParameter($phoneNumber)),
                $queryBuilder->expr()->eq('uid', $queryBuilder->createNamedParameter($userUid, \PDO::PARAM_INT))
            )
            ->execute()
            ->fetchColumn(0);

        return $count;
    }
}
