<?php
$config = [
    'db_host'=>'localhost',
    'db_name'=>'ssl_monitor',
    'db_user'=>'root',
    'db_pass'=>'',
    'db_charset'=>'utf8mb4'
];

$pdo = new PDO(
    "mysql:host={$config['db_host']};dbname={$config['db_name']};charset={$config['db_charset']}",
    $config['db_user'],$config['db_pass'],
    [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]
);

$data = json_decode(file_get_contents('php://input'), true);

if(empty($data['id'])){
    echo json_encode(['error'=>'Site ID required']); exit;
}

$stmt = $pdo->prepare("DELETE FROM sites WHERE id=:id");
$stmt->execute([':id'=>$data['id']]);

echo json_encode(['success'=>true]);
