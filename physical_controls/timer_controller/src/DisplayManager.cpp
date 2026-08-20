#include "DisplayManager.h"
#include "Config.h"

DisplayManager::DisplayManager() : display(TM1637_CLK, TM1637_DIO), blueLedState(false) {}

void DisplayManager::begin() {
    pinMode(LED_GREEN, OUTPUT);
    pinMode(LED_YELLOW, OUTPUT);
    pinMode(LED_BLUE, OUTPUT);
    
    display.setBrightness(0x0f);
    reset();
}

void DisplayManager::setLEDs(bool green, bool yellow, bool blue) {
    digitalWrite(LED_GREEN, green);
    digitalWrite(LED_YELLOW, yellow);
    digitalWrite(LED_BLUE, blue);
    blueLedState = blue;
}

void DisplayManager::toggleBlueLED() {
    blueLedState = !blueLedState;
    digitalWrite(LED_BLUE, blueLedState);
}

void DisplayManager::updateTime(unsigned long accumulatedTime, TimerState state) {
    int minutes = accumulatedTime / 60;
    int seconds = accumulatedTime % 60;
    
    int displayNum = (minutes * 100) + seconds;
    
    bool drawColon = true; 
    if (state == RUNNING) {
        drawColon = (millis() % 1000) < 500;
    }
    
    display.showNumberDecEx(displayNum, drawColon ? 0x40 : 0, true);
}

void DisplayManager::reset() {
    setLEDs(false, false, true);
    display.showNumberDecEx(0, 0x40, true);
}
