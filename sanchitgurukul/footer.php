<?php
/**
 * Footer template for Sanchit Gurukul theme
 */
?>

<footer class="site-footer" role="contentinfo">
  <div class="container footer-inner">

    <!-- LEFT: Logo + Links -->
    <div class="footer-column footer-brand">
      <a href="<?php echo esc_url( home_url('/') ); ?>" class="footer-logo">
        <?php
        if ( function_exists( 'the_custom_logo' ) && has_custom_logo() ) {
            the_custom_logo();
        } else {
            echo '<span class="site-title">' . esc_html( get_bloginfo('name') ) . '</span>';
        }
        ?>
      </a>

      <ul class="footer-links">
		<li><a href="<?php echo esc_url( home_url('/About/') ); ?>"><?php esc_html_e('About Me','sanchitgurukul'); ?></a></li>
        <li><a href="<?php echo esc_url( home_url('/privacy/') ); ?>"><?php esc_html_e('Privacy Policy','sanchitgurukul'); ?></a></li>
        <li><a href="<?php echo esc_url( home_url('/disclaimer/') ); ?>"><?php esc_html_e('Disclaimer','sanchitgurukul'); ?></a></li>
      </ul>
    </div>

    <!-- CENTER: About -->
    <div class="footer-column footer-about">
      <p><strong>Welcome to Sanchit Gurukul</strong>, your space for IT education where knowledge meets technology. In today’s digital age, continuous learning is the key to unlocking your potential and staying ahead in the ever-changing tech landscape.</p>
      <p><strong>About this Blog</strong><br>
      The blog shares tutorials, insights, and perspectives on IT and technology. It is not a substitute for professional advice. Views expressed are those of the authors and do not necessarily reflect the official policy or position of any organization.</p>
      <p class="footer-credit">Designed by <strong>Sanchit Agrawal</strong></p>
    </div>

    <!-- RIGHT: Newsletter -->
    <div class="footer-column footer-newsletter">
      <h4><?php esc_html_e('Newsletter','sanchitgurukul'); ?></h4>
      <p><?php esc_html_e("Join our newsletter for practical tutorials, how-tos, and the latest tech news from Sanchit Gurukul — delivered weekly so you can learn and build faster.", "sanchitgurukul"); ?></p>
      <form method="post" action="mailto:admin@sanchitgurukul.com" class="newsletter-form">
        <input type="email" name="email" placeholder="Type your email…" required>
        <button type="submit"><?php esc_html_e('Subscribe','sanchitgurukul'); ?></button>
      </form>
      <p class="newsletter-contact">admin@sanchitgurukul.com</p>
    </div>

  </div><!-- .footer-inner -->

  <!-- Do Not Sell Button -->
  <div class="do-not-sell-wrapper" style="margin-top:20px; text-align:center;">
    <button class="do-not-sell-btn" onclick="openDoNotSellModal()">
      Do Not Sell or Share My Personal Information
    </button>
  </div>

  <div class="footer-bottom">
    <p>&copy; <?php echo date('Y'); ?> <?php bloginfo('name'); ?>. All rights reserved.</p>
  </div>
</footer>

<!-- Modal Popup -->
<div id="doNotSellModal" class="do-not-sell-modal" style="display:none;">
  <div class="do-not-sell-content">
    <span class="close-btn" onclick="closeDoNotSellModal()">&times;</span>
    <h2>Your Privacy Choices</h2>
    <p>
      At <strong>Sanchit Gurukul</strong>, we respect your privacy.  
      If you do not wish for your personal information to be sold or shared,  
      please submit your request using the form below:
    </p>
    <?php echo do_shortcode('[contact-form-7 id="c971255" title="Do Not Sell Form"]'); ?>
  </div>
</div>

<?php wp_footer(); ?>
<script>
function openDoNotSellModal(){
  document.getElementById("doNotSellModal").style.display = "flex";
}
function closeDoNotSellModal(){
  document.getElementById("doNotSellModal").style.display = "none";
}
window.onclick = function(event) {
  var modal = document.getElementById("doNotSellModal");
  if (event.target == modal) {
    modal.style.display = "none";
  }
}
</script>
</body>
</html>
