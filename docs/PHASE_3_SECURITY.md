# PHASE 3 — Authentication và Security

## Mục tiêu

Xây dựng đăng nhập session, phân quyền server-side và CSRF trước khi phát triển các CRUD.

## File chính

- `app/Core/Auth.php`: attempt/check/user/logout, session regeneration, `password_verify()`.
- `app/Core/Csrf.php`: token ngẫu nhiên 256-bit và `hash_equals()`.
- `app/Core/Validator.php`: validation server-side theo từng field.
- `app/Models/User.php`: lấy user bằng PDO prepared statement.
- `app/Middleware/*`: Guest, Auth, Role và CSRF.
- `AuthController.php`: login/logout và flash errors/old input.
- `routes/web.php`: middleware gắn trực tiếp trên route.

## Quyền dashboard

- `/author/dashboard`: AUTHOR hoặc ADMIN.
- `/editor/dashboard`: EDITOR hoặc ADMIN.
- `/admin/dashboard`: chỉ ADMIN.
- Sai role trả HTTP 403; chưa đăng nhập chuyển đến `/login`.

## Tài khoản demo

Schema sử dụng mật khẩu `123456` cho toàn bộ tài khoản mẫu. Hash đã được kiểm tra bằng `password_verify()`.

## Cách test

1. Import lại `database/schema.sql` và cấu hình `.env`.
2. Mở `/login`, đăng nhập `admin@gmail.com / 123456`.
3. Admin được chuyển tới `/admin/dashboard`.
4. Xóa/sửa `_token` trong form: server trả HTTP 419.
5. Author truy cập `/editor/dashboard`: server trả HTTP 403.
6. Chạy `php tests/phase3.php` và PHP lint.
