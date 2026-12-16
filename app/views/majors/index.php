<?php require __DIR__ . '/../layouts/header.php'; ?>
<main class="col-12">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <h1 class="h4 mb-0">Quản lý ngành đào tạo</h1>
        <a href="index.php?action=major-create" class="btn btn-success">+ Thêm ngành</a>
    </div>
    <?php require __DIR__ . '/../layouts/management-flash.php'; ?>
    <div class="table-responsive">
        <table class="table table-striped table-hover border align-middle">
            <thead class="table-dark">
                <tr>
                    <th scope="col">Mã ngành</th>
                    <th scope="col">Tên ngành</th>
                    <th scope="col" class="text-center">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!$majors): ?>
                    <tr><td colspan="3" class="text-center text-muted">Chưa có ngành đào tạo.</td></tr>
                <?php endif; ?>
                <?php foreach ($majors as $major): ?>
                    <tr>
                        <th scope="row"><?= htmlspecialchars($major['major_code']) ?></th>
                        <td><?= htmlspecialchars($major['major_name']) ?></td>
                        <td>
                            <div class="d-flex justify-content-center gap-2">
                                <a href="index.php?action=major-edit&amp;id=<?= rawurlencode($major['major_code']) ?>"
                                   class="btn btn-warning btn-sm">Sửa</a>
                                <form method="post" action="index.php?action=major-delete"
                                      onsubmit="return confirm('Bạn có chắc muốn xóa ngành này?')">
                                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($this->csrfToken) ?>">
                                    <input type="hidden" name="id" value="<?= htmlspecialchars($major['major_code']) ?>">
                                    <button type="submit" class="btn btn-danger btn-sm">Xóa</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</main>
<?php require __DIR__ . '/../layouts/footer.php'; ?>
