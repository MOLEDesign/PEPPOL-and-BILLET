<?php
function sendInvoiceToBillit($xmlPath, $apiKey)
{
    $endpoint = "https://www.billit.be/restapi/v1/ubl/invoice";

    $curlFile = curl_file_create(
        $xmlPath,
        'application/xml',
        basename($xmlPath)
    );

    $postData = ['file' => $curlFile];

    $ch = curl_init($endpoint);

    curl_setopt_array($ch, [
        CURLOPT_POST => true,
        CURLOPT_HTTPHEADER => ["X-API-KEY: {$apiKey}"],
        CURLOPT_POSTFIELDS => $postData,
        CURLOPT_RETURNTRANSFER => true
    ]);

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

    curl_close($ch);

    echo "Status: $httpCode
";
    echo "Response: $response
";
}

sendInvoiceToBillit(__DIR__ . "/invoice_ubl.xml", "YOUR_API_KEY_HERE");
