<?php

$csxHero = [
    'eyebrow' => 'Case studies',
    'title'   => 'Our Work',
    'lead'    => 'Innovate and grow with Creative Converge. Explore the websites, apps and brands we have designed and built for businesses across the US.',
];


$csxCases = [
    [
        'title'    => 'Magnolia Title',
        'category' => 'Website redesign',
        'summary'  => "A website redesign that brings Magnolia Title's title services, its Arkansas and Florida locations and its team together under one brand presence.",
        'services' => ['Website redesign', 'UI/UX design', 'Web development'],
        'image'    => '/assets/img/magnolia_after.jpg',   /* naye Magnolia Title website ka lamba screenshot (list box + preview) */
        'logo'     => '/assets/img/magnolia-logo.png',
        'mockup'   => '',
        'accent'   => '#12907C',
        'link'     => 'https://dev-staging.live/test_link/magnolia',
        /* ----- detail page ----- */
        'slug'      => 'magnolia-title',
        'headline'  => 'Bringing Its Real Estate Services and Locations Into Focus',
        'client'    => 'Magnolia Title',
        'industry'  => 'Title & Escrow / Real Estate',
        'project'   => 'Website Redesign',
        'agency'    => 'Creative Converge',
        'deliverables' => ['Website Redesign'],
        'modules_title' => 'Pages we designed',
        'modules'   => ['Homepage', 'Locations', 'About Us', 'Closing Solutions', 'Contact'],
        /* Bade numbers (sirf sachi baatein — content se) */
        'highlights' => [
            ['value' => '2', 'label' => 'States served — Arkansas and Florida'],
            ['value' => '5', 'label' => 'Core pages designed and built'],
            ['value' => '3', 'label' => 'Business areas brought together: services, offices and people'],
        ],
        /* BEFORE / AFTER — purani aur nayi website ke screenshots. Dono hon to slider dikhta hai */
        'compare'   => [
            'title'  => 'From old site to a <span>new brand presence.</span>',
            'text'   => 'Drag the handle to see how the Magnolia Title website changed with the redesign.',
            'before' => '/assets/img/magnolia_before.png',
            'after'  => '/assets/img/magnolia_after.jpg',
            /* "What changed" — before vs after (zaroorat ho to text badal dein) */
            'changes' => [
                ['before' => "Centred on the company's main office", 'after' => 'Separate Arkansas and Florida listings with pages for each local title team'],
                ['before' => 'No clear way to find the local team', 'after' => 'Visitors go straight to the office serving their area'],
                ['before' => 'Closing options easy to miss', 'after' => 'Mobile and remote online closing given clear visibility'],
                ['before' => 'Company, team and contact details spread out', 'after' => 'Dedicated About Us and Contact pages with a direct inquiry form'],
            ],
        ],
        'story'     => [
            [
                'type'    => 'text',
                'heading' => 'Understanding the Business',
                'text'    => "Magnolia Title works with buyers, sellers, lenders, and real estate professionals across Arkansas and Florida. Its work covers residential and commercial real estate transactions, supported by a team of escrow professionals with industry experience. Alongside its title services, the company offers mobile closing options, remote online closing, and a secure client portal through Qualia Connect.\n\nWith several local title teams operating across two states, the website needed to represent more than just the company's main office. It also needed to give visitors a clear way to find their local team and learn about the services available.",
            ],
            [
                'type'    => 'text',
                'heading' => 'Planning the Website Around Its Services and Locations',
                'text'    => "At Creative Converge, our team approached the redesign by looking at how Magnolia Title operates and the information its different audiences need. The website brings together three important parts of the business: its title services, its local offices, and the people behind each transaction.\n\nWe gave these areas their own place in the website structure, making it easier for visitors to move between company information, location details, and contact options.",
            ],
            ['type' => 'compare'],   /* before/after slider yahan aata hai */
            [
                'type'    => 'cards',
                'heading' => 'Design & Development',
                'items'   => [
                    ['title' => 'Homepage',          'text' => "We used the homepage to introduce Magnolia Title's work across Arkansas and Florida. The main sections highlight its title services, mobile closing options, and solutions for real estate professionals, giving visitors a clear starting point."],
                    ['title' => 'Locations',         'text' => 'Magnolia Title serves several communities across two states. We organized the location section into separate Arkansas and Florida listings, with individual pages for its local title teams. This gives visitors a direct way to find the office serving their area.'],
                    ['title' => 'About Us',          'text' => "The About Us page introduces the company's founder, Laurie Cooper, and its team of escrow professionals. We also included its approach to working with real estate agents, lenders, and other professionals involved in residential and commercial transactions."],
                    ['title' => 'Closing Solutions', 'text' => "Mobile closing and remote online closing are important parts of Magnolia Title's service offering. We gave these options visibility within the website so visitors can learn about the different ways the company supports real estate transactions."],
                    ['title' => 'Contact',           'text' => 'We included a dedicated contact page with a simple inquiry form, allowing visitors to send their questions directly to the team.'],
                ],
            ],
            [
                'type'    => 'text',
                'heading' => 'The Final Website',
                'text'    => "The redesigned website brings Magnolia Title's different locations and services under one brand presence. From the homepage to individual location pages, visitors can learn about the company, explore its closing solutions, and find the right team to contact.\n\nThe website also gives Magnolia Title a consistent way to present its business across Arkansas and Florida.",
            ],
            [
                'type'    => 'list',
                'heading' => 'The Outcome',
                'text'    => 'The completed redesign gives Magnolia Title a website that reflects the way its business operates, with:',
                'items'   => [
                    'Separate location listings for its Arkansas and Florida teams.',
                    'Dedicated space for company information and its escrow professionals.',
                    'Clear visibility for mobile and remote online closing options.',
                    'A direct contact form for visitor inquiries.',
                    'A consistent presentation of the company across its service locations.',
                ],
            ],
            [
                'type'    => 'closing',
                'heading' => 'Closing',
                'text'    => 'With teams serving clients across two states, Magnolia Title has plenty of local connections behind its name. The redesigned website brings those locations, services, and people together in one place.',
            ],
        ],
        'live'      => 'https://dev-staging.live/test_link/magnolia_title/',
    ],
    [
        'title'    => 'Lazy River Rentals',
        'category' => 'Website redesign',
        'summary'  => 'Lazy River Rentals has hosted families on the Jersey Shore for decades. We rebuilt its website from scratch so the site could finally match the size of the business.',
        'services' => ['Custom design', 'UI/UX', 'Development'],
        'image'    => '/assets/img/lazy_after.jpg',   /* naye Lazy River website ka lamba screenshot (list box + preview) */
        'logo'     => '/assets/img/lazy-river-logo.png',
        'mockup'   => '',
        'accent'   => '#1C86B0',   /* samandar wala neela */
        'link'     => '',
        /* ----- detail page ----- */
        'slug'      => 'lazy-river-rentals',
        'headline'  => 'A Jersey Shore Rental Business, Rebuilt From the Ground Up',
        'client'    => 'Lazy River Rentals',
        'industry'  => 'Vacation Rentals — Seaside Heights, NJ',
        'project'   => 'Website Redesign & Development',
        'agency'    => 'Creative Converge',
        'deliverables' => ['Website Redesign & Development'],
        'tech'      => ['WordPress'],
        'modules_title' => 'Pages we designed',
        'modules'   => ['Homepage', 'Rentals Page', 'Property Pages', 'Seasonal Rentals', 'Contact'],
        'highlights' => [
            ['value' => '1996', 'label' => 'Hosting guests on the Jersey Shore since'],
            ['value' => '5',    'label' => 'Locations across the business'],
            ['value' => '3',    'label' => 'Ways to browse rentals: category, location and bedrooms'],
            ['value' => '8',    'label' => 'Items in a simpler main menu'],
        ],
        'compare'   => [
            'title'  => 'From an outgrown site to a <span>full rebuild.</span>',
            'text'   => 'Drag the handle to see how the Lazy River Rentals website changed with the rebuild.',
            'before' => '/assets/img/lazy_before.png',
            'after'  => '/assets/img/lazy_after.jpg',
            'changes' => [
                ['before' => 'Hard to find the right property among so many', 'after' => 'Browse rentals by category, location or number of bedrooms'],
                ['before' => 'Services competing with rentals for attention', 'after' => 'Concierge, travel insurance and property management on their own pages'],
                ['before' => 'Winter stays easy to miss', 'after' => 'Winter monthly rentals featured alongside summer stays'],
                ['before' => 'Contact details had to be looked for', 'after' => 'Phone number and email in the header on every page'],
            ],
        ],
        'story'     => [
            [
                'type'    => 'text',
                'heading' => 'The Challenge: A Business That Outgrew Its Online Presence',
                'text'    => "Lazy River started in 1996. Its rentals range from one-bedroom suites to six-bedroom shorefront villas, and it now manages 40+ properties spread across five locations. The company also offers summer and winter weekly or monthly rentals, pet-friendly homes, spring rentals for adults, and vacation clubs in Las Vegas and Orlando. Alongside these, it offers a beach tour guide, property management, travel insurance, and employment support for people with special needs.\n\nThat is a lot for one website to explain. With several services to showcase, the website needed a clearer way to present everything Lazy River Rentals offers. Guests also needed an easier way to find the right property based on their preferred season and type of stay, while still experiencing the personal touch of a family-owned business. Since the previous website could no longer meet these needs, Lazy River approached us for a complete website rebuild.",
            ],
            [
                'type'    => 'text',
                'heading' => 'Our Approach: Start With How Guests Search',
                'text'    => "With so many properties to choose from, guests needed an easy way to find one that suited their stay. We made that possible by giving them three ways to browse rentals on the homepage: by category, location, or number of bedrooms.\n\nWe also kept the main menu simple, with eight items, and moved services like concierge and property management to their own pages so guests can focus on finding the right rental.",
            ],
            ['type' => 'compare'],   /* before/after slider yahan aata hai */
            [
                'type'    => 'cards',
                'heading' => 'Design & Development',
                'items'   => [
                    ['thumb' => 'home', 'title' => 'Homepage',         'text' => "The homepage brings Lazy River's rental properties front and center. We also included the company video, the Lazy River Experience section, and guest reviews to give visitors a better idea of the business."],
                    ['thumb' => 'list', 'title' => 'Rentals Page',     'text' => 'We added location filters to help guests narrow down the available properties. Amenity icons show details like beach distance, waterpark access, pool, outdoor shower, BBQ, and air conditioning. Each property also has its own page with more details.'],
                    ['thumb' => 'features', 'title' => 'Seasonal Rentals', 'text' => 'Winter monthly rentals are featured on the homepage and property listings, making this option easy for guests to find alongside summer stays.'],
                    ['thumb' => 'form', 'title' => 'Contact',          'text' => 'We placed the phone number and email in the header across the website, so guests can contact Lazy River without having to search for the details.'],
                    ['thumb' => 'devices', 'title' => 'Development',      'text' => 'We built the website from scratch. The setup also allows the Lazy River team to update property listings and website content themselves. The website is designed to work on desktop, tablet, and mobile.'],
                ],
            ],
            [
                'type'    => 'text',
                'heading' => 'The Final Website',
                'text'    => "The new website brings all of Lazy River's rental properties and services together in one place.\n\nWe kept the design in line with the company's beachside setting and made sure guests could browse the properties without having to work through a long list of listings.",
            ],
            [
                'type'    => 'list',
                'heading' => 'The Outcome',
                'text'    => 'The new website gives Lazy River a better way to manage and present its rental business:',
                'items'   => [
                    'All 42+ properties are organized by category, location, and bedroom count.',
                    'Guests can see property amenities and seasonal rental options before opening a listing.',
                    'Concierge, travel insurance, and property management have their own dedicated pages.',
                    'The WordPress website allows the team to update property details and listings as needed.',
                ],
            ],
            [
                'type'    => 'closing',
                'heading' => 'Closing',
                'text'    => 'The rebuild gave Lazy River a fresh start online, with a website that better represents the business today and can keep up as it continues to grow.',
            ],
        ],
        'live'      => 'https://lazyriverrentals.com/',
    ],
 [
        'title'    => 'Promising Angels',
        'category' => 'Website redesign',
        'summary'  => 'Promising Angels needed a website that better represented its business. We delivered a complete redesign within three weeks, replacing a slow, cluttered site with a cleaner, more professional experience.',
        'services' => ['UI/UX Design', 'Website Redesign', 'Web Development', 'Responsive Design', 'Performance Optimization'],
        'image'    => '/assets/img/promisingangels-before.png',   
        'logo'     => '/assets/img/promisingangels-logo.png',   /* jaise '/assets/img/promising-angels-logo.png' */
        'mockup'   => '',
        'accent'   => '#12907C',   /* brand ka rang ho to yahan likh dein */
        'link'     => '',
        /* ----- detail page ----- */
        'slug'      => 'promising-angels',
        'headline'  => 'From a Cluttered Website to a More Intuitive Digital Experience',
        'client'    => 'Promising Angels',
        'project'   => 'Complete Website Redesign',
        'agency'    => 'Creative Converge',
        'deliverables' => ['Complete Website Redesign'],
        'modules_title' => 'What we did',
        'modules'   => ['Reworked the user interface', 'Simplified the website structure', 'Addressed performance issues', 'Consistent responsive experience', 'Refined the overall experience'],
        'highlights' => [
            ['value' => '3', 'label' => 'Weeks to deliver the complete redesign'],
            ['value' => '6', 'label' => 'Main issues in the old website we worked on'],
            ['value' => '3', 'label' => 'Device types supported: desktop, tablet and mobile'],
        ],
        'compare'   => [
            'title'  => 'From a cluttered site to a <span>clearer experience.</span>',
            'text'   => 'Drag the handle to see how the Promising Angels website changed with the redesign.',
            'before' => '/assets/img/promisingangels-after.jpg',   /* purani website ka screenshot */
            'after'  => '/assets/img/promisingangels-before.png',    /* nayi website ka screenshot */
            'changes' => [
                ['before' => 'Poor performance: slow loading broke the browsing flow',      'after' => 'A more efficient build focused on a smoother browsing experience'],
                ['before' => 'Cluttered interface with crowded, inconsistent sections',     'after' => 'Cleaner, more organized layouts with consistent spacing and typography'],
                ['before' => 'Weak information hierarchy',                                  'after' => 'Clearer content hierarchy and navigation structure'],
                ['before' => 'Outdated visual presentation',                                'after' => 'A modern design with a consistent visual language'],
                ['before' => 'Unnecessary effort for visitors throughout the journey',      'after' => 'A more polished, user-focused browsing experience'],
                ['before' => 'A first impression that lacked polish and trust',             'after' => 'A more professional and organized online presence'],
            ],
        ],
        'story'     => [
            [
                'type'    => 'text',
                'heading' => 'Project Snapshot',
                'text'    => "Promising Angels needed a website that better represented its business and gave visitors a smoother way to explore its online presence. The existing website had become a barrier rather than an asset, with slow loading, cluttered layouts and an inconsistent user experience.\n\nCreative Converge carried out a complete redesign, reworking the website's structure, interface, and overall browsing experience. The objective was to replace the existing friction with a cleaner, more accessible, and professionally presented website delivered within three weeks.",
            ],
            [
                'type'    => 'text',
                'heading' => 'The Challenge: The Website Was Getting in the Way of the Experience',
                'text'    => "The previous website had several issues that affected both its presentation and usability. Its interface lacked visual clarity, important information was not presented through a well-defined hierarchy, and visitors had to navigate an experience that felt unnecessarily complicated.\n\nThe performance issues added another layer of friction. Slow loading made browsing less convenient, while the outdated presentation did little to establish the level of confidence a professional business website should inspire.\n\nThe problem wasn't simply that the website looked dated. Its design, performance, and structure were collectively weakening the overall digital experience.",
            ],
            ['type' => 'compare'],  
            [
                'type'    => 'text',
                'heading' => 'The Strategy: A Rebuild, Not a Cosmetic Refresh',
                'text'    => "Instead of making isolated design adjustments, we reconsidered how the website should look, feel, and function as a complete experience. Our approach centered on three priorities: simplifying the interface, creating a more logical content structure, and improving the website's technical performance.\n\nEvery design and development decision was made with the same question in mind: how can we make this website easier to use while presenting the business more professionally?",
            ],
            [
                'type'    => 'cards',
                'heading' => 'What We Did',
                'items'   => [
                    ['thumb' => 'home',     'title' => 'Reworked the User Interface',         'text' => "We moved away from the cluttered presentation of the original website and introduced a cleaner design direction. Layouts were reorganized, visual elements were brought into better alignment, and spacing and typography were treated more consistently.\n\nThe result was a more structured interface where visitors could focus on the content instead of navigating around unnecessary visual distractions."],
                    ['thumb' => 'list',     'title' => 'Simplified the Website Structure',    'text' => "A better-looking interface would not solve the underlying navigation problems on its own. We also worked on organizing the website's content and page structure to create a more logical browsing experience.\n\nThe redesigned layouts gave information a clearer place, helping visitors move through the website with less friction."],
                    ['thumb' => 'features', 'title' => 'Addressed Performance Issues',        'text' => "The previous website's slow loading experience was one of the key concerns behind the redesign. We approached development with performance in mind, focusing on a more efficient website implementation and reducing unnecessary complexity.\n\nThis work was intended to make the website feel more responsive and provide a smoother browsing experience."],
                    ['thumb' => 'devices',  'title' => 'Developed a Consistent Responsive Experience', 'text' => "The redesign also considered how the website would appear across different devices. We adapted the layouts and interface elements to support desktop, tablet, and mobile browsing.\n\nRather than treating mobile responsiveness as an afterthought, we incorporated it into the overall design and development process."],
                    ['thumb' => 'form',     'title' => 'Refined the Overall Website Experience', 'text' => "Once the redesigned website was implemented, we reviewed the key layouts, navigation, and responsive presentation to identify inconsistencies and make final refinements.\n\nThis final stage brought the design and development work together into a more cohesive digital experience."],
                ],
            ],
            [
                'type'    => 'list',
                'heading' => 'The Outcome',
                'text'    => "A website that works harder for the brand.\n\nThe completed redesign gave Promising Angels a more professional and organized online presence. The transformation addressed the major limitations of the previous website and established a better foundation for how visitors interact with the brand.",
                'items'   => [
                    'Replaced the outdated interface with a modern website design.',
                    'Transformed cluttered layouts into a cleaner, more organized presentation.',
                    'Improved the overall content hierarchy and navigation structure.',
                    "Addressed the website's performance-related limitations.",
                    'Created a responsive experience across desktop, tablet, and mobile.',
                    'Established a more consistent visual language throughout the website.',
                    'Delivered a more polished and user-focused browsing experience.',
                ],
            ],
            [
                'type'    => 'closing',
                'heading' => 'Closing',
                'text'    => 'The project was completed within three weeks, taking Promising Angels from an outdated digital experience to a redesigned website built around clarity, usability and professional presentation.',
            ],
        ],
        'live'      => 'https://promisingangels.com/', 
    ],

];

