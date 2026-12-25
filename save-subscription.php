<?php
// save-subscription.php (requires registration secret)
// Set this to a secret phrase only you & Megh know (replace with your own)
$REGISTRATION_SECRET = 'our-love-2025';

$content = file_get_contents('php://input');
if (!$content) { http_response_code(400); echo json_encode(['error'=>'no content']); exit; }

$data = json_decode($content, true);
if (!$data || !isset($data['role']) || !isset($data['subscription']) || !isset($data['secret'])) {
    http_response_code(400);
    echo json_encode(['error'=>'invalid']);
    exit;
}

$role = $data['role'];
$secret = $data['secret'];

if ($secret !== $REGISTRATION_SECRET) {
    http_response_code(403);
    echo json_encode(['error'=>'forbidden', 'message'=>'invalid registration secret']);
    exit;
}

if (!in_array($role, ['sneho','megh'])) { http_response_code(400); echo json_encode(['error'=>'unknown role']); exit; }

$filename = __DIR__ . '/sub_' . $role . '.json';
$ok = file_put_contents($filename, json_encode($data['subscription'], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));

if ($ok === false) {
    http_response_code(500);
    echo json_encode(['error'=>'failed to save']);
    exit;
}

echo json_encode(['ok'=>true, 'saved'=>$filename]);
