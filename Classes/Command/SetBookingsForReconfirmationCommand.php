<?php

namespace Jaapp\JaappRentals\Command;

use Jaapp\JaappRentals\Helpers\BookingControllerHelper;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3\CMS\Core\Database\ConnectionPool;
use Jaapp\JaappRentals\Helpers\SmsSender;
use Jaapp\JaappRentals\Domain\Repository\BookingRepository;

class SetBookingsForReconfirmationCommand extends Command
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
        $this->setHelp('Sets bookings which must be reconfirmed');
    }

    /**
     *
     * @param InputInterface $input
     * @param OutputInterface $output
     * @return int error code
     */
    protected function execute(InputInterface $input, OutputInterface $output)
    {
        $table = 'tx_jaapprentals_domain_model_booking';

        $bookingControllerHelper = GeneralUtility::makeInstance(BookingControllerHelper::class);
        $bookingsForReconfirmationUrl = $bookingControllerHelper->getShortLink('BookingsForReconfirmation');
        $bookings = $this->bookingRepository->getBookingsToBeReconfirmed();
        $connection = GeneralUtility::makeInstance(ConnectionPool::class)
            ->getConnectionForTable($table);
        $guestIdArray = [];

        // bookings/my-booking-requests#accepted-bookings  Url for shortlink to directly open the 'Accepted' tab.
        $message = "You have booking(s) to be re-confirmed. Click $bookingsForReconfirmationUrl to check these bookings" .
            "\n\n Note: These booking(s) will be automatically cancelled if not re-confirmed after 24 hours.";

        foreach ($bookings as $booking) {
            $bookingId = $booking->getUid();
            $connection->update(
                $table,
                [
                    'reconfirmation_status' => 'toBeReconfirmed',
                    'reconfirmation_status_set_timestamp' => time()
                ],
                ['uid' => (int)$bookingId]
            );

            $guest = $booking->getGuest();
            if (!in_array($guest->getUid(), $guestIdArray)) {
                $guestIdArray[] = $guest->getUid();
                SmsSender::sendSMS($guest->getUsername(), $message);
            }
        }

        return 0;
    }
}
