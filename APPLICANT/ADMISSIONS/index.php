<?php
require_once __DIR__ . '/../../app/bootstrap.php';
require_once __DIR__ . '/../../includes/admissions_content.php';
require_once __DIR__ . '/../../includes/portal_page_sections.php';

$admissionsContent = admissions_get_public_content($pdo ?? null);
$admissionPageContent = portal_page_get_content($pdo ?? null, 'admission_landing');

$programmes = [
    ['title' => 'PGD PROCUREMENT MANAGEMENT', 'description' => 'Specialized training in public and corporate procurement systems, bidding processes, and contract management.'],
    ['title' => 'MSc PROCUREMENT MANAGEMENT', 'description' => 'Advanced academic and professional development in sustainable procurement strategies, logistics, and supply chain governance.'],
    ['title' => 'PhD PROCUREMENT MANAGEMENT', 'description' => 'Doctoral research focusing on strategic procurement systems, policy design, institutional governance, and sustainable supply chains.'],
    ['title' => 'PGD ENVIRONMENTAL SUSTAINABILITY', 'description' => 'Practical entry-level training on environmental impact assessment, standard audits, and sustainable ecosystem management.'],
    ['title' => 'MSc ENVIRONMENTAL SUSTAINABILITY', 'description' => 'Research and development standards for ecological preservation, environmental governance, and resource management.'],
    ['title' => 'PhD ENVIRONMENTAL SUSTAINABILITY', 'description' => 'Advanced doctoral studies in environmental impact policy, ecosystem protection standards, and climate resilience frameworks.'],
    ['title' => 'PGD SUSTAINABLE SOCIAL DEVELOPMENT', 'description' => 'Skills to design and monitor social safeguards, community development programs, and corporate social policies.'],
    ['title' => 'MSc SUSTAINABLE SOCIAL DEVELOPMENT', 'description' => 'Advanced study in social risk assessment, safeguard standards enhancement, and community welfare strategies.'],
    ['title' => 'PhD SUSTAINABLE SOCIAL DEVELOPMENT', 'description' => 'Doctoral level research in social risk governance, community safeguard frameworks, and inclusive social policies.']
];
$requirements = $admissionsContent['requirements'] ?? [];
$importantDates = $admissionsContent['important_dates'] ?? [];
$faqs = $admissionsContent['faqs'] ?? [];
$notice = $admissionsContent['notice'] ?? [];

$footerYear = date('Y');
$topbarContent = $admissionPageContent['topbar'] ?? [
    'meta' => ['+234 704 366 7952', 'admissions@cipessjostum.edu.ng'],
    'social' => ['Facebook', 'Twitter', 'LinkedIn']
];
$navbarContent = $admissionPageContent['navbar'] ?? [];

$heroImages = [
    app_url('asset/homepage/auditorium.jpg'),
    app_url('asset/homepage/tor.png'),
    app_url('asset/homepage/library.png')
];

$isLoggedInStudent = isset($_SESSION['user_id']) && isset($_SESSION['role']) && $_SESSION['role'] === 'STUDENT';

$heroContent = [
    'title' => 'Center of Excellence in Sustainable Procurement, Environmental & Social Standards',
    'text' => 'Empowering professionals with international standards in Procurement, Environmental, and Social Standards Enhancement (SPESSE) at Joseph Sarwuan Tarka University Makurdi (JOSTUM).',
    'primary_label' => $isLoggedInStudent ? 'Go to Dashboard' : 'Start Application',
    'primary_url' => $isLoggedInStudent ? 'dashboard.php' : 'register.php',
    'secondary_label' => $isLoggedInStudent ? 'Go to Dashboard' : 'Student Login',
    'secondary_url' => $isLoggedInStudent ? 'dashboard.php' : 'login.php',
    'images' => $heroImages,
];

$vcContent = [
    'image' => app_url('asset/homepage/center_leader.jpg'),
    'image_alt' => 'Center Leader',
    'title' => "From the Center Leader's Desk",
    'paragraphs' => [
        "The raison d'etre of any government is the pursuit of the happiness of its citizenry. This way, the government adds value to the quality of life of its people in all strata of society. One of the ways of doing this is via standardization. In recent times, interest in the fields of procurement, environmental management and social safeguards have increased. This has necessitated the need for concomitant capacity building in minimum benchmarks to decrease the negative consequences linked to the absence of standards in the tripartite areas of procurement, environment and social safeguards.",
    ],
    'signature_name' => '',
    'signature_role' => 'Center Leader, IPESS JOSTUM',
];

$statsContent = [
    ['value' => 'Center of Excellence', 'label' => 'World Bank Assisted'],
    ['value' => '9+', 'label' => 'Academic Courses Offered'],
    ['value' => '30+', 'label' => 'Industry Expert Faculty'],
    ['value' => '12+', 'label' => 'Global Partners'],
];

$processContent = [
    'title' => 'How to Apply',
    'subtitle' => 'Follow these four simple steps to complete your postgraduate admission application.',
    'steps' => [
        ['number' => '01', 'title' => 'Create Account', 'description' => 'Register your profile on the admissions portal using a valid email and phone number.'],
        ['number' => '02', 'title' => 'Select Programme', 'description' => 'Choose your desired postgraduate course (PGD, MSc, or PhD) in your department of choice.'],
        ['number' => '03', 'title' => 'Upload Documents & Referee ID', 'description' => 'Provide credentials, referee details, and your referee\'s work ID.'],
        ['number' => '04', 'title' => 'Submit & Track', 'description' => 'Submit your application and track the verification flow and admission decision in real-time.']
    ]
];

