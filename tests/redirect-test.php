<?php
define('ABSPATH', __DIR__);
function add_shortcode(){}
function add_action(){}
function home_url($path){return 'https://example.org/site'.$path;}
function wp_parse_url($url,$part){return parse_url($url,$part);}
function untrailingslashit($path){return rtrim($path,'/');}
require __DIR__.'/../includes/migration.php';
require __DIR__.'/../includes/public.php';
foreach(chub_sources() as $key=>$source){
    $path='/site/'.$source[0];
    $filters=chub_legacy_filters($path);
    if($filters['scheme']!==$source[1] || $filters!==chub_legacy_filters($path.'/') || chub_legacy_filters($path.'-extra'))throw new Exception($key);
    if($key==='nep2' ? $filters['semester']!==3 : !isset($filters['semesters'])) throw new Exception('Semester filter');
}
if(chub_legacy_filters('/site/syllabus/'))throw new Exception('Loop');
echo "PASS exact paths and filters\n";
