<?php
if (!defined('ABSPATH')) exit;
function chub_defaults(){return [ 'schema'=>1,'revision'=>0,'programmes'=>[], 'departments'=>[], 'schemes'=>[], 'batches'=>[], 'subjects'=>[], 'offerings'=>[], 'fields'=>[], 'semesterNotes'=>[], 'presets'=>[], 'settings'=>['heading'=>'Syllabus & Curriculum','subtitle'=>'Find your academic curriculum and subject syllabus.','layout'=>'auto','primary'=>'#2369a5','radius'=>8,'fontSize'=>15,'showHeading'=>true,'showCode'=>true,'showCredits'=>true,'showMarks'=>true,'showHours'=>true,'showResources'=>true,'showSummary'=>true,'showTableDetails'=>false,'showArchived'=>false,'showLoad'=>false,'showCategory'=>true,'showCustom'=>true,'showSearch'=>true,'showPrint'=>true,'showShare'=>true,'showBatch'=>true,'compact'=>false,'redirects'=>false,'targetPage'=>0] ];}
function chub_activate(){add_option('chub_data',chub_defaults(),'','no'); add_option('chub_history',[],'','no');}
function chub_data(){ $d=get_option('chub_data',chub_defaults()); return array_replace(chub_defaults(),is_array($d)?$d:[]); }
function chub_id($x){return substr(sanitize_key((string)$x),0,80);}
function chub_str($x,$max=300){return substr(sanitize_text_field(is_scalar($x)?(string)$x:''),0,$max);}
function chub_url($x){return is_string($x)?esc_url_raw($x,['http','https']):'';}
function chub_num($x){return $x===''||$x===null||!is_numeric($x)?null:max(0,min(100000,(float)$x));}
function chub_list($x){return is_array($x)?array_slice(array_values($x),0,10000):[];}
function chub_resources($x){$out=[];foreach(chub_list($x) as $r){if(!is_array($r))continue;$u=chub_url($r['url']??'');if($u)$out[]=['label'=>chub_str($r['label']??'Resource',100),'url'=>$u,'type'=>in_array($r['type']??'',['syllabus','paper','lab','manual','exam','other'],true)?$r['type']:'other'];}return array_slice($out,0,30);}
function chub_validate($raw){
 if(!is_array($raw))throw new Exception('Invalid data.'); $d=chub_defaults(); $ids=[];
 foreach(['programmes','departments','schemes','batches','subjects','fields','offerings','semesterNotes','presets'] as $kind){$d[$kind]=[];$seen=[];foreach(chub_list($raw[$kind]??[]) as $r){if(!is_array($r))throw new Exception('Invalid '.$kind.' record.');$id=chub_id($r['id']??'');if(!$id||isset($seen[$id]))throw new Exception('Missing or duplicate ID in '.$kind.': '.$id);$seen[$id]=true;$v=['id'=>$id];
 switch($kind){
 case 'programmes':case 'departments':case 'schemes':case 'batches':case 'subjects':case 'fields':case 'presets': $v['name']=chub_str($r['name']??'');if(!$v['name'])throw new Exception('Name is required in '.$kind);break;}
 if($kind==='departments')$v['programme']=chub_id($r['programme']??'');
 if($kind==='schemes'){$v['year']=chub_str($r['year']??'',40);$v['archived']=!empty($r['archived']);$v['resources']=chub_resources($r['resources']??[]);}
 if($kind==='batches'){$v['scheme']=chub_id($r['scheme']??'');$v['department']=chub_id($r['department']??'');}
 if($kind==='subjects')$v['description']=chub_str($r['description']??'',1500);
 if($kind==='fields'){$v['type']=($r['type']??'')==='number'?'number':'text';$v['scheme']=chub_id($r['scheme']??'');$v['visible']=!empty($r['visible']);}
 if($kind==='offerings'){
 $v['subject']=chub_id($r['subject']??'');$v['scheme']=chub_id($r['scheme']??'');$v['departments']=array_values(array_unique(array_filter(array_map('chub_id',chub_list($r['departments']??[])))));$v['semester']=max(1,min(20,(int)($r['semester']??1)));$v['code']=chub_str($r['code']??'',80);$v['category']=chub_str($r['category']??'',100);$v['group']=chub_str($r['group']??'',100);$v['role']=in_array($r['role']??'',['core','slot','option','conditional','noncredit'],true)?$r['role']:'core';$v['status']=($r['status']??'')==='published'?'published':'draft';$v['order']=max(0,min(100000,(int)($r['order']??0)));$v['notes']=chub_str($r['notes']??'',2000);$v['source']=chub_url($r['source']??'');$v['resources']=chub_resources($r['resources']??[]);$v['custom']=[];foreach((array)($r['custom']??[]) as $k=>$val){$key=chub_id($k);if($key)$v['custom'][$key]=chub_str($val,500);}foreach(['l','t','p','hours','credits','duration','ie','ee','cia','practical','marks','load'] as $k)$v[$k]=chub_num($r[$k]??null);
 if(!$v['departments'])throw new Exception('Select a department for offering '.$id);
 }
 if($kind==='semesterNotes'){$v['scheme']=chub_id($r['scheme']??'');$v['department']=chub_id($r['department']??'');$v['semester']=max(1,min(20,(int)($r['semester']??1)));$v['text']=chub_str($r['text']??'',2000);$v['resources']=chub_resources($r['resources']??[]);$v['credits']=chub_num($r['credits']??null);$v['marks']=chub_num($r['marks']??null);}
 if($kind==='presets')$v['settings']=chub_settings($r['settings']??[]);
 $d[$kind][]=$v;} $ids[$kind]=$seen;}
 foreach($d['departments'] as $r)if(!isset($ids['programmes'][$r['programme']]))throw new Exception('Unknown programme: '.$r['name']);
 foreach($d['offerings'] as $r){if(!isset($ids['subjects'][$r['subject']])||!isset($ids['schemes'][$r['scheme']]))throw new Exception('Unknown subject or scheme: '.$r['id']);foreach($r['departments'] as $id)if(!isset($ids['departments'][$id]))throw new Exception('Unknown department: '.$id);}
 foreach(['batches','semesterNotes','fields'] as $kind)foreach($d[$kind] as $r){if(!empty($r['scheme'])&&!isset($ids['schemes'][$r['scheme']]))throw new Exception('Unknown scheme in '.$kind);if(isset($r['department'])&&$r['department']&&!isset($ids['departments'][$r['department']]))throw new Exception('Unknown department in '.$kind);if($kind!=='fields'&&empty($r['scheme']))throw new Exception('Scheme required in '.$kind);}
 $d['settings']=chub_settings($raw['settings']??[]);return $d;
}
function chub_settings($r){$s=chub_defaults()['settings'];if(!is_array($r))return $s;foreach($s as $k=>$v){if(!array_key_exists($k,$r))continue;if(is_bool($v))$s[$k]=(bool)$r[$k];elseif(is_int($v))$s[$k]=max(0,(int)$r[$k]);else $s[$k]=chub_str($r[$k],500);}
 // Only recognized device fields may be persisted. Older workspaces omit these keys.
 foreach(['desktop','mobile'] as $device){
    foreach(['code','category','l','t','p','hours','credits','duration','ie','ee','cia','practical','marks','load','custom','resources','details'] as $key){
        $field=$device.'_'.$key;
        if(isset($r[$field]) && is_bool($r[$field])) $s[$field]=$r[$field];
    }
 }
 $s['primary']=sanitize_hex_color($s['primary'])?:'#2369a5';$s['radius']=min(24,$s['radius']);$s['fontSize']=max(12,min(22,$s['fontSize']));if(!in_array($s['layout'],['auto','table','list','grid'],true))$s['layout']='auto';return $s;}
