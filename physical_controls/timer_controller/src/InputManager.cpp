#include "InputManager.h"
#include "Config.h"

InputManager::InputManager() : btnPlayPause(), btnStop() {}

void InputManager::begin() {
    btnPlayPause.attach(BTN_PLAY_PAUSE, INPUT_PULLUP);
    btnPlayPause.interval(25);
    btnPlayPause.setPressedState(LOW);
    
    btnStop.attach(BTN_STOP, INPUT_PULLUP);
    btnStop.interval(25);
    btnStop.setPressedState(LOW);
}

void InputManager::update() {
    btnPlayPause.update();
    btnStop.update();
}

bool InputManager::isPlayPausePressed() {
    return btnPlayPause.pressed();
}

bool InputManager::isStopPressed() {
    return btnStop.pressed();
}
