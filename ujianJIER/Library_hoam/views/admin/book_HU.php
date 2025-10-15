<?php
$title = "Book List";
include "views/template/header.php";
?>
<div class="container mt-5 shadow p-3">
    <div class="d-flex justify-content-between">
        <h3>Book List</h3>
        <a href="/create-book" class="btn btn-success btn-sm">+ Add New Book</a>
    </div>

    <table class="table mt-3">
        <thead>
            <tr>
                <th>#</th>
                <th>Title</th>
                <th>Author</th>
                <th>Year</th>
                <th>Stock</th>
                <th>Category</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($books as $b) : ?>
                <tr>
                    <td><?= $b['id'] ?></td>
                    <td><?= $b['title'] ?></td>
                    <td><?= $b['author'] ?></td>
                    <td><?= $b['year'] ?></td>
                    <td><?= $b['stock'] ?></td>
                    <td><?= $b['category_name'] ?></td>
                    <td>
                        <a href="/edit-book/<?= $b['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                        <a href="/delete-book/<?= $b['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this book?')">Delete</a>
                    </td>
                </tr>
            <?php endforeach ?>
        </tbody>
    </table>
</div>
<?php include "views/template/footer.php"; ?>
