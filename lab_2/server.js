import express from "express";
import http from "http";
import WebSocket, { WebSocketServer } from "ws";
import path from "path";
import { fileURLToPath } from "url";

const __filename = fileURLToPath(import.meta.url);
const __dirname = path.dirname(__filename);

const app = express();
const server = http.createServer(app);
const wss = new WebSocketServer({ server });

// Serve static files from the public folder
app.use(express.static(path.join(__dirname, "public")));

// Broadcast a message to all connected clients
function broadcast(data) {
  wss.clients.forEach((client) => {
    if (client.readyState === WebSocket.OPEN) {
      client.send(data);
    }
  });
}

// Handle WebSocket connections
wss.on("connection", (ws) => {
  console.log("New client connected. Total clients:", wss.clients.size);

  // Notify everyone that a new user joined
  broadcast(JSON.stringify({ type: "system", text: "A new user has joined the chat." }));

  ws.on("message", (data) => {
    const message = data.toString();
    console.log("Received:", message);

    // Broadcast the message to all clients
    broadcast(message);
  });

  ws.on("close", () => {
    console.log("Client disconnected. Total clients:", wss.clients.size);
    broadcast(JSON.stringify({ type: "system", text: "A user has left the chat." }));
  });
});

const PORT = 3000;
server.listen(PORT, () => {
  console.log(`Server running at http://localhost:${PORT}`);
});
