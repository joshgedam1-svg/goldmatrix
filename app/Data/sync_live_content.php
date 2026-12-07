<?php
/**
 * GoldMatrix ERP — Cross-Driver (MySQL + SQLite) Production Content Sync
 * Syncs all updated Homepage, Feature Modules, Services, Legal, About, Contact, Countries, Integrations & Footer Menus.
 */
return function (\App\Services\Database $db): array {
    $pdo    = $db->getPdo();
    $driver = $db->getDriver();
    $log    = [];

    $upsertSection = function (string $key, string $val) use ($pdo, $driver): void {
        if ($driver === 'sqlite') {
            $st = $pdo->prepare("INSERT INTO homepage_sections (section_key, value) VALUES (?, ?) ON CONFLICT(section_key) DO UPDATE SET value = excluded.value");
            $st->execute([$key, $val]);
        } else {
            $st = $pdo->prepare("INSERT INTO homepage_sections (section_key, value) VALUES (?, ?) ON DUPLICATE KEY UPDATE value = VALUES(value)");
            $st->execute([$key, $val]);
        }
    };

    $upsertSetting = function (string $key, string $val, string $label = '', string $type = 'text') use ($pdo): void {
        $stChk = $pdo->prepare("SELECT COUNT(*) FROM settings WHERE setting_key = ?");
        $stChk->execute([$key]);
        if ((int)$stChk->fetchColumn() > 0) {
            $pdo->prepare("UPDATE settings SET setting_value = ? WHERE setting_key = ?")->execute([$val, $key]);
        } else {
            $pdo->prepare("INSERT INTO settings (setting_key, setting_value, label, type) VALUES (?, ?, ?, ?)")->execute([$key, $val, $label ?: $key, $type]);
        }
    };

    // 1. Homepage Sections & Footer Offices
    $footerOffices = json_encode([[
        'id'        => 'office_1',
        'title'     => 'Headquarters - UAE',
        'badge'     => 'HEADQUARTERS',
        'phone'     => '+971 527042669',
        'email'     => 'info@goldmatrixsoftware.com',
        'address'   => 'Conqueror Tower - Al Ittihad St - near Galleria Mall - Ajman Industrial 1 - Ajman - United Arab Emirates',
        'map_link'  => 'https://maps.google.com/?q=Conqueror+Tower+-+Al+Ittihad+St+-+near+Galleria+Mall+-+Ajman+Industrial+1+-+Ajman+-+United+Arab+Emirates',
        'is_active' => 1,
    ]], JSON_UNESCAPED_SLASHES);

    $sections = [
        'meta_title'         => 'Jewellery Software & ERP for Jewellers | GoldMatrix Software',
        'meta_desc'          => 'Jewellery software for retail, wholesale and manufacturing. Manage stock, POS billing, orders, production and branches in one ERP. Book a free demo.',
        'og_title'           => 'Jewellery Software & ERP for Jewellers | GoldMatrix Software',
        'og_desc'            => 'Jewellery software for retail, wholesale and manufacturing. Manage stock, POS billing, orders, production and branches in one ERP. Book a free demo.',
        'spotlight_title'    => 'Built to Power Every Stage of Jewellery Business',
        'solutions_title'    => 'Built for Every Jewellery Business Model',
        'solutions_desc'     => 'GoldMatrix brings catalogue sharing, bullion rates, RFID stock audits and language and branch controls into one jewellery platform.',
        'conn_title'         => 'Every Part of Your Jewellery Business,',
        'conn_title2'        => 'Connected.',
        'conn_desc'          => 'From retail to manufacturing and inventory to accounting, GoldMatrix connects jewellery business workflows in one ERP platform.',
        'modules_title'      => 'Modules That Work Seamlessly',
        'modules_desc'       => 'From access control to offline sync, GoldMatrix ERP is designed to scale with your business and adapt to your workflows.',
        'integrations_badge' => 'CONFIGURABLE OPERATIONS',
        'integrations_title' => 'Jewellery Business Workflows Across Markets',
        'integrations_desc'  => 'Connect GoldMatrix with e-commerce, messaging, accounting, payments, access-control and jewellery hardware tools.',
        'mobile_app_title'   => 'Start Using the Jewellers App Today',
        'mobile_app_desc'    => 'Manage, track and grow your jewellery business anytime, anywhere on Android and iOS.',
        'footer_offices'     => $footerOffices,
    ];
    foreach ($sections as $k => $v) {
        $upsertSection($k, $v);
    }
    $log[] = 'Synced homepage_sections (' . count($sections) . ' keys)';

    // 2. Hero Slides
    $heroSlides = [
        [1, 'ALL-IN-ONE JEWELLERY ERP SOFTWARE', 'Jewellery Software & ERP for Retail, Wholesale and Manufacturing', 'Manage jewellery stock, sales, manufacturing, accounting, POS and customer workflows with GoldMatrix. Explore the tools that fit your showroom, wholesale operation or workshop in one jewellery software platform.', 'Book a Free Demo', '#bookDemoModal', 'Start 30-Day Free Trial', '#bookDemoModal', json_encode(['Cloud Based', 'Multi Branch', 'Real-time Data', 'Secure & Scalable'])],
        [2, 'RETAIL & SHOWROOM POS', 'Jewellery POS Software for Modern Retail Showrooms', 'Handle jewellery counter sales with barcode scanning, old gold exchange, advance booking and tax invoices. Give your team a clear billing workflow for everyday showroom transactions.', 'Explore POS Features', '/features/pos-inventory', 'Request a Demo', '#bookDemoModal', json_encode(['Fast Billing', 'Old Gold Exchange', 'Barcode & RFID', 'Tax Invoices'])],
    ];
    $stHero = $pdo->prepare("UPDATE homepage_items SET badge=?, title=?, description=?, btn1_text=?, btn1_link=?, btn2_text=?, btn2_link=?, features=? WHERE section='hero_slides' AND sort_order=?");
    foreach ($heroSlides as $hs) {
        $stHero->execute([$hs[1], $hs[2], $hs[3], $hs[4], $hs[5], $hs[6], $hs[7], $hs[8], $hs[0]]);
    }
    $log[] = 'Synced hero_slides';

    // 3. Feature Spotlight
    $spotlights = [
        ['%Retail%', 'Retail & Showrooms', 'GoldMatrix jewellery software helps showroom teams bill faster and keep every gram of stock accounted for. Sync live gold rates across counters, print tax-ready invoices, and track each item with barcode or RFID.', json_encode(['Live gold rate billing', 'Old gold exchange & buyback', 'Barcode & RFID tagging', 'Real-time stock by counter and branch']), 1],
        ['%Wholesale%', 'Wholesale Management', 'GoldMatrix jewellery software manages bulk orders, customer accounts and metal balances from one dashboard. Track pure gold weight and payments for every trading partner, and review account balances across branches.', json_encode(['Bulk orders & multi-party invoicing', 'Gold and cash balances per customer', 'Credit limits & outstanding payments', 'Stock transfer between branches']), 2],
        ['%Manufacturer%', 'Manufacturers', 'GoldMatrix jewellery software brings in-house and outsourced production into one system. Track metal sent to your workshop or external goldsmiths, review metal loss at each stage, and record production costs.', json_encode(['In-house workshop & production stages', 'Outsourced goldsmith orders & metal issue/return', 'Metal loss & wastage control']), 3],
        ['CRM', 'CRM', 'GoldMatrix CRM helps jewellers build lasting customer relationships. Maintain customer profiles, send automated WhatsApp greetings, and encourage repeat visits with loyalty points.', json_encode(['Complete customer profile & history', 'WhatsApp greetings for birthdays & holidays', 'Loyalty points & VIP discounts', '1-click WhatsApp catalogue sharing']), 4],
        ['%Girvi%', 'Gold Loan & Pawn (Girvi)', 'GoldMatrix gold loan software helps you manage pledged jewellery records. Value items at live rates, calculate interest automatically, and print loan receipts with the customer’s photo.', json_encode(['Flexible interest & penalty rules', 'Live-rate valuation by purity', 'Loan receipt with customer photo', 'Automatic payment reminders']), 5],
    ];
    $stSpot = $pdo->prepare("UPDATE homepage_items SET title=?, description=?, features=?, sort_order=? WHERE section='feature_spotlight' AND title LIKE ?");
    foreach ($spotlights as $sp) {
        $stSpot->execute([$sp[1], $sp[2], $sp[3], $sp[4], $sp[0]]);
    }
    $log[] = 'Synced feature_spotlight';

    // 4. Solutions Cards
    $solutions = [
        [1, '', 'Digital Jewellery Catalogue', 'Create digital catalogues with product images, item codes, weights and live prices, then share items and quotations on WhatsApp.', json_encode(['Category-wise jewellery showcase', 'Live gold rate and weight details', 'One-click WhatsApp sharing with photos', 'Instant customer quotations']), 'Explore Catalogue'],
        [2, 'MULTI-CURRENCY', 'Multi-Currency Live Bullion Rates', 'View configured gold and silver rates alongside billing in AED, USD, SAR and INR.', json_encode(['Live gold and silver rate feeds', 'Multi-currency billing', 'Purity and touch calculations', 'Counter rate controls']), 'Explore Multi-Currency'],
        [3, 'INSTANT AUDIT', 'RFID Instant Audit', 'Scan tagged jewellery across trays and storage locations, then compare scan results with inventory records.', json_encode(['RFID stock scanning', 'Real-time stock counts', 'Missing-item alerts', 'Tag and reader-based tracking']), 'Explore RFID Audit'],
        [4, 'MULTI-LANGUAGE', 'Multi-Language Support and Global Admin', 'Manage language, currency, branches and user access through settings suited to your operation.', json_encode(['English, Arabic, Hindi and regional languages', 'Multi-currency and multi-branch management', 'User roles and permissions', 'Activity logs and audit trails']), 'Explore Multi-Language'],
    ];
    $stSol = $pdo->prepare("UPDATE homepage_items SET badge=?, title=?, description=?, features=?, btn1_text=? WHERE section='solutions_cards' AND sort_order=?");
    foreach ($solutions as $sol) {
        $stSol->execute([$sol[1], $sol[2], $sol[3], $sol[4], $sol[5], $sol[0]]);
    }
    $log[] = 'Synced solutions_cards';

    // 5. Features & Modules
    $feats = [
        [1, 'Digital Catalogue', 'Show gold, silver, diamond and stone items with images, item codes, prices and weights; share them on WhatsApp.'],
        [2, 'WhatsApp Integration', 'Message customers, share digital invoices and catalogue items, and send gold-rate updates and order alerts.'],
        [3, 'RFID Scanner (Instant Inventory)', 'Scan compatible RFID tags to review stock across trays and compare results with inventory records.'],
        [4, 'Tax Invoicing and Bill Printing', 'Generate tax invoices, print barcode labels and keep digital billing records.'],
    ];
    $stFeat = $pdo->prepare("UPDATE homepage_items SET title=?, description=? WHERE section='features' AND sort_order=?");
    foreach ($feats as $f) {
        $stFeat->execute([$f[1], $f[2], $f[0]]);
    }

    $mods = [
        ['Masters', 'Set up item, purity, metal category, customer, vendor, labour-rate and account records.'],
        ['Opening', 'Enter opening stock, fine-weight balances, cash and bank balances, and customer balances.'],
        ['Operations', 'Manage ongoing jewellery ledgers, metal-to-amount conversions and bank reconciliation in one finance workflow.'],
        ['Stock Management', 'Track counter and tray stock, barcode and RFID scans, branch transfers and physical counts.'],
        ['Order Management', 'Manage custom orders, quotations, design approvals, advances and delivery schedules.'],
        ['Production', 'Track work orders, metal loss, wastage, work in progress and labour payroll.'],
        ['Financial Statement', 'Review balance sheets, profit and loss, trial balances, party ledgers and cash books.'],
        ['Report Analysis', 'Use business reports to review selling designs, sales targets, production and metal profitability.'],
        ['Tax Reports', 'Prepare tax summaries, e-way bills and e-invoices according to the configured market.'],
        ['Employee Management', 'Manage attendance, sales commissions, daily targets and role-based permissions.'],
        ['Settings', 'Configure branches, backups, audit trails and invoice headers.'],
    ];
    $stMod = $pdo->prepare("UPDATE homepage_items SET description=? WHERE section='modules' AND title=?");
    foreach ($mods as $m) {
        $stMod->execute([$m[1], $m[0]]);
    }
    $log[] = 'Synced features & modules';

    // 6. All 29 Sliding Countries
    $countries = [
        ['UAE','ae'],['India','in'],['Saudi Arabia','sa'],['Qatar','qa'],['Kuwait','kw'],
        ['Oman','om'],['Bahrain','bh'],['United Kingdom','gb'],['United States','us'],['Canada','ca'],
        ['Australia','au'],['Singapore','sg'],['Malaysia','my'],['Indonesia','id'],['Thailand','th'],
        ['Hong Kong','hk'],['Japan','jp'],['Germany','de'],['France','fr'],['Italy','it'],
        ['Spain','es'],['Switzerland','ch'],['Belgium','be'],['Turkey','tr'],['Mexico','mx'],
        ['South Africa','za'],['Nepal','np'],['Sri Lanka','lk'],['Bangladesh','bd'],
    ];
    $pdo->exec("DELETE FROM homepage_items WHERE section = 'sliding_countries'");
    $stC = $pdo->prepare("INSERT INTO homepage_items (section, title, image, sort_order, is_active) VALUES ('sliding_countries', ?, ?, ?, 1)");
    foreach ($countries as $idx => [$name, $code]) {
        $stC->execute([$name, "https://flagcdn.com/w320/{$code}.png", $idx + 1]);
    }
    $log[] = 'Synced sliding_countries (29 countries)';

    // 7. Integrations Logos
    $woo = $pdo->query("SELECT id FROM homepage_items WHERE section='integrations' AND (title LIKE '%Woo%' OR sort_order=2)")->fetchColumn();
    if ($woo) {
        $pdo->prepare("UPDATE homepage_items SET image='/assets/images/integrations/woocommerce.svg', is_active=1 WHERE id=?")->execute([$woo]);
    } else {
        $pdo->prepare("INSERT INTO homepage_items (section, title, description, icon, link, image, alt_text, sort_order, is_active) VALUES ('integrations', 'WooCommerce', 'Manage store data, orders, and inventory directly from WordPress', 'bi-wordpress', '#contact', '/assets/images/integrations/woocommerce.svg', 'WooCommerce', 2, 1)")->execute();
    }
    $integMap = [
        'Shopify'        => '/uploads/homepage/shopify-logo-png-6880.png',
        'WhatsApp'       => '/uploads/homepage/whatsapp-logo-png-2290.png',
        'Email & SMS'    => '/uploads/homepage/email-13758.png',
        'Authorize.Net'  => '/uploads/homepage/authorize.net.webp',
        'Planet Payment' => '/uploads/homepage/plant.webp',
        'E-Way Bill'     => '/uploads/homepage/e-way-logo.png',
        'E-Invoice'      => '/uploads/homepage/invoice.png',
        'AML Compliance' => '/uploads/homepage/aml.png',
    ];
    $stInt = $pdo->prepare("UPDATE homepage_items SET image=? WHERE section='integrations' AND title=?");
    foreach ($integMap as $t => $img) {
        $stInt->execute([$img, $t]);
    }
    $log[] = 'Synced integrations logos';

    // 8. 10 ERP Feature Modules
    $featureModules = require __DIR__ . '/feature_modules.php';
    $stErp = $pdo->prepare("
        UPDATE erp_modules SET
            name = ?, badge = ?, category = ?, icon = ?, h1 = ?, h2 = ?, headline = ?, subtitle = ?,
            intro = ?, description = ?, sub_features = ?, visual_title = ?, visual_desc = ?,
            visual_points = ?, target_persona = ?, persona_desc = ?, faqs = ?, related = ?,
            meta_title = ?, meta_desc = ?, status = 'published'
        WHERE slug = ?
    ");
    foreach ($featureModules as $slug => $m) {
        $stErp->execute([
            $m['title'], $m['badge'], $m['category'], $m['icon'], $m['h1'], $m['h2'], $m['headline'], $m['subtitle'],
            $m['intro'], $m['description'],
            json_encode($m['sub_features'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            $m['visual_title'], $m['visual_desc'],
            json_encode($m['visual_points'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            $m['target_persona'], $m['persona_desc'],
            json_encode($m['faqs'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            json_encode($m['related'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            $m['meta_title'], $m['meta_desc'], $slug,
        ]);
    }
    $log[] = 'Synced erp_modules (10 feature pages)';

    // 9. Settings (Contact Ajman, Remove India, Privacy, Terms, About)
    $addr = 'Conqueror Tower - Al Ittihad St - near Galleria Mall - Ajman Industrial 1 - Ajman - United Arab Emirates';
    $q = urlencode($addr);
    $privacyClauses = [
        ['title' => 'Information We May Collect', 'content' => "When you contact us or submit a form, we may receive details such as your name, business name, email address, phone number, location, and the information you choose to include in your message.\n\nOur website may also collect basic technical information, such as browser type, device details, pages visited, and general usage data. The information collected depends on the website tools and settings in use."],
        ['title' => 'How We Use Information', 'content' => "We may use your information to:\n• Respond to questions and demo requests\n• Discuss GoldMatrix software, services, or onboarding\n• Provide customer support\n• Maintain and improve our website and services\n• Protect our systems and prevent misuse\n• Meet legal or contractual requirements that apply to us\n\nWe will use your information for marketing messages only where permitted. You can ask us to stop promotional messages."],
        ['title' => 'How Information May Be Shared', 'content' => "We may share information with service providers who help us operate the website or respond to requests. They receive only the information needed for their work and handle it under appropriate confidentiality arrangements.\n\nWe may also disclose information if required by law, to protect our rights or users, or as part of a business reorganisation."],
        ['title' => 'Data Storage and Retention', 'content' => 'We keep information only for as long as needed for the purpose it was collected, to provide a service, or to meet applicable legal and business requirements. Retention periods may vary depending on the type of information and the reason we hold it.'],
        ['title' => 'Your Choices and Requests', 'content' => "Depending on where you live and the law that applies, you may be able to ask us to access, correct, delete, or limit the use of your personal information. You can also contact us with a question about how your information is handled.\n\nEmail info@goldmatrixsoftware.com with the subject line \"Privacy Request.\" We may need to verify your identity before responding."],
        ['title' => 'Cookies and Similar Technologies', 'content' => 'Our website may use cookies or similar tools for essential site functions, analytics, or preferences. You can manage cookies through your browser settings.'],
        ['title' => "Children's Privacy", 'content' => "GoldMatrix's website and business software are intended for business users. They are not designed to collect information directly from children."],
        ['title' => 'Updates to This Policy', 'content' => 'We may update this policy when our services, website, or legal requirements change. We will post the revised version here and update the date at the top.'],
        ['title' => 'Contact Us', 'content' => 'For privacy questions or requests, contact GoldMatrix Software at info@goldmatrixsoftware.com.'],
    ];
    $termsClauses = [
        ['title' => 'Using This Website', 'content' => 'You may use this website to learn about GoldMatrix, explore its software and services, and contact our team. You agree not to misuse the website, interfere with its operation, attempt unauthorised access, or submit information that is knowingly false or harmful.'],
        ['title' => 'Website Information and Product Details', 'content' => "We aim to keep website information clear and current. However, product features, integrations, availability, and configuration may vary by plan, location, and business requirements. Please confirm the details that matter to your business with GoldMatrix before making a purchasing decision.\n\nWebsite content is general information. It does not replace a written proposal, product demonstration, service order, or customer agreement."],
        ['title' => 'Demos and Enquiries', 'content' => 'Submitting a form or requesting a demo does not create a software subscription or guarantee that a particular feature, price, or delivery schedule will be available. GoldMatrix will discuss the relevant scope and commercial terms with you separately.'],
        ['title' => 'Software Access and Customer Agreements', 'content' => 'Use of GoldMatrix software may be governed by a separate licence, order form, service agreement, or other written contract. That agreement will explain applicable access rights, fees, support, service levels, and responsibilities, and takes priority over these general website terms in the event of any conflict.'],
        ['title' => 'Intellectual Property', 'content' => 'The GoldMatrix name, logo, website text, graphics, and other materials belong to GoldMatrix or their respective owners. You may not copy, modify, republish, or commercially use them without permission, except where the law allows.'],
        ['title' => 'Third-Party Links and Services', 'content' => 'This website may link to third-party websites or services for convenience. GoldMatrix does not control those services and is not responsible for their content, policies, or availability. Review their terms and privacy policies before using them.'],
        ['title' => 'Website Availability and Changes', 'content' => 'We may update, change, suspend, or remove website content or features. We do not promise that the website will always be available or free from errors or interruptions.'],
        ['title' => 'Limitation of Liability', 'content' => 'To the extent allowed by applicable law, GoldMatrix is not responsible for losses arising from your use of, or inability to use, this website or from relying on general website information. Nothing in these terms limits any rights or responsibilities that cannot legally be limited.'],
        ['title' => 'Changes to These Terms', 'content' => 'We may update these terms from time to time. The latest version will appear on this page with its updated date. Continued use of the website after an update means you accept the revised terms, where applicable law permits.'],
        ['title' => 'Contact Us', 'content' => 'For questions about these Terms & Conditions, contact GoldMatrix Software at info@goldmatrixsoftware.com.'],
    ];

    $settingsMap = [
        'address'                  => ['Conqueror Tower, Ajman, UAE', 'Address', 'text'],
        'geo_placename'            => ['Ajman, United Arab Emirates', 'Geo Placename', 'text'],
        'contact_india_enabled'    => ['0', 'Show India Office', 'select'],
        'contact_map_india_embed'  => ['', 'Second Office Map Embed', 'textarea'],
        'contact_uae_address'      => [$addr, 'UAE Address', 'textarea'],
        'contact_map_uae_title'    => ['Conqueror Tower, Ajman UAE', 'UAE Map Card Title', 'text'],
        'contact_map_uae_link'     => ["https://maps.google.com/?q=$q", 'UAE Open in Maps Link', 'text'],
        'contact_map_uae_embed'    => ["https://maps.google.com/maps?q=$q&output=embed", 'UAE Map Embed URL', 'textarea'],
        'contact_india_phone'      => ['+971 502743168', 'Secondary Phone', 'text'],
        'contact_india_whatsapp'   => ['+971 502743168', 'Secondary WhatsApp', 'text'],
        'contact_hotline_whatsapp' => ['+971 502743168', 'Hotline WhatsApp', 'text'],
        'social_whatsapp'          => ['https://wa.me/971502743168', 'WhatsApp Social URL', 'text'],
        'features_cta_whatsapp'    => ['+971 502743168', 'Features CTA WhatsApp', 'text'],
        'about_cta_whatsapp'       => ['+971 502743168', 'About CTA WhatsApp', 'text'],
        'contact_seo_meta_desc'    => ['Contact GoldMatrix Jewellery ERP specialists. UAE Headquarters at Conqueror Tower, Ajman. Call +971 502743168.', 'Contact SEO Meta Desc', 'textarea'],
        'privacy_seo_meta_title'   => ['GoldMatrix Privacy Policy', 'Privacy SEO Title', 'text'],
        'privacy_seo_meta_desc'    => ['Learn how GoldMatrix collects, uses and protects information when you visit our website or contact us about jewellery business software.', 'Privacy SEO Desc', 'textarea'],
        'privacy_hero_eyebrow'     => ['DATA PROTECTION & PRIVACY', 'Privacy Eyebrow', 'text'],
        'privacy_hero_title'       => ['Privacy Policy', 'Privacy Hero Title', 'text'],
        'privacy_hero_subtitle'    => ['GoldMatrix Software (“GoldMatrix,” “we,” “our,” or “us”) respects your privacy. This policy explains what information we may collect when you visit our website, request a demo, contact our team, or use our services—and how we use that information.', 'Privacy Subtitle', 'textarea'],
        'privacy_last_updated'     => ['November 2026', 'Privacy Last Updated', 'text'],
        'privacy_sections'         => [json_encode($privacyClauses, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE), 'Privacy Clauses', 'textarea'],
        'terms_seo_meta_title'     => ['GoldMatrix Terms & Conditions', 'Terms SEO Title', 'text'],
        'terms_seo_meta_desc'      => ['These Terms & Conditions explain the basic rules for using the GoldMatrix website and contacting our team.', 'Terms SEO Desc', 'textarea'],
        'terms_hero_eyebrow'       => ['LEGAL COMPLIANCE & GOVERNANCE', 'Terms Eyebrow', 'text'],
        'terms_hero_title'         => ['Terms & Conditions', 'Terms Hero Title', 'text'],
        'terms_hero_subtitle'      => ['These Terms & Conditions explain the basic rules for using the GoldMatrix website. By visiting or using this website, you agree to follow these terms. If you do not agree, please stop using the website.', 'Terms Subtitle', 'textarea'],
        'terms_last_updated'       => ['November 2026', 'Terms Last Updated', 'text'],
        'terms_sections'           => [json_encode($termsClauses, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE), 'Terms Clauses', 'textarea'],
        'about_seo_meta_title'     => ['About GoldMatrix | Our Story, Team & Expertise', 'About SEO Title', 'text'],
        'about_seo_meta_desc'      => ['Learn about GoldMatrix, our team and jewellery-industry experience serving retailers, wholesalers and manufacturers in Ajman, UAE and worldwide.', 'About SEO Desc', 'textarea'],
    ];
    foreach ($settingsMap as $k => [$v, $lbl, $tp]) {
        $upsertSetting($k, $v, $lbl, $tp);
    }
    $upsertSetting('content_sync_version', '2026-12-07-v1', 'Content Sync Version', 'text');
    $log[] = 'Synced settings (' . count($settingsMap) . ' keys)';

    // 9b. Client Logo Testimonials
    $pdo->exec("DELETE FROM homepage_items WHERE section = 'testimonials'");
    $stTesti = $pdo->prepare("INSERT INTO homepage_items (section, title, subtitle, description, image, extra, badge, sort_order, is_active) VALUES ('testimonials', ?, ?, ?, ?, '5', ?, ?, 1)");
    foreach ([
        ['Ratnapuram Jewellers', 'Retail & Heritage Gold Showroom', 'GoldMatrix has streamlined our entire showroom billing and barcode inventory. Live gold rate updates, old gold exchange, and hallmark stock tracking now happen in seconds with zero manual errors.', '/uploads/homepage/homepage_3c92591ec3c58420.webp', 'RETAIL SHOWROOM', 1],
        ['MMJ Jewellers', 'Multi-Branch Jewellery Enterprise', 'Managing multiple counters, karigar jobwork, and real-time branch transfers used to take hours of reconciliation. With GoldMatrix ERP, our entire stock and accounting stay 100% synced.', '/uploads/homepage/homepage_2c1290802b4f5e5a.webp', 'MULTI-BRANCH ERP', 2],
        ['PS Jewellers', 'Gold, Diamond & Bridal Showroom', 'The touch POS counter and digital catalogue sharing on WhatsApp have boosted our customer experience and repeat sales. Our billing staff picked up the system on day one.', '/uploads/homepage/homepage_01b059398acac389.webp', 'SHOWROOM POS', 3],
        ['Monaco Jewellers', 'Luxury Jewellery Showroom — Qatar', 'GoldMatrix gives us complete control over multi-currency bullion rates, GCC tax compliance, and bilingual invoicing. Tray-level RFID stock audits that took hours now finish in minutes.', '/uploads/homepage/homepage_940ccce342a06146.webp', 'GCC RETAIL', 4],
        ['HERON Jewellers', 'Fine Jewellery & Diamond Retail', 'Tracking diamond 4Cs, certificate numbers, and gold making charges together was always complex before GoldMatrix. Now every piece is tracked from karigar issue to final customer invoice.', '/uploads/homepage/homepage_184ba60913cc3d08.webp', 'DIAMOND & RETAIL', 5],
        ['Infinite Shine Jewelry', 'Contemporary Jewellery & Wholesale', 'From custom customer orders to wholesale metal settlements and automated WhatsApp updates, GoldMatrix keeps our entire team connected and our inventory accurate down to the milligram.', '/uploads/homepage/homepage_ca7972a487115e99.webp', 'WHOLESALE & RETAIL', 6],
        ['Royal Jewellers', 'Gold & Diamond Showroom — Sharjah, UAE', 'Operating in the UAE requires fast live-rate billing, UAE VAT accuracy, and seamless old gold buyback. GoldMatrix handles our showroom POS, customer loyalty, and branch reports effortlessly.', '/uploads/homepage/homepage_2d02892980ee0a69.svg', 'UAE SHOWROOM', 7],
    ] as $ti) {
        $stTesti->execute([$ti[0], $ti[1], $ti[2], $ti[3], $ti[4], $ti[5]]);
    }
    $log[] = 'Synced testimonials (7 client logos)';

    // 10. Footer Navigation Menus
    $pdo->exec("DELETE FROM navigation_menus WHERE location IN ('footer_col1', 'footer_col2')");
    $stNav = $pdo->prepare("INSERT INTO navigation_menus (location, title, url, target, icon, parent_id, badge, sort_order, is_active) VALUES (?, ?, ?, '_self', '', 0, '', ?, 1)");
    foreach ([
        ['Dashboard & Live Rates', '/features/dashboard-live-rates'],
        ['Order Management', '/features/order-management'],
        ['Production & Jobwork', '/features/production'],
        ['Stock & RFID Inventory', '/features/stock-management'],
        ['Settings & Admin', '/features/settings-admin'],
    ] as $i => [$t, $u]) {
        $stNav->execute(['footer_col1', $t, $u, $i + 1]);
    }
    foreach ([
        ['About', '/about'],
        ['Blog', '/blog'],
        ['ERP Modules', '/features'],
        ['Solutions', '/services'],
        ['Why Us', '/why-us'],
    ] as $i => [$t, $u]) {
        $stNav->execute(['footer_col2', $t, $u, $i + 1]);
    }
    $log[] = 'Synced navigation_menus (footer_col1 & footer_col2)';

    return $log;
};
