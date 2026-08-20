#ifndef DISPLAY_MANAGER_H
#define DISPLAY_MANAGER_H

#include <TM1637Display.h>
#include "TimerState.h"

class DisplayManager {
private:
    TM1637Display display;
    bool blueLedState;

public:
    DisplayManager();
    void begin();
    void setLEDs(bool green, bool yellow, bool blue);
    void toggleBlueLED();
    void updateTime(unsigned long accumulatedTime, TimerState state);
    void reset();
};

#endif // DISPLAY_MANAGER_H
