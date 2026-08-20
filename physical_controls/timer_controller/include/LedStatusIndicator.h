#ifndef LED_STATUS_INDICATOR_H
#define LED_STATUS_INDICATOR_H

#include "Interfaces.h"
#include <Arduino.h>

class LedStatusIndicator : public IStatusIndicator {
private:
    uint8_t pinGreen;
    uint8_t pinYellow;
    uint8_t pinBlue;
    bool blueState;

public:
    LedStatusIndicator(uint8_t green, uint8_t yellow, uint8_t blue);
    
    void init() override;
    void setStatus(TimerState state) override;
    void showConnecting(bool isConnecting) override;
};

#endif // LED_STATUS_INDICATOR_H
