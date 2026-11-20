<?php

function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function render(string $view, array $data = []): void
{
    // The controller supplies a fixed view name, never a request value.
    extract($data, EXTR_SKIP);
    require __DIR__ . '/../views/layout/header.php';
    require __DIR__ . '/../views/' . $view . '.php';
    require __DIR__ . '/../views/layout/footer.php';
}

function redirect(string $page): void
{
    header('Location: index.php?page=' . $page, true, 303);
    exit;
}

function error_page(int $status, string $message): void
{
    http_response_code($status);
    render('error', ['title' => 'Request error', 'message' => $message]);
    exit;
}

function logged_in(): bool
{
    return isset($_SESSION['admin_id']) && $_SESSION['admin_id'] === 1;
}

function require_login(): void
{
    if (!logged_in()) {
        redirect('login');
    }
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e($_SESSION['csrf_token']) . '">';
}

function check_csrf(): void
{
    $token = $_POST['csrf_token'] ?? '';
    if (!is_string($token) || !hash_equals($_SESSION['csrf_token'], $token)) {
        error_page(403, 'Your form expired or could not be verified. Reload the page and try again.');
    }
}

function post_text(string $key): string
{
    $value = $_POST[$key] ?? '';
    return is_string($value) ? trim($value) : '';
}

function contact_id(): int
{
    $value = $_GET['id'] ?? '';
    if (!is_string($value) || !ctype_digit($value)) {
        error_page(400, 'The contact ID must be a positive whole number.');
    }
    $id = filter_var($value, FILTER_VALIDATE_INT, ['options' => [
        'min_range' => 1, 'max_range' => 4294967295,
    ]]);
    if ($id === false) {
        error_page(400, 'The contact ID is outside the allowed range.');
    }
    return $id;
}
