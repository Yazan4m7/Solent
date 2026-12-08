async (page) => {
    await page.goto('http://solent.test/home?ui_locale=ar');
    const read = () => page.locator('.solent-sidebar-account .solent-language-switcher').evaluate(e => ({href:e.getAttribute('href'),html:e.outerHTML.replace(/<svg[\s\S]*?<\/svg>/g,'[icon]'),lang:document.documentElement.lang}));
    const before = await read();
    await page.locator('.solent-sidebar-profile').click();
    const opened = await read();
    const res=await page.request.get('http://solent.test/home');
    const source=(await res.text()).match(/<a href="[^"]*" class="solent-language-switcher[^>]*>[\s\S]*?<\/a>/)?.[0];
    return {before,opened,source};
}
