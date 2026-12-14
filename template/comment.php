{* Template Name:单条评论 *}
<div class="comment-item" id="cmt{$comment.ID}">
  <img class="comment-avatar" src="{$comment.Author.Avatar}" alt="" loading="lazy" />
  <div class="comment-main">
    <div class="comment-meta">
      <a href="{$comment.Author.HomePage}" rel="nofollow" target="_blank">{$comment.Author.StaticName}</a>
      <span>{$comment.Time()}</span>
      <a class="comment-reply" href="#comment" onclick="zbp.comment.reply('{$comment.ID}')">回复</a>
    </div>
    <div class="comment-content">{$comment.Content}</div>
    {foreach $comment.Comments as $comment}
    {template:comment}
    {/foreach}
  </div>
</div>
