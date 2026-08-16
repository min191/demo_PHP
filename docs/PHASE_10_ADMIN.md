# PHASE 10 — Admin Dashboard và Users

## Dashboard

- Cards: Users, Posts, Published, Pending, Comments.
- Biểu đồ số bài tạo trong 6 tháng.
- Bài viết và bình luận gần đây.
- Điều hướng nhanh đến các module quản trị.

## User Management

- Search theo họ tên/email; filter role/status; phân trang.
- Create, Edit, Delete với CSRF và server validation.
- Email unique; mật khẩu dùng `password_hash(PASSWORD_DEFAULT)`.
- Role chỉ ADMIN/EDITOR/AUTHOR; status chỉ ACTIVE/BLOCKED.
- Không cho tự xóa/tự khóa, xóa Admin cuối cùng hoặc xóa user đang sở hữu post.

## Test

1. Admin tạo Author mới và đăng nhập bằng mật khẩu vừa tạo.
2. Email trùng trả lỗi field.
3. Filter role/status và pagination giữ query.
4. Thử xóa chính mình/Admin cuối/user có post: bị chặn.
5. Guest/Author truy cập `/admin/users`: bị từ chối.
