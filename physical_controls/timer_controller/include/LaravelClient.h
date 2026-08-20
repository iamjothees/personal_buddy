#ifndef LARAVEL_CLIENT_H
#define LARAVEL_CLIENT_H

#include "Interfaces.h"
#include <WiFi.h>
#include <WebSocketsClient.h>
#include <functional>

class LaravelClient : public ICommandSender {
private:
    WebSocketsClient webSocket;
    std::function<void(String)> onStateChangeCallback;
    String baseUrl;

    void webSocketEvent(WStype_t type, uint8_t * payload, size_t length);

public:
    LaravelClient(String baseUrl);
    
    void connectWiFi(const char* ssid, const char* password, std::function<void()> onConnecting, std::function<void()> onConnected);
    void connectWebSocket(const char* host, uint16_t port, const char* appKey, std::function<void(String)> onStateChange);
    void loop();
    
    // Implements ICommandSender
    void sendCommand(const String& command) override;
};

#endif // LARAVEL_CLIENT_H
