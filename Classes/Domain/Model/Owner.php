<?php
declare(strict_types=1);

namespace Jaapp\JaappRentals\Domain\Model;


use TYPO3\CMS\Extbase\Domain\Model\FileReference;
use TYPO3\CMS\Extbase\Persistence\ObjectStorage;

/***
 *
 * This file is part of the "Jaapp Rentals" Extension for TYPO3 CMS.
 *
 * For the full copyright and license information, please read the
 * LICENSE.txt file that was distributed with this source code.
 *
 *  (c) 2020
 *
 ***/
/**
 * SiteUser
 */
class Owner extends \TYPO3\CMS\Extbase\Domain\Model\FrontendUser
{

    /**
     * bookingsLastRead
     *
     * @var int
     */
    protected $bookingsLastRead = 0;

    /**
     * numberOfRentals
     *
     * @var int
     */
    protected $numberOfRentals = 0;

    /**
     * adminCreatedUser
     *
     * @var int
     */
    protected $adminCreatedUser = 0;

    /**
     * Timestamp of last activity on the website
     *
     * @var int
     */
    protected $isOnline = '';

    /**
     * carListings
     *
     * @var \TYPO3\CMS\Extbase\Persistence\ObjectStorage<\Jaapp\JaappRentals\Domain\Model\CarListing>
     * @TYPO3\CMS\Extbase\Annotation\ORM\Cascade("remove")
     */
    protected $carListings = null;

    /**
     * nicFrontPage
     *
     * @var \TYPO3\CMS\Extbase\Domain\Model\FileReference
     * @TYPO3\CMS\Extbase\Annotation\ORM\Cascade("remove")
     */
    protected $nicFrontPage = null;

    /**
     * nicBackPage
     *
     * @var \TYPO3\CMS\Extbase\Domain\Model\FileReference
     * @TYPO3\CMS\Extbase\Annotation\ORM\Cascade("remove")
     */
    protected $nicBackPage = null;

    /**
     * passportPage
     *
     * @var \TYPO3\CMS\Extbase\Domain\Model\FileReference
     * @TYPO3\CMS\Extbase\Annotation\ORM\Cascade("remove")
     */
    protected $passportPage = null;

    /**
     * idDocument
     *
     * @var string
     */
    protected $idDocument = '';

    /**
     * nicNumber
     *
     * @var string
     */
    protected $nicNumber = '';

    /**
     * passportNumber
     *
     * @var string
     */
    protected $passportNumber = '';

    /**
     * dateOfBirth
     *
     * @var \DateTime
     */
    protected $dateOfBirth = null;

    /**
     * verifiedFirstName
     *
     * @var string
     */
    protected $verifiedFirstName = '';

    /**
     * verifiedLastName
     *
     * @var string
     */
    protected $verifiedLastName = '';

    /**
     * mobilephone
     *
     * @var string
     */
    protected $mobilephone = '';

    /**
     * accountVerificationStatus
     *
     * @var string
     */
    protected $accountVerificationStatus = '';

    /**
     * redirectUrlAfterVerify
     *
     * @var string
     */
    protected $redirectUrlAfterVerify = '';

    /**
     * phonenumberWithoutCountryCode
     *
     * @var string
     */
    protected $phonenumberWithoutCountryCode = '';

    /**
     * unencryptedPassword
     *
     * @var string
     */
    protected $unencryptedPassword = '';

    /**
     * crdate
     *
     * @var \DateTime
     */
    protected $crdate = null;

    /**
     * __construct
     */
    public function __construct()
    {

        //Do not remove the next line: It would break the functionality
        $this->initializeObject();
    }

    /**
     * Initializes all ObjectStorage properties when model is reconstructed from DB (where __construct is not called)
     * Do not modify this method!
     * It will be rewritten on each save in the extension builder
     * You may modify the constructor of this class instead
     *
     * @return void
     */
    public function initializeObject()
    {
        $this->carListings = $this->carListings ?: new \TYPO3\CMS\Extbase\Persistence\ObjectStorage();
        $this->usergroup = $this->usergroup ?: new \TYPO3\CMS\Extbase\Persistence\ObjectStorage();
    }

    /**
     * Adds a CarListing
     *
     * @param \Jaapp\JaappRentals\Domain\Model\CarListing $carListing
     * @return void
     */
    public function addCarListing(\Jaapp\JaappRentals\Domain\Model\CarListing $carListing)
    {
        $this->carListings->attach($carListing);
    }

