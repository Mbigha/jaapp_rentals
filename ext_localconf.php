<?php
defined('TYPO3_MODE') || die();

(static function() {
    \TYPO3\CMS\Extbase\Utility\ExtensionUtility::configurePlugin(
        'JaappRentals',
        'Rentals',
        [
            \Jaapp\JaappRentals\Controller\CarListingController::class => 'list, show, dashboard, vehicleInfo, featuresAndDescription, pictures, notAvailableDatesAndLocation, viewVehicleListingData, searchForm, searchResults, ajaxListingsSearchResult, infiniteScrollItems, checkListingAvailability',
            \Jaapp\JaappRentals\Controller\OwnerController::class => 'verifyUser, verify, userList, showUserToBeVerified, adminVerifyUser, importColor, adminCreatedUsers, adminCreateNew, create',
            \Jaapp\JaappRentals\Controller\VehicleMarkController::class => 'ajaxVehicleMakeModels',
            \Jaapp\JaappRentals\Controller\BookingController::class => 'bookingRequestsForYourListings, bookingRequestsToOthers, confirmBooking, acceptBooking, ajaxFetchBookings, rejectBooking, cancelBooking, infiniteScrollForOwner, infiniteScrollForGuest, bookingsOpenForReview, loadMoreBookingsForReview, reviewWindowIsOpen, detail, reconfirmBooking',
            \Jaapp\JaappRentals\Controller\ReviewController::class => 'createReview, loadMoreListingReviews',
            \Jaapp\JaappRentals\Controller\ConversationController::class => 'openConversation, create, createMessage, updateConversation, updateUserOnlineStatus, updateUserTypingStatus, getUserTypingStatus',
            \Jaapp\JaappRentals\Controller\MessageController::class => 'updateUnreadMessagesCount'
        ],
        // non-cacheable actions
        [
            \Jaapp\JaappRentals\Controller\CarListingController::class => '',
            \Jaapp\JaappRentals\Controller\OwnerController::class => 'create',
            \Jaapp\JaappRentals\Controller\VehicleMarkController::class => '',
            \Jaapp\JaappRentals\Controller\BookingController::class => '',
            \Jaapp\JaappRentals\Controller\ReviewController::class => '',
            \Jaapp\JaappRentals\Controller\ConversationController::class => 'create, ',
            \Jaapp\JaappRentals\Controller\MessageController::class => ''
        ]
    );

    \TYPO3\CMS\Extbase\Utility\ExtensionUtility::configurePlugin(
        'JaappRentals',
        'Vehiclemakemodels',
        [
            \Jaapp\JaappRentals\Controller\VehicleMarkController::class => 'ajaxVehicleMakeModels'
        ],
        // non-cacheable actions
        [
            \Jaapp\JaappRentals\Controller\VehicleMarkController::class => 'ajaxVehicleMakeModels'
        ]
    );

    \TYPO3\CMS\Extbase\Utility\ExtensionUtility::configurePlugin(
        'JaappRentals',
        'Dashboard',
        [
            \Jaapp\JaappRentals\Controller\CarListingController::class => 'list',
            \Jaapp\JaappRentals\Controller\DashboardController::class => 'ajaxUpdateListingStatus, listingDetail, deleteOrDeactivate, listingEdit, ajaxUpdateListing'
        ],
        // non-cacheable actions
        [
            \Jaapp\JaappRentals\Controller\CarListingController::class => 'list',
            \Jaapp\JaappRentals\Controller\DashboardController::class => 'ajaxUpdateListingStatus, listingDetail, deleteOrDeactivate, listingEdit, ajaxUpdateListing'
        ]
    );

    \TYPO3\CMS\Extbase\Utility\ExtensionUtility::configurePlugin(
        'JaappRentals',
        'Listings',
        [
            \Jaapp\JaappRentals\Controller\CarListingController::class => 'vehicleInfo, featuresAndDescription, pictures, notAvailableDatesAndLocation, viewVehicleListingData'
        ],
        // non-cacheable actions
        [
            \Jaapp\JaappRentals\Controller\CarListingController::class => 'vehicleInfo, featuresAndDescription, pictures, notAvailableDatesAndLocation, viewVehicleListingData'
        ]
    );

    \TYPO3\CMS\Extbase\Utility\ExtensionUtility::configurePlugin(
        'JaappRentals',
        'Searchlistings',
        [
            \Jaapp\JaappRentals\Controller\CarListingController::class => 'searchForm'
        ],
        // non-cacheable actions
        [
            \Jaapp\JaappRentals\Controller\CarListingController::class => 'searchForm'
        ]
    );

    \TYPO3\CMS\Extbase\Utility\ExtensionUtility::configurePlugin(
        'JaappRentals',
        'Bookings',
        [
            \Jaapp\JaappRentals\Controller\BookingController::class => 'list, bookingRequestsForYourListings, bookingRequestsToOthers, acceptBooking, ajaxFetchBookings, rejectBooking, cancelBooking, confirmBooking, infiniteScrollForGuest, infiniteScrollForOwner, bookingsOpenForReview, loadMoreBookingsForReview, reviewWindowIsOpen, detail, reconfirmBooking',
            \Jaapp\JaappRentals\Controller\ReviewController::class => 'createReview, loadMoreListingReviews'
        ],
        // non-cacheable actions
        [
            \Jaapp\JaappRentals\Controller\BookingController::class => 'list, bookingRequestsForYourListings, bookingRequestsToOthers, acceptBooking, ajaxFetchBookings, rejectBooking, cancelBooking, confirmBooking, infiniteScrollForGuest, infiniteScrollForOwner, bookingsOpenForReview, loadMoreBookingsForReview, reviewWindowIsOpen, detail, reconfirmBooking',
            \Jaapp\JaappRentals\Controller\ReviewController::class => 'createReview, loadMoreListingReviews'
        ]
    );

    \TYPO3\CMS\Extbase\Utility\ExtensionUtility::configurePlugin(
        'JaappRentals',
        'Conversations',
        [
            \Jaapp\JaappRentals\Controller\ConversationController::class => 'openConversation, create, createMessage, updateConversation, updateUserOnlineStatus, updateUserTypingStatus, getUserTypingStatus',
            \Jaapp\JaappRentals\Controller\MessageController::class => 'updateUnreadMessagesCount'
        ],
        // non-cacheable actions
        [
            \Jaapp\JaappRentals\Controller\CarListingController::class => '',
            \Jaapp\JaappRentals\Controller\OwnerController::class => 'create',
            \Jaapp\JaappRentals\Controller\VehicleMarkController::class => '',
            \Jaapp\JaappRentals\Controller\BookingController::class => '',
            \Jaapp\JaappRentals\Controller\ReviewController::class => '',
            \Jaapp\JaappRentals\Controller\ConversationController::class => 'create, ',
            \Jaapp\JaappRentals\Controller\MessageController::class => ''
        ]
    );

    \TYPO3\CMS\Extbase\Utility\ExtensionUtility::configurePlugin(
        'JaappRentals',
        'Adminverifyaccount',
        [
            \Jaapp\JaappRentals\Controller\OwnerController::class => 'userList, showUserToBeVerified, adminVerifyUser, adminCreatedUsers, adminCreateNew, create'
        ],
        // non-cacheable actions
        [
            \Jaapp\JaappRentals\Controller\OwnerController::class => 'userList, showUserToBeVerified, adminVerifyUser, adminCreatedUsers, adminCreateNew, create'
        ]
    );

    \TYPO3\CMS\Extbase\Utility\ExtensionUtility::configurePlugin(
        'JaappRentals',
        'Importcolors',
        [
            \Jaapp\JaappRentals\Controller\OwnerController::class => 'importColor'
        ],
        // non-cacheable actions
        [
            \Jaapp\JaappRentals\Controller\OwnerController::class => 'importColor'
        ]
    );

    // wizards
    \TYPO3\CMS\Core\Utility\ExtensionManagementUtility::addPageTSConfig(
        'mod {
            wizards.newContentElement.wizardItems.plugins {
                elements {
                    rentals {
                        iconIdentifier = jaapp_rentals-plugin-rentals
                        title = LLL:EXT:jaapp_rentals/Resources/Private/Language/locallang_db.xlf:tx_jaapp_rentals_rentals.name
                        description = LLL:EXT:jaapp_rentals/Resources/Private/Language/locallang_db.xlf:tx_jaapp_rentals_rentals.description
                        tt_content_defValues {
                            CType = list
                            list_type = jaapprentals_rentals
                        }
                    }
                    vehiclemakemodels {
                        iconIdentifier = jaapp_rentals-plugin-vehiclemakemodels
                        title = LLL:EXT:jaapp_rentals/Resources/Private/Language/locallang_db.xlf:tx_jaapp_rentals_vehiclemakemodels.name
                        description = LLL:EXT:jaapp_rentals/Resources/Private/Language/locallang_db.xlf:tx_jaapp_rentals_vehiclemakemodels.description
                        tt_content_defValues {
                            CType = list
                            list_type = jaapprentals_vehiclemakemodels
                        }
                    }
                    dashboard {
                        iconIdentifier = jaapp_rentals-plugin-dashboard
                        title = LLL:EXT:jaapp_rentals/Resources/Private/Language/locallang_db.xlf:tx_jaapp_rentals_dashboard.name
                        description = LLL:EXT:jaapp_rentals/Resources/Private/Language/locallang_db.xlf:tx_jaapp_rentals_dashboard.description
                        tt_content_defValues {
                            CType = list
                            list_type = jaapprentals_dashboard
                        }
                    }
                    listings {
                        iconIdentifier = jaapp_rentals-plugin-listings
                        title = LLL:EXT:jaapp_rentals/Resources/Private/Language/locallang_db.xlf:tx_jaapp_rentals_listings.name
                        description = LLL:EXT:jaapp_rentals/Resources/Private/Language/locallang_db.xlf:tx_jaapp_rentals_listings.description
                        tt_content_defValues {
                            CType = list
                            list_type = jaapprentals_listings
                        }
                    }
                    searchlistings {
                        iconIdentifier = jaapp_rentals-plugin-searchlistings
                        title = LLL:EXT:jaapp_rentals/Resources/Private/Language/locallang_db.xlf:tx_jaapp_rentals_searchlistings.name
                        description = LLL:EXT:jaapp_rentals/Resources/Private/Language/locallang_db.xlf:tx_jaapp_rentals_searchlistings.description
                        tt_content_defValues {
                            CType = list
                            list_type = jaapprentals_searchlistings
                        }
                    }
                    bookings {
                        iconIdentifier = jaapp_rentals-plugin-bookings
                        title = LLL:EXT:jaapp_rentals/Resources/Private/Language/locallang_db.xlf:tx_jaapp_rentals_bookings.name
                        description = LLL:EXT:jaapp_rentals/Resources/Private/Language/locallang_db.xlf:tx_jaapp_rentals_bookings.description
                        tt_content_defValues {
                            CType = list
                            list_type = jaapprentals_bookings
                        }
                    }
                    conversations {
                        iconIdentifier = jaapp_rentals-plugin-conversations
                        title = LLL:EXT:jaapp_rentals/Resources/Private/Language/locallang_db.xlf:tx_jaapp_rentals_conversations.name
                        description = LLL:EXT:jaapp_rentals/Resources/Private/Language/locallang_db.xlf:tx_jaapp_rentals_conversations.description
                        tt_content_defValues {
                            CType = list
                            list_type = jaapprentals_conversations
                        }
                    }
                    adminverifyaccount {
                        iconIdentifier = jaapp_rentals-plugin-adminverifyaccount
                        title = LLL:EXT:jaapp_rentals/Resources/Private/Language/locallang_db.xlf:tx_jaapp_rentals_adminverifyaccount.name
                        description = LLL:EXT:jaapp_rentals/Resources/Private/Language/locallang_db.xlf:tx_jaapp_rentals_adminverifyaccount.description
                        tt_content_defValues {
                            CType = list
                            list_type = jaapprentals_adminverifyaccount
                        }
                    }
                    importcolors {
                        iconIdentifier = jaapp_rentals-plugin-importcolors
                        title = LLL:EXT:jaapp_rentals/Resources/Private/Language/locallang_db.xlf:tx_jaapp_rentals_importcolors.name
                        description = LLL:EXT:jaapp_rentals/Resources/Private/Language/locallang_db.xlf:tx_jaapp_rentals_importcolors.description
                        tt_content_defValues {
                            CType = list
                            list_type = jaapprentals_importcolors
                        }
                    }
                }
                show = *
            }
       }'
    );

    $iconRegistry = \TYPO3\CMS\Core\Utility\GeneralUtility::makeInstance(\TYPO3\CMS\Core\Imaging\IconRegistry::class);
    $iconRegistry->registerIcon(
        'jaapp_rentals-plugin-rentals',
        \TYPO3\CMS\Core\Imaging\IconProvider\SvgIconProvider::class,
        ['source' => 'EXT:jaapp_rentals/Resources/Public/Icons/user_plugin_rentals.svg']
    );
    $iconRegistry->registerIcon(
        'jaapp_rentals-plugin-vehiclemakemodels',
        \TYPO3\CMS\Core\Imaging\IconProvider\SvgIconProvider::class,
        ['source' => 'EXT:jaapp_rentals/Resources/Public/Icons/user_plugin_vehiclemakemodels.svg']
    );
    $iconRegistry->registerIcon(
        'jaapp_rentals-plugin-dashboard',
        \TYPO3\CMS\Core\Imaging\IconProvider\SvgIconProvider::class,
        ['source' => 'EXT:jaapp_rentals/Resources/Public/Icons/user_plugin_dashboard.svg']
    );
    $iconRegistry->registerIcon(
        'jaapp_rentals-plugin-listings',
        \TYPO3\CMS\Core\Imaging\IconProvider\SvgIconProvider::class,
        ['source' => 'EXT:jaapp_rentals/Resources/Public/Icons/user_plugin_listings.svg']
    );
    $iconRegistry->registerIcon(
        'jaapp_rentals-plugin-searchlistings',
        \TYPO3\CMS\Core\Imaging\IconProvider\SvgIconProvider::class,
        ['source' => 'EXT:jaapp_rentals/Resources/Public/Icons/user_plugin_searchlistings.svg']
    );
    $iconRegistry->registerIcon(
        'jaapp_rentals-plugin-bookings',
        \TYPO3\CMS\Core\Imaging\IconProvider\SvgIconProvider::class,
        ['source' => 'EXT:jaapp_rentals/Resources/Public/Icons/user_plugin_bookings.svg']
    );
    $iconRegistry->registerIcon(
        'jaapp_rentals-plugin-conversations',
        \TYPO3\CMS\Core\Imaging\IconProvider\SvgIconProvider::class,
        ['source' => 'EXT:jaapp_rentals/Resources/Public/Icons/user_plugin_conversations.svg']
    );
    $iconRegistry->registerIcon(
        'jaapp_rentals-plugin-adminverifyaccount',
        \TYPO3\CMS\Core\Imaging\IconProvider\SvgIconProvider::class,
        ['source' => 'EXT:jaapp_rentals/Resources/Public/Icons/user_plugin_adminverifyaccount.svg']
    );
    $iconRegistry->registerIcon(
        'jaapp_rentals-plugin-importcolors',
        \TYPO3\CMS\Core\Imaging\IconProvider\SvgIconProvider::class,
        ['source' => 'EXT:jaapp_rentals/Resources/Public/Icons/user_plugin_importcolors.svg']
    );
})();
## EXTENSION BUILDER DEFAULTS END TOKEN - Everything BEFORE this line is overwritten with the defaults of the extension builder

