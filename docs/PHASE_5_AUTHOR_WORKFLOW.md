# PHASE 5 — Author Dashboard và gửi duyệt

## Mục tiêu

- Dashboard cá nhân hiển thị tổng bài, draft, pending, published và rejected.
- Author gửi bài `DRAFT` hoặc `REJECTED` sang `PENDING`.
- Hiển thị lý do từ chối để Author sửa và gửi lại.

## Business rules đã áp dụng

- Chỉ chủ sở hữu bài viết được gửi duyệt.
- Chỉ `DRAFT` và `REJECTED` được chỉnh sửa, xóa hoặc gửi duyệt bởi Author.
- `PENDING` và `PUBLISHED` bị khóa thao tác Author ở server.
- Khi gửi lại bài rejected, `rejection_reason` được xóa.
- Việc đổi trạng thái và ghi `activity_logs` nằm chung một transaction.
- Request submit bắt buộc đăng nhập đúng role và CSRF hợp lệ.

## Test

1. Author tạo draft rồi nhấn “Gửi duyệt”: trạng thái thành `PENDING`.
2. Gửi lại cùng request: server trả 403, trạng thái không đổi.
3. Author A thay ID bằng bài Author B: server trả 403.
4. Author mở edit bài pending/published: server trả 403.
5. Bài rejected hiển thị lý do, cho sửa và gửi lại.
6. Chạy `php tests/phase5.php`.
