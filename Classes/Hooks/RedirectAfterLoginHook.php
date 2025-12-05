<?php
namespace Jaapp\JaappRentals\Hooks;

use TYPO3\CMS\Core\Utility\HttpUtility;
use TYPO3\CMS\Felogin\Controller\FrontendLoginController;
use TYPO3\CMS\Core\Authentication\LoginType;

class RedirectAfterLoginHook
{
    /**
     * @param array $params
     * @param FrontendLoginController $frontendLoginController
     */
    public function execute(&$params, &$frontendLoginController)
    {
        if ( ($params['loginType'] == LoginType::LOGIN) && $params['redirectUrl'] == '')
        {
            HttpUtility::redirect('/');
        }
    }
}