    /**
     * Removes a CarListing
     *
     * @param \Jaapp\JaappRentals\Domain\Model\CarListing $carListingToRemove The CarListing to be removed
     * @return void
     */
    public function removeCarListing(\Jaapp\JaappRentals\Domain\Model\CarListing $carListingToRemove)
    {
        $this->carListings->detach($carListingToRemove);
    }

    /**
     * Returns the carListings
     *
     * @return \TYPO3\CMS\Extbase\Persistence\ObjectStorage<\Jaapp\JaappRentals\Domain\Model\CarListing> $carListings
     */
    public function getCarListings()
    {
        return $this->carListings;
    }

    /**
     * Sets the carListings
     *
     * @param \TYPO3\CMS\Extbase\Persistence\ObjectStorage<\Jaapp\JaappRentals\Domain\Model\CarListing> $carListings
     * @return void
     */
    public function setCarListings(\TYPO3\CMS\Extbase\Persistence\ObjectStorage $carListings)
    {
        $this->carListings = $carListings;
    }

    /**
     * Returns the bookingsLastRead
     *
     * @return int bookingsLastRead
     */
    public function getBookingsLastRead()
    {
        return $this->bookingsLastRead;
    }

    /**
     * Sets the bookingsLastRead
     *
     * @param int $bookingsLastRead
     * @return void
     */
    public function setBookingsLastRead(int $bookingsLastRead)
    {
        $this->bookingsLastRead = $bookingsLastRead;
    }

    /**
     * Returns the numberOfRentals
     *
     * @return int numberOfRentals
     */
    public function getNumberOfRentals()
    {
        return $this->numberOfRentals;
    }

    /**
     * Sets the numberOfRentals
     *
     * @param int $numberOfRentals
     * @return void
     */
    public function setNumberOfRentals(int $numberOfRentals)
    {
        $this->numberOfRentals = $numberOfRentals;
    }

    /**
     * Returns the adminCreatedUser
     *
     * @return int adminCreatedUser
     */
    public function getAdminCreatedUser()
    {
        return $this->adminCreatedUser;
    }

    /**
     * Sets the adminCreatedUser
     *
     * @param int $adminCreatedUser
     * @return void
     */
    public function setAdminCreatedUser(int $adminCreatedUser)
    {
        $this->adminCreatedUser = $adminCreatedUser;
    }

    /**
     * Returns the isOnline
     *
     * @return int isOnline
     */
    public function getIsOnline()
    {
        return $this->isOnline;
    }

    /**
     * Sets the image value
     *
     * @param FileReference $image
     */
    public function setNicFrontPage(FileReference $image)
    {
        $this->nicFrontPage = $image;
    }

    /**
     * Gets the National ID card front page
     *
     * @return FileReference
     */
    public function getNicFrontPage()
    {
        return $this->nicFrontPage;
    }

    /**
     * Gets the National ID card back page
     *
     * @return FileReference
     */
    public function getNicBackPage()
    {
        return $this->nicBackPage;
    }

    /**
     * Gets the passport information page
     *
     * @return FileReference
     */
    public function getPassportPage()
    {
        return $this->passportPage;
    }

    /**
     * Returns the idDocument
     *
     * @return string $idDocument
     */
    public function getIdDocument()
    {
        return $this->idDocument;
    }

    /**
     * Sets the idDocument
     *
     * @param string $idDocument
     * @return void
     */
    public function setIdDocument($idDocument)
    {
        $this->idDocument = $idDocument;
    }

    /**
     * Returns the nicNumber
     *
     * @return string $nicNumber
     */
    public function getNicNumber()
    {
        return $this->nicNumber;
    }

    /**
     * Sets the nicNumber
     *
     * @param string $nicNumber
     * @return void
     */
    public function setNicNumber($nicNumber)
    {
        $this->nicNumber = $nicNumber;
    }

    /**
     * Returns the passportNumber
     *
     * @return string $passportNumber
     */
    public function getPassportNumber()
    {
        return $this->passportNumber;
    }

    /**
     * Sets the passportNumber
     *
     * @param string $passportNumber
     * @return void
     */
    public function setPassportNumber($passportNumber)
    {
        $this->passportNumber = $passportNumber;
    }

