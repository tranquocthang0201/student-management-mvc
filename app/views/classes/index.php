<?php require __DIR__ . '/../layouts/header.php'; ?>
<main class="col-12">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <h1 class="h4 mb-0">Quản lý lớp học</h1>
        <a href="index.php?action=class-create" class="btn btn-success">+ Thêm lớp</a>
    </div>
    <?php require __DIR__ . '/../layouts/management-flash.php'; ?>
    <div class="table-responsive">
        <table class="table table-striped table-hover border align-middle">
            <thead class="table-dark">
                <tr>
                    <th scope="col">Mã lớp</th>
                    <th scope="col">Tên lớp</th>
                    <th scope="col">Ngành đào tạo</th>
                    <th scope="col" class="text-center">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!$classes): ?>
                    <tr><td colspan="4" class="text-center text-muted">Chưa có lớp học.</td></tr>
                <?php endif; ?>
                <?php foreach ($classes as $class): ?>
                    <tr>
                        <th scope="row"><?= htmlspecialchars($class['class_code']) ?></th>
                        <td><?= htmlspecialchars($class['class_name']) ?></td>
                        <td><?= htmlspecialchars($class['major_name']) ?></td>
                        <td>
                            <div class="d-flex justify-content-center gap-2">
                                <a href="index.php?action=class-edit&amp;id=<?= rawurlencode($class['class_code']) ?>"
                                   class="btn btn-warning btn-sm">Sửa</a>
                                <form method="post" action="index.php?action=class-delete"
                                      onsubmit="return confirm('Bạn có chắc muốn xóa lớp này?')">
                                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($this->csrfToken) ?>">
                                    <input type="hidden" name="id" value="<?= htmlspecialchars($class['class_code']) ?>">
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
