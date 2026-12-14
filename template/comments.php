{* Template Name:所有评论模板 *}
<section class="comment-section" id="comments">
{if $socialcomment}
{$socialcomment}
{else}
  <h2 class="comment-title">评论 <span>{$article.CommNums}</span></h2>
  <label id="AjaxCommentBegin"></label>
  {foreach $comments as $key => $comment}
  {template:comment}
  {/foreach}
  {if !$comments}<p class="comment-empty">还没有评论，来抢沙发吧~</p>{/if}
  <div class="pagebar commentpagebar">{template:pagebar}</div>
  <label id="AjaxCommentEnd"></label>
  {template:commentpost}
{/if}
</section>
