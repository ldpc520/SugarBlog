<?php
/**
 * SugarBlog 主题嵌入文件
 * 主题 ID 必须等于目录名 SugarBlog
 */
if (!defined('ZBP_PATH')) {
    exit('Access denied');
}

RegisterPlugin('SugarBlog', 'ActivePlugin_SugarBlog');

/**
 * 主题激活时挂接钩子
 */
function ActivePlugin_SugarBlog()
{
    global $zbp;
    // 保险：直接切换主题启用时 InstallPlugin 不一定执行，这里补齐缺失的默认值（不覆盖已有）
    SugarBlog_InitConfig();
    // 把主题配置注入模板标签，模板中可用 {$sugar.xxx}
    Add_Filter_Plugin('Filter_Plugin_Zbp_MakeTemplatetags', 'SugarBlog_MakeTemplatetags');
}

/**
 * 补齐默认配置（不覆盖已有值），供激活及每次请求兜底调用
 */
function SugarBlog_InitConfig()
{
    global $zbp;
    $cfg = $zbp->Config('SugarBlog');
    $defaults = array(
        'Author'         => '',
        'Avatar'         => '',
        'Motto'          => '',
        'HeaderText'     => '',
        'ShowHeaderText' => '1',
        'IcpName'        => '',
        'IcpUrl'         => 'https://beian.miit.gov.cn/',
        'FooterExtra'    => '',
        'Copyright'      => '',
        // 页脚「Powered by」行：可开关、可自定义文案
        'ShowPowered'    => '1',
        'PoweredText'    => '',
        'ShowTagCard'    => '1',
        'ShowFriendCard' => '1',
        'ShowRecommend'  => '1',
        'ShowOverview'   => '1',
        'PerPage'        => '10',
        'ThemeColor'     => 'luodian',
        'Favicon'        => '',
        // 背景与卡片：背景图 / 色调二选一，卡片强调色边框可开关
        'BgMode'         => 'color',
        'BgImage'        => '',
        'BgSize'         => 'repeat',
        'BgTileSize'     => '0',
        'BgPosition'     => 'center',
        'BgBlur'         => '4',
        'BgOverlay'      => '35',
        'BgTone'         => 'luodian',
        'CardAccent'     => '0',
        // 字体与颜色：按位置独立设置
        'FontSiteName'   => '',
        'ColorSiteName'  => '#33343d',
        'FontMotto'      => '',
        'ColorMotto'     => '#6a6c7a',
        'FontHeadline'   => '',
        'ColorHeadline'  => '#33343d',
        'FontNav'        => '',
        'ColorNav'       => '#6a6c7a',
        'FontCardTitle'  => '',
        'ColorCardTitle' => '#33343d',
        'FontDesc'       => '',
        'ColorDesc'      => '#767888',
        'FontCat'        => '',
        'ColorCat'       => '#5b5e7d',
        'FontPostTitle'  => '',
        'ColorPostTitle' => '#33343d',
        'FontSideTitle'  => '',
        'ColorSideTitle' => '#33343d',
        'Announcement'   => '',
        'NavExtra'       => '',
        'FriendLinks'    => '',
    );
    $changed = false;
    foreach ($defaults as $key => $value) {
        if (!isset($cfg->$key)) {
            $cfg->$key = $value;
            $changed = true;
        }
    }
    if ($changed) {
        $cfg->Save();
    }
}

/**
 * 主题启用时初始化配置（可重复执行，不覆盖已有值）
 */
function InstallPlugin_SugarBlog()
{
    SugarBlog_InitConfig();
}

/**
 * 主题停用时仅清理运行期数据，保留用户配置
 */
function UninstallPlugin_SugarBlog()
{
}

/**
 * 向模板注入主题配置对象
 */
function SugarBlog_MakeTemplatetags(&$templatetags)
{
    global $zbp;
    $templatetags['sugar'] = $zbp->Config('SugarBlog');
}

