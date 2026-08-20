#ifndef INTERFACES_H
#define INTERFACES_H

#include <Arduino.h>
#include "TimerState.h"

// Interface for displaying the ticking time
class ITimeDisplay {
public:
    virtual ~ITimeDisplay() = default;
    virtual void init() = 0;
    virtual void showTime(unsigned int minutes, unsigned int seconds, bool showColon) = 0;
    virtual void clear() = 0;
};

// Interface for status indication (LEDs, etc.)
class IStatusIndicator {
public:
    virtual ~IStatusIndicator() = default;
    virtual void init() = 0;
    virtual void setStatus(TimerState state) = 0;
    virtual void showConnecting(bool isConnecting) = 0;
};

// Interface for sending commands to the backend
class ICommandSender {
public:
    virtual ~ICommandSender() = default;
    virtual void sendCommand(const String& command) = 0;
};

#endif // INTERFACES_H
