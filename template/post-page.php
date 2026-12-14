{* Template Name:独立页面内容 *}
<article class="post-single">
  <div class="post-head">
    <h1 class="post-title">{$article.Title}</h1>
    <div class="post-meta"><span class="meta-item">{$article.Time('Y-m-d')}</span></div>
  </div>
  <div class="post-body">{$article.Content}</div>
</article>
{if !$article.IsLock}
{template:comments}
{/if}
