#include <Arduino.h>
#include "Config.h"

#include "TM1637TimeDisplay.h"
#include "LedStatusIndicator.h"
#include "BackendSyncClient.h"
#include "ButtonController.h"
#include "TimerApp.h"

// --- CONFIGURATION DATA ---
// Credentials are now loaded securely from secrets.h (which is gitignored)
#include "secrets.h"

// --- COMPONENTS ---
TM1637TimeDisplay* timeDisplay;
LedStatusIndicator* statusIndicator;
BackendSyncClient* networkClient;
TimerApp* app;

ButtonController* btnPlayPause;
ButtonController* btnStop;

void setup() {
    Serial.begin(115200);

    // 1. Initialize Outputs
    timeDisplay = new TM1637TimeDisplay(TM1637_CLK, TM1637_DIO);
    timeDisplay->init();

    statusIndicator = new LedStatusIndicator(LED_GREEN, LED_YELLOW, LED_BLUE);
    statusIndicator->init();

    // 2. Initialize Network (Client)
    networkClient = new BackendSyncClient(API_BASE_URL);

    // 3. Initialize Core App (Dependency Injection)
    app = new TimerApp(timeDisplay, statusIndicator, networkClient);

    // 4. Initialize Inputs
    btnPlayPause = new ButtonController(BTN_PLAY_PAUSE, []() {
        app->handlePlayPause();
    });
    btnPlayPause->init();

    btnStop = new ButtonController(BTN_STOP, []() {
        app->handleStop();
    });
    btnStop->init();

    // 5. Start Network Connection
    networkClient->connectWiFi(
        WIFI_SSID, WIFI_PASSWORD,
        []() { statusIndicator->showConnecting(true); },
        []() {
            statusIndicator->showConnecting(false);
            timeDisplay->clear();
            
            // Connect to WebSocket after WiFi
            networkClient->connectWebSocket(WS_HOST, WS_PORT, WS_APP_KEY, [](String action) {
                app->handleServerStateChange(action);
            });
        }
    );
}

void loop() {
    // Tick components
    networkClient->loop();
    btnPlayPause->update();
    btnStop->update();
    
    // Tick app
    app->tick();
}