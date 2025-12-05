<?php
namespace Jaapp\JaappRentals\Command;

use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3\CMS\Core\Database\ConnectionPool;

class ShowReviewsWithReviewWindowPassedCommand extends Command
{

    /**
     * Configure the command by defining the name, options and arguments
     */
    protected function configure()
    {
        $this->setHelp('Shows reviews which are still hidden and the review window has closed/passed');
    }

    /**
     * Executes the command for showing reviews which are still hidden and the review window has closed
     *
     * @param InputInterface $input
     * @param OutputInterface $output
     * @return int error code
     */
    protected function execute(InputInterface $input, OutputInterface $output)
    {
        $table = 'tx_jaapprentals_domain_model_review';

        $queryBuilder = GeneralUtility::makeInstance(ConnectionPool::class)->getQueryBuilderForTable($table);
        $queryBuilder
            ->update($table)
            ->where(
                $queryBuilder->expr()->eq('show_review', $queryBuilder->createNamedParameter(0, \PDO::PARAM_INT)),
                $queryBuilder->expr()->lt('review_window_close_timestamp', $queryBuilder->createNamedParameter(time(), \PDO::PARAM_INT))
            )
            ->set('show_review', 1)
            ->execute();

        return 0;
    }
}
