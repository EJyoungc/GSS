#include <WiFi.h>
#include <Preferences.h>
#include <WebServer.h>
#include <DNSServer.h>
#include <DHT.h>
#include <PubSubClient.h>
#include <WiFiClientSecure.h>
#include <HTTPClient.h>
#include "Display_ST7789.h"
#include "LVGL_Driver.h"
#include "ui.h"

/* ================= HARDWARE ================= */
#define BUTTON_PIN 20
#define DHT_PIN 4
#define DHT_TYPE DHT22
#define PUMP_PIN 19

#define LONG_PRESS_MS 3000
#define SHORT_PRESS_MS 300

DHT dht(DHT_PIN, DHT_TYPE);

/* ================= WIFI ================= */
#define PREF_NS "wifi"
#define PREF_SSID "ssid"
#define PREF_PASS "pass"

const char *AP_SSID = "APModeSetup";
const char *AP_PASS = "setup1234";
const IPAddress AP_IP(192, 168, 4, 1);

Preferences prefs;
WebServer server(80);
DNSServer dnsServer;

/* ================= STATE ================= */
bool apMode = false;
bool wifiConnecting = false;
bool pumpState = false;

unsigned long wifiStartMs = 0;
unsigned long buttonPressMs = 0;
unsigned long sensorTimer = 0;
unsigned long lastUiUpdate = 0;
unsigned long lastLvgl = 0;
const unsigned long WIFI_RETRY_INTERVAL = 24 * 60 * 60 * 1000;
unsigned long lastRetry = 0;

bool buttonHeld = false;

float temperature = NAN;
float humidity = NAN;
// =================== GLOBAL VARIABLES ===================
WiFiClientSecure espClient;
PubSubClient client(espClient);

