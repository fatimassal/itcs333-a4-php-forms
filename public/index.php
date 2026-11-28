<?php

declare(strict_types=1);

require_once __DIR__ . '/../src/validate.php';

$success = isset($_GET['success']) && $_GET['success'] === '1';

$name = '';
$email = '';
$message = '';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $message = trim($_POST['message'] ?? '');

    // Validate name
    if (!validate_required($name)) {
        $errors['name'] = 'Name is required.';
    } elseif (!validate_length($name, 2, 60)) {
        $errors['name'] = 'Name must be between 2 and 60 characters.';
    }

    // Validate email
    if (!validate_required($email)) {
        $errors['email'] = 'Email is required.';
    } elseif (!validate_email($email)) {
        $errors['email'] = 'Please enter a valid email address.';
    }

    // Validate message
    if (!validate_required($message)) {
        $errors['message'] = 'Message is required.';
    } elseif (!validate_length($message, 10, 1000)) {
        $errors['message'] = 'Message must be between 10 and 1000 characters.';
    }

    // Valid form: redirect using PRG
    if (empty($errors)) {
        header('Location: index.php?success=1', true, 303);
        exit;
    }
}

// Escape output safely
function e(string $value): string
{
    return htmlspecialchars(
        $value,
        ENT_QUOTES | ENT_SUBSTITUTE,
        'UTF-8'
    );
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Form</title>
</head>
<body>

    <h1>Contact / Registration Form</h1>

    <?php if ($success): ?>
        <p>Thank you! Your form was submitted successfully.</p>
    <?php endif; ?>

    <form method="POST" action="index.php">

        <div>
            <label for="name">Name:</label>
            <input
                type="text"
                id="name"
                name="name"
                value="<?= e($name) ?>"
            >

            <?php if (isset($errors['name'])): ?>
                <p><?= e($errors['name']) ?></p>
            <?php endif; ?>
        </div>

        <div>
            <label for="email">Email:</label>
            <input
                type="text"
                id="email"
                name="email"
                value="<?= e($email) ?>"
            >

            <?php if (isset($errors['email'])): ?>
                <p><?= e($errors['email']) ?></p>
            <?php endif; ?>
        </div>

        <div>
            <label for="message">Message:</label>
            <textarea
                id="message"
                name="message"
                rows="5"
            ><?= e($message) ?></textarea>

            <?php if (isset($errors['message'])): ?>
                <p><?= e($errors['message']) ?></p>
            <?php endif; ?>
        </div>

        <button type="submit">Submit</button>

    </form>

</body>
</html>
