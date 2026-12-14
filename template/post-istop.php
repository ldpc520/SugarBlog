{* Template Name:列表页置顶文章 *}
<li>
<a class="blog-item is-top" href="{$article.Url}" title="{$article.Title}">
  <i class="pin" aria-label="置顶"></i>
  <p class="title mobile-visible">{$article.Title}</p>
  <div class="info-container">
    <div class="info-part">
      <p class="title pc-visible"><span class="top-badge">置顶</span> {$article.Title}</p>
      <p class="description">{php}
        $intro = trim(strip_tags($article->Intro));
        $intro = preg_replace('/\s+/u', ' ', $intro);
        echo mb_substr($intro, 0, 110, 'UTF-8');
      {/php}</p>
      <div class="badge-list pc-visible">
        <span class="split">{php}
          echo htmlspecialchars(isset($sugar->Author) && $sugar->Author !== '' ? $sugar->Author : $article->Author->StaticName);
        {/php}</span>
        <span class="split show-time">{$article.Time('Y-m-d')}</span>
        {if $article.Category.Name}<span class="split split-cat">{$article.Category.Name}</span>{/if}
      </div>
    </div>
    {php}
    $cover = function_exists('SugarBlog_Cover') ? SugarBlog_Cover($article) : '';
    if ($cover) echo '<div class="cover-img"><img src="' . htmlspecialchars($cover, ENT_QUOTES, 'UTF-8') . '" alt="' . htmlspecialchars($article->Title, ENT_QUOTES, 'UTF-8') . '" loading="lazy" /></div>';
    {/php}
  </div>
  <div class="badge-list mobile-visible">
    <span class="split">{$article.Author.StaticName}</span>
    <span class="split show-time">{$article.Time('Y-m-d')}</span>
  </div>
</a>
</li>
