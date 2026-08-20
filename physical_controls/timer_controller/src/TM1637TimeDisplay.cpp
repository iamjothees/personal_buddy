#include "TM1637TimeDisplay.h"

TM1637TimeDisplay::TM1637TimeDisplay(uint8_t pinClk, uint8_t pinDio)
    : display(pinClk, pinDio) {}

void TM1637TimeDisplay::init() {
    display.setBrightness(0x0f);
    clear();
}

void TM1637TimeDisplay::showTime(unsigned int minutes, unsigned int seconds, bool showColon) {
    int displayNum = (minutes * 100) + seconds;
    display.showNumberDecEx(displayNum, showColon ? 0x40 : 0, true);
}

void TM1637TimeDisplay::clear() {
    display.showNumberDecEx(0, 0x40, true);
}
