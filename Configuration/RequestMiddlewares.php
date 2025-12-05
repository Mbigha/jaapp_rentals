<?php

return [
    'frontend' => [
        'jaapprentals-user-not-verified-redirect' => [
            'target' => \Jaapp\JaappRentals\Middleware\UserNotVerifiedRedirect::class,
            'after' => [
                'typo3/cms-frontend/tsfe',
            ],
        ]
    ]
];
