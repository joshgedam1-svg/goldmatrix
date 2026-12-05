<?php
namespace App\Controllers;

use App\Services\Database;

class FrontendController {

    private Database $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    private function hp(string $key, string $default = ''): string {
        try {
            $row = $this->db->fetch(
                "SELECT value FROM homepage_sections WHERE section_key = ?",
                [$key]
            );
            return ($row && $row['value'] !== null) ? clean_brand_spelling(normalize_uae_phones((string)$row['value'])) : clean_brand_spelling(normalize_uae_phones($default));
        } catch (\Exception $e) {
            return clean_brand_spelling(normalize_uae_phones($default));
        }
    }

    private function setHP(string $key, string $value): void {
        try {
            $driver = $this->db->getDriver();
            if ($driver === 'sqlite') {
                $this->db->query(
                    "INSERT INTO homepage_sections (section_key, value) VALUES (?, ?) 
                     ON CONFLICT(section_key) DO UPDATE SET value = excluded.value",
                    [$key, $value]
                );
            } else {
                $this->db->query(
                    "INSERT INTO homepage_sections (section_key, value) VALUES (?, ?) 
                     ON DUPLICATE KEY UPDATE value = VALUES(value)",
                    [$key, $value]
                );
            }
        } catch (\Throwable $e) {}
    }

    private function hpItems(string $section): array {
        try {
            $rows = $this->db->fetchAll(
                "SELECT * FROM homepage_items WHERE section = ? AND is_active = 1 ORDER BY sort_order ASC",
                [$section]
            ) ?? [];
            $textKeys = ['title', 'subtitle', 'badge', 'description', 'alt_text', 'content', 'btn1_text', 'btn2_text'];
            foreach ($rows as &$row) {
                foreach ($textKeys as $k) {
                    if (isset($row[$k]) && is_string($row[$k]) && $row[$k] !== '') {
                        $row[$k] = clean_brand_spelling(normalize_uae_phones($row[$k]));
                    }
                }
            }
            return $rows;
        } catch (\Exception $e) {
            return [];
        }
    }

    private function getFooterOffices(): array {
        $raw = $this->hp('footer_offices', '');
        if (empty($raw)) {
            $raw = setting('footer_offices', '');
        }
        if (!empty($raw)) {
            $decoded = is_array($raw) ? $raw : json_decode($raw, true);
            if (is_array($decoded) && !empty($decoded)) {
                return array_filter($decoded, function($o) {
                    return !isset($o['is_active']) || (int)$o['is_active'] === 1;
                });
            }
        }

        return [
            [
                'id'        => 'office_1',
                'title'     => $this->hp('footer_uae_title', 'Headquarters - UAE'),
                'badge'     => 'HEADQUARTERS',
                'phone'     => $this->hp('footer_uae_phone', '+971 527042669'),
                'email'     => $this->hp('footer_email', 'info@goldmatrixsoftware.com'),
                'address'   => $this->hp('footer_uae_address', "Conqueror Tower - Al Ittihad St - near Galleria Mall - Ajman Industrial 1 - Ajman - United Arab Emirates"),
                'map_link'  => '',
                'is_active' => 1,
            ]
        ];
    }

    private function getSolutionsItems(): array {
        $defaultCards = [
            [
                'badge'        => '',
                'title'        => 'Digital Jewellery Catalogue',
                'description'  => 'Create instant digital catalogues with live gold rates and net weight. Share items and quotations directly to WhatsApp in 1 click.',
                'features'     => json_encode([
                    'Category-Wise Jewellery Showcase',
                    'Real-Time Gold Rate & Weight Sync',
                    '1-Click WhatsApp Share with Photos',
                    'Instant Customer Quotations'
                ], JSON_UNESCAPED_SLASHES),
                'icon'         => 'bi-images',
                'extra'        => 'bi-whatsapp',
                'accent_color' => '#D97706',
                'image'        => '/assets/images/digital-jewellery-catalogue.png',
                'alt_text'     => 'GoldMatrix Digital Jewellery Catalogue with WhatsApp Sharing',
                'btn1_text'    => 'Explore Digital Catalogue',
                'btn1_link'    => '/features',
                'sort_order'   => 1,
                'is_active'    => 1
            ],
            [
                'badge'        => 'MULTI-CURRENCY',
                'title'        => 'Live Bullion Rates',
                'description'  => 'Auto-sync live Dubai and bullion market gold rates with multi-currency billing in AED, USD, SAR, and INR.',
                'features'     => json_encode([
                    'Auto-Sync Live Gold & Silver Feeds',
                    'Multi-Currency Billing (AED, USD, SAR)',
                    'Automated Purity & Touch Calculation',
                    'Locked Counter Rates'
                ], JSON_UNESCAPED_SLASHES),
                'icon'         => 'bi-currency-exchange',
                'extra'        => 'bi-globe2',
                'accent_color' => '#2563EB',
                'image'        => '/assets/images/solution-wholesale-bullion.jpg',
                'alt_text'     => 'Live Bullion Rates & Multi-Currency Billing',
                'btn1_text'    => 'Explore Multi-Currency',
                'btn1_link'    => '/solutions/jewellery-wholesale',
                'sort_order'   => 2,
                'is_active'    => 1
            ],
            [
                'badge'        => 'INSTANT AUDIT',
                'title'        => 'RFID Instant Audit',
                'description'  => 'Audit 10,000+ jewellery items across trays and vaults in under 5 minutes with zero stock leakage.',
                'features'     => json_encode([
                    'Scan Entire Trays in 5 Seconds Flat',
                    '100% Real-Time Stock Count',
                    'Automated Missing Item Alerts',
                    'Tamper-Evident RFID Tracking'
                ], JSON_UNESCAPED_SLASHES),
                'icon'         => 'bi-upc-scan',
                'extra'        => 'bi-shield-check',
                'accent_color' => '#059669',
                'image'        => '/assets/images/solution-manufacturing-craft.jpg',
                'alt_text'     => 'RFID Instant Vault & Tray Inventory Audit',
                'btn1_text'    => 'Explore RFID Audit',
                'btn1_link'    => '/features',
                'sort_order'   => 3,
                'is_active'    => 1
            ],
            [
                'badge'        => 'MULTI-LANGUAGE',
                'title'        => 'Multi-Language Support & Global Admin',
                'description'  => 'Native internationalization across English, Arabic, Hindi, and regional languages with multi-currency and security controls.',
                'features'     => json_encode([
                    'English, Arabic, Hindi & Regional Languages',
                    'Multi-Currency & Global Multi-Branch Sync',
                    'Granular User Roles & Permissions',
                    'Forensic Audit Trail & Activity Logs'
                ], JSON_UNESCAPED_SLASHES),
                'icon'         => 'bi-translate',
                'extra'        => 'bi-globe2',
                'accent_color' => '#7C3AED',
                'image'        => '/assets/images/solution-retail-rings.jpg',
                'alt_text'     => 'Multi-Language Support & Global Enterprise Admin',
                'btn1_text'    => 'Explore Multi-Language',
                'btn1_link'    => '/features/settings-admin',
                'sort_order'   => 4,
                'is_active'    => 1
            ]
        ];

        $dbItems = $this->hpItems('solutions_cards');
        $needsReset = false;

        if (empty($dbItems) || count($dbItems) < 4) {
            $needsReset = true;
        } else {
            foreach ($dbItems as $it) {
                $t = $it['title'] ?? '';
                if (stripos($t, 'Jewellery Retail & Showroom') !== false || stripos($t, 'Manufacturing & Jobwork') !== false || stripos($t, 'VAT & Compliance') !== false) {
                    $needsReset = true;
                    break;
                }
            }
        }

        if ($needsReset) {
            try {
                $this->setHP('solutions_badge', 'GLOBAL JEWELLERY PLATFORM');
                $this->setHP('solutions_title', 'Built for Every Jewellery Business Model');
                $this->setHP('solutions_desc', 'Engineered for high-growth jewellery retail, wholesale, and export brands across UAE, Dubai, India, and worldwide markets.');

                $this->db->query("DELETE FROM homepage_items WHERE section = 'solutions_cards'");

                foreach ($defaultCards as $card) {
                    $this->db->query("
                        INSERT INTO homepage_items 
                        (section, badge, title, description, features, icon, extra, accent_color, image, alt_text, btn1_text, btn1_link, sort_order, is_active)
                        VALUES ('solutions_cards', ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 1)
                    ", [
                        $card['badge'], $card['title'], $card['description'], $card['features'],
                        $card['icon'], $card['extra'], $card['accent_color'], $card['image'],
                        $card['alt_text'], $card['btn1_text'], $card['btn1_link'], $card['sort_order']
                    ]);
                }

                $dbItems = $this->hpItems('solutions_cards');
            } catch (\Throwable $e) {}
        }

        if (empty($dbItems) || (isset($dbItems[0]['title']) && stripos($dbItems[0]['title'], 'Jewellery Retail & Showroom') !== false)) {
            return $defaultCards;
        }

