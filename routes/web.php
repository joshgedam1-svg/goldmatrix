<?php
use App\Controllers\FrontendController;

/** @var App\Services\Router $router */

// Public Website Homepage
$router->get('/', [FrontendController::class, 'home']);

// ── SOLUTIONS ──
$router->get('/solutions',                         [FrontendController::class, 'solutionsIndex']);
$router->get('/solutions/jewellery-retail',        [FrontendController::class, 'solutionRetail']);
$router->get('/solutions/jewellery-wholesale',     [FrontendController::class, 'solutionWholesale']);
$router->get('/solutions/jewellery-manufacturing', [FrontendController::class, 'solutionManufacturing']);

// ── FEATURES ──
$router->get('/features',                          [FrontendController::class, 'features']);
$router->get('/feature',                           function() { redirect('/features', 301); });
$router->get('/features/{slug}',                   [FrontendController::class, 'featureModule']);
$router->get('/features/pos-inventory',            [FrontendController::class, 'featurePosInventory']);
$router->get('/features/manufacturing-jobwork',    [FrontendController::class, 'featureManufacturingJobwork']);
$router->get('/features/accounting-gst',           [FrontendController::class, 'featureAccountingGst']);
$router->get('/features/gold-diamond-management',  [FrontendController::class, 'featureGoldDiamond']);
$router->get('/features/crm-rfid-barcode',         [FrontendController::class, 'featureCrmRfid']);

// ── INDUSTRIES ──
$router->get('/industries',                        [FrontendController::class, 'industries']);
$router->get('/industries/jewellery-business',     function() { redirect('/industries', 301); });

// ── INTEGRATIONS ──
$router->get('/integrations',                      [FrontendController::class, 'integrations']);

// ── REQUEST DEMO ──
$router->get('/request-demo',                      [FrontendController::class, 'requestDemo']);

// ── Legacy Service Pages (keep for backwards compat) ──
$router->get('/services',          [FrontendController::class, 'servicesIndex']);
$router->get('/services/{slug}',   [FrontendController::class, 'serviceDetail']);

// ── Key Website Pages ──
$router->get('/why-us',                [FrontendController::class, 'whyUs']);
$router->get('/why-choose-us',         function() { redirect('/why-us', 301); });
$router->get('/why-choose-goldmatrix', function() { redirect('/why-us', 301); });

$router->get('/testimonials',          [FrontendController::class, 'testimonials']);
$router->get('/reviews',               function() { redirect('/testimonials', 301); });
$router->get('/customer-reviews',      function() { redirect('/testimonials', 301); });

$router->get('/about',    [FrontendController::class, 'about']);
$router->get('/about-us', function() { redirect('/about', 301); });

$router->get('/contact',    [FrontendController::class, 'contact']);
$router->get('/contact-us', function() { redirect('/contact', 301); });

$router->get('/terms',                 [FrontendController::class, 'terms']);
$router->get('/terms-and-conditions',  function() { redirect('/terms', 301); });
$router->get('/terms-of-service',      function() { redirect('/terms', 301); });

$router->get('/privacy',               [FrontendController::class, 'privacy']);
$router->get('/privacy-policy',        function() { redirect('/privacy', 301); });

// ── Blog Routes ──
$router->get('/blog',                    [FrontendController::class, 'blogIndex']);
$router->get('/blog/category/{slug}',    [FrontendController::class, 'blogCategory']);
$router->get('/blog/{slug}',             [FrontendController::class, 'blogPost']);

// ── API Endpoints ──
$router->post('/api/contact-lead',  [FrontendController::class, 'submitLead']);
$router->post('/api/demo-request',  [FrontendController::class, 'submitDemo']);

// ── Country-Specific SEO Landing Pages ──
$router->get('/ae',                           [FrontendController::class, 'countryAe']);
$router->get('/ae/jewellery-erp-software',    function() { redirect('/ae', 301); });
$router->get('/in',                           [FrontendController::class, 'countryIn']);
$router->get('/uk',                           [FrontendController::class, 'countryUk']);
$router->get('/sa',                           [FrontendController::class, 'countrySa']);

// ── SEO & Robots ──
$router->get('/sitemap.xml',        [FrontendController::class, 'sitemapXml']);
$router->get('/robots.txt',         [FrontendController::class, 'robotsTxt']);

// ── Dynamic Country SEO Pages (/qa, /kw, /bh, /om, etc.) ──
$router->get('/{countryCode}',      [FrontendController::class, 'countryDynamic']);

