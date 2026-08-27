<?php

function formatNomor($nomor)
{
    $nomor = preg_replace('/[^0-9]/', '', $nomor);

    if (substr($nomor, 0, 1) == '0') {
        $nomor = '62' . substr($nomor, 1);
    }

    return $nomor;
}


function kirimWhatsApp($nomor, $pesan)
{
    require __DIR__ . '/../config/fonnte.php';

    // Format nomor menjadi 628xxxxxxxxxx
    $target = formatNomor($nomor);

    $url = "https://api.fonnte.com/send";

    $data = [
        'target' => $target,
        'message' => $pesan
    ];

    $headers = [
        'Authorization: ' . $fonnte_token
    ];

    $ch = curl_init();

    curl_setopt($ch, CURLOPT_URL, $url);

    curl_setopt($ch, CURLOPT_POST, true);

    curl_setopt($ch, CURLOPT_POSTFIELDS, $data);

    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

    curl_setopt($ch, CURLOPT_TIMEOUT, 30);

    $response = curl_exec($ch);


    // Jika CURL error
    if ($response === false) {

        $error = curl_error($ch);

        curl_close($ch);

        return [
            'success' => false,
            'response' => $error
        ];
    }


    $httpCode = curl_getinfo(
        $ch,
        CURLINFO_HTTP_CODE
    );

    curl_close($ch);


    // Decode response Fonnte
    $result = json_decode(
        $response,
        true
    );


    // Jika response bukan JSON
    if (!is_array($result)) {

        return [
            'success' => false,
            'response' => $response
        ];
    }


    /*
    =====================================
    CEK STATUS ASLI DARI FONNTE
    =====================================
    */

    if (
        isset($result['status']) &&
        $result['status'] === true
    ) {

        return [
            'success' => true,
            'response' => $result
        ];

    }


    // Jika Fonnte gagal mengirim
    return [
        'success' => false,
        'response' => $result
    ];
}