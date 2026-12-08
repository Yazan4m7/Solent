async (page) => {
    return await page.evaluate(()=>({url:location.pathname+location.search, rows:[...document.querySelectorAll('tbody tr')].filter(e=>e.getBoundingClientRect().width).slice(0,3).map(e=>({tag:e.tagName,attrs:[...e.attributes].map(a=>[a.name,a.value]),cells:[...e.querySelectorAll('td')].map(t=>[...t.attributes].map(a=>[a.name,a.value]))})),modals:document.querySelectorAll('.modal').length,opened:document.querySelectorAll('.modal.show').length,buttons:[...document.querySelectorAll('.innerBtn[aria-selected=true]')].map(e=>e.getAttribute('id'))}));
}
