<?php
/**
 * Front Page Template — Sanchit Gurukul (complete)
 * Save as: front-page.php in your active theme folder
 *
 * Features:
 * - Hero with counters
 * - Moving ticker showing latest articles (thumbnails + title + date)
 * - Top Articles grid (most viewed)
 * - Boxed Featured categories (configurable)
 * - Boxed Latest-by-category grid (each category in bordered box)
 * - Clickable bottom category ticker
 * - Subscribe modal (demo)
 *
 * Note: Replace category slugs in $category_blocks to match your site.
 */

if ( ! defined( 'ABSPATH' ) ) exit;
get_header();

// ---------- Config ----------
$category_blocks = array(
    'how-to' => 'How-to',
    'tutorials-cat' => 'Tutorials',
    'tools-and-resources-cat' => 'Tools & Resources',
);

// ---------- Helpers ----------
function sg_front_get_category_posts( $slug, $limit = 2 ) {
    $cat = get_category_by_slug( $slug );
    if ( ! $cat ) return array();
    return get_posts( array( 'category' => $cat->term_id, 'numberposts' => $limit, 'post_status' => 'publish' ) );
}

function sg_front_get_most_viewed( $limit = 6 ) {
    $args = array(
        'post_type' => 'post',
        'post_status' => 'publish',
        'posts_per_page' => $limit,
        'meta_key' => 'post_views_count',
        'orderby' => 'meta_value_num',
        'order' => 'DESC',
    );
    $q = get_posts( $args );
    if ( ! empty( $q ) ) return $q;
    return get_posts( array( 'numberposts' => $limit, 'post_status' => 'publish' ) );
}

function sg_front_get_latest_posts( $limit = 6 ) {
    return get_posts( array(
        'post_type'      => 'post',
        'post_status'    => 'publish',
        'posts_per_page' => $limit,
        'orderby'        => 'date',
        'order'          => 'DESC',
    ) );
}

function sg_front_get_category_featured( $slug ) {
    $posts = sg_front_get_category_posts( $slug, 1 );
    return ! empty( $posts ) ? $posts[0] : null;
}

function sg_front_get_all_categories() {
    return get_categories( array( 'hide_empty' => false, 'orderby' => 'name' ) );
}

// ---------- Prepare data ----------
$filtered_category_blocks = array();
foreach ( $category_blocks as $slug => $title ) {
    $cat = get_category_by_slug( $slug );
    if ( ! $cat ) continue;
    if ( isset( $cat->count ) && (int) $cat->count === 0 ) continue;
    $one = get_posts( array( 'category' => $cat->term_id, 'numberposts' => 1, 'post_status' => 'publish' ) );
    if ( empty( $one ) ) continue;
    $filtered_category_blocks[ $slug ] = $title;
}
$category_blocks = $filtered_category_blocks;

// For each configured category, fetch up to 2 posts
$cat_posts = array();
foreach ( $category_blocks as $slug => $title ) {
    $cat_posts[ $slug ] = sg_front_get_category_posts( $slug, 2 );
}

// Other data
$most_viewed   = sg_front_get_most_viewed( 6 );
$latest_posts  = sg_front_get_latest_posts( 6 );
$all_cats      = sg_front_get_all_categories();
$cat_featured  = array();
foreach ( $category_blocks as $slug => $title ) {
    $cat_featured[ $slug ] = sg_front_get_category_featured( $slug );
}

// Other categories grid (excluding configured ones)
$exclude_slugs    = array_keys( $category_blocks );
$all_categories   = get_categories( array( 'hide_empty' => false, 'orderby' => 'name' ) );
$other_categories = array();
foreach ( $all_categories as $c ) {
    if ( in_array( $c->slug, $exclude_slugs, true ) ) continue;
    if ( isset( $c->count ) && (int) $c->count === 0 ) continue;
    $posts_for_cat = get_posts( array( 'category' => $c->term_id, 'numberposts' => 2, 'post_status' => 'publish' ) );
    if ( empty( $posts_for_cat ) ) continue;
    $other_categories[] = $c;
}

