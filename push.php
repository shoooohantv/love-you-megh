<?php
// push.php - sends a web-push notification to stored subscription files
// Requires: composer autoload for Minishlink library (vendor/autoload.php)

require __DIR__ . '/vendor/autoload.php';
use Minishlink\WebPush\WebPush;
use Minishlink\WebPush\Subscription;

// VAPID keys (inserted from your generator)
$VAPID_PUBLIC  = 'BIhbrapnjF8F_QsrYNyqHxX2xqa7HoKO34-396IyNV0wqnQiaOKhj6B48sZ2Un9oUXs8zndd5Hj0lykVmzCegfw';
$VAPID_PRIVATE = 'D9IR1y6nJEN8WMtzcW6iLiirBYD0Q90LUsotOeAMG40';
$VAPID_SUBJECT = 'mailto:proviohwc63@gmail.com';

// Roles: 'megh' or 'sneho' (default megh)
$target = 'megh';
if (isset($_GET['target'])) $target = $_GET['target'];
if (isset($_POST['target'])) $target = $_POST['target'];
$target = ($target === 'sneho') ? 'sneho' : 'megh';

$subFile = __DIR__ . "/sub_{$target}.json";
if (!file_exists($subFile)) {
    http_response_code(404);
    echo json_encode(['error'=>"No subscription for {$target}"]);
    exit;
}

$subJson = json_decode(file_get_contents($subFile), true);
if (!$subJson) {
    http_response_code(500);
    echo json_encode(['error'=>"Invalid subscription data"]);
    exit;
}

$subscription = Subscription::create($subJson);

$webPush = new WebPush([
    'VAPID' => [
        'subject' => $VAPID_SUBJECT,
        'publicKey' => $VAPID_PUBLIC,
        'privateKey' => $VAPID_PRIVATE
    ]
]);

// Message content per Option B personalization
if ($target === 'sneho') {
    $title = "💋 Kiss from Your Wife Megh";
    $body  = "Megh just sent you a kiss 💋";
} else {
    $title = "💋 Kiss from Your Husband Sneho";
    $body  = "Sneho just sent you a kiss 💋";
}

$payload = json_encode([
    'title' => $title,
    'body'  => $body,
    'icon'  => '/kiss-icon.png',
    'badge' => '/kiss-icon.png',
    'url'   => '/'
]);

$report = $webPush->sendOneNotification($subscription, $payload);

// respond
echo json_encode(['ok'=>true, 'sentTo'=>$target]);
