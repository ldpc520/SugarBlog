{* Template Name:顶部导航 * Template Type:none *}
<header class="VPNav" id="sugar-nav">
  <div class="nav-container">
    {* 站点名：后台设置了 favicon 时同时显示小图标（仿 VitePress 导航标题） *}
    {php}
    global $zbp;
    $sugarNavFavicon = isset($sugar->Favicon) ? trim($sugar->Favicon) : '';
    $sugarNavHome    = htmlspecialchars($zbp->host, ENT_QUOTES, 'UTF-8');
    $sugarNavName    = htmlspecialchars($name, ENT_QUOTES, 'UTF-8');
    echo '<a class="nav-logo" href="' . $sugarNavHome . '" title="' . $sugarNavName . '">';
    if ($sugarNavFavicon !== '') {
        echo '<img class="nav-logo-img" src="' . htmlspecialchars($sugarNavFavicon, ENT_QUOTES, 'UTF-8') . '" alt="' . $sugarNavName . '" />';
    }
    echo '<span class="nav-logo-text">' . $sugarNavName . '</span></a>';
    {/php}
    {* 搜索按钮放左侧（紧跟站点名），点击弹出居中搜索窗 *}
    <button type="button" class="nav-search-btn" id="sugar-search-btn" aria-label="搜索" aria-haspopup="dialog">
      <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="7"></circle><path d="M20 20l-3.5-3.5"></path></svg>
      <span class="search-tip">搜索</span>
      <kbd class="search-kbd">Ctrl K</kbd>
    </button>
    {* 导航推到右侧（CSS 用 margin-left:auto）*}
    <nav class="nav-menu" aria-label="主导航">
      {* 导航全部由后台「链接管理 → 导航栏」配置（含首页），避免在后台已配首页时出现重复 *}
      <ul class="nav-modules">{module:navbar}</ul>
      {php}
      /* 附加自定义导航：一行一个，格式 文字|链接 */
      $extra = isset($sugar->NavExtra) ? trim($sugar->NavExtra) : '';
      if ($extra) {
          foreach (explode("\n", $extra) as $line) {
              $parts = explode('|', trim($line));
              if (count($parts) >= 2 && trim($parts[0]) !== '' && trim($parts[1]) !== '') {
                  echo '<a class="nav-link" href="' . htmlspecialchars(trim($parts[1]), ENT_QUOTES, 'UTF-8') . '" target="_blank" rel="noopener">'
                       . htmlspecialchars(trim($parts[0]), ENT_QUOTES, 'UTF-8') . '</a>';
              }
          }
      }
      {/php}
    </nav>
    <div class="nav-actions">
      {* 登录 / 后台 / 登出：胶囊按钮（仿 ghxi.com 的 header-login-btn），未登录显示「登录」 *}
      {php}
      global $zbp;
      $sugarIsLogin = isset($zbp->user) && $zbp->user && $zbp->user->ID > 0;
      $sugarIsAdmin = false;
      if ($sugarIsLogin) {
          // 优先用权限判断；部分前台环境下权限未加载时，用会员等级兜底（1/2 为管理员）
          if (method_exists($zbp, 'CheckRights') && $zbp->CheckRights('root')) {
              $sugarIsAdmin = true;
          } elseif (isset($zbp->user->Level) && (int)$zbp->user->Level <= 2) {
              $sugarIsAdmin = true;
          }
      }
      $sugarHost = htmlspecialchars($zbp->host, ENT_QUOTES, 'UTF-8');
      // Z-Blog 的登出走 cmd.php?act=logout，必须带 CSRF token，否则报非法访问
      $sugarLogoutToken = method_exists($zbp, 'GetCSRFToken') ? $zbp->GetCSRFToken() : '';
      $sugarLogoutUrl   = $sugarHost . 'zb_system/cmd.php?act=logout&amp;csrfToken=' . urlencode($sugarLogoutToken);
      if (!$sugarIsLogin) {
          // 未登录：只有一个「登录」，绝不出现后台/登出
          echo '<a class="nav-login-btn" href="' . $sugarHost . 'zb_system/login.php" title="登录后台">登录</a>';
      } elseif ($sugarIsAdmin) {
          // 已登录管理员：只显示一个「后台」按钮，鼠标移上去展开「登出」下拉
          echo '<div class="nav-user">';
          echo '<a class="nav-login-btn nav-user-trigger" href="' . $sugarHost . 'zb_system/admin/index.php" target="_blank" rel="noopener" title="进入后台管理">后台'
             . '<svg class="nav-user-caret" viewBox="0 0 24 24" width="11" height="11" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M6 9l6 6 6-6"></path></svg></a>';
          echo '<div class="nav-user-menu"><a class="nav-logout-link" href="' . $sugarLogoutUrl . '" title="退出登录">登出</a></div>';
          echo '</div>';
      } else {
          // 已登录但无后台权限：同样只给一个「登出」
          echo '<a class="nav-login-btn nav-logout-btn" href="' . $sugarLogoutUrl . '" title="退出登录">登出</a>';
      }
      {/php}
      {* 主题切换：太阳/月亮图标按钮（VitePress 原站同款），亮色显示太阳、暗色显示月亮 *}
      <button type="button" class="VPSwitchAppearance" id="sugar-theme-btn" aria-label="切换主题" title="切换亮色/暗色">
        <svg class="sun" viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="12" cy="12" r="4"></circle><path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41"></path></svg>
        <svg class="moon" viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9"></path></svg>
      </button>
      <button type="button" class="nav-hamburger" id="sugar-hamburger" aria-label="菜单">
        <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M4 7h16M4 12h16M4 17h16"></path></svg>
      </button>
    </div>
  </div>
</header>
{* 搜索弹窗：仿 VitePress / Pagefind，点击按钮或 Ctrl+K 弹出居中的搜索窗
   注意必须放在 header 外：.VPNav 有 backdrop-filter，会成为 fixed 子元素的定位参照 *}
<div class="sugar-search-modal" id="sugar-search-modal" role="dialog" aria-modal="true" aria-label="搜索文章">
  <div class="sugar-search-backdrop" data-search-close></div>
  <div class="sugar-search-box">
    <form class="sugar-search-form" action="{$host}search.php" method="get" role="search">
      <svg class="sugar-search-icon" viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="7"></circle><path d="M20 20l-3.5-3.5"></path></svg>
      <input type="text" name="q" id="sugar-search-input" placeholder="搜索文章…" autocomplete="off" value="{if isset($q)}{$q}{/if}" />
      <button type="button" class="sugar-search-close" data-search-close aria-label="关闭搜索">
        <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M18 6L6 18M6 6l12 12"></path></svg>
      </button>
    </form>
    <div class="sugar-search-foot">
      <span class="sugar-search-hint"><kbd>↵</kbd> 开始搜索</span>
      <span class="sugar-search-hint"><kbd>esc</kbd> 关闭</span>
      <span class="sugar-search-brand">Powered by {$name}</span>
    </div>
  </div>
</div>
