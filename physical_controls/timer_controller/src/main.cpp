#include <Arduino.h>
#include "Config.h"
#include "TimerApp.h"

// --- CONFIGURATION DATA ---
const char* WIFI_SSID = "YOUR_WIFI_SSID";
const char* WIFI_PASSWORD = "YOUR_WIFI_PASSWORD";
const String API_BASE_URL = "http://192.168.1.100/api/webhook/timer";

// --- REVERB WEBSOCKET CONFIGURATION ---
const char* WS_HOST = "192.168.1.100";
const uint16_t WS_PORT = 8080;
const char* WS_APP_KEY = "your_reverb_app_key";

TimerApp app;

void setup() {
    Serial.begin(115200);
    app.setup();
}

void loop() {
    app.loop();
}