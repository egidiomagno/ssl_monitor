<?php
// ---------------------- CONFIG ----------------------
$config = [
    'db_host'    => 'localhost',
    'db_name'    => 'ssl_monitor',
    'db_user'    => 'root',
    'db_pass'    => '',
    'db_charset' => 'utf8mb4'
];

// ---------------------- DATABASE CONNECTION ----------------------
try {
    $pdo = new PDO(
        "mysql:host={$config['db_host']};dbname={$config['db_name']};charset={$config['db_charset']}",
        $config['db_user'],
        $config['db_pass'],
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
            PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES {$config['db_charset']}"
        ]
    );
    echo "✅ Database connection successful.\n";
} catch (PDOException $e) {
    echo "❌ Database connection failed: " . $e->getMessage() . "\n";
    exit;
}

// ---------------------- FUNCTION TO GET CERT ----------------------
function get_cert($host, $port = 443, $timeout = 15) {
    $remote = "ssl://$host:$port";
    $ctx = stream_context_create([
        "ssl" => [
            "capture_peer_cert" => true,
            "verify_peer"       => false,
            "verify_peer_name"  => false,
            "SNI_enabled"       => true,
            "SNI_server_name"   => $host
        ]
    ]);

    $sock = @stream_socket_client($remote, $errno, $errstr, $timeout, STREAM_CLIENT_CONNECT, $ctx);
    if (!$sock) {
        echo "⚠ Cannot connect $host ($errstr)\n";
        return null;
    }

    $params = @stream_context_get_params($sock);
    if (!isset($params['options']['ssl']['peer_certificate'])) return null;

    $cert = $params['options']['ssl']['peer_certificate'];
    $info = openssl_x509_parse($cert);
    return $info ?: null;
}

// ---------------------- MAIN CHECK ----------------------
date_default_timezone_set('Asia/Tokyo'); // GMT+9
$now = new DateTime('now');
$nowStr = $now->format('Y-m-d H:i:s');

echo "SSL check started at {$nowStr} GMT+9...\n";

// Fetch all active sites
try {
    $stmtSites = $pdo->query("SELECT * FROM sites WHERE active=1");
    $sites = $stmtSites->fetchAll();
} catch (PDOException $e) {
    echo "❌ Failed to fetch sites: " . $e->getMessage() . "\n";
    exit;
}

foreach ($sites as $site) {
    $siteId = $site['id'];
    $host   = $site['host'];
    $port   = isset($site['port']) ? $site['port'] : 443;

    echo "Checking {$host}:{$port} at {$nowStr} GMT+9...\n";

    $cert = get_cert($host, $port);

    $validToStr = null;
    $daysLeft   = null;
    $issuer     = null;

    if ($cert) {
        $validTo = new DateTime('@' . $cert['validTo_time_t']);
        $validTo->setTimezone(new DateTimeZone('Asia/Tokyo'));
        $validToStr = $validTo->format('Y-m-d H:i:s');
        $daysLeft = max(0, ceil(($validTo->getTimestamp() - $now->getTimestamp()) / 86400));

        // Extract issuer
        if (isset($cert['issuer']['O'])) {
            $issuer = $cert['issuer']['O']; // Organization
        } elseif (isset($cert['issuer']['CN'])) {
            $issuer = $cert['issuer']['CN']; // Fallback to common name
        }
    } else {
        echo "  ❌ Failed to fetch certificate.\n";
    }

    // Insert or update cert_status table
    $stmt = $pdo->prepare("
        INSERT INTO cert_status (site_id, valid_to, days_left, issuer, last_checked)
        VALUES (:id, :vt, :days, :issuer, :lc)
        ON DUPLICATE KEY UPDATE
            valid_to = VALUES(valid_to),
            days_left = VALUES(days_left),
            issuer = VALUES(issuer),
            last_checked = VALUES(last_checked)
    ");

    $stmt->execute([
        ':id'     => $siteId,
        ':vt'     => $validToStr,
        ':days'   => $daysLeft,
        ':issuer' => $issuer,
        ':lc'     => $nowStr
    ]);

    if ($cert) {
        echo "  ✅ Valid to: {$validToStr} GMT+9, Days left: {$daysLeft}, Issuer: {$issuer}\n";
    }
}

echo "SSL check completed at " . (new DateTime())->format('Y-m-d H:i:s') . " GMT+9.\n";
?>
