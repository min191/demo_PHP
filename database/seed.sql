-- HNMU NEWS DEMO DATA
-- Import after schema.sql

USE news_blog;

-- 9. DỮ LIỆU MẪU USERS
-- ============================================================
--
-- Mật khẩu của TẤT CẢ tài khoản demo:
--
-- 123456
--
-- Password bên dưới đã được tạo bằng:
--
-- password_hash('123456', PASSWORD_DEFAULT)
--
-- ============================================================

INSERT INTO users (
    full_name,
    email,
    password,
    role,
    status
)
VALUES

(
    'Quản trị viên',
    'admin@gmail.com',
    '$2y$10$77RM3DoCVL10ozTevESBYOy6.8ss3fldpqaTZyuHsH.FyK7eXOqt2',
    'ADMIN',
    'ACTIVE'
),

(
    'Biên tập viên',
    'editor@gmail.com',
    '$2y$10$77RM3DoCVL10ozTevESBYOy6.8ss3fldpqaTZyuHsH.FyK7eXOqt2',
    'EDITOR',
    'ACTIVE'
),

(
    'Nguyễn Quang Minh',
    'author1@gmail.com',
    '$2y$10$77RM3DoCVL10ozTevESBYOy6.8ss3fldpqaTZyuHsH.FyK7eXOqt2',
    'AUTHOR',
    'ACTIVE'
),

(
    'Vũ Thuỳ Linh',
    'author2@gmail.com',
    '$2y$10$77RM3DoCVL10ozTevESBYOy6.8ss3fldpqaTZyuHsH.FyK7eXOqt2',
    'AUTHOR',
    'ACTIVE'
),

(
    'Tạ Đức Sơn',
    'author3@gmail.com',
    '$2y$10$77RM3DoCVL10ozTevESBYOy6.8ss3fldpqaTZyuHsH.FyK7eXOqt2',
    'AUTHOR',
    'ACTIVE'
),

(
    'Đỗ Quốc Vượng',
    'author4@gmail.com',
    '$2y$10$77RM3DoCVL10ozTevESBYOy6.8ss3fldpqaTZyuHsH.FyK7eXOqt2',
    'AUTHOR',
    'ACTIVE'
);



-- ============================================================
-- 10. DỮ LIỆU MẪU CATEGORIES
-- ============================================================

INSERT INTO categories (
    name,
    slug,
    description,
    status
)
VALUES

(
    'Công nghệ',
    'cong-nghe',
    'Các bài viết và tin tức mới về công nghệ.',
    'ACTIVE'
),

(
    'Giáo dục',
    'giao-duc',
    'Tin tức và hoạt động liên quan đến giáo dục.',
    'ACTIVE'
),

(
    'Sinh viên',
    'sinh-vien',
    'Thông tin học tập và đời sống sinh viên.',
    'ACTIVE'
),

(
    'Trí tuệ nhân tạo',
    'tri-tue-nhan-tao',
    'Tin tức và kiến thức về trí tuệ nhân tạo.',
    'ACTIVE'
),

(
    'Sự kiện',
    'su-kien',
    'Các sự kiện nổi bật của khoa và câu lạc bộ.',
    'ACTIVE'
);


-- ============================================================
-- 11. DỮ LIỆU MẪU TAGS
-- ============================================================

INSERT INTO tags (
    name,
    slug
)
VALUES

('PHP', 'php'),

('MySQL', 'mysql'),

('AI', 'ai'),

('Sinh viên', 'sinh-vien'),

('Công nghệ', 'cong-nghe'),

('Lập trình Web', 'lap-trinh-web'),

('Giáo dục', 'giao-duc'),

('Sự kiện', 'su-kien');


-- ============================================================
-- 12. DỮ LIỆU MẪU POSTS
-- ============================================================

INSERT INTO posts (
    user_id,
    category_id,
    title,
    slug,
    summary,
    content,
    thumbnail,
    status,
    rejection_reason,
    is_featured,
    view_count,
    published_at
)
VALUES

