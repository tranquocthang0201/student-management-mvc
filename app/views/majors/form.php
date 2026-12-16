<?php require __DIR__ . '/../layouts/header.php'; ?>
<main class="col-md-8 offset-md-2">
    <div class="card shadow-sm">
        <div class="card-header">
            <h1 class="h4 mb-0"><?= $editing ? 'Sửa ngành đào tạo' : 'Thêm ngành đào tạo' ?></h1>
        </div>
        <div class="card-body">
            <?php if ($error !== ''): ?>
                <div class="alert alert-danger" role="alert"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>
            <form method="post" action="<?= htmlspecialchars($formUrl) ?>">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($this->csrfToken) ?>">
                <div class="mb-3">
                    <label for="major-code" class="form-label">Mã ngành</label>
                    <input type="text" id="major-code" name="major_code" class="form-control" maxlength="5"
                           value="<?= htmlspecialchars($code) ?>" <?= $editing ? 'readonly' : 'required' ?>>
                </div>
                <div class="mb-3">
                    <label for="major-name" class="form-label">Tên ngành</label>
                    <input type="text" id="major-name" name="major_name" class="form-control" maxlength="100"
                           value="<?= htmlspecialchars($name) ?>" required>
                </div>
                <button type="submit" class="btn btn-primary"><?= $editing ? 'Lưu thay đổi' : 'Thêm ngành' ?></button>
                <a href="index.php?action=majors" class="btn btn-secondary">Hủy</a>
            </form>
        </div>
    </div>
</main>
<?php require __DIR__ . '/../layouts/footer.php'; ?>