/* ---------- 3. Brands (logo strip) ---------- */
$csxBrandsTitle = 'Awards & <span>Recognitions</span>';
$csxBrands = [
    ['2024/07/car1.png', 'Brand Name logo'],
    ['2024/07/2.png',    'Interior Academia Design logo'],
    ['2024/07/car4.png', 'Design Studio logo'],
    ['2024/07/car3.png', 'Harrison Design Studio logo'],
    ['2024/07/car5.png', 'Handcrafted Studio logo'],
];

/* ---------- 4. Clientele (testimonials) ----------
   photo: '' = naam ka pehla harf dikhta hai */
$csxReviewsTitle = 'Our <span>clientele</span>';
$csxReviews = [
    ['name' => 'Julie', 'photo' => '/assets/img/Testimonial-Jacomien-Nel.jpg', 'text' => 'Fantastic design and smooth functionality! The team captured our brand perfectly. Highly recommend for professional results.'],
    ['name' => 'Chris', 'photo' => '/assets/img/Julie.jpg', 'text' => 'The team was patient and professional. Our e-commerce platform is seamless, and sales have already improved!'],
    ['name' => 'Allan', 'photo' => '/assets/img/Shawn.jpg', 'text' => 'Quick, responsive, and delivered on time. Our new website is clean, user-friendly and mobile-optimized. Excellent service!'],
];

