<?php
/**
 * GoldMatrix — Country-Specific Jewellery ERP SEO Landing Page
 * Location: views/frontend/country-landing.php
 */
require __DIR__ . '/partials/header.php';
$c = $country_data;
?>

<style>
.country-hero {
  background: radial-gradient(circle at 50% 0%, #111C3A 0%, #050B18 75%);
  padding: 64px 5% 68px;
  color: #FFFFFF;
  border-bottom: 1px solid rgba(255, 255, 255, 0.08);
}
.country-eyebrow {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  font-size: 11.5px;
  font-weight: 700;
  letter-spacing: 1.8px;
  text-transform: uppercase;
  color: #FBBF24;
  background: rgba(245, 158, 11, 0.12);
  border: 1px solid rgba(245, 158, 11, 0.3);
  padding: 6px 14px;
  border-radius: 50px;
  margin-bottom: 18px;
}
.country-h1 {
  font-size: clamp(1.9rem, 3.8vw, 3.1rem);
  font-weight: 900;
  line-height: 1.18;
  letter-spacing: -0.025em;
  color: #FFFFFF;
  margin-bottom: 18px;
}
.country-sub {
  font-size: 16.5px;
  line-height: 1.7;
  color: #CBD5E1;
  max-width: 720px;
  margin: 0 auto 26px;
}
.country-city-pill {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  font-size: 12.5px;
  font-weight: 600;
  color: #E2E8F0;
  background: rgba(255, 255, 255, 0.07);
  border: 1px solid rgba(255, 255, 255, 0.12);
  padding: 5px 12px;
  border-radius: 50px;
}
.country-sec {
  padding: 72px 5%;
  background: #FFFFFF;
}
.country-sec-alt {
  padding: 72px 5%;
  background: #F8FAFC;
  border-top: 1px solid #E2E8F0;
  border-bottom: 1px solid #E2E8F0;
}
.country-card {
  background: #FFFFFF;
  border: 1px solid #E2E8F0;
  border-radius: 16px;
  padding: 28px 24px;
  height: 100%;
  transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
}
.country-card:hover {
  transform: translateY(-3px);
  border-color: #F59E0B;
  box-shadow: 0 12px 28px rgba(10, 17, 40, 0.06);
}
.country-icon {
  width: 46px;
  height: 46px;
  border-radius: 12px;
  background: #FEF3C7;
  color: #B45309;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  font-size: 20px;
  margin-bottom: 16px;
}
.country-cta {
  background: linear-gradient(135deg, #050B18 0%, #0F172A 100%);
  padding: 72px 5%;
  color: #FFFFFF;
  text-align: center;
}
</style>

<!-- 1. HERO -->
<section class="country-hero text-center">
  <div class="container" style="max-width: 960px;">
    <div class="country-eyebrow">
      <span><?= $c['flag'] ?></span>
      <span><?= e($c['eyebrow']) ?></span>
    </div>
    <h1 class="country-h1"><?= e($c['h1']) ?></h1>
    <p class="country-sub"><?= e($c['hero_subtitle']) ?></p>

    <div class="d-flex flex-wrap justify-content-center gap-2 mb-4">
      <?php foreach ($c['cities'] as $city): ?>
        <span class="country-city-pill"><i class="bi bi-geo-alt-fill text-warning"></i> <?= e($city) ?></span>
      <?php endforeach; ?>
    </div>

    <div class="d-flex flex-wrap justify-content-center gap-3">
      <button type="button" class="btn btn-warning fw-bold px-4 py-3 text-dark" data-bs-toggle="modal" data-bs-target="#bookDemoModal">
        Book Free <?= e($c['country_name']) ?> Demo <i class="bi bi-arrow-right ms-1"></i>
      </button>
      <a href="https://wa.me/971502743168" target="_blank" rel="noopener" class="btn btn-outline-light fw-semibold px-4 py-3">
        <i class="bi bi-whatsapp text-success me-1"></i> Chat on WhatsApp
      </a>
    </div>
  </div>
</section>

<!-- 2. COUNTRY COMPLIANCE & TAX -->
<section class="country-sec">
  <div class="container" style="max-width: 1220px;">
    <div class="text-center mb-5">
      <div class="text-uppercase fw-bold fs-12 text-warning mb-2" style="letter-spacing:1.5px;"><?= e($c['tax_name']) ?> &bull; <?= e($c['currency']) ?></div>
      <h2 class="fw-bold text-dark mb-2" style="font-size:clamp(1.55rem,2.8vw,2.2rem);"><?= e($c['compliance_title']) ?></h2>
      <p class="text-muted mx-auto" style="max-width:660px;"><?= e($c['compliance_desc']) ?></p>
    </div>
    <div class="row g-4">
      <?php foreach ($c['compliance_points'] as $pt): ?>
        <div class="col-md-6 col-lg-3">
          <div class="country-card">
            <div class="country-icon"><i class="bi <?= e($pt['icon']) ?>"></i></div>
            <h3 class="h6 fw-bold text-dark mb-2"><?= e($pt['title']) ?></h3>
            <p class="text-muted fs-13 mb-0" style="line-height:1.65;"><?= e($pt['desc']) ?></p>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- 3. CORE ERP MODULES -->
<section class="country-sec-alt">
  <div class="container" style="max-width: 1220px;">
    <div class="text-center mb-5">
      <h2 class="fw-bold text-dark mb-2" style="font-size:clamp(1.55rem,2.8vw,2.2rem);">Complete Jewellery ERP Modules for <?= e($c['country_name']) ?></h2>
      <p class="text-muted mx-auto" style="max-width:640px;">Built for retail showrooms, bullion wholesalers, and jewellery manufacturing workshops.</p>
    </div>
    <div class="row g-4">
      <?php foreach ($c['modules'] as $mod): ?>
        <div class="col-md-6 col-lg-4">
          <div class="country-card d-flex flex-column">
            <div class="country-icon"><i class="bi <?= e($mod['icon']) ?>"></i></div>
            <h3 class="h5 fw-bold text-dark mb-2"><?= e($mod['title']) ?></h3>
            <p class="text-muted fs-14 flex-grow-1 mb-3" style="line-height:1.65;"><?= e($mod['desc']) ?></p>
            <a href="<?= e($mod['link']) ?>" class="fw-semibold text-decoration-none fs-13" style="color:#B45309;">Explore Module <i class="bi bi-arrow-right ms-1"></i></a>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- 4. FAQS -->
<section class="country-sec">
  <div class="container" style="max-width: 900px;">
    <h2 class="fw-bold text-dark text-center mb-4" style="font-size:clamp(1.5rem,2.6vw,2rem);">Frequently Asked Questions — <?= e($c['country_name']) ?></h2>
    <div class="accordion" id="countryFaqAccordion">
      <?php foreach ($c['faqs'] as $idx => $faq): ?>
        <div class="accordion-item border rounded-3 mb-3 overflow-hidden">
          <h3 class="accordion-header">
            <button class="accordion-button <?= $idx > 0 ? 'collapsed' : '' ?> fw-bold text-dark bg-white" type="button" data-bs-toggle="collapse" data-bs-target="#cFaq<?= $idx ?>">
              <?= e($faq['q']) ?>
            </button>
          </h3>
          <div id="cFaq<?= $idx ?>" class="accordion-collapse collapse <?= $idx === 0 ? 'show' : '' ?>" data-bs-parent="#countryFaqAccordion">
            <div class="accordion-body text-muted fs-14" style="line-height:1.7;"><?= e($faq['a']) ?></div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>

    <!-- Country Switcher -->
    <div class="text-center mt-5 pt-3 border-top">
      <span class="text-muted fs-13 me-2">Explore GoldMatrix by Region:</span>
      <a href="/ae" class="badge rounded-pill text-decoration-none px-3 py-2 me-1 <?= $c['code'] === 'ae' ? 'bg-warning text-dark' : 'bg-light text-dark border' ?>">🇦🇪 UAE</a>
      <a href="/in" class="badge rounded-pill text-decoration-none px-3 py-2 me-1 <?= $c['code'] === 'in' ? 'bg-warning text-dark' : 'bg-light text-dark border' ?>">🇮🇳 India</a>
      <a href="/uk" class="badge rounded-pill text-decoration-none px-3 py-2 me-1 <?= $c['code'] === 'uk' ? 'bg-warning text-dark' : 'bg-light text-dark border' ?>">🇬🇧 UK</a>
      <a href="/sa" class="badge rounded-pill text-decoration-none px-3 py-2 <?= $c['code'] === 'sa' ? 'bg-warning text-dark' : 'bg-light text-dark border' ?>">🇸🇦 Saudi Arabia</a>
    </div>
  </div>
</section>

<!-- 5. CONVERSION CTA -->
<section class="country-cta">
  <div class="container" style="max-width: 780px;">
    <h2 class="fw-bold text-white mb-3">Ready to Upgrade Your <?= e($c['country_name']) ?> Jewellery Business?</h2>
    <p class="text-white-50 mb-4">Schedule a personalized 1-on-1 demo configured for <?= e($c['currency']) ?> pricing and <?= e($c['tax_name']) ?>.</p>
    <button type="button" class="btn btn-warning fw-bold px-5 py-3 text-dark" data-bs-toggle="modal" data-bs-target="#bookDemoModal">
      Request Free Demo <i class="bi bi-arrow-right ms-1"></i>
    </button>
  </div>
</section>

<?php require __DIR__ . '/partials/footer.php'; ?>
