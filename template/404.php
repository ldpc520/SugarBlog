{* Template Name:404页面 * Template Type:404 *}
{template:header}
<body data-theme-color="{if isset($sugar->ThemeColor)}{$sugar.ThemeColor}{else}indigo{/if}" class="error-404">
{template:nav}
<div class="page-shell">
  <div class="error-page">
    <div class="error-code">404</div>
    <h1>页面走丢了</h1>
    <p>你访问的页面不存在或已被删除</p>
    <a class="blog-tag blog-tag--primary" href="{$host}">返回首页</a>
  </div>
</div>
{template:footer}
</body>
</html>
