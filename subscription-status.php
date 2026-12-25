<?php
$result = ['megh' => false, 'sneho' => false];
if (file_exists(__DIR__ . '/sub_megh.json')) $result['megh'] = true;
if (file_exists(__DIR__ . '/sub_sneho.json')) $result['sneho'] = true;
header('Content-Type: application/json');
echo json_encode($result);
