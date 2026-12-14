<?php
// header.php - shared page header. Set $pageTitle and $activePage before including.
$flash = flash_get();
$activePage = $activePage ?? '';
$mainClass  = $mainClass ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle ?? 'Library Book Inventory') ?> | Library Book Inventory</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<header class="site-header">
    <div class="container header-inner">
        <h1 class="brand">Library Book Inventory</h1>
        <button type="button" class="nav-toggle" id="navToggle" aria-label="Toggle navigation" aria-expanded="false" aria-controls="siteNav">
            <span></span><span></span><span></span>
        </button>
        <nav class="nav" id="siteNav">
            <a href="index.php" class="<?= $activePage === 'index' ? 'active' : '' ?>">Book Records</a>
            <a href="create.php" class="<?= $activePage === 'create' ? 'active' : '' ?>">Add Book</a>
        </nav>
    </div>
</header>

<main class="container <?= e($mainClass ?? '') ?>">
<?php if ($flash): ?>
    <div class="alert alert-<?= e($flash['type']) ?>" role="status"><?= e($flash['message']) ?></div>
<?php endif; ?>
