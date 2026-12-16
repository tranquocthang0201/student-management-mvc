<?php

require_once __DIR__ . '/ManagementController.php';
require_once __DIR__ . '/../models/ClassModel.php';
require_once __DIR__ . '/../models/MajorModel.php';

class ClassController extends ManagementController {
    private $classModel;
    private $majorModel;

    public function __construct() {
        parent::__construct();
        $db = new DataBase();
        $this->classModel = new ClassModel($db);
        $this->majorModel = new MajorModel($db);
    }

    public function index() {
        $classes = $this->classModel->all();
        $flash = $this->takeFlash('classes');
        require __DIR__ . '/../views/classes/index.php';
    }

    public function create() {
        $this->form();
    }

    public function edit($id = null) {
        $class = is_string($id) && $id !== '' ? $this->classModel->findById($id) : false;
        if (!$class) {
            $this->redirectToList('classes', 'Không tìm thấy lớp.', 'warning');
        }
        $this->form($class);
    }

    private function form($class = null) {
        $editing = $class !== null;
        $code = $class['class_code'] ?? '';
        $name = $class['class_name'] ?? '';
        $majorCode = $class['major_code'] ?? '';
        $error = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->requirePost();
            $code = $editing ? $code : trim($this->postedText('class_code'));
            $name = trim($this->postedText('class_name'));
            $majorCode = $this->postedText('major_code');

            if (!$editing && !preg_match('/\A[A-Za-z0-9_-]{1,15}\z/', $code)) {
                $error = 'Mã lớp phải có từ 1 đến 15 ký tự gồm chữ cái, chữ số, dấu gạch ngang hoặc gạch dưới.';
            } elseif (!$this->validName($name)) {
                $error = 'Tên lớp phải có từ 1 đến 100 ký tự.';
            } elseif ($majorCode === '' || !$this->majorModel->findById($majorCode)) {
                $error = 'Hãy chọn một ngành đào tạo trong danh sách.';
            } else {
                try {
                    if ($editing) {
                        if (!$this->classModel->update($code, $name, $majorCode)) {
                            $this->redirectToList('classes', 'Không tìm thấy lớp.', 'warning');
                        }
                        $this->redirectToList('classes', 'Đã cập nhật lớp.');
                    }
                    $this->classModel->create($code, $name, $majorCode);
                    $this->redirectToList('classes', 'Đã thêm lớp.');
                } catch (PDOException $exception) {
                    $error = match ((int) ($exception->errorInfo[1] ?? 0)) {
                        1062 => 'Mã lớp đã tồn tại.',
                        1452 => 'Ngành đã chọn không còn tồn tại. Hãy chọn ngành khác.',
                        default => throw $exception,
                    };
                }
            }
        }

        $majors = $this->majorModel->all();
        $formUrl = $editing ? 'index.php?action=class-edit&id=' . rawurlencode($code) : 'index.php?action=class-create';
        require __DIR__ . '/../views/classes/form.php';
    }

    public function delete() {
        $this->requirePost();
        $id = $this->postedText('id');
        $result = $id === '' ? 'missing' : $this->classModel->delete($id);
        $message = match ($result) {
            'deleted' => 'Đã xóa lớp.',
            'in_use' => 'Lớp này còn sinh viên. Hãy chuyển sinh viên sang lớp khác trước.',
            'missing' => 'Không tìm thấy lớp.',
        };
        $this->redirectToList('classes', $message, $result === 'deleted' ? 'success' : 'warning');
    }
}