// TLS Root CA for HiveMQ
static const char *root_ca PROGMEM = R"EOF(
-----BEGIN CERTIFICATE-----
MIIFazCCA1OgAwIBAgIRAIIQz7DSQONZRGPgu2OCiwAwDQYJKoZIhvcNAQELBQAw
TzELMAkGA1UEBhMCVVMxKTAnBgNVBAoTIEludGVybmV0IFNlY3VyaXR5IFJlc2Vh
cmNoIEdyb3VwMRUwEwYDVQQDEwxJU1JHIFJvb3QgWDEwHhcNMTUwNjA0MTEwNDM4
WhcNMzUwNjA0MTEwNDM4WjBPMQswCQYDVQQGEwJVUzEpMCcGA1UEChMgSW50ZXJu
ZXQgU2VjdXJpdHkgUmVzZWFyY2ggR3JvdXAxFTATBgNVBAMTDElTUkcgUm9vdCBY
MTCCAiIwDQYJKoZIhvcNAQEBBQADggIPADCCAgoCggIBAK3oJHP0FDfzm54rVygc
h77ct984kIxuPOZXoHj3dcKi/vVqbvYATyjb3miGbESTtrFj/RQSa78f0uoxmyF+
0TM8ukj13Xnfs7j/EvEhmkvBioZxaUpmZmyPfjxwv60pIgbz5MDmgK7iS4+3mX6U
A5/TR5d8mUgjU+g4rk8Kb4Mu0UlXjIB0ttov0DiNewNwIRt18jA8+o+u3dpjq+sW
T8KOEUt+zwvo/7V3LvSye0rgTBIlDHCNAymg4VMk7BPZ7hm/ELNKjD+Jo2FR3qyH
B5T0Y3HsLuJvW5iB4YlcNHlsdu87kGJ55tukmi8mxdAQ4Q7e2RCOFvu396j3x+UC
B5iPNgiV5+I3lg02dZ77DnKxHZu8A/lJBdiB3QW0KtZB6awBdpUKD9jf1b0SHzUv
KBds0pjBqAlkd25HN7rOrFleaJ1/ctaJxQZBKT5ZPt0m9STJEadao0xAH0ahmbWn
OlFuhjuefXKnEgV4We0+UXgVCwOPjdAvBbI+e0ocS3MFEvzG6uBQE3xDk3SzynTn
jh8BCNAw1FtxNrQHusEwMFxIt4I7mKZ9YIqioymCzLq9gwQbooMDQaHWBfEbwrbw
qHyGO0aoSCqI3Haadr8faqU9GY/rOPNk3sgrDQoo//fb4hVC1CLQJ13hef4Y53CI
rU7m2Ys6xt0nUW7/vGT1M0NPAgMBAAGjQjBAMA4GA1UdDwEB/wQEAwIBBjAPBgNV
HRMBAf8EBTADAQH/MB0GA1UdDgQWBBR5tFnme7bl5AFzgAiIyBpY9umbbjANBgkq
hkiG9w0BAQsFAAOCAgEAVR9YqbyyqFDQDLHYGmkgJykIrGF1XIpu+ILlaS/V9lZL
ubhzEFnTIZd+50xx+7LSYK05qAvqFyFWhfFQDlnrzuBZ6brJFe+GnY+EgPbk6ZGQ
3BebYhtF8GaV0nxvwuo77x/Py9auJ/GpsMiu/X1+mvoiBOv/2X/qkSsisRcOj/KK
NFtY2PwByVS5uCbMiogziUwthDyC3+6WVwW6LLv3xLfHTjuCvjHIInNzktHCgKQ5
ORAzI4JMPJ+GslWYHb4phowim57iaztXOoJwTdwJx4nLCgdNbOhdjsnvzqvHu7Ur
TkXWStAmzOVyyghqpZXjFaH3pO3JLF+l+/+sKAIuvtd7u+Nxe5AW0wdeRlN8NwdC
jNPElpzVmbUq4JUagEiuTDkHzsxHpFKVK7q4+63SM1N95R1NbdWhscdCb+ZAJzVc
oyi3B43njTOQ5yOf+1CceWxG1bQVs5ZufpsMljq4Ui0/1lvh+wjChP4kqKOJ2qxq
4RgqsahDYVvTH9w7jXbyLeiNdd8XM2w9U/t7y0Ff/9yi0GE44Za4rF2LN9d11TPA
mRGunUHBcnWEvgJBQl9nJEiU0Zsnvgc/ubhPgXRR4Xq37Z0j4r7g1SgEEzwxA57d
emyPxgcYxn/eR44/KJ4EBs+lVDR3veyJm+kXQ99b21/+jh5Xos1AnX5iItreGCc=
-----END CERTIFICATE-----
)EOF";


// Device ID (can be MAC-based later)
int DEVICE_ID = 1;
const char *MQTT_BROKER = "28179295773a4f9badc4933f58ae515e.s1.eu.hivemq.cloud";
int MQTT_PORT = 8883;  // TLS port
const char *MQTT_USERNAME = "root360ej";
const char *MQTT_PASSWORD = "Root360ej";

unsigned long lastMqttPublish = 0;                   // Timer for publishing data to MQTT
const unsigned long MQTT_PUBLISH_INTERVAL = 5000;    // 5 seconds
unsigned long lastMqttReconnectAttempt = 0;          // Timer for MQTT reconnect attempts
const unsigned long MQTT_RECONNECT_INTERVAL = 5000;  // 5 seconds

// ================= API CONFIG =================
const char* api_server = "http://192.168.1.100/api/v1/telemetry-data"; // REPLACE with your Laragon IP
unsigned long lastApiSend = 0;
const unsigned long API_SEND_INTERVAL = 10000; // 10 seconds

/* ================= HTML ================= */
const char index_html[] PROGMEM = R"rawliteral(
<!doctype html><html><head>
<meta name=viewport content="width=device-width,initial-scale=1">
<title>ESP32-C6 Dashboard</title>
<style>
body{font-family:Arial;padding:16px}
button{padding:10px;margin:5px}
</style></head>
<body>
<h2>ESP32-C6 Dashboard</h2>
<p><b>Temperature:</b> <span id=temp>--</span> °C</p>
<p><b>Humidity:</b> <span id=hum>--</span> %</p>

