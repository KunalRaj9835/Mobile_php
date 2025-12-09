<?php
function md5_sign($data, $key) {
    ksort($data);
    $string = http_build_query($data);
    $string = urldecode($string); 
    $string = trim($string) . "&key=" . $key;
    return strtoupper(md5($string));
}

// Request parameters for ₹100
$app_id = "YD3453";  // ask service provider"; // Your app ID, ask service provider
$secret_key = "GnCEsdJAGpAqK444"; // Secret key provided by the gateway, ask service provider

// Build the data array
$data = [
    "app_id" => $app_id,
    "trade_type" => "INRUPI",  // ask service provider
    "order_sn" =>  "p".time(),
    "money" => 200 *100,
    "notify_url" => "127.0.0.1/project/notify.php", // Your notify URL
    "ip" => "127.0.0.1", // if u dont have ip then use 0.0.0.0  
    "remark" => "remark001", // fill your remark
];

// Add the signature
$data["sign"] = md5_sign($data, $secret_key);

// Prepare cURL request
$url = "https://www.lg-pay.com/api/order/create";
$ch = curl_init();

curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Content-Type: application/x-www-form-urlencoded"
]);

// Execute and capture the response
$response = curl_exec($ch);

if (curl_errno($ch)) {
    echo "cURL Error: " . curl_error($ch);
} else {
    $result = json_decode($response, true);
    echo $response;
$link= $result['data']['pay_url'];

header("Location: $link");


}

// Close cURL
curl_close($ch);
?>
