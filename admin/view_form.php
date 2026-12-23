<?php
include 'comman/header.php';


$result = $conn->query("SELECT * FROM contact_submissions ORDER BY created_at DESC");
?>

<div class="container mt-5">
    <h2 class="mb-4">Contact Form Submissions</h2>
    
    <div class="row g-4">
        <?php if($result->num_rows > 0): ?>
            <?php while($row = $result->fetch_assoc()): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="card shadow-sm h-100">
                        <div class="card-header bg-primary text-white">
                            <strong><?= htmlspecialchars($row['name'] ?? ''); ?></strong>
                        </div>
                        <div class="card-body">
                            <p><strong>Phone:</strong> <?= htmlspecialchars($row['phone'] ?? ''); ?></p>
                            <p><strong>Email:</strong> <?= htmlspecialchars($row['email'] ?? ''); ?></p>
                            <p><strong>Qualification:</strong> <?= htmlspecialchars($row['qualification'] ?? ''); ?></p>
                            <p><strong>Location:</strong> <?= htmlspecialchars($row['location'] ?? ''); ?></p>
                            <p><strong>Message:</strong><br><?= nl2br(htmlspecialchars($row['message'] ?? '')); ?></p>
                        </div>
                        <div class="card-footer text-muted">
                            Submitted At: <?= $row['created_at']; ?>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="col-12">
                <div class="alert alert-info text-center">No submissions yet</div>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include 'comman/footer.php'; ?>
