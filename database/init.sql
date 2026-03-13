-- ============================================================
-- 手机商城 - 数据库初始化脚本
-- ============================================================
-- 管理员账号: admin / 123456
-- 前台用户账号: user / 123456
-- ============================================================

SET NAMES utf8mb4;
SET CHARACTER SET utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- ============================================================
-- 表结构
-- ============================================================

-- 管理员
DROP TABLE IF EXISTS `admin`;
CREATE TABLE `admin` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `username` varchar(64) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 用户（前台）
DROP TABLE IF EXISTS `user`;
CREATE TABLE `user` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `username` varchar(64) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `nickname` varchar(64) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 分类（支持父子）
DROP TABLE IF EXISTS `category`;
CREATE TABLE `category` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `parent_id` int unsigned NOT NULL DEFAULT 0,
  `name` varchar(64) NOT NULL,
  `sort` int NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 轮播图
DROP TABLE IF EXISTS `banner`;
CREATE TABLE `banner` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(128) DEFAULT NULL,
  `image_url` varchar(512) NOT NULL,
  `link_url` varchar(512) DEFAULT NULL,
  `sort` int NOT NULL DEFAULT 0,
  `enabled` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 商品
DROP TABLE IF EXISTS `product`;
CREATE TABLE `product` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `category_id` int unsigned NOT NULL DEFAULT 0,
  `name` varchar(128) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `image_url` varchar(512) DEFAULT NULL,
  `stock` int unsigned NOT NULL DEFAULT 0,
  `status` tinyint(1) NOT NULL DEFAULT 1 COMMENT '1上架 0下架',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 购物车
DROP TABLE IF EXISTS `cart`;
CREATE TABLE `cart` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int unsigned NOT NULL,
  `product_id` int unsigned NOT NULL,
  `quantity` int unsigned NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `user_product` (`user_id`,`product_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 订单
DROP TABLE IF EXISTS `order`;
CREATE TABLE `order` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int unsigned NOT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `status` varchar(32) NOT NULL DEFAULT 'pending',
  `shipping_info` text DEFAULT NULL COMMENT '收货信息JSON',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 订单明细
DROP TABLE IF EXISTS `order_item`;
CREATE TABLE `order_item` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `order_id` int unsigned NOT NULL,
  `product_id` int unsigned NOT NULL,
  `quantity` int unsigned NOT NULL,
  `price` decimal(10,2) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;

-- ============================================================
-- 初始化数据
-- ============================================================

-- 管理员 (密码: 123456) — 使用 PHP password_hash('123456', PASSWORD_DEFAULT) 生成的 bcrypt
INSERT INTO `admin` (`username`, `password_hash`) VALUES
('admin', '$2y$10$e/ydBTYNaXyKjKJGs/cc2.UsyJXOKrK2Nl7PCP7B4dttV/n4xWKbq');

-- 前台用户 (账号: user, 密码: 123456) — 与后台校验规则一致（password_verify + bcrypt）
INSERT INTO `user` (`username`, `password_hash`, `nickname`) VALUES
('user', '$2y$10$e/ydBTYNaXyKjKJGs/cc2.UsyJXOKrK2Nl7PCP7B4dttV/n4xWKbq', '测试用户');

-- 分类（一级分类）
INSERT INTO `category` (`id`, `parent_id`, `name`, `sort`) VALUES
(1, 0, '手机', 10),
(2, 0, '电脑', 20),
(3, 0, '配件', 30),
(4, 0, '智能穿戴', 40);

-- 分类（二级分类）
INSERT INTO `category` (`id`, `parent_id`, `name`, `sort`) VALUES
(11, 1, '智能手机', 1),
(12, 1, '折叠屏手机', 2),
(13, 1, '游戏手机', 3),
(21, 2, '笔记本电脑', 1),
(22, 2, '台式电脑', 2),
(23, 2, '平板电脑', 3),
(31, 3, '手机壳', 1),
(32, 3, '充电器', 2),
(33, 3, '数据线', 3),
(41, 4, '智能手表', 1),
(42, 4, '智能手环', 2);

-- 轮播图（Pexels 真实图片，已校验可访问）
INSERT INTO `banner` (`title`, `image_url`, `link_url`, `sort`, `enabled`) VALUES
('新品上市', 'https://images.pexels.com/photos/267350/pexels-photo-267350.jpeg?auto=compress&cs=tinysrgb&w=800', '#', 10, 1),
('限时特惠', 'https://images.pexels.com/photos/965324/pexels-photo-965324.jpeg?auto=compress&cs=tinysrgb&w=800', '#', 20, 1),
('热卖推荐', 'https://images.pexels.com/photos/164837/pexels-photo-164837.jpeg?auto=compress&cs=tinysrgb&w=800', '#', 30, 1);

-- ===== 智能手机 (category_id: 11) =====
-- 图片来源: Unsplash (高清产品图)
INSERT INTO `product` (`category_id`, `name`, `price`, `image_url`, `stock`, `status`) VALUES
(11, 'iPhone 智能手机 深空灰', 6999.00, 'https://images.unsplash.com/photo-1605236453806-6ff36851218e?w=400&q=80', 100, 1);

-- ===== 笔记本电脑 (category_id: 21) =====
INSERT INTO `product` (`category_id`, `name`, `price`, `image_url`, `stock`, `status`) VALUES
(21, 'MacBook Pro 笔记本电脑 银色', 14999.00, 'https://images.unsplash.com/photo-1517336714731-489689fd1ca8?w=400&q=80', 50, 1);

-- ===== 台式电脑 (category_id: 22) =====
INSERT INTO `product` (`category_id`, `name`, `price`, `image_url`, `stock`, `status`) VALUES
(22, 'Apple iMac 一体机 银色 含无线键盘', 12999.00, 'https://images.unsplash.com/photo-1527443224154-c4a3942d3acf?w=400&q=80', 30, 1);

-- ===== 平板电脑 (category_id: 23) =====
INSERT INTO `product` (`category_id`, `name`, `price`, `image_url`, `stock`, `status`) VALUES
(23, 'iPad Pro 平板电脑 深空灰 含 Apple Pencil', 8999.00, 'https://images.unsplash.com/photo-1544244015-0df4b3ffc6b0?w=400&q=80', 60, 1);

-- ===== 配件 - 无线耳机 (category_id: 33) =====
INSERT INTO `product` (`category_id`, `name`, `price`, `image_url`, `stock`, `status`) VALUES
(33, 'AirPods Pro 无线降噪耳机 白色', 1899.00, 'https://images.unsplash.com/photo-1572569511254-d8f925fe2cbb?w=400&q=80', 150, 1);

-- ===== 智能手表 (category_id: 41) =====
INSERT INTO `product` (`category_id`, `name`, `price`, `image_url`, `stock`, `status`) VALUES
(41, 'Apple Watch 智能手表 深空灰 黑色运动表带', 3299.00, 'https://images.unsplash.com/photo-1546868871-7041f2a55e12?w=400&q=80', 45, 1);
