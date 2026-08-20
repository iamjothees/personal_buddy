#include "NetworkManager.h"
#include "Config.h"
#include <WiFi.h>
#include <HTTPClient.h>
#include <ArduinoJson.h>

NetworkManager::NetworkManager() {}

void NetworkManager::connect(std::function<void()> onConnecting, std::function<void()> onConnected) {
    Serial.print("Connecting to WiFi");
    WiFi.begin(WIFI_SSID, WIFI_PASSWORD);
    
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

void NetworkManager::beginWebSocket(std::function<void(String)> onStateChange) {
    this->onStateChangeCallback = onStateChange;
    
    String wsUrl = String("/app/") + WS_APP_KEY + "?protocol=7&client=js&version=8.4.0-rc2&flash=false";
    webSocket.begin(WS_HOST, WS_PORT, wsUrl);
    
    webSocket.onEvent([this](WStype_t type, uint8_t * payload, size_t length) {
        this->webSocketEvent(type, payload, length);
    });
    
    webSocket.setReconnectInterval(5000);
}

void NetworkManager::loop() {
    webSocket.loop();
}

void NetworkManager::webSocketEvent(WStype_t type, uint8_t * payload, size_t length) {
    switch(type) {
        case WStype_DISCONNECTED:
            Serial.println("[WS] Disconnected!");
            break;
        case WStype_CONNECTED:
            Serial.println("[WS] Connected to url!");
            // Subscribe to channel
            webSocket.sendTXT("{\"event\":\"pusher:subscribe\",\"data\":{\"auth\":\"\",\"channel\":\"timer-channel\"}}");
            break;
        case WStype_TEXT:
            {
                String msg = (char*)payload;
                // Serial.printf("[WS] Message: %s\n", msg.c_str());
                
                JsonDocument doc;
                DeserializationError error = deserializeJson(doc, msg);
                if (!error) {
                    const char* eventName = doc["event"];
                    if (eventName && String(eventName) == ".TimerStateChanged") {
                        // The 'data' payload in Pusher is often a stringified JSON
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

void NetworkManager::sendWebhook(const String& endpoint) {
    if (WiFi.status() == WL_CONNECTED) {
        HTTPClient http;
        String url = API_BASE_URL + endpoint;
        http.begin(url);
        http.addHeader("Content-Type", "application/json");
        
        int httpResponseCode = http.POST("{}");
        
        if (httpResponseCode > 0) {
            Serial.printf("Webhook %s sent! Response code: %d\n", endpoint.c_str(), httpResponseCode);
        } else {
            Serial.printf("Error sending webhook %s: %s\n", endpoint.c_str(), http.errorToString(httpResponseCode).c_str());
        }
        http.end();
    } else {
        Serial.println("WiFi Disconnected. Cannot send webhook.");
    }
}