\TYPO3\CMS\Core\Utility\ExtensionManagementUtility::addPageTSConfig(
    'mod {
            wizards.newContentElement.wizardItems.plugins {
                elements {
                    rentals {
                        iconIdentifier = jaapp_rentals-plugin-rentals
                        title = LLL:EXT:jaapp_rentals/Resources/Private/Language/locallang_plugin.xlf:tx_jaapp_rentals_rentals.name
                        description = LLL:EXT:jaapp_rentals/Resources/Private/Language/locallang_plugin.xlf:tx_jaapp_rentals_rentals.description
                        tt_content_defValues {
                            CType = list
                            list_type = jaapprentals_rentals
                        }
                    }
                    vehiclemakemodels {
                        iconIdentifier = jaapp_rentals-plugin-vehiclemakemodels
                        title = LLL:EXT:jaapp_rentals/Resources/Private/Language/locallang_plugin.xlf:tx_jaapp_rentals_vehiclemakemodels.name
                        description = LLL:EXT:jaapp_rentals/Resources/Private/Language/locallang_plugin.xlf:tx_jaapp_rentals_vehiclemakemodels.description
                        tt_content_defValues {
                            CType = list
                            list_type = jaapprentals_vehiclemakemodels
                        }
                    }
                    dashboard {
                        iconIdentifier = jaapp_rentals-plugin-dashboard
                        title = LLL:EXT:jaapp_rentals/Resources/Private/Language/locallang_plugin.xlf:tx_jaapp_rentals_dashboard.name
                        description = LLL:EXT:jaapp_rentals/Resources/Private/Language/locallang_plugin.xlf:tx_jaapp_rentals_dashboard.description
                        tt_content_defValues {
                            CType = list
                            list_type = jaapprentals_dashboard
                        }
                    }
                    listings {
                        iconIdentifier = jaapp_rentals-plugin-listings
                        title = LLL:EXT:jaapp_rentals/Resources/Private/Language/locallang_plugin.xlf:tx_jaapp_rentals_listings.name
                        description = LLL:EXT:jaapp_rentals/Resources/Private/Language/locallang_plugin.xlf:tx_jaapp_rentals_listings.description
                        tt_content_defValues {
                            CType = list
                            list_type = jaapprentals_listings
                        }
                    }
                    searchlistings {
                        iconIdentifier = jaapp_rentals-plugin-searchlistings
                        title = LLL:EXT:jaapp_rentals/Resources/Private/Language/locallang_plugin.xlf:tx_jaapp_rentals_searchlistings.name
                        description = LLL:EXT:jaapp_rentals/Resources/Private/Language/locallang_plugin.xlf:tx_jaapp_rentals_searchlistings.description
                        tt_content_defValues {
                            CType = list
                            list_type = jaapprentals_searchlistings
                        }
                    }
                    bookings {
                        iconIdentifier = jaapp_rentals-plugin-bookings
                        title = LLL:EXT:jaapp_rentals/Resources/Private/Language/locallang_plugin.xlf:tx_jaapp_rentals_bookings.name
                        description = LLL:EXT:jaapp_rentals/Resources/Private/Language/locallang_plugin.xlf:tx_jaapp_rentals_bookings.description
                        tt_content_defValues {
                            CType = list
                            list_type = jaapprentals_bookings
                        }
                    }
                    conversations {
                        iconIdentifier = jaapp_rentals-plugin-conversations
                        title = LLL:EXT:jaapp_rentals/Resources/Private/Language/locallang_plugin.xlf:tx_jaapp_rentals_conversations.name
                        description = LLL:EXT:jaapp_rentals/Resources/Private/Language/locallang_plugin.xlf:tx_jaapp_rentals_conversations.description
                        tt_content_defValues {
                            CType = list
                            list_type = jaapprentals_conversations
                        }
                    }
                    adminverifyaccount {
                        iconIdentifier = jaapp_rentals-plugin-adminverifyaccount
                        title = LLL:EXT:jaapp_rentals/Resources/Private/Language/locallang_plugin.xlf:tx_jaapp_rentals_adminverifyaccount.name
                        description = LLL:EXT:jaapp_rentals/Resources/Private/Language/locallang_plugin.xlf:tx_jaapp_rentals_adminverifyaccount.description
                        tt_content_defValues {
                            CType = list
                            list_type = jaapprentals_adminverifyaccount
                        }
                    }
                }
                show = *
            }
       }'
);

