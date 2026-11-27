<?php
/**
 * High-End Services Directory Page
 * Location: views/frontend/services-index.php
 */
require __DIR__ . '/partials/header.php';
?>

<style>
.srv-dir-hero {
  background: linear-gradient(135deg, #000B2A 0%, #001540 55%, #001E5A 100%);
  padding: 130px 5% 75px;
  color: #FFFFFF;
  text-align: center;
  position: relative;
  overflow: hidden;
  border-bottom: 1px solid rgba(220,148,35,0.18);
}
.srv-dir-eyebrow {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  font-size: 11px;
  font-weight: 800;
  letter-spacing: 2px;
  text-transform: uppercase;
  color: var(--gm-luxury-gold);
  background: rgba(220, 148, 35, 0.12);
  border: 1px solid rgba(220, 148, 35, 0.3);
  padding: 6px 14px;
  border-radius: 20px;
  margin-bottom: 16px;
}
.srv-dir-h1 {
  font-size: clamp(2.3rem, 4vw, 3.4rem);
  font-weight: 800;
  line-height: 1.18;
  letter-spacing: -0.5px;
  color: #FFFFFF;
  margin-bottom: 18px;
}
.srv-dir-sub {
  font-size: 16px;
  color: #94A3B8;
  max-width: 700px;
  margin: 0 auto;
  line-height: 1.65;
}

/* Services Grid */
.srv-dir-grid-sec {
  background: #F8FAFC;
  padding: 90px 5%;
}
.srv-dir-card-item {
  background: #FFFFFF;
  border: 1px solid #E2E8F0;
  border-radius: 18px;
  overflow: hidden;
  box-shadow: 0 10px 30px rgba(0, 21, 64, 0.04);
  display: flex;
  flex-direction: column;
  height: 100%;
  transition: transform 0.28s ease, box-shadow 0.28s ease, border-color 0.28s ease;
  text-decoration: none;
  color: inherit;
}
.srv-dir-card-item:hover {
  transform: translateY(-6px);
  border-color: var(--gm-luxury-gold);
  box-shadow: 0 18px 45px rgba(0, 21, 64, 0.12);
}
.srv-dir-img-box {
  height: 220px;
  width: 100%;
  background: #001540;
  position: relative;
  overflow: hidden;
}
.srv-dir-img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  transition: transform 0.4s ease;
}
.srv-dir-card-item:hover .srv-dir-img {
  transform: scale(1.05);
}
.srv-dir-badge-pill {
  position: absolute;
  top: 14px;
  left: 14px;
  background: rgba(0, 15, 50, 0.88);
  border: 1px solid rgba(220,148,35,0.4);
  color: var(--gm-luxury-gold);
  padding: 4px 12px;
  border-radius: 20px;
  font-size: 11px;
  font-weight: 750;
  letter-spacing: 0.5px;
  backdrop-filter: blur(8px);
}
.srv-dir-card-body {
  padding: 28px 24px;
  display: flex;
  flex-direction: column;
  flex-grow: 1;
}
.srv-dir-card-title {
  font-size: 19px;
  font-weight: 750;
  color: #001540;
  margin-bottom: 10px;
  line-height: 1.3;
}
.srv-dir-card-desc {
  font-size: 14px;
  color: #64748B;
  line-height: 1.6;
  margin-bottom: 22px;
}
.srv-dir-card-footer {
  margin-top: auto;
  padding-top: 16px;
  border-top: 1px solid #F1F5F9;
  display: flex;
  align-items: center;
  justify-content: space-between;
}
.srv-dir-card-action {
  font-size: 13.5px;
  font-weight: 700;
  color: var(--gm-luxury-gold);
  display: flex;
  align-items: center;
  gap: 5px;
}
</style>

<!-- ══════════════════════════════════════════════════
     HERO BANNER
══════════════════════════════════════════════════ -->
<section class="srv-dir-hero">
  <div class="container" style="max-width: 1100px;">
    
    <div class="srv-dir-eyebrow">
      <i class="bi bi-grid-fill"></i> JEWELLERY ERP SOLUTIONS
    </div>

    <h1 class="srv-dir-h1">
      Jewellery ERP Solutions for Retail, Manufacturing &amp; Wholesale
    </h1>

    <p class="srv-dir-sub mb-4">
      GoldMatrix provides jewellery ERP solutions for retailers, manufacturers, wholesalers and bullion businesses. Explore software for showroom billing, production and jobwork, wholesale trading, inventory audits, digital catalogues and financial workflows. Each solution is designed around jewellery-business processes, with features depending on the selected modules and configuration.
    </p>

    <a href="#solutions-grid" class="btn btn-warning text-dark fw-bold px-4 py-3">
      <span>Explore GoldMatrix Solutions</span>
      <i class="bi bi-arrow-down ms-1"></i>
    </a>

  </div>
</section>

<!-- ══════════════════════════════════════════════════
     SERVICES GRID (6 CORE PILLARS)
