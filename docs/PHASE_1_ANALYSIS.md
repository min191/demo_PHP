# PHASE 1 — Phân tích và thiết kế HNMU News

## Bài toán và actors

HNMU News là cổng tin tức/blog gồm website công khai và khu quản trị. Guest đọc/tìm bài và gửi bình luận; Author quản lý bài của chính mình; Editor kiểm duyệt; Admin quản trị toàn hệ thống.

| Chức năng | Guest | Author | Editor | Admin |
|---|:---:|:---:|:---:|:---:|
| Xem/tìm bài PUBLISHED | ✓ | ✓ | ✓ | ✓ |
| Gửi bình luận | ✓ | ✓ | ✓ | ✓ |
| Tạo/sửa bài của mình |  | ✓ |  | ✓ |
| Gửi bài chờ duyệt |  | ✓ |  | ✓ |
| Duyệt/reject/publish |  |  | ✓ | ✓ |
| CRUD user/category/tag |  |  |  | ✓ |
| Kiểm duyệt bình luận |  |  | Theo quyền cấp | ✓ |
| Xem thống kê |  |  |  | ✓ |

## Business rules

1. Email và mọi slug là duy nhất.
2. Guest chỉ truy cập bài `PUBLISHED` có `published_at <= NOW()`.
3. Author chỉ thao tác bài do mình sở hữu; không tự publish.
4. Luồng hợp lệ: `DRAFT -> PENDING -> PUBLISHED | REJECTED`; `REJECTED -> PENDING` sau khi sửa.
5. Reject bắt buộc có lý do; publish bắt buộc có thời điểm xuất bản.
6. Slug trùng dùng hậu tố `-2`, `-3`, ...
7. Bình luận mới là `PENDING`; công khai chỉ render `VISIBLE`.
8. Mọi mutation dùng CSRF, server validation và server authorization.
9. Upload chỉ nhận JPG/JPEG/PNG/WebP, kiểm MIME/kích thước và đổi tên ngẫu nhiên.
10. Encode output không tin cậy; sanitize HTML bài viết; dùng PDO prepared statements.

## Use cases

- UC01–03: Xem/tìm/phân trang bài; xem danh mục; gửi bình luận.
- UC04: Đăng nhập/đăng xuất.
- UC05–06: Author CRUD bài của mình và gửi duyệt.
- UC07–09: Editor preview, publish hoặc reject kèm lý do.
- UC10–12: Admin CRUD dữ liệu và kiểm duyệt comment bằng Fetch API.
- UC13: Quick search bằng Fetch API.
- UC14: Dashboard thống kê.

## ERD

```mermaid
erDiagram
  USERS ||--o{ POSTS : writes
  USERS o|--o{ COMMENTS : submits
  USERS o|--o{ ACTIVITY_LOGS : performs
  CATEGORIES ||--o{ POSTS : contains
  POSTS ||--o{ COMMENTS : receives
  POSTS ||--o{ POST_VIEWS : records
  POSTS ||--o{ POST_TAGS : has
  TAGS ||--o{ POST_TAGS : labels
```

`post_tags` giải quyết quan hệ N-N giữa posts và tags. `comments.user_id` nullable để hỗ trợ khách. `post_views` và `activity_logs` phục vụ thống kê/audit.

## Cấu trúc MVC

```text
app/{controllers,models,views,core,middleware,helpers}/
config/database.php
database/{schema.sql,seed.sql}
docs/
public/index.php
public/assets/{css,js,images}/
public/uploads/
routes/web.php
tests/
```

Luồng: `index.php -> Router -> Middleware -> Controller -> Model/PDO -> View/JSON`.

## Routes

- Public: `GET /`, `/category/{slug}`, `/post/{slug}`, `/search`; `POST /post/{id}/comment`.
- Auth: `GET|POST /login`; `POST /logout`.
- Author: `/author/dashboard`, `/author/posts`, create/update/delete/submit.
- Editor: `/editor/dashboard`, `/editor/posts/pending`, view/approve/reject.
- Admin: `/admin/dashboard`, `/admin/users`, categories, posts, tags, comments.
- API: `GET /api/posts/search`; `POST /api/comments/{id}/status`.

## Design system Figma

Xanh dương HNMU là màu primary; nền trắng/xám nhạt, sans-serif, đường viền mảnh và bo góc nhẹ. Badge: draft xám, pending vàng, published/active xanh lá, rejected/blocked đỏ. Giao diện ưu tiên khả năng đọc, card sạch và animation tối thiểu.

## Kế hoạch 12 phase

1. Phân tích, ERD, schema.
2. MVC core, router, PDO, helpers.
3. Authentication, session, middleware, CSRF.
4. CRUD category, tag, post.
5. Author dashboard và submit workflow.
6. Editor review, approve/reject/publish.
7. Public homepage/category/detail/search/pagination.
8. Comments và moderation.
9. Secure upload và Fetch quick search.
10. Admin dashboard, users và statistics.
11. Security review, validation, tối thiểu 15 test cases.
12. Seed demo, README, demo script, final review.

## Test Phase 1

Import `database/schema.sql`, kiểm tra đủ 8 bảng, khóa ngoại, unique constraints và indexes; đối chiếu role/status với các business rules trên.
