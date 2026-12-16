
<?php

header("Content-Type: application/json");

require_once "config.php";

// Only accept POST requests
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    echo json_encode([
        "success" => false,
        "message" => "Method not allowed."
    ]);
    exit;
}

// Get form data
$name = trim($_POST["name"] ?? "");
$email = trim($_POST["email"] ?? "");
$message = trim($_POST["message"] ?? "");

// Validate form data
if ($name === "" || $email === "" || $message === "") {
    http_response_code(400);
    echo json_encode([
        "success" => false,
        "message" => "Please fill in all fields."
    ]);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    echo json_encode([
        "success" => false,
        "message" => "Please enter a valid email address."
    ]);
    exit;
}

// Prepare data for Supabase
$data = [
    "name" => $name,
    "email" => $email,
    "message" => $message
];

// Supabase REST API URL
$url = SUPABASE_URL . "/rest/v1/contact_messages";

// Send data using cURL
$curl = curl_init($url);

curl_setopt_array($curl, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_POSTFIELDS => json_encode($data),
    CURLOPT_HTTPHEADER => [
        "Content-Type: application/json",
        "apikey: " . SUPABASE_SERVICE_KEY,
        "Authorization: Bearer " . SUPABASE_SERVICE_KEY,
        "Prefer: return=minimal"
    ]
]);

$response = curl_exec($curl);
$status = curl_getinfo($curl, CURLINFO_HTTP_CODE);
$error = curl_error($curl);

curl_close($curl);

// Check result
if ($error) {
    http_response_code(500);
    echo json_encode([
        "success" => false,
        "message" => "Connection error. Please try again."
    ]);
    exit;
}

if ($status >= 200 && $status < 300) {
    echo json_encode([
        "success" => true,
        "message" => "Your message was sent successfully!"
    ]);
} else {
    http_response_code(500);
    echo json_encode([
        "success" => false,
        "message" => "Unable to save your message. Please try again."
    ]);
}

?>
