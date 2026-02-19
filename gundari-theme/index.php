<?php
/**
 * Main template file (fallback).
 *
 * This is a single-page theme. All content is displayed via front-page.php.
 * This file exists as a required WordPress fallback.
 *
 * @package Gundari
 */

get_header();
?>

<section class="section" id="content">
  <div class="container text-center">
    <h2 class="section-title"><?php esc_html_e( 'Gundari Guntawong Residences', 'gundari' ); ?></h2>
    <p class="section-text section-text-center"><?php esc_html_e( 'Please set a static front page in Settings > Reading to display the full Gundari experience.', 'gundari' ); ?></p>
    <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn btn-primary"><?php esc_html_e( 'Go Home', 'gundari' ); ?></a>
  </div>
</section>

<?php get_footer(); ?>
