<?php
session_start();
include 'database.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['user_name'];

$messages_sql = "SELECT m.message_text, cs.title, cs.session_id FROM Messages m 
                 JOIN ChatSessions cs ON m.session_id = cs.session_id 
                 WHERE cs.user_id = $user_id AND m.sender = 'user'
                 ORDER BY m.sent_at DESC";
$messages_result = mysqli_query($conn, $messages_sql);

$questions = [];
while ($m = mysqli_fetch_assoc($messages_result)) {
    $text = $m['message_text'];
    if (strpos($text, '?') !== false || 
        stripos($text, 'how') !== false || 
        stripos($text, 'what') !== false || 
        stripos($text, 'why') !== false || 
        stripos($text, 'when') !== false || 
        stripos($text, 'where') !== false || 
        stripos($text, 'who') !== false) {
        $questions[] = $m;
    }
}

function generateAnswer($question) {
    $q = strtolower($question);
    if (stripos($q, 'how are you') !== false)
        return "I am an AI assistant, always ready to help you!";
    if (stripos($q, 'machine learning') !== false)
        return "Machine learning is a branch of AI where algorithms learn from data to make predictions without being explicitly programmed.";
    if (stripos($q, 'database') !== false)
        return "A database is an organized collection of structured data. MySQL uses tables, rows and columns to store and manage data efficiently.";
    if (stripos($q, 'python') !== false)
        return "Python is a beginner-friendly programming language widely used in web development, data science, AI, and automation.";
    if (stripos($q, 'what is') !== false || stripos($q, 'what are') !== false) {
        $topic = str_ireplace(['what is', 'what are', '?'], '', $question);
        return "\"$topic\" is an important concept detected in your conversations. Check your chat history for detailed AI responses.";
    }
    if (stripos($q, 'how to') !== false || stripos($q, 'how do') !== false)
        return "Step by step: 1) Understand the problem. 2) Break into smaller tasks. 3) Research each part. 4) Practice and test your solution.";
    if (stripos($q, 'why') !== false)
        return "The reason is related to the context of your conversation. Review related chat sessions for a full explanation.";
    if (stripos($q, 'when') !== false)
        return "Timing depends on the specific context. Check the relevant chat session for a time-specific answer.";
    if (stripos($q, 'where') !== false)
        return "The location you are asking about can be found in your previous chat sessions.";
    if (stripos($q, 'who') !== false)
        return "This question relates to a person or entity mentioned in your chats.";
    $words = explode(' ', $question);
    $topic = implode(' ', array_slice($words, 0, 5));
    return "Your question about \"$topic\" has been saved and analyzed by the AI system.";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>FAQ</title>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet"/>
<style>
html, body {
    margin: 0;
    padding: 0;
    font-family: 'DM Sans', sans-serif;
    background: #111111;
    color: #ffffff;
    display: flex;
    height: 100vh;
    overflow: hidden;
}

.sidebar {
    width: 300px;
    min-width: 300px;
    background: #0a0a0a;
    display: flex;
    flex-direction: column;
    border-right: 1px solid #2a2a2a;
    height: 100vh;
}

.sidebar-header {
    padding: 20px 16px;
    border-bottom: 1px solid #2a2a2a;
}

.sidebar-header h2 {
    font-size: 17px;
    font-weight: 600;
    color: #ffffff;
    margin: 0 0 4px 0;
}

.sidebar-header p {
    font-size: 12px;
    color: #888;
    margin: 0;
}

.nav-links {
    padding: 8px;
    display: flex;
    flex-direction: column;
    gap: 2px;
}

.nav-link {
    padding: 10px 14px;
    border-radius: 8px;
    color: #888;
    text-decoration: none;
    font-size: 13px;
    display: flex;
    align-items: center;
    gap: 8px;
}

.nav-link:hover { background: #222; color: #fff; }
.nav-link.active { background: #2a1a2e; color: #c850c0; }

.main {
    flex: 1;
    display: flex;
    flex-direction: column;
    overflow: hidden;
    background: #111;
}

.top-bar {
    padding: 14px 24px;
    border-bottom: 1px solid #2a2a2a;
    display: flex;
    justify-content: space-between;
    align-items: center;
    background: #111;
}

.top-bar h2 {
    font-size: 18px;
    font-weight: 600;
    color: #fff;
    margin: 0;
}

.logout-btn {
    background: transparent;
    border: 1px solid #333;
    color: #888;
    padding: 6px 14px;
    border-radius: 8px;
    cursor: pointer;
    font-size: 12px;
    font-family: 'DM Sans', sans-serif;
}

.content {
    flex: 1;
    overflow-y: auto;
    padding: 24px;
    display: flex;
    flex-direction: column;
    gap: 12px;
    background: #111;
}

.stats-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 12px;
    margin-bottom: 8px;
}

.stat-card {
    background: #1e1e1e;
    border: 1px solid #2a2a2a;
    border-radius: 12px;
    padding: 20px;
    text-align: center;
}

.stat-num {
    font-size: 32px;
    font-weight: 700;
    background: linear-gradient(135deg, #c850c0, #4158d0);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    display: block;
}

.stat-label {
    font-size: 12px;
    color: #888;
    margin-top: 4px;
    display: block;
}

.faq-card {
    background: #1e1e1e;
    border: 1px solid #2a2a2a;
    border-radius: 12px;
    overflow: visible;;
}

.faq-card:hover {
    border-color: #c850c0;
}

.faq-question {
    padding: 16px 18px;
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 12px;
    background: #1e1e1e;
}

.faq-question:hover {
    background: #252525;
}

.q-icon {
    width: 32px;
    height: 32px;
    min-width: 32px;
    background: linear-gradient(135deg, #c850c0, #4158d0);
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 14px;
    font-weight: 700;
    color: #fff;
}

.faq-texts {
    flex: 1;
    min-width: 0;
}

.faq-q-text {
    font-size: 14px;
    font-weight: 500;
    color: #ffffff;
    display: block;
    margin-bottom: 4px;
}

.faq-session {
    font-size: 11px;
    color: #666;
    display: block;
}

.faq-arrow {
    color: #c850c0;
    font-size: 14px;
    min-width: 16px;
    transition: transform 0.3s;
}

.faq-answer {
    max-height: 0;
    overflow: hidden;
    transition: max-height 0.3s ease;
    background: #161616;
}

.faq-answer.open {
    max-height: 300px;
}

.faq-answer-inner {
    padding: 16px 18px;
    border-top: 1px solid #2a2a2a;
    display: flex;
    gap: 12px;
    align-items: flex-start;
}

.a-icon {
    font-size: 18px;
    min-width: 24px;
}

.answer-text {
    font-size: 13px;
    color: #cccccc;
    line-height: 1.7;
}

.empty-state {
    text-align: center;
    padding: 60px 20px;
    color: #555;
}

.empty-icon {
    font-size: 48px;
    display: block;
    margin-bottom: 12px;
}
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
        <a href="analysis.php" class="nav-link">📊 AI Analysis</a>
        <a href="faq.php" class="nav-link active">❓ FAQ</a>
    </div>
</div>

<div class="main">
    <div class="top-bar">
        <h2>❓ Frequently Asked Questions</h2>
        <button class="logout-btn" onclick="window.location='logout.php'">Logout</button>
    </div>

    <div class="content">
        <div class="stats-row">
            <div class="stat-card">
                <span class="stat-num"><?= count($questions) ?></span>
                <span class="stat-label">Questions Detected</span>
            </div>
            <div class="stat-card">
                <span class="stat-num"><?= count($questions) > 0 ? count(array_unique(array_column($questions, 'session_id'))) : 0 ?></span>
                <span class="stat-label">Sessions with Questions</span>
            </div>
        </div>

        <?php if (empty($questions)): ?>
        <div class="empty-state">
            <span class="empty-icon">❓</span>
            <p>No questions detected yet. Start chatting and ask some questions!</p>
        </div>
        <?php else: ?>
        <?php foreach ($questions as $i => $q): ?>
        <div class="faq-card">
            <div class="faq-question" onclick="toggleFaq(<?= $i ?>)">
                <div class="q-icon">Q</div>
                <div class="faq-texts">
                    <span class="faq-q-text"><?= htmlspecialchars($q['message_text']) ?></span>
                    <span class="faq-session">📁 <?= htmlspecialchars($q['title']) ?></span>
                </div>
                <div class="faq-arrow" id="arrow-<?= $i ?>">▼</div>
            </div>
            <div class="faq-answer" id="answer-<?= $i ?>">
                <div class="faq-answer-inner">
                    <div class="a-icon">🤖</div>
                    <div class="answer-text"><?= generateAnswer($q['message_text']) ?></div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<script>
function toggleFaq(id) {
    const answer = document.getElementById('answer-' + id);
    const arrow = document.getElementById('arrow-' + id);
    answer.classList.toggle('open');
    arrow.style.transform = answer.classList.contains('open') ? 'rotate(180deg)' : '';
}
</script>
</body>
</html>