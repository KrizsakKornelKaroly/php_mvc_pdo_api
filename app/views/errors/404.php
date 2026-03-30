<?php
http_response_code(404);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 Not Found</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Helvetica, Arial, sans-serif;
            background-color: #0d1117;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            color: #e6edf3;
        }
        .error-card {
            background-color: #161b22;
            padding: 3rem 2.5rem;
            border-radius: .75rem;
            box-shadow: 0 8px 24px rgba(0, 0, 0, .4);
            text-align: center;
            max-width: 28rem;
            width: 90%;
            border: 1px solid #30363d;
        }
        .error-icon {
            font-size: 4rem;
            color: #f85149;
            margin-bottom: 1rem;
        }
        h1 {
            font-size: 2rem;
            margin: 0 0 .5rem;
            color: #e6edf3;
            font-weight: 700;
        }
        .error-code {
            font-size: 5rem;
            font-weight: 800;
            color: #30363d;
            line-height: 1;
            margin-bottom: .5rem;
        }
        p {
            margin-bottom: 2rem;
            color: #8b949e;
            font-size: 1.05rem;
            line-height: 1.5;
        }
        a {
            display: inline-flex;
            align-items: center;
            gap: .4rem;
            background-color: #58a6ff;
            color: #fff;
            padding: .6rem 1.5rem;
            text-decoration: none;
            border-radius: .5rem;
            font-weight: 600;
            font-size: .95rem;
            transition: all .2s ease;
        }
        a:hover {
            background-color: #79c0ff;
            box-shadow: 0 0 0 3px rgba(88,166,255,.25);
        }
    </style>
</head>
<body>
    <main class="error-card">
        <div class="error-code">404</div>
        <i class="bi bi-exclamation-triangle-fill error-icon"></i>
        <h1>Az oldal nem található</h1>
        <p>A keresett oldal nem létezik vagy áthelyezésre került.</p>
        <a href="http://localhost/php_mvc_pdo_api/public/users"><i class="bi bi-arrow-left"></i> Vissza a főoldalra</a>
    </main>
</body>
</html>