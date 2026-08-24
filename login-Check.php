<?php 
//getUserIp();
$ip_address = getUserIP();
$user_agent = $_SERVER['HTTP_USER_AGENT'];
$login_time = date("Y-m-d H:i:s");

// if ($ip_address === '::1' || $ip_address === '127.0.0.1') {
//     $ip_address = '202.40.179.78'; // test IP
// }


$location = getLocationByIP($ip_address);
 echo $city     = $location['city'];
echo $country  = $location['country'];
function getUserIP() {
    if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
        return $_SERVER['HTTP_CLIENT_IP'];
    } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        return explode(',', $_SERVER['HTTP_X_FORWARDED_FOR'])[0];
    }
    return $_SERVER['REMOTE_ADDR'];

    
}

function getLocationByIP($ip) {
    $url = "http://ip-api.com/json/".$ip;
    $response = @file_get_contents($url);
    if ($response === false) {
        return ['city' => '', 'country' => ''];
    }

    $data = json_decode($response, true);

    return [
        'city'    => isset($data['city'])    ? $data['city'] : '',
        'country' => isset($data['country']) ? $data['country'] : ''
    ];
}



?>