-- ========================
-- PUBLISHED
-- ========================

(
    3,
    1,
    'Xu hướng công nghệ nổi bật năm 2026',
    'xu-huong-cong-nghe-noi-bat-nam-2026',
    'Tổng hợp những xu hướng công nghệ đáng chú ý trong năm 2026.',
    '<p>Công nghệ đang phát triển với tốc độ nhanh chóng. AI, điện toán đám mây và tự động hóa tiếp tục là những lĩnh vực nổi bật.</p>',
    NULL,
    'PUBLISHED',
    NULL,
    1,
    320,
    '2026-08-01 08:00:00'
),

(
    4,
    4,
    'Trí tuệ nhân tạo đang thay đổi việc học như thế nào?',
    'tri-tue-nhan-tao-thay-doi-viec-hoc',
    'AI đang tạo ra nhiều thay đổi trong cách sinh viên học tập và nghiên cứu.',
    '<p>Trí tuệ nhân tạo có thể hỗ trợ sinh viên tìm kiếm thông tin, giải thích kiến thức và cá nhân hóa quá trình học tập.</p>',
    NULL,
    'PUBLISHED',
    NULL,
    1,
    285,
    '2026-08-02 09:00:00'
),

(
    5,
    3,
    '5 kỹ năng sinh viên CNTT nên có',
    '5-ky-nang-sinh-vien-cntt-nen-co',
    'Những kỹ năng quan trọng dành cho sinh viên ngành Công nghệ thông tin.',
    '<p>Ngoài kiến thức chuyên môn, sinh viên CNTT cần phát triển kỹ năng làm việc nhóm, Git, ngoại ngữ và tư duy giải quyết vấn đề.</p>',
    NULL,
    'PUBLISHED',
    NULL,
    0,
    190,
    '2026-08-03 10:00:00'
),

(
    3,
    1,
    'PHP 8 và những tính năng đáng chú ý',
    'php-8-va-nhung-tinh-nang-dang-chu-y',
    'Một số tính năng hữu ích trong PHP 8 dành cho lập trình viên web.',
    '<p>PHP 8 cung cấp nhiều cải tiến về hiệu năng, type system và cú pháp giúp phát triển ứng dụng dễ dàng hơn.</p>',
    NULL,
    'PUBLISHED',
    NULL,
    0,
    155,
    '2026-08-04 08:30:00'
),

(
    4,
    1,
    'MySQL và vai trò trong phát triển website',
    'mysql-va-vai-tro-trong-phat-trien-website',
    'Tìm hiểu vai trò của MySQL trong các ứng dụng web hiện đại.',
    '<p>MySQL là một hệ quản trị cơ sở dữ liệu quan hệ phổ biến, được sử dụng rộng rãi với PHP.</p>',
    NULL,
    'PUBLISHED',
    NULL,
    0,
    170,
    '2026-08-04 14:00:00'
),

(
    5,
    2,
    'Ứng dụng công nghệ trong giáo dục đại học',
    'ung-dung-cong-nghe-trong-giao-duc-dai-hoc',
    'Công nghệ số đang góp phần thay đổi môi trường giáo dục đại học.',
    '<p>Học trực tuyến, hệ thống LMS và các công cụ AI ngày càng được ứng dụng rộng rãi trong giáo dục.</p>',
    NULL,
    'PUBLISHED',
    NULL,
    0,
    132,
    '2026-08-05 09:00:00'
),

(
    3,
    5,
    'Ngày hội Công nghệ Sinh viên 2026',
    'ngay-hoi-cong-nghe-sinh-vien-2026',
    'Sự kiện dành cho sinh viên yêu thích công nghệ và đổi mới sáng tạo.',
    '<p>Ngày hội Công nghệ Sinh viên mang đến các hoạt động triển lãm sản phẩm, workshop và giao lưu doanh nghiệp.</p>',
    NULL,
    'PUBLISHED',
    NULL,
    1,
    410,
    '2026-08-05 15:30:00'
),

