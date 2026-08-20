#include "NetworkManager.h"
#include "Config.h"
#include <WiFi.h>
#include <HTTPClient.h>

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
