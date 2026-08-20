#include "TimerApp.h"

TimerApp::TimerApp(ITimeDisplay* disp, IStatusIndicator* ind, ICommandSender* cmd)
    : display(disp), indicator(ind), commander(cmd), currentState(STOPPED), accumulatedTime(0), lastTickMillis(0) {}

void TimerApp::handlePlayPause() {
    if (currentState == STOPPED || currentState == PAUSED) {
        commander->sendCommand(currentState == STOPPED ? "/start" : "/resume");
        currentState = RUNNING;
        indicator->setStatus(RUNNING);
        lastTickMillis = millis();
    } else if (currentState == RUNNING) {
        commander->sendCommand("/pause");
        currentState = PAUSED;
        indicator->setStatus(PAUSED);
    }
}

void TimerApp::handleStop() {
    if (currentState != STOPPED) {
        commander->sendCommand("/stop");
        currentState = STOPPED;
        accumulatedTime = 0;
        display->clear();
        indicator->setStatus(STOPPED);
    }
}

void TimerApp::handleServerStateChange(String action) {
    if (action == "started" || action == "resumed") {
        if (currentState != RUNNING) {
            currentState = RUNNING;
            indicator->setStatus(RUNNING);
            lastTickMillis = millis();
        }
    } else if (action == "paused") {
        if (currentState != PAUSED) {
            currentState = PAUSED;
            indicator->setStatus(PAUSED);
        }
    } else if (action == "stopped") {
        if (currentState != STOPPED) {
            currentState = STOPPED;
            accumulatedTime = 0;
            display->clear();
            indicator->setStatus(STOPPED);
        }
    }
}

void TimerApp::tick() {
    if (currentState == RUNNING) {
        if (millis() - lastTickMillis >= 1000) {
            accumulatedTime++;
            lastTickMillis += 1000;
            display->showTime(accumulatedTime / 60, accumulatedTime % 60, true);
        }
    } else if (currentState == PAUSED) {
        display->showTime(accumulatedTime / 60, accumulatedTime % 60, true);
    }
}
