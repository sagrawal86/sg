<?php
/**
 * Template Name: All Categories (Attractive)
 * Description: Attractive grid listing of all categories with search & sort. Save as page-categories.php
 */

if ( ! defined( 'ABSPATH' ) ) exit;
get_header();

// Configuration
$placeholder = get_stylesheet_directory_uri() . '/assets/img/placeholder-400x200.png'; // ensure this exists or change
// Fetch categories that have at least 1 post
$args = array(
  'taxonomy'   => 'category',
  'hide_empty' => true,
  'orderby'    => 'name',
  'order'      => 'ASC',
);
$categories = get_terms( $args );

// Helper: get category featured image (first post's thumbnail) or placeholder
function sg_cat_featured_image( $cat_id, $size = 'medium', $fallback_url = '' ) {
    $posts = get_posts( array(
        'category'    => $cat_id,
        'numberposts' => 1,
        'post_status' => 'publish',
    ) );
    if ( ! empty( $posts ) && has_post_thumbnail( $posts[0]->ID ) ) {
        return get_the_post_thumbnail_url( $posts[0]->ID, $size );
    }
    return $fallback_url;
}

// Prebuild data array for faster rendering
$cat_cards = array();
foreach ( $categories as $c ) {
    $img = sg_cat_featured_image( $c->term_id, 'large', $placeholder );
    $cat_cards[] = array(
        'id'          => $c->term_id,
        'name'        => $c->name,
        'slug'        => $c->slug,
        'count'       => (int) $c->count,
        'description' => term_description( $c->term_id, 'category' ),
        'link'        => get_category_link( $c->term_id ),
        'image'       => $img,
    );
}
?>

