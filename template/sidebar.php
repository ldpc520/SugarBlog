{* Template Name:侧栏模板 * Template Type:none *}
{php}
global $zbp;

/* ---------- 博主信息 ---------- */
$authorName = (isset($sugar->Author) && $sugar->Author !== '') ? $sugar->Author : $name;
$avatar = '';
if (isset($sugar->Avatar) && $sugar->Avatar !== '') {
    $avatar = $sugar->Avatar;
} elseif (isset($author->Avatar) && $author->Avatar) {
    $avatar = $author->Avatar;
} else {
    $avatar = $host . 'zb_users/avatar/0.png';
}

/* ---------- 站点统计 ---------- */
/* Z-Blog 无全局 $counter，$zbp->cache->post_count 也不存在；
   用 GetPostList 只查 log_ID 字段统计文章总数（不加载正文，开销小） */
$postCount = 0;
$_allPosts = $zbp->GetPostList(
    array('log_ID'),
    array(array('=', 'log_Type', 0)),
    null, null, null
);
if (is_array($_allPosts)) {
    $postCount = count($_allPosts);
}
if (!$postCount) {
    $postCount = (isset($articles) && is_array($articles)) ? count($articles) : 0;
}

/* ---------- 精选文章：取置顶文章，不足则用最新文章补齐 ---------- */
$recommends = array();
if (!isset($showRecommend) || $showRecommend) {
    // GetPostList($select, $where, $order, $limit, $option)
    $topPosts = $zbp->GetPostList(null,
        array(array('=', 'log_Type', 0), array('<>', 'log_IsTop', '0')),
        array('log_PostTime' => 'DESC'), 5, null);
    if ($topPosts) {
        foreach ($topPosts as $p) {
            $recommends[] = $p;
        }
    }
    if (count($recommends) < 5) {
        $latest = $zbp->GetPostList(null,
            array(array('=', 'log_Type', 0)),
            array('log_PostTime' => 'DESC'), 5 - count($recommends), null);
        if ($latest) {
            foreach ($latest as $p) {
                $exists = false;
                foreach ($recommends as $r) {
                    if ($r->ID == $p->ID) { $exists = true; break; }
                }
                if (!$exists) $recommends[] = $p;
            }
        }
    }
}

/* ---------- 标签云：按文章数取前 40 个 ---------- */
$tagList = array();
if (!isset($showTagCard) || $showTagCard) {
    $tagList = $zbp->GetTagList(null, null, array('tag_Count' => 'DESC'), 40, null);
}

/* ---------- 本月 / 本周更新统计 ---------- */
$monthCount = 0;
$weekCount = 0;
$monthStart = strtotime(date('Y-m-01'));
$weekStart = strtotime('last Monday');
if (isset($zbp->posts) && is_array($zbp->posts)) {
    foreach ($zbp->posts as $p) {
        if ($p->Type != 0) continue;
        if ($p->PostTime >= $monthStart) $monthCount++;
        if ($p->PostTime >= $weekStart) $weekCount++;
    }
}

/* ---------- 友链 ---------- */
$friendList = array();
if (!isset($showFriendCard) || $showFriendCard) {
    $friendText = isset($sugar->FriendLinks) ? trim($sugar->FriendLinks) : '';
    foreach (explode("\n", $friendText) as $line) {
        $line = trim($line);
        if ($line === '') continue;
        $parts = explode('|', $line);
        if (count($parts) >= 2) {
            $friendList[] = array(
                'name' => trim($parts[0]),
                'url'  => trim($parts[1]),
                'des'  => isset($parts[2]) ? trim($parts[2]) : '',
                'ava'  => isset($parts[3]) ? trim($parts[3]) : '',
            );
        }
    }
}
{/php}

<!-- 博主卡片 -->
<div class="card">
  <div class="blog-author">
    <img src="{$avatar}" alt="{$authorName}" />
    <p>{$authorName}</p>
  </div>
  {if !isset($sugar->ShowOverview) || $sugar->ShowOverview=='1'}
  <div class="overview-data">
    <div class="overview-item"><span class="count">{$postCount}</span><span class="label">博客文章</span></div>
    <div class="split"></div>
    <div class="overview-item"><span class="count">+{$monthCount}</span><span class="label">本月更新</span></div>
    <div class="split"></div>
    <div class="overview-item"><span class="count">+{$weekCount}</span><span class="label">本周更新</span></div>
  </div>
  {/if}
</div>

<!-- 精选文章 -->
{if (!isset($sugar->ShowRecommend) || $sugar->ShowRecommend=='1') && $recommends}
<div class="card recommend">
  <div class="card-header"><span class="title svg-icon">🔥 精选文章</span></div>
  <ol class="recommend-container">
    {foreach $recommends as $key => $rp}
    <li>
      <i class="num">{$key+1}</i>
      <div class="des">
        <a href="{$rp.Url}" class="title" title="{$rp.Title}">{$rp.Title}</a>
        <div class="recommend-meta"><span>{$rp.Time('Y-m-d')}</span>{if $rp.Category.Name} · <span>{$rp.Category.Name}</span>{/if}</div>
      </div>
    </li>
    {/foreach}
  </ol>
</div>
{/if}

<!-- 友链 -->
{if (!isset($sugar->ShowFriendCard) || $sugar->ShowFriendCard=='1') && $friendList}
<div class="card friend-wrapper">
  <div class="card-header"><span class="title svg-icon">👫 小伙伴</span></div>
  <div class="friend-scroll">
    <ol class="friend-list">
      {php}
      foreach ($friendList as $fl) {
          $ava = $fl['ava'] !== '' ? $fl['ava'] : $host . 'zb_users/avatar/0.png';
          $n = htmlspecialchars($fl['name'], ENT_QUOTES, 'UTF-8');
          $u = htmlspecialchars($fl['url'], ENT_QUOTES, 'UTF-8');
          $d = htmlspecialchars($fl['des'], ENT_QUOTES, 'UTF-8');
          $a = htmlspecialchars($ava, ENT_QUOTES, 'UTF-8');
          echo '<li class="scroll-item">'
              . '<a href="' . $u . '" target="_blank" rel="noopener" title="' . $n . '">'
              . '<span class="blog-avatar blog-avatar--circle">'
              . '<img src="' . $a . '" alt="' . $n . '" loading="lazy" />'
              . '</span>'
              . '<span class="info-wrapper">'
              . '<span class="nickname">' . $n . '</span>'
              . '<p class="des">' . $d . '</p>'
              . '</span>'
              . '</a>'
              . '</li>';
      }
      {/php}
    </ol>
  </div>
</div>
{/if}

<!-- 标签云 -->
{if (!isset($sugar->ShowTagCard) || $sugar->ShowTagCard=='1') && $tagList}
<div class="card tags">
  <div class="card-header"><span class="title svg-icon">🏷 标签</span></div>
  <ul class="tag-list">
    {php}
    $tagColors = array('primary', 'info', 'success', 'warning', 'danger');
    $i = 0;
    foreach ($tagList as $t) {
        $color = $tagColors[$i % 5];
        echo '<li><a href="' . htmlspecialchars($t->Url) . '"><span class="blog-tag blog-tag--' . $color . '">' . htmlspecialchars($t->Name) . '</span></a></li>';
        $i++;
    }
    {/php}
  </ul>
</div>
{/if}
