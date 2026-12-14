{* Template Name:搜索结果页 * Template Type:search *}
{template:header}
<body data-theme-color="{if isset($sugar->ThemeColor)}{$sugar.ThemeColor}{else}indigo{/if}" class="multi search">
{template:nav}
<div class="page-shell">
  <div class="list-banner">
    <h1>搜索结果</h1>
    {php}
    $sugarSearchTotal = (isset($articles) && is_array($articles)) ? count($articles) : 0;
    $sugarQ = isset($q) ? htmlspecialchars($q, ENT_QUOTES, 'UTF-8') : '';
    echo '<p>关键词：' . $sugarQ . ' · 找到 ' . $sugarSearchTotal . ' 篇相关文章</p>';
    {/php}
  </div>
  <div class="content-wrapper">
    <div class="blog-list-wrapper">
      <ul class="blog-list">
        {foreach $articles as $article}
        {template:post-multi}
        {/foreach}
      </ul>
      {if !$articles}<div class="empty-state">没有找到相关文章，换个关键词试试吧。</div>{/if}
      {* 无搜索结果时 $pagebar 可能为 null，同样先判空 *}
      {if isset($pagebar) && $pagebar && $pagebar.PageAll > 1}
      <div class="sugar-pagination">{template:pagebar}</div>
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
