{* Template Name:导航菜单项（供链接管理插件调用） * Template Type:none *}
{* 该模板被 LinksManage 插件优先加载，用于自定义导航栏 HTML 结构（支持二级下拉） *}
<li class="nav-item{if count($item.subs)} has-dropdown{/if}">
  <a class="nav-link" href="{$item.href}"{if $item.target} target="{$item.target}"{/if}{if $item.title} title="{$item.title}"{/if}>{$item.ico}{$item.text}{if count($item.subs)}<span class="nav-caret"></span>{/if}</a>
  {if count($item.subs)}
  <ul class="nav-dropdown">
    {foreach $item.subs as $item}
      {template:lm-module-navbar}
    {/foreach}
  </ul>
  {/if}
</li>
