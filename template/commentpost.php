{* Template Name:评论发布框 *}
<div class="comment-form" id="divCommentPost">
  <h3><a name="comment">{if $user.ID>0}{$user.StaticName}{/if}发表评论</a><a rel="nofollow" id="cancel-reply" href="#divCommentPost" style="display:none">取消回复</a></h3>
  <form id="frmSumbit" target="_self" method="post" action="{$article.CommentPostUrl}">
    <input type="hidden" name="inpId" id="inpId" value="{$article.ID}" />
    <input type="hidden" name="inpRevID" id="inpRevID" value="0" />
    {if $user.ID>0}
    <input type="hidden" name="inpName" id="inpName" value="{$user.Name}" />
    <input type="hidden" name="inpEmail" id="inpEmail" value="{$user.Email}" />
    <input type="hidden" name="inpHomePage" id="inpHomePage" value="{$user.HomePage}" />
    {else}
    <div class="form-row">
      <input type="text" name="inpName" id="inpName" placeholder="名称 (*)" tabindex="1" />
      <input type="text" name="inpEmail" id="inpEmail" placeholder="邮箱" tabindex="2" />
      <input type="text" name="inpHomePage" id="inpHomePage" placeholder="网址" tabindex="3" />
    </div>
    {template:commentpost-verify}
    {/if}
    <textarea name="txaArticle" id="txaArticle" rows="5" placeholder="写下你的评论..." tabindex="5"></textarea>
    <button name="sumbit" type="submit" tabindex="6" onclick="return zbp.comment.post()">发表评论</button>
  </form>
</div>
