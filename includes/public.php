<?php
if (!defined('ABSPATH')) exit;
add_shortcode('curriculumhub','chub_shortcode');
function chub_shortcode($atts=[]){$a=shortcode_atts(['department'=>'','scheme'=>'','semester'=>'','programme'=>'','layout'=>'','preset'=>''], $atts,'curriculumhub');$d=chub_public_data();$s=$d['settings'];foreach(chub_data()['presets'] as $p)if($p['id']===$a['preset'])$s=chub_display_settings($p['settings']);if(in_array($a['layout'],['auto','table','list','grid'],true))$s['layout']=$a['layout'];$d['settings']=$s;wp_enqueue_style('chub-public',CHUB_URL.'assets/public.css',[],CHUB_VERSION);wp_enqueue_script('chub-columns',CHUB_URL.'assets/columns.js',[],CHUB_VERSION,true);wp_enqueue_script('chub-public',CHUB_URL.'assets/public.js',['chub-columns'],CHUB_VERSION,true);$page=get_queried_object_id();
if($page && is_page() && get_post_status($page)==='private' && get_post_field('post_name',$page)==='curriculum-preview' && current_user_can('manage_options') && current_user_can('read_post',$page)){
    wp_enqueue_script('chub-review',CHUB_URL.'assets/review.js',['chub-public'],CHUB_VERSION,true);
    wp_localize_script('chub-public','CHUB_REVIEW',['ajax'=>admin_url('admin-ajax.php'),'page'=>$page,'nonce'=>wp_create_nonce('chub_review_'.$page)]);
}
$json=wp_json_encode(['data'=>$d,'defaults'=>array_map('sanitize_text_field',$a)],JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT);return '<section class="chub-root" aria-label="Academic curriculum"><script type="application/json" class="chub-data">'.$json.'</script><div class="chub-app"><p>Loading syllabus…</p></div><noscript>Please enable JavaScript to use curriculum filters.</noscript></section>';}
add_action('rest_api_init',function(){register_rest_route('curriculumhub/v1','/curriculum',['methods'=>'GET','permission_callback'=>'__return_true','callback'=>function(){return rest_ensure_response(chub_public_data());}]);});

// Resolve exact legacy paths before canonical redirects, even after a page becomes a draft.
function chub_legacy_filters($path) {
    $groups = [
        'nep1' => '1-2', 'cbcs1' => '1-2', 'cbcs2' => '3-4',
        'ce' => '5-8', 'cse' => '5-8', 'it' => '5-8',
    ];
    foreach (chub_sources() as $key => $source) {
        $old = wp_parse_url(home_url('/' . $source[0] . '/'), PHP_URL_PATH);
        if (untrailingslashit($path) !== untrailingslashit($old)) continue;
        $args = ['scheme' => $source[1]];
        if ($source[2] !== 'all') $args['department'] = $source[2];
        if (isset($groups[$key])) $args['semesters'] = $groups[$key];
        else $args['semester'] = $source[3];
        return $args;
    }
    return [];
}

function chub_redirect_legacy() {
    if (is_admin() || is_preview() || !in_array($_SERVER['REQUEST_METHOD'] ?? '', ['GET','HEAD'], true)) return;
    $settings = chub_data()['settings'];
    if (empty($settings['redirects']) || empty($settings['targetPage'])) return;
    $path = wp_parse_url(wp_unslash($_SERVER['REQUEST_URI'] ?? ''), PHP_URL_PATH);
    if (!$path) return;
    $args = chub_legacy_filters($path);
    if (!$args) return;
    $id = absint($settings['targetPage']);
    if (get_post_type($id) !== 'page' || get_post_status($id) !== 'publish') return;
    $target = get_permalink($id);
    if (!$target || chub_legacy_filters(wp_parse_url($target, PHP_URL_PATH))) return;
    if (wp_safe_redirect(add_query_arg($args, $target), 301, 'CurriculumHub')) exit;
}
add_action('template_redirect', 'chub_redirect_legacy', 1);
