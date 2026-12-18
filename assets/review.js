// Private-page layout checks. The embedded document uses its own normal WordPress request.
(()=>{
 if(window.self!==window.top || !window.CHUB_REVIEW)return;
 const root=document.querySelector('.chub-root');
 if(!root)return;
 const box=document.createElement('details');
 box.className='chub-check';
 box.innerHTML='<summary>Administrator layout check</summary><label>Viewport width <select></select></label> <output aria-live="polite"></output><div style="overflow:auto;max-width:100%"></div>';
 const select=box.querySelector('select'),result=box.querySelector('output');
 select.add(new Option('Current window',''));
 for(const width of [320,360,375,390,414,480,768,1024,1280,1366,1440,1920])select.add(new Option(width+' px',width));
 select.onchange=()=>{
  const host=box.querySelector('div');host.replaceChildren();result.textContent='';
  if(!select.value)return;
  const frame=document.createElement('iframe');
  frame.title='Private preview at '+select.value+' pixels';
  frame.style.cssText='display:block;border:0;max-width:none!important;width:'+select.value+'px!important;height:840px';
  frame.onload=()=>{
   const doc=frame.contentDocument;
   if(!doc||!doc.querySelector('.chub-root')){result.textContent='Preview unavailable';return;}
   const report=()=>{
    const el=doc.documentElement;
    result.textContent='Viewport '+el.clientWidth+' px · Document '+el.scrollWidth+' px · '+(el.scrollWidth>el.clientWidth?'Overflow':'Fits');
   };
   new ResizeObserver(report).observe(doc.body);
   new MutationObserver(report).observe(doc.body,{childList:true,subtree:true});
   report();
  };
  frame.src=location.href;host.append(frame);
 };
 root.before(box);
})();
