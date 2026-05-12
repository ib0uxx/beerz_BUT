import { test, expect } from "@playwright/test";

test("[T63] Connexion avec identifiants valides", async ({ page }) => {
    await page.goto("https://dev.lebeaugeste.cognivance.io");

    await page.fill("#username", "user");
    await page.fill("#password", "Toto1234");
    await page.locator('[type="submit"]').click();
    await expect(page).toHaveURL(/.*dashboard.*/);
});
