
<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../config/ai_config.php';

function sendJson(int $status, array $data): void
{
    http_response_code($status);

    echo json_encode(
        $data,
        JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
    );

    exit;
}

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    sendJson(405, [
        'error' => 'Ubu buryo bwo kohereza ubutumwa ntabwo bwemewe.'
    ]);
}

$rawInput = file_get_contents('php://input');
$data = json_decode($rawInput ?: '', true);

if (!is_array($data)) {
    sendJson(400, ['error' => 'Ubutumwa bwoherejwe ntabwo bwumvikana.']);
}

$message = trim((string)($data['message'] ?? ''));

if ($message === '') {
    sendJson(400, ['error' => 'Andika ubutumwa mbere yo kohereza.']);
}

if (mb_strlen($message, 'UTF-8') > 2000) {
    sendJson(400, ['error' => 'Ubutumwa ni burebure cyane.']);
}

$apiKey = getOpenAIKey();

if ($apiKey === '') {
    sendJson(503, [
        'error' => 'API key ntabwo irashyirwaho kuri server.'
    ]);
}

if (!function_exists('curl_init')) {
    sendJson(500, [
        'error' => 'PHP cURL ntabwo ikora. Reba XAMPP php.ini.'
    ]);
}

$instructions = "
You are MIS Assistant, an intelligent assistant inside MIS SYSTEM PRO.

Your default language is Kinyarwanda.
Respond naturally, politely and clearly in Kinyarwanda.
You may use English when the user asks in English.

Help with school management, attendance, students, teachers,
courses, announcements and general questions about using the system.

You do not have direct access to the MIS database in this version.
Never invent student records, attendance totals, announcements,
teacher names or other school information.

If asked for information that requires database access,
explain that the data connection is not yet available.

Keep responses useful and reasonably concise.
";

$payload = [
    'model' => OPENAI_MODEL,
    'instructions' => $instructions,
    'input' => $message,
    'max_output_tokens' => 500
];

$jsonPayload = json_encode(
    $payload,
    JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
);

if ($jsonPayload === false) {
    sendJson(500, ['error' => 'Ubutumwa ntibwashoboye gutegurwa.']);
}

$ch = curl_init('https://api.openai.com/v1/responses');

curl_setopt_array($ch, [
    CURLOPT_POST => true,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_CONNECTTIMEOUT => 15,
    CURLOPT_TIMEOUT => 60,
    CURLOPT_HTTPHEADER => [
        'Content-Type: application/json',
        'Authorization: Bearer ' . $apiKey
    ],
    CURLOPT_POSTFIELDS => $jsonPayload
]);

$result = curl_exec($ch);
$curlError = curl_error($ch);
$httpCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);

curl_close($ch);

if ($result === false) {
    error_log('MIS Assistant connection error: ' . $curlError);

    sendJson(502, [
        'error' => 'Ntibyashobotse guhuza MIS Assistant na serivisi. Gerageza nanone.'
    ]);
}

$responseData = json_decode($result, true);

if (!is_array($responseData)) {
    sendJson(502, [
        'error' => 'Serivisi yagaruye igisubizo kitumvikana.'
    ]);
}

if ($httpCode < 200 || $httpCode >= 300) {
    error_log(
        'MIS Assistant API error. HTTP status: ' . $httpCode
    );

    if ($httpCode === 401) {
        $errorMessage = 'API key ntiyemewe. Reba API configuration yawe.';
    } elseif ($httpCode === 429) {
        $errorMessage = 'API usage limit cyangwa billing ikibazo. Reba API account yawe.';
    } else {
        $errorMessage = 'Habaye ikibazo mu gusubiza ubutumwa. Gerageza nanone.';
    }

    sendJson(502, ['error' => $errorMessage]);
}

$replyParts = [];

foreach (($responseData['output'] ?? []) as $outputItem) {
    if (($outputItem['type'] ?? '') !== 'message') {
        continue;
    }

    foreach (($outputItem['content'] ?? []) as $contentItem) {
        if (($contentItem['type'] ?? '') === 'output_text') {
            $replyParts[] = $contentItem['text'] ?? '';
        }
    }
}

$reply = trim(implode("\n", $replyParts));

if ($reply === '') {
    sendJson(502, [
        'error' => 'Ntabwo habonetse igisubizo. Gerageza ubundi.'
    ]);
}

sendJson(200, [
    'success' => true,
    'reply' => $reply
]);
