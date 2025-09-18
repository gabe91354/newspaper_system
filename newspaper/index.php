<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Welcome</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }
        body {
            font-family: 'Inter', sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            background: #f9fafb;
            color: #333;
        }
        .container {
            background: #ffffff;
            padding: 50px 60px;
            border-radius: 16px;
            box-shadow: 0 6px 20px rgba(0,0,0,0.08);
            text-align: center;
            width: 100%;
            max-width: 420px;
        }
        h1 {
            font-weight: 600;
            margin-bottom: 40px;
            font-size: 24px;
            color: #111827;
        }
        .btn {
            display: block;
            padding: 14px;
            margin: 12px 0;
            font-size: 16px;
            font-weight: 500;
            text-decoration: none;
            color: white;
            background: #2563eb;
            border-radius: 10px;
            transition: background 0.3s ease;
        }
        .btn:hover {
            background: #1e40af;
        }
        .footer {
            margin-top: 40px;
            font-size: 13px;
            color: #6b7280;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>School Newspaper System</h1>
        <a href="admin.php" class="btn">Admin</a>
        <a href="student.php" class="btn">Student</a>
    </div>
</body>
</html>
