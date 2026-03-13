# 手机商城系统

PHP + MySQL 实现的手机商城，前台（移动端）与后台（管理端）分离，Docker 一键运行。

## 题目要求

``` 
开发一个手机商城系统，用php语言编写，前台后台分离，数据库使用mysql，前台要有轮动图片模块，商品展示模块，前台底部要有首页、购物车、分类、客户中心按钮。
``` 

## 需求与规划

- 需求：`docs/Requirements.md`
- 路线图：`docs/Roadmap.md`
- 设计规范：`docs/DesignSpec.md`

## 本地运行（Docker）

```bash
docker compose up -d
```

首次启动会构建 PHP 镜像并初始化 MySQL；约 10–30 秒后服务就绪。启动成功后，`mall-startup` 容器会在日志中输出 **Startup Success** 及访问地址。查看启动日志：

```bash
docker compose logs startup
```

**访问地址：**

- **前台**：http://localhost:8080  
  - 首页（轮播 + 商品）、分类、购物车、客户中心；底部导航：首页 / 购物车 / 分类 / 客户中心
- **后台**：http://localhost:8080/admin.html  
  - 管理员登录后：分类管理、轮播图管理、商品管理、订单管理

**默认账号：**

- 后台管理员：`admin` / `123456`（种子数据）
- 前台测试用户：`user` / `123456`（可选）
- 前台用户也可在「客户中心」注册（手机号 + 密码）

## 项目结构

```
├── app/              # 应用逻辑（Bootstrap、Db、AdminAuth、UserAuth）
├── config/           # 配置（database.php.example）
├── database/         # 建表与种子 init.sql
├── docker/           # Nginx 配置
├── docs/             # 需求、路线图、设计规范
├── public/           # Web 根目录
│   ├── index.php     # 前台首页
│   ├── cart.php      # 购物车
│   ├── category.php  # 分类
│   ├── user.php      # 客户中心
│   ├── product.php   # 商品详情
│   ├── login.php     # 登录
│   ├── register.php  # 注册
│   ├── checkout.php  # 结算
│   ├── orders.php    # 我的订单
│   ├── layout_front.php
│   └── admin/        # 后台入口及管理页
├── Dockerfile
└── docker-compose.yml
```

## 开发说明

- Docker 内数据库使用环境变量（MYSQL_HOST、MYSQL_DATABASE 等），无需复制 `config/database.php`。
- 本地非 Docker 运行时，可复制 `config/database.php.example` 为 `config/database.php` 并修改连接信息。

## 交付与自测

质量自检说明见 `docs/SelfTestReport.md`（启动方式、交付范围、架构与美观度等）。
