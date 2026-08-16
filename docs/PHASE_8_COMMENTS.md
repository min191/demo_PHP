# PHASE 8 — Comments và Moderation

## Chức năng

- Guest nhập họ tên, email và nội dung bình luận.
- User đăng nhập gửi bình luận bằng danh tính tài khoản.
- Bình luận mới luôn có trạng thái `PENDING`.
- Trang bài viết chỉ tải bình luận `VISIBLE`.
- Admin lọc theo trạng thái, Approve, Hide hoặc Delete.

## Bảo mật

- Chỉ bài `PUBLISHED` hiện tại mới nhận bình luận.
- Store/Approve/Hide/Delete đều dùng POST và CSRF.
- Moderation chỉ dành cho Admin tại server.
- Validation server-side: tên, email, nội dung và giới hạn 2.000 ký tự.
- Nội dung comment dùng `htmlspecialchars()` khi render; `<script>` không được thực thi.
- SQL nhận input dùng PDO prepared statements.

## Test

1. Guest gửi comment hợp lệ: lưu `PENDING`, chưa xuất hiện công khai.
2. Admin Approve: chuyển `VISIBLE`, comment xuất hiện sau reload.
3. Admin Hide: comment biến mất khỏi trang public.
4. Gửi `<script>alert(1)</script>` rồi approve: chỉ hiện text.
5. CSRF sai: HTTP 419.
6. Guest/Author vào `/admin/comments`: bị từ chối.
