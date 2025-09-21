<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo( 'charset' ); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="site-header sticky-header" role="banner" aria-label="<?php esc_attr_e( 'Site header', 'sanchitgurukul' ); ?>">
  <div class="container header-inner">

    <!-- LEFT: Logo + YouTube -->
    <div class="brand-group">
      <a class="brand-link" href="<?php echo esc_url( home_url('/') ); ?>">
        <?php
        if ( function_exists( 'the_custom_logo' ) && has_custom_logo() ) {
            the_custom_logo();
        } else {
            echo '<span class="site-title">' . esc_html( get_bloginfo('name') ) . '</span>';
        }
        ?>
      </a>
      <!-- YouTube link -->
      <div class="brand-social">
        <a href="https://www.youtube.com/@sanchitgurukul" target="_blank" rel="noopener" class="youtube-link">
          📺 Subscribe on YouTube
        </a>
      </div>
    </div>

    <!-- CENTER: Navigation -->
    <nav class="boxed-nav" role="navigation" aria-label="<?php esc_attr_e('Primary menu','sanchitgurukul'); ?>">
      <?php
        if ( has_nav_menu( 'primary' ) ) {
            wp_nav_menu( array(
              'theme_location' => 'primary',
              'container'      => false,
              'menu_class'     => 'boxed-menu',
              'items_wrap'     => '<ul class="%2$s">%3$s</ul>',
              'depth'          => 2,
            ) );
        }
      ?>
    </nav>

    <!-- RIGHT: Hit count + Translate + Search + Mobile toggle -->
    <div class="header-right">

      <!-- Hit Count -->
      <div class="hit-count-compact" aria-hidden="false">
      <?php
        if ( ! function_exists( 'sanchit_safe_get_post_views' ) ) {
            function sanchit_safe_get_post_views( $post_id ) {
                $post_id = (int) $post_id;
                if ( ! $post_id ) return 0;
                if ( function_exists( 'sanchit_get_post_views' ) ) {
                    return (int) sanchit_get_post_views( $post_id );
                }
                $meta = get_post_meta( $post_id, 'post_views_count', true );
                return ( $meta === '' || $meta === false ) ? 0 : (int) $meta;
            }
        }

        if ( is_singular( 'post' ) ) {
            $pid = get_queried_object_id();
            $count = sanchit_safe_get_post_views( $pid );
            echo '<span class="hit-count">' . esc_html( $count ) . ' views</span>';
        }
        elseif ( is_home() || is_front_page() ) {
            if ( function_exists( 'sanchit_get_latest_post_views' ) ) {
                $latest = (int) sanchit_get_latest_post_views();
            } else {
                $recent = get_posts( array(
                    'post_type'      => 'post',
                    'posts_per_page' => 1,
                    'post_status'    => 'publish',
                    'fields'         => 'ids',
                ) );
                if ( ! empty( $recent ) ) {
                    $latest = sanchit_safe_get_post_views( (int) $recent[0] );
                } else {
                    $latest = 0;
                }
            }
            echo '<span class="hit-count">Latest post: ' . esc_html( $latest ) . ' views</span>';
        }
      ?>
      </div>

      <!-- Translator Button -->
      <div id="google_translate_element"></div>

      <!-- Search -->
      <form role="search" method="get" class="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
        <label for="site-search" class="screen-reader-text"><?php esc_html_e( 'Search the site', 'sanchitgurukul' ); ?></label>
        <input id="site-search" class="search-input" type="search" name="s" value="<?php echo get_search_query(); ?>" placeholder="<?php esc_attr_e('Search...', 'sanchitgurukul'); ?>">
        <button class="search-btn" type="submit" aria-label="<?php esc_attr_e('Search','sanchitgurukul'); ?>">🔍</button>
      </form>

      <!-- Mobile toggle -->
      <button class="menu-toggle" aria-expanded="false" aria-controls="mobile-menu" aria-label="<?php esc_attr_e('Toggle menu','sanchitgurukul'); ?>">☰</button>
    </div>

  </div> <!-- .container.header-inner -->

  <!-- MOBILE MENU -->
  <div id="mobile-menu" class="mobile-menu" aria-hidden="true">
    <?php
      if ( has_nav_menu( 'primary' ) ) {
        wp_nav_menu( array(
          'theme_location'=>'primary',
          'container'=>false,
          'menu_class'=>'mobile-menu-list',
          'items_wrap'=>'<ul>%3$s</ul>'
        ) );
      } else {
        echo '<ul class="mobile-menu-list">';
        wp_list_pages( array( 'title_li' => '', 'depth'=>1 ) );
        echo '</ul>';
      }
    ?>
  </div>

</header>

<script>
(function(){
  var btns = document.querySelectorAll('.menu-toggle');
  var menu = document.getElementById('mobile-menu');
  if (btns && btns.length && menu) {
    Array.prototype.forEach.call(btns, function(btn){
      btn.addEventListener('click', function(e){
        e.stopPropagation();
        var expanded = this.getAttribute('aria-expanded') === 'true';
        this.setAttribute('aria-expanded', String(!expanded));
        var hidden = menu.getAttribute('aria-hidden') === 'true' || menu.getAttribute('aria-hidden') === null;
        menu.setAttribute('aria-hidden', String(!hidden));
        menu.style.display = hidden ? 'block' : 'none';
      });
    });
    document.addEventListener('click', function(e){
      if (!menu.contains(e.target)) {
        menu.setAttribute('aria-hidden','true');
        menu.style.display = 'none';
        Array.prototype.forEach.call(btns, function(b){ b.setAttribute('aria-expanded','false'); });
      }
    });
  }
})();
</script>

<!-- Google Translate script -->
<script type="text/javascript">
function googleTranslateElementInit() {
  new google.translate.TranslateElement({pageLanguage: 'en'}, 'google_translate_element');
}
</script>
<script type="text/javascript" src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>

<main id="content" class="site-main container" role="main">
