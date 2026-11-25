# T09 首页 BLOB 与三项加分验证

## 交付与对应要求

三项加分对应数据库触发器、受限数据库连接、BLOB 图片存储与显示。动态首页使用已选定的 B 图「现代器械区」。正式静态原型继续使用嵌入 HTML 的图片。

| 加分项 | 实现 | 组员可以复查的证据 |
|---|---|---|
| 触发器 | 数据库保护已引用套餐版本、订单条款与终态、已记录付款结果。 | 隔离库中的 `tests/billing_integrity.php` 验证数据库拒绝更新已引用套餐价格、重开已付款订单。 |
| 最小权限 | 部署用管理账号。应用账号读取项目库、插入业务行，并只更新指定业务列。 | 用脚本生成的受限账号成功读取媒体表，直接更新媒体被拒绝。媒体表无应用写入授权。 |
| BLOB 存储与显示 | `site_images.image_data` 保存实际 WebP 字节。首页请求 `home-photo.php`，由 PHP 返回数据库内容。 | 图片请求返回 HTTP 200、`image/webp` 和 `Server-Timing`。替换隔离库中的 BLOB 字节后，HTTP 响应随数据库记录变化。 |

## 实现与升级

1. `database/form_club.sql` 创建媒体表，将照片解码为二进制并写入 `home-hero`。图片主键用于参数化查询，表约束检查 WebP 标记并限制大小。
2. 在 XAMPP 已有库执行 `php database/configure.php form_club 3306 --upgrade-home-image`。它复用初始化 SQL 内的媒体 DDL 和种子语句，只写缺少的图片记录。需要数据库管理权限，应用配置文件会保留。旧库缺少媒体表时，端点会临时重定向到同一张 WebP 文件。
3. `database/export.php` 在同一数据库快照内导出所有记录。BLOB 经十六进制字面量编码，SQL 恢复时还原字节。测试可经 HTTP 直接查看 `home-photo.php`，并在 Network 确认响应类型和数据库计时。

摄影者为 Rana Matloob Hussain。[原始照片](https://www.pexels.com/photo/modern-gym-interior-with-fitness-equipment-37352354/) · [Pexels 许可](https://www.pexels.com/license/)

## 验证结果

- 在 PHP 8.4.27、MariaDB 10.4.34 上验证了新库初始化、旧库升级及重复执行、保留已有图片和应用配置、GET 与 HEAD、非读取请求拒绝，以及最小权限账号的读写边界。
- Chromium 检查了 320、390、768、1440 像素宽度的首页照片和导航。现有 HTTP 业务流程全部通过。
- 规模库及其空库恢复均为 12 张表、134,503 行，平均 **11,208.58 行／表**。预约 63,001 行，出勤 59,761 行。十项一致性检查均无违规。恢复库中，逐表十轮插入、查找、删除的最大值分别为 1.831 ms、1.069 ms 和 0.977 ms。
- 空库恢复后，HTTP 下载图片仍为 **128,928 字节**。图片 SHA-256 为 `a542b2fd3a2893eeb9fd03d40ff4a8fb57621a758094e1168f388e0edc7b0205`，与源图和导出前一致。