<button onclick="pump(1)">Pump ON</button>
<button onclick="pump(0)">Pump OFF</button>

<hr>
<h3>Wi-Fi Setup</h3>
<button onclick="scan()">Scan</button>
<div id=list></div>
<input id=ssid placeholder=SSID>
<input id=pass type=password placeholder=Password>
<button onclick="save()">Save</button>
<button id="resetButton" onclick="resetDevice()">Reset Device</button>

<script>

function resetDevice() {
  if(confirm("Are you sure you want to reset the device? Wi-Fi settings will be cleared.")){
    fetch('/reset')
      .then(r => r.text())
      .then(alert);
  }
}

function refresh(){
 fetch('/data').then(r=>r.json()).then(d=>{
  temp.innerText=d.temp;
  hum.innerText=d.hum;
 });
}
function pump(v){ fetch('/pump?state='+v); }
function scan(){
 fetch('/scan').then(r=>r.json()).then(d=>{
  list.innerHTML='';
  d.networks.forEach(n=>{
   let b=document.createElement('button');
   b.innerText=n.ssid;
   b.onclick=()=>ssid.value=n.ssid;
   list.appendChild(b);
  });
 });
}
function save(){
 fetch('/save',{method:'POST',
 headers:{'Content-Type':'application/x-www-form-urlencoded'},
 body:`ssid=${ssid.value}&pass=${pass.value}`})
 .then(r=>r.text()).then(alert);
}
setInterval(refresh,2000);
refresh();
</script></body></html>
)rawliteral";

/* ================= WIFI MANAGER ================= */
void startAP() {
  WiFi.mode(WIFI_AP);
  WiFi.softAPConfig(AP_IP, AP_IP, IPAddress(255, 255, 255, 0));
  WiFi.softAP(AP_SSID, AP_PASS);
  dnsServer.start(53, "*", AP_IP);

  apMode = true;
  wifiConnecting = false;
}

void beginWiFiConnect() {
  prefs.begin(PREF_NS, true);
  String ssid = prefs.getString(PREF_SSID, "");
  String pass = prefs.getString(PREF_PASS, "");
  prefs.end();

  if (!ssid.length()) {
    startAP();
    return;
  }

  WiFi.mode(WIFI_STA);
  WiFi.begin(ssid.c_str(), pass.c_str());
  wifiStartMs = millis();
  wifiConnecting = true;
}

void handleWiFi() {
  if (wifiConnecting) {
    if (WiFi.status() == WL_CONNECTED) {
      wifiConnecting = false;
      apMode = false;
      dnsServer.stop();
    }
    if (millis() - wifiStartMs > WIFI_RETRY_INTERVAL) {
      startAP();
    }
  }

  if (!apMode && WiFi.status() != WL_CONNECTED && !wifiConnecting) {
    if (millis() - lastRetry > 10000) {
      lastRetry = millis();
      beginWiFiConnect();
    }
  }
}

/* ================= HTTP ================= */
void handleRoot() {
  server.send_P(200, "text/html", index_html);
}

void handleResetDevice() {
  // Clear saved Wi-Fi credentials
  prefs.begin(PREF_NS, false);
  prefs.clear();
  prefs.end();

  // Send response to browser
  server.send(200, "text/plain", "Device resetting...");

  // Start AP mode immediately
  startAP();

  // Give browser time to receive response before restarting
  delay(500);
  ESP.restart();
}

void handleScan() {
  int n = WiFi.scanNetworks();
  String json = "{\"networks\":[";
  for (int i = 0; i < n; i++) {
    json += "{\"ssid\":\"" + WiFi.SSID(i) + "\"}";
    if (i < n - 1) json += ",";
  }
  json += "]}";
  server.send(200, "application/json", json);
}

void handleSave() {
  prefs.begin(PREF_NS, false);
  prefs.putString(PREF_SSID, server.arg("ssid"));
  prefs.putString(PREF_PASS, server.arg("pass"));
  prefs.end();
  server.send(200, "text/plain", "Saved. Rebooting...");
  ESP.restart();
}

