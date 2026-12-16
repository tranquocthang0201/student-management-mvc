# Student Management MVC — Hướng dẫn khởi tạo dự án

Dự án minh họa mô hình **MVC thuần PHP** cho ứng dụng quản lý sinh viên, sử dụng **PHP, MySQL/MariaDB, XAMPP và Visual Studio Code**.

> Tài liệu này hướng dẫn **tạo bộ khung thư mục và file rỗng**. Chưa bao gồm mã nguồn xử lý nghiệp vụ, cấu hình cơ sở dữ liệu hay chức năng đăng nhập/CRUD.

## Chức năng bổ sung trong bản fork

Trang **Danh sách sinh viên** hỗ trợ tìm theo một phần mã sinh viên, họ tên hoặc email. Từ khóa được giữ khi đổi bộ lọc lớp. Nút **Xóa từ khóa** hiện lại danh sách của lớp đang chọn.

- **Model** `StudentModel::all()` kết hợp từ khóa và mã lớp trong truy vấn PDO.
- **Controller** `StudentController::index()` đọc tham số `q` và `class_code`, gọi Model và chuyển dữ liệu sang View.
- **View** `app/views/students/index.php` hiển thị biểu mẫu tìm kiếm và kết quả. Thanh bên giữ từ khóa khi chuyển lớp.

Để chạy thử, bật Apache và MySQL trong XAMPP. Nếu chưa có dữ liệu mẫu, nhập `database/database.sql` vào MySQL. Mở thư mục `public/` của dự án qua `localhost` và đăng nhập bằng tài khoản mẫu `user1` với mật khẩu `123456`. Thử tìm `Nguyễn`, `110123001` hoặc `gmail.com`, sau đó chọn lớp `DA23TTB` để kiểm tra bộ lọc kết hợp.

Đăng nhập bằng tài khoản mẫu `admin` với mật khẩu `123456` để dùng hai mục trên thanh điều hướng.

- **Ngành đào tạo** liệt kê ngành và cho phép thêm, đổi tên hoặc xóa ngành chưa có lớp.
- **Lớp học** liệt kê lớp theo ngành tương ứng và cho phép thêm, đổi tên, chuyển ngành hoặc xóa lớp chưa có sinh viên.

Các chức năng này dùng `MajorController`, `ClassController`, hai Model tương ứng và các View trong `app/views/majors/` và `app/views/classes/`. Chúng sử dụng bảng `majors` và `classes` sẵn có trong `student_db`.

## 1. Chuẩn bị

- Máy tính Windows 10/11.
- XAMPP đã được cài đặt (ví dụ tại `C:\xampp`).
- Visual Studio Code (VS Code).
- Terminal **PowerShell** (có sẵn trên Windows).

## 2. Tạo thư mục gốc

Mở File Explorer, truy cập:

```text
C:\xampp\htdocs
```

Tạo thư mục `student-management-mvc` bên trong. Đường dẫn cuối cùng là:

```text
C:\xampp\htdocs\student-management-mvc
```

> Nếu XAMPP được cài ở vị trí khác, hãy thay `C:\xampp` bằng đường dẫn thực tế.

## 3. Mở dự án bằng VS Code

1. Mở **Visual Studio Code**.
2. Chọn **File → Open Folder...**.
3. Chọn thư mục `C:\xampp\htdocs\student-management-mvc`.
4. Chọn **Select Folder**. Nếu VS Code hỏi có tin cậy thư mục không, chỉ chấp nhận nếu đây là thư mục do bạn tạo hoặc nguồn đáng tin cậy.

## 4. Mở Terminal và kiểm tra đường dẫn

Trong VS Code, chọn **Terminal → New Terminal**.

Kiểm tra Terminal đang dùng **PowerShell** (thường có tiền tố `PS`). Nếu không phải, chọn mũi tên cạnh dấu `+` trong bảng Terminal và chọn **PowerShell**.

Nếu Terminal chưa ở thư mục gốc, chạy:

```powershell
cd C:\xampp\htdocs\student-management-mvc
```

Để xem đường dẫn hiện tại, chạy:

```powershell
Get-Location
```

Kết quả cần trỏ đến thư mục `student-management-mvc`.

## 5. Tạo file script `create-structure.ps1`

Trong khung **Explorer** của VS Code, nhấp **New File** tại thư mục gốc và đặt tên:

```text
create-structure.ps1
```

Sao chép đoạn mã dưới đây vào file, sau đó nhấn **Ctrl + S** để lưu:

```powershell
# Script tao bo khung MVC thuan PHP.
# Chay tai thu muc goc cua du an.

$folders = @(
    "config",
    "routes",
    "app/models",
    "app/controllers",
    "app/views/layouts",
    "app/views/auth",
    "app/views/students",
    "public/css",
    "public/js"
)

$files = @(
    "config/DataBase.php",
    "routes/Router.php",
    "app/models/UserModel.php",
    "app/models/MajorModel.php",
    "app/models/ClassModel.php",
    "app/models/StudentModel.php",
    "app/controllers/AuthController.php",
    "app/controllers/StudentController.php",
    "app/views/layouts/header.php",
    "app/views/layouts/footer.php",
    "app/views/layouts/sidebar.php",
    "app/views/auth/login.php",
    "app/views/students/index.php",
    "app/views/students/detail.php",
    "app/views/students/create.php",
    "app/views/students/edit.php",
    "public/css/style.css",
    "public/index.php",
    "README.md"
)

# Xac dinh thu muc goc dua tren vi tri cua file script.
# Nho do script van dung khi Terminal dang o thu muc khac.
$root = $PSScriptRoot

foreach ($folder in $folders) {
    $path = Join-Path $root $folder
    New-Item -ItemType Directory -Path $path -Force | Out-Null
}

foreach ($file in $files) {
    $path = Join-Path $root $file
    if (-not (Test-Path -LiteralPath $path)) {
        New-Item -ItemType File -Path $path | Out-Null
    }
}

Write-Host "Da tao xong cau truc MVC!"
```

