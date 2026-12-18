<style>

</style>
<{include file='db:wgholiday_admin_header.tpl' }>

<div class="wgholiday-list-groups">
    <h3><{$smarty.const._AM_WGHOLIDAY_PERM_LIST_ADMINS}></h3>
    <p>
        <{$smarty.const._AM_WGHOLIDAY_PERM_LIST_ADMINS_DESC1}><br>
        <{$smarty.const._AM_WGHOLIDAY_PERM_LIST_ADMINS_DESC2}>
    </p>
    <ul style="margin-left:20px">
        <{foreach item=group from=$groups_module_admins}>
        <li><{$group|default:false}></li>
        <{/foreach}>
    </ul>
</div>
<div class="spacer"><{$form|default:false}></div>

<{include file='db:wgholiday_admin_footer.tpl' }>
