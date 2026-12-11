<?php

namespace App\Services;
session_start();
class AuthService
{
    // umis api url
    private $url = "https://umis.babcock.edu.ng/babcock/dataserver";
    //  umis get url
    public function getUrl()
    {
        return $this->url;
    }

    
    // umis apiauth
    public function apiAuth($url,$authuser=null,$authpass=null)
    {
        $curl = curl_init();

        curl_setopt($curl, CURLOPT_POST, 1);

        // Authentication:
        if($authuser == null && $authpass == null)
        {
            $headers = array(
                'action: authorization',
                'authuser:' . base64_encode('api_user02'),
                'authpass:' . base64_encode('115A669PJ')
            );
        }else{
            $headers = array(
                'action: authorization',
                'authuser:' . base64_encode($authuser),
                'authpass:' . base64_encode($authpass)
            );
        }

        curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);

        curl_setopt($curl, CURLOPT_URL, $url);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);

        $result = curl_exec($curl);

        curl_close($curl);

        return $result;
    }

     // Umis api call
     public function apiCall($token, $url, $action, $data)
    {

        // Authentication:
        $headers = array(
        	'Content-Type:application/json',
            'authorization:' . $token,
            'action:' . $action
        );

		// initiate curl with the url to send request
		$curl = curl_init($url);

		// return CURL response
		curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);

		// Send request data using POST method
		curl_setopt($curl, CURLOPT_CUSTOMREQUEST, "POST");

		// Data conent-type is sent as JSON
		curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);
		curl_setopt($curl, CURLOPT_POST, true);

		// Curl POST the JSON data to send the request
		curl_setopt($curl, CURLOPT_POSTFIELDS, $data);

		// execute the curl POST request and send data
		$result = curl_exec($curl);
		curl_close($curl);

        return $result;
    }
 

    public static function login($email, $id)
    {
        $url= config('custom.hrm_auth');
        $data=array(
            'email'=>$email,
            'google_id'=>$id,
            );
        $params = http_build_query($data);
        //var_dump($params);
         $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        //curl_setopt($ch, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);
        //curl_setopt($ch, CURLOPT_USERPWD, $this->user.":".$this->key);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");
        curl_setopt($ch, CURLOPT_POSTFIELDS, $params);

        curl_setopt($ch, CURLOPT_HTTPHEADER, array(
        'Content-Type: application/x-www-form-urlencoded',
        'Content-Length: ' . strlen($params))
        );

        $result=curl_exec($ch);

            curl_close($ch);

        return $result;
    }


}