/* ---------- 5. CTA + form ---------- */
$csxCta = [
    'eyebrow' => "Let's get in touch",
    'title'   => 'Ready to build the <span>right product</span> for your business?',
    'lead'    => 'Book a free consultation. Tell us about your idea and our team will get back to you within one business day.',
    'phone'   => ['(855) 677-4898', 'tel:+18556774898'],
    'email'   => '',   /* e.g. 'hello@yourdomain.com' — khaali ho to nahi dikhta */
];
$csxFormAction = 'email.php';   /* aapka form handler (consult form wala) */

/* ---------- URLs ---------- */
$uploads = $uploads ?? 'https://creativeconverge.com/mockups/creativemock/wp-content/uploads/';
$siteUrl = $siteUrl ?? '';   /* khaali = khud detect (localhost aur live dono) */

/* ================= Neeche kuch badalne ki zaroorat nahi ================= */

if (!function_exists('cvg_csx_e')) {
    function cvg_csx_e($s)
    {
        return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');
    }
}
if ($siteUrl === '') {
    $csxRoot  = is_dir(dirname(__DIR__) . '/assets') ? dirname(__DIR__) : __DIR__;
    $docRoot  = isset($_SERVER['DOCUMENT_ROOT']) ? realpath($_SERVER['DOCUMENT_ROOT']) : false;
    $rootReal = realpath($csxRoot);
    $n = function ($p) {
        return str_replace('\\', '/', $p);
    };
    $sub = ($docRoot && $rootReal && strpos($n($rootReal), $n($docRoot)) === 0) ? substr($n($rootReal), strlen($n($docRoot))) : '';
    $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'] ?? '';
    $siteUrl = ($host !== '' ? $scheme . '://' . $host : '') . rtrim($sub, '/') . '/';
}
$csxImg = function ($p) use ($uploads, $siteUrl) {
    $p = trim(str_replace('\\', '/', (string) $p));
    if ($p === '' || preg_match('~^(https?:)?//~i', $p)) return $p;
    if (preg_match('~^/?assets/~i', $p)) return rtrim($siteUrl, '/') . '/' . ltrim($p, '/');
    return rtrim($uploads, '/') . '/' . ltrim($p, '/');
};
/* "Our Work" + span for the last letter dot */
$csxArrow = '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M7 17L17 7M8 7h9v9"/></svg>';
$csxPhoneIco = '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2"/></svg>';
$csxMailIco  = '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 6h16v12H4z"/><path d="M4 7l8 6 8-6"/></svg>';
$csxQuote = '<svg class="cvg-csx-q" viewBox="0 0 48 36" aria-hidden="true"><path d="M0 36V20C0 9 6 2 18 0l2 5c-7 2-10 6-10 12h8v19H0zm28 0V20C28 9 34 2 46 0l2 5c-7 2-10 6-10 12h8v19H28z"/></svg>';
/* allow only <span> in the small HTML titles */
$csxTitle = function ($s) {
    return strip_tags((string) $s, '<span>');
};
/* Project slug + detail page link (?project=slug) */
$csxSlugOf = function ($c) {
    $s = trim((string) ($c['slug'] ?? ''));
    if ($s === '') $s = trim(preg_replace('~[^a-z0-9]+~', '-', strtolower((string) ($c['title'] ?? ''))), '-');
    return strtolower($s);
};
$csxDetailUrl = function ($c) use ($csxSlugOf) {
    return '?project=' . rawurlencode($csxSlugOf($c));
};
$csxCases = array_values($csxCases);
$csxWant = isset($_GET['project']) ? strtolower(trim((string) $_GET['project'])) : '';
$csxProject = null;
$csxProjectIndex = -1;
if ($csxWant !== '') {
    foreach ($csxCases as $k => $c) {
        if ($csxSlugOf($c) === $csxWant) { $csxProject = $c; $csxProjectIndex = $k; break; }
    }
    if (!$csxProject && !headers_sent()) http_response_code(404);
}
?>


<?php include __DIR__ . '/../includes/header.php'; ?>
<link rel="stylesheet" href="<?= cvg_url('assets/css/header.css') ?>">
<?php if ($csxProject): ?>
<title><?= cvg_csx_e($csxProject['title']) ?> Case Study | Creative Converge</title>
<meta name="description" content="<?= cvg_csx_e(function_exists('mb_substr') ? mb_substr(trim((string) ($csxProject['summary'] ?? '')), 0, 158) : substr(trim((string) ($csxProject['summary'] ?? '')), 0, 158)) ?>">
<?php else: ?>
<title>Our Case Studies | Web Design & Digital Marketing Success Stories</title>
<meta name="description" content="Explore Creative Converge case studies showcasing successful web design, website development and digital marketing projects that help businesses grow.">
<?php endif; ?>
<main class="cvg-csx" id="cvg-case-study-page">
<?php if ($csxProject): ?>
    <?php include __DIR__ . '/../includes/case-study-detail.php'; ?>
