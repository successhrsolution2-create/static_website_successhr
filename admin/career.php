<?php
$columns = ['job_no','role_category','company_industry','job_profile','education','experience','salary_range','gender','job_location','job_timing','facilities','interview_type'];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['delete_id'])) {
        $conn->execute_query('DELETE FROM jobs WHERE id=?', [(int)$_POST['delete_id']]);
    } else {
        $values = array_map(fn($c) => field($c, 255, true), $columns);
        if (isset($_POST['update'])) {
            $values[] = (int)$_POST['id'];
            $conn->execute_query('UPDATE jobs SET ' . implode('=?, ', $columns) . '=? WHERE id=?', $values);
        } else {
            $conn->execute_query('INSERT INTO jobs (' . implode(',', $columns) . ') VALUES (' . implode(',', array_fill(0,count($columns),'?')) . ')', $values);
        }
    }
    header('Location: career.php', true, 303);
    exit;
}
// Fetch all jobs
// -----------------------
$jobs = $conn->query("SELECT * FROM jobs ORDER BY created_at DESC") or die("Fetch Error: " . $conn->error);

// -----------------------
// Fetch job for edit
// -----------------------
$edit = null;
if (isset($_GET['edit_id'])) {
    $id = intval($_GET['edit_id']);
    $result = $conn->query("SELECT * FROM jobs WHERE id=$id");
    if ($result && $result->num_rows > 0) {
        $edit = $result->fetch_assoc();
    } else {
        
        header("Location: career.php");
        exit;
    }
}

// -----------------------
// Include Header AFTER all redirects
// -----------------------
include 'comman/header.php';
?>

<div class="container title-card">
    <h2>Career / Jobs Management</h2>

    <!-- Add/Edit Job Form -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="POST"><?= csrfInput() ?>
                <input type="hidden" name="id" value="<?= htmlspecialchars((string)($edit['id'] ?? '')) ?>">
                <div class="row g-3">
                    <div class="col-md-2">
                        <label>Job No</label>
                        <input type="text" name="job_no" class="form-control" required value="<?= htmlspecialchars((string)($edit['job_no'] ?? '')) ?>">
                    </div>
                    <div class="col-md-2">
                        <label>Role Category</label>
                        <select name="role_category" class="form-control" required>
                            <option value="">Select</option>
                            <option value="On Role" <?= isset($edit['role_category']) && $edit['role_category']=='On Role'?'selected':'' ?>>On Role</option>
                            <option value="Off Role" <?= isset($edit['role_category']) && $edit['role_category']=='Off Role'?'selected':'' ?>>Off Role</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label>Company / Industry</label>
                        <input type="text" name="company_industry" class="form-control" required value="<?= htmlspecialchars((string)($edit['company_industry'] ?? '')) ?>">
                    </div>
                    <div class="col-md-4">
                        <label>Job Profile</label>
                        <input type="text" name="job_profile" class="form-control" required value="<?= htmlspecialchars((string)($edit['job_profile'] ?? '')) ?>">
                    </div>
                </div>

                <div class="row g-3 mt-2">
                    <div class="col-md-3">
                        <label>Education</label>
                        <input type="text" name="education" class="form-control" required value="<?= htmlspecialchars((string)($edit['education'] ?? '')) ?>">
                    </div>
                    <div class="col-md-2">
                        <label>Experience</label>
                        <input type="text" name="experience" class="form-control" required value="<?= htmlspecialchars((string)($edit['experience'] ?? '')) ?>">
                    </div>
                    <div class="col-md-3">
                        <label>Salary Range</label>
                        <input type="text" name="salary_range" class="form-control" required value="<?= htmlspecialchars((string)($edit['salary_range'] ?? '')) ?>">
                    </div>
                    <div class="col-md-2">
                        <label>Gender</label>
                        <input type="text" name="gender" class="form-control" required value="<?= htmlspecialchars((string)($edit['gender'] ?? '')) ?>">
                    </div>
                    <div class="col-md-2">
                        <label>Job Location</label>
                        <input type="text" name="job_location" class="form-control" required value="<?= htmlspecialchars((string)($edit['job_location'] ?? '')) ?>">
                    </div>
                </div>

                <div class="row g-3 mt-2">
                    <div class="col-md-2">
                        <label>Job Timing</label>
                        <input type="text" name="job_timing" class="form-control" required value="<?= htmlspecialchars((string)($edit['job_timing'] ?? '')) ?>">
                    </div>
                    <div class="col-md-5">
                        <label>Facilities</label>
                        <input type="text" name="facilities" class="form-control" required value="<?= htmlspecialchars((string)($edit['facilities'] ?? '')) ?>">
                    </div>
                    <div class="col-md-5">
                        <label>Interview Type</label>
                        <input type="text" name="interview_type" class="form-control" required value="<?= htmlspecialchars((string)($edit['interview_type'] ?? '')) ?>">
                    </div>
                </div>

                <div class="mt-3">
                    <?php if($edit): ?>
                        <button type="submit" name="update" class="btn btn-primary">Update Job</button>
                        <a href="career.php" class="btn btn-secondary">Cancel</a>
                    <?php else: ?>
                        <button type="submit" name="submit" class="btn btn-success">Add Job</button>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>

    <!-- Jobs Table -->
    <div class="card">
        <div class="card-body">
            <table class="table table-bordered table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Job No</th>
                        <th>Role Category</th>
                        <th>Company / Industry</th>
                        <th>Job Profile</th>
                        <th>Education</th>
                        <th>Experience</th>
                        <th>Salary</th>
                        <th>Gender</th>
                        <th>Location</th>
                        <th>Timing</th>
                        <th>Facilities</th>
                        <th>Interview</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = $jobs->fetch_assoc()): ?>
                        <tr>
                            <td><?= htmlspecialchars((string)($row['id'])) ?></td>
                            <td><?= htmlspecialchars((string)($row['job_no'])) ?></td>
                            <td><?= htmlspecialchars((string)($row['role_category'])) ?></td>
                            <td><?= htmlspecialchars((string)($row['company_industry'])) ?></td>
                            <td><?= htmlspecialchars((string)($row['job_profile'])) ?></td>
                            <td><?= htmlspecialchars((string)($row['education'])) ?></td>
                            <td><?= htmlspecialchars((string)($row['experience'])) ?></td>
                            <td><?= htmlspecialchars((string)($row['salary_range'])) ?></td>
                            <td><?= htmlspecialchars((string)($row['gender'])) ?></td>
                            <td><?= htmlspecialchars((string)($row['job_location'])) ?></td>
                            <td><?= htmlspecialchars((string)($row['job_timing'])) ?></td>
                            <td><?= htmlspecialchars((string)($row['facilities'])) ?></td>
                            <td><?= htmlspecialchars((string)($row['interview_type'])) ?></td>
                            <td>
                                <a href="career.php?edit_id=<?= htmlspecialchars((string)($row['id'])) ?>" class="btn btn-warning btn-sm">Edit</a>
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
