<?php
// delete.php - DELETE: GET shows a confirmation page only; POST performs the deletion
require __DIR__ . '/db.php';
require __DIR__ . '/functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = valid_id($_POST['id'] ?? null);

    if (!csrf_valid()) {
        flash_set('error', 'Your session expired. Please try deleting again.');
    } elseif ($id === null) {
        flash_set('error', 'Invalid book id. Nothing was deleted.');
    } else {
        try {
            $check = $pdo->prepare('SELECT title FROM books WHERE id = :id');
            $check->execute([':id' => $id]);
            $row = $check->fetch();

            if (!$row) {
                flash_set('error', 'That book record no longer exists.');
            } else {
                // Prepared DELETE - the primary key in WHERE removes only this record
                $del = $pdo->prepare('DELETE FROM books WHERE id = :id');
                $del->execute([':id' => $id]);
                flash_set('success', 'Book "' . $row['title'] . '" was deleted successfully.');
            }
        } catch (PDOException $ex) {
            error_log('Delete failed: ' . $ex->getMessage());
            flash_set('error', 'The book could not be deleted. Please try again.');
        }
    }
    header('Location: index.php');
    exit;
}

// GET: confirmation page (nothing is deleted here)
$id   = valid_id($_GET['id'] ?? null);
$book = false;
if ($id !== null) {
    $stmt = $pdo->prepare('SELECT id, title, author, isbn, category, publication_year, copies, status FROM books WHERE id = :id');
    $stmt->execute([':id' => $id]);
    $book = $stmt->fetch();
}

$pageTitle  = 'Delete Book';
$activePage = '';
$mainClass  = 'form-page';
require __DIR__ . '/header.php';
?>
    <h2 class="page-title">Delete Book</h2>

<?php if (!$book): ?>
    <div class="card empty">
        <p>That book record could not be found. It may have been deleted, or the link is not valid.</p>
        <a href="index.php" class="btn btn-primary">Back to Book Records</a>
    </div>
<?php else: ?>
    <div class="card form">
        <div class="alert alert-warning" role="alert">
            Are you sure you want to delete this book? This action cannot be undone.
        </div>
        <dl class="details">
            <dt>Title</dt><dd><?= e($book['title']) ?></dd>
            <dt>Author</dt><dd><?= e($book['author']) ?></dd>
            <dt>ISBN</dt><dd><?= e($book['isbn']) ?></dd>
            <dt>Category</dt><dd><?= e($book['category']) ?></dd>
            <dt>Year / Copies</dt><dd><?= (int)$book['publication_year'] ?> &middot; <?= (int)$book['copies'] ?> copies</dd>
            <dt>Status</dt><dd><?= e($book['status']) ?></dd>
        </dl>
        <form method="post" action="delete.php" class="actions">
            <?= csrf_field() ?>
            <input type="hidden" name="id" value="<?= (int)$book['id'] ?>">
            <button type="submit" class="btn btn-danger">Yes, Delete</button>
            <a href="index.php" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
<?php endif; ?>
<?php require __DIR__ . '/footer.php'; ?>