<?php else: ?>
    <?php if ($csxWant !== ''): ?>
        <div class="cvg-csx-notfound" role="status">Sorry, we couldn't find that project. Here are all our case studies.</div>
    <?php endif; ?>
    <!-- ================= 1. BANNER ================= -->
    <section class="cvg-csx-hero">
        <div class="cvg-csx-hero-grid" aria-hidden="true"></div>
        <div class="cvg-csx-hero-word" aria-hidden="true">Work</div>
        <div class="cvg-csx-wrap cvg-csx-hero-inner">
            <nav class="cvg-csx-crumbs" aria-label="Breadcrumb">
                <a href="<?= cvg_csx_e($siteUrl) ?>">Home</a><span aria-hidden="true">/</span><span aria-current="page"><?= cvg_csx_e($csxHero['eyebrow']) ?></span>
            </nav>
            <p class="cvg-csx-eyebrow cvg-csx-light"><?= cvg_csx_e($csxHero['eyebrow']) ?></p>
            <h1 class="cvg-csx-hero-title"><?= cvg_csx_e($csxHero['title']) ?><span>.</span></h1>
            <p class="cvg-csx-hero-lead"><?= cvg_csx_e($csxHero['lead']) ?></p>
        </div>
    </section>

    <!-- ================= 2. CASE STUDIES ================= -->
    <section class="cvg-csx-list" id="cvg-csx-list" aria-label="Case studies">
        <div class="cvg-csx-wrap">
            <div class="cvg-csx-head cvg-csx-reveal">
                <div>
                    <p class="cvg-csx-eyebrow">Featured projects</p>
                    <h2 class="cvg-csx-h2">Work that <span class="cvg-csx-mint">speaks for itself.</span></h2>
                </div>
                <p class="cvg-csx-head-lead">Every project starts with a business goal. Here is a look at what we designed, built and launched for our clients.</p>
            </div>

            <div class="cvg-csx-stack">
                <?php $csxTotal = str_pad((string) count($csxCases), 2, '0', STR_PAD_LEFT);
                foreach ($csxCases as $i => $c):
                    if (empty($c['title'])) continue;
                    $img    = $csxImg($c['image'] ?? '');
                    $mock   = $csxImg($c['mockup'] ?? '');
                    $logo   = $csxImg($c['logo'] ?? '');
                    $big    = $img !== '' ? $img : $mock;
                    $num    = str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT);
                    $link   = trim($c['link'] ?? '');
                    $acc    = preg_match('/^#[0-9a-f]{3,8}$/i', $c['accent'] ?? '') ? $c['accent'] : '#00A884';
                ?>
                    <article class="cvg-csx-case<?= $i % 2 ? ' cvg-csx-case--flip' : '' ?> cvg-csx-reveal" style="--acc:<?= cvg_csx_e($acc) ?>;--i:<?= $i ?>">
                        <div class="cvg-csx-bigword" aria-hidden="true"><?= cvg_csx_e($c['title']) ?></div>

                        <div class="cvg-csx-info">
                            <div class="cvg-csx-brand">
                                <?php if ($logo !== ''): ?>
                                    <img src="<?= cvg_csx_e($logo) ?>" alt="<?= cvg_csx_e($c['title']) ?> logo" class="cvg-csx-logo-img" loading="lazy">
                                <?php else: ?>
                                    <span class="cvg-csx-word"><?= cvg_csx_e($c['title']) ?></span>
                                <?php endif; ?>
                                <span class="cvg-csx-word-sub"><?= cvg_csx_e($c['category'] ?? '') ?></span>
                            </div>

                            <div class="cvg-csx-detail">
                                <p class="cvg-csx-count"><strong><?= $num ?></strong> / <?= $csxTotal ?></p>
                                <h3 class="cvg-csx-title"><?= cvg_csx_e($c['title']) ?></h3>
                                <?php if (!empty($c['summary'])): ?><p class="cvg-csx-sum"><?= cvg_csx_e($c['summary']) ?></p><?php endif; ?>
                                <?php if (!empty($c['services'])): ?>
                                    <ul class="cvg-csx-chips" aria-label="Services">
                                        <?php foreach ($c['services'] as $sv): ?><li><?= cvg_csx_e($sv) ?></li><?php endforeach; ?>
                                    </ul>
                                <?php endif; ?>
                                <a href="<?= cvg_csx_e($csxDetailUrl($c)) ?>" class="cvg-csx-btn cvg-csx-btn--light" aria-label="View <?= cvg_csx_e($c['title']) ?> case study">View project <?= $csxArrow ?></a>
                            </div>

                        </div>

                        <a href="<?= cvg_csx_e($csxDetailUrl($c)) ?>" class="cvg-csx-stage" aria-label="<?= cvg_csx_e($c['title']) ?> case study" tabindex="-1">
                            <?php if ($mock !== ''): ?>
                                <img src="<?= cvg_csx_e($mock) ?>" alt="<?= cvg_csx_e($c['title']) ?> on tablet and phone" class="cvg-csx-mock cvg-csx-img" loading="lazy">
                            <?php else: ?>
                                <span class="cvg-csx-devices">
                                    <?php if ($img !== ''): ?>
                                    <span class="cvg-csx-tab"><span class="cvg-csx-screen"><img src="<?= cvg_csx_e($img) ?>" alt="<?= cvg_csx_e($c['title']) ?> — <?= cvg_csx_e($c['category'] ?? '') ?>" class="cvg-csx-img" loading="lazy"></span></span>
                                    <span class="cvg-csx-phone"><span class="cvg-csx-screen"><img src="<?= cvg_csx_e($img) ?>" alt="" loading="lazy"></span></span>
                                    <span class="cvg-csx-phone cvg-csx-phone--2"><span class="cvg-csx-screen"><img src="<?= cvg_csx_e($img) ?>" alt="" loading="lazy"></span></span>
                                    <?php else: /* screenshot nahi -> naam wali screen */ ?>
                                    <span class="cvg-csx-tab"><span class="cvg-csx-screen cvg-csx-screen--blank"><b><?= cvg_csx_e($c['title']) ?></b></span></span>
                                    <span class="cvg-csx-phone"><span class="cvg-csx-screen cvg-csx-screen--blank"><b><?= cvg_csx_e($c['title']) ?></b></span></span>
                                    <span class="cvg-csx-phone cvg-csx-phone--2"><span class="cvg-csx-screen cvg-csx-screen--blank"></span></span>
                                    <?php endif; ?>
                                </span>
                            <?php endif; ?>
                        </a>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

<?php endif; ?>

    <!-- ================= 3. BRANDS ================= -->
<?php
/* ============================================================
 * AWARDS / RECOGNITION SECTION
 * Har item: [image path, title, description]
 * ============================================================ */
$csxAwardsTitle = $csxAwardsTitle ?? 'Awards & Recognition';

$csxAwards = $csxAwards ?? [
       [
        'assets/img/awardlogo1.webp',
        'Custom Website Design',
        'Every website we design is built from scratch around your brand, your goals and your customers, never pulled from a ready-made template.',
    ],
    [
        'assets/img/awardlogo2.webp',
        'Mobile-First Development',
        'Our websites are built to look sharp, load fast and work smoothly on phones, tablets and desktops alike.',
    ],
    [
        'assets/img/awardlogo3.webp',
        'Brand & Logo Identity',
        'From logos to complete brand guidelines, we create visual identities that make your business instantly recognizable.',
    ],
    [
        'assets/img/awardlogo4.webp',
        'SEO-Ready Websites',
        'Clean code, fast pages and a proper site structure give every website we launch a strong starting point in search.',
    ],
    [
        'assets/img/awardlogo5.webp',
        'On-Time Delivery & Support',
        'We agree on clear milestones, deliver on schedule and stay available after launch for updates, fixes and improvements.',
    ],
];
?>
<?php if ($csxAwards): ?>
    <section class="cvg-csx-awards" aria-label="Awards and recognition">
        <div class="cvg-csx-wrap">
            <div class="cvg-csx-head cvg-csx-head--center cvg-csx-reveal">
                <p class="cvg-csx-eyebrow">Why Creative Converge</p>
                <h2 class="cvg-csx-h2"><?= $csxTitle($csxAwardsTitle) ?></h2>
            </div>

            <ul class="cvg-csx-awards-grid" role="list">
                <?php foreach ($csxAwards as $i => $a): ?>
                    <li class="cvg-csx-award cvg-csx-reveal" style="--d: <?= $i * 0.08 ?>s">
                        <div class="cvg-csx-award-badge" data-n="<?= str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) ?>">
                            <img src="<?= cvg_csx_e($csxImg($a[0])) ?>"
                                 alt="<?= cvg_csx_e($a[1]) ?> icon"
                                 loading="lazy" width="120" height="120"
                                 onerror="this.parentNode.classList.add('is-empty');this.remove();">
                        </div>
                        <h3 class="cvg-csx-award-title"><?= cvg_csx_e($a[1]) ?></h3>
                        <?php if (!empty($a[2])): ?>
                            <p class="cvg-csx-award-text"><?= cvg_csx_e($a[2]) ?></p>
                        <?php endif; ?>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </section>
<?php endif; ?>

<style>
/* ===== Awards / Why us — Creative Converge dark + mint theme ===== */
.cvg-csx .cvg-csx-awards {
    position: relative;
    padding: clamp(70px, 8vw, 110px) 0;
    background:
        radial-gradient(50% 60% at 50% 0%, rgba(0, 212, 163, .10) 0%, transparent 70%),
        var(--x-bg);
}
.cvg-csx .cvg-csx-awards .cvg-csx-head { margin-bottom: clamp(36px, 5vw, 56px) }

.cvg-csx .cvg-csx-awards-grid {
    list-style: none;
    margin: 0;
    padding: 0;
    display: grid;
    grid-template-columns: repeat(5, minmax(0, 1fr));
    gap: 18px;
}
.cvg-csx .cvg-csx-award {
    position: relative;
    display: flex;
    flex-direction: column;
    align-items: center;
    text-align: center;
    padding: 34px 20px 30px;
    border-radius: 22px;
    background: var(--x-surface);
    border: 1px solid var(--x-line);
    overflow: hidden;
    transition: border-color .4s, transform .5s var(--x-ease), box-shadow .5s;
}
/* mint line upar */
.cvg-csx .cvg-csx-award::before {
    content: "";
    position: absolute;
    left: 20%; right: 20%; top: 0;
    height: 3px;
    border-radius: 0 0 3px 3px;
    opacity: .5;
    transition: left .5s var(--x-ease), right .5s var(--x-ease), opacity .4s;
}
.cvg-csx .cvg-csx-award:hover {
    transform: translateY(-6px);
}
.cvg-csx .cvg-csx-award:hover::before { left: 0; right: 0; opacity: 1 }

/* chhota number kone mein */
.cvg-csx .cvg-csx-award-no {
    position: absolute;
    top: 14px; right: 18px;
    font-size: 13px;
    font-weight: 600;
    letter-spacing: .08em;
    color: var(--x-muted);
}

/* icon / badge gol plate mein */
.cvg-csx .cvg-csx-award-badge {
    position: relative;
    display: grid;
    place-items: center;
    width: 110px;
    height: 110px;
    margin-bottom: 24px;
    padding: 18px;
    border-radius: 50%;
    background: radial-gradient(circle at 50% 35%, rgba(0, 212, 163, .18) 0%, rgba(0, 212, 163, .04) 70%);
    border: 1px solid rgba(0, 212, 163, .3);
    box-shadow: 0 0 0 8px rgba(0, 212, 163, .04);
    transition: box-shadow .5s, transform .5s var(--x-ease);
}
.cvg-csx .cvg-csx-award-badge img {
    max-width: 100%;
    max-height: 100%;
    object-fit: contain;
    transition: transform .5s var(--x-ease);
}
.cvg-csx .cvg-csx-award:hover .cvg-csx-award-badge {
    box-shadow: 0 0 0 10px rgba(0, 212, 163, .08), 0 14px 40px rgba(0, 212, 163, .25);
}
.cvg-csx .cvg-csx-award:hover .cvg-csx-award-badge img { transform: scale(1.08) }
/* image na mile to number dikhta hai */
.cvg-csx .cvg-csx-award-badge.is-empty::after {
    content: attr(data-n);
    font-size: 34px;
    font-weight: 700;
    line-height: 1;
    color: transparent;
    -webkit-text-stroke: 1.5px var(--x-mint-l);
}

.cvg-csx .cvg-csx-award-title {
    margin: 0 0 12px;
    font-size: 17px;
    font-weight: 600;
    line-height: 1.35;
    color: var(--x-text);
    text-transform: none;
    min-height: 2.7em;           /* titles ek line par align rahen */
    display: flex;
    align-items: center;
}
.cvg-csx .cvg-csx-award-text {
    margin: 0;
    font-size: 14px;
    line-height: 1.7;
    color: var(--x-muted);
}

