<?php
// index.php - READ: display saved books with Edit and Delete actions
require __DIR__ . '/db.php';
require __DIR__ . '/functions.php';

$books = [];
$loadError = null;
try {
    $books = $pdo->query(
        'SELECT id, title, author, isbn, category, publication_year, copies, status, created_at
         FROM books
         ORDER BY created_at DESC, id DESC'
    )->fetchAll();
} catch (PDOException $ex) {
    error_log('Select failed: ' . $ex->getMessage());
    $loadError = 'Unable to load book records. Make sure the "books" table exists.';
}

$pageTitle  = 'Book Records';
$activePage = 'index';
require __DIR__ . '/header.php';
?>
    <div class="page-head">
        <h2 class="page-title">Book Records</h2>
        <a href="create.php" class="btn btn-primary">+ Add New Book</a>
    </div>

    <?php if ($loadError): ?>
        <div class="alert alert-error" role="alert"><?= e($loadError) ?></div>
    <?php elseif (!$books): ?>
        <div class="card empty">No records found. <a href="create.php">Add the first book</a>.</div>
    <?php else: ?>
        <p class="muted">Total records: <strong><?= count($books) ?></strong></p>
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Title</th>
                        <th>Author</th>
                        <th>ISBN</th>
                        <th>Category</th>
                        <th>Year</th>
                        <th>Copies</th>
                        <th>Status</th>
                        <th>Date Added</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($books as $book): ?>
                    <tr>
                        <td data-label="#"><?= (int)$book['id'] ?></td>
                        <td data-label="Title"><?= e($book['title']) ?></td>
                        <td data-label="Author"><?= e($book['author']) ?></td>
                        <td data-label="ISBN"><?= e($book['isbn']) ?></td>
                        <td data-label="Category"><?= e($book['category']) ?></td>
                        <td data-label="Year"><?= (int)$book['publication_year'] ?></td>
                        <td data-label="Copies"><?= (int)$book['copies'] ?></td>
                        <td data-label="Status">
                            <span class="badge badge-<?= strtolower(e($book['status'])) ?>"><?= e($book['status']) ?></span>
                        </td>
                        <td data-label="Date Added"><?= e(date('M d, Y h:i A', strtotime($book['created_at']))) ?></td>
                        <td data-label="Actions" class="row-actions">
                            <a href="edit.php?id=<?= (int)$book['id'] ?>" class="btn btn-small btn-secondary">Edit</a>
                            <a href="delete.php?id=<?= (int)$book['id'] ?>" class="btn btn-small btn-danger">Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
<?php require __DIR__ . '/footer.php'; ?>
