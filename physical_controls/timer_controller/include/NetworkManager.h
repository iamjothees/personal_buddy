#ifndef NETWORK_MANAGER_H
#define NETWORK_MANAGER_H

#include <Arduino.h>
#include <functional>
#include <WebSocketsClient.h>

class NetworkManager {
private:
    WebSocketsClient webSocket;
    std::function<void(String)> onStateChangeCallback;
    void webSocketEvent(WStype_t type, uint8_t * payload, size_t length);

public:
    NetworkManager();
    void connect(std::function<void()> onConnecting, std::function<void()> onConnected);
    void beginWebSocket(std::function<void(String)> onStateChange);
    void loop();
    void sendWebhook(const String& endpoint);
};

#endif // NETWORK_MANAGER_H
