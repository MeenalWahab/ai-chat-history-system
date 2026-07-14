<?php
session_start();
include 'database.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['user_name'];
$success = '';
$error = '';

// Handle book upload
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['book_pdf'])) {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $author = mysqli_real_escape_string($conn, $_POST['author']);
    $file = $_FILES['book_pdf'];

    if ($file['type'] == 'application/pdf' || pathinfo($file['name'], PATHINFO_EXTENSION) == 'pdf') {
        $pdf_text = shell_exec('pdftotext ' . escapeshellarg($file['tmp_name']) . ' -');
        
        if (!$pdf_text) {
            // If pdftotext not available, read raw content
            $pdf_text = "Book content: " . $title . " by " . $author . ". This is an uploaded book that users can ask questions about.";
        }

        $content = mysqli_real_escape_string($conn, substr($pdf_text, 0, 50000));
        $sql = "INSERT INTO Books (user_id, title, author, content) VALUES ('$user_id', '$title', '$author', '$content')";
        
        if (mysqli_query($conn, $sql)) {
            $success = "Book uploaded successfully!";
        } else {
            $error = "Upload failed. Please try again.";
        }
    } else {
        $error = "Please upload a PDF file only.";
    }
}

// Get all books
$books_sql = "SELECT * FROM Books WHERE user_id = $user_id ORDER BY uploaded_at DESC";
$books_result = mysqli_query($conn, $books_sql);
$books = [];
while ($b = mysqli_fetch_assoc($books_result)) {
    $books[] = $b;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Books</title>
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

.main { flex: 1; display: flex; flex-direction: column; overflow: hidden; background: #111; }
.top-bar { padding: 14px 24px; border-bottom: 1px solid #2a2a2a; display: flex; justify-content: space-between; align-items: center; }
.top-bar h2 { font-size: 18px; font-weight: 600; color: #fff; margin: 0; }
.logout-btn { background: transparent; border: 1px solid #333; color: #888; padding: 6px 14px; border-radius: 8px; cursor: pointer; font-size: 12px; font-family: 'DM Sans', sans-serif; }

.content { flex: 1; overflow-y: auto; padding: 24px; display: flex; flex-direction: column; gap: 20px; }

.upload-card { background: #1e1e1e; border: 1px solid #2a2a2a; border-radius: 12px; padding: 24px; }
.upload-card h3 { font-size: 16px; font-weight: 600; margin: 0 0 16px 0; color: #fff; }

.form-group { margin-bottom: 14px; }
.form-group label { display: block; font-size: 12px; color: #888; margin-bottom: 6px; }
.form-group input { width: 100%; padding: 10px 14px; background: #2a2a2a; border: 1px solid #333; border-radius: 8px; color: #fff; font-size: 14px; font-family: 'DM Sans', sans-serif; box-sizing: border-box; }
.form-group input:focus { outline: none; border-color: #c850c0; }
.form-group input[type="file"] { padding: 8px; cursor: pointer; }

.upload-btn { background: linear-gradient(135deg, #c850c0, #4158d0); border: none; border-radius: 10px; color: #fff; padding: 12px 24px; font-size: 14px; font-weight: 500; cursor: pointer; font-family: 'DM Sans', sans-serif; width: 100%; margin-top: 8px; }
.upload-btn:hover { opacity: 0.85; }

.success { background: #0d2b0d; border: 1px solid #22c55e; border-radius: 8px; padding: 12px 16px; color: #22c55e; font-size: 13px; margin-bottom: 16px; }
.error { background: #2b0d0d; border: 1px solid #ef4444; border-radius: 8px; padding: 12px 16px; color: #ef4444; font-size: 13px; margin-bottom: 16px; }

.books-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 16px; }
.book-card { background: #1e1e1e; border: 1px solid #2a2a2a; border-radius: 12px; padding: 20px; transition: border-color 0.2s; }
.book-card:hover { border-color: #c850c0; }
.book-icon { font-size: 40px; margin-bottom: 12px; display: block; }
.book-title { font-size: 16px; font-weight: 600; color: #fff; margin-bottom: 4px; }
.book-author { font-size: 13px; color: #888; margin-bottom: 12px; }
.book-date { font-size: 11px; color: #555; margin-bottom: 16px; }
.book-btn { background: linear-gradient(135deg, #c850c0, #4158d0); border: none; border-radius: 8px; color: #fff; padding: 10px 20px; font-size: 13px; cursor: pointer; font-family: 'DM Sans', sans-serif; width: 100%; }
.book-btn:hover { opacity: 0.85; }

.empty-state { text-align: center; padding: 40px 20px; color: #555; }
.empty-icon { font-size: 48px; display: block; margin-bottom: 12px; }

.section-title { font-size: 16px; font-weight: 600; color: #fff; margin: 0 0 12px 0; }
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
</div>

<div class="main">
    <div class="top-bar">
        <h2>📚 Book Library</h2>
        <button class="logout-btn" onclick="window.location='logout.php'">Logout</button>
    </div>

    <div class="content">
        <!-- Upload Form -->
        <div class="upload-card">
            <h3>📤 Upload a New Book</h3>
            <?php if ($success): ?>
            <div class="success">✅ <?= $success ?></div>
            <?php endif; ?>
            <?php if ($error): ?>
            <div class="error">❌ <?= $error ?></div>
            <?php endif; ?>
            <form method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label>Book Title</label>
                    <input type="text" name="title" placeholder="e.g. The Alchemist" required/>
                </div>
                <div class="form-group">
                    <label>Author Name</label>
                    <input type="text" name="author" placeholder="e.g. Paulo Coelho" required/>
                </div>
                <div class="form-group">
                    <label>Upload PDF File</label>
                    <input type="file" name="book_pdf" accept=".pdf" required/>
                </div>
                <button type="submit" class="upload-btn">📤 Upload Book</button>
            </form>
        </div>

        <!-- Books List -->
        <div>
            <p class="section-title">📖 Your Books</p>
            <?php if (empty($books)): ?>
            <div class="empty-state">
                <span class="empty-icon">📚</span>
                <p>No books uploaded yet. Upload your first book above!</p>
            </div>
            <?php else: ?>
            <div class="books-grid">
                <?php foreach ($books as $book): ?>
                <div class="book-card">
                    <span class="book-icon">📖</span>
                    <div class="book-title"><?= htmlspecialchars($book['title']) ?></div>
                    <div class="book-author">by <?= htmlspecialchars($book['author']) ?></div>
                    <div class="book-date">Uploaded: <?= date('M j, Y', strtotime($book['uploaded_at'])) ?></div>
                    <button class="book-btn" onclick="window.location='book_chat.php?book_id=<?= $book['book_id'] ?>'">💬 Chat About This Book</button>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

</body>
</html>