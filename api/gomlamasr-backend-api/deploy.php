<?php
// Custom getallheaders() for environments like PHP-FPM + Apache
if (!function_exists('getallheaders')) {
    function getallheaders()
    {
        $headers = [];
        foreach ($_SERVER as $name => $value) {
            if (substr($name, 0, 5) === 'HTTP_') {
                $key = str_replace(' ', '-', ucwords(strtolower(str_replace('_', ' ', substr($name, 5)))));
                $headers[$key] = $value;
            }
        }
        return $headers;
    }
}

$webroot      = '/home/gomlamasr/domains/uat-api.gomlamasr.com';
$logFile      = $webroot . '/deploy.log';
$deployScript = $webroot . '/deploy.sh';
$secret       = 'mydeploysecret'; // MUST match webhook secret in GitHub settings

function log_message($msg) {
    global $logFile;
    $dir = dirname($logFile);
    if (!is_dir($dir) || !is_writable($dir)) {
        error_log("Deploy.php cannot write to log directory: $dir");
        return;
    }
    file_put_contents($logFile, $msg . "\n", FILE_APPEND);
}

$isCli = (php_sapi_name() === 'cli');

// --- CLI execution ---
if ($isCli) {
    log_message("Deploy triggered via CLI at " . date('c'));
    $cmd = "/bin/bash $deployScript >> $logFile 2>&1 &";
    exec($cmd);
    echo "Deployment triggered via CLI.\n";
    exit;
}

// --- HTTP GET request for testing ---
if (isset($_SERVER['REQUEST_METHOD']) && $_SERVER['REQUEST_METHOD'] === 'GET') {
    log_message("GET request test OK at " . date('Y-m-d H:i:s'));
    echo "GET request test OK";
    exit;
}

// --- HTTP POST: GitHub webhook ---
$headers = getallheaders();
$payload = file_get_contents('php://input');

log_message("Webhook triggered at " . date('c'));

// Validate signature
if (!isset($headers['X-Hub-Signature-256'])) {
    log_message("Missing signature");
    http_response_code(403);
    exit("Missing signature");
}

$expectedSignature = 'sha256=' . hash_hmac('sha256', $payload, $secret);

if (!hash_equals($expectedSignature, $headers['X-Hub-Signature-256'])) {
    log_message("Invalid signature");
    http_response_code(403);
    exit("Invalid signature");
}

// Parse JSON payload
$data = json_decode($payload, true);
if (!$data || !isset($data['ref'])) {
    log_message("Invalid payload");
    http_response_code(400);
    exit("Invalid payload");
}

if ($data['ref'] === 'refs/heads/uat') {
    $cmd = "/bin/bash $deployScript >> $logFile 2>&1 &";
    log_message("Running: $cmd");
    exec($cmd, $output, $return_var);
    log_message("Return code: $return_var\nOutput: " . implode("\n", $output));
}

echo "OK";
