<?php
defined('TYPO3_MODE') || die();

if (!isset($GLOBALS['TCA']['fe_users']['ctrl']['type'])) {
    // no type field defined, so we define it here. This will only happen the first time the extension is installed!!
    $GLOBALS['TCA']['fe_users']['ctrl']['type'] = 'tx_extbase_type';
    $tempColumnstx_jaapprentals_fe_users = [];
    $tempColumnstx_jaapprentals_fe_users[$GLOBALS['TCA']['fe_users']['ctrl']['type']] = [
        'exclude' => true,
        'label' => 'LLL:EXT:jaapp_rentals/Resources/Private/Language/locallang_db.xlf:tx_jaapprentals.tx_extbase_type',
        'config' => [
            'type' => 'select',
            'renderType' => 'selectSingle',
            'items' => [
                ['', ''],
                ['Owner', 'Tx_JaappRentals_Owner']
            ],
            'default' => 'Tx_JaappRentals_Owner',
            'size' => 1,
            'maxitems' => 1,
        ]
    ];
    \TYPO3\CMS\Core\Utility\ExtensionManagementUtility::addTCAcolumns('fe_users', $tempColumnstx_jaapprentals_fe_users);
}

\TYPO3\CMS\Core\Utility\ExtensionManagementUtility::addToAllTCAtypes(
    'fe_users',
    $GLOBALS['TCA']['fe_users']['ctrl']['type'],
    '',
    'after:' . $GLOBALS['TCA']['fe_users']['ctrl']['label']
);

