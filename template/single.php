{* Template Name:文章页单页 * Template Type:single *}
{template:header}
<body data-theme-color="{if isset($sugar->ThemeColor)}{$sugar.ThemeColor}{else}indigo{/if}" class="single {$type}">
{template:nav}
<div class="page-shell">
  <div class="content-wrapper single-layout">
    <div class="blog-list-wrapper">
      {if $article.Type==ZC_POST_TYPE_ARTICLE}
      {template:post-single}
      {else}
      {template:post-page}
      {/if}
    </div>
    <div class="blog-info-wrapper">
      <div class="blog-info">{template:sidebar}</div>
    </div>
  </div>
</div>
{template:footer}
</body>
</html>
