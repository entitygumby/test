<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo( 'charset' ); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

  <!-- Preloader -->
  <div class="preloader" id="preloader">
    <div class="preloader-inner">
      <div class="preloader-line"></div>
      <span class="preloader-text">Gundari</span>
    </div>
  </div>

  <!-- Navigation -->
  <nav class="nav" id="nav">
    <div class="nav-inner">
      <a href="<?php echo esc_url( home_url( '/' ) ); ?>#hero" class="nav-logo">
        <span class="nav-logo-main">Gundari</span>
        <span class="nav-logo-sub">by Creation Homes</span>
      </a>
      <button class="nav-toggle" id="navToggle" aria-label="<?php esc_attr_e( 'Toggle menu', 'gundari' ); ?>">
        <span></span>
        <span></span>
        <span></span>
      </button>
      <ul class="nav-links" id="navLinks">
        <li><a href="#vision"><?php esc_html_e( 'Vision', 'gundari' ); ?></a></li>
        <li><a href="#location"><?php esc_html_e( 'Location', 'gundari' ); ?></a></li>
        <li><a href="#designs"><?php esc_html_e( 'Designs', 'gundari' ); ?></a></li>
        <li><a href="#lifestyle"><?php esc_html_e( 'Lifestyle', 'gundari' ); ?></a></li>
        <li><a href="#packages"><?php esc_html_e( 'Packages', 'gundari' ); ?></a></li>
        <li><a href="#register" class="nav-cta"><?php esc_html_e( 'Register Interest', 'gundari' ); ?></a></li>
      </ul>
    </div>
  </nav>