/* Tablet: 3 columns */
@media (max-width: 1100px) {
    .cvg-csx .cvg-csx-awards-grid { grid-template-columns: repeat(3, minmax(0, 1fr)) }
}
/* Small tablet: 2 columns */
@media (max-width: 760px) {
    .cvg-csx .cvg-csx-awards-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 14px }
    .cvg-csx .cvg-csx-award { padding: 28px 16px 24px }
    .cvg-csx .cvg-csx-award-badge { width: 90px; height: 90px; padding: 14px }
}
/* Mobile: 1 column */
@media (max-width: 480px) {
    .cvg-csx .cvg-csx-awards-grid { grid-template-columns: 1fr }
    .cvg-csx .cvg-csx-award-title { min-height: 0 }
}
@media (prefers-reduced-motion: reduce) {
    .cvg-csx .cvg-csx-award,
    .cvg-csx .cvg-csx-award::before,
    .cvg-csx .cvg-csx-award-badge,
    .cvg-csx .cvg-csx-award-badge img { transition: none }
}
</style>

    <!-- ================= 4. CLIENTELE ================= -->
    <?php if ($csxReviews): ?>
        <section class="cvg-csx-reviews" aria-labelledby="cvg-csx-rev-title">
            <div class="cvg-csx-wrap">
                <div class="cvg-csx-head cvg-csx-head--center cvg-csx-reveal">
                    <p class="cvg-csx-eyebrow cvg-csx-light">Testimonials</p>
                    <h2 class="cvg-csx-h2" id="cvg-csx-rev-title"><?= $csxTitle($csxReviewsTitle) ?></h2>
                </div>
                <div class="cvg-csx-rev-grid">
                    <?php foreach ($csxReviews as $k => $r):
                        $src = $csxImg($r['photo'] ?? '');
                        $initial = function_exists('mb_substr') ? mb_strtoupper(mb_substr(trim($r['name']), 0, 1)) : strtoupper(substr(trim($r['name']), 0, 1));
                    ?>
                        <figure class="cvg-csx-rev cvg-csx-reveal" style="--d:<?= $k * 0.08 ?>s">
                            <?= $csxQuote ?>
                            <blockquote>&ldquo;<?= cvg_csx_e($r['text']) ?>&rdquo;</blockquote>
                            <figcaption>
                                <span class="cvg-csx-av"><?php if ($src !== ''): ?><img src="<?= cvg_csx_e($src) ?>" alt="<?= cvg_csx_e($r['name']) ?>" loading="lazy"><?php else: ?><?= cvg_csx_e($initial) ?><?php endif; ?></span>
                                <span><strong><?= cvg_csx_e($r['name']) ?></strong><small>Verified client</small></span>
                            </figcaption>
                        </figure>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
    <?php endif; ?>

    <!-- ================= 5. CTA + FORM ================= -->
    <div id="cvg-csx-contact" aria-hidden="true"></div><!-- "Start a similar project" yahan scroll karta hai -->
    <?php include __DIR__ . '/../includes/home-page-fome.php'; ?>

    <!-- Lightbox -->
    <div class="cvg-csx-lb" role="dialog" aria-modal="true" aria-label="Project image" hidden>
        <button type="button" class="cvg-csx-lb-close" aria-label="Close">&times;</button>
        <div class="cvg-csx-lb-stage"><img class="cvg-csx-lb-img" src="" alt=""></div>
    </div>
</main>
<?php include __DIR__ . '/../includes/footer.php'; ?>
<link rel="stylesheet" href="<?= cvg_url('assets/css/footer.css') ?>">

