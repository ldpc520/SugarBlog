{* Template Name:首页及列表页 * Template Type:index|list *}
{template:header}
<body data-theme-color="{if isset($sugar->ThemeColor)}{$sugar.ThemeColor}{else}indigo{/if}" class="multi {$type}">
{template:nav}
<div class="page-shell">
  {if $type=='index' && $page=='1'}
  <div class="home-banner">
    <h1 class="site-title-big">
      <span class="name">{$name}</span>
      {php}
      $motto = isset($sugar->Motto) && $sugar->Motto !== '' ? $sugar->Motto : (isset($subname) ? $subname : '');
      if ($motto !== '') echo '<span class="motto">' . htmlspecialchars($motto) . '</span>';
      {/php}
    </h1>
    {php}
    /* 首页头条文案：一行一句；留空或关闭开关时整个区域都不输出 */
    $sugarHeadlines = array();
    $sugarShowHeadline = isset($sugar->ShowHeaderText) && $sugar->ShowHeaderText === '1';
    if ($sugarShowHeadline && isset($sugar->HeaderText) && trim($sugar->HeaderText) !== '') {
        foreach (preg_split('/\r\n|\r|\n/', trim($sugar->HeaderText)) as $sugarLine) {
            $sugarLine = trim($sugarLine);
            if ($sugarLine !== '') {
                $sugarHeadlines[] = $sugarLine;
            }
        }
    }
    if ($sugarHeadlines) {
        echo '<p class="home-headline" id="sugar-headline">' . htmlspecialchars($sugarHeadlines[0], ENT_QUOTES, 'UTF-8') . '</p>';
        echo '<script>window.sugarHeadlines=' . json_encode(
            $sugarHeadlines,
            JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP
        ) . ';</script>';
    }
    {/php}
  </div>
  {else}
  <div class="list-banner">
    <h1>{if $type=='category'}{$category.Name}{elseif $type=='tag'}{$tag.Name}{elseif $type=='author'}{$author.Name}{elseif $type=='date'}{$title}{else}{$title}{/if}</h1>
    {php}
    /* Z-Blog 无全局 $counter；按类型取 Count，取不到则用本页文章数兜底 */
    $sugarListTotal = 0;
    if ($type == 'category' && isset($category) && $category) {
        $sugarListTotal = (int)$category->Count;
    } elseif ($type == 'tag' && isset($tag) && $tag) {
        $sugarListTotal = (int)$tag->Count;
    } elseif (isset($articles) && is_array($articles)) {
        $sugarListTotal = count($articles);
    }
    echo '<p>共 ' . $sugarListTotal . ' 篇文章</p>';
    {/php}
  </div>
  {/if}

  <div class="content-wrapper">
    <div class="blog-list-wrapper">
      <ul class="blog-list">
        {foreach $articles as $article}
        {if $article.TopType}
        {template:post-istop}
        {else}
        {template:post-multi}
        {/if}
        {/foreach}
      </ul>
      {* 标签页（?tags=xxx）下 $pagebar 为 null，必须先判空再取 PageAll，否则报 Attempt to read property "PageAll" on null *}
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
