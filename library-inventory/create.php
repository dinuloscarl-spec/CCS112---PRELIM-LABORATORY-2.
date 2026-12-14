<?php
// create.php - CREATE: add-book form, server-side validation, prepared INSERT
require __DIR__ . '/db.php';
require __DIR__ . '/functions.php';

$errors = [];
$old = [
    'title' => '', 'author' => '', 'isbn' => '', 'category' => '',
    'publication_year' => '', 'copies' => '1', 'status' => 'Available',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valid()) {
        $errors['general'] = 'Your session expired. Please submit the form again.';
        [$old] = validate_book($pdo, $_POST);
    } else {
        [$old, $errors] = validate_book($pdo, $_POST);

        // Insert only when everything is valid
        if (!$errors) {
            try {
                $stmt = $pdo->prepare(
                    'INSERT INTO books (title, author, isbn, category, publication_year, copies, status)
                     VALUES (:title, :author, :isbn, :category, :publication_year, :copies, :status)'
                );
                $stmt->execute([
                    ':title'            => $old['title'],
                    ':author'           => $old['author'],
                    ':isbn'             => $old['isbn'],
                    ':category'         => $old['category'],
                    ':publication_year' => (int)$old['publication_year'],
                    ':copies'           => (int)$old['copies'],
                    ':status'           => $old['status'],
                ]);
                flash_set('success', 'Book "' . $old['title'] . '" was added successfully.');
                header('Location: index.php');
                exit;
            } catch (PDOException $ex) {
                error_log('Insert failed: ' . $ex->getMessage());
                $errors['general'] = 'The book could not be saved. Please try again.';
            }
        }
    }
}

$pageTitle  = 'Add Book';
$activePage = 'create';
$mainClass  = 'form-page';
require __DIR__ . '/header.php';
?>
    <h2 class="page-title">Add a New Book</h2>
    <p class="muted">Fields marked <span class="req">*</span> are required.</p>

    <?php if ($errors): ?>
        <div class="alert alert-error" role="alert">
            <strong>Please fix the following:</strong>
            <ul>
                <?php foreach ($errors as $msg): ?>
                    <li><?= e($msg) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="post" action="create.php" class="card form" novalidate>
        <?= csrf_field() ?>
        <?php require __DIR__ . '/book_form.php'; ?>
        <div class="actions">
            <button type="submit" class="btn btn-primary">Save Book</button>
            <a href="index.php" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
<?php require __DIR__ . '/footer.php'; ?>