(
    4,
    4,
    'AI có thay thế lập trình viên?',
    'ai-co-thay-the-lap-trinh-vien',
    'Phân tích tác động của AI đối với nghề lập trình.',
    '<p>AI có khả năng hỗ trợ nhiều công việc lập trình nhưng vẫn cần con người trong phân tích yêu cầu, thiết kế và kiểm soát chất lượng.</p>',
    NULL,
    'PUBLISHED',
    NULL,
    1,
    520,
    '2026-08-06 07:30:00'
),

(
    5,
    3,
    'Sinh viên nên học Git từ khi nào?',
    'sinh-vien-nen-hoc-git-tu-khi-nao',
    'Git là một kỹ năng quan trọng đối với sinh viên lập trình.',
    '<p>Sinh viên nên làm quen với Git ngay từ những dự án đầu tiên để hình thành thói quen quản lý mã nguồn.</p>',
    NULL,
    'PUBLISHED',
    NULL,
    0,
    110,
    '2026-08-06 13:00:00'
),

(
    3,
    1,
    'MVC là gì trong lập trình PHP?',
    'mvc-la-gi-trong-lap-trinh-php',
    'Giải thích mô hình MVC và cách áp dụng trong PHP.',
    '<p>MVC chia ứng dụng thành Model, View và Controller nhằm tăng tính rõ ràng và khả năng bảo trì của mã nguồn.</p>',
    NULL,
    'PUBLISHED',
    NULL,
    0,
    165,
    '2026-08-07 08:00:00'
),


-- ========================
-- DRAFT
-- ========================

(
    3,
    1,
    'Hướng dẫn sử dụng PDO trong PHP',
    'huong-dan-su-dung-pdo-trong-php',
    'Tìm hiểu cách kết nối và truy vấn MySQL thông qua PDO.',
    '<p>Nội dung bài viết đang được tác giả hoàn thiện.</p>',
    NULL,
    'DRAFT',
    NULL,
    0,
    0,
    NULL
),

(
    4,
    4,
    'Machine Learning dành cho người mới',
    'machine-learning-danh-cho-nguoi-moi',
    'Giới thiệu kiến thức cơ bản về Machine Learning.',
    '<p>Bài viết đang trong quá trình biên soạn.</p>',
    NULL,
    'DRAFT',
    NULL,
    0,
    0,
    NULL
),


-- ========================
-- PENDING
-- ========================

(
    5,
    3,
    'Kinh nghiệm làm đồ án cho sinh viên CNTT',
    'kinh-nghiem-lam-do-an-cho-sinh-vien-cntt',
    'Một số kinh nghiệm giúp sinh viên thực hiện đồ án hiệu quả.',
    '<p>Để làm tốt đồ án, sinh viên cần phân tích bài toán và chia nhỏ công việc trước khi bắt đầu lập trình.</p>',
    NULL,
    'PENDING',
    NULL,
    0,
    0,
    NULL
),

(
    3,
    1,
    'Bootstrap 5 giúp thiết kế web nhanh hơn',
    'bootstrap-5-giup-thiet-ke-web-nhanh-hon',
    'Tìm hiểu Bootstrap 5 trong thiết kế giao diện responsive.',
    '<p>Bootstrap cung cấp grid system và nhiều component hỗ trợ phát triển giao diện.</p>',
    NULL,
    'PENDING',
    NULL,
    0,
    0,
    NULL
),


-- ========================
-- REJECTED
-- ========================

(
    4,
    2,
    'Công nghệ mới trong giáo dục',
    'cong-nghe-moi-trong-giao-duc',
    'Tổng hợp một số công nghệ đang được sử dụng trong giáo dục.',
    '<p>Nội dung bài viết cần được bổ sung thêm nguồn và ví dụ thực tế.</p>',
    NULL,
    'REJECTED',
    'Bài viết còn ngắn, cần bổ sung thêm nội dung và ví dụ.',
    0,
    0,
    NULL
);


-- ============================================================
-- 13. GÁN TAG CHO POSTS
-- ============================================================

INSERT INTO post_tags (
    post_id,
    tag_id
)
VALUES

