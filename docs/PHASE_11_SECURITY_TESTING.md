# PHASE 11 — Security Review và Testing

## Hardening đã bổ sung

- Security headers: nosniff, SAMEORIGIN, referrer policy, permissions policy.
- Login rate limit: tối đa 5 lần sai trong 5 phút cho email + IP trong session.
- Email/password login có giới hạn độ dài.
- Post chỉ nhận category ACTIVE; tag IDs được đối chiếu database.
- Giữ nguyên CSRF, role/ownership, secure upload, output encoding và native prepared statements.

## Kết quả review

- SQL nhận input nằm trong Models và dùng prepared statements.
- Mutation routes dùng CSRF hoặc API tự kiểm tra CSRF JSON.
- Public queries khóa `PUBLISHED` và thời gian publish.
- Comment/title/author/search được encode.
- Upload kiểm MIME, extension, size, random name và chặn thực thi.
- Workflow Author/Editor dùng UPDATE có điều kiện và transaction.

Danh sách test bắt buộc: `docs/TEST_CASES.md`.
