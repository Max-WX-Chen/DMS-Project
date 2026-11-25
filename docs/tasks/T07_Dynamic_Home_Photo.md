# T07 动态首页健身房照片

## 目标

用用户选中的 B 图「现代器械区」作为 FORM Club 动态首页的主图，让访客一眼认出健身中心的主题。

## 实现

- `public/assets/membership.js` 的 `home()` 引用本地图片 `public/assets/gym-interior.webp`，并提供描述器械、健身球和沙袋的英文替代文字。
- 照片按预览的居中构图裁成 12∶13，以 960 × 1040 像素的 WebP 存储，约 126 KiB。浏览器沿用现有的响应式布局，通过项目自身的服务器加载图片。
- 摄影者为 Rana Matloob Hussain。项目使用裁切后的版本。[原始照片](https://www.pexels.com/photo/modern-gym-interior-with-fitness-equipment-37352354/) · [Pexels 许可](https://www.pexels.com/license/)

## 验证

- 用 PHP、MariaDB 和项目演示数据运行动态网站，在 Chromium 中检查了 1440、768、390 和 320 像素宽度。照片均成功加载，窄屏下显示在首页文字下方。
- 检查了首页课程和会籍数据的加载，以及 `Find your next class` 和 `Explore membership` 两个入口。`tests/http_workflows.py` 的现有流程全部通过。
