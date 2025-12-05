<?php
namespace Jaapp\JaappRentals\Command;

use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3\CMS\Core\Database\ConnectionPool;
use Jaapp\JaappRentals\Helpers\BookingControllerHelper;
use Jaapp\JaappRentals\Domain\Repository\BookingRepository;

class DeleteShortlinksForBookingsWithCloseReviewWindowCommand extends Command
{
    private $bookingControllerHelper;
    private $bookingRepository;

    public function __construct(
        string $name = null,
        BookingControllerHelper $bookingControllerHelper,
        BookingRepository $bookingRepository
    )
    {
        parent::__construct($name);
        $this->bookingControllerHelper = $bookingControllerHelper;
        $this->bookingRepository = $bookingRepository;
    }

    /**
     * Configure the command by defining the name, options and arguments
     */
    protected function configure()
    {
        $this->setHelp('Automatically deletes shortlinks of bookings whose review window has passed/closed');
    }

    /**
     *
     * @param InputInterface $input
     * @param OutputInterface $output
     * @return int error code
     */
    protected function execute(InputInterface $input, OutputInterface $output)
    {
        $shortLinksTable = 'tx_jaapprentals_domain_model_shortlink';
        $queryBuilder = GeneralUtility::makeInstance(ConnectionPool::class)->getQueryBuilderForTable($shortLinksTable);

        $bookings = $this->bookingRepository->getBookingsToDeleteShortlinks();
        foreach ($bookings as $booking) {
            $shortlinkId = $booking->getShortlink()->getShorlinkId();
            $this->bookingControllerHelper->deleteShortLink($shortlinkId);

            $queryBuilder
                ->delete($shortLinksTable)
                ->where(
                    $queryBuilder->expr()->eq('shorlink_id', $queryBuilder->createNamedParameter($shortlinkId, \PDO::PARAM_INT))
                )
                ->execute();
        }

        return 0;
    }
}
