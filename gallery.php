<?php include 'comman/header.php'; ?>

<style>
    .nav-tabs .nav-link {
        color: #555;
        font-weight: 500;
        border: none;
        padding: 12px 20px;
        transition: all 0.3s ease;
        border-bottom: 2px solid transparent;
    }

    .nav-tabs .nav-link:hover {
        color: #0d6efd;
        border-bottom: 2px solid #0d6efd;
    }

    .nav-tabs .nav-link.active {
        color: #0d6efd;
        border-bottom: 3px solid #0d6efd;
        font-weight: 600;
    }

    .tab-content {
        padding-top: 20px;
    }

    .gallery-item {
        width: 100%;
        height: 260px;
        overflow: hidden;
        border-radius: 8px;
        position: relative;
        background: #000;
    }

    .gallery-item img,
    .gallery-item video {
        width: 100%;
        height: 100%;
        object-fit: cover;
        border-radius: 8px;
    }

    .gallery-item:hover {
        transform: scale(1.05);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.3);
    }
</style>

<div class="container-fluid page-header py-5 mb-5"
    style="background: linear-gradient(rgba(0,0,0,.7), rgba(0,0,0,.7)), url(assets/img/banner_1.jpeg) center/cover;">
    <div class="container py-5">
        <h1 class="display-3 text-white mb-3">Our Gallery</h1>
    </div>
</div>

<div class="container-fluid py-5 bg-light">
    <div class="container">

        <?php
include 'admin/common/db_connection.php';

$categories = [];
$catRes = $conn->query("SELECT * FROM gallery_categories ORDER BY name ASC");
while ($cat = $catRes->fetch_assoc()) {
    $safeId = preg_replace('/[^a-z0-9]/', '_', strtolower($cat['name']));
    $categories[] = [
        'name' => $cat['name'],
        'label' => ucwords(str_replace('_',' ',$cat['name'])),
        'id' => $safeId
    ];
}
?>

        <!-- Tabs -->
        <ul class="nav nav-tabs mb-4 justify-content-center" role="tablist">
            <?php foreach($categories as $i => $cat): ?>
            <li class="nav-item">
                <button class="nav-link <?= $i==0?'active':'' ?>" data-bs-toggle="tab"
                    data-bs-target="#<?= $cat['id'] ?>" type="button">
                    <?= htmlspecialchars($cat['label']) ?>
                </button>
            </li>
            <?php endforeach; ?>
        </ul>

        <!-- Tab Content -->
        <div class="tab-content">

            <?php foreach($categories as $i => $cat): ?>
            <div class="tab-pane fade <?= $i==0?'show active':'' ?>" id="<?= $cat['id'] ?>">
                <div class="row g-4">

                    <?php
$gallery = $conn->execute_query("SELECT * FROM gallery WHERE category=? ORDER BY created_at DESC", [$cat['name']]);

if ($gallery->num_rows > 0):
while ($row = $gallery->fetch_assoc()):
$filePath = "admin/uploads/".rawurlencode($row['filename']);
?>

                    <div class="col-lg-4 col-md-6 col-sm-6">
                        <?php if($row['filetype']=='image'): ?>
                        <a href="<?= $filePath ?>" data-lightbox="<?= $cat['id'] ?>">
                            <div class="gallery-item">
                                <img loading="lazy" src="<?= $filePath ?>" alt="">
                            </div>
                        </a>

                        <?php elseif($row['filetype']=='video'): ?>
                        <div class="gallery-item">
                            <video controls>
                                <source src="<?= $filePath ?>">
                            </video>
                        </div>
                        <?php endif; ?>
                    </div>

                    <?php endwhile; else: ?>
                    <div class="col-12 text-center">
                        <p>No media available in this category.</p>
                    </div>
                    <?php endif; ?>

                </div>
            </div>
            <?php endforeach; ?>

        </div>
    </div>
</div>

<?php include 'comman/footer.php'; ?>