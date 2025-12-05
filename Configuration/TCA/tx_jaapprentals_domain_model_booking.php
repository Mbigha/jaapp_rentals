<?php
return [
    'ctrl' => [
        'title' => 'LLL:EXT:jaapp_rentals/Resources/Private/Language/locallang_db.xlf:tx_jaapprentals_domain_model_booking',
        'label' => 'status',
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
        'searchFields' => 'status,start_date,start_time,end_time,end_date,location,reconfirmation_status,duration,total_amount',
        'iconfile' => 'EXT:jaapp_rentals/Resources/Public/Icons/tx_jaapprentals_domain_model_booking.gif'
    ],
    'types' => [
        '1' => ['showitem' => 'status, start_date, start_time, end_time, end_date, location, timestamp_booking_accepted, end_timestamp, start_timestamp, review_open, review_ready_for_posting, guest_has_written_review, owner_has_written_review, review_window_close_timestamp, after_two_days_review_reminder_sent, reconfirmation_status, reconfirmation_status_set_timestamp, duration, total_amount, guest, owner, listing, reviews, shortlink, conversation, not_available_dates, --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:language, sys_language_uid, l10n_parent, l10n_diffsource, --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:access, hidden, starttime, endtime'],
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
                'foreign_table' => 'tx_jaapprentals_domain_model_booking',
                'foreign_table_where' => 'AND {#tx_jaapprentals_domain_model_booking}.{#pid}=###CURRENT_PID### AND {#tx_jaapprentals_domain_model_booking}.{#sys_language_uid} IN (-1,0)',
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

        'status' => [
            'exclude' => true,
            'label' => 'LLL:EXT:jaapp_rentals/Resources/Private/Language/locallang_db.xlf:tx_jaapprentals_domain_model_booking.status',
            'config' => [
                'type' => 'input',
                'size' => 30,
                'eval' => 'trim',
                'default' => ''
            ],
        ],
        'start_date' => [
            'exclude' => true,
            'label' => 'LLL:EXT:jaapp_rentals/Resources/Private/Language/locallang_db.xlf:tx_jaapprentals_domain_model_booking.start_date',
            'config' => [
                'type' => 'input',
                'size' => 30,
                'eval' => 'trim',
                'default' => ''
            ],
        ],
        'start_time' => [
            'exclude' => true,
            'label' => 'LLL:EXT:jaapp_rentals/Resources/Private/Language/locallang_db.xlf:tx_jaapprentals_domain_model_booking.start_time',
            'config' => [
                'type' => 'input',
                'size' => 30,
                'eval' => 'trim',
                'default' => ''
            ],
        ],
        'end_time' => [
            'exclude' => true,
            'label' => 'LLL:EXT:jaapp_rentals/Resources/Private/Language/locallang_db.xlf:tx_jaapprentals_domain_model_booking.end_time',
            'config' => [
                'type' => 'input',
                'size' => 30,
                'eval' => 'trim',
                'default' => ''
            ],
        ],
        'end_date' => [
            'exclude' => true,
            'label' => 'LLL:EXT:jaapp_rentals/Resources/Private/Language/locallang_db.xlf:tx_jaapprentals_domain_model_booking.end_date',
            'config' => [
                'type' => 'input',
                'size' => 30,
                'eval' => 'trim',
                'default' => ''
            ],
        ],
        'location' => [
            'exclude' => true,
            'label' => 'LLL:EXT:jaapp_rentals/Resources/Private/Language/locallang_db.xlf:tx_jaapprentals_domain_model_booking.location',
            'config' => [
                'type' => 'input',
                'size' => 30,
                'eval' => 'trim',
                'default' => ''
            ],
        ],
        'timestamp_booking_accepted' => [
            'exclude' => true,
            'label' => 'LLL:EXT:jaapp_rentals/Resources/Private/Language/locallang_db.xlf:tx_jaapprentals_domain_model_booking.timestamp_booking_accepted',
            'config' => [
                'type' => 'input',
                'size' => 4,
                'eval' => 'int',
                'default' => 0
            ]
        ],
        'end_timestamp' => [
            'exclude' => true,
            'label' => 'LLL:EXT:jaapp_rentals/Resources/Private/Language/locallang_db.xlf:tx_jaapprentals_domain_model_booking.end_timestamp',
            'config' => [
                'type' => 'input',
                'size' => 4,
                'eval' => 'int',
                'default' => 0
            ]
        ],
        'start_timestamp' => [
            'exclude' => true,
            'label' => 'LLL:EXT:jaapp_rentals/Resources/Private/Language/locallang_db.xlf:tx_jaapprentals_domain_model_booking.start_timestamp',
            'config' => [
                'type' => 'input',
                'size' => 4,
                'eval' => 'int',
                'default' => 0
            ]
        ],
        'review_open' => [
            'exclude' => true,
            'label' => 'LLL:EXT:jaapp_rentals/Resources/Private/Language/locallang_db.xlf:tx_jaapprentals_domain_model_booking.review_open',
            'config' => [
                'type' => 'input',
                'size' => 4,
                'eval' => 'int',
                'default' => 0
            ]
        ],
        'review_ready_for_posting' => [
            'exclude' => true,
            'label' => 'LLL:EXT:jaapp_rentals/Resources/Private/Language/locallang_db.xlf:tx_jaapprentals_domain_model_booking.review_ready_for_posting',
            'config' => [
                'type' => 'input',
                'size' => 4,
                'eval' => 'int',
                'default' => 0
            ]
        ],
        'guest_has_written_review' => [
            'exclude' => true,
            'label' => 'LLL:EXT:jaapp_rentals/Resources/Private/Language/locallang_db.xlf:tx_jaapprentals_domain_model_booking.guest_has_written_review',
            'config' => [
                'type' => 'input',
                'size' => 4,
                'eval' => 'int',
                'default' => 0
            ]
        ],
        'owner_has_written_review' => [
            'exclude' => true,
            'label' => 'LLL:EXT:jaapp_rentals/Resources/Private/Language/locallang_db.xlf:tx_jaapprentals_domain_model_booking.owner_has_written_review',
            'config' => [
                'type' => 'input',
                'size' => 4,
                'eval' => 'int',
                'default' => 0
            ]
        ],
        'review_window_close_timestamp' => [
            'exclude' => true,
            'label' => 'LLL:EXT:jaapp_rentals/Resources/Private/Language/locallang_db.xlf:tx_jaapprentals_domain_model_booking.review_window_close_timestamp',
            'config' => [
                'type' => 'input',
                'size' => 4,
                'eval' => 'int',
                'default' => 0
            ]
        ],
        'after_two_days_review_reminder_sent' => [
            'exclude' => true,
            'label' => 'LLL:EXT:jaapp_rentals/Resources/Private/Language/locallang_db.xlf:tx_jaapprentals_domain_model_booking.after_two_days_review_reminder_sent',
            'config' => [
                'type' => 'input',
                'size' => 4,
                'eval' => 'int',
                'default' => 0
            ]
        ],
        'reconfirmation_status' => [
            'exclude' => true,
            'label' => 'LLL:EXT:jaapp_rentals/Resources/Private/Language/locallang_db.xlf:tx_jaapprentals_domain_model_booking.reconfirmation_status',
            'config' => [
                'type' => 'input',
                'size' => 30,
                'eval' => 'trim',
                'default' => ''
            ],
        ],
        'reconfirmation_status_set_timestamp' => [
            'exclude' => true,
            'label' => 'LLL:EXT:jaapp_rentals/Resources/Private/Language/locallang_db.xlf:tx_jaapprentals_domain_model_booking.reconfirmation_status_set_timestamp',
            'config' => [
                'type' => 'input',
                'size' => 4,
                'eval' => 'int',
                'default' => 0
            ]
        ],
        'duration' => [
            'exclude' => true,
            'label' => 'LLL:EXT:jaapp_rentals/Resources/Private/Language/locallang_db.xlf:tx_jaapprentals_domain_model_booking.duration',
            'config' => [
                'type' => 'input',
                'size' => 30,
                'eval' => 'trim',
                'default' => ''
            ],
        ],
        'total_amount' => [
            'exclude' => true,
            'label' => 'LLL:EXT:jaapp_rentals/Resources/Private/Language/locallang_db.xlf:tx_jaapprentals_domain_model_booking.total_amount',
            'config' => [
                'type' => 'input',
                'size' => 30,
                'eval' => 'trim',
                'default' => ''
            ],
        ],
        'guest' => [
            'exclude' => true,
            'label' => 'LLL:EXT:jaapp_rentals/Resources/Private/Language/locallang_db.xlf:tx_jaapprentals_domain_model_booking.guest',
            'config' => [
                'type' => 'select',
                'renderType' => 'selectSingle',
                'foreign_table' => 'fe_users',
                'default' => 0,
                'minitems' => 0,
                'maxitems' => 1,
            ],
            
        ],
        'owner' => [
            'exclude' => true,
            'label' => 'LLL:EXT:jaapp_rentals/Resources/Private/Language/locallang_db.xlf:tx_jaapprentals_domain_model_booking.owner',
            'config' => [
                'type' => 'select',
                'renderType' => 'selectSingle',
                'foreign_table' => 'fe_users',
                'default' => 0,
                'minitems' => 0,
                'maxitems' => 1,
            ],
            
        ],
        'listing' => [
            'exclude' => true,
            'label' => 'LLL:EXT:jaapp_rentals/Resources/Private/Language/locallang_db.xlf:tx_jaapprentals_domain_model_booking.listing',
            'config' => [
                'type' => 'select',
                'renderType' => 'selectSingle',
                'foreign_table' => 'tx_jaapprentals_domain_model_carlisting',
                'default' => 0,
                'minitems' => 0,
                'maxitems' => 1,
            ],
            
        ],
        'reviews' => [
            'exclude' => true,
            'label' => 'LLL:EXT:jaapp_rentals/Resources/Private/Language/locallang_db.xlf:tx_jaapprentals_domain_model_booking.reviews',
            'config' => [
                'type' => 'inline',
                'foreign_table' => 'tx_jaapprentals_domain_model_review',
                'foreign_field' => 'booking',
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
        'shortlink' => [
            'exclude' => true,
            'label' => 'LLL:EXT:jaapp_rentals/Resources/Private/Language/locallang_db.xlf:tx_jaapprentals_domain_model_booking.shortlink',
            'config' => [
                'type' => 'inline',
                'foreign_table' => 'tx_jaapprentals_domain_model_shortlink',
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
        'conversation' => [
            'exclude' => true,
            'label' => 'LLL:EXT:jaapp_rentals/Resources/Private/Language/locallang_db.xlf:tx_jaapprentals_domain_model_booking.conversation',
            'config' => [
                'type' => 'inline',
                'foreign_table' => 'tx_jaapprentals_domain_model_conversation',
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
        'not_available_dates' => [
            'exclude' => true,
            'label' => 'LLL:EXT:jaapp_rentals/Resources/Private/Language/locallang_db.xlf:tx_jaapprentals_domain_model_booking.not_available_dates',
            'config' => [
                'type' => 'inline',
                'foreign_table' => 'tx_jaapprentals_domain_model_notavailabledate',
                'foreign_field' => 'booking',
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
    
    ],
];
