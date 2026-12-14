{* Template Name:公共头部 * Template Type:none *}
<!DOCTYPE html>
<html lang="{$language}">
<head>
  <meta charset="utf-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <meta name="generator" content="{$zblogphp}" />
  <title>{if $type=='index'}{$name}-{$subname}{else}{$title}-{$name}{/if}</title>
  {php}
  /* SEO: description / keywords / Open Graph */
  $sugarDesc = '';
  $sugarKeys = '';
  $sugarOgImg = '';
  if (isset($article) && is_object($article) && isset($article->Intro)) {
      $sugarDesc = mb_substr(trim(preg_replace('/\s+/u', ' ', strip_tags($article->Intro))), 0, 150, 'UTF-8');
      if (isset($article->Tags) && $article->Tags) {
          $sugarTagNames = array();
          foreach ($article->Tags as $sugarTag) { $sugarTagNames[] = $sugarTag->Name; }
          $sugarKeys = implode(',', $sugarTagNames);
      }
      if (function_exists('SugarBlog_Cover')) { $sugarOgImg = SugarBlog_Cover($article); }
  } elseif (isset($subname)) {
      $sugarDesc = $subname;
  }
  if ($sugarDesc !== '') echo '<meta name="description" content="' . htmlspecialchars($sugarDesc, ENT_QUOTES, 'UTF-8') . '" />' . "\n";
  if ($sugarKeys !== '') echo '<meta name="keywords" content="' . htmlspecialchars($sugarKeys, ENT_QUOTES, 'UTF-8') . '" />' . "\n";
  echo '<meta property="og:type" content="' . ((isset($article) && is_object($article)) ? 'article' : 'website') . '" />' . "\n";
  echo '<meta property="og:site_name" content="' . htmlspecialchars($name, ENT_QUOTES, 'UTF-8') . '" />' . "\n";
  if ($sugarDesc !== '') echo '<meta property="og:description" content="' . htmlspecialchars($sugarDesc, ENT_QUOTES, 'UTF-8') . '" />' . "\n";
  if ($sugarOgImg !== '') echo '<meta property="og:image" content="' . htmlspecialchars($sugarOgImg, ENT_QUOTES, 'UTF-8') . '" />' . "\n";
  {/php}
  {php}
  /* 网站图标：后台主题设置可自定义，留空则使用浏览器默认的 /favicon.ico */
  if (isset($sugar->Favicon) && $sugar->Favicon !== '') {
      $sugarFavicon = htmlspecialchars($sugar->Favicon, ENT_QUOTES, 'UTF-8');
      echo '<link rel="icon" href="' . $sugarFavicon . '" />' . "\n";
      echo '<link rel="shortcut icon" href="' . $sugarFavicon . '" />' . "\n";
  }
  {/php}
  {php}
  /* CSS/JS 加版本号，避免浏览器缓存导致改了样式不生效
     注意：模板会被编译到 zb_users/cache/compiled/{theme}/ 下执行，
     __FILE__ 指向编译目录，不能用相对路径，必须用站点绝对物理路径 $zbp->path */
  $sugarCssVer = '1';
  $sugarJsVer  = '1';
  if (isset($zbp->path) && isset($theme)) {
      $sugarBase    = rtrim($zbp->path, '/') . '/zb_users/theme/' . $theme . '/';
      $sugarCssFile = $sugarBase . 'style/style.css';
      $sugarJsFile  = $sugarBase . 'script/main.js';
      if (file_exists($sugarCssFile)) { $sugarCssVer = filemtime($sugarCssFile); }
      if (file_exists($sugarJsFile))  { $sugarJsVer  = filemtime($sugarJsFile);  }
  }
  {/php}
  <link rel="stylesheet" href="{$host}zb_users/theme/{$theme}/style/style.css?v={$sugarCssVer}" />
  {php}
  /* 后台自定义样式：背景图片 / 色调、卡片强调色边框、各位置字体与颜色 */
  if (function_exists('SugarBlog_CustomStyle')) {
      echo SugarBlog_CustomStyle();
  }
  {/php}
  <script>
    // 主题色 / 暗色模式提前应用，避免闪烁
    (function () {
      var mode = localStorage.getItem('sugar-theme') || 'auto';
      var dark = mode === 'dark' || (mode === 'auto' && window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches);
      if (dark) document.documentElement.classList.add('dark');
    })();
  </script>
  {php}
  /* 兼容 Z-Blog 生态：官方主题都会在 head 里加载 jQuery + common.js。
     很多插件（代码高亮、评论 AJAX、灯箱等）依赖 $ / zbp 全局对象，
     缺了这些脚本插件的前端初始化会静默失败，看起来像"插件在主题里无效"。
     若插件已自行注入 jQuery（$header 里含 jquery），则跳过避免重复加载。 */
  $sugarSysScript = (isset($zbp->path) ? rtrim($zbp->path, '/') . '/' : '') . 'zb_system/script/';
  $sugarHeaderHtml = isset($header) ? $header : '';
  if (stripos($sugarHeaderHtml, 'jquery') === false) {
      foreach (array('jquery-3.6.0.min.js', 'jquery-3.5.1.min.js', 'jquery.min.js', 'jquery-2.2.4.min.js') as $sugarJq) {
          if (file_exists($sugarSysScript . $sugarJq)) {
              echo '<script src="' . $host . 'zb_system/script/' . $sugarJq . '"></script>' . "\n";
              break;
          }
      }
  }
  if (file_exists($sugarSysScript . 'common.js')) {
      echo '<script src="' . $host . 'zb_system/script/common.js"></script>' . "\n";
  }
  {/php}
  {$header}
  {if $type=='index' && $page=='1'}
  <link rel="alternate" type="application/rss+xml" href="{$feedurl}" title="{$name}" />
  {/if}
</head>
