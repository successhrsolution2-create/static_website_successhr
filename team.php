<?php include 'comman/header.php'; ?>

<div class="container-fluid page-header py-5 mb-5" style="background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), url(assets/img/banner_1.jpeg) center center/cover no-repeat;">
    <div class="container py-5">
        <h1 class="display-3 text-white mb-3">Our Team</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb text-uppercase">
                <li class="breadcrumb-item"><a class="text-white" href="index.php">Home</a></li>
                <li class="breadcrumb-item text-white active">Team</li>
            </ol>
        </nav>
    </div>
</div>

<div class="container-fluid py-5 bg-light">
    <div class="container">
        <div class="text-center mx-auto mb-5" style="max-width: 700px;">
            <h1 class="display-5">Meet Our Professional Team</h1>
            <hr class="w-25 mx-auto bg-primary">
        </div>

        <div class="row g-4">
            <?php
            include 'admin/common/db_connection.php';
            $team = $conn->query("SELECT * FROM team ORDER BY id ASC");

            while($row = $team->fetch_assoc()):
            ?>
            <div class="col-lg-3 col-md-4 col-sm-6">
                <div class="team-card shadow bg-white rounded text-center p-3">
                    <img src="admin/uploads/team/<?= rawurlencode($row['image']); ?>" class="img-fluid rounded-circle mb-3" 
                         style="width:150px; height:150px; object-fit:cover;"
                         alt="<?= htmlspecialchars($row['name']); ?>">

                    <h5 class="mb-1"><?= htmlspecialchars($row['name']); ?></h5>
                    <p class="text-primary mb-2"><?= htmlspecialchars($row['designation']); ?></p>

                    <div class="d-flex justify-content-center">
                        <?php if (!empty($row['facebook'])): ?>
                            <a href="<?= htmlspecialchars($row['facebook']); ?>" class="btn btn-outline-primary btn-sm mx-1"><i class="fab fa-facebook-f"></i></a>
                        <?php endif; ?>

                        <?php if (!empty($row['instagram'])): ?>
                            <a href="<?= htmlspecialchars($row['instagram']); ?>" class="btn btn-outline-danger btn-sm mx-1"><i class="fab fa-instagram"></i></a>
                        <?php endif; ?>

                        <?php if (!empty($row['linkedin'])): ?>
                            <a href="<?= htmlspecialchars($row['linkedin']); ?>" class="btn btn-outline-info btn-sm mx-1"><i class="fab fa-linkedin-in"></i></a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </div>
</div>

<?php include 'comman/footer.php'; ?>
