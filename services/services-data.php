<?php


function plan($name, $price, $features, $featured = false, $link = 'contact-us')
{
    return [
        "name"     => $name,
        "price"    => $price,
        "featured" => $featured,
        "badge"    => $featured ? "Most popular" : "",
        "link"     => $link,
        "features" => $features,
    ];
}

function portfolioImgs($prefix)
{
    $webBase = 'assets/images/portfolio/';
    $dir     = __DIR__ . '/../assets/images/portfolio/';

    if (!is_dir($dir)) {
        return [];
    }

    $found = [];
    $regex = '/^' . preg_quote($prefix, '/') . '-(\d+)\.(webp|jpe?g|png|avif)$/i';

    foreach (scandir($dir) as $file) {
        if (preg_match($regex, $file, $m)) {
            $found[(int) $m[1]] = $file;
        }
    }

    ksort($found, SORT_NUMERIC);

    return array_map(function ($file) use ($webBase) {
        return $webBase . $file;
    }, array_values($found));
}

function placeholderFaqs()
{
    $items = [
        [
            "question" => "How long does website development take?",
            "answer"   => "The timeline depends on the number of pages, features and project requirements.",
        ],
    ];
    for ($i = 0; $i < 7; $i++) {
        $items[] = [
            "question" => "Will my website work on mobile devices?",
            "answer"   => "Yes. We build responsive websites that adapt to mobile, tablet and desktop screens.",
        ];
    }
    return $items;
}

