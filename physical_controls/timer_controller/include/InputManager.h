#ifndef INPUT_MANAGER_H
#define INPUT_MANAGER_H

#include <Bounce2.h>

class InputManager {
private:
    Bounce2::Button btnPlayPause;
    Bounce2::Button btnStop;

public:
    InputManager();
    void begin();
    void update();
    bool isPlayPausePressed();
    bool isStopPressed();
};

#endif // INPUT_MANAGER_H