        return $dbItems;
    }

    private function getSpotlightItems(): array {
        $dbItems = $this->hpItems('feature_spotlight');
        $hasGirvi = false;
        $hasCRM = false;
        $hasWholesale = false;
        $needsRename = false;

        foreach ($dbItems as $it) {
            $t = $it['title'] ?? '';
            if (stripos($t, 'Girvi') !== false) $hasGirvi = true;
            if (stripos($t, 'CRM') !== false) $hasCRM = true;
            if (stripos($t, 'Wholesale') !== false) $hasWholesale = true;
            if ($t === 'Manufacturing') $needsRename = true;
        }

        if (count($dbItems) < 5 || !$hasGirvi || !$hasCRM || $needsRename || !$hasWholesale) {
            try {
                if ($needsRename) {
                    $this->db->query("UPDATE homepage_items SET title = ? WHERE section = 'feature_spotlight' AND title = 'Manufacturing'", ["Manufacturer's"]);
                }
                if (!$hasWholesale) {
                    $wholesaleFeatures = json_encode([
                        'Bulk purchase and sales order management with multi-party billing',
                        'Party-wise ledger with outstanding, credit limit, and ageing reports',
                        'Karigar / jobwork order tracking with material issue and receipt',
                        'Multi-location stock transfer and inter-branch settlement'
                    ], JSON_UNESCAPED_SLASHES);
                    $this->db->query("
                        INSERT INTO homepage_items 
                        (section, title, subtitle, description, features, alt_text, image, sort_order, is_active)
                        VALUES ('feature_spotlight', 'Wholesale Management', 
                        'Streamline Jewellery Wholesale & Bulk Trade Operations',
                        'GoldMatrix Wholesale Management Software gives jewellery traders complete control over bulk orders, party accounts, and inter-branch inventory. Manage karigar jobwork, multi-party billing, and outstanding dues from a single dashboard.',
                        ?, 'Jewellery Wholesale Management Software Interface', '', 2, 1)
                    ", [$wholesaleFeatures]);
                }
                if (!$hasGirvi) {
                    $girviFeatures = json_encode([
                        'Automate daily, monthly, and compounding interest calculations with penalty rules',
                        'Instant Girvi pawn receipt, pledge token, and legal agreement printing with customer photo',
                        'Real-time valuation of gold and silver ornaments based on live market rates and tested purity',
                        'Automated WhatsApp and SMS payment reminders, interest notices, and settlement tracking'
                    ], JSON_UNESCAPED_SLASHES);
                    $this->db->query("
                        INSERT INTO homepage_items 
                        (section, title, subtitle, description, features, alt_text, image, sort_order, is_active)
                        VALUES ('feature_spotlight', 'Girvi (Mortgage)', 
                        'Streamline Gold Loan & Girvi Operations with Automated Interest',
                        'GoldMatrix Girvi (Mortgage) Software provides a secure, reliable pawn broking and gold loan system built specifically for jewellery businesses. Calculate daily, monthly, or compounding interest accurately, issue legal pledge receipts, and maintain safe vault management.',
                        ?, 'Girvi Mortgage & Gold Loan Software Interface', '', 4, 1)
                    ", [$girviFeatures]);
                }
                if (!$hasCRM) {
                    $crmFeatures = json_encode([
                        '360° customer profile with lifetime purchase history, design preferences, and ring sizes',
                        'Manage monthly gold savings schemes (Swarna Nidhi / 11+1 BC) with digital passbooks',
                        'Automated personalized WhatsApp greetings for birthdays, anniversaries, and festival promotions',
                        'Tiered customer loyalty reward points program with VIP discounts and referral bonus incentives'
                    ], JSON_UNESCAPED_SLASHES);
                    $this->db->query("
                        INSERT INTO homepage_items 
                        (section, title, subtitle, description, features, alt_text, image, sort_order, is_active)
                        VALUES ('feature_spotlight', 'CRM', 
                        'Jewellery Customer Relationship Management & Loyalty Schemes',
                        'GoldMatrix Jewellery CRM Software helps retail jewellers nurture customer relationships, increase repeat showroom visits, and boost customer lifetime value. Seamlessly manage 11+1 monthly gold savings schemes, automated festive wishes, and personalized WhatsApp catalogs.',
                        ?, 'Jewellery CRM & Customer Loyalty Software Interface', '', 5, 1)
                    ", [$crmFeatures]);
                }

                // Enforce exact ordering across all spotlight items
                $this->db->query("UPDATE homepage_items SET sort_order = 1 WHERE section = 'feature_spotlight' AND title LIKE '%Retail%'");
                $this->db->query("UPDATE homepage_items SET sort_order = 2 WHERE section = 'feature_spotlight' AND title LIKE '%Wholesale%'");
                $this->db->query("UPDATE homepage_items SET sort_order = 3 WHERE section = 'feature_spotlight' AND title LIKE '%Manufacturer%'");
                $this->db->query("UPDATE homepage_items SET sort_order = 4 WHERE section = 'feature_spotlight' AND title LIKE '%Girvi%'");
                $this->db->query("UPDATE homepage_items SET sort_order = 5 WHERE section = 'feature_spotlight' AND title = 'CRM'");

                $dbItems = $this->hpItems('feature_spotlight');
            } catch (\Throwable $e) {}
        }

        if (count($dbItems) < 4) {
            return [
                [
                    'id'          => 1,
                    'title'       => 'Retails & Showrooms',
                    'subtitle'    => 'Simplify Jewellery Retail and Showroom Operations',
                    'description' => 'GoldMatrix Jewellery Software is built to support the day-to-day operations of jewellery retail stores and showrooms. It helps businesses maintain control over stock, sales, and customer transactions while ensuring smooth and efficient store management.',
                    'features'    => json_encode([
                        'Track inventory in real time, including available, reserved, and pending items',
                        'Maintain optimal stock levels using smart reorder alerts',
                        'Automate routine processes for sales, purchases, and returns',
                        'Generate barcodes and design custom price tags and labels effortlessly'
                    ]),
                    'alt_text'    => 'Jewellery Retail & Showroom Software Interface',
                    'image'       => '/uploads/homepage/hp_6a9207ee140eb.png',
                    'sort_order'  => 1,
                    'is_active'   => 1
                ],
                [
                    'id'          => 2,
                    'title'       => 'Wholesale Management',
                    'subtitle'    => 'Streamline Jewellery Wholesale & Bulk Trade Operations',
                    'description' => 'GoldMatrix Wholesale Management Software gives jewellery traders complete control over bulk orders, party accounts, and inter-branch inventory. Manage karigar jobwork, multi-party billing, and outstanding dues from a single dashboard.',
                    'features'    => json_encode([
                        'Bulk purchase and sales order management with multi-party billing',
                        'Party-wise ledger with outstanding, credit limit, and ageing reports',
                        'Karigar / jobwork order tracking with material issue and receipt',
                        'Multi-location stock transfer and inter-branch settlement'
                    ]),
                    'alt_text'    => 'Jewellery Wholesale Management Software Interface',
                    'image'       => '',
                    'sort_order'  => 2,
                    'is_active'   => 1
                ],
                [
                    'id'          => 3,
                    'title'       => "Manufacturer's",
                    'subtitle'    => 'Improve Productivity with Jewellery Manufacturing Software',
                    'description' => 'GoldMatrix Manufacturing Software is designed to support jewellery manufacturers by simplifying production management and improving operational control. It helps businesses plan, track, and optimize manufacturing activities while maintaining accuracy and cost efficiency.',
                    'features'    => json_encode([
                        'Plan and manage production jobs with clear task assignments',
                        'Support batch-based manufacturing for better efficiency',
                        'Calculate accurate production costs and track finished goods sales',
                        'Monitor work-in-progress inventory at every stage'
                    ]),
                    'alt_text'    => 'Jewellery Manufacturing & Production Dashboard',
                    'image'       => '/uploads/homepage/hp_6a92088a510d9.png',
                    'sort_order'  => 3,
                    'is_active'   => 1
                ],
                [
                    'id'          => 4,
                    'title'       => 'Girvi (Mortgage)',
                    'subtitle'    => 'Streamline Gold Loan & Girvi Operations with Automated Interest',
                    'description' => 'GoldMatrix Girvi (Mortgage) Software provides a secure, reliable pawn broking and gold loan system built specifically for jewellery businesses. Calculate daily, monthly, or compounding interest accurately, issue legal pledge receipts, and maintain safe vault management.',
                    'features'    => json_encode([
                        'Automate daily, monthly, and compounding interest calculations with penalty rules',
                        'Instant Girvi pawn receipt, pledge token, and legal agreement printing with customer photo',
                        'Real-time valuation of gold and silver ornaments based on live market rates and tested purity',
                        'Automated WhatsApp and SMS payment reminders, interest notices, and settlement tracking'
                    ]),
                    'alt_text'    => 'Girvi Mortgage & Gold Loan Software Interface',
                    'image'       => '',
                    'sort_order'  => 4,
                    'is_active'   => 1
                ],
                [
                    'id'          => 5,
                    'title'       => 'CRM',
                    'subtitle'    => 'Jewellery Customer Relationship Management & Loyalty Schemes',
                    'description' => 'GoldMatrix Jewellery CRM Software helps retail jewellers nurture customer relationships, increase repeat showroom visits, and boost customer lifetime value. Seamlessly manage 11+1 monthly gold savings schemes, automated festive wishes, and personalized WhatsApp catalogs.',
                    'features'    => json_encode([
                        '360° customer profile with lifetime purchase history, design preferences, and ring sizes',
                        'Manage monthly gold savings schemes (Swarna Nidhi / 11+1 BC) with digital passbooks',
                        'Automated personalized WhatsApp greetings for birthdays, anniversaries, and festival promotions',
                        'Tiered customer loyalty reward points program with VIP discounts and referral bonus incentives'
                    ]),
                    'alt_text'    => 'Jewellery CRM & Customer Loyalty Software Interface',
                    'image'       => '',
                    'sort_order'  => 5,
                    'is_active'   => 1
                ]
            ];
        }

        return $dbItems;
    }

    private function getBrandLogos(): array {
        $items = $this->hpItems('brand_logos');
        if (!empty($items)) {
            return $items;
        }
        return [
            ['id'=>1, 'title'=>'PC Jeweller', 'link'=>'https://www.pcjeweller.com/', 'image'=>'/assets/images/brands/pcjeweller.svg'],
            ['id'=>2, 'title'=>'Kalyan Jewellers', 'link'=>'https://www.kalyanjewellers.net/', 'image'=>'/assets/images/brands/kalyan.svg'],
            ['id'=>3, 'title'=>'Jos Alukkas', 'link'=>'https://www.josalukkas.com/', 'image'=>'/assets/images/brands/josalukkas.svg'],
            ['id'=>4, 'title'=>'Senco Gold & Diamonds', 'link'=>'https://sencogoldanddiamonds.com/', 'image'=>'/assets/images/brands/senco.svg'],
            ['id'=>5, 'title'=>'Tanishq (A TATA Product)', 'link'=>'https://www.tanishq.co.in/', 'image'=>'/assets/images/brands/tanishq.svg'],
            ['id'=>6, 'title'=>'Malabar Gold & Diamonds', 'link'=>'https://www.malabargoldanddiamonds.com/', 'image'=>'/assets/images/brands/malabar.svg'],
            ['id'=>7, 'title'=>'Joyalukkas', 'link'=>'https://www.joyalukkas.in/', 'image'=>'/assets/images/brands/joyalukkas.svg'],
            ['id'=>8, 'title'=>'TBZ The Original', 'link'=>'https://www.tbztheoriginal.com/', 'image'=>'/assets/images/brands/tbz.svg'],
            ['id'=>9, 'title'=>'PNG Jewellers', 'link'=>'https://www.pngjewellers.com/', 'image'=>'/assets/images/brands/png.svg'],
            ['id'=>10, 'title'=>'Bhima Jewellers', 'link'=>'https://www.bhimagold.com/', 'image'=>'/assets/images/brands/bhima.svg'],
        ];
    }

    private function getIntegrationsItems(): array {
        $items = $this->hpItems('integrations');
        if (!empty($items)) {
            return $items;
        }
        return [
            ['id'=>1, 'title'=>'Shopify', 'description'=>'Sync products, orders, customers, and payments seamlessly in real time', 'icon'=>'bi-shop', 'link'=>'#contact', 'image'=>'/assets/images/integrations/shopify.svg', 'alt_text'=>'Shopify', 'sort_order'=>1, 'is_active'=>1],
            ['id'=>2, 'title'=>'WooCommerce', 'description'=>'Manage store data, orders, and inventory directly from WordPress', 'icon'=>'bi-wordpress', 'link'=>'#contact', 'image'=>'/assets/images/integrations/woocommerce.svg', 'alt_text'=>'WooCommerce', 'sort_order'=>2, 'is_active'=>1],
            ['id'=>3, 'title'=>'WhatsApp', 'description'=>'Enable instant customer communication and automated message workflows', 'icon'=>'bi-whatsapp', 'link'=>'#contact', 'image'=>'/assets/images/integrations/whatsapp.svg', 'alt_text'=>'WhatsApp', 'sort_order'=>3, 'is_active'=>1],
            ['id'=>4, 'title'=>'Email & SMS', 'description'=>'Send transactional emails, alerts, and notifications with full tracking', 'icon'=>'bi-envelope-at', 'link'=>'#contact', 'image'=>'/assets/images/integrations/email.svg', 'alt_text'=>'Email & SMS', 'sort_order'=>4, 'is_active'=>1],
            ['id'=>5, 'title'=>'Gmail', 'description'=>'Integrate Gmail to manage conversations and email automation centrally', 'icon'=>'bi-google', 'link'=>'#contact', 'image'=>'/assets/images/integrations/gmail.svg', 'alt_text'=>'Gmail', 'sort_order'=>5, 'is_active'=>1],
            ['id'=>6, 'title'=>'Authorize.Net', 'description'=>'Authorize.Net A Visa Solution - Secure payment gateway processing', 'icon'=>'bi-credit-card-2-front', 'link'=>'#contact', 'image'=>'/assets/images/integrations/authorizenet.svg', 'alt_text'=>'Authorize.Net', 'sort_order'=>6, 'is_active'=>1],
            ['id'=>7, 'title'=>'HID Global', 'description'=>'Integrate secure identity access and authentication hardware systems', 'icon'=>'bi-shield-lock', 'link'=>'#contact', 'image'=>'/assets/images/integrations/hid.svg', 'alt_text'=>'HID Global', 'sort_order'=>7, 'is_active'=>1],
            ['id'=>8, 'title'=>'QuickBooks', 'description'=>'Automate accounting, invoices, expenses, and financial reporting', 'icon'=>'bi-file-earmark-spreadsheet', 'link'=>'#contact', 'image'=>'/assets/images/integrations/quickbooks.svg', 'alt_text'=>'QuickBooks', 'sort_order'=>8, 'is_active'=>1],
            ['id'=>9, 'title'=>'Chainway', 'description'=>'Connect barcode scanners and RFID devices for smart operations', 'icon'=>'bi-upc-scan', 'link'=>'#contact', 'image'=>'/assets/images/integrations/chainway.svg', 'alt_text'=>'Chainway', 'sort_order'=>9, 'is_active'=>1],
            ['id'=>10, 'title'=>'Planet Payment', 'description'=>'Accept global card payments with fast and reliable processing', 'icon'=>'bi-globe', 'link'=>'#contact', 'image'=>'/assets/images/integrations/planet.svg', 'alt_text'=>'Planet', 'sort_order'=>10, 'is_active'=>1],
            ['id'=>11, 'title'=>'E-Way Bill', 'description'=>'E-way Bill E-Way bill system is for Tax registered person', 'icon'=>'bi-truck', 'link'=>'#contact', 'image'=>'/assets/images/integrations/ewaybill.svg', 'alt_text'=>'E-Way Bill', 'sort_order'=>11, 'is_active'=>1],
            ['id'=>12, 'title'=>'E-Invoice', 'description'=>'E-invoice bill system is for Tax registered person', 'icon'=>'bi-file-earmark-check', 'link'=>'#contact', 'image'=>'/assets/images/integrations/einvoice.svg', 'alt_text'=>'E-Invoice', 'sort_order'=>12, 'is_active'=>1],
            ['id'=>13, 'title'=>'AML Compliance', 'description'=>'Jewellery ERP like GoldMatrix can support AML compliance', 'icon'=>'bi-shield-check', 'link'=>'#contact', 'image'=>'/assets/images/integrations/aml.svg', 'alt_text'=>'AML Compliance', 'sort_order'=>13, 'is_active'=>1],
        ];
    }

    public function home(?string $countryCode = null): void {
        if (setting('content_sync_version', '') !== '2026-11-28-v2') {
            try {
                $syncFn = require dirname(__DIR__) . '/Data/sync_live_content.php';
                $syncFn($this->db);
                if (!headers_sent()) {
                    header('X-LiteSpeed-Purge: *');
                }
            } catch (\Throwable $e) {}
        }

        $heroSlides = $this->hpItems('hero_slides');
        $metaTitle  = $this->hp('meta_title', 'Jewellery Software & ERP for Jewellers | GoldMatrix Software');
        $metaDesc   = $this->hp('meta_desc', 'Jewellery software for retail, wholesale and manufacturing. Manage stock, POS billing, orders, production and branches in one ERP. Book a free demo.');
        $metaKeys   = $this->hp('meta_keywords', 'jewelry erp software, jewellery pos system, gold shop software, jewellery management software');
        $canonical  = site_url('/');
        $customHreflang = null;

        if ($countryCode !== null) {
            $c = $this->getCountryLandingData($countryCode);
            $metaTitle = $c['meta_title'];
            $metaDesc  = $c['meta_desc'];
            $metaKeys  = $c['meta_keywords'];
            $canonical = site_url($c['code']);
            $customHreflang = ['x-default' => site_url('/')];
            foreach ($this->getCountrySeoList() as $cItem) {
                $customHreflang[$cItem['hreflang']] = site_url($cItem['code']);
            }
            if (!empty($heroSlides[0])) {
                $heroSlides[0]['badge']       = $c['flag'] . ' ' . $c['eyebrow'];
                $heroSlides[0]['title']       = $c['h1'];
                $heroSlides[0]['description'] = $c['hero_subtitle'];
            }
        }

        $data = [
            // ── META/SEO ──
            'meta_title'        => $metaTitle,
            'meta_desc'         => $metaDesc,
            'meta_keywords'     => $metaKeys,
            'canonical_url'     => $canonical,
            'custom_hreflang'   => $customHreflang,
            'og_title'          => $metaTitle,
            'og_desc'           => $metaDesc,
            'og_image'          => $this->hp('og_image',           ''),

            // ── HERO ──
            'hero_badge'        => $this->hp('hero_badge',         'GOLDMATRIX SOFTWARE'),
            'hero_title_line1'  => $this->hp('hero_title_line1',   'Smart ERP for'),
            'hero_title_line2'  => $this->hp('hero_title_line2',   'Jewellery Businesses'),
            'hero_desc'         => $this->hp('hero_desc',          'Manage your sales, inventory, purchases & more from a single, powerful dashboard.'),
            'hero_btn1_text'    => $this->hp('hero_btn1_text',     'Explore Dashboard'),
            'hero_btn1_link'    => $this->hp('hero_btn1_link',     '#contact'),
            'hero_btn2_text'    => $this->hp('hero_btn2_text',     'Start 7-Day Free Trial'),
            'hero_btn2_link'    => $this->hp('hero_btn2_link',     '#contact'),
            'hero_sub_badge1'   => $this->hp('hero_sub_badge1',    'Real-time Analytics'),
            'hero_sub_badge2'   => $this->hp('hero_sub_badge2',    'Inventory Control'),
            'hero_sub_badge3'   => $this->hp('hero_sub_badge3',    'Sales Tracking'),
            'hero_sub_badge4'   => $this->hp('hero_sub_badge4',    'Secure & Reliable'),
            'hero_image'        => $this->hp('hero_image',         ''),
            'hero_display_mode' => $this->hp('hero_display_mode',  'auto'),
            'hero_slides'       => $heroSlides,

            // ── FEATURE SHOWCASE ──
            'showcase_enabled'         => $this->hp('showcase_enabled',         '1'),
            'showcase_badge'           => $this->hp('showcase_badge',           ''),
            'showcase_title'           => $this->hp('showcase_title',           'The only software for Jewelry business'),
            'showcase_title_highlight' => $this->hp('showcase_title_highlight', 'Jewelry business'),
            'showcase_desc'            => $this->hp('showcase_desc',            ''),
            'showcase_items'           => !empty($this->hpItems('feature_showcase')) ? $this->hpItems('feature_showcase') : [
                [
                    'id'           => 1,
                    'title'        => 'Transaction report',
                    'subtitle'     => 'Gain Complete Financial Clarity',
                    'description'  => 'The Transaction Report ensures transparent and detailed tracking of all financial activities within your jewelry business. From purchases and sales to returns and adjustments, this report provides an organized view of every transaction, enabling better financial management and decision-making.',
                    'icon'         => 'bi-bar-chart-fill',
                    'accent_color' => '#DC9423',
                    'alt_text'     => 'Transaction report Dashboard',
                    'image'        => '',
                    'btn1_text'    => '',
                    'btn1_link'    => '#contact',
                    'features'     => '',
                    'sort_order'   => 1,
                    'is_active'    => 1
                ],
                [
                    'id'           => 2,
                    'title'        => 'Marketing Integrations',
                    'subtitle'     => 'Connect, Automate, and Grow',
                    'description'  => 'Seamlessly integrate your business with leading marketing platforms to streamline promotions and customer engagement. From campaign tracking to performance insights, Marketing Integrations help you automate outreach, analyze results, and optimize strategies.',
                    'icon'         => 'bi-person-fill',
                    'accent_color' => '#8B5CF6',
                    'alt_text'     => 'Marketing Integrations',
                    'image'        => '',
                    'btn1_text'    => '',
                    'btn1_link'    => '#contact',
                    'features'     => '',
                    'sort_order'   => 2,
                    'is_active'    => 1
                ]
            ],

            // ── FEATURE SPOTLIGHT (ZIG-ZAG) ──
            'spotlight_enabled'         => $this->hp('spotlight_enabled',         '1'),
            'spotlight_badge'           => $this->hp('spotlight_badge',           ''),
            'spotlight_title'           => $this->hp('spotlight_title',           'Built to Power Every Stage of Jewellery Business'),
            'spotlight_title_highlight' => $this->hp('spotlight_title_highlight', 'Jewellery Business'),
            'spotlight_desc'            => $this->hp('spotlight_desc',            ''),
            'spotlight_items'           => $this->getSpotlightItems(),

            // ── POWERFUL FEATURES (5 CARDS GRID) ──
            'pfeat_enabled'     => $this->hp('pfeat_enabled',      '1'),
            'pfeat_badge'       => $this->hp('pfeat_badge',        'POWERFUL FEATURES'),
            'pfeat_title'       => $this->hp('pfeat_title',        'An Easy-To-Use Cloud Based Jewelry ERP Software'),
            'pfeat_desc'        => $this->hp('pfeat_desc',         'GoldMatrix ERP is designed to simplify and automate every aspect of your jewelry business. From accounting to inventory, everything in one integrated platform.'),
            'pfeat_cta_text'    => $this->hp('pfeat_cta_text',     'Explore All Features →'),
            'pfeat_cta_link'    => $this->hp('pfeat_cta_link',     '#modules'),
            'pfeat_items'       => !empty($this->hpItems('powerful_features')) ? $this->hpItems('powerful_features') : [
                [
                    'id'          => 1,
                    'title'       => 'Accounts Management',
                    'description' => 'Manage financial records, ledgers, payments, and reports with complete accuracy.',
                    'icon'        => 'bi-receipt-cutoff',
                    'link'        => '#contact',
                    'image'       => 'https://images.unsplash.com/photo-1554224155-8d04cb21cd6c?w=600&auto=format&fit=crop&q=80',
                    'alt_text'    => 'Accounts & Financial Management',
                    'sort_order'  => 1,
                    'is_active'   => 1
                ],
                [
                    'id'          => 2,
                    'title'       => 'Tax Calculation',
                    'description' => 'Automated tax calculations ensure compliance, accuracy, and faster billing processes.',
                    'icon'        => 'bi-calculator',
                    'link'        => '#contact',
                    'image'       => 'https://images.unsplash.com/photo-1586486855514-8c633cc6fd38?w=600&auto=format&fit=crop&q=80',
                    'alt_text'    => 'Tax Calculation & Compliance',
                    'sort_order'  => 2,
                    'is_active'   => 1
                ],
                [
                    'id'          => 3,
                    'title'       => 'Stock Management',
                    'description' => 'Track jewellery inventory in real time across stores and branches.',
                    'icon'        => 'bi-box-seam',
                    'link'        => '#contact',
                    'image'       => 'https://images.unsplash.com/photo-1515562141207-7a88fb7ce338?w=600&auto=format&fit=crop&q=80',
                    'alt_text'    => 'Real-time Stock & Inventory Management',
                    'sort_order'  => 3,
                    'is_active'   => 1
                ],
                [
                    'id'          => 4,
                    'title'       => 'Mobile Application',
                    'description' => 'Access business operations, reports, and inventory anytime using mobile application.',
                    'icon'        => 'bi-phone',
                    'link'        => '#contact',
                    'image'       => 'https://images.unsplash.com/photo-1512941937669-90a1b58e7e9c?w=600&auto=format&fit=crop&q=80',
                    'alt_text'    => 'Mobile Application for Jewellers',
                    'sort_order'  => 4,
                    'is_active'   => 1
                ],
                [
                    'id'          => 5,
                    'title'       => 'QR & Barcode Creation',
                    'description' => 'Generate QR codes and barcodes for fast, accurate item identification.',
                    'icon'        => 'bi-qr-code-scan',
                    'link'        => '#contact',
                    'image'       => 'https://images.unsplash.com/photo-1605100804763-247f67b3557e?w=600&auto=format&fit=crop&q=80',
                    'alt_text'    => 'QR & Barcode Tagging for Jewellery',
                    'sort_order'  => 5,
                    'is_active'   => 1
                ]
            ],

            // ── INTEGRATIONS SECTION ──
            'integrations_enabled' => $this->hp('integrations_enabled', '1'),
            'integrations_badge'   => $this->hp('integrations_badge',   'CONFIGURABLE OPERATIONS'),
            'integrations_title'   => $this->hp('integrations_title',   'Jewellery Business Workflows Across Markets'),
            'integrations_desc'    => $this->hp('integrations_desc',    'Connect GoldMatrix with e-commerce, messaging, accounting, payments, access-control and jewellery hardware tools.'),
            'integrations_items'   => $this->getIntegrationsItems(),

            // ── BRAND LOGOS STRIP ──
            'brands_title'      => $this->hp('brands_title',       "Trusted By Leading\nJewellery Brands"),
            'brand_logos'       => $this->getBrandLogos(),

            // ── CONNECTED / ABOUT ──
            'conn_badge'        => $this->hp('conn_badge',         'ONE PLATFORM'),
            'conn_title'        => $this->hp('conn_title',         'Every Part of Your Jewellery Business,'),
            'conn_title2'       => $this->hp('conn_title2',        'Connected.'),
            'conn_desc'         => $this->hp('conn_desc',          'From retail to manufacturing and inventory to accounting, GoldMatrix connects jewellery business workflows in one ERP platform.'),

            // ── BUSINESS SOLUTIONS (4 CARDS) ──
            'solutions_enabled' => $this->hp('solutions_enabled', '1'),
            'solutions_badge'   => $this->hp('solutions_badge',   'GLOBAL JEWELLERY PLATFORM'),
            'solutions_title'   => $this->hp('solutions_title',   'Built for Every Jewellery Business Model'),
            'solutions_desc'    => $this->hp('solutions_desc',    'GoldMatrix brings catalogue sharing, bullion rates, RFID stock audits and language and branch controls into one jewellery platform.'),
            'solutions_items'   => $this->getSolutionsItems(),

            // ── MODULES ──
            'modules_title'     => $this->hp('modules_title',      'Modules That Work Seamlessly'),
            'modules_desc'      => $this->hp('modules_desc',       'From access control to offline sync, GoldMatrix ERP is designed to scale with your business and adapt to your workflows.'),
            'modules_items'     => $this->hpItems('modules'),

            // ── WHY SECTION ──
            'why_badge'         => $this->hp('why_badge',          'MADE FOR JEWELLERY BUSINESS'),
            'why_title'         => $this->hp('why_title',          'Built Around How Jewellery'),
            'why_title2'        => $this->hp('why_title2',         'Businesses Actually Work.'),
            'why_video_url'     => $this->hp('why_video_url',      ''),
            'why_image'         => $this->hp('why_image',         ''),
            'why_explore_text'  => $this->hp('why_explore_text',   'Explore Features →'),
            'why_explore_link'  => $this->hp('why_explore_link',   '#modules'),

            // ── STATS ──
            'stats_stat1_num'   => $this->hp('stats_stat1_num',    '1,500+'),
            'stats_stat1_label' => $this->hp('stats_stat1_label',  'Happy Customers'),
            'stats_stat2_num'   => $this->hp('stats_stat2_num',    '12+'),
            'stats_stat2_label' => $this->hp('stats_stat2_label',  'Countries'),
            'stats_stat3_num'   => $this->hp('stats_stat3_num',    '25+'),
            'stats_stat3_label' => $this->hp('stats_stat3_label',  'Years of Experience'),
            'stats_stat4_num'   => $this->hp('stats_stat4_num',    '24/7'),
            'stats_stat4_label' => $this->hp('stats_stat4_label',  'Dedicated Support'),

            // ── TESTIMONIALS ──
            'testi_tag'         => $this->hp('testi_tag',          'What Our Customers Say'),
            'testi_view_all'    => $this->hp('testi_view_all',     'View All Testimonials →'),

            // ── CTA ──
            'cta_title'         => $this->hp('cta_title',          'Ready to Transform Your Jewelry Business?'),
            'cta_desc'          => $this->hp('cta_desc',           'Join 1000+ jewelers who trust GoldMatrix ERP. Get your free demo today.'),
            'cta_btn1_text'     => $this->hp('cta_btn1_text',      '🚀 Book Free Demo'),
            'cta_btn1_link'     => $this->hp('cta_btn1_link',      '#contact'),
            'cta_btn2_text'     => $this->hp('cta_btn2_text',      '📞 +971 502743168'),
            'cta_btn2_link'     => $this->hp('cta_btn2_link',      'tel:+971502743168'),

            // ── FOOTER ──
            'footer_tagline'       => $this->hp('footer_tagline',       'We build jewellery-specific software delivering accuracy, control, scalability, and business growth'),
            'footer_uae_title'     => $this->hp('footer_uae_title',     'Headquarters - UAE'),
            'footer_uae_address'   => $this->hp('footer_uae_address',   "Shop No. 25/A\nCentral Gold Souq Block No. 8,\nAl Majaz -1 King Faisal Road - Sharjah"),
            'footer_uae_phone'     => $this->hp('footer_uae_phone',     '+971 502743168'),
            'footer_india_title'   => $this->hp('footer_india_title',   'India'),
            'footer_india_address' => $this->hp('footer_india_address', "India, 01/A, Hingna Rd,\nM.I.D.C, Maharashtra - 440022"),
            'footer_india_phone'   => $this->hp('footer_india_phone',   '+971 502743168'),
            'footer_email'         => $this->hp('footer_email',         'info@goldmatrixsoftware.com'),
            'footer_email_2'       => $this->hp('footer_email_2',       'goldmatrixsoftware@gmail.com'),
            'social_facebook'      => $this->hp('social_facebook',      setting('social_facebook', 'https://www.facebook.com/goldmatrixsoftware')),
            'social_twitter'       => $this->hp('social_twitter',       setting('social_twitter', 'https://x.com/goldmatrixerp')),
            'social_instagram'     => $this->hp('social_instagram',     setting('social_instagram', 'https://www.instagram.com/goldmatrixsoftware')),
            'social_linkedin'      => $this->hp('social_linkedin',      setting('social_linkedin', 'https://www.linkedin.com/company/goldmatrix-software')),
            'social_youtube'       => $this->hp('social_youtube',       setting('social_youtube', 'https://www.youtube.com/@goldmatrixsoftware')),
            'social_whatsapp'      => $this->hp('social_whatsapp',      setting('social_whatsapp', 'https://wa.me/971502743168')),
            'social_pinterest'     => $this->hp('social_pinterest',     setting('social_pinterest', '')),
            'social_telegram'      => $this->hp('social_telegram',      setting('social_telegram', '')),
            'footer_copyright'     => $this->hp('footer_copyright',     '© ' . date('Y') . ' GoldMatrix Software. All Rights Reserved.'),
            'footer_offices'       => $this->getFooterOffices(),

            // ── GLOBAL PRESENCE / SLIDING COUNTRIES ──
            'countries_slider_enabled' => $this->hp('countries_slider_enabled', '1'),
            'countries_badge'          => $this->hp('countries_badge',          'GLOBAL PRESENCE'),
            'countries_title'          => $this->hp('countries_title',          'Trusted by Jewellers Across the Globe'),
            'sliding_countries'        => $this->hpItems('sliding_countries'),

            // ── MOBILE APP SHOWCASE & FEATURE CARDS (BOTTOM) ──
            'mobile_app_enabled'      => $this->hp('mobile_app_enabled',      '1'),
            'mobile_app_badge'        => $this->hp('mobile_app_badge',        'MOBILE JEWELLERY ERP'),
            'mobile_app_title'        => $this->hp('mobile_app_title',        'Start Using Jewellers App Today'),
            'mobile_app_desc'         => $this->hp('mobile_app_desc',         'Empowering Jewellers to Manage, Track & Grow their Business Anytime, Anywhere on Android & iOS.'),
            'mobile_app_banner_image' => $this->hp('mobile_app_banner_image', '/assets/images/jewellers-app-banner.png'),
            'mobile_app_android_link' => $this->hp('mobile_app_android_link', '#contact'),
            'mobile_app_ios_link'     => $this->hp('mobile_app_ios_link',     '#contact'),
            'mobile_app_cta_badge'    => $this->hp('mobile_app_cta_badge',    'Trusted by 1000+ Jewellers Across India'),
            'mobile_app_cards'        => !empty($this->hpItems('mobile_app_cards')) ? $this->hpItems('mobile_app_cards') : [
                [
                    'title'       => 'Real-Time Stock & Inventory',
                    'description' => 'Track your complete jewellery stock, weight categories, and branch balances instantly on your smartphone.',
                    'icon'        => 'bi-box-seam-fill',
                    'image'       => '',
                    'link'        => '#contact',
                    'sort_order'  => 1
                ],
                [
                    'title'       => 'Mobile POS & Instant Billing',
                    'description' => 'Create Tax invoices, calculate making charges, and generate estimates directly from your tablet or mobile.',
                    'icon'        => 'bi-receipt',
                    'image'       => '',
                    'link'        => '#contact',
                    'sort_order'  => 2
                ],
                [
                    'title'       => 'Digital Gold Saving Schemes',
                    'description' => 'Manage monthly customer kitty and advance booking schemes with automatic receipts and payment tracking.',
                    'icon'        => 'bi-piggy-bank-fill',
                    'image'       => '',
                    'link'        => '#contact',
                    'sort_order'  => 3
                ],
                [
                    'title'       => 'Live Gold & Silver Rates',
                    'description' => 'Display automatic real-time 22K/24K gold rates with custom showroom board pricing and push notifications.',
                    'icon'        => 'bi-graph-up-arrow',
                    'image'       => '',
                    'link'        => '#contact',
                    'sort_order'  => 4
                ],
                [
                    'title'       => 'Customer Digital Catalog',
                    'description' => 'Showcase your trending diamond rings, necklaces, and bridal sets to customers with custom price visibility.',
                    'icon'        => 'bi-gem',
                    'image'       => '',
                    'link'        => '#contact',
                    'sort_order'  => 5
                ],
                [
                    'title'       => 'Cloud Backup & 24/7 Support',
                    'description' => 'End-to-end encrypted cloud storage with automatic daily backups and round-the-clock priority assistance.',
                    'icon'        => 'bi-shield-check',
                    'image'       => '',
                    'link'        => '#contact',
                    'sort_order'  => 6
                ]
            ],

            // ── AWARDS & RECOGNITION ──
            'awards_enabled'  => $this->hp('awards_enabled', '1'),
            'awards_badge'    => $this->hp('awards_badge', 'AWARDS'),
            'awards_title'    => $this->hp('awards_title', 'Awards'),
            'awards_subtitle' => $this->hp('awards_subtitle', 'Recognized by industry leaders for performance, usability, and customer trust.'),
            'awards_items'    => $this->hpItems('awards'),

            // ── DYNAMIC ITEMS FROM DB ──
            'trust_countries'   => $this->hpItems('trust_countries'),
            'features_items'    => $this->hpItems('features'),
            'solutions_cards'   => $this->getSolutionsItems(),
            'why_features'      => $this->hpItems('why_features'),
            'stats_items'       => $this->hpItems('stats'),
            'testimonials'      => $this->hpItems('testimonials'),
            'brand_logos'       => $this->getBrandLogos(),
            'modules_items'     => $this->hpItems('modules'),
            'faqs'              => $this->hpItems('faqs'),
            'nav_links'         => $this->hpItems('nav_links'),

            // ── DYNAMIC NAVIGATION MENUS ──
            'header_menu'        => $this->getMenu('header'),
            'footer_col1_menu'   => $this->getMenu('footer_col1'),
            'footer_col2_menu'   => $this->getMenu('footer_col2'),
            'footer_col3_menu'   => $this->getMenu('footer_col3'),
            'footer_bottom_menu' => $this->getMenu('footer_bottom'),
        ];

        view('frontend.home', $data);
    }

    /**
     * Services Directory / Listing Page
     */
    public function servicesIndex(): void {
        $services = $this->getServicesData();
        $data = [
            'meta_title'         => 'Jewellery ERP Solutions for Every Business | GoldMatrix',
            'meta_desc'          => 'Explore GoldMatrix jewellery ERP solutions for retail, manufacturing, wholesale, inventory, digital catalogues and financial workflows. Request a demo.',
            'meta_keywords'      => 'jewellery ERP solutions, jewellery pos software, jewellery manufacturing software, bullion trading erp, rfid jewellery inventory',
            'services'           => $services,
            'header_menu'        => $this->getMenu('header'),
            'footer_col1_menu'   => $this->getMenu('footer_col1'),
            'footer_col2_menu'   => $this->getMenu('footer_col2'),
            'footer_col3_menu'   => $this->getMenu('footer_col3'),
            'footer_bottom_menu' => $this->getMenu('footer_bottom'),
        ];
        view('frontend.services-index', $data);
    }

    /**
     * Single Service Detail Sub-Page
     */
    public function serviceDetail(string $slug): void {
        $aliases = [
            'retail-jewelry-software'          => 'jewelry-retail-pos-software',
            'pos-system-jewelry-store'         => 'jewelry-retail-pos-software',
            'pos-system-for-jewelry-store'     => 'jewelry-retail-pos-software',
            'gold-loan-girvi-software'         => 'jewelry-retail-pos-software',
            'bullion-wholesale-trading'        => 'wholesale-bullion-management',
            'jewelry-e-commerce-omnichannel'   => 'jewelry-ecommerce-catalog',
            'jewelry-accounting-gst'           => 'jewelry-accounting-gst-software',
            'rfid-jewelry'                     => 'rfid-jewelry-automation',
            'manufacturing'                    => 'jewelry-manufacturing-software'
        ];
        if (isset($aliases[$slug])) {
            $slug = $aliases[$slug];
        }

        $services = $this->getServicesData();
        if (!isset($services[$slug])) {
            http_response_code(404);
            view('admin.errors.404', [
                'title'              => '404 - Service Not Found',
                'header_menu'        => $this->getMenu('header'),
                'footer_col1_menu'   => $this->getMenu('footer_col1'),
                'footer_col2_menu'   => $this->getMenu('footer_col2'),
                'footer_col3_menu'   => $this->getMenu('footer_col3'),
                'footer_bottom_menu' => $this->getMenu('footer_bottom'),
            ]);
            return;
        }

        $service = $services[$slug];
        
        // Related services
        $related = [];
        foreach ($service['related_slugs'] as $rSlug) {
            if (isset($services[$rSlug])) {
                $related[] = $services[$rSlug];
            }
        }

        $canonicalUrl = site_url('services/' . $slug);
        $breadcrumbsSchema = [
            '@context'        => 'https://schema.org',
            '@type'           => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => site_url('/')],
                ['@type' => 'ListItem', 'position' => 2, 'name' => 'Solutions', 'item' => site_url('services')],
                ['@type' => 'ListItem', 'position' => 3, 'name' => $service['title'], 'item' => $canonicalUrl],
            ],
        ];
        $softwareSchema = [
            '@context'            => 'https://schema.org',
            '@type'               => 'SoftwareApplication',
            'name'                => $service['title'],
            'applicationCategory' => 'BusinessApplication',
            'operatingSystem'     => 'Web, Windows, Android, iOS',
            'description'         => $service['meta_desc'],
            'url'                 => $canonicalUrl,
            'provider'            => [
                '@type'   => 'Organization',
                'name'    => 'GoldMatrix Software FZE LLC',
                'url'     => site_url('/'),
                'address' => [
                    '@type'           => 'PostalAddress',
                    'streetAddress'   => 'Conqueror Tower, Al Ittihad St, Ajman Industrial 1',
                    'addressLocality' => 'Ajman',
                    'addressCountry'  => 'AE',
                ],
            ],
        ];
        $schemaArray = [$breadcrumbsSchema, $softwareSchema];
        if (!empty($service['faqs']) && is_array($service['faqs'])) {
            $faqEntities = [];
            foreach ($service['faqs'] as $f) {
                if (!empty($f['q']) && !empty($f['a'])) {
                    $faqEntities[] = [
                        '@type'          => 'Question',
                        'name'           => $f['q'],
                        'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f['a']],
                    ];
                }
            }
            if (!empty($faqEntities)) {
                $schemaArray[] = [
                    '@context'   => 'https://schema.org',
                    '@type'      => 'FAQPage',
                    'mainEntity' => $faqEntities,
                ];
            }
        }

        $data = [
            'service'            => $service,
            'related_services'   => $related,
            'all_services'       => $services,
            'meta_title'         => $service['meta_title'],
            'meta_desc'          => $service['meta_desc'],
            'meta_keywords'      => $service['meta_keywords'],
            'canonical_url'      => $canonicalUrl,
            'og_title'           => $service['meta_title'],
            'og_desc'            => $service['meta_desc'],
            'og_url'             => $canonicalUrl,
            'og_image'           => $service['hero_image'] ?? '/assets/images/why-goldmatrix-mockup.png',
            'schema_json'        => $schemaArray,
            'header_menu'        => $this->getMenu('header'),
            'footer_col1_menu'   => $this->getMenu('footer_col1'),
            'footer_col2_menu'   => $this->getMenu('footer_col2'),
            'footer_col3_menu'   => $this->getMenu('footer_col3'),
            'footer_bottom_menu' => $this->getMenu('footer_bottom'),
        ];

        view('frontend.service-detail', $data);
    }

    /**
     * Why Choose Us Page
     */
    public function whyUs(): void {
        $breadcrumbsSchema = [
            '@context'        => 'https://schema.org',
            '@type'           => 'BreadcrumbList',
            'itemListElement' => [
                [
                    '@type'    => 'ListItem',
                    'position' => 1,
                    'name'     => 'Home',
                    'item'     => site_url('/')
                ],
                [
                    '@type'    => 'ListItem',
                    'position' => 2,
                    'name'     => 'Why Choose GoldMatrix',
                    'item'     => site_url('why-us')
                ]
            ]
        ];

        $whyFaqs = [
            [
                'q' => 'Why should a jewellery business choose GoldMatrix over generic ERP software?',
                'a' => 'Generic ERPs lack native support for gross-vs-net weight, 4-decimal karat purity conversions, live gold and silver board rates, old-gold exchange deductions, karigar metal loss and RFID tray audits. GoldMatrix is engineered specifically around these jewellery workflows.',
            ],
            [
                'q' => 'Does GoldMatrix support retail, wholesale and manufacturing in one system?',
                'a' => 'Yes. GoldMatrix connects showroom POS billing, B2B wholesale and bullion trading, karigar manufacturing jobwork, RFID inventory audits and dual metal-and-currency accounting in a single ERP.',
            ],
            [
                'q' => 'Can GoldMatrix handle multi-branch and multi-currency operations?',
                'a' => 'Yes. Multi-branch jewellery groups can manage centralized gold rates with branch-level markups, inter-branch stock transfers, role-based permissions and billing in AED, USD, SAR, INR and other currencies.',
            ],
            [
                'q' => 'Where is GoldMatrix based and which markets does it serve?',
                'a' => 'GoldMatrix Software FZE LLC is based in Ajman, UAE, and supports jewellery retailers, wholesalers and manufacturers across the UAE, GCC, India and international markets.',
            ],
        ];
        $softwareSchema = [
            '@context'            => 'https://schema.org',
            '@type'               => 'SoftwareApplication',
            'name'                => 'GoldMatrix Jewellery ERP',
            'applicationCategory' => 'BusinessApplication',
            'operatingSystem'     => 'Web, Windows, Android, iOS',
            'description'         => 'Purpose-built jewellery ERP software for retail POS, wholesale, bullion, manufacturing, RFID inventory and dual metal-currency accounting.',
            'url'                 => site_url('why-us'),
            'provider'            => [
                '@type'   => 'Organization',
                'name'    => 'GoldMatrix Software FZE LLC',
                'url'     => site_url('/'),
                'address' => ['@type' => 'PostalAddress', 'addressLocality' => 'Ajman', 'addressCountry' => 'AE'],
            ],
        ];
        $faqSchema = [
            '@context'   => 'https://schema.org',
            '@type'      => 'FAQPage',
            'mainEntity' => array_map(fn($f) => [
                '@type'          => 'Question',
                'name'           => $f['q'],
                'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f['a']],
            ], $whyFaqs),
        ];

        $data = [
            'meta_title'         => 'Why Choose GoldMatrix ERP | Jewellery Software vs Generic ERP',
            'meta_desc'          => 'See why jewellery retailers, wholesalers and manufacturers choose GoldMatrix ERP over generic accounting software for gold rates, purity math, RFID and jobwork.',
            'meta_keywords'      => 'why choose goldmatrix, jewellery erp comparison, jewellery erp vs generic erp, jewellery management software, gold shop erp',
            'canonical_url'      => site_url('why-us'),
            'og_title'           => 'Why Choose GoldMatrix ERP | Jewellery Software vs Generic ERP',
            'og_desc'            => 'Purpose-built jewellery ERP for retail POS, wholesale, manufacturing, RFID inventory and dual metal-currency accounting.',
            'og_url'             => site_url('why-us'),
            'og_image'           => '/assets/images/why-goldmatrix-mockup.png',
            'schema_json'        => [$breadcrumbsSchema, $softwareSchema, $faqSchema],
            'why_faqs'           => $whyFaqs,

            'header_menu'        => $this->getMenu('header'),
            'footer_col1_menu'   => $this->getMenu('footer_col1'),
            'footer_col2_menu'   => $this->getMenu('footer_col2'),
            'footer_col3_menu'   => $this->getMenu('footer_col3'),
            'footer_bottom_menu' => $this->getMenu('footer_bottom'),
        ];

        view('frontend.why-us', $data);
    }

    /**
     * Customer Testimonials & Reviews Page
     */
    public function testimonials(): void {
        $testimonials = $this->hpItems('testimonials');

        $breadcrumbsSchema = [
            '@context'        => 'https://schema.org',
            '@type'           => 'BreadcrumbList',
            'itemListElement' => [
                [
                    '@type'    => 'ListItem',
                    'position' => 1,
                    'name'     => 'Home',
                    'item'     => site_url('/')
                ],
                [
                    '@type'    => 'ListItem',
                    'position' => 2,
                    'name'     => 'Customer Testimonials',
                    'item'     => site_url('testimonials')
                ]
            ]
        ];

        $data = [
            'meta_title'         => 'Customer Reviews & Case Studies | GoldMatrix Jewellery ERP',
            'meta_desc'          => 'Read reviews from 1,500+ jewellery retail stores, bullion wholesalers, and manufacturing workshops using GoldMatrix ERP across UAE, India, and worldwide.',
            'meta_keywords'      => 'goldmatrix reviews, jewellery software testimonials, gold shop erp ratings, customer case studies',
            'canonical_url'      => site_url('testimonials'),
            'og_title'           => 'Customer Reviews & Case Studies | GoldMatrix Jewellery ERP',
            'og_desc'            => 'Read reviews from 1,500+ jewellery businesses using GoldMatrix ERP.',
            'og_image'           => '',
            'schema_json'        => [$breadcrumbsSchema],

            'testimonials'       => $testimonials,
            'header_menu'        => $this->getMenu('header'),
            'footer_col1_menu'   => $this->getMenu('footer_col1'),
            'footer_col2_menu'   => $this->getMenu('footer_col2'),
            'footer_col3_menu'   => $this->getMenu('footer_col3'),
            'footer_bottom_menu' => $this->getMenu('footer_bottom'),
        ];

        view('frontend.testimonials', $data);
    }

    /**
     * About Us Page
     */
    public function about(): void {
        // Values array
        $rawValues = setting('about_values_items', setting('about_values_json', ''));
        $values = !empty($rawValues) ? json_decode($rawValues, true) : null;
        if (!is_array($values) || empty($values)) {
            $values = [
                ['icon' => 'bi-gem', 'title' => 'Domain Expertise', 'desc' => 'Engineered exclusively for jewellery retail, wholesale, manufacturing, and bullion workflows.'],
                ['icon' => 'bi-shield-check', 'title' => 'Data Integrity', 'desc' => 'Zero margin for calculation errors in gold karats, purity wastage, stones, and multi-currency billing.'],
                ['icon' => 'bi-lightning-charge', 'title' => 'Speed & Automation', 'desc' => 'Instant barcode generation, RFID tray audits in 3 seconds, and automated GST/VAT returns.'],
                ['icon' => 'bi-globe2', 'title' => 'Global Standards', 'desc' => 'Multi-branch cloud architecture compliant with UAE VAT, India Tax, and international jewellery laws.']
            ];
        }

        // Stats array
        $rawStats = setting('about_stats_items', setting('about_stats_json', ''));
        $stats = !empty($rawStats) ? json_decode($rawStats, true) : null;
        if (!is_array($stats) || empty($stats)) {
            $stats = [
                ['num' => '1,500+', 'label' => 'Jewellery Stores & Factories Powered'],
                ['num' => '15+',    'label' => 'Years of Jewellery Domain Innovation'],
                ['num' => '10+',    'label' => 'Countries with Active Deployments'],
                ['num' => '99.9%',  'label' => 'Customer Retention & Uptime Record']
            ];
        }

        // Timeline array
        $rawTimeline = setting('about_timeline_items', setting('about_timeline_json', ''));
        $timeline = !empty($rawTimeline) ? json_decode($rawTimeline, true) : null;
        if (!is_array($timeline) || empty($timeline)) {
            $timeline = [
                ['year' => '2010', 'title' => 'Company Founded', 'desc' => 'Started development of specialized desktop software for gold merchants in Sharjah Gold Souq.'],
                ['year' => '2016', 'title' => 'Cloud ERP Transition', 'desc' => 'Launched GoldMatrix Cloud, enabling real-time multi-branch inventory and remote live rates.'],
                ['year' => '2020', 'title' => 'RFID & IoT Hardware Suite', 'desc' => 'Integrated automated high-speed UHF RFID counter trays and direct digital weighing balances.'],
                ['year' => '2026', 'title' => 'Next-Gen Global Platform', 'desc' => 'Powering 1500+ enterprises across UAE, India, Hong Kong, Singapore, and the UK.']
            ];
        }

        $breadcrumbsSchema = [
            '@context'        => 'https://schema.org',
            '@type'           => 'BreadcrumbList',
            'itemListElement' => [
                [
                    '@type'    => 'ListItem',
                    'position' => 1,
                    'name'     => 'Home',
                    'item'     => site_url('/')
                ],
                [
                    '@type'    => 'ListItem',
                    'position' => 2,
                    'name'     => 'About Us',
                    'item'     => site_url('about')
                ]
            ]
        ];

        $aboutSeoDesc = setting('about_seo_meta_desc', 'GoldMatrix delivers specialized jewellery ERP, POS, inventory, and manufacturing software trusted by jewellery businesses worldwide.');
        if (strlen($aboutSeoDesc) > 160) {
            $aboutSeoDesc = 'GoldMatrix delivers specialized jewellery ERP, POS, inventory, and manufacturing software trusted by jewellery businesses worldwide.';
        }

        $orgSchema = [
            '@context'    => 'https://schema.org',
            '@type'       => 'Organization',
            'name'        => 'GoldMatrix Software Technologies',
            'url'         => site_url('/'),
            'description' => $aboutSeoDesc,
            'contactPoint' => [
                '@type'       => 'ContactPoint',
                'telephone'   => setting('contact_uae_phone', '+971 502743168'),
                'contactType' => 'customer service'
            ]
        ];

        $data = [
            // SEO Meta (Aligned with Recommended SEO & E-E-A-T Standards)
            'meta_title'             => setting('about_seo_meta_title', 'About GoldMatrix | Jewellery ERP & Business Software'),
            'meta_desc'              => $aboutSeoDesc,
            'canonical_url'          => site_url('about'),
            'og_title'               => setting('about_seo_meta_title', 'About GoldMatrix | Jewellery ERP & Business Software'),
            'og_desc'                => $aboutSeoDesc,
            'og_image'               => setting('about_seo_og_image', ''),
            'schema_json'            => [$breadcrumbsSchema, $orgSchema],

            // Section 1: Hero
            'about_hero_enabled'     => setting('about_hero_enabled', '1'),
            'about_hero_eyebrow'     => setting('about_hero_eyebrow', 'ABOUT GOLDMATRIX'),
            'about_hero_title'       => setting('about_hero_title', 'Technology Built Around the Jewellery Business'),
            'about_hero_sub'         => setting('about_hero_sub', 'GoldMatrix is a jewellery-focused software technology provider helping businesses manage the complexity of modern jewellery operations through connected, purpose-built business software.'),
            'about_hero_bg_style'    => setting('about_hero_bg_style', 'dark'),

            // Section 2: Story
            'about_story_enabled'    => setting('about_story_enabled', '1'),
            'about_story_badge'      => setting('about_story_badge', 'PURPOSE-BUILT ARCHITECTURE'),
            'about_story_title'      => setting('about_story_title', 'Built for the Realities of Jewellery Businesses'),
            'about_story_p1'         => setting('about_story_p1', 'Jewellery businesses operate differently from conventional retail and trading businesses. Products can involve precious metals, diamonds and stones, varying purity and carat values, weight-based transactions, changing rates, manufacturing processes, jobwork, repairs, stock transfers and high-value inventory.'),
            'about_story_p2'         => setting('about_story_p2', 'GoldMatrix brings these requirements together in a single business-management environment.'),
            'about_story_image'      => setting('about_story_image', 'https://images.unsplash.com/photo-1554224155-8d04cb21cd6c?w=1000&auto=format&fit=crop&q=80'),

            // Section 3: Stats
            'about_stats_enabled'    => setting('about_stats_enabled', '1'),
            'stats'                  => $stats,

            // Section 4: Values
            'about_values_enabled'   => setting('about_values_enabled', '1'),
            'about_values_badge'     => setting('about_values_badge', 'OUR APPROACH'),
            'about_values_title'     => setting('about_values_title', 'Technology With a Customer-First Approach'),
            'values'                 => $values,

            // Section 5: Timeline
            'about_timeline_enabled' => setting('about_timeline_enabled', '1'),
            'about_timeline_badge'   => setting('about_timeline_badge', 'DOMAIN MASTERY'),
            'about_timeline_title'   => setting('about_timeline_title', 'Jewellery Industry Expertise at the Core'),
            'timeline'               => $timeline,

            // Section 6: Global Hubs
            'about_hubs_enabled'     => setting('about_hubs_enabled', '1'),
            'about_hubs_badge'       => setting('about_hubs_badge', 'GLOBAL PRESENCE'),
            'about_hubs_title'       => setting('about_hubs_title', 'Built for Jewellery Businesses Worldwide'),

            // Section 7: CTA
            'about_cta_enabled'      => setting('about_cta_enabled', '1'),
            'about_cta_title'        => setting('about_cta_title', 'Ready to Modernize Your Jewellery Business?'),
            'about_cta_desc'         => setting('about_cta_desc', 'Discover how GoldMatrix can bring your sales, inventory, manufacturing, accounting, customer management and reporting into one connected software platform.'),
            'about_cta_btn1_text'    => setting('about_cta_btn1_text', 'Book a Personal Demo'),
            'about_cta_btn1_link'    => setting('about_cta_btn1_link', '/contact'),
            'about_cta_btn2_text'    => setting('about_cta_btn2_text', 'Talk to Our Team'),
            'about_cta_whatsapp'     => setting('about_cta_whatsapp', '+971 502743168'),

            // Menus
            'header_menu'            => $this->getMenu('header'),
            'footer_col1_menu'       => $this->getMenu('footer_col1'),
            'footer_col2_menu'       => $this->getMenu('footer_col2'),
            'footer_col3_menu'       => $this->getMenu('footer_col3'),
            'footer_bottom_menu'     => $this->getMenu('footer_bottom'),
        ];
        view('frontend.about', $data);
    }

    /**
     * Terms & Conditions Page
     */
    public function terms(): void {
        $breadcrumbsSchema = [
            '@context'        => 'https://schema.org',
            '@type'           => 'BreadcrumbList',
            'itemListElement' => [
                [
                    '@type'    => 'ListItem',
                    'position' => 1,
                    'name'     => 'Home',
                    'item'     => site_url('/')
                ],
                [
                    '@type'    => 'ListItem',
                    'position' => 2,
                    'name'     => 'Terms & Conditions',
                    'item'     => site_url('terms')
                ]
            ]
        ];

        $data = [
            'meta_title'            => setting('terms_seo_meta_title', 'GoldMatrix Terms & Conditions'),
            'meta_desc'             => setting('terms_seo_meta_desc', 'These Terms & Conditions explain the basic rules for using the GoldMatrix website and contacting our team.'),
            'meta_keywords'         => setting('terms_seo_keywords', 'goldmatrix terms, terms and conditions, jewellery erp terms'),
            'canonical_url'         => site_url('terms'),
            'og_title'              => setting('terms_seo_meta_title', 'GoldMatrix Terms & Conditions'),
            'og_desc'               => setting('terms_seo_meta_desc', 'These Terms & Conditions explain the basic rules for using the GoldMatrix website.'),
            'og_image'              => setting('terms_seo_og_image', ''),
            'schema_json'           => [$breadcrumbsSchema],

            'terms_hero_enabled'    => setting('terms_hero_enabled', '1'),
            'terms_hero_eyebrow'    => setting('terms_hero_eyebrow', 'LEGAL COMPLIANCE & GOVERNANCE'),
            'terms_hero_title'      => setting('terms_hero_title', 'Terms & Conditions'),
            'terms_hero_subtitle'   => setting('terms_hero_subtitle', 'These Terms & Conditions explain the basic rules for using the GoldMatrix website. By visiting or using this website, you agree to follow these terms.'),
            'terms_last_updated'    => setting('terms_last_updated', 'November 2026'),

            'header_menu'           => $this->getMenu('header'),
            'footer_col1_menu'      => $this->getMenu('footer_col1'),
            'footer_col2_menu'      => $this->getMenu('footer_col2'),
            'footer_col3_menu'      => $this->getMenu('footer_col3'),
            'footer_bottom_menu'    => $this->getMenu('footer_bottom'),
        ];
        view('frontend.terms', $data);
    }

    /**
     * Privacy Policy Page
     */
    public function privacy(): void {
        $breadcrumbsSchema = [
            '@context'        => 'https://schema.org',
            '@type'           => 'BreadcrumbList',
            'itemListElement' => [
                [
                    '@type'    => 'ListItem',
                    'position' => 1,
                    'name'     => 'Home',
                    'item'     => site_url('/')
                ],
                [
                    '@type'    => 'ListItem',
                    'position' => 2,
                    'name'     => 'Privacy Policy',
                    'item'     => site_url('privacy')
                ]
            ]
        ];

        $data = [
            'meta_title'            => setting('privacy_seo_meta_title', 'GoldMatrix Privacy Policy'),
            'meta_desc'             => setting('privacy_seo_meta_desc', 'Learn how GoldMatrix collects, uses and protects information when you visit our website or contact us about jewellery business software.'),
            'meta_keywords'         => setting('privacy_seo_keywords', 'goldmatrix privacy policy, jewellery software privacy, data protection'),
            'canonical_url'         => site_url('privacy'),
            'og_title'              => setting('privacy_seo_meta_title', 'GoldMatrix Privacy Policy'),
            'og_desc'               => setting('privacy_seo_meta_desc', 'Learn how GoldMatrix collects, uses and protects information when you visit our website or contact us about jewellery business software.'),
            'og_image'              => setting('privacy_seo_og_image', ''),
            'schema_json'           => [$breadcrumbsSchema],

            'privacy_hero_enabled'  => setting('privacy_hero_enabled', '1'),
            'privacy_hero_eyebrow'  => setting('privacy_hero_eyebrow', 'DATA PROTECTION & PRIVACY'),
            'privacy_hero_title'    => setting('privacy_hero_title', 'Privacy Policy'),
            'privacy_hero_subtitle' => setting('privacy_hero_subtitle', 'GoldMatrix Software (“GoldMatrix,” “we,” “our,” or “us”) respects your privacy. This policy explains what information we may collect when you visit our website, request a demo, contact our team, or use our services—and how we use that information.'),
            'privacy_last_updated'  => setting('privacy_last_updated', 'November 2026'),

            'header_menu'           => $this->getMenu('header'),
            'footer_col1_menu'      => $this->getMenu('footer_col1'),
            'footer_col2_menu'      => $this->getMenu('footer_col2'),
            'footer_col3_menu'      => $this->getMenu('footer_col3'),
            'footer_bottom_menu'    => $this->getMenu('footer_bottom'),
        ];
        view('frontend.privacy', $data);
    }

    /**
     * Features Overview Page (Dynamic Section-by-Section CMS Powered)
     */
    public function features(): void {
        $modules = $this->getModulesData();

        // Parse category filter categories
        $rawFilters = setting('features_filter_categories', "All 10 Modules|all\nRetail & Billing|Retail & Operations\nManufacturing & Jobwork|Manufacturing\nAccounting & Tax|Finance\nStock & RFID|Inventory\nStaff & Admin|Admin");
        $filterLines = array_values(array_filter(array_map('trim', explode("\n", str_replace("\r", "", $rawFilters)))));
        $categoryFilters = [];
        foreach ($filterLines as $fLine) {
            $parts = explode('|', $fLine, 2);
            $categoryFilters[] = [
                'label' => trim($parts[0]),
                'tag'   => trim($parts[1] ?? $parts[0])
            ];
        }

        // Parse Hardware Items
        $rawHw = setting('features_hardware_items', '');
        $hwList = [];
        if (!empty($rawHw)) {
            $hwList = json_decode($rawHw, true);
        }
        if (!is_array($hwList) || empty($hwList)) {
            $hwList = [
                [
                    'icon'  => 'bi-printer',
                    'title' => 'Barcode & RFID Printers',
                    'desc'  => 'Direct drivers for Zebra, TSC, Citizen, and Honeywell dumbbell and rat-tail jewellery tags.'
                ],
                [
                    'icon'  => 'bi-speedometer2',
                    'title' => 'Certified Weighing Scales',
                    'desc'  => 'Serial RS-232 & USB connectivity for Essae, Mettler Toledo, and Contech precision balances.'
                ],
                [
                    'icon'  => 'bi-broadcast-pin',
                    'title' => 'High-Speed UHF RFID Trays',
                    'desc'  => 'High-speed tray readers from Chainway, CSL, and smart counter pads for 3-second audits.'
                ],
                [
                    'icon'  => 'bi-tv',
                    'title' => 'Digital TV Rate Boards',
                    'desc'  => 'Dedicated HDMI URL stream showing live 24K, 22K, 18K and Silver market rates with custom branding.'
                ]
            ];
        }

        $breadcrumbsSchema = [
            '@context'        => 'https://schema.org',
            '@type'           => 'BreadcrumbList',
            'itemListElement' => [
                [
                    '@type'    => 'ListItem',
                    'position' => 1,
                    'name'     => 'Home',
                    'item'     => site_url('/')
                ],
                [
                    '@type'    => 'ListItem',
                    'position' => 2,
                    'name'     => 'Features & Capabilities',
                    'item'     => site_url('features')
                ]
            ]
        ];

        $softwareSchema = [
            '@context'            => 'https://schema.org',
            '@type'               => 'SoftwareApplication',
            'name'                => 'GoldMatrix Jewellery ERP — 10 Core Enterprise Modules',
            'operatingSystem'     => 'Web Browser, Windows, Android, iOS',
            'applicationCategory' => 'BusinessApplication',
            'description'         => 'Complete Jewellery ERP Software with Inventory, POS, Tax, Manufacturing, and Multi-Branch Management.',
            'offers'              => [
                '@type'         => 'Offer',
                'price'         => '0',
                'priceCurrency' => 'INR',
                'description'   => 'Free 1-on-1 Interactive Demo & Trial'
            ],
            'publisher'           => [
                '@type' => 'Organization',
                'name'  => 'GoldMatrix Software Technologies',
                'url'   => site_url('/')
            ]
        ];

        $data = [
            // ── SEO & Meta ──
            'meta_title'         => setting('features_seo_meta_title', 'Complete Jewellery ERP Features & 10 Core Modules | GoldMatrix'),
            'meta_desc'          => setting('features_seo_meta_desc', 'Explore all 10 core modules of GoldMatrix Jewellery ERP: Dashboard & Live Rates, Opening Setup, Operations, Order Management, Production, Financial Statements, Report Analysis, Employee Management, Stock Management, and Settings.'),
            'meta_keywords'      => setting('features_seo_keywords', 'jewellery erp modules, jewellery features, gold erp features, jewellery production software, jewellery stock management, jewellery accounting'),
            'canonical_url'      => site_url('features'),
            'og_title'           => setting('features_seo_meta_title', 'Complete Jewellery ERP Features & 10 Core Modules | GoldMatrix'),
            'og_desc'            => setting('features_seo_meta_desc', 'Explore all 10 core modules of GoldMatrix Jewellery ERP.'),
            'og_image'           => setting('features_seo_og_image', ''),
            'schema_json'        => [$breadcrumbsSchema, $softwareSchema],

            // ── 1. Hero Section ──
            'hero_enabled'       => setting('features_hero_enabled', '1'),
            'hero_badge'         => setting('features_hero_badge', '10 Integrated Modules'),
            'hero_title'         => setting('features_hero_title', 'Every Capability Engineered for'),
            'hero_highlight'     => setting('features_hero_highlight', 'Jewellery Business ERP'),
            'hero_desc'          => setting('features_hero_desc', 'Explore all 10 core modules powering jewellery retail showrooms, wholesale bullion traders, and manufacturing workshop units worldwide.'),
            'hero_bg_style'      => setting('features_hero_bg_style', 'navy'),

            // ── 2. Category Filter ──
            'filter_enabled'     => setting('features_filter_enabled', '1'),
            'category_filters'   => $categoryFilters,

            // ── 3. Modules Grid ──
            'grid_enabled'       => setting('features_grid_enabled', '1'),
            'grid_title'         => setting('features_grid_title', '10 Enterprise Jewellery Modules'),
            'grid_subtitle'      => setting('features_grid_subtitle', 'Complete end-to-end integration across all operational departments.'),
            'modules'            => $modules,

            // ── 4. Hardware Ecosystem ──
            'hardware_enabled'   => setting('features_hardware_enabled', '1'),
            'hardware_badge'     => setting('features_hardware_badge', 'PLUG & PLAY ECOSYSTEM'),
            'hardware_title'     => setting('features_hardware_title', 'Certified Compatibility with Showroom & Factory Hardware'),
            'hardware_items'     => $hwList,

            // ── 5. Bottom Conversion CTA ──
            'cta_enabled'        => setting('features_cta_enabled', '1'),
            'cta_title'          => setting('features_cta_title', 'See All 10 Modules in a Live Personalized Demo'),
            'cta_desc'           => setting('features_cta_desc', 'Schedule a private 30-minute walkthrough with a jewellery ERP specialist to see how GoldMatrix automates your showroom, factory, and multi-branch operations.'),
            'cta_btn1_text'      => setting('features_cta_btn1_text', 'Book Free Live Demo'),
            'cta_btn1_link'      => setting('features_cta_btn1_link', '#bookDemoModal'),
            'cta_btn2_text'      => setting('features_cta_btn2_text', 'Chat on WhatsApp'),
            'cta_whatsapp'       => setting('features_cta_whatsapp', '+971 502743168'),

            // ── Menus ──
            'header_menu'        => $this->getMenu('header'),
            'footer_col1_menu'   => $this->getMenu('footer_col1'),
            'footer_col2_menu'   => $this->getMenu('footer_col2'),
            'footer_col3_menu'   => $this->getMenu('footer_col3'),
            'footer_bottom_menu' => $this->getMenu('footer_bottom'),
        ];

        view('frontend.features', $data);
    }

    /**
     * Contact Us Page - Dynamic Section-by-Section CMS Powered
     */
    public function contact(): void {
        // Parse services list
        $rawServices = setting('contact_form_services', "Retail POS & Billing Software\nJewellery Manufacturing & Jobwork Software\nWholesale & Bullion Management\nRFID Inventory Automation\nGirvi (Money Lending) & Kitty Schemes\nJewellery Tax Invoicing & Accounting\nGeneral Enterprise Consultation");
        $servicesList = array_values(array_filter(array_map('trim', explode("\n", str_replace("\r", "", $rawServices)))));

        // Parse FAQs
        $rawFaqs = setting('contact_faq_items', '');
        $faqsList = [];
        if (!empty($rawFaqs)) {
            $faqsList = json_decode($rawFaqs, true);
        }
        if (!is_array($faqsList) || empty($faqsList)) {
            $faqsList = [
                [
                    'question' => 'How quickly can we schedule a live software demonstration?',
                    'answer'   => 'Our ERP architects can schedule a live personalized simulation within 2 to 4 business hours of your request, or at a specific time convenient for your management team.'
                ],
                [
                    'question' => 'Do you provide on-site implementation in UAE and India?',
                    'answer'   => 'Yes. We have dedicated field engineers and technical consultants based in both the UAE (Sharjah / Dubai) and India (Maharashtra / Pan-India) for on-premise hardware setup, barcode printer integration, and staff training.'
                ],
                [
                    'question' => 'Can we migrate data from our existing jewellery accounting software?',
                    'answer'   => 'Absolutely. Our migration specialists seamlessly transfer your historical customer data, stock inventory, barcode catalog, vendor ledgers, and Girvi records with 100% data integrity.'
                ],
                [
                    'question' => 'What support channels are available after deployment?',
                    'answer'   => 'We provide 24/7 technical assistance via dedicated WhatsApp support groups, live telephone hotline, remote screen sharing, and priority on-site support.'
                ]
            ];
        }

        $breadcrumbsSchema = [
            '@context' => 'https://schema.org',
            '@type'    => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => site_url('/')],
                ['@type' => 'ListItem', 'position' => 2, 'name' => 'Contact Us', 'item' => site_url('contact')]
            ]
        ];

        $data = [
            // ── SEO & Meta ──
            'meta_title'         => setting('contact_seo_meta_title', 'Contact Us | GoldMatrix Software Technologies (UAE & India)'),
            'meta_desc'          => setting('contact_seo_meta_desc', 'Contact GoldMatrix Jewellery ERP specialists. UAE Headquarters in Sharjah Gold Souq and India Tech Hub in Maharashtra. Call +971 502743168.'),
            'meta_keywords'      => setting('contact_seo_keywords', 'contact goldmatrix, jewellery software support, goldmatrix sharjah uae, goldmatrix india office, jewellery pos demo'),
            'canonical_url'      => site_url('contact'),
            'og_title'           => setting('contact_seo_meta_title', 'Contact Us | GoldMatrix Software Technologies (UAE & India)'),
            'og_desc'            => setting('contact_seo_meta_desc', 'Contact GoldMatrix Jewellery ERP specialists.'),
            'og_image'           => setting('contact_seo_og_image', ''),
            'schema_json'        => [$breadcrumbsSchema],

            // ── 1. HERO SECTION ──
            'hero_enabled'       => setting('contact_hero_enabled', '1'),
            'hero_eyebrow'       => setting('contact_hero_eyebrow', 'GLOBAL SPECIALIST NETWORK'),
            'hero_title'         => setting('contact_hero_title', 'Connect with Our ERP Architects'),
            'hero_subtitle'      => setting('contact_hero_subtitle', 'Have a question about our enterprise architecture, hardware compatibility, or ready to schedule a product simulation? Our offices in the UAE and India are at your service.'),
            'hero_bg_style'      => setting('contact_hero_bg_style', 'dark'),

            // ── 2. UAE OFFICE ──
            'uae_enabled'        => setting('contact_uae_enabled', '1'),
            'uae_office'         => [
                'tag'      => setting('contact_uae_tag', 'INTERNATIONAL HEADQUARTERS'),
                'country'  => setting('contact_uae_country', 'United Arab Emirates (Headquarters)'),
                'address'  => setting('contact_uae_address', 'Conqueror Tower - Al Ittihad St - near Galleria Mall - Ajman Industrial 1 - Ajman - United Arab Emirates'),
                'phone'    => setting('contact_uae_phone', '+971 502743168'),
                'whatsapp' => setting('contact_uae_whatsapp', '+971 502743168'),
                'email'    => setting('contact_uae_email', 'info@goldmatrixsoftware.com'),
                'hours'    => setting('contact_uae_hours', 'Mon - Sat: 9:00 AM - 8:00 PM GST'),
                'icon'     => 'bi-geo-alt-fill'
            ],

            // ── 3. INDIA OFFICE ──
            'india_enabled'      => setting('contact_india_enabled', '0'),
            'india_office'       => [
                'tag'      => setting('contact_india_tag', 'DEVELOPMENT & TECH HUB'),
                'country'  => setting('contact_india_country', 'India (Development & Operations Hub)'),
                'address'  => setting('contact_india_address', 'India, 01/A, Hingna Rd, M.I.D.C, Maharashtra - 440022'),
                'phone'    => setting('contact_india_phone', '+971 502743168'),
                'whatsapp' => setting('contact_india_whatsapp', '+971 502743168'),
                'email'    => setting('contact_india_email', 'goldmatrixsoftware@gmail.com'),
                'hours'    => setting('contact_india_hours', 'Mon - Sat: 9:30 AM - 7:00 PM IST'),
                'icon'     => 'bi-building'
            ],

            // ── 4. CONSULTATION FORM ──
            'form_enabled'       => setting('contact_form_enabled', '1'),
            'form_tag'           => setting('contact_form_tag', 'DIRECT CONSULTATION'),
            'form_title'         => setting('contact_form_title', 'Schedule a Private Demo'),
            'form_subtitle'      => setting('contact_form_subtitle', 'Fill out the form below and an ERP consultant will reach out within 2 business hours.'),
            'form_services'      => $servicesList,
            'form_btn_text'      => setting('contact_form_btn_text', 'Submit Enquiry & Schedule Demo'),
            'form_success_msg'   => setting('contact_form_success_msg', 'Thank you! Our jewelry ERP specialist will contact you shortly for a personalized demo.'),

            // ── 5. DIRECT HOTLINE & CHANNELS ──
            'hotline_enabled'    => setting('contact_hotline_enabled', '1'),
            'hotline_title'      => setting('contact_hotline_title', 'Need Instant ERP Assistance or Customized Quotation?'),
            'hotline_subtitle'   => setting('contact_hotline_subtitle', 'Connect directly with our senior jewellery ERP implementation team for express query resolution.'),
            'hotline_whatsapp'   => setting('contact_hotline_whatsapp', '+971 502743168'),
            'hotline_call'       => setting('contact_hotline_call', '+971 502743168'),
            'hotline_sales_email'=> setting('contact_hotline_sales_email', 'sales@goldmatrixsoftware.com'),
            'hotline_support_email'=> setting('contact_hotline_support_email', 'support@goldmatrixsoftware.com'),

            // ── 6. GOOGLE MAPS ──
            'maps_enabled'       => setting('contact_maps_enabled', '1'),
            'maps_title'         => setting('contact_maps_title', 'Visit Our Global Offices'),
            'maps_subtitle'      => setting('contact_maps_subtitle', 'Visit our international technology centers or schedule an in-person boardroom demonstration.'),
            'map_uae_title'      => setting('contact_map_uae_title', 'Conqueror Tower, Ajman UAE'),
            'map_uae_link'       => setting('contact_map_uae_link', 'https://maps.google.com/?q=Conqueror+Tower+-+Al+Ittihad+St+-+near+Galleria+Mall+-+Ajman+Industrial+1+-+Ajman+-+United+Arab+Emirates'),
            'map_uae_embed'      => setting('contact_map_uae_embed', 'https://maps.google.com/maps?q=Conqueror+Tower+-+Al+Ittihad+St+-+near+Galleria+Mall+-+Ajman+Industrial+1+-+Ajman+-+United+Arab+Emirates&output=embed'),
            'map_india_embed'    => setting('contact_map_india_embed', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d119066.42985160846!2d78.990108!3d21.161028!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3bd4c0a5a31faf13%3A0x19b37d30d1785929!2sMIDC%20Industrial%20Area%2C%20Nagpur!5e0!3m2!1sen!2sin!4v1700000000000'),

            // ── 7. FAQS ──
            'faq_enabled'        => setting('contact_faq_enabled', '1'),
            'faq_title'          => setting('contact_faq_title', 'Frequently Asked Questions'),
            'faq_subtitle'       => setting('contact_faq_subtitle', 'Quick answers to commonly asked questions about our jewelry ERP demonstrations and onboarding.'),
            'faq_items'          => $faqsList,

            // ── Menus ──
            'header_menu'        => $this->getMenu('header'),
            'footer_col1_menu'   => $this->getMenu('footer_col1'),
            'footer_col2_menu'   => $this->getMenu('footer_col2'),
            'footer_col3_menu'   => $this->getMenu('footer_col3'),
            'footer_bottom_menu' => $this->getMenu('footer_bottom'),
        ];

        view('frontend.contact', $data);
    }

    /**
     * Handle lead / demo submission
     */
    /**
     * Handle lead / demo submission
     */
    public function submitLead(): void {
        header('Content-Type: application/json');
        try {
            // Anti-Bot Honeypot trap
            if (!empty($_POST['website_hp']) || !empty($_POST['hp_field'])) {
                echo json_encode(['success' => true, 'message' => 'Thank you! Our jewelry ERP specialist will contact you shortly for a personalized demo.']);
                return;
            }

            // IP Rate Limiting (Max 10 submissions / hour)
            $ip = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
            $throttleKey = 'lead_api_' . $ip;
            if (\App\Services\AuthService::isThrottled($throttleKey, 10, 3600) > 0) {
                http_response_code(429);
                echo json_encode(['success' => false, 'message' => 'Too many requests from this IP. Please wait a while or contact us directly on WhatsApp.']);
                return;
            }

            $name    = substr(trim($_POST['name'] ?? ''), 0, 150);
            $email   = substr(trim($_POST['email'] ?? ''), 0, 150);
            $phone   = substr(trim($_POST['phone'] ?? ''), 0, 50);
            $company = substr(trim($_POST['company'] ?? ''), 0, 150);
            $service = substr(trim($_POST['service'] ?? 'General Enquiry'), 0, 150);
            $message = substr(trim($_POST['message'] ?? ''), 0, 3000);

            if (empty($name) || empty($phone)) {
                echo json_encode(['success' => false, 'message' => 'Please provide your name and phone number.']);
                return;
            }

            if (empty($email)) {
                $email = 'not-provided@' . preg_replace('/[^0-9]/', '', $phone) . '.com';
            }

            $fullMessage = "Service Interested: " . $service . "\n" . $message;

            $this->db->query(
                "INSERT INTO leads (name, company, email, phone, message, source, status) VALUES (?, ?, ?, ?, ?, ?, 'new')",
                [$name, $company, $email, $phone, $fullMessage, 'Service Sub-Page Demo Form']
            );

            \App\Services\AuthService::recordAttempt($throttleKey, 3600);

            echo json_encode(['success' => true, 'message' => 'Thank you! Our jewelry ERP specialist will contact you shortly for a personalized demo.']);
        } catch (\Throwable $e) {
            echo json_encode(['success' => false, 'message' => 'An error occurred while submitting your request. Please try again.']);
        }
    }

    /**
     * Services Knowledge Repository
     */
    public function getServicesData(): array {
        return require dirname(__DIR__) . '/Data/services_data.php';
    }


    public function getMenu(string $location): array {
        try {
            $items = $this->db->fetchAll(
                "SELECT * FROM navigation_menus WHERE location = ? AND is_active = 1 ORDER BY sort_order ASC, id ASC",
                [$location]
            ) ?? [];

            $tree = [];
            $childrenMap = [];
            foreach ($items as $item) {
                if ((int)$item['parent_id'] === 0) {
                    $tree[$item['id']] = $item;
                    $tree[$item['id']]['children'] = [];
                } else {
                    $childrenMap[$item['parent_id']][] = $item;
                }
            }
            foreach ($childrenMap as $parentId => $children) {
                if (isset($tree[$parentId])) {
                    $tree[$parentId]['children'] = $children;
                } else {
                    foreach ($children as $c) {
                        $tree[$c['id']] = $c;
                        $tree[$c['id']]['children'] = [];
                    }
                }
            }
            return array_values($tree);
        } catch (\Throwable $e) {
            return [];
        }
    }

    /* ─────────────────────────────────────────────────────────────
                "SELECT bp.*, bc.name AS category_name, bc.color AS category_color FROM blog_posts bp LEFT JOIN blog_categories bc ON bc.id = bp.category_id WHERE bp.category_id = ? AND bp.status = 'published' ORDER BY bp.published_at DESC",
                [$category['id']]
            ) ?? [];
        } catch (\Throwable $e) { $posts = []; }

        $footerData = $this->footerData();

        view('frontend.blog-category', array_merge($footerData, [
            'category'      => $category,
            'allCategories' => $this->blogCategories(),
            'posts'         => $posts,
            'meta_title'    => $category['name'] . ' Articles | GoldMatrix Blog',
            'meta_desc'     => $category['description'] ?? 'Browse articles in ' . $category['name'] . ' on the GoldMatrix blog.',
        ]));
    }

    /* ─────────────────────────────────────────────────────────────
     *  FOOTER DATA helper (shared across all pages)
     * ───────────────────────────────────────────────────────────── */
    private function footerData(): array {
        return [
            'header_menu'          => $this->getMenu('header'),
            'footer_col1_menu'     => $this->getMenu('footer_col1'),
            'footer_col2_menu'     => $this->getMenu('footer_col2'),
            'footer_col3_menu'     => $this->getMenu('footer_col3'),
            'footer_bottom_menu'   => $this->getMenu('footer_bottom'),
            'footer_tagline'       => $this->hp('footer_tagline',       'We build jewellery-specific software delivering accuracy, control, scalability, and business growth'),
            'footer_uae_title'     => $this->hp('footer_uae_title',     'Headquarters - UAE'),
            'footer_uae_address'   => $this->hp('footer_uae_address',   "Shop No. 25/A\nCentral Gold Souq Block No. 8,\nAl Majaz -1 King Faisal Road - Sharjah"),
            'footer_uae_phone'     => $this->hp('footer_uae_phone',     '+971 502743168'),
            'footer_india_title'   => $this->hp('footer_india_title',   'India'),
            'footer_india_address' => $this->hp('footer_india_address', "India, 01/A, Hingna Rd,\nM.I.D.C, Maharashtra - 440022"),
            'footer_india_phone'   => $this->hp('footer_india_phone',   '+971 502743168'),
            'footer_email'         => $this->hp('footer_email',         'info@goldmatrixsoftware.com'),
            'footer_email_2'       => $this->hp('footer_email_2',       'goldmatrixsoftware@gmail.com'),
            'social_facebook'      => $this->hp('social_facebook',      setting('social_facebook', 'https://www.facebook.com/goldmatrixsoftware')),
            'social_twitter'       => $this->hp('social_twitter',       setting('social_twitter', 'https://x.com/goldmatrixerp')),
            'social_instagram'     => $this->hp('social_instagram',     setting('social_instagram', 'https://www.instagram.com/goldmatrixsoftware')),
            'social_linkedin'      => $this->hp('social_linkedin',      setting('social_linkedin', 'https://www.linkedin.com/company/goldmatrix-software')),
            'social_youtube'       => $this->hp('social_youtube',       setting('social_youtube', 'https://www.youtube.com/@goldmatrixsoftware')),
            'social_whatsapp'      => $this->hp('social_whatsapp',      setting('social_whatsapp', 'https://wa.me/971502743168')),
            'social_pinterest'     => $this->hp('social_pinterest',     setting('social_pinterest', '')),
            'social_telegram'      => $this->hp('social_telegram',      setting('social_telegram', '')),
            'footer_copyright'     => $this->hp('footer_copyright',     '© ' . date('Y') . ' GoldMatrix Software. All Rights Reserved.'),
            'footer_offices'       => $this->getFooterOffices(),
        ];
    }

    /* ─────────────────────────────────────────────────────────────
     *  BLOG: Helpers
     * ───────────────────────────────────────────────────────────── */
    private function blogCategories(): array {
        try {
            return $this->db->fetchAll(
                "SELECT bc.*, (SELECT COUNT(*) FROM blog_posts WHERE category_id = bc.id AND status='published') AS post_count FROM blog_categories bc ORDER BY bc.name ASC"
            ) ?? [];
        } catch (\Throwable $e) { return []; }
    }

    private function recentBlogPosts(int $limit = 4, int $excludeId = 0): array {
        try {
            return $this->db->fetchAll(
                "SELECT id, title, slug, featured_image, published_at FROM blog_posts WHERE status='published' AND id != ? ORDER BY published_at DESC LIMIT ?",
                [$excludeId, $limit]
            ) ?? [];
        } catch (\Throwable $e) { return []; }
    }

    /* ─────────────────────────────────────────────────────────────
     *  BLOG: Listing page  /blog
     * ───────────────────────────────────────────────────────────── */
    public function blogIndex(): void {
        try {
            $posts = $this->db->fetchAll(
                "SELECT bp.*, bc.name AS category_name, bc.color AS category_color, bc.slug AS category_slug
                 FROM blog_posts bp
                 LEFT JOIN blog_categories bc ON bc.id = bp.category_id
                 WHERE bp.status = 'published'
                 ORDER BY bp.published_at DESC"
            ) ?? [];
        } catch (\Throwable $e) { $posts = []; }

        $categories = $this->blogCategories();

        view('frontend.blog-index', array_merge($this->footerData(), [
            'posts'      => $posts,
            'categories' => $categories,
            'meta_title' => 'Blog — Jewellery ERP Tips, Tax Guides & Business Insights | GoldMatrix',
            'meta_desc'  => 'Expert articles on jewellery ERP software, Tax compliance, inventory management, karigar tracking and business growth for jewellers.',
        ]));
    }

    /* ─────────────────────────────────────────────────────────────
     *  BLOG: Single post  /blog/{slug}
     * ───────────────────────────────────────────────────────────── */
    public function blogPost(string $slug): void {
        try {
            $post = $this->db->fetch(
                "SELECT bp.*, bc.name AS category_name, bc.color AS category_color, bc.slug AS category_slug
                 FROM blog_posts bp
                 LEFT JOIN blog_categories bc ON bc.id = bp.category_id
                 WHERE bp.slug = ? AND bp.status = 'published' LIMIT 1",
                [$slug]
            );
        } catch (\Throwable $e) { $post = null; }

        if (!$post) {
            http_response_code(404);
            echo '<h1>404 Post Not Found</h1><p><a href="' . site_url('blog') . '">Back to Blog</a></p>';
            return;
        }

        try {
            $this->db->query("UPDATE blog_posts SET views = views + 1 WHERE id = ?", [$post['id']]);
        } catch (\Throwable $e) {}

        try {
            $relatedPosts = $this->db->fetchAll(
                "SELECT bp.*, bc.name AS category_name, bc.color AS category_color FROM blog_posts bp LEFT JOIN blog_categories bc ON bc.id = bp.category_id WHERE bp.category_id = ? AND bp.id != ? AND bp.status = 'published' ORDER BY bp.published_at DESC LIMIT 4",
                [$post['category_id'], $post['id']]
            ) ?? [];
        } catch (\Throwable $e) { $relatedPosts = []; }

        // Build Automated JSON-LD Schema (BlogPosting / Article)
        $postUrl = site_url('blog/' . $post['slug']);
        $schemaType = !empty($post['schema_type']) ? $post['schema_type'] : 'BlogPosting';
        $schemaJson = [
            '@context' => 'https://schema.org',
            '@type' => $schemaType,
            'mainEntityOfPage' => [
                '@type' => 'WebPage',
                '@id' => $postUrl
            ],
            'headline' => $post['meta_title'] ?: $post['title'],
            'description' => $post['meta_description'] ?: $post['excerpt'],
            'image' => !empty($post['featured_image']) ? [site_url($post['featured_image'])] : [],
            'datePublished' => !empty($post['published_at']) ? date('c', strtotime($post['published_at'])) : date('c'),
            'dateModified' => !empty($post['updated_at']) ? date('c', strtotime($post['updated_at'])) : date('c'),
            'author' => [
                '@type' => 'Person',
                'name' => $post['author_name'] ?: 'GoldMatrix Team'
            ],
            'publisher' => [
                '@type' => 'Organization',
                'name' => setting('company_name', 'GoldMatrix Software'),
                'logo' => [
                    '@type' => 'ImageObject',
                    'url' => site_url('assets/images/logo.png')
                ]
            ]
        ];

        view('frontend.blog-post', array_merge($this->footerData(), [
            'post'          => $post,
            'relatedPosts'  => $relatedPosts,
            'recentPosts'   => $this->recentBlogPosts(5, (int)$post['id']),
            'categories'    => $this->blogCategories(),
            'meta_title'    => $post['meta_title'] ?: $post['title'] . ' | GoldMatrix Blog',
            'meta_desc'     => $post['meta_description'] ?: $post['excerpt'],
            'meta_robots'   => $post['robots'] ?: 'index,follow',
            'canonical_url' => $post['canonical_url'] ?: $postUrl,
            'og_type'       => 'article',
            'og_title'      => $post['og_title'] ?: ($post['meta_title'] ?: $post['title']),
            'og_desc'       => $post['og_description'] ?: ($post['meta_description'] ?: $post['excerpt']),
            'og_image'      => $post['og_image'] ?: $post['featured_image'],
            'og_url'        => $postUrl,
            'schema_json'   => $schemaJson,
        ]));
    }

        /**
     * BLOG: Category archive /blog/category/{slug}
     */
    public function blogCategory(string $slug): void {
        $db = Database::getInstance();
        $stmt = $db->prepare("SELECT * FROM blog_categories WHERE slug = ? LIMIT 1");
        $stmt->execute([$slug]);
        $category = $stmt->fetch();
        if (!$category) {
            header("HTTP/1.0 404 Not Found");
            view("errors.404");
            return;
        }

        $page = max(1, (int)($_GET["page"] ?? 1));
        $perPage = 9;
        $offset = ($page - 1) * $perPage;

        $countStmt = $db->prepare("SELECT COUNT(*) FROM blog_posts WHERE status = 'published' AND category_id = ?");
        $countStmt->execute([$category["id"]]);
        $totalPosts = (int)$countStmt->fetchColumn();
        $totalPages = max(1, (int)ceil($totalPosts / $perPage));

        $postsStmt = $db->prepare("SELECT p.*, c.name AS category_name, c.slug AS category_slug, c.color AS category_color FROM blog_posts p LEFT JOIN blog_categories c ON p.category_id = c.id WHERE p.status = 'published' AND p.category_id = ? ORDER BY p.published_at DESC LIMIT ? OFFSET ?");
        $postsStmt->execute([$category["id"], $perPage, $offset]);
        $posts = $postsStmt->fetchAll();

        $canonicalUrl = site_url("/blog/category/" . $category["slug"]);
        $categories = $this->blogCategories();
        $recentPosts = $this->recentBlogPosts(5);

        view("frontend.blog-category", array_merge($this->footerData(), [
            "category"      => $category,
            "posts"         => $posts,
            "categories"    => $categories,
            "recent_posts"  => $recentPosts,
            "current_page"  => $page,
            "total_pages"   => $totalPages,
            "total_posts"   => $totalPosts,
            "meta_title"    => ($category["name"] ?? "Category") . " Articles & Insights | GoldMatrix Blog",
            "meta_desc"     => $category["description"] ?? ("Read the latest articles on " . $category["name"]),
            "meta_robots"   => "index,follow",
            "canonical_url" => $canonicalUrl,
            "og_type"       => "website",
            "og_title"      => ($category["name"] ?? "Category") . " | GoldMatrix Blog",
            "og_desc"       => $category["description"] ?? "",
            "og_url"        => $canonicalUrl,
            "header_menu"   => $this->getMenu("header"),
        ]));
    }

    public function submitDemo(): void {
        header('Content-Type: application/json');

        // Anti-Bot Honeypot trap
        if (!empty($_POST['website_hp']) || !empty($_POST['hp_field'])) {
            echo json_encode(['success' => true, 'message' => 'Demo request confirmed! Our Senior ERP Specialist will call you to conduct a live 1-on-1 walkthrough.']);
            exit;
        }

        // IP Rate Limiting (Max 10 submissions / hour)
        $ip = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
        $throttleKey = 'demo_api_' . $ip;
        if (\App\Services\AuthService::isThrottled($throttleKey, 10, 3600) > 0) {
            http_response_code(429);
            echo json_encode(['success' => false, 'message' => 'Too many demo requests from this IP. Please wait a while or contact us directly on WhatsApp.']);
            exit;
        }
        
        $name             = substr(trim($_POST['name'] ?? ''), 0, 150);
        $company          = substr(trim($_POST['company'] ?? ($_POST['showroom_name'] ?? '')), 0, 150);
        $phone            = substr(trim($_POST['phone'] ?? ''), 0, 50);
        $email            = substr(trim($_POST['email'] ?? ''), 0, 150);
        $country          = substr(trim($_POST['country'] ?? 'India'), 0, 100);
        $businessType     = substr(trim($_POST['business_type'] ?? 'Retail Jewellery Showroom'), 0, 150);
        $branches         = substr(trim($_POST['number_of_branches'] ?? '1'), 0, 50);
        $currentSoftware  = substr(trim($_POST['current_software'] ?? ''), 0, 150);
        $requirements     = substr(trim($_POST['requirements'] ?? ($_POST['notes'] ?? '')), 0, 3000);
        $preferredDate    = substr(trim($_POST['preferred_date'] ?? date('Y-m-d')), 0, 20);
        $preferredTime    = substr(trim($_POST['preferred_time'] ?? 'Morning (11:00 AM - 02:00 PM)'), 0, 100);
        $source           = substr(trim($_POST['source'] ?? 'Book a Free Demo Modal'), 0, 150);

        if (empty($name) || empty($phone)) {
            http_response_code(422);
            echo json_encode([
                'success' => false,
                'message' => 'Please enter your name and phone number so we can coordinate your demo.'
            ]);
            exit;
        }

        try {
            $pdo = $this->db->getPdo();
            $now = date('Y-m-d H:i:s');
            
            // 1. Insert into demo_requests
            $stmt = $pdo->prepare("INSERT INTO demo_requests (name, company, email, phone, country, business_type, number_of_branches, current_software, requirements, preferred_date, preferred_time, source, status, created_at, updated_at) 
                                   VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'new', ?, ?)");
            $stmt->execute([
                $name, $company, $email, $phone, $country, $businessType, $branches, $currentSoftware, $requirements, $preferredDate, $preferredTime, $source, $now, $now
            ]);

            // 2. Also log as a high-priority lead in leads table
            $leadMsg = "Requested Free Live Demo for {$company} ({$businessType}, {$branches} branch). Requirements: {$requirements}";
            $leadStmt = $pdo->prepare("INSERT INTO leads (name, company, email, phone, country, message, source, status, created_at, updated_at) 
                                       VALUES (?, ?, ?, ?, ?, ?, 'Free Demo Request', 'new', ?, ?)");
            $leadStmt->execute([$name, $company, $email, $phone, $country, $leadMsg, $now, $now]);

            \App\Services\AuthService::recordAttempt($throttleKey, 3600);

            echo json_encode([
                'success' => true,
                'message' => 'Demo request confirmed! Our Senior ERP Specialist will call you to conduct a live 1-on-1 walkthrough.'
            ]);
        } catch (\Throwable $e) {
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'message' => 'Failed to register demo. Please contact us on WhatsApp (+971 502743168).'
            ]);
        }
        exit;
    }

        private function solutionBaseData(): array {
        return [
            'header_menu'        => $this->getMenu('header'),
            'footer_col1_menu'   => $this->getMenu('footer_col1'),
            'footer_col2_menu'   => $this->getMenu('footer_col2'),
            'footer_col3_menu'   => $this->getMenu('footer_col3'),
            'footer_bottom_menu' => $this->getMenu('footer_bottom'),
        ];
    }

    public function solutionsIndex(): void {
        $data = array_merge($this->solutionBaseData(), [
            'meta_title'    => 'Jewellery Software Solutions | GoldMatrix ERP',
            'meta_desc'     => 'GoldMatrix offers complete jewellery software for retail showrooms, wholesale trading and manufacturing units. Choose your business type.',
            'meta_keywords' => 'jewellery software solutions, jewellery retail software, jewellery wholesale software, jewellery manufacturing software',
            'page_title'    => 'Solutions for Every Jewellery Business',
            'page_subtitle' => 'Whether you run a retail showroom, wholesale trading business, or manufacturing unit — GoldMatrix is built for your exact workflow.',
        ]);
        // Redirect to homepage solutions section for now, or render a solutions index page
        view('frontend.solutions.index', $data);
    }

    public function solutionRetail(): void {
        $data = array_merge($this->solutionBaseData(), [
            'meta_title'    => 'Jewellery Retail Software | POS, Inventory & CRM | GoldMatrix',
            'meta_desc'     => 'Complete jewellery retail software for showrooms. Fast POS billing, RFID inventory, old gold exchange, customer CRM, Tax invoicing and gold rate management.',
            'meta_keywords' => 'jewellery retail software, jewellery pos software, jewellery showroom software, jewellery billing software, gold shop software india',
            'page_type'     => 'retail',
            'page_title'    => 'Jewellery Retail Software',
            'page_badge'    => 'RETAIL SOFTWARE',
            'page_headline' => 'Built for Jewellery Showrooms & Retail Stores',
            'page_subtitle' => 'POS billing, inventory, old gold exchange, customer management, gold rates and Tax — all in one screen built for counter operations.',
            'page_icon'     => 'bi-shop',
            'features'      => [
                ['icon'=>'bi-speedometer2',    'title'=>'Fast POS & Touch Billing',        'desc'=>'Generate Tax invoices in seconds with barcode/RFID scan, auto weight/rate calculation, and one-click print.'],
                ['icon'=>'bi-upc-scan',        'title'=>'Barcode & RFID Scanning',         'desc'=>'Scan individual items or tray-full RFID batches instantly. Stock updates automatically on every transaction.'],
                ['icon'=>'bi-graph-up-arrow',  'title'=>'Live Gold Rate Board Sync',       'desc'=>'Daily 22K/24K/18K gold rates update automatically across all counters and branches in real time.'],
                ['icon'=>'bi-recycle',         'title'=>'Old Gold Exchange',               'desc'=>'Process old gold/silver exchange with automated purity, melt-loss calculations and instant voucher.'],
                ['icon'=>'bi-people-fill',     'title'=>'Customer CRM & KYC',              'desc'=>'Maintain complete customer profiles, purchase history, KYC documents, loyalty points and scheme tracking.'],
                ['icon'=>'bi-receipt-cutoff',  'title'=>'Tax Invoicing & Compliance',      'desc'=>'100% GST-compliant tax invoices, e-way bills, IRN e-invoicing and GSTR auto-preparation.'],
            ],
            'workflow'      => [
                ['step'=>'01','title'=>'Scan Item',      'desc'=>'Scan barcode/RFID — weight, purity, rate populate instantly.'],
                ['step'=>'02','title'=>'Apply Rates',    'desc'=>'Auto-fetch gold rate, making charges, GST. Add discount if needed.'],
                ['step'=>'03','title'=>'Accept Payment', 'desc'=>'Cash, card, UPI, old gold, saving scheme — split as needed.'],
                ['step'=>'04','title'=>'Print & Send',   'desc'=>'Print invoice, dispatch WhatsApp/SMS, update stock & accounts.'],
            ],
        ]);
        view('frontend.solutions.solution-page', $data);
    }

    public function solutionWholesale(): void {
        $data = array_merge($this->solutionBaseData(), [
            'meta_title'    => 'Jewellery Wholesale Software | Stock, Orders & Branches | GoldMatrix',
            'meta_desc'     => 'Complete jewellery wholesale management software. Manage bulk orders, vendor accounts, branch transfers, multi-party billing and stock across locations.',
            'meta_keywords' => 'jewellery wholesale software, jewellery trading software, bullion wholesale software, jewellery stock management software',
            'page_type'     => 'wholesale',
            'page_title'    => 'Jewellery Wholesale Software',
            'page_badge'    => 'WHOLESALE SOFTWARE',
            'page_headline' => 'Built for Jewellery Wholesale & Trading Businesses',
            'page_subtitle' => 'Manage bulk orders, vendor accounts, branch stock transfers and multi-party billing across your entire wholesale operation.',
            'page_icon'     => 'bi-boxes',
            'features'      => [
                ['icon'=>'bi-cart-check-fill', 'title'=>'Wholesale Order Management',    'desc'=>'Manage bulk customer orders, quotations, advances, delivery scheduling and order fulfillment tracking.'],
                ['icon'=>'bi-diagram-3-fill',  'title'=>'Multi-Branch Stock Control',    'desc'=>'Real-time stock visibility across all branches and warehouse locations. Transfer with full audit trail.'],
                ['icon'=>'bi-person-lines-fill','title'=>'Vendor & Party Ledgers',       'desc'=>'Complete accounts payable/receivable for vendors, parties and customers with automated reconciliation.'],
                ['icon'=>'bi-arrow-left-right', 'title'=>'Branch Transfer & Audit',      'desc'=>'Issue/receive stock between branches with full RFID/barcode verification and signed delivery notes.'],
                ['icon'=>'bi-tag-fill',         'title'=>'Bulk Billing & Pricing',       'desc'=>'Wholesale rate cards, customer-wise pricing tiers, bulk invoice generation and payment collection.'],
                ['icon'=>'bi-bar-chart-fill',   'title'=>'Trading Reports & Analytics',  'desc'=>'Turnover reports, party outstanding, metal movement, profitability and branch performance dashboards.'],
            ],
            'workflow'      => [
                ['step'=>'01','title'=>'Receive Stock',    'desc'=>'Purchase from vendors with weight-based invoice, purity verification and landing cost calculation.'],
                ['step'=>'02','title'=>'Manage Inventory', 'desc'=>'Track all stock by category, branch, counter, purity and weight in real time.'],
                ['step'=>'03','title'=>'Process Orders',   'desc'=>'Create wholesale orders, approve and dispatch with proper challan documentation.'],
                ['step'=>'04','title'=>'Settle Accounts',  'desc'=>'Track payments, outstanding, vendor dues and auto-generate financial reports.'],
            ],
        ]);
        view('frontend.solutions.solution-page', $data);
    }

    public function solutionManufacturing(): void {
        $data = array_merge($this->solutionBaseData(), [
            'meta_title'    => 'Jewellery Manufacturing Software | Jobwork, Production & Workshop | GoldMatrix',
            'meta_desc'     => 'Complete jewellery manufacturing software. Manage production work orders, jobwork, metal loss tracking, WIP inventory and manufacturing reports.',
            'meta_keywords' => 'jewellery manufacturing software, jewellery jobwork software, workshop management software, jewellery production software',
            'page_type'     => 'manufacturing',
            'page_title'    => 'Jewellery Manufacturing & Jobwork Software',
            'page_badge'    => 'MANUFACTURING & JOBWORK ERP',
            'page_headline' => 'Milligram-Precision Jewellery Manufacturing & Jobwork Control',
            'page_subtitle' => 'Track jewellery production department by department, follow live jobwork queues, audit metal loss tolerances, and streamline in-house and outsourced workshop operations.',
            'page_icon'     => 'bi-hammer',
            'features'      => [
                [
                    'icon'   => 'bi-diagram-3-fill',
                    'title'  => 'Department-Wise Production Tracking',
                    'desc'   => 'Track jewellery production department by department, including in-house and outsourced work.',
                    'points' => [
                        'Department-wise work allocation',
                        'Insource & outsource tracking',
                        'Jobwork queue',
                        'Manufacturing process tracking',
                        'Worklog & jobcard tracking'
                    ]
                ],
                [
                    'icon'   => 'bi-arrow-repeat',
                    'title'  => 'Jobwork & Manufacturing Workflow',
                    'desc'   => 'Manage manufacturing work orders and follow jewellery production from department allocation through jobwork and completion.',
                    'workflow_text' => 'Manufacturing Work Order → Department Allocation → Jobwork Queue → Manufacturing Process → Worklog / Jobcard → Loss Tracking → Closing Report',
                    'points' => [
                        'Manufacturing work orders',
                        'Department-wise processing',
                        'Jobwork queue management',
                        'Loss tracking',
                        'Daily manufacturing summary'
                    ]
                ],
                [
                    'icon'   => 'bi-receipt-cutoff',
                    'title'  => 'Barcode Jobcard & Worklog Print',
                    'desc'   => 'Generate durable barcode jobcards with design specs, karat purity, and stone counts for instant workshop kiosk scanning.',
                    'points' => [
                        'Unique barcode & QR per job card',
                        'Station clock-in / clock-out timestamps',
                        'Diamond & stone carat allocation',
                        'Operator accountability logs'
                    ]
                ],
                [
                    'icon'   => 'bi-percent',
                    'title'  => 'Metal Loss & Wastage Tracking',
                    'desc'   => 'Automated allowable vs actual wastage calculation across casting, filing, setting, and polishing with zero gold leakage.',
                    'points' => [
                        '0.001g milligram precision audit',
                        'Karigar-wise loss scorecards',
                        'Scrap & dust recovery ledger',
                        'Fine gold equivalency conversion'
                    ]
                ],
                [
                    'icon'   => 'bi-kanban',
                    'title'  => 'Live Jobwork Queue & WIP Pipeline',
                    'desc'   => 'Real-time bottleneck alerts and visual queue tracking across melting, casting, setting, meena, rhodium, and hallmarking.',
                    'points' => [
                        'Express order prioritization flags',
                        'Department capacity scheduling',
                        'Stage completion alerts',
                        'Target delivery date monitoring'
                    ]
                ],
                [
                    'icon'   => 'bi-pie-chart-fill',
                    'title'  => 'Daily Manufacturing Closing Summary',
                    'desc'   => 'Consolidated daily executive closing reports showing total fine gold issued, scrap recovered, yield efficiency, and stock handovers.',
                    'points' => [
                        'Daily workshop yield efficiency',
                        'Vault balance reconciliation',
                        'Direct retail barcode stock transfer',
                        'Karigar payroll & labor settlement'
                    ]
                ],
            ],
            'workflow'      => [
                ['step'=>'01','title'=>'Manufacturing Work Order', 'desc'=>'Create work order with BOM, CAD design, purity, metal weight, and delivery timeline.'],
                ['step'=>'02','title'=>'Department Allocation',   'desc'=>'Allocate jobs to specialized in-house or outsourced casting, setting, and polishing units.'],
                ['step'=>'03','title'=>'Jobwork Queue',            'desc'=>'Manage active workshop floor queues with express order prioritization and live status.'],
                ['step'=>'04','title'=>'Manufacturing Process',    'desc'=>'Execute standardized crafting stages under strict temperature, alloy, and time control.'],
                ['step'=>'05','title'=>'Worklog & Jobcard',        'desc'=>'Scan barcode jobcards at each station to log worker timestamps, labor, and materials.'],
                ['step'=>'06','title'=>'Loss Tracking',            'desc'=>'Audit actual vs allowable metal loss per artisan with milligram-precision variance flags.'],
                ['step'=>'07','title'=>'Closing Report',           'desc'=>'Generate daily closing summary, reconcile metal accounts, and transfer finished goods.']
            ],
        ]);
        view('frontend.solutions.solution-page', $data);
    }

    // ════════════════════════════════════════════════════════
    // 10 ENTERPRISE FEATURE MODULES DATA REPOSITORY
    // ════════════════════════════════════════════════════════

    public function getModulesData(): array {
        try {
            $rows = $this->db->fetchAll("SELECT * FROM erp_modules WHERE status = 'published' ORDER BY display_order ASC, id ASC");
            if (!empty($rows)) {
                $result = [];
                $staticModules = require dirname(__DIR__) . '/Data/feature_modules.php';
                foreach ($rows as $r) {
                    $slug = $r['slug'];
                    $stMod = $staticModules[$slug] ?? [];
                    $bullets = !empty($r['bullets']) ? (is_array($r['bullets']) ? $r['bullets'] : json_decode($r['bullets'], true)) : [];
                    $subFeats = !empty($r['sub_features']) ? (is_array($r['sub_features']) ? $r['sub_features'] : json_decode($r['sub_features'], true)) : [];
                    $visPoints = !empty($r['visual_points']) ? (is_array($r['visual_points']) ? $r['visual_points'] : json_decode($r['visual_points'], true)) : [];
                    $faqs = !empty($r['faqs']) ? (is_array($r['faqs']) ? $r['faqs'] : json_decode($r['faqs'], true)) : [];
                    $related = !empty($r['related']) ? (is_array($r['related']) ? $r['related'] : json_decode($r['related'], true)) : [];

                    $h1 = !empty($r['h1']) ? $r['h1'] : (!empty($r['headline']) ? $r['headline'] : $r['name']);
                    $h2 = !empty($r['h2']) ? $r['h2'] : (!empty($r['subtitle']) ? $r['subtitle'] : '');
                    $intro = !empty($r['intro']) ? $r['intro'] : (!empty($r['description']) ? $r['description'] : '');

                    $result[$slug] = [
                        'id'             => (int)$r['id'],
                        'slug'           => $slug,
                        'title'          => $r['name'],
                        'badge'          => $r['badge'] ?: 'CORE MODULE',
                        'category'       => $r['category'] ?: 'Core Modules',
                        'icon'           => $r['icon'] ?: 'bi-speedometer2',
                        'h1'             => $h1,
                        'h2'             => $h2,
                        'headline'       => $h1,
                        'subtitle'       => $h2,
                        'intro'          => $intro,
                        'description'    => $r['description'] ?: $intro,
                        'bullets'        => is_array($bullets) ? $bullets : [],
                        'target_persona' => $r['target_persona'] ?: '',
                        'persona_desc'   => $r['persona_desc'] ?: '',
                        'sub_features'   => is_array($subFeats) ? $subFeats : [],
                        'visual_title'   => $r['visual_title'] ?: '',
                        'visual_desc'    => $r['visual_desc'] ?: '',
                        'visual_points'  => is_array($visPoints) ? $visPoints : [],
                        'visual_image'   => $r['visual_image'] ?: '',
                        'faqs'           => is_array($faqs) ? $faqs : [],
                        'related'        => is_array($related) ? $related : [],
                        'meta_title'     => $r['meta_title'] ?: ($h1 . ' | GoldMatrix ERP'),
                        'meta_desc'      => $r['meta_desc'] ?: substr($intro ?: $h2, 0, 160),
                        'meta_keywords'  => $r['meta_keywords'] ?: (strtolower($r['name']) . ', jewellery erp software, gold software, jewelry tech'),
                        'canonical_url'  => $r['canonical_url'] ?: ('/features/' . $slug),
                        'core_heading'   => $stMod['core_heading'] ?? null,
                        'core_desc'      => $stMod['core_desc'] ?? null,
                        'faq_heading'    => $stMod['faq_heading'] ?? null,
                        'cta_heading'    => $stMod['cta_heading'] ?? null,
                        'cta_desc'       => $stMod['cta_desc'] ?? null,
                        'cta_btn1'       => $stMod['cta_btn1'] ?? null,
                        'cta_btn2'       => $stMod['cta_btn2'] ?? null,
                    ];
                }
                return $result;
            }
        } catch (\Throwable $e) {}

        return require dirname(__DIR__) . '/Data/feature_modules.php';
    }

    /**
     * Dedicated Single Feature Cluster Page Handler
     */
    public function featureModule(string $slug): void {
        $aliases = [
            'dashboard'                  => 'dashboard-live-rates',
            'dashboards'                 => 'dashboard-live-rates',
            'live-rates'                 => 'dashboard-live-rates',
            'opening'                    => 'business-opening',
            'opening-setup'              => 'business-opening',
            'opening-business-setup'     => 'business-opening',
            'business-setup'             => 'business-opening',
            'finance-operations'         => 'operations',
            'operations-finance-core'    => 'operations',
            'orders'                     => 'order-management',
            'order'                      => 'order-management',
            'manufacturing-jobwork'      => 'production',
            'manufacturing'              => 'production',
            'production-manufacturing'   => 'production',
            'accounting-gst'             => 'financial-statement',
            'accounting'                 => 'financial-statement',
            'financial-statements'       => 'financial-statement',
            'reports'                    => 'report-analysis',
            'report'                     => 'report-analysis',
            'reports-analysis'           => 'report-analysis',
            'employee'                   => 'employee-management',
            'hr-employee-management'     => 'employee-management',
            'staff-management'           => 'employee-management',
            'pos-inventory'              => 'stock-management',
            'inventory'                  => 'stock-management',
            'stock'                      => 'stock-management',
            'gold-diamond-management'    => 'stock-management',
            'crm-rfid-barcode'           => 'settings-admin',
            'settings'                   => 'settings-admin',
            'admin-settings'             => 'settings-admin'
        ];

        if (isset($aliases[$slug])) {
            $slug = $aliases[$slug];
        }

        $allModules = $this->getModulesData();

        if (!isset($allModules[$slug])) {
            http_response_code(404);
            view('admin.errors.404', [
                'title'              => '404 - Feature Module Not Found',
                'header_menu'        => $this->getMenu('header'),
                'footer_col1_menu'   => $this->getMenu('footer_col1'),
                'footer_col2_menu'   => $this->getMenu('footer_col2'),
                'footer_col3_menu'   => $this->getMenu('footer_col3'),
                'footer_bottom_menu' => $this->getMenu('footer_bottom'),
            ]);
            return;
        }

        $module = $allModules[$slug];

        // Resolve related modules
        $relatedModules = [];
        if (!empty($module['related'])) {
            foreach ($module['related'] as $relSlug) {
                if (isset($allModules[$relSlug])) {
                    $relatedModules[] = $allModules[$relSlug];
                }
            }
        }

        // Build JSON-LD Structured Data Schema (BreadcrumbList + SoftwareApplication + FAQPage)
        $breadcrumbsSchema = [
            '@context'        => 'https://schema.org',
            '@type'           => 'BreadcrumbList',
            'itemListElement' => [
                [
                    '@type'    => 'ListItem',
                    'position' => 1,
                    'name'     => 'Home',
                    'item'     => site_url('/')
                ],
                [
                    '@type'    => 'ListItem',
                    'position' => 2,
                    'name'     => 'Features & Modules',
                    'item'     => site_url('features')
                ],
                [
                    '@type'    => 'ListItem',
                    'position' => 3,
                    'name'     => $module['title'],
                    'item'     => site_url('features/' . $slug)
                ]
            ]
        ];

        $softwareSchema = [
            '@context'            => 'https://schema.org',
            '@type'               => 'SoftwareApplication',
            'name'                => 'GoldMatrix Jewellery ERP — ' . $module['title'],
            'operatingSystem'     => 'Web Browser, Windows, Android, iOS',
            'applicationCategory' => 'BusinessApplication',
            'description'         => $module['intro'] ?? $module['description'] ?? '',
            'offers'              => [
                '@type'         => 'Offer',
                'price'         => '0',
                'priceCurrency' => 'INR',
                'description'   => 'Free 1-on-1 Interactive Demo & Trial'
            ],
            'publisher'           => [
                '@type' => 'Organization',
                'name'  => 'GoldMatrix Software Technologies',
                'url'   => site_url('/')
            ]
        ];

        $schemaArray = [$breadcrumbsSchema, $softwareSchema];

        if (!empty($module['faqs']) && is_array($module['faqs'])) {
            $faqElements = [];
            foreach ($module['faqs'] as $faqItem) {
                if (!empty($faqItem['q']) && !empty($faqItem['a'])) {
                    $faqElements[] = [
                        '@type'          => 'Question',
                        'name'           => $faqItem['q'],
                        'acceptedAnswer' => [
                            '@type' => 'Answer',
                            'text'  => $faqItem['a']
                        ]
                    ];
                }
            }
            if (!empty($faqElements)) {
                $schemaArray[] = [
                    '@context'   => 'https://schema.org',
                    '@type'      => 'FAQPage',
                    'mainEntity' => $faqElements
                ];
            }
        }

        $canonicalUrl = !empty($module['canonical_url']) ? site_url(ltrim($module['canonical_url'], '/')) : site_url('features/' . $slug);

        $data = array_merge($this->solutionBaseData(), [
            'module'             => $module,
            'all_modules'        => $allModules,
            'related_modules'    => $relatedModules,
            'page_title'         => $module['title'],
            'page_badge'         => $module['badge'],
            'page_headline'      => $module['h1'] ?? $module['headline'] ?? $module['title'],
            'page_subtitle'      => $module['h2'] ?? $module['subtitle'] ?? '',
            'page_intro'         => $module['intro'] ?? $module['description'] ?? '',
            'page_icon'          => $module['icon'],
            'meta_title'         => $module['meta_title'] ?? (($module['h1'] ?? $module['title']) . ' | GoldMatrix ERP'),
            'meta_desc'          => $module['meta_desc'] ?? substr($module['intro'] ?? $module['subtitle'] ?? '', 0, 160),
            'meta_keywords'      => $module['meta_keywords'] ?? (strtolower($module['title']) . ', jewellery erp software, gold software, jewelry business management'),
            'canonical_url'      => $canonicalUrl,
            'og_title'           => ($module['title']) . ' — GoldMatrix Jewellery ERP',
            'og_desc'            => $module['meta_desc'] ?? substr($module['intro'] ?? $module['subtitle'] ?? '', 0, 160),
            'og_url'             => $canonicalUrl,
            'schema_json'        => $schemaArray,
        ]);

        view('frontend.features.feature-page', $data);
    }

    // Backward-compatible feature routes
    public function featurePosInventory(): void {
        $this->featureModule('stock-management');
    }

    public function featureManufacturingJobwork(): void {
        $this->featureModule('production');
    }

    public function featureAccountingGst(): void {
        $this->featureModule('financial-statement');
    }

    public function featureGoldDiamond(): void {
        $this->featureModule('stock-management');
    }

    public function featureCrmRfid(): void {
        $this->featureModule('settings-admin');
    }

    // ════════════════════════════════════════════════════════
    // INDUSTRIES, INTEGRATIONS, REQUEST DEMO
    // ════════════════════════════════════════════════════════

    public function industries(): void {
        $data = array_merge($this->solutionBaseData(), [
            'meta_title'    => 'Jewellery Business Software | GoldMatrix ERP for All Jewellery Industries',
            'meta_desc'     => 'GoldMatrix ERP serves jewellery retailers, wholesalers, manufacturers, gold & silver dealers and multi-branch businesses across India, UAE and worldwide.',
            'meta_keywords' => 'jewellery business software, jewellery industry software, gold silver dealer software, multi branch jewellery software',
            'page_title'    => 'Built for the Jewellery Industry',
            'page_subtitle' => 'GoldMatrix serves every segment of the jewellery industry — from single-counter showrooms to multi-branch enterprises.',
        ]);
        view('frontend.industries', $data);
    }

    public function integrations(): void {
        $data = array_merge($this->solutionBaseData(), [
            'meta_title'    => 'Jewellery Software Integrations | GoldMatrix ERP',
            'meta_desc'     => 'Connect GoldMatrix Jewellery ERP with Shopify, WooCommerce, WhatsApp, Payment Systems, Accounting Software, Barcode/RFID, E-Invoice and E-Way Bill.',
            'meta_keywords' => 'jewellery software integrations, jewellery erp shopify, jewellery whatsapp integration, rfid barcode integration',
        ]);
        view('frontend.integrations', $data);
    }

    public function requestDemo(): void {
        $data = array_merge($this->solutionBaseData(), [
            'meta_title'    => 'Request Free Demo | Jewellery ERP Software | GoldMatrix',
            'meta_desc'     => 'Book a free personalized demo of GoldMatrix Jewellery ERP Software. See how it works for your retail, wholesale or manufacturing business.',
            'meta_keywords' => 'jewellery erp software demo, free jewellery software demo, goldmatrix demo request',
        ]);
        view('frontend.request-demo', $data);
    }

    // ════════════════════════════════════════════════════════
    // COUNTRY-SPECIFIC SEO LANDING PAGES (/ae, /in, /uk, /sa)
    // ════════════════════════════════════════════════════════

    public function countryAe(): void { $this->home('ae'); }
    public function countryIn(): void { $this->home('in'); }
    public function countryUk(): void { $this->home('uk'); }
    public function countrySa(): void { $this->home('sa'); }

    public function countryDynamic(string $countryCode): void {
        $code = strtolower(trim($countryCode));
        $list = $this->getCountrySeoList();
        if (isset($list[$code])) {
            $this->home($code);
            return;
        }
        http_response_code(404);
        echo "<h1>404 - Page Not Found</h1>";
    }

    private function getCountrySeoList(): array {
        $raw = setting('country_seo_list', '');
        $decoded = !empty($raw) ? json_decode($raw, true) : null;
        $items = is_array($decoded) && !empty($decoded) ? $decoded : [
            ['code' => 'ae', 'name' => 'UAE',            'flag' => '🇦🇪', 'hreflang' => 'en-AE', 'info' => 'AED · 5% UAE VAT'],
            ['code' => 'in', 'name' => 'India',          'flag' => '🇮🇳', 'hreflang' => 'en-IN', 'info' => 'INR · GST & HUID'],
            ['code' => 'uk', 'name' => 'United Kingdom', 'flag' => '🇬🇧', 'hreflang' => 'en-GB', 'info' => 'GBP · UK VAT'],
            ['code' => 'sa', 'name' => 'Saudi Arabia',   'flag' => '🇸🇦', 'hreflang' => 'en-SA', 'info' => 'SAR · ZATCA'],
        ];
        $map = [];
        foreach ($items as $it) {
            if (!empty($it['code'])) {
                $map[$it['code']] = $it;
            }
        }
        return $map;
    }

    private function countryLanding(string $code): void {
        $country = $this->getCountryLandingData($code);
        $canonicalUrl = site_url($code);

        $customHreflang = [
            'x-default' => site_url('/'),
            'en-AE'     => site_url('ae'),
            'en-IN'     => site_url('in'),
            'en-GB'     => site_url('uk'),
            'en-SA'     => site_url('sa'),
        ];

        $softwareSchema = [
            '@context'            => 'https://schema.org',
            '@type'               => 'SoftwareApplication',
            'name'                => 'GoldMatrix Jewellery ERP (' . $country['country_name'] . ')',
            'applicationCategory' => 'BusinessApplication',
            'operatingSystem'     => 'Web, Windows, Android, iOS',
            'areaServed'          => $country['country_name'],
            'url'                 => $canonicalUrl,
            'description'         => $country['meta_desc'],
        ];

        $faqSchema = [
            '@context'   => 'https://schema.org',
            '@type'      => 'FAQPage',
            'mainEntity' => array_map(fn($f) => [
                '@type'          => 'Question',
                'name'           => $f['q'],
                'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f['a']],
            ], $country['faqs']),
        ];

        $breadcrumbSchema = [
            '@context'        => 'https://schema.org',
            '@type'           => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => site_url('/')],
                ['@type' => 'ListItem', 'position' => 2, 'name' => $country['country_name'] . ' Jewellery ERP', 'item' => $canonicalUrl],
            ],
        ];

        view('frontend.country-landing', array_merge($this->footerData(), [
            'meta_title'      => $country['meta_title'],
            'meta_desc'       => $country['meta_desc'],
            'meta_keywords'   => $country['meta_keywords'],
            'canonical_url'   => $canonicalUrl,
            'og_title'        => $country['meta_title'],
            'og_desc'         => $country['meta_desc'],
            'custom_hreflang' => $customHreflang,
            'schema_json'     => [$softwareSchema, $faqSchema, $breadcrumbSchema],
            'country_data'    => $country,
        ]));
    }

    private function getCountryLandingData(string $code): array {
        $sharedModules = [
            ['icon' => 'bi-shop', 'title' => 'Showroom POS & Fast Billing', 'desc' => 'Live gold-rate billing, old gold exchange, customer advances, and barcode/RFID counter checkout.', 'link' => '/features/pos-inventory'],
            ['icon' => 'bi-upc-scan', 'title' => 'RFID & Barcode Stock Control', 'desc' => 'Instant tray-level RFID stock audits, counter-wise stock tracking, and multi-branch transfers.', 'link' => '/features/stock-management'],
            ['icon' => 'bi-tools', 'title' => 'Manufacturing & Karigar Jobwork', 'desc' => 'Track gold issue/return, alloy purity, stone setting, and wastage down to the milligram.', 'link' => '/features/production'],
            ['icon' => 'bi-calculator', 'title' => 'Jewellery Accounting & Tax', 'desc' => 'Automated tax invoicing, metal & cash ledgers, trial balance, and audit-ready financial reports.', 'link' => '/features/accounting-tax'],
            ['icon' => 'bi-globe2', 'title' => 'Wholesale & Bullion Trading', 'desc' => 'Multi-party bullion settlements, unfixed/fixed metal balances, credit limits, and branch sync.', 'link' => '/solutions/jewellery-wholesale'],
            ['icon' => 'bi-whatsapp', 'title' => 'Digital Catalogue & WhatsApp CRM', 'desc' => 'Share live-rate jewellery catalogues on WhatsApp and automate loyalty & occasion reminders.', 'link' => '/features/crm-rfid-barcode'],
        ];

        $countries = [
            'ae' => [
                'code'             => 'ae',
                'country_name'     => 'UAE',
                'flag'             => '🇦🇪',
                'currency'         => 'AED',
                'tax_name'         => 'UAE 5% VAT & 2027 E-Invoicing',
                'eyebrow'          => 'UAE JEWELLERY ERP SOFTWARE',
                'meta_title'       => 'Jewellery ERP Software UAE | GoldMatrix Software',
                'meta_desc'        => 'Complete Jewellery ERP & POS software for UAE jewellers in Dubai, Sharjah, Ajman & Abu Dhabi. Supports AED live gold rates, 5% UAE VAT, RFID & multi-branch.',
                'meta_keywords'    => 'jewellery erp software uae, jewellery software dubai, gold shop pos uae, uae vat jewellery billing, rfid jewellery software dubai',
                'h1'               => 'Jewellery ERP Software for Retailers, Wholesalers & Manufacturers in the UAE',
                'hero_subtitle'    => 'Built for UAE jewellery showrooms, Dubai Gold Souq wholesalers, and manufacturing units — with AED live bullion rates, 5% UAE VAT compliance, bilingual receipts, and RFID stock audits.',
                'cities'           => ['Dubai (Gold Souq)', 'Sharjah', 'Ajman (HQ)', 'Abu Dhabi', 'Al Ain'],
                'compliance_title' => 'Engineered for UAE Jewellery Compliance & Multi-Branch Operations',
                'compliance_desc'  => 'Stay compliant with UAE Federal Tax Authority (FTA) rules while managing high-speed showroom billing and bullion accounts.',
                'compliance_points'=> [
                    ['icon' => 'bi-receipt-cutoff', 'title' => '5% UAE VAT & E-Invoicing Ready', 'desc' => 'Automated FTA-compliant tax invoices, making-charge VAT handling, and B2B/B2C e-invoicing readiness.'],
                    ['icon' => 'bi-currency-exchange', 'title' => 'Live AED Gold & Bullion Rates', 'desc' => 'Sync 24K, 22K, 21K, and 18K AED rates across all counters and branches in real time.'],
                    ['icon' => 'bi-translate', 'title' => 'Bilingual Arabic & English POS', 'desc' => 'Print bilingual customer invoices, repair slips, and advance receipts tailored for UAE showrooms.'],
                    ['icon' => 'bi-shield-check', 'title' => 'AML & High-Value KYC Logs', 'desc' => 'Record customer Emirates ID / passport details for high-value cash and bullion transactions.'],
                ],
                'modules' => $sharedModules,
                'faqs' => [
                    ['q' => 'Does GoldMatrix support 5% UAE VAT and making-charge tax rules?', 'a' => 'Yes. GoldMatrix calculates 5% UAE VAT accurately on gold, diamond, and making charges, and generates FTA-ready VAT reports and bilingual tax invoices.'],
                    ['q' => 'Can we manage multiple UAE showrooms and a wholesale office in Dubai?', 'a' => 'Yes. You can connect showrooms in Dubai, Sharjah, Ajman, and Abu Dhabi on one cloud ERP with real-time branch stock transfers and centralized pricing.'],
                    ['q' => 'Does it support RFID tray scanning and weighing scales?', 'a' => 'Yes. GoldMatrix integrates with Chainway RFID readers for instant tray audits and connects directly to precision jewellery weighing scales.'],
                    ['q' => 'Do you provide local onboarding and support in the UAE?', 'a' => 'Yes. Our UAE headquarters in Ajman provides local implementation, staff training, and dedicated WhatsApp & phone support.'],
                ],
            ],
            'in' => [
                'code'             => 'in',
                'country_name'     => 'India',
                'flag'             => '🇮🇳',
                'currency'         => 'INR (₹)',
                'tax_name'         => 'India GST, E-Invoice & BIS HUID',
                'eyebrow'          => 'INDIA JEWELLERY ERP & GST SOFTWARE',
                'meta_title'       => 'Jewellery Software India | GST, HUID & POS ERP | GoldMatrix',
                'meta_desc'        => 'All-in-one Jewellery ERP software for Indian jewellers. Manage GST billing, E-Invoice, E-Way Bill, BIS HUID hallmarking, karigar jobwork, and girvi/mortgage.',
                'meta_keywords'    => 'jewellery software india, jewellery billing software gst, huid jewellery software, karigar jobwork software, girvi software india',
                'h1'               => 'Jewellery ERP & GST Billing Software for Indian Jewellers',
                'hero_subtitle'    => 'Manage retail showroom billing, wholesale bullion, karigar jobwork, BIS HUID hallmarking, and girvi/gold loans in one fast ERP built for Indian jewellery businesses.',
                'cities'           => ['Mumbai (Zaveri Bazaar)', 'Surat', 'Delhi NCR', 'Jaipur', 'Ahmedabad', 'Chennai'],
                'compliance_title' => 'Built for Indian Jewellery GST, HUID & Karigar Workflows',
                'compliance_desc'  => 'Handle every Indian jewellery compliance and accounting requirement accurately without manual spreadsheets.',
                'compliance_points'=> [
                    ['icon' => 'bi-file-earmark-check', 'title' => 'GST, E-Invoice & E-Way Bill', 'desc' => 'Generate HSN-wise GST invoices, GSTR-1/3B summaries, IRN E-Invoices, and E-Way Bills directly.'],
                    ['icon' => 'bi-patch-check', 'title' => 'BIS HUID Hallmarking', 'desc' => 'Track 6-digit HUID codes per tagged item from hallmarking center issue to final customer sale.'],
                    ['icon' => 'bi-safe2', 'title' => 'Gold Loan & Girvi (Mortgage)', 'desc' => 'Value pledged jewellery at live INR rates, calculate flexible interest, and print photo receipts.'],
                    ['icon' => 'bi-arrow-repeat', 'title' => 'Old Gold Exchange & Schemes', 'desc' => 'Handle old gold melting/purity deductions and monthly customer gold saving schemes effortlessly.'],
                ],
                'modules' => $sharedModules,
                'faqs' => [
                    ['q' => 'Does GoldMatrix support Indian GST, E-Invoice, and E-Way Bill?', 'a' => 'Yes. GoldMatrix supports 3% jewellery GST, HSN codes, B2B E-Invoicing, E-Way Bills, and export-ready GST reports.'],
                    ['q' => 'Can we track BIS HUID codes and karigar metal wastage?', 'a' => 'Yes. Every tagged piece stores its HUID number, and our karigar module tracks fine gold issue, return, and wastage down to milligrams.'],
                    ['q' => 'Does it work offline if showroom internet goes down?', 'a' => 'Yes. GoldMatrix supports both cloud and offline-capable workflows so your billing counters never stop.'],
                    ['q' => 'Is Girvi / Gold Loan management included?', 'a' => 'Yes. You can manage pledged items, interest slabs, reminders, and loan closure receipts inside the same platform.'],
                ],
            ],
            'uk' => [
                'code'             => 'uk',
                'country_name'     => 'UK',
                'flag'             => '🇬🇧',
                'currency'         => 'GBP (£)',
                'tax_name'         => 'UK VAT & Assay Hallmarking',
                'eyebrow'          => 'UK JEWELLERY ERP & POS SOFTWARE',
                'meta_title'       => 'Jewellery ERP & POS Software UK | GoldMatrix Software',
                'meta_desc'        => 'Cloud Jewellery ERP & POS software for UK jewellers in London Hatton Garden, Birmingham Jewellery Quarter & nationwide. Supports GBP, UK VAT, repairs & RFID.',
                'meta_keywords'    => 'jewellery software uk, jewellery pos software uk, hatton garden jewellery erp, uk vat jewellery software, bespoke jewellery workshop software',
                'h1'               => 'Jewellery ERP & Showroom POS Software for UK Jewellers',
                'hero_subtitle'    => 'Designed for UK fine jewellery retailers, Hatton Garden & Birmingham Jewellery Quarter wholesalers, and bespoke workshops — with GBP pricing, UK VAT, repair tracking, and RFID.',
                'cities'           => ['London (Hatton Garden)', 'Birmingham (Jewellery Quarter)', 'Manchester', 'Leicester', 'Glasgow'],
                'compliance_title' => 'Tailored for UK Jewellery Retail, Bespoke Workshops & VAT',
                'compliance_desc'  => 'Streamline multi-store GBP sales, bespoke commissions, repairs, and HMRC-ready VAT reporting.',
                'compliance_points'=> [
                    ['icon' => 'bi-receipt', 'title' => 'UK VAT & Margin Scheme Ready', 'desc' => 'Handle standard 20% UK VAT, second-hand margin scheme items, and export zero-rated invoices cleanly.'],
                    ['icon' => 'bi-award', 'title' => 'Assay Office & Hallmark Logs', 'desc' => 'Record UK Assay Office hallmarking status, metal fineness, and diamond certificate numbers per SKU.'],
                    ['icon' => 'bi-wrench-adjustable', 'title' => 'Bespoke Orders & Repairs', 'desc' => 'Track custom engagement ring commissions, stone setting stages, and customer repair job tickets.'],
                    ['icon' => 'bi-credit-card', 'title' => 'Multi-Store GBP POS & E-Commerce', 'desc' => 'Sync showroom stock with Shopify or WooCommerce in real time to prevent double-selling.'],
                ],
                'modules' => $sharedModules,
                'faqs' => [
                    ['q' => 'Does GoldMatrix support UK GBP currency and UK VAT?', 'a' => 'Yes. GoldMatrix supports GBP (£) pricing, UK VAT calculations, and clean VAT audit reports for your accountant.'],
                    ['q' => 'Can we sync our UK showroom inventory with Shopify or WooCommerce?', 'a' => 'Yes. GoldMatrix includes real-time e-commerce sync so online orders and in-store POS share one live inventory.'],
                    ['q' => 'Is it suitable for bespoke jewellers and repair workshops?', 'a' => 'Yes. You can manage custom CAD/casting jobs, loose diamond allocations, and customer repair statuses with WhatsApp/SMS updates.'],
                    ['q' => 'Can we manage multiple UK branches from one dashboard?', 'a' => 'Yes. Owners can view live sales, stock value, and branch transfers across all UK locations in real time.'],
                ],
            ],
            'sa' => [
                'code'             => 'sa',
                'country_name'     => 'Saudi Arabia',
                'flag'             => '🇸🇦',
                'currency'         => 'SAR',
                'tax_name'         => 'ZATCA Phase 2 & 15% KSA VAT',
                'eyebrow'          => 'SAUDI ARABIA (KSA) JEWELLERY ERP',
                'meta_title'       => 'Jewellery ERP Software Saudi Arabia | ZATCA Ready | GoldMatrix',
                'meta_desc'        => 'Jewellery ERP & POS software for Saudi Arabia (Riyadh, Jeddah, Dammam). Supports SAR live gold rates, 15% VAT, ZATCA e-invoicing workflows, Arabic POS & RFID.',
                'meta_keywords'    => 'jewellery software saudi arabia, zatca jewellery pos, gold shop software riyadh, ksa jewellery erp, arabic jewellery pos',
                'h1'               => 'Jewellery ERP & POS Software for Saudi Arabia Jewellers',
                'hero_subtitle'    => 'Built for KSA jewellery retailers and wholesalers in Riyadh, Jeddah, and Dammam — featuring SAR live gold rates, 15% VAT, ZATCA e-invoicing workflows, and Arabic/English POS.',
                'cities'           => ['Riyadh', 'Jeddah', 'Dammam', 'Makkah', 'Al Khobar'],
                'compliance_title' => 'Built for Saudi Arabia (KSA) Jewellery Standards',
                'compliance_desc'  => 'Combine bilingual Arabic/English showroom billing with fast multi-branch stock and bullion control.',
                'compliance_points'=> [
                    ['icon' => 'bi-qr-code-scan', 'title' => 'ZATCA E-Invoicing & 15% VAT', 'desc' => 'Structured tax invoices with QR code support and accurate 15% VAT calculation on gold & making charges.'],
                    ['icon' => 'bi-translate', 'title' => 'Arabic & English RTL Interface', 'desc' => 'Full Arabic and English support for counter staff, customer receipts, and management dashboards.'],
                    ['icon' => 'bi-currency-exchange', 'title' => 'Live SAR Bullion & Karat Rates', 'desc' => 'Instant SAR rate updates across 24K, 22K, 21K, and 18K jewellery counters.'],
                    ['icon' => 'bi-building', 'title' => 'Multi-City KSA Branch Sync', 'desc' => 'Centralized control for showrooms across Riyadh, Jeddah, and Eastern Province.'],
                ],
                'modules' => $sharedModules,
                'faqs' => [
                    ['q' => 'Does GoldMatrix support Arabic language and RTL receipts?', 'a' => 'Yes. GoldMatrix supports Arabic and English interfaces as well as bilingual customer invoices.'],
                    ['q' => 'Can we handle 15% KSA VAT and ZATCA invoice requirements?', 'a' => 'Yes. GoldMatrix supports 15% VAT calculations and structured e-invoicing workflows for KSA jewellery businesses.'],
                    ['q' => 'Does it support RFID instant inventory for gold showrooms?', 'a' => 'Yes. Scan entire trays of gold and diamond jewellery in seconds using compatible RFID scanners.'],
                    ['q' => 'How quickly can our team get a demo for Saudi Arabia?', 'a' => 'You can book a free 1-on-1 online demo today using the Book Free Demo button or via WhatsApp.'],
                ],
            ],
        ];

        $list = $this->getCountrySeoList();
        $meta = $list[$code] ?? ['code' => $code, 'name' => strtoupper($code), 'flag' => '🌐', 'hreflang' => 'en-' . strtoupper($code), 'info' => 'Jewellery ERP'];
        $cname = $meta['name'];
        $c = $countries[$code] ?? [
            'code'          => $code,
            'country_name'  => $cname,
            'flag'          => $meta['flag'] ?? '🌐',
            'eyebrow'       => strtoupper($cname) . ' JEWELLERY ERP SOFTWARE',
            'meta_title'    => "Jewellery ERP Software {$cname} | GoldMatrix Software",
            'meta_desc'     => "Complete Jewellery ERP & POS software for {$cname} jewellers. Manage retail showrooms, wholesale bullion, manufacturing, RFID inventory, and multi-branch operations.",
            'meta_keywords' => "jewellery erp software " . strtolower($cname) . ", jewellery pos " . strtolower($cname),
            'h1'            => "Jewellery ERP Software for Retailers, Wholesalers & Manufacturers in {$cname}",
            'hero_subtitle' => "Manage {$cname} jewellery showrooms, live gold rates, inventory, manufacturing, and multi-branch operations in one unified ERP platform.",
        ];
        $cc = $c['code'];
        $c['meta_title']    = setting("country_seo_{$cc}_title", '')    ?: $c['meta_title'];
        $c['meta_desc']     = setting("country_seo_{$cc}_desc", '')     ?: $c['meta_desc'];
        $c['meta_keywords'] = setting("country_seo_{$cc}_keywords", '') ?: $c['meta_keywords'];
        $c['eyebrow']       = setting("country_seo_{$cc}_eyebrow", '')  ?: $c['eyebrow'];
        $c['h1']            = setting("country_seo_{$cc}_h1", '')       ?: $c['h1'];
        $c['hero_subtitle'] = setting("country_seo_{$cc}_subtitle", '') ?: $c['hero_subtitle'];
        return $c;
    }

    // ════════════════════════════════════════════════════════
    // DYNAMIC XML SITEMAP & ROBOTS.TXT
    // ════════════════════════════════════════════════════════

    public function sitemapXml(): void {
        header('Content-Type: application/xml; charset=utf-8');

        $baseUrl = rtrim(site_url(), '/');
        $now = date('Y-m-d');

        $urls = [
            ['loc' => $baseUrl . '/', 'lastmod' => $now, 'changefreq' => 'daily', 'priority' => '1.0'],
            ['loc' => $baseUrl . '/solutions', 'lastmod' => $now, 'changefreq' => 'weekly', 'priority' => '0.9'],
            ['loc' => $baseUrl . '/solutions/jewellery-retail', 'lastmod' => $now, 'changefreq' => 'weekly', 'priority' => '0.9'],
            ['loc' => $baseUrl . '/solutions/jewellery-wholesale', 'lastmod' => $now, 'changefreq' => 'weekly', 'priority' => '0.9'],
            ['loc' => $baseUrl . '/solutions/jewellery-manufacturing', 'lastmod' => $now, 'changefreq' => 'weekly', 'priority' => '0.9'],
            ['loc' => $baseUrl . '/services', 'lastmod' => $now, 'changefreq' => 'weekly', 'priority' => '0.9'],
            ['loc' => $baseUrl . '/features', 'lastmod' => $now, 'changefreq' => 'weekly', 'priority' => '0.9'],
            ['loc' => $baseUrl . '/features/pos-inventory', 'lastmod' => $now, 'changefreq' => 'weekly', 'priority' => '0.8'],
            ['loc' => $baseUrl . '/features/manufacturing-jobwork', 'lastmod' => $now, 'changefreq' => 'weekly', 'priority' => '0.8'],
            ['loc' => $baseUrl . '/features/accounting-gst', 'lastmod' => $now, 'changefreq' => 'weekly', 'priority' => '0.8'],
            ['loc' => $baseUrl . '/features/gold-diamond-management', 'lastmod' => $now, 'changefreq' => 'weekly', 'priority' => '0.8'],
            ['loc' => $baseUrl . '/features/crm-rfid-barcode', 'lastmod' => $now, 'changefreq' => 'weekly', 'priority' => '0.8'],
        ];

        foreach ($this->getCountrySeoList() as $cItem) {
            $urls[] = ['loc' => $baseUrl . '/' . ltrim($cItem['code'], '/'), 'lastmod' => $now, 'changefreq' => 'weekly', 'priority' => '0.9'];
        }

        $urls = array_merge($urls, [
            ['loc' => $baseUrl . '/industries', 'lastmod' => $now, 'changefreq' => 'weekly', 'priority' => '0.8'],
            ['loc' => $baseUrl . '/integrations', 'lastmod' => $now, 'changefreq' => 'weekly', 'priority' => '0.8'],
            ['loc' => $baseUrl . '/about', 'lastmod' => $now, 'changefreq' => 'monthly', 'priority' => '0.7'],
            ['loc' => $baseUrl . '/contact', 'lastmod' => $now, 'changefreq' => 'monthly', 'priority' => '0.7'],
            ['loc' => $baseUrl . '/request-demo', 'lastmod' => $now, 'changefreq' => 'weekly', 'priority' => '0.9'],
            ['loc' => $baseUrl . '/blog', 'lastmod' => $now, 'changefreq' => 'daily', 'priority' => '0.8'],
        ]);

        // 1. Dynamic Pages
        try {
            $pages = $this->db->fetchAll("SELECT slug, updated_at FROM pages WHERE deleted_at IS NULL AND status = 'published'");
            foreach ($pages as $p) {
                $cleanSlug = ltrim($p['slug'] ?? '', '/');
                if ($cleanSlug !== '' && $cleanSlug !== '#') {
                    $urls[] = [
                        'loc' => $baseUrl . '/' . $cleanSlug,
                        'lastmod' => !empty($p['updated_at']) ? date('Y-m-d', strtotime($p['updated_at'])) : $now,
                        'changefreq' => setting('sitemap_changefreq', 'weekly'),
                        'priority' => setting('sitemap_priority', '0.8'),
                    ];
                }
            }
        } catch (\Throwable $e) {}

        // 2. Published Blog Posts
        try {
            $blogs = $this->db->fetchAll("SELECT slug, updated_at, published_at FROM blog_posts WHERE status = 'published'");
            foreach ($blogs as $b) {
                $urls[] = [
                    'loc' => $baseUrl . '/blog/' . ltrim($b['slug'], '/'),
                    'lastmod' => !empty($b['updated_at']) ? date('Y-m-d', strtotime($b['updated_at'])) : (!empty($b['published_at']) ? date('Y-m-d', strtotime($b['published_at'])) : $now),
                    'changefreq' => 'weekly',
                    'priority' => '0.7',
                ];
            }
        } catch (\Throwable $e) {}

        echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance" xsi:schemaLocation="http://www.sitemaps.org/schemas/sitemap/0.9 http://www.sitemaps.org/schemas/sitemap/0.9/sitemap.xsd">' . "\n";
        
        $added = [];
        foreach ($urls as $u) {
            if (isset($added[$u['loc']])) continue;
            $added[$u['loc']] = true;
            echo "  <url>\n";
            echo "    <loc>" . htmlspecialchars($u['loc'], ENT_XML1, 'UTF-8') . "</loc>\n";
            echo "    <lastmod>" . $u['lastmod'] . "</lastmod>\n";
            echo "    <changefreq>" . $u['changefreq'] . "</changefreq>\n";
            echo "    <priority>" . $u['priority'] . "</priority>\n";
            echo "  </url>\n";
        }
        echo '</urlset>';
        exit;
    }

    public function robotsTxt(): void {
        header('Content-Type: text/plain; charset=utf-8');
        $default = "User-agent: *\nAllow: /\nDisallow: /admin/\nDisallow: /storage/\nDisallow: /app/\nDisallow: /config/\nDisallow: /routes/\nDisallow: /database/\n\nSitemap: " . site_url('sitemap.xml');
        $content = setting('robots_txt_content', $default);
        if (strpos($content, '{SITEMAP_URL}') !== false) {
            $content = str_replace('{SITEMAP_URL}', site_url('sitemap.xml'), $content);
        }
        echo $content;
        exit;
    }
}
