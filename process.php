<?php
session_start();

// Validation
$code = trim($_POST['code'] ?? '');
$language = $_POST['language'] ?? '';

if (empty($code) || empty($language)) {
    $_SESSION['error'] = 'Please provide code and select a programming language.';
    header('Location: index.php');
    exit();
}

// Load API key from .env
$env = parse_ini_file('.env');
$apikey = $env['GEMINI_API_KEY'] ?? 'AIzaSyBYaIgmtotsEx--cG6CdxLPDGCJWkjfdgo'; // fallback

$message = "You are an expert software engineer. Analyze the following code and provide: WHAT_IT_DOES, BUGS_FOUND, IMPROVEMENTS_AND_BEST_PRACTICES.\n\nCode:\n" . $code . "\n\nLanguage: " . $language;
$model = 'gemini-pro';

$url = "https://generativelanguage.googleapis.com/v1/models/gemini-2.5-flash:generateContent";

$data = [
    "contents" => [
        [
            "parts" => [
                [
                    "text" => $message
                ]
            ]
        ]
    ]
];

$ch = curl_init($url);

curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_HTTPHEADER => [
        "Content-Type: application/json",
        "x-goog-api-key: $apikey"
    ],
    CURLOPT_POSTFIELDS => json_encode($data),
]);

$response = curl_exec($ch);

$ai_response = "Error: Unable to get response.";

if (!curl_errno($ch)) {
    $response_data = json_decode($response, true);
    if (isset($response_data['candidates'][0]['content']['parts'][0]['text'])) {
        $ai_response = $response_data['candidates'][0]['content']['parts'][0]['text'];
    } elseif (isset($response_data['error'])) {
        $ai_response = "Error: " . $response_data['error']['message'];
    }
} else {
    $ai_response = "Error: " . curl_error($ch);
}

curl_close($ch);

// Store in session
$_SESSION['code'] = htmlspecialchars($code);
$_SESSION['language'] = htmlspecialchars($language);
$_SESSION['ai_response'] = $ai_response;

// Redirect to result.php
header("Location: result.php");
exit();
?>