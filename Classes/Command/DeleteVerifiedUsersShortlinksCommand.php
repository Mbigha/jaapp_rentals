<?php
namespace Jaapp\JaappRentals\Command;

use Jaapp\JaappRentals\Helpers\BookingControllerHelper;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3\CMS\Core\Database\ConnectionPool;

class DeleteVerifiedUsersShortlinksCommand extends Command
{
    /**
     * Configure the command by defining the name, options and arguments
     */
    protected function configure()
    {
        $this->setHelp('Deletes shortlinks for verified users');
    }

    /**
     *
     * @param InputInterface $input
     * @param OutputInterface $output
     * @return int error code
     */
    protected function execute(InputInterface $input, OutputInterface $output)
    {
        $usersTable = 'fe_users';
        $bookingControllerHelper = GeneralUtility::makeInstance(BookingControllerHelper::class);
        $connection = GeneralUtility::makeInstance(ConnectionPool::class)
            ->getConnectionForTable($usersTable);

        $queryBuilder = GeneralUtility::makeInstance(ConnectionPool::class)->getQueryBuilderForTable($usersTable);
        $statement = $queryBuilder->select('redirect_url_after_verify', 'uid')
            ->from($usersTable)
            ->where(
                $queryBuilder->expr()->eq(
                    'account_verification_status',
                    $queryBuilder->createNamedParameter('verified')
                ),
                $queryBuilder->expr()->neq(
                    'redirect_url_after_verify',
                    $queryBuilder->createNamedParameter('')
                )
            )
            ->execute();
        while ($row = $statement->fetch()) {
            $stringParts = explode('|', $row['redirect_url_after_verify']);
            $bookingControllerHelper->deleteShortLink(intval($stringParts[1]));
            $connection->update(
                $usersTable,
                ['redirect_url_after_verify' => ''],
                ['uid' => $row['uid']]
            );
        }

        return 0;
    }
}
