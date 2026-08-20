#ifndef TM1637_TIME_DISPLAY_H
#define TM1637_TIME_DISPLAY_H

#include "Interfaces.h"
#include <TM1637Display.h>

class TM1637TimeDisplay : public ITimeDisplay {
private:
    TM1637Display display;

public:
    TM1637TimeDisplay(uint8_t pinClk, uint8_t pinDio);
    
    void init() override;
    void showTime(unsigned int minutes, unsigned int seconds, bool showColon) override;
    void clear() override;
};

#endif // TM1637_TIME_DISPLAY_H
