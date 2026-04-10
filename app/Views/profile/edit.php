<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="container mt-5">
    <form action="<?= base_url('profile/update') ?>" method="POST" enctype="multipart/form-data"> <div class="card">
            <div class="card-header">Edit Profile</div>
            <div class="card-body">
                <div class="text-center mb-3">
                    <img id="preview" src="<?= !empty($user['profile_image']) ? base_url('uploads/profiles/'.$user['profile_image']) : '#' ?>" style="width: 100px; height: 100px; object-fit: cover;" class="rounded-circle">
                    <input type="file" name="profile_image" class="form-control mt-2" onchange="previewImage(event)" accept="image/*">
                </div>
                
                <div class="mb-3">
                    <label>Full Name</label>
                    <input type="text" name="name" class="form-control" value="<?= old('name', esc($user['name'])) ?>">
                </div>
                <button type="submit" class="btn btn-success">Save Changes</button>
            </div>
        </div>
    </form>
</div>

<script>
function previewImage(event) {
    const reader = new FileReader(); // [cite: 126]
    reader.onload = (e) => document.getElementById('preview').src = e.target.result; // [cite: 127]
    reader.readAsDataURL(event.target.files[0]); // [cite: 128]
}
</script>
<?= $this->endSection() ?>