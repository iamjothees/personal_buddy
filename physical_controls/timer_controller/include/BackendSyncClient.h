#ifndef BACKEND_SYNC_CLIENT_H
#define BACKEND_SYNC_CLIENT_H

#include "Interfaces.h"
#include <WiFi.h>
#include <WebSocketsClient.h>
#include <functional>

class BackendSyncClient : public ICommandSender {
private:
    WebSocketsClient webSocket;
    std::function<void(String)> onStateChangeCallback;
    String baseUrl;

    void webSocketEvent(WStype_t type, uint8_t * payload, size_t length);

public:
    BackendSyncClient(String baseUrl);
    
    void connectWiFi(const char* ssid, const char* password, std::function<void()> onConnecting, std::function<void()> onConnected);
    void connectWebSocket(const char* host, uint16_t port, const char* appKey, std::function<void(String)> onStateChange);
    void loop();
    
    // Implements ICommandSender
    void sendCommand(const String& command) override;
};

#endif // BACKEND_SYNC_CLIENT_H
