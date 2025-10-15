
<?php
$title = "Edit Book";
include "views/template/header.php";
?>
<div class="container mt-5">
    <h3>Edit Book</h3>
    <form method="post" action="/update-book">
        <input type="hidden" name="id" value="<?= $book['id'] ?>">

        <div class="mb-3">
            <label>Title</label>
            <input name="title" class="form-control" value="<?= htmlspecialchars($book['title']) ?>" required>
        </div>

        <div class="mb-3">
            <label>Author</label>
            <input name="author" class="form-control" value="<?= htmlspecialchars($book['author']) ?>" required>
        </div>

        <div class="mb-3">
            <label>Year</label>
            <input name="year" type="number" class="form-control" value="<?= htmlspecialchars($book['year']) ?>" required>
        </div>

        <div class="mb-3">
            <label>Quantity</label>
            <input name="stock" type="number" class="form-control" value="<?= htmlspecialchars($book['stock']) ?>" required>
        </div>

        <div class="mb-3">
            <label>Category</label>
            <select name="category_id" class="form-control" required>
                <option value="">Select category</option>
                <?php foreach ($data as $c): ?>
                    <option value="<?= $c['id'] ?>" <?= ($book['category_id'] == $c['id']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($c['category_name']) ?>
                    </option>
                <?php endforeach ?>
            </select>
        </div>

        <button class="btn btn-primary">Update</button>
    </form>
</div>
<?php include "views/template/footer.php"; ?>
