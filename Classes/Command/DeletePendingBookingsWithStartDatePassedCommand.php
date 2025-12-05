<?php
namespace Jaapp\JaappRentals\Command;

use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3\CMS\Core\Database\ConnectionPool;

class DeletePendingBookingsWithStartDatePassedCommand extends Command
{
    /**
     * Configure the command by defining the name, options and arguments
     */
    protected function configure()
    {
        $this->setHelp('Automatically delete Pending bookings where start date and time have passed');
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
        $affectedRows = $queryBuilder
            ->delete($table)
            ->where(
                $queryBuilder->expr()->eq('status', $queryBuilder->createNamedParameter('pending')),
                $queryBuilder->expr()->lt('start_timestamp', $queryBuilder->createNamedParameter(time(), \PDO::PARAM_INT))
            )
            ->execute();

        return 0;
    }
}
