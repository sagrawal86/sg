<?php
/* Template Name: Contact Page */
get_header();
?>

<main id="primary" class="site-main container contact-page">
  
  <header class="page-header">
    <h1 class="page-title"><?php the_title(); ?></h1>
  </header>

  <section class="contact-content" style="display:flex; flex-wrap:wrap; align-items:flex-start; gap:40px; margin-top:20px;">
    
    <!-- Left: Contact Form -->
    <div class="contact-form-wrapper" style="flex:1; min-width:300px;">
      <p>
        Have questions, feedback, or collaboration ideas?  
        Use the form below to reach out and we’ll get back to you as soon as possible.
      </p>
      <?php 
      // Contact Form 7 shortcode
      echo do_shortcode('[contact-form-7 id="c971255" title="Contact form 1"]'); 
      ?>
    </div>

    <!-- Right: Logo -->
    <div class="contact-logo" style="flex:1; min-width:250px; display:flex; justify-content:center; align-items:center;">
      <?php
      if ( function_exists( 'the_custom_logo' ) && has_custom_logo() ) {
          the_custom_logo();
      } else {
          echo '<img src="' . esc_url( get_template_directory_uri() . '/assets/logo.png' ) . '" alt="Site Logo" style="max-width:100%; height:auto;">';
      }
      ?>
    </div>

  </section>

</main>

<?php get_footer(); ?>
