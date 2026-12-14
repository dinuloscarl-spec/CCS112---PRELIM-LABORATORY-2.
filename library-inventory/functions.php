<?php
// functions.php - shared helpers: escaping, flash messages, CSRF, validation

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

const CATEGORIES = ['Fiction', 'Non-Fiction', 'Science', 'Technology', 'History', 'Reference', 'Education'];
const STATUSES   = ['Available', 'Borrowed', 'Reserved'];

/** Escape a value before printing it in HTML. */
function e($value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** One-time messages shown after a redirect. */
function flash_set(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function flash_get(): ?array
{
    $flash = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $flash;
}

/** CSRF protection for every form that changes data. */
function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">';
}

function csrf_valid(): bool
{
    return isset($_POST['csrf'], $_SESSION['csrf'])
        && hash_equals($_SESSION['csrf'], (string)$_POST['csrf']);
}

/** Return a positive integer id, or null when the value is not a valid id. */
function valid_id($value): ?int
{
    $id = filter_var($value, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    return $id === false ? null : $id;
}

/**
 * Server-side validation for a book (used by create.php and edit.php).
 * Returns [values, errors]. $ignoreId lets a book keep its own ISBN on edit.
 */
function validate_book(PDO $pdo, array $input, ?int $ignoreId = null): array
{
    $old = [
        'title' => '', 'author' => '', 'isbn' => '', 'category' => '',
        'publication_year' => '', 'copies' => '1', 'status' => 'Available',
    ];
    foreach ($old as $field => $default) {
        $old[$field] = trim((string)($input[$field] ?? ''));
    }
    $errors = [];

    // Title
    if ($old['title'] === '') {
        $errors['title'] = 'Book title is required.';
    } elseif (mb_strlen($old['title']) > 150) {
        $errors['title'] = 'Book title must not exceed 150 characters.';
    }

    // Author
    if ($old['author'] === '') {
        $errors['author'] = 'Author is required.';
    } elseif (mb_strlen($old['author']) > 100) {
        $errors['author'] = 'Author must not exceed 100 characters.';
    } elseif (!preg_match("/^[\p{L}\p{M}\s.,'\-]+$/u", $old['author'])) {
        $errors['author'] = 'Author may only contain letters, spaces, and . , \' - characters.';
    }

    // ISBN (10 or 13 characters; hyphens/spaces allowed on input)
    $isbnDigits = preg_replace('/[\s\-]/', '', $old['isbn']);
    if ($old['isbn'] === '') {
        $errors['isbn'] = 'ISBN is required.';
    } elseif (!preg_match('/^(\d{13}|\d{9}[\dXx])$/', $isbnDigits)) {
        $errors['isbn'] = 'ISBN must be a valid 10- or 13-character code (digits only, last character of ISBN-10 may be X).';
    } else {
        $isbnDigits = strtoupper($isbnDigits);
        $old['isbn'] = $isbnDigits; // store the cleaned version
    }

    // Category (dropdown whitelist)
    if ($old['category'] === '') {
        $errors['category'] = 'Please select a category.';
    } elseif (!in_array($old['category'], CATEGORIES, true)) {
        $errors['category'] = 'Invalid category selected.';
    }

    // Publication year
    $currentYear = (int)date('Y');
    if ($old['publication_year'] === '') {
        $errors['publication_year'] = 'Publication year is required.';
    } elseif (!ctype_digit($old['publication_year'])
        || (int)$old['publication_year'] < 1000
        || (int)$old['publication_year'] > $currentYear) {
        $errors['publication_year'] = "Publication year must be a number between 1000 and $currentYear.";
    }

    // Copies
    if ($old['copies'] === '') {
        $errors['copies'] = 'Number of copies is required.';
    } elseif (!ctype_digit($old['copies']) || (int)$old['copies'] < 1 || (int)$old['copies'] > 1000) {
        $errors['copies'] = 'Copies must be a whole number from 1 to 1000.';
    }

    // Status (dropdown whitelist)
    if (!in_array($old['status'], STATUSES, true)) {
        $errors['status'] = 'Invalid status selected.';
    }

    // Duplicate ISBN check (prepared) - ignores the book being edited
    if (!isset($errors['isbn'])) {
        $check = $pdo->prepare('SELECT COUNT(*) FROM books WHERE isbn = :isbn AND id <> :id');
        $check->execute([':isbn' => $isbnDigits, ':id' => $ignoreId ?? 0]);
        if ((int)$check->fetchColumn() > 0) {
            $errors['isbn'] = 'A book with this ISBN already exists in the inventory.';
        }
    }

    return [$old, $errors];
}
