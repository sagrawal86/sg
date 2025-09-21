<?php
/**
 * Template Name: Category Listing (Enhanced)
 * Usage: copy this file and set $cat_slug to your category slug for each page.
 */

get_header();

// ---- CONFIG ----
$cat_slug = 'tools-and-resources-cat'; // <- change this to 'tutorials-cat' or 'tools-and-resources-cat' for other pages
$posts_per_page = 11;

// determine paged and search term
$paged = get_query_var('paged') ? intval(get_query_var('paged')) : 1;
$search_term = isset($_GET['s']) ? sanitize_text_field(wp_unslash($_GET['s'])) : '';

// build query
$args = array(
    'post_type'      => 'post',
    'posts_per_page' => $posts_per_page,
    'paged'          => $paged,
    's'              => $search_term,
    'category_name'  => $cat_slug,
    'orderby'        => 'date',
    'order'          => 'DESC',
);

$query = new WP_Query($args);
$total_found = (int) $query->found_posts;
$cat_obj = get_category_by_slug( $cat_slug );
$cat_name = $cat_obj ? $cat_obj->name : ucfirst(str_replace('-', ' ', $cat_slug));
?>

<div class="cat-listing container" style="max-width:1200px;margin:0 auto;padding:32px;">

  <header style="text-align:center;margin-bottom:22px;">
    <h1 style="margin:0 0 6px;"><?php the_title(); ?></h1>
    <div style="color:#666;font-size:15px;">
      Showing <strong><?php echo esc_html( $total_found ); ?></strong> articles in <strong><?php echo esc_html( $cat_name ); ?></strong>
    </div>
  </header>

  <!-- search -->
  <div style="text-align:center;margin:20px 0 28px;">
    <form role="search" method="get" action="<?php echo esc_url( home_url('/') ); ?>" style="display:inline-block;">
      <input type="hidden" name="cat" value="<?php echo esc_attr( get_cat_ID( $cat_slug ) ); ?>">
      <input type="search" name="s" value="<?php echo esc_attr( $search_term ); ?>" placeholder="Search <?php echo esc_attr( $cat_name ); ?>..."
             style="padding:10px 12px;border:1px solid #ddd;border-radius:8px 0 0 8px;min-width:260px;width:320px;box-sizing:border-box;">
      <button type="submit" style="padding:10px 14px;border:0;background:#0f4c5c;color:#fff;border-radius:0 8px 8px 0;cursor:pointer;">Search</button>
    </form>
  </div>

  <!-- grid -->
  <div class="listing-grid" style="display:grid; grid-template-columns: repeat(3, 1fr); gap:20px; align-items:start;">

    <?php if ( $query->have_posts() ) : 
        $index = 0;
        while ( $query->have_posts() ) : $query->the_post(); $index++; ?>

          <article class="listing-card"<?php if($index===1) echo ' data-first="true"'; ?> style="background:#fff;border:1px solid #eee;border-radius:12px;overflow:hidden;transition:transform .28s cubic-bezier(.2,.9,.2,1), box-shadow .28s;">

            <?php if ( has_post_thumbnail() ) : ?>
              <a href="<?php the_permalink(); ?>" class="listing-thumb" style="display:block;">
                <?php 
                  if ( $index === 1 ) {
                    // larger image for first post
                    the_post_thumbnail( 'large', array( 'style' => 'width:100%;height:320px;object-fit:cover;display:block;' ) );
                  } else {
                    the_post_thumbnail( 'medium', array( 'style' => 'width:100%;height:180px;object-fit:cover;display:block;' ) );
                  }
                ?>
              </a>
            <?php else : ?>
              <div style="<?php echo $index===1 ? 'height:320px;' : 'height:180px;'; ?> background:#f5f7fa;"></div>
            <?php endif; ?>

            <div class="listing-body" style="padding:16px 18px 20px;">
              <h2 style="margin:0 0 8px;font-size:1.15rem;line-height:1.25;">
                <a href="<?php the_permalink(); ?>" style="color:#0f2130;text-decoration:none;"><?php the_title(); ?></a>
              </h2>

              <div style="font-size:13px;color:#8a8f96;margin-bottom:10px;">
                <?php echo esc_html( get_the_date() ); ?> &middot; <?php echo (int) get_comments_number(); ?> comments
              </div>

              <p style="color:#444;margin:0 0 12px;line-height:1.5;">
                <?php
                  if ( $index === 1 ) {
                    // a little longer excerpt for first post
                    echo esc_html( wp_trim_words( get_the_excerpt(), 40 ) );
                  } else {
                    echo esc_html( wp_trim_words( get_the_excerpt(), 20 ) );
                  }
                ?>
              </p>

              <div style="display:flex;justify-content:space-between;align-items:center;">
                <a href="<?php the_permalink(); ?>" style="color:#0f4c5c;font-weight:600;text-decoration:none;">Read more →</a>
                <span style="font-size:13px;color:#777;"><?php echo esc_html( get_post_meta( get_the_ID(), 'post_views_count', true ) ?: '0' ); ?> views</span>
              </div>
            </div>

          </article>

    <?php
        endwhile;
      else : ?>
        <div style="grid-column:1/-1;padding:24px;background:#fff;border:1px solid #eee;border-radius:10px;">No posts found.</div>
    <?php endif; ?>
  </div>

  <!-- Pagination (Prev / numeric / Next) -->
  <?php
  if ( $query->max_num_pages > 1 ) :
      $big = 999999999;
      $pages = paginate_links( array(
          'base'      => str_replace( $big, '%#%', esc_url( get_pagenum_link( $big ) ) ),
          'format'    => '?paged=%#%',
          'current'   => max( 1, $paged ),
          'total'     => $query->max_num_pages,
          'type'      => 'array',
          'prev_text' => '« Prev',
          'next_text' => 'Next »',
      ) );
      if ( is_array( $pages ) ) : ?>
        <nav class="listing-pagination" aria-label="Pagination" style="margin-top:26px;text-align:center;">
          <ul style="display:inline-flex;gap:10px;list-style:none;padding:0;margin:0;">
            <?php foreach ( $pages as $p ) : 
                // wrap numeric links & highlight current
                echo '<li style="margin:0;">' . $p . '</li>';
            endforeach; ?>
          </ul>
        </nav>
  <?php
      endif;
  endif;
  ?>

