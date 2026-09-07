import { test, expect } from '@playwright/test';

test('desktop and mobile workspace: login, navigation and documents', async ({ page }) => {
    const errors = [];
    page.on('pageerror', error => errors.push(error.message));
    await page.setViewportSize({ width: 1440, height: 1000 });
    await page.goto('/login');
    await expect(page).toHaveTitle(/ALF SAHEL MANAGEMENT/);
    await page.locator('#password').fill('AlfSahel@2026');
    await page.getByRole('button', { name: 'Afficher le mot de passe' }).click();
    await expect(page.locator('#password')).toHaveAttribute('type', 'text');
    await page.getByRole('button', { name: 'Masquer le mot de passe' }).click();
    await page.screenshot({ path: 'storage/app/login-desktop.png', fullPage: true });
    await page.locator('#matricule').fill('900001');
    await page.getByRole('button', { name: 'Se connecter', exact: true }).click();
    await expect(page).toHaveURL(/\/home$/);
    await expect(page.getByRole('heading', { name: /Bonjour, Walid/ })).toBeVisible();
    await page.screenshot({ path: 'storage/app/home-desktop.png', fullPage: true });
    for (const path of ['/files', '/demandes', '/Permissions_Absence', '/notedefrais', '/Annuaire', '/Annuaire/administration_RH', '/AbsDeclaration', '/files/department/administration_RH']) {
        const response = await page.goto(path);
        expect(response.status(), path).toBe(200);
        await page.waitForTimeout(350);
    }
    await page.goto('/home');
    await page.locator('.recent-item').first().click();
    await expect(page.getByRole('link', { name: 'Télécharger' })).toBeVisible();
    await page.setViewportSize({ width: 390, height: 844 });
    await page.goto('/home');
    await page.screenshot({ path: 'storage/app/home-mobile.png', fullPage: true });
    expect(await page.evaluate(() => document.documentElement.scrollWidth <= window.innerWidth)).toBe(true);
    await page.getByRole('button', { name: 'Ouvrir le menu' }).click();
    await expect(page.locator('#offcanvasNavbar')).toBeVisible();
    await page.getByRole('button', { name: 'Fermer', exact: true }).click();
    await page.locator('.profile-trigger').click();
    await page.getByRole('button', { name: 'Se déconnecter' }).click();
    await page.goto('/login');
    await page.screenshot({ path: 'storage/app/login-mobile.png', fullPage: true });
    expect(await page.evaluate(() => document.documentElement.scrollWidth <= window.innerWidth)).toBe(true);
    expect(errors).toEqual([]);
});
