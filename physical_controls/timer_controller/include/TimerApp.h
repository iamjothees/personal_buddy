#ifndef TIMER_APP_H
#define TIMER_APP_H

#include "NetworkManager.h"
#include "DisplayManager.h"
#include "InputManager.h"
#include "TimerState.h"

class TimerApp {
private:
    NetworkManager network;
    DisplayManager display;
    InputManager input;
    
    TimerState currentState;
    unsigned long accumulatedTime;
    unsigned long lastTickMillis;

    void handlePlayPause();
    void handleStop();
    void handleServerStateChange(String action);
    void tick();

public:
    TimerApp();
    void setup();
    void loop();
};

#endif // TIMER_APP_H
