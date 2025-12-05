<?php
return [
    'ctrl' => [
        'title' => 'LLL:EXT:jaapp_rentals/Resources/Private/Language/locallang_db.xlf:tx_jaapprentals_domain_model_listingdemand',
        'label' => 'location',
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
        'searchFields' => 'location,pickup_date,return_date,make,transmission,year,fuel_type,pickup_time,dropoff_time,sort_by,model',
        'iconfile' => 'EXT:jaapp_rentals/Resources/Public/Icons/tx_jaapprentals_domain_model_listingdemand.gif'
    ],
    'types' => [
        '1' => ['showitem' => 'location, pickup_date, return_date, longitude, latitude, make, transmission, year, fuel_type, color, vehicle_type, pickup_time, dropoff_time, sort_by, model, --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:language, sys_language_uid, l10n_parent, l10n_diffsource, --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:access, hidden, starttime, endtime'],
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
                'foreign_table' => 'tx_jaapprentals_domain_model_listingdemand',
                'foreign_table_where' => 'AND {#tx_jaapprentals_domain_model_listingdemand}.{#pid}=###CURRENT_PID### AND {#tx_jaapprentals_domain_model_listingdemand}.{#sys_language_uid} IN (-1,0)',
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

        'location' => [
            'exclude' => true,
            'label' => 'LLL:EXT:jaapp_rentals/Resources/Private/Language/locallang_db.xlf:tx_jaapprentals_domain_model_listingdemand.location',
            'config' => [
                'type' => 'input',
                'size' => 30,
                'eval' => 'trim',
                'default' => ''
            ],
        ],
        'pickup_date' => [
            'exclude' => true,
            'label' => 'LLL:EXT:jaapp_rentals/Resources/Private/Language/locallang_db.xlf:tx_jaapprentals_domain_model_listingdemand.pickup_date',
            'config' => [
                'type' => 'input',
                'size' => 30,
                'eval' => 'trim',
                'default' => ''
            ],
        ],
        'return_date' => [
            'exclude' => true,
            'label' => 'LLL:EXT:jaapp_rentals/Resources/Private/Language/locallang_db.xlf:tx_jaapprentals_domain_model_listingdemand.return_date',
            'config' => [
                'type' => 'input',
                'size' => 30,
                'eval' => 'trim',
                'default' => ''
            ],
        ],
        'longitude' => [
            'exclude' => true,
            'label' => 'LLL:EXT:jaapp_rentals/Resources/Private/Language/locallang_db.xlf:tx_jaapprentals_domain_model_listingdemand.longitude',
            'config' => [
                'type' => 'input',
                'size' => 30,
                'eval' => 'double2'
            ]
        ],
        'latitude' => [
            'exclude' => true,
            'label' => 'LLL:EXT:jaapp_rentals/Resources/Private/Language/locallang_db.xlf:tx_jaapprentals_domain_model_listingdemand.latitude',
            'config' => [
                'type' => 'input',
                'size' => 30,
                'eval' => 'double2'
            ]
        ],
        'make' => [
            'exclude' => true,
            'label' => 'LLL:EXT:jaapp_rentals/Resources/Private/Language/locallang_db.xlf:tx_jaapprentals_domain_model_listingdemand.make',
            'config' => [
                'type' => 'input',
                'size' => 30,
                'eval' => 'trim',
                'default' => ''
            ],
        ],
        'transmission' => [
            'exclude' => true,
            'label' => 'LLL:EXT:jaapp_rentals/Resources/Private/Language/locallang_db.xlf:tx_jaapprentals_domain_model_listingdemand.transmission',
            'config' => [
                'type' => 'input',
                'size' => 30,
                'eval' => 'trim',
                'default' => ''
            ],
        ],
        'year' => [
            'exclude' => true,
            'label' => 'LLL:EXT:jaapp_rentals/Resources/Private/Language/locallang_db.xlf:tx_jaapprentals_domain_model_listingdemand.year',
            'config' => [
                'type' => 'input',
                'size' => 30,
                'eval' => 'trim',
                'default' => ''
            ],
        ],
        'fuel_type' => [
            'exclude' => true,
            'label' => 'LLL:EXT:jaapp_rentals/Resources/Private/Language/locallang_db.xlf:tx_jaapprentals_domain_model_listingdemand.fuel_type',
            'config' => [
                'type' => 'input',
                'size' => 30,
                'eval' => 'trim',
                'default' => ''
            ],
        ],
        'color' => [
            'exclude' => true,
            'label' => 'LLL:EXT:jaapp_rentals/Resources/Private/Language/locallang_db.xlf:tx_jaapprentals_domain_model_listingdemand.color',
            'config' => [
                'type' => 'input',
                'size' => 4,
                'eval' => 'int',
                'default' => 0
            ]
        ],
        'vehicle_type' => [
            'exclude' => true,
            'label' => 'LLL:EXT:jaapp_rentals/Resources/Private/Language/locallang_db.xlf:tx_jaapprentals_domain_model_listingdemand.vehicle_type',
            'config' => [
                'type' => 'input',
                'size' => 4,
                'eval' => 'int',
                'default' => 0
            ]
        ],
        'pickup_time' => [
            'exclude' => true,
            'label' => 'LLL:EXT:jaapp_rentals/Resources/Private/Language/locallang_db.xlf:tx_jaapprentals_domain_model_listingdemand.pickup_time',
            'config' => [
                'type' => 'input',
                'size' => 30,
                'eval' => 'trim',
                'default' => ''
            ],
        ],
        'dropoff_time' => [
            'exclude' => true,
            'label' => 'LLL:EXT:jaapp_rentals/Resources/Private/Language/locallang_db.xlf:tx_jaapprentals_domain_model_listingdemand.dropoff_time',
            'config' => [
                'type' => 'input',
                'size' => 30,
                'eval' => 'trim',
                'default' => ''
            ],
        ],
        'sort_by' => [
            'exclude' => true,
            'label' => 'LLL:EXT:jaapp_rentals/Resources/Private/Language/locallang_db.xlf:tx_jaapprentals_domain_model_listingdemand.sort_by',
            'config' => [
                'type' => 'input',
                'size' => 30,
                'eval' => 'trim',
                'default' => ''
            ],
        ],
        'model' => [
            'exclude' => true,
            'label' => 'LLL:EXT:jaapp_rentals/Resources/Private/Language/locallang_db.xlf:tx_jaapprentals_domain_model_listingdemand.model',
            'config' => [
                'type' => 'input',
                'size' => 30,
                'eval' => 'trim',
                'default' => ''
            ],
        ],
    
    ],
];
