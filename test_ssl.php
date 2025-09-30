<?php
$hosts = ['example.com','bancocentral.tl','telemor.tl'];

foreach ($hosts as $host) {
    $ctx = stream_context_create(["ssl" => ["capture_peer_cert" => true]]);
    $socket = @stream_socket_client("ssl://$host:443", $errno, $errstr, 15, STREAM_CLIENT_CONNECT, $ctx);

    if (!$socket) {
        echo "$host: failed to connect ($errstr)\n";
        continue;
    }

    $params = @stream_context_get_params($socket);

    if (!isset($params['options']['ssl']['peer_certificate'])) {
        echo "$host: no certificate found\n";
        continue;
    }

    $cert = $params['options']['ssl']['peer_certificate'];
    $info = openssl_x509_parse($cert);

    if (!$info) {
        echo "$host: failed to parse certificate\n";
        continue;
    }

    echo "$host: Valid to " . date('Y-m-d H:i:s', $info['validTo_time_t']) . "\n";
}
