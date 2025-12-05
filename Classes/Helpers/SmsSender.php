<?php


namespace Jaapp\JaappRentals\Helpers;


use TYPO3\CMS\Core\Database\ConnectionPool;
use TYPO3\CMS\Core\Utility\GeneralUtility;

class SmsSender
{
    public static $smsToApi = 'ABkLZlP86jI9cmSYOslDBF5ZbS2Z8ZCd';

    public static function sendSMS(string $phoneNumber, string $message)
    {
        $curl = curl_init();

        $headers = ["Content-Type: application/json",
            "Accept: application/json",
            "Authorization: Bearer ABkLZlP86jI9cmSYOslDBF5ZbS2Z8ZCd"];

        if (strpos($phoneNumber, '+') == false) {
            $phoneNumber = "+$phoneNumber";
        }

        $params = [
            'to' => $phoneNumber,
            'message' => $message,
            'sender_id' => 'rentjaap'
        ];

        curl_setopt_array($curl, array(
            CURLOPT_URL => "https://api.sms.to/sms/send",
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "POST",
            CURLOPT_POSTFIELDS => json_encode($params),
            CURLOPT_HTTPHEADER => $headers,
        ));

        $response = curl_exec($curl);
        curl_close($curl);
    }

    /**
     * Get shortlink to use in the SMS.
     */
    public static function getShortLink(string $shortLinkName)
    {
        $curl = curl_init();

        curl_setopt_array($curl, array(
            CURLOPT_URL => "https://sms.to/api/v1/shortlinks/",
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "GET",
            CURLOPT_HTTPHEADER => array(
                "Content-Type: application/json",
                "Accept: application/json",
                "Authorization: Bearer " . self::$smsToApi
            ),
        ));
        $response = curl_exec($curl);
        curl_close($curl);
        $response = json_decode($response, true);
        foreach ($response['data'] as $shortlink) {
            if ($shortlink['name'] == $shortLinkName){
                $link = $shortlink['fullLink'];
                break;
            }
        }

        return $link;
    }

    public static function createShortLink($shortLinkName, $shortLinkUrl) {
        $curl = curl_init();
        curl_setopt_array($curl, array(
            CURLOPT_URL => "https://sms.to/api/v1/shortlink/",
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "POST",
            CURLOPT_POSTFIELDS =>"{\n\t\"name\": \"" . $shortLinkName . "\",\n\t\"url\": \"" . $shortLinkUrl . "\"\n}",
            CURLOPT_HTTPHEADER => array(
                "Accept: application/json",
                "Content-Type: application/json",
                "Authorization: Bearer " . self::$smsToApi
            ),
        ));

        $response = curl_exec($curl);
        curl_close($curl);
        return json_decode($response);
    }

    public static function deleteShortlink(int $shortlinkId) {
        $curl = curl_init();
        curl_setopt_array($curl, array(
            CURLOPT_URL => "https://sms.to/api/v1/shortlinks/" . $shortlinkId . "/delete",
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "POST",
            CURLOPT_POSTFIELDS =>"",
            CURLOPT_HTTPHEADER => array(
                "Accept: application/json",
                "Content-Type: application/json",
                "Authorization: Bearer " . self::$smsToApi
            ),
        ));

        curl_exec($curl);
        curl_close($curl);
    }

    // Updates the shortlink for the redirect url after a user has been verified
    public static function updateRedirectUrlAfterVerifyShortlink($userid, $url, $returnUrlPageSlug) {
        $shortlinkName = 'redirectUrlAfterVerify_' . $userid;
        $response = self::getShortLinks(self::$smsToApi);
        $response = json_decode($response, true);
        foreach ($response['data'] as $shortlink) {
            if ($shortlink['name'] == $shortlinkName){
                self::deleteShortlink($shortlink['id']);
                break;
            }
        }

        $data = self::createShortLink($shortlinkName, $url);
        if ($data->success) {
            self::insertRedirectUrlAfterVerify($userid, $data->data->id, $data->data->fullLink, $returnUrlPageSlug);
        }
    }

    public static function getShortLinks($smsToApi) {
        $curl = curl_init();
        curl_setopt_array($curl, array(
            CURLOPT_URL => "https://sms.to/api/v1/shortlinks/",
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "GET",
            CURLOPT_HTTPHEADER => array(
                "Content-Type: application/json",
                "Accept: application/json",
                "Authorization: Bearer " . $smsToApi
            ),
        ));
        $response = curl_exec($curl);
        curl_close($curl);

        return $response;
    }

    private static function insertRedirectUrlAfterVerify($userId, $linkId, $fullLink, $returnUrlPageSlug) {
        $table = 'fe_users';
        $redirectUrlAfterVerify = $fullLink . '|' . $linkId . '|' . $returnUrlPageSlug;
        GeneralUtility::makeInstance(ConnectionPool::class)
            ->getConnectionForTable($table)
            ->update(
                $table,
                ['redirect_url_after_verify' => $redirectUrlAfterVerify],
                ['uid' => (int)$userId]
            );
    }
}
