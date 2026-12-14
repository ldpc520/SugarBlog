{* Template Name:评论验证码 *}
{if $option['ZC_COMMENT_VERIFY_ENABLE'] && !$zbp.CheckRights('NoValidCode')}
<div class="form-row verify-row">
  <input type="text" name="inpVerify" id="inpVerify" placeholder="验证码 (*)" tabindex="4" />
  <img src="{$article.ValidCodeUrl}" alt="验证码" title="点击刷新" style="width:{$option['ZC_VERIFYCODE_WIDTH']}px;height:{$option['ZC_VERIFYCODE_HEIGHT']}px;cursor:pointer" onclick="this.src='{$article.ValidCodeUrl}&tm='+Math.random()" />
</div>
{/if}
