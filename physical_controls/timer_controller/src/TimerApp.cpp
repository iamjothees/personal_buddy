#include "TimerApp.h"

TimerApp::TimerApp() 
    : currentState(STOPPED), accumulatedTime(0), lastTickMillis(0) {}

void TimerApp::setup() {
    display.begin();
    input.begin();
    
    network.connect(
        [this]() { this->display.toggleBlueLED(); },
        [this]() { 
            this->display.reset(); 
            this->network.beginWebSocket([this](String action) {
                this->handleServerStateChange(action);
            });
        }
    );
}

void TimerApp::loop() {
    input.update();
    network.loop();
    
    if (input.isPlayPausePressed()) {
        handlePlayPause();
    }
    
    if (input.isStopPressed()) {
        handleStop();
    }
    
    tick();
}

void TimerApp::handleServerStateChange(String action) {
    // When web browser clicks a button, Reverb sends the action here
    if (action == "started" || action == "resumed") {
        if (currentState != RUNNING) {
            currentState = RUNNING;
            display.setLEDs(true, false, false);
            lastTickMillis = millis();
        }
    } else if (action == "paused") {
        if (currentState != PAUSED) {
            currentState = PAUSED;
            display.setLEDs(false, true, false);
        }
    } else if (action == "stopped") {
        if (currentState != STOPPED) {
            currentState = STOPPED;
            accumulatedTime = 0;
            display.reset();
        }
    }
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
