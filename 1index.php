<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>AI Hub Africa | Launching Soon</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Orbitron:wght@500&display=swap');

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      height: 100vh;
      background: radial-gradient(circle at top, #0f0c29, #302b63, #24243e);
      display: flex;
      align-items: center;
      justify-content: center;
      font-family: 'Orbitron', sans-serif;
      overflow: hidden;
      color: #fff;
    }

    .glass-container {
      background: rgba(255, 255, 255, 0.05);
      border-radius: 20px;
      padding: 40px;
      width: 90%;
      max-width: 700px;
      text-align: center;
      box-shadow: 0 0 30px rgba(0, 255, 255, 0.3);
      backdrop-filter: blur(15px);
      border: 2px solid rgba(255, 255, 255, 0.1);
      position: relative;
      z-index: 2;
    }

    h1 {
      font-size: 3em;
      color: #0ff;
      text-shadow: 0 0 10px #0ff, 0 0 20px #0ff;
    }

    .typing {
      margin-top: 20px;
      font-size: 1.3em;
      color: #fff;
      animation: blink 1s step-end infinite;
    }

    @keyframes blink {
      50% {
        opacity: 0.6;
      }
    }

    .glow-btn {
      margin-top: 30px;
      display: inline-block;
      padding: 15px 30px;
      background: rgba(0, 255, 255, 0.1);
      border: 1px solid #0ff;
      border-radius: 50px;
      color: #0ff;
      font-size: 1em;
      cursor: pointer;
      text-decoration: none;
      box-shadow: 0 0 10px #0ff, 0 0 30px #0ff;
      transition: all 0.3s ease;
    }

    .glow-btn:hover {
      background: #0ff;
      color: #111;
      box-shadow: 0 0 30px #0ff, 0 0 60px #0ff;
    }

    .background-animation {
      position: absolute;
      width: 100%;
      height: 100%;
      top: 0; left: 0;
      overflow: hidden;
      z-index: 0;
    }

    .circle {
      position: absolute;
      border-radius: 50%;
      background: rgba(0, 255, 255, 0.2);
      box-shadow: 0 0 20px #0ff, 0 0 40px #0ff;
      animation: float 10s infinite ease-in-out;
    }

    @keyframes float {
      0% {
        transform: translateY(0) scale(1);
        opacity: 0.6;
      }
      50% {
        transform: translateY(-100px) scale(1.2);
        opacity: 1;
      }
      100% {
        transform: translateY(0) scale(1);
        opacity: 0.6;
      }
    }

    .footer {
      margin-top: 30px;
      font-size: 0.9em;
      opacity: 0.6;
    }
  </style>
</head>
<body>

  <div class="background-animation">
    <div class="circle" style="width: 80px; height: 80px; top: 20%; left: 10%; animation-delay: 0s;"></div>
    <div class="circle" style="width: 120px; height: 120px; top: 60%; left: 80%; animation-delay: 2s;"></div>
    <div class="circle" style="width: 60px; height: 60px; top: 40%; left: 50%; animation-delay: 4s;"></div>
  </div>

  <div class="glass-container">
    <h1>AI Hub Africa</h1>
    <div class="typing" id="typing-text">Connecting Brains Across Africa...</div>
    <a href="#" class="glow-btn">Stay Notified</a>
    <div class="footer">© 2025 AI Hub Africa. All rights reserved.</div>
  </div>

  <script>
    const phrases = [
      "Connecting Brains Across Africa...",
      "Revolutionizing AI in Africa...",
      "Smart Ideas. Smarter Futures.",
      "Launching Soon... Buckle Up!"
    ];

    let currentPhrase = 0;
    let currentChar = 0;
    const typingEl = document.getElementById("typing-text");

    function typePhrase() {
      if (currentChar < phrases[currentPhrase].length) {
        typingEl.textContent += phrases[currentPhrase].charAt(currentChar);
        currentChar++;
        setTimeout(typePhrase, 80);
      } else {
        setTimeout(erasePhrase, 2000);
      }
    }

    function erasePhrase() {
      if (currentChar > 0) {
        typingEl.textContent = phrases[currentPhrase].substring(0, currentChar - 1);
        currentChar--;
        setTimeout(erasePhrase, 40);
      } else {
        currentPhrase = (currentPhrase + 1) % phrases.length;
        setTimeout(typePhrase, 500);
      }
    }

    typePhrase();
  </script>

</body>
</html>
