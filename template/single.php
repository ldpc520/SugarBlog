{* Template Name:文章页单页 * Template Type:single *}
{template:header}
<body data-theme-color="{if isset($sugar->ThemeColor)}{$sugar.ThemeColor}{else}indigo{/if}" class="single {$type}">
{template:nav}
<div class="page-shell">
  <div class="content-wrapper single-layout">
    <aside class="article-side">
      <div class="article-side-title">相关文章</div>
      <ul class="article-side-list">
      {php}
        global $zbp;
        $rel = $zbp->GetArticleList('*', array(array('=', 'log_CateID', $article->CateID), array('<>', 'log_ID', $article->ID)), array('log_PostTime' => 'DESC'), array(10), null);
        if (!$rel) $rel = $zbp->GetArticleList('*', array(array('<>', 'log_ID', $article->ID)), array('log_PostTime' => 'DESC'), array(10), null);
        $i = 0;
        foreach ($rel as $r) { $i++;
          echo '<li><span class="side-num">' . $i . '</span><a href="' . htmlspecialchars($r->Url, ENT_QUOTES, 'UTF-8') . '">'
             . htmlspecialchars($r->Title, ENT_QUOTES, 'UTF-8') . '</a><span class="side-date">' . $r->Time('Y-m-d') . '</span></li>';
        }
        if (!$rel) echo '<li class="side-empty">暂无相关文章</li>';
      {/php}
      </ul>
    </aside>
    <div class="blog-list-wrapper">
      {if $article.Type==ZC_POST_TYPE_ARTICLE}
      {template:post-single}
      {else}
      {template:post-page}
      {/if}
    </div>
    <aside class="article-toc-wrapper"><div id="sugar-toc-slot"></div></aside>
  </div>
</div>
{template:footer}
</body>
</html>
