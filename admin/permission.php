<?php

declare(strict_types=1);

/*
 You may not change or alter any portion of this comment or credits
 of supporting developers from this source code or any supporting source code
 which is considered copyrighted (c) material of the original comment or credit authors.

 This program is distributed in the hope that it will be useful,
 but WITHOUT ANY WARRANTY; without even the implied warranty of
 MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.
*/

/**
 * wgFileManager module for xoops
 *
 * @copyright    2021 XOOPS Project (https://xoops.org)
 * @license      GPL 2.0 or later
 * @package      wgfilemanager
 * @author       Goffy - Wedega - Email:webmaster@wedega.com - Website:https://xoops.wedega.com
 */

use Xmf\Request;
use XoopsModules\Wgholiday;
use XoopsModules\Wgholiday\Constants;

require_once __DIR__ . '/header.php';

// get list of all module admins
$moduleId = $GLOBALS['xoopsModule']->mid();

$permHandler  = xoops_getHandler('groupperm');
$groupHandler = xoops_getHandler('group');

$criteria = new CriteriaCompo();
$criteria->add(new Criteria('gperm_name', 'module_admin'));
$criteria->add(new Criteria('gperm_modid', 1));
$criteria->add(new Criteria('gperm_itemid', $moduleId));

$permissions = $permHandler->getObjects($criteria);

$adminGroups = [];
foreach ($permissions as $permission) {
    $groupId = (int)$permission->getVar('gperm_groupid');
    $group = $groupHandler->get($groupId);
    if ($group) {
        $adminGroups[$groupId] = $group->getVar('name');
    }
}
$GLOBALS['xoopsTpl']->assign('groups_module_admins', $adminGroups);

$isSystemAdmin = \is_object($GLOBALS['xoopsUser']) && \in_array(1, $GLOBALS['xoopsUser']->getGroups());
if (!$isSystemAdmin) {
    \redirect_header('index.php', 3, \_NOPERM);
}
// Template Index
$templateMain = 'wgholiday_admin_permission.tpl';
$GLOBALS['xoTheme']->addStylesheet($style, null);

$GLOBALS['xoopsTpl']->assign('navigation', $adminObject->renderNavigation('permission.php'));

$op      = Request::getCmd('op', 'global');

// Get Form
require_once \XOOPS_ROOT_PATH . '/class/xoopsform/grouppermform.php';
\xoops_load('XoopsFormLoader');
$permTableForm = new \XoopsSimpleForm('', 'fselperm', 'permission.php', 'post');
$formSelect = new \XoopsFormSelect('', 'op', $op);
$formSelect->setExtra('onchange="document.fselperm.submit()"');
$formSelect->addOption('global', \_AM_WGHOLIDAY_PERM_GLOBAL);
//$formSelect->addOption('approve_directory', \_AM_WGHOLIDAY_PERM_APPROVE . ' ' . _AM_WGHOLIDAY_DIRECTORY);
$formSelect->addOption('event_view', \_AM_WGHOLIDAY_PERM_EVENT_VIEW);

$permTableForm->addElement($formSelect);
$permTableForm->display();
switch ($op) {
    case 'global':
    default:
        $formTitle = \_AM_WGHOLIDAY_PERM_GLOBAL;
        $permName = 'wgholiday_global';
        $permDesc = \_AM_WGHOLIDAY_PERM_GLOBAL_DESC;
        $globalPerms = [Constants::PERM_GLOBAL_SUBMIT => \_AM_WGHOLIDAY_PERM_GLOBAL_SUBMIT,
                        Constants::PERM_GLOBAL_EDIT_ALL => \_AM_WGHOLIDAY_PERM_GLOBAL_EDIT_ALL,
                        Constants::PERM_GLOBAL_EDIT_OWN => \_AM_WGHOLIDAY_PERM_GLOBAL_EDIT_OWN
                        //, Constants::PERM_GLOBAL_VIEW => \_AM_WGHOLIDAY_PERM_GLOBAL_VIEW
                        ];
        break;
    /*case 'approve_directory':
        $formTitle = \_AM_WGHOLIDAY_PERM_APPROVE;
        $permName = 'wgfilemanager_approve_directory';
        $permDesc = \_AM_WGHOLIDAY_PERM_APPROVE_DESC . ' ' . _AM_WGHOLIDAY_DIRECTORY;
        $handler = $helper->getHandler('directory');
        break;*/
    case 'event_view':
        $formTitle    = \_AM_WGHOLIDAY_PERM_EVENT_VIEW;
        $permName     = 'wgholiday_eventview';
        $permDesc     = '';
        $eventHandler = $helper->getHandler('Events');
        break;
}

$permform = new \XoopsGroupPermForm($formTitle, $moduleId, $permName, $permDesc, 'admin/permission.php');
$permFound = false;
if ($op === 'global') {
    foreach ($globalPerms as $gPermId => $gPermName) {
        $permform->addItem($gPermId, $gPermName);
    }
    $GLOBALS['xoopsTpl']->assign('form', $permform->render());
    $permFound = true;
}
if ('event_view' === $op) {
    $eventAll = $eventHandler->getAllEvents();
    foreach (\array_keys($eventAll) as $i) {
        $permform->addItem($eventAll[$i]->getVar('id'), $eventAll[$i]->getVar('name'));
    }
    $GLOBALS['xoopsTpl']->assign('form', $permform->render());

    $permFound = true;
}
unset($permform);
if (true !== $permFound) {
    \redirect_header('permission.php', 3, \_AM_WGHOLIDAY_NO_PERMISSIONS_SET);
    exit();
}

require_once __DIR__ . '/footer.php';
