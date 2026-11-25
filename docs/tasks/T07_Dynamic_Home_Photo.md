# T07 动态首页团课照片

## 目标

将 FORM Club 动态首页右侧的矢量插图换成健身团课实拍，让访客从首页识别网站的团课预约场景。

## 实现

- `public/assets/membership.js` 的 `home()` 引用本地图片 `public/assets/group-fitness.webp`，替代原先对 `club-studio.svg` 的引用。图片附有描述团课深蹲的英文替代文字。
- 照片裁成原图框的 12∶13 比例，以 960 × 1040 像素的 WebP 存储，约 63 KB。浏览器沿用现有的响应式布局，通过项目自身的服务器加载图片。
- 摄影者为 Andrea Piacquadio。项目使用裁切后的版本。[原始照片](https://www.pexels.com/photo/group-of-women-doing-exercise-inside-the-building-3775566/) · [Pexels 许可](https://www.pexels.com/license/)

## 验证

- 用 PHP、MariaDB 和项目演示数据运行动态网站，在 Chromium 中检查了 1440、768、390 和 320 像素宽度。照片均成功加载，窄屏下显示在首页文字下方。
- 检查了首页课程和会籍数据的加载，以及 `Find your next class` 和 `Explore membership` 两个入口。`tests/http_workflows.py` 的现有流程全部通过。
