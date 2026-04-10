<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="container mt-5">
    <div class="card mx-auto" style="max-width: 600px;">
        <div class="card-body text-center">
            <?php if (!empty($user['profile_image'])): ?>
                <img src="<?= base_url('uploads/profiles/' . esc($user['profile_image'])) ?>" class="rounded-circle mb-3" style="width: 150px; height: 150px; object-fit: cover;">
            <?php else: ?>
                <div class="bg-secondary rounded-circle d-inline-block mb-3" style="width: 150px; height: 150px;"></div>
            <?php endif; ?>
            
            <h2>Welcome, <?= esc($user['name']) ?></h2>
            <p>Email: <?= esc($user['email']) ?></p>
            <hr>
            <dl class="row text-start">
                <dt class="col-sm-4">Student ID</dt> <dd class="col-sm-8"><?= esc($user['student_id'] ?: 'N/A') ?></dd>
                <dt class="col-sm-4">Course</dt> <dd class="col-sm-8"><?= esc($user['course'] ?: 'N/A') ?></dd>
                <dt class="col-sm-4">Section</dt> <dd class="col-sm-8"><?= esc($user['section'] ?: 'N/A') ?></dd>
            </dl>
            <a href="<?= base_url('/logout') ?>">Logout</a>
    </div>
</div>
<?= $this->endSection() ?>