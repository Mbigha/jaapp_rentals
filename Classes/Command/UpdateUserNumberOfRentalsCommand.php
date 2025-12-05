<?php

namespace Jaapp\JaappRentals\Command;

use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3\CMS\Core\Database\ConnectionPool;

class UpdateUserNumberOfRentalsCommand extends Command
{
    /**
     * Configure the command by defining the name, options and arguments
     */
    protected function configure()
    {
        $this->setHelp('Updates number of rentals for users');
    }

    /**
     * Executes the command for showing sys_log entries
     *
     * @param InputInterface $input
     * @param OutputInterface $output
     */
    protected function execute(InputInterface $input, OutputInterface $output)
    {
        $bookingTable = 'tx_jaapprentals_domain_model_booking';
        $usersTable = 'fe_users';
        $currentDate = date("m/d/Y");
        $connectionPool = GeneralUtility::makeInstance(ConnectionPool::class);
        $bookingQuerybuilder = $connectionPool->getQueryBuilderForTable($bookingTable);
        $usersQuerybuilder = $connectionPool->getQueryBuilderForTable($usersTable);
        $statement = $bookingQuerybuilder
            ->select('guest')
            ->addSelectLiteral($bookingQuerybuilder->expr()->count('guest', 'count'))
            ->from($bookingTable)
            ->where(
                $bookingQuerybuilder->expr()->eq('status', $bookingQuerybuilder->createNamedParameter('accepted')),
                $bookingQuerybuilder->expr()->eq('end_date', $bookingQuerybuilder->createNamedParameter($currentDate))
            )
            ->groupBy('guest')
            ->execute();

        // Update number of rentals for users. ie guest
        while ($row = $statement->fetchAssociative()) {
            $userTableConnection = $connectionPool->getConnectionForTable($usersTable);
            $numberOfRentals = $userTableConnection->select(
                ['number_of_rentals'],
                $usersTable,
                ['uid' => $row['guest']]
            )
            ->fetchFirstColumn();

            $connectionPool->getConnectionForTable($usersTable)
                ->update(
                    $usersTable,
                    ['number_of_rentals' => ($numberOfRentals[0] + $row['count'])],
                    ['uid' => (int)$row['guest']]
                );
        }

        return 0;
    }
}
