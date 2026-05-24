<?php
$title = $title ?? 'Create Medical Supply';
$error = $error ?? null;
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
    <h1>Create Medical Supply</h1>

    <p>
        This form submits to
        <code>POST /supplies</code>.
    </p>

    <?php if ($error): ?>
        <div class="alert danger">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <form class="create-form-card" method="POST" action="/supplies">

        <div class="form-row">
            <label>Supply name</label>

            <input
                type="text"
                name="name"
                placeholder="Medical Gloves"
            >
        </div>

        <div class="form-row">
            <label>Group</label>

            <input
                type="text"
                name="group"
                placeholder="Protection"
            >
        </div>

        <div class="form-row">
            <label>Supplier</label>

            <input
                type="text"
                name="supplier"
                placeholder="MediCare Vietnam"
            >
        </div>

        <div class="form-row">
            <label>Price</label>

            <input
                type="number"
                name="price"
                placeholder="120000"
            >
        </div>

        <div class="form-row">
            <label>Quantity</label>

            <input
                type="number"
                name="quantity"
                placeholder="20"
            >
        </div>

        <div class="button-group">
            <button class="button" type="submit">
                Save Supply
            </button>

            <a class="button secondary" href="/supplies">
                Back to Supplies
            </a>
        </div>
    </form>
</main>
</body>
</html>