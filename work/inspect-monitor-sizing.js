async (page) => {
    const data=await page.evaluate(()=>{
        const selectors=['.dataTables_scrollBody table','.dataTables_scrollBody thead','.dataTables_scrollBody thead tr','.dataTables_scrollBody th','.dataTables_scrollBody th *'];
        return selectors.map(s=>[s,[...document.querySelectorAll(s)].slice(0,5).map(e=>({tag:e.tagName,html:e.outerHTML.slice(0,250),height:e.getBoundingClientRect().height,css:['display','height','minHeight','lineHeight','padding','position'].map(k=>[k,getComputedStyle(e)[k]])}))]);
    });
    return data;
}
