<?php
// Minimal bootstrap
define('FCPATH', __DIR__ . '/');
define('APPPATH', __DIR__ . '/application/');
define('BASEPATH', 'dummy'); // Dummy value to pass checks

// Load library
require_once APPPATH . 'libraries/Python_server.php';

// Create instance
$server = new Python_server();

echo "=====================================\n";
echo "  Python Server Manual Test\n";
echo "=====================================\n\n";

// Step 1: Check status
echo "[1] Checking current status...\n";
$status = $server->get_status();
echo "    Script: {$status['script']}\n";
echo "    Python: {$status['python_exe']}\n";
echo "    Status: {$status['status_text']}\n";
echo "    URL: {$status['url']}\n\n";

// Step 2: Check if file exists
if (!file_exists($status['script'])) {
    echo "[ERROR] ai_engine.py not found!\n";
    echo "        Expected location: {$status['script']}\n";
    exit(1);
}
echo "[2] Script file found: OK\n\n";

// Step 3: Test if server is running
echo "[3] Testing connection to server...\n";
if ($server->is_running()) {
    echo "    ✓ Server is already RUNNING\n\n";
} else {
    echo "    ✗ Server is NOT running\n\n";
    
    // Step 4: Try to start
    echo "[4] Attempting to start server...\n";
    echo "    This may take 5-10 seconds...\n";
    
    $result = $server->start();
    
    if ($result) {
        echo "    ✓ SUCCESS! Server started\n\n";
    } else {
        echo "    ✗ FAILED to start server\n\n";
        echo "[ERROR] Check the log file for details:\n";
        echo "        application/logs/python_server.log\n\n";
        exit(1);
    }
}

// Step 5: Final verification
echo "[5] Final verification...\n";
$final_status = $server->get_status();
echo "    Status: {$final_status['status_text']}\n";
echo "    Time: {$final_status['timestamp']}\n\n";

if ($final_status['running']) {
    echo "=====================================\n";
    echo "  ✓ ALL TESTS PASSED!\n";
    echo "=====================================\n";
    echo "\nYou can now use the chatbot.\n";
    echo "Server is running at: {$final_status['url']}\n\n";
} else {
    echo "=====================================\n";
    echo "  ✗ SERVER NOT RUNNING\n";
    echo "=====================================\n";
    echo "\nTroubleshooting:\n";
    echo "1. Check log: application/logs/python_server.log\n";
    echo "2. Try manual start: python ai_engine.py\n";
    echo "3. Check if port 5000 is free\n\n";
}
?>