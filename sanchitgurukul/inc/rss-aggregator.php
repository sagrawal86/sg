<?php
if ( ! defined( 'ABSPATH' ) ) exit;
include_once ABSPATH . WPINC . '/feed.php';
function sanchit_get_feed_sources(){
    return array(
        'Ars Technica'=>'http://feeds.arstechnica.com/arstechnica/index',
        'The Verge'=>'https://www.theverge.com/rss/index.xml',
        'TechCrunch'=>'http://feeds.feedburner.com/TechCrunch/',
        'WIRED'=>'https://www.wired.com/feed/rss',
        'Hacker News'=>'https://hnrss.org/frontpage',
        'Kubernetes Blog'=>'https://kubernetes.io/feed.xml',
    );
}
function sanchit_fetch_feed_items($max=25,$perfeed=5){
    $feeds = sanchit_get_feed_sources();
    $items = array();
    foreach($feeds as $name=>$url){
        $rss = fetch_feed($url);
        if ( is_wp_error($rss) ) continue;
        $limit = $rss->get_item_quantity($perfeed);
        $feed_items = $rss->get_items(0,$limit);
        if (!$feed_items) continue;
        foreach($feed_items as $fi){
            $title = wp_strip_all_tags($fi->get_title());
            $link = esc_url_raw($fi->get_permalink());
            $date = $fi->get_date('U') ?: time();
            $content = $fi->get_content() ?: $fi->get_description();
            $guid = $fi->get_id() ?: $link;
            $items[] = array('title'=>$title,'link'=>$link,'date'=>intval($date),'content'=>$content,'source'=>$name,'guid'=>$guid);
        }
    }
    usort($items, function($a,$b){ return $b['date'] - $a['date']; });
    return array_slice($items,0,$max);
}
function sanchit_import_feed_items($count=5){
    if (!current_user_can('edit_posts')) return new WP_Error('perm','no');
    $items = sanchit_fetch_feed_items($count,5);
    $imported = array();
    foreach($items as $it){
        $existing = new WP_Query(array('post_type'=>'post','meta_key'=>'_sanchit_feed_guid','meta_value'=>$it['guid'],'fields'=>'ids','posts_per_page'=>1));
        if ($existing->have_posts()) continue;
        $post_title = wp_trim_words($it['title'],30,'');
        $excerpt = wp_trim_words(wp_strip_all_tags($it['content']),55);
        $post_content = sprintf("%s\n\n<p><em>Source: <a href=\"%s\" target=\"_blank\" rel=\"noopener noreferrer\">%s</a></em></p>\n\n<p><small>Original link: <a href=\"%s\" target=\"_blank\" rel=\"noopener noreferrer\">%s</a></small></p>",
            wp_kses_post($it['content']), esc_url($it['link']), esc_html($it['source']), esc_url($it['link']), esc_html($it['link']));
        $new = array('post_title'=>$post_title,'post_content'=>$post_content,'post_excerpt'=>$excerpt,'post_status'=>'draft','post_author'=>get_current_user_id(),'post_type'=>'post');
        $post_id = wp_insert_post($new);
        if (is_wp_error($post_id) || !$post_id) continue;
        update_post_meta($post_id,'_sanchit_feed_guid',$it['guid']);
        update_post_meta($post_id,'_sanchit_feed_source',$it['source']);
        update_post_meta($post_id,'_sanchit_feed_link',$it['link']);
        $imported[] = array('post_id'=>$post_id,'title'=>$post_title);
    }
    return $imported;
}
function sanchit_news_updates_shortcode($atts){
    $atts = shortcode_atts(array('max'=>20,'perfeed'=>5,'show_import'=>1),$atts,'news_updates');
    $items = sanchit_fetch_feed_items(intval($atts['max']), intval($atts['perfeed']));
    ob_start(); ?>
    <section class="news-updates"><div class="news-updates-list">
    <?php if (empty($items)) { echo '<p>No news items.</p>'; } else { echo '<ul class="news-items">'; foreach($items as $it){ ?>
        <li class="news-item"><h4><a href="<?php echo esc_url($it['link']); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html($it['title']); ?></a></h4>
        <div class="news-meta"><span class="news-source"><?php echo esc_html($it['source']); ?></span> <span class="news-date"><?php echo date_i18n(get_option('date_format').' '.get_option('time_format'), $it['date']); ?></span></div>
        <div class="news-excerpt"><?php echo wp_kses_post(wp_trim_words($it['content'],40,'...')); ?></div></li>
    <?php } echo '</ul>'; } ?>
    </div>
    <?php if (current_user_can('edit_posts') && intval($atts['show_import'])): ?>
      <div class="news-import"><button id="sanchit-import-btn" class="btn-primary">Import latest as drafts</button><span id="sanchit-import-result" aria-live="polite"></span></div>
    <?php endif; ?>
    </section>
    <script>(function(){var b=document.getElementById('sanchit-import-btn'); if(!b) return; b.addEventListener('click',function(){var r=document.getElementById('sanchit-import-result'); r.textContent='Importing...'; var data=new FormData(); data.append('action','sanchit_import_feed_ajax'); data.append('count','5'); fetch('<?php echo esc_url(admin_url('admin-ajax.php')); ?>',{method:'POST',credentials:'same-origin',body:data}).then(function(r){return r.json()}).then(function(j){ if(j.success) r.textContent='Imported '+j.data.imported+' items (drafts).'; else r.textContent='Import failed'; }).catch(function(e){r.textContent='Error';}); });})();</script>
    <?php
    return ob_get_clean();
}
add_shortcode('news_updates','sanchit_news_updates_shortcode');
add_action('wp_ajax_sanchit_import_feed_ajax','sanchit_import_feed_ajax');
function sanchit_import_feed_ajax(){ if (!current_user_can('edit_posts')) wp_send_json_error('perm'); $count = isset($_POST['count'])?intval($_POST['count']):5; $imported = sanchit_import_feed_items($count); wp_send_json_success(array('imported'=>count($imported),'items'=>$imported)); }
?>