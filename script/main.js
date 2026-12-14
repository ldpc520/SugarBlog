/**
 * SugarBlog Theme - 交互脚本
 */
(function () {
  'use strict';

  var root = document.documentElement;
  var STORAGE_KEY = 'sugar-theme';

  /* ---------- 亮/暗主题切换 ---------- */
  var themeBtn = document.getElementById('sugar-theme-btn');
  if (themeBtn) {
    themeBtn.addEventListener('click', function () {
      var isDark = root.classList.toggle('dark');
      localStorage.setItem(STORAGE_KEY, isDark ? 'dark' : 'light');
    });
  }

  /* ---------- 主题色（从 body class 或后台配置注入） ---------- */
  var color = document.body.getAttribute('data-theme-color');
  if (color) root.setAttribute('theme-color', color);

  /* ---------- 搜索弹窗（仿 VitePress / Pagefind） ---------- */
  var searchBtn = document.getElementById('sugar-search-btn');
  var searchModal = document.getElementById('sugar-search-modal');
  var searchInput = document.getElementById('sugar-search-input');

  function openSearch() {
    if (!searchModal) return;
    searchModal.classList.add('open');
    document.body.classList.add('search-open');
    if (searchInput) {
      searchInput.focus();
      var len = searchInput.value.length;
      if (searchInput.setSelectionRange) searchInput.setSelectionRange(len, len);
    }
  }
  function closeSearch() {
    if (!searchModal) return;
    searchModal.classList.remove('open');
    document.body.classList.remove('search-open');
  }
  function isSearchOpen() {
    return !!searchModal && searchModal.classList.contains('open');
  }

  if (searchBtn) {
    searchBtn.addEventListener('click', openSearch);
  }
  if (searchModal) {
    // 点击遮罩或关闭按钮关闭
    searchModal.addEventListener('click', function (e) {
      if (e.target.closest('[data-search-close]')) closeSearch();
    });
  }
  // Ctrl+K / ⌘K 开关，Esc 关闭
  document.addEventListener('keydown', function (e) {
    var meta = e.ctrlKey || e.metaKey;
    if (meta && (e.key === 'k' || e.key === 'K')) {
      e.preventDefault();
      if (isSearchOpen()) { closeSearch(); } else { openSearch(); }
      return;
    }
    if (e.key === 'Escape' && isSearchOpen()) {
      closeSearch();
      if (searchBtn) searchBtn.focus();
    }
  });

  /* ---------- 移动端菜单 ---------- */
  var hamburger = document.getElementById('sugar-hamburger');
  var navMenu = document.querySelector('.nav-menu');
  if (hamburger && navMenu) {
    hamburger.addEventListener('click', function () {
      navMenu.classList.toggle('open');
    });
  }

  /* ---------- 公告关闭（记住状态） ---------- */
  var popover = document.getElementById('sugar-popover');
  var closeBtn = document.getElementById('sugar-popover-close');
  if (popover && closeBtn) {
    if (localStorage.getItem('sugar-popover-closed') === '1') {
      popover.style.display = 'none';
    }
    closeBtn.addEventListener('click', function () {
      popover.style.display = 'none';
      localStorage.setItem('sugar-popover-closed', '1');
    });
  }

  /* ---------- 首页头条文案：后台一行一句，逐句轮播 ---------- */
  var headline = document.getElementById('sugar-headline');
  var headlines = window.sugarHeadlines || [];
  if (headline && headlines.length > 1) {
    var index = 0;
    setInterval(function () {
      index = (index + 1) % headlines.length;
      headline.style.animation = 'none';
      headline.textContent = headlines[index];
      // 强制重排以重新触发淡入动画
      void headline.offsetWidth;
      headline.style.animation = '';
    }, 5000);
  }

  /* ---------- v1.3.0: 阅读进度条 + 返回顶部 ---------- */
  var progress = document.createElement('div'); progress.id = 'sugar-progress';
  document.body.appendChild(progress);
  var backTop = document.createElement('button'); backTop.id = 'sugar-backtop';
  backTop.type = 'button'; backTop.title = '返回顶部'; backTop.textContent = '↑';
  document.body.appendChild(backTop);
  backTop.addEventListener('click', function () { window.scrollTo({ top: 0, behavior: 'smooth' }); });
  function onScroll() {
    var h = document.documentElement;
    var max = h.scrollHeight - h.clientHeight;
    progress.style.width = (max > 0 ? (h.scrollTop / max * 100) : 0) + '%';
    backTop.classList.toggle('show', h.scrollTop > 600);
  }
  document.addEventListener('scroll', onScroll, { passive: true }); onScroll();

  /* ---------- v1.3.0: 文章目录 TOC + 代码复制 ---------- */
  var postBody = document.querySelector('.post-body');
  if (postBody) {
    var heads = postBody.querySelectorAll('h2, h3');
    if (heads.length >= 2) {
      var toc = document.createElement('nav'); toc.className = 'sugar-toc';
      var html = '<div class="sugar-toc-title">目录</div><ul>';
      heads.forEach(function (hd, i) {
        if (!hd.id) hd.id = 'sugar-h-' + i;
        html += '<li class="toc-' + hd.tagName.toLowerCase() + '"><a href="#' + hd.id + '">' +
          hd.textContent.replace(/</g, '&lt;') + '</a></li>';
      });
      toc.innerHTML = html + '</ul>';
      var slot=document.getElementById('sugar-toc-slot'); if(slot){slot.appendChild(toc);}else{postBody.parentNode.insertBefore(toc, postBody);}
    }
    var addCopyBtns = function () {
    postBody.querySelectorAll('pre').forEach(function (pre) {
      // 代码插件已接管(自带复制按钮/工具栏/行号)时不再叠加主题复制按钮,避免遮挡与重复
      if (pre.querySelector('[class*="copy"],.toolbar,.code-toolbar,.line-numbers-rows') ||
          pre.closest('.code-toolbar,[class*="highlight"]')) return;
      var btn = document.createElement('button');
      btn.type = 'button'; btn.className = 'sugar-copy-btn'; btn.textContent = '复制';
      btn.addEventListener('click', function () {
        var code = pre.querySelector('code');
        var text = code ? code.innerText : pre.innerText.replace(/复制$/, '');
        var done = function () { btn.textContent = '已复制'; setTimeout(function () { btn.textContent = '复制'; }, 1500); };
        if (navigator.clipboard && window.isSecureContext) {
          navigator.clipboard.writeText(text).then(done);
        } else { // http 站点无 clipboard API 时的兜底
          var ta = document.createElement('textarea'); ta.value = text;
          ta.style.position = 'fixed'; ta.style.opacity = '0';
          document.body.appendChild(ta); ta.select();
          try { document.execCommand('copy'); done(); } catch (e) {}
          document.body.removeChild(ta);
        }
      });
      pre.appendChild(btn);
    });
    };
    if (document.readyState === 'complete') addCopyBtns();
    else window.addEventListener('load', addCopyBtns);
    // 插件若更晚注入自己的复制按钮, 自动撤掉主题的, 避免叠加遮挡
    new MutationObserver(function () {
      postBody.querySelectorAll('pre').forEach(function (pre) {
        var mine = pre.querySelector('.sugar-copy-btn');
        if (mine && pre.querySelector('[class*="copy"]:not(.sugar-copy-btn),.toolbar,.code-toolbar')) mine.remove();
      });
    }).observe(postBody, { childList: true, subtree: true });
  }
})();
