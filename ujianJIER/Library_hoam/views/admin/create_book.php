<?php
$title = "Add Book";
include "views/template/header.php";
?>
<div class="container mt-5">
    <h3>Add New Book</h3>
    <form method="post" action="/store-book">
        <div class="mb-3">
            <label>Title</label>
            <input name="title" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Author</label>
            <input name="author" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Year</label>
            <input name="year" type="number" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Quantity</label>
            <input name="stock" type="number" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Category</label>
            <select name="category_id" class="form-control" required>
                <option value="">Select category</option>
                <?php foreach ($categories as $c): ?>
                    <option value="<?= $c['id'] ?>"><?= $c['category_name'] ?></option>
                <?php endforeach ?>
            </select>
        </div>
        <button class="btn btn-primary">Save</button>
    </form>
</div>
<?php include "views/template/footer.php"; ?>
