<?php

require_once __DIR__ . '/ManagementController.php';
require_once __DIR__ . '/../models/MajorModel.php';

class MajorController extends ManagementController {
    private $majorModel;

    public function __construct() {
        parent::__construct();
        $this->majorModel = new MajorModel(new DataBase());
    }

    public function index() {
        $majors = $this->majorModel->all();
        $flash = $this->takeFlash('majors');
        require __DIR__ . '/../views/majors/index.php';
    }

    public function create() {
        $this->form();
    }

    public function edit($id = null) {
        $major = is_string($id) && $id !== '' ? $this->majorModel->findById($id) : false;
        if (!$major) {
            $this->redirectToList('majors', 'Không tìm thấy ngành đào tạo.', 'warning');
        }
        $this->form($major);
    }

    private function form($major = null) {
        $editing = $major !== null;
        $code = $major['major_code'] ?? '';
        $name = $major['major_name'] ?? '';
        $error = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->requirePost();
            $code = $editing ? $code : trim($this->postedText('major_code'));
            $name = trim($this->postedText('major_name'));

            if (!$editing && !preg_match('/\A[A-Za-z0-9_-]{1,5}\z/', $code)) {
                $error = 'Mã ngành phải có từ 1 đến 5 ký tự gồm chữ cái, chữ số, dấu gạch ngang hoặc gạch dưới.';
            } elseif (!$this->validName($name)) {
                $error = 'Tên ngành phải có từ 1 đến 100 ký tự.';
            } else {
                try {
                    if ($editing) {
                        if (!$this->majorModel->update($code, $name)) {
                            $this->redirectToList('majors', 'Không tìm thấy ngành đào tạo.', 'warning');
                        }
                        $this->redirectToList('majors', 'Đã cập nhật ngành đào tạo.');
                    }
                    $this->majorModel->create($code, $name);
                    $this->redirectToList('majors', 'Đã thêm ngành đào tạo.');
                } catch (PDOException $exception) {
                    if ((int) ($exception->errorInfo[1] ?? 0) !== 1062) {
                        throw $exception;
                    }
                    $error = 'Mã ngành đã tồn tại.';
                }
            }
        }

        $formUrl = $editing ? 'index.php?action=major-edit&id=' . rawurlencode($code) : 'index.php?action=major-create';
        require __DIR__ . '/../views/majors/form.php';
    }

    public function delete() {
        $this->requirePost();
        $id = $this->postedText('id');
        $result = $id === '' ? 'missing' : $this->majorModel->delete($id);
        $message = match ($result) {
            'deleted' => 'Đã xóa ngành đào tạo.',
            'in_use' => 'Ngành này còn lớp. Hãy chuyển hoặc xóa các lớp thuộc ngành trước.',
            'missing' => 'Không tìm thấy ngành đào tạo.',
        };
        $this->redirectToList('majors', $message, $result === 'deleted' ? 'success' : 'warning');
    }
}
