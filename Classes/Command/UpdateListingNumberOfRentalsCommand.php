<?php

namespace Jaapp\JaappRentals\Command;

use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use TYPO3\CMS\Core\Database\ConnectionPool;
use TYPO3\CMS\Core\Utility\GeneralUtility;

class UpdateListingNumberOfRentalsCommand extends \Symfony\Component\Console\Command\Command
{
    /**
     * Configure the command by defining the name, options and arguments
     */
    protected function configure()
    {
        $this->setHelp('Updates number of rentals for listings');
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
        $listingsTable = 'tx_jaapprentals_domain_model_carlisting';
        $currentDate = date("m/d/Y");
        $connectionPool = GeneralUtility::makeInstance(ConnectionPool::class);
        $bookingQuerybuilder = $connectionPool->getQueryBuilderForTable($bookingTable);
        $statement = $bookingQuerybuilder
            ->select('listing')
            ->from($bookingTable)
            ->where(
                $bookingQuerybuilder->expr()->eq('status', $bookingQuerybuilder->createNamedParameter('accepted')),
                $bookingQuerybuilder->expr()->eq('end_date', $bookingQuerybuilder->createNamedParameter($currentDate))
            )
            ->execute();

        // Update number of rentals for listings.
        while ($row = $statement->fetchAssociative()) {
            $listingTableConnection = $connectionPool->getConnectionForTable($listingsTable);
            $numberOfRentals = $listingTableConnection->select(
                ['number_of_trips'],
                $listingsTable,
                ['uid' => $row['listing']]
            )->fetchFirstColumn();

            $connectionPool->getConnectionForTable($listingsTable)
                ->update(
                    $listingsTable,
                    ['number_of_trips' => ($numberOfRentals[0] + 1)],
                    ['uid' => (int)$row['listing']]
                );
        }

        return 0;
    }
}
