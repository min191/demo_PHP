# PHASE 9 — Upload và Fetch API

## Upload thumbnail

- Cho phép JPG/JPEG, PNG, WebP; tối đa 2 MB.
- Kiểm tra upload error, `is_uploaded_file`, MIME bằng `finfo` và phần mở rộng.
- Tên file ngẫu nhiên 40 ký tự hex, không ghi đè.
- Khi update thành công, ảnh cũ hợp lệ được xóa; nếu DB lỗi, ảnh mới được dọn.
- Chỉ xóa filename đúng định dạng do hệ thống sinh.

## Quick Search

- `GET /api/posts/search?q=...` trả JSON, chỉ bài Published.
- Debounce 400 ms, hủy request cũ bằng `AbortController`.
- Render kết quả không reload; nội dung được escape trước khi chèn DOM.

## Comment moderation API

- `POST /api/comments/{id}/status` với JSON `{status: VISIBLE|HIDDEN}`.
- Kiểm tra session, Admin role, `X-CSRF-TOKEN`, validation và HTTP status JSON.
- Admin cập nhật badge mà không reload trang.

## Test

1. Upload JPG/PNG/WebP <=2 MB: thành công.
2. Upload PHP/EXE hoặc MIME giả: bị từ chối.
3. Tìm từ khóa >=2 ký tự: dropdown nhận bài Published.
4. API moderation thiếu login/role/CSRF: lần lượt 401/403/419.
5. Status sai: 422; comment không tồn tại: 404.
