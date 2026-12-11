<?php
if (!defined('_PS_VERSION_')) {
    exit;
}

/**
 * Menu Saito du back-office (Personnaliser > Saito), commun aux modules
 * Saito : tableau de bord, Saito Navi, documentation.
 */
function upgrade_module_1_8_0($module)
{
    return $module->installSaitoMenu();
}
