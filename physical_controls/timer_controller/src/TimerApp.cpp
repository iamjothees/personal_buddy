#include "TimerApp.h"

TimerApp::TimerApp() 
    : currentState(STOPPED), accumulatedTime(0), lastTickMillis(0) {}

void TimerApp::setup() {
    display.begin();
    input.begin();
    
    // We pass lambda functions as callbacks for the WiFi connection process
    network.connect(
        [this]() { this->display.toggleBlueLED(); }, // onConnecting: blink blue
        [this]() { this->display.reset(); }          // onConnected: reset to solid blue and 00:00
    );
}

void TimerApp::loop() {
    input.update();
    
    if (input.isPlayPausePressed()) {
        handlePlayPause();
    }
    
    if (input.isStopPressed()) {
        handleStop();
    }
    
    tick();
}

void TimerApp::handlePlayPause() {
    if (currentState == STOPPED || currentState == PAUSED) {
        network.sendWebhook(currentState == STOPPED ? "/start" : "/resume");
        currentState = RUNNING;
        display.setLEDs(true, false, false);
        lastTickMillis = millis();
    } else if (currentState == RUNNING) {
        network.sendWebhook("/pause");
        currentState = PAUSED;
        display.setLEDs(false, true, false);
    }
}

void TimerApp::handleStop() {
    if (currentState != STOPPED) {
        network.sendWebhook("/stop");
        currentState = STOPPED;
        accumulatedTime = 0;
        display.reset();
    }
}

void TimerApp::tick() {
    if (currentState == RUNNING) {
        if (millis() - lastTickMillis >= 1000) {
            accumulatedTime++;
            lastTickMillis += 1000;
            display.updateTime(accumulatedTime, currentState);
        }
    } else if (currentState == PAUSED) {
        display.updateTime(accumulatedTime, currentState); // Keeps colon solid
    }
}
