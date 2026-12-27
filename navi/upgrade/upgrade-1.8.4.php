<?php
/**
 * 1.8.4 : l'adresse du logo pré-remplie à l'installation était écrite sans
 * « / » après le domaine (https://exemple.comimg/logo.png). Corrige la valeur
 * enregistrée ; une adresse saisie à la main n'est pas modifiée.
 */
if (!defined('_PS_VERSION_')) {
    exit;
}

/**
 * @param Navi $module
 *
 * @return bool
 */
function upgrade_module_1_8_4($module)
{
    $db = Db::getInstance();
    $fixes = [];
    foreach ($db->executeS('SELECT domain, domain_ssl, physical_uri FROM ' . _DB_PREFIX_ . 'shop_url') ?: [] as $url) {
        foreach (['http://' . $url['domain'], 'https://' . $url['domain_ssl']] as $base) {
            $fixes[$base . 'img/'] = $base . $url['physical_uri'] . 'img/';
        }
    }

    $rows = $db->executeS('SELECT id_configuration, value FROM ' . _DB_PREFIX_ . "configuration WHERE name = 'NAVI_COOKIE_LOGO_URL'") ?: [];
    foreach ($rows as $row) {
        foreach ($fixes as $wrong => $right) {
            if (strpos((string) $row['value'], $wrong) === 0) {
                $value = $right . substr($row['value'], strlen($wrong));
                $db->update('configuration', ['value' => pSQL($value)], 'id_configuration = ' . (int) $row['id_configuration']);
                break;
            }
        }
    }
    Configuration::loadConfiguration();
    // Vide aussi les pages de Saito Cache (hook actionClearCompileCache).
    Tools::clearSmartyCache();

    return true;
}
