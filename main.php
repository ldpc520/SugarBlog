<?php
/**
 * SugarBlog 主题后台设置页
 * 后台扳手图标直接访问本文件，必须主动 require Z-Blog 核心（与官方 theme 一致）
 */
require '../../../zb_system/function/c_system_base.php';
require '../../../zb_system/function/c_system_admin.php';
$zbp->Load();

// 权限校验：仅管理员可访问主题设置页
$action = 'root';
if (!$zbp->CheckRights($action)) {
    $zbp->ShowError(6);
    die();
}
if (!$zbp->CheckPlugin('SugarBlog')) {
    $zbp->ShowError(48);
    die();
}

$blogtitle = '粥里有勺糖 · 主题设置';
$cfg = $zbp->Config('SugarBlog');

// 读取配置值（缺省时的兜底）
function sugar_cfg($key, $default = '')
{
    global $cfg;
    return isset($cfg->$key) ? $cfg->$key : $default;
}

// 保存设置
if (isset($_POST['sugar_save'])) {
    // CSRF 校验（兼容新旧版本）
    if (function_exists('CheckIsRefererValid')) {
        CheckIsRefererValid();
    }
    $fields = array(
        'Author', 'Avatar', 'Motto', 'HeaderText', 'IcpName', 'IcpUrl',
        'FooterExtra', 'Copyright', 'PoweredText', 'NavExtra', 'FriendLinks', 'Announcement',
        'ThemeColor', 'Favicon', 'PerPage', 'BgMode', 'BgImage', 'BgSize', 'BgTileSize', 'BgPosition', 'BgBlur', 'BgOverlay', 'BgTone',
        'FontSiteName', 'ColorSiteName', 'FontMotto', 'ColorMotto',
        'FontHeadline', 'ColorHeadline', 'FontNav', 'ColorNav',
        'FontCardTitle', 'ColorCardTitle', 'FontDesc', 'ColorDesc', 'FontCat', 'ColorCat',
        'FontPostTitle', 'ColorPostTitle', 'FontSideTitle', 'ColorSideTitle'
    );
    $checks = array('ShowHeaderText', 'ShowTagCard', 'ShowFriendCard', 'ShowRecommend', 'ShowOverview', 'CardAccent', 'ShowPowered');
    foreach ($fields as $f) {
        $cfg->$f = isset($_POST[$f]) ? trim($_POST[$f]) : '';
    }
    foreach ($checks as $c) {
        $cfg->$c = isset($_POST[$c]) ? '1' : '0';
    }
    $per = intval($cfg->PerPage);
    $cfg->PerPage = ($per > 0 && $per <= 100) ? (string)$per : '10';
    // 同步到系统「每页文章数量」，否则主题设置不生效
    $zbp->option['ZC_DISPLAY_COUNT'] = (int)$cfg->PerPage;
    $zbp->SaveOption();
    $cfg->Save();
    $zbp->SetHint('good');
    echo '<script>window.location.href="' . $zbp->host . 'zb_users/theme/SugarBlog/main.php";</script>';
    exit;
}

// 生成 select 选中状态
function sugar_sel($current, $value)
{
    return $current === $value ? ' selected="selected"' : '';
}
function sugar_chk($value)
{
    return $value === '1' ? ' checked="checked"' : '';
}

/**
 * 字体下拉选项（option 的 value 就是可直接使用的 CSS font-family）
 */
function sugar_font_options($current)
{
    $fonts = array(
        ''                                                                                    => '默认（跟随系统）',
        '-apple-system, BlinkMacSystemFont, "Segoe UI", "PingFang SC", "Microsoft YaHei", sans-serif' => '苹方 / 微软雅黑',
        '"Source Han Sans SC", "Noto Sans SC", "Microsoft YaHei", sans-serif'                  => '思源黑体',
        '"Microsoft YaHei", sans-serif'                                                        => '微软雅黑',
        '"KaiTi", "STKaiti", serif'                                                            => '楷体',
        '"SimSun", "Songti SC", serif'                                                         => '宋体',
        'Georgia, "Times New Roman", serif'                                                    => 'Georgia',
        'Arial, sans-serif'                                                                    => 'Arial',
        '"Courier New", monospace'                                                             => '等宽字体'
    );
    $html = '';
    foreach ($fonts as $value => $label) {
        $html .= '<option value="' . htmlspecialchars($value, ENT_QUOTES, 'UTF-8') . '"' . ($current === $value ? ' selected="selected"' : '') . '>' . $label . '</option>';
    }
    return $html;
}

