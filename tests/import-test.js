const fs=require('fs'),assert=require('assert');
const code=fs.readFileSync(__dirname+'/../assets/admin.js','utf8');
const section=code.slice(code.indexOf('function matchSubject'),code.indexOf('function selected()'));
const matchSubject=new Function(section+';return matchSubject')();
const subjects=[{id:'nep',name:'Engineering Graphics'},{id:'cbcs',name:'ENGINEERING GRAPHICS'}];
assert.equal(matchSubject(subjects,' ENGINEERING GRAPHICS ').id,'cbcs');
assert.equal(matchSubject(subjects,'Engineering Graphics').id,'nep');
assert.equal(matchSubject(subjects,'other'),undefined);
if(process.argv[2]){
 const d=JSON.parse(fs.readFileSync(process.argv[2],'utf8'));
 for(const r of d.offerings)assert.equal(matchSubject(d.subjects,d.subjects.find(s=>s.id===r.subject).name).id,r.subject);
 console.log(d.offerings.length+' title identities preserved');
}
