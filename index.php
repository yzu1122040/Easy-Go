<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />

  <title>Main page</title>
  <style>
    body {
      margin: 0;
      background: linear-gradient(to bottom, #f7f8f8, #e6e6e6);
      font-family: sans-serif;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      min-height: 100vh;
      overflow-x: hidden;
    }

    .content-box {
      background: rgba(255, 251, 243, 0.54);
      /* 半透明白底 */
      backdrop-filter: blur(12px);
      /* 背景模糊 */
      -webkit-backdrop-filter: blur(12px);
      /* Safari 相容 */
      border-radius: 20px;
      padding: 30px;
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
      max-width: 800px;
      width: 90%;
      margin: auto;
      text-align: center;
      z-index: 8;
    }


    h1 {
      font-size: 2.2em;
      color: #678d87;
      margin-bottom: 20px;
      text-align: center;
      z-index: 5;
    }

    .grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
      gap: 20px;
      width: 90%;
      max-width: 800px;
      padding: 20px;
    }

    .card {
      background-color: white;
      border-radius: 15px;
      padding: 20px;
      text-align: center;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
      cursor: pointer;
      transition: transform 0.2s, box-shadow 0.2s;
      z-index: 5;
    }

    .card:hover {
      transform: translateY(-5px);
      box-shadow: 0 6px 14px rgba(0, 0, 0, 0.15);
    }

    .card h3 {
      color: #f77d4f;
      margin-bottom: 10px;
    }

    .card p {
      font-size: 0.95em;
      color: #555;
    }

    .footer {
      margin-top: 30px;
      font-size: 0.9em;
      color: #666;
    }

    .footer a {
      color: #678d87;
      text-decoration: none;
    }

    .footer a:hover {
      text-decoration: underline;
    }

    .prompt-text {
      position: absolute;
      top: 45%;
      /* ⬅️ 原本是 30%，這裡往上提 */
      left: 90%;
      transform: translate(-50%, -50%);
      font-size: 15em;
      color: white;
      opacity: 0;
      transition: opacity 0.6s ease;
      z-index: 99;
      pointer-events: none;
      color: rgba(255, 255, 255, 0.65);
      ;
    }

    .prompt-img {
      position: absolute;
      top: 10dvh;
      left: 40dvh;
      transform: translate(-50%, 50%) rotate(-35deg);
      opacity: 0;
      transition: opacity 1.2s ease;
      z-index: 10;
      pointer-events: none;
      height: 12dvh;
      /* 可依需要調整圖片大小 */
      filter: drop-shadow(2px 2px 4px rgba(0, 0, 0, 0.3));
    }

    .sidebar {
      position: fixed;
      top: 0;
      right: -350px;
      width: 350px;
      height: 100%;
      background-color: #fff;
      box-shadow: -2px 0 5px rgba(0, 0, 0, 0.3);
      padding: 20px;
      transition: right 0.3s ease;
      overflow-y: auto;
      z-index: 1000;
    }

    .sidebar.open {
      right: 0;
    }

    .message {
      background: #f4f4f4;
      padding: 10px;
      margin-bottom: 10px;
      border-radius: 8px;
    }

    .message .reply {
      margin-left: 10px;
      padding-left: 10px;
      border-left: 2px solid #ccc;
      margin-top: 5px;
    }

    .message button {
      margin-left: 5px;
      font-size: 0.8em;
    }

    .sidebar input,
    .sidebar textarea {
      width: 100%;
      margin-top: 10px;
      padding: 8px;
      font-size: 1em;
    }

    .sidebar button {
      margin-top: 10px;
      background: #f77d4f;
      color: white;
      border: none;
      padding: 10px;
      border-radius: 5px;
      cursor: pointer;
    }

    .enter-map-hint {
      position: fixed;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
      font-size: 2.5em;
      color: white;
      opacity: 0;
      transition: opacity 0.4s;
      pointer-events: none;
      z-index: 5;
      text-shadow: 2px 2px 6px rgba(0, 0, 0, 0.5);
    }

    .background {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: url('photo/indeximage.png') center/cover no-repeat;
      filter: blur(5px) brightness(0.8);
      transition: filter 0.5s ease;
      z-index: 0;
    }


    .background-hover-area {
      position: fixed;
      top: 0;
      left: 0;
      width: 100vw;
      height: 100vh;
      z-index: 2;
      cursor: pointer;
    }

    .overlay-dark {
      position: fixed;
      top: 0;
      left: 0;
      width: 100vw;
      height: 100vh;
      background-color: rgba(125, 124, 124, 0.47);
      opacity: 0;
      transition: opacity 0.4s;
      z-index: 3;
      pointer-events: none;
    }

    .map-text {
      position: fixed;
      top: 52%;
      left: 50%;
      transform: translate(-50%, -50%);
      font-size: 3em;
      color: white;
      opacity: 0;
      transition: opacity 0.4s;
      z-index: 4;
      pointer-events: none;
      text-shadow: 2px 2px 6px rgba(0, 0, 0, 0.4);
    }

    .background-hover-area:hover~.overlay-dark,
    .background-hover-area:hover~.map-text {
      opacity: 1;

    }

    .background-hover-area:hover~.prompt-text {
      opacity: 1;
    }

    .background-hover-area:hover~.prompt-img {
      opacity: 1;
    }

    .sidebar button {
      margin-top: 10px;
      background: #f77d4f;
      color: white;
      border: none;
      padding: 10px;
      border-radius: 5px;
      cursor: pointer;
    }

    .sidebar textarea {
      width: 100%;
      margin-top: 10px;
      padding: 8px;
      font-size: 1em;
    }

    .sidebar.sidebar-hidden {
      display: none;
      /* 隱藏不佔位 */
    }
  </style>