/**
 * 生成后台自定义样式：背景图片 / 背景色调 / 卡片强调色边框 / 各位置字体与颜色。
 * 由 header.php 在主题样式之后以内联 <style> 输出，保证覆盖默认 CSS 变量。
 *
 * @return string 完整的 <style> 标签，空配置时返回空字符串
 */
function SugarBlog_CustomStyle()
{
    global $zbp;
    $cfg = $zbp->Config('SugarBlog');
    $val = function ($key, $default = '') use ($cfg) {
        if (!isset($cfg->$key) || $cfg->$key === '') {
            return $default;
        }
        return $cfg->$key;
    };

    $css = array();
    $mode = $val('BgMode', 'color');

    /* ---------- 背景：图片模式 ---------- */
    if ($mode === 'image') {
        $img = trim($val('BgImage', ''));
        // 只允许 http(s) / 协议相对 / 站内绝对路径，并去掉可能破坏 CSS 的字符
        if ($img !== '' && preg_match('#^(https?://|//|/)#i', $img)) {
            $img = str_replace(
                array('"', "'", '(', ')', '<', '>', ' ', "\r", "\n"),
                array('', '', '', '', '', '', '%20', '', ''),
                $img
            );
            // 背景图放在 fixed 伪元素上，只虚化背景不影响正文；四周多铺 12px 防止模糊边缘露出白边
            $blur = max(0, min(20, (int) $val('BgBlur', '4')));
            // 遮罩浓度：0 = 完全显示原图，100 = 完全遮住；默认 35% 让图片清晰可见又保证卡片文字可读
            $overlay = max(0, min(100, (int) $val('BgOverlay', '35')));
            $alpha = ($overlay / 100);
            // 尺寸模式：平铺适用于纹样/图案背景，大图照片用 cover
            $sizeMap = array(
                'cover'   => array('cover', 'no-repeat'),
                'contain' => array('contain', 'no-repeat'),
                'auto'    => array('auto', 'no-repeat'),
                'repeat'  => array('auto', 'repeat'),
            );
            $sizeKey = $val('BgSize', 'repeat');
            if (!isset($sizeMap[$sizeKey])) {
                $sizeKey = 'repeat';
            }
            $bgSize = $sizeMap[$sizeKey][0];
            $bgRepeat = $sizeMap[$sizeKey][1];
            // 平铺时可指定每块图案的显示宽度（px），把大纹样缩小成参考站那种细密效果
            if ($sizeKey === 'repeat') {
                $tileSize = max(0, min(2000, (int) $val('BgTileSize', '0')));
                if ($tileSize > 0) {
                    $bgSize = $tileSize . 'px auto';
                }
            }
            // 定位用白名单，避免后台输入破坏 CSS
            $positions = array(
                'center' => 'center center', 'top' => 'center top', 'bottom' => 'center bottom',
                'left' => 'left center', 'right' => 'right center',
                'left-top' => 'left top', 'right-top' => 'right top',
                'left-bottom' => 'left bottom', 'right-bottom' => 'right bottom',
            );
            $posKey = $val('BgPosition', 'center');
            $bgPos = isset($positions[$posKey]) ? $positions[$posKey] : 'center center';
            $css[] = 'html{background-color:var(--vp-c-bg)}';
            $css[] = 'body{background-color:transparent}';
            $css[] = 'body::before{content:"";position:fixed;top:-12px;right:-12px;bottom:-12px;left:-12px;z-index:-1;pointer-events:none;background-image:linear-gradient(rgba(255,255,255,' . $alpha . '),rgba(255,255,255,' . $alpha . ')),url("' . $img . '");background-size:' . $bgSize . ';background-position:' . $bgPos . ';background-repeat:' . $bgRepeat . ';filter:blur(' . $blur . 'px)}';
            // 暗色模式使用深色遮罩
            $css[] = 'html.dark body::before{background-image:linear-gradient(rgba(27,27,31,' . $alpha . '),rgba(27,27,31,' . $alpha . ')),url("' . $img . '")}';
            $css[] = ':root{--bg-gradient:255,255,255,.72;--bg-gradient-home:255,255,255}';
            $css[] = 'html.dark{--bg-gradient:20,20,20,.78;--bg-gradient-home:20,20,20}';
        }
    } elseif ($mode === 'color') {
        /* ---------- 背景：色调模式 ---------- */
        // 顺序：亮色 bg / bg-alt / nav，暗色 bg / bg-alt / nav
        $tones = array(
            // 素雅双色 8 组辅色(v1.4.6):深辅色(湛蓝/素灰色)亮色用浅色调作底,原色作暗色底/alt
            'zhanlan'   => array('#eef3f7', '#d3e0ea', '#eef3f7e6', '#162c3d', '#1f3d55', '#162c3dcc'),
            'luodian'   => array('#f2f2f4', '#e2e2e4', '#f2f2f4e6', '#1d1e26', '#17181f', '#1d1e26cc'),
            'ningzhi'   => array('#faf6ea', '#f1e7cc', '#faf6eae6', '#2a261b', '#211d15', '#2a261bcc'),
            'naishuang' => array('#fdf6ee', '#f6e0c8', '#fdf6eee6', '#2d2118', '#241a12', '#2d2118cc'),
            'qianmi'    => array('#fdfdf2', '#f9f9dd', '#fdfdf2e6', '#28281c', '#1f1f16', '#28281ccc'),
            'yuepo'     => array('#f3f4f4', '#dde0df', '#f3f4f4e6', '#242727', '#1c1f1f', '#242727cc'),
            'zhenzhu'   => array('#faf8f4', '#f2efe7', '#faf8f4e6', '#26241f', '#1e1c18', '#26241fcc'),
            'suhui'     => array('#f0f3f5', '#d9e0e5', '#f0f3f5e6', '#232b31', '#576570', '#232b31cc'),
            'warm'  => array('#fffdf7', '#faf5e9', '#fffdf7e6', '#221f19', '#1d1a15', '#221f19cc'),
            'cool'  => array('#f5faff', '#eaf3ff', '#f5faffe6', '#16202b', '#121b24', '#16202bcc'),
            'green' => array('#f6fcf8', '#eaf7ef', '#f6fcf8e6', '#17231c', '#131e17', '#17231ccc'),
            'pink'  => array('#fff8fa', '#fceef2', '#fff8fae6', '#271a20', '#1f151a', '#271a20cc'),
            'gray'  => array('#f7f8fa', '#eef0f3', '#f7f8fae6', '#202124', '#1b1c1f', '#202124cc'),
        );
        $tone = $val('BgTone', 'default');
        if (isset($tones[$tone])) {
            $t = $tones[$tone];
            // v1.4.6: 必须用 :root,html 选择器特异性低于 style.css 的 :root 变量定义,色调会被压住不生效
            $css[] = ':root{--vp-c-bg:' . $t[0] . ';--vp-c-bg-alt:' . $t[1] . ';--nav-bgc:' . $t[2] . '}';
            $css[] = 'html.dark{--vp-c-bg:' . $t[3] . ';--vp-c-bg-alt:' . $t[4] . ';--nav-bgc:' . $t[5] . '}';
        }
    }

    /* ---------- 文章卡片：强调色边框（跟随主题强调色） ---------- */
    if ($val('CardAccent', '0') === '1') {
        // 平时用透明边框占位（避免 hover 时尺寸跳动），仅鼠标移上去才显示强调色
        $css[] = '.blog-item{border:1px solid transparent}';
        $css[] = '.blog-item:hover{border-color:var(--vp-c-brand-1);box-shadow:0 2px 16px 0 var(--vp-c-brand-soft)}';
    }

    /* ---------- 各位置字体与颜色 ---------- */
    $positions = array(
        'SiteName'  => '.site-title-big .name,.nav-logo',
        'Motto'     => '.site-title-big .motto',
        'Headline'  => '.home-headline',
        'Nav'       => '.nav-modules li > a,.nav-link,.nav-search-btn .search-tip',
        'CardTitle' => '.blog-item .title',
        'Desc'      => '.blog-item .description',
        'Cat'       => '.badge-list .split-cat',
        'PostTitle' => '.post-title',
        'SideTitle' => '.card-header .title',
    );
    foreach ($positions as $key => $selector) {
        $font = trim($val('Font' . $key, ''));
        if ($font !== '') {
            $font = str_replace(array('<', '>', '{', '}'), '', $font);
            $css[] = $selector . '{font-family:' . $font . '}';
        }
        $color = trim($val('Color' . $key, ''));
        if (preg_match('/^#[0-9a-fA-F]{6}$/', $color)) {
            // 暗色模式保留主题默认文字色，避免自定义的深色文字在深色背景上看不清
            $css[] = 'html:not(.dark) ' . $selector . '{color:' . $color . '}';
            // 分类胶囊的淡色底跟随所设文字色，做「浅底 + 同色字」的标签效果
            if ($key === 'Cat') {
                $rgb = array_map('hexdec', str_split(ltrim($color, '#'), 2));
                $css[] = 'html:not(.dark) .badge-list .split-cat{background-color:rgba(' . $rgb[0] . ',' . $rgb[1] . ',' . $rgb[2] . ',.12)}';
            }
        }
    }
    // 恢复导航/站点名的 hover 强调色，避免被上面的自定义颜色规则覆盖
    $css[] = 'html:not(.dark) .nav-logo:hover,html:not(.dark) .nav-modules li > a:hover,html:not(.dark) .nav-link:hover{color:var(--vp-c-brand-1)}';

    return $css ? '<style id="sugar-custom-style">' . implode("\n", $css) . '</style>' : '';
}

