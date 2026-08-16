# PHASE 6 — Editor Review

## Mục tiêu

- Editor Dashboard và danh sách bài `PENDING`.
- Preview đầy đủ thông tin bài, tác giả, category và tags.
- Publish hoặc Reject bắt buộc lý do.

## Bảo vệ workflow

- Chỉ Editor/Admin truy cập được routes biên tập.
- Chỉ bài `PENDING` được xử lý.
- Publish đặt `status=PUBLISHED`, `published_at=NOW()` và xóa lý do cũ.
- Reject đặt `status=REJECTED`, lưu lý do tối đa 500 ký tự.
- Câu UPDATE luôn kèm `WHERE status='PENDING'`; duyệt trùng trả HTTP 409.
- Đổi trạng thái và activity log dùng cùng transaction.
- Tất cả approve/reject dùng POST, CSRF và server validation.
- Preview encode nội dung để không thực thi script chưa được kiểm duyệt.

## Test

1. Editor mở `/editor/posts/pending` và preview một bài.
2. Publish: bài chuyển `PUBLISHED` và có `published_at`.
3. Reject không nhập lý do: hiển thị lỗi field.
4. Reject hợp lệ: Author thấy lý do ở dashboard/danh sách.
5. Gửi lại approve cho bài đã xử lý: HTTP 409.
6. Author truy cập route Editor: HTTP 403.