void handleData() {
  float t = isnan(temperature) ? 0 : temperature;
  float h = isnan(humidity) ? 0 : humidity;

  String json = "{";
  json += "\"temp\":" + String(t, 1) + ",";
  json += "\"hum\":" + String(h, 1);
  json += "}";
  server.send(200, "application/json", json);
}

void handlePump() {
  pumpState = server.arg("state") == "1";
  digitalWrite(PUMP_PIN, pumpState ? HIGH : LOW);
  server.send(200, "text/plain", "OK");
}

/* ================= UI UPDATE ================= */
void updateUI() {
  char buf[32];

  snprintf(buf, sizeof(buf), "%.1f", temperature);
  lv_label_set_text(objects.humidity, isnan(temperature) ? "N/A" : buf);

  snprintf(buf, sizeof(buf), "%.1f%", humidity);
  lv_label_set_text(objects.temperature, isnan(humidity) ? "N/A" : buf);

  snprintf(buf, sizeof(buf), "ID:TLP%d", DEVICE_ID);
  lv_label_set_text(objects.device_id, buf);

  lv_label_set_text(objects.ssid,
                    WiFi.isConnected() ? WiFi.SSID().c_str() : "Setup Mode");


  lv_label_set_text(objects.ssid_ip,
                    WiFi.isConnected() ? WiFi.localIP().toString().c_str() : "IP : 192, 168, 4, 1");

  lv_label_set_text(objects.ssid_status,
                    WiFi.isConnected() ? "CONNECTED" : "AP MODE");

  lv_label_set_text(objects.pump_status,
                    pumpState ? "ON" : "OFF");
}


/* ===================MQTT=================== */

void setupMQTT() {
  espClient.setCACert(root_ca);
  client.setServer(MQTT_BROKER, MQTT_PORT);
  client.setCallback(mqttCallback);
}

void publishToMQTT() {
  if (millis() - lastMqttPublish >= MQTT_PUBLISH_INTERVAL) {
    lastMqttPublish = millis();

    if (client.connected()) {
      // Create JSON payload
      String payload = "{";
      payload += "\"device_id\":" + String(DEVICE_ID) + ",";
      payload += "\"temperature\":" + String(temperature, 1) + ",";
      payload += "\"humidity\":" + String(humidity, 1) + ",";
      payload += "\"pump_status\":\"" + String(pumpState ? "ON" : "OFF") + "\"";
      payload += "}";

      // Publish to MQTT topic
      String publish_stat = String(DEVICE_ID)+"/status";
      if (client.publish(publish_stat.c_str(), payload.c_str())) {
        Serial.println("MQTT Publish Success: " + payload);
      } else {
        Serial.println("MQTT Publish Failed");
      }
    } else {
      Serial.println("MQTT Disconnected. Cannot publish data.");
    }
  }
}

void mqttCallback(char *topic, byte *payload, unsigned int length) {
  String message = "";
  for (unsigned int i = 0; i < length; i++) {
    message += (char)payload[i];
  }

  Serial.println("Message received on topic: " + String(topic));
  Serial.println("Message: " + message);

  // Check if the message is for controlling the pump
      String publish_control = String(DEVICE_ID)+"/pump/control";

  if (String(topic) == publish_control) {
    if (message == "ON") {
      pumpState = true;
      digitalWrite(PUMP_PIN, HIGH);
      Serial.println("Pump turned ON via MQTT");
    } else if (message == "OFF") {
      pumpState = false;
      digitalWrite(PUMP_PIN, LOW);
      Serial.println("Pump turned OFF via MQTT");
    }
  }
}