$officialLogo = app_url('asset/homepage/ipess_logo.png');

if ($isLoggedInStudent) {
    $portalLinks = [
        ['label' => 'Dashboard', 'url' => 'dashboard.php', 'variant' => 'primary'],
    ];
} else {
    $portalLinks = [
        ['label' => 'Login', 'url' => 'login.php', 'variant' => 'primary'],
        ['label' => 'Register', 'url' => 'register.php', 'variant' => 'secondary'],
    ];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="<?php echo app_url('asset/homepage/ipess_logo.png'); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <title>IPESS JOSTUM Postgraduate Admissions</title>
    <style>
        @import url("https://fonts.googleapis.com/css2?family=Merriweather:wght@400;700&family=Source+Sans+3:wght@400;500;600;700&display=swap");
        :root { 
            --green-900: #782D32; 
            --green-700: #6EB533; 
            --gold-500: #d4af37; 
            --slate-900: #0f172a; 
            --slate-700: #334155; 
            --slate-500: #64748b; 
            --slate-200: #e2e8f0; 
            --white: #ffffff; 
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: "Source Sans 3", "Segoe UI", sans-serif; color: var(--slate-900); background: #ffffff; line-height: 1.6; }
        h1, h2, h3, h4, h5, h6 { font-family: "Merriweather", Georgia, serif; }
        a { color: inherit; text-decoration: none; }
        a:hover { cursor: pointer; }
        img { max-width: 100%; display: block; }
        .container { width: min(1180px, calc(100% - 40px)); margin: 0 auto; }
        .topbar { background: var(--green-900); color: var(--white); font-size: 13px; font-weight: 600; }
        .topbar .content { display: flex; justify-content: space-between; align-items: center; gap: 1rem; min-height: 40px; padding: .35rem 0; flex-wrap: wrap; }
        .topbar .meta, .topbar .social { display: flex; gap: 1.4rem; align-items: center; }
        .header { background: var(--white); position: sticky; top: 0; z-index: 50; box-shadow: 0 7px 24px rgba(0,0,0,.08); }
        .header .content { display: grid; grid-template-columns: 440px minmax(0, 1fr) auto; align-items: center; min-height: 88px; padding: .65rem 0; gap: 1.25rem; }
        .brand { display: flex; align-items: center; gap: .75rem; }
        .brand img { width: auto; max-height: 70px; object-fit: contain; }
        .brand-text { display: flex; flex-direction: column; }
        .brand-name { font-weight: 700; font-size: 1rem; color: var(--green-900); line-height: 1.2; }
        .brand-sub { font-size: 11px; color: var(--slate-500); line-height: 1.25; }
        .nav { display: flex; gap: .85rem; align-items: center; justify-content: flex-end; font-size: .84rem; }
        .nav-item { position: relative; padding: .3rem 0; font-weight: 600; color: var(--slate-700); white-space: nowrap; cursor: pointer; }
        .nav-item:hover { color: var(--green-700); }
        .dropdown { position: absolute; top: 100%; left: 0; min-width: 245px; background: var(--white); border-top: 3px solid var(--gold-500); box-shadow: 0 10px 30px rgba(15,23,42,.12); padding: .75rem; display: none; z-index: 10; }
        .dropdown a { display: block; padding: .55rem 0; font-size: .9rem; color: var(--slate-700); border-bottom: 1px solid #eef2f1; }
        .dropdown a:last-child { border-bottom: none; }
        .nav-item:hover .dropdown { display: block; }
        .portal-links { display: flex; gap: .6rem; align-items: center; }
        .pill { background: var(--green-700); color: var(--white); padding: .72rem .9rem; border-radius: 2px; font-weight: 600; font-size: .82rem; text-transform: uppercase; border: none; cursor: pointer; text-align: center; }
        .pill.secondary { background: var(--gold-500); color: #1c1400; }
        .menu-toggle { display: none; align-items: center; justify-content: center; width: 42px; height: 42px; border-radius: 10px; border: 1px solid var(--slate-200); background: var(--white); cursor: pointer; position: relative; }
        .menu-toggle span, .menu-toggle::before, .menu-toggle::after { content: ""; position: absolute; left: 50%; width: 20px; height: 2px; background: var(--slate-900); border-radius: 2px; }
        .menu-toggle span { top: 50%; transform: translate(-50%,-50%); }
        .menu-toggle::before { top: calc(50% - 6px); transform: translate(-50%,-50%); }
        .menu-toggle::after { top: calc(50% + 6px); transform: translate(-50%,-50%); }
        .menu-toggle.active span { opacity: 0; }
        .menu-toggle.active::before { top: 50%; transform: translate(-50%,-50%) rotate(45deg); }
        .menu-toggle.active::after { top: 50%; transform: translate(-50%,-50%) rotate(-45deg); }
        
        .hero { position: relative; color: var(--white); min-height: 620px; display: flex; align-items: flex-end; overflow: hidden; background: var(--green-900); }
        .hero::before { content: ""; position: absolute; inset: 0; background: linear-gradient(180deg, rgba(0,0,0,.15), rgba(0,0,0,.68)); z-index: 1; }
        .hero-bg { position: absolute; inset: 0; background-size: cover; background-position: center; transition: opacity .8s ease; transform: scale(1.01); }
        .hero-bg.fade-out { opacity: 0; }
        .hero-content { position: relative; z-index: 2; text-align: left; padding: 0 0 3.75rem; width: 100%; max-width: 1180px; margin: 0 auto; display: grid; grid-template-columns: 1.2fr 0.8fr; gap: 2rem; align-items: flex-end; }
        .hero h1 { font-size: clamp(2rem, 3.5vw, 2.85rem); font-weight: 800; margin-bottom: 1rem; line-height: 1.2; text-shadow: 0 2px 4px rgba(0,0,0,0.5); }
        .hero p { font-size: 1.05rem; margin-bottom: 2rem; color: #e2f5ea; text-shadow: 0 1px 2px rgba(0,0,0,0.5); }
        .hero .actions { display: flex; gap: 1rem; flex-wrap: wrap; }
        .hero .pill { border-radius: 2px; padding: .8rem 1.25rem; font-size: .88rem; box-shadow: 0 10px 22px rgba(0,0,0,.24); }
        
        .highlight-box { background: rgba(255, 250, 240, 0.95); border-left: 4px solid var(--gold-500); padding: 1.25rem; border-radius: 4px; color: var(--slate-900); font-weight: 600; font-size: 0.95rem; box-shadow: 0 10px 30px rgba(0,0,0,0.25); margin-bottom: 0.5rem; backdrop-filter: blur(10px); }
        .hero-dots { position: absolute; left: 50%; bottom: 1.2rem; transform: translateX(-50%); z-index: 2; display: flex; gap: .55rem; color: #fff; font-weight: 800; font-size: .82rem; }
        .hero-dots span { width: 34px; height: 34px; display: grid; place-items: center; border: 1px solid rgba(255,255,255,.65); background: rgba(15,59,36,.55); cursor: pointer; }
        .hero-dots span.active { background: var(--gold-500); color: #111; border-color: var(--gold-500); }
        
        .section { padding: 4.5rem 0; }
        .section-title { font-family: "Merriweather", Georgia, serif; color: var(--green-900); font-size: clamp(1.8rem, 2.5vw, 2.55rem); font-weight: 700; margin-bottom: 1.5rem; }
        .welcome { display: grid; gap: 3rem; grid-template-columns: minmax(280px, 420px) minmax(0, 1fr); align-items: center; }
        .vc-photo { border-radius: 8px; overflow: hidden; display: flex; justify-content: center; align-items: center; box-shadow: 0 10px 30px rgba(0,0,0,0.08); border: 1px solid #eef2f1; }
        .vc-photo img { width: 100%; height: auto; object-fit: cover; aspect-ratio: 1/1; }
        .welcome-card { padding: 0; }
        .welcome-card p { color: var(--slate-700); margin-bottom: 1.25rem; font-size: 1.05rem; line-height: 1.8; text-align: justify; }
        .signature { font-weight: 800; color: var(--green-700) !important; margin-bottom: .2rem !important; }
        
        .grid-layout { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1.5rem; margin-top: 1.5rem; }
        .programmes-grid { grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1.25rem; }
        @media (min-width: 992px) {
            .programmes-grid { grid-template-columns: repeat(5, minmax(0, 1fr)); gap: 1.25rem; }
            .programmes-grid .card-item { padding: 1.35rem 1.15rem; }
            .programmes-grid .card-item h5 { font-size: 1rem; margin-bottom: 0.6rem; }
            .programmes-grid .card-item p { font-size: 0.86rem; line-height: 1.45; }
        }
        .card-item { background: var(--white); border-radius: 4px; box-shadow: 0 8px 24px rgba(15,23,42,.09); border: 1px solid #edf1ef; padding: 1.75rem; transition: transform 0.25s ease, box-shadow 0.25s ease; }
        .card-item:hover { transform: translateY(-4px); box-shadow: 0 12px 30px rgba(15,23,42,.15); }
        .card-item h5 { font-size: 1.15rem; color: var(--green-900); margin-bottom: 0.75rem; font-weight: 700; }
        .card-item p { color: var(--slate-500); font-size: 0.92rem; line-height: 1.5; }
        
        .glance { background: #f3f7f4; padding: 4.5rem 0; }
        .glance-head { display: flex; align-items: flex-end; justify-content: space-between; gap: 1rem; margin-bottom: 1.5rem; }
        .glance-head small { color: var(--gold-500); font-weight: 800; text-transform: uppercase; letter-spacing: .08em; }
        .glance-head h2 { margin: 0; }
        .stats { display: grid; gap: .75rem; grid-template-columns: repeat(4, minmax(0, 1fr)); text-align: center; width: 100%; }
        .stat { padding: 1.4rem .8rem; border-radius: 0; background: var(--white); border: 0; box-shadow: 0 4px 12px rgba(0,0,0,0.02); }
        .stat h3 { font-size: 2rem; color: var(--green-700); font-family: "Source Sans 3", "Segoe UI", sans-serif; font-weight: 800; }
        .stat p { color: #10243a; font-weight: 700; font-size: .88rem; margin-top: 0.25rem; }
        
        .process-steps { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 1.25rem; margin-top: 2rem; }
        .step-card { background: var(--white); padding: 1.5rem; border-radius: 4px; border: 1px solid var(--slate-200); position: relative; }
        .step-num { width: 36px; height: 36px; border-radius: 4px; background: #e2f5ea; color: var(--green-700); display: grid; place-items: center; font-weight: 800; font-size: 0.95rem; margin-bottom: 1rem; }
        .step-card h5 { color: var(--green-900); font-size: 1.05rem; font-weight: 700; margin-bottom: 0.50rem; }
        .step-card p { color: var(--slate-500); font-size: 0.88rem; line-height: 1.45; }
        
        .deadlines-grid { display: block; margin-top: 1.5rem; }
        .deadlines-table { background: var(--white); border-radius: 4px; border: 1px solid var(--slate-200); padding: 1.5rem; }
        .deadline-row { display: flex; justify-content: space-between; align-items: center; padding: 1rem 0; border-bottom: 1px solid var(--slate-200); }
        .deadline-row:last-child { border-bottom: none; }
        .deadline-row span { font-weight: 600; color: var(--slate-900); }
        .deadline-row strong { color: var(--green-700); font-weight: 700; }
        
        .cta-section { background: var(--green-900); border-radius: 0; padding: 3.25rem; display: grid; grid-template-columns: 1fr auto; align-items: center; gap: 2rem; max-width: 1180px; margin: 0 auto; }
        .cta-section h2 { color: var(--white); font-size: clamp(1.8rem, 2.5vw, 2.6rem); font-weight: 700; line-height: 1.25; margin-bottom: 0.5rem; }
        .cta-section p { color: #d8f3e4; font-size: 1.02rem; }
        .cta-section .pill { background: var(--gold-500); color: #111; padding: .85rem 1.1rem; border-radius: 2px; }
        
        .footer { background: #071d13; color: #e4f3ea; padding: 4rem 0 1.5rem; }
        .footer-grid { display: grid; grid-template-columns: 1.2fr 1fr 1fr; gap: 2.5rem; }
        .footer h4 { color: var(--white); font-size: 1.08rem; font-weight: 700; margin-bottom: 1rem; }
        .footer ul { list-style: none; }
        .footer li { margin-bottom: .6rem; color: #c8ded2; font-size: .92rem; }
        .footer a:hover, .footer li:hover { color: var(--white); cursor: pointer; }
        .footer-bottom { border-top: 1px solid rgba(255,255,255,.1); margin-top: 3rem; padding-top: 1.2rem; font-size: .84rem; color: #aec4b8; text-align: center; }
        
        .preloader { position: fixed; inset: 0; z-index: 9999; display: grid; place-items: center; background: #fff; transition: opacity .45s ease, visibility .45s ease; }
        .preloader.hidden { opacity: 0; visibility: hidden; }
        .preloader-box { display: grid; place-items: center; gap: 1rem; }
        .preloader-logo { width: min(260px, 70vw); animation: preloader-pulse 1.15s ease-in-out infinite; }
        .preloader-ring { width: 46px; height: 46px; border: 4px solid #d8eadf; border-top-color: #0f6f3f; border-radius: 50%; animation: preloader-spin .85s linear infinite; }
        @keyframes preloader-spin { to { transform: rotate(360deg); } }
        @keyframes preloader-pulse { 50% { transform: scale(1.035); opacity: .82; } }

        @media (max-width: 1200px) {
            .header .content { grid-template-columns: 280px minmax(0, 1fr); }
            .portal-links { display: none; }
        }
        @media (max-width: 900px) {
            .header .content { display: flex; justify-content: space-between; min-height: 76px; }
            .brand img { max-height: 60px; }
            .nav { position: fixed; top: 0; right: 0; bottom: 0; width: min(320px, 86vw); background: var(--white); border-left: 1px solid var(--slate-200); box-shadow: -18px 0 36px rgba(15,23,42,.18); display: flex; flex-direction: column; justify-content: flex-start; align-items: stretch; padding: 5.5rem 1.25rem 1.5rem; gap: .5rem; transform: translateX(100%); transition: transform .25s ease; z-index: 30; overflow-y: auto; }
            .nav.open { transform: translateX(0); }
            .nav-item { width: 100%; padding: .5rem 0; }
            .nav-item .dropdown { position: static; display: block; box-shadow: none; border: none; padding: .35rem 0 .5rem; }
            .menu-toggle { display: inline-flex; z-index: 40; }
            .hero { min-height: 480px; }
            .hero-content { grid-template-columns: 1fr; padding-bottom: 3.2rem; }
            .highlight-box { display: none; }
            .welcome { grid-template-columns: 1fr; gap: 2rem; }
            .vc-photo { order: -1; }
            .stats { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .process-steps { grid-template-columns: repeat(2, minmax(0,1fr)); }
            .deadlines-grid { grid-template-columns: 1fr; }
            .deadlines-img { display: none; }
            .cta-section { grid-template-columns: 1fr; padding: 2rem 1.5rem; }
            .footer-grid { grid-template-columns: 1fr; gap: 1.5rem; }
        }
        @media (max-width: 500px) {
            .stats { grid-template-columns: 1fr; }
            .process-steps { grid-template-columns: 1fr; }
        }

        /* Stylish Admissions List Modal Popup Styles */
        .notice-modal-overlay {
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.72);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            z-index: 1000;
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.3s ease;
            padding: 1.25rem;
        }
        .notice-modal-overlay.open {
            opacity: 1;
            pointer-events: auto;
        }
        .notice-modal {
            background: var(--white);
            max-width: 540px;
            width: 100%;
            border-radius: 16px;
            box-shadow: 0 25px 60px rgba(15, 23, 42, 0.35), 0 0 0 1px rgba(255, 255, 255, 0.15);
            transform: translateY(20px) scale(0.95);
            transition: transform 0.35s cubic-bezier(0.22, 1, 0.36, 1);
            overflow: hidden;
            position: relative;
        }
        .notice-modal-overlay.open .notice-modal {
            transform: translateY(0) scale(1);
        }
        .notice-modal-hero {
            background: linear-gradient(135deg, #782D32 0%, #521d21 55%, #1d5c33 100%);
            padding: 1.75rem 1.75rem 1.5rem;
            color: var(--white);
            position: relative;
            text-align: center;
            border-top: 4px solid var(--gold-500);
        }
        .notice-modal-close {
            position: absolute;
            top: 14px;
            right: 14px;
            width: 34px;
            height: 34px;
            border-radius: 50%;
            border: 1px solid rgba(255, 255, 255, 0.25);
            background: rgba(255, 255, 255, 0.12);
            color: var(--white);
            font-size: 0.95rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: background 0.2s ease, transform 0.2s ease;
        }
        .notice-modal-close:hover {
            background: rgba(255, 255, 255, 0.24);
            transform: rotate(90deg);
        }
        .notice-modal-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: rgba(212, 175, 55, 0.2);
            border: 1px solid rgba(212, 175, 55, 0.55);
            color: #fde68a;
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
            padding: 4px 12px;
            border-radius: 999px;
            margin-bottom: 0.75rem;
        }
        .notice-modal-badge .pulse-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #4ade80;
            box-shadow: 0 0 0 0 rgba(74, 222, 128, 0.7);
            animation: admissionPulse 1.8s infinite;
        }
        @keyframes admissionPulse {
            0% { box-shadow: 0 0 0 0 rgba(74, 222, 128, 0.7); }
            70% { box-shadow: 0 0 0 8px rgba(74, 222, 128, 0); }
            100% { box-shadow: 0 0 0 0 rgba(74, 222, 128, 0); }
        }
        .notice-modal-icon {
            width: 58px;
            height: 58px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.15);
            border: 2px solid rgba(255, 255, 255, 0.3);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.6rem;
            color: var(--white);
            margin: 0 auto 0.75rem;
        }
        .notice-modal-hero h3 {
            font-family: "Merriweather", Georgia, serif;
            font-size: 1.35rem;
            font-weight: 700;
            color: var(--white);
            margin: 0 0 0.35rem;
        }
        .notice-modal-hero p {
            font-size: 0.9rem;
            color: rgba(255, 255, 255, 0.88);
            margin: 0;
        }
        .notice-modal-body {
            padding: 1.4rem 1.65rem 1.25rem;
            color: var(--slate-700);
        }
        .admission-modal-steps {
            display: flex;
            flex-direction: column;
            gap: 0.65rem;
            margin-bottom: 1.15rem;
        }
        .admission-modal-step {
            display: flex;
            align-items: flex-start;
            gap: 0.75rem;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 0.7rem 0.9rem;
            font-size: 0.9rem;
            line-height: 1.45;
        }
        .admission-step-num {
            width: 24px;
            height: 24px;
            border-radius: 50%;
            background: #198754;
            color: #fff;
            font-size: 0.75rem;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            margin-top: 1px;
        }
        .admission-modal-step code {
            background: #ecfdf5;
            color: #065f46;
            padding: 1px 6px;
            border-radius: 4px;
            font-weight: 700;
            font-size: 0.82rem;
        }
        .admission-modal-notice {
            background: #fffbeb;
            border: 1px solid #fde68a;
            border-left: 4px solid #d97706;
            border-radius: 8px;
            padding: 0.75rem 0.9rem;
            font-size: 0.84rem;
            color: #92400e;
            line-height: 1.45;
            display: flex;
            gap: 0.6rem;
            align-items: flex-start;
        }
        .admission-modal-notice i {
            color: #d97706;
            margin-top: 3px;
            flex-shrink: 0;
        }
        .notice-modal-footer {
            padding: 1rem 1.65rem 1.4rem;
            background: #f8fafc;
            border-top: 1px solid var(--slate-200);
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 0.65rem;
        }
        .admission-cta-btn {
            width: 100%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.55rem;
            background: linear-gradient(135deg, #198754 0%, #146c43 100%);
            color: var(--white) !important;
            border: none;
            padding: 0.9rem 1.4rem;
            font-size: 0.98rem;
            font-weight: 700;
            border-radius: 999px;
            cursor: pointer;
            box-shadow: 0 10px 22px rgba(25, 135, 84, 0.28);
            transition: transform 0.18s ease, box-shadow 0.18s ease;
            text-align: center;
        }
        .admission-cta-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 14px 28px rgba(25, 135, 84, 0.36);
        }
        .admission-portal-url {
            font-size: 0.8rem;
            color: var(--slate-500);
            text-decoration: underline;
            word-break: break-all;
        }
        .admission-modal-secondary-actions {
            width: 100%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 0.75rem;
            margin-top: 0.2rem;
            padding-top: 0.65rem;
            border-top: 1px solid #e2e8f0;
        }
        .admission-link-btn {
            font-size: 0.84rem;
            font-weight: 600;
            color: var(--green-900);
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }
        .admission-link-btn:hover {
            text-decoration: underline;
        }
        .notice-modal-btn {
            background: transparent;
            color: var(--slate-500);
            border: 1px solid #cbd5e1;
            padding: 0.45rem 1rem;
            font-size: 0.82rem;
            font-weight: 600;
            border-radius: 999px;
            cursor: pointer;
            transition: all 0.2s ease;
        }
        .notice-modal-btn:hover {
            background: var(--slate-200);
            color: var(--slate-900);
        }
        .pill.admissions-check {
            background: linear-gradient(135deg, #198754 0%, #146c43 100%);
            color: var(--white);
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
        }
        @media (max-width: 520px) {
            .notice-modal-hero { padding: 1.35rem 1.2rem 1.15rem; }
            .notice-modal-hero h3 { font-size: 1.15rem; }
            .notice-modal-body { padding: 1.1rem 1.15rem; }
            .notice-modal-footer { padding: 0.9rem 1.15rem 1.15rem; }
        }
    </style>
</head>
<body>
    <!-- Stylish Admissions List Modal Popup -->
    <div class="notice-modal-overlay" id="noticeModal" role="dialog" aria-modal="true" aria-labelledby="admissionsModalTitle">
        <div class="notice-modal">
            <div class="notice-modal-hero">
                <button type="button" class="notice-modal-close" onclick="closeNoticeModal()" aria-label="Close modal">
                    <i class="fas fa-times"></i>
                </button>
                <div class="notice-modal-badge">
                    <span class="pulse-dot"></span>
                    Admissions List Portal
                </div>
                <div class="notice-modal-icon">
                    <i class="fas fa-graduation-cap"></i>
                </div>
                <h3 id="admissionsModalTitle">Check Admissions List</h3>
                <p>Joseph Sarwuan Tarka University, Makurdi (JOSTUM)</p>
            </div>
            <div class="notice-modal-body">
                <div class="admission-modal-steps">
                    <div class="admission-modal-step">
                        <span class="admission-step-num">1</span>
                        <div>Click <strong>&ldquo;Click to Check Admissions List&rdquo;</strong> below to open the official JOSTUM (UAM) Applicant Portal.</div>
                    </div>
                    <div class="admission-modal-step">
                        <span class="admission-step-num">2</span>
                        <div>Type your <strong>Application Number</strong> (e.g. <code>APP/IPESS/2026/XXXX</code>) into the <strong>JAMB Reg. No./Reg No</strong> field.</div>
                    </div>
                    <div class="admission-modal-step">
                        <span class="admission-step-num">3</span>
                        <div>Click <strong>Sign in</strong> to check your admission status and proceed with your admission steps.</div>
                    </div>
                </div>
                <?php if (!empty($notice['message'])): ?>
                <div class="admission-modal-notice">
                    <i class="fas fa-bullhorn"></i>
                    <div>
                        <strong>Notice:</strong>
                        <?php echo nl2br(htmlspecialchars($notice['message'])); ?>
                    </div>
                </div>
                <?php endif; ?>
            </div>
            <div class="notice-modal-footer">
                <a class="admission-cta-btn" href="https://myportal.uam.edu.ng/applicantLogin" target="_blank" rel="noopener noreferrer">
                    <i class="fas fa-external-link-alt"></i>
                    <span>Click to Check Admissions List</span>
                </a>
                <a class="admission-portal-url" href="https://myportal.uam.edu.ng/applicantLogin" target="_blank" rel="noopener noreferrer">
                    https://myportal.uam.edu.ng/applicantLogin
                </a>
                <div class="admission-modal-secondary-actions">
                    <a class="admission-link-btn" href="<?php echo htmlspecialchars($isLoggedInStudent ? 'dashboard.php' : 'login.php'); ?>">
                        <i class="fas fa-id-card"></i>
                        <?php echo $isLoggedInStudent ? 'View My Application Number' : 'Login to View Application Number'; ?>
                    </a>
                    <button type="button" class="notice-modal-btn" onclick="closeNoticeModal()">Close</button>
                </div>
            </div>
        </div>
    </div>

    <div class="preloader" id="preloader" aria-label="Loading homepage">
        <div class="preloader-box">
            <img class="preloader-logo" src="<?php echo htmlspecialchars($officialLogo); ?>" alt="IPESS JOSTUM Logo">
            <div class="preloader-ring" aria-hidden="true"></div>
        </div>
    </div>
    
    <div class="topbar">
        <div class="container content">
            <div class="meta">
                <span><i class="fas fa-phone"></i> +234 704 366 7952</span>
                <span><i class="fas fa-envelope"></i> admissions@cipessjostum.edu.ng</span>
            </div>
            <div class="social">
                <span>portal.cipessjostum.edu.ng</span>
            </div>
        </div>
    </div>

    <header class="header">
        <div class="container content">
            <div class="brand">
                <img src="<?php echo htmlspecialchars($officialLogo); ?>" alt="IPESS JOSTUM Logo">
                <div class="brand-text">
                    <span class="brand-name">IPESS JOSTUM </span>
                    <span class="brand-sub">Center of Excellence in Sustainable Procurement, Environmental & Social Standards</span>
                </div>
            </div>
            <button class="menu-toggle" aria-label="Toggle navigation"><span></span></button>
            <nav class="nav">
                <div class="nav-item"><a href="#">Home</a></div>
                <div class="nav-item"><a href="#programmes">Programmes</a></div>
                <div class="nav-item"><a href="#requirements">Requirements</a></div>
                <div class="nav-item"><a href="#process">How to Apply</a></div>
                <div class="nav-item"><a href="#deadlines">Important Dates</a></div>
                <div class="nav-item"><a href="#faq">FAQs</a></div>
            </nav>
            <div class="portal-links">
                <?php foreach ($portalLinks as $link): ?>
                    <a class="pill<?php echo $link['variant'] === 'secondary' ? ' secondary' : ''; ?>" href="<?php echo htmlspecialchars($link['url']); ?>"><?php echo htmlspecialchars($link['label']); ?></a>
                <?php endforeach; ?>
            </div>
        </div>
    </header>

    <section class="hero">
        <div class="hero-bg" id="heroBg" style="background-image: url('<?php echo htmlspecialchars($heroImages[0]); ?>');"></div>
        <div class="hero-content container">
            <div>
                <h1><?php echo htmlspecialchars($heroContent['title']); ?></h1>
                <p><?php echo htmlspecialchars($heroContent['text']); ?></p>
                <div class="actions">
                    <button type="button" class="pill admissions-check" onclick="openNoticeModal()">
                        <i class="fas fa-graduation-cap"></i> Check Admissions List
                    </button>
                    <a class="pill" href="<?php echo htmlspecialchars($heroContent['primary_url']); ?>"><?php echo htmlspecialchars($heroContent['primary_label']); ?></a>
                    <a class="pill secondary" href="<?php echo htmlspecialchars($heroContent['secondary_url']); ?>"><?php echo htmlspecialchars($heroContent['secondary_label']); ?></a>
                </div>
            </div>
            <div>
                <?php if (!empty($notice) && !empty($notice['message'])): ?>
                    <div class="highlight-box">
                        <strong>Important Notice:</strong><br>
                        <?php echo nl2br(htmlspecialchars($notice['message'])); ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container welcome">
            <div class="vc-photo">
                <img src="<?php echo htmlspecialchars($vcContent['image']); ?>" alt="Center Leader">
            </div>
            <div class="welcome-card">
                <h2 class="section-title"><?php echo htmlspecialchars($vcContent['title']); ?></h2>
                <?php foreach ($vcContent['paragraphs'] as $paragraph): ?>
                    <p><?php echo htmlspecialchars($paragraph); ?></p>
                <?php endforeach; ?>
                <?php if (!empty($vcContent['signature_name'])): ?>
                    <p class="signature"><?php echo htmlspecialchars($vcContent['signature_name']); ?></p>
                <?php endif; ?>
                <?php if (!empty($vcContent['signature_role'])): ?>
                    <p class="signature"><?php echo htmlspecialchars($vcContent['signature_role']); ?></p>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <section class="section bg-light" id="programmes">
        <div class="container">
            <h2 class="section-title">Available Postgraduate Programmes</h2>
            <p class="text-muted">Explore the specialized postgraduate courses currently offered by the Center of Excellence:</p>
            <div class="grid-layout programmes-grid">
                <?php if (!empty($programmes)): ?>
                    <?php foreach ($programmes as $prog): ?>
                        <div class="card-item">
                            <h5><?php echo htmlspecialchars($prog['title']); ?></h5>
                            <p><?php echo htmlspecialchars($prog['description'] ?? 'Specialized course matching World Bank SPESSE requirements for corporate & public sector enhancement.'); ?></p>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="card-item">
                        <h5>Postgraduate Diploma (PGD)</h5>
                        <p>Specialized programs in Sustainable Procurement, Environmental Standards, and Social Standards.</p>
                    </div>
                    <div class="card-item">
                        <h5>Master of Science (M.Sc)</h5>
                        <p>Advanced study in Procurement Management, Environmental Standards, and Social Standards.</p>
                    </div>
                    <div class="card-item">
                        <h5>Doctor of Philosophy (PhD)</h5>
                        <p>Research-level specialization in sustainable development standards and implementation.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <section class="section" id="requirements">
        <div class="container">
            <h2 class="section-title">Admissions Entry Requirements</h2>
            <p class="text-muted">Ensure you satisfy the entry criteria before beginning your registration:</p>
            <div class="grid-layout">
                <?php if (!empty($requirements)): ?>
                    <?php foreach ($requirements as $req): ?>
                        <div class="card-item">
                            <h5><?php echo htmlspecialchars($req['title']); ?></h5>
                            <p><?php echo htmlspecialchars($req['description'] ?? ''); ?></p>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="card-item">
                        <h5>PGD Requirements</h5>
                        <p>A third-class degree or Higher National Diploma (HND) in a related discipline from an approved institution.</p>
                    </div>
                    <div class="card-item">
                        <h5>M.Sc Requirements</h5>
                        <p>A minimum of a Second Class Lower degree in a relevant discipline from a recognized institution.</p>
                    </div>
                    <div class="card-item">
                        <h5>PhD Requirements</h5>
                        <p>An M.Sc degree with an average grade point of B (or 60%) from a recognized university, along with a research proposal outline.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <section class="section bg-light" id="process">
        <div class="container">
            <h2 class="section-title text-center"><?php echo htmlspecialchars($processContent['title']); ?></h2>
            <p class="text-center text-muted mb-4"><?php echo htmlspecialchars($processContent['subtitle']); ?></p>
            <div class="process-steps">
                <?php foreach ($processContent['steps'] as $step): ?>
                    <div class="step-card">
                        <div class="step-num"><?php echo htmlspecialchars($step['number']); ?></div>
                        <h5><?php echo htmlspecialchars($step['title']); ?></h5>
                        <p><?php echo htmlspecialchars($step['description']); ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="section" id="deadlines">
        <div class="container">
            <h2 class="section-title">Important Dates & Milestones</h2>
            <p class="text-muted">Observe key dates for the current admissions and verification calendar:</p>
            <div class="deadlines-grid">
                <div class="deadlines-table">
                    <?php if (!empty($importantDates)): ?>
                        <?php foreach ($importantDates as $dateRow): ?>
                            <div class="deadline-row">
                                <span><?php echo htmlspecialchars($dateRow['title']); ?></span>
                                <strong><?php echo htmlspecialchars(date('F j, Y', strtotime($dateRow['event_date']))); ?></strong>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="deadline-row">
                            <span>Application Deadline</span>
                            <strong>September 3, 2026</strong>
                        </div>
                        <div class="deadline-row">
                            <span>Screening and Verification Flow</span>
                            <strong>September 15, 2026</strong>
                        </div>
                        <div class="deadline-row">
                            <span>Admission List Release</span>
                            <strong>October 1, 2026</strong>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>

    <section class="section bg-light" id="faq">
        <div class="container">
            <h2 class="section-title text-center">Frequently Asked Questions</h2>
            <div class="grid-layout">
                <?php if (!empty($faqs)): ?>
                    <?php foreach ($faqs as $faq): ?>
                        <div class="card-item">
                            <h5><?php echo htmlspecialchars($faq['question']); ?></h5>
                            <p><?php echo htmlspecialchars($faq['answer']); ?></p>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="card-item">
                        <h5>How long does verification take?</h5>
                        <p>Once you submit your application and referee uploads ID card, document verification usually takes 5-7 working days.</p>
                    </div>
                    <div class="card-item">
                        <h5>Can I apply with HND?</h5>
                        <p>Yes! HND candidates are fully eligible to apply for our Postgraduate Diploma (PGD) tracks.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="cta-section">
                <div>
                    <h2>Ready to start your application at IPESS?</h2>
                    <p>Advance your career with international standards in sustainable practices.</p>
                </div>
                <div>
                    <a class="pill" href="register.php">Apply Now</a>
                </div>
            </div>
        </div>
    </section>

    <footer class="footer">
        <div class="container footer-grid">
            <div>
                <h4>Contact IPESS Admissions</h4>
                <ul>
                    <li><i class="fas fa-phone"></i> +234 704 366 7952</li>
                    <li><i class="fas fa-envelope"></i> admissions@cipessjostum.edu.ng</li>
                    <li><i class="fas fa-map-marker-alt"></i> CIPESS Center, JOSTUM, Makurdi</li>
                </ul>
            </div>
            <div>
                <h4>Portal Resources</h4>
                <ul>
                    <li><a href="login.php">Candidate Login</a></li>
                    <li><a href="register.php">Create Account</a></li>
                    <li><a href="#process">Admission Steps</a></li>
                </ul>
            </div>
            <div>
                <h4>Useful Links</h4>
                <ul>
                    <li><a href="https://cipessfuam.edu.ng/">CIPESS Portal Home</a></li>
                    <li><a href="https://uam.edu.ng/">JOSTUM Main Website</a></li>
                    <li><a href="<?php echo app_url('ipessadmin/login.php'); ?>">Admin Login</a></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            &copy; <?php echo htmlspecialchars((string) $footerYear); ?> Center for Innovation in Procurement, Environmental and Social Standards (CIPESS), JOSTUM. Powered by ICT Directorate. All Rights Reserved.
        </div>
    </footer>

    <script>
        // Modal functions
        const noticeModal = document.getElementById('noticeModal');
        
        function openNoticeModal() {
            noticeModal?.classList.add('open');
            document.body.style.overflow = 'hidden'; // Lock background scroll
        }
        
        function closeNoticeModal() {
            noticeModal?.classList.remove('open');
            document.body.style.overflow = ''; // Restore background scroll
        }

        // Close modal when clicking outside or pressing Escape
        noticeModal?.addEventListener('click', (e) => {
            if (e.target === noticeModal) closeNoticeModal();
        });
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && noticeModal?.classList.contains('open')) {
                closeNoticeModal();
            }
        });

        const menuToggle = document.querySelector('.menu-toggle');
        const nav = document.querySelector('.nav');
        menuToggle?.addEventListener('click', () => {
            nav.classList.toggle('open');
            menuToggle.classList.toggle('active');
        });
        
        const preloader = document.getElementById('preloader');
        window.addEventListener('load', () => {
            setTimeout(() => preloader?.classList.add('hidden'), 450);
            
            // Check session storage to show modal once per session
            if (!sessionStorage.getItem('admissions_list_modal_shown')) {
                setTimeout(() => {
                    openNoticeModal();
                    sessionStorage.setItem('admissions_list_modal_shown', 'true');
                }, 800);
            }
        });
        setTimeout(() => preloader?.classList.add('hidden'), 3000);
    </script>
</body>
</html>