</div>

<!-- Styles: hover, responsive, big-first behaviour -->
<style>
/* first card larger: make it span 2 columns on wide screens */
.listing-grid > article[data-first="true"] {
  grid-column: span 2;
}

/* hover */
.listing-grid .listing-card:hover {
  transform: translateY(-8px);
  box-shadow: 0 14px 40px rgba(12,20,30,0.12);
}

/* pagination styles - target anchor elements inside paginate_links output */
.listing-pagination a {
  display:inline-block;
  min-width:40px;
  padding:8px 12px;
  border-radius:8px;
  border:1px solid #e6e6e6;
  color:#0f4c5c;
  background:#fff;
  text-decoration:none;
}
.listing-pagination .current {
  background:#0f4c5c !important;
  color:#fff !important;
  border-color:#0f4c5c !important;
}

/* responsive: on smaller screens stack into 1 column; first card becomes full width */
@media (max-width:980px) {
  .listing-grid { grid-template-columns: repeat(2,1fr); }
  .listing-grid > article[data-first="true"] { grid-column: span 2; }
}
@media (max-width:640px) {
  .listing-grid { grid-template-columns: 1fr; }
  .listing-grid > article[data-first="true"] { grid-column: auto; }
  .listing-grid .listing-card { border-radius:10px; }
}
</style>

<?php
// cleanup
wp_reset_postdata();
get_footer();