<style>
/* ---------- Page styles - self contained ---------- */
.sg-cat-page { max-width:1240px; margin:28px auto; padding:20px; box-sizing:border-box; font-family: Inter, system-ui, -apple-system, "Segoe UI", Roboto, Arial; color:#0f172a; }
.sg-cat-hero {
  background: linear-gradient(120deg, #0f4c5c 0%, #0a8bd8 100%);
  color: #fff;
  padding:36px 22px;
  border-radius:14px;
  box-shadow: 0 18px 48px rgba(10,30,40,0.12);
  margin-bottom:22px;
  position:relative;
  overflow:hidden;
}
.sg-cat-hero h1 { margin:0; font-size:2rem; font-weight:800; line-height:1.02; letter-spacing:-0.4px;}
.sg-cat-hero p { margin:10px 0 0; opacity:0.95; color:rgba(255,255,255,0.95); }

/* controls */
.sg-controls { display:flex; gap:12px; margin-top:18px; align-items:center; flex-wrap:wrap; }
.sg-search { flex:1 1 320px; display:flex; gap:8px; align-items:center; background:rgba(255,255,255,0.06); padding:8px 10px; border-radius:10px; }
.sg-search input { border:0; background:transparent; outline:none; color:#fff; font-size:0.95rem; width:100%; }
.sg-sort { background:rgba(255,255,255,0.08); padding:8px 10px; border-radius:10px; color:#fff; border:0; font-weight:700; }

/* grid box */
.sg-section-box { background:#ffffff; border-radius:12px; padding:18px; box-shadow:0 10px 30px rgba(10,30,40,0.06); border:1px solid #eef6f8; }

/* grid */
.sg-grid { display:grid; grid-template-columns: repeat(3, 1fr); gap:16px; margin-top:8px; }
.sg-card { background:#fff; border-radius:12px; overflow:hidden; border:1px solid #eee; display:flex; flex-direction:column; transition: transform .18s ease, box-shadow .18s ease; box-shadow:0 8px 18px rgba(20,30,50,0.04); cursor:default; }
.sg-card:hover { transform: translateY(-8px); box-shadow:0 22px 44px rgba(10,20,40,0.08); }
.sg-card a.card-link{ color:inherit; text-decoration:none; display:block; height:100%; }

/* thumb */
.sg-card .thumb { width:100%; height:150px; background-size:cover; background-position:center center; flex:0 0 150px; }

/* body */
.sg-card .card-body { padding:12px 14px; display:flex; flex-direction:column; gap:8px; flex:1; }
.sg-card .cat-name { font-weight:800; color:#0f172a; font-size:1.02rem; margin:0; }
.sg-card .cat-desc { color:#6b7280; font-size:0.95rem; line-height:1.3; margin:0; min-height:40px; }
.sg-card .cat-meta { margin-top:auto; display:flex; justify-content:space-between; align-items:center; gap:10px; }
.sg-card .btn { background:#0a6573; color:#fff; padding:8px 12px; border-radius:8px; font-weight:700; text-decoration:none; font-size:0.9rem; }
.sg-card .count { font-size:0.9rem; color:#475569; font-weight:700; }

/* empty state */
.sg-empty { padding:28px; text-align:center; color:#666; }

/* small utilities */
.sg-grid-controls { display:flex; justify-content:space-between; align-items:center; gap:12px; flex-wrap:wrap; margin-bottom:12px; }
.sg-perf { font-size:13px; color:#6b7280; }

/* responsive */
@media (max-width:1000px) {
  .sg-grid { grid-template-columns:repeat(2,1fr); }
  .sg-cat-hero h1 { font-size:1.6rem; }
}
@media (max-width:640px) {
  .sg-grid { grid-template-columns:1fr; }
  .sg-controls { flex-direction:column; align-items:stretch; }
  .sg-search input { color:#0f172a; }
  .sg-sort { color:#0f172a; background:#fff; border:1px solid #e6eef0; }
}

/* entrance animation */
.fade-in { opacity:0; transform:translateY(8px); animation: fadeUp .56s forwards; }
@keyframes fadeUp { to { opacity:1; transform:translateY(0); } }
</style>

<main class="sg-cat-page">

  <!-- HERO -->
  <header class="sg-cat-hero fade-in" role="banner" aria-labelledby="sg-cat-hero-title">
    <h1 id="sg-cat-hero-title">All Categories</h1>
    <p>Explore topics, tutorials and guides — pick a category to see focused writeups.</p>

    <div class="sg-controls" role="region" aria-label="Category controls">
      <div class="sg-search" role="search" aria-label="Search categories">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M21 21l-4.35-4.35" stroke="#fff" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/><circle cx="11" cy="11" r="6" stroke="#fff" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
        <input id="sg_cat_search" placeholder="Search categories (e.g. Firewall, Scripting)..." aria-label="Search categories" />
      </div>

      <select id="sg_cat_sort" class="sg-sort" aria-label="Sort categories">
        <option value="name_asc">Sort: A → Z</option>
        <option value="name_desc">Sort: Z → A</option>
        <option value="count_desc">Sort: Most posts</option>
        <option value="count_asc">Sort: Fewest posts</option>
      </select>

      <div class="sg-perf" aria-hidden="true">
        <?php printf( '%d categories • %d posts', count( $cat_cards ), wp_count_posts('post')->publish ); ?>
      </div>
    </div>
  </header>

  <!-- GRID SECTION -->
  <section class="sg-section-box fade-in" aria-labelledby="sg-cats-section">
    <h2 id="sg-cats-section" style="margin:0 0 8px;font-size:1.05rem;">Browse by topic</h2>

    <?php if ( empty( $cat_cards ) ) : ?>
      <div class="sg-empty">No categories with posts found.</div>
    <?php else: ?>
      <div id="sg_grid" class="sg-grid" role="list">
        <?php foreach ( $cat_cards as $card ) : 
          // Safe outputs
          $name = esc_html( $card['name'] );
          $desc = wp_trim_words( wp_strip_all_tags( $card['description'] ), 20, '...' );
          $desc = $desc ? esc_html( $desc ) : '';
          $count = (int) $card['count'];
          $link = esc_url( $card['link'] );
          $img  = esc_url( $card['image'] );
        ?>
          <article class="sg-card fade-in" role="listitem" data-name="<?php echo esc_attr( strtolower( $card['name'] ) ); ?>" data-count="<?php echo esc_attr( $count ); ?>">
            <a class="card-link" href="<?php echo $link; ?>">
              <div class="thumb" style="background-image:url('<?php echo $img; ?>');" role="img" aria-label="<?php echo $name; ?> thumbnail"></div>
              <div class="card-body">
                <div style="display:flex; justify-content:space-between; align-items:flex-start; gap:12px;">
                  <div style="flex:1;">
                    <h3 class="cat-name"><?php echo $name; ?></h3>
                    <?php if ( $desc ) : ?><div class="cat-desc"><?php echo $desc; ?></div><?php endif; ?>
                  </div>
                  <div style="text-align:right;">
                    <div class="count"><?php echo $count; ?></div>
                    <a class="btn" href="<?php echo $link; ?>" aria-label="View posts in <?php echo $name; ?>" style="display:inline-block;margin-top:8px;">Open</a>
                  </div>
                </div>
              </div>
            </a>
          </article>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </section>
</main>

<script>
// Client-side search & sort for categories (fast UX)
(function(){
  const grid = document.getElementById('sg_grid');
  if (!grid) return;
  const cards = Array.from(grid.querySelectorAll('.sg-card'));

  // Utility to show/hide card
  function showCard(card, visible){
    card.style.display = visible ? '' : 'none';
  }

  // Search
  const input = document.getElementById('sg_cat_search');
  input.addEventListener('input', function(e){
    const q = (e.target.value || '').trim().toLowerCase();
    cards.forEach(card => {
      const name = card.getAttribute('data-name') || '';
      const visible = name.indexOf(q) !== -1;
      showCard(card, visible);
    });
  });

  // Sort
  const sort = document.getElementById('sg_cat_sort');
  function sortGrid(mode){
    const sorted = cards.slice();
    sorted.sort((a,b) => {
      const an = a.getAttribute('data-name') || '';
      const bn = b.getAttribute('data-name') || '';
      const ac = parseInt(a.getAttribute('data-count')||'0', 10);
      const bc = parseInt(b.getAttribute('data-count')||'0', 10);
      if (mode === 'name_asc') return an.localeCompare(bn);
      if (mode === 'name_desc') return bn.localeCompare(an);
      if (mode === 'count_desc') return bc - ac;
      if (mode === 'count_asc') return ac - bc;
      return an.localeCompare(bn);
    });
    // append in order
    sorted.forEach(el => grid.appendChild(el));
  }
  sort.addEventListener('change', function(e){
    sortGrid(e.target.value);
  });

  // keyboard: focus first card when pressing Enter in search for quick navigation
  input.addEventListener('keydown', function(e){
    if (e.key === 'Enter') {
      const firstVisible = cards.find(c => c.style.display !== 'none');
      if (firstVisible) {
        const link = firstVisible.querySelector('a.card-link');
        if (link) link.focus();
      }
    }
  });

  // initial animate stagger
  document.addEventListener('DOMContentLoaded', function(){
    cards.forEach((c,i) => c.style.animationDelay = (i*40)+'ms');
  });
})();
</script>

<?php get_footer(); ?>
