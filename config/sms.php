<?php

function send_sms($number, $message)
{
    $api_key = "YOUR_SEMAPHORE_API_KEY";

    $ch = curl_init();

    curl_setopt($ch, CURLOPT_URL, "https://api.semaphore.co/api/v4/messages");
    curl_setopt($ch, CURLOPT_POST, 1);

    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query([
        'apikey' => $api_key,
        'number' => $number,
        'message' => $message,
        'sendername' => 'PTA'
    ]));

    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

    $response = curl_exec($ch);
    curl_close($ch);

    return $response;
}
