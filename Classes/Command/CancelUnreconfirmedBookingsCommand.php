<?php
namespace Jaapp\JaappRentals\Command;

use Jaapp\JaappRentals\Helpers\BookingControllerHelper;
use Jaapp\JaappRentals\Domain\Repository\BookingRepository;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3\CMS\Core\Database\ConnectionPool;
use Jaapp\JaappRentals\Helpers\SmsSender;

class CancelUnreconfirmedBookingsCommand extends Command
{
    private $bookingRepository;

    public function __construct(
        string $name = null,
        BookingRepository $bookingRepository
    )
    {
        parent::__construct($name);
        $this->bookingRepository = $bookingRepository;
    }

    /**
     * Configure the command by defining the name, options and arguments
     */
    protected function configure()
    {
        $this->setHelp('Cancels all bookings which were to be reconfirmed, but were not reconfirmed');
    }

    /**
     *
     * @param InputInterface $input
     * @param OutputInterface $output
     * @return int error code
     */
    protected function execute(InputInterface $input, OutputInterface $output)
    {
        $bookingTable = 'tx_jaapprentals_domain_model_booking';
        $carlistingTable = 'tx_jaapprentals_domain_model_carlisting';

        $bookingControllerHelper = GeneralUtility::makeInstance(BookingControllerHelper::class);
        $connectionBooking = GeneralUtility::makeInstance(ConnectionPool::class)->getConnectionForTable($bookingTable);
        $connectionListing = GeneralUtility::makeInstance(ConnectionPool::class)->getConnectionForTable($carlistingTable);
        $oneDayAgo = strtotime('-1 day');

        $queryBuilder = GeneralUtility::makeInstance(ConnectionPool::class)->getQueryBuilderForTable($bookingTable);
        $statement = $queryBuilder->select('uid', 'listing')
            ->from($bookingTable)
            ->where(
                $queryBuilder->expr()->eq('reconfirmation_status', $queryBuilder->createNamedParameter('toBeReconfirmed')),
                $queryBuilder->expr()->lt(
                    'reconfirmation_status_set_timestamp',
                    $queryBuilder->createNamedParameter($oneDayAgo, \PDO::PARAM_INT)
                )
            )
            ->execute();
        while ($row = $statement->fetch()) {
            $booking = $this->bookingRepository->findByUid($row['uid']);
            $bookingControllerHelper->sendAcceptedBookingCancellationSMS($booking, 'toOwner', true);

            $connectionBooking->delete(
                $bookingTable,
                ['uid' => $row['uid']]
            );
            $connectionListing->update(
                $carlistingTable,
                ['status' => 1],
                ['uid' => $row['listing']]
            );
        }

        return 0;
    }
}
