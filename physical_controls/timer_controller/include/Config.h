#ifndef CONFIG_H
#define CONFIG_H

#include <Arduino.h>

// --- NETWORK CONFIGURATION ---
extern const char* WIFI_SSID;
extern const char* WIFI_PASSWORD;
extern const String API_BASE_URL;

// --- REVERB WEBSOCKET CONFIGURATION ---
extern const char* WS_HOST;
extern const uint16_t WS_PORT;
extern const char* WS_APP_KEY;

// --- PIN MAPPING ---
// Buttons (Active Low - Internal Pullup)
#define BTN_PLAY_PAUSE 18
#define BTN_STOP 19

// LEDs
#define LED_GREEN 25
#define LED_YELLOW 26
#define LED_BLUE 27

// TM1637 Display
#define TM1637_CLK 22
#define TM1637_DIO 23

#endif // CONFIG_H