void reconnectMQTT() {
    String publish_control = String(DEVICE_ID)+"/pump/control";

  if (millis() - lastMqttReconnectAttempt >= MQTT_RECONNECT_INTERVAL) {
    lastMqttReconnectAttempt = millis();

    if (!client.connected()) {
      Serial.print("Attempting MQTT connection...");
      if (client.connect("ESP32Client", MQTT_USERNAME, MQTT_PASSWORD)) {
        Serial.println("connected");
        // Subscribe to the pump control topic
        client.subscribe(publish_control.c_str());
      } else {
        Serial.print("failed, rc=");
        Serial.print(client.state());
        Serial.println(" will retry...");
      }
    }
  }
}

/* ================= HTTP API ================= */
void sendDataToAPI() {
  if (millis() - lastApiSend >= API_SEND_INTERVAL) {
    lastApiSend = millis();

    if (WiFi.status() == WL_CONNECTED) {
      HTTPClient http;

      // Construct URL with query parameters
      String url = String(api_server) + "?device_id=" + String(DEVICE_ID) + 
                   "&temp=" + String(temperature, 1) + 
                   "&hum=" + String(humidity, 1) + 
                   "&pump_state=" + (pumpState ? "1" : "0");

      Serial.println("Sending data to API: " + url);

      http.begin(url);
      
      // Send HTTP GET request
      int httpResponseCode = http.GET();
      
      if (httpResponseCode > 0) {
        Serial.print("HTTP Response code: ");
        Serial.println(httpResponseCode);
        String payload = http.getString();
        Serial.println("Server Response: " + payload);
      } else {
        Serial.print("Error code: ");
        Serial.println(httpResponseCode);
      }
      
      http.end(); // Free resources
    } else {
      Serial.println("WiFi Disconnected. Cannot send to API.");
    }
  }
}

/* ================= SETUP ================= */
void setup() {
  pinMode(BUTTON_PIN, INPUT_PULLUP);
  pinMode(PUMP_PIN, OUTPUT);
  digitalWrite(PUMP_PIN, LOW);
  Serial.begin(115200);
  


  dht.begin();
  beginWiFiConnect();
  Serial.println("online");
  server.on("/", handleRoot);
  server.on("/scan", handleScan);
  server.on("/save", HTTP_POST, handleSave);
  server.on("/data", handleData);
  server.on("/pump", handlePump);
  server.on("/reset", HTTP_GET, handleResetDevice);

  server.begin();
  setupMQTT();

  LCD_Init();
  Lvgl_Init();
  Set_Backlight(12);
  ui_init();
}

/* ================= LOOP ================= */


void loop() {
  // Serial.println(WiFi.localIP().toString());
  if (millis() - lastLvgl > 5) {
    lastLvgl = millis();
    lv_timer_handler();
  }

  handleWiFi();
  if (apMode) dnsServer.processNextRequest();
  server.handleClient();

  if (millis() - sensorTimer > 2000) {
    sensorTimer = millis();
    humidity = dht.readHumidity();
    temperature = dht.readTemperature();
  }

  if (millis() - lastUiUpdate > 500) {
    lastUiUpdate = millis();
    updateUI();
  }

  bool pressed = digitalRead(BUTTON_PIN) == LOW;

  if (pressed && !buttonHeld) {
    buttonHeld = true;
    buttonPressMs = millis();
  }

  if (!pressed && buttonHeld) {
    unsigned long d = millis() - buttonPressMs;
    if (d > LONG_PRESS_MS) {
      prefs.begin(PREF_NS, false);
      prefs.clear();
      prefs.end();
      ESP.restart();
    } else if (d > SHORT_PRESS_MS) {
      pumpState = !pumpState;
      digitalWrite(PUMP_PIN, pumpState ? HIGH : LOW);
    }
    buttonHeld = false;
  }

  // Handle MQTT connection
 if (WiFi.status() == WL_CONNECTED && !apMode) {
    
    if (!client.connected()) {
      pumpState = false;  // Turn off pump if MQTT is disconnected
      digitalWrite(PUMP_PIN, LOW);
      reconnectMQTT();
    }
    client.loop();
  }
  

  // Publish data to MQTT
  if (WiFi.status() == WL_CONNECTED && client.connected()) {
    publishToMQTT();
  }
  
  // Send data to HTTP API
  sendDataToAPI();
}
