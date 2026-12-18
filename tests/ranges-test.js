const fs=require('fs'),assert=require('assert');
const js=fs.readFileSync(__dirname+'/../assets/public.js','utf8');
const range=new Function(js.slice(js.indexOf('function semesterRange'),js.indexOf('state.range=semesterRange'))+';return semesterRange')();
for(const [key,values] of Object.entries({'1-2':[1,2],'3-4':[3,4],'5-8':[5,6,7,8],'1-99999':[],'':[]}))assert.deepEqual(range(key),values);
