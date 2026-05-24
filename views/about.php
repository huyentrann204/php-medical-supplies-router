<?php
$title = $title ?? 'About Medical Supplies App';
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
        <h1>About Medical Supplies App</h1>
        <p>
            This application is a PHP Lab03 practice project. It demonstrates
            Front Controller, Router, Controllers and Standard Response in a
            medical supplies management context.
        </p>
    </section>
</main>
</body>
</html>