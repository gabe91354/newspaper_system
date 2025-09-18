<?php
session_start();
$pdo = new PDO("mysql:host=localhost;dbname=school_press", "root", "");

// Handle registration
if (isset($_POST['register'])) {
    $name = $_POST['name'];
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);

    $stmt = $pdo->prepare("INSERT INTO students (name, password) VALUES (?, ?)");
    try {
        $stmt->execute([$name, $password]);
        $message = "✅ Registered successfully, please log in.";
    } catch (Exception $e) {
        $message = "⚠️ Name already taken.";
    }
}

// Handle login
if (isset($_POST['login'])) {
    $name = $_POST['name'];
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM students WHERE name=?");
    $stmt->execute([$name]);
    $student = $stmt->fetch();

    if ($student && password_verify($password, $student['password'])) {
        $_SESSION['student_id'] = $student['id'];
        $_SESSION['name'] = $student['name'];
        $message = "✅ Logged in!";
    } else {
        $message = "❌ Invalid credentials.";
    }
}

// Handle article publish
if (isset($_POST['publish']) && isset($_SESSION['student_id'])) {
    $content = $_POST['content'];
    $category_id = $_POST['category'];

    $stmt = $pdo->prepare("INSERT INTO articles (student_id, content) VALUES (?, ?)");
    $stmt->execute([$_SESSION['student_id'], $content]);
    $article_id = $pdo->lastInsertId();

    $stmt = $pdo->prepare("INSERT INTO article_category (article_id, category_id) VALUES (?, ?)");
    $stmt->execute([$article_id, $category_id]);

    $message = "📝 Article published!";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Portal - School Press</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: #f9fafb;
            margin: 0;
            padding: 0;
            color: #333;
        }
        header {
            background: #1e40af;
            color: white;
            padding: 20px;
            text-align: center;
        }
        .container {
            max-width: 900px;
            margin: 30px auto;
            padding: 20px;
        }
        .message {
            margin-bottom: 20px;
            padding: 12px;
            border-radius: 6px;
            font-size: 14px;
        }
        .message.success { background: #d1fae5; color: #065f46; }
        .message.error { background: #fee2e2; color: #991b1b; }
        .card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
            margin-bottom: 20px;
        }
        h2 {
            margin-bottom: 15px;
            font-size: 20px;
            color: #111827;
        }
        input, select, textarea, button {
            width: 100%;
            padding: 12px;
            margin: 8px 0;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            font-family: inherit;
            font-size: 14px;
        }
        textarea {
            min-height: 150px;
            resize: vertical;
        }
        button {
            background: #2563eb;
            color: white;
            font-weight: 600;
            border: none;
            cursor: pointer;
            transition: background 0.3s;
        }
        button:hover {
            background: #1e40af;
        }
        .article {
            border-bottom: 1px solid #e5e7eb;
            padding: 15px 0;
        }
        .article:last-child {
            border-bottom: none;
        }
        .article p {
            margin: 8px 0;
        }
        .logout {
            display: inline-block;
            margin-top: 10px;
            font-size: 14px;
            color: #dc2626;
            text-decoration: none;
        }
        .logout:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
<header>
    <h1>School Newspaper System</h1>
</header>
<div class="container">

    <?php if (isset($message)): ?>
        <div class="message <?= str_contains($message, '✅') || str_contains($message, '📝') ? 'success' : 'error' ?>">
            <?= htmlspecialchars($message) ?>
        </div>
    <?php endif; ?>

    <?php if (!isset($_SESSION['student_id'])): ?>
        <div class="card">
            <h2>Register</h2>
            <form method="post">
                <input type="text" name="name" placeholder="Your Name" required>
                <input type="password" name="password" placeholder="Password" required>
                <button type="submit" name="register">Register</button>
            </form>
        </div>

        <div class="card">
            <h2>Login</h2>
            <form method="post">
                <input type="text" name="name" placeholder="Your Name" required>
                <input type="password" name="password" placeholder="Password" required>
                <button type="submit" name="login">Login</button>
            </form>
        </div>
    <?php else: ?>
        <div class="card">
            <h2>Welcome, <?= htmlspecialchars($_SESSION['name']) ?>!</h2>
            <a class="logout" href="logout.php">Logout</a>
        </div>

        <div class="card">
            <h2>Publish Article</h2>
            <form method="post">
                <textarea name="content" placeholder="Write your article here..." required></textarea>
                <select name="category" required>
                    <?php
                    $categories = $pdo->query("SELECT * FROM categories")->fetchAll();
                    foreach ($categories as $c) {
                        echo "<option value='{$c['id']}'>{$c['name']}</option>";
                    }
                    ?>
                </select>
                <button type="submit" name="publish">Publish</button>
            </form>
        </div>

        <div class="card">
            <h2>Your Articles</h2>
            <?php
            $stmt = $pdo->prepare("
                SELECT a.id, a.content, GROUP_CONCAT(c.name SEPARATOR ', ') as cats
                FROM articles a
                LEFT JOIN article_category ac ON a.id=ac.article_id
                LEFT JOIN categories c ON ac.category_id=c.id
                WHERE a.student_id=?
                GROUP BY a.id
            ");
            $stmt->execute([$_SESSION['student_id']]);
            $articles = $stmt->fetchAll();

            if ($articles) {
                foreach ($articles as $a) {
                    echo "<div class='article'>
                        <p>{$a['content']}</p>
                        <p><b>Categories:</b> {$a['cats']}</p>
                    </div>";
                }
            } else {
                echo "<p>No articles published yet.</p>";
            }
            ?>
        </div>
    <?php endif; ?>
</div>
</body>
</html>
