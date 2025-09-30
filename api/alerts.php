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
    $config['db_user'],
    $config['db_pass'],
    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
);

$notify_days = 30; // threshold for alerts

// Include issuer column
$stmt = $pdo->query("
    SELECT s.id, s.host, cs.valid_to, cs.days_left, cs.issuer
    FROM sites s
    LEFT JOIN cert_status cs ON s.id = cs.site_id
    WHERE s.active=1
");

$all = [];
$alerts = [];

while($row = $stmt->fetch(PDO::FETCH_ASSOC)){
    $all[] = $row;
    if((int)$row['days_left'] <= $notify_days){
        $alerts[] = $row;
    }
}

header('Content-Type: application/json');
echo json_encode([
    'total' => count($all),
    'all' => $all,
    'alerts' => $alerts
]);
