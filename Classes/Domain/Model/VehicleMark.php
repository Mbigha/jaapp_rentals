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
 *  (c) 2020 
 *
 ***/

/**
 * VehicleMark
 */
class VehicleMark extends \TYPO3\CMS\Extbase\DomainObject\AbstractEntity
{

    /**
     * name
     *
     * @var string
     */
    protected $name = '';

    /**
     * models
     *
     * @var \TYPO3\CMS\Extbase\Persistence\ObjectStorage<\Jaapp\JaappRentals\Domain\Model\VehicleModel>
     * @TYPO3\CMS\Extbase\Annotation\ORM\Cascade("remove")
     */
    protected $models = null;

    /**
     * Returns the name
     *
     * @return string $name
     */
    public function getName()
    {
        return $this->name;
    }

    /**
     * Sets the name
     *
     * @param string $name
     * @return void
     */
    public function setName($name)
    {
        $this->name = $name;
    }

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
        $this->models = $this->models ?: new \TYPO3\CMS\Extbase\Persistence\ObjectStorage();
    }

    /**
     * Adds a VehicleModel
     *
     * @param \Jaapp\JaappRentals\Domain\Model\VehicleModel $model
     * @return void
     */
    public function addModel(\Jaapp\JaappRentals\Domain\Model\VehicleModel $model)
    {
        $this->models->attach($model);
    }

    /**
     * Removes a VehicleModel
     *
     * @param \Jaapp\JaappRentals\Domain\Model\VehicleModel $modelToRemove The VehicleModel to be removed
     * @return void
     */
    public function removeModel(\Jaapp\JaappRentals\Domain\Model\VehicleModel $modelToRemove)
    {
        $this->models->detach($modelToRemove);
    }

    /**
     * Returns the models
     *
     * @return \TYPO3\CMS\Extbase\Persistence\ObjectStorage<\Jaapp\JaappRentals\Domain\Model\VehicleModel> $models
     */
    public function getModels()
    {
        return $this->models;
    }

    /**
     * Sets the models
     *
     * @param \TYPO3\CMS\Extbase\Persistence\ObjectStorage<\Jaapp\JaappRentals\Domain\Model\VehicleModel> $models
     * @return void
     */
    public function setModels(\TYPO3\CMS\Extbase\Persistence\ObjectStorage $models)
    {
        $this->models = $models;
    }
}
