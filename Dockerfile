# 手机商城 - PHP 应用镜像（含 MySQL 扩展，供后续 P1-4 连接数据库）
FROM php:8.2-fpm-alpine

RUN docker-php-ext-install pdo_mysql mysqli

WORKDIR /var/www/html