**Giải thích:** `$folders` chứa danh sách thư mục cần tạo; `$files` chứa danh sách file cần tạo. Script **không ghi đè các file đã tồn tại**. Biến `$PSScriptRoot` giúp xác định đúng thư mục chứa file script.

## 6. Thực thi script

Tại Terminal PowerShell đang ở thư mục gốc, chạy:

```powershell
.\create-structure.ps1
```

Nếu chạy thành công, Terminal hiển thị:

```text
Da tao xong cau truc MVC!
```

**Nếu xuất hiện lỗi `running scripts is disabled on this system`:** có thể sử dụng lệnh sau để thực thi file đáng tin cậy mà không thay đổi chính sách thực thi của toàn hệ thống:

```powershell
powershell -NoProfile -ExecutionPolicy Bypass -File .\create-structure.ps1
```

Chỉ thực thi script do chính mình tạo hoặc đã kiểm tra nội dung.

## 7. Kiểm tra kết quả

Trong Terminal, chạy:

```powershell
tree /F
```

Cấu trúc dự kiến:

```text
student-management-mvc/
├── config/
│   └── DataBase.php
├── routes/
│   └── Router.php
├── app/
│   ├── models/
│   │   ├── UserModel.php
│   │   ├── MajorModel.php
│   │   ├── ClassModel.php
│   │   └── StudentModel.php
│   ├── controllers/
│   │   ├── AuthController.php
│   │   └── StudentController.php
│   └── views/
│       ├── layouts/
│       │   ├── header.php
│       │   ├── footer.php
│       │   └── sidebar.php
│       ├── auth/
│       │   └── login.php
│       └── students/
│           ├── index.php
│           ├── detail.php
│           ├── create.php
│           └── edit.php
├── public/
│   ├── css/
│   │   └── style.css
│   ├── js/
│   └── index.php
├── create-structure.ps1
└── README.md
```

> Cây trên là cách biểu diễn dễ đọc; lệnh `tree /F` trên Windows hiển thị bằng các ký tự đường nhánh hơi khác.

## 8. Vai trò của các thành phần chính

| Thành phần | Vai trò |
|---|---|
| `config/DataBase.php` | Khai báo lớp kết nối cơ sở dữ liệu qua PDO. |
| `routes/Router.php` | Định tuyến yêu cầu đến Controller phù hợp. |
| `app/models/` | Các lớp thao tác dữ liệu. |
| `app/controllers/` | Nhận yêu cầu và điều phối xử lý. |
| `app/views/` | Các giao diện hiển thị cho người dùng. |
| `public/index.php` | **Front Controller** — điểm vào của ứng dụng. |
| `public/css/`, `public/js/` | Tài nguyên giao diện công khai. |
| `create-structure.ps1` | Script tạo bộ khung thư mục và file. |

## 9. Lưu ý khi chạy ứng dụng

- Sau khi chạy script, các file PHP vẫn **rỗng**. Ứng dụng chưa thể hoạt động cho đến khi viết mã nguồn.
- Khi đã hoàn thiện phần định tuyến và xử lý, có thể thử truy cập `http://localhost/student-management-mvc/public/` với Apache của XAMPP đang chạy.
- Trong triển khai thực tế, nên cấu hình Apache để thư mục `public/` là **DocumentRoot**, không công khai trực tiếp `app/` hoặc `config/`.
- File Readme.md này hướng dẫn thao tác tạo nhanh dự án rỗng theo MVC thuần (nội dung các file trong thư mục trên sẽ không có sẵn, sinh viên cần tự tạo nội dung bên trong). Tuy nhiên, Repo này đã được tác giả hoàn thiện các file bên trong, sinh viên có thể Fork về để tham khảo và phát triển thêm.  

## 10. Câu hỏi tự kiểm tra

1. Vì sao phải mở Terminal tại đúng thư mục gốc của dự án?
2. File `.ps1` dùng để làm gì? Nó có phải file PHP không?
3. Vai trò của `public/index.php` khác gì với các file trong `app/views/`?
4. Nếu chạy lại script lần thứ hai, các file PHP đã viết có bị mất nội dung không?
# Lời tác giả
Chào các bạn sinh viên,   
Dự án Quản lý sinh viên "student-management-mvc" chỉ là một dự án nhỏ được phát triển theo mô hình MVC bằng ngôn ngữ PHP và sử dụng CSDL MySQL. Demo này chưa đầy đủ chức năng, chỉ dừng ở mức cơ bản giúp sinh viên hiểu được quy trình MVC khi xây dựng bằng PHP thuần. Các thông tin sinh viên và người dùng trong Database đều là dữ liệu giả lập. Mật khẩu đăng nhập tài khoản khi chạy demo dự án là 123456.  
**Tuyên bố bản quyền và quyền sử dụng:**   
- *Mã nguồn do tác giả  ThS. Phạm Thị Trúc Mai biên soạn dùng cho giáo trình Phát triển ứng dụng web mã nguồn mở, bản quyền thuộc về tác giả/nhóm tác giả của cuốn giáo trình này.*  
- *Sinh viên có quyền Fork Repo về sử dụng và chỉnh sửa thêm. Mọi thay đổi do quá trình chỉnh sửa bổ sung mã nguồn sau này của sinh viên không thuộc trách nhiệm của tác giả gốc.*
