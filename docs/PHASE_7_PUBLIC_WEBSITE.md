# PHASE 7 — Public Website

## Chức năng

- Homepage: hero, bài nổi bật, bài mới, bài đọc nhiều và tags phổ biến.
- Category `/category/{slug}` với phân trang.
- Chi tiết `/post/{slug}` với metadata, tags và bài liên quan.
- Search `/search?q=...` theo title, summary và content, có phân trang.
- Responsive navbar, content/sidebar và mobile menu.

## Bảo mật dữ liệu public

Mọi truy vấn public bắt buộc đồng thời:

```sql
p.status = 'PUBLISHED'
AND p.published_at IS NOT NULL
AND p.published_at <= NOW()
```

Do đó Guest không thể mở hoặc tìm thấy Draft, Pending, Rejected hay bài hẹn giờ tương lai. Search dùng prepared statement. Nội dung bài được bỏ HTML và encode trước khi render, tránh thực thi script chưa sanitize.

## Test

1. Mở `/`, category, search và post đã published.
2. Mở slug của Draft/Pending/Rejected: nhận HTTP 404.
3. Search từ khóa chỉ có trong Draft: không có kết quả.
4. Thử `q=<script>alert(1)</script>`: chỉ hiển thị text, không thực thi.
5. Kiểm tra pagination giữ nguyên từ khóa tìm kiếm.
6. Kiểm tra responsive ở 375px, 768px và desktop.