$tmp_jaapp_rentals_columns = [

    'bookings_last_read' => [
        'exclude' => true,
        'label' => 'LLL:EXT:jaapp_rentals/Resources/Private/Language/locallang_db.xlf:tx_jaapprentals_domain_model_owner.bookings_last_read',
        'config' => [
            'type' => 'input',
            'size' => 4,
            'eval' => 'int',
            'default' => 0
        ]
    ],
    'nic_front_page' => [
        'exclude' => true,
        'label' => 'LLL:EXT:jaapp_rentals/Resources/Private/Language/locallang_db.xlf:tx_jaapprentals_domain_model_owner.nic_front_page',
        'config' => \TYPO3\CMS\Core\Utility\ExtensionManagementUtility::getFileFieldTCAConfig(
            'nic_front_page',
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
                    'fieldname' => 'nic_front_page',
                    'tablenames' => 'fe_users',
                    'table_local' => 'sys_file',
                ],
                'maxitems' => 1
            ],
            $GLOBALS['TYPO3_CONF_VARS']['GFX']['imagefile_ext']
        ),
        
    ],
    'nic_back_page' => [
        'exclude' => true,
        'label' => 'LLL:EXT:jaapp_rentals/Resources/Private/Language/locallang_db.xlf:tx_jaapprentals_domain_model_owner.nic_back_page',
        'config' => \TYPO3\CMS\Core\Utility\ExtensionManagementUtility::getFileFieldTCAConfig(
            'nic_back_page',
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
                    'fieldname' => 'nic_back_page',
                    'tablenames' => 'fe_users',
                    'table_local' => 'sys_file',
                ],
                'maxitems' => 1
            ],
            $GLOBALS['TYPO3_CONF_VARS']['GFX']['imagefile_ext']
        ),
        
    ],
    'passport_page' => [
        'exclude' => true,
        'label' => 'LLL:EXT:jaapp_rentals/Resources/Private/Language/locallang_db.xlf:tx_jaapprentals_domain_model_owner.passport_page',
        'config' => \TYPO3\CMS\Core\Utility\ExtensionManagementUtility::getFileFieldTCAConfig(
            'passport_page',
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
                    'fieldname' => 'passport_page',
                    'tablenames' => 'fe_users',
                    'table_local' => 'sys_file',
                ],
                'maxitems' => 1
            ],
            $GLOBALS['TYPO3_CONF_VARS']['GFX']['imagefile_ext']
        ),
        
    ],
    'id_document' => [
        'exclude' => true,
        'label' => 'LLL:EXT:jaapp_rentals/Resources/Private/Language/locallang_db.xlf:tx_jaapprentals_domain_model_owner.id_document',
        'config' => [
            'type' => 'input',
            'size' => 30,
            'eval' => 'trim',
            'default' => ''
        ],
    ],
    'nic_number' => [
        'exclude' => true,
        'label' => 'LLL:EXT:jaapp_rentals/Resources/Private/Language/locallang_db.xlf:tx_jaapprentals_domain_model_owner.nic_number',
        'config' => [
            'type' => 'input',
            'size' => 30,
            'eval' => 'trim',
            'default' => ''
        ],
    ],
    'passport_number' => [
        'exclude' => true,
        'label' => 'LLL:EXT:jaapp_rentals/Resources/Private/Language/locallang_db.xlf:tx_jaapprentals_domain_model_owner.passport_number',
        'config' => [
            'type' => 'input',
            'size' => 30,
            'eval' => 'trim',
            'default' => ''
        ],
    ],
    'date_of_birth' => [
        'exclude' => true,
        'label' => 'LLL:EXT:jaapp_rentals/Resources/Private/Language/locallang_db.xlf:tx_jaapprentals_domain_model_owner.date_of_birth',
        'config' => [
            'type' => 'input',
            'renderType' => 'inputDateTime',
            'size' => 10,
            'eval' => 'datetime',
            'default' => time()
        ],
    ],
    'verified_first_name' => [
        'exclude' => true,
        'label' => 'LLL:EXT:jaapp_rentals/Resources/Private/Language/locallang_db.xlf:tx_jaapprentals_domain_model_owner.verified_first_name',
        'config' => [
            'type' => 'input',
            'size' => 30,
            'eval' => 'trim',
            'default' => ''
        ],
    ],
    'verified_last_name' => [
        'exclude' => true,
        'label' => 'LLL:EXT:jaapp_rentals/Resources/Private/Language/locallang_db.xlf:tx_jaapprentals_domain_model_owner.verified_last_name',
        'config' => [
            'type' => 'input',
            'size' => 30,
            'eval' => 'trim',
            'default' => ''
        ],
    ],
    'account_verification_status' => [
        'exclude' => true,
        'label' => 'LLL:EXT:jaapp_rentals/Resources/Private/Language/locallang_db.xlf:tx_jaapprentals_domain_model_owner.account_verification_status',
        'config' => [
            'type' => 'input',
            'size' => 30,
            'eval' => 'trim',
            'default' => ''
        ],
    ],
    'redirect_url_after_verify' => [
        'exclude' => true,
        'label' => 'LLL:EXT:jaapp_rentals/Resources/Private/Language/locallang_db.xlf:tx_jaapprentals_domain_model_owner.redirect_url_after_verify',
        'config' => [
            'type' => 'input',
            'size' => 30,
            'eval' => 'trim',
            'default' => ''
        ],
    ],
    'number_of_rentals' => [
        'exclude' => true,
        'label' => 'LLL:EXT:jaapp_rentals/Resources/Private/Language/locallang_db.xlf:tx_jaapprentals_domain_model_owner.number_of_rentals',
        'config' => [
            'type' => 'input',
            'size' => 4,
            'eval' => 'int',
            'default' => 0
        ]
    ],
    'admin_created_user' => [
        'exclude' => true,
        'label' => 'LLL:EXT:jaapp_rentals/Resources/Private/Language/locallang_db.xlf:tx_jaapprentals_domain_model_owner.admin_created_user',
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
    'mobilephone' => [
        'exclude' => true,
        'label' => 'LLL:EXT:jaapp_rentals/Resources/Private/Language/locallang_db.xlf:tx_jaapprentals_domain_model_owner.mobilephone',
        'config' => [
            'type' => 'input',
            'size' => 30,
            'eval' => 'trim',
            'default' => ''
        ],
    ],
    'phonenumber_without_country_code' => [
        'exclude' => true,
        'label' => 'LLL:EXT:jaapp_rentals/Resources/Private/Language/locallang_db.xlf:tx_jaapprentals_domain_model_owner.phonenumber_without_country_code',
        'config' => [
            'type' => 'input',
            'size' => 30,
            'eval' => 'trim',
            'default' => ''
        ],
    ],
    'unencrypted_password' => [
        'exclude' => true,
        'label' => 'LLL:EXT:jaapp_rentals/Resources/Private/Language/locallang_db.xlf:tx_jaapprentals_domain_model_owner.unencrypted_password',
        'config' => [
            'type' => 'input',
            'size' => 30,
            'eval' => 'trim',
            'default' => ''
        ],
    ],
    'car_listings' => [
        'exclude' => true,
        'label' => 'LLL:EXT:jaapp_rentals/Resources/Private/Language/locallang_db.xlf:tx_jaapprentals_domain_model_owner.car_listings',
        'config' => [
            'type' => 'inline',
            'foreign_table' => 'tx_jaapprentals_domain_model_carlisting',
            'foreign_field' => 'owner',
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

];

\TYPO3\CMS\Core\Utility\ExtensionManagementUtility::addTCAcolumns('fe_users', $tmp_jaapp_rentals_columns);

// inherit and extend the show items from the parent class
if (isset($GLOBALS['TCA']['fe_users']['types']['0']['showitem'])) {
    $GLOBALS['TCA']['fe_users']['types']['Tx_JaappRentals_Owner']['showitem'] = $GLOBALS['TCA']['fe_users']['types']['0']['showitem'];
} elseif (is_array($GLOBALS['TCA']['fe_users']['types'])) {
    // use first entry in types array
    $fe_users_type_definition = reset($GLOBALS['TCA']['fe_users']['types']);
    $GLOBALS['TCA']['fe_users']['types']['Tx_JaappRentals_Owner']['showitem'] = $fe_users_type_definition['showitem'];
} else {
    $GLOBALS['TCA']['fe_users']['types']['Tx_JaappRentals_Owner']['showitem'] = '';
}
$GLOBALS['TCA']['fe_users']['types']['Tx_JaappRentals_Owner']['showitem'] .= ',--div--;LLL:EXT:jaapp_rentals/Resources/Private/Language/locallang_db.xlf:tx_jaapprentals_domain_model_owner,';
$GLOBALS['TCA']['fe_users']['types']['Tx_JaappRentals_Owner']['showitem'] .= 'bookings_last_read, nic_front_page, nic_back_page, passport_page, id_document, nic_number, passport_number, date_of_birth, verified_first_name, verified_last_name, account_verification_status, redirect_url_after_verify, number_of_rentals, admin_created_user, mobilephone, phonenumber_without_country_code, unencrypted_password, car_listings';

$GLOBALS['TCA']['fe_users']['columns'][$GLOBALS['TCA']['fe_users']['ctrl']['type']]['config']['items'][] = [
    'LLL:EXT:jaapp_rentals/Resources/Private/Language/locallang_db.xlf:fe_users.tx_extbase_type.Tx_JaappRentals_Owner',
    'Tx_JaappRentals_Owner'
];
