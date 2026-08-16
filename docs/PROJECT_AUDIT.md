# Project Functional Audit

## Automated coverage

- PHP lint toàn bộ source.
- Regression tests Phase 2–11.
- Schema/seed alignment.
- Router 404 và HTTP method conflict 405.
- Kiểm tra đủ trang 400, 401, 403, 404, 405, 409, 419, 422, 429, 500, 503.
- Exception 500 dùng layout độc lập, không gọi Auth/Database lần hai.
- Security headers, CSRF, roles, ownership, workflow, upload và APIs.

## Integration blocker

Apache/MySQL processes có chạy, nhưng PDO trả `Access denied for user 'root'@'localhost'`. Cần điền đúng `DB_USERNAME`/`DB_PASSWORD` trong `.env` trước khi chạy CRUD/login integration tests. Không thu thập hoặc đoán mật khẩu database.

## Error behavior

- Route không tồn tại: 404.
- Route tồn tại nhưng sai HTTP method: 405 và `Allow` header.
- Sai role: 403.
- CSRF sai: 419.
- Workflow stale: 409.
- Exception: 500 standalone layout.
- API errors tiếp tục trả JSON với 401/403/404/419/422.
