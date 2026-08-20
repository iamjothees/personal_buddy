#ifndef BUTTON_CONTROLLER_H
#define BUTTON_CONTROLLER_H

#include <Bounce2.h>
#include <functional>

class ButtonController {
private:
    Bounce2::Button button;
    std::function<void()> onPressCallback;

public:
    ButtonController(uint8_t pin, std::function<void()> callback);
    void init();
    void update();
};

#endif // BUTTON_CONTROLLER_H
