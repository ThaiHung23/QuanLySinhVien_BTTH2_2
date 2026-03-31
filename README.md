# 🎓 Student Management System (Laravel)

## 📌 Giới thiệu
Dự án xây dựng hệ thống quản lý sinh viên sử dụng Laravel Framework theo mô hình MVC.

Hệ thống cho phép:
- Thêm sinh viên
- Hiển thị danh sách
- Tìm kiếm theo tên
- Sắp xếp theo tên
- Phân trang
- Validation dữ liệu

---

## ⚙️ Công nghệ sử dụng
- PHP (Laravel Framework)
- MySQL
- Bootstrap 5
- MVC Architecture

---

## 🗄️ Cấu trúc Database

### Bảng: `students`

| Tên cột | Kiểu dữ liệu | Mô tả |
|--------|-------------|------|
| id | INT | Khóa chính |
| name | VARCHAR | Tên sinh viên |
| major | VARCHAR | Ngành |
| email | VARCHAR (unique) | Email |
| created_at | TIMESTAMP | Thời gian tạo |
| updated_at | TIMESTAMP | Thời gian cập nhật |

---

## 🚀 Cài đặt và chạy project

### 1. Clone project
```bash
git clone <link-github>
cd student-manager
