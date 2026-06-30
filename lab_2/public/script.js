const messagesDiv = document.getElementById("messages");
const messageInput = document.getElementById("messageInput");
const sendBtn = document.getElementById("sendBtn");
const statusDiv = document.getElementById("status");
const usernameScreen = document.getElementById("usernameScreen");
const chatScreen = document.getElementById("chatScreen");
const usernameInput = document.getElementById("usernameInput");
const joinBtn = document.getElementById("joinBtn");

let username = "";
let ws;

// Join the chat
function joinChat() {
  const name = usernameInput.value.trim();
  if (!name) return;

  username = name;
  usernameScreen.style.display = "none";
  chatScreen.style.display = "flex";
  messageInput.focus();

  // Connect to WebSocket
  ws = new WebSocket(`ws://${window.location.host}`);

  ws.onopen = () => {
    statusDiv.textContent = "Connected";
    statusDiv.className = "status";
  };

  ws.onclose = () => {
    statusDiv.textContent = "Disconnected";
    statusDiv.className = "status disconnected";
  };

  ws.onmessage = (event) => {
    const data = JSON.parse(event.data);

    if (data.type === "system") {
      addSystemMessage(data.text);
    } else {
      const isMe = data.username === username;
      addMessage(data.username, data.text, isMe);
    }
  };
}

joinBtn.addEventListener("click", joinChat);
usernameInput.addEventListener("keypress", (e) => {
  if (e.key === "Enter") joinChat();
});

function addMessage(name, text, isMe) {
  const div = document.createElement("div");
  div.className = `message ${isMe ? "me" : "other"}`;

  if (!isMe) {
    const nameSpan = document.createElement("div");
    nameSpan.className = "username";
    nameSpan.textContent = name;
    div.appendChild(nameSpan);
  }

  const textNode = document.createElement("span");
  textNode.textContent = text;
  div.appendChild(textNode);

  messagesDiv.appendChild(div);
  messagesDiv.scrollTop = messagesDiv.scrollHeight;
}

function addSystemMessage(text) {
  const div = document.createElement("div");
  div.className = "message system";
  div.textContent = text;
  messagesDiv.appendChild(div);
  messagesDiv.scrollTop = messagesDiv.scrollHeight;
}

function sendMessage() {
  const text = messageInput.value.trim();
  if (!text || !ws) return;

  ws.send(JSON.stringify({ username: username, text: text }));
  messageInput.value = "";
}

sendBtn.addEventListener("click", sendMessage);
messageInput.addEventListener("keypress", (e) => {
  if (e.key === "Enter") sendMessage();
});