\TYPO3\CMS\Extbase\Utility\ExtensionUtility::configurePlugin(
    'JaappRentals',
    'Rentals',
    [
        \Jaapp\JaappRentals\Controller\CarListingController::class => 'show, dashboard, vehicleInfo, featuresAndDescription, pictures, notAvailableDatesAndLocation, viewVehicleListingData, searchForm, searchResults, ajaxListingsSearchResult, infiniteScrollItems, checkListingAvailability, ajaxUpdateListingStatus',
        \Jaapp\JaappRentals\Controller\OwnerController::class => 'verifyUser, verify, userList, showUserToBeVerified, adminVerifyUser',
        \Jaapp\JaappRentals\Controller\VehicleMarkController::class => 'ajaxVehicleMakeModels',
        \Jaapp\JaappRentals\Controller\BookingController::class => 'bookingRequestsForYourListings, bookingRequestsToOthers, confirmBooking, acceptBooking, ajaxFetchBookings, rejectBooking, cancelBooking, infiniteScrollForOwner, infiniteScrollForGuest, bookingsOpenForReview, loadMoreBookingsForReview, reviewWindowIsOpen, detail, reconfirmBooking',
        \Jaapp\JaappRentals\Controller\ReviewController::class => 'createReview, loadMoreListingReviews',
        \Jaapp\JaappRentals\Controller\ConversationController::class => 'openConversation, create, createMessage, updateConversation, updateUserOnlineStatus, updateUserTypingStatus, getUserTypingStatus',
        \Jaapp\JaappRentals\Controller\MessageController::class => 'updateUnreadMessagesCount',
        \Jaapp\JaappRentals\Controller\DashboardController::class => 'ajaxUpdateListingStatus'
    ],
    // non-cacheable actions
    [
        \Jaapp\JaappRentals\Controller\CarListingController::class => 'show, dashboard, vehicleInfo, featuresAndDescription, pictures, notAvailableDatesAndLocation, viewVehicleListingData, searchForm, searchResults, ajaxListingsSearchResult, infiniteScrollItems, checkListingAvailability',
        \Jaapp\JaappRentals\Controller\OwnerController::class => 'verifyUser, verify, userList, showUserToBeVerified, adminVerifyUser',
        \Jaapp\JaappRentals\Controller\VehicleMarkController::class => 'ajaxVehicleMakeModels',
        \Jaapp\JaappRentals\Controller\BookingController::class => 'bookingRequestsForYourListings, bookingRequestsToOthers, confirmBooking, acceptBooking, ajaxFetchBookings, rejectBooking, cancelBooking, infiniteScrollForOwner, infiniteScrollForGuest, bookingsOpenForReview, loadMoreBookingsForReview, reviewWindowIsOpen, detail, reconfirmBooking',
        \Jaapp\JaappRentals\Controller\ReviewController::class => 'createReview, loadMoreListingReviews',
        \Jaapp\JaappRentals\Controller\ConversationController::class => 'openConversation, create, createMessage, updateConversation, updateUserOnlineStatus, updateUserTypingStatus, getUserTypingStatus',
        \Jaapp\JaappRentals\Controller\MessageController::class => 'updateUnreadMessagesCount',
        \Jaapp\JaappRentals\Controller\DashboardController::class => 'updateListingStatus'
    ]
);

