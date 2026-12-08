async (page) => {
    await page.goto('http://solent.test/operations-dashboard?view=classic&ui_locale=en');
    return await page.evaluate(()=>[...document.querySelectorAll('.stageSidebar button')].slice(0,5).map(e=>({label:e.textContent.trim().slice(0,12),svg:[...e.querySelectorAll('svg')].map(s=>({html:s.outerHTML.slice(0,230),parent:s.parentElement.outerHTML.slice(0,190),css:['display','width','height','position','visibility'].map(k=>[k,getComputedStyle(s)[k]]),rect:{w:s.getBoundingClientRect().width,h:s.getBoundingClientRect().height}}))})));
}
