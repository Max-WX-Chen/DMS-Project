# T08 静态首页照片与网站标签页图标

## 任务

把动态版采用的 B 图「现代器械区」同步到静态交付包 `FORM_Club_Static_HTML_CSS.zip`。将 FORM Club 的三条斜杠用作动态版和静态版的浏览器标签页图标。静态包仍只包含 `.html` 与 `.css`。

## 实现

- 将 ZIP 内 `index.html` 的首页矢量图替换为 960 × 1040 像素的 WebP，沿用原来的图框、样式和现有导航。
- 图片与动态版 `public/assets/gym-interior.webp` 的字节一致，以 Base64 编码嵌入 `index.html` 的 `<img>`。浏览器从 HTML 本身解码图片。
- 摄影者为 Rana Matloob Hussain。[原始照片](https://www.pexels.com/photo/modern-gym-interior-with-fitness-equipment-37352354/) · [Pexels 许可](https://www.pexels.com/license/)
- 动态版的共享入口 `public/index.php` 引用 `public/assets/favicon.svg`。SVG 采用较深的品牌色，并在浏览器使用深色主题时使用浅色。
- 静态包的 70 个 HTML 页面都在 `<head>` 内嵌入同一个 SVG 图标，两个 CSS 文件保持原样。

## 验证

- 在禁用 JavaScript 的 Chromium 中，以 320、390、768、1024 和 1440 像素宽度加载所有静态页面。验证了首页嵌入图像和原有图框比例、全部 70 页的图标、1,374 个本地引用及 12 条演示路径。[静态验证结果](../frontend/static-validation.json)
- 在 PHP 和 MariaDB 演示环境中验证动态入口能加载 SVG 图标，并检查访客、会员及后台视图。
