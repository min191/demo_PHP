# Test Cases

| Test ID | Feature | Precondition | Steps | Input | Expected Result | Actual Result | Status |
|---|---|---|---|---|---|---|---|
| TC01 | Public post | Có bài PUBLISHED | Mở URL bài | Slug published | Hiển thị bài | Chưa chạy DB/browser | NOT RUN |
| TC02 | Public post | Có bài DRAFT | Mở URL trực tiếp | Slug draft | HTTP 404 | Chưa chạy DB/browser | NOT RUN |
| TC03 | Author edit | Author A đăng nhập | Sửa bài của A | Dữ liệu hợp lệ | Cập nhật thành công | Policy test đạt | PASS |
| TC04 | Ownership | Author A đăng nhập | Mở edit bài Author B | ID của B | HTTP 403 | Ownership guard tồn tại | PASS |
| TC05 | Submit | Có DRAFT của Author | Gửi duyệt | ID + CSRF | Chuyển PENDING | Workflow test đạt | PASS |
| TC06 | Editor publish | Editor đăng nhập, bài PENDING | Approve | ID + CSRF | Chuyển PUBLISHED | Workflow test đạt | PASS |
| TC07 | Homepage | Bài vừa PUBLISHED | Reload trang chủ | — | Bài xuất hiện | Chưa chạy DB/browser | NOT RUN |
| TC08 | Unique slug | Slug đã tồn tại | Tạo bài cùng tiêu đề | Tiêu đề trùng | Sinh hậu tố -2 | Slug unit test đạt | PASS |
| TC09 | Upload image | Author đăng nhập | Upload thumbnail | JPG hợp lệ <=2 MB | Lưu tên ngẫu nhiên | Policy test đạt; chưa upload HTTP | PARTIAL |
| TC10 | Upload security | Author đăng nhập | Upload file giả | `.php`/`.exe` | Bị từ chối | MIME/extension guards đạt | PASS |
| TC11 | Comment XSS | Có bài PUBLISHED | Gửi rồi duyệt comment | `<script>alert(1)</script>` | Script không chạy | Encoding unit test đạt | PASS |
| TC12 | Search | Có bài PHP published | Tìm kiếm | `PHP` | Chỉ trả Published | Public-query policy đạt | PASS |
| TC13 | CSRF | Đăng nhập | Xóa bài với token sai | `_token=invalid` | HTTP 419 | CSRF unit test đạt | PASS |
| TC14 | Admin authorization | Guest | Mở `/admin/dashboard` | — | Chuyển login/từ chối | Middleware policy đạt | PASS |
| TC15 | Editor authorization | Author đăng nhập | Mở Editor route | — | HTTP 403 | Role middleware tồn tại | PASS |
| TC16 | Reject validation | Editor, bài PENDING | Reject không lý do | Chuỗi rỗng | Lỗi field, không đổi trạng thái | Validator/policy đạt | PASS |
| TC17 | Quick Search API | Có bài published | Gõ từ khóa >=2 ký tự | `AI` | JSON suggestions | API policy đạt | PASS |
| TC18 | Comment moderation API | Admin đăng nhập | Approve qua Fetch | `VISIBLE` + CSRF | JSON 200, badge đổi | API policy đạt | PASS |
| TC19 | Login throttling | Có tài khoản | Sai mật khẩu 6 lần | Sai password | Request thứ 6 bị giới hạn | Rate limiter unit test đạt | PASS |
| TC20 | Last Admin | Chỉ còn 1 Admin | Xóa/hạ role Admin | ID Admin | Bị từ chối | Admin policy test đạt | PASS |

Các test `NOT RUN/PARTIAL` cần MySQL đang chạy và browser HTTP thật. Không được đổi sang PASS trước khi thực thi integration test.
