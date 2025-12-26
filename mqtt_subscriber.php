<?php
require __DIR__ . '/vendor/autoload.php';
require __DIR__ . '/database.php';

use PhpMqtt\Client\MqttClient;
use PhpMqtt\Client\ConnectionSettings;

// MQTT CONFIG
$server   = '2549762375474fe5b8ea05150b09035e.s1.eu.hivemq.cloud';
$port     = 8883;
$clientId = 'ServerSubscriber';
$username = 'Zehaaja12';
$password = 'Zehaxixicute1';
$topic    = 'rfid/qu';

// TLS SETTINGS
$connectionSettings = (new ConnectionSettings)
    ->setUsername($username)
    ->setPassword($password)
    ->setUseTls(true)
    ->setTlsSelfSignedAllowed(true);

$mqtt = new MqttClient($server, $port, $clientId);

echo "📡 Connecting to MQTT broker...\n";
$mqtt->connect($connectionSettings);
echo "📡 Subscribed to topic: $topic\n";

// === MAIN SUBSCRIBER ===
$mqtt->subscribe($topic, function ($topic, $message) {

    echo "\n===== MQTT MESSAGE RECEIVED =====\n";
    echo "📥 RAW UID: [$message]\n";

    // Bersihkan UID
    $clean_uid = trim($message);
    echo "🔧 CLEAN UID: [$clean_uid]\n";

    // Load database connection lagi (untuk callback)
    require __DIR__ . '/database.php';

    if ($conn->connect_error) {
        echo "❌ Database ERROR: " . $conn->connect_error . "\n";
        return;
    }

    // === INSERT hanya 1 kali di sini ===
    $stmt = $conn->prepare("INSERT INTO scanned_uid (uid, created_at) VALUES (?, NOW())");

    if (!$stmt) {
        echo "❌ PREPARE FAILED: " . $conn->error . "\n";
        return;
    }

    $stmt->bind_param("s", $clean_uid);

    if ($stmt->execute()) {
        echo "✅ UID INSERTED TO DATABASE.\n";
    } else {
        echo "❌ INSERT ERROR: " . $stmt->error . "\n";
    }

    echo "===== END MQTT MESSAGE =====\n";

}, 0);

// Listener
$mqtt->loop(true);
