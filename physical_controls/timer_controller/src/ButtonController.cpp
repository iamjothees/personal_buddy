#include "ButtonController.h"

ButtonController::ButtonController(uint8_t pin, std::function<void()> callback)
    : onPressCallback(callback) {
    button.attach(pin, INPUT_PULLUP);
    button.interval(25);
    button.setPressedState(LOW);
}

void ButtonController::init() {
    // Initialized in constructor to attach pin
}

void ButtonController::update() {
    button.update();
    if (button.pressed() && onPressCallback) {
        onPressCallback();
    }
}
