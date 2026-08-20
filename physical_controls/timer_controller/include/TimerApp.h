#ifndef TIMER_APP_H
#define TIMER_APP_H

#include "Interfaces.h"
#include "TimerState.h"

class TimerApp {
private:
    ITimeDisplay* display;
    IStatusIndicator* indicator;
    ICommandSender* commander;
    
    TimerState currentState;
    unsigned long accumulatedTime;
    unsigned long lastTickMillis;

public:
    TimerApp(ITimeDisplay* display, IStatusIndicator* indicator, ICommandSender* commander);
    
    void handlePlayPause();
    void handleStop();
    void handleServerStateChange(String action);
    void tick();
};

#endif // TIMER_APP_H