<style>
*{
    margin: 0px;
    padding: 0px;
}
    .cvg-csx {
        --x-bg: #0A0A0A;
        --x-surface: #111614;
        --x-line: #1E2A27;
        --x-line-2: #2A3A36;
        --x-mint: #00D4A3;
        --x-mint-l: #5FF0C8;
        --x-ink: #04342C;
        --x-text: #F2F5F4;
        --x-text-2: #C9D6D2;
        --x-muted: #8FA39E;
        --x-grad: radial-gradient(70% 90% at 12% 10%, rgba(28, 197, 169, .45) 0%, rgba(28, 197, 169, 0) 60%), linear-gradient(160deg, rgb(3, 134, 111) 0%, rgb(0, 67, 55) 48%, rgb(0, 33, 27) 100%);
        --x-ease: cubic-bezier(.2, .9, .2, 1);
        display: block;
        overflow: clip;
        background: var(--x-bg);
        color: var(--x-text);
        font-family: 'Poppins', sans-serif;
        font-size: 16px;
        line-height: 1.65;
        -webkit-font-smoothing: antialiased;
    }

    .cvg-csx *,
    .cvg-csx *::before,
    .cvg-csx *::after {
        box-sizing: border-box
    }

    .cvg-csx img {
        display: block;
        max-width: 100%
    }

    .cvg-csx p,
    .cvg-csx figure,
    .cvg-csx blockquote,
    .cvg-csx ul {
        margin: 0
    }

    .cvg-csx ul {
        padding: 0;
        list-style: none
    }

    .cvg-csx a {
        text-decoration: none;
        color: inherit
    }

    .cvg-csx .cvg-csx-wrap {
        position: relative;
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 32px
    }

    .cvg-csx .cvg-csx-mint {
        color: var(--x-mint)
    }

    .cvg-csx h2 span,
    .cvg-csx .cvg-csx-h3 span {
        color: var(--x-mint)
    }

    .cvg-csx .cvg-csx-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 12px;
        margin: 0 0 16px;
        font-size: 13px;
        font-weight: 500;
        letter-spacing: .2em;
        text-transform: uppercase;
        color: var(--x-mint)
    }

    .cvg-csx .cvg-csx-eyebrow::before {
        content: "";
        width: 36px;
        height: 2px;
        background: currentColor
    }

    .cvg-csx .cvg-csx-eyebrow.cvg-csx-light {
        color: var(--x-mint-l)
    }

    .cvg-csx .cvg-csx-h2 {
        margin: 0;
        font-family: 'Poppins', sans-serif;
        font-size: clamp(32px, 4.4vw, 54px);
        font-weight: 700;
        line-height: 1.08;
        letter-spacing: -.025em;
        color: var(--x-text);
        text-transform: none;
        text-wrap: balance
    }

    .cvg-csx .cvg-csx-h3 {
        margin: 0 0 28px;
        font-size: clamp(22px, 2.4vw, 30px);
        font-weight: 600;
        letter-spacing: -.01em;
        text-align: center;
        color: var(--x-text);
        text-transform: none
    }

    .cvg-csx .cvg-csx-head {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        align-items: flex-end;
        gap: 24px;
        margin-bottom: 56px
    }

    .cvg-csx .cvg-csx-head-lead {
        max-width: 420px;
        color: var(--x-muted);
        font-size: 17px
    }

    .cvg-csx .cvg-csx-head--center {
        flex-direction: column;
        align-items: center;
        text-align: center
    }

    /* Buttons */
    .cvg-csx .cvg-csx-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        height: 52px;
        margin: 0;
        padding: 0 26px;
        border-radius: 999px;
        font-family: 'Poppins', sans-serif;
        font-size: 15px;
        font-weight: 600;
        line-height: 1;
        cursor: pointer;
        transition: transform .3s, box-shadow .3s, background .3s, color .3s
    }

    .cvg-csx .cvg-csx-btn svg {
        width: 18px;
        height: 18px;
        fill: none;
        stroke: currentColor;
        stroke-width: 2.4;
        stroke-linecap: round;
        transition: transform .3s
    }

    .cvg-csx .cvg-csx-btn:hover svg {
        transform: translate(3px, -3px)
    }

    .cvg-csx .cvg-csx-btn--mint {
        border: 0;
        background: var(--x-mint);
        color: var(--x-ink);
        box-shadow: 0 14px 40px rgba(0, 212, 163, .28)
    }

    .cvg-csx .cvg-csx-btn--mint:hover {
        color: var(--x-ink);
        transform: translateY(-2px);
        box-shadow: 0 0 0 6px rgba(0, 212, 163, .12), 0 18px 48px rgba(0, 212, 163, .4)
    }

    .cvg-csx .cvg-csx-btn--full {
        width: 100%
    }

    .cvg-csx a:focus-visible,
    .cvg-csx button:focus-visible,
    .cvg-csx input:focus-visible,
    .cvg-csx textarea:focus-visible {
        outline: 2px solid var(--x-mint-l);
        outline-offset: 3px
    }

    /* ===== 1. Banner ===== */
    .cvg-csx .cvg-csx-hero {
        position: relative;
        overflow: hidden;
        padding: 70px 0 110px;
        background: var(--x-grad)
    }

    .cvg-csx .cvg-csx-hero-grid {
        position: absolute;
        inset: 0;
        background-image: linear-gradient(rgba(242, 245, 244, .06) 1px, transparent 1px), linear-gradient(90deg, rgba(242, 245, 244, .06) 1px, transparent 1px);
        background-size: 72px 72px;
        -webkit-mask-image: radial-gradient(ellipse 70% 70% at 30% 40%, #000 15%, transparent 75%);
        mask-image: radial-gradient(ellipse 70% 70% at 30% 40%, #000 15%, transparent 75%);
        animation: cvgCsxGrid 20s linear infinite
    }

    @keyframes cvgCsxGrid {
        to {
            background-position: 72px 72px, 72px 72px
        }
    }

    .cvg-csx .cvg-csx-hero-word {
        position: absolute;
        right: -.04em;
        bottom: -.22em;
        font-size: clamp(140px, 24vw, 380px);
        font-weight: 700;
        letter-spacing: -.05em;
        line-height: 1;
        color: transparent;
        -webkit-text-stroke: 1.5px rgba(95, 240, 200, .22);
        pointer-events: none;
        user-select: none;
        white-space: nowrap
    }

    .cvg-csx .cvg-csx-hero-inner {
        z-index: 1
    }

    .cvg-csx .cvg-csx-crumbs {
        display: flex;
        gap: 10px;
        align-items: center;
        margin-bottom: 26px;
        font-size: 14px;
        color: rgba(242, 245, 244, .7)
    }

    .cvg-csx .cvg-csx-crumbs a:hover {
        color: var(--x-mint-l)
    }

    .cvg-csx .cvg-csx-crumbs [aria-current] {
        color: var(--x-mint-l)
    }

    .cvg-csx .cvg-csx-hero-title {
        margin: 0;
        font-family: 'Poppins', sans-serif;
        font-size: clamp(60px, 10vw, 140px);
        font-weight: 700;
        line-height: .95;
        letter-spacing: -.045em;
        color: var(--x-text);
        text-transform: none
    }

    .cvg-csx .cvg-csx-hero-title span {
        color: var(--x-mint-l)
    }

    .cvg-csx .cvg-csx-hero-lead {
        max-width: 580px;
        margin-top: 24px;
        font-size: 18px;
        color: #D9F5EE
    }

    .cvg-csx .cvg-csx-scroll {
        display: inline-flex;
        align-items: center;
        gap: 12px;
        margin-top: 40px;
        font-size: 14px;
        font-weight: 500;
        color: var(--x-text)
    }

    .cvg-csx .cvg-csx-scroll svg {
        width: 40px;
        height: 40px;
        padding: 10px;
        border-radius: 50%;
        border: 1px solid rgba(242, 245, 244, .35);
        fill: none;
        stroke: currentColor;
        stroke-width: 2;
        stroke-linecap: round;
        animation: cvgCsxBob 2s ease-in-out infinite
    }

    .cvg-csx .cvg-csx-scroll:hover {
        color: var(--x-mint-l)
    }

    @keyframes cvgCsxBob {
        50% {
            transform: translateY(5px)
        }
    }

    /* ===== 2. Case studies (Felicia jaisa banner box) ===== */
    .cvg-csx .cvg-csx-list { padding: 110px 0 80px }
    .cvg-csx .cvg-csx-stack { display: grid; gap: 34px }

    .cvg-csx .cvg-csx-case {
        position: relative; isolation: isolate; display: grid;
        grid-template-columns: minmax(0, 5fr) minmax(0, 7fr);
        min-height: 560px; padding: 54px; border-radius: 30px; overflow: hidden; color: #fff;
        background:
            radial-gradient(60% 80% at 85% 15%, rgba(255, 255, 255, .22) 0%, rgba(255, 255, 255, 0) 60%),
            radial-gradient(70% 90% at 10% 100%, color-mix(in srgb, var(--acc) 55%, transparent) 0%, transparent 65%),
            linear-gradient(135deg, color-mix(in srgb, var(--acc) 85%, #fff 15%) 0%, var(--acc) 38%, color-mix(in srgb, var(--acc) 45%, #04342C) 100%);
        box-shadow: 0 24px 50px rgba(0, 0, 0, .22);
        transition: box-shadow .5s
    }
    .cvg-csx .cvg-csx-case::before {
        content: ""; position: absolute; inset: 0; z-index: -1; pointer-events: none;
        background-image: linear-gradient(rgba(255, 255, 255, .07) 1px, transparent 1px), linear-gradient(90deg, rgba(255, 255, 255, .07) 1px, transparent 1px);
        background-size: 64px 64px;
        -webkit-mask-image: radial-gradient(ellipse 60% 70% at 30% 40%, #000 10%, transparent 75%);
        mask-image: radial-gradient(ellipse 60% 70% at 30% 40%, #000 10%, transparent 75%)
    }
    .cvg-csx .cvg-csx-case:hover { box-shadow: 0 30px 60px rgba(0, 0, 0, .3), 0 0 0 1px rgba(255, 255, 255, .25) inset }
    .cvg-csx .cvg-csx-case--flip { grid-template-columns: minmax(0, 7fr) minmax(0, 5fr) }
    .cvg-csx .cvg-csx-case--flip .cvg-csx-info { order: 2; text-align: right; align-items: flex-end }
    .cvg-csx .cvg-csx-case--flip .cvg-csx-chips { justify-content: flex-end }

    /* Bada halka naam peeche (FELICIA jaisa) */
    .cvg-csx .cvg-csx-bigword {
        position: absolute; left: 50%; top: 48%; z-index: -1; transform: translate(-50%, -50%);
        font-size: clamp(110px, 17vw, 250px); font-weight: 800; line-height: 1; letter-spacing: -.02em;
        text-transform: uppercase; white-space: nowrap; color: rgba(255, 255, 255, .07);
        -webkit-text-stroke: 2px rgba(255, 255, 255, .2); pointer-events: none; user-select: none
    }

    /* Left: logo upar, detail neeche */
    .cvg-csx .cvg-csx-info { position: relative; z-index: 2; display: flex; flex-direction: column; justify-content: space-between; gap: 40px; min-width: 0 }
    .cvg-csx .cvg-csx-brand { display: flex; flex-direction: column; align-items: flex-start }
    .cvg-csx .cvg-csx-case--flip .cvg-csx-brand { align-items: flex-end }
    .cvg-csx .cvg-csx-logo-img { max-width: 190px; max-height: 96px; width: auto; object-fit: contain }
    .cvg-csx .cvg-csx-word { font-size: clamp(30px, 3.4vw, 44px); font-weight: 700; line-height: 1; letter-spacing: .16em; text-transform: uppercase; color: #fff }
    .cvg-csx .cvg-csx-word-sub { margin-top: 10px; font-size: 12px; font-weight: 500; letter-spacing: .42em; text-transform: uppercase; color: rgba(255, 255, 255, .78) }
    .cvg-csx .cvg-csx-detail { display: flex; flex-direction: column; align-items: flex-start; max-width: 420px }
    .cvg-csx .cvg-csx-case--flip .cvg-csx-detail { align-items: flex-end }
    .cvg-csx .cvg-csx-case--flip .cvg-csx-detail { margin-left: auto }
    .cvg-csx .cvg-csx-count { margin: 0 0 10px; font-size: 13px; letter-spacing: .14em; color: rgba(255, 255, 255, .75) }
    .cvg-csx .cvg-csx-count strong { color: #fff; font-weight: 700 }
    .cvg-csx .cvg-csx-title { margin: 0 0 10px; font-size: clamp(26px, 2.6vw, 34px); font-weight: 700; line-height: 1.1; letter-spacing: -.02em; color: #fff; text-transform: none }
    .cvg-csx .cvg-csx-sum { color: rgba(255, 255, 255, .88); font-size: 15.5px; line-height: 1.65 }
    .cvg-csx .cvg-csx-chips { display: flex; flex-wrap: wrap; gap: 8px; margin: 18px 0 26px }
    .cvg-csx .cvg-csx-chips li { padding: 6px 12px; border-radius: 999px; background: rgba(4, 52, 44, .35); border: 1px solid rgba(255, 255, 255, .28); font-size: 12.5px; color: #fff; backdrop-filter: blur(4px) }
    .cvg-csx .cvg-csx-btn--light { border: 0; background: #fff; color: var(--x-ink); box-shadow: 0 14px 34px rgba(0, 0, 0, .25) }
    .cvg-csx .cvg-csx-btn--light:hover { color: var(--x-ink); background: var(--x-mint-l); transform: translateY(-2px) }

    /* Right: tablet + 2 phones (screenshot khud andar lagta hai) */
    .cvg-csx .cvg-csx-stage { position: relative; z-index: 1; display: block; min-width: 0; min-height: 100%; cursor: pointer }
    .cvg-csx .cvg-csx-notfound { padding: 14px 20px; background: #3A1F1F; color: #FFD9D9; font-size: 14px; text-align: center }
    .cvg-csx .cvg-csx-screen--blank { display: grid; place-items: center; padding: 10%; text-align: center; background: linear-gradient(160deg, color-mix(in srgb, var(--acc, #00A884) 30%, #fff) 0%, #fff 70%) }
    .cvg-csx .cvg-csx-screen--blank b { font-size: clamp(14px, 2vw, 28px); font-weight: 700; letter-spacing: .12em; text-transform: uppercase; color: color-mix(in srgb, var(--acc, #00A884) 80%, #04342C) }
    .cvg-csx .cvg-csx-phone .cvg-csx-screen--blank b { font-size: 11px; letter-spacing: .08em }
    .cvg-csx .cvg-csx-devices { position: absolute; inset: -30px -40px -110px -10px; transition: transform .8s var(--x-ease) }
    .cvg-csx .cvg-csx-case:hover .cvg-csx-devices { transform: translateY(-12px) }
    .cvg-csx .cvg-csx-tab, .cvg-csx .cvg-csx-phone { position: absolute; display: block; background: #0B0F0E; box-shadow: 0 40px 70px rgba(0, 0, 0, .45), 0 0 0 1px rgba(255, 255, 255, .08) inset }
    .cvg-csx .cvg-csx-tab { left: 2%; bottom: 0; width: 74%; aspect-ratio: 4 / 3; padding: 14px; border-radius: 30px; transform: rotate(-14deg) }
    .cvg-csx .cvg-csx-phone { right: 14%; top: 2%; width: 24%; aspect-ratio: 9 / 19; padding: 8px; border-radius: 30px; transform: rotate(-14deg) }
    .cvg-csx .cvg-csx-phone--2 { right: 0; top: 34%; width: 22%; transform: rotate(-14deg) }
    .cvg-csx .cvg-csx-screen { position: relative; display: block; width: 100%; height: 100%; overflow: hidden; border-radius: 18px; background: #fff }
    .cvg-csx .cvg-csx-phone .cvg-csx-screen { border-radius: 23px }
    .cvg-csx .cvg-csx-screen img { width: 100%; height: auto; max-width: none; transform: translateY(0); transition: transform 1s ease-in-out; will-change: transform }
    .cvg-csx .cvg-csx-phone .cvg-csx-screen img { width: 260%; margin-left: -80% }
    .cvg-csx .cvg-csx-phone--2 .cvg-csx-screen img { transform: translateY(-38%) }
    .cvg-csx .cvg-csx-mock { position: absolute; inset: -20px -30px -40px 0; width: calc(100% + 30px); height: calc(100% + 60px); max-width: none; object-fit: contain; object-position: center bottom; transition: transform .8s var(--x-ease) }
    .cvg-csx .cvg-csx-case:hover .cvg-csx-mock { transform: translateY(-12px) }
    .cvg-csx .cvg-csx-case--flip .cvg-csx-devices { inset: -30px -10px -110px -40px }
    .cvg-csx .cvg-csx-case--flip .cvg-csx-tab { left: auto; right: 2% }
    .cvg-csx .cvg-csx-case--flip .cvg-csx-phone { right: auto; left: 14% }
    .cvg-csx .cvg-csx-case--flip .cvg-csx-phone--2 { left: 0 }

    /* ===== 3. Brands ===== */
    .cvg-csx .cvg-csx-brands {
        padding: 60px 0 90px
    }

    .cvg-csx .cvg-csx-marquee {
        overflow: hidden;
        -webkit-mask-image: linear-gradient(90deg, transparent, #000 10%, #000 90%, transparent);
        mask-image: linear-gradient(90deg, transparent, #000 10%, #000 90%, transparent)
    }

    .cvg-csx .cvg-csx-track {
        display: flex;
        width: max-content;
        animation: cvgCsxMarquee 32s linear infinite
    }

    .cvg-csx .cvg-csx-marquee:hover .cvg-csx-track {
        animation-play-state: paused
    }

    .cvg-csx .cvg-csx-set {
        display: flex;
        gap: 18px;
        padding-right: 18px
    }

    .cvg-csx .cvg-csx-logo {
        display: grid;
        place-items: center;
        width: 200px;
        height: 96px;
        padding: 16px 22px;
        border-radius: 16px;
        background: #F2F5F4
    }

    .cvg-csx .cvg-csx-logo img {
        max-height: 100%;
        width: auto;
        object-fit: contain
    }

    @keyframes cvgCsxMarquee {
        to {
            transform: translateX(-50%)
        }
    }

    /* ===== 4. Clientele ===== */
    .cvg-csx .cvg-csx-reviews {
        padding: 110px 0;
        background: var(--x-grad)
    }

    .cvg-csx .cvg-csx-reviews .cvg-csx-head {
        margin-bottom: 48px
    }

    .cvg-csx .cvg-csx-rev-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 22px
    }

    .cvg-csx .cvg-csx-rev {
        display: flex;
        flex-direction: column;
        gap: 22px;
        padding: 32px;
        border-radius: 22px;
        background: rgba(10, 10, 10, .55);
        border: 1px solid rgba(95, 240, 200, .2);
        backdrop-filter: blur(6px);
        transition: transform .5s var(--x-ease), border-color .4s
    }

    .cvg-csx .cvg-csx-rev:hover {
        transform: translateY(-6px);
        border-color: rgba(95, 240, 200, .5)
    }

    .cvg-csx .cvg-csx-q {
        width: 40px;
        height: 30px;
        fill: var(--x-mint)
    }

    .cvg-csx .cvg-csx-rev blockquote {
        flex: 1;
        font-size: 16px;
        line-height: 1.75;
        color: var(--x-text)
    }

    .cvg-csx .cvg-csx-rev figcaption {
        display: flex;
        align-items: center;
        gap: 14px;
        padding-top: 18px;
        border-top: 1px solid rgba(95, 240, 200, .15)
    }

    .cvg-csx .cvg-csx-av {
        display: grid;
        place-items: center;
        width: 46px;
        height: 46px;
        flex: none;
        border-radius: 50%;
        overflow: hidden;
        background: var(--x-mint);
        color: var(--x-ink);
        font-weight: 700;
        font-size: 18px
    }

    .cvg-csx .cvg-csx-av img {
        width: 100%;
        height: 100%;
        object-fit: cover
    }

    .cvg-csx .cvg-csx-rev strong {
        display: block;
        font-size: 16px;
        font-weight: 600
    }

    .cvg-csx .cvg-csx-rev small {
        display: block;
        font-size: 13px;
        color: var(--x-muted)
    }

    /* ===== 5. CTA + form ===== */
    .cvg-csx .cvg-csx-cta {
        padding: 120px 0
    }

    .cvg-csx .cvg-csx-cta-grid {
        display: grid;
        grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
        gap: 56px;
        align-items: center
    }

    .cvg-csx .cvg-csx-cta-lead {
        max-width: 480px;
        margin-top: 20px;
        color: var(--x-text-2);
        font-size: 17px
    }

    .cvg-csx .cvg-csx-contact {
        display: grid;
        gap: 14px;
        margin-top: 34px
    }

    .cvg-csx .cvg-csx-contact a {
        display: inline-flex;
        align-items: center;
        gap: 14px;
        font-size: 18px;
        font-weight: 600;
        color: var(--x-text)
    }

    .cvg-csx .cvg-csx-contact a:hover {
        color: var(--x-mint-l)
    }

    .cvg-csx .cvg-csx-contact small {
        display: block;
        font-size: 12px;
        font-weight: 500;
        letter-spacing: .12em;
        text-transform: uppercase;
        color: var(--x-muted)
    }

    .cvg-csx .cvg-csx-ico {
        display: grid;
        place-items: center;
        width: 52px;
        height: 52px;
        border-radius: 50%;
        background: rgba(0, 212, 163, .12);
        border: 1px solid rgba(0, 212, 163, .35)
    }

    .cvg-csx .cvg-csx-ico svg {
        width: 22px;
        height: 22px;
        fill: none;
        stroke: var(--x-mint);
        stroke-width: 2;
        stroke-linejoin: round
    }

    .cvg-csx .cvg-csx-form {
        display: grid;
        gap: 16px;
        padding: 36px;
        border-radius: 26px;
        background: var(--x-surface);
        border: 1px solid var(--x-line);
        box-shadow: 0 40px 80px rgba(0, 0, 0, .4)
    }

    .cvg-csx .cvg-csx-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 16px
    }

    .cvg-csx .cvg-csx-field {
        display: grid;
        gap: 8px;
        min-width: 0
    }

    .cvg-csx .cvg-csx-field span {
        font-size: 13px;
        font-weight: 500;
        color: var(--x-text-2)
    }

    .cvg-csx .cvg-csx-field input,
    .cvg-csx .cvg-csx-field textarea {
        width: 100%;
        margin: 0;
        padding: 14px 16px;
        border-radius: 12px;
        border: 1px solid var(--x-line-2);
        background: #0C110F;
        color: var(--x-text);
        font-family: 'Poppins', sans-serif;
        font-size: 15px;
        line-height: 1.4;
        box-shadow: none;
        transition: border-color .3s, box-shadow .3s
    }

    .cvg-csx .cvg-csx-field textarea {
        resize: vertical;
        min-height: 120px
    }

    .cvg-csx .cvg-csx-field input::placeholder,
    .cvg-csx .cvg-csx-field textarea::placeholder {
        color: #5E716C
    }

    .cvg-csx .cvg-csx-field input:focus,
    .cvg-csx .cvg-csx-field textarea:focus {
        border-color: var(--x-mint);
        box-shadow: 0 0 0 4px rgba(0, 212, 163, .12);
        outline: none
    }

    .cvg-csx .cvg-csx-check {
        display: flex;
        gap: 10px;
        align-items: flex-start;
        font-size: 13px;
        line-height: 1.5;
        color: var(--x-muted);
        cursor: pointer
    }

    .cvg-csx .cvg-csx-check input {
        width: 18px;
        height: 18px;
        margin: 2px 0 0;
        flex: none;
        accent-color: var(--x-mint)
    }

    .cvg-csx .cvg-csx-trap {
        position: absolute;
        left: -9999px;
        width: 1px;
        height: 1px;
        opacity: 0
    }

    /* ===== Scroll reveal (sirf jab JS chale) ===== */
    .cvg-csx.cvg-csx--js .cvg-csx-reveal {
        opacity: 0;
        transform: translateY(36px);
        transition: opacity .9s var(--x-ease) var(--d, 0s), transform .9s var(--x-ease) var(--d, 0s), border-color .4s, box-shadow .5s
    }

    .cvg-csx.cvg-csx--js .cvg-csx-reveal.cvg-csx-shown {
        opacity: 1;
        transform: none
    }

    /* ===== Lightbox ===== */
    .cvg-csx-lb {
        position: fixed;
        inset: 0;
        z-index: 99999;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 40px 20px;
        box-sizing: border-box;
        background: rgba(5, 8, 7, .93);
        backdrop-filter: blur(6px);
        opacity: 0;
        transition: opacity .25s;
        font-family: 'Poppins', sans-serif
    }

    .cvg-csx-lb[hidden] {
        display: none
    }

    .cvg-csx-lb.cvg-csx-lb--open {
        opacity: 1
    }

    .cvg-csx-lb .cvg-csx-lb-stage {
        width: min(1000px, 100%);
        max-height: calc(100vh - 80px);
        overflow: auto;
        border-radius: 14px;
        box-shadow: 0 30px 80px rgba(0, 0, 0, .6)
    }

    .cvg-csx-lb .cvg-csx-lb-img {
        display: block;
        width: 100%;
        height: auto
    }

    .cvg-csx-lb .cvg-csx-lb-close {
        position: absolute;
        top: 18px;
        right: 18px;
        width: 48px;
        height: 48px;
        margin: 0;
        padding: 0;
        border: 1px solid rgba(95, 240, 200, .35);
        border-radius: 50%;
        background: rgba(17, 22, 20, .85);
        color: #F2F5F4;
        font-size: 28px;
        line-height: 1;
        cursor: pointer;
        display: grid;
        place-items: center
    }

    .cvg-csx-lb .cvg-csx-lb-close:hover {
        background: #00D4A3;
        color: #04342C
    }

    /* ===== Responsive ===== */
    @media (min-width:1024px) {
        /* Bytrix jaisa effect: scroll karte waqt boxes ek doosre ke upar aate hain */
        .cvg-csx .cvg-csx-case { position: sticky; top: calc(96px + var(--i) * 14px) }
    }

    @media (max-width:1023px) {
        .cvg-csx .cvg-csx-case, .cvg-csx .cvg-csx-case--flip { grid-template-columns: 1fr; min-height: 0; padding: 36px; gap: 8px }
        .cvg-csx .cvg-csx-case--flip .cvg-csx-info { order: 0; text-align: left; align-items: stretch }
        .cvg-csx .cvg-csx-case--flip .cvg-csx-chips { justify-content: flex-start }
        .cvg-csx .cvg-csx-case--flip .cvg-csx-detail { margin-left: 0; align-items: flex-start }
        .cvg-csx .cvg-csx-case--flip .cvg-csx-brand { align-items: flex-start }
        .cvg-csx .cvg-csx-info { gap: 28px }
        .cvg-csx .cvg-csx-bigword { top: 62% }
        .cvg-csx .cvg-csx-stage { height: 380px; margin: 0 -36px -36px }
        .cvg-csx .cvg-csx-devices, .cvg-csx .cvg-csx-case--flip .cvg-csx-devices { inset: 30px 8% -70px 8% }
        .cvg-csx .cvg-csx-case--flip .cvg-csx-tab { left: 2%; right: auto }
        .cvg-csx .cvg-csx-case--flip .cvg-csx-phone { left: auto; right: 14% }
        .cvg-csx .cvg-csx-case--flip .cvg-csx-phone--2 { left: auto; right: 0 }
        .cvg-csx .cvg-csx-mock { inset: 20px 0 -30px 0; width: 100%; height: calc(100% + 10px) }
        .cvg-csx .cvg-csx-rev-grid { grid-template-columns: 1fr; max-width: 640px; margin: 0 auto }
        .cvg-csx .cvg-csx-cta-grid { grid-template-columns: 1fr; gap: 40px }
    }

    @media (max-width:767px) {
        .cvg-csx .cvg-csx-wrap { padding: 0 16px }
        .cvg-csx .cvg-csx-hero { padding: 48px 0 80px }
        .cvg-csx .cvg-csx-hero-lead { font-size: 16px }
        .cvg-csx .cvg-csx-list { padding: 80px 0 50px }
        .cvg-csx .cvg-csx-head { margin-bottom: 36px }
        .cvg-csx .cvg-csx-stack { gap: 20px }
        .cvg-csx .cvg-csx-case, .cvg-csx .cvg-csx-case--flip { padding: 24px; border-radius: 22px }
        .cvg-csx .cvg-csx-bigword { font-size: 92px; -webkit-text-stroke-width: 1.5px }
        .cvg-csx .cvg-csx-stage { height: 270px; margin: 0 -24px -24px }
        .cvg-csx .cvg-csx-devices, .cvg-csx .cvg-csx-case--flip .cvg-csx-devices { inset: 20px 4% -50px 4% }
        .cvg-csx .cvg-csx-tab { padding: 8px; border-radius: 18px }
        .cvg-csx .cvg-csx-screen { border-radius: 11px }
        .cvg-csx .cvg-csx-phone { padding: 5px; border-radius: 18px }
        .cvg-csx .cvg-csx-phone .cvg-csx-screen { border-radius: 14px }
        .cvg-csx .cvg-csx-chips { margin: 16px 0 22px }
        .cvg-csx .cvg-csx-btn { width: 100% }
        .cvg-csx .cvg-csx-logo { width: 150px; height: 76px }
        .cvg-csx .cvg-csx-reviews, .cvg-csx .cvg-csx-cta { padding: 80px 0 }
        .cvg-csx .cvg-csx-rev { padding: 24px }
        .cvg-csx .cvg-csx-form { padding: 22px }
        .cvg-csx .cvg-csx-row { grid-template-columns: 1fr }
    }

    @media (prefers-reduced-motion:reduce) {

        .cvg-csx *,
        .cvg-csx *::before,
        .cvg-csx *::after,
        .cvg-csx-lb {
            animation: none !important;
            transition: none !important
        }

        .cvg-csx.cvg-csx--js .cvg-csx-reveal {
            opacity: 1;
            transform: none
        }

        .cvg-csx .cvg-csx-case {
            position: relative;
            top: auto
        }
    }
</style>

<script>
    (function() {
        var root = document.getElementById('cvg-case-study-page');
        if (!root) return;
        var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        var $$ = function(s, c) {
            return Array.prototype.slice.call((c || root).querySelectorAll(s));
        };

        /* ---------- Tablet ka screenshot: hover par upar se neeche scroll ---------- */
        $$('.cvg-csx-case, .cvg-csd-hero').forEach(function(card) {
            var media = card.querySelector('.cvg-csx-tab .cvg-csx-screen'),
                img = media && media.querySelector('img');
            if (!media || !img) return;

            function start() {
                var d = img.offsetHeight - media.offsetHeight;
                if (d <= 0 || reduce) return;
                img.style.transitionDuration = Math.min(Math.max(d / 220, 2), 9) + 's';
                img.style.transform = 'translateY(' + (-d) + 'px)';
            }

            function stop() {
                img.style.transitionDuration = '1s';
                img.style.transform = 'translateY(0)';
            }
            card.addEventListener('mouseenter', start);
            card.addEventListener('mouseleave', stop);
            card.addEventListener('focusin', start);
            card.addEventListener('focusout', stop);
        });

        /* ---------- Lightbox ---------- */
        var lb = root.querySelector('.cvg-csx-lb'),
            lbImg = lb.querySelector('.cvg-csx-lb-img'),
            last = null;
        document.body.appendChild(lb);

        function open(el) {
            last = el;
            var img = el.querySelector('img') || (el.closest('.cvg-csd-browser') || el).querySelector('img');
            lbImg.src = el.getAttribute('href');
            lbImg.alt = img ? img.alt : '';
            lb.hidden = false;
            lb.querySelector('.cvg-csx-lb-stage').scrollTop = 0;
            requestAnimationFrame(function() {
                lb.classList.add('cvg-csx-lb--open');
            });
            document.documentElement.style.overflow = 'hidden';
            lb.querySelector('.cvg-csx-lb-close').focus();
        }

        function close() {
            lb.classList.remove('cvg-csx-lb--open');
            document.documentElement.style.overflow = '';
            setTimeout(function() {
                lb.hidden = true;
                lbImg.src = '';
            }, reduce ? 0 : 250);
            if (last) last.focus();
        }
        $$('[data-csx-lb]').forEach(function(el) {
            el.addEventListener('click', function(e) {
                e.preventDefault();
                open(el);
            });
        });
        lb.querySelector('.cvg-csx-lb-close').addEventListener('click', close);
        lb.addEventListener('click', function(e) {
            if (e.target === lb) close();
        });
        document.addEventListener('keydown', function(e) {
            if (!lb.hidden && e.key === 'Escape') close();
        });

        /* ---------- Phone field: sirf digits, + ( ) - aur space ---------- */
        var phone = root.querySelector('.cvg-csx-form input[name="phone"]');
        if (phone) phone.addEventListener('input', function() {
            var v = phone.value.replace(/[^\d+\s()-]/g, '').replace(/(?!^)\+/g, '').slice(0, 20);
            if (v !== phone.value) phone.value = v;
        });

        /* ---------- Scroll reveal ---------- */
        if (reduce || !('IntersectionObserver' in window)) return;
        root.classList.add('cvg-csx--js');
        var io = new IntersectionObserver(function(es) {
            es.forEach(function(e) {
                if (e.isIntersecting) {
                    e.target.classList.add('cvg-csx-shown');
                    io.unobserve(e.target);
                }
            });
        }, {
            threshold: 0.12,
            rootMargin: '0px 0px -40px 0px'
        });
        $$('.cvg-csx-reveal').forEach(function(el) {
            io.observe(el);
        });
    })();
</script>
<script src="<?= cvg_url('assets/js/favicon-animate.js') ?>"></script>