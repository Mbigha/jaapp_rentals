<?php
return [
    'ctrl' => [
        'title' => 'LLL:EXT:jaapp_rentals/Resources/Private/Language/locallang_db.xlf:tx_jaapprentals_domain_model_review',
        'label' => 'rating',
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
        'searchFields' => 'content',
        'iconfile' => 'EXT:jaapp_rentals/Resources/Public/Icons/tx_jaapprentals_domain_model_review.gif'
    ],
    'types' => [
        '1' => ['showitem' => 'rating, content, show_review, date_submitted, review_window_close_timestamp, reviewer, guest, --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:language, sys_language_uid, l10n_parent, l10n_diffsource, --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:access, hidden, starttime, endtime'],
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
                'foreign_table' => 'tx_jaapprentals_domain_model_review',
                'foreign_table_where' => 'AND {#tx_jaapprentals_domain_model_review}.{#pid}=###CURRENT_PID### AND {#tx_jaapprentals_domain_model_review}.{#sys_language_uid} IN (-1,0)',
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

        'rating' => [
            'exclude' => true,
            'label' => 'LLL:EXT:jaapp_rentals/Resources/Private/Language/locallang_db.xlf:tx_jaapprentals_domain_model_review.rating',
            'config' => [
                'type' => 'input',
                'size' => 4,
                'eval' => 'int',
                'default' => 0
            ]
        ],
        'content' => [
            'exclude' => true,
            'label' => 'LLL:EXT:jaapp_rentals/Resources/Private/Language/locallang_db.xlf:tx_jaapprentals_domain_model_review.content',
            'config' => [
                'type' => 'text',
                'cols' => 40,
                'rows' => 15,
                'eval' => 'trim',
                'default' => ''
            ]
        ],
        'show_review' => [
            'exclude' => true,
            'label' => 'LLL:EXT:jaapp_rentals/Resources/Private/Language/locallang_db.xlf:tx_jaapprentals_domain_model_review.show_review',
            'config' => [
                'type' => 'input',
                'size' => 4,
                'eval' => 'int',
                'default' => 0
            ]
        ],
        'date_submitted' => [
            'exclude' => true,
            'label' => 'LLL:EXT:jaapp_rentals/Resources/Private/Language/locallang_db.xlf:tx_jaapprentals_domain_model_review.date_submitted',
            'config' => [
                'type' => 'input',
                'renderType' => 'inputDateTime',
                'size' => 10,
                'eval' => 'datetime',
                'default' => time()
            ],
        ],
        'review_window_close_timestamp' => [
            'exclude' => true,
            'label' => 'LLL:EXT:jaapp_rentals/Resources/Private/Language/locallang_db.xlf:tx_jaapprentals_domain_model_review.review_window_close_timestamp',
            'config' => [
                'type' => 'input',
                'size' => 4,
                'eval' => 'int',
                'default' => 0
            ]
        ],
        'reviewer' => [
            'exclude' => true,
            'label' => 'LLL:EXT:jaapp_rentals/Resources/Private/Language/locallang_db.xlf:tx_jaapprentals_domain_model_review.reviewer',
            'config' => [
                'type' => 'select',
                'renderType' => 'selectSingle',
                'foreign_table' => 'fe_users',
                'default' => 0,
                'minitems' => 0,
                'maxitems' => 1,
            ],
            
        ],
        'guest' => [
            'exclude' => true,
            'label' => 'LLL:EXT:jaapp_rentals/Resources/Private/Language/locallang_db.xlf:tx_jaapprentals_domain_model_review.guest',
            'config' => [
                'type' => 'select',
                'renderType' => 'selectSingle',
                'foreign_table' => 'fe_users',
                'default' => 0,
                'minitems' => 0,
                'maxitems' => 1,
            ],
            
        ],
    
        'carlisting' => [
            'config' => [
                'type' => 'passthrough',
            ],
        ],
        'booking' => [
            'config' => [
                'type' => 'passthrough',
            ],
        ],
    ],
];
