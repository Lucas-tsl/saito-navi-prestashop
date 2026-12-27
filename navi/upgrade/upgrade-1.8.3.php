<?php
/**
 * 1.8.3 : les cookies de consentement sont lus par le navigateur. Vide les
 * gabarits compilés et, par le hook actionClearCompileCache, les pages de
 * Saito Cache : une ancienne copie garderait le choix d'un autre visiteur.
 */
if (!defined('_PS_VERSION_')) {
    exit;
}

/**
 * @param Navi $module
 *
 * @return bool
 */
function upgrade_module_1_8_3($module)
{
    Tools::clearSmartyCache();

    return true;
}
