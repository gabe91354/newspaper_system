<?php
$pdo = new PDO("mysql:host=localhost;dbname=school_press", "root", "");

// Handle adding category to article
if (isset($_POST['add_category'])) {
    $article_id = $_POST['article_id'];
    $category_id = $_POST['category_id'];

    $stmt = $pdo->prepare("INSERT IGNORE INTO article_category (article_id, category_id) VALUES (?, ?)");
    $stmt->execute([$article_id, $category_id]);

    $msg = "✅ Category added!";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Page</title>
    <style>
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            margin: 0;
            padding: 0;
            background: #f4f6f9;
        }
        header {
            background: #1e3a8a;
            color: #fff;
            padding: 20px;
            text-align: center;
            box-shadow: 0 3px 6px rgba(0,0,0,0.1);
        }
        header h1 {
            margin: 0;
            font-size: 28px;
        }
        .container {
            max-width: 1000px;
            margin: 40px auto;
            padding: 20px;
        }
        .back-btn {
            display: inline-block;
            padding: 10px 20px;
            margin-bottom: 20px;
            background: #2563eb;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 500;
            transition: 0.3s;
        }
        .back-btn:hover {
            background: #1e40af;
        }
        .msg {
            background: #d1fae5;
            color: #065f46;
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 20px;
            font-weight: 500;
        }
        .article-card {
            border: 1px solid #e5e7eb;
            background: #fff;
            margin: 20px 0;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }
        .article-card h3 {
            margin: 0 0 10px;
            color: #1f2937;
        }
        .article-card p {
            margin: 6px 0;
            line-height: 1.5;
            color: #374151;
        }
        .category {
            color: #2563eb;
            font-weight: 500;
        }
        .article-card form {
            margin-top: 15px;
        }
        select, button {
            padding: 8px 12px;
            margin-top: 5px;
            border-radius: 6px;
            border: 1px solid #d1d5db;
            font-size: 14px;
        }
        button {
            background: #2563eb;
            color: white;
            border: none;
            cursor: pointer;
            transition: 0.3s;
        }
        button:hover {
            background: #1e40af;
        }
    </style>
</head>
<body>
<header>
    <h1>📰 Admin Portal</h1>
</header>

<div class="container">
    <a href="index.php" class="back-btn">⬅ Go Back</a>

    <?php if (!empty($msg)) echo "<div class='msg'>$msg</div>"; ?>

    <h2>All Articles</h2>

    <?php
    $stmt = $pdo->query("
        SELECT a.id, s.name, a.content, GROUP_CONCAT(c.name SEPARATOR ', ') as cats
        FROM articles a
        JOIN students s ON a.student_id=s.id
        LEFT JOIN article_category ac ON a.id=ac.article_id
        LEFT JOIN categories c ON ac.category_id=c.id
        GROUP BY a.id
    ");
    $articles = $stmt->fetchAll();

    foreach ($articles as $a) {
        echo "<div class='article-card'>
            <h3>By: {$a['name']}</h3>
            <p>{$a['content']}</p>
            <p><b>Categories:</b> <span class='category'>".($a['cats'] ?? 'None')."</span></p>
            <form method='post'>
                <input type='hidden' name='article_id' value='{$a['id']}'>
                <select name='category_id'>";
        $categories = $pdo->query("SELECT * FROM categories")->fetchAll();
        foreach ($categories as $c) {
            echo "<option value='{$c['id']}'>{$c['name']}</option>";
        }
        echo "</select>
                <button type='submit' name='add_category'>Add Category</button>
            </form>
        </div>";
    }
    ?>
</div>
</body>
</html>