</head>

<body>
  <div class="background"></div>
  <div class="background-hover-area" onclick="location.href='map.php'"></div>
  <div class="overlay-dark"></div>
  <div class="prompt-text">》</div>
  <img src="./photo/Easy Go(小).png" class="prompt-img" alt="Easy GO!">
  <div class="content-box">
    <h1>無障礙生活，從 Easy Go 開始！</h1>
    <div class="grid">
      <div class="card" onclick="location.href='tutorial.html'">
        <h3>如何使用</h3>
        <p>快速了解 Easy Go 的使用方式</p>
      </div>
      <div class="card" onclick="toggleSidebar()">
        <h3>留言牆</h3>
        <p>歡迎留言分享你的建議與回饋</p>
      </div>
    </div>
    <div class="footer">
      Powered by Easy Go 團隊｜<a href="aboutus.html">關於我們</a>
    </div>
  </div>

  <div class="footer">
    <span>Powered by Easy Go 團隊｜<a href="aboutus.html">關於我們</a></span>
  </div>
  </div>
  <div id="sidebar" class="sidebar sidebar-hidden">
    <h3>留言牆</h3>
    <div id="messageList"></div>
    <textarea id="newMessage" placeholder="輸入留言..."></textarea>
    <button onclick="addMessage()">新增留言</button>
  </div>



  <script>
    const sidebar = document.getElementById('sidebar');
    let messages = [];

    function toggleSidebar() {
      if (sidebar.classList.contains('open')) {
        sidebar.classList.remove('open');
        setTimeout(() => {
          sidebar.classList.add('sidebar-hidden');
        }, 300);
      } else {
        sidebar.classList.remove('sidebar-hidden');
        setTimeout(() => {
          sidebar.classList.add('open');
        }, 10);
      }
    }

    function getTimeString() {
      const now = new Date();
      return now.toLocaleString(); // 顯示本地時間
    }




    function addMessage() {
      const text = document.getElementById('newMessage').value.trim();
      if (!text) return alert("請輸入留言");

      fetch('message.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `text=${encodeURIComponent(text)}&name=匿名`
      })
        .then(res => res.json())
        .then(data => {
          if (data.success) {
            document.getElementById('newMessage').value = '';  // 清空留言框
            loadMessages();  // 重新載入留言
          } else {
            alert(data.message);  // 顯示錯誤訊息
          }
        });
    }

    function loadMessages() {
      fetch('message.php')
        .then(res => res.json())
        .then(data => {
          const list = document.getElementById('messageList');
          list.innerHTML = '';
          data.forEach(msg => {
            const div = document.createElement('div');
            div.className = 'message';
            div.innerHTML = `
            <div>${msg.text}</div>
            <div style="font-size: 0.8em; color: gray;">留言時間：${msg.created_at}</div>
            <button onclick="deleteMessage(${msg.id})">刪除</button>
            <button onclick="toggleReplyInput(${msg.id})">回覆</button>

            <div id="replySection-${msg.id}" style="display:none;">
              <textarea id="replyInput-${msg.id}" placeholder="輸入回覆..."></textarea>
              <button onclick="submitReply(${msg.id})">送出回覆</button>
            </div>
<div class="replies">
  ${msg.replies.map(reply => `
    <div class="reply">
      <div>${reply.text}</div>
      <div style="font-size: 0.75em; color: gray;">回覆時間：${reply.created_at}</div>
    </div>
  `).join('')}
</div>

          `;
            list.appendChild(div);
          });
        });
    }




    function toggleReplyInput(messageId) {
      const replyDiv = document.getElementById(`replySection-${messageId}`);
      replyDiv.style.display = replyDiv.style.display === 'none' ? 'block' : 'none';
    }



    function deleteMessage(messageId) {
      fetch('message.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `delete_id=${messageId}`
      })
        .then(res => res.json())
        .then(data => {
          if (data.success) {
            loadMessages();  // 重新載入留言
          } else {
            alert(data.message);  // 顯示錯誤訊息
          }
        });
    }


    function toggleReplyInput(messageId) {
      const replyDiv = document.getElementById(`replySection-${messageId}`);
      replyDiv.style.display = replyDiv.style.display === 'none' ? 'block' : 'none';
    }

    // 新增回覆
    function submitReply(messageId) {
      const replyText = document.getElementById(`replyInput-${messageId}`).value.trim();
      if (!replyText) return alert("請輸入回覆");

      fetch('message.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `reply_text=${encodeURIComponent(replyText)}&message_id=${messageId}`
      })
        .then(res => res.json())
        .then(data => {
          if (data.success) {
            loadMessages();  // 重新載入留言
          } else {
            alert(data.message);  // 顯示錯誤訊息
          }
        });
    }

    // 頁面載入時顯示留言
    window.onload = loadMessages;

  </script>



</body>

</html>