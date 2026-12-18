/* Shared field order and legacy visibility defaults. */
(function(){
 'use strict';
 const fields={
  code:['Subject code','showCode'],category:['Category','showCategory'],
  l:['Lecture hours (L)','showHours'],t:['Tutorial hours (T)','showHours'],
  p:['Practical hours (P)','showHours'],hours:['Total hours','showHours'],
  credits:['Credits','showCredits'],duration:['Exam duration','showMarks'],
  ie:['Internal examination (IE)','showMarks'],ee:['External examination (EE)','showMarks'],
  cia:['CIA','showMarks'],practical:['Practical / Viva','showMarks'],
  marks:['Total marks','showMarks'],load:['Department load','showLoad'],
  custom:['Custom fields and effective year','showCustom'],
  resources:['Subject resource links','showResources'],
  details:['Details column (table only)','showTableDetails']
 };
 const devices=['desktop','mobile'];
 function resolve(settings,device){
  const result={...settings};
  for(const [key,[,legacy]] of Object.entries(fields)){
   const value=settings[device+'_'+key]??settings[legacy]??!['details','load'].includes(key);
   result['visible_'+key]=value;
   if(!['showHours','showMarks'].includes(legacy)||key==='marks')result[legacy]=value;
  }
  return result;
 }
 window.CHUB_COLUMNS={fields,devices,resolve};
})();
