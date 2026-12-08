/* Read-only controls in an already authenticated local solent.test session. */
async (page) => {
    if (new URL(page.url()).hostname !== 'solent.test') throw new Error('Local Solent only');
    const checks = [];
    await page.goto('http://solent.test/delivery-schedule');
    await page.setViewportSize({ width: 390, height: 844 });
    await page.locator('#datatable_length select').selectOption('10');
    let info = await page.locator('#datatable_info').innerText();
    if (!/10/.test(info) || !/33/.test(info)) throw new Error('Delivery page size');
    await page.locator('#datatable_next').click();
    info = await page.locator('#datatable_info').innerText();
    if (!/11/.test(info) || !/20/.test(info)) throw new Error('Delivery pagination');
    await page.locator('#datatable_filter input').fill('Demo Dental Clinic 28');
    const search = await page.locator('#datatable_info').innerText();
    if (!(await page.locator('#datatable tbody').innerText()).includes('Demo Dental Clinic 28')) throw new Error('Delivery search');
    await page.locator('#datatable_filter input').fill('');
    checks.push({ check: 'delivery-length-pagination-search', info, search });
    await page.locator('.solent-mobile-sidebar-toggle').click();
    await page.locator('html.nav-open').waitFor();
    await page.locator('a[href="#sidebarReports"]').click();
    await page.locator('#sidebarReports.show').waitFor();
    await page.screenshot({ animations: 'disabled', path: 'output/playwright/auth-drawer-390.png' });
    await page.locator('.solent-sidebar-close').click();
    await page.locator('html:not(.nav-open)').waitFor();
    checks.push({ check: 'mobile-drawer-submenu-close', passed: true });
    await page.locator('.solent-quick-nav a[href="http://solent.test/cases"]:visible').click();
    await page.waitForURL(url => url.pathname === '/cases');
    let box;
    for (const width of [360, 390, 430]) {
        await page.setViewportSize({ width, height: 844 });
        await page.locator('#dropdownMenuButton').click();
        await page.locator('.cases-columns-menu').waitFor({ state: 'visible' });
        box = await page.locator('.cases-columns-menu').boundingBox();
        if (!box || box.x < 0 || box.x + box.width > width + 1) throw new Error('Cases columns menu');
        await page.locator('#dropdownMenuButton').click();
        checks.push({ check: 'rtl-case-columns-menu', width, box });
    }
    const picker = page.locator('.bootstrap-select button.dropdown-toggle').first();
    await picker.click();
    await page.locator('.bootstrap-select.show .dropdown-menu.show').first().waitFor();
    await picker.click();
    checks.push({ check: 'quick-navigation-columns-selectpicker', passed: true });
    await page.goto('http://solent.test/new-case');
    // Close the development toolbar through its UI: it overlays mobile modal footers.
    if (await page.locator('.phpdebugbar-close-btn').isVisible()) await page.locator('.phpdebugbar-close-btn').click();
    for (const width of [360, 390, 430, 1440]) {
        await page.setViewportSize({ width, height: width === 1440 ? 1000 : 844 });
        await page.locator('[data-target="#unitsDialog"]').first().click();
        await page.locator('#unitsDialog.show').waitFor();
        await page.screenshot({ animations: 'disabled', path: `output/playwright/auth-units-dialog-${width}.png` });
        box = await page.locator('#unitsDialog .modal-content').boundingBox();
        if (!box || box.x < 0 || box.x + box.width > width + 1 || box.y < 0 || box.height > (width === 1440 ? 1000 : 844)) throw new Error(`Units dialog outside viewport at ${width}`);
        await page.locator('#unitsDialog [data-dismiss="modal"]').first().click();
        await page.locator('#unitsDialog').waitFor({ state: 'hidden' });
        checks.push({ check: 'units-dialog-open-fit-close', width, box });
    }
    return checks;
}