══════════════════════════════════════════════════ -->
<section class="srv-dir-grid-sec" id="solutions-grid">
  <div class="container-fluid px-3 px-xl-5" style="max-width: 1440px;">
    
    <div class="text-center mb-5">
      <h2 class="h2 fw-bold text-dark mb-3">Jewellery Software Solutions for Different Business Needs</h2>
      <p class="text-muted mx-auto" style="max-width: 760px; font-size: 15.5px; line-height: 1.65;">
        Choose the GoldMatrix solution that matches your business workflow. The available features, integrations and market-specific settings can be reviewed in a product demonstration.
      </p>
    </div>

    <?php
    $serviceOverrides = [
      'jewelry-retail-pos-software' => [
        'category' => 'Retail POS & Billing Automation',
        'title'    => 'Jewellery Retail POS and Showroom Management',
        'desc'     => 'Manage showroom billing with tools for live gold-rate valuation, purity calculations, sales estimates and jewellery transactions. GoldMatrix helps bring counter billing and related business records into the jewellery ERP workflow. Confirm the supported billing options and setup requirements for your store.',
        'cta'      => 'Explore Retail POS',
      ],
      'jewelry-manufacturing-software' => [
        'category' => 'Manufacturing & Jobwork Management',
        'title'    => 'Jewellery Manufacturing Software',
        'desc'     => 'Record production workflows such as metal issue and receipt, jobwork slips, stone setting and production payroll. GoldMatrix helps teams keep production information organised across the configured stages of a jewellery job.',
        'cta'      => 'Explore Manufacturing',
      ],
      'wholesale-bullion-management' => [
        'category' => 'Wholesale & Bullion Operations',
        'title'    => 'Wholesale Jewellery & Bullion Trading ERP',
        'desc'     => 'Manage wholesale orders, bullion transactions, metal-rate fixing, inter-branch stock transfers and business-party ledgers. GoldMatrix brings these wholesale workflows together so teams can review order and account information in one system.',
        'cta'      => 'Explore Wholesale & Bullion',
      ],
      'rfid-jewelry-automation' => [
        'category' => 'Inventory & RFID Technology',
        'title'    => 'RFID and Barcode Jewellery Inventory',
        'desc'     => 'Use compatible RFID and barcode tools to scan tagged jewellery and compare scan results with inventory records. This can support stock audits across counters, trays and storage locations. Audit speed and results depend on the tags, readers, stock setup and scanning process.',
        'cta'      => 'Explore Inventory & RFID',
      ],
      'jewelry-ecommerce-catalog' => [
        'category' => 'Online Showroom & Catalogue',
        'title'    => 'Jewellery E-Commerce, Digital Catalogue & Mobile App',
        'desc'     => 'Present jewellery items in a digital catalogue with product details and images. Share collections through supported channels such as WhatsApp, and review available online-store connections and stock-sync options for your configuration.',
        'cta'      => 'Explore Digital Catalogue',
      ],
      'jewelry-accounting-gst-software' => [
        'category' => 'Accounting & Financial Management',
        'title'    => 'Jewellery Billing, Accounting & Financial Workflows',
        'desc'     => 'Manage tax invoices, dual-metal accounting, profit-and-loss statements and financial reports through configured GoldMatrix workflows. E-invoicing, E-Way bill and other tax-related functions depend on the market, applicable requirements and selected configuration. Confirm availability for your location before choosing a setup.',
        'cta'      => 'Explore Accounting & Financial Management',
      ],
    ];
    ?>

    <div class="row g-4">
      <?php foreach ($services as $srv):
        $ov = $serviceOverrides[$srv['slug']] ?? null;
        $cardCategory = $ov['category'] ?? $srv['category'];
        $cardTitle    = $ov['title']    ?? $srv['title'];
        $cardDesc     = $ov['desc']     ?? $srv['hero_subtitle'];
        $cardCta      = $ov['cta']      ?? 'Explore Solution';
      ?>
        <div class="col-lg-4 col-md-6">
          <a href="/services/<?= e($srv['slug']) ?>" class="srv-dir-card-item">
            
            <div class="srv-dir-img-box">
              <img src="<?= e($srv['hero_image']) ?>" alt="<?= e($cardTitle) ?>" class="srv-dir-img" loading="lazy">
              <div class="srv-dir-badge-pill"><?= e($srv['badge']) ?></div>
            </div>

            <div class="srv-dir-card-body">
              <div class="text-uppercase fw-bold fs-11 text-muted mb-1" style="letter-spacing:1px;"><?= e($cardCategory) ?></div>
              <h3 class="srv-dir-card-title"><?= e($cardTitle) ?></h3>
              <p class="srv-dir-card-desc"><?= e($cardDesc) ?></p>

              <div class="srv-dir-card-footer">
                <span class="srv-dir-card-action">
                  <span><?= e($cardCta) ?></span>
                  <i class="bi bi-arrow-right"></i>
                </span>
              </div>
            </div>

          </a>
        </div>
      <?php endforeach; ?>
    </div>

  </div>
</section>

<!-- ══════════════════════════════════════════════════
     BOTTOM CTA
══════════════════════════════════════════════════ -->
<section style="background: #0F172A; padding: 75px 5%; color: #FFFFFF; text-align: center; border-top: 1px solid #1E293B;">
  <div class="container" style="max-width: 850px;">
    <h2 class="h2 fw-bold text-white mb-3">See Which Jewellery ERP Solution Fits Your Business</h2>
    <p class="mb-4 mx-auto" style="color: #94A3B8; max-width: 680px; font-size: 15.5px; line-height: 1.7;">
      Tell us whether you manage a showroom, wholesale operation, manufacturing workflow or multiple business functions. The GoldMatrix team can demonstrate relevant solutions and discuss the configuration your business may need.
    </p>
    <div class="d-flex flex-wrap justify-content-center gap-3">
      <a href="#bookDemoModal" data-bs-toggle="modal" data-bs-target="#bookDemoModal" class="btn btn-warning text-dark fw-bold px-4 py-3">
        <i class="bi bi-calendar-check-fill me-1"></i> Book a Free Demo
      </a>
      <a href="/contact" class="btn btn-outline-light fw-semibold px-4 py-3">
        <i class="bi bi-envelope me-1"></i> Contact GoldMatrix
      </a>
    </div>
  </div>
</section>

<?php
require __DIR__ . '/partials/footer.php';
?>
