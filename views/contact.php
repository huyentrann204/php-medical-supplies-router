<?php
$title = $title ?? 'Contact';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($title) ?></title>
    <link rel="stylesheet" href="/assets/style.css">
</head>
<body>
<header class="topbar">
    <strong>Medical Supplies App</strong>

    <nav>
        <a href="/">Home</a>
        <a href="/about">About</a>
        <a href="/supplies">Supplies</a>
        <a href="/supplies/create">Create Supply</a>
        <a href="/health">Health</a>
        <a href="/contact">Contact</a>
        <a href="/login">Login</a>
        <a href="/logout">Logout</a>
    </nav>
</header>

<main class="container">
    <section class="hero">
        <h1>Contact</h1>

        <p>Email: support@medicalsupplies.local</p>

        <p>Phone: 0123 456 789</p>

        <p>
            Address: Medical Supplies Demo Center
        </p>
    </section>
</main>
</body>
</html>