<?php
require __DIR__ . '/../app/manage-media.php';
manageTeam($conn);
$team = $conn->query("SELECT * FROM team ORDER BY id DESC");

// -----------------------
// FETCH SINGLE TEAM FOR EDIT
// -----------------------
$edit = null;
if (isset($_GET['edit_id'])) {
    $id = intval($_GET['edit_id']);
    $edit = $conn->query("SELECT * FROM team WHERE id=$id")->fetch_assoc();
}

include 'comman/header.php';
?>

<div class="container title-card">
    <h2>Team Management</h2>

    <!-- Add/Edit Form -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="POST" enctype="multipart/form-data"><?= csrfInput() ?>
                <input type="hidden" name="id" value="<?= htmlspecialchars((string)($edit['id'] ?? '')) ?>">

                <div class="row g-3">
                    <div class="col-md-4">
                        <label>Name</label>
                        <input type="text" name="name" class="form-control" required
                               value="<?= htmlspecialchars((string)($edit['name'] ?? '')) ?>">
                    </div>

                    <div class="col-md-4">
                        <label>Designation</label>
                        <input type="text" name="designation" class="form-control" required
                               value="<?= htmlspecialchars((string)($edit['designation'] ?? '')) ?>">
                    </div>

                    <div class="col-md-4">
                        <label>Photo (up to 3 MB)</label>
                        <input type="file" name="image" accept="image/jpeg,image/png,image/gif,image/webp" class="form-control" <?= $edit ? "" : "required" ?>>
                    </div>
                </div>

                <?php if ($edit && !empty($edit['image'])): ?>
                    <img src="uploads/team/<?= htmlspecialchars((string)($edit['image'])) ?>" width="100" class="mt-2 rounded shadow-sm">
                <?php endif; ?>

                <div class="row g-3 mt-2">
                    <div class="col-md-4">
                        <label>Facebook</label>
                        <input type="text" name="facebook" class="form-control"
                               value="<?= htmlspecialchars((string)($edit['facebook'] ?? '')) ?>">
                    </div>

                    <div class="col-md-4">
                        <label>Instagram</label>
                        <input type="text" name="instagram" class="form-control"
                               value="<?= htmlspecialchars((string)($edit['instagram'] ?? '')) ?>">
                    </div>

                    <div class="col-md-4">
                        <label>LinkedIn</label>
                        <input type="text" name="linkedin" class="form-control"
                               value="<?= htmlspecialchars((string)($edit['linkedin'] ?? '')) ?>">
                    </div>
                </div>

                <div class="mt-3">
                    <?php if ($edit): ?>
                        <button type="submit" name="update" class="btn btn-primary">Update</button>
                        <a href="team.php" class="btn btn-secondary">Cancel</a>
                    <?php else: ?>
                        <button type="submit" name="submit" class="btn btn-success">Add Member</button>
                    <?php endif; ?>
                </div>

            </form>
        </div>
    </div>

    <!-- Team Listing -->
    <div class="card">
        <div class="card-body">
            <table class="table table-bordered table-hover">
                <thead>
                <tr>
                    <th>ID</th>
                    <th>Photo</th>
                    <th>Name</th>
                    <th>Designation</th>
                    <th>Social Links</th>
                    <th>Action</th>
                </tr>
                </thead>

                <tbody>
                <?php while ($row = $team->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars((string)($row['id'])) ?></td>
                        <td>
                            <?php if (!empty($row['image'])): ?>
                                <img src="uploads/team/<?= htmlspecialchars((string)($row['image'])) ?>" width="60" class="rounded shadow-sm">
                            <?php endif; ?>
                        </td>
                        <td><?= htmlspecialchars((string)($row['name'])) ?></td>
                        <td><?= htmlspecialchars((string)($row['designation'])) ?></td>
                        <td>
                            <small>
                                FB: <?= htmlspecialchars((string)($row['facebook'] ?: '-')) ?><br>
                                IG: <?= htmlspecialchars((string)($row['instagram'] ?: '-')) ?><br>
                                IN: <?= htmlspecialchars((string)($row['linkedin'] ?: '-')) ?>
                            </small>
                        </td>
                        <td>
                            <a href="team.php?edit_id=<?= htmlspecialchars((string)($row['id'])) ?>" class="btn btn-warning btn-sm">Edit</a>
                            <form class="d-inline" method="post" onsubmit="return confirm('Confirm deletion?')"><?= csrfInput() ?><button class="btn btn-danger btn-sm" name="delete_id" value="<?= (int)$row['id'] ?>">Delete</button></form>
                        </td>
                    </tr>
                <?php endwhile; ?>
                </tbody>

            </table>
        </div>
    </div>

</div>

<?php include 'comman/footer.php'; ?>
