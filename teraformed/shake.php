<?php
/**
 * Template Name: Shake Detector
 * Description: A page template that displays a shake detector for mobile devices
 */

get_header(); // Include WordPress header
?>

<div id="swupMain">
    <div class="container">
        <h1>Mobile Shake Detector</h1>
        
        <div class="instructions">
            <p>Shake your device to trigger the popup!</p>
            <p>This demo uses the device's accelerometer to detect shaking motions.</p>
        </div>
        
        <div class="device-info" id="deviceInfo">
            Checking device capabilities...
        </div>
        
        <div class="status" id="shakeStatus">
            No shake detected yet
        </div>
        
        <div class="debug-output" id="debugOutput" style="
            background: #f0f0f0;
            padding: 10px;
            margin: 10px 0;
            max-height: 200px;
            overflow-y: auto;
            font-family: monospace;
            font-size: 12px;
        "></div>
        
        <div class="sensitivity-control">
            <label for="sensitivity">Shake Sensitivity (lower = more sensitive):</label>
            <input type="range" id="sensitivity" min="5" max="30" value="15">
            <span id="sensitivityValue">15</span>
        </div>
        
        <button class="test-btn" id="testButton">Test Popup</button>
    </div>
</div>

<div class="overlay" id="overlay"></div>

<div class="popup" id="shakePopup">
    <div class="popup-content">
        <div class="popup-title">Shake Detected!</div>
        <div class="popup-message">You've successfully triggered the shake event.</div>
        <button class="close-btn" id="closePopup">Close</button>
    </div>
</div>

<style>
/* Shake Detector Styles */
.container {
    max-width: 600px;
    margin: 0 auto;
    padding: 20px;
    text-align: center;
}

h1 {
    color: #2c3e50;
}

.status {
    font-size: 18px;
    margin: 15px 0;
}

.instructions {
    background-color: #e3f2fd;
    padding: 15px;
    border-radius: 8px;
    margin-bottom: 20px;
}

.device-info {
    background-color: #f1f1f1;
    padding: 10px;
    border-radius: 8px;
    margin-bottom: 20px;
    font-size: 14px;
}

.popup {
    position: fixed;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    background-color: #fff;
    border-radius: 10px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
    padding: 20px;
    max-width: 80%;
    z-index: 100;
    display: none;
}

.popup-content {
    text-align: center;
}

.popup-title {
    font-size: 24px;
    color: #e74c3c;
    margin-bottom: 15px;
}

.popup-message {
    font-size: 18px;
    margin-bottom: 20px;
}

.close-btn {
    background-color: #3498db;
    color: white;
    border: none;
    padding: 10px 20px;
    border-radius: 5px;
    cursor: pointer;
    font-size: 16px;
}

.overlay {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background-color: rgba(0, 0, 0, 0.5);
    display: none;
    z-index: 99;
}

.sensitivity-control {
    margin: 15px 0;
}

.test-btn {
    background-color: #2ecc71;
    color: white;
    border: none;
    padding: 10px 20px;
    border-radius: 5px;
    cursor: pointer;
    font-size: 16px;
    margin-top: 10px;
}
</style>