function serviceFaqs($slug)
{
    $faqs = [

        'logo-design-solutions' => [
            [
                "question" => 'How can Creative Converge help my business create a logo that stands out?',
                "answer" => 'As a professional logo design company in Dallas, Creative Converge approaches logo design by considering your business, audience, competitors, and the impression you want to make. Our goal is to develop a visual identity that feels right for your brand rather than simply following popular design trends.'
            ],
            [
                "question" => 'Can Creative Converge redesign my existing logo without losing brand recognition?',
                "answer" => 'Yes. Creative Converge can refresh your existing logo while retaining recognizable elements and improving typography, proportions, colors, and overall clarity. The extent of the changes depends on what works in your current logo and what needs improvement.'
            ],
            [
                "question" => 'What types of logos can I get designed by Creative Converge?',
                "answer" => 'Creative Converge can create wordmarks, custom logos, lettermarks, symbols, combination marks, mascots, and emblems, depending on your project requirements. The right style depends on your business identity, target audience, and where the logo will be used.'
            ],
            [
                "question" => 'Can Creative Converge design a logo that works across digital and print materials?',
                "answer" => 'Yes. We can plan logo variations for websites, social profiles, business cards, packaging, and promotional materials. File formats and alternate versions should be agreed upon before the project begins to ensure your logo is practical across different platforms.'
            ],
            [
                "question" => 'What should I share with Creative Converge before starting a logo design project?',
                "answer" => 'Start with your business name, a description of what you do, your target audience, and any ideas or visual references you have. We use this information to understand your direction and establish a focused design brief.'
            ],
        ],


        'illustration-design' => [
            [
                "question" => 'How can Creative Converge create illustrations that match my brand?',
                "answer" => "Creative Converge can develop an illustration style around your brand's personality, audience, message, and intended use. Whether you need expressive characters or clean conceptual artwork, the aim is to make the visuals feel connected to your business rather than interchangeable with stock graphics."
            ],
            [
                "question" => 'What kinds of custom illustrations can I request from Creative Converge?',
                "answer" => "Depending on your needs, Creative Converge can work on character illustrations, mascots, editorial artwork, website graphics, product illustrations, explainer visuals, and marketing assets. Sharing where the illustrations will appear helps determine the right style and format."
            ],
            [
                "question" => 'Can Creative Converge create illustrations for my website and social media?',
                "answer" => "Yes. Creative Converge can plan illustrations for website sections, social posts, campaign graphics, and other digital materials. Defining the platforms and intended uses at the beginning helps establish suitable dimensions and a consistent visual style."
            ],
            [
                "question" => 'Can Creative Converge illustrate an idea that is difficult to explain with words?',
                "answer" => "That's one of the useful applications of custom illustration. Creative Converge can help translate abstract concepts, product features, processes, or stories into visuals that are easier for your audience to understand."
            ],
            [
                "question" => 'What information does Creative Converge need to begin an illustration project?',
                "answer" => "Creative Converge can get started with your concept, intended audience, key message, preferred visual references, and where the artwork will be used. If your idea is still taking shape, a discussion about the purpose of the illustrations can help establish the creative direction."
            ],
        ],


        'web-design-solutions' => [
            [
                "question" => 'How does Creative Converge approach website design for a new business?',
                "answer" => "At Creative Converge, we start by understanding your business, your audience, and what you need your website to accomplish. That helps shape the page structure, visual direction, and user experience around your goals rather than relying on a one-size-fits-all design."
            ],
            [
                "question" => 'Can Creative Converge redesign my existing website without changing my entire brand?',
                "answer" => "Yes, a redesign doesn't always require starting from scratch. Creative Converge can help refresh your website's layout, usability, and visual presentation while retaining the brand elements that already work for your business. The right approach depends on the condition of your current site and what you want to improve."
            ],
            [
                "question" => 'Can Creative Converge design a website that supports my marketing goals?',
                "answer" => "Yes. Your website can be designed around the actions you want visitors to take, whether that's requesting a quote, booking a consultation, contacting your team, or purchasing a product. Creative Converge can align the page layouts, content hierarchy, and calls to action with those objectives."
            ],
            [
                "question" => 'What does Creative Converge need from me before starting a website design project?',
                "answer" => "It helps to share your business goals, target audience, existing website (if you have one), preferred design styles, and the features you need. If you don't have everything figured out yet, Creative Converge can use an initial project discussion to clarify the requirements and identify the next steps."
            ],
            [
                "question" => 'Can Creative Converge design websites for businesses serving customers across the United States?',
                "answer" => "Creative Converge can develop website design solutions for businesses targeting U.S. customers. The design can account for your audience, industry, content, and conversion goals, with details such as accessibility, mobile usability, and clear customer information considered throughout the project."
            ],
        ],


        'web-design-development' => [
            [
                "question" => 'How can Creative Converge help if my business needs more than a basic website?',
                "answer" => "Creative Converge can help plan and develop more specialized digital solutions, such as custom functionality, customer portals, dashboards, and web applications, depending on the project requirements. The starting point is understanding what your business needs the website or application to accomplish."
            ],
            [
                "question" => 'Can Creative Converge develop custom features for my existing website?',
                "answer" => "Creative Converge can assess whether your existing platform and codebase can support the features you need. Depending on the setup, the solution may involve custom development, an integration, a plugin, or changes to the underlying architecture."
            ],
            [
                "question" => 'How does Creative Converge determine the right technology for a website project?',
                "answer" => "Creative Converge can evaluate your required features, expected traffic, integrations, budget, and plans for future growth before recommending a technical approach. Choosing technology around your actual needs helps avoid unnecessary complexity and limitations later."
            ],
            [
                "question" => 'Can Creative Converge connect my website to third-party business tools?',
                "answer" => "Potentially, yes. Creative Converge can assess integrations with services such as payment providers, CRM platforms, inventory systems, and external APIs. The available options depend on each provider's documentation, permissions, and technical requirements."
            ],
            [
                "question" => 'What happens after Creative Converge completes my website development project?',
                "answer" => "The handoff can cover agreed items such as testing, deployment, documentation, and guidance for managing the site. Creative Converge should also clarify whether ongoing maintenance, technical support, and future feature development are included or handled under a separate agreement."
            ],
        ],


        'laravel' => [
            [
                "question" => 'Can Creative Converge build a custom web application using Laravel?',
                "answer" => "Creative Converge can assess Laravel for projects that need custom business logic, user accounts, dashboards, portals, or database-driven features. Whether it's the right framework depends on your requirements, existing systems, hosting environment, and long-term plans."
            ],
            [
                "question" => 'Can Creative Converge add custom features to my existing Laravel application?',
                "answer" => "Creative Converge can review your current application and determine how new functionality could be added. The work may involve extending existing features, creating API endpoints, connecting external services, or addressing issues in the current codebase."
            ],
            [
                "question" => 'Can Creative Converge connect a Laravel application to third-party software?',
                "answer" => "Creative Converge can evaluate integrations with compatible APIs, payment providers, CRM tools, and other business services. The implementation depends on the external platform's documentation, authentication requirements, and the data that needs to be exchanged."
            ],
            [
                "question" => 'Can Creative Converge help upgrade or troubleshoot an older Laravel project?',
                "answer" => "Creative Converge can assess the existing code, framework version, dependencies, and compatibility concerns before recommending a path forward. Depending on the condition of the application, that could mean fixing specific issues, upgrading components, or planning a larger refactor."
            ],
            [
                "question" => 'What should I consider when planning a Laravel project with Creative Converge?',
                "answer" => "Think about the core features, user roles, data requirements, integrations, security expectations, and future maintenance. Creative Converge can use these details to establish the project scope and identify technical decisions that need to be made before development."
            ],
        ],


        'node-js' => [
            [
                "question" => 'Can Creative Converge use Node.js to build the backend for my web application?',
                "answer" => "Creative Converge can evaluate Node.js for backend services, APIs, data processing, and applications that need to communicate with other systems. The choice should depend on your application's workload, integrations, infrastructure, and development requirements."
            ],
            [
                "question" => 'Can Creative Converge develop real-time features using Node.js?',
                "answer" => "Node.js can support features such as live messaging, notifications, collaborative tools, and real-time updates when paired with suitable technologies. Creative Converge can assess the expected user load, data flow, and reliability requirements before planning the implementation."
            ],
            [
                "question" => 'Can Creative Converge build an API using Node.js for my website or mobile app?',
                "answer" => "Creative Converge can assess your data and functionality requirements and plan API endpoints that allow different applications to communicate. Authentication, access permissions, error handling, and data validation should all be considered as part of the design."
            ],
            [
                "question" => 'Can Creative Converge integrate a Node.js application with my existing database or software?',
                "answer" => "Creative Converge can review your current systems and determine whether compatible database connections, APIs, or other integration methods are available. The final approach depends on the systems involved and the security and performance requirements."
            ],
            [
                "question" => 'How can Creative Converge help maintain a Node.js application after development?',
                "answer" => "Ongoing work may include dependency updates, security reviews, automated testing, error monitoring, and performance checks. Creative Converge can help define a maintenance scope based on the application's complexity and how it supports your business operations."
            ],
        ],


        'custom-php-development' => [
            [
                "question" => 'Can Creative Converge build a custom PHP solution for my business?',
                "answer" => "Creative Converge can assess PHP for websites, database-driven applications, business portals, and specialized functionality that doesn't fit your existing platform. The recommended approach depends on the features you need, your current systems, and how the application will be maintained."
            ],
            [
                "question" => 'Can Creative Converge add new functionality to my existing PHP website?',
                "answer" => "Creative Converge can review your current codebase and determine how new features could be introduced. Depending on the site's structure, that may involve adding functionality, connecting external services, improving existing workflows, or addressing technical issues."
            ],
            [
                "question" => 'Is custom PHP development from Creative Converge different from building a WordPress website?',
                "answer" => "Yes. WordPress provides a ready-made content management system built with PHP, while custom PHP development can be used to create more tailored application logic and workflows. Creative Converge can help determine which approach best fits your project instead of adding unnecessary complexity."
            ],
            [
                "question" => 'Can Creative Converge connect a custom PHP application to my business software?',
                "answer" => "Creative Converge can assess integrations with compatible APIs, databases, payment providers, and other business systems. Feasibility depends on the software involved, available access, security requirements, and the data that needs to be exchanged."
            ],
            [
                "question" => 'Can Creative Converge modernize an older PHP website instead of rebuilding it?',
                "answer" => "That depends on the code quality, PHP version, dependencies, security concerns, and required changes. Creative Converge can review the existing application and help compare an upgrade, targeted improvements, or a full rebuild before recommending a direction."
            ],
        ],


        'next-js' => [
            [
                "question" => 'Can Creative Converge build a custom website using Next.js?',
                "answer" => "Creative Converge can assess Next.js for websites and web applications that need React-based interfaces, flexible rendering options, and structured routing. The framework should be selected based on your site's content, interactive features, integrations, and deployment requirements."
            ],
            [
                "question" => 'Can Creative Converge use Next.js to improve my website\'s search visibility?',
                "answer" => "Next.js offers rendering options that can help search engines access page content, but the framework alone doesn't guarantee higher rankings. Creative Converge can consider technical SEO, page structure, content quality, metadata, and performance as part of the website's overall approach."
            ],
            [
                "question" => 'Can Creative Converge connect a Next.js website to a CMS or external API?',
                "answer" => "Yes, provided the CMS or service supports a compatible integration method. Creative Converge can plan how content and data will move between systems, including authentication, update workflows, and how the website responds when a service is unavailable."
            ],
            [
                "question" => 'Can Creative Converge use Next.js for an e-commerce website?',
                "answer" => "Next.js can support custom storefronts and commerce experiences connected to a suitable commerce backend. Creative Converge can assess your product catalog, checkout requirements, payment integrations, and content needs to determine whether this approach fits your store."
            ],
            [
                "question" => 'Is Next.js the right choice for every website project at Creative Converge?',
                "answer" => "Not necessarily. A simpler website may be better served by a content management system or another platform, while a more interactive application may benefit from Next.js. Creative Converge can compare the options against your actual needs before settling on a technology."
            ],
        ],


        'wordpress-development' => [
            [
                "question" => 'Can Creative Converge build a custom WordPress website instead of using a standard theme?',
                "answer" => "Creative Converge can assess a custom WordPress design and development approach based on your branding, page structure, and functionality needs. The goal is to create a site that fits your business while keeping content management practical for your team."
            ],
            [
                "question" => 'Can Creative Converge redesign my current WordPress website?',
                "answer" => "Yes, Creative Converge can review your current site's design, usability, plugins, and technical setup before proposing changes. Depending on the site's condition, the work might involve a redesign, theme customization, performance improvements, or a more extensive rebuild."
            ],
            [
                "question" => 'Can Creative Converge add e-commerce or booking features to a WordPress website?',
                "answer" => "WordPress can support features such as online stores, appointment booking, memberships, and forms through suitable plugins or custom development. Creative Converge can assess compatibility, required integrations, and ongoing maintenance needs before choosing an implementation."
            ],
            [
                "question" => 'Will Creative Converge make it easy for me to manage my WordPress content?',
                "answer" => "Creative Converge can configure the editing experience around your site's content and the tasks your team performs most often. The project handoff can cover how to update supported pages, publish content, and manage the relevant website features."
            ],
            [
                "question" => 'Can Creative Converge help improve the speed and security of my WordPress site?',
                "answer" => "Creative Converge can review factors such as hosting, image sizes, caching, plugins, software versions, and configuration. The appropriate improvements depend on the site's current condition, and performance or security results should be assessed rather than guaranteed in advance."
            ],
        ],


        'shopify' => [
            [
                "question" => 'Do you provide custom Shopify store development?',
                "answer" => "Yes, we provide custom Shopify store development tailored to your brand identity, products, and business goals. From storefront design to specialized functionality, we help create a shopping experience that reflects your brand and serves your customers."
            ],
            [
                "question" => 'Can you migrate my online store to Shopify?',
                "answer" => "Yes, we can help migrate your existing online store from another eCommerce platform to Shopify. Depending on your current setup, migration may include products, customer records, order history, website content, and compatible store functionality."
            ],
            [
                "question" => 'Can you integrate payment gateways and shipping options into Shopify?',
                "answer" => "Yes, we can help configure compatible payment gateways, shipping methods, delivery rates, and other essential store features. Available options depend on your business location, Shopify plan, preferred providers, and regional availability."
            ],
            [
                "question" => 'Can you improve my Shopify store\'s speed and performance?',
                "answer" => "Yes, Shopify speed optimization can include image compression, theme improvements, app reviews, and code optimization. We identify potential performance issues and recommend changes to help your store load more efficiently."
            ],
            [
                "question" => 'How much do Shopify development services cost?',
                "answer" => "The cost depends on your store's design, required functionality, product catalog, third-party integrations, and customization needs. We review your project requirements to recommend a suitable scope and provide a tailored estimate."
            ],
        ],


        'magento' => [
            [
                "question" => 'What are Magento development services?',
                "answer" => "Magento development services help businesses build, customize, and manage eCommerce websites using Magento, now known as Adobe Commerce. These services include store development, theme customization, extension integration, performance optimization, and ongoing maintenance."
            ],
            [
                "question" => 'Why should I choose Magento for my eCommerce store?',
                "answer" => "Magento is a flexible eCommerce platform that supports customizable storefronts, extensive product catalogs, and complex business requirements. It can be a good choice for businesses looking for greater control over their online store's functionality and customer experience."
            ],
            [
                "question" => 'Do you provide custom Magento website development?',
                "answer" => "Yes, we provide custom Magento website development tailored to your business goals, product range, and customer needs. From storefront design to specialized functionality, we help create an online store that reflects your brand and supports your operations."
            ],
            [
                "question" => 'Can you redesign or upgrade my existing Magento store?',
                "answer" => "Yes, we can help redesign your existing Magento store, improve its user experience, update its functionality, and address performance issues. The recommended approach depends on your current Magento version, store configuration, and business requirements."
            ],
            [
                "question" => 'Can you migrate my online store to Magento?',
                "answer" => "Yes, Magento migration services can help move your store from another eCommerce platform to Magento or Adobe Commerce. Depending on your existing setup, migration may include products, customer records, order history, website content, and selected functionality."
            ],
        ],


        'woocommerce' => [
            [
                "question" => 'Why should I choose WooCommerce for my online store?',
                "answer" => "WooCommerce offers flexibility, extensive customization options, and integration with the WordPress ecosystem. It's a suitable option for businesses that want control over their store's design, products, content, and functionality."
            ],
            [
                "question" => 'Can you redesign or improve my existing WooCommerce store?',
                "answer" => "Yes, we can help redesign your WooCommerce store, improve its navigation, update its layout, and enhance its functionality. We assess your existing website to identify improvements that can make the shopping experience more intuitive."
            ],
            [
                "question" => 'Can you migrate my existing online store to WooCommerce?',
                "answer" => "Yes, we can help migrate your online store from another eCommerce platform to WooCommerce. Depending on your current setup, the process may include transferring products, customer information, order records, website content, and relevant store functionality."
            ],
            [
                "question" => 'Can you integrate payment gateways into my WooCommerce store?',
                "answer" => "Yes, we can integrate compatible payment gateways to help customers complete purchases securely and conveniently. Available options depend on your location, preferred payment provider, business requirements, and plugin compatibility."
            ],
            [
                "question" => 'Is WooCommerce suitable for mobile shopping?',
                "answer" => "Yes, we can develop or optimize your WooCommerce store for mobile phones, tablets, and desktops. Responsive design helps customers browse products, explore categories, and complete purchases across different screen sizes."
            ],
        ],


        'cms-development' => [
            [
                "question" => 'Can Creative Converge build a CMS website that my team can update without coding?',
                "answer" => "Creative Converge can plan a content management system that lets authorized team members edit supported content through an administrative interface. The setup can be tailored around the types of pages, posts, images, and other information your business needs to manage."
            ],
            [
                "question" => 'Which content management system should I choose with Creative Converge?',
                "answer" => "The right CMS depends on your publishing needs, editing workflow, integrations, technical resources, and budget. Creative Converge can compare suitable options, including WordPress and headless CMS platforms, based on how your team will use the system."
            ],
            [
                "question" => 'Can Creative Converge customize a CMS to match my website\'s design and features?',
                "answer" => "Many CMS platforms support custom templates, content types, fields, and integrations. Creative Converge can assess which customizations are practical for your selected platform while keeping the content editing process manageable."
            ],
            [
                "question" => 'Can Creative Converge migrate my existing website content into a new CMS?',
                "answer" => "Creative Converge can evaluate the source website and plan the transfer of eligible pages, images, metadata, and other content. The scope depends on the current platform, data structure, and whether URLs or content formats need to change."
            ],
            [
                "question" => 'Can Creative Converge help maintain my CMS after the website launches?',
                "answer" => "A CMS may need platform updates, access-control reviews, backups, plugin or integration checks, and troubleshooting. Creative Converge can discuss ongoing maintenance options and define which responsibilities are included in your support arrangement."
            ],
        ],


        'website-maintenance' => [
            [
                "question" => 'What website maintenance services can I discuss with Creative Converge?',
                "answer" => "Depending on your website and agreed scope, Creative Converge can assess needs such as software updates, backups, security checks, bug fixes, performance reviews, and technical troubleshooting. The maintenance plan should reflect your platform and the importance of the site to your business."
            ],
            [
                "question" => 'Can Creative Converge maintain a website that another developer built?',
                "answer" => "Creative Converge can first review the existing website, its technology, hosting setup, and any available documentation. That assessment helps identify potential risks and determine what information or access is needed before maintenance work can begin."
            ],
            [
                "question" => 'Can Creative Converge help fix website errors or broken functionality?',
                "answer" => "Creative Converge can investigate issues such as broken forms, layout problems, malfunctioning features, and compatibility errors. The appropriate fix depends on the underlying cause, so some issues may require a technical review before an estimate can be provided."
            ],
            [
                "question" => 'How can Creative Converge help keep my website secure and reliable?',
                "answer" => "Creative Converge can help establish maintenance practices such as updates, backups, monitoring, and access reviews, depending on the support scope. These measures reduce certain risks, but no maintenance plan can guarantee complete protection against every security issue or outage."
            ],
            [
                "question" => 'What should I confirm before choosing a website maintenance plan from Creative Converge?',
                "answer" => "Ask which updates, fixes, backups, and monitoring tasks are covered, how requests are handled, and what happens when an issue falls outside the agreement. Creative Converge should clearly distinguish routine maintenance from new development and larger repair projects."
            ],
        ],
        'branding' => [
            [
                "question" => 'How can Creative Converge help establish a recognizable brand identity?',
                "answer" => 'Creative Converge can help bring your brand\'s visual direction together through elements such as logo design, typography, color choices, and supporting graphics. The goal is to establish a consistent identity that reflects your business and helps customers recognize it across different touchpoints.'
            ],
            [
                "question" => 'Can Creative Converge help rebrand an established business?',
                "answer" => 'Yes. Creative Converge can help assess whether your business needs a visual refresh or a broader identity update. That may involve refining existing elements or developing a new direction based on changes in your audience, positioning, or business goals.'
            ],
            [
                "question" => 'What\'s the difference between the branding and logo design services at Creative Converge?',
                "answer" => 'Logo design focuses on creating the central visual mark for your business. Creative Converge\'s broader branding work can consider how that logo fits with colors, typography, supporting visuals, and the overall presentation of your brand.'
            ],
            [
                "question" => 'Can Creative Converge create branding for a new business launching in the U.S.?',
                "answer" => 'Creative Converge can help a new business establish a visual identity suited to its intended audience and market. Useful starting points include your business concept, competitors, customer profile, and the impression you want your brand to make.'
            ],
            [
                "question" => 'What should I have ready before starting a branding project with Creative Converge?',
                "answer" => 'Bring your business goals, audience information, existing brand assets, competitor examples, and any ideas about how you want the company to be perceived. Creative Converge can use this information to establish a direction before developing the visual identity.'
            ],
        ],

        'ecommerce-website-solutions' => [
            [
                "question" => 'Can Creative Converge build an online store for my products?',
                "answer" => "Creative Converge can help plan an e-commerce website around your products, customers, and selling requirements. Depending on the project, this can involve product pages, category navigation, shopping cart functionality, checkout, and the integrations needed to manage orders."
            ],
            [
                "question" => 'How can Creative Converge make my online store easier for customers to use?',
                "answer" => "Creative Converge can focus on clear product information, intuitive navigation, useful filtering, mobile usability, and a straightforward shopping journey. The aim is to help customers find products, understand their options, and complete purchases without unnecessary confusion."
            ],
            [
                "question" => 'Can Creative Converge integrate payment and shipping options into my store?',
                "answer" => "Creative Converge can evaluate suitable payment gateways, shipping providers, tax tools, and other integrations for your chosen platform. Availability depends on your business location, provider requirements, platform compatibility, and the specific services you want to use."
            ],
            [
                "question" => 'Can Creative Converge help move my existing online store to a new platform?',
                "answer" => "Creative Converge can assess your current store and plan a migration based on your products, customer data, order history, URLs, and integrations. The exact migration process depends on the platforms involved and which information can be transferred."
            ],
            [
                "question" => 'What should I consider before asking Creative Converge to build my online store?',
                "answer" => "Think about your product catalog, shipping arrangements, payment preferences, return policies, inventory management, and the markets you plan to serve. Creative Converge can use those requirements to help define the store's functionality and project scope."
            ],
        ],


        'video-animation-services' => [
            [
                "question" => 'What types of video animation services does Creative Converge offer?',
                "answer" => "Creative Converge offers video animation services that can include 2D and 3D animation, explainer videos, motion graphics, product animations, and brand-focused visual storytelling. The best approach depends on your message, audience, and project goals."
            ],
            [
                "question" => 'Can Creative Converge create an animated explainer video for my business?',
                "answer" => "Yes, Creative Converge can help develop an animated explainer video to communicate your product, service, or business idea. The process may involve shaping the concept, planning the story, designing visuals, and producing animation suited to your intended audience."
            ],
            [
                "question" => 'Can you create animation for my products and services?',
                "answer" => "Yes, animation can demonstrate how a product works, explain a service, or make complex ideas easier to understand. Creative Converge can tailor the visual style and storytelling to your product, brand identity, and communication goals."
            ],
            [
                "question" => 'Can Creative Converge create animated videos for social media and websites?',
                "answer" => "Yes, animated content can be created for websites, social media platforms, digital campaigns, and other marketing channels. Video dimensions, duration, and format can be planned around the intended platform and how viewers will watch the content."
            ],
            [
                "question" => 'What information do you need to start an animation project?',
                "answer" => "Helpful starting information includes your project goals, target audience, key message, brand guidelines, preferred animation style, and intended use. If you already have a script, reference images, or existing marketing materials, these can also help guide the creative direction."
            ],
        ],

        'mobile-apps' => [
            ["question" => 'Can Creative Converge help turn my business idea into a mobile app?', "answer" => "Creative Converge can help define the app's purpose, key features, user journeys, and technical requirements before development begins. Whether you're planning a customer-facing app or an internal business tool, the first step is understanding the problem the app needs to solve."],
            ["question" => 'Should I build an iPhone app, an Android app, or both with Creative Converge?', "answer" => 'The right choice depends on your audience, budget, required features, and launch plans. Creative Converge can help evaluate whether native development or a cross-platform approach makes sense for your project and whether launching on one platform first is practical.'],
            ["question" => 'Can Creative Converge develop an app that connects to my website or existing business software?', "answer" => 'Creative Converge can assess how your app could connect to existing websites, databases, APIs, or business systems. The approach depends on your current technology, the data involved, and the integrations needed to keep everything working together.'],
            ["question" => 'What features can Creative Converge help build into a mobile app?', "answer" => 'Depending on your requirements, an app may include user accounts, profiles, booking tools, push notifications, payments, dashboards, or location-based features. Creative Converge can help prioritize the features that serve your main use case and identify which can be added later.'],
            ["question" => 'Does Creative Converge help with app updates and maintenance after launch?', "answer" => 'Mobile apps can require compatibility updates, bug fixes, security improvements, and adjustments as operating systems change. Creative Converge can discuss ongoing maintenance and support options so responsibilities after launch are clear from the beginning.'],
        ],

        'digital-marketing' => [
            [
                "question" => 'How can Creative Converge help my business reach more customers online?',
                "answer" => "Creative Converge can help identify suitable digital marketing channels based on your business goals, target audience, and current online presence. Depending on the agreed services, the strategy may involve SEO, paid advertising, social media marketing, content creation, or improvements to your website's conversion journey."
            ],
            [
                "question" => 'Can Creative Converge help my business attract customers from across the United States?',
                "answer" => "Creative Converge can help plan digital marketing campaigns around your target U.S. locations and customer segments. The right strategy depends on your industry, service area, competition, budget, and whether you want to generate local leads or reach a nationwide audience."
            ],
            [
                "question" => 'How does Creative Converge determine which digital marketing channels are right for my business?',
                "answer" => "Creative Converge considers your business goals, target audience, industry, competitors, and the actions that matter most to your company. This helps prioritize suitable marketing channels and allocate resources more strategically instead of spreading your budget across platforms without a clear plan."
            ],
            [
                "question" => 'How can I measure the results of digital marketing with Creative Converge?',
                "answer" => "Useful performance metrics depend on your goals and may include qualified leads, website conversions, purchases, customer acquisition costs, and organic search traffic. Creative Converge can help establish relevant tracking and reporting to evaluate campaign performance against meaningful business outcomes."
            ],
            [
                "question" => 'How long should I give Creative Converge\'s digital marketing strategy to show results?',
                "answer" => "The timeframe depends on the marketing channel, competition, starting point, budget, and quality of execution. Paid campaigns may generate traffic relatively quickly, while SEO generally requires sustained effort. Creative Converge can establish realistic milestones based on your business goals rather than promise specific rankings or guaranteed leads."
            ],
        ],
            'social-media-marketing' => [
            [
                "question" => 'Which social media platforms does Creative Converge manage?',
                "answer" => 'Our Startup, Scaling and Venture plans cover Facebook, Twitter, Instagram and Google+. If your audience is on other platforms, such as LinkedIn or TikTok, our Customized Social Media Marketing plan is built around the channels that matter most for your business.',
            ],
            [
                "question" => 'How many posts will you publish each week?',
                "answer" => 'It depends on your plan:',
                "list" => [
                    'Startup Plan: 3 posts per week on each network',
                    'Scaling Plan: 5 posts per week',
                    'Venture Plan: 6 posts per week',
                ],
            ],
            [
                "question" => 'Do you create the content, or do I need to provide it?',
                "answer" => 'We create it for you. Every plan includes content creation and copywriting, and the Scaling and Venture plans add custom visual designs. You can share your logo, photos and brand guidelines, and we turn them into posts, captions and creatives that match your brand voice.',
            ],
            [
                "question" => 'Do you run paid ads on Facebook and Instagram?',
                "answer" => 'Yes. The Startup Plan includes a Facebook likes campaign, while the Scaling and Venture plans include full ad campaign management. Our Customized plan adds lead generation and audience retargeting campaigns for brands that want to grow faster.',
            ],
            [
                "question" => 'Will you reply to comments and messages on my pages?',
                "answer" => 'Yes. The Scaling and Venture plans include replying to queries and comments, spam monitoring, social media listening and reputation management, so your followers feel heard and your brand stays protected.',
            ],
            [
                "question" => 'How will I know if my social media marketing is working?',
                "answer" => 'We track your social media performance and share monthly progress reports that show what is working and what needs to improve. We use these insights to refine your content and ads, so your results keep getting better over time.',
            ],
            [
                "question" => 'Can I get a plan made just for my business?',
                "answer" => 'Yes. Our Customized Social Media Marketing plan lets you choose your platforms, posting frequency, content types and ad campaigns, with a dedicated social media manager and a strategy built around your goals.',
                "linkText" => 'Get a custom quote',
                "linkUrl" => cvg_url('contact-us'),
            ],
            [
                "question" => 'Which industries does Creative Converge work with?',
                "answer" => 'We work with businesses of many types and sizes, including:',
                "list" => [
                    'Food & Beverage, Gym & Fitness, Beauty',
                    'Real Estate, Law, Insurance, Medical',
                    'Automotive, Manufacturing, Technology, IT',
                    'Tour & Travel, Event Management, Artists',
                    'Consultants and local businesses',
                ],
            ],
        ],

        'search-engine-marketing' => [
            [
                "question" => 'What is the difference between SEO and search engine marketing?',
                "answer" => 'SEO (search engine optimization) improves your website so it ranks higher in free, organic search results. Search engine marketing is the bigger picture: it covers SEO and paid search ads, such as Google Ads, that place your business at the top of search results right away. Our plans focus on SEO, and our Customized plan can add Google Ads.',
            ],
            [
                "question" => 'How long does it take to see SEO results?',
                "answer" => 'SEO builds over time. Technical fixes and on-page improvements start working soon after they go live, but steady growth in rankings and traffic usually takes a few months, depending on your competition, your website and your keywords. Paid search ads can bring visitors from the first day of the campaign.',
            ],
            [
                "question" => 'How many keywords do you target in each plan?',
                "answer" => 'It depends on your plan:',
                "list" => [
                    'Startup Plan: 15 keywords across 10 optimized pages',
                    'Scaling Plan: 35 keywords across 15 pages',
                    'Venture Plan: 60+ keywords across 30 pages',
                ],
            ],
            [
                "question" => 'Can you guarantee a #1 ranking on Google?',
                "answer" => 'No honest agency can guarantee a #1 ranking, because Google decides rankings and changes its algorithm often. What we do promise is a clear strategy, proven SEO work and transparent reporting, so you can see how your visibility, traffic and leads are improving.',
            ],
            [
                "question" => 'Do you write content for my website?',
                "answer" => 'Yes. The Startup Plan includes blog creation and webpage copywriting for 3 pages, along with optimized titles and meta descriptions. All plans include keyword optimization of your pages, and the Customized plan adds a full SEO content and blog writing plan.',
            ],
            [
                "question" => 'Do you help local businesses show up in local searches?',
                "answer" => 'Yes. Every plan includes local business listings, and the Venture Plan adds Google Business Profile setup, which helps your business appear in Google Maps and "near me" searches.',
            ],
            [
                "question" => 'How will I track the results?',
                "answer" => 'The Scaling and Venture plans include Google Analytics and Google Search Console setup, monthly reports with recommendations, and email and phone support. You will see how your keywords, traffic and leads change from month to month.',
            ],
            [
                "question" => 'Can you run Google Ads for my business?',
                "answer" => 'Yes. Our Customized Search Engine Marketing plan includes Google Ads search campaign setup and management, ad copywriting, landing page optimization and conversion tracking, and can be combined with SEO for both paid and organic growth.',
                "linkText" => 'Get a custom quote',
                "linkUrl" => cvg_url('contact-us'),
            ],
        ],
 /* ============================================================
       2) serviceFaqs()  →  'pay-per-click' wala hissa (naya)
       ============================================================ */
        'pay-per-click' => [
            [
                "question" => 'What is pay-per-click (PPC) advertising?',
                "answer" => 'PPC is a form of online advertising where you pay only when someone clicks your ad. Your ads can appear at the top of Google search results, on websites and on social media, so you reach people who are already looking for products or services like yours.',
            ],
            [
                "question" => 'Which platforms do you run PPC campaigns on?',
                "answer" => 'We manage Google Ads campaigns, including search and display ads, as well as Facebook and Instagram ads. We recommend the platforms that best match where your customers spend their time and how they search.',
            ],
            [
                "question" => 'How much should I spend on PPC advertising?',
                "answer" => 'There is no single right budget. It depends on your industry, your competition, your goals and how much a new customer is worth to you. During a free consultation, Creative Converge reviews your market and suggests a starting budget, then helps you scale the campaigns that bring the best results.',
            ],
            [
                "question" => 'How soon will I see results from PPC?',
                "answer" => 'Once your campaigns are approved and live, your ads can start bringing visitors to your website right away. Results usually improve over the first weeks as we gather data, test ads and refine targeting.',
            ],
            [
                "question" => 'How do you make sure my ad budget is not wasted?',
                "answer" => 'We focus your spend on the people most likely to buy:',
                "list" => [
                    'Careful keyword research and negative keywords to block irrelevant searches',
                    'Audience, location and schedule targeting',
                    'Testing different ads to find the ones that perform best',
                    'Landing pages built to turn clicks into leads',
                    'Conversion tracking, so every decision is based on real results',
                ],
            ],
            [
                "question" => 'Do you create the ads and landing pages?',
                "answer" => 'Yes. Our team writes the ad copy, designs ad creatives for display and social campaigns, and optimizes your landing pages so visitors know exactly what to do next.',
            ],
            [
                "question" => 'Will I receive reports on my campaigns?',
                "answer" => 'Yes. We share monthly performance reports that show your clicks, leads, costs and conversions, along with what we are changing to improve results.',
            ],
            [
                "question" => 'Should I choose PPC or SEO?',
                "answer" => 'They work best together. PPC brings visitors quickly and lets you test which keywords convert, while SEO builds long-term organic traffic that keeps working without paying for each click. Many businesses start with PPC for fast results and grow SEO alongside it.',
                "linkText" => 'Explore our Search Engine Marketing services',
                "linkUrl" => cvg_url('services/service-detail/search-engine-marketing'),
            ],
        ],

    ];
    return $faqs[$slug] ?? placeholderFaqs();
}

