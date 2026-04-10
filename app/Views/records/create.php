<?= session()->getFlashdata('success') ?>
<?= isset($validation) ? $validation->listErrors() : '' ?>

<form action="/records/store" method="post">
    <div class="mb-3">
        <label class="form-label">Title</label>
        <input type="text" name="title" class="form-control" value="<?= set_value('title') ?>">
    </div>
    <div class="mb-3">
        <label class="form-label">Description</label>
        <textarea name="description" class="form-control"><?= set_value('description') ?></textarea>
    </div>
    <div class="mb-3">
        <label class="form-label">Field 1</label>
        <input type="text" name="field1" class="form-control" value="<?= set_value('field1') ?>">
    </div>
    <div class="mb-3">
        <label class="form-label">Field 2</label>
        <input type="text" name="field2" class="form-control" value="<?= set_value('field2') ?>">
    </div>
    <button type="submit" class="btn btn-primary">Save</button>
</form>