<?php
/**
 * 1.8.2 : le menu Saito reste ouvert sur la configuration du module
 * (hook actionAdminMenuTabsModifier), logo aligné sur les icônes natives.
 */
if (!defined('_PS_VERSION_')) {
    exit;
}

/**
 * @param Navi $module
 *
 * @return bool
 */
function upgrade_module_1_8_2($module)
{
    return $module->installSaitoMenu();
}