/**
 * 颜色输入框取值：空值或非法值回退默认色，避免浏览器显示成纯黑
 */
function sugar_color($key, $default)
{
    $v = sugar_cfg($key, $default);
    return preg_match('/^#[0-9a-fA-F]{6}$/', $v) ? $v : $default;
}

require $blogpath . 'zb_system/admin/admin_header.php';
require $blogpath . 'zb_system/admin/admin_top.php';
?>
<div class="sugar-admin">
  <style>
    .sugar-admin{max-width:900px;font-size:13px}
    .sugar-admin h3{margin:24px 0 10px;padding-bottom:6px;border-bottom:1px solid #e5e5e5;font-size:16px}
    .sugar-admin table{border-collapse:collapse;width:100%;background:#fff}
    .sugar-admin td{padding:9px 10px;border-bottom:1px solid #eee;vertical-align:top}
    .sugar-admin td.label{width:170px;color:#333}
    .sugar-admin input[type=text],.sugar-admin textarea,.sugar-admin select{width:100%;padding:6px 8px;border:1px solid #d5d5d5;border-radius:3px;box-sizing:border-box;font-family:inherit;font-size:13px}
    .sugar-admin textarea{min-height:80px;resize:vertical;line-height:1.6}
    .sugar-admin .tip{color:#999;font-size:12px;display:block;margin-top:4px;line-height:1.6}
    .sugar-admin .btn{display:inline-block;padding:9px 26px;background:#5b5e7d;color:#fff;border:0;border-radius:4px;cursor:pointer;font-size:14px;margin-top:20px}
    .sugar-admin .btn:hover{background:#4a4d68}
    .sugar-admin label.inline{display:inline-block;margin-right:18px}
    .sugar-admin input[type=color]{width:58px;height:30px;padding:2px;border:1px solid #d5d5d5;border-radius:3px;vertical-align:middle;cursor:pointer;background:#fff}
    .sugar-admin input[type=range]{width:220px;vertical-align:middle;accent-color:#5b5e7d}
    .sugar-admin .font-row{display:flex;align-items:center;gap:10px;flex-wrap:wrap}
    .sugar-admin .font-row select{width:auto;min-width:220px;flex:1;max-width:340px}
    .sugar-admin .font-row .color-cell{display:flex;align-items:center;gap:6px;white-space:nowrap;color:#666}
    .sugar-admin .sugar-tabs{display:flex;flex-wrap:wrap;gap:4px;margin:16px 0 0;border-bottom:1px solid #d5d5d5}
    .sugar-admin .sugar-tab{padding:9px 16px;border:1px solid transparent;border-bottom:0;background:transparent;color:#555;cursor:pointer;font-size:13px;border-radius:4px 4px 0 0;position:relative;top:1px}
    .sugar-admin .sugar-tab:hover{color:#5b5e7d;background:#f0f0f5}
    .sugar-admin .sugar-tab.active{background:#fff;border-color:#d5d5d5;color:#5b5e7d;font-weight:600}
    .sugar-admin .sugar-tab-panel{display:none;padding-top:2px}
    .sugar-admin .sugar-tab-panel.active{display:block}
    .sugar-admin .sugar-save-bar{border-top:1px solid #e5e5e5;margin-top:18px;padding-top:4px}
    .sugar-admin .sugar-font-reset{display:flex;align-items:center;gap:12px;flex-wrap:wrap;margin-top:16px;padding-top:14px;border-top:1px dashed #e5e5e5}
    .sugar-admin .sugar-font-reset .tip{margin:0}
    .sugar-admin .btn.btn-ghost{margin-top:0;background:#fff;color:#5b5e7d;border:1px solid #c9cbd8;padding:8px 20px}
    .sugar-admin .btn.btn-ghost:hover{background:#f0f0f5;color:#4a4d68;border-color:#a9abc2}
  </style>
  <h2>粥里有勺糖 · 主题设置</h2>
  <form method="post" action="">
    <input type="hidden" name="sugar_save" value="1" />
    <input type="hidden" name="csrfToken" value="<?php echo $zbp->GetCSRFToken(); ?>" />

    <div class="sugar-tabs" id="sugar-tabs">
      <button type="button" class="sugar-tab active" data-tab="basic">基本信息</button>
      <button type="button" class="sugar-tab" data-tab="appearance">外观背景</button>
      <button type="button" class="sugar-tab" data-tab="font">字体颜色</button>
      <button type="button" class="sugar-tab" data-tab="footer">友链页脚</button>
    </div>
    <div class="sugar-tab-panel active" id="sugar-tab-basic">
    <table class="table">
      <tr>
        <td class="label">文章默认作者</td>
        <td><input type="text" name="Author" value="<?php echo htmlspecialchars(sugar_cfg('Author')); ?>" />
          <span class="tip">留空则显示文章实际作者。仿站效果可填「粥里有勺糖」</span></td>
      </tr>
      <tr>
        <td class="label">博主头像地址</td>
        <td><input type="text" name="Avatar" value="<?php echo htmlspecialchars(sugar_cfg('Avatar')); ?>" />
          <span class="tip">侧栏圆形头像，留空则使用后台上传的博主头像</span></td>
      </tr>
      <tr>
        <td class="label">站点副标题 / 标语</td>
        <td><input type="text" name="Motto" value="<?php echo htmlspecialchars(sugar_cfg('Motto')); ?>" />
          <span class="tip">显示在首页大标题右侧，如「你的指尖,拥有改变世界的力量」。留空则使用博客副标题</span></td>
      </tr>
      <tr>
        <td class="label">首页头条文案</td>
        <td><textarea name="HeaderText" placeholder="一行一句，例如：&#10;路虽远，行则将至；事虽难，做则必成&#10;生活明朗，万物可爱"><?php echo htmlspecialchars(sugar_cfg('HeaderText')); ?></textarea>
          <span class="tip">显示在首页顶部大标题下方的加粗文案。<strong>一行一句</strong>，填多句时会逐句轮播；<strong>留空则完全不显示</strong>（原来内置的随机每日一句已移除）</span></td>
      </tr>
      <tr>
        <td class="label">显示开关</td>
        <td>
          <label class="inline"><input type="checkbox" name="ShowHeaderText" value="1"<?php echo sugar_chk(sugar_cfg('ShowHeaderText', '1')); ?> /> 显示头条文案</label>
          <label class="inline"><input type="checkbox" name="ShowOverview" value="1"<?php echo sugar_chk(sugar_cfg('ShowOverview', '1')); ?> /> 显示站点统计</label>
          <label class="inline"><input type="checkbox" name="ShowRecommend" value="1"<?php echo sugar_chk(sugar_cfg('ShowRecommend', '1')); ?> /> 显示精选文章</label>
          <label class="inline"><input type="checkbox" name="ShowFriendCard" value="1"<?php echo sugar_chk(sugar_cfg('ShowFriendCard', '1')); ?> /> 显示友链</label>
          <label class="inline"><input type="checkbox" name="ShowTagCard" value="1"<?php echo sugar_chk(sugar_cfg('ShowTagCard', '1')); ?> /> 显示标签云</label>
        </td>
      </tr>
      <tr>
        <td class="label">每页文章数</td>
        <td><input type="text" name="PerPage" value="<?php echo htmlspecialchars(sugar_cfg('PerPage', '10')); ?>" />
          <span class="tip">首页/列表页每页显示的文章数量（1-100）</span></td>
      </tr>
    </table>
    </div>

    <div class="sugar-tab-panel" id="sugar-tab-appearance">
    <table class="table">
      <tr>
        <td class="label">主题强调色</td>
        <td><select name="ThemeColor">
          <option value="qiangwei"<?php echo sugar_sel(sugar_cfg('ThemeColor', 'luodian'), 'qiangwei'); ?>>蔷薇（素雅双色 · 配湛蓝）</option>
          <option value="luodian"<?php echo sugar_sel(sugar_cfg('ThemeColor', 'luodian'), 'luodian'); ?>>螺甸紫（素雅双色 · 配芡实白 · 默认）</option>
          <option value="wasong"<?php echo sugar_sel(sugar_cfg('ThemeColor', 'luodian'), 'wasong'); ?>>瓦松绿（素雅双色 · 配凝脂）</option>
          <option value="shanhu"<?php echo sugar_sel(sugar_cfg('ThemeColor', 'luodian'), 'shanhu'); ?>>珊瑚红（素雅双色 · 配奶霜白）</option>
          <option value="qiubo"<?php echo sugar_sel(sugar_cfg('ThemeColor', 'luodian'), 'qiubo'); ?>>秋波（素雅双色 · 配浅米）</option>
          <option value="mihuang"<?php echo sugar_sel(sugar_cfg('ThemeColor', 'luodian'), 'mihuang'); ?>>蜜黄（素雅双色 · 配月魄）</option>
          <option value="heye"<?php echo sugar_sel(sugar_cfg('ThemeColor', 'luodian'), 'heye'); ?>>荷叶绿（素雅双色 · 配珍珠灰）</option>
          <option value="songshi"<?php echo sugar_sel(sugar_cfg('ThemeColor', 'luodian'), 'songshi'); ?>>松石（素雅双色 · 配素灰色）</option>
          <option value="indigo"<?php echo sugar_sel(sugar_cfg('ThemeColor'), 'indigo'); ?>>靛蓝（旧版仿站）</option>
          <option value="blue"<?php echo sugar_sel(sugar_cfg('ThemeColor'), 'blue'); ?>>Element 蓝</option>
          <option value="green"<?php echo sugar_sel(sugar_cfg('ThemeColor'), 'green'); ?>>绿色</option>
          <option value="red"<?php echo sugar_sel(sugar_cfg('ThemeColor'), 'red'); ?>>红色</option>
          <option value="orange"<?php echo sugar_sel(sugar_cfg('ThemeColor'), 'orange'); ?>>橙色</option>
        </select>
          <span class="tip">素雅双色共 8 组，建议与下方「背景色调」成对选择（如蔷薇配湛蓝、螺甸紫配芡实白），效果最协调</span></td>
      </tr>
      <tr>
        <td class="label">网站图标（favicon）</td>
        <td><input type="text" name="Favicon" value="<?php echo htmlspecialchars(sugar_cfg('Favicon')); ?>" placeholder="https://example.com/favicon.png" />
          <span class="tip">填写图标图片地址（支持 ico / png / svg），会输出到浏览器标签页标题前。留空则使用站点根目录默认的 /favicon.ico</span></td>
      </tr>
      <tr>
        <td class="label">页面背景模式</td>
        <td><select name="BgMode">
          <option value="color"<?php echo sugar_sel(sugar_cfg('BgMode', 'color'), 'color'); ?>>纯色 / 色调（推荐）</option>
          <option value="image"<?php echo sugar_sel(sugar_cfg('BgMode', 'color'), 'image'); ?>>背景图片</option>
        </select>
          <span class="tip">二选一：选「色调」时在下方挑背景色；选「背景图片」时填写图片地址。图片模式会自动叠加半透明遮罩，保证文字可读</span></td>
      </tr>
      <tr>
        <td class="label">背景色调</td>
        <td><select name="BgTone">
          <option value="zhanlan"<?php echo sugar_sel(sugar_cfg('BgTone', 'luodian'), 'zhanlan'); ?>>湛蓝（素雅双色 · 配蔷薇）</option>
          <option value="luodian"<?php echo sugar_sel(sugar_cfg('BgTone', 'luodian'), 'luodian'); ?>>芡实白（素雅双色 · 配螺甸紫 · 默认）</option>
          <option value="ningzhi"<?php echo sugar_sel(sugar_cfg('BgTone', 'luodian'), 'ningzhi'); ?>>凝脂（素雅双色 · 配瓦松绿）</option>
          <option value="naishuang"<?php echo sugar_sel(sugar_cfg('BgTone', 'luodian'), 'naishuang'); ?>>奶霜白（素雅双色 · 配珊瑚红）</option>
          <option value="qianmi"<?php echo sugar_sel(sugar_cfg('BgTone', 'luodian'), 'qianmi'); ?>>浅米（素雅双色 · 配秋波）</option>
          <option value="yuepo"<?php echo sugar_sel(sugar_cfg('BgTone', 'luodian'), 'yuepo'); ?>>月魄（素雅双色 · 配蜜黄）</option>
          <option value="zhenzhu"<?php echo sugar_sel(sugar_cfg('BgTone', 'luodian'), 'zhenzhu'); ?>>珍珠灰（素雅双色 · 配荷叶绿）</option>
          <option value="suhui"<?php echo sugar_sel(sugar_cfg('BgTone', 'luodian'), 'suhui'); ?>>素灰色（素雅双色 · 配松石）</option>
          <option value="default"<?php echo sugar_sel(sugar_cfg('BgTone', 'luodian'), 'default'); ?>>默认白</option>
          <option value="warm"<?php echo sugar_sel(sugar_cfg('BgTone', 'default'), 'warm'); ?>>暖米黄</option>
          <option value="cool"<?php echo sugar_sel(sugar_cfg('BgTone', 'default'), 'cool'); ?>>淡蓝</option>
          <option value="green"<?php echo sugar_sel(sugar_cfg('BgTone', 'default'), 'green'); ?>>淡绿</option>
          <option value="pink"<?php echo sugar_sel(sugar_cfg('BgTone', 'default'), 'pink'); ?>>淡粉</option>
          <option value="gray"<?php echo sugar_sel(sugar_cfg('BgTone', 'default'), 'gray'); ?>>浅灰</option>
        </select>
          <span class="tip">仅在背景模式为「纯色 / 色调」时生效，亮色和暗色模式各有配套色值；素雅双色建议与上方「主题强调色」成对选择</span></td>
      </tr>
      <tr>
        <td class="label">背景图片地址</td>
        <td><input type="text" name="BgImage" value="<?php echo htmlspecialchars(sugar_cfg('BgImage')); ?>" placeholder="https://example.com/bg.jpg" />
          <span class="tip">支持 http(s) 完整地址或站内绝对路径（如 /zb_users/upload/bg.jpg），仅在背景模式为「背景图片」时生效</span></td>
      </tr>
      <tr>
        <td class="label">背景平铺方式</td>
        <td><select name="BgSize">
          <option value="repeat"<?php echo sugar_sel(sugar_cfg('BgSize', 'repeat'), 'repeat'); ?>>平铺（原生尺寸重复，适合叶子/纹样类图案）</option>
          <option value="cover"<?php echo sugar_sel(sugar_cfg('BgSize', 'repeat'), 'cover'); ?>>铺满裁剪（适合整张照片，纹样会被放大）</option>
          <option value="contain"<?php echo sugar_sel(sugar_cfg('BgSize', 'repeat'), 'contain'); ?>>完整显示（不裁剪，可能留白）</option>
          <option value="auto"<?php echo sugar_sel(sugar_cfg('BgSize', 'repeat'), 'auto'); ?>>原始尺寸（不平铺，只显示一张）</option>
        </select>
          <span class="tip">参考站那种细密叶子纹样就是用「平铺」；如果图片是风景照，选「铺满裁剪」更合适</span></td>
      </tr>
      <tr>
        <td class="label">平铺尺寸（px）</td>
        <td><input type="text" name="BgTileSize" value="<?php echo htmlspecialchars(sugar_cfg('BgTileSize', '0')); ?>" placeholder="0" style="width:120px" />
          <span class="tip"><strong>仅在「平铺」模式下生效</strong>。0 = 按图片原始尺寸平铺；填数字可缩放每块图案，想达到参考站那种细密叶子效果，建议先试 300～500（数值越小叶子越密）。范围 0-2000</span></td>
      </tr>
      <tr>
        <td class="label">背景定位</td>
        <td><select name="BgPosition">
          <option value="center"<?php echo sugar_sel(sugar_cfg('BgPosition', 'center'), 'center'); ?>>居中</option>
          <option value="top"<?php echo sugar_sel(sugar_cfg('BgPosition', 'center'), 'top'); ?>>顶部居中</option>
          <option value="bottom"<?php echo sugar_sel(sugar_cfg('BgPosition', 'center'), 'bottom'); ?>>底部居中</option>
          <option value="left"<?php echo sugar_sel(sugar_cfg('BgPosition', 'center'), 'left'); ?>>左侧居中</option>
          <option value="right"<?php echo sugar_sel(sugar_cfg('BgPosition', 'center'), 'right'); ?>>右侧居中</option>
          <option value="left-top"<?php echo sugar_sel(sugar_cfg('BgPosition', 'center'), 'left-top'); ?>>左上角</option>
          <option value="right-top"<?php echo sugar_sel(sugar_cfg('BgPosition', 'center'), 'right-top'); ?>>右上角</option>
          <option value="left-bottom"<?php echo sugar_sel(sugar_cfg('BgPosition', 'center'), 'left-bottom'); ?>>左下角</option>
          <option value="right-bottom"<?php echo sugar_sel(sugar_cfg('BgPosition', 'center'), 'right-bottom'); ?>>右下角</option>
        </select>
          <span class="tip">「平铺」模式下定位只改变起始位置；其他模式下决定图片显示在哪个方位</span></td>
      </tr>
      <tr>
        <td class="label">背景模糊度</td>
        <td><input type="range" name="BgBlur" id="sugar-bg-blur" min="0" max="20" step="1" value="<?php echo intval(sugar_cfg('BgBlur', '4')); ?>" oninput="document.getElementById('sugar-bg-blur-val').textContent=this.value+'px'" />
          <span id="sugar-bg-blur-val" style="display:inline-block;min-width:38px;color:#5b5e7d;font-weight:600"><?php echo intval(sugar_cfg('BgBlur', '4')); ?>px</span>
          <span class="tip">0 = 不模糊，数值越大背景越虚（0-20px）。只虚化背景图，不影响文章和卡片文字</span></td>
      </tr>
      <tr>
        <td class="label">背景遮罩浓度</td>
        <td><input type="range" name="BgOverlay" id="sugar-bg-overlay" min="0" max="100" step="5" value="<?php echo intval(sugar_cfg('BgOverlay', '35')); ?>" oninput="document.getElementById('sugar-bg-overlay-val').textContent=this.value+'%'" />
          <span id="sugar-bg-overlay-val" style="display:inline-block;min-width:38px;color:#5b5e7d;font-weight:600"><?php echo intval(sugar_cfg('BgOverlay', '35')); ?>%</span>
          <span class="tip">控制盖在背景图上的半透明色：0% = 完整显示原图，100% = 完全遮住（纯色）。默认 35%，图片清晰且卡片文字仍可读。如果模糊度调到 0 背景还是偏淡，把这里再调低即可</span></td>
      </tr>
      <tr>
        <td class="label">文章卡片边框</td>
        <td><label class="inline"><input type="checkbox" name="CardAccent" value="1"<?php echo sugar_chk(sugar_cfg('CardAccent', '0')); ?> /> 边框跟随主题强调色</label>
          <span class="tip">开启后文章列表卡片会显示与上方「主题强调色」一致的细边框；关闭则恢复原来的纯阴影卡片</span></td>
      </tr>
      <tr>
        <td class="label">顶部附加导航</td>
        <td><textarea name="NavExtra" placeholder="示例：关于我|https://example.com/about.html"><?php echo htmlspecialchars(sugar_cfg('NavExtra')); ?></textarea>
          <span class="tip">一行一个，格式：文字|链接。会追加在 Z-Blog 导航栏模块的后面</span></td>
      </tr>
      <tr>
        <td class="label">公告内容</td>
        <td><textarea name="Announcement" placeholder="填写后前台右下角显示公告浮窗，支持简单 HTML"><?php echo htmlspecialchars(sugar_cfg('Announcement')); ?></textarea>
          <span class="tip">留空不显示公告浮窗</span></td>
      </tr>
    </table>
    </div>

    <div class="sugar-tab-panel" id="sugar-tab-font">
    <table class="table">
      <?php
      // 每个位置都可以单独切换字体、指定颜色；颜色仅在亮色模式生效，暗色模式自动保持可读性
      $fontItems = array(
          'SiteName'  => array('站点名称', '首页大标题 + 顶部左侧站点名', '#3c3c43'),
          'Motto'     => array('站点标语', '首页大标题右侧的副标题', '#67676c'),
          'Headline'  => array('首页文案', '首页大标题下方的轮播文案', '#3c3c43'),
          'Nav'       => array('导航文字', '顶部导航链接与搜索按钮文字', '#67676c'),
          'CardTitle' => array('卡片文章标题', '文章列表卡片的标题', '#3c3c43'),
          'Desc'      => array('卡片摘要文字', '文章列表卡片的摘要', '#86909c'),
          'Cat'       => array('卡片分类标签', '文章列表卡片底部的分类名称', '#4e5969'),
          'PostTitle' => array('文章页标题', '文章详情页的大标题', '#3c3c43'),
          'SideTitle' => array('侧栏卡片标题', '作者卡 / 精选文章 / 友链等侧栏标题', '#3c3c43'),
      );
      foreach ($fontItems as $key => $item) {
          echo '<tr>'
             . '<td class="label">' . $item[0] . '</td>'
             . '<td><div class="font-row">'
             . '<select name="Font' . $key . '" data-default="">' . sugar_font_options(sugar_cfg('Font' . $key, '')) . '</select>'
             . '<span class="color-cell">颜色 <input type="color" name="Color' . $key . '" data-default="' . $item[2] . '" value="' . sugar_color('Color' . $key, $item[2]) . '" /></span>'
             . '</div><span class="tip">' . $item[1] . '；颜色在亮色模式下生效，暗色模式自动保持可读性</span></td>'
             . '</tr>';
      }
      ?>
    </table>
    <div class="sugar-font-reset">
      <button type="button" class="btn btn-ghost" id="sugar-font-reset">全部恢复默认</button>
      <span class="tip" id="sugar-font-reset-tip">只把本栏的字体与颜色还原为初始值；点下方「保存设置」后生效，不保存则不会改动站点</span>
    </div>
    </div>

    <div class="sugar-tab-panel" id="sugar-tab-footer">
    <table class="table">
      <tr>
        <td class="label">友情链接</td>
        <td><textarea name="FriendLinks" style="min-height:140px"><?php echo htmlspecialchars(sugar_cfg('FriendLinks')); ?></textarea>
          <span class="tip">一行一个，格式：昵称|链接|描述|头像地址（头像可留空，用「昵称|链接」最简格式）</span></td>
      </tr>
      <tr>
        <td class="label">版权文字</td>
        <td><input type="text" name="Copyright" value="<?php echo htmlspecialchars(sugar_cfg('Copyright')); ?>" />
          <span class="tip">留空则使用 Z-Blog 站点版权信息</span></td>
      </tr>
      <tr>
        <td class="label">底部技术标识</td>
        <td><label class="inline"><input type="checkbox" name="ShowPowered" value="1"<?php echo sugar_chk(sugar_cfg('ShowPowered', '1')); ?> /> 显示「Powered by Z-BlogPHP · 主题 Sugar Blog」</label>
          <span class="tip">取消勾选则整行隐藏</span></td>
      </tr>
      <tr>
        <td class="label">技术标识文案</td>
        <td><textarea name="PoweredText" style="min-height:64px" placeholder="留空使用默认：Powered by Z-BlogPHP x.x.x · 主题 Sugar Blog"><?php echo htmlspecialchars(sugar_cfg('PoweredText')); ?></textarea>
          <span class="tip">支持 HTML 与占位符：<code>{zblog}</code> 输出 Z-BlogPHP 版本链接，<code>{theme}</code> 输出主题链接。例：<code>© 2026 我的博客 · 由 {zblog} 驱动</code></span></td>
      </tr>
      <tr>
        <td class="label">页脚附加内容</td>
        <td><textarea name="FooterExtra" placeholder="支持 HTML，如统计代码、CDN 说明等"><?php echo htmlspecialchars(sugar_cfg('FooterExtra')); ?></textarea></td>
      </tr>
      <tr>
        <td class="label">ICP 备案号</td>
        <td><input type="text" name="IcpName" value="<?php echo htmlspecialchars(sugar_cfg('IcpName')); ?>" />
          <span class="tip">如「蜀ICP备19011724号」，留空不显示</span></td>
      </tr>
      <tr>
        <td class="label">备案查询链接</td>
        <td><input type="text" name="IcpUrl" value="<?php echo htmlspecialchars(sugar_cfg('IcpUrl')); ?>" /></td>
      </tr>
    </table>
    </div>

    <div class="sugar-save-bar"><button type="submit" class="btn">保存设置</button></div>
    </form>
    <script>
    (function () {
      var tabs = document.querySelectorAll('#sugar-tabs .sugar-tab');
      var panels = document.querySelectorAll('.sugar-tab-panel');
      function activate(name) {
        Array.prototype.forEach.call(tabs, function (t) {
          t.className = 'sugar-tab' + (t.getAttribute('data-tab') === name ? ' active' : '');
        });
        Array.prototype.forEach.call(panels, function (p) {
          p.className = 'sugar-tab-panel' + (p.id === 'sugar-tab-' + name ? ' active' : '');
        });
        try { localStorage.setItem('sugar-admin-tab', name); } catch (e) {}
      }
      Array.prototype.forEach.call(tabs, function (t) {
        t.addEventListener('click', function () { activate(t.getAttribute('data-tab')); });
      });
      /* 字体颜色栏：一键还原为默认值（只改控件，需点保存才写入配置） */
      var resetBtn = document.getElementById('sugar-font-reset');
      if (resetBtn) {
        var resetTip = document.getElementById('sugar-font-reset-tip');
        var resetTipOld = resetTip ? resetTip.textContent : '';
        resetBtn.addEventListener('click', function () {
          var panel = document.getElementById('sugar-tab-font');
          if (!panel) { return; }
          Array.prototype.forEach.call(panel.querySelectorAll('select'), function (s) {
            s.value = s.getAttribute('data-default') || '';
          });
          Array.prototype.forEach.call(panel.querySelectorAll('input[type=color]'), function (c) {
            var d = c.getAttribute('data-default');
            if (d) { c.value = d; }
          });
          if (resetTip) {
            resetTip.textContent = '已还原为默认值，点下方「保存设置」后生效';
            setTimeout(function () { resetTip.textContent = resetTipOld; }, 3200);
          }
        });
      }
      var last = '';
      try { last = localStorage.getItem('sugar-admin-tab') || ''; } catch (e) {}
      if (last && document.getElementById('sugar-tab-' + last)) { activate(last); }
    })();
    </script>
</div>
<?php
require $blogpath . 'zb_system/admin/admin_footer.php';
RunTime();
?>
