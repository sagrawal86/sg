<?php
/**
 * Index Template — Sanchit Gurukul (all categories overview)
 * Save as: index.php in your active theme folder
 *
 * Features:
 * - Grid of all categories (attractive cards)
 * - Category thumbnail (if set), fallback color block
 * - Category name, description, post count
 * - Link to category archive page
 */

if ( ! defined( 'ABSPATH' ) ) exit;
get_header();

$all_cats = get_categories( array( 'hide_empty' => false, 'orderby' => 'name' ) );
?>

<style>
@import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap');
:root { --accent:#0a6573; --accent-2:#0f4c5c; --muted:#6b7280; --card-bg:#ffffff; }
body{ font-family: 'Inter', system-ui, -apple-system, "Segoe UI", Roboto, Arial, sans-serif; -webkit-font-smoothing:antialiased; -moz-osx-font-smoothing:grayscale; }


:root { --accent:#0a6573; --accent-2:#0f4c5c; --muted:#6b7280; --card-bg:#ffffff; }
body{ background:#f6f8f9; margin:0; font-family:Inter, system-ui, -apple-system, "Segoe UI", Roboto, Arial; color:#0f172a; }
.container-wide{ max-width:1240px; margin:0 auto; padding:28px; box-sizing:border-box; }

.sg-cat-grid{ display:grid; grid-template-columns:repeat(3,1fr); gap:20px; }
.sg-cat-card{ background:#fff; border-radius:14px; border:1px solid #eaeaea; box-shadow:0 8px 18px rgba(10,20,40,0.06); overflow:hidden; transition:transform .22s ease, box-shadow .22s ease; display:flex; flex-direction:column; }
.sg-cat-card:hover{ transform:translateY(-6px); box-shadow:0 16px 28px rgba(10,20,40,0.1); }
.sg-cat-thumb{ width:100%; height:160px; object-fit:cover; display:block; background:#f0f4f8; }
.sg-cat-body{ padding:16px; flex:1; display:flex; flex-direction:column; justify-content:space-between; }
.sg-cat-title{ font-size:1.2rem; font-weight:800; color:var(--accent-2); margin:0 0 6px; }
.sg-cat-desc{ font-size:0.92rem; color:#555; margin-bottom:10px; }
.sg-cat-meta{ font-size:0.85rem; color:var(--muted); margin-bottom:12px; }
.sg-cat-link{ margin-top:auto; text-decoration:none; font-weight:700; color:var(--accent); font-size:0.95rem; }

@media(max-width:900px){ .sg-cat-grid{ grid-template-columns:repeat(2,1fr); } }
@media(max-width:600px){ .sg-cat-grid{ grid-template-columns:1fr; } }
</style>

<main id="primary" class="site-main container-wide">

  <header style="text-align:center; margin-bottom:28px;">
    <h1 style="font-size:2rem; font-weight:800; margin:0;">Explore Categories</h1>
    <p style="color:#555; margin-top:6px;">Browse all categories to find tutorials, how-to guides, and resources.</p>
  </header>

  <div class="sg-cat-grid">
    <?php foreach ( $all_cats as $c ) : if ( isset($c->count) && $c->count === 0 ) continue; ?>
      <article class="sg-cat-card fade-in">
        <?php
          // Attempt to fetch category image (if using plugins like ACF or taxonomy images)
          $thumb_id = get_term_meta( $c->term_id, 'thumbnail_id', true );
          $thumb_url = $thumb_id ? wp_get_attachment_url( $thumb_id ) : '';
        ?>
        <?php if ( $thumb_url ) : ?>
          <img src="<?php echo esc_url( $thumb_url ); ?>" alt="<?php echo esc_attr( $c->name ); ?>" class="sg-cat-thumb" />
        <?php else: ?>
          <div class="sg-cat-thumb" style="display:flex;align-items:center;justify-content:center;color:#888;font-size:1rem;font-weight:600;">
            <?php echo esc_html( strtoupper( substr( $c->name, 0, 1 ) ) ); ?>
          </div>
        <?php endif; ?>

        <div class="sg-cat-body">
          <h2 class="sg-cat-title"><?php echo esc_html( $c->name ); ?></h2>
          <?php if ( ! empty( $c->description ) ) : ?>
            <p class="sg-cat-desc"><?php echo esc_html( $c->description ); ?></p>
          <?php endif; ?>
          <div class="sg-cat-meta"><?php echo (int) $c->count; ?> posts</div>
          <a class="sg-cat-link" href="<?php echo esc_url( get_category_link( $c->term_id ) ); ?>">View posts →</a>
        </div>
      </article>
    <?php endforeach; ?>
  </div>

</main>

<?php get_footer(); ?>