(1, 5),
(1, 3),

(2, 3),
(2, 7),

(3, 4),
(3, 5),

(4, 1),
(4, 6),

(5, 2),
(5, 6),

(6, 5),
(6, 7),

(7, 4),
(7, 8),

(8, 3),
(8, 5),

(9, 4),
(9, 5),

(10, 1),
(10, 6),

(11, 1),
(11, 2),
(11, 6),

(12, 3),

(13, 4),

(14, 6),

(15, 7);


-- ============================================================
-- 14. COMMENTS
-- ============================================================

INSERT INTO comments (
    post_id,
    user_id,
    guest_name,
    guest_email,
    content,
    status
)
VALUES

(
    1,
    NULL,
    'Nguyễn Minh',
    'minh@gmail.com',
    'Bài viết rất hữu ích!',
    'VISIBLE'
),

(
    1,
    NULL,
    'Hoàng Anh',
    'hoanganh@gmail.com',
    'Mình rất quan tâm đến xu hướng AI.',
    'VISIBLE'
),

(
    2,
    NULL,
    'Trần Nam',
    'nam@gmail.com',
    'AI giúp việc học thuận tiện hơn rất nhiều.',
    'VISIBLE'
),

(
    2,
    NULL,
    'Ngọc Anh',
    'ngocanh@gmail.com',
    'Nội dung rất dễ hiểu.',
    'PENDING'
),

(
    3,
    NULL,
    'Minh Đức',
    'duc@gmail.com',
    'Sinh viên CNTT đúng là nên học Git sớm.',
    'VISIBLE'
),

(
    4,
    NULL,
    'Quang Hải',
    'hai@gmail.com',
    'PHP 8 hiện nay vẫn rất đáng học.',
    'VISIBLE'
),

(
    5,
    NULL,
    'Thu Hà',
    'thuha@gmail.com',
    'MySQL khá dễ học với người mới.',
    'VISIBLE'
),

(
    6,
    NULL,
    'Hoàng Long',
    'long@gmail.com',
    'Chuyển đổi số trong giáo dục rất quan trọng.',
    'VISIBLE'
),

(
    7,
    NULL,
    'Phương Linh',
    'linh@gmail.com',
    'Sự kiện này tổ chức ở đâu vậy?',
    'PENDING'
),

(
    8,
    NULL,
    'Anh Tuấn',
    'tuan@gmail.com',
    'AI sẽ hỗ trợ lập trình viên nhiều hơn là thay thế.',
    'VISIBLE'
),

(
    8,
    NULL,
    'Test User',
    'test@gmail.com',
    '<script>alert("XSS")</script>',
    'PENDING'
),

(
    9,
    NULL,
    'Khánh Linh',
    'khanhlinh@gmail.com',
    'GitHub cũng rất quan trọng đối với sinh viên.',
    'VISIBLE'
),

(
    10,
    NULL,
    'Đức Anh',
    'ducanh@gmail.com',
    'MVC giúp project dễ quản lý hơn.',
    'VISIBLE'
),

(
    1,
    3,
    NULL,
    NULL,
    'Cảm ơn mọi người đã quan tâm đến bài viết.',
    'VISIBLE'
),

(
    2,
    NULL,
    'Spam User',
    'spam@gmail.com',
    'Nội dung bình luận không phù hợp.',
    'HIDDEN'
);


-- ============================================================
-- 15. ACTIVITY LOG MẪU
-- ============================================================

INSERT INTO activity_logs (
    user_id,
    action,
    entity_type,
    entity_id,
    description
)
VALUES

(
    2,
    'PUBLISH_POST',
    'POST',
    1,
    'Biên tập viên đã duyệt và xuất bản bài viết.'
),

(
    1,
    'APPROVE_COMMENT',
    'COMMENT',
    1,
    'Admin đã duyệt bình luận.'
),

(
    1,
    'HIDE_COMMENT',
    'COMMENT',
    15,
    'Admin đã ẩn bình luận vi phạm.'
);


-- ============================================================
