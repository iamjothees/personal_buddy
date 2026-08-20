#include "LedStatusIndicator.h"

LedStatusIndicator::LedStatusIndicator(uint8_t green, uint8_t yellow, uint8_t blue)
    : pinGreen(green), pinYellow(yellow), pinBlue(blue), blueState(false) {}

void LedStatusIndicator::init() {
    pinMode(pinGreen, OUTPUT);
    pinMode(pinYellow, OUTPUT);
    pinMode(pinBlue, OUTPUT);
    setStatus(STOPPED); // Default
}

void LedStatusIndicator::setStatus(TimerState state) {
    digitalWrite(pinGreen, state == RUNNING);
    digitalWrite(pinYellow, state == PAUSED);
    digitalWrite(pinBlue, state == STOPPED);
}

void LedStatusIndicator::showConnecting(bool isConnecting) {
    if (isConnecting) {
        blueState = !blueState;
        digitalWrite(pinBlue, blueState);
        digitalWrite(pinGreen, LOW);
        digitalWrite(pinYellow, LOW);
    } else {
        setStatus(STOPPED); // Reverts to solid blue
    }
}
