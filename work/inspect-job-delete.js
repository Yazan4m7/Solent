async (page) => {
    await page.setViewportSize({width:1440,height:1000});
    await page.locator('#addJobBtn').click();
    return await page.evaluate(()=>[...document.querySelectorAll('.cc-job-block')].map(e=>{
        const rect=x=>{const r=x.getBoundingClientRect();return {x:r.x,y:r.y,width:r.width,height:r.height,right:r.right}};
        const a=e.querySelector('.cc-job-actions'),b=a.querySelector('button'),s=getComputedStyle(e);
        return {row:rect(e),grid:s.gridTemplateColumns,gap:s.gap,actions:{...rect(a),position:getComputedStyle(a).position,gridColumn:getComputedStyle(a).gridColumn},button:{...rect(b),position:getComputedStyle(b).position},parent:rect(e.parentElement)};
    }));
}
