<?php
declare(strict_types=1);

error_reporting(E_ALL);

require_once __DIR__ . '/../src/validate.php';

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

$errors = [];
$old = [
    'name'    => '',
    'email'   => '',
    'message' => '',
];

$isSuccess = isset($_GET['success']) && $_GET['success'] === '1';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = is_string($_POST['name'] ?? null) ? trim($_POST['name']) : '';
    $email   = is_string($_POST['email'] ?? null) ? trim($_POST['email']) : '';
    $message = is_string($_POST['message'] ?? null) ? trim($_POST['message']) : '';

    $old['name']    = $name;
    $old['email']   = $email;
    $old['message'] = $message;

    // 1. Validate Name (required, 2-60 chars)
    if (!validate_required($name)) {
        $errors['name'] = 'Name is required.';
    } elseif (!validate_length($name, 2, 60)) {
        $errors['name'] = 'Invalid name: must be between 2 and 60 characters (too short or too long).';
    }

    // 2. Validate Email (required, valid format)
    if (!validate_required($email)) {
        $errors['email'] = 'Email is required.';
    } elseif (!validate_email($email)) {
        $errors['email'] = 'Invalid email address.';
    }

    // 3. Validate Message (required, 10-1000 chars)
    if (!validate_required($message)) {
        $errors['message'] = 'Message is required.';
    } elseif (!validate_length($message, 10, 1000)) {
        $errors['message'] = 'Invalid message: must be between 10 and 1000 characters (too short or too long).';
    }

    // 4. Valid POST -> PRG Redirect (303 See Other)
    if (empty($errors)) {
        header('Location: index.php?success=1', true, 303);
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Form</title>
    <style>
        body {
            font-family: system-ui, -apple-system, sans-serif;
            max-width: 600px;
            margin: 2rem auto;
            padding: 0 1rem;
            line-height: 1.5;
            color: #1f2937;
        }
        .form-group {
            margin-bottom: 1.25rem;
        }
        label {
            display: block;
            font-weight: 600;
            margin-bottom: 0.35rem;
        }
        input[type="text"],
        input[type="email"],
        textarea {
            width: 100%;
            padding: 0.6rem;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            font-size: 1rem;
            box-sizing: border-box;
        }
        .error {
            color: #dc2626;
            font-size: 0.875rem;
            margin-top: 0.3rem;
        }
        .success-banner {
            background-color: #dcfce7;
            border: 1px solid #86efac;
            color: #166534;
            padding: 1rem;
            border-radius: 6px;
            margin-bottom: 1.5rem;
        }
        button {
            background-color: #2563eb;
            color: #ffffff;
            border: none;
            padding: 0.7rem 1.4rem;
            font-size: 1rem;
            border-radius: 6px;
            cursor: pointer;
        }
        button:hover {
            background-color: #1d4ed8;
        }
    </style>
</head>
<body>
    <h1>Contact / Registration Form</h1>

    <?php if ($isSuccess): ?>
        <div class="success-banner" role="status">
            Thank you! Your message has been submitted successfully.
        </div>
    <?php endif; ?>

    <form method="POST" action="index.php" novalidate>
        <div class="form-group">
            <label for="name">Name:</label>
            <input
                type="text"
                id="name"
                name="name"
                value="<?= e($old['name']) ?>"
            >
            <?php if (isset($errors['name'])): ?>
                <p class="error"><?= e($errors['name']) ?></p>
            <?php endif; ?>
        </div>

        <div class="form-group">
            <label for="email">Email:</label>
            <input
                type="email"
                id="email"
                name="email"
                value="<?= e($old['email']) ?>"
            >
            <?php if (isset($errors['email'])): ?>
                <p class="error"><?= e($errors['email']) ?></p>
            <?php endif; ?>
        </div>

        <div class="form-group">
            <label for="message">Message:</label>
            <textarea
                id="message"
                name="message"
                rows="5"
            ><?= e($old['message']) ?></textarea>
            <?php if (isset($errors['message'])): ?>
                <p class="error"><?= e($errors['message']) ?></p>
            <?php endif; ?>
        </div>

        <button type="submit">Submit</button>
    </form>
</body>
</html>