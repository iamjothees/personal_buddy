#include "BackendSyncClient.h"
#include <HTTPClient.h>
#include <ArduinoJson.h>

BackendSyncClient::BackendSyncClient(String url) : baseUrl(url) {}

void BackendSyncClient::connectWiFi(const char* ssid, const char* password, std::function<void()> onConnecting, std::function<void()> onConnected) {
    Serial.print("Connecting to WiFi");
    WiFi.begin(ssid, password);
    
    while (WiFi.status() != WL_CONNECTED) {
        if (onConnecting) onConnecting();
        delay(250);
        Serial.print(".");
    }
    
    Serial.println("\nConnected to WiFi!");
    Serial.print("IP Address: ");
    Serial.println(WiFi.localIP());
    
    if (onConnected) onConnected();
}

void BackendSyncClient::connectWebSocket(const char* host, uint16_t port, const char* appKey, std::function<void(String)> onStateChange) {
    this->onStateChangeCallback = onStateChange;
    
    String wsUrl = String("/app/") + appKey + "?protocol=7&client=js&version=8.4.0-rc2&flash=false";
    webSocket.begin(host, port, wsUrl);
    
    webSocket.onEvent([this](WStype_t type, uint8_t * payload, size_t length) {
        this->webSocketEvent(type, payload, length);
    });
    
    webSocket.setReconnectInterval(5000);
}

void BackendSyncClient::loop() {
    webSocket.loop();
}

void BackendSyncClient::webSocketEvent(WStype_t type, uint8_t * payload, size_t length) {
    switch(type) {
        case WStype_DISCONNECTED:
            break;
        case WStype_CONNECTED:
            // Subscribe to channel
            webSocket.sendTXT("{\"event\":\"pusher:subscribe\",\"data\":{\"auth\":\"\",\"channel\":\"timer-channel\"}}");
            break;
        case WStype_TEXT:
            {
                String msg = (char*)payload;
                JsonDocument doc;
                DeserializationError error = deserializeJson(doc, msg);
                if (!error) {
                    const char* eventName = doc["event"];
                    if (eventName && String(eventName) == ".TimerStateChanged") {
                        String innerData = doc["data"].as<String>();
                        JsonDocument innerDoc;
                        if (!deserializeJson(innerDoc, innerData)) {
                            const char* action = innerDoc["action"];
                            if (action && onStateChangeCallback) {
                                onStateChangeCallback(String(action));
                            }
                        }
                    }
                }
            }
            break;
        case WStype_PING:
        case WStype_PONG:
            break;
    }
}

void BackendSyncClient::sendCommand(const String& command) {
    if (WiFi.status() == WL_CONNECTED) {
        HTTPClient http;
        String url = baseUrl + command; // command should be e.g. "/start"
        http.begin(url);
        http.addHeader("Content-Type", "application/json");
        int response = http.POST("{}");
        http.end();
    }
}
