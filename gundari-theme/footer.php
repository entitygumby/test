  <!-- Footer -->
  <footer class="footer">
    <div class="container">
      <div class="footer-top">
        <div class="footer-brand">
          <span class="footer-logo">Gundari</span>
          <span class="footer-logo-sub">Guntawong Residences</span>
          <p class="footer-tagline">by Creation Homes</p>
        </div>
        <div class="footer-links-grid">
          <div class="footer-col">
            <h4><?php esc_html_e( 'Explore', 'gundari' ); ?></h4>
            <ul>
              <li><a href="#vision"><?php esc_html_e( 'Vision', 'gundari' ); ?></a></li>
              <li><a href="#location"><?php esc_html_e( 'Location', 'gundari' ); ?></a></li>
              <li><a href="#designs"><?php esc_html_e( 'Designs', 'gundari' ); ?></a></li>
              <li><a href="#lifestyle"><?php esc_html_e( 'Lifestyle', 'gundari' ); ?></a></li>
            </ul>
          </div>
          <div class="footer-col">
            <h4><?php esc_html_e( 'Packages', 'gundari' ); ?></h4>
            <ul>
              <li><a href="#packages"><?php esc_html_e( 'Essential', 'gundari' ); ?></a></li>
              <li><a href="#packages"><?php esc_html_e( 'Premium', 'gundari' ); ?></a></li>
              <li><a href="#packages"><?php esc_html_e( 'Prestige', 'gundari' ); ?></a></li>
            </ul>
          </div>
          <div class="footer-col">
            <h4><?php esc_html_e( 'Contact', 'gundari' ); ?></h4>
            <ul>
              <li><a href="mailto:sales@creationhomes.com.au"><?php esc_html_e( 'Email Us', 'gundari' ); ?></a></li>
              <li><a href="tel:1300273284">1300 Creation</a></li>
              <li><a href="#register"><?php esc_html_e( 'Register Interest', 'gundari' ); ?></a></li>
            </ul>
          </div>
        </div>
      </div>
      <div class="footer-bottom">
        <p class="footer-disclaimer"><?php esc_html_e( "Disclaimer: All information including artists' impressions, computer-generated images, and photography are provided as a guide only and do not constitute any representation by the vendor or developer. The vendor/developer reserves the right to alter any details, finishes, or specifications without notice. Prices are subject to change. Please contact the sales team for current pricing and availability.", 'gundari' ); ?></p>
        <div class="footer-legal">
          <span>&copy; <?php echo esc_html( date( 'Y' ) ); ?> Creation Homes. <?php esc_html_e( 'All rights reserved.', 'gundari' ); ?></span>
          <div class="footer-legal-links">
            <a href="<?php echo esc_url( get_privacy_policy_url() ); ?>"><?php esc_html_e( 'Privacy Policy', 'gundari' ); ?></a>
            <a href="#"><?php esc_html_e( 'Terms & Conditions', 'gundari' ); ?></a>
          </div>
        </div>
      </div>
    </div>
  </footer>

  <?php wp_footer(); ?>
</body>
</html>
