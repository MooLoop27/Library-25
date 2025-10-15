<?php
$title = "CREATE BOOK";
require_once "views/template/header.php";
?>

<div class="container mt-5 shadow p-3">
    <div class="d-flex justify-content-between">
        <a href="/dashboard">Back To Dashboard</a>
        <p>Create Book</p>
    </div>
    <form method="POST" action="/create-book">
        <div class="row">
            <div class="col-12 col-lg-6">
                <div class="form-group mb-3">
                    <label for="category_id">Choose Category</label>
                    <select class="form-control" name="category_id">
                        <option value="">-- Choose Category --</option>
                        <?php foreach ($data['categories'] as $cat) : ?>
                            <option value="<?= $cat['id'] ?>">
                                <?= $cat['category_name'] ?>
                            </option>
                        <?php endforeach ?>
                    </select>
                </div>
            </div>
            <div class="col-12 col-lg-6">
                <div class="form-group mb-3">
                    <label for="title">Title</label>
                    <input
                        class="form-control"
                        name="title"
                        placeholder="Title" />
                </div>
            </div>
            <div class="col-12 col-lg-6">
                <div class="form-group mb-3">
                    <label for="Author">Author</label>
                    <input
                        class="form-control"
                        name="author"
                        placeholder="Author" />
                </div>
            </div>
            <div class="col-12 col-lg-6">
                <div class="form-group mb-3">
                    <label for="year">Year</label>
                    <input
                        type="number"
                        class="form-control"
                        name="year"
                        placeholder="Year" />
                </div>
            </div>
            <div class="col-12 col-lg-6">
                <div class="form-group mb-3">
                    <label for="Qty">Qty</label>
                    <input
                        type="number"
                        class="form-control"
                        name="qty"
                        placeholder="Qty" />
                </div>
            </div>
            <div class="col-12 col-lg-6">
                <button class="btn btn-success" type="submit">Submit</button>
            </div>
        </div>
    </form>
</div>

<?php if (!empty($data['books'])) : ?>
    <div class="container mt-4">
        <div class="row">
            <?php foreach ($data['books'] as $b) : ?>
                <div class="col-12 col-md-6 col-lg-4 mb-3">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title"><?= htmlspecialchars($b['title']) ?></h5>
                            <h6 class="card-subtitle mb-2 text-muted"><?= htmlspecialchars($b['author']) ?> - <?= htmlspecialchars($b['year']) ?></h6>
                            <p class="card-text">Category: <?= htmlspecialchars($b['category_name']) ?></p>
                            <p class="card-text">Qty: <?= htmlspecialchars($b['qty']) ?></p>
                            <a href="/delete-book?id=<?= $b['id'] ?>" class="card-link text-danger" onclick="return confirm('Delete this book?')">Delete</a>
                        </div>
                    </div>
                </div>
            <?php endforeach ?>
        </div>
    </div>
<?php endif ?>

<?php require_once "views/template/footer.php" ?>