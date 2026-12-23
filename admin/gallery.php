<?php
require __DIR__ . '/../app/manage-media.php';
manageGallery($conn);
$categories = [];
$catRes = $conn->query("SELECT * FROM gallery_categories ORDER BY name ASC");
while ($cat = $catRes->fetch_assoc()) {
    $categories[$cat['name']] = ucwords(str_replace('_', ' ', $cat['name']));
}

$edit = isset($_GET['edit_id']) ? $conn->execute_query('SELECT * FROM gallery WHERE id=?', [(int)$_GET['edit_id']])->fetch_assoc() : null;
include 'comman/header.php';
?>

<style>
    .mt-5 {
        margin-top: 10rem !important;
    }
</style>

<div class="container mt-5">

    <h2>Gallery & Category Management</h2>
    <hr>

    <h3>Manage Categories</h3>

    <div class="card mt-4">
        <div class="card-body">
            <form method="POST"><?= csrfInput() ?>
                <input type="hidden" name="id" value="<?= (int)($_GET['edit_category'] ?? 0) ?>">

                <label>Category Name</label>
                <input type="text" name="name" class="form-control" required value="<?php
if (isset($_GET['edit_category'])) {
    $id = intval($_GET['edit_category']);
    echo htmlspecialchars($conn->execute_query('SELECT name FROM gallery_categories WHERE id=?', [$id])->fetch_assoc()['name'] ?? '');
}
?>">

                <br>

                <?php if (isset($_GET['edit_category'])): ?>
                <button type="submit" name="update_category" class="btn btn-primary">Update Category</button>
                <a href="gallery.php" class="btn btn-secondary">Cancel</a>
                <?php else: ?>
                <button type="submit" name="add_category" class="btn btn-success">Add Category</button>
                <?php endif; ?>
            </form>
        </div>
    </div>

    <table class="table table-bordered mt-4">
        <tr>
            <th>#</th>
            <th>Category Name</th>
            <th>Action</th>
        </tr>

        <?php
$allCat = $conn->query("SELECT * FROM gallery_categories ORDER BY id DESC");
while ($row = $allCat->fetch_assoc()):
?>
        <tr>
            <td><?= htmlspecialchars((string)($row['id'])) ?></td>
            <td><?= htmlspecialchars(ucwords(str_replace('_',' ',$row['name']))) ?></td>
            <td>
                <a href="gallery.php?edit_category=<?= htmlspecialchars((string)($row['id'])) ?>" class="btn btn-warning btn-sm">Edit</a>
                <form class="d-inline" method="post" onsubmit="return confirm('Confirm deletion?')"><?= csrfInput() ?><button class="btn btn-danger btn-sm" name="delete_category" value="<?= (int)$row['id'] ?>">Delete</button></form>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>

    <hr>

    <h3>Manage Gallery</h3>

    <div class="card mb-4">
        <div class="card-body">

            <form method="POST" enctype="multipart/form-data"><?= csrfInput() ?>
                <input type="hidden" name="id" value="<?= htmlspecialchars((string)($edit['id'] ?? '')) ?>">

                <label>Select Category</label>
                <select name="category" class="form-control" required>
                    <?php foreach ($categories as $key=>$label): ?>
                    <option value="<?= htmlspecialchars($key) ?>" <?= ($edit['category'] ?? '') == $key ? 'selected':'' ?>>
                        <?= htmlspecialchars($label) ?>
                    </option>
                    <?php endforeach; ?>
                </select>

                <br>

                <label>Select images/videos (3 MB per file, 4 MB total)</label>
                <input type="file" name="media[]" class="form-control" <?= $edit ? "" : "multiple required" ?>>

                <?php if ($edit): ?>
                <br>
                <?php if ($edit['filetype']=='image'): ?>
                <img src="uploads/<?= htmlspecialchars((string)($edit['filename'])) ?>" width="150">
                <?php else: ?>
                <video src="uploads/<?= htmlspecialchars((string)($edit['filename'])) ?>" width="200" controls></video>
                <?php endif; ?>
                <?php endif; ?>

                <br><br>

                <?php if ($edit): ?>
                <button type="submit" name="update" class="btn btn-primary">Update</button>
                <a href="gallery.php" class="btn btn-secondary">Cancel</a>
                <?php else: ?>
                <button type="submit" name="submit" class="btn btn-success">Add Files</button>
                <?php endif; ?>
            </form>

        </div>
    </div>

    <?php foreach ($categories as $key=>$label): ?>
    <h3><?= htmlspecialchars($label) ?></h3>
    <div class="row">

        <?php
$res = $conn->execute_query("SELECT * FROM gallery WHERE category=? ORDER BY created_at DESC", [$key]);
while ($row = $res->fetch_assoc()):
?>
        <div class="col-md-3 mb-3">
            <?php if ($row['filetype']=='image'): ?>
            <img src="uploads/<?= htmlspecialchars((string)($row['filename'])) ?>" class="img-fluid">
            <?php else: ?>
            <video src="uploads/<?= htmlspecialchars((string)($row['filename'])) ?>" class="img-fluid" controls></video>
            <?php endif; ?>

            <br>
            <a href="gallery.php?edit_id=<?= htmlspecialchars((string)($row['id'])) ?>" class="btn btn-warning btn-sm">Edit</a>
            <form class="d-inline" method="post" onsubmit="return confirm('Confirm deletion?')"><?= csrfInput() ?><button class="btn btn-danger btn-sm" name="delete_id" value="<?= (int)$row['id'] ?>">Delete</button></form>
        </div>
        <?php endwhile; ?>

    </div>
    <?php endforeach; ?>

</div>

<?php
include 'comman/footer.php';
ob_end_flush();
?>