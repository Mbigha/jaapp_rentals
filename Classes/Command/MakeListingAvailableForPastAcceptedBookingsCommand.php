<?php
namespace Jaapp\JaappRentals\Command;

use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use TYPO3\CMS\Core\Database\Connection;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3\CMS\Core\Database\ConnectionPool;

class MakeListingAvailableForPastAcceptedBookingsCommand extends Command
{
    /**
     * Configure the command by defining the name, options and arguments
     */
    protected function configure()
    {
        $this->setHelp('Makes car listings available again for booking after the accepted booking has ended');
    }

    /**
     * Executes the command for showing sys_log entries
     *
     * @param InputInterface $input
     * @param OutputInterface $output
     * @return int error code
     */
    protected function execute(InputInterface $input, OutputInterface $output)
    {
        $table = 'tx_jaapprentals_domain_model_booking';
        $queryBuilder = GeneralUtility::makeInstance(ConnectionPool::class)->getQueryBuilderForTable($table);
        $statement = $queryBuilder
            ->select('listing')
            ->from($table)
            ->where(
                $queryBuilder->expr()->eq('status', $queryBuilder->createNamedParameter('accepted')),
                $queryBuilder->expr()->lt('end_timestamp', $queryBuilder->createNamedParameter(time(), \PDO::PARAM_INT))
            )
            ->execute();
        while ($row = $statement->fetch()) {
            $this->updateListing($row['listing']);
        }

        return 0;
    }

    private function updateListing(int $listingUid)
    {
        $table = 'tx_jaapprentals_domain_model_carlisting';
        GeneralUtility::makeInstance(ConnectionPool::class)
            ->getConnectionForTable($table)
            ->update(
                $table,
                ['status' => 1],
                ['uid' => (int)$listingUid],
                [Connection::PARAM_INT]
            );
    }
}
