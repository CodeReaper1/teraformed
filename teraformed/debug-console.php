<?php
// Path to the log file
$log_file = get_template_directory() . '/debug-log.json';

// Function to log messages
function debug_log($message) {
    global $log_file;
    $logs = [];

    // Read existing logs
    if (file_exists($log_file)) {
        $logs = json_decode(file_get_contents($log_file), true);
    }

    // Add new log entry
    $logs[] = [
        'time' => date('H:i:s'),
        'message' => $message
    ];

    // Limit logs to last 50 entries
    if (count($logs) > 50) {
        $logs = array_slice($logs, -50);
    }

    // Save back to file
    file_put_contents($log_file, json_encode($logs));
}

// Handle AJAX request for logs
if (isset($_GET['get_logs'])) {
    header('Content-Type: application/json');
    echo file_exists($log_file) ? file_get_contents($log_file) : '[]';
    exit;
}

// Enqueue the script and styles
function enqueue_debug_console() {
    ?>
    <style>
        #debug-console {
            position: fixed;
            bottom: 20px;
            right: 20px;
            z-index: 9999;
            font-family: Arial, sans-serif;
        }

        #debug-toggle {
            background: #333;
            color: white;
            border: none;
            padding: 8px 12px;
            cursor: pointer;
            border-radius: 4px;
        }

        #debug-window {
            display: none;
            width: 300px;
            max-height: 200px;
            overflow-y: auto;
            background: rgba(0, 0, 0, 0.8);
            color: white;
            padding: 10px;
            border-radius: 6px;
            position: absolute;
            bottom: 40px;
            right: 0;
        }

        #debug-window.open {
            display: block;
        }

        #debug-log {
            font-size: 12px;
            line-height: 1.4;
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const debugConsole = document.createElement('div');
            debugConsole.id = 'debug-console';
            debugConsole.innerHTML = `
                <button id="debug-toggle">🔧 Debug</button>
                <div id="debug-window">
                    <div id="debug-log"></div>
                </div>
            `;
            document.body.appendChild(debugConsole);

            const toggleButton = document.getElementById('debug-toggle');
            const debugWindow = document.getElementById('debug-window');

            toggleButton.addEventListener('click', () => {
                debugWindow.classList.toggle('open');
            });

            function fetchLogs() {
                fetch('?get_logs=1')
                    .then(res => res.json())
                    .then(logs => {
                        const logContainer = document.getElementById('debug-log');
                        logContainer.innerHTML = logs.map(log => `<div>[${log.time}] ${log.message}</div>`).join('');
                    });
            }

            // Update logs every 3 seconds
            setInterval(fetchLogs, 3000);
            fetchLogs();
        });
    </script>
    <?php
}
add_action('wp_footer', 'enqueue_debug_console');
