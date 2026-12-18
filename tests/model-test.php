<?php
// Lightweight model test without a WordPress installation. No DB integration is implied.
define('ABSPATH',__DIR__);function sanitize_key($s){return preg_replace('/[^a-z0-9_-]/','',strtolower($s));}function sanitize_text_field($s){return trim(strip_tags($s));}function esc_url_raw($s,$p=[]){return preg_match('~^https?://~',$s)?$s:'';}function sanitize_hex_color($s){return preg_match('/^#[0-9a-f]{6}$/i',$s)?$s:null;}
require __DIR__.'/../includes/model.php';require __DIR__.'/../includes/migration.php';
function ok($v,$message){if(!$v)throw new Exception($message);echo "PASS $message\n";}
$d=json_decode(file_get_contents(__DIR__.'/../examples/demo.json'),true);$v=chub_validate($d);ok(count($v['programmes'])===1,'No duplicate default programme');ok(count($v['offerings'])===6,'Six offerings validated');ok(array_sum(array_column($v['offerings'],'credits'))===22.0,'22 credits');ok(array_sum(array_column($v['offerings'],'marks'))===780.0,'780 marks');ok($v['offerings'][0]['status']==='draft','Draft preserved');$d['offerings'][0]['subject']='missing';try{chub_validate($d);throw new RuntimeException('Expected validation error');}catch(Exception $e){ok(strpos($e->getMessage(),'Unknown subject')!==false,'Invalid subject rejected');}
if(class_exists('DOMDocument')){$h='<table><tr><td>Category</td><td>Code</td><td>Title</td></tr><tr><td>PCC</td><td>25CAMJ205</td><td><a href="https://example.org/dbms.pdf">Database Management Systems</a></td><td>3</td><td>0</td><td>2</td><td>5</td><td>4</td><td>15</td><td>40</td><td>60</td><td>30</td><td>20</td><td>150</td></tr></table>';$r=chub_parse_legacy($h,'nep2');ok(count($r['rows'])===1&&$r['rows'][0]['credits']===4.0&&$r['rows'][0]['resources'][0]['url']==='https://example.org/dbms.pdf','NEP migration fixture');}else echo "SKIP DOM migration fixture (extension absent)\n";

$v['semesterNotes'][]=['scheme'=>'sample','department'=>'studio','resources'=>[],'semester'=>3,'text'=>'review only'];
$public=chub_view_data($v);
ok(!$public['offerings'] && !$public['subjects'] && !$public['semesterNotes'] && !$public['schemes'],'Draft-only content excluded');
ok(!isset($public['settings']['targetPage']) && !isset($public['settings']['redirects']),'No redirect configuration');
ok(count(chub_view_data($v,true)['offerings'])===6,'Private review includes drafts');
$v['offerings'][0]['status']='published';
ok(count(chub_view_data($v)['offerings'])===1,'Mixed workspace excludes drafts');

$v['schemes'][0]['id']='nep';$v['offerings'][0]['scheme']='nep';$v['semesterNotes'][0]['scheme']='nep';
$v['semesterNotes'][0]['semester']=1;
$v['semesterNotes'][0]['text']='Three-week induction programme. Shared 1/2 courses are shown under their source table. Confirm semester allocation with the department.';
$v['semesterNotes'][0]['resources']=[['url'=>'https://vsitr.ac.in/wp-content/uploads/2026/07/Paper-Format-NEP.pdf'],['url'=>'https://example.org/other.pdf']];
$v['offerings'][0]['semester']=1;
foreach([false,true] as $review){
 $note=chub_view_data($v,$review)['semesterNotes'][0];
 ok($note['text']==='' && count($note['resources'])===1 && $note['resources'][0]['url']==='https://example.org/other.pdf','Student and preview note cleanup');
}
ok(count($v['semesterNotes'][0]['resources'])===2,'Original admin resources retained');
$settings=chub_settings(['desktop_ie'=>false,'mobile_ie'=>true,'desktop_unknown'=>true,'mobile_t'=>'false']);
ok($settings['desktop_ie']===false && $settings['mobile_ie']===true && !isset($settings['desktop_unknown']) && !isset($settings['mobile_t']),'Allow only recognized device visibility booleans');
