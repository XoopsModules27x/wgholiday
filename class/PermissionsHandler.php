<?php

namespace XoopsModules\Wgholiday;

/*
 You may not change or alter any portion of this comment or credits
 of supporting developers from this source code or any supporting source code
 which is considered copyrighted (c) material of the original comment or credit authors.

 This program is distributed in the hope that it will be useful,
 but WITHOUT ANY WARRANTY; without even the implied warranty of
 MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.
*/

defined('XOOPS_ROOT_PATH') || exit('Restricted access');

/**
 * wgHoliday module for xoops
 *
 * @copyright      module for xoops
 * @license        GPL 2.0 or later
 * @package        wgholiday
 * @author         Wedega - Email:<webmaster@wedega.com> - Website:<https://wedega.com>
 */

use XoopsModules\Wgholiday;
use XoopsModule;


/**
 * Class Object Handler Permissions
 */
class PermissionsHandler extends \XoopsPersistableObjectHandler
{
    /**
     * Constructor
     *
     * @param \XoopsDatabase $db
     */
    public function __construct(\XoopsDatabase $db)
    {
        parent::__construct($db);
    }

    /******************************************
     * Global permissions
    /*******************************************/

    /**
     * @private function getPermGlobal
     * returns right for given perm
     * @param $constantPerm
     * @return bool
     */
    private function getPermGlobal($constantPerm): bool
    {
        global $xoopsUser;

        $moduleDirName = \basename(\dirname(__DIR__));
        $mid = XoopsModule::getByDirname($moduleDirName)->mid();
        $currentuid = 0;
        if (isset($xoopsUser) && \is_object($xoopsUser)) {
            if ($xoopsUser->isAdmin($mid)) {
                return true;
            }
            $currentuid = $xoopsUser->uid();
        }
        $grouppermHandler = \xoops_getHandler('groupperm');

        $memberHandler = \xoops_getHandler('member');
        if (0 === $currentuid) {
            $my_group_ids = [\XOOPS_GROUP_ANONYMOUS];
        } else {
            $my_group_ids = $memberHandler->getGroupsByUser($currentuid);
        }
        return $grouppermHandler->checkRight('wgholiday_global', $constantPerm, $my_group_ids, $mid);

    }

    /**
     * @public function permGlobalApprove
     * returns right for global approve
     *
     * @return bool
     */
    /*public function getPermGlobalApprove()
    {
        return $this->getPermGlobal(Constants::PERM_GLOBAL_APPROVE);
    }*/

    /**
     * @public function permGlobalSubmit
     * returns right for global submit
     *
     * @return bool
     */
    public function getPermGlobalSubmit(): bool
    {
        return $this->getPermGlobal(Constants::PERM_GLOBAL_SUBMIT);
    }

    /**
     * @public function getPermGlobalEditAll
     * returns right for global edit all events
     *
     * @return bool
     */
    public function getPermGlobalEditAll(): bool
    {
        return $this->getPermGlobal(Constants::PERM_GLOBAL_EDIT_ALL);
    }

    /**
     * @public function getPermGlobalEditOwn
     * returns right for global edit own events
     *
     * @return bool
     */
    public function getPermGlobalEditOwn(): bool
    {
        return $this->getPermGlobal(Constants::PERM_GLOBAL_EDIT_OWN);
    }

    /**
     * @public function permGlobalView
     * returns right for global view
     *
     * @return bool
     */
    public function getPermGlobalView(): bool
    {
        return $this->getPermGlobal(Constants::PERM_GLOBAL_VIEW);
    }


    /**
     * get perms for current user to view event
     *
     * @param  int $evId
     * @param  int $evSubmitter
     * @return bool
     */
    public function permEventEdit(int $evId = 0, int $evSubmitter = 0): bool
    {
        global $xoopsUser;

        if ($this->getPermGlobalEditAll()) {
            return true;
        } else {
            if (isset($xoopsUser) && \is_object($xoopsUser)) {
                $mid = XoopsModule::getByDirname('wgholiday')->mid();
                if ($xoopsUser->isAdmin($mid)) {
                    return true;
                }
                $currentuid = $xoopsUser->uid();
                if ($this->getPermGlobalEditOwn() && $currentuid == $evSubmitter) {
                    return true;
                }
            }
        }

        return false;
    }

    /**
     * get perms for current user to view event
     *
     * @param  int $evId
     * @return bool
     */
    public function permEventView(int $evId): bool
    {
        global $xoopsUser, $xoopsModule;

        $currentuid = 0;
        $grouppermHandler = \xoops_getHandler('groupperm');
        $moduleHandler    = \xoops_getHandler('module');
        $module           = $moduleHandler->getByDirname('wgholiday');
        $mid = $module ? $module->getVar('mid') : 0;
        $memberHandler    = \xoops_getHandler('member');
        if (isset($xoopsUser) && \is_object($xoopsUser)) {
            if ($xoopsUser->isAdmin($mid)) {
                return true;
            }
            $currentuid = $xoopsUser->uid();
        }
        if (0 === $currentuid) {
            $my_group_ids = [\XOOPS_GROUP_ANONYMOUS];
        } else {
            $my_group_ids = $memberHandler->getGroupsByUser($currentuid);
        }

        return $grouppermHandler->checkRight('wgholiday_eventview', $evId, $my_group_ids, $mid);
    }

}