// Live counters
$post_counts = wp_count_posts( 'post' );
$total_posts = isset( $post_counts->publish ) ? (int) $post_counts->publish : 0;
$total_categories = 0;
foreach ( $all_cats as $c ) {
    if ( isset( $c->count ) && (int) $c->count > 0 ) $total_categories++;
}
$latest_post = get_posts( array( 'numberposts' => 1, 'post_status' => 'publish' ) );
$latest_title = $latest_post ? esc_html( get_the_title( $latest_post[0]->ID ) ) : '';
$latest_date  = $latest_post ? esc_html( get_the_date( '', $latest_post[0]->ID ) ) : '';
?>

<style>
:root { --accent:#0a6573; --accent-2:#0f4c5c; --muted:#6b7280; --card-bg:#ffffff; }
body{ background:#f6f8f9; margin:0; font-family:Inter, system-ui, -apple-system, "Segoe UI", Roboto, Arial; color:#0f172a; }
.container-wide{ max-width:1240px; margin:0 auto; padding:28px; box-sizing:border-box; }

/* Hero */
.sg-hero{ position:relative; overflow:hidden; color:#fff; padding:56px 18px; border-radius:14px; margin-bottom:28px; background: linear-gradient(135deg,var(--accent-2) 0%, #0a8bd8 100%); box-shadow:0 12px 30px rgba(10,30,40,0.12); }
.sg-shape{ position:absolute; border-radius:50%; opacity:0.12; filter: blur(18px); z-index:1; animation:floaty 8s ease-in-out infinite; }
.sg-shape.s1{ width:220px; height:220px; background:#ffffff; top:-40px; left:-30px; }
.sg-shape.s2{ width:140px; height:140px; background:#000000; top:20px; right:-40px; opacity:0.06; animation-duration:10s; }
.sg-hero .inner{ max-width:1100px; margin:0 auto; display:flex; gap:24px; align-items:center; position:relative; z-index:2; }
.sg-hero h1{ margin:0; font-size:2.1rem; line-height:1.03; font-weight:800; }
.sg-hero p.lead{ margin:10px 0 0; opacity:0.95; color:rgba(255,255,255,0.95); font-size:1.02rem; }
.sg-cta{ display:inline-block; padding:12px 18px; border-radius:10px; font-weight:700; text-decoration:none; }
.sg-cta-primary{ background:#fff; color:var(--accent); box-shadow:0 6px 18px rgba(0,0,0,0.12); }
.sg-cta-ghost{ background:transparent; color:rgba(255,255,255,0.95); border:1px solid rgba(255,255,255,0.12); }

/* Top ticker (thumbnail) */
.sg-top-ticker-wrap{ overflow:hidden; border-radius:10px; background:var(--card-bg); border:1px solid #eee; box-shadow:0 6px 12px rgba(12,20,30,0.03); margin:18px 0; }
.sg-top-ticker-inner{ display:inline-block; white-space:nowrap; padding:10px 18px; transform:translateX(0); }
.sg-top-ticker-item{ display:inline-flex; align-items:center; gap:10px; margin-right:22px; text-decoration:none; color:inherit; padding:6px 0; vertical-align:middle; }
.sg-top-ticker-thumb{ width:48px; height:48px; object-fit:cover; border-radius:6px; flex:0 0 48px; }

/* Top Articles grid */
.sg-top-articles{ margin: 18px 0 28px; }
.sg-top-grid{ display:grid; grid-template-columns:repeat(3,1fr); gap:16px; }
.sg-top-card{ background:var(--card-bg); border-radius:10px; overflow:hidden; border:1px solid #eee; box-shadow:0 10px 20px rgba(30,40,60,0.04); display:flex; flex-direction:column; transition:transform .22s ease, box-shadow .22s ease; }
.sg-top-card:hover{ transform: translateY(-8px); box-shadow: 0 18px 34px rgba(10,20,40,0.08); }
.sg-top-thumb{ width:100%; height:160px; object-fit:cover; display:block; }
.sg-top-body{ padding:12px; }
.sg-top-title{ font-weight:700; margin:0 0 8px; font-size:1rem; color:#0f172a; }
.sg-top-meta{ font-size:13px; color:var(--muted); }

/* --- SECTION BOX (visual separation for category cards) --- */
.sg-section-box {
  background: #ffffff;
  border-radius: 12px;
  padding: 18px;
  box-shadow: 0 12px 30px rgba(10,30,40,0.06);
  border: 1px solid #eef6f8;
  margin-bottom: 24px;
}

/* --- CATEGORY CARDS GRID (inside boxed section) --- */
.sg-category-cards-grid {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 18px;
}
.sg-category-card {
  background: var(--card-bg);
  border: 1px solid #ccc; /* visible border for each category card */
  border-radius: 12px;
  overflow: hidden;
  box-shadow: 0 10px 22px rgba(20,30,50,0.04);
  transition: transform .18s ease, box-shadow .18s ease;
  display: flex;
  flex-direction: column;
}
.sg-category-card:hover { transform: translateY(-8px); box-shadow: 0 22px 44px rgba(10,20,40,0.08); }
.sg-category-card .card-media { width:100%; height:140px; object-fit:cover; display:block; }
.sg-category-card .card-body { padding:14px; display:flex; flex-direction:column; gap:10px; }
.sg-category-card .cat-title { font-weight:800; color:var(--accent-2); font-size:1rem; margin:0 0 4px; }
.sg-category-card .featured-post { font-weight:700; font-size:0.98rem; margin:0; }
.sg-category-card .featured-date { font-size:12px; color:var(--muted); }
.sg-category-card .recent-list { margin-top:6px; display:flex; flex-direction:column; gap:8px; }
.sg-category-card .recent-list a { text-decoration:none; color:inherit; font-weight:600; }
.sg-category-card .recent-list .meta { font-size:12px; color:var(--muted); margin-top:2px; }

/* category grid (other categories) */
.sg-category-grid{ display:grid; grid-template-columns:repeat(3,1fr); gap:18px; margin-bottom:28px; }
.sg-category { background:#fff; border:1px solid #ccc; border-radius:10px; padding:14px; box-shadow:0 6px 14px rgba(10,14,20,0.03); }

/* services & bottom ticker */
.sg-services{ display:flex; gap:12px; flex-wrap:wrap; margin-bottom:28px; }
.sg-service{ background:var(--card-bg); padding:14px; border-radius:10px; border:1px solid #eee; min-width:200px; flex:1; box-shadow:0 6px 14px rgba(10,14,20,0.03); }

/* bottom ticker clickable tags */
.sg-ticker{ background:linear-gradient(90deg,#fff,#f7feff); padding:8px 12px; border-top:1px solid #eee; margin-top:28px; overflow:hidden; border-radius:8px; }
.sg-ticker-inner{ display:inline-block; white-space:nowrap; transform:translateX(0); }
.sg-ticker .tag { display:inline-block; padding:6px 12px; margin-right:10px; background:#fff; border-radius:999px; border:1px solid #e6eef0; color:var(--accent); font-weight:600; text-decoration:none; cursor:pointer; }

/* ensure clickable */
.sg-ticker, .sg-ticker * { pointer-events: auto; }

/* animations */
@keyframes floaty { 0%{ transform:translateY(0) } 50%{ transform:translateY(-12px) translateX(6px) } 100%{ transform:translateY(0) } }
.fade-in{ opacity:0; transform:translateY(8px); animation:fadeInUp .6s forwards; }
.fade-in.delay-1{ animation-delay:.08s } .fade-in.delay-2{ animation-delay:.16s }
@keyframes fadeInUp{ to{ opacity:1; transform:translateY(0) } }

/* responsive */
@media (max-width:1000px){
  .sg-hero .inner{ flex-direction:column; text-align:center; }
  .sg-category-cards-grid{ grid-template-columns:repeat(2,1fr); }
  .sg-top-grid{ grid-template-columns:repeat(2,1fr); }
  .sg-category-grid{ grid-template-columns:repeat(2,1fr); }
}
@media (max-width:640px){
  .sg-top-grid{ grid-template-columns:1fr }
  .sg-category-cards-grid{ grid-template-columns:1fr; }
  .sg-category-grid{ grid-template-columns:1fr; }
  .sg-hero h1{ font-size:1.4rem; }
}
html,body{ overflow-x:hidden; }
</style>

<main id="primary" class="site-main container-wide">

  <!-- HERO -->
  <section class="sg-hero" aria-label="Hero">
    <div class="sg-shape s1" aria-hidden="true"></div>
    <div class="sg-shape s2" aria-hidden="true"></div>

    <div class="inner">
      <div style="flex:1;">
        <div class="brand fade-in">
          <div style="font-size:.95rem;opacity:.95;"><?php echo esc_html( get_bloginfo( 'name' ) ); ?></div>
        </div>

        <h1 class="fade-in delay-1">Sanchit Gurukul — Learn, Build &amp; Secure</h1>
        <p class="lead fade-in delay-2">Practical tech articles, hands-on tutorials and focused security guidance for professionals and learners.</p>

        <div class="cta-row fade-in delay-2" style="margin-top:14px;">
          <a class="sg-cta sg-cta-primary" href="<?php echo esc_url( home_url( '/about/' ) ); ?>">About me</a>
          <a class="sg-cta sg-cta-ghost" href="#" id="sg_subscribe_btn">Subscribe</a>
        </div>

        <div class="sg-live fade-in delay-2" aria-hidden="false" style="margin-top:16px;">
          <div class="badge" style="background:rgba(255,255,255,0.08); padding:8px 12px; border-radius:999px; display:inline-flex; gap:10px; align-items:center; min-width:120px;">
            <div class="num" data-target="<?php echo esc_attr( $total_posts ); ?>">0</div>
            <div class="label" style="font-size:0.86rem;color:rgba(255,255,255,0.95);">Posts</div>
          </div>
          <div class="badge" style="background:rgba(255,255,255,0.08); padding:8px 12px; border-radius:999px; display:inline-flex; gap:10px; align-items:center; min-width:120px; margin-left:8px;">
            <div class="num" data-target="<?php echo esc_attr( $total_categories ); ?>">0</div>
            <div class="label" style="font-size:0.86rem;color:rgba(255,255,255,0.95);">Categories</div>
          </div>
          <div class="badge" style="background:rgba(255,255,255,0.06); padding:8px 12px; border-radius:999px; display:inline-flex; gap:10px; align-items:center; min-width:180px; margin-left:8px;" title="<?php echo esc_attr( $latest_title ); ?>">
            <div class="label" style="font-size:0.86rem;color:rgba(255,255,255,0.95);">Latest:</div>
            <div style="font-weight:700; font-size:0.95rem;"><?php echo $latest_date ? esc_html( $latest_date ) : '—'; ?></div>
          </div>
        </div>
      </div>

      <div style="width:320px; text-align:right;">
        <div style="background:rgba(255,255,255,0.06); padding:16px; border-radius:12px; backdrop-filter: blur(6px); color:#fff;">
          <div style="font-weight:700; margin-bottom:6px;">Welcome</div>
          <div style="font-size:0.95rem; color:rgba(255,255,255,0.9);">Hands-on guides, practical scripts & advanced security writeups.</div>
          <div style="margin-top:12px; font-size:13px; color:rgba(255,255,255,0.9);">Stay tuned — new content every week.</div>
        </div>
      </div>
    </div>
  </section>

  <!-- Latest articles ticker (with thumbnails) -->
  <section class="sg-top-ticker" aria-label="Latest articles ticker">
    <div class="sg-top-ticker-wrap" aria-hidden="false">
      <div class="sg-top-ticker-inner" id="sg_top_ticker_inner">
        <?php if ( ! empty( $latest_posts ) ) : foreach ( $latest_posts as $lp ) : ?>
          <a class="sg-top-ticker-item" href="<?php echo esc_url( get_permalink( $lp->ID ) ); ?>" aria-label="<?php echo esc_attr( get_the_title( $lp->ID ) ); ?>">
            <?php if ( has_post_thumbnail( $lp->ID ) ) : ?>
              <?php echo get_the_post_thumbnail( $lp->ID, array(48,48), array( 'class' => 'sg-top-ticker-thumb', 'alt' => get_the_title( $lp->ID ) ) ); ?>
            <?php else: ?>
              <img class="sg-top-ticker-thumb" src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/img/placeholder-48.png' ); ?>" alt="">
            <?php endif; ?>
            <div>
              <strong><?php echo esc_html( get_the_title( $lp->ID ) ); ?></strong>
              <div class="sg-top-ticker-date"><?php echo esc_html( get_the_date( '', $lp->ID ) ); ?></div>
            </div>
          </a>
        <?php endforeach; else: ?>
          <span class="sg-top-ticker-empty" style="display:inline-block;padding:10px 18px;color:#666;">No latest articles available.</span>
        <?php endif; ?>
      </div>
    </div>
  </section>

  <!-- Top Articles grid (most viewed) -->
  <section class="sg-top-articles" aria-label="Top articles">
    <h2 style="margin:0 0 12px;">Top Articles</h2>
    <div class="sg-top-grid">
      <?php if ( ! empty( $most_viewed ) ) : foreach ( $most_viewed as $mv ) : setup_postdata( $mv ); ?>
        <article class="sg-top-card fade-in">
          <a href="<?php echo esc_url( get_permalink( $mv->ID ) ); ?>">
            <?php if ( has_post_thumbnail( $mv->ID ) ) : ?>
              <?php echo get_the_post_thumbnail( $mv->ID, 'large', array( 'class' => 'sg-top-thumb', 'alt' => get_the_title( $mv->ID ) ) ); ?>
            <?php else: ?>
              <img class="sg-top-thumb" src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/img/placeholder-400x200.png' ); ?>" alt="">
            <?php endif; ?>
            <div class="sg-top-body">
              <h3 class="sg-top-title"><?php echo esc_html( get_the_title( $mv->ID ) ); ?></h3>
              <div class="sg-top-meta"><?php echo esc_html( get_the_date( '', $mv->ID ) ); ?></div>
            </div>
          </a>
        </article>
      <?php endforeach; wp_reset_postdata(); else: ?>
        <p>No top articles available.</p>
      <?php endif; ?>
    </div>
  </section>

  <!-- Featured categories boxed section -->
  <?php if ( ! empty( $category_blocks ) ) : ?>
    <section class="sg-section-box" aria-label="Featured categories (boxed)">
      <h2 style="margin:0 0 12px;">Featured categories</h2>
      <div class="sg-category-cards-grid">
        <?php foreach ( $category_blocks as $slug => $title ) :
          $posts = isset( $cat_posts[ $slug ] ) ? $cat_posts[ $slug ] : array();
          $featured = ! empty( $posts ) ? $posts[0] : null;
          $cat_obj = get_category_by_slug( $slug );
          $cat_link = $cat_obj ? get_category_link( $cat_obj->term_id ) : '#';
        ?>
          <article class="sg-category-card fade-in" aria-labelledby="cat-<?php echo esc_attr( $slug ); ?>">
            <?php if ( $featured && has_post_thumbnail( $featured->ID ) ) : ?>
              <?php echo get_the_post_thumbnail( $featured->ID, array(800,400), array( 'class' => 'card-media', 'alt' => get_the_title( $featured->ID ) ) ); ?>
            <?php else: ?>
              <img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/img/placeholder-400x200.png' ); ?>" class="card-media" alt="">
            <?php endif; ?>

            <div class="card-body">
              <div style="display:flex; justify-content:space-between; align-items:center;">
                <div>
                  <div class="cat-title"><?php echo esc_html( $title ); ?></div>
                  <?php if ( $featured ) : ?>
                    <a class="featured-post" href="<?php echo esc_url( get_permalink( $featured->ID ) ); ?>" style="text-decoration:none;color:inherit;">
                      <p class="featured-post"><?php echo esc_html( get_the_title( $featured->ID ) ); ?></p>
                      <div class="featured-date"><?php echo esc_html( get_the_date( '', $featured->ID ) ); ?></div>
                    </a>
                  <?php else: ?>
                    <div style="color:#666;">No posts yet</div>
                  <?php endif; ?>
                </div>

                <div style="text-align:right;">
                  <a href="<?php echo esc_url( $cat_link ); ?>" style="font-size:13px;color:var(--accent);font-weight:700;text-decoration:none;">View all →</a>
                </div>
              </div>

              <?php if ( ! empty( $posts ) ) : ?>
                <div class="recent-list" aria-hidden="false">
                  <?php foreach ( $posts as $p ) : ?>
                    <div>
                      <a href="<?php echo esc_url( get_permalink( $p->ID ) ); ?>"><?php echo esc_html( get_the_title( $p->ID ) ); ?></a>
                      <div class="meta"><?php echo esc_html( get_the_date( '', $p->ID ) ); ?></div>
                    </div>
                  <?php endforeach; ?>
                </div>
              <?php endif; ?>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    </section>
  <?php endif; ?>

  <!-- Latest by category (boxed) -->
  <section class="sg-section-box" aria-label="Latest by category (boxed)">
    <h2 style="margin-bottom:12px;">Latest by category</h2>
    <div class="sg-category-grid">
      <?php
      if ( ! empty( $other_categories ) ) :
        foreach ( $other_categories as $c ) :
          $posts = get_posts( array( 'category' => $c->term_id, 'numberposts' => 2, 'post_status' => 'publish' ) );
          if ( empty( $posts ) ) continue;
      ?>
        <section class="sg-category fade-in">
          <div class="content">
            <h3><?php echo esc_html( $c->name ); ?></h3>
            <?php if ( ! empty( $posts ) ) : foreach ( $posts as $p ) : setup_postdata( $p ); ?>
              <div class="item" style="margin-bottom:12px; display:flex; gap:12px; align-items:center;">
                <?php if ( has_post_thumbnail( $p->ID ) ) : ?>
                  <?php echo get_the_post_thumbnail( $p->ID, array(64,64), array( 'alt' => get_the_title( $p->ID ) ) ); ?>
                <?php else: ?>
                  <img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/img/placeholder-64.png' ); ?>" alt="" style="width:64px;height:64px;object-fit:cover;border-radius:8px;">
                <?php endif; ?>
                <div style="flex:1;">
                  <a href="<?php echo esc_url( get_permalink( $p->ID ) ); ?>" style="font-weight:700;color:var(--accent-2);"><?php echo esc_html( get_the_title( $p->ID ) ); ?></a>
                  <div class="meta"><?php echo get_the_date( '', $p->ID ); ?></div>
                </div>
              </div>
            <?php endforeach; wp_reset_postdata(); else: ?>
              <p style="color:#666;">No posts yet in this category.</p>
            <?php endif; ?>
            <p style="margin-top:8px;"><a href="<?php echo esc_url( get_category_link( $c->term_id ) ); ?>">View more →</a></p>
          </div>
        </section>
      <?php
        endforeach;
      else:
        echo '<p style="color:#666;">No other categories to display.</p>';
      endif;
      ?>
    </div>
  </section>

  <!-- Services -->
  <section style="margin-top:28px;margin-bottom:28px;">
    <h2 style="margin-bottom:12px;">What we cover</h2>
    <div class="sg-services">
      <div class="sg-service"><strong>Network Security</strong><div style="color:#555;margin-top:6px;">Designing and operating secure networks, segmentation and monitoring.</div></div>
      <div class="sg-service"><strong>Cyber Security</strong><div style="color:#555;margin-top:6px;">Threat analysis, incident response, and best practices for hardening systems.</div></div>
      <div class="sg-service"><strong>Firewall & Proxy</strong><div style="color:#555;margin-top:6px;">Configuration, policies, and performance tuning for edge defenses.</div></div>
      <div class="sg-service"><strong>Load Balancer</strong><div style="color:#555;margin-top:6px;">High-availability, TCP/HTTP balancing, and SSL termination guidance.</div></div>
      <div class="sg-service"><strong>Programming &amp; Scripting</strong><div style="color:#555;margin-top:6px;">Practical code examples, automation scripts, and hands-on programming tutorials.</div></div>
    </div>
  </section>

  <!-- Bottom category ticker (clickable links) -->
  <footer class="sg-ticker" aria-hidden="false">
    <div class="sg-ticker-inner" id="sg_ticker_inner">
      <?php foreach ( $all_cats as $c ) :
        if ( isset( $c->count ) && (int) $c->count === 0 ) continue;
        $pcheck = get_posts( array( 'category' => $c->term_id, 'numberposts' => 1, 'post_status' => 'publish' ) );
        if ( empty( $pcheck ) ) continue;
        $cat_link = get_category_link( $c->term_id );
      ?>
        <a class="tag" href="<?php echo esc_url( $cat_link ); ?>"><?php echo esc_html( $c->name ); ?></a>
      <?php endforeach; ?>
    </div>
  </footer>

</main>

<!-- Subscribe modal (simple inline) -->
<div id="sg_sub_modal" style="display:none; position:fixed; inset:0; z-index:9999; align-items:center; justify-content:center;">
  <div style="position:absolute; inset:0; background:rgba(10,14,18,0.45);" id="sg_sub_back"></div>
  <div style="position:relative; width:420px; max-width:92%; background:#fff; border-radius:12px; padding:20px; box-shadow:0 24px 60px rgba(0,0,0,0.35);">
    <h3 style="margin:0 0 8px;">Subscribe to updates</h3>
    <p style="margin:0 0 12px;color:#555;">Get new tutorials and security guides delivered to your inbox.</p>
    <form id="sg_sub_form">
      <input type="email" name="email" placeholder="you@domain.com" required style="width:100%;padding:10px;border:1px solid #e6eef0;border-radius:8px;margin-bottom:10px;">
      <div style="display:flex;gap:8px;">
        <button type="submit" style="flex:1;padding:10px;border-radius:8px;border:0;background:var(--accent);color:#fff;font-weight:700;">Subscribe</button>
        <button type="button" id="sg_sub_close" style="padding:10px;border-radius:8px;border:1px solid #e6eef0;background:#fff;">Close</button>
      </div>
    </form>
    <div id="sg_sub_msg" style="margin-top:10px; display:none;"></div>
  </div>
</div>

<script>
// Counters animation
(function(){
  function animateNumber(el, target, duration=900){
    const start = 0;
    const startTime = performance.now();
    function step(now){
      const progress = Math.min((now - startTime) / duration, 1);
      const value = Math.floor(progress * (target - start) + start);
      el.textContent = value;
      if (progress < 1) requestAnimationFrame(step);
    }
    requestAnimationFrame(step);
  }
  document.addEventListener('DOMContentLoaded', function(){
    document.querySelectorAll('.sg-live .num').forEach(function(n){
      const tgt = parseInt(n.getAttribute('data-target') || '0', 10);
      if (!isNaN(tgt) && tgt > 0) animateNumber(n, tgt, 900);
    });
  });
})();

// Latest ticker (with thumbnails)
(function(){
  const inner = document.getElementById('sg_top_ticker_inner');
  if (!inner) return;
  // Duplicate content for continuous scroll only if there is enough width
  inner.innerHTML += inner.innerHTML;
  let pos = 0; const speed = 0.8;
  let rafId;
  function tick(){
    pos -= speed;
    if (Math.abs(pos) >= inner.scrollWidth/2) pos = 0;
    inner.style.transform = 'translateX(' + pos + 'px)';
    rafId = requestAnimationFrame(tick);
  }
  inner.addEventListener('mouseenter', ()=> cancelAnimationFrame(rafId));
  inner.addEventListener('focusin', ()=> cancelAnimationFrame(rafId));
  inner.addEventListener('mouseleave', ()=> { rafId = requestAnimationFrame(tick); });
  inner.addEventListener('focusout', ()=> { rafId = requestAnimationFrame(tick); });
  rafId = requestAnimationFrame(tick);
})();

// Bottom ticker (categories) - clickable
(function(){
  const inner = document.getElementById('sg_ticker_inner');
  if (!inner) return;
  inner.innerHTML += inner.innerHTML;
  let pos = 0; const speed = 0.6;
  function tick(){
    pos -= speed;
    if (Math.abs(pos) >= inner.scrollWidth/2) pos = 0;
    inner.style.transform = 'translateX(' + pos + 'px)';
    requestAnimationFrame(tick);
  }
  requestAnimationFrame(tick);
})();

// Subscribe modal
(function(){
  const btn = document.getElementById('sg_subscribe_btn');
  const modal = document.getElementById('sg_sub_modal');
  const close = document.getElementById('sg_sub_close');
  const back = document.getElementById('sg_sub_back');
  const form = document.getElementById('sg_sub_form');
  const msg  = document.getElementById('sg_sub_msg');

  function open(){ modal.style.display = 'flex'; }
  function closeModal(){ modal.style.display = 'none'; msg.style.display = 'none'; form.reset(); }

  if (btn) btn.addEventListener('click', function(e){ e.preventDefault(); open(); });
  if (close) close.addEventListener('click', closeModal);
  if (back) back.addEventListener('click', closeModal);

  if (form){
    form.addEventListener('submit', function(e){
      e.preventDefault();
      const email = form.email.value;
      // Placeholder: implement real subscribe integration here.
      msg.style.display = 'block';
      msg.style.color = '#0a6573';
      msg.textContent = 'Thanks — we received your email. (Demo mode)';
      setTimeout(closeModal, 1600);
    });
  }
})();

// Entrance stagger
(function(){
  document.addEventListener('DOMContentLoaded', function(){
    const els = document.querySelectorAll('.fade-in');
    els.forEach(function(el,i){
      el.style.animationDelay = (i * 60) + 'ms';
      el.classList.add('visible');
    });
  });
})();
</script>

<?php get_footer(); ?>
