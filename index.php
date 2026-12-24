<?php
declare(strict_types=1);

function esc(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

$name = 'Jerick James N. Abusaman';
$location = 'Zamboanga City, Philippines';
$email = 'jerickjamesabusaman31802@gmail.com';
$titles = ['Web Developer', 'Software Developer', 'Student Developer', 'Programmer & System Developer', 'Aspiring Software Engineer'];
$introduction = "I'm {$name}, a passionate student developer and aspiring software engineer based in Zamboanga City, Philippines. I have a strong interest in web development, software engineering, and system development. I enjoy transforming ideas into practical, efficient, and user-friendly digital solutions. I continuously explore new technologies, improve my programming skills, and work on projects that challenge my creativity and problem-solving abilities.";
$socials = [
    'GitHub' => ['https://github.com/JexsAbusaman', 'fab fa-github'],
    'Facebook' => ['https://www.facebook.com/Dark.Jecks', 'fab fa-facebook-f'],
    'LinkedIn' => ['https://www.linkedin.com/in/jerick-james-abusaman-456517458/', 'fab fa-linkedin-in'],
    'Instagram' => ['https://www.instagram.com/jex_3182/', 'fab fa-instagram'],
];
$skillGroups = [
    'Programming Languages' => [
        ['Python', 'fab fa-python'], ['HTML', 'fab fa-html5'], ['CSS', 'fab fa-css3-alt'],
        ['JavaScript', 'fab fa-js'], ['C++', 'fas fa-code'], ['Java', 'fab fa-java'],
        ['PHP', 'fab fa-php'], ['C#', 'fas fa-code'], ['SQL', 'fas fa-database'],
    ],
    'Frameworks & Tools' => [
        ['Next.js', 'fab fa-react'], ['Bootstrap', 'fab fa-bootstrap'], ['Tailwind CSS', 'fas fa-wind'],
    ],
    'Additional Skills' => [
        ['UI/UX Design', 'fas fa-bezier-curve'], ['AI Tools & Integration', 'fas fa-wand-magic-sparkles'],
        ['Microsoft Office', 'fas fa-file-word'],
    ],
];
$interests = ['Web Development', 'Software Development', 'System Development', 'UI/UX Design', 'AI Development & Integration', 'Mobile App Development'];
$projects = [
    ['Student Management System', 'A project focused on organizing and managing student information.', 'In Development', 'fas fa-user-graduate'],
    ['Enrollment Management System', 'A project designed to support the enrollment process and related records.', 'In Development', 'fas fa-file-signature'],
    ['Inventory Management System', 'A system concept for tracking items, inventory records, and stock movement.', 'In Development', 'fas fa-boxes-stacked'],
    ['Attendance Monitoring System', 'A project concept for recording and monitoring attendance information.', 'In Development', 'fas fa-calendar-check'],
    ['E-Commerce Website', 'An online shopping website concept with a modern storefront experience.', 'In Development', 'fas fa-cart-shopping'],
    ['Personal Website', 'A personal web presence for presenting work, skills, and professional identity.', 'Completed', 'fas fa-globe'],
    ['Mobile Application', 'A mobile application project currently in development.', 'In Development', 'fas fa-mobile-screen'],
];
$experience = [
    ['Self-Employed Developer', 'Independent software and system development projects.', 'fas fa-laptop-code'],
    ['Academic Development Experience', 'Programming and software projects completed or undertaken as part of university coursework.', 'fas fa-graduation-cap'],
];
?>
<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Portfolio of Jerick James N. Abusaman, web and software developer.">
    <meta name="theme-color" content="#0A0A0A">
    <title><?php echo esc($name); ?> | Web Developer</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>
        :root{--bg:#0a0a0a;--surface:#171717;--surface2:#202020;--gold:#d4af37;--goldlight:#f5d76e;--text:#f5f5f5;--muted:#aaa9a4;--border:rgba(212,175,55,.16);--shadow:0 24px 70px rgba(0,0,0,.28)}
        html[data-theme="light"]{--bg:#faf9f6;--surface:#fff;--surface2:#f1eee5;--gold:#a67c00;--goldlight:#d4af37;--text:#171717;--muted:#68665f;--border:rgba(166,124,0,.18);--shadow:0 24px 70px rgba(74,61,29,.10)}
        *{box-sizing:border-box}html{scroll-behavior:smooth;scroll-padding-top:88px}body{margin:0;font-family:"DM Sans",sans-serif;background:var(--bg);color:var(--text);line-height:1.65;overflow-x:hidden;transition:.35s}body:before{content:"";position:fixed;inset:0;pointer-events:none;background:radial-gradient(circle at 82% 12%,rgba(212,175,55,.07),transparent 20rem),radial-gradient(circle at 10% 70%,rgba(212,175,55,.035),transparent 18rem);z-index:-1}a{color:inherit;text-decoration:none}button,a{-webkit-tap-highlight-color:transparent}button{font:inherit}.container{width:min(1160px,calc(100% - 40px));margin-inline:auto}.section{padding:110px 0;position:relative}
        .site-header{position:fixed;inset:0 0 auto;height:76px;z-index:100;border-bottom:1px solid transparent;transition:.3s}.site-header.scrolled{background:color-mix(in srgb,var(--bg) 88%,transparent);backdrop-filter:blur(18px);border-color:var(--border)}.navbar{height:76px;display:flex;align-items:center;justify-content:space-between}.brand{width:46px;height:46px;display:grid;place-items:center;border:1px solid var(--gold);border-radius:50%;font-family:"Playfair Display",serif;font-weight:700;color:var(--goldlight);box-shadow:inset 0 0 18px rgba(212,175,55,.06)}.nav-links{display:flex;align-items:center;gap:28px}.nav-links a{color:var(--muted);font-size:.92rem;font-weight:600;position:relative}.nav-links a:after{content:"";position:absolute;left:50%;bottom:-10px;width:0;height:2px;background:var(--gold);transform:translateX(-50%);transition:.25s}.nav-links a:hover,.nav-links a.active{color:var(--goldlight)}.nav-links a.active:after{width:18px}.nav-actions{display:flex;align-items:center;gap:12px}.icon-button,.menu-toggle{border:1px solid var(--border);background:var(--surface);color:var(--text);cursor:pointer}.icon-button{width:42px;height:42px;border-radius:50%;display:grid;place-items:center}.icon-button:hover{color:var(--goldlight);border-color:var(--gold)}.menu-toggle{display:none;width:42px;height:42px;border-radius:50%;padding:11px}.menu-toggle span{display:block;height:2px;background:var(--text);margin:4px 0;transition:.25s}
        .hero{min-height:100svh;display:grid;align-items:center;padding-top:118px;overflow:hidden}.hero-grid{display:grid;grid-template-columns:1.12fr .88fr;align-items:center;gap:35px}.eyebrow{display:flex;align-items:center;gap:12px;color:var(--goldlight);text-transform:uppercase;letter-spacing:.18em;font-size:.78rem;font-weight:700}.eyebrow span{width:38px;height:1px;background:var(--gold)}.hero h1,.section-heading h2,.contact-copy h2{font-family:"Playfair Display",serif;letter-spacing:-.035em}.hero h1{max-width:760px;margin:12px 0 8px;font-size:clamp(3.2rem,6.3vw,6.1rem);line-height:.98}.typing-line{min-height:44px;color:var(--goldlight);font-size:clamp(1.15rem,2vw,1.5rem);font-weight:600;margin:18px 0 8px}.cursor{display:inline-block;width:2px;height:1.05em;margin-left:4px;background:var(--gold);vertical-align:-.14em;animation:blink .75s step-end infinite}.hero-intro{max-width:650px;color:var(--muted);font-size:1.02rem;margin:12px 0 30px}.hero-actions{display:flex;gap:14px}.button{min-height:50px;display:inline-flex;align-items:center;justify-content:center;gap:10px;border-radius:999px;padding:0 24px;font-weight:700;border:1px solid var(--gold);transition:.25s}.button-primary{background:var(--gold);color:#111;box-shadow:0 10px 30px rgba(212,175,55,.12)}.button-primary:hover{transform:translateY(-3px);box-shadow:0 14px 38px rgba(212,175,55,.28);background:var(--goldlight)}.button-secondary{background:transparent}.button-secondary:hover{background:var(--surface);transform:translateY(-3px)}.hero-socials,.footer-socials,.contact-socials{display:flex;gap:10px}.hero-socials{margin-top:26px}.hero-socials a,.footer-socials a,.contact-socials a{width:40px;height:40px;display:grid;place-items:center;border:1px solid var(--border);border-radius:50%;color:var(--muted);transition:.25s}.hero-socials a:hover,.footer-socials a:hover,.contact-socials a:hover{color:#111;background:var(--gold);border-color:var(--gold);transform:translateY(-3px)}
        .hero-visual{display:grid;place-items:center}.portrait-orbit{width:min(430px,38vw);aspect-ratio:.82;position:relative;display:grid;place-items:center}.portrait-orbit:before{content:"";position:absolute;inset:8% 5% 2%;border-radius:48% 48% 42% 42%;background:radial-gradient(circle at 50% 40%,rgba(245,215,110,.17),transparent 55%);border:1px solid var(--border)}.portrait{position:absolute;inset:12% 12% 5%;border-radius:48% 48% 42% 42%;overflow:hidden;display:grid;place-items:center;background:linear-gradient(145deg,var(--surface2),var(--surface));border:1px solid rgba(212,175,55,.24);box-shadow:var(--shadow),0 0 70px rgba(212,175,55,.08)}.portrait img{width:100%;height:100%;object-fit:cover;object-position:center 18%;display:block}.portrait-placeholder{width:100%;height:100%;display:grid;place-items:center;font-family:"Playfair Display",serif;font-size:clamp(5rem,10vw,8rem);color:var(--gold);background:radial-gradient(circle at 50% 35%,rgba(245,215,110,.13),transparent 42%),var(--surface)}.orbit{position:absolute;border:1px solid var(--border);border-radius:50%;animation:spin 18s linear infinite}.orbit:after{content:"";position:absolute;width:8px;height:8px;border-radius:50%;background:var(--goldlight);box-shadow:0 0 16px var(--gold)}.orbit-one{inset:3% -3%}.orbit-one:after{right:14%;top:10%}.orbit-two{inset:14% -9%;animation-direction:reverse;animation-duration:23s}.orbit-two:after{left:8%;bottom:18%}.location-chip{position:absolute;left:-25px;bottom:12%;z-index:3;display:flex;align-items:center;gap:8px;background:color-mix(in srgb,var(--surface) 92%,transparent);border:1px solid var(--border);backdrop-filter:blur(12px);padding:10px 14px;border-radius:999px;font-size:.78rem;box-shadow:var(--shadow)}.location-chip i{color:var(--gold)}.scroll-cue{position:absolute;bottom:28px;left:50%;width:24px;height:38px;border:1px solid var(--border);border-radius:20px;transform:translateX(-50%)}.scroll-cue span{position:absolute;left:50%;top:7px;width:3px;height:7px;border-radius:4px;background:var(--gold);animation:scrollDown 1.8s ease-in-out infinite}
        .section-heading{margin-bottom:48px}.section-heading.centered{text-align:center}.section-kicker{color:var(--gold);text-transform:uppercase;letter-spacing:.2em;font-size:.76rem;font-weight:800;margin:0 0 10px}.section-heading h2,.contact-copy h2{font-size:clamp(2.25rem,4.5vw,4.3rem);line-height:1.06;margin:0}.section-heading h2 span,.contact-copy h2 span{color:var(--goldlight)}.about-grid{display:grid;grid-template-columns:1fr 1fr;gap:24px}.about-card{min-height:390px;padding:44px;border:1px solid var(--border);border-radius:24px;background:linear-gradient(145deg,var(--surface),transparent);display:flex;flex-direction:column;justify-content:space-between}.about-card p{color:var(--muted);font-size:1.06rem}.about-mark{width:62px;height:62px;display:grid;place-items:center;border-radius:18px;background:rgba(212,175,55,.09);border:1px solid var(--border);color:var(--goldlight);font-size:1.35rem}.about-values{display:grid;gap:12px}.value-card{display:grid;grid-template-columns:46px 1fr;gap:16px;align-items:start;padding:18px 20px;background:var(--surface);border:1px solid var(--border);border-radius:16px;transition:.25s}.value-card:hover{transform:translateX(5px);border-color:rgba(212,175,55,.38)}.value-card>i{color:var(--gold);margin-top:4px}.value-card h3{margin:0 0 3px;font-size:1rem}.value-card p{margin:0;color:var(--muted);font-size:.88rem}
        .skill-groups{display:grid;grid-template-columns:repeat(3,1fr);gap:18px}.skill-panel{background:var(--surface);border:1px solid var(--border);border-radius:20px;padding:28px}.skill-panel h3{margin:0 0 20px;font-size:1rem;color:var(--goldlight)}.skill-list{display:grid;grid-template-columns:repeat(2,1fr);gap:10px}.skill-item{min-height:54px;display:flex;align-items:center;gap:10px;padding:9px 10px;background:var(--bg);border:1px solid transparent;border-radius:12px;font-size:.82rem;transition:.25s}.skill-item i{width:26px;text-align:center;color:var(--gold)}.skill-item:hover{border-color:var(--border);transform:translateY(-2px);color:var(--goldlight)}.interests{margin-top:18px;padding:24px 28px;border-radius:20px;border:1px solid var(--border);background:linear-gradient(90deg,var(--surface),transparent)}.interests h3{margin:0 0 14px;font-size:1rem}.interest-tags{display:flex;flex-wrap:wrap;gap:8px}.interest-tags span{padding:8px 12px;border:1px solid var(--border);border-radius:999px;color:var(--muted);font-size:.78rem}
        .featured-project{display:grid;grid-template-columns:1.05fr .95fr;min-height:430px;border:1px solid rgba(212,175,55,.28);border-radius:24px;overflow:hidden;background:var(--surface);box-shadow:var(--shadow)}.featured-preview{background:radial-gradient(circle at 40% 50%,rgba(212,175,55,.14),transparent 45%),#111;padding:28px;display:flex;flex-direction:column;border-right:1px solid var(--border)}.browser-bar{height:30px;display:flex;gap:6px}.browser-bar span{width:7px;height:7px;border-radius:50%;background:var(--gold);opacity:.6}.featured-screen{flex:1;margin:8px 0 10px;display:grid;place-items:center;align-content:center;gap:16px;border:1px solid var(--border);border-radius:14px;text-align:center}.featured-screen>i{width:72px;height:72px;display:grid;place-items:center;border-radius:22px;background:var(--gold);color:#111;font-size:1.7rem}.featured-screen p{margin:0;font-family:"Playfair Display",serif;font-size:1.35rem}.featured-screen span{color:var(--muted);font-size:.78rem}.featured-content{padding:38px;display:flex;flex-direction:column;justify-content:center}.featured-label{color:var(--goldlight);text-transform:uppercase;letter-spacing:.12em;font-size:.68rem;font-weight:800;margin-bottom:12px}.featured-content h3{font-family:"Playfair Display",serif;font-size:clamp(1.7rem,2.5vw,2.35rem);line-height:1.12;margin:0 0 5px}.institution{color:var(--gold);font-size:.82rem;margin:0 0 16px}.featured-content>p:not(.institution){color:var(--muted);font-size:.88rem}.feature-list{list-style:none;padding:0;margin:12px 0 20px;display:grid;grid-template-columns:1fr 1fr;gap:8px 12px;color:var(--muted);font-size:.76rem}.feature-list i{color:var(--gold);margin-right:7px}.status{display:inline-flex;width:fit-content;border-radius:999px;padding:5px 10px;font-size:.68rem;font-weight:800}.status-development{color:#d8bc66;background:rgba(212,175,55,.1);border:1px solid rgba(212,175,55,.18)}.status-completed{color:#68c995;background:rgba(80,180,125,.1);border:1px solid rgba(80,180,125,.18)}.project-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:16px;margin-top:16px}.project-card{min-height:260px;position:relative;padding:24px;border:1px solid var(--border);border-radius:18px;background:var(--surface);transition:.28s;overflow:hidden}.project-card:hover{transform:translateY(-7px);border-color:rgba(212,175,55,.34);box-shadow:var(--shadow)}.project-icon{width:48px;height:48px;display:grid;place-items:center;border-radius:14px;background:rgba(212,175,55,.09);color:var(--goldlight);border:1px solid var(--border)}.project-meta{position:absolute;right:20px;top:22px}.project-card h3{margin:22px 0 8px;font-size:1.05rem}.project-card p{color:var(--muted);font-size:.84rem;margin:0}
        .education-card{min-height:210px;display:grid;grid-template-columns:92px 1fr;gap:26px;align-items:center;position:relative;overflow:hidden;padding:38px;border:1px solid var(--border);border-radius:24px;background:linear-gradient(110deg,var(--surface),transparent)}.education-icon{width:92px;height:92px;display:grid;place-items:center;border-radius:22px;background:rgba(212,175,55,.09);color:var(--goldlight);border:1px solid var(--border);font-size:2rem}.education-year{display:inline-block;color:var(--gold);text-transform:uppercase;letter-spacing:.14em;font-size:.72rem;font-weight:800;margin-bottom:8px}.education-content h3{font-family:"Playfair Display",serif;font-size:clamp(1.45rem,2.5vw,2.1rem);margin:0 0 4px}.education-content p{color:var(--muted);margin:0}.experience-grid{display:grid;grid-template-columns:repeat(2,1fr);gap:18px}.experience-card{min-height:220px;padding:32px;border:1px solid var(--border);border-radius:20px;background:var(--surface)}.experience-icon{width:52px;height:52px;display:grid;place-items:center;border-radius:50%;color:var(--goldlight);background:rgba(212,175,55,.08);border:1px solid var(--border)}.experience-card h3{margin:22px 0 7px;font-size:1.18rem}.experience-card p{color:var(--muted);margin:0}
        .contact-section{padding-bottom:140px}.contact-card{display:grid;grid-template-columns:1fr .9fr;gap:50px;align-items:center;padding:50px;border:1px solid var(--border);border-radius:26px;background:linear-gradient(135deg,var(--surface),transparent);box-shadow:var(--shadow)}.contact-copy>p:last-child{color:var(--muted)}.contact-panel{background:var(--bg);border:1px solid var(--border);border-radius:18px;padding:18px}.email-row{display:grid;grid-template-columns:48px 1fr auto;align-items:center;gap:12px}.email-icon{width:48px;height:48px;display:grid;place-items:center;border-radius:14px;background:rgba(212,175,55,.09);color:var(--gold)}.email-row div:nth-child(2) span{display:block;color:var(--muted);font-size:.68rem}.email-row a{display:block;font-size:.82rem;overflow-wrap:anywhere}.copy-button{min-width:76px;height:40px;border:1px solid var(--border);border-radius:10px;background:var(--surface);color:var(--text);cursor:pointer}.copy-button:hover{border-color:var(--gold);color:var(--goldlight)}.contact-socials{margin-top:16px;padding-top:16px;border-top:1px solid var(--border)}.contact-socials a{width:38px;height:38px}
        .footer{border-top:1px solid var(--border);padding:30px 0}.footer-grid{display:grid;grid-template-columns:auto 1fr auto;align-items:center;gap:18px}.footer-brand{width:42px;height:42px}.footer-name{margin:0;font-weight:700}.copyright{margin:0;color:var(--muted);font-size:.76rem}.footer-socials a{width:38px;height:38px}.back-to-top{position:absolute;right:24px;width:42px;height:42px;display:grid;place-items:center;border:1px solid var(--border);border-radius:50%;color:var(--gold);background:var(--surface);opacity:0;transform:translateY(20px);transition:.3s}.back-to-top.visible{opacity:1;transform:translateY(0)}
        .reveal{opacity:0;transform:translateY(24px);transition:.75s}.reveal.visible{opacity:1;transform:none}@keyframes blink{50%{opacity:0}}@keyframes spin{to{transform:rotate(360deg)}}@keyframes scrollDown{0%,100%{opacity:.3;transform:translate(-50%,0)}50%{opacity:1;transform:translate(-50%,10px)}}
        @media(max-width:980px){.nav-links{position:fixed;left:20px;right:20px;top:86px;display:grid;gap:0;padding:10px;border:1px solid var(--border);border-radius:18px;background:var(--surface);box-shadow:var(--shadow);opacity:0;visibility:hidden;transform:translateY(-10px);transition:.25s}.nav-links.open{opacity:1;visibility:visible;transform:none}.nav-links a{padding:12px 14px;border-radius:10px}.nav-links a:after{display:none}.menu-toggle{display:block}.hero-grid{grid-template-columns:1fr .72fr}.portrait-orbit{width:34vw}.skill-groups{grid-template-columns:1fr 1fr}.featured-project{grid-template-columns:1fr 1fr}.project-grid{grid-template-columns:repeat(2,1fr)}}
        @media(max-width:720px){.container{width:min(100% - 28px,1160px)}.section{padding:78px 0}.site-header,.navbar{height:68px}.hero{min-height:auto;padding-top:105px;padding-bottom:88px}.hero-grid,.about-grid,.skill-groups,.featured-project,.experience-grid,.contact-card{grid-template-columns:1fr}.hero-copy{text-align:center}.eyebrow,.hero-actions,.hero-socials{justify-content:center}.hero h1{font-size:clamp(2.7rem,13vw,4.4rem)}.hero-intro{margin-inline:auto}.hero-visual{margin-top:35px}.portrait-orbit{width:min(330px,82vw)}.location-chip{left:0}.scroll-cue{display:none}.about-card{min-height:300px;padding:28px}.featured-preview{min-height:330px;border-right:0;border-bottom:1px solid var(--border)}.featured-content{padding:28px}.feature-list{grid-template-columns:1fr}.project-grid{grid-template-columns:1fr}.education-card{grid-template-columns:72px 1fr;padding:26px}.education-icon{width:72px;height:72px}.contact-card{padding:28px;gap:30px}.footer-grid{grid-template-columns:auto 1fr}.footer-socials{grid-column:1/-1}}
        @media(max-width:430px){.hero-actions{flex-direction:column}.button{width:100%}.skill-list{grid-template-columns:1fr}.skill-panel{padding:22px}.interest-tags{display:grid;grid-template-columns:1fr 1fr}.interest-tags span{text-align:center}.education-card{grid-template-columns:1fr}.email-row{grid-template-columns:42px 1fr}.email-icon{width:42px;height:42px}.copy-button{grid-column:1/-1;width:100%}}
        @media(prefers-reduced-motion:reduce){html{scroll-behavior:auto}*,*:before,*:after{animation-duration:.01ms!important;animation-iteration-count:1!important;transition-duration:.01ms!important}.reveal{opacity:1;transform:none}}
        /* Frosted-glass surface treatment */
        .site-header{background:color-mix(in srgb,var(--bg) 78%,transparent)}
        .site-header.scrolled{background:color-mix(in srgb,var(--bg) 68%,transparent);backdrop-filter:blur(22px) saturate(140%);-webkit-backdrop-filter:blur(22px) saturate(140%);border-color:rgba(212,175,55,.12);box-shadow:0 12px 32px rgba(0,0,0,.12)}
        .brand,.icon-button,.menu-toggle,.back-to-top,.project-icon,.experience-icon,.education-icon,.about-mark,.email-icon,.location-chip,.contact-socials a,.footer-socials a,.hero-socials a{background:linear-gradient(145deg,rgba(255,255,255,.09),rgba(255,255,255,.025));backdrop-filter:blur(14px) saturate(135%);-webkit-backdrop-filter:blur(14px) saturate(135%);box-shadow:inset 0 1px 0 rgba(255,255,255,.08),0 10px 28px rgba(0,0,0,.10)}
        html[data-theme="light"] .brand,html[data-theme="light"] .icon-button,html[data-theme="light"] .menu-toggle,html[data-theme="light"] .back-to-top,html[data-theme="light"] .project-icon,html[data-theme="light"] .experience-icon,html[data-theme="light"] .education-icon,html[data-theme="light"] .about-mark,html[data-theme="light"] .email-icon,html[data-theme="light"] .location-chip,html[data-theme="light"] .contact-socials a,html[data-theme="light"] .footer-socials a,html[data-theme="light"] .hero-socials a{background:rgba(255,255,255,.58)}
        .nav-links{border:1px solid transparent;border-radius:16px}
        @media(max-width:980px){.nav-links{background:linear-gradient(145deg,rgba(23,23,23,.86),rgba(23,23,23,.66));backdrop-filter:blur(22px) saturate(140%);-webkit-backdrop-filter:blur(22px) saturate(140%);border-color:var(--border);box-shadow:inset 0 1px 0 rgba(255,255,255,.06),0 18px 45px rgba(0,0,0,.24)}html[data-theme="light"] .nav-links{background:rgba(255,255,255,.78)}}
        .about-card,.value-card,.skill-panel,.interests,.featured-project,.project-card,.education-card,.experience-card,.contact-card,.contact-panel,.portrait,.featured-preview,.featured-screen,.skill-item{background:linear-gradient(145deg,rgba(255,255,255,.075),rgba(255,255,255,.018));backdrop-filter:blur(18px) saturate(125%);-webkit-backdrop-filter:blur(18px) saturate(125%);box-shadow:inset 0 1px 0 rgba(255,255,255,.07),0 18px 45px rgba(0,0,0,.12)}
        html[data-theme="light"] .about-card,html[data-theme="light"] .value-card,html[data-theme="light"] .skill-panel,html[data-theme="light"] .interests,html[data-theme="light"] .featured-project,html[data-theme="light"] .project-card,html[data-theme="light"] .education-card,html[data-theme="light"] .experience-card,html[data-theme="light"] .contact-card,html[data-theme="light"] .contact-panel,html[data-theme="light"] .portrait,html[data-theme="light"] .featured-preview,html[data-theme="light"] .featured-screen,html[data-theme="light"] .skill-item{background:rgba(255,255,255,.62);box-shadow:inset 0 1px 0 rgba(255,255,255,.82),0 18px 45px rgba(74,61,29,.08)}
        .featured-project,.project-card,.about-card,.value-card,.skill-panel,.education-card,.experience-card,.contact-card{border-color:rgba(212,175,55,.14)}
    </style>
</head>
<body>
<header class="site-header">
    <nav class="navbar container" aria-label="Primary navigation">
        <a class="brand" href="#home" aria-label="Jerick Abusaman home">JA</a>
        <div class="nav-links" id="navLinks">
            <?php foreach (['Home'=>'home','About'=>'about','Skills'=>'skills','Projects'=>'projects','Education'=>'education','Experience'=>'experience','Contact'=>'contact'] as $label=>$id): ?>
                <a href="#<?php echo $id; ?>" data-nav="<?php echo $id; ?>"><?php echo $label; ?></a>
            <?php endforeach; ?>
        </div>
        <div class="nav-actions">
            <button class="icon-button theme-toggle" type="button" aria-label="Switch to light theme"><i class="fas fa-sun"></i></button>
            <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="navLinks" aria-label="Open navigation menu"><span></span><span></span><span></span></button>
        </div>
    </nav>
</header>
<main>
    <section class="hero section" id="home">
        <div class="hero-grid container">
            <div class="hero-copy reveal">
                <p class="eyebrow"><span></span>Hello, I'm</p>
                <h1><?php echo esc($name); ?></h1>
                <p class="typing-line"><span id="typingText"></span><span class="cursor"></span></p>
                <p class="hero-intro"><?php echo esc($introduction); ?></p>
                <div class="hero-actions"><a class="button button-primary" href="#projects">View Projects <i class="fas fa-arrow-right"></i></a><a class="button button-secondary" href="#contact">Contact Me</a></div>
                <div class="hero-socials">
                    <?php foreach ($socials as $label=>$social): ?><a href="<?php echo esc($social[0]); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php echo esc($label); ?>"><i class="<?php echo esc($social[1]); ?>"></i></a><?php endforeach; ?>
                </div>
            </div>
            <div class="hero-visual reveal">
                <div class="portrait-orbit">
                    <div class="orbit orbit-one"></div><div class="orbit orbit-two"></div>
                    <div class="portrait"><img src="p1.jpg" alt="Portrait of <?php echo esc($name); ?>" width="900" height="1200"></div>
                    <div class="location-chip"><i class="fas fa-location-dot"></i><?php echo esc($location); ?></div>
                </div>
            </div>
        </div>
        <a class="scroll-cue" href="#about" aria-label="Scroll to about"></a>
    </section>
    <section class="section" id="about">
        <div class="container">
            <div class="section-heading reveal"><p class="section-kicker">About Me</p><h2>Building with purpose.<br><span>Growing with curiosity.</span></h2></div>
            <div class="about-grid">
                <div class="about-card reveal"><div class="about-mark"><i class="fas fa-code"></i></div><p><?php echo esc($introduction); ?></p></div>
                <div class="about-values">
                    <?php
                    $values=[['fas fa-heart','Passionate Programmer','Driven by a genuine interest in building useful and practical digital solutions.'],['fas fa-layer-group','Modern Technology','Interested in exploring modern tools across web, software, and system development.'],['fas fa-pen-ruler','Thoughtful UI/UX','Focused on clear interfaces that feel approachable, responsive, and easy to use.'],['fas fa-puzzle-piece','Problem Solver','Committed to continuous learning and improving creativity and problem-solving abilities.']];
                    foreach($values as $value): ?>
                        <article class="value-card reveal"><i class="<?php echo esc($value[0]); ?>"></i><div><h3><?php echo esc($value[1]); ?></h3><p><?php echo esc($value[2]); ?></p></div></article>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>
    <section class="section" id="skills">
        <div class="container">
            <div class="section-heading centered reveal"><p class="section-kicker">Technical Skills</p><h2>Tools &amp; <span>Technologies</span></h2></div>
            <div class="skill-groups">
                <?php foreach($skillGroups as $group=>$skills): ?>
                    <article class="skill-panel reveal"><h3><?php echo esc($group); ?></h3><div class="skill-list"><?php foreach($skills as $skill): ?><div class="skill-item"><i class="<?php echo esc($skill[1]); ?>"></i><span><?php echo esc($skill[0]); ?></span></div><?php endforeach; ?></div></article>
                <?php endforeach; ?>
            </div>
            <div class="interests reveal"><h3>Areas of Interest</h3><div class="interest-tags"><?php foreach($interests as $interest): ?><span><?php echo esc($interest); ?></span><?php endforeach; ?></div></div>
        </div>
    </section>
    <section class="section" id="projects">
        <div class="container">
            <div class="section-heading reveal"><p class="section-kicker">Selected Work</p><h2>Projects &amp; <span>Concepts</span></h2></div>
            <article class="featured-project reveal">
                <div class="featured-preview"><div class="browser-bar"><span></span><span></span><span></span></div><div class="featured-screen"><i class="fas fa-file-shield"></i><div><p>Automated E-Clearance</p><span>HRMU Digital Clearance Platform</span></div></div></div>
                <div class="featured-content">
                    <div class="featured-label"><i class="fas fa-star"></i> Featured Capstone</div><h3>Automated E-Clearance System for HRMU</h3><p class="institution">Zamboanga Peninsula Polytechnic State University</p>
                    <p>A web-based employee clearance management system designed to digitize the traditional paper-based clearance process. The platform allows university employees to process clearance requests electronically and signatory offices to review and approve requests online.</p>
                    <ul class="feature-list"><li><i class="fas fa-check"></i>Digital clearance processing</li><li><i class="fas fa-check"></i>Online clearance requests</li><li><i class="fas fa-check"></i>Electronic signatory approval</li><li><i class="fas fa-check"></i>Centralized clearance transactions</li><li><i class="fas fa-check"></i>Reduced manual paperwork</li></ul>
                    <span class="status status-development">In Development</span>
                </div>
            </article>
            <div class="project-grid">
                <?php foreach($projects as $project): ?><article class="project-card reveal"><div class="project-icon"><i class="<?php echo esc($project[3]); ?>"></i></div><div class="project-meta"><span class="status <?php echo $project[2]==='Completed'?'status-completed':'status-development'; ?>"><?php echo esc($project[2]); ?></span></div><h3><?php echo esc($project[0]); ?></h3><p><?php echo esc($project[1]); ?></p></article><?php endforeach; ?>
            </div>
        </div>
    </section>
    <section class="section" id="education">
        <div class="container"><div class="section-heading reveal"><p class="section-kicker">Education</p><h2>Academic <span>Foundation</span></h2></div><article class="education-card reveal"><div class="education-icon"><i class="fas fa-building-columns"></i></div><div class="education-content"><span class="education-year">Fourth Year</span><h3>Bachelor of Science in Information Technology</h3><p>Zamboanga Peninsula Polytechnic State University</p></div></article></div>
    </section>
    <section class="section" id="experience">
        <div class="container"><div class="section-heading centered reveal"><p class="section-kicker">Experience</p><h2>Learning through <span>Building</span></h2></div><div class="experience-grid"><?php foreach($experience as $item): ?><article class="experience-card reveal"><div class="experience-icon"><i class="<?php echo esc($item[2]); ?>"></i></div><h3><?php echo esc($item[0]); ?></h3><p><?php echo esc($item[1]); ?></p></article><?php endforeach; ?></div></div>
    </section>
    <section class="section contact-section" id="contact">
        <div class="container"><div class="contact-card reveal"><div class="contact-copy"><p class="section-kicker">Get in Touch</p><h2>Let's build something <span>meaningful.</span></h2><p>Have a project, opportunity, or idea in mind? Feel free to reach out.</p></div><div class="contact-panel"><div class="email-row"><div class="email-icon"><i class="fas fa-envelope"></i></div><div><span>Email Address</span><a href="mailto:<?php echo esc($email); ?>"><?php echo esc($email); ?></a></div><button class="copy-button" type="button" data-copy="<?php echo esc($email); ?>"><i class="fas fa-copy"></i><span>Copy</span></button></div><div class="contact-socials"><?php foreach($socials as $label=>$social): ?><a href="<?php echo esc($social[0]); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php echo esc($label); ?>"><i class="<?php echo esc($social[1]); ?>"></i></a><?php endforeach; ?></div></div></div></div>
    </section>
</main>
<footer class="footer"><div class="container footer-grid"><a class="brand footer-brand" href="#home" aria-label="Back to home">JA</a><div><p class="footer-name"><?php echo esc($name); ?></p><p class="copyright">&copy; <?php echo date('Y'); ?> All rights reserved.</p></div><div class="footer-socials"><?php foreach($socials as $label=>$social): ?><a href="<?php echo esc($social[0]); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php echo esc($label); ?>"><i class="<?php echo esc($social[1]); ?>"></i></a><?php endforeach; ?></div></div><a class="back-to-top" href="#home" aria-label="Back to top"><i class="fas fa-arrow-up"></i></a></footer>
<script>
const root=document.documentElement,themeToggle=document.querySelector('.theme-toggle'),menuToggle=document.querySelector('.menu-toggle'),navLinks=document.querySelector('.nav-links'),header=document.querySelector('.site-header'),backToTop=document.querySelector('.back-to-top');
function setTheme(theme){root.dataset.theme=theme;localStorage.setItem('portfolio-theme',theme);themeToggle.innerHTML=theme==='dark'?'<i class="fas fa-sun"></i>':'<i class="fas fa-moon"></i>';themeToggle.setAttribute('aria-label',theme==='dark'?'Switch to light theme':'Switch to dark theme');document.querySelector('meta[name="theme-color"]').setAttribute('content',theme==='dark'?'#0A0A0A':'#FAF9F6')}
setTheme(localStorage.getItem('portfolio-theme')==='light'?'light':'dark');
themeToggle.addEventListener('click',()=>setTheme(root.dataset.theme==='dark'?'light':'dark'));
menuToggle.addEventListener('click',()=>{const open=navLinks.classList.toggle('open');menuToggle.setAttribute('aria-expanded',String(open));menuToggle.setAttribute('aria-label',open?'Close navigation menu':'Open navigation menu')});
navLinks.addEventListener('click',e=>{if(e.target.matches('a')){navLinks.classList.remove('open');menuToggle.setAttribute('aria-expanded','false')}});
const titles=<?php echo json_encode($titles,JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP); ?>,typingText=document.querySelector('#typingText');let titleIndex=0,charIndex=0,deleting=false;
function typeTitle(){if(!typingText)return;const title=titles[titleIndex];typingText.textContent=title.slice(0,charIndex);if(!deleting&&charIndex<title.length){charIndex++;setTimeout(typeTitle,70)}else if(!deleting){deleting=true;setTimeout(typeTitle,1700)}else if(charIndex>0){charIndex--;setTimeout(typeTitle,35)}else{deleting=false;titleIndex=(titleIndex+1)%titles.length;setTimeout(typeTitle,350)}}
if(!window.matchMedia('(prefers-reduced-motion: reduce)').matches)typeTitle();else typingText.textContent=titles[0];
const revealObserver=new IntersectionObserver(entries=>entries.forEach(entry=>{if(entry.isIntersecting){entry.target.classList.add('visible');revealObserver.unobserve(entry.target)}}),{threshold:.12});document.querySelectorAll('.reveal').forEach(el=>revealObserver.observe(el));
const navItems=document.querySelectorAll('[data-nav]'),sections=document.querySelectorAll('main section[id]'),activeObserver=new IntersectionObserver(entries=>entries.forEach(entry=>{if(entry.isIntersecting)navItems.forEach(item=>item.classList.toggle('active',item.dataset.nav===entry.target.id))}),{rootMargin:'-35% 0px -55%',threshold:0});sections.forEach(section=>activeObserver.observe(section));
window.addEventListener('scroll',()=>{header.classList.toggle('scrolled',window.scrollY>20);backToTop.classList.toggle('visible',window.scrollY>500)},{passive:true});
document.querySelector('.copy-button')?.addEventListener('click',async e=>{const button=e.currentTarget,email=button.dataset.copy;try{await navigator.clipboard.writeText(email);button.innerHTML='<i class="fas fa-check"></i><span>Copied</span>';setTimeout(()=>button.innerHTML='<i class="fas fa-copy"></i><span>Copy</span>',1800)}catch{window.location.href=`mailto:${email}`}});
</script>
</body>
</html>
