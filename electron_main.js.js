const { app, BrowserWindow } = require("electron");
const { exec } = require("child_process");
const path = require("path");

let phpProcess;

function createWindow() {
  const win = new BrowserWindow({
    width: 1200,
    height: 800,
    autoHideMenuBar: true
  });

  win.loadURL("http://127.0.0.1:8000/dashboard.php");
}

app.whenReady().then(() => {
  // تشغيل PHP server
  phpProcess = exec(
    "${path.join(__dirname, "../php/php.exe")}" -S 127.0.0.1:8000 -t ${path.join(__dirname, "../app")}
  );

  createWindow();
});

app.on("window-all-closed", () => {
  if (phpProcess) phpProcess.kill();
  app.quit();
});