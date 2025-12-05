<?php

declare(strict_types=1);

namespace Jaapp\JaappRentals\Domain\Model;


/***
 *
 * This file is part of the "Jaapp Rentals" Extension for TYPO3 CMS.
 *
 * For the full copyright and license information, please read the
 * LICENSE.txt file that was distributed with this source code.
 *
 *  (c) 2021 
 *
 ***/

/**
 * ShortLink
 */
class ShortLink extends \TYPO3\CMS\Extbase\DomainObject\AbstractEntity
{

    /**
     * shorlinkId
     *
     * @var int
     */
    protected $shorlinkId = 0;

    /**
     * fullLink
     *
     * @var string
     */
    protected $fullLink = '';

    /**
     * Returns the shorlinkId
     *
     * @return int $shorlinkId
     */
    public function getShorlinkId()
    {
        return $this->shorlinkId;
    }

    /**
     * Sets the shorlinkId
     *
     * @param int $shorlinkId
     * @return void
     */
    public function setShorlinkId($shorlinkId)
    {
        $this->shorlinkId = $shorlinkId;
    }

    /**
     * Returns the fullLink
     *
     * @return string $fullLink
     */
    public function getFullLink()
    {
        return $this->fullLink;
    }

    /**
     * Sets the fullLink
     *
     * @param string $fullLink
     * @return void
     */
    public function setFullLink($fullLink)
    {
        $this->fullLink = $fullLink;
    }
}