function chub_store($raw,$expected){global $wpdb;$old=chub_data();if((int)$old['revision']!==(int)$expected)throw new Exception('Data changed in another session. Reload before saving.');$d=chub_validate($raw);$d['revision']=$old['revision']+1;
 // Compare-and-swap protects concurrent writes to the single non-autoloaded option.
 $before=get_option('chub_data',false);if($before===false){add_option('chub_data',$old,'','no');$before=get_option('chub_data');}if((int)$before['revision']!==(int)$expected)throw new Exception('Concurrent edit. Reload.');
 $n=$wpdb->query($wpdb->prepare("UPDATE {$wpdb->options} SET option_value=%s WHERE option_name=%s AND option_value=%s",maybe_serialize($d),'chub_data',maybe_serialize($before)));if($n!==1)throw new Exception('Save conflict or database error. Reload.');wp_cache_delete('chub_data','options');
 $h=get_option('chub_history',[]);array_unshift($h,['time'=>current_time('mysql'),'user'=>get_current_user_id(),'data'=>$old]);update_option('chub_history',array_slice($h,0,8),false);return $d;}
function chub_display_settings($settings){
    unset($settings['redirects'], $settings['targetPage']);
    return $settings;
}
function chub_view_data($d, $preview=false){
    $subjects=[]; $schemes=[]; $departments=[]; $pairs=[]; $terms=[]; $programmes=[];
    $rows=[];
    foreach($d['offerings'] as $row){
        if(!$preview && $row['status']!=='published') continue;
        $scheme=$row['scheme'];
        $subjects[$row['subject']]=true;
        $schemes[$scheme]=true;
        $terms[$scheme][$row['semester']]['']=true;
        $pairs[$scheme]['']=true;
        foreach($row['departments'] as $dept){
            $departments[$dept]=true;
            $pairs[$scheme][$dept]=true;
            $terms[$scheme][$row['semester']][$dept]=true;
        }
        if (!empty($d['settings']['redirects']) && !empty($row['source'])) {
            foreach (chub_sources() as $source) {
                if ($row['source'] === 'https://vsitr.ac.in/' . $source[0] . '/') unset($row['source']);
            }
        }
        unset($row['status']);
        $rows[]=$row;
    }
    $d['offerings']=$rows;
    foreach(['subjects'=>$subjects,'schemes'=>$schemes,'departments'=>$departments] as $key=>$allowed){
        $d[$key]=array_values(array_filter($d[$key],function($x)use($allowed){return isset($allowed[$x['id']]);}));
    }
    foreach($d['departments'] as $department) $programmes[$department['programme']]=true;
    $d['programmes']=array_values(array_filter($d['programmes'],function($x)use($programmes){return isset($programmes[$x['id']]);}));
    $d['batches']=array_values(array_filter($d['batches'],function($x)use($pairs){return isset($pairs[$x['scheme']][$x['department']]);}));
    $d['semesterNotes']=array_values(array_filter($d['semesterNotes'],function($x)use($terms){return isset($terms[$x['scheme']][$x['semester']][$x['department']]);}));
    $d['fields']=array_values(array_filter($d['fields'],function($x)use($schemes){return $x['visible'] && (!$x['scheme'] || isset($schemes[$x['scheme']]));}));
    foreach($d['offerings'] as &$row){
        $custom=[];
        foreach($d['fields'] as $f){
            if((!$f['scheme'] || $f['scheme']===$row['scheme']) && isset($row['custom'][$f['id']])) $custom[$f['id']]=$row['custom'][$f['id']];
        }
        $row['custom']=$custom;
    }
    unset($row,$d['presets'],$d['revision']);
    // Keep the original import intact for administrators and revision exports.
    foreach($d['semesterNotes'] as &$note){
        if($note['scheme']==='nep' && in_array((int)$note['semester'],[1,2],true)){
            $note['resources']=array_values(array_filter($note['resources'],function($resource){
                return $resource['url']!=='https://vsitr.ac.in/wp-content/uploads/2026/07/Paper-Format-NEP.pdf';
            }));
            $note['text']=trim(str_replace('Three-week induction programme. Shared 1/2 courses are shown under their source table. Confirm semester allocation with the department.','',$note['text']));
            $note['text']=trim(str_replace('Shared 1/2 courses are shown under their source table. Confirm semester allocation with the department.','',$note['text']));
        }
        if($note['text']==='Source total includes three workshops. Individual credit and marks totals require verification.') $note['text']='';
    }
    unset($note);
    foreach($d['offerings'] as &$item){
        $item['notes']=trim(str_replace([
            'Semester 1/2 as listed. Confirm the allocation for your class.',
            'Workshop alternatives share a code. Confirm branch allocation before use.',
            'First-year catalogue. Semester and slot assignment unconfirmed.'
        ],'',$item['notes']));
    }
    unset($item);
    $d['settings']=chub_display_settings($d['settings']);
    return $d;
}
function chub_public_data(){return apply_filters('chub_public_data',chub_view_data(chub_data()));}