/***************
 * Register custom EXT:form configuration
 */
if (\TYPO3\CMS\Core\Utility\ExtensionManagementUtility::isLoaded('form')) {
    \TYPO3\CMS\Core\Utility\ExtensionManagementUtility::addTypoScriptSetup(trim('
        module.tx_form {
            settings {
                yamlConfigurations {
                    120 = EXT:jaapp_rentals/Configuration/Form/Setup.yaml
                }
            }
        }
        plugin.tx_form {
            settings {
                yamlConfigurations {
                    120 = EXT:jaapp_rentals/Configuration/Form/Setup.yaml
                }
            }
        }
    '));
}

// Overwrite Translation files.
$GLOBALS['TYPO3_CONF_VARS']['SYS']['locallangXMLOverride']['EXT:extbase/Resources/Private/Language/locallang.xlf'][] = 'EXT:jaapp_rentals/Resources/Private/Language/locallang.xlf';
$GLOBALS['TYPO3_CONF_VARS']['SYS']['locallangXMLOverride']['EXT:fe_login/Resources/Private/Language/locallang.xlf'][] = 'EXT:jaapp_rentals/Resources/Private/Language/locallang.xlf';


// Register Xclasses.
$GLOBALS['TYPO3_CONF_VARS']['SYS']['Objects'] = [
    TYPO3\CMS\FrontendLogin\Controller\LoginController::class => [
        'className' => Jaapp\JaappRentals\Xclass\LoginController::class
    ],
    TYPO3\CMS\FrontendLogin\Controller\PasswordRecoveryController::class => [
        'className' => Jaapp\JaappRentals\Xclass\PasswordRecoveryController::class
    ],
    TYPO3\CMS\FrontendLogin\Service\RecoveryService::class => [
        'className' => Jaapp\JaappRentals\Xclass\RecoveryService::class
    ],
    Evoweb\SfRegister\Controller\FeuserCreateController::class => [
        'className' => Jaapp\JaappRentals\Xclass\FeuserCreateController::class
    ]
];

// Override fe_login plugin configuration
\TYPO3\CMS\Extbase\Utility\ExtensionUtility::configurePlugin(
    'Felogin',
    'Login',
    [
        \TYPO3\CMS\FrontendLogin\Controller\LoginController::class => 'login, overview',
        \TYPO3\CMS\FrontendLogin\Controller\PasswordRecoveryController::class => 'recovery,showChangePassword,changePassword,verifyOTP'
    ],
    [
        \TYPO3\CMS\FrontendLogin\Controller\LoginController::class => 'login, overview',
        \TYPO3\CMS\FrontendLogin\Controller\PasswordRecoveryController::class => 'recovery,showChangePassword,changePassword'
    ],
    \TYPO3\CMS\Extbase\Utility\ExtensionUtility::PLUGIN_TYPE_CONTENT_ELEMENT
);

// Override sf_register Create plugin configuration
\TYPO3\CMS\Extbase\Utility\ExtensionUtility::configurePlugin(
    'SfRegister',
    'Create',
    [
        \Evoweb\SfRegister\Controller\FeuserCreateController::class =>
            'form, preview, proxy, save, confirm, refuse, accept, decline, removeImage, verifyOTP, createFacebookUser, addPhoneNumber,
             enterPhoneNumberToVerify, addPhoneNumberForm',
    ],
    [
        \Evoweb\SfRegister\Controller\FeuserCreateController::class =>
            'form, preview, proxy, save, confirm, refuse, accept, decline, removeImage, verifyOTP',
    ]
);

// Default Email settings for TYPO3-generated email
$GLOBALS['TYPO3_CONF_VARS']['MAIL']['defaultMailFromName'] = 'rentjaap';
$GLOBALS['TYPO3_CONF_VARS']['MAIL']['defaultMailFromAddress'] = 'info@rentjaap.com';