<?php
return [
    'ctrl' => [
        'title' => 'LLL:EXT:jaapp_rentals/Resources/Private/Language/locallang_db.xlf:tx_jaapprentals_domain_model_carlisting',
        'label' => 'model',
        'tstamp' => 'tstamp',
        'crdate' => 'crdate',
        'cruser_id' => 'cruser_id',
        'versioningWS' => true,
        'languageField' => 'sys_language_uid',
        'transOrigPointerField' => 'l10n_parent',
        'transOrigDiffSourceField' => 'l10n_diffsource',
        'delete' => 'deleted',
        'enablecolumns' => [
            'disabled' => 'hidden',
            'starttime' => 'starttime',
            'endtime' => 'endtime',
        ],
        'searchFields' => 'model,year,make,transmission,fuel_type,address,car_description,additional_rental_rules',
        'iconfile' => 'EXT:jaapp_rentals/Resources/Public/Icons/tx_jaapprentals_domain_model_carlisting.gif'
    ],
    'types' => [
        '1' => ['showitem' => 'model, year, make, transmission, price_per_day, fuel_type, status, rating_value, address, lattitude, longitude, number_of_trips, car_description, guest_location_delivery, pictures, instant_book_car_location, instant_book_other_location, instant_book_guest_location, distance_from_choosen_location, availability, additional_rental_rules, instant_booking, number_of_seats, features, category, additional_pickup_dropoff_locations, not_available_dates, color, type, reviews, rental_conditions, --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:language, sys_language_uid, l10n_parent, l10n_diffsource, --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:access, hidden, starttime, endtime'],
    ],
    'columns' => [
        'sys_language_uid' => [
            'exclude' => true,
            'label' => 'LLL:EXT:core/Resources/Private/Language/locallang_general.xlf:LGL.language',
            'config' => [
                'type' => 'select',
                'renderType' => 'selectSingle',
                'special' => 'languages',
                'items' => [
                    [
                        'LLL:EXT:core/Resources/Private/Language/locallang_general.xlf:LGL.allLanguages',
                        -1,
                        'flags-multiple'
                    ]
                ],
                'default' => 0,
            ],
        ],
        'l10n_parent' => [
            'displayCond' => 'FIELD:sys_language_uid:>:0',
            'label' => 'LLL:EXT:core/Resources/Private/Language/locallang_general.xlf:LGL.l18n_parent',
            'config' => [
                'type' => 'select',
                'renderType' => 'selectSingle',
                'default' => 0,
                'items' => [
                    ['', 0],
                ],
                'foreign_table' => 'tx_jaapprentals_domain_model_carlisting',
                'foreign_table_where' => 'AND {#tx_jaapprentals_domain_model_carlisting}.{#pid}=###CURRENT_PID### AND {#tx_jaapprentals_domain_model_carlisting}.{#sys_language_uid} IN (-1,0)',
            ],
        ],
        'l10n_diffsource' => [
            'config' => [
                'type' => 'passthrough',
            ],
        ],
        'hidden' => [
            'exclude' => true,
            'label' => 'LLL:EXT:core/Resources/Private/Language/locallang_general.xlf:LGL.visible',
            'config' => [
                'type' => 'check',
                'renderType' => 'checkboxToggle',
                'items' => [
                    [
                        0 => '',
                        1 => '',
                        'invertStateDisplay' => true
                    ]
                ],
            ],
        ],
        'starttime' => [
            'exclude' => true,
            'label' => 'LLL:EXT:core/Resources/Private/Language/locallang_general.xlf:LGL.starttime',
            'config' => [
                'type' => 'input',
                'renderType' => 'inputDateTime',
                'eval' => 'datetime,int',
                'default' => 0,
                'behaviour' => [
                    'allowLanguageSynchronization' => true
                ]
            ],
        ],
        'endtime' => [
            'exclude' => true,
            'label' => 'LLL:EXT:core/Resources/Private/Language/locallang_general.xlf:LGL.endtime',
            'config' => [
                'type' => 'input',
                'renderType' => 'inputDateTime',
                'eval' => 'datetime,int',
                'default' => 0,
                'range' => [
                    'upper' => mktime(0, 0, 0, 1, 1, 2038)
                ],
                'behaviour' => [
                    'allowLanguageSynchronization' => true
                ]
            ],
        ],

        'model' => [
            'exclude' => true,
            'label' => 'LLL:EXT:jaapp_rentals/Resources/Private/Language/locallang_db.xlf:tx_jaapprentals_domain_model_carlisting.model',
            'config' => [
                'type' => 'input',
                'size' => 30,
                'eval' => 'trim',
                'default' => ''
            ],
        ],
        'year' => [
            'exclude' => true,
            'label' => 'LLL:EXT:jaapp_rentals/Resources/Private/Language/locallang_db.xlf:tx_jaapprentals_domain_model_carlisting.year',
            'config' => [
                'type' => 'input',
                'size' => 30,
                'eval' => 'trim',
                'default' => ''
            ],
        ],
        'make' => [
            'exclude' => true,
            'label' => 'LLL:EXT:jaapp_rentals/Resources/Private/Language/locallang_db.xlf:tx_jaapprentals_domain_model_carlisting.make',
            'config' => [
                'type' => 'input',
                'size' => 30,
                'eval' => 'trim',
                'default' => ''
            ],
        ],
        'transmission' => [
            'exclude' => true,
            'label' => 'LLL:EXT:jaapp_rentals/Resources/Private/Language/locallang_db.xlf:tx_jaapprentals_domain_model_carlisting.transmission',
            'config' => [
                'type' => 'input',
                'size' => 30,
                'eval' => 'trim',
                'default' => ''
            ],
        ],
        'price_per_day' => [
            'exclude' => true,
            'label' => 'LLL:EXT:jaapp_rentals/Resources/Private/Language/locallang_db.xlf:tx_jaapprentals_domain_model_carlisting.price_per_day',
            'config' => [
                'type' => 'input',
                'size' => 4,
                'eval' => 'int',
                'default' => 0
            ]
        ],
        'fuel_type' => [
            'exclude' => true,
            'label' => 'LLL:EXT:jaapp_rentals/Resources/Private/Language/locallang_db.xlf:tx_jaapprentals_domain_model_carlisting.fuel_type',
            'config' => [
                'type' => 'input',
                'size' => 30,
                'eval' => 'trim',
                'default' => ''
            ],
        ],
        'status' => [
            'exclude' => true,
            'label' => 'LLL:EXT:jaapp_rentals/Resources/Private/Language/locallang_db.xlf:tx_jaapprentals_domain_model_carlisting.status',
            'config' => [
                'type' => 'input',
                'size' => 4,
                'eval' => 'int',
                'default' => 0
            ]
        ],
        'rating_value' => [
            'exclude' => true,
            'label' => 'LLL:EXT:jaapp_rentals/Resources/Private/Language/locallang_db.xlf:tx_jaapprentals_domain_model_carlisting.rating_value',
            'config' => [
                'type' => 'input',
                'size' => 30,
                'eval' => 'double2'
            ]
        ],
        'address' => [
            'exclude' => true,
            'label' => 'LLL:EXT:jaapp_rentals/Resources/Private/Language/locallang_db.xlf:tx_jaapprentals_domain_model_carlisting.address',
            'config' => [
                'type' => 'input',
                'size' => 30,
                'eval' => 'trim',
                'default' => ''
            ],
        ],
        'lattitude' => [
            'exclude' => true,
            'label' => 'LLL:EXT:jaapp_rentals/Resources/Private/Language/locallang_db.xlf:tx_jaapprentals_domain_model_carlisting.lattitude',
            'config' => [
                'type' => 'input',
                'size' => 30,
                'eval' => 'double2'
            ]
        ],
        'longitude' => [
            'exclude' => true,
            'label' => 'LLL:EXT:jaapp_rentals/Resources/Private/Language/locallang_db.xlf:tx_jaapprentals_domain_model_carlisting.longitude',
            'config' => [
                'type' => 'input',
                'size' => 30,
                'eval' => 'double2'
            ]
        ],
        'number_of_trips' => [
            'exclude' => true,
            'label' => 'LLL:EXT:jaapp_rentals/Resources/Private/Language/locallang_db.xlf:tx_jaapprentals_domain_model_carlisting.number_of_trips',
            'config' => [
                'type' => 'input',
                'size' => 4,
                'eval' => 'int',
                'default' => 0
            ]
        ],
        'car_description' => [
            'exclude' => true,
            'label' => 'LLL:EXT:jaapp_rentals/Resources/Private/Language/locallang_db.xlf:tx_jaapprentals_domain_model_carlisting.car_description',
            'config' => [
                'type' => 'text',
                'enableRichtext' => true,
                'richtextConfiguration' => 'default',
                'fieldControl' => [
                    'fullScreenRichtext' => [
                        'disabled' => false,
                    ],
                ],
                'cols' => 40,
                'rows' => 15,
                'eval' => 'trim',
            ],
            
        ],
        'guest_location_delivery' => [
            'exclude' => true,
            'label' => 'LLL:EXT:jaapp_rentals/Resources/Private/Language/locallang_db.xlf:tx_jaapprentals_domain_model_carlisting.guest_location_delivery',
            'config' => [
                'type' => 'check',
                'renderType' => 'checkboxToggle',
                'items' => [
                    [
                        0 => '',
                        1 => '',
                    ]
                ],
                'default' => 0,
            ]
        ],
        'pictures' => [
            'exclude' => true,
            'label' => 'LLL:EXT:jaapp_rentals/Resources/Private/Language/locallang_db.xlf:tx_jaapprentals_domain_model_carlisting.pictures',
            'config' => 
            \TYPO3\CMS\Core\Utility\ExtensionManagementUtility::getFileFieldTCAConfig(
                'pictures',
                [
                    'appearance' => [
                        'createNewRelationLinkTitle' => 'LLL:EXT:frontend/Resources/Private/Language/locallang_ttc.xlf:images.addFileReference'
                    ],
                    'foreign_types' => [
                        '0' => [
                            'showitem' => '
                            --palette--;LLL:EXT:lang/locallang_tca.xlf:sys_file_reference.imageoverlayPalette;imageoverlayPalette,
                            --palette--;;filePalette'
                        ],
                        \TYPO3\CMS\Core\Resource\File::FILETYPE_TEXT => [
                            'showitem' => '
                            --palette--;LLL:EXT:lang/locallang_tca.xlf:sys_file_reference.imageoverlayPalette;imageoverlayPalette,
                            --palette--;;filePalette'
                        ],
                        \TYPO3\CMS\Core\Resource\File::FILETYPE_IMAGE => [
                            'showitem' => '
                            --palette--;LLL:EXT:lang/locallang_tca.xlf:sys_file_reference.imageoverlayPalette;imageoverlayPalette,
                            --palette--;;filePalette'
                        ],
                        \TYPO3\CMS\Core\Resource\File::FILETYPE_AUDIO => [
                            'showitem' => '
                            --palette--;LLL:EXT:lang/locallang_tca.xlf:sys_file_reference.imageoverlayPalette;imageoverlayPalette,
                            --palette--;;filePalette'
                        ],
                        \TYPO3\CMS\Core\Resource\File::FILETYPE_VIDEO => [
                            'showitem' => '
                            --palette--;LLL:EXT:lang/locallang_tca.xlf:sys_file_reference.imageoverlayPalette;imageoverlayPalette,
                            --palette--;;filePalette'
                        ],
                        \TYPO3\CMS\Core\Resource\File::FILETYPE_APPLICATION => [
                            'showitem' => '
                            --palette--;LLL:EXT:lang/locallang_tca.xlf:sys_file_reference.imageoverlayPalette;imageoverlayPalette,
                            --palette--;;filePalette'
                        ]
                    ],
                    'foreign_match_fields' => [
                        'fieldname' => 'pictures',
                        'tablenames' => 'tx_jaapprentals_domain_model_carlisting',
                        'table_local' => 'sys_file',
                    ],
                    'maxitems' => 10
                ],
                $GLOBALS['TYPO3_CONF_VARS']['GFX']['imagefile_ext']
            ),

        ],
        'instant_book_car_location' => [
            'exclude' => true,
            'label' => 'LLL:EXT:jaapp_rentals/Resources/Private/Language/locallang_db.xlf:tx_jaapprentals_domain_model_carlisting.instant_book_car_location',
            'config' => [
                'type' => 'check',
                'renderType' => 'checkboxToggle',
                'items' => [
                    [
                        0 => '',
                        1 => '',
                    ]
                ],
                'default' => 0,
            ]
        ],
        'instant_book_other_location' => [
            'exclude' => true,
            'label' => 'LLL:EXT:jaapp_rentals/Resources/Private/Language/locallang_db.xlf:tx_jaapprentals_domain_model_carlisting.instant_book_other_location',
            'config' => [
                'type' => 'check',
                'renderType' => 'checkboxToggle',
                'items' => [
                    [
                        0 => '',
                        1 => '',
                    ]
                ],
                'default' => 0,
            ]
        ],
        'instant_book_guest_location' => [
            'exclude' => true,
            'label' => 'LLL:EXT:jaapp_rentals/Resources/Private/Language/locallang_db.xlf:tx_jaapprentals_domain_model_carlisting.instant_book_guest_location',
            'config' => [
                'type' => 'check',
                'renderType' => 'checkboxToggle',
                'items' => [
                    [
                        0 => '',
                        1 => '',
                    ]
                ],
                'default' => 0,
            ]
        ],
        'distance_from_choosen_location' => [
            'exclude' => true,
            'label' => 'LLL:EXT:jaapp_rentals/Resources/Private/Language/locallang_db.xlf:tx_jaapprentals_domain_model_carlisting.distance_from_choosen_location',
            'config' => [
                'type' => 'input',
                'size' => 30,
                'eval' => 'double2'
            ]
        ],
        'availability' => [
            'exclude' => true,
            'label' => 'LLL:EXT:jaapp_rentals/Resources/Private/Language/locallang_db.xlf:tx_jaapprentals_domain_model_carlisting.availability',
            'config' => [
                'type' => 'input',
                'size' => 4,
                'eval' => 'int',
                'default' => 0
            ]
        ],
        'additional_rental_rules' => [
            'exclude' => true,
            'label' => 'LLL:EXT:jaapp_rentals/Resources/Private/Language/locallang_db.xlf:tx_jaapprentals_domain_model_carlisting.additional_rental_rules',
            'config' => [
                'type' => 'text',
                'enableRichtext' => true,
                'richtextConfiguration' => 'default',
                'fieldControl' => [
                    'fullScreenRichtext' => [
                        'disabled' => false,
                    ],
                ],
                'cols' => 40,
                'rows' => 15,
                'eval' => 'trim',
            ],
            
        ],
        'instant_booking' => [
            'exclude' => true,
            'label' => 'LLL:EXT:jaapp_rentals/Resources/Private/Language/locallang_db.xlf:tx_jaapprentals_domain_model_carlisting.instant_booking',
            'config' => [
                'type' => 'check',
                'renderType' => 'checkboxToggle',
                'items' => [
                    [
                        0 => '',
                        1 => '',
                    ]
                ],
                'default' => 0,
            ]
        ],
        'number_of_seats' => [
            'exclude' => true,
            'label' => 'LLL:EXT:jaapp_rentals/Resources/Private/Language/locallang_db.xlf:tx_jaapprentals_domain_model_carlisting.number_of_seats',
            'config' => [
                'type' => 'input',
                'size' => 4,
                'eval' => 'int',
                'default' => 0
            ]
        ],
        'features' => [
            'exclude' => true,
            'label' => 'LLL:EXT:jaapp_rentals/Resources/Private/Language/locallang_db.xlf:tx_jaapprentals_domain_model_carlisting.features',
            'config' => [
                'type' => 'select',
                'renderType' => 'selectMultipleSideBySide',
                'foreign_table' => 'tx_jaapprentals_domain_model_feature',
                'MM' => 'tx_jaapprentals_carlisting_feature_mm',
                'size' => 10,
                'autoSizeMax' => 30,
                'maxitems' => 9999,
                'multiple' => 0,
                'fieldControl' => [
                    'editPopup' => [
                        'disabled' => false,
                    ],
                    'addRecord' => [
                        'disabled' => false,
                    ],
                    'listModule' => [
                        'disabled' => true,
                    ],
                ],
            ],
            
        ],
        'category' => [
            'exclude' => true,
            'label' => 'LLL:EXT:jaapp_rentals/Resources/Private/Language/locallang_db.xlf:tx_jaapprentals_domain_model_carlisting.category',
            'config' => [
                'type' => 'select',
                'renderType' => 'selectMultipleSideBySide',
                'foreign_table' => 'tx_jaapprentals_domain_model_category',
                'default' => 0,
                'size' => 10,
                'autoSizeMax' => 30,
                'maxitems' => 1,
                'multiple' => 0,
                'fieldControl' => [
                    'editPopup' => [
                        'disabled' => false,
                    ],
                    'addRecord' => [
                        'disabled' => false,
                    ],
                    'listModule' => [
                        'disabled' => true,
                    ],
                ],
            ],
            
        ],
        'additional_pickup_dropoff_locations' => [
            'exclude' => true,
            'label' => 'LLL:EXT:jaapp_rentals/Resources/Private/Language/locallang_db.xlf:tx_jaapprentals_domain_model_carlisting.additional_pickup_dropoff_locations',
            'config' => [
                'type' => 'inline',
                'foreign_table' => 'tx_jaapprentals_domain_model_pickupdropofflocation',
                'foreign_field' => 'carlisting',
                'maxitems' => 9999,
                'appearance' => [
                    'collapseAll' => 0,
                    'levelLinksPosition' => 'top',
                    'showSynchronizationLink' => 1,
                    'showPossibleLocalizationRecords' => 1,
                    'showAllLocalizationLink' => 1
                ],
            ],

        ],
        'not_available_dates' => [
            'exclude' => true,
            'label' => 'LLL:EXT:jaapp_rentals/Resources/Private/Language/locallang_db.xlf:tx_jaapprentals_domain_model_carlisting.not_available_dates',
            'config' => [
                'type' => 'inline',
                'foreign_table' => 'tx_jaapprentals_domain_model_notavailabledate',
                'foreign_field' => 'carlisting',
                'maxitems' => 9999,
                'appearance' => [
                    'collapseAll' => 0,
                    'levelLinksPosition' => 'top',
                    'showSynchronizationLink' => 1,
                    'showPossibleLocalizationRecords' => 1,
                    'showAllLocalizationLink' => 1
                ],
            ],

        ],
        'color' => [
            'exclude' => true,
            'label' => 'LLL:EXT:jaapp_rentals/Resources/Private/Language/locallang_db.xlf:tx_jaapprentals_domain_model_carlisting.color',
            'config' => [
                'type' => 'inline',
                'foreign_table' => 'tx_jaapprentals_domain_model_vehiclecolor',
                'minitems' => 0,
                'maxitems' => 1,
                'appearance' => [
                    'collapseAll' => 0,
                    'levelLinksPosition' => 'top',
                    'showSynchronizationLink' => 1,
                    'showPossibleLocalizationRecords' => 1,
                    'showAllLocalizationLink' => 1
                ],
            ],

        ],
        'type' => [
            'exclude' => true,
            'label' => 'LLL:EXT:jaapp_rentals/Resources/Private/Language/locallang_db.xlf:tx_jaapprentals_domain_model_carlisting.type',
            'config' => [
                'type' => 'inline',
                'foreign_table' => 'tx_jaapprentals_domain_model_vehicletype',
                'minitems' => 0,
                'maxitems' => 1,
                'appearance' => [
                    'collapseAll' => 0,
                    'levelLinksPosition' => 'top',
                    'showSynchronizationLink' => 1,
                    'showPossibleLocalizationRecords' => 1,
                    'showAllLocalizationLink' => 1
                ],
            ],

        ],
        'reviews' => [
            'exclude' => true,
            'label' => 'LLL:EXT:jaapp_rentals/Resources/Private/Language/locallang_db.xlf:tx_jaapprentals_domain_model_carlisting.reviews',
            'config' => [
                'type' => 'inline',
                'foreign_table' => 'tx_jaapprentals_domain_model_review',
                'foreign_field' => 'carlisting',
                'maxitems' => 9999,
                'appearance' => [
                    'collapseAll' => 0,
                    'levelLinksPosition' => 'top',
                    'showSynchronizationLink' => 1,
                    'showPossibleLocalizationRecords' => 1,
                    'showAllLocalizationLink' => 1
                ],
            ],

        ],
        'rental_conditions' => [
            'exclude' => true,
            'label' => 'LLL:EXT:jaapp_rentals/Resources/Private/Language/locallang_db.xlf:tx_jaapprentals_domain_model_carlisting.rental_conditions',
            'config' => [
                'type' => 'select',
                'renderType' => 'selectMultipleSideBySide',
                'foreign_table' => 'tx_jaapprentals_domain_model_rentalconditions',
                'MM' => 'tx_jaapprentals_carlisting_rentalconditions_mm',
                'size' => 10,
                'autoSizeMax' => 30,
                'maxitems' => 9999,
                'multiple' => 0,
                'fieldControl' => [
                    'editPopup' => [
                        'disabled' => false,
                    ],
                    'addRecord' => [
                        'disabled' => false,
                    ],
                    'listModule' => [
                        'disabled' => true,
                    ],
                ],
            ],
            
        ],
    
        'owner' => [
            'config' => [
                'type' => 'passthrough',
            ],
        ],
    ],
];
