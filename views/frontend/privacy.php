<?php
/**
 * GoldMatrix — Privacy Policy & Data Security
 * Location: views/frontend/privacy.php
 */
require __DIR__ . '/partials/header.php';

$privacyJson = setting('privacy_sections', '[]');
$privacyClauses = json_decode($privacyJson, true);
if (!is_array($privacyClauses) || empty($privacyClauses)) {
    $privacyClauses = [
        [
            'title'   => 'Information We May Collect',
            'content' => "When you contact us or submit a form, we may receive details such as your name, business name, email address, phone number, location, and the information you choose to include in your message.\n\nOur website may also collect basic technical information, such as browser type, device details, pages visited, and general usage data. The information collected depends on the website tools and settings in use."
        ],
        [
            'title'   => 'How We Use Information',
            'content' => "We may use your information to:\n• Respond to questions and demo requests\n• Discuss GoldMatrix software, services, or onboarding\n• Provide customer support\n• Maintain and improve our website and services\n• Protect our systems and prevent misuse\n• Meet legal or contractual requirements that apply to us\n\nWe will use your information for marketing messages only where permitted. You can ask us to stop promotional messages."
        ],
        [
            'title'   => 'How Information May Be Shared',
            'content' => "We may share information with service providers who help us operate the website or respond to requests. They receive only the information needed for their work and handle it under appropriate confidentiality arrangements.\n\nWe may also disclose information if required by law, to protect our rights or users, or as part of a business reorganisation."
        ],
        [
            'title'   => 'Data Storage and Retention',
            'content' => 'We keep information only for as long as needed for the purpose it was collected, to provide a service, or to meet applicable legal and business requirements. Retention periods may vary depending on the type of information and the reason we hold it.'
        ],
        [
            'title'   => 'Your Choices and Requests',
            'content' => "Depending on where you live and the law that applies, you may be able to ask us to access, correct, delete, or limit the use of your personal information. You can also contact us with a question about how your information is handled.\n\nEmail info@goldmatrixsoftware.com with the subject line \"Privacy Request.\" We may need to verify your identity before responding."
        ],
        [
            'title'   => 'Cookies and Similar Technologies',
            'content' => 'Our website may use cookies or similar tools for essential site functions, analytics, or preferences. You can manage cookies through your browser settings.'
        ],
        [
            'title'   => "Children's Privacy",
            'content' => "GoldMatrix's website and business software are intended for business users. They are not designed to collect information directly from children."
        ],
        [
            'title'   => 'Updates to This Policy',
            'content' => 'We may update this policy when our services, website, or legal requirements change. We will post the revised version here and update the date at the top.'
        ],
        [
            'title'   => 'Contact Us',
            'content' => 'For privacy questions or requests, contact GoldMatrix Software at info@goldmatrixsoftware.com.'
        ]
    ];
}
?>

