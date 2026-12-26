# SugarBlog

Z-BlogPHP 主题，设计源自 [ATQQ/sugar-blog](https://github.com/ATQQ/sugar-blog)（MIT 许可），二次开发维护。

当前版本：v1.4.7（2026-12-26）

## 特性
- 明暗双模式，防闪烁
- SEO meta（description / keywords / Open Graph）
- 文章目录 TOC、阅读进度条、回到顶部、代码复制按钮（与代码插件共存不叠加）
- 封面图懒加载，后台可视化设置（每页文章数、友链、自定义 CSS 等）
- 文章页三栏布局：左侧相关文章、中间正文、右侧目录（吸顶跟随）
- 兼容主流代码高亮插件（加强版代码高亮、代码高亮美化等），工具栏不重叠
- v1.4.7：侧栏「精选文章」去掉每条标题下的日期/分类行，只留序号+标题，列表更清爽
- v1.4.6：素雅双色 8 组配色全部加入后台（主题强调色选主色、背景色调选辅色，成对选择：蔷薇+湛蓝、螺甸紫+芡实白、瓦松绿+凝脂、珊瑚红+奶霜白、秋波+浅米、蜜黄+月魄、荷叶绿+珍珠灰、松石+素灰色；旧选项保留，已保存设置不被覆盖）；修复顶部导航流体高亮不跟随选中项的定位问题
- v1.4.5 新风格重构：素雅双色「螺甸紫 #737699 + 芡实白 #E2E2E4」为新默认配色（后台主题色选「螺甸紫」、背景色调选「芡实白」；旧靛蓝保留可选，已保存的设置不被覆盖）；导航流体高亮、文章卡片错落浮现 + 鼠标追光、按钮白底描边悬停反转、评论提交形变反馈；动效克制（transform/opacity、尊重 prefers-reduced-motion、触屏降级）

## 安装
下载安装包：[Gitee](https://gitee.com/ldtv/SugarBlog/raw/main/dist/SugarBlog.zba) / [GitHub](https://github.com/ldpc520/SugarBlog/raw/main/dist/SugarBlog.zba)

后台 → 应用中心 → 上传 `SugarBlog.zba` 安装包启用；或把本仓库文件放入 `zb_users/theme/SugarBlog/`。

## 许可
MIT，见 LICENSE 与 NOTICE.txt。原作版权归 ATQQ 所有，本主题与原作者无隶属或背书关系。
