<?php
$title = "Edit Book";
include "views/template/header.php";
?>

<div class="container mt-5">
    <h3>Edit Book</h3>
    <form method="POST" action="/update-book?id=<?= $book['id'] ?>">
        <div class="mb-3">
            <label>Title</label>
            <input type="text" class="form-control" name="title" value="<?= $book['title'] ?>" required>
        </div>
        <div class="mb-3">
            <label>Author</label>
            <input type="text" class="form-control" name="author" value="<?= $book['author'] ?>" required>
        </div>
        <div class="mb-3">
            <label>Year</label>
            <input type="number" class="form-control" name="year" value="<?= $book['year'] ?>">
        </div>
        <div class="mb-3">
            <label>Stock</label>
            <input type="number" class="form-control" name="stock" value="<?= $book['stock'] ?>">
        </div>
        <div class="d-grid gap-2">
            <button type="submit" class="btn btn-success">Update</button>
        </div>
    </form>
</div>

<?php include "views/template/footer.php"; ?>
