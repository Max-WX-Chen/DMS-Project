# 在 XAMPP 运行 FORM Club

验证环境为 Windows、Apache 2.4.58、PHP 8.2.12（PDO MySQL、mbstring、session）、MariaDB 10.4.32 / InnoDB。以下命令在仓库根目录执行，以 XAMPP 安装在 `C:\xampp` 为例。应用和每个数据库连接均使用上海时间。独立 Oracle MySQL 环境的兼容性待测。

## 1. 导入空库

在 XAMPP Control Panel 启动 MySQL。用 phpMyAdmin 或 MariaDB 客户端新建 utf8mb4 数据库，例如 `form_club`，选中它，再导入 `database/form_club.sql`。文件建 12 张表、索引、外键和 3 个触发器，并写入演示数据及首页 BLOB 照片。演示课表日期以导入日为基准。首次导入请选择新的空库。

命令行方式如下。第一行在 PowerShell 执行，后面三行在连接成功的 MariaDB 命令行执行。SOURCE 路径换成实际仓库的绝对路径，使用正斜杠。

```powershell
& C:\xampp\mysql\bin\mysql.exe -h 127.0.0.1 -P 3306 -u root -p
```

```sql
CREATE DATABASE form_club CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE form_club;
SOURCE C:/path/to/DMS-Project/database/form_club.sql
```

**课程规模库**可在另一个新库内直接导入交付压缩包中唯一的 `FORM_Club_full.sql`，它保存了测量时的日期及全部历史数据。希望将“明天可约”的示例移至当前日期时，在新库先导入 `form_club.sql` 再导入 `scale_fixture.sql`，由生成器按导入日期重建。仓库提供生成脚本，适合队友复现全库。

## 2. 生成应用账号

在 PowerShell 执行以下命令。默认数据库管理账号为 root，密码为空。已设密码时，先设置当前进程的 `FORM_DB_ADMIN_PASSWORD`；自定义用户名可设 `FORM_DB_ADMIN`。应用账号与随机密码由脚本生成并写入 Git 忽略的 `config/local.php`。已存在的配置会保留。在已有受限账号的环境可直接复制 `config/example.php` 填入连接信息。

```powershell
& C:\xampp\php\php.exe database/configure.php form_club 3306
```

### 已运行过上一版时

下载新版项目后，在仓库根目录执行下面的命令。按原来的方式设置数据库管理账号密码，库名与端口改成实际值。该命令只安装 `site_images` 和缺少的首页记录，保留已有数据、应用账号与配置。已由本脚本创建的应用账号可以直接读取新表。如果使用自行管理的数据库账号，授予该账号 `site_images` 的 SELECT 权限即可。

```powershell
& D:\APP\XAMPP\php\php.exe database/configure.php form_club 3306 --upgrade-home-image
```

升级后打开首页，或在浏览器访问 `http://127.0.0.1:8091/home-photo.php`。正常响应为 `200 image/webp`，并有 `Server-Timing` 响应头。重新导出规模数据库，可在单个 SQL 文件中同时恢复业务数据和图片。

## 3. 启动 Apache

```powershell
powershell -NoProfile -ExecutionPolicy Bypass -File tools/start-apache.ps1 -Port 8091
```

在浏览器打开 [套餐 API](http://127.0.0.1:8091/api.php?action=plans.list)。首次导入返回三个套餐和实际 `db_ms`。启动脚本复用 XAMPP Apache/PHP，临时配置仅监听回环地址，以仓库 `public` 目录为站点根。按 Ctrl+C 停止这次启动的 Apache。可用 `-Xampp` 指定安装路径，用 `-Port` 换端口。使用现有 Apache 虚拟主机时，将 DocumentRoot 指向同一 `public` 目录，允许该目录访问并启用 PHP。

|角色|账号|初始数据|
|---|---|---|
|管理员|admin@form.test|可确认线下订单、管理会员、排课和出勤|
|已有会籍的会员|member@form.test|已有一个已付周期、一条历史签到|
|新会员|new@form.test|待确认的 90 天线下订单|

三个教学账号的密码均为 `FormClub2026!`。正式部署时另建账号。接口与事务复现见 [C1 说明](design/billing-v1.md)。

### 完整站点的演示顺序

1. 打开 [首页](http://127.0.0.1:8091/)，用已有会籍的会员账号登录。在 Classes 打开导入日次日的 Power Flow，确认预约后，在 My bookings 取消。每次真实请求的数据库耗时显示在页脚。
2. 打开 Membership 选购或续费，选择模拟支付。创建订单后确认付款，查看新周期起点与上一周期终点。线下付款可用新会员体验，之后切换管理员，在 Plans & orders 确认收款。
3. 以管理员进入 Schedule & check-in，可发布新场次、逐场查看名单、停课。现场签到需在开课前 30 分钟至开课后 15 分钟内，结课需到结束时间。初始历史场次可在 Reports 查看。固定时钟测试覆盖这些场景的全部边界。
4. B 组按 [课表、预约、签到与报表契约](design/classes-v1.md) 替换静态示例。会员预约与取消以 booking_id / session_id 关联，后台名单以 session_id 查询。业务时间由 PHP 和数据库统一处理。

## 4. 测试用库

业务测试会写入数据。另建 `form_http_test` 或 `form_c2_test` 并导入小型 SQL。使用独立的配置文件、数据库账号和 Apache 端口，例如 `tools/start-apache.ps1 -Port 8092 -ConfigPath C:\path\test.php`。配置结构与 `config/example.php` 一致。

- 通过实际 HTTP 测 C1：`python tests/http_workflows.py http://127.0.0.1:8092 --billing-only`。集成了 C2 后去掉最后的标志即可覆盖购买后预约及取消。
- 付款回滚和数据库约束：将 `FORM_CONFIG` 设为专用 `*_test` 库的所有者配置，运行 `C:\xampp\php\php.exe tests/billing_integrity.php`。脚本会临时建立一个故障触发器，检查回滚后自动移除。
- 性能：对新建的规模测试库设置 `FORM_CONFIG`，用有权清理测试行的基准账号运行 `C:\xampp\php\php.exe tests/scale-benchmark.php`。输出 JSON 含每表行数、检查、计时分布、业务查询与 EXPLAIN。

完整规模库的导出命令、空库恢复结果和逐表测量见 [规模与恢复验证](design/scale-validation-v1.md)。
