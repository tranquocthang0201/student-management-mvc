<?php require __DIR__ . '/../layouts/header.php'; ?>
<main class="col-md-8 offset-md-2">
    <div class="card shadow-sm">
        <div class="card-header">
            <h1 class="h4 mb-0"><?= $editing ? 'Sửa lớp học' : 'Thêm lớp học' ?></h1>
        </div>
        <div class="card-body">
            <?php if ($error !== ''): ?>
                <div class="alert alert-danger" role="alert"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>
            <?php if (!$majors): ?>
                <div class="alert alert-warning" role="status">
                    Hãy <a href="index.php?action=major-create" class="alert-link">thêm ngành đào tạo</a> trước khi lưu lớp.
                </div>
            <?php endif; ?>
            <form method="post" action="<?= htmlspecialchars($formUrl) ?>">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($this->csrfToken) ?>">
                <div class="mb-3">
                    <label for="class-code" class="form-label">Mã lớp</label>
                    <input type="text" id="class-code" name="class_code" class="form-control" maxlength="15"
                           value="<?= htmlspecialchars($code) ?>" <?= $editing ? 'readonly' : 'required' ?>>
                </div>
                <div class="mb-3">
                    <label for="class-name" class="form-label">Tên lớp</label>
                    <input type="text" id="class-name" name="class_name" class="form-control" maxlength="100"
                           value="<?= htmlspecialchars($name) ?>" required>
                </div>
                <div class="mb-3">
                    <label for="class-major" class="form-label">Ngành đào tạo</label>
                    <select id="class-major" name="major_code" class="form-select" required>
                        <option value="">Chọn ngành đào tạo</option>
                        <?php foreach ($majors as $major): ?>
                            <option value="<?= htmlspecialchars($major['major_code']) ?>" <?= $majorCode === $major['major_code'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($major['major_name']) ?> (<?= htmlspecialchars($major['major_code']) ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary" <?= !$majors ? 'disabled' : '' ?>>
                    <?= $editing ? 'Lưu thay đổi' : 'Thêm lớp' ?>
                </button>
                <a href="index.php?action=classes" class="btn btn-secondary">Hủy</a>
            </form>
        </div>
    </div>
</main>
<?php require __DIR__ . '/../layouts/footer.php'; ?>
