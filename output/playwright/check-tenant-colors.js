async (page) => {
  await page.goto('http://127.0.0.1:8991/tenant-colors');
  const results=[];
  for(const dir of ['ltr','rtl']) {
    await page.evaluate(dir=>document.documentElement.dir=dir,dir);
    for(const width of [360,390,430,768,1440]) {
      await page.setViewportSize({width,height:950});
      await page.waitForTimeout(700);
      const result=await page.evaluate(()=>({width:innerWidth,dir:document.documentElement.dir,overflow:document.documentElement.scrollWidth>innerWidth+1,
        fields:[...document.querySelectorAll('[data-color-picker],[data-color-hex],.tenant-colors-actions .btn')].map(e=>({height:e.getBoundingClientRect().height,width:e.getBoundingClientRect().width,font:getComputedStyle(e).fontSize}))}));
      if(result.overflow||result.fields.some(e=>e.height<44)) throw new Error(JSON.stringify(result));
      results.push(result);
      if([390,1440].includes(width)) await page.screenshot({path:`output/playwright/tenant-colors-${dir}-${width}.png`,animations:'disabled'});
    }
  }
  await page.locator('#primary_color').fill('#125678');
  const picker=page.locator('[data-color-field]').first().locator('[data-color-picker]');
  if(await picker.inputValue()!=='#125678') throw new Error('Hex picker sync failed');
  let preview=await page.locator('.tenant-color-preview__button').evaluate(e=>getComputedStyle(e).backgroundColor);
  if(preview!=='rgb(18, 86, 120)') throw new Error('Preview failed: '+preview);
  await page.locator('[data-colors-enabled]').uncheck();
  preview=await page.locator('.tenant-color-preview__button').evaluate(e=>getComputedStyle(e).backgroundColor);
  if(preview!=='rgb(105, 99, 85)') throw new Error('Default preview failed');
  await page.locator('[data-colors-enabled]').check();
  const form=await page.locator('[data-tenant-colors]').evaluate(e=>({valid:e.checkValidity(),fields:[...new FormData(e).entries()]}));
  if(!form.valid||!form.fields.some(([k,v])=>k==='primary_color'&&v==='#125678')) throw new Error('Form invalid');
  await page.goto('http://127.0.0.1:8991/tenant-color-probe');
  const applied=await page.evaluate(()=>({accent:getComputedStyle(document.documentElement).getPropertyValue('--accent').trim(),background:getComputedStyle(document.documentElement).getPropertyValue('--surface-raised').trim()}));
  if(applied.accent!=='#125678'||applied.background!=='#edf5fa') throw new Error('Tenant theme not applied');
  await page.goto('http://127.0.0.1:8991/operations-dashboard');
  const shared=await page.evaluate(()=>getComputedStyle(document.documentElement).getPropertyValue('--accent').trim());
  if(shared!=='#696355') throw new Error('Shared theme changed');
  return {results,applied,shared,checks:['picker and hex sync','live preview','default toggle','form fields','tenant CSS precedence','shared default unchanged']};
}
