<?php
session_start();
include 'database.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['user_name'];
$book_id = $_GET['book_id'] ?? 0;

// Get book details
$book_sql = "SELECT * FROM Books WHERE book_id = $book_id AND user_id = $user_id";
$book_result = mysqli_query($conn, $book_sql);
$book = mysqli_fetch_assoc($book_result);

if (!$book) {
    header("Location: books.php");
    exit();
}

// Get chat history for this book
$messages_sql = "SELECT * FROM Messages m 
                 JOIN ChatSessions cs ON m.session_id = cs.session_id 
                 WHERE cs.user_id = $user_id AND cs.title = 'Book: " . mysqli_real_escape_string($conn, $book['title']) . "'
                 ORDER BY m.sent_at ASC";
$messages_result = mysqli_query($conn, $messages_sql);
$messages = [];
while ($m = mysqli_fetch_assoc($messages_result)) {
    $messages[] = $m;
}

// Get or create book chat session
$session_check = mysqli_query($conn, "SELECT session_id FROM ChatSessions WHERE user_id = $user_id AND title = 'Book: " . mysqli_real_escape_string($conn, $book['title']) . "' LIMIT 1");
if (mysqli_num_rows($session_check) == 0) {
    mysqli_query($conn, "INSERT INTO ChatSessions (user_id, title) VALUES ($user_id, 'Book: " . mysqli_real_escape_string($conn, $book['title']) . "')");
    $session_id = mysqli_insert_id($conn);
} else {
    $row = mysqli_fetch_assoc($session_check);
    $session_id = $row['session_id'];
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Book Chat - <?= htmlspecialchars($book['title']) ?></title>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet"/>
<style>
html, body { margin: 0; padding: 0; font-family: 'DM Sans', sans-serif; background: #111; color: #fff; display: flex; height: 100vh; overflow: hidden; }

.sidebar { width: 300px; min-width: 300px; background: #0a0a0a; display: flex; flex-direction: column; border-right: 1px solid #2a2a2a; height: 100vh; }
.sidebar-header { padding: 20px 16px; border-bottom: 1px solid #2a2a2a; }
.sidebar-header h2 { font-size: 17px; font-weight: 600; color: #fff; margin: 0 0 4px 0; }
.sidebar-header p { font-size: 12px; color: #888; margin: 0; }
.nav-links { padding: 8px; display: flex; flex-direction: column; gap: 2px; }
.nav-link { padding: 10px 14px; border-radius: 8px; color: #888; text-decoration: none; font-size: 13px; display: flex; align-items: center; gap: 8px; }
.nav-link:hover { background: #222; color: #fff; }
.nav-link.active { background: #2a1a2e; color: #c850c0; }

.book-info { padding: 16px; border-bottom: 1px solid #2a2a2a; background: #1a0d1f; }
.book-info-title { font-size: 14px; font-weight: 600; color: #c850c0; margin-bottom: 4px; }
.book-info-author { font-size: 12px; color: #888; }

.suggested { padding: 12px; flex: 1; overflow-y: auto; }
.suggested-title { font-size: 11px; color: #555; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 8px; }
.suggestion { padding: 8px 12px; background: #1a1a1a; border: 1px solid #2a2a2a; border-radius: 8px; font-size: 12px; color: #aaa; cursor: pointer; margin-bottom: 6px; transition: all 0.15s; }
.suggestion:hover { background: #2a1a2e; color: #c850c0; border-color: #c850c0; }

.main { flex: 1; display: flex; flex-direction: column; overflow: hidden; background: #111; }
.chat-header { padding: 14px 24px; border-bottom: 1px solid #2a2a2a; display: flex; justify-content: space-between; align-items: center; }
.chat-header-left h3 { font-size: 16px; font-weight: 600; color: #fff; margin: 0 0 2px 0; }
.chat-header-left p { font-size: 12px; color: #888; margin: 0; }
.back-btn { background: transparent; border: 1px solid #333; color: #888; padding: 6px 14px; border-radius: 8px; cursor: pointer; font-size: 12px; font-family: 'DM Sans', sans-serif; text-decoration: none; display: inline-block; }
.back-btn:hover { color: #fff; }

.messages { flex: 1; overflow-y: auto; padding: 24px 40px; display: flex; flex-direction: column; gap: 20px; }
.messages::-webkit-scrollbar { width: 3px; }
.messages::-webkit-scrollbar-thumb { background: #222; border-radius: 4px; }

.msg-row { display: flex; gap: 10px; max-width: 75%; }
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

.typing { display: flex; gap: 4px; align-items: center; padding: 12px 16px; }
.typing span { width: 6px; height: 6px; background: #555; border-radius: 50%; animation: bounce 1s infinite; }
.typing span:nth-child(2) { animation-delay: 0.15s; }
.typing span:nth-child(3) { animation-delay: 0.3s; }
@keyframes bounce { 0%,60%,100%{transform:translateY(0)} 30%{transform:translateY(-6px)} }

.empty { flex: 1; display: flex; flex-direction: column; align-items: center; justify-content: center; color: #333; gap: 12px; }
.empty span { font-size: 48px; }
.empty h3 { font-size: 16px; color: #444; font-weight: 500; }
.empty p { font-size: 13px; color: #333; text-align: center; }

.input-area { padding: 14px 24px 18px; border-top: 1px solid #222; background: #111; }
.input-row { display: flex; gap: 10px; align-items: flex-end; background: #1a1a1a; border: 1px solid #222; border-radius: 14px; padding: 10px 14px; }
.input-row:focus-within { border-color: #333; }
.input-area textarea { flex: 1; background: transparent; border: none; outline: none; resize: none; font-family: 'DM Sans', sans-serif; font-size: 14px; color: #f0f0f0; line-height: 1.5; max-height: 120px; min-height: 22px; }
.input-area textarea::placeholder { color: #444; }
.send-btn { background: linear-gradient(135deg, #c850c0, #4158d0); border: none; border-radius: 10px; color: #fff; width: 36px; height: 36px; cursor: pointer; font-size: 16px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
.input-hint { font-size: 11px; color: #444; text-align: center; margin-top: 8px; }
</style>
</head>
<body>

<div class="sidebar">
    <div class="sidebar-header">
        <h2>AI Chat System</h2>
        <p>Welcome, <?= htmlspecialchars($user_name) ?>!</p>
    </div>
    <div class="nav-links">
        <a href="chat.php" class="nav-link">💬 Chat</a>
        <a href="books.php" class="nav-link active">📚 Books</a>
        <a href="analysis.php" class="nav-link">📊 AI Analysis</a>
        <a href="faq.php" class="nav-link">❓ FAQ</a>
    </div>
    <div class="book-info">
        <div class="book-info-title">📖 <?= htmlspecialchars($book['title']) ?></div>
        <div class="book-info-author">by <?= htmlspecialchars($book['author']) ?></div>
    </div>
    <div class="suggested">
        <div class="suggested-title">Suggested Questions</div>
        <div class="suggestion" onclick="askQuestion('What is the main theme of this book?')">What is the main theme of this book?</div>
        <div class="suggestion" onclick="askQuestion('Who are the main characters?')">Who are the main characters?</div>
        <div class="suggestion" onclick="askQuestion('What are the forty rules of love?')">What are the forty rules of love?</div>
        <div class="suggestion" onclick="askQuestion('Who is Shams of Tabriz?')">Who is Shams of Tabriz?</div>
        <div class="suggestion" onclick="askQuestion('What is the story about?')">What is the story about?</div>
        <div class="suggestion" onclick="askQuestion('What lessons can we learn from this book?')">What lessons can we learn?</div>
    </div>
</div>

<div class="main">
    <div class="chat-header">
        <div class="chat-header-left">
            <h3>💬 Chat about: <?= htmlspecialchars($book['title']) ?></h3>
            <p>Ask anything about this book — the AI will answer from the book content</p>
        </div>
        <a href="books.php" class="back-btn">← Back to Books</a>
    </div>

    <div class="messages" id="messagesArea">
        <?php if (empty($messages)): ?>
        <div class="empty">
            <span>📖</span>
            <h3>Start asking about the book!</h3>
            <p>Ask questions about characters, themes,<br>plot, or lessons from the book</p>
        </div>
        <?php else: ?>
        <?php foreach ($messages as $m): ?>
        <div class="msg-row <?= $m['sender'] ?>">
            <div class="avatar <?= $m['sender'] == 'user' ? 'u' : 'a' ?>"><?= $m['sender'] == 'user' ? '👤' : '📖' ?></div>
            <div class="bubble-wrap">
                <div class="bubble <?= $m['sender'] ?>"><?= htmlspecialchars($m['message_text']) ?></div>
                <div class="msg-time"><?= $m['sent_at'] ?></div>
            </div>
        </div>
        <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <div class="input-area">
        <div class="input-row">
            <textarea id="msgInput" rows="1" placeholder="Ask anything about <?= htmlspecialchars($book['title']) ?>..." oninput="autoResize(this)"></textarea>
            <button class="send-btn" onclick="sendMessage()">&#10148;</button>
        </div>
        <div class="input-hint">Enter to send &nbsp;·&nbsp; Shift+Enter for new line</div>
    </div>
</div>

<script>
const bookId = <?= $book_id ?>;
const sessionId = <?= $session_id ?>;
const bookTitle = <?= json_encode($book['title']) ?>;
const bookContent = <?= json_encode(substr($book['content'], 0, 3000)) ?>;

function autoResize(el) {
    el.style.height = 'auto';
    el.style.height = Math.min(el.scrollHeight, 120) + 'px';
}

function askQuestion(q) {
    document.getElementById('msgInput').value = q;
    sendMessage();
}

function appendMessage(sender, text, time) {
    const area = document.getElementById('messagesArea');
    const empty = area.querySelector('.empty');
    if (empty) empty.remove();
    
    const div = document.createElement('div');
    div.className = 'msg-row ' + sender;
    const isUser = sender === 'user';
    div.innerHTML = `
        <div class="avatar ${isUser ? 'u' : 'a'}">${isUser ? '👤' : '📖'}</div>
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
    div.innerHTML = `<div class="avatar a">📖</div><div class="bubble-wrap"><div class="bubble ai"><div class="typing"><span></span><span></span><span></span></div></div></div>`;
    area.appendChild(div);
    area.scrollTop = area.scrollHeight;
}

function removeTyping() {
    const t = document.getElementById('typingIndicator');
    if (t) t.remove();
}

function sendMessage() {
    const input = document.getElementById('msgInput');
    const text = input.value.trim();
    if (!text) return;
    input.value = '';
    input.style.height = 'auto';

    appendMessage('user', text, 'Just now');
    showTyping();

    fetch('book_send_message.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: 'session_id=' + sessionId + '&message=' + encodeURIComponent(text) + '&book_id=' + bookId
    })
    .then(r => r.json())
    .then(data => {
        setTimeout(() => {
            removeTyping();
            appendMessage('ai', data.ai_reply, 'Just now');
        }, 1000);
    });
}

document.getElementById('msgInput').addEventListener('keydown', function(e) {
    if (e.key === 'Enter' && !e.shiftKey) { e.preventDefault(); sendMessage(); }
});

// Scroll to bottom
const area = document.getElementById('messagesArea');
area.scrollTop = area.scrollHeight;
</script>
</body>
</html>