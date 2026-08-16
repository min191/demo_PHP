# PHASE 4 — CRUD Category, Tag và Post

## Mục tiêu

- Admin CRUD chuyên mục và thẻ.
- Author CRUD bài của chính mình; Admin quản lý toàn bộ bài.
- Kiểm tra CSRF, role và ownership tại server.

## Quy tắc

- Slug tự sinh, xử lý tiếng Việt và không trùng.
- Không xóa category đang được post sử dụng.
- Xóa tag tự dọn quan hệ `post_tags` nhờ foreign key cascade.
- Post mới luôn là `DRAFT`; create/update post và tags dùng transaction.
- Author không thể mở/sửa/xóa bài của Author khác; bài `PENDING/PUBLISHED` không được Author xóa.
- SQL chỉ nằm trong Model và dùng PDO prepared statements đối với input.

## Routes chính

- `/admin/categories` và create/edit/update/delete.
- `/admin/tags` và create/edit/update/delete.
- `/author/posts` và create/edit/update/delete.
- `/admin/posts` và create/edit/update/delete.

## Test thủ công

1. Đăng nhập Admin, tạo/sửa/xóa category và tag.
2. Thử tạo slug trùng: form trả lỗi cụ thể.
3. Đăng nhập Author, tạo bài: database lưu `DRAFT` và các tag đã chọn.
4. Đổi URL edit sang ID thuộc Author khác: nhận HTTP 403.
5. Sửa CSRF token khi delete: nhận HTTP 419.
6. Chạy `php tests/phase4.php` và PHP lint.
