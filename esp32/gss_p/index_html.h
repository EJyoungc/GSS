#ifndef INDEX_HTML_H
#define INDEX_HTML_H

#include <Arduino.h>

const char index_html[] PROGMEM = R"rawliteral(
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>ESP32-C6 WiFi Setup</title>

<style>
body{font-family:Arial,Helvetica,sans-serif;padding:16px;max-width:720px;margin:auto}
h2,h3{margin-top:24px}
.net{padding:8px;border:1px solid #ccc;margin:6px 0;cursor:pointer}
input{padding:8px;margin:4px 0;width:100%}
button{padding:10px;margin-top:8px;width:100%}
.card{border:1px solid #ddd;padding:12px;margin:8px 0;border-radius:6px}
.status span{font-weight:bold}
.ok{color:green}
.warn{color:orange}
.bad{color:red}
</style>
</head>

<body>

<h2>📶 WiFi Manager</h2>
<button onclick="scan()">Scan Networks</button>
<div id="list">Click scan to search networks</div>

<h3>Connect to Wi-Fi</h3>
<input id="ssid" placeholder="SSID">
<input id="pass" type="password" placeholder="Password (leave empty if open)">
<button onclick="save()">Connect</button>

<hr>

<h2>📊 Device Status</h2>

<div class="card status">
  Device ID: <span id="dev">--</span><br>
  WiFi: <span id="wifi">--</span><br>
  IP: <span id="ip">--</span><br>
  Pump: <span id="pump">--</span>
</div>

<div class="card">
  🌡 Temperature: <span id="temp">--</span> °C<br>
  💧 Humidity: <span id="hum">--</span> %
</div>

<script>
function scan(){
 fetch('/scan').then(r=>r.json()).then(d=>{
  const list=document.getElementById('list');
  list.innerHTML='';
  d.networks.forEach(n=>{
    let div=document.createElement('div');
    div.className='net';
    div.innerHTML = `${n.ssid} (${n.level} dBm) ${n.secure?'🔒':'🔓'}`;
    div.onclick=()=>{ document.getElementById('ssid').value=n.ssid; };
    list.appendChild(div);
  });
 });
}

function save(){
 const ssid=document.getElementById('ssid').value;
 const pass=document.getElementById('pass').value;

 fetch('/save',{
  method:'POST',
  headers:{'Content-Type':'application/x-www-form-urlencoded'},
  body:`ssid=${encodeURIComponent(ssid)}&pass=${encodeURIComponent(pass)}`
 }).then(r=>r.text()).then(t=>alert(t));
}

function loadStatus(){
 fetch('/status')
 .then(r=>r.json())
 .then(s=>{
   document.getElementById('dev').textContent = s.device_id;
   document.getElementById('wifi').textContent = s.wifi;
   document.getElementById('ip').textContent = s.ip;
   document.getElementById('pump').textContent = s.pump;
   document.getElementById('temp').textContent = s.temperature;
   document.getElementById('hum').textContent = s.humidity;
 });
}

setInterval(loadStatus, 2000);
loadStatus();
</script>

</body>
</html>
)rawliteral";

#endif
