#ifndef NETWORK_MANAGER_H
#define NETWORK_MANAGER_H

#include <Arduino.h>
#include <functional>

class NetworkManager {
public:
    NetworkManager();
    void connect(std::function<void()> onConnecting, std::function<void()> onConnected);
    void sendWebhook(const String& endpoint);
};

#endif // NETWORK_MANAGER_H