/**
 * 取文章封面图：优先自定义封面字段，其次正文/摘要里的第一张图片，最后回退主题占位图。
 * 供列表卡片模板调用，避免各模板重复实现。
 *
 * @param object $post Post 对象
 * @return string 图片 URL
 */
function SugarBlog_Cover($post)
{
    global $zbp;

    // 1) 自定义封面字段（部分封面插件会写入 Meta / 自定义字段）
    $metaFields = array('cover', 'Cover', 'thumbnail', 'Thumbnail', 'img', 'firstimg');
    foreach ($metaFields as $key) {
        if (isset($post->$key) && $post->$key) {
            $v = $post->$key;
            if (is_string($v) && preg_match('/https?:\/\/|\.\//i', $v)) {
                return $v;
            }
        }
    }

    // 2) Z-Blog 自带的 AllImages（从 Content 提取）
    $images = array();
    if (isset($post->AllImages) && is_array($post->AllImages)) {
        $images = $post->AllImages;
    }

    // 3) AllImages 为空时，直接从 Content / Intro 正则提取（应对列表页未加载 Content 的情况）
    if (!$images) {
        $html = '';
        if (isset($post->Content) && $post->Content) {
            $html .= $post->Content;
        }
        if (isset($post->Intro) && $post->Intro) {
            $html .= $post->Intro;
        }
        if ($html && preg_match_all('/<img[^>]+src\s*=\s*["\']([^"\']+)["\']/i', $html, $m)) {
            $images = $m[1];
        }
    }

    if ($images) {
        $first = trim($images[0]);
        if ($first) {
            // 相对路径补站点域名
            if (strpos($first, 'http://') !== 0 && strpos($first, 'https://') !== 0 && strpos($first, '//') !== 0) {
                $first = rtrim($zbp->host, '/') . '/' . ltrim($first, '/');
            }
            return $first;
        }
    }

    // 4) 兜底：主题自带占位图
    return $zbp->host . 'zb_users/theme/SugarBlog/style/images/default-cover.svg';
}