<style>
/* ══════════════════════════════════════════════════════
   PRIVACY POLICY PAGE STYLING
══════════════════════════════════════════════════════ */
.legal-hero {
  background: #0A1128;
  background: radial-gradient(circle at 50% 0%, #111C3A 0%, #050B18 70%);
  padding: 125px 5% 75px;
  color: #FFFFFF;
  text-align: center;
  border-bottom: 1px solid rgba(255, 255, 255, 0.08);
}
.legal-eyebrow {
  font-size: 11px;
  font-weight: 700;
  letter-spacing: 2px;
  text-transform: uppercase;
  color: #10B981;
  margin-bottom: 14px;
  display: inline-block;
}
.legal-h1 {
  font-size: clamp(2.2rem, 4vw, 3.4rem);
  font-weight: 800;
  line-height: 1.15;
  color: #FFFFFF;
  margin-bottom: 16px;
}
.legal-sub {
  font-size: 16px;
  color: #94A3B8;
  max-width: 680px;
  margin: 0 auto 20px;
  line-height: 1.7;
}
.legal-content-sec {
  background: #F8FAFC;
  padding: 80px 5%;
}
.legal-card-box {
  background: #FFFFFF;
  border: 1px solid #E2E8F0;
  border-radius: 14px;
  padding: 34px 30px;
  margin-bottom: 24px;
  box-shadow: 0 1px 4px rgba(0,0,0,0.03);
  transition: transform 0.15s ease, box-shadow 0.15s ease;
}
.legal-card-box:hover {
  box-shadow: 0 6px 18px rgba(0,0,0,0.05);
}
.legal-clause-title {
  font-size: 18px;
  font-weight: 800;
  color: #0F172A;
  margin-bottom: 12px;
  display: flex;
  align-items: center;
  gap: 10px;
}
.legal-clause-text {
  font-size: 14.5px;
  color: #475569;
  line-height: 1.8;
  margin: 0;
}
.legal-sidebar-nav {
  background: #FFFFFF;
  border: 1px solid #E2E8F0;
  border-radius: 12px;
  padding: 24px;
  position: sticky;
  top: 100px;
}
.legal-nav-link {
  display: block;
  font-size: 13.5px;
  font-weight: 600;
  color: #64748B;
  text-decoration: none;
  padding: 8px 12px;
  border-radius: 6px;
  margin-bottom: 4px;
  transition: all 0.15s ease;
}
.legal-nav-link:hover {
  background: #F1F5F9;
  color: #0F172A;
}
</style>

<!-- ══════════════════════════════════════════════════
     1. HERO BANNER
══════════════════════════════════════════════════ -->
<?php if (($privacy_hero_enabled ?? '1') === '1'): ?>
<section class="legal-hero">
  <div class="container" style="max-width: 900px;">
    
    <div class="legal-eyebrow"><?= e($privacy_hero_eyebrow ?? 'DATA PROTECTION & PRIVACY COMMITMENT') ?></div>

    <h1 class="legal-h1">
      <?= e($privacy_hero_title ?? 'Privacy Policy & Data Security') ?>
    </h1>

    <p class="legal-sub">
      <?= e($privacy_hero_subtitle ?? 'How GoldMatrix collects, protects, encrypts, and safeguards enterprise jewellery showroom and bullion data.') ?>
    </p>

    <span class="badge bg-light text-dark px-3 py-2 rounded-pill fs-12 border">
      <i class="bi bi-shield-check me-1 text-success"></i> Last Updated: <?= e($privacy_last_updated ?? 'September 2026') ?>
    </span>

  </div>
</section>
<?php endif; ?>

<!-- ══════════════════════════════════════════════════
     2. PRIVACY CLAUSES CONTENT
══════════════════════════════════════════════════ -->
<section class="legal-content-sec">
  <div class="container-fluid px-3 px-xl-5" style="max-width: 1240px;">
    
    <div class="row g-5">
      
      <!-- LEFT: Sticky Navigation -->
      <div class="col-lg-4 d-none d-lg-block">
        <div class="legal-sidebar-nav">
          <div class="text-uppercase fw-bold text-muted fs-11 mb-3" style="letter-spacing:1px;">TABLE OF POLICIES</div>
          <?php foreach ($privacyClauses as $idx => $cl): ?>
            <a href="#priv_clause_<?= $idx ?>" class="legal-nav-link">
              <i class="bi bi-chevron-right fs-11 me-1 text-muted"></i>
              <?= e($cl['title']) ?>
            </a>
          <?php endforeach; ?>

          <hr class="my-3">
          <div class="p-3 bg-light rounded-2 fs-12 text-muted">
            <i class="bi bi-lock-fill text-success me-1"></i> For privacy questions or requests, contact GoldMatrix Software at <a href="mailto:info@goldmatrixsoftware.com" class="fw-bold text-dark">info@goldmatrixsoftware.com</a>.
          </div>
        </div>
      </div>

      <!-- RIGHT: Clauses List -->
      <div class="col-lg-8">
        <?php foreach ($privacyClauses as $idx => $cl): ?>
          <div class="legal-card-box" id="priv_clause_<?= $idx ?>">
            <h2 class="legal-clause-title">
              <i class="bi bi-shield-fill-check text-success fs-5"></i>
              <span><?= e($cl['title']) ?></span>
            </h2>
            <div class="legal-clause-text">
              <?= nl2br(e($cl['content'])) ?>
            </div>
          </div>
        <?php endforeach; ?>
      </div>

    </div>

  </div>
</section>

<?php require __DIR__ . '/partials/footer.php'; ?>
