#ifndef SECRETS_H
#define SECRETS_H

#include <Arduino.h>

// Duplicate this file, rename it to "secrets.h" and put your real values here.

const char* WIFI_SSID = "YOUR_WIFI_SSID";
const char* WIFI_PASSWORD = "YOUR_WIFI_PASSWORD";

const String API_BASE_URL = "http://192.168.1.100/api/webhook/timer";

const char* WS_HOST = "192.168.1.100";
const uint16_t WS_PORT = 8080;
const char* WS_APP_KEY = "your_reverb_app_key";

#endif // SECRETS_H
