<?php
/**
 * Saito > Saito Navi : ouvre la configuration du module.
 */

if (!defined('_PS_VERSION_')) {
    exit;
}

class AdminSaitoNaviController extends ModuleAdminController
{
    public function initContent()
    {
        Tools::redirectAdmin($this->context->link->getAdminLink('AdminModules', true, [], ['configure' => 'navi']));
    }
}