<script>
// Shake detector code - will be executed when DOM is ready
jQuery(document).ready(function($) {
    // Debug logging function
    function debugLog(message) {
        const debugOutput = document.getElementById('debugOutput');
        if (debugOutput) {
            const timestamp = new Date().toLocaleTimeString();
            debugOutput.innerHTML += `[${timestamp}] ${message}<br>`;
            debugOutput.scrollTop = debugOutput.scrollHeight;
        }
        console.log(message);
    }

    // Initialize shake detector immediately
    initShakeDetector();
    
    // Re-initialize when Swup content is replaced
    if (typeof swup !== 'undefined') {
        swup.on('contentReplaced', function() {
            // Small delay to ensure DOM is fully updated
            setTimeout(function() {
                initShakeDetector();
            }, 100);
        });
    }
    
    // Main initialization function
    function initShakeDetector() {
        debugLog("Initializing shake detector...");
        
        // DOM elements
        const shakeStatus = document.getElementById("shakeStatus");
        const deviceInfo = document.getElementById("deviceInfo");
        const shakePopup = document.getElementById("shakePopup");
        const overlay = document.getElementById("overlay");
        const closeBtn = document.getElementById("closePopup");
        const testButton = document.getElementById("testButton");
        const sensitivitySlider = document.getElementById("sensitivity");
        const sensitivityValue = document.getElementById("sensitivityValue");
        
        // If elements don't exist, we're not on the shake detector page
        if (!shakeStatus || !deviceInfo) {
            debugLog("Shake detector elements not found, skipping initialization");
            return;
        }
        
        debugLog("Shake detector elements found, continuing setup...");
        
        // Configuration
        let sensitivity = 15;
        let cooldown = false;
        const cooldownTime = 1000; // 1 second cooldown after shake
        
        // Check device capabilities
        const isMobile = /iPhone|iPad|iPod|Android/i.test(navigator.userAgent);
        const hasMotionEvents = "DeviceMotionEvent" in window;
        const hasVibration = "vibrate" in navigator;
        
        deviceInfo.innerHTML = `
            <strong>Device Info:</strong><br>
            Device: ${isMobile ? "Mobile" : "Desktop"}<br>
            Motion Sensors: ${hasMotionEvents ? "Available" : "Not Available"}<br>
            Vibration API: ${hasVibration ? "Supported" : "Not Supported"}
        `;
        
        debugLog(`Device detection - Mobile: ${isMobile}, Motion: ${hasMotionEvents}, Vibration: ${hasVibration}`);
        
        // Update sensitivity value display
        if (sensitivitySlider && sensitivityValue) {
            sensitivitySlider.value = sensitivity;
            sensitivityValue.textContent = sensitivity;
            
            sensitivitySlider.addEventListener("input", function() {
                sensitivity = parseInt(this.value);
                sensitivityValue.textContent = sensitivity;
                debugLog(`Sensitivity updated to: ${sensitivity}`);
            });
        }
        
        // Show popup function
        function showPopup() {
            debugLog("Showing popup...");
            if (cooldown || !shakePopup || !overlay) return;
            
            // Set cooldown
            cooldown = true;
            setTimeout(() => {
                cooldown = false;
            }, cooldownTime);
            
            // Vibrate if supported
            if (hasVibration) {
                navigator.vibrate(200);
                debugLog("Device vibration triggered");
            }
            
            // Show popup and overlay
            overlay.style.display = "block";
            shakePopup.style.display = "block";
            
            // Update status
            if (shakeStatus) {
                shakeStatus.textContent = "Shake detected!";
                shakeStatus.style.color = "#e74c3c";
                
                // Reset status after 2 seconds
                setTimeout(() => {
                    if (shakeStatus) {
                        shakeStatus.textContent = "Waiting for shake...";
                        shakeStatus.style.color = "";
                    }
                }, 2000);
            }
        }
        
        // Close popup function
        function closePopup() {
            if (overlay) overlay.style.display = "none";
            if (shakePopup) shakePopup.style.display = "none";
            debugLog("Popup closed");
        }
        
        // Clean up previous event listeners
        function cleanupEventListeners() {
            window.removeEventListener("devicemotion", handleMotionEvent);
            if (closeBtn) closeBtn.removeEventListener("click", closePopup);
            if (testButton) testButton.removeEventListener("click", showPopup);
            debugLog("Event listeners cleaned up");
        }
        
        // Setup event listeners
        if (closeBtn) closeBtn.addEventListener("click", closePopup);
        if (testButton) testButton.addEventListener("click", showPopup);
        
        // Device motion detection
        let lastShake = 0;
        const shakeThreshold = 10; // Lower number = more sensitive

        function handleMotionEvent(event) {
            debugLog("Motion event received");
            
            const now = new Date().getTime();
            
            // Get acceleration values
            const acceleration = event.accelerationIncludingGravity;
            
            if (!acceleration) {
                debugLog("No acceleration data available");
                return;
            }

            debugLog(`Acceleration - X: ${acceleration.x?.toFixed(2)}, Y: ${acceleration.y?.toFixed(2)}, Z: ${acceleration.z?.toFixed(2)}`);
            
            if ((now - lastShake) < 1000) {
                return; // Prevent too frequent updates
            }

            const force = Math.abs(acceleration.x || 0) + Math.abs(acceleration.y || 0) + Math.abs(acceleration.z || 0);
            
            debugLog(`Shake force: ${force.toFixed(2)}`);

            if (force > shakeThreshold) {
                lastShake = now;
                debugLog("Shake detected!");
                showPopup();
            }
        }

        // Initialize motion detection
        function initMotionDetection() {
            debugLog("Initializing motion detection...");
            
            if (typeof DeviceMotionEvent !== 'undefined') {
                debugLog("DeviceMotionEvent is supported");
                
                // For iOS 13+ devices
                if (typeof DeviceMotionEvent.requestPermission === 'function') {
                    debugLog("iOS 13+ detected, requesting permission...");
                    
                    // Add a button specifically for iOS permission
                    const permissionBtn = document.createElement('button');
                    permissionBtn.innerHTML = 'Enable Motion Detection';
                    permissionBtn.className = 'test-btn';
                    permissionBtn.style.marginTop = '20px';
                    document.querySelector('.container').appendChild(permissionBtn);
                    
                    permissionBtn.addEventListener('click', function() {
                        DeviceMotionEvent.requestPermission()
                            .then(permissionState => {
                                debugLog(`Motion permission: ${permissionState}`);
                                if (permissionState === 'granted') {
                                    window.addEventListener('devicemotion', handleMotionEvent);
                                    debugLog("Motion detection enabled");
                                    if (shakeStatus) shakeStatus.textContent = "Motion detection active - shake your device!";
                                    permissionBtn.style.display = 'none';
                                } else {
                                    debugLog("Motion permission denied");
                                    if (shakeStatus) shakeStatus.textContent = "Motion permission denied";
                                }
                            })
                            .catch(error => {
                                debugLog(`Error requesting motion permission: ${error}`);
                                if (shakeStatus) shakeStatus.textContent = "Error requesting motion permission";
                            });
                    });
                } else {
                    // For non-iOS devices
                    debugLog("Non-iOS device detected, adding motion listener directly");
                    try {
                        window.addEventListener('devicemotion', handleMotionEvent, true);
                        if (shakeStatus) shakeStatus.textContent = "Motion detection active - shake your device!";
                        debugLog("Motion listener added successfully");
                    } catch (e) {
                        debugLog(`Error adding motion listener: ${e.message}`);
                        if (shakeStatus) shakeStatus.textContent = "Error initializing motion detection";
                    }
                }
            } else {
                debugLog("DeviceMotionEvent is not supported on this device");
                if (shakeStatus) shakeStatus.textContent = "Motion detection not supported on this device";
            }
        }
        
        // Clean up previous listeners
        cleanupEventListeners();
        
        // Initialize motion detection
        initMotionDetection();
    }
});
</script>

<?php get_footer(); // Include WordPress footer ?>