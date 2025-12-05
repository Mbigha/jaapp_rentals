<?php
namespace Jaapp\JaappRentals\Command;

use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3\CMS\Core\Database\ConnectionPool;

class DeletePastConfirmedBookingsCommand extends Command
{
    /**
     * Configure the command by defining the name, options and arguments
     */
    protected function configure()
    {
        $this->setHelp('Automatically deletes past confirmed bookings that have passed');
    }

    /**
     *
     *
     * @param InputInterface $input
     * @param OutputInterface $output
     * @return int error code
     */
    protected function execute(InputInterface $input, OutputInterface $output)
    {
        $table = 'tx_jaapprentals_domain_model_booking';
        $daysAgoTimestamp = strtotime('-10 days');
        $queryBuilder = GeneralUtility::makeInstance(ConnectionPool::class)->getQueryBuilderForTable($table);
        $affectedRows = $queryBuilder
            ->delete($table)
            ->where(
                $queryBuilder->expr()->eq('status', $queryBuilder->createNamedParameter('accepted')),
                $queryBuilder->expr()->lte(
                    'end_timestamp',
                    $queryBuilder->createNamedParameter($daysAgoTimestamp, \PDO::PARAM_INT))
            )
            ->execute();

        return 0;
    }
}
