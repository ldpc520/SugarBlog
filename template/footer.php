{* Template Name:公共底部 * Template Type:none *}
<footer class="blog-footer">
  <p>
    {php}
    $foot = isset($sugar->Copyright) && $sugar->Copyright !== '' ? $sugar->Copyright : $copyright;
    echo $foot;
    {/php}
  </p>
  {if !isset($sugar->ShowPowered) || $sugar->ShowPowered != '0'}
  <p>{php}
    /* 底部技术标识：可在后台改文案 / 关闭。
       占位符 {zblog} = 带链接的 Z-BlogPHP 版本号，{theme} = 主题链接 */
    $sugarPoweredText = isset($sugar->PoweredText) ? trim($sugar->PoweredText) : '';
    $sugarZblogHtml   = isset($zblogphphtml) && $zblogphphtml !== '' ? $zblogphphtml : 'Z-BlogPHP';
    $sugarThemeHtml   = 'SugarBlog';
    if ($sugarPoweredText === '') {
        echo 'Powered by ' . $sugarZblogHtml . ' · 主题 ' . $sugarThemeHtml;
    } else {
        echo str_replace(array('{zblog}', '{theme}'), array($sugarZblogHtml, $sugarThemeHtml), $sugarPoweredText);
    }
  {/php}</p>
  {/if}
  {if isset($sugar->IcpName) && $sugar->IcpName!=''}
  <p><a href="{$sugar.IcpUrl}" target="_blank" rel="noopener">{$sugar.IcpName}</a></p>
  {/if}
  {php}
  if (isset($sugar->FooterExtra) && $sugar->FooterExtra !== '') echo $sugar->FooterExtra;
  {/php}
</footer>

{if isset($sugar->Announcement) && $sugar->Announcement!=''}
<div class="theme-blog-popover" id="sugar-popover">
  <div class="popover-header"><span class="popover-title">📢 公告</span><button type="button" class="popover-close" id="sugar-popover-close">×</button></div>
  <div class="popover-body">{$sugar.Announcement}</div>
</div>
{/if}

{php}
/* 复用 header.php 算好的版本号；若某些页面未加载 header 则独立兜底 */
if (!isset($sugarJsVer)) {
    $sugarJsVer = '1';
    if (isset($zbp->path) && isset($theme)) {
        $sugarJsFile = rtrim($zbp->path, '/') . '/zb_users/theme/' . $theme . '/script/main.js';
        if (file_exists($sugarJsFile)) { $sugarJsVer = filemtime($sugarJsFile); }
    }
}
{/php}
<script src="{$host}zb_users/theme/{$theme}/script/main.js?v={$sugarJsVer}"></script>
{php}
/* Z-Blog 标准前端配置脚本：输出 zbp 全局对象（评论 AJAX、验证码、部分插件依赖）。
   必须在 jQuery 之后、插件 footer 脚本之前加载。 */
$sugarSysPath = (isset($zbp->path) ? rtrim($zbp->path, '/') . '/' : '') . 'zb_system/script/';
if (file_exists($sugarSysPath . 'c_html_js_add.php')) {
    echo '<script src="' . $host . 'zb_system/script/c_html_js_add.php"></script>' . "\n";
}
{/php}
{$footer}
</body>
</html>
