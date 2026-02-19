<?php
/**
 * Front Page Template
 *
 * @package Gundari
 */

get_header();
?>

  <!-- Hero Section -->
  <section class="hero" id="hero">
    <div class="hero-bg">
      <div class="hero-bg-image" style="background-image: url('<?php echo gundari_image_url( 'house-3.jpg' ); ?>');"></div>
      <div class="hero-gradient"></div>
    </div>
    <div class="hero-content">
      <div class="hero-badge reveal"><?php esc_html_e( 'Now Selling', 'gundari' ); ?></div>
      <h1 class="hero-title reveal">
        <span class="hero-title-line">Gundari</span>
        <span class="hero-title-accent"><?php esc_html_e( 'Guntawong Residences', 'gundari' ); ?></span>
      </h1>
      <p class="hero-subtitle reveal"><?php esc_html_e( "Premium turnkey living in the heart of Rouse Hill, Sydney's Northwest", 'gundari' ); ?></p>
      <div class="hero-actions reveal">
        <a href="#designs" class="btn btn-primary"><?php esc_html_e( 'Explore Designs', 'gundari' ); ?></a>
        <a href="#register" class="btn btn-outline"><?php esc_html_e( 'Register Interest', 'gundari' ); ?></a>
      </div>
      <div class="hero-meta reveal">
        <div class="hero-meta-item">
          <span class="hero-meta-value">From $1.125M</span>
          <span class="hero-meta-label"><?php esc_html_e( 'House & Land', 'gundari' ); ?></span>
        </div>
        <div class="hero-meta-divider"></div>
        <div class="hero-meta-item">
          <span class="hero-meta-value">4 Bed / 2 Bath</span>
          <span class="hero-meta-label"><?php esc_html_e( 'Premium Layouts', 'gundari' ); ?></span>
        </div>
        <div class="hero-meta-divider"></div>
        <div class="hero-meta-item">
          <span class="hero-meta-value"><?php esc_html_e( 'Turnkey', 'gundari' ); ?></span>
          <span class="hero-meta-label"><?php esc_html_e( 'Ready to Move In', 'gundari' ); ?></span>
        </div>
      </div>
    </div>
    <div class="hero-scroll">
      <span><?php esc_html_e( 'Scroll to explore', 'gundari' ); ?></span>
      <div class="hero-scroll-line"></div>
    </div>
  </section>

  <!-- Vision Section -->
  <section class="section section-vision" id="vision">
    <div class="container">
      <div class="split-layout">
        <div class="split-content">
          <span class="section-tag reveal"><?php esc_html_e( 'The Vision', 'gundari' ); ?></span>
          <h2 class="section-title reveal"><?php echo wp_kses_post( __( 'Where Urban<br>Meets Tranquility', 'gundari' ) ); ?></h2>
          <p class="section-text reveal"><?php esc_html_e( 'Gundari Guntawong Residences strikes a harmonious balance between urban convenience and natural tranquility. Nestled in the thriving heart of Rouse Hill, each home has been thoughtfully designed to deliver premium living without compromise.', 'gundari' ); ?></p>
          <p class="section-text reveal"><?php echo wp_kses_post( __( "With over 10,000 homes delivered nationally, Creation Homes brings an unmatched level of expertise and quality to every residence. This is more than a home &mdash; it's a lifestyle crafted for modern Australian families.", 'gundari' ) ); ?></p>
          <div class="stats-row reveal">
            <div class="stat">
              <span class="stat-number" data-count="10000">0</span><span class="stat-plus">+</span>
              <span class="stat-label"><?php esc_html_e( 'Homes Delivered', 'gundari' ); ?></span>
            </div>
            <div class="stat">
              <span class="stat-number" data-count="2000">0</span><span class="stat-plus">+</span>
              <span class="stat-label"><?php esc_html_e( 'Homes Per Year', 'gundari' ); ?></span>
            </div>
            <div class="stat">
              <span class="stat-number">$3.5B</span>
              <span class="stat-label"><?php esc_html_e( 'Development Pipeline', 'gundari' ); ?></span>
            </div>
          </div>
        </div>
        <div class="split-image reveal">
          <div class="image-frame">
            <div class="image-placeholder vision-img">
              <img src="<?php echo gundari_image_url( 'house-1.jpg' ); ?>" alt="<?php esc_attr_e( "Gundari Guntawong Residences — Artist's Impression", 'gundari' ); ?>">
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Location Section -->
  <section class="section section-location" id="location">
    <div class="location-bg"></div>
    <div class="container">
      <div class="text-center">
        <span class="section-tag reveal"><?php esc_html_e( 'Prime Location', 'gundari' ); ?></span>
        <h2 class="section-title reveal"><?php echo wp_kses_post( __( "The Heart of<br>Sydney's Northwest", 'gundari' ) ); ?></h2>
        <p class="section-text section-text-center reveal"><?php esc_html_e( 'Ideally situated in Rouse Hill, Gundari offers unparalleled connectivity with the Tallawong Metro Station just moments away, connecting you to the heart of Sydney.', 'gundari' ); ?></p>
      </div>
      <div class="location-grid reveal">
        <div class="location-card">
          <div class="location-card-icon">
            <svg viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
              <circle cx="24" cy="24" r="23" stroke="currentColor" stroke-width="1"/>
              <path d="M24 12 L24 36 M18 18 L24 12 L30 18" stroke="currentColor" stroke-width="1.5" fill="none"/>
            </svg>
          </div>
          <h3 class="location-card-title"><?php esc_html_e( 'Tallawong Metro', 'gundari' ); ?></h3>
          <p class="location-card-text"><?php esc_html_e( 'Direct metro access connecting you to Sydney CBD, Macquarie Park, and Chatswood in minutes', 'gundari' ); ?></p>
          <span class="location-card-distance"><?php esc_html_e( 'Walking Distance', 'gundari' ); ?></span>
        </div>
        <div class="location-card">
          <div class="location-card-icon">
            <svg viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
              <circle cx="24" cy="24" r="23" stroke="currentColor" stroke-width="1"/>
              <rect x="14" y="16" width="20" height="16" rx="2" stroke="currentColor" stroke-width="1.5" fill="none"/>
              <path d="M14 22 L24 28 L34 22" stroke="currentColor" stroke-width="1.5" fill="none"/>
            </svg>
          </div>
          <h3 class="location-card-title"><?php esc_html_e( 'Rouse Hill Town Centre', 'gundari' ); ?></h3>
          <p class="location-card-text"><?php esc_html_e( 'World-class shopping, dining, and entertainment precinct at your doorstep', 'gundari' ); ?></p>
          <span class="location-card-distance"><?php esc_html_e( '5 min drive', 'gundari' ); ?></span>
        </div>
        <div class="location-card">
          <div class="location-card-icon">
            <svg viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
              <circle cx="24" cy="24" r="23" stroke="currentColor" stroke-width="1"/>
              <path d="M16 32 C16 32 18 20 24 20 C30 20 32 32 32 32" stroke="currentColor" stroke-width="1.5" fill="none"/>
              <circle cx="24" cy="17" r="3" stroke="currentColor" stroke-width="1.5" fill="none"/>
            </svg>
          </div>
          <h3 class="location-card-title"><?php esc_html_e( 'Quality Schools', 'gundari' ); ?></h3>
          <p class="location-card-text"><?php esc_html_e( 'Proposed Rouse Hill High School plus existing childcare, primary, and secondary options nearby', 'gundari' ); ?></p>
          <span class="location-card-distance"><?php esc_html_e( 'Moments Away', 'gundari' ); ?></span>
        </div>
        <div class="location-card">
          <div class="location-card-icon">
            <svg viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
              <circle cx="24" cy="24" r="23" stroke="currentColor" stroke-width="1"/>
              <path d="M16 30 Q20 18 24 22 Q28 26 32 16" stroke="currentColor" stroke-width="1.5" fill="none"/>
              <circle cx="24" cy="22" r="2" fill="currentColor"/>
            </svg>
          </div>
          <h3 class="location-card-title"><?php esc_html_e( 'Green Spaces', 'gundari' ); ?></h3>
          <p class="location-card-text"><?php esc_html_e( 'Bountiful parks, walking trails, and community spaces providing natural retreat', 'gundari' ); ?></p>
          <span class="location-card-distance"><?php esc_html_e( 'At Your Doorstep', 'gundari' ); ?></span>
        </div>
      </div>
    </div>
  </section>

  <!-- Designs Section -->
  <section class="section section-designs" id="designs">
    <div class="container">
      <span class="section-tag reveal"><?php esc_html_e( 'Home Designs', 'gundari' ); ?></span>
      <h2 class="section-title reveal"><?php echo wp_kses_post( __( 'Architectural<br>Excellence', 'gundari' ) ); ?></h2>
      <p class="section-text reveal"><?php esc_html_e( 'Each elevation has been carefully crafted to deliver a contemporary streetscape that reflects modern Australian living. Choose from a range of premium facades, each with distinctive character and timeless appeal.', 'gundari' ); ?></p>
    </div>

    <div class="designs-showcase">
      <div class="designs-track" id="designsTrack">
        <?php
        $elevations = array(
          array(
            'name'  => 'Elevation A',
            'desc'  => 'Contemporary facade with clean lines and modern render finishes',
            'image' => 'house-1.jpg',
            'flyer' => 'lot-flyer',
          ),
          array(
            'name'  => 'Elevation B',
            'desc'  => 'Striking double-storey design with feature cladding and landscaped frontage',
            'image' => 'house-2.jpg',
            'flyer' => '',
          ),
          array(
            'name'  => 'Elevation C',
            'desc'  => 'Elegant proportions with premium brick and render combination',
            'image' => 'house-3.jpg',
            'flyer' => '',
          ),
          array(
            'name'  => 'Elevation D',
            'desc'  => 'Grand facade with integrated garage and statement entry portico',
            'image' => 'house-4.jpg',
            'flyer' => '',
          ),
          array(
            'name'  => 'Elevation E',
            'desc'  => 'Modern architectural lines with textured feature walls and pitched roofline',
            'image' => 'house-5.jpg',
            'flyer' => '',
          ),
        );

        foreach ( $elevations as $elevation ) :
        ?>
        <div class="design-card reveal">
          <div class="design-card-image">
            <div class="image-placeholder design-img">
              <img src="<?php echo gundari_image_url( $elevation['image'] ); ?>" alt="<?php echo esc_attr( $elevation['name'] ); ?>">
            </div>
          </div>
          <div class="design-card-info">
            <h3><?php echo esc_html( $elevation['name'] ); ?></h3>
            <p><?php echo esc_html( $elevation['desc'] ); ?></p>
            <ul class="design-specs">
              <li><strong>4</strong> <?php esc_html_e( 'Bedrooms', 'gundari' ); ?></li>
              <li><strong>2</strong> <?php esc_html_e( 'Bathrooms', 'gundari' ); ?></li>
              <li><strong>1</strong> <?php esc_html_e( 'Car Space', 'gundari' ); ?></li>
            </ul>
            <?php if ( ! empty( $elevation['flyer'] ) ) : ?>
            <a href="<?php echo esc_url( home_url( '/' . $elevation['flyer'] . '/' ) ); ?>" class="btn btn-outline btn-flyer" target="_blank"><?php esc_html_e( 'View Lot Flyer', 'gundari' ); ?></a>
            <?php endif; ?>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- Lifestyle Section -->
  <section class="section section-lifestyle" id="lifestyle">
    <div class="container">
      <div class="split-layout split-reverse">
        <div class="split-content">
          <span class="section-tag reveal"><?php esc_html_e( 'The Lifestyle', 'gundari' ); ?></span>
          <h2 class="section-title reveal"><?php echo wp_kses_post( __( 'Designed for<br>Living Well', 'gundari' ) ); ?></h2>
          <p class="section-text reveal"><?php echo wp_kses_post( __( 'Every Gundari home is delivered as a premium turnkey package &mdash; move in and start living from day one. No hidden costs, no compromises, just exceptional quality throughout.', 'gundari' ) ); ?></p>

          <div class="features-list reveal">
            <div class="feature-item">
              <div class="feature-icon">
                <svg viewBox="0 0 32 32" fill="none"><path d="M6 26 L16 6 L26 26 Z" stroke="currentColor" stroke-width="1.5" fill="none"/></svg>
              </div>
              <div>
                <h4><?php esc_html_e( 'Premium Finishes', 'gundari' ); ?></h4>
                <p><?php esc_html_e( 'Stone benchtops, quality fixtures, and designer selections throughout', 'gundari' ); ?></p>
              </div>
            </div>
            <div class="feature-item">
              <div class="feature-icon">
                <svg viewBox="0 0 32 32" fill="none"><rect x="4" y="4" width="24" height="24" rx="4" stroke="currentColor" stroke-width="1.5" fill="none"/><path d="M10 16 L14 20 L22 12" stroke="currentColor" stroke-width="1.5"/></svg>
              </div>
              <div>
                <h4><?php esc_html_e( 'Turnkey Delivery', 'gundari' ); ?></h4>
                <p><?php esc_html_e( 'Complete landscaping, driveways, fencing, and letterbox included', 'gundari' ); ?></p>
              </div>
            </div>
            <div class="feature-item">
              <div class="feature-icon">
                <svg viewBox="0 0 32 32" fill="none"><circle cx="16" cy="16" r="12" stroke="currentColor" stroke-width="1.5" fill="none"/><path d="M16 8 L16 16 L22 16" stroke="currentColor" stroke-width="1.5"/></svg>
              </div>
              <div>
                <h4><?php esc_html_e( 'Thoughtful Design', 'gundari' ); ?></h4>
                <p><?php esc_html_e( 'Open-plan living areas designed for both entertaining and everyday comfort', 'gundari' ); ?></p>
              </div>
            </div>
            <div class="feature-item">
              <div class="feature-icon">
                <svg viewBox="0 0 32 32" fill="none"><path d="M4 24 C4 24 10 8 16 16 C22 24 28 8 28 8" stroke="currentColor" stroke-width="1.5" fill="none"/></svg>
              </div>
              <div>
                <h4><?php esc_html_e( 'Energy Efficient', 'gundari' ); ?></h4>
                <p><?php esc_html_e( 'Sustainable design principles for lower running costs and comfortable living', 'gundari' ); ?></p>
              </div>
            </div>
          </div>
        </div>
        <div class="split-image reveal">
          <div class="image-frame">
            <div class="image-placeholder lifestyle-img">
              <img src="<?php echo gundari_image_url( 'house-2.jpg' ); ?>" alt="<?php esc_attr_e( 'Gundari Guntawong Residences — Lifestyle Living', 'gundari' ); ?>">
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Packages Section -->
  <section class="section section-packages" id="packages">
    <div class="container">
      <div class="text-center">
        <span class="section-tag reveal"><?php esc_html_e( 'House & Land Packages', 'gundari' ); ?></span>
        <h2 class="section-title reveal"><?php echo wp_kses_post( __( 'Your Dream Home<br>Starts Here', 'gundari' ) ); ?></h2>
        <p class="section-text section-text-center reveal"><?php esc_html_e( "Premium turnkey house and land packages now selling. Every package includes complete landscaping, driveway, fencing, and all the premium inclusions you'd expect.", 'gundari' ); ?></p>
      </div>

      <div class="packages-grid reveal">
        <div class="package-card">
          <div class="package-header">
            <span class="package-type"><?php esc_html_e( 'Essential', 'gundari' ); ?></span>
            <div class="package-price">
              <span class="package-from"><?php esc_html_e( 'From', 'gundari' ); ?></span>
              <span class="package-amount">$1,125,000</span>
            </div>
          </div>
          <div class="package-details">
            <div class="package-spec-row">
              <span><?php esc_html_e( 'Bedrooms', 'gundari' ); ?></span><span>4</span>
            </div>
            <div class="package-spec-row">
              <span><?php esc_html_e( 'Bathrooms', 'gundari' ); ?></span><span>2</span>
            </div>
            <div class="package-spec-row">
              <span><?php esc_html_e( 'Car Spaces', 'gundari' ); ?></span><span>1</span>
            </div>
            <div class="package-spec-row">
              <span><?php esc_html_e( 'Turnkey', 'gundari' ); ?></span><span><?php esc_html_e( 'Included', 'gundari' ); ?></span>
            </div>
            <div class="package-spec-row">
              <span><?php esc_html_e( 'Landscaping', 'gundari' ); ?></span><span><?php esc_html_e( 'Included', 'gundari' ); ?></span>
            </div>
          </div>
          <a href="#register" class="btn btn-primary btn-full"><?php esc_html_e( 'Enquire Now', 'gundari' ); ?></a>
        </div>

        <div class="package-card package-featured">
          <div class="package-badge"><?php esc_html_e( 'Most Popular', 'gundari' ); ?></div>
          <div class="package-header">
            <span class="package-type"><?php esc_html_e( 'Premium', 'gundari' ); ?></span>
            <div class="package-price">
              <span class="package-from"><?php esc_html_e( 'From', 'gundari' ); ?></span>
              <span class="package-amount">$1,450,000</span>
            </div>
          </div>
          <div class="package-details">
            <div class="package-spec-row">
              <span><?php esc_html_e( 'Bedrooms', 'gundari' ); ?></span><span>4</span>
            </div>
            <div class="package-spec-row">
              <span><?php esc_html_e( 'Bathrooms', 'gundari' ); ?></span><span>2</span>
            </div>
            <div class="package-spec-row">
              <span><?php esc_html_e( 'Car Spaces', 'gundari' ); ?></span><span>1</span>
            </div>
            <div class="package-spec-row">
              <span><?php esc_html_e( 'Turnkey', 'gundari' ); ?></span><span><?php esc_html_e( 'Included', 'gundari' ); ?></span>
            </div>
            <div class="package-spec-row">
              <span><?php esc_html_e( 'Landscaping', 'gundari' ); ?></span><span><?php esc_html_e( 'Included', 'gundari' ); ?></span>
            </div>
            <div class="package-spec-row">
              <span><?php esc_html_e( 'Upgraded Finishes', 'gundari' ); ?></span><span><?php esc_html_e( 'Included', 'gundari' ); ?></span>
            </div>
          </div>
          <a href="#register" class="btn btn-primary btn-full"><?php esc_html_e( 'Enquire Now', 'gundari' ); ?></a>
        </div>

        <div class="package-card">
          <div class="package-header">
            <span class="package-type"><?php esc_html_e( 'Prestige', 'gundari' ); ?></span>
            <div class="package-price">
              <span class="package-from"><?php esc_html_e( 'From', 'gundari' ); ?></span>
              <span class="package-amount">$1,963,000</span>
            </div>
          </div>
          <div class="package-details">
            <div class="package-spec-row">
              <span><?php esc_html_e( 'Bedrooms', 'gundari' ); ?></span><span>4</span>
            </div>
            <div class="package-spec-row">
              <span><?php esc_html_e( 'Bathrooms', 'gundari' ); ?></span><span>2</span>
            </div>
            <div class="package-spec-row">
              <span><?php esc_html_e( 'Car Spaces', 'gundari' ); ?></span><span>1</span>
            </div>
            <div class="package-spec-row">
              <span><?php esc_html_e( 'Turnkey', 'gundari' ); ?></span><span><?php esc_html_e( 'Included', 'gundari' ); ?></span>
            </div>
            <div class="package-spec-row">
              <span><?php esc_html_e( 'Landscaping', 'gundari' ); ?></span><span><?php esc_html_e( 'Premium', 'gundari' ); ?></span>
            </div>
            <div class="package-spec-row">
              <span><?php esc_html_e( 'Corner / Premium Lot', 'gundari' ); ?></span><span><?php esc_html_e( 'Included', 'gundari' ); ?></span>
            </div>
          </div>
          <a href="#register" class="btn btn-primary btn-full"><?php esc_html_e( 'Enquire Now', 'gundari' ); ?></a>
        </div>
      </div>
    </div>
  </section>

  <!-- Register Section -->
  <section class="section section-register" id="register">
    <div class="container">
      <div class="register-layout">
        <div class="register-content">
          <span class="section-tag reveal"><?php esc_html_e( 'Get in Touch', 'gundari' ); ?></span>
          <h2 class="section-title reveal"><?php echo wp_kses_post( __( 'Register<br>Your Interest', 'gundari' ) ); ?></h2>
          <p class="section-text reveal"><?php esc_html_e( 'Be among the first to secure your place at Gundari Guntawong Residences. Register your interest today and our team will be in touch with exclusive package details and availability.', 'gundari' ); ?></p>
          <div class="register-contact reveal">
            <div class="contact-item">
              <svg viewBox="0 0 24 24" fill="none" width="20" height="20"><path d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" stroke="currentColor" stroke-width="1.5"/></svg>
              <span>sales@creationhomes.com.au</span>
            </div>
            <div class="contact-item">
              <svg viewBox="0 0 24 24" fill="none" width="20" height="20"><path d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" stroke="currentColor" stroke-width="1.5"/></svg>
              <span>1300 Creation</span>
            </div>
          </div>
        </div>
        <div class="register-form-wrap reveal">
          <form class="register-form" id="registerForm">
            <?php wp_nonce_field( 'gundari_register_nonce', 'gundari_nonce_field' ); ?>
            <div class="form-row">
              <div class="form-group">
                <label for="firstName"><?php esc_html_e( 'First Name', 'gundari' ); ?></label>
                <input type="text" id="firstName" name="firstName" required placeholder="<?php esc_attr_e( 'Your first name', 'gundari' ); ?>">
              </div>
              <div class="form-group">
                <label for="lastName"><?php esc_html_e( 'Last Name', 'gundari' ); ?></label>
                <input type="text" id="lastName" name="lastName" required placeholder="<?php esc_attr_e( 'Your last name', 'gundari' ); ?>">
              </div>
            </div>
            <div class="form-group">
              <label for="email"><?php esc_html_e( 'Email Address', 'gundari' ); ?></label>
              <input type="email" id="email" name="email" required placeholder="you@example.com">
            </div>
            <div class="form-group">
              <label for="phone"><?php esc_html_e( 'Phone Number', 'gundari' ); ?></label>
              <input type="tel" id="phone" name="phone" placeholder="04XX XXX XXX">
            </div>
            <div class="form-group">
              <label for="interest"><?php esc_html_e( "I'm interested in", 'gundari' ); ?></label>
              <select id="interest" name="interest">
                <option value=""><?php esc_html_e( 'Select a package', 'gundari' ); ?></option>
                <option value="essential"><?php echo esc_html__( 'Essential', 'gundari' ) . ' — From $1,125,000'; ?></option>
                <option value="premium"><?php echo esc_html__( 'Premium', 'gundari' ) . ' — From $1,450,000'; ?></option>
                <option value="prestige"><?php echo esc_html__( 'Prestige', 'gundari' ) . ' — From $1,963,000'; ?></option>
                <option value="general"><?php esc_html_e( 'General Enquiry', 'gundari' ); ?></option>
              </select>
            </div>
            <div class="form-group">
              <label for="message"><?php esc_html_e( 'Message (Optional)', 'gundari' ); ?></label>
              <textarea id="message" name="message" rows="3" placeholder="<?php esc_attr_e( "Tell us about what you're looking for...", 'gundari' ); ?>"></textarea>
            </div>
            <button type="submit" class="btn btn-primary btn-full"><?php esc_html_e( 'Submit Registration', 'gundari' ); ?></button>
            <p class="form-disclaimer"><?php esc_html_e( 'By submitting, you agree to receive communications from Creation Homes regarding Gundari Guntawong Residences. Your information will be handled in accordance with our privacy policy.', 'gundari' ); ?></p>
          </form>
          <div class="form-success" id="formSuccess">
            <svg viewBox="0 0 64 64" fill="none" width="64" height="64">
              <circle cx="32" cy="32" r="30" stroke="#4a7c59" stroke-width="2"/>
              <path d="M20 32 L28 40 L44 24" stroke="#4a7c59" stroke-width="2.5"/>
            </svg>
            <h3><?php esc_html_e( 'Thank You', 'gundari' ); ?></h3>
            <p><?php esc_html_e( 'Your registration has been received. Our team will be in touch shortly with exclusive details about Gundari Guntawong Residences.', 'gundari' ); ?></p>
          </div>
        </div>
      </div>
    </div>
  </section>

<?php get_footer(); ?>
