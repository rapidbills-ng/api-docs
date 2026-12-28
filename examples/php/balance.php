<?php
$key = getenv('RAPIDBILLS_API_KEY');
if (!$key) {
    throw new RuntimeException('Set RAPIDBILLS_API_KEY');
}

$client = curl_init('https://www.rapidbills.ng/api/reseller/v1/user-balance/');
curl_setopt_array($client, [
    CURLOPT_HTTPHEADER => ["Authorization: Bearer $key"],
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_TIMEOUT => 15,
    CURLOPT_FAILONERROR => true,
]);
$response = curl_exec($client);
if ($response === false) {
    throw new RuntimeException(curl_error($client));
}
$body = json_decode($response, true, 512, JSON_THROW_ON_ERROR);
if (($body['status'] ?? null) !== 'true') {
    throw new RuntimeException('Balance request failed');
}
echo $body['data']['main_balance'], PHP_EOL;
