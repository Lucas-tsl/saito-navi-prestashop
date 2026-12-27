const { test, expect } = require('@playwright/test');
const { productUrl, PRODUCT_IN_STOCK } = require('../fixtures');

test.describe('Consentement cookies', () => {
    test('enregistrer ses préférences ferme entièrement le bouton flottant', async ({ page }) => {
        await page.goto(productUrl(PRODUCT_IN_STOCK));

        const prefsBtn = page.locator('#navi-cookie-btn-prefs');
        if ((await prefsBtn.count()) === 0) {
            test.skip(true, 'bannière cookie déjà répondue sur cet environnement (cookie déjà posé)');
        }

        await prefsBtn.click();
        await expect(page.locator('#navi-fab')).toHaveAttribute('data-detail', 'cookie-consent');

        await page.click('#navi-cookie-btn-save-prefs');
        await expect(page.locator('#navi-fab')).toHaveAttribute('data-state', 'closed');
    });

    // 1.8.3 : une page mise en cache transmettait le consentement d'un
    // visiteur aux suivants. On rejoue à l'un la page servie à l'autre.
    const accepted = ['all', 'version', 'stats', 'mkt'].map((name) => ({ name: 'navi_consent_' + name, value: '1' }));
    const consentDefault = (page) => page.evaluate(() => Array.from(window.dataLayer.find((e) => e[0] === 'consent' && e[1] === 'default'))[2]);

    for (const [title, first, second] of [
        ["la page d'un visiteur ayant accepté ne donne pas son consentement à un nouveau visiteur", accepted, []],
        ["la page d'un nouveau visiteur respecte le choix d'un visiteur ayant accepté", [], accepted],
    ]) {
        test(title, async ({ browser, baseURL }) => {
            const withUrl = (cookies) => cookies.map((c) => ({ ...c, url: baseURL }));
            const a = await browser.newContext({ baseURL });
            await a.addCookies(withUrl(first));
            const cached = await (await (await a.newPage()).goto(productUrl(PRODUCT_IN_STOCK))).text();

            const b = await browser.newContext({ baseURL });
            await b.addCookies(withUrl(second));
            const page = await b.newPage();
            await page.route((url) => url.href.includes('id_product=' + PRODUCT_IN_STOCK), (route) => route.fulfill({ body: cached, contentType: 'text/html; charset=utf-8' }));
            await page.goto(productUrl(PRODUCT_IN_STOCK));

            const hasChoice = second.length > 0;
            const status = hasChoice ? 'granted' : 'denied';
            expect(await consentDefault(page)).toMatchObject({ ad_storage: status, ad_user_data: status, ad_personalization: status, analytics_storage: status });
            await expect(page.locator('#navi-cookie-banner')).toBeVisible({ visible: !hasChoice });
            await expect(page.locator('#navi-chk-stats')).toBeChecked({ checked: hasChoice });
            await expect(page.locator('#navi-chk-mkt')).toBeChecked({ checked: hasChoice });
            await a.close();
            await b.close();
        });
    }
});
