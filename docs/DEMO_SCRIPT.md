# Kịch bản demo HNMU News

## Chuẩn bị

1. Import `database/schema.sql`, sau đó `database/seed.sql`.
2. Mở `http://localhost/Project/Final/`.
3. Mật khẩu chung của tài khoản demo: `123456`.

## Luồng Author

1. Đăng nhập `author1@gmail.com`.
2. Mở “Bài viết của tôi” → “Viết bài”.
3. Nhập tiêu đề, category, summary, content, tags và thumbnail hợp lệ.
4. Lưu: bài có trạng thái `DRAFT`.
5. Nhấn “Gửi duyệt”: bài chuyển `PENDING` và bị khóa sửa/xóa.

## Luồng Editor

1. Đăng xuất, đăng nhập `editor@gmail.com`.
2. Mở hàng đợi bài Pending và preview bài vừa tạo.
3. Có thể Reject kèm lý do để minh họa vòng sửa lại.
4. Sau khi Author sửa/gửi lại, chọn “Duyệt & xuất bản”.
5. Bài chuyển `PUBLISHED` và có `published_at`.

## Luồng Guest

1. Đăng xuất và reload trang chủ; bài đã xuất bản xuất hiện.
2. Dùng ô Quick Search để tìm bài không reload.
3. Mở chi tiết, gửi comment với tên/email.
4. Comment thông báo đang chờ duyệt và chưa xuất hiện công khai.
5. Thử nội dung `<script>alert(1)</script>` để minh họa XSS protection.

## Luồng Admin

1. Đăng nhập `admin@gmail.com`.
2. Xem dashboard thống kê.
3. Mở Comments, duyệt comment bằng Fetch API; badge đổi không reload.
4. Reload bài public; comment Visible xuất hiện dưới dạng text an toàn.
5. Mở Users để demo search/filter/CRUD và các guard Admin cuối cùng.

## Điểm bảo mật nên trình bày

- Đổi ID bài của Author khác → HTTP 403.
- Gửi POST thiếu/sai CSRF → HTTP 419.
- Guest mở Admin → chuyển login hoặc 403.
- Upload `.php`/MIME giả → bị từ chối.
- Guest mở Draft/Pending qua slug → HTTP 404.
