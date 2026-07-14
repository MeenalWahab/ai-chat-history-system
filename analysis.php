<?php
session_start();
include 'database.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['user_name'];

$messages_sql = "SELECT m.*, cs.title, a.sentiment, a.intent, t.topic_name
                 FROM Messages m 
                 JOIN ChatSessions cs ON m.session_id = cs.session_id 
                 LEFT JOIN AIAnalysis a ON m.message_id = a.message_id
                 LEFT JOIN Topics t ON a.topic_id = t.topic_id
                 WHERE cs.user_id = $user_id AND m.sender = 'user'
                 ORDER BY m.sent_at DESC";
$messages_result = mysqli_query($conn, $messages_sql);

$total = 0; $pos = 0; $neg = 0; $neu = 0;
$all_messages = [];
while ($m = mysqli_fetch_assoc($messages_result)) {
    $sentiment = $m['sentiment'] ?? 'Neutral';
    if ($sentiment == 'Positive') $pos++;
    elseif ($sentiment == 'Negative') $neg++;
    else $neu++;
    $total++;
    $all_messages[] = $m;
}

$sentiment_colors = ['Positive' => '#22c55e', 'Negative' => '#ef4444', 'Neutral' => '#f59e0b'];
?>

<!DOCTYPE html>
<html>
<head>
<title>AI Analysis</title>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet"/>
<style>
* { box-sizing: border-box; margin: 0; padding: 0; }
body { font-family: 'DM Sans', sans-serif; background: #111; color: #f0f0f0; display: flex; height: 100vh; overflow: hidden; }

.sidebar { width: 300px; background: #0d0d0d; display: flex; flex-direction: column; border-right: 1px solid #222; flex-shrink: 0; }
.sidebar-header { padding: 20px 16px; border-bottom: 1px solid #222; }
.sidebar-header h2 { font-size: 17px; font-weight: 600; margin-bottom: 4px; }
.sidebar-header p { font-size: 12px; color: #555; }
.nav-links { padding: 8px; display: flex; flex-direction: column; gap: 2px; }
.nav-link { padding: 10px 14px; border-radius: 8px; color: #666; text-decoration: none; font-size: 13px; display: flex; align-items: center; gap: 8px; }
.nav-link:hover { background: #1a1a1a; color: #fff; }
.nav-link.active { background: #1a0d1f; color: #c850c0; }

.main { flex: 1; display: flex; flex-direction: column; overflow: hidden; }
.top-bar { padding: 14px 24px; border-bottom: 1px solid #222; display: flex; justify-content: space-between; align-items: center; }
.top-bar h2 { font-size: 18px; font-weight: 600; }
.logout-btn { background: transparent; border: 1px solid #333; color: #777; padding: 6px 14px; border-radius: 8px; cursor: pointer; font-size: 12px; }

.content { flex: 1; overflow-y: auto; padding: 24px; display: flex; flex-direction: column; gap: 16px; }
.content::-webkit-scrollbar { width: 3px; }
.content::-webkit-scrollbar-thumb { background: #333; border-radius: 4px; }

.stats-row { display: grid; grid-template-columns: repeat(4, 1fr); gap: 12px; }
.stat-card { background: #0d0d0d; border: 1px solid #222; border-radius: 12px; padding: 16px; text-align: center; }
.stat-num { font-size: 28px; font-weight: 700; background: linear-gradient(135deg, #c850c0, #4158d0); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
.stat-num.green { background: none; -webkit-text-fill-color: #22c55e; }
.stat-num.red { background: none; -webkit-text-fill-color: #ef4444; }
.stat-num.yellow { background: none; -webkit-text-fill-color: #f59e0b; }
.stat-label { font-size: 11px; color: #555; margin-top: 4px; }

.msg-card { background: #0d0d0d; border: 1px solid #222; border-radius: 12px; padding: 18px; transition: border-color 0.2s; }
.msg-card:hover { border-color: #333; }
.msg-header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 12px; }
.msg-text { font-size: 14px; color: #ccc; line-height: 1.5; flex: 1; }
.msg-session { font-size: 11px; color: #444; margin-top: 4px; }
.msg-time { font-size: 10px; color: #444; white-space: nowrap; margin-left: 12px; }

.badges { display: flex; gap: 6px; flex-wrap: wrap; margin-top: 12px; padding-top: 12px; border-top: 1px solid #1a1a1a; }
.badge { padding: 3px 10px; border-radius: 20px; font-size: 11px; font-weight: 500; }
.badge.sentiment { color: #fff; }
.badge.intent { background: #0d0d1f; color: #818cf8; border: 1px solid #2a2a4a; }
.badge.topic { background: #0d1a1a; color: #22d3ee; border: 1px solid #1a3a3a; }
.badge.keyword { background: #0d1a0d; color: #4ade80; border: 1px solid #1a3a1a; }

.section-title { font-size: 11px; color: #444; margin-bottom: 6px; text-transform: uppercase; letter-spacing: 1px; }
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
        <a href="analysis.php" class="nav-link active">📊 AI Analysis</a>
        <a href="faq.php" class="nav-link">❓ FAQ</a>
    </div>
</div>

<div class="main">
    <div class="top-bar">
        <h2>📊 AI Message Analysis</h2>
        <button class="logout-btn" onclick="window.location='logout.php'">Logout</button>
    </div>

    <div class="content">
        <div class="stats-row">
            <div class="stat-card">
                <div class="stat-num"><?= $total ?></div>
                <div class="stat-label">Total Analyzed</div>
            </div>
            <div class="stat-card">
                <div class="stat-num green"><?= $pos ?></div>
                <div class="stat-label">Positive</div>
            </div>
            <div class="stat-card">
                <div class="stat-num red"><?= $neg ?></div>
                <div class="stat-label">Negative</div>
            </div>
            <div class="stat-card">
                <div class="stat-num yellow"><?= $neu ?></div>
                <div class="stat-label">Neutral</div>
            </div>
        </div>

        <?php foreach ($all_messages as $m):
            $sentiment = $m['sentiment'] ?? 'Neutral';
            $intent = $m['intent'] ?? 'Statement';
            $topic = $m['topic_name'] ?? 'General';
            $color = $sentiment_colors[$sentiment] ?? '#f59e0b';

            $kw_result = mysqli_query($conn, "SELECT keyword FROM Keywords WHERE message_id=" . $m['message_id']);
            $kws = [];
            while ($kw = mysqli_fetch_assoc($kw_result)) $kws[] = $kw['keyword'];
        ?>
        <div class="msg-card">
            <div class="msg-header">
                <div>
                    <div class="msg-text"><?= htmlspecialchars($m['message_text']) ?></div>
                    <div class="msg-session">📁 <?= htmlspecialchars($m['title']) ?></div>
                </div>
                <div class="msg-time"><?= $m['sent_at'] ?></div>
            </div>
            <div class="badges">
                <span class="badge sentiment" style="background:<?= $color ?>;">● <?= $sentiment ?></span>
                <span class="badge intent">🎯 <?= $intent ?></span>
                <span class="badge topic">📂 <?= $topic ?></span>
                <?php foreach ($kws as $kw): ?>
                <span class="badge keyword"># <?= htmlspecialchars($kw) ?></span>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>

</body>
</html>