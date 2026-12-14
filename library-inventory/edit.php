<?php
// edit.php - UPDATE: load a book by id, show a pre-filled form, save changes
require __DIR__ . '/db.php';
require __DIR__ . '/functions.php';

$isPost = $_SERVER['REQUEST_METHOD'] === 'POST';
$id     = valid_id($isPost ? ($_POST['id'] ?? null) : ($_GET['id'] ?? null));
$book   = false;
$errors = [];
$old    = [];

// Retrieve the selected record with a prepared SELECT
if ($id !== null) {
    $stmt = $pdo->prepare('SELECT id, title, author, isbn, category, publication_year, copies, status FROM books WHERE id = :id');
    $stmt->execute([':id' => $id]);
    $book = $stmt->fetch();
}

if ($book) {
    $old = $book;

    if ($isPost) {
        if (!csrf_valid()) {
            $errors['general'] = 'Your session expired. Please submit the form again.';
            [$old] = validate_book($pdo, $_POST, $id);
        } else {
            [$old, $errors] = validate_book($pdo, $_POST, $id);

            if (!$errors) {
                try {
                    // Prepared UPDATE - the primary key in WHERE targets only this record
                    $upd = $pdo->prepare(
                        'UPDATE books
                            SET title = :title, author = :author, isbn = :isbn, category = :category,
                                publication_year = :publication_year, copies = :copies, status = :status
                          WHERE id = :id'
                    );
                    $upd->execute([
                        ':title'            => $old['title'],
                        ':author'           => $old['author'],
                        ':isbn'             => $old['isbn'],
                        ':category'         => $old['category'],
                        ':publication_year' => (int)$old['publication_year'],
                        ':copies'           => (int)$old['copies'],
                        ':status'           => $old['status'],
                        ':id'               => $id,
                    ]);
                    flash_set('success', $upd->rowCount() > 0
                        ? 'Book "' . $old['title'] . '" was updated successfully.'
                        : 'No changes were made to the book record.');
                    header('Location: index.php');
                    exit;
                } catch (PDOException $ex) {
                    error_log('Update failed: ' . $ex->getMessage());
                    $errors['general'] = 'The book could not be updated. Please try again.';
                }
            }
        }
    }
}

$pageTitle  = 'Edit Book';
$activePage = '';
$mainClass  = 'form-page';
require __DIR__ . '/header.php';
?>
    <h2 class="page-title">Edit Book</h2>

<?php if (!$book): ?>
    <div class="card empty">
        <p>That book record could not be found. It may have been deleted, or the link is not valid.</p>
        <a href="index.php" class="btn btn-primary">Back to Book Records</a>
    </div>
<?php else: ?>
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

    <form method="post" action="edit.php?id=<?= (int)$book['id'] ?>" class="card form" novalidate>
        <?= csrf_field() ?>
        <input type="hidden" name="id" value="<?= (int)$book['id'] ?>">

        <div class="form-group">
            <label for="record_id">Record ID</label>
            <input type="text" id="record_id" value="<?= (int)$book['id'] ?>" readonly disabled>
        </div>

        <?php require __DIR__ . '/book_form.php'; ?>

        <div class="actions">
            <button type="submit" class="btn btn-primary">Update Book</button>
            <a href="index.php" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
<?php endif; ?>
<?php require __DIR__ . '/footer.php'; ?>
