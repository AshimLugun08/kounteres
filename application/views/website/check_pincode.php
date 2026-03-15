<?php
header('Content-Type: application/json');

// List of serviceable pincodes
$availablePincodes = ["110001", "560001", "400001", "700001", "800001"];

if (isset($_GET['pincode'])) {
    $pincode = trim($_GET['pincode']);

    if ($pincode === "") {
        echo json_encode([
            "status" => "warning",
            "message" => "⚠️ Please enter a pincode."
        ]);
        exit;
    }

    if (in_array($pincode, $availablePincodes)) {
        echo json_encode([
            "status" => "success",
            "message" => "✅ Delivery available to pincode $pincode"
        ]);
    } else {
        echo json_encode([
            "status" => "error",
            "message" => "❌ Sorry, delivery not available at $pincode"
        ]);
    }
} else {
    echo json_encode([
        "status" => "warning",
        "message" => "⚠️ No pincode received."
    ]);
}
