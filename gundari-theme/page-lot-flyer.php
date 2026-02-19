<?php
/**
 * Template Name: Lot Flyer
 *
 * Standalone print-ready lot flyer page.
 * Assign this template to a WordPress page to make the flyer available
 * at that page's URL (e.g. yoursite.com/lot-flyer/).
 *
 * @package Gundari
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$img_base = esc_url( get_template_directory_uri() . '/images/' );
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo( 'charset' ); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php wp_title( '|', true, 'right' ); ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,500;0,600;1,300;1,400&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
  <style>
    *, *::before, *::after { margin:0; padding:0; box-sizing:border-box; }
    :root {
      --green:#3d6b4a; --green-light:#4a7c59; --gold:#a0863a;
      --bg:#f8f7f4; --bg-alt:#f0eeea; --card:#ffffff;
      --text:#2c2c2a; --text-muted:#5e5d58; --text-dim:#8a8880;
      --border:rgba(0,0,0,0.08);
      --font-serif:'Cormorant Garamond',Georgia,serif;
      --font-sans:'Inter',-apple-system,sans-serif;
    }
    html { font-size:16px; }
    body { font-family:var(--font-sans); color:var(--text); background:#e0e0e0; -webkit-font-smoothing:antialiased; }
    .page { width:210mm; min-height:297mm; background:#fff; margin:20px auto; position:relative; overflow:hidden; box-shadow:0 4px 24px rgba(0,0,0,0.12); }
    @media print {
      body { background:none; margin:0; }
      .page { margin:0; box-shadow:none; page-break-after:always; page-break-inside:avoid; }
      .page:last-child { page-break-after:auto; }
      .flyer-print-bar { display:none !important; }
    }
    @page { size:A4 portrait; margin:0; }

    /* Print bar (screen only) */
    .flyer-print-bar { position:fixed; bottom:0; left:0; right:0; z-index:100; background:var(--green); padding:12px 24px; display:flex; justify-content:center; align-items:center; gap:16px; }
    .flyer-print-bar button { font-family:var(--font-sans); font-size:0.8rem; font-weight:600; letter-spacing:0.1em; text-transform:uppercase; padding:10px 28px; border:none; cursor:pointer; background:#fff; color:var(--green); transition:all 0.2s; }
    .flyer-print-bar button:hover { background:var(--gold); color:#fff; }
    .flyer-print-bar a { font-size:0.7rem; color:rgba(255,255,255,0.7); text-decoration:none; letter-spacing:0.05em; }
    .flyer-print-bar a:hover { color:#fff; }

    .p1-topbar { display:flex; justify-content:space-between; align-items:center; padding:6mm 8mm; background:var(--green); color:#fff; }
    .p1-topbar-logo { font-family:var(--font-serif); font-size:1.1rem; font-weight:400; letter-spacing:0.12em; text-transform:uppercase; }
    .p1-topbar-logo span { font-family:var(--font-sans); font-size:0.55rem; font-weight:400; letter-spacing:0.15em; text-transform:uppercase; opacity:0.7; display:block; margin-top:1px; }
    .p1-topbar-lot { text-align:right; }
    .p1-topbar-lot-num { font-family:var(--font-serif); font-size:1.3rem; font-weight:400; letter-spacing:0.05em; }
    .p1-topbar-lot-elev { font-size:0.55rem; font-weight:500; letter-spacing:0.18em; text-transform:uppercase; opacity:0.7; }
    .p1-hero { width:100%; height:120mm; background:var(--bg-alt); position:relative; overflow:hidden; }
    .p1-hero img { width:100%; height:100%; object-fit:cover; display:block; }
    .p1-hero-badge { position:absolute; bottom:5mm; left:8mm; background:var(--green); color:#fff; padding:2mm 5mm; font-size:0.55rem; font-weight:600; letter-spacing:0.2em; text-transform:uppercase; }
    .p1-hero-price { position:absolute; bottom:5mm; right:8mm; background:rgba(255,255,255,0.95); backdrop-filter:blur(8px); padding:3mm 5mm; text-align:right; }
    .p1-hero-price-from { font-size:0.5rem; font-weight:500; letter-spacing:0.15em; text-transform:uppercase; color:var(--text-dim); display:block; }
    .p1-hero-price-amount { font-family:var(--font-serif); font-size:1.4rem; font-weight:400; color:var(--green); display:block; margin-top:-1px; }
    .p1-title-strip { padding:5mm 8mm; border-bottom:1px solid var(--border); }
    .p1-title { font-family:var(--font-serif); font-size:1.6rem; font-weight:300; color:var(--text); letter-spacing:0.02em; }
    .p1-subtitle { font-size:0.7rem; font-weight:400; color:var(--text-muted); margin-top:1mm; letter-spacing:0.02em; }
    .p1-body { display:grid; grid-template-columns:1fr 1fr; gap:0; min-height:120mm; }
    .p1-inclusions { padding:5mm 6mm 5mm 8mm; border-right:1px solid var(--border); }
    .p1-section-label { font-size:0.5rem; font-weight:600; letter-spacing:0.22em; text-transform:uppercase; color:var(--gold); margin-bottom:3mm; display:flex; align-items:center; gap:2mm; }
    .p1-section-label::before { content:''; width:4mm; height:1px; background:var(--gold); }
    .p1-inc-list { list-style:none; }
    .p1-inc-list li { font-size:0.65rem; font-weight:400; color:var(--text); padding:1.6mm 0; border-bottom:1px solid rgba(0,0,0,0.04); display:flex; align-items:center; gap:2mm; line-height:1.4; }
    .p1-inc-list li:last-child { border-bottom:none; }
    .p1-inc-check { width:3.5mm; height:3.5mm; flex-shrink:0; color:var(--green); }
    .p1-areas { padding:5mm 8mm 5mm 6mm; }
    .p1-area-table { width:100%; border-collapse:collapse; margin-top:1mm; }
    .p1-area-table tr { border-bottom:1px solid rgba(0,0,0,0.04); }
    .p1-area-table tr:last-child { border-bottom:none; }
    .p1-area-table td { padding:2.2mm 0; font-size:0.65rem; vertical-align:middle; }
    .p1-area-table td:first-child { color:var(--text-muted); font-weight:400; }
    .p1-area-table td:last-child { text-align:right; font-weight:600; color:var(--text); font-variant-numeric:tabular-nums; }
    .p1-area-table tr.total-row td { border-top:2px solid var(--green); padding-top:3mm; font-size:0.72rem; }
    .p1-area-table tr.total-row td:last-child { color:var(--green); font-weight:700; font-size:0.8rem; }
    .p1-specs-strip { display:flex; justify-content:center; gap:10mm; padding:4mm 8mm; background:var(--bg); border-top:1px solid var(--border); }
    .p1-spec-item { display:flex; align-items:center; gap:2mm; }
    .p1-spec-icon { width:5mm; height:5mm; color:var(--green); }
    .p1-spec-val { font-size:0.72rem; font-weight:600; color:var(--text); }
    .p1-spec-label { font-size:0.55rem; font-weight:400; color:var(--text-dim); margin-left:0.5mm; }
    .page-footer { padding:3mm 8mm; background:var(--green); color:rgba(255,255,255,0.8); display:flex; justify-content:space-between; align-items:center; font-size:0.45rem; letter-spacing:0.05em; }
    .page-footer a { color:rgba(255,255,255,0.8); text-decoration:none; }
    .page-footer-page { font-weight:500; }
    .p2-topbar { display:flex; justify-content:space-between; align-items:center; padding:5mm 8mm; background:var(--green); color:#fff; }
    .p2-topbar-title { font-family:var(--font-serif); font-size:1.1rem; font-weight:400; letter-spacing:0.08em; }
    .p2-topbar-right { font-size:0.55rem; font-weight:500; letter-spacing:0.15em; text-transform:uppercase; opacity:0.7; }
    .p2-plans { display:grid; grid-template-columns:1fr 1fr; gap:0; min-height:175mm; }
    .p2-plan-cell { padding:4mm 5mm; position:relative; }
    .p2-plan-cell:nth-child(1) { border-right:1px solid var(--border); border-bottom:1px solid var(--border); }
    .p2-plan-cell:nth-child(2) { border-bottom:1px solid var(--border); }
    .p2-plan-cell:nth-child(3) { border-right:1px solid var(--border); }
    .p2-plan-label { font-size:0.5rem; font-weight:600; letter-spacing:0.2em; text-transform:uppercase; color:var(--gold); margin-bottom:2mm; display:flex; align-items:center; gap:2mm; }
    .p2-plan-label::before { content:''; width:3mm; height:1px; background:var(--gold); }
    .p2-plan-svg { width:100%; height:78mm; display:flex; align-items:center; justify-content:center; }
    .p2-plan-svg svg { width:100%; height:100%; }
    .p2-info-bar { display:grid; grid-template-columns:repeat(4,1fr); gap:0; border-top:1px solid var(--border); }
    .p2-info-item { padding:5mm; text-align:center; border-right:1px solid var(--border); }
    .p2-info-item:last-child { border-right:none; }
    .p2-info-label { font-size:0.48rem; font-weight:600; letter-spacing:0.18em; text-transform:uppercase; color:var(--text-dim); margin-bottom:1.5mm; }
    .p2-info-value { font-family:var(--font-serif); font-size:1.2rem; font-weight:400; color:var(--green); }
    .p2-info-unit { font-family:var(--font-sans); font-size:0.5rem; font-weight:400; color:var(--text-dim); display:block; margin-top:0.5mm; }
    .p2-disclaimer { padding:3mm 8mm; background:var(--bg); border-top:1px solid var(--border); }
    .p2-disclaimer p { font-size:0.38rem; line-height:1.6; color:var(--text-dim); }
    .fp-wall { stroke:var(--text); stroke-width:1.8; fill:none; }
    .fp-wall-inner { stroke:var(--text); stroke-width:0.8; fill:none; }
    .fp-door { stroke:var(--text-muted); stroke-width:0.6; fill:none; }
    .fp-window { stroke:var(--green); stroke-width:1.2; fill:none; }
    .fp-dim { font-family:var(--font-sans); font-size:5.5px; fill:var(--text-dim); }
    .fp-room { font-family:var(--font-sans); font-size:6px; fill:var(--text); font-weight:500; text-anchor:middle; }
    .fp-room-sub { font-family:var(--font-sans); font-size:4.5px; fill:var(--text-dim); font-weight:400; text-anchor:middle; }
    .fp-fill-light { fill:#f4f3ef; }
    .fp-fill-green { fill:rgba(74,124,89,0.06); }
    .fp-fill-garage { fill:#eeedea; }
    .sp-lot { stroke:var(--text); stroke-width:1; fill:none; stroke-dasharray:4,2; }
    .sp-house { stroke:var(--green); stroke-width:1.5; fill:rgba(74,124,89,0.08); }
    .sp-garage { stroke:var(--green); stroke-width:1; fill:rgba(74,124,89,0.04); }
    .sp-setback { stroke:var(--text-dim); stroke-width:0.4; fill:none; stroke-dasharray:2,2; }
    .sp-dim-line { stroke:var(--gold); stroke-width:0.5; }
    .sp-dim-text { font-family:var(--font-sans); font-size:5px; fill:var(--gold); font-weight:600; text-anchor:middle; }
    .sp-label { font-family:var(--font-sans); font-size:5px; fill:var(--text-dim); text-anchor:middle; }
    .sp-north { fill:var(--green); }
    .sp-road { fill:#eeedea; stroke:var(--text-dim); stroke-width:0.5; }
    .sp-garden { fill:rgba(74,124,89,0.05); }
  </style>
  <?php wp_head(); ?>
</head>
<body <?php body_class( 'gundari-flyer' ); ?>>
<?php wp_body_open(); ?>

<!-- Print / Back bar -->
<div class="flyer-print-bar">
  <button onclick="window.print()"><?php esc_html_e( 'Print / Save as PDF', 'gundari' ); ?></button>
  <a href="<?php echo esc_url( home_url( '/#designs' ) ); ?>">&larr; <?php esc_html_e( 'Back to Gundari', 'gundari' ); ?></a>
</div>

<!-- PAGE 1 -->
<div class="page" id="page1">
  <div class="p1-topbar">
    <div class="p1-topbar-logo">Gundari<span>Guntawong Residences &mdash; by Creation Homes</span></div>
    <div class="p1-topbar-lot">
      <div class="p1-topbar-lot-num">Lot 12</div>
      <div class="p1-topbar-lot-elev">Elevation A</div>
    </div>
  </div>
  <div class="p1-hero">
    <img src="<?php echo esc_url( $img_base . 'house-1.jpg' ); ?>" alt="<?php esc_attr_e( 'Elevation A — Gundari Guntawong Residences', 'gundari' ); ?>">
    <div class="p1-hero-badge"><?php esc_html_e( 'Turnkey Package', 'gundari' ); ?></div>
    <div class="p1-hero-price">
      <span class="p1-hero-price-from"><?php esc_html_e( 'House & Land From', 'gundari' ); ?></span>
      <span class="p1-hero-price-amount">$1,125,000</span>
    </div>
  </div>
  <div class="p1-title-strip">
    <div class="p1-title">Elevation A &mdash; Contemporary Living</div>
    <div class="p1-subtitle">Contemporary facade with clean lines and modern render finishes &bull; 4 Bed &bull; 2 Bath &bull; 1 Car &bull; Rouse Hill, Sydney&rsquo;s Northwest</div>
  </div>
  <div class="p1-body">
    <div class="p1-inclusions">
      <div class="p1-section-label"><?php esc_html_e( 'Turnkey Inclusions', 'gundari' ); ?></div>
      <ul class="p1-inc-list">
        <?php
        $inclusions = array(
          'Stone benchtops throughout kitchen',
          '900mm stainless steel appliances',
          'Ducted air conditioning',
          'Premium floor tiles to ground floor',
          'Quality carpet to bedrooms & stairs',
          'Downlights throughout',
          'Designer tapware & fixtures',
          'Fully landscaped front & rear yards',
          'Concrete driveway & pathways',
          'Colorbond fencing to boundary',
          'Letterbox & clothesline',
          'Timber look garage door',
          'Alarm system pre-wire',
          'NBN ready',
          'BASIX compliant & energy efficient',
        );
        foreach ( $inclusions as $item ) :
        ?>
        <li>
          <svg class="p1-inc-check" viewBox="0 0 16 16" fill="none"><path d="M3 8.5L6.5 12L13 4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
          <?php echo esc_html( $item ); ?>
        </li>
        <?php endforeach; ?>
      </ul>
    </div>
    <div class="p1-areas">
      <div class="p1-section-label"><?php esc_html_e( 'Area Breakdown', 'gundari' ); ?></div>
      <table class="p1-area-table">
        <tr><td>Ground Floor Living</td><td>68.4 m&sup2;</td></tr>
        <tr><td>Kitchen &amp; Dining</td><td>24.8 m&sup2;</td></tr>
        <tr><td>Laundry &amp; WC</td><td>6.2 m&sup2;</td></tr>
        <tr><td>Garage (Single)</td><td>18.6 m&sup2;</td></tr>
        <tr><td>Entry &amp; Hallway</td><td>8.4 m&sup2;</td></tr>
        <tr><td colspan="2" style="padding:1.5mm 0;border:none;"></td></tr>
        <tr><td style="font-weight:600;color:var(--text);">Ground Floor Total</td><td style="font-weight:700;color:var(--green);">126.4 m&sup2;</td></tr>
        <tr><td colspan="2" style="padding:2mm 0;border:none;"></td></tr>
        <tr><td>Master Suite &amp; Ensuite</td><td>22.6 m&sup2;</td></tr>
        <tr><td>Bedroom 2</td><td>11.2 m&sup2;</td></tr>
        <tr><td>Bedroom 3</td><td>10.4 m&sup2;</td></tr>
        <tr><td>Bedroom 4</td><td>10.0 m&sup2;</td></tr>
        <tr><td>Main Bathroom</td><td>6.8 m&sup2;</td></tr>
        <tr><td>Hallway &amp; Stairs</td><td>7.6 m&sup2;</td></tr>
        <tr><td colspan="2" style="padding:1.5mm 0;border:none;"></td></tr>
        <tr><td style="font-weight:600;color:var(--text);">First Floor Total</td><td style="font-weight:700;color:var(--green);">68.6 m&sup2;</td></tr>
        <tr><td colspan="2" style="padding:2mm 0;border:none;"></td></tr>
        <tr class="total-row"><td>Total Home Area</td><td>195.0 m&sup2;</td></tr>
      </table>
    </div>
  </div>
  <div class="p1-specs-strip">
    <div class="p1-spec-item">
      <svg class="p1-spec-icon" viewBox="0 0 20 20" fill="none"><rect x="2" y="8" width="16" height="10" rx="1" stroke="currentColor" stroke-width="1.2"/><path d="M5 8V6a5 5 0 0110 0v2" stroke="currentColor" stroke-width="1.2"/></svg>
      <span class="p1-spec-val">4</span><span class="p1-spec-label">Bedrooms</span>
    </div>
    <div class="p1-spec-item">
      <svg class="p1-spec-icon" viewBox="0 0 20 20" fill="none"><rect x="2" y="10" width="16" height="6" rx="1" stroke="currentColor" stroke-width="1.2"/><path d="M4 10V7a3 3 0 016 0v3" stroke="currentColor" stroke-width="1.2"/></svg>
      <span class="p1-spec-val">2</span><span class="p1-spec-label">Bathrooms</span>
    </div>
    <div class="p1-spec-item">
      <svg class="p1-spec-icon" viewBox="0 0 20 20" fill="none"><rect x="2" y="6" width="16" height="10" rx="1" stroke="currentColor" stroke-width="1.2"/><path d="M6 16V6M14 16V6M2 11h16" stroke="currentColor" stroke-width="0.8"/></svg>
      <span class="p1-spec-val">1</span><span class="p1-spec-label">Car Space</span>
    </div>
    <div class="p1-spec-item">
      <svg class="p1-spec-icon" viewBox="0 0 20 20" fill="none"><rect x="2" y="2" width="16" height="16" rx="1" stroke="currentColor" stroke-width="1.2"/><path d="M2 7h16M7 7v11" stroke="currentColor" stroke-width="0.8"/></svg>
      <span class="p1-spec-val">195</span><span class="p1-spec-label">m&sup2; Home</span>
    </div>
    <div class="p1-spec-item">
      <svg class="p1-spec-icon" viewBox="0 0 20 20" fill="none"><path d="M3 17L10 3l7 14H3z" stroke="currentColor" stroke-width="1.2" fill="none"/></svg>
      <span class="p1-spec-val">325</span><span class="p1-spec-label">m&sup2; Land</span>
    </div>
  </div>
  <div class="page-footer">
    <span>sales@creationhomes.com.au &bull; 1300 Creation &bull; creationhomes.com.au</span>
    <span class="page-footer-page">Page 1 of 2</span>
  </div>
</div>

<!-- PAGE 2 -->
<div class="page" id="page2">
  <div class="p2-topbar">
    <div class="p2-topbar-title">Lot 12 &mdash; Floor Plans &amp; Site Plan</div>
    <div class="p2-topbar-right">Elevation A &bull; Gundari Guntawong</div>
  </div>
  <div class="p2-plans">
    <!-- Ground Floor -->
    <div class="p2-plan-cell">
      <div class="p2-plan-label">Ground Floor</div>
      <div class="p2-plan-svg">
        <svg viewBox="0 0 220 200" xmlns="http://www.w3.org/2000/svg">
          <rect x="10" y="10" width="200" height="180" class="fp-wall"/>
          <rect x="10" y="10" width="55" height="75" class="fp-wall"/><rect x="11" y="11" width="53" height="73" class="fp-fill-garage"/>
          <text x="37" y="48" class="fp-room">Garage</text><text x="37" y="56" class="fp-room-sub">3.0 x 6.0m</text>
          <line x1="18" y1="10" x2="56" y2="10" stroke="#a0863a" stroke-width="2"/>
          <rect x="65" y="10" width="40" height="35" class="fp-wall-inner"/><rect x="66" y="11" width="38" height="33" class="fp-fill-green"/><text x="85" y="30" class="fp-room">Entry</text>
          <rect x="105" y="10" width="30" height="35" class="fp-wall-inner"/><text x="120" y="30" class="fp-room">WC</text>
          <rect x="135" y="10" width="35" height="35" class="fp-wall-inner"/><text x="152" y="30" class="fp-room">Ldy</text>
          <rect x="170" y="10" width="40" height="35" class="fp-wall-inner"/><rect x="171" y="11" width="38" height="33" class="fp-fill-light"/><text x="190" y="26" class="fp-room">Stairs</text>
          <line x1="175" y1="15" x2="205" y2="15" stroke="var(--text-dim)" stroke-width="0.4"/><line x1="175" y1="19" x2="205" y2="19" stroke="var(--text-dim)" stroke-width="0.4"/><line x1="175" y1="23" x2="205" y2="23" stroke="var(--text-dim)" stroke-width="0.4"/><line x1="175" y1="27" x2="205" y2="27" stroke="var(--text-dim)" stroke-width="0.4"/><line x1="175" y1="31" x2="205" y2="31" stroke="var(--text-dim)" stroke-width="0.4"/><line x1="175" y1="35" x2="205" y2="35" stroke="var(--text-dim)" stroke-width="0.4"/><line x1="175" y1="39" x2="205" y2="39" stroke="var(--text-dim)" stroke-width="0.4"/>
          <rect x="10" y="85" width="120" height="105" class="fp-wall-inner"/><rect x="11" y="86" width="118" height="103" class="fp-fill-green"/><text x="70" y="132" class="fp-room">Living</text><text x="70" y="141" class="fp-room-sub">5.4 x 4.8m</text>
          <line x1="10" y1="135" x2="130" y2="135" class="fp-wall-inner" stroke-dasharray="3,2"/><text x="70" y="165" class="fp-room">Dining</text><text x="70" y="174" class="fp-room-sub">3.6 x 4.8m</text>
          <rect x="130" y="45" width="80" height="60" class="fp-wall-inner"/><rect x="131" y="46" width="78" height="58" class="fp-fill-light"/><text x="170" y="74" class="fp-room">Kitchen</text><text x="170" y="83" class="fp-room-sub">4.2 x 3.2m</text>
          <rect x="145" y="70" width="50" height="6" fill="var(--text-dim)" opacity="0.3" rx="1"/>
          <rect x="130" y="105" width="80" height="85" class="fp-wall-inner"/><rect x="131" y="106" width="78" height="83" class="fp-fill-light"/><text x="170" y="145" class="fp-room">Meals</text><text x="170" y="154" class="fp-room-sub">4.2 x 3.6m</text>
          <line x1="30" y1="190" x2="110" y2="190" class="fp-window"/><line x1="210" y1="120" x2="210" y2="180" class="fp-window"/><line x1="145" y1="190" x2="195" y2="190" class="fp-window"/>
          <path d="M125 190 Q125 178 135 178" class="fp-door"/>
          <text x="110" y="198" class="fp-dim">10.5m</text><text x="215" y="100" class="fp-dim" transform="rotate(90,215,100)">12.0m</text>
        </svg>
      </div>
    </div>
    <!-- First Floor -->
    <div class="p2-plan-cell">
      <div class="p2-plan-label">First Floor</div>
      <div class="p2-plan-svg">
        <svg viewBox="0 0 220 200" xmlns="http://www.w3.org/2000/svg">
          <rect x="50" y="10" width="160" height="180" class="fp-wall"/>
          <rect x="10" y="10" width="40" height="100" stroke="var(--text-dim)" stroke-width="0.6" fill="none" stroke-dasharray="3,2"/><text x="30" y="55" class="fp-room-sub" style="fill:var(--text-dim)">Void</text>
          <rect x="50" y="10" width="40" height="35" class="fp-wall-inner"/><rect x="51" y="11" width="38" height="33" class="fp-fill-light"/><text x="70" y="26" class="fp-room">Stairs</text>
          <line x1="55" y1="15" x2="83" y2="15" stroke="var(--text-dim)" stroke-width="0.4"/><line x1="55" y1="19" x2="83" y2="19" stroke="var(--text-dim)" stroke-width="0.4"/><line x1="55" y1="23" x2="83" y2="23" stroke="var(--text-dim)" stroke-width="0.4"/><line x1="55" y1="27" x2="83" y2="27" stroke="var(--text-dim)" stroke-width="0.4"/><line x1="55" y1="31" x2="83" y2="31" stroke="var(--text-dim)" stroke-width="0.4"/><line x1="55" y1="35" x2="83" y2="35" stroke="var(--text-dim)" stroke-width="0.4"/><line x1="55" y1="39" x2="83" y2="39" stroke="var(--text-dim)" stroke-width="0.4"/>
          <rect x="50" y="100" width="85" height="90" class="fp-wall-inner"/><rect x="51" y="101" width="83" height="88" class="fp-fill-green"/><text x="92" y="142" class="fp-room">Master</text><text x="92" y="151" class="fp-room-sub">4.2 x 3.6m</text>
          <rect x="50" y="45" width="40" height="55" class="fp-wall-inner"/><rect x="51" y="46" width="38" height="53" class="fp-fill-light"/><text x="70" y="72" class="fp-room">Ensuite</text><text x="70" y="80" class="fp-room-sub">2.4 x 2.0m</text>
          <rect x="90" y="45" width="45" height="30" class="fp-wall-inner"/><rect x="91" y="46" width="43" height="28" class="fp-fill-light"/><text x="112" y="63" class="fp-room">WIR</text>
          <rect x="90" y="75" width="45" height="25" class="fp-wall-inner"/><text x="112" y="91" class="fp-room-sub">Hall</text>
          <rect x="135" y="45" width="40" height="55" class="fp-wall-inner"/><rect x="136" y="46" width="38" height="53" class="fp-fill-light"/><text x="155" y="72" class="fp-room">Bath</text><text x="155" y="80" class="fp-room-sub">2.4 x 2.0m</text>
          <rect x="135" y="100" width="75" height="45" class="fp-wall-inner"/><rect x="136" y="101" width="73" height="43" class="fp-fill-green"/><text x="172" y="123" class="fp-room">Bed 2</text><text x="172" y="132" class="fp-room-sub">3.2 x 3.0m</text>
          <rect x="135" y="145" width="75" height="45" class="fp-wall-inner"/><rect x="136" y="146" width="73" height="43" class="fp-fill-green"/><text x="172" y="168" class="fp-room">Bed 3</text><text x="172" y="177" class="fp-room-sub">3.0 x 3.0m</text>
          <rect x="175" y="10" width="35" height="35" class="fp-wall-inner"/><rect x="176" y="11" width="33" height="33" class="fp-fill-green"/><text x="192" y="30" class="fp-room">Bed 4</text>
          <rect x="90" y="10" width="25" height="35" class="fp-wall-inner"/><text x="102" y="30" class="fp-room-sub">Linen</text>
          <line x1="60" y1="190" x2="125" y2="190" class="fp-window"/><line x1="210" y1="110" x2="210" y2="138" class="fp-window"/><line x1="210" y1="155" x2="210" y2="183" class="fp-window"/><line x1="185" y1="10" x2="205" y2="10" class="fp-window"/>
        </svg>
      </div>
    </div>
    <!-- Site Plan -->
    <div class="p2-plan-cell">
      <div class="p2-plan-label">Site Plan</div>
      <div class="p2-plan-svg">
        <svg viewBox="0 0 220 200" xmlns="http://www.w3.org/2000/svg">
          <rect x="0" y="0" width="220" height="22" class="sp-road"/><text x="110" y="14" class="sp-label" style="font-size:6px;fill:var(--text-muted)">STREET</text>
          <rect x="15" y="22" width="190" height="170" class="sp-lot"/><rect x="16" y="23" width="188" height="168" class="sp-garden"/>
          <line x1="15" y1="50" x2="205" y2="50" class="sp-setback"/><text x="210" y="38" class="fp-dim" style="font-size:4px">4.5m setback</text>
          <rect x="30" y="50" width="135" height="115" class="sp-house" rx="1"/>
          <rect x="30" y="50" width="40" height="52" class="sp-garage" rx="1"/><text x="50" y="78" class="sp-label" style="font-weight:600;fill:var(--green)">Garage</text>
          <rect x="32" y="22" width="36" height="28" fill="#ddd" stroke="var(--text-dim)" stroke-width="0.4" rx="1"/><text x="50" y="38" class="sp-label">D/way</text>
          <text x="110" y="108" style="font-family:var(--font-sans);font-size:7px;fill:var(--green);font-weight:600;text-anchor:middle">HOUSE</text>
          <text x="110" y="117" style="font-family:var(--font-sans);font-size:5px;fill:var(--text-muted);text-anchor:middle">195.0 m&sup2;</text>
          <line x1="15" y1="172" x2="205" y2="172" class="sp-setback"/>
          <rect x="90" y="165" width="50" height="18" stroke="var(--green)" stroke-width="0.8" fill="rgba(74,124,89,0.04)" rx="1"/><text x="115" y="177" class="sp-label" style="font-size:4.5px;fill:var(--green)">Alfresco</text>
          <g transform="translate(190,170)"><polygon points="0,-12 -4,0 0,-3 4,0" class="sp-north"/><text x="0" y="8" style="font-family:var(--font-sans);font-size:5px;fill:var(--green);font-weight:700;text-anchor:middle">N</text></g>
          <line x1="15" y1="17" x2="15" y2="22" class="sp-dim-line"/><line x1="205" y1="17" x2="205" y2="22" class="sp-dim-line"/><line x1="15" y1="19" x2="205" y2="19" class="sp-dim-line"/><text x="110" y="17" class="sp-dim-text">10.5m Frontage</text>
          <line x1="208" y1="22" x2="215" y2="22" class="sp-dim-line"/><line x1="208" y1="192" x2="215" y2="192" class="sp-dim-line"/><line x1="212" y1="22" x2="212" y2="192" class="sp-dim-line"/><text x="212" y="110" class="sp-dim-text" transform="rotate(90,212,110)">31.0m Depth</text>
          <text x="22" y="145" class="fp-dim" style="font-size:3.5px" transform="rotate(-90,22,145)">0.9m</text><text x="172" y="145" class="fp-dim" style="font-size:3.5px" transform="rotate(-90,172,145)">1.5m</text>
        </svg>
      </div>
    </div>
    <!-- Key Dimensions -->
    <div class="p2-plan-cell" style="display:flex;flex-direction:column;justify-content:center;padding:6mm 8mm;">
      <div class="p2-plan-label"><?php esc_html_e( 'Key Dimensions', 'gundari' ); ?></div>
      <table class="p1-area-table" style="margin-top:2mm;">
        <tr><td>Land Size</td><td>325 m&sup2;</td></tr>
        <tr><td>House Size</td><td>195.0 m&sup2;</td></tr>
        <tr><td>Ground Floor</td><td>126.4 m&sup2;</td></tr>
        <tr><td>First Floor</td><td>68.6 m&sup2;</td></tr>
        <tr><td>Frontage</td><td>10.5m</td></tr>
        <tr><td>Lot Depth</td><td>31.0m</td></tr>
        <tr><td>Building Coverage</td><td>60%</td></tr>
      </table>
      <div style="margin-top:5mm;padding-top:4mm;border-top:1px solid var(--border);">
        <div class="p2-plan-label" style="margin-bottom:2mm;"><?php esc_html_e( 'Location Highlights', 'gundari' ); ?></div>
        <table class="p1-area-table">
          <tr><td>Tallawong Metro</td><td style="color:var(--green)">Walking</td></tr>
          <tr><td>Rouse Hill Town Centre</td><td style="color:var(--green)">5 min</td></tr>
          <tr><td>Schools &amp; Childcare</td><td style="color:var(--green)">Nearby</td></tr>
          <tr><td>Sydney CBD (Metro)</td><td style="color:var(--green)">~50 min</td></tr>
        </table>
      </div>
      <div style="margin-top:5mm;padding:3mm 4mm;background:var(--bg);border:1px solid var(--border);text-align:center;">
        <div style="font-size:0.5rem;font-weight:600;letter-spacing:0.15em;text-transform:uppercase;color:var(--gold);margin-bottom:1mm;"><?php esc_html_e( 'Register Your Interest', 'gundari' ); ?></div>
        <div style="font-size:0.65rem;font-weight:400;color:var(--text);">sales@creationhomes.com.au</div>
        <div style="font-size:0.65rem;font-weight:400;color:var(--text);">1300 Creation</div>
      </div>
    </div>
  </div>
  <div class="p2-info-bar">
    <div class="p2-info-item"><div class="p2-info-label">Land Size</div><div class="p2-info-value">325</div><span class="p2-info-unit">square metres</span></div>
    <div class="p2-info-item"><div class="p2-info-label">House Size</div><div class="p2-info-value">195</div><span class="p2-info-unit">square metres</span></div>
    <div class="p2-info-item"><div class="p2-info-label">Frontage</div><div class="p2-info-value">10.5</div><span class="p2-info-unit">metres</span></div>
    <div class="p2-info-item"><div class="p2-info-label">From</div><div class="p2-info-value">$1.125M</div><span class="p2-info-unit">house &amp; land</span></div>
  </div>
  <div class="p2-disclaimer">
    <p><?php esc_html_e( "Disclaimer: All plans, images, and specifications are indicative only and subject to change without notice. Floor plans are not to scale. Areas are approximate and may vary. The vendor/developer reserves the right to alter any details, finishes, or specifications. Furniture and landscaping shown are for illustration purposes only and are not included unless specified. Prices are subject to change.", 'gundari' ); ?> &copy; <?php echo esc_html( date( 'Y' ) ); ?> Creation Homes.</p>
  </div>
  <div class="page-footer">
    <span>sales@creationhomes.com.au &bull; 1300 Creation &bull; creationhomes.com.au</span>
    <span class="page-footer-page">Page 2 of 2</span>
  </div>
</div>

<?php wp_footer(); ?>
</body>
</html>
