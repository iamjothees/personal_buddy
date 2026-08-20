#include <Arduino.h>
#include <WiFi.h>
#include <HTTPClient.h>
#include <Bounce2.h>
#include <TM1637Display.h>

// --- CONFIGURATION ---
const char* ssid = "YOUR_WIFI_SSID";
const char* password = "YOUR_WIFI_PASSWORD";

// The IP of your machine running the Docker container (NOT localhost)
// e.g., "http://192.168.1.100/api/webhook/timer"
const String API_BASE_URL = "http://192.168.1.100/api/webhook/timer"; 

// --- PIN MAPPING ---
// Buttons (Connect to GPIO and GND. Using internal pull-ups)
#define BTN_PLAY_PAUSE 18
#define BTN_STOP 19

// LEDs (Connect to GPIO -> Resistor -> LED -> GND)
#define LED_GREEN 25   // Running
#define LED_YELLOW 26  // Paused
#define LED_BLUE 27    // Stopped / WiFi Status

// TM1637 Display
#define TM1637_CLK 22
#define TM1637_DIO 23

// --- GLOBAL OBJECTS ---
TM1637Display display(TM1637_CLK, TM1637_DIO);
Bounce2::Button btnPlayPause = Bounce2::Button();
Bounce2::Button btnStop = Bounce2::Button();

// --- STATE ---
enum TimerState { STOPPED, RUNNING, PAUSED };
TimerState currentState = STOPPED;

unsigned long accumulatedTime = 0; // in seconds
unsigned long lastTickMillis = 0;

void setLEDs(bool green, bool yellow, bool blue) {
  digitalWrite(LED_GREEN, green);
  digitalWrite(LED_YELLOW, yellow);
  digitalWrite(LED_BLUE, blue);
}

void updateDisplayTime() {
  int minutes = accumulatedTime / 60;
  int seconds = accumulatedTime % 60;
  
  // Create a 4-digit number: e.g., 06:42 becomes 642
  int displayNum = (minutes * 100) + seconds;
  
  // Draw colon only if running or paused, maybe blink if running
  bool drawColon = true; 
  if (currentState == RUNNING) {
      drawColon = (millis() % 1000) < 500; // Blink colon every 500ms
  }
  
  display.showNumberDecEx(displayNum, drawColon ? 0x40 : 0, true);
}

void sendWebhook(String endpoint) {
  if (WiFi.status() == WL_CONNECTED) {
    HTTPClient http;
    String url = API_BASE_URL + endpoint;
    http.begin(url);
    http.addHeader("Content-Type", "application/json");
    
    // Send an empty JSON payload
    int httpResponseCode = http.POST("{}");
    
    if (httpResponseCode > 0) {
      Serial.printf("Webhook %s sent! Response code: %d\n", endpoint.c_str(), httpResponseCode);
    } else {
      Serial.printf("Error sending webhook %s: %s\n", endpoint.c_str(), http.errorToString(httpResponseCode).c_str());
    }
    http.end();
  } else {
    Serial.println("WiFi Disconnected. Cannot send webhook.");
  }
}

void setup() {
  Serial.begin(115200);
  
  // Setup LEDs
  pinMode(LED_GREEN, OUTPUT);
  pinMode(LED_YELLOW, OUTPUT);
  pinMode(LED_BLUE, OUTPUT);
  
  // Setup Display
  display.setBrightness(0x0f);
  display.clear();
  
  // Setup Buttons
  btnPlayPause.attach(BTN_PLAY_PAUSE, INPUT_PULLUP);
  btnPlayPause.interval(25);
  btnPlayPause.setPressedState(LOW);
  
  btnStop.attach(BTN_STOP, INPUT_PULLUP);
  btnStop.interval(25);
  btnStop.setPressedState(LOW);
  
  // Connect to WiFi
  Serial.print("Connecting to WiFi");
  WiFi.begin(ssid, password);
  
  while (WiFi.status() != WL_CONNECTED) {
    delay(250);
    digitalWrite(LED_BLUE, !digitalRead(LED_BLUE)); // Blink blue while connecting
    Serial.print(".");
  }
  
  Serial.println("\nConnected to WiFi!");
  Serial.print("IP Address: ");
  Serial.println(WiFi.localIP());
  
  // Initial State
  setLEDs(false, false, true); // Blue ON = Idle/Connected
  display.showNumberDecEx(0, 0x40, true); // Show 00:00
}

void loop() {
  btnPlayPause.update();
  btnStop.update();
  
  // Handle Play/Pause Button
  if (btnPlayPause.pressed()) {
    if (currentState == STOPPED || currentState == PAUSED) {
      // Start or Resume
      sendWebhook(currentState == STOPPED ? "/start" : "/resume");
      currentState = RUNNING;
      setLEDs(true, false, false);
      lastTickMillis = millis();
    } else if (currentState == RUNNING) {
      // Pause
      sendWebhook("/pause");
      currentState = PAUSED;
      setLEDs(false, true, false);
    }
  }
  
  // Handle Stop Button
  if (btnStop.pressed() && currentState != STOPPED) {
    sendWebhook("/stop");
    currentState = STOPPED;
    setLEDs(false, false, true);
    accumulatedTime = 0;
    updateDisplayTime();
  }
  
  // Tick Timer locally
  if (currentState == RUNNING) {
    if (millis() - lastTickMillis >= 1000) {
      accumulatedTime++;
      lastTickMillis += 1000;
      updateDisplayTime();
    }
  } else if (currentState == PAUSED) {
    updateDisplayTime(); // Keeps colon solid
  }
}