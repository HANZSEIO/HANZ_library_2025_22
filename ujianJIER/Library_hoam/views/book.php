<?php
$title = "Book";
include "template/header.php";
?>

<div class="container mt-5 shadow p-3">
    <div class="d-flex justify-content-between">
        <a href="/">Back To Home</a>
        <p>List Book</p>
        <?php if ($isLogin) : ?>
            <a href="/logout">Logout</a>
        <?php endif; ?>
    </div>

    <!-- Form Pencarian dan Filter -->
    <form method="GET" action="/book" class="row">
        <div class="col-12 cola-md-4">
            <div class="input-group input-group-sm mb-3">
                <input
                    type="text"
                    class="form-control"
                    name="search"
                    placeholder="Search book title here..."
                    value="<?= $_GET['search'] ?? '' ?>">
            </div>
        </div>
        <div class="col-12 col-md-4">
            <div class="input-group input-group-sm mb-3">
                <select class="form-control" name="category_id">
                    <option value="">-- Choose Category --</option>
                    <?php foreach ($data as $book) : ?>
                        <option value="<?= $book['id'] ?>" <?= ($_GET['category_id'] ?? '') == $book['id'] ? 'selected' : '' ?>>
                            <?= $book['category_name'] ?>
                        </option>
                    <?php endforeach ?>
                </select>
            </div>
        </div>
        <div class="col-12 col-md-4">
            <div class="d-grid gap-1">
                <button class="rounded btn-success" type="submit">Submit</button>
            </div>
        </div>
    </form>

    <!-- Hasil Buku -->
    <div class="mt-4">
        <h5>Result:</h5>
        <?php if (!empty($books)) : ?>
            <ul>
                <?php foreach ($books as $b) : ?>
                    <li>
                        <strong><?= $b['title'] ?></strong> by <?= $b['author'] ?> (<?= $b['year'] ?>) - Stock: <?= $b['stock'] ?>
                    </li>
                <?php endforeach ?>
            </ul>
        <?php else : ?>
            <p>No books found.</p>
        <?php endif ?>
    </div>
</div>

<?php include "template/footer.php" ?>
