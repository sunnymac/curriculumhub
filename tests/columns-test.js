const fs=require('fs'),assert=require('assert');
global.window={};require('../assets/columns.js');
const {fields,resolve}=window.CHUB_COLUMNS;
const js=fs.readFileSync(__dirname+'/../assets/public.js','utf8');
const fn=new Function('s','d','state','E','num','safe','labels','roleNames','name','resource','rows',js.slice(js.indexOf('function meta('),js.indexOf('function render('))+';return [table(rows),cards(rows)]');
const row={id:'one',role:'core',code:'CODE-A',category:'CAT-A',resources:[{type:'syllabus',url:'resource.pdf'}],custom:{year:'YEAR-A'}};
const keys=Object.keys(fields),labels={};
for(const k of keys){labels[k]='LABEL-'+k+'!';if(!(k in row))row[k]='VAL-'+k+'!'}
const d={fields:[{visible:true,id:'year',name:'Effective year'}]};
const render=(config,device)=>fn(resolve(config,device),d,{open:new Set(),range:[]},String,String,String,labels,{},()=>'Subject',x=>x.url,[row]);
for(const device of ['desktop','mobile']){
 const other=device==='desktop'?'mobile':'desktop';
 for(const k of keys){
  const options={[device+'_'+k]:false,[other+'_'+k]:true};
  const marker=({code:'CODE-A',category:'CAT-A',resources:'resource.pdf',custom:'YEAR-A',details:'data-detail='})[k]||'VAL-'+k+'!';
  const a=render(options,device),b=render(options,other);
  assert(!a.join('').includes(marker),device+' hide '+k);
  assert(b[0].includes(marker),other+' table '+k);
  if(k!=='details')assert(b[1].includes(marker),other+' cards '+k);
 }
}
assert(!resolve({},'desktop').showTableDetails);
assert(!resolve({showMarks:false},'mobile').visible_ie);
assert(resolve({showMarks:false,mobile_ie:true},'mobile').visible_ie);
console.log('PASS independent desktop and mobile fields, tables, cards and legacy settings');