$services = [


    [
        "title" => "Logo Design",
        "mata-title" => "Bold Logo Design Services That Make Your Business Stand Out – Creative Converge",
        "mata-description" => "Turn your brand character into an unforgettable mark. Get custom logo design services that make your business stand out and build instant recognition.",
        "slug" => "logo-design-solutions",
        "description" => "Your logo is more than decoration. We create distinctive visual identities that reflect your business, connect with your audience, and grow with your brand.",
        "subtitle" => "Your Logo Is Not a Decoration",

        "image" => "logo-design.jpg",
        "bannerImage" => "assets/img/banner-logo-design-baner.webp",

        "sub_services" => [],

        "listTitle" => "Our Logo Design Services Include:",
        "list" => [
            "Custom Logo Design",
            "Wordmark & Lettermark Design",
            "Symbol & Icon Design",
            "Logo Redesign & Refinement",
            "Color & Typography Selection",
            "Logo Variations & Formats",
            "Brand-Ready File Delivery",
        ],

        "introImages" => [
            "assets/svg/logo-design-fold.svg",
        ],

        "introTitle" => "Looking Good Is Easy. Looking Like You Is the Challenge.",

        "introText" => "Before a single word is read, your logo should convey who you are. Instead of creating pretty marks, our professional logo designers develop visual identities based on audience psychology, brand positioning, research, and long-term scalability. A logo can be stylish and still say nothing about the business behind it. We explore ideas, shapes, typography, and visual details to find the right balance between personality, purpose, and recognition. The result should work beautifully on your website, business cards, product labels, and even a small profile image. Looking for affordable logo design near you? Creative Converge delivers thoughtful, professional logo design solutions built around your brand.",
        "portfolioLabel" => "Logo",
        "portfolio" => portfolioImgs('logo'),
        "plans" => [
            plan("Bronze", 25, [
                "3 Custom Logo Design Concepts",
                "1 Dedicated Designer",
                "4 Revisions",
                "2 Hours TAT",
                "100% Unique Design Guarantee",
                "100% Satisfaction Guarantee",
                "100% Money Back Guarantee *",
                "100% Ownership Rights",
            ]),
            plan("Silver", 60, [
                "5 Custom Logo Design Concepts",
                "By 2 Designers",
                "UNLIMITED Revisions",
                "48 to 72 Hours TAT",
                "All Final Files Format (AI, PSD, EPS, PNG, GIF, JPG, PDF)",
                "100% Satisfaction Guarantee",
                "100% Unique Design Guarantee",
                "100% Money Back Guarantee *",
            ], true),
            plan("Gold", 85, [
                "Unlimited Logo Design Concepts",
                "By 4 Designers",
                "UNLIMITED Revisions",
                "Stationery Design (Business Card, Letterhead, Envelope)",
                "FREE MS Word Letterhead",
                "48 to 72 Hours TAT",
                "All Final Files Format (AI, PSD, EPS, PNG, GIF, JPG, PDF)",
                "100% Satisfaction Guarantee",
                "100% Unique Design Guarantee",
                "100% Money Back Guarantee *",
            ]),
            plan("Platinum", 175, [
                "UNLIMITED Logo Design Concepts",
                "By 5 Award Winning Designers",
                "Stationery Design (Business Card, Letterhead, Envelope)",
                "Icon Design",
                "UNLIMITED Revisions",
                "FREE MS Word Letterhead",
                "Free Email Signature",
                "All Final Files Format (AI, PSD, EPS, PNG, GIF, JPG, PDF)",
                "100% Satisfaction Guarantee",
                "100% Unique Design Guarantee",
                "100% Money Back Guarantee *",
                "48 to 72 Hours TAT",
            ]),
            plan("Titanium", 245, [
                "UNLIMITED Logo Design Concepts",
                "By 8 Award Winning Designers",
                "UNLIMITED Revisions",
                "2 Stationery Design Sets (Business Card, Letterhead, Envelope)",
                "Icon Design",
                "Double Sided Flyer Design / Bi-Fold Brochure",
                "FREE MS Word Letterhead",
                "Free Email Signature",
                "All Final Files Format (AI, PSD, EPS, PNG, GIF, JPG, PDF)",
                "100% Ownership Rights",
                "100% Satisfaction Guarantee",
                "100% Unique Design Guarantee",
                "100% Money Back Guarantee",
            ]),
            plan("Business", 425, [
                "UNLIMITED Logo Design Concepts",
                "By 8 Award Winning Designers",
                "Icon Design",
                "UNLIMITED Revisions",
                "2 Stationery Design Sets (Business Card, Letterhead, Envelope)",
                "FREE MS Word Letterhead",
                "Free Email Signature",
                "3 Page Custom Website",
                "2 Stock Photos",
                "2 Banner Designs",
                "jQuery Slider",
                "All Final Files Format (AI, PSD, EPS, PNG, GIF, JPG, PDF)",
                "100% Ownership Rights",
                "100% Satisfaction Guarantee",
                "100% Unique Design Guarantee",
                "100% Money Back Guarantee *",
            ]),
            plan("Customized Logo Design", '', [
                "CUSTOM LOGO DESIGN",
                "Complete Custom Logo Design & Brand Identity Development",
                "Wordmark, Lettermark, Symbol, Icon, Mascot, or Combination Logo Design (Any One)",
                "Unique, Creative, Professional, and High-End Logo Design",
                "Unlimited Custom Logo Design Concepts",
                "Unlimited Revisions",
                "Custom Color Palette & Typography Selection",
                "Specialized Logo Variations & Layouts",
                "Custom Icon & Symbol Design",
                "Brand Stationery Design (Business Card, Letterhead, Envelope)",
                "Custom Email Signature Design",
                "Social Media Profile & Cover Design",
                "All Final Files Formats (AI, PSD, EPS, SVG, PNG, JPG, PDF)",
                "Print & Web Ready Logo Files",
                "100% Unique Design Guarantee",
                "100% Satisfaction Guarantee",
                "100% Ownership Rights",
                "Dedicated Logo Design Support",
            ]),
        ],
        "faqTitle" => "Logo Design FAQs",
        "faqSubtitle" => "Learn about our logo design process.",

        "faqItems" => serviceFaqs('logo-design-solutions'),
    ],


    [
        "title" => "Illustration Design",
        "mata-title" => "Custom Illustration Design Services | Creative Converge",
        "mata-description" => "Bring ideas to life with custom digital illustrations, character and mascot design, editorial artwork, product visuals, and marketing illustrations.",
        "slug" => "illustration-design",
        "description" => "Creative illustration design that brings concepts, stories, and brand personalities to life through original visuals tailored to your audience and purpose.",
        "subtitle" => "Give Your Ideas a Look, a Personality, and a Life of Their Own.",
        "image" => "illustration.jpg",
        "bannerImage" => "assets/img/banner-illustration-design.webp",
        "sub_services" => [],
        "listTitle" => "Our Illustration Design Services Include:",
        "list" => [
            "Custom Digital Illustrations",
            "Brand & Commercial Illustrations",
            "Character & Mascot Design",
            "Editorial & Concept Illustrations",
            "Product & Explainer Illustrations",
            "Website & App Illustrations",
            "Marketing & Social Media Illustrations",
        ],
        "introTitle" => "Give Your Ideas a Look, a Personality, and a Life of Their Own.",
        "introText" => "Some ideas are easier to understand when you can see them. Our illustration work brings concepts, stories, and brand personalities to life through original visuals created with your audience and purpose in mind. From expressive characters to detailed editorial artwork, every illustration is designed to communicate something worth remembering.",
        "introImages" => [
            "assets/svg/illustration-fold.svg",
        ],
        "portfolio" => portfolioImgs('illustration'),
        "plans" => [
            plan("Basic Illustration", 149, [
                "1 Custom Illustration",
                "2 Concepts to Choose From",
                "2 Revisions",
                "JPG & PNG Files",
                "72 Hours Turnaround",
                "100% Satisfaction Guarantee",
            ]),
            plan("Standard Illustration", 299, [
                "3 Custom Illustrations",
                "Character or Scene Design",
                "Unlimited Revisions",
                "Vector Files (AI, EPS, SVG)",
                "Commercial Usage Rights",
                "48 to 72 Hours Turnaround",
                "Dedicated Support",
            ], true),
            plan("Premium Illustration", 499, [
                "6 Custom Illustrations",
                "Full Character Sheet & Poses",
                "Unlimited Revisions",
                "Print & Web Ready Files",
                "Storybook / Infographic Layout",
                "Source Files Included",
                "100% Ownership Rights",
                "Priority Support",
            ]),
            plan("Customized Illustration", '', [
                "CUSTOM ILLUSTRATION",
                "Complete Custom Illustration Design & Development",
                "Character Design, Mascot Design, Editorial Artwork, Product Illustrations, Brand Illustrations, or Marketing Illustrations (Any One)",
                "Unique, User Friendly, Creative, and High-End Visual Design",
                "Unlimited Custom Illustration Concepts",
                "Interactive and Engaging Visual Elements",
                "Special Artistic Styles and Effects",
                "Unlimited Stock Assets / Reference Images",
                "Custom Character and Scene Design",
                "Tailored Illustration Concepts Based on Your Brand",
                "Custom Artwork Creation and Development",
                "Original Illustration Design with a Personalized Creative Direction",
            ]),
        ],
        "faqItems" => serviceFaqs('illustration-design'),
    ],


    [
        "title" => "Web Design",
        "mata-title" => "Engage Your Audience with Distinctive Custom Web Design – Creative Converge",
        "mata-description" => "Get custom website design services featuring distinctive visuals, intuitive navigation, and responsive layouts tailored to engage your target audience.",
        "slug" => "web-design-solutions",
        "description" => "Your website has a job to do. It needs to tell your story, earn attention, and make the next step feel natural. At Creative Converge, we bring brand thinking, visual direction, and user experience together to create websites with a clear point of view.",
        "subtitle" => "From First Click to Lasting Impression, We Design for the Way People Think and Browse.",
        "image" => "web-design.jpg",
        "bannerImage" => "assets/img/banner-web-design.webp",
        "sub_services" => [],
        "listTitle" => "Our Web Design Services Include:",
        "list" => [
            "Custom Website Design",
            "UI/UX Design & User Journey Planning",
            "Responsive Web Design",
            "Landing Page Design",
            "E-commerce Website Design",
            "Website Redesign & Visual Refresh",
        ],
        "introTitle" => "From First Click to Lasting Impression, We Design for the Way People Think and Browse.",
        "introText" => "A great website needs to do more than look good. It should make your business easy to understand, help visitors find what they need, and give them a reason to take the next step. We bring together visual design, user experience, and thoughtful layouts to create websites that feel right for your brand and work for your audience.",
        "introImages" => [
            "assets/svg/web-design-fold.svg",
        ],
        "portfolio" => portfolioImgs('webdesign'),
        "plans" => [
            plan("Bronze", 499, [
                "2 Stock Assets/Images",
                "3 Page Website",
                "1 jQuery Slider Banner",
                "Contact/Query Form",
                "Complete W3C Certified HTML",
                "48 to 72 Hours TAT",
                "Complete Deployment",
                "100% Satisfaction Guarantee",
                "100% Unique Design Guarantee",
                "100% Money Back Guarantee *",
            ]),
            plan("Silver", 999, [
                "5 Stock Photos",
                "5 Page Website",
                "3 Banner Designs",
                "1 jQuery Slider Banner",
                "FREE Google Friendly Sitemap",
                "Complete W3C Certified HTML",
                "48 to 72 Hours TAT",
                "100% Satisfaction Guarantee",
                "100% Unique Design Guarantee",
                "100% Money Back Guarantee *",
                "Mobile Responsive will be Additional $200*",
                "CMS will be Additional $250*",
            ], true),
            plan("Gold", 1499, [
                "10 Unique Pages Website",
                "CMS / Admin Panel Support",
                "8 Stock Assets/Images",
                "5 Banner Designs",
                "1 jQuery Slider Banner",
                "FREE Google Friendly Sitemap",
                "Complete W3C Certified HTML",
                "48 to 72 Hours TAT",
                "Complete Deployment",
                "100% Satisfaction Guarantee",
                "100% Unique Design Guarantee",
                "100% Money Back Guarantee *",
                "Mobile Responsive will be Additional $200*",
            ]),
            plan("Platinum", 1999, [
                "Up to 15 unique pages Website",
                "Conceptual and Dynamic Website",
                "Mobile Responsive",
                "Online Reservation/Appointment Tool (Optional)",
                "Online Payment Integration (Optional)",
                "Custom Forms",
                "Lead Capturing Forms (Optional)",
                "Striking Hover Effects",
                "Newsletter Subscription (Optional)",
                "Newsfeed Integration",
                "Social Media Integration",
                "Search Engine Submission",
                "5 Stock Photos",
                "3 Unique Banner Designs",
                "1 jQuery Slider Banner",
                "Complete W3C Certified HTML",
                "48 to 72 Hours TAT",
                "Complete Deployment",
                "100% Satisfaction Guarantee",
                "100% Unique Design Guarantee",
                "100% Money Back Guarantee *",
            ]),
            plan("Titanium", 2499, [
                "15 to 20 Pages Website",
                "Custom Made, Interactive, Dynamic & High End Design",
                "Custom WP (or) Custom PHP Development",
                "1 jQuery Slider Banner",
                "Up to 10 Custom Made Banner Designs",
                "10 Stock Assets/Images",
                "Unlimited Revisions",
                "Special Hover Effects",
                "Content Management System (CMS)",
                "Online Appointment/Scheduling/Online Ordering Integration (Optional)",
                "Online Payment Integration (Optional)",
                "Multilingual (Optional)",
                "Custom Dynamic Forms (Optional)",
                "Signup Area (For Newsletters, Offers etc.)",
                "Search Bar",
                "Live Feeds of Social Networks Integration (Optional)",
                "Mobile Responsive",
                "FREE 5 Years Domain Name",
                "Free Google Friendly Sitemap",
                "Search Engine Submission",
                "Complete W3C Certified HTML",
                "Industry Specified Team of Expert Designers and Developers",
                "Complete Deployment",
                "Dedicated Accounts Manager",
                "100% Ownership Rights",
                "100% Satisfaction Guarantee",
                "100% Unique Design Guarantee",
                "100% Money Back Guarantee",
            ]),
            plan("Customized Web Portal ", 7999, [
                "WEBSITE",
                "Complete Custom Design & Development",
                "Dating Portal, Job Portal, Professional Network Portal, Social Network Portal, Restaurant Portal, Medical Portal, Enterprise Portal (Any One)",
                "Unique, User Friendly, Interactive, Dynamic, High End UI Design",
                "Unlimited Banner Designs",
                "Interactive Sliding Banners",
                "Special Hover Effects",
                "Unlimited Stock Assets/Images",
                "User Signup Area",
                "Client/User Dashboard Area",
                "Custom Coding and Development",
                "Content Management System (Custom)",
            ]),
            plan("Customized ", '', [
                "WEBSITE",
                "Complete Custom Design & Development",
                "Dating Portal, Job Portal, Professional Network Portal, Social Network Portal, Restaurant Portal, Medical Portal, Enterprise Portal (Any One)",
                "Unique, User Friendly, Interactive, Dynamic, High End UI Design",
                "Unlimited Banner Designs",
                "Interactive Sliding Banners",
                "Special Hover Effects",
                "Unlimited Stock Assets/Images",
                "User Signup Area",
                "Client/User Dashboard Area",
                "Custom Coding and Development",
                "Content Management System (Custom)",
            ]),
        ],
        "faqItems" => serviceFaqs(''),
    ],
    [
        "title" => "Web Design & Development",
        "meta-title" => "Web Development Services Behind the Experience",
        "meta-description" => "Power your online presence with professional web development services. We build secure, scalable digital experiences tailored to your business workflow.",
        "slug" => "web-design-development",
        "description" => "From business websites to complex digital platforms, Creative Converge turns ideas and designs into meaningful digital experiences. We bring brand strategy, visual direction, and user experience together to create websites that tell your story, capture attention, and guide visitors toward action. With clean implementation, practical functionality, responsive performance, and the right features for your business, we build digital experiences that work seamlessly and support your business goals.",
        "image" => "web-development.jpg",
        "bannerImage" => "assets/img/banner-web-development.webp",
        "listTitle" => "Our Web Design & Development Services include:",
        "list" => [
            "Custom Website Development",
            "eCommerce Development",
            "CMS & WordPress Development",
            "Custom Web Applications",
            "Web Portal Development",
            "API Integration & Third-Party Connectivity",
            "Website Maintenance & Technical Support",
        ],
        "introImages" => [
            "assets/svg/web-development-fold.svg",
        ],
        "portfolio" => portfolioImgs('webdeveloper'),
        "plans" => [
            plan("Bronze", 499, [
                "2 Stock Assets/Images",
                "3 Page Website",
                "1 jQuery Slider Banner",
                "Contact/Query Form",
                "Complete W3C Certified HTML",
                "48 to 72 Hours TAT",
                "Complete Deployment",
                "100% Satisfaction Guarantee",
                "100% Unique Design Guarantee",
                "100% Money Back Guarantee *",
            ]),
            plan("Silver", 999, [
                "5 Stock Photos",
                "5 Page Website",
                "3 Banner Designs",
                "1 jQuery Slider Banner",
                "FREE Google Friendly Sitemap",
                "Complete W3C Certified HTML",
                "48 to 72 Hours TAT",
                "100% Satisfaction Guarantee",
                "100% Unique Design Guarantee",
                "100% Money Back Guarantee *",
                "Mobile Responsive will be Additional $200*",
                "CMS will be Additional $250*",
            ], true),
            plan("Gold", 1499, [
                "10 Unique Pages Website",
                "CMS / Admin Panel Support",
                "8 Stock Assets/Images",
                "5 Banner Designs",
                "1 jQuery Slider Banner",
                "FREE Google Friendly Sitemap",
                "Complete W3C Certified HTML",
                "48 to 72 Hours TAT",
                "Complete Deployment",
                "100% Satisfaction Guarantee",
                "100% Unique Design Guarantee",
                "100% Money Back Guarantee *",
                "Mobile Responsive will be Additional $200*",
            ]),
            plan("Platinum", 1999, [
                "Up to 15 unique pages Website",
                "Conceptual and Dynamic Website",
                "Mobile Responsive",
                "Online Reservation/Appointment Tool (Optional)",
                "Online Payment Integration (Optional)",
                "Custom Forms",
                "Lead Capturing Forms (Optional)",
                "Striking Hover Effects",
                "Newsletter Subscription (Optional)",
                "Newsfeed Integration",
                "Social Media Integration",
                "Search Engine Submission",
                "5 Stock Photos",
                "3 Unique Banner Designs",
                "1 jQuery Slider Banner",
                "Complete W3C Certified HTML",
                "48 to 72 Hours TAT",
                "Complete Deployment",
                "100% Satisfaction Guarantee",
                "100% Unique Design Guarantee",
                "100% Money Back Guarantee *",
            ]),
            plan("Titanium", 2499, [
                "15 to 20 Pages Website",
                "Custom Made, Interactive, Dynamic & High End Design",
                "Custom WP (or) Custom PHP Development",
                "1 jQuery Slider Banner",
                "Up to 10 Custom Made Banner Designs",
                "10 Stock Assets/Images",
                "Unlimited Revisions",
                "Special Hoover Effects",
                "Content Management System (CMS)",
                "Online Appointment/Scheduling/Online Ordering Integration (Optional)",
                "Online Payment Integration (Optional)",
                "Multilingual (Optional)",
                "Custom Dynamic Forms (Optional)",
                "Signup Area (For Newsletters, Offers etc.)",
                "Search Bar",
                "Live Feeds of Social Networks Integration (Optional)",
                "Mobile Responsive",
                "FREE 5 Years Domain Name",
                "Free Google Friendly Sitemap",
                "Search Engine Submission",
                "Complete W3C Certified HTML",
                "Industry Specified Team of Expert Designers and Developers",
                "Complete Deployment",
                "Dedicated Accounts Manager",
                "100% Ownership Rights",
                "100% Satisfaction Guarantee",
                "100% Unique Design Guarantee",
                "100% Money Back Guarantee",
            ]),
            plan("Customized Web Portal ", 7999, [
                "WEBSITE",
                "Complete Custom Design & Development",
                "Dating Portal, Job Portal, Professional Network Portal, Social Network Portal, Restaurant Portal, Medical Portal, Enterprise Portal (Any One)",
                "Unique, User Friendly, Interactive, Dynamic, High End UI Design",
                "Unlimited Banner Designs",
                "Interactive Sliding Banners",
                "Special Hover Effects",
                "Unlimited Stock Assets/Images",
                "User Signup Area",
                "Client/User Dashboard Area",
                "Custom Coding and Development",
                "Content Management System (Custom)",
            ]),
            plan("Customized ", '', [
                "WEBSITE",
                "Complete Custom Design & Development",
                "Dating Portal, Job Portal, Professional Network Portal, Social Network Portal, Restaurant Portal, Medical Portal, Enterprise Portal (Any One)",
                "Unique, User Friendly, Interactive, Dynamic, High End UI Design",
                "Unlimited Banner Designs",
                "Interactive Sliding Banners",
                "Special Hover Effects",
                "Unlimited Stock Assets/Images",
                "User Signup Area",
                "Client/User Dashboard Area",
                "Custom Coding and Development",
                "Content Management System (Custom)",
            ]),
        ],
        "faqItems" => serviceFaqs('web-design-development'),

        "sub_services" => [


            [
                "title" => "Laravel",
                "mata-title" => "Rock-Solid Foundations for Complex Web Apps – Creative Converge Laravel Experts",
                "mata-description" => "Build robust web applications and APIs. Our Laravel development services deliver structured foundations and custom workflows tailored to your team.",
                "slug" => "laravel",
                "description" => "A Laravel development agency in Dallas should be built on a foundation your team can understand and extend. Our Laravel development services use the framework’s structured approach to help organize application logic and create tailored solutions for your business workflows.",
                "subtitle" => "Laravel Development Services Built Around Your Business Needs",
                "image" => "laravel.jpg",
                "bannerImage" => "assets/img/banner-laravel.webp",
                "sub_services" => [],
                "introTitle" => "Laravel Development Services Built Around Your Business Needs",
                "introText" => "When your business outgrows basic website functionality, you need a solution that can handle more complex requirements without making everyday operations harder. Creative Converge offers custom Laravel web application development services for businesses that need custom web applications, reliable backend systems, and features built to the way they operate.",
                "listTitle" => "Our Laravel Development Services Include:",
                "list" => [
                    "Custom Laravel Development",
                    "Laravel Web Application Development",
                    "Laravel API Development & Integration",
                    "Laravel Security & Authentication",
                    "Laravel Performance Optimization",
                    "Laravel Maintenance & Upgrades",
                ],

                "introImages" => "assets/svg/laravel-fold.svg",
                "portfolioLabel" => "Laravel",
                "portfolio" => portfolioImgs('laravel'),
                // "plans" => [
                //     plan("Laravel Starter", 999, [
                //         "Up to 5 Modules / Pages",
                //         "User Authentication & Roles",
                //         "Admin Dashboard",
                //         "MySQL Database Design",
                //         "Mobile Responsive UI",
                //         "Complete Deployment",
                //     ]),
                //     plan("Laravel Business", 2499, [
                //         "Up to 12 Modules",
                //         "Custom Admin Panel",
                //         "REST API Development",
                //         "Payment Gateway Integration",
                //         "Email & Notification System",
                //         "Third-Party API Integration",
                //         "1 Month Free Maintenance",
                //         "Dedicated Support",
                //     ], true),
                //     plan("Laravel Enterprise", 4999, [
                //         "Custom CRM / ERP System",
                //         "Multi-Role Access Control",
                //         "Queue, Cache & Job Optimization",
                //         "Advanced Reports & Analytics",
                //         "API & Microservice Architecture",
                //         "Security Audit & Hardening",
                //         "3 Months Free Maintenance",
                //         "Full Source Code Access",
                //         "24/7 Priority Support",
                //     ]),
                // ],
                "faqItems" => serviceFaqs('laravel'),
            ],


            [
                "title" => "Node.js Development",
                "mata-title" => "Never Settle for Slow – High-Performance Node.js Engineering by Creative Converge",
                "mata-description" => "Power real-time web applications. Get custom Node.js development services for APIs, server-side processing, and seamless digital product experiences.",
                "slug" => "node-js",
                "description" => "As a Node.js development agency in Dallas, we create server-side applications that support your business needs with a practical architecture and a clear plan for future changes.",
                "subtitle" => "Node.js Development Services for Fast, Reliable Web Applications",
                "image" => "node-js.jpg",
                "bannerImage" => "assets/img/banner-node-js.webp",
                "sub_services" => [],
                "introTitle" => "Node.js Development Services for Fast, Reliable Web Applications",
                "introText" => "When your application needs to handle frequent requests, exchange data in real time, or support growing user activity, the technology behind it matters. Creative Converge delivers custom Node.js application development services for businesses that need responsive applications, efficient server-side processing, and dependable integrations.",
                "listTitle" => "Our Node.js Development Services Include:",
                "list" => [
                    "Custom Node.js Development",
                    "Practical Application Development",
                    "Node.js API Development",
                    "Backend Architecture & Database Integration",
                    "Node.js Security & Authentication",
                    "Node.js Performance & Maintenance",
                ],

                "introImages" => "assets/svg/nodejs-fold.svg",
                "portfolioLabel" => "Node JS",
                "portfolio" => portfolioImgs('nodejs'),
                // "plans" => [
                //     plan("Node Starter", 899, [
                //         "REST API with Express.js",
                //         "Up to 10 Endpoints",
                //         "JWT Authentication",
                //         "MongoDB / MySQL Integration",
                //         "API Documentation",
                //         "Complete Deployment",
                //     ]),
                //     plan("Node Business", 2199, [
                //         "Up to 30 API Endpoints",
                //         "Real-Time Features (Socket.io)",
                //         "GraphQL Integration",
                //         "Payment Gateway Integration",
                //         "Role-Based Access Control",
                //         "Third-Party API Integration",
                //         "1 Month Free Maintenance",
                //         "Dedicated Support",
                //     ], true),
                //     plan("Node Enterprise", 4499, [
                //         "Microservices Architecture",
                //         "Real-Time Chat / Streaming Apps",
                //         "Message Queues & Caching (Redis)",
                //         "Docker & CI/CD Setup",
                //         "Load Testing & Optimization",
                //         "Security Audit & Hardening",
                //         "3 Months Free Maintenance",
                //         "Full Source Code Access",
                //         "24/7 Priority Support",
                //     ]),
                // ],
                "faqItems" => serviceFaqs('node-js'),
            ],


            [
                "title" => "Custom PHP Development",
                "mata-title" => "Command Complex Systems with Precision Custom PHP – Creative Converge Dallas",
                "mata-description" => "Get scalable solutions built around your business logic. Our custom PHP development services support specialized workflows and existing system integrations.",
                "slug" => "custom-php-development",
                "description" => "As a top-class custom PHP development agency in Dallas, we shape website features and application logic around your requirements, with an emphasis on practical functionality and code your team can maintain.",
                "subtitle" => "Custom PHP Development That Fits the Way Your Business Works",
                "image" => "custom-php.jpg",
                "bannerImage" => "assets/img/banner-custom-php.webp",
                "sub_services" => [],
                "introTitle" => "Custom PHP Development That Fits the Way Your Business Works",
                "introText" => "When readily available software can't handle your requirements, a customized solution can make all the difference. Creative Converge provides custom PHP development services for businesses that need tailored functionality, smoother workflows, and greater control over their web applications.",
                "listTitle" => "Our Custom PHP Development Services Include:",
                "list" => [
                    "Custom PHP Web Development",
                    "PHP Application Development",
                    "PHP API Development & Integration",
                    "PHP Security & Maintenance",
                    "PHP Upgrades & Feature Enhancements",
                    "PHP Code Optimization & Troubleshooting",
                ],

                "introImages" => "assets/svg/custom-php-fold.svg",

                "portfolioLabel" => "Custom PHP",
                "portfolio" => portfolioImgs('php'),
                // "plans" => [
                //     plan("PHP Starter", 699, [
                //         "Up to 5 Dynamic Pages",
                //         "MySQL Database Setup",
                //         "Admin Login Panel",
                //         "Contact / Query Forms",
                //         "Mobile Responsive",
                //         "Complete Deployment",
                //     ]),
                //     plan("PHP Business", 1799, [
                //         "Up to 15 Dynamic Pages",
                //         "Custom Admin Panel (CRUD)",
                //         "User Registration & Login",
                //         "Payment Gateway Integration",
                //         "Third-Party API Integration",
                //         "SEO Optimization",
                //         "1 Month Free Maintenance",
                //         "Dedicated Support",
                //     ], true),
                //     plan("PHP Enterprise", 3799, [
                //         "Complete Custom Web Portal",
                //         "Advanced Database Architecture",
                //         "Multi-Role User Management",
                //         "Reports, Charts & Exports",
                //         "Legacy Code Migration",
                //         "Security Audit & Hardening",
                //         "3 Months Free Maintenance",
                //         "Full Source Code Access",
                //         "24/7 Priority Support",
                //     ]),
                // ],
                "faqItems" => serviceFaqs('custom-php-development'),
            ],


            [
                "title" => "Next.js Development",
                "mata-title" => "Instant Speed Meets Interactive UI – Next.js Development by Creative Converge",
                "mata-description" => "Build lightning-fast websites and web apps. Our Next.js development services combine content-focused builds, interactive UI, and high performance.",
                "slug" => "next-js",
                "description" => "At Creative Converge, we use Next.js to build modern web experiences with thoughtful architecture, efficient rendering, and the flexibility to support evolving business needs.",
                "subtitle" => "Built for the Experience You Want to Deliver.",
                "image" => "next-js.jpg",
                "bannerImage" => "assets/img/banner-nextjs.webp",
                "sub_services" => [],
                "introTitle" => "Built for the Experience You Want to Deliver.",
                "introText" => "The challenge isn't simply getting a website online. It's making sure the right content reaches users efficiently, pages respond as expected, and new functionality doesn't turn into a technical headache down the road.",
                "listTitle" => "What We Can Build With Next.js:",
                "list" => [
                    "Custom Next.js Development",
                    "High-Performance Websites",
                    "Server-Side & Static Rendering",
                    "Interactive Web Applications",
                    "API & Backend Integration",
                    "Headless CMS Integration",
                    "Ongoing Improvements & Maintenance",
                ],

                "introImages" => "assets/svg/nextjs-fold.svg",
                "portfolioLabel" => "Next.js",
                "portfolio" => portfolioImgs('nextjs'),
                // "plans" => [
                //     plan("Next.js Starter", 999, [
                //         "Up to 5 Page Website",
                //         "Static Site Generation (SSG)",
                //         "Tailwind CSS UI",
                //         "Technical SEO & Meta Setup",web-design-solutions
                //         "Mobile Responsive",
                //         "Vercel Deployment",
                //     ]),
                //     plan("Next.js Business", 2299, [
                //         "Up to 12 Pages / Routes",
                //         "Server-Side Rendering (SSR)",
                //         "Headless CMS Integration",
                //         "API Routes & Forms",
                //         "Authentication Setup",
                //         "Core Web Vitals Optimization",
                //         "1 Month Free Maintenance",
                //         "Dedicated Support",
                //     ], true),
                //     plan("Next.js Enterprise", 4699, [
                //         "Full-Stack Next.js Application",
                //         "Database & ORM Integration",
                //         "Advanced Auth & Role Management",
                //         "Payment & Third-Party Integrations",
                //         "Multi-Language (i18n) Support",
                //         "CI/CD & Performance Monitoring",
                //         "3 Months Free Maintenance",
                //         "Full Source Code Access",
                //         "24/7 Priority Support",
                //     ]),
                // ],
                "faqItems" => serviceFaqs('next-js'),
            ],


            [
                "title" => "WordPress Development",
                "mata-title" => "Manageable, Fast, and Scalable WordPress Websites – Creative Converge Dallas",
                "mata-description" => "WordPress development without unnecessary theme weight. Get a manageable custom site, carefully chosen plugins and clean structure with room to grow.",
                "slug" => "wordpress-development",
                "description" => "Your website should do more than look good; it should make running your business easier. Creative Converge is a WordPress development company that builds websites around your goals, your audience, and the way you work.",
                "subtitle" => "WordPress Websites Built to Work as Hard as You Do.",
                "image" => "wordpress-development.jpg",
                "bannerImage" => "assets/img/banner-wordpress.webp",
                "sub_services" => [],
                "introTitle" => "Your Website Should Work as Hard as You Do.",
                "introText" => "WordPress gives you flexibility, but flexibility without strategy can quickly become complicated. We build WordPress websites that are clean under the hood, easy to manage, and designed to grow with your business. No clunky themes, unnecessary plugins, or avoidable performance issues. Just a solid, scalable website built with speed, search visibility, and simple content updates in mind.",
                "listTitle" => "Our WordPress Development Services Include:",
                "list" => [
                    "Custom WordPress Theme Development",
                    "Website Speed & SEO Optimization",
                    "Clean, Scalable Code Structure",
                    "Easy Backend Content Management",
                    "Security & Performance Best Practices",
                ],
                "introImages" => "assets/svg/wordpress-fold.svg",
                "portfolioLabel" => "WordPress",
                "portfolio" => portfolioImgs('wordpress'),
                // "plans" => [
                //     plan("WordPress Starter", 399, [
                //         "Up to 5 Page WordPress Website",
                //         "Premium Theme Customization",
                //         "Contact Form",
                //         "Basic SEO Setup (Yoast / RankMath)",
                //         "Mobile Responsive",
                //         "Complete Deployment",
                //     ]),
                //     plan("WordPress Business", 899, [
                //         "Up to 10 Page WordPress Website",
                //         "Custom Theme Design",
                //         "Elementor / Gutenberg Page Builder",
                //         "Blog & Portfolio Setup",
                //         "Speed Optimization",
                //         "Security Hardening",
                //         "1 Month Free Maintenance",
                //         "Dedicated Support",
                //     ], true),
                //     plan("WordPress Enterprise", 1799, [
                //         "Up to 20 Page Custom Website",
                //         "Fully Custom Theme from Scratch",
                //         "Bespoke Plugin Development",
                //         "Membership / Booking Features",
                //         "Multilingual Support",
                //         "Advanced SEO & Schema Markup",
                //         "3 Months Free Maintenance",
                //         "Full Source Code Access",
                //         "24/7 Priority Support",
                //     ]),
                // ],
                "faqItems" => serviceFaqs('wordpress-development'),
            ],


            [
                "title" => "Shopify",
                "mata-title" => "Built to Sell. Designed to Impress. – Custom Shopify Development by Creative Converge",
                "mata-description" => "Shopify development for distinctive storefronts, considered product pages, smooth checkout and integrations that help your team manage day-to-day selling.",
                "slug" => "shopify",
                "description" => "Selling online should feel like an opportunity, not a juggling act. Creative Converge delivers Shopify development services for businesses that want a distinctive storefront, practical selling tools, and a store that's easier to run day-to-day.",
                "subtitle" => "Distinctive Shopify Stores Designed for Better Shopping Experiences.",
                "image" => "shopify.jpg",
                "bannerImage" => "assets/img/banner-shopify.webp",
                "sub_services" => [],
                "introTitle" => "If Your Store Looks Good but Doesn't Sell, It's Just Decor.",
                "introText" => "A Shopify store isn't about aesthetics alone. It's about flow, trust, and momentum. We design stores that guide customers naturally from just browsing to checkout complete. Every product page, every scroll, and every click has a purpose. With clean layouts, persuasive visuals, and a smooth checkout experience, we help reduce friction and make shopping easier for your customers.",
                "listTitle" => "Our Shopify Development Services Include:",
                "list" => [
                    "Custom Shopify Theme Customization",
                    "Conversion-Focused Product Page Layouts",
                    "Payment Gateway Setup",
                    "Cart Abandonment Optimization",
                    "Mobile-First Store Design",
                ],
                "introImages" => "assets/svg/shopify-fold.svg",
                "portfolioLabel" => "Shopify",
                "portfolio" => portfolioImgs('shopify'),
                "plans" => [
                    plan("Shopify Starter", 499, [
                        "Complete Store Setup",
                        "Premium Theme Customization",
                        "Up to 25 Product Uploads",
                        "Payment Gateway Setup",
                        "Mobile Responsive",
                        "Complete Deployment",
                    ]),
                    plan("Shopify Business", 1199, [
                        "Custom Shopify Theme Design",
                        "Up to 100 Product Uploads",
                        "App Integration & Configuration",
                        "Shipping & Tax Setup",
                        "Abandoned Cart Recovery Setup",
                        "Basic SEO Optimization",
                        "1 Month Free Maintenance",
                        "Dedicated Support",
                    ], true),
                    plan("Shopify Enterprise", 2499, [
                        "Fully Custom Liquid Theme",
                        "Unlimited Product Uploads",
                        "Custom App / Script Development",
                        "Store Migration to Shopify",
                        "CRO & Checkout Optimization",
                        "Multi-Currency & Multi-Language",
                        "3 Months Free Maintenance",
                        "24/7 Priority Support",
                    ]),
                ],
                "faqItems" => serviceFaqs('shopify'),
            ],


            [
                "title" => "Magento",
                "mata-title" => "Conquer Complex Catalogs and High Traffic – Magento Development by Creative Converge Dallas",
                "mata-description" => "Scale your ambitious store with Magento development. We specialize in complex catalogs, custom extensions, performance tuning, and seamless migrations.",
                "slug" => "magento",
                "description" => "Creative Converge provides Magento development services for businesses looking for greater control over their eCommerce operations. We build tailored storefronts, configure essential features, and shape store functionality around the way your business sells.",
                "subtitle" => "Tailored Magento Solutions for Growing Businesses.",
                "image" => "magento.jpg",
                "bannerImage" => "assets/img/banner-magento.webp",
                "sub_services" => [],
                "introTitle" => "Advanced E-Commerce for Growing Enterprises.",
                "introText" => "Magento is powerful, but it works best when structured correctly. We build enterprise-level online stores designed to support complex catalogs and demanding traffic requirements. From backend product configuration to secure checkout architecture, we focus on performance, reliable functionality, and long-term scalability.",
                "listTitle" => "Our Magento Development Services Include:",
                "list" => [
                    "Custom Magento Configuration",
                    "Multi-Product Inventory Management",
                    "Secure Checkout & Transaction Systems",
                    "API & Third-Party Integrations",
                    "Performance Optimization",
                ],
                "introImages" => "assets/svg/magento-fold.svg",
                "portfolioLabel" => "Magento",
                "portfolio" => portfolioImgs('magento'),
                // "plans" => [
                //     plan("Magento Starter", 1499, [
                //         "Magento Store Installation & Setup",
                //         "Theme Customization",
                //         "Up to 50 Product Uploads",
                //         "Payment & Shipping Setup",
                //         "Mobile Responsive",
                //         "Complete Deployment",
                //     ]),
                //     plan("Magento Business", 3499, [
                //         "Custom Magento Theme Design",
                //         "Up to 500 Product Uploads",
                //         "Custom Extension Setup",
                //         "Multi-Store Configuration",
                //         "Third-Party Integrations",
                //         "Speed & Server Optimization",
                //         "1 Month Free Maintenance",
                //         "Dedicated Support",
                //     ], true),
                //     plan("Magento Enterprise", 6999, [
                //         "Fully Custom Magento Store",
                //         "B2B & B2C Features",
                //         "ERP / CRM Integration",
                //         "Custom Module Development",
                //         "Advanced Catalog & Inventory Setup",
                //         "Security Audit & Hardening",
                //         "3 Months Free Maintenance",
                //         "24/7 Priority Support",
                //     ]),
                // ],
                "faqItems" => serviceFaqs('magento'),
            ],


            [
                "title" => "WooCommerce",
                "mata-title" => "Stop Settling for Clunky Carts, Get Custom WooCommerce Stores by Creative Converge Dallas",
                "mata-description" => "WooCommerce development that turns WordPress into a store built for your brand, with custom design, product setup, payment options and a smoother checkout flow.",
                "slug" => "woocommerce",
                "description" => "At Creative Converge, we develop WooCommerce stores that bring your products, customer experience, and day-to-day operations together, giving you more control over how your online business works.",
                "subtitle" => "Flexible WooCommerce Stores Built Around Your Business.",
                "image" => "woocommerce.jpg",
                "bannerImage" => "assets/img/banner-woocommerce.webp",
                "sub_services" => [],
                "introTitle" => "What Could Your WordPress Site Become With WooCommerce?",
                "introText" => "Already like WordPress but ready to start selling? Our WooCommerce development services can help turn your site into a store that feels like a natural extension of your brand. We focus on product discovery, useful store features, and manageable workflows from catalog to checkout.",
                "listTitle" => "Our WooCommerce Development Services Include:",
                "list" => [
                    "WooCommerce Store Setup",
                    "WooCommerce Website Design",
                    "WooCommerce Speed Optimization",
                    "WooCommerce Troubleshooting & Customization",
                    "Product Catalog & Store Functionality",
                    "WooCommerce Maintenance & Support",
                ],
                "introImages" => "assets/svg/woocommerce-fold.svg",
                "portfolioLabel" => "WooCommerce",
                "portfolio" => portfolioImgs('woocommerce'),
                // "plans" => [
                //     plan("WooCommerce Starter", 499, [
                //         "Complete Store Setup",
                //         "Theme Customization",
                //         "Up to 25 Product Uploads",
                //         "Payment Gateway Setup",
                //         "Mobile Responsive",
                //         "Complete Deployment",
                //     ]),
                //     plan("WooCommerce Business", 1099, [
                //         "Custom Store Design",
                //         "Up to 100 Product Uploads",
                //         "Shipping & Tax Configuration",
                //         "Coupons & Discount Setup",
                //         "Checkout Optimization",
                //         "Basic SEO Optimization",
                //         "1 Month Free Maintenance",
                //         "Dedicated Support",
                //     ], true),
                //     plan("WooCommerce Enterprise", 2299, [
                //         "Fully Custom Store & Theme",
                //         "Unlimited Product Uploads",
                //         "Custom Plugin Development",
                //         "Subscriptions & Memberships",
                //         "Multi-Vendor Marketplace Option",
                //         "Speed & Security Optimization",
                //         "3 Months Free Maintenance",
                //         "24/7 Priority Support",
                //     ]),
                // ],
                "faqItems" => serviceFaqs('woocommerce'),
            ],


            [
                "title" => "CMS Development",
                "mata-title" => "Stop Fighting Your Website: Intuitive Custom CMS Solutions by Creative Converge Dallas",
                "mata-description" => "Take control of your content. Our CMS development services provide intuitive admin dashboards and asset management tailored to your team's workflow.",
                "slug" => "cms-development",
                "description" => "Creative Converge provides CMS development services that help businesses manage website content with less effort and greater control.",
                "subtitle" => "Flexible CMS Solutions Designed Around Your Workflow.",
                "image" => "cms-development.jpg",
                "bannerImage" => "assets/img/banner-cms.webp",
                "sub_services" => [],
                "introTitle" => "Manage Your Content Without Technical Complexity.",
                "introText" => "A Content Management System allows you to update text, images, blogs, or products without touching code. We customize CMS platforms to match your business model. Instead of overwhelming dashboards, we simplify your backend experience while maintaining the functionality your business needs.",
                "listTitle" => "Our CMS Development Services Include:",
                "list" => [
                    "Custom CMS Configuration",
                    "Intuitive Admin Interface",
                    "Flexible Content Editing",
                    "Media & Asset Management",
                    "Secure Database Structure",
                ],

                "introImages" => "assets/svg/cms-fold.svg",

                "portfolioLabel" => "CMS",
                "portfolio" => portfolioImgs('cms'),
                // "plans" => [
                //     plan("CMS Starter", 799, [
                //         "Custom Admin Panel",
                //         "Manage Pages, Blogs & Media",
                //         "Single User Role",
                //         "SEO Fields (Title, Meta)",
                //         "Mobile Responsive Admin",
                //         "Complete Deployment",
                //     ]),
                //     plan("CMS Business", 1799, [
                //         "Custom Admin Dashboard",
                //         "Multi-User Access Control",
                //         "Content Approval Workflow",
                //         "Media Library & Menu Builder",
                //         "API Integration",
                //         "Activity Logs",
                //         "1 Month Free Maintenance",
                //         "Dedicated Support",
                //     ], true),
                //     plan("CMS Enterprise", 3499, [
                //         "Fully Custom / Headless CMS",
                //         "Advanced Role & Permission System",
                //         "Multi-Language & Multi-Site Support",
                //         "CMS Migration from Old Platform",
                //         "Third-Party Systems Integration",
                //         "Security Audit & Hardening",
                //         "3 Months Free Maintenance",
                //         "24/7 Priority Support",
                //     ]),
                // ],
                "faqItems" => serviceFaqs('cms-development'),
            ],


            [
                "title" => "Website Maintenance",
                "mata-title" => "Proactive Security, Backups, and Updates – Custom Website Maintenance by Creative Converge Dallas",
                "mata-description" => "Keep your site secure, stable, and up to date. Our website maintenance services cover routine updates, security checks, and technical backups.",
                "slug" => "website-maintenance",
                "description" => "Our website maintenance services cover the practical tasks involved in maintaining your digital presence, from publishing fresh information to troubleshooting technical faults and managing essential website components.",
                "subtitle" => "Reliable Website Care to Keep Your Business Running Smoothly.",
                "image" => "website-maintenance.jpg",
                "bannerImage" => "assets/img/banner-website-maintenance.webp",
                "sub_services" => [],
                "introTitle" => "Because 'Set It and Forget It' Doesn't Work Online.",
                "introText" => "Websites aren't a one-and-done deal. They need regular updates, security checks, and performance tuning to keep running smoothly. At Creative Converge, our experts help keep your site secure, functional, and up to date so you're better prepared to handle technical issues before they disrupt your business.",
                "listTitle" => "Our Website Maintenance Services Include:",
                "list" => [
                    "Routine System Updates",
                    "Security Monitoring & Patching",
                    "Backup Scheduling",
                    "Performance Audits",
                    "Technical Troubleshooting",
                ],
                "introImages" => "assets/svg/website-maintenance-fold.svg",
                "portfolioLabel" => "Maintenance",
                "portfolio" => portfolioImgs('maintenance'),
                "plans" => [
                    plan("Basic Care (Monthly)", 39.99, [
                        "Daily Website Maintenance",
                        "WordPress / Plugin Updates",
                        "Security + Hacker Defense",
                        "Daily Backups & Restore",
                        "24/7 Monitoring",
                        "Daily Malware Scans",
                        "Daily Malware Removal",
                        "Monthly Website Report",
                        "404 Detection",
                        "WordPress Version Upgrade",
                        "Managed Server 1GB",
                        "Turnaround: 2 Business Days",
                        "Edits & Support: 30 Minutes / Month",
                        "2GB Bandwidth",
                        "Dedicated Account Manager",
                        "Up to 40 Stock Images",
                        "Complete W3C Certified HTML",
                        "Complete Deployment",
                        "100% Satisfaction Guarantee",
                        "100% Unique Design Guarantee",
                        "Money Back Guarantee",
                    ]),
                    plan("STARTUP (Monthly)", 59.99, [
                        "Daily Website Maintenance",
                        "WordPress / Plugin Updates",
                        "Security + Hacker Defense",
                        "Daily Backups & Restore",
                        "24/7 Monitoring",
                        "Daily Malware Scans",
                        "Daily Malware Removal",
                        "Monthly Website Report",
                        "404 Detection",
                        "WordPress Version Upgrade",
                        "Managed Server 2GB",
                        "Speed Optimization",
                        "Hide Login & Admin",
                        "Turnaround: 1 Business Day",
                        "Edits & Support: 60 Minutes / Month",
                        "Performance Scan",
                        "4GB Bandwidth",
                        "Dedicated Account Manager",
                        "Up to 40 Stock Images",
                        "Complete W3C Certified HTML",
                        "Complete Deployment",
                        "100% Satisfaction Guarantee",
                        "100% Unique Design Guarantee",
                        "Money Back Guarantee",
                    ], true),
                    plan("PROFESSIONAL (Monthly)", 99.99, [
                        "Daily Website Maintenance",
                        "WordPress / Plugin Updates",
                        "Security + Hacker Defense",
                        "Daily Backups & Restore",
                        "24/7 Monitoring",
                        "Daily Malware Scans",
                        "Monthly Website Report",
                        "404 Detection",
                        "WordPress Version Upgrade",
                        "Managed Server 5GB",
                        "Speed Optimization",
                        "Hide Login & Admin",
                        "Turnaround: 12 Hours",
                        "Edits & Support: 120 Minutes / Month",
                        "Performance Scan",
                        "8GB Bandwidth",
                        "Dedicated Account Manager",
                        "Up to 40 Stock Images",
                        "Complete W3C Certified HTML",
                        "Complete Deployment",
                        "100% Satisfaction Guarantee",
                        "100% Unique Design Guarantee",
                        "Money Back Guarantee",
                    ]),
                    plan("ELITE WEBSITE (Monthly)", 149.99, [
                        "Daily Website Maintenance",
                        "WordPress / Plugin Updates",
                        "Security + Hacker Defense",
                        "Daily Backups & Restore",
                        "24/7 Monitoring",
                        "Daily Malware Scans",
                        "Monthly Website Report",
                        "404 Detection",
                        "WordPress Version Upgrade",
                        "Managed Server 20GB",
                        "Speed Optimization",
                        "Hide Login & Admin",
                        "Turnaround: 12 Hours",
                        "Edits & Support: Unlimited Support",
                        "Performance Scan + Performance Report",
                        "Unlimited Bandwidth",
                        "Dedicated Account Manager",
                        "Up to 40 Stock Images",
                        "Complete W3C Certified HTML",
                        "Complete Deployment",
                        "100% Satisfaction Guarantee",
                        "100% Unique Design Guarantee",
                        "Money Back Guarantee",
                    ]),
                ],
                "faqItems" => serviceFaqs('website-maintenance'),
            ],

        ], // end sub_services
    ],     // end Web Developer Solutions
    [
        "title" => "Branding",
        "mata-title" => "Branding Services Beyond the Logo",
        "mata-description" => "Shape how people perceive your business. Our branding services unite positioning, voice, and visual identity for a consistent brand at every touchpoint.",
        "slug" => "branding",
        "description" => "A brand is more than a fascinating logo. It’s the sentiments people take away. Our branding services bring strategy and design together to give your identity a clear point of view wherever customers encounter it.",
        "image" => "branding.jpg",
        "bannerImage" => "assets/img/banner-branding.webp",
        "sub_services" => [],
        "listTitle" => "Our Branding Services Include:",
        "list" => [
            "Brand Strategy & Positioning",
            "Logo Design & Visual Identity",
            "Brand Identity Design",
            "Brand Messaging & Tone of Voice",
            "Brand Refresh & Rebranding",
            "Modern Brand Identity Systems",
        ],
        "introImages" => [
            "assets/svg/branding-fold.svg",
        ],
        "portfolio" => portfolioImgs('branding'),
        "plans" => [
            plan("Brand Starter", 399, [
                "Custom Logo Design",
                "Brand Color Palette & Fonts",
                "Business Card Design",
                "Letterhead & Envelope",
                "Social Media Profile Kit",
                "3 Revisions",
            ]),
            plan("Brand Professional", 799, [
                "Premium Logo Design (6 Concepts)",
                "Complete Brand Style Guide",
                "Full Stationery Set",
                "Social Media Kit (Profile + Covers)",
                "Brochure / Flyer Design",
                "Email Signature",
                "Unlimited Revisions",
                "Dedicated Account Manager",
            ], true),
            plan("Brand Premium", 1499, [
                "Logo + Brand Identity System",
                "Detailed Brand Guidelines Book",
                "Packaging / Label Design",
                "Complete Marketing Collateral",
                "Presentation Template",
                "Brand Messaging & Tagline",
                "Unlimited Revisions",
                "Priority 24/7 Support",
            ]),
            plan("Customized Branding", '', [
                "CUSTOM BRANDING",
                "Complete Custom Branding Strategy & Identity Development",
                "Brand Strategy, Brand Positioning, Visual Identity, Brand Messaging, or Complete Branding Solutions (Any One)",
                "Unique, Creative, Professional, and High-End Brand Identity Design",
                "Unlimited Custom Logo Design Concepts",
                "Custom Brand Color Palette & Typography Selection",
                "Complete Brand Identity System",
                "Custom Brand Guidelines & Style Guide",
                "Brand Messaging & Tone of Voice Development",
                "Custom Business Card, Letterhead & Envelope Design",
                "Social Media Branding Kit (Profile & Cover Designs)",
                "Custom Brochure, Flyer & Marketing Collateral Design",
                "Packaging & Label Design",
                "Custom Email Signature Design",
                "Brand Refresh & Rebranding Solutions",
                "Consistent Branding Across All Digital & Print Platforms",
                "All Final Files Formats (AI, PSD, EPS, SVG, PNG, JPG, PDF)",
                "100% Unique Design Guarantee",
                "100% Satisfaction Guarantee",
                "100% Ownership Rights",
                "Dedicated Branding Support",
            ]),
        ],
        "faqItems" => serviceFaqs('branding'),
    ],
    [
        "title" => "Ecommerce Website",
        "mata-title" => "Build an eCommerce Store That Sells: Creative Converge Dallas",
        "mata-description" => "Build a store that turns browsers into buyers. Our eCommerce website solutions ensure smooth navigation, secure checkout, and a focus on your brand.",
        "slug" => "ecommerce-website-solutions",
        "description" => "Your online store should make buying feel like the natural next step. At Creative Converge, we build eCommerce experiences that bring your products, customer journey, and business goals together",
        "image" => "ecommerce.jpg",
        "sub_services" => [],
        "bannerImage" => "assets/img/banner-ecommerce-website.webp",

        "listTitle" => "Every Click Should Bring Customers Closer to Checkout.",
        "list" => [
            "Custom eCommerce Website Development ",
            "Shopify & WooCommerce Development",
            "Product Catalog & Inventory Management",
            "Shopping Cart & Checkout Optimization ",
            "Payment Gateway Integration ",
            "Mobile-Friendly Shopping Experiences",
            "Third-Party Integrations & Store Maintenance",
        ],
        "introImages" => [
            "assets/svg/ecommerce-fold.svg",
        ],
        "portfolio" => portfolioImgs('ecommercewebsite'),
        // "plans" => [
        //     plan("E-Commerce Basic", 399, [
        //         "Up-to 50 Products",
        //         "Content Management System (CMS)",
        //         "Mini Shopping Cart Integration",
        //         "Dedicated Designer & Developer",
        //         "Unlimited Revisions",
        //         "100% Satisfaction Guarantee",
        //         "100% Unique Design Guarantee",
        //         "100% Money Back Guarantee *",
        //     ]),
        //     plan("E-Commerce Start Up", 799, [
        //         "Up-to 100 Products",
        //         "Content Management System (CMS)",
        //         "Mini Shopping Cart Integration",
        //         "Payment Module Integration",
        //         "Easy Product Search",
        //         "Dedicated Designer & Developer",
        //         "Unlimited Revisions",
        //         "100% Satisfaction Guarantee",
        //         "100% Unique Design Guarantee",
        //         "100% Money Back Guarantee *",
        //     ], true),
        //     plan("E-Commerce Professional", 1299, [
        //         "Customized Design",
        //         "Up-to 500 Products",
        //         "Content Management System (CMS)",
        //         "Full Shopping Cart Integration",
        //         "Payment Module Integration",
        //         "Easy Product Search",
        //         "Product Reviews",
        //         "5 Promotional Banners",
        //         "Team of Expert Designers & Developers",
        //         "Unlimited Revisions",
        //         "100% Satisfaction Guarantee",
        //         "100% Unique Design Guarantee",
        //         "100% Money Back Guarantee *",
        //     ]),
        //     plan("E-Commerce Elite", 2199, [
        //         "8 Logo Design Concepts",
        //         "By 3 Award Winning Designers",
        //         "Icon Design",
        //         "UNLIMITED Revisions",
        //         "Stationery Design (Business Card, Letterhead & Envelope)",
        //         "15-20 Pages Website",
        //         "Custom Made, Interactive, Dynamic & High End Design",
        //         "Customized Design",
        //         "Content Management System (CMS)",
        //         "Full Shopping Cart Integration",
        //         "Payment Module Integration",
        //         "Sales & Inventory Management",
        //         "Customer Log-in Area",
        //         "Mobile Responsive",
        //         "Facebook, Twitter, YouTube, Google+ & Pinterest Page Designs",
        //         "Dedicated Account Manager",
        //         "Unlimited Revisions",
        //         "All Final File Formats",
        //         "100% Ownership Rights",
        //         "100% Satisfaction Guarantee",
        //         "100% Unique Design Guarantee",
        //         "100% Money Back Guarantee *",
        //     ]),
        //     plan("E-Commerce Advanced", 3199, [
        //         "UNLIMITED Logo Design Concepts",
        //         "By 6 Award Winning Designers",
        //         "Icon Design",
        //         "UNLIMITED Revisions",
        //         "Print Media",
        //         "Stationery Design (Business Card, Letterhead & Envelope)",
        //         "Invoice Design, Email Signature",
        //         "Bi-Fold Brochure (OR) 2 Sided Flyer Design",
        //         "Product Catalog Design",
        //         "Signage Design (OR) Label Design",
        //         "T-Shirt Design (OR) Car Wrap Design",
        //         "Website",
        //         "E-Commerce Store Design",
        //         "Product Detail Page Design",
        //         "Unique Banner Slider",
        //         "Featured Products Showcase",
        //         "Full Shopping Cart Integration",
        //         "Unlimited Products",
        //         "Unlimited Categories",
        //         "Product Rating & Reviews",
        //         "Easy Product Search",
        //         "Payment Gateway Integration",
        //         "Multi-Currency Support",
        //         "Content Management System",
        //         "Customer Log-in Area",
        //         "Mobile Responsive",
        //         "Social Media Plugins Integration",
        //         "Tell a Friend Feature",
        //         "Social Media Pages",
        //         "Facebook, Twitter, YouTube, Google+ & Pinterest Page Designs",
        //         "Value Added Services",
        //         "Dedicated Account Manager",
        //         "Unlimited Revisions",
        //         "All Final File Formats",
        //         "100% Ownership Rights",
        //         "100% Satisfaction Guarantee",
        //         "100% Unique Design Guarantee",
        //         "100% Money Back Guarantee *",
        //     ]),
        //     plan("Customized E-Commerce", '', [
        //         "CUSTOM E-COMMERCE WEBSITE",
        //         "Complete Custom eCommerce Website Design & Development",
        //         "Shopify, WooCommerce, Custom PHP, or Fully Custom eCommerce Platform (Any One)",
        //         "Unique, User Friendly, Interactive, Dynamic, and High-End UI Design",
        //         "Custom Product Catalog & Category Management",
        //         "Unlimited Products & Product Categories",
        //         "Advanced Product Search & Filtering",
        //         "Full Shopping Cart & Checkout Integration",
        //         "Multiple Payment Gateway Integration",
        //         "Secure Customer Registration & Login Area",
        //         "Customer Dashboard & Order Management",
        //         "Sales & Inventory Management System",
        //         "Product Reviews & Ratings",
        //         "Discount Coupons & Promotional Offers",
        //         "Shipping & Tax Configuration",
        //         "Multi-Currency Support",
        //         "Custom Promotional Banners & Product Sliders",
        //         "Mobile Responsive Shopping Experience",
        //         "Social Media Integration",
        //         "Third-Party API & Business Tool Integrations",
        //         "Custom Content Management System (CMS)",
        //         "Custom Admin Dashboard",
        //         "SEO-Friendly Website Structure",
        //         "Google Analytics & Conversion Tracking Integration",
        //         "Performance & Speed Optimization",
        //         "Unlimited Revisions",
        //         "100% Ownership Rights",
        //         "100% Satisfaction Guarantee",
        //         "Dedicated Project Manager & Support",
        //     ]),
        // ],
        "faqItems" => serviceFaqs('ecommerce-website-solutions'),
    ],



    [
        "title" => "Stunning Video Animation Services",
        "mata-title" => "Stop the Scroll with Bold Video Animation Services – Creative Converge Dallas",
        "mata-description" => "Give your message a rhythm and a visual hook. Video animation services for explainers, product stories, branded motion and social content people can follow.",
        "slug" => "video-animation-services",
        "description" => "Some ideas are easier to understand when people can see them in motion. Our custom explainer video production services for businesses turn concepts, products, and messages into visual stories that hold attention and make complex information easier to follow.",
        "subtitle" => "Video Animation Services That Bring Your Brand Story to Life",
        "image" => "animation.jpg",
        "bannerImage" => "assets/videos/banner-video-animation.mp4",
        "sub_services" => [],
        "introTitle" => "Video Animation Services That Bring Your Brand Story to Life",
        "introText" => "Some messages are difficult to explain with words alone. Whether you're introducing a product, showcasing a service, or building brand awareness, the right animation can turn a complicated idea into a visual story people can follow. Creative Converge provides explainer video production and animation services that combine thoughtful storytelling, engaging visuals, and brand-focused design to help businesses communicate clearly and make a stronger impression.",
        "listTitle" => "Our Video Animation Services Include:",
        "list" => [
            "Custom Animated Video Production",
            "2D & 3D Animation Design",
            "Product & Service Animation",
            "Storyboarding, Motion & Transitions",
            "Social Media & Website Animation",
            "Professional Animation Production",
        ],
        "introImages" => [
            "assets/svg/video-animation-fold.svg",
        ],
        "portfolio" => portfolioImgs('stunningvideo'),
        "plans" => [
            plan("Startup Video", 499, [
                "30 Second Video",
                "Professional Script",
                "Storyboard",
                "Animation",
                "Voice-Over & Sound Effects",
                "4 Weeks Delivery",
                "Unlimited Revisions",
            ]),
            plan("Classic Video", 999, [
                "60 Second Video",
                "Professional Script",
                "Sample Theme",
                "Storyboard",
                "Animation",
                "Voice-Over & Sound Effects",
                "5 Weeks Delivery",
            ], true),
            plan("Premium Video", 1499, [
                "90 Second Video",
                "Professional Script",
                "Sample Theme",
                "Storyboard",
                "Animation",
                "Voice-Over & Sound Effects",
                "6 Weeks Delivery",
            ]),
            plan("Premium Video", 2299, [
                "120 Second Video",
                "Professional Script",
                "Sample Theme",
                "Storyboard",
                "Animation",
                "Voice-Over & Sound Effects",
            ]),
            plan("Customized Video Animation", '', [
                "CUSTOM VIDEO ANIMATION",
                "Complete Custom Video Production & Animation",
                "2D Animation, 3D Animation, Explainer Video, Whiteboard Animation, or Motion Graphics (Any One)",
                "Custom Video Duration Based on Project Requirements",
                "Professional Scriptwriting & Content Development",
                "Custom Storyboard & Concept Development",
                "Unique Visual Theme & Style Selection",
                "High-End Custom Animation & Graphics",
                "Professional Character Design & Animation",
                "Custom Backgrounds & Scene Design",
                "Professional Voice-Over Recording",
                "Background Music & Sound Effects",
                "Logo Animation & Brand Integration",
                "Custom Transitions & Visual Effects",
                "HD & Full HD Video Output",
                "Social Media & Website Optimized Formats",
                "Source Files Included",
                "Unlimited Revisions",
                "100% Ownership Rights",
                "Dedicated Video Production Support",
            ]),
        ],
        "faqItems" => serviceFaqs('video-animation-services'),
    ],

    [
        "title" => "Mobile App Development",
        "mata-title" => "Make Every Tap Count – Mobile App Development by Creative Converge",
        "mata-description" => "Mobile app development shaped around real routines, from iOS and Android builds to intuitive UI/UX, connected APIs and the testing that makes every tap count.",
        "slug" => "mobile-apps-development",
        "bannerImage" => "assets/img/mobile-apps-banner.png",
        "description" => "Custom iOS and Android apps designed around what your users need to get done, from the first tap to the moment everything just works.",
        "subtitle" => "At Creative Converge, we help turn those frustrations and possibilities into mobile experiences people can actually use. From the first tap to the moment everything just works.",
        "introTitle" => "Less Tapping Around. More Getting Things Done.",
        "introText" => "An app shouldn't create another problem for people to figure out. It should make something easier, faster, or more useful than it was before. That's why we look beyond the screen. We consider what users are trying to accomplish, where things could go wrong, and how every interaction can feel more natural. Then we bring the design and technology together to turn that thinking into a working product.",
        "image" => "mobile-apps.jpg",
        "sub_services" => [],
        "listTitle" => "Our Mobile App Services include:",
        "list" => [
            "Custom App Development",
            "iOS & Android Apps",
            "UI/UX Design",
            "Cross-Platform Development",
            "API & Backend Integration",
            "Testing & Quality Assurance",
            "App Maintenance & Updates",
        ],
        "introImages" => [
            "assets/svg/video-animation-fold.svg",
        ],
        "portfolio" => portfolioImgs('mobilesapps'),
        "plans" => [
            plan("Customized", 0, [
                "Features Planned Around Your Business Idea",
                "Native iOS, Android or Cross-Platform",
                "Custom UI/UX & Interactive Prototype",
                "Custom Backend, API & Database",
                "Integration With Your Existing Systems",
                "Scalable Architecture for Future Growth",
                "Phased Delivery & Milestone Planning",
                "Dedicated Project Manager",
                "Flexible Post-Launch Support Plan",
            ]),
        ],
        "faqItems" => serviceFaqs('mobile-apps'),
    ],


    [
        "title" => "Digital Marketing",
        "mata-title" => "Dallas Digital Marketing Agency – SEO, Social, and Paid Ads by Creative Converge",
        "mata-description" => "Put your brand in front of the right audience. Our digital marketing services combine SEO, paid media, and social content to drive real business growth.",
        "slug" => "digital-marketing",
        "description" => "Being online is one thing, but reaching the right people with a message that sticks is another. As a digital marketing agency serving businesses in Dallas, Creative Converge helps brands strengthen their online presence, connect with their target audience, and work toward meaningful business growth.",
        "subtitle" => "Digital Marketing Services That Turn Attention Into Business Growth",
        "image" => "digital-marketing.jpg",
        "bannerImage" => "assets/img/banner-digital-marketing.webp",
        "sub_services" => [],
        "introTitle" => "Digital Marketing Services That Turn Attention Into Business Growth",
        "introText" => "Getting clicks is easy compared with turning them into customers. Creative Converge provides digital marketing services that help businesses reach the right audience, strengthen their online presence, and make better use of their marketing budget. From search visibility to paid campaigns and social media, we build strategies around your business goals, customer behavior, and measurable outcomes.",
        "listTitle" => "Our Digital Marketing Services Include:",
        "list" => [
            "SEO & AI Search Optimization",
            "Paid Search & PPC Advertising",
            "Social Media Marketing",
            "Conversion Rate Optimization",
            "Content Marketing & Strategy",
            "Marketing Analytics & Campaign Optimization",
            "Cross-Channel Marketing Campaigns",
        ],
        "introImages" => [
            "assets/svg/digital-marketing-fold.svg",
        ],
        "portfolio" => portfolioImgs('digitalmarketing'),
        "plans" => [
            plan("Startup Plan", 350, [
                "3 Postings Per Week (Per Network): Facebook, Twitter, Instagram & Google+",
                "Content Creation",
                "Business Page Optimization",
                "Social Media Strategy (Overview)",
                "Facebook Likes Campaign",
                "Monthly Progress Report",
                "Copy Writing",
            ]),
            plan("Scaling Plan", 700, [
                "Copywriting & Visual Designs",
                "Business Page Optimization",
                "Ad Campaign Management",
                "Spam Monitoring",
                "Monthly Progress Report",
                "5 Postings Per Week: Facebook, Twitter, Instagram & Google+",
                "Reputation Management",
                "Social Account Setup",
                "Content Creation",
                "Social Media Listening",
                "Query and Comments Reply",
            ], true),
            plan("Venture Plan", 1200, [
                "Copywriting & Visual Designs",
                "Business Page Optimization",
                "Ad Campaign Management",
                "Spam Monitoring",
                "6 Postings Per Week: Facebook, Twitter, Instagram & Google+",
                "Reputation Management",
                "Social Account Setup",
                "Content Creation",
                "Social Media Hearing",
                "Query and Comments Reply",
            ]),
            plan("Customized Digital Marketing", '', [
                "CUSTOM DIGITAL MARKETING",
                "Complete Custom Digital Marketing Strategy & Campaign Management",
                "SEO, AI Search Optimization, PPC Advertising, Social Media Marketing, or Full Digital Marketing (Any Combination)",
                "Customized Marketing Strategy Based on Business Goals",
                "Competitor Research & Market Analysis",
                "Target Audience Research & Customer Profiling",
                "Search Engine Optimization (SEO)",
                "AI Search & Generative Engine Optimization",
                "Google Ads & PPC Campaign Management",
                "Facebook & Instagram Ads Management",
                "Social Media Account Setup & Optimization",
                "Custom Social Media Content Creation",
                "Professional Graphic Design & Ad Creatives",
                "Content Marketing & Copywriting",
                "Keyword Research & Content Strategy",
                "Landing Page Optimization",
                "Conversion Rate Optimization (CRO)",
                "Lead Generation & Audience Retargeting",
                "Email Marketing Campaigns",
                "Google Analytics & Conversion Tracking",
                "Monthly Performance Reports & Insights",
                "Continuous Campaign Monitoring & Optimization",
                "Dedicated Digital Marketing Manager",
                "Customized Monthly Marketing Plan",
            ]),
        ],
        "faqItems" => serviceFaqs('digital-marketing'),
    ],

    [
        "title" => "Advance Combo Packages",
        "mata-title" => "title",
        "mata-description" => "Discription",
        "slug" => "advance-combo-packages",
        "description" => "Combined services for your business needs.",
        "image" => "combo-packages.jpg",
        "bannerImage" => "assets/img/banner-advance-combo-packages.webp",
        "sub_services" => [],
        "listTitle" => "Our Logo Design Services include:",
        "list" => [
            "Custom Logo Design",
            "Logo Redesign & Refresh",
            "Brand Identity Development",
            "Vector-Based Designs",
        ],
        "introImages" => [
            "assets/gif/advance-combo-packages.gif",
        ],
        "portfolio" => portfolioImgs('advancecombo'),
        "plans" => [
            plan("Basic Combo ", 644, [
                "5 Custom Logo Design Concepts",
                "By 2 Designers",
                "Icon Design",
                "Business Card, Letterhead, Envelope, Fax Template",
                "MS Word Letterhead",
                "5 Page Website",
                "Mobile Responsive",
                "Team of Expert Designers & Developers",
                "8 Stock assets/images",
                "5 Banner Designs",
                "jQuery Sliders",
                "Free Google Friendly Sitemap",
                "Complete W3C Certified HTML",
                "Complete Deployment",
                "Facebook Page Design",
                "All Final File Formats",
                "Dedicated Account Manager",
                "100% Ownership Rights",
                "100% Satisfaction Guarantee",
                "100% Unique Design Guarantee",
                "100% Money Back Guarantee",
            ]),
            plan("Startup Combo", 994, [
                "Unlimited Logo Design Concepts",
                "+ Social Media Design",
                "Mobile Responsive",
                "3 Dedicated Designers",
                "Icon Design",
                "Business Card, Letterhead, Envelope",
                "MS Word Letterhead",
                "UNLIMITED Pages Website",
                "Content Management System (CMS)",
                "5 Stock Photos + 3 Banner Designs",
                "Complete W3C Certified HTML",
                "Complete Deployment",
                "Facebook Page Design",
                "All Final File Formats",
                "Dedicated Account Manager",
                "100% Ownership Rights",
                "100% Satisfaction Guarantee",
                "100% Unique Design Guarantee",
                "100% Money Back Guarantee",
            ], true),
            plan("Enterprise Combo", 1394, [
                "Unlimited Logo Concepts",
                "8 Dedicated Designers",
                "Icon Design",
                "2 Free Custom Stationary Designs",
                "MS Word Letterhead",
                "Trifold Brochure Design",
                "Presentation Folder Design",
                "Conceptual and Dynamic Liquid Website",
                "Team of Expert Designers & Developers",
                "Mobile Responsive",
                "Online Reservation/Appointment Tool (Optional)",
                "Custom Forms",
                "Lead Capturing Forms (Optional)",
                "Newsfeed Integration",
                "Social Media Integration",
                "Search Engine Submission",
                "15 Stock Assets/Images",
                "8 Unique Banner Designs",
                "jQuery Sliders",
                "Free Google Friendly Sitemap",
                "Complete W3C Certified HTML",
                "Facebook Page Design",
                "Twitter Page Design",
                "YouTube Page Design",
                "Google+ Page Design",
                "All Final File Formats",
                "Dedicated Account Manager",
                "100% Ownership Rights",
                "100% Satisfaction Guarantee",
                "100% Unique Design Guarantee",
                "100% Money Back Guarantee",
            ]),
            plan("Corporate Combo", 1994, [
                "Unlimited Logo Concepts",
                "8 Dedicated Designers",
                "Icon Design",
                "2 Free Custom Stationary Designs",
                "MS Word Letterhead",
                "Invoice Design",
                "Product Catalog Design",
                "Unlimited Pages Website",
                "Conceptual and Dynamic Website",
                "Content Management System (CMS)",
                "Easy Product Search",
                "Product Reviews",
                "Unlimited Products",
                "Unlimited Categories",
                "Promotional Product Showcase",
                "New Product Showcase",
                "Full Shopping Cart Integration",
                "Payment Module Integration",
                "Sales & Inventory Management",
                "Custom Forms",
                "Lead Capturing Forms (Optional)",
                "Newsfeed Integration",
                "Social Media Integration",
                "Search Engine Submission",
                "Team of Dedicated Designers, Developers and Brand Experts",
                "20 Stock Assets/Images",
                "6 Unique Banner Designs",
                "jQuery Slider",
                "Free Google Friendly Sitemap",
                "Complete W3C Certified HTML",
                "Facebook Page Design",
                "Twitter Page Design",
                "YouTube Page Design",
                "Google+ Page Design",
                "Pinterest Page Design",
                "All Final File Formats",
                "Dedicated Account Manager",
                "100% Ownership Rights",
                "100% Satisfaction Guarantee",
                "100% Unique Design Guarantee",
                "100% Money Back Guarantee",
            ]),
            plan("Elite Combo", 3994, [
                "Unlimited Logo Concepts",
                "8 Dedicated Designers",
                "Icon Design",
                "2 Free Custom Stationary Designs",
                "MS Word Letterhead",
                "Invoice Design",
                "Product Catalog Design",
                "Complete Custom Design & Development",
                "Any One: Dating Portal, Job Portal, Professional Network, Social Network, Medical Portal, Restaurant Portal, News Portal, Enterprise Portal",
                "Unique, User Friendly, Interactive, Dynamic, High End UI Design",
                "Unlimited Banner Designs",
                "jQuery Slider",
                "Special Hover Effects",
                "20 Stock Assets/Images",
                "Client/User Dashboard Area",
                "Custom Coding",
                "Custom PHP Development",
                "Content Management System (Custom)",
                "Online Appointment/Scheduling/Online Ordering Integration (Optional)",
                "Online Payment Integration (Optional)",
                "Multilingual (Optional)",
                "Custom Dynamic Forms (Optional)",
                "User Signup Area",
                "User Login Area",
                "User Dashboard Area",
                "Complete Database Creation",
                "Signup Automated Email Authentication",
                "Web Traffic Analytics Integration",
                "3rd Party API Integrations",
                "Signup Area (For Newsletters, Offers etc.)",
                "Search Bar for Easy Search",
                "Live Feeds of Social Networks Integration (Optional)",
                "Search Engine Submission",
                "Module-wise Architecture",
                "Extensive Admin Panel",
                "Award Winning Team of Expert Designers and Developers",
                "Complete Deployment",
                "100% Satisfaction Guarantee",
                "100% Unique Design Guarantee",
                "100% Money Back Guarantee",
            ]),

        ],
        "faqItems" => serviceFaqs('advance-combo-packages'),
    ],
  /* ============================================================
       1) services-data.php  →  Social Media Marketing block
       ============================================================ */
    [
        "title" => "Social Media Marketing",
        "mata-title" => "Social Media Marketing Agency in Dallas | Creative Converge",
        "mata-description" => "Grow your following and turn followers into customers. Social media management, content creation, community care and paid ads by Creative Converge.",
        "slug" => "social-media-marketing",
        "description" => "Your brand deserves more than random posts. Creative Converge plans, creates and manages social media that builds recognition, sparks conversations and turns followers into customers.",
        "subtitle" => "Social Media Marketing That Builds Your Brand and Brings in Real Leads",
        "image" => "digital-marketing.jpg",
        "bannerImage" => "assets/img/banner-social-media-marketing.webp",
        "sub_services" => [],
        "introTitle" => "A Social Media Partner That Actually Works for Your Business",
        "introText" => "At Creative Converge, we do more than post on your behalf. We build social media strategies around your brand, your audience and your goals. From content calendars and campaign planning to scroll-stopping creatives, reels and captions, every post is designed to grow your visibility and earn engagement. We manage the comments and messages that turn followers into a loyal community, run targeted ads that reach the right people at the right time, and track your results every month so your strategy keeps getting better.",
        "listTitle" => "Our Social Media Marketing Services Include:",
        "list" => [
            "Social Media Strategy & Content Calendars",
            "Content Creation: Posts, Reels & Captions",
            "Business Page Setup & Optimization",
            "Community Engagement & Management",
            "Paid Social Ads & Audience Targeting",
            "Reputation Management & Social Listening",
            "Branding & Storytelling on Social Media",
            "Analytics & Monthly Performance Reports",
        ],
        "introImages" => [
            "assets/svg/social-media-marketing-intro.svg",
        ],
        "portfolio" => portfolioImgs('digitalmarketing'),
        "plans" => [
            plan("Startup Plan", 299, [
                "3 Postings Per Week (Per Network): Facebook, Twitter, Instagram & Google+",
                "Content Creation",
                "Business Page Optimization",
                "Social Media Strategy (Overview)",
                "Facebook Likes Campaign",
                "Monthly Progress Report",
                "Copywriting",
            ]),
            plan("Scaling Plan", 700, [
                "5 Postings Per Week: Facebook, Twitter, Instagram & Google+",
                "Copywriting & Visual Designs",
                "Content Creation",
                "Business Page Optimization",
                "Social Account Setup",
                "Ad Campaign Management",
                "Social Media Listening",
                "Query and Comments Reply",
                "Spam Monitoring",
                "Reputation Management",
                "Monthly Progress Report",
            ], true),
            plan("Venture Plan", 1200, [
                "6 Postings Per Week: Facebook, Twitter, Instagram & Google+",
                "Copywriting & Visual Designs",
                "Content Creation",
                "Business Page Optimization",
                "Social Account Setup",
                "Ad Campaign Management",
                "Social Media Listening",
                "Query and Comments Reply",
                "Spam Monitoring",
                "Reputation Management",
            ]),
            plan("Customized Social Media Marketing", '', [
                "Social Media Strategy Built Around Your Business Goals",
                "Any Platforms You Need: Facebook, Instagram, LinkedIn, TikTok, X & More",
                "Posting Frequency Based on Your Goals",
                "Competitor & Audience Research",
                "Social Media Account Setup & Optimization",
                "Custom Content Calendar",
                "Custom Graphics, Reels & Short-Form Video",
                "Copywriting & Captions in Your Brand Voice",
                "Facebook & Instagram Ads Management",
                "Lead Generation & Audience Retargeting",
                "Influencer & Collaboration Outreach",
                "Community Management: Comments & Messages",
                "Reputation Management & Social Listening",
                "Analytics & Conversion Tracking",
                "Monthly Performance Reports & Insights",
                "Dedicated Social Media Manager",
            ]),
        ],
        "faqItems" => serviceFaqs('social-media-marketing'),
    ],
/* ============================================================
       1) services-data.php  →  Search Engine Marketing block
       ============================================================ */
    [
        "title" => "Search Engine Optimization",
        "mata-title" => "Search Engine Optimization Services in Dallas | Creative Converge",
        "mata-description" => "Get found on Google. Keyword research, on-page SEO, link building, local listings and Google Ads that bring organic and paid visitors ready to buy.",
        "slug" => "search-engine-optimization",
        "description" => "When people search for what you sell, your business should be the one they find. Creative Converge combines SEO and search advertising to bring more of your ideal customers to your website.",
        "subtitle" => "Search Engine Optimization That Drives Organic and Paid Visitors",
        "image" => "digital-marketing.jpg",
        "bannerImage" => "assets/img/banner-search-engine-marketing.webp",
        "sub_services" => [],
        "introTitle" => "Be Found When Your Customers Are Searching",
        "introText" => "Every day, people search for the products and services your business offers. Search engine marketing puts you in front of them at the exact moment they are ready to act. At Creative Converge, we start by understanding your business, your customers and your competitors, then research the keywords that bring qualified visitors. We optimize your pages, fix technical issues, build trusted links and local listings, and track every result, so your website keeps climbing in search and turns visits into leads.",
        "listTitle" => "Our Search Engine Marketing Services Include:",
        "list" => [
            "Website SEO Audit & Roadmap",
            "Keyword Research, Grouping & Mapping",
            "On-Page & Technical SEO",
            "SEO Copywriting & Blog Content",
            "Link Building & Off-Page SEO",
            "Local SEO & Business Listings",
            "Google Ads & Paid Search Campaigns",
            "Analytics, Tracking & Monthly Reporting",
        ],
        "introImages" => [
            "assets/svg/search-engine-marketing-intro.svg",
        ],
        "portfolio" => portfolioImgs('digitalmarketing'),
        "plans" => [
            plan("Startup Plan", 350, [
                "Campaign Setup & Optimization",
                "Website Audit",
                "Pages Optimized (10 Pages)",
                "15 Selected Keywords Targeting",
                "Keyword Research",
                "Keyword Grouping",
                "Keyword Mapping",
                "On-Page Optimization",
                "SEO Roadmap",
                "Blog Creation",
                "Webpage Copywriting (3 Pages, 350 Words Per Page)",
                "Title Tag Optimization (10 Titles)",
                "Meta Description Optimization (10 Meta Descriptions)",
                "Meta Keyword Optimization (10 Meta Keywords)",
                "Domain Redirect Optimization (10 Redirects)",
                "XML Sitemap Optimization",
                "Robots.txt Check",
                "URL Rewrites (10 URL Rewrites)",
                "Broken Link Report",
                "Rich Snippet Recommendations",
                "Breadcrumbs",
                "Initial Off-Page SEO",
                "Social Bookmarking",
                "SlideShare Marketing",
                "Forums / FAQs",
                "Link Building",
                "Directory Submission",
                "Local Business Listings",
            ]),
            plan("Scaling Plan", 700, [
                "Prior Analysis",
                "Business Analysis",
                "Consumer Analysis",
                "Competitor Analysis",
                "35 Selected Keywords Targeting",
                "15 Pages Keyword Targeted",
                "Webpage Optimization",
                "Meta Tags Creation",
                "Keyword Optimization",
                "Image Optimization",
                "Anchor Tag Optimization",
                "Tracking & Analysis",
                "Google Analytics Installation",
                "Google Search Console Setup",
                "Call to Action Plan",
                "Creation of Sitemaps",
                "Reporting",
                "Monthly Reporting",
                "Recommendations",
                "Email Support",
                "Phone Support",
                "Off-Page Optimization",
                "Social Bookmarking",
                "SlideShare Marketing",
                "Forums / FAQs",
                "Link Building",
                "Directory Submission",
                "Local Business Listings",
            ], true),
            plan("Venture Plan", 1200, [
                "Prior Analysis",
                "Business Analysis",
                "Consumer Analysis",
                "Competitor Analysis",
                "60+ Selected Keywords Targeting",
                "30 Pages Keyword Targeted",
                "Webpage Optimization",
                "Meta Tags Creation",
                "Keyword Optimization",
                "Image Optimization",
                "Anchor Tag Optimization",
                "Indexing Fixes & Modifications",
                "Tracking & Analysis",
                "Google Business Profile Setup",
                "Google Analytics Installation",
                "Google Search Console Setup",
                "Call to Action Plan",
                "Creation of Sitemaps",
                "Reporting",
                "Monthly Reporting",
                "Recommendations",
                "Email Support",
                "Phone Support",
                "Off-Page Optimization",
                "Social Bookmarking",
                "SlideShare Marketing",
                "Forums / FAQs",
                "Link Building",
                "Directory Submission",
                "Local Business Listings",
            ]),
            plan("Customized Search Engine Marketing", '', [
                "SEO, Google Ads or Both, Based on Your Goals",
                "Full Technical SEO Audit & Fixes",
                "Competitor & Market Research",
                "Keyword Strategy Without a Fixed Limit",
                "On-Page SEO for All Key Pages",
                "SEO Content & Blog Writing Plan",
                "AI Search & Generative Engine Optimization",
                "Local SEO & Google Business Profile Management",
                "High-Quality Link Building",
                "Google Ads Search Campaign Setup & Management",
                "Ad Copywriting & Landing Page Optimization",
                "Conversion Tracking & Google Analytics",
                "Monthly Performance Reports & Insights",
                "Dedicated SEO / SEM Manager",
            ]),
        ],
        "faqItems" => serviceFaqs('search-engine-marketing'),
    ],

/* ============================================================
       1) services-data.php  →  Pay Per Click (PPC) block
          Packages nahi hain: "plans" => [] (pricing section khud chhup jata hai)
       ============================================================ */
    [
        "title" => "Pay Per Click (PPC)",
        "mata-title" => "PPC Management Services in Dallas | Creative Converge",
        "mata-description" => "Turn ad spend into sales. Google Ads and social media PPC campaigns built around your goals and budget, with smart targeting and clear monthly reports.",
        "slug" => "pay-per-click",
        "description" => "Reach customers at the exact moment they are searching for what you sell. Creative Converge plans, launches and manages pay-per-click campaigns built around your goals and your budget.",
        "subtitle" => "PPC Advertising That Turns Clicks Into Customers",
        "image" => "digital-marketing.jpg",
        "bannerImage" => "assets/img/banner-pay-per-click.webp",
        "sub_services" => [],
        "introTitle" => "Grow Your Sales With Pay-Per-Click Advertising",
        "introText" => "SEO builds your visibility over time, but pay-per-click advertising puts your business in front of ready-to-buy customers right away. At Creative Converge, we build PPC campaigns around your business goals and your budget. We research the keywords and audiences that matter, write ads that earn the click, send visitors to landing pages built to convert, and track every lead and sale. Then we keep testing and refining, so more of your budget goes to the clicks that grow your business.",
        "listTitle" => "Our PPC Services Include:",
        "list" => [
            "PPC Strategy & Budget Planning",
            "Keyword & Audience Research",
            "Google Ads Search & Display Campaigns",
            "Facebook & Instagram Ads",
            "Ad Copywriting & Creative Design",
            "Landing Page Optimization",
            "Retargeting & Remarketing Campaigns",
            "Conversion Tracking & Monthly Reporting",
        ],
        "introImages" => [
            "assets/svg/pay-per-click-intro.svg",
        ],
        "portfolio" => portfolioImgs('digitalmarketing'),
        "plans" => [],
        "faqItems" => serviceFaqs('pay-per-click'),
    ],


    
];
