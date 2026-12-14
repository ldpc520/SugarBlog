{* Template Name:文章内容 *}
<article class="post-single">
  <div class="post-head">
    <h1 class="post-title">{$article.Title}</h1>
    <div class="post-meta">
      <span class="meta-item">{php}
        echo htmlspecialchars(isset($sugar->Author) && $sugar->Author !== '' ? $sugar->Author : $article->Author->StaticName);
      {/php}</span>
      <span class="meta-item">{$article.Time('Y-m-d')}</span>
      {if $article.Category.Name}<span class="meta-item">{$article.Category.Name}</span>{/if}
      <span class="meta-item">浏览 {$article.ViewNums}</span>
      <span class="meta-item">评论 {$article.CommNums}</span>
    </div>
    {if $article.TagsCount}
    <div class="post-tags">
      {foreach $article.Tags as $tag}<a class="blog-tag blog-tag--primary" href="{$tag.Url}">{$tag.Name}</a>{/foreach}
    </div>
    {/if}
  </div>
  <div class="post-body">{$article.Content}</div>
</article>

<nav class="post-nav">
  <div class="post-nav-item prev">
    {php}
    if (isset($article->Prev) && $article->Prev) {
        $t = htmlspecialchars($article->Prev->Title, ENT_QUOTES, 'UTF-8');
        echo '<a href="' . htmlspecialchars($article->Prev->Url, ENT_QUOTES, 'UTF-8') . '" title="' . $t . '">← ' . $t . '</a>';
    }
    {/php}
  </div>
  <div class="post-nav-item next">
    {php}
    if (isset($article->Next) && $article->Next) {
        $t = htmlspecialchars($article->Next->Title, ENT_QUOTES, 'UTF-8');
        echo '<a href="' . htmlspecialchars($article->Next->Url, ENT_QUOTES, 'UTF-8') . '" title="' . $t . '">' . $t . ' →</a>';
    }
    {/php}
  </div>
</nav>

{if !$article.IsLock}
{template:comments}
{/if}
