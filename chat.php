<?php
session_start();
include 'database.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['user_name'];

$sessions_sql = "SELECT cs.*, COUNT(m.message_id) as msg_count, MAX(m.sent_at) as last_msg
                 FROM ChatSessions cs
                 LEFT JOIN Messages m ON cs.session_id = m.session_id
                 WHERE cs.user_id = $user_id
                 GROUP BY cs.session_id
                 ORDER BY cs.started_at DESC";
$sessions_result = mysqli_query($conn, $sessions_sql);
$sessions_data = [];
while ($s = mysqli_fetch_assoc($sessions_result)) {
    $sessions_data[] = $s;
}
?>
<!DOCTYPE html>
<html>
<head>
<title>AI Chat History</title>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet"/>
<style>
* { box-sizing: border-box; margin: 0; padding: 0; }
body { font-family: 'DM Sans', sans-serif; background: #111; color: #f0f0f0; display: flex; height: 100vh; overflow: hidden; }

.sidebar { width: 300px; background: #0d0d0d; display: flex; flex-direction: column; border-right: 1px solid #222; flex-shrink: 0; }
.sidebar-header { padding: 20px 16px; display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #222; }
.sidebar-header h2 { font-size: 17px; font-weight: 600; }
.new-btn { background: transparent; border: 1px solid #333; color: #fff; border-radius: 8px; width: 30px; height: 30px; font-size: 18px; cursor: pointer; display: flex; align-items: center; justify-content: center; }
.new-btn:hover { background: #222; }

.search-wrap { padding: 10px 12px; border-bottom: 1px solid #222; }
.search-wrap input { width: 100%; padding: 8px 12px 8px 32px; background: #1a1a1a; border: 1px solid #222; border-radius: 8px; color: #fff; font-size: 13px; font-family: 'DM Sans', sans-serif; background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='14' height='14' fill='none' stroke='%23555' stroke-width='2' viewBox='0 0 24 24'%3E%3Ccircle cx='11' cy='11' r='8'/%3E%3Cpath d='M21 21l-4.35-4.35'/%3E%3C/svg%3E"); background-repeat: no-repeat; background-position: 10px center; }
.search-wrap input::placeholder { color: #555; }
.search-wrap input:focus { outline: none; border-color: #444; }

.nav-links { padding: 8px; border-bottom: 1px solid #222; display: flex; flex-direction: column; gap: 2px; }
.nav-link { padding: 8px 12px; border-radius: 8px; color: #666; text-decoration: none; font-size: 13px; display: flex; align-items: center; gap: 8px; }
.nav-link:hover { background: #1a1a1a; color: #fff; }

.sessions { flex: 1; overflow-y: auto; padding: 8px 0; }
.sessions::-webkit-scrollbar { width: 3px; }
.sessions::-webkit-scrollbar-thumb { background: #333; border-radius: 4px; }

.session-item { padding: 12px 16px; cursor: pointer; border-left: 3px solid transparent; transition: all 0.15s; }
.session-item:hover { background: #161616; }
.session-item.active { background: #1a0d1f; border-left-color: #c850c0; }
.session-top { display: flex; justify-content: space-between; align-items: center; margin-bottom: 4px; }
.session-title { font-size: 13px; font-weight: 500; color: #e0e0e0; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 180px; }
.session-date { font-size: 10px; color: #555; }
.session-preview { font-size: 12px; color: #555; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; margin-bottom: 4px; }
.session-meta { font-size: 11px; color: #444; }

.search-results { padding: 8px 12px; display: none; }
.search-result-item { padding: 8px 10px; border-radius: 8px; cursor: pointer; border-left: 2px solid #c850c0; margin-bottom: 6px; background: #1a0d1f; }
.search-result-item:hover { background: #220d2a; }
.search-result-text { font-size: 12px; color: #ccc; margin-bottom: 3px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.search-result-session { font-size: 11px; color: #555; }
.search-no-results { font-size: 12px; color: #444; text-align: center; padding: 12px; }

.chat-main { flex: 1; display: flex; flex-direction: column; background: #111; }
.chat-header { padding: 14px 24px; border-bottom: 1px solid #222; display: flex; justify-content: space-between; align-items: center; background: #111; }
.chat-header-left h3 { font-size: 17px; font-weight: 600; }
.chat-header-left p { font-size: 12px; color: #555; margin-top: 2px; }
.header-actions { display: flex; gap: 8px; align-items: center; }
.icon-btn { background: transparent; border: 1px solid #222; color: #666; border-radius: 8px; width: 32px; height: 32px; cursor: pointer; font-size: 14px; display: flex; align-items: center; justify-content: center; }
.icon-btn:hover { background: #1a1a1a; color: #fff; }
.logout-btn { background: transparent; border: 1px solid #333; color: #777; padding: 6px 14px; border-radius: 8px; cursor: pointer; font-size: 12px; }
.logout-btn:hover { background: #1a1a1a; color: #fff; }

.messages { flex: 1; overflow-y: auto; padding: 24px 60px; display: flex; flex-direction: column; gap: 20px; background: #111; }
.messages::-webkit-scrollbar { width: 3px; }
.messages::-webkit-scrollbar-thumb { background: #222; border-radius: 4px; }

.msg-row { display: flex; gap: 10px; max-width: 72%; }
.msg-row.user { align-self: flex-end; flex-direction: row-reverse; }
.msg-row.ai { align-self: flex-start; }

.avatar { width: 32px; height: 32px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 14px; flex-shrink: 0; align-self: flex-end; }
.avatar.u { background: linear-gradient(135deg, #c850c0, #4158d0); }
.avatar.a { background: #1e1e1e; border: 1px solid #2a2a2a; }

.bubble-wrap { display: flex; flex-direction: column; }
.msg-row.user .bubble-wrap { align-items: flex-end; }

.bubble { padding: 11px 16px; border-radius: 18px; font-size: 14px; line-height: 1.6; }
.bubble.user { background: linear-gradient(135deg, #c850c0, #4158d0); color: #fff; border-bottom-right-radius: 4px; }
.bubble.ai { background: #1e1e1e; border: 1px solid #2a2a2a; color: #e0e0e0; border-bottom-left-radius: 4px; }
.msg-time { font-size: 10px; color: #444; margin-top: 4px; }

.input-area { padding: 14px 24px 18px; border-top: 1px solid #222; background: #111; }
.input-row { display: flex; gap: 10px; align-items: flex-end; background: #1a1a1a; border: 1px solid #222; border-radius: 14px; padding: 10px 14px; }
.input-row:focus-within { border-color: #333; }
.input-area textarea { flex: 1; background: transparent; border: none; outline: none; resize: none; font-family: 'DM Sans', sans-serif; font-size: 14px; color: #f0f0f0; line-height: 1.5; max-height: 120px; min-height: 22px; }
.input-area textarea::placeholder { color: #444; }
.send-btn { background: linear-gradient(135deg, #c850c0, #4158d0); border: none; border-radius: 10px; color: #fff; width: 36px; height: 36px; cursor: pointer; font-size: 16px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
.send-btn:hover { opacity: 0.85; }
.input-hint { font-size: 11px; color: #444; text-align: center; margin-top: 8px; }

.empty { flex: 1; display: flex; flex-direction: column; align-items: center; justify-content: center; color: #333; gap: 12px; }
.empty span { font-size: 48px; }
.empty h3 { font-size: 16px; color: #444; font-weight: 500; }
.empty p { font-size: 13px; color: #333; }

.typing { display: flex; gap: 4px; align-items: center; padding: 12px 16px; }
.typing span { width: 6px; height: 6px; background: #555; border-radius: 50%; animation: bounce 1s infinite; }
.typing span:nth-child(2) { animation-delay: 0.15s; }
.typing span:nth-child(3) { animation-delay: 0.3s; }
@keyframes bounce { 0%,60%,100%{transform:translateY(0)} 30%{transform:translateY(-6px)} }
</style>
</head>
<body>

<div class="sidebar">
    <div class="sidebar-header">
        <h2>Chat History</h2>
        <button class="new-btn" onclick="newChat()" title="New Chat">+</button>
    </div>
    <div class="search-wrap">
        <input type="text" id="searchInput" placeholder="Search conversations..." oninput="filterSessions(this.value)"/>
    </div>
    <div class="search-results" id="searchResults"></div>
    <div class="nav-links">
        <a href="books.php" class="nav-link">📚 Books</a>
        <a href="analysis.php" class="nav-link">📊 AI Analysis</a>
        <a href="faq.php" class="nav-link">❓ FAQ</a>
    </div>
    <div class="sessions" id="sessionsList">
        <?php foreach ($sessions_data as $s): ?>
        <div class="session-item" onclick="loadSession(<?= $s['session_id'] ?>, '<?= htmlspecialchars($s['title']) ?>', <?= $s['msg_count'] ?>)" data-title="<?= strtolower(htmlspecialchars($s['title'])) ?>">
            <div class="session-top">
                <div class="session-title">💬 <?= htmlspecialchars($s['title']) ?></div>
                <div class="session-date"><?= date('n/j/Y', strtotime($s['started_at'])) ?></div>
            </div>
            <div class="session-preview">Click to open conversation</div>
            <div class="session-meta"><?= $s['msg_count'] ?> messages</div>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<div class="chat-main">
    <div class="chat-header">
        <div class="chat-header-left">
            <h3 id="chatTitle">AI Chat History System</h3>
            <p id="chatMeta">Welcome, <?= htmlspecialchars($user_name) ?>! Select a chat or start a new one.</p>
        </div>
        <div class="header-actions">
            <button class="icon-btn" title="Books" onclick="window.location='books.php'">📚</button>
            <button class="icon-btn" title="Analysis" onclick="window.location='analysis.php'">📊</button>
            <button class="icon-btn" title="FAQ" onclick="window.location='faq.php'">❓</button>
            <button class="logout-btn" onclick="window.location='logout.php'">Logout</button>
        </div>
    </div>

    <div class="messages" id="messagesArea">
        <div class="empty">
            <span>💬</span>
            <h3>No chat selected</h3>
            <p>Choose a conversation or click + to start a new one</p>
        </div>
    </div>

    <div class="input-area">
        <div class="input-row">
            <textarea id="msgInput" rows="1" placeholder="Type your message..." oninput="autoResize(this)"></textarea>
            <button class="send-btn" onclick="sendMessage()">&#10148;</button>
        </div>
        <div class="input-hint">Enter to send &nbsp;·&nbsp; Shift+Enter for new line</div>
    </div>
</div>

<script>
let currentSessionId = null;

function autoResize(el) {
    el.style.height = 'auto';
    el.style.height = Math.min(el.scrollHeight, 120) + 'px';
}

function newChat() {
    const title = prompt("Enter a title for this chat:");
    if (!title) return;
    fetch('new_session.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: 'title=' + encodeURIComponent(title)
    })
    .then(r => r.json())
    .then(data => {
        currentSessionId = data.session_id;
        location.reload();
    })
    .catch(err => console.log(err));
}

function loadSession(id, title, count) {
    currentSessionId = id;
    document.getElementById('chatTitle').textContent = title;
    document.getElementById('chatMeta').textContent = count + ' messages';
    document.querySelectorAll('.session-item').forEach(el => el.classList.remove('active'));
    event.currentTarget.classList.add('active');

    fetch('get_messages.php?session_id=' + id)
    .then(r => r.json())
    .then(messages => {
        const area = document.getElementById('messagesArea');
        if (messages.length === 0) {
            area.innerHTML = '<div class="empty"><span>💬</span><h3>No messages yet</h3><p>Start typing below!</p></div>';
        } else {
            area.innerHTML = '';
            messages.forEach(m => appendMessage(m.sender, m.message_text, m.sent_at));
        }
        area.scrollTop = area.scrollHeight;
    });
}

function appendMessage(sender, text, time) {
    const area = document.getElementById('messagesArea');
    const isUser = sender === 'user';
    const div = document.createElement('div');
    div.className = 'msg-row ' + sender;
    div.innerHTML = `
        <div class="avatar ${isUser ? 'u' : 'a'}">${isUser ? '👤' : '🤖'}</div>
        <div class="bubble-wrap">
            <div class="bubble ${sender}">${text}</div>
            <div class="msg-time">${time}</div>
        </div>`;
    area.appendChild(div);
    area.scrollTop = area.scrollHeight;
}

function showTyping() {
    const area = document.getElementById('messagesArea');
    const div = document.createElement('div');
    div.className = 'msg-row ai';
    div.id = 'typingIndicator';
    div.innerHTML = `<div class="avatar a">🤖</div><div class="bubble-wrap"><div class="bubble ai"><div class="typing"><span></span><span></span><span></span></div></div></div>`;
    area.appendChild(div);
    area.scrollTop = area.scrollHeight;
}

function removeTyping() {
    const t = document.getElementById('typingIndicator');
    if (t) t.remove();
}

function sendMessage() {
    if (!currentSessionId) { alert("Please start or select a chat first!"); return; }
    const input = document.getElementById('msgInput');
    const text = input.value.trim();
    if (!text) return;
    input.value = '';
    input.style.height = 'auto';

    appendMessage('user', text, 'Just now');
    showTyping();

    fetch('send_message.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: 'session_id=' + currentSessionId + '&message=' + encodeURIComponent(text)
    })
    .then(r => r.json())
    .then(data => {
        setTimeout(() => {
            removeTyping();
            appendMessage('ai', data.ai_reply, 'Just now');
        }, 1000);
    });
}

function filterSessions(query) {
    const searchResults = document.getElementById('searchResults');
    const sessionsList = document.getElementById('sessionsList');

    if (query.length === 0) {
        searchResults.style.display = 'none';
        sessionsList.style.display = 'block';
        return;
    }

    document.querySelectorAll('.session-item').forEach(item => {
        const title = item.getAttribute('data-title');
        item.style.display = title.includes(query.toLowerCase()) ? 'block' : 'none';
    });

    if (query.length >= 2) {
        fetch('search_messages.php?q=' + encodeURIComponent(query))
        .then(r => r.json())
        .then(results => {
            if (results.length > 0) {
                searchResults.style.display = 'block';
                searchResults.innerHTML = '<div style="font-size:11px;color:#555;margin-bottom:6px;text-transform:uppercase;letter-spacing:1px;">Messages found</div>' +
                    results.map(r => `
                        <div class="search-result-item" onclick="loadSession(${r.session_id}, '${r.title}', 0)">
                            <div class="search-result-text">${r.message_text}</div>
                            <div class="search-result-session">📁 ${r.title} · ${r.sent_at}</div>
                        </div>
                    `).join('');
            } else {
                searchResults.style.display = 'block';
                searchResults.innerHTML = '<div class="search-no-results">No messages found</div>';
            }
        });
    }
}

document.getElementById('msgInput').addEventListener('keydown', function(e) {
    if (e.key === 'Enter' && !e.shiftKey) { e.preventDefault(); sendMessage(); }
});
</script>
</body>
</html>