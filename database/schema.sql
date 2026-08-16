-- ============================================================
-- PROJECT: WEBSITE TIN TỨC / BLOG CÓ TRANG QUẢN TRỊ
-- DATABASE: news_blog
-- PHP 8.x + MySQL + PDO + MVC
-- ============================================================


-- ============================================================
-- 1. TẠO DATABASE
-- ============================================================

DROP DATABASE IF EXISTS news_blog;

CREATE DATABASE news_blog
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE news_blog;


-- ============================================================
-- 2. USERS
-- ============================================================

CREATE TABLE users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    full_name VARCHAR(100) NOT NULL,

    email VARCHAR(150) NOT NULL UNIQUE,

    password VARCHAR(255) NOT NULL,

    role ENUM(
        'ADMIN',
        'EDITOR',
        'AUTHOR'
    ) NOT NULL DEFAULT 'AUTHOR',

    status ENUM(
        'ACTIVE',
        'BLOCKED'
    ) NOT NULL DEFAULT 'ACTIVE',

    avatar VARCHAR(255) NULL,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    updated_at TIMESTAMP
        DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;


-- ============================================================
-- 3. CATEGORIES
-- ============================================================

CREATE TABLE categories (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    name VARCHAR(100) NOT NULL,

    slug VARCHAR(120) NOT NULL UNIQUE,

    description VARCHAR(500) NULL,

    status ENUM(
        'ACTIVE',
        'INACTIVE'
    ) NOT NULL DEFAULT 'ACTIVE',

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    updated_at TIMESTAMP
        DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;


-- ============================================================
-- 4. POSTS
-- ============================================================

CREATE TABLE posts (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    user_id INT UNSIGNED NOT NULL,

    category_id INT UNSIGNED NOT NULL,

    title VARCHAR(255) NOT NULL,

    slug VARCHAR(255) NOT NULL UNIQUE,

    summary TEXT NULL,

    content LONGTEXT NOT NULL,

    thumbnail VARCHAR(255) NULL,

    status ENUM(
        'DRAFT',
        'PENDING',
        'PUBLISHED',
        'REJECTED'
    ) NOT NULL DEFAULT 'DRAFT',

    rejection_reason VARCHAR(500) NULL,

    is_featured TINYINT(1) NOT NULL DEFAULT 0,

    view_count INT UNSIGNED NOT NULL DEFAULT 0,

    published_at DATETIME NULL,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    updated_at TIMESTAMP
        DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    CONSTRAINT fk_posts_user
        FOREIGN KEY (user_id)
        REFERENCES users(id)
        ON DELETE RESTRICT
        ON UPDATE CASCADE,

    CONSTRAINT fk_posts_category
        FOREIGN KEY (category_id)
        REFERENCES categories(id)
        ON DELETE RESTRICT
        ON UPDATE CASCADE,

    INDEX idx_posts_user (user_id),

    INDEX idx_posts_category (category_id),

    INDEX idx_posts_status (status),

    INDEX idx_posts_published_at (published_at),

    INDEX idx_posts_featured (is_featured)

) ENGINE=InnoDB;


-- ============================================================
-- 5. TAGS
-- ============================================================

CREATE TABLE tags (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    name VARCHAR(100) NOT NULL,

    slug VARCHAR(120) NOT NULL UNIQUE,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP

) ENGINE=InnoDB;


-- ============================================================
-- 6. POST_TAGS
-- Quan hệ nhiều - nhiều POSTS <-> TAGS
-- ============================================================

CREATE TABLE post_tags (
    post_id INT UNSIGNED NOT NULL,

    tag_id INT UNSIGNED NOT NULL,

    PRIMARY KEY (post_id, tag_id),

    CONSTRAINT fk_post_tags_post
        FOREIGN KEY (post_id)
        REFERENCES posts(id)
        ON DELETE CASCADE
        ON UPDATE CASCADE,

    CONSTRAINT fk_post_tags_tag
        FOREIGN KEY (tag_id)
        REFERENCES tags(id)
        ON DELETE CASCADE
        ON UPDATE CASCADE,

    INDEX idx_post_tags_tag (tag_id)

) ENGINE=InnoDB;


-- ============================================================
-- 7. COMMENTS
-- ============================================================

CREATE TABLE comments (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    post_id INT UNSIGNED NOT NULL,

    user_id INT UNSIGNED NULL,

    guest_name VARCHAR(100) NULL,

    guest_email VARCHAR(150) NULL,

    content TEXT NOT NULL,

    status ENUM(
        'PENDING',
        'VISIBLE',
        'HIDDEN'
    ) NOT NULL DEFAULT 'PENDING',

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    updated_at TIMESTAMP
        DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    CONSTRAINT fk_comments_post
        FOREIGN KEY (post_id)
        REFERENCES posts(id)
        ON DELETE CASCADE
        ON UPDATE CASCADE,

    CONSTRAINT fk_comments_user
        FOREIGN KEY (user_id)
        REFERENCES users(id)
        ON DELETE SET NULL
        ON UPDATE CASCADE,

    INDEX idx_comments_post (post_id),

    INDEX idx_comments_user (user_id),

    INDEX idx_comments_status (status)

) ENGINE=InnoDB;


-- ============================================================
-- 8. ACTIVITY LOGS
-- Theo dõi hoạt động quản trị / biên tập
-- ============================================================

CREATE TABLE activity_logs (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    user_id INT UNSIGNED NULL,

    action VARCHAR(100) NOT NULL,

    entity_type VARCHAR(50) NULL,

    entity_id INT UNSIGNED NULL,

    description VARCHAR(500) NULL,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_activity_user
        FOREIGN KEY (user_id)
        REFERENCES users(id)
        ON DELETE SET NULL
        ON UPDATE CASCADE,

    INDEX idx_activity_user (user_id),

    INDEX idx_activity_entity (
        entity_type,
        entity_id
    )

) ENGINE=InnoDB;


-- ============================================================