    /**
     * Returns the mobilephone
     *
     * @return string $mobilephone
     */
    public function getMobilephone()
    {
        return $this->mobilephone;
    }

    /**
     * Sets the mobilephone
     *
     * @param string $mobilephone
     * @return void
     */
    public function setMobilephone($mobilephone)
    {
        $this->mobilephone = $mobilephone;
    }

    /**
     * Returns the dateOfBirth
     *
     * @return \DateTime $dateOfBirth
     */
    public function getDateOfBirth()
    {
        return $this->dateOfBirth;
    }

    /**
     * Sets the dateOfBirth
     *
     * @param \DateTime $dateOfBirth
     * @return void
     */
    public function setDateOfBirth(\DateTime $dateOfBirth)
    {
        $this->dateOfBirth = $dateOfBirth;
    }

    /**
     * Returns the verifiedFirstName
     *
     * @return string $verifiedFirstName
     */
    public function getVerifiedFirstName()
    {
        if (!$this->verifiedFirstName) {
            return $this->firstName;
        } else {
            return $this->verifiedFirstName;
        }
    }

    /**
     * Sets the verifiedFirstName
     *
     * @param string $verifiedFirstName
     * @return void
     */
    public function setVerifiedFirstName($verifiedFirstName)
    {
        $this->verifiedFirstName = $verifiedFirstName;
    }

    /**
     * Returns the verifiedLastName
     *
     * @return string $verifiedLastName
     */
    public function getVerifiedLastName()
    {
        if (!$this->verifiedLastName) {
            return $this->lastName;
        } else {
            return $this->verifiedLastName;
        }
    }

    /**
     * Sets the verifiedFirstName
     *
     * @param string $verifiedLastName
     * @return void
     */
    public function setVerifiedLastName($verifiedLastName)
    {
        $this->verifiedLastName = $verifiedLastName;
    }

    /**
     * Returns the accountVerificationStatus
     *
     * @return string $accountVerificationStatus
     */
    public function getAccountVerificationStatus()
    {
        return $this->accountVerificationStatus;
    }

    /**
     * Sets the accountVerificationStatus
     *
     * @param string $accountVerificationStatus
     * @return void
     */
    public function setAccountVerificationStatus($accountVerificationStatus)
    {
        $this->accountVerificationStatus = $accountVerificationStatus;
    }

    /**
     * Returns the redirectUrlAfterVerify
     *
     * @return string $redirectUrlAfterVerify
     */
    public function getRedirectUrlAfterVerify()
    {
        return $this->redirectUrlAfterVerify;
    }

    /**
     * Sets the redirectUrlAfterVerify
     *
     * @param string $redirectUrlAfterVerify
     * @return void
     */
    public function setRedirectUrlAfterVerify(string $redirectUrlAfterVerify)
    {
        $this->redirectUrlAfterVerify = $redirectUrlAfterVerify;
    }

    /**
     * Returns the phonenumberWithoutCountryCode
     *
     * @return string $phonenumberWithoutCountryCode
     */
    public function getPhonenumberWithoutCountryCode()
    {
        return $this->phonenumberWithoutCountryCode;
    }

    /**
     * Sets the phonenumberWithoutCountryCode
     *
     * @param string $phonenumberWithoutCountryCode
     * @return void
     */
    public function setPhonenumberWithoutCountryCode(string $phonenumberWithoutCountryCode)
    {
        $this->phonenumberWithoutCountryCode = $phonenumberWithoutCountryCode;
    }

    /**
     * Returns the unencryptedPassword
     *
     * @return string $unencryptedPassword
     */
    public function getUnencryptedPassword()
    {
        return $this->unencryptedPassword;
    }

    /**
     * Sets the unencryptedPassword
     *
     * @param string $unencryptedPassword
     * @return void
     */
    public function setUnencryptedPassword(string $unencryptedPassword)
    {
        $this->unencryptedPassword = $unencryptedPassword;
    }

    /**
     * Returns the crdate
     *
     * @return \DateTime
     */
    public function getCrdate(): \DateTime
    {
        return $this->crdate;
    }

    /**
     * set the crdate
     *
     * @param \DateTime $crdate
     * @return void
     */
    public function setCrdate($crdate): void
    {
        $this->crdate = $crdate;
    }
}
