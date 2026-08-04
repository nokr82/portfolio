<!DOCTYPE html>
<html lang="ko">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>홍동우 | Backend Developer Portfolio</title>
    <meta name="description" content="운영 환경을 이해하는 백엔드 개발자 홍동우의 포트폴리오. PHP·Python·Node.js 백엔드, OTT 미디어 처리, 쇼핑몰·예약 시스템 개발 경험과 AI 도구 활용 사례를 소개합니다.">
    <meta property="og:type" content="website">
    <meta property="og:locale" content="ko_KR">
    <meta property="og:title" content="홍동우 | Backend Developer Portfolio">
    <meta property="og:description" content="운영 환경을 이해하는 백엔드 개발자 홍동우의 포트폴리오. 문제를 스스로 발견하고 해결하는 개발 경험을 소개합니다.">
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHZpZXdCb3g9IjAgMCA2NCA2NCI+PGRlZnM+PGxpbmVhckdyYWRpZW50IGlkPSJnIiB4MT0iMCIgeTE9IjAiIHgyPSI2NCIgeTI9IjY0Ij48c3RvcCBvZmZzZXQ9IjAiIHN0b3AtY29sb3I9IiMyNTYzZWIiLz48c3RvcCBvZmZzZXQ9IjEiIHN0b3AtY29sb3I9IiM3YzNhZWQiLz48L2xpbmVhckdyYWRpZW50PjwvZGVmcz48cmVjdCB3aWR0aD0iNjQiIGhlaWdodD0iNjQiIHJ4PSIxNiIgZmlsbD0idXJsKCNnKSIvPjx0ZXh0IHg9IjMyIiB5PSI0MyIgZm9udC1mYW1pbHk9IkFyaWFsLCBzYW5zLXNlcmlmIiBmb250LXNpemU9IjI3IiBmb250LXdlaWdodD0iOTAwIiBmaWxsPSIjZmZmZmZmIiB0ZXh0LWFuY2hvcj0ibWlkZGxlIj5IRDwvdGV4dD48L3N2Zz4=">

    <style>
    :root {
        --bg: #0f172a;
        --text: #0f172a;
        --muted: #64748b;
        --primary: #2563eb;
        --primary-dark: #1d4ed8;
        --line: #e2e8f0;
        --section: #f8fafc;
        --white: #ffffff;
        --shadow: 0 24px 70px rgba(15, 23, 42, 0.12);
        --radius: 24px;
        --ai: #7c3aed;
        --ai-light: #a78bfa;
    }

    * { box-sizing: border-box; margin: 0; padding: 0; }
    html { scroll-behavior: smooth; }

    body {
        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", "Pretendard", "Noto Sans KR", sans-serif;
        background: var(--section);
        color: var(--text);
        line-height: 1.6;
    }

    a { color: inherit; text-decoration: none; }
    img { max-width: 100%; display: block; }

    .container {
        width: min(1120px, calc(100% - 40px));
        margin: 0 auto;
    }

    /* ── Header ─────────────────────────────── */
    .site-header {
        position: fixed; top: 0; left: 0; width: 100%;
        z-index: 999;
        background: rgba(15, 23, 42, 0.82);
        backdrop-filter: blur(18px);
        border-bottom: 1px solid rgba(255,255,255,0.08);
    }

    .nav {
        height: 72px;
        display: flex; align-items: center; justify-content: space-between;
    }

    .logo {
        font-weight: 800; color: var(--white);
        font-size: 1.05rem; letter-spacing: -0.02em;
    }
    .logo span { color: #93c5fd; }

    .nav-menu {
        display: flex; gap: 28px;
        list-style: none; color: #cbd5e1; font-size: 0.95rem;
    }
    .nav-menu a { transition: color 0.2s; }
    .nav-menu a:hover { color: var(--white); }

    .nav-contact {
        padding: 10px 20px; border-radius: 999px;
        background: var(--primary); color: var(--white);
        font-size: 0.9rem; font-weight: 700; transition: 0.2s;
    }
    .nav-contact:hover { background: var(--primary-dark); transform: translateY(-2px); }

    /* ── Hero ────────────────────────────────── */
    .hero {
        min-height: 100vh; padding-top: 72px;
        display: flex; align-items: center;
        background:
            radial-gradient(circle at 15% 25%, rgba(37,99,235,0.4), transparent 32%),
            radial-gradient(circle at 80% 10%, rgba(124,58,237,0.22), transparent 30%),
            radial-gradient(circle at 85% 75%, rgba(14,165,233,0.18), transparent 28%),
            linear-gradient(135deg, #020617 0%, #0f172a 50%, #130f2a 100%);
        color: var(--white); overflow: hidden; position: relative;
    }

    .hero::after {
        content: ""; position: absolute;
        right: -160px; bottom: -160px;
        width: 480px; height: 480px; border-radius: 50%;
        background: rgba(124,58,237,0.15); filter: blur(24px);
    }

    .hero-grid {
        display: grid; grid-template-columns: 1.2fr 0.8fr;
        gap: 60px; align-items: center;
        position: relative; z-index: 1;
    }

    .eyebrow {
        display: inline-flex; align-items: center; gap: 8px;
        padding: 8px 16px; border-radius: 999px;
        background: rgba(124,58,237,0.2);
        color: #c4b5fd;
        border: 1px solid rgba(167,139,250,0.3);
        font-size: 0.88rem; font-weight: 700;
        margin-bottom: 24px; letter-spacing: 0.02em;
    }
    .eyebrow::before {
        content: ""; width: 8px; height: 8px;
        background: #22c55e; border-radius: 50%; flex-shrink: 0;
    }

    .hero h1 {
        font-size: clamp(2.6rem, 5.5vw, 5rem);
        line-height: 1.1; letter-spacing: -0.05em;
        margin-bottom: 22px; font-weight: 900;
    }
    .hero h1 strong { color: #60a5fa; }

    .hero-desc {
        color: #cbd5e1; font-size: 1.08rem;
        line-height: 1.9; max-width: 580px; margin-bottom: 32px;
    }

    .hero-actions {
        display: flex; flex-wrap: wrap; gap: 12px; margin-bottom: 36px;
    }

    .btn {
        display: inline-flex; align-items: center; justify-content: center;
        padding: 14px 24px; border-radius: 999px;
        font-weight: 800; font-size: 0.95rem;
        transition: 0.22s; border: 1px solid transparent;
    }
    .btn-primary {
        background: var(--primary); color: var(--white);
        box-shadow: 0 14px 35px rgba(37,99,235,0.4);
    }
    .btn-primary:hover { background: var(--primary-dark); transform: translateY(-3px); }
    .btn-ghost {
        border-color: rgba(255,255,255,0.2); color: var(--white);
        background: rgba(255,255,255,0.07);
    }
    .btn-ghost:hover { background: rgba(255,255,255,0.14); transform: translateY(-3px); }

    /* Hero stats */
    .hero-stats {
        display: flex; gap: 28px; margin-bottom: 36px;
        padding-bottom: 28px;
        border-bottom: 1px solid rgba(255,255,255,0.1);
    }
    .hero-stat {}
    .stat-num {
        display: block;
        font-size: 1.9rem; font-weight: 900;
        letter-spacing: -0.04em; color: var(--white);
        line-height: 1;
    }
    .stat-num span { color: #60a5fa; }
    .stat-label {
        font-size: 0.8rem; color: #94a3b8;
        margin-top: 4px; display: block;
    }

    .hero-tags {
        display: flex; flex-wrap: wrap; gap: 9px;
    }
    .hero-tags span {
        padding: 7px 12px; border-radius: 999px;
        background: rgba(255,255,255,0.07);
        color: #dbeafe; font-size: 0.85rem;
        border: 1px solid rgba(255,255,255,0.1);
    }

    /* Profile card */
    .profile-card {
        background: rgba(255,255,255,0.07);
        border: 1px solid rgba(255,255,255,0.12);
        border-radius: 34px; padding: 30px;
        backdrop-filter: blur(16px);
        box-shadow: 0 30px 90px rgba(0,0,0,0.3);
    }

    .available-badge {
        display: inline-flex; align-items: center; gap: 6px;
        padding: 6px 12px; border-radius: 999px;
        background: rgba(34,197,94,0.15);
        border: 1px solid rgba(34,197,94,0.3);
        color: #86efac; font-size: 0.8rem; font-weight: 700;
        margin-bottom: 22px;
    }
    .available-badge::before {
        content: ""; width: 7px; height: 7px;
        background: #22c55e; border-radius: 50%;
        animation: pulse 2s infinite;
    }
    @keyframes pulse {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.4; }
    }

    .profile-top {
        display: flex; align-items: center; gap: 16px; margin-bottom: 24px;
    }
    .avatar {
        width: 72px; height: 72px; border-radius: 22px;
        background: linear-gradient(135deg, #2563eb, #7c3aed);
        display: flex; align-items: center; justify-content: center;
        font-size: 1.7rem; font-weight: 900; color: white;
        box-shadow: 0 14px 35px rgba(37,99,235,0.4); flex-shrink: 0;
    }
    .profile-name h2 { font-size: 1.35rem; margin-bottom: 4px; }
    .profile-name p { color: #bfdbfe; font-size: 0.9rem; }

    .profile-list { display: grid; gap: 12px; }
    .profile-item {
        padding: 14px 16px; border-radius: 16px;
        background: rgba(255,255,255,0.07);
        border: 1px solid rgba(255,255,255,0.08);
    }
    .profile-item small {
        display: block; color: #94a3b8;
        margin-bottom: 5px; font-size: 0.8rem;
    }
    .profile-item strong { color: #fff; font-size: 0.95rem; }

    /* ── Sections ────────────────────────────── */
    section { padding: 110px 0; }

    .section-head { margin-bottom: 54px; text-align: center; }
    .section-head .label {
        display: inline-block; color: var(--primary);
        font-weight: 900; font-size: 0.88rem;
        margin-bottom: 10px; letter-spacing: 0.1em; text-transform: uppercase;
    }
    .section-head h2 {
        font-size: clamp(2rem, 4vw, 3rem);
        letter-spacing: -0.04em; margin-bottom: 14px; color: var(--text);
    }
    .section-head p {
        color: var(--muted); max-width: 680px;
        margin: 0 auto; line-height: 1.8;
    }

    /* ── About ───────────────────────────────── */
    .about { background: var(--white); }

    .about-grid {
        display: grid; grid-template-columns: 0.85fr 1.15fr;
        gap: 30px; align-items: stretch;
    }
    .about-summary {
        background: var(--bg); color: var(--white);
        border-radius: var(--radius); padding: 36px;
        box-shadow: var(--shadow);
    }
    .about-summary h3 {
        font-size: 1.65rem; line-height: 1.35;
        margin-bottom: 18px; letter-spacing: -0.03em;
    }
    .about-summary p { color: #cbd5e1; line-height: 1.9; }

    .about-points { display: grid; gap: 16px; }
    .point-card {
        background: var(--section); border: 1px solid var(--line);
        border-radius: var(--radius); padding: 26px;
    }
    .point-card h4 { font-size: 1.05rem; margin-bottom: 8px; color: var(--text); }
    .point-card p { color: var(--muted); line-height: 1.8; font-size: 0.94rem; }

    /* ── AI Tools Section ────────────────────── */
    .ai-section {
        background:
            radial-gradient(circle at 10% 30%, rgba(124,58,237,0.35), transparent 35%),
            radial-gradient(circle at 90% 70%, rgba(99,102,241,0.25), transparent 35%),
            linear-gradient(135deg, #0c0a1e 0%, #130f2a 50%, #0f1629 100%);
        color: var(--white); padding: 110px 0;
    }

    .ai-section .section-head .label { color: var(--ai-light); }
    .ai-section .section-head h2 { color: var(--white); }
    .ai-section .section-head p { color: #cbd5e1; }

    .ai-badge {
        display: inline-flex; align-items: center; gap: 8px;
        padding: 6px 14px; border-radius: 999px;
        background: rgba(124,58,237,0.3);
        border: 1px solid rgba(167,139,250,0.4);
        color: #c4b5fd; font-size: 0.82rem; font-weight: 800;
        letter-spacing: 0.1em; text-transform: uppercase;
        margin-bottom: 10px;
    }

    .ai-grid {
        display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px;
        margin-bottom: 32px;
    }

    .ai-tool-card {
        background: rgba(139,92,246,0.08);
        border: 1px solid rgba(139,92,246,0.2);
        border-radius: var(--radius); padding: 28px;
        transition: 0.25s;
    }
    .ai-tool-card:hover {
        background: rgba(139,92,246,0.16);
        border-color: rgba(167,139,250,0.45);
        transform: translateY(-5px);
        box-shadow: 0 20px 60px rgba(124,58,237,0.2);
    }
    .ai-tool-icon {
        width: 50px; height: 50px; border-radius: 16px;
        background: linear-gradient(135deg, rgba(124,58,237,0.4), rgba(99,102,241,0.4));
        border: 1px solid rgba(167,139,250,0.3);
        display: flex; align-items: center; justify-content: center;
        font-size: 0.72rem; font-weight: 900; color: #c4b5fd;
        margin-bottom: 18px; letter-spacing: -0.02em;
    }
    .ai-tool-card h3 {
        font-size: 1.15rem; margin-bottom: 6px; color: var(--white);
    }
    .ai-tool-card .tool-sub {
        font-size: 0.8rem; color: #a78bfa;
        font-weight: 700; margin-bottom: 12px;
        text-transform: uppercase; letter-spacing: 0.06em;
    }
    .ai-tool-card p { color: #94a3b8; line-height: 1.8; font-size: 0.93rem; }

    .ai-highlight {
        background: rgba(139,92,246,0.1);
        border: 1px solid rgba(139,92,246,0.25);
        border-radius: 20px; padding: 24px 30px;
        display: flex; align-items: center; gap: 20px;
        text-align: left;
    }
    .ai-highlight-icon {
        width: 52px; height: 52px; flex-shrink: 0; border-radius: 18px;
        background: linear-gradient(135deg, var(--ai), #6366f1);
        display: flex; align-items: center; justify-content: center;
        font-size: 1.4rem; font-weight: 900; color: white;
        box-shadow: 0 10px 30px rgba(124,58,237,0.35);
    }
    .ai-highlight p {
        color: #c4b5fd; line-height: 1.8; font-size: 0.98rem;
    }
    .ai-highlight strong { color: var(--white); }

    /* ── Skills ──────────────────────────────── */
    .skills { background: var(--section); }

    .skills-grid {
        display: grid; grid-template-columns: repeat(3, 1fr); gap: 22px;
    }
    .skill-card {
        background: var(--white); border: 1px solid var(--line);
        border-radius: var(--radius); padding: 28px;
        box-shadow: 0 12px 36px rgba(15,23,42,0.06);
        transition: 0.22s;
    }
    .skill-card:hover { transform: translateY(-6px); box-shadow: var(--shadow); }
    .skill-icon {
        width: 46px; height: 46px; border-radius: 14px;
        display: flex; align-items: center; justify-content: center;
        background: #eff6ff; color: var(--primary);
        font-weight: 900; font-size: 0.75rem;
        margin-bottom: 20px; letter-spacing: -0.02em;
    }
    .skill-card h3 { font-size: 1.15rem; margin-bottom: 8px; }
    .skill-card p { color: var(--muted); line-height: 1.8; margin-bottom: 16px; font-size: 0.92rem; }
    .mini-tags { display: flex; flex-wrap: wrap; gap: 7px; }
    .mini-tags span {
        background: #f1f5f9; color: #334155;
        padding: 5px 10px; border-radius: 999px;
        font-size: 0.8rem; font-weight: 700;
    }

    /* ── Projects ────────────────────────────── */
    .projects { background: var(--white); }

    .project-grid {
        display: grid; grid-template-columns: repeat(2, 1fr); gap: 28px;
    }
    .project-card {
        background: var(--white); border: 1px solid var(--line);
        border-radius: 28px; overflow: hidden;
        box-shadow: 0 16px 48px rgba(15,23,42,0.08);
        transition: 0.25s;
    }
    .project-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 28px 72px rgba(15,23,42,0.14);
    }
    .clickable-card { cursor: pointer; }
    .clickable-card:hover .project-btn { background: var(--primary); }

    .project-image {
        height: 260px; overflow: hidden;
        background: #e2e8f0; border-bottom: 1px solid var(--line);
    }
    .project-image img {
        width: 100%; height: 100%; object-fit: cover; transition: 0.4s;
    }
    .project-card:hover .project-image img { transform: scale(1.06); }

    .project-content { padding: 28px; }
    .project-type {
        color: var(--primary); font-size: 0.8rem;
        font-weight: 900; margin-bottom: 8px; display: block;
        letter-spacing: 0.04em; text-transform: uppercase;
    }
    .project-content h3 {
        font-size: 1.45rem; margin-bottom: 10px; letter-spacing: -0.03em;
    }
    .project-desc { color: var(--muted); line-height: 1.8; margin-bottom: 18px; font-size: 0.94rem; }

    .project-list {
        list-style: none; display: grid; gap: 7px; margin-bottom: 22px;
    }
    .project-list li {
        color: #475569; font-size: 0.92rem;
        position: relative; padding-left: 16px;
    }
    .project-list li::before {
        content: ""; width: 5px; height: 5px;
        background: var(--primary); border-radius: 50%;
        position: absolute; left: 0; top: 9px;
    }
    .project-actions { display: flex; gap: 9px; flex-wrap: wrap; }
    .project-btn {
        display: inline-flex; padding: 10px 16px; border-radius: 999px;
        background: var(--bg); color: var(--white);
        font-size: 0.88rem; font-weight: 800; transition: 0.2s;
    }
    .project-btn:hover { background: var(--primary); }
    .project-btn.disabled {
        background: #e2e8f0; color: #64748b; cursor: default;
    }
    .project-btn.disabled:hover { background: #e2e8f0; transform: none; }

    /* ── Contact ─────────────────────────────── */
    .contact {
        background:
            radial-gradient(circle at 20% 20%, rgba(37,99,235,0.32), transparent 32%),
            radial-gradient(circle at 80% 80%, rgba(124,58,237,0.2), transparent 30%),
            linear-gradient(135deg, #020617, #0f172a);
        color: var(--white); padding-bottom: 80px;
    }
    .contact .section-head h2 { color: var(--white); }
    .contact .section-head p { color: #cbd5e1; }

    .contact-card {
        max-width: 760px; margin: 0 auto;
        background: rgba(255,255,255,0.07);
        border: 1px solid rgba(255,255,255,0.12);
        border-radius: 28px; padding: 40px;
        backdrop-filter: blur(14px); text-align: center;
    }
    .contact-card p { color: #94a3b8; line-height: 1.8; font-size: 1rem; }
    .contact-links {
        display: flex; justify-content: center; flex-wrap: wrap;
        gap: 12px; margin-top: 26px;
    }
    .contact-links a {
        padding: 13px 22px; border-radius: 999px;
        background: rgba(255,255,255,0.09);
        border: 1px solid rgba(255,255,255,0.14);
        color: var(--white); font-weight: 800; transition: 0.2s; font-size: 0.93rem;
    }
    .contact-links a:hover { background: var(--primary); transform: translateY(-3px); }
    .contact-links a.primary-link {
        background: var(--primary); border-color: transparent;
        box-shadow: 0 10px 30px rgba(37,99,235,0.4);
    }
    .contact-links a.primary-link:hover { background: var(--primary-dark); }

    /* ── Footer ──────────────────────────────── */
    .footer {
        padding: 28px 0; background: #020617;
        color: #475569; text-align: center;
        font-size: 0.88rem; line-height: 1.8;
    }
    .footer strong { color: #64748b; }

    /* ── Why Hire ───────────────────────────── */
    .why-hire { background: var(--section); }

    .why-grid {
        display: grid; grid-template-columns: repeat(3, 1fr); gap: 24px;
    }
    .why-card {
        background: var(--white); border: 1px solid var(--line);
        border-radius: 0 0 var(--radius) var(--radius);
        padding: 30px; transition: 0.25s;
        position: relative;
    }
    .why-card::before {
        content: ""; display: block;
        height: 4px; border-radius: 4px 4px 0 0;
        position: absolute; top: -1px; left: -1px; right: -1px;
    }
    .why-card:nth-child(1)::before { background: var(--primary); }
    .why-card:nth-child(2)::before { background: var(--ai); }
    .why-card:nth-child(3)::before { background: #0ea5e9; }
    .why-card:hover { transform: translateY(-5px); box-shadow: var(--shadow); }

    .why-icon {
        width: 46px; height: 46px; border-radius: 14px;
        display: flex; align-items: center; justify-content: center;
        font-size: 0.7rem; font-weight: 900; margin-bottom: 18px;
        letter-spacing: -0.02em;
    }
    .why-card:nth-child(1) .why-icon { background: #eff6ff; color: var(--primary); }
    .why-card:nth-child(2) .why-icon { background: #f5f3ff; color: var(--ai); }
    .why-card:nth-child(3) .why-icon { background: #f0f9ff; color: #0ea5e9; }

    .why-card h3 { font-size: 1.15rem; margin-bottom: 10px; letter-spacing: -0.02em; }
    .why-card p { color: var(--muted); line-height: 1.8; font-size: 0.93rem; }
    .why-quote {
        margin-top: 14px; padding: 12px 14px;
        border-radius: 12px; background: var(--section);
        font-size: 0.84rem; color: #475569;
        font-style: italic; border-left: 3px solid var(--line);
    }

    /* ── Experience ─────────────────────────── */
    .experience { background: var(--white); }

    .exp-grid {
        display: grid; grid-template-columns: repeat(2, 1fr); gap: 24px;
    }

    .exp-card {
        background: var(--section); border: 1px solid var(--line);
        border-radius: var(--radius); padding: 30px;
        position: relative; overflow: hidden;
        transition: transform 0.25s, box-shadow 0.25s;
    }
    .exp-card:hover { transform: translateY(-5px); box-shadow: var(--shadow); }

    .exp-number {
        position: absolute; top: 16px; right: 22px;
        font-size: 3.2rem; font-weight: 900; color: var(--line);
        line-height: 1; letter-spacing: -0.05em; user-select: none;
    }

    .exp-card h3 {
        font-size: 1.08rem; margin-bottom: 18px;
        color: var(--text); letter-spacing: -0.02em;
        padding-right: 50px; line-height: 1.4;
    }

    .exp-row {
        display: flex; gap: 10px; align-items: flex-start;
        margin-bottom: 10px;
    }
    .exp-row:last-child { margin-bottom: 0; }

    .exp-label {
        flex-shrink: 0; padding: 3px 9px; border-radius: 999px;
        font-size: 0.72rem; font-weight: 800;
        letter-spacing: 0.04em; text-transform: uppercase; margin-top: 2px;
    }
    .exp-row.problem .exp-label { background: #fef2f2; color: #dc2626; }
    .exp-row.solution .exp-label { background: #eff6ff; color: var(--primary); }
    .exp-row.result .exp-label { background: #f0fdf4; color: #16a34a; }
    .exp-row p { color: var(--muted); font-size: 0.91rem; line-height: 1.75; }

    /* ── Dev Demo ────────────────────────────── */
    .dev-demo { background: var(--section); }

    .demo-grid {
        display: grid; grid-template-columns: repeat(2, 1fr); gap: 24px;
    }
    .demo-card {
        background: var(--white); border: 1px solid var(--line);
        border-radius: var(--radius); padding: 30px;
    }
    .demo-tag {
        display: inline-block; color: var(--primary);
        font-size: 0.78rem; font-weight: 900;
        margin-bottom: 10px; letter-spacing: 0.06em; text-transform: uppercase;
    }
    .demo-card h3 { font-size: 1.2rem; margin-bottom: 10px; letter-spacing: -0.02em; }
    .demo-desc { color: var(--muted); line-height: 1.8; font-size: 0.9rem; margin-bottom: 22px; }

    .demo-toggle { display: flex; gap: 8px; margin-bottom: 18px; }
    .demo-toggle-btn {
        flex: 1; padding: 10px; border-radius: 12px;
        border: 1px solid var(--line); background: var(--section);
        color: var(--muted); font-weight: 800; font-size: 0.86rem;
        cursor: pointer; transition: 0.2s;
    }
    .demo-toggle-btn.active {
        background: var(--primary); border-color: var(--primary); color: var(--white);
    }

    .explain-table {
        display: grid; grid-template-columns: repeat(2, 1fr);
        gap: 10px; margin-bottom: 20px;
        background: var(--bg); border-radius: 14px; padding: 16px 18px;
        font-family: "SFMono-Regular", Consolas, monospace; font-size: 0.82rem;
    }
    .explain-table div { color: #94a3b8; }
    .explain-table strong { display: block; color: #e2e8f0; font-weight: 700; margin-top: 2px; }

    .demo-bars { display: grid; gap: 12px; }
    .demo-bar-row { display: grid; grid-template-columns: 74px 1fr 64px; align-items: center; gap: 10px; }
    .demo-bar-label { font-size: 0.82rem; color: var(--muted); }
    .demo-bar-track { height: 8px; border-radius: 999px; background: var(--section); overflow: hidden; }
    .demo-bar-fill {
        height: 100%; border-radius: 999px; background: var(--primary);
        transition: width 0.5s ease;
    }
    .demo-bar-value { font-size: 0.82rem; font-weight: 800; text-align: right; color: var(--text); }

    .demo-field { margin-bottom: 14px; }
    .demo-field label {
        display: block; font-size: 0.82rem; color: var(--muted);
        font-weight: 700; margin-bottom: 6px;
    }
    .demo-field select, .demo-field input {
        width: 100%; padding: 11px 14px; border-radius: 12px;
        border: 1px solid var(--line); font-size: 0.92rem;
        font-family: inherit; color: var(--text); background: var(--white);
    }
    .demo-check-btn { width: 100%; margin-top: 4px; cursor: pointer; }

    .demo-result {
        margin-top: 18px; padding: 16px 18px; border-radius: 14px;
        font-size: 0.88rem; line-height: 1.7; display: none;
    }
    .demo-result.show { display: block; }
    .demo-result.match { background: #f0fdf4; color: #166534; border: 1px solid #bbf7d0; }
    .demo-result.mismatch { background: #fef2f2; color: #991b1b; border: 1px solid #fecaca; }

    /* ── Animations ──────────────────────────── */
    .fade-up {
        opacity: 0; transform: translateY(28px);
        transition: opacity 0.55s ease, transform 0.55s ease;
    }
    .fade-up.visible { opacity: 1; transform: translateY(0); }
    .fade-up:nth-child(2) { transition-delay: 0.08s; }
    .fade-up:nth-child(3) { transition-delay: 0.14s; }
    .fade-up:nth-child(4) { transition-delay: 0.2s; }
    .fade-up:nth-child(5) { transition-delay: 0.26s; }
    .fade-up:nth-child(6) { transition-delay: 0.32s; }

    /* ── Top Button ──────────────────────────── */
    .top-btn {
        position: fixed; right: 24px; bottom: 24px;
        width: 46px; height: 46px; border-radius: 50%;
        border: none; background: var(--primary); color: white;
        font-size: 1.2rem; cursor: pointer;
        box-shadow: 0 12px 30px rgba(37,99,235,0.4);
        opacity: 0; visibility: hidden; transition: 0.25s; z-index: 900;
    }
    .top-btn.show { opacity: 1; visibility: visible; }
    .top-btn:hover { background: var(--primary-dark); transform: translateY(-3px); }

    /* ── Toast ───────────────────────────────── */
    .toast {
        position: fixed; left: 50%; bottom: 28px;
        transform: translateX(-50%) translateY(20px);
        background: #0f172a; color: #fff;
        padding: 13px 22px; border-radius: 999px;
        font-size: 0.9rem; font-weight: 700;
        box-shadow: 0 16px 40px rgba(0,0,0,0.35);
        border: 1px solid rgba(255,255,255,0.12);
        opacity: 0; visibility: hidden; z-index: 1000;
        transition: opacity 0.3s, transform 0.3s;
    }
    .toast.show { opacity: 1; visibility: visible; transform: translateX(-50%) translateY(0); }

    /* ── Responsive ──────────────────────────── */
    @media (max-width: 980px) {
        .hero-grid, .about-grid, .why-grid, .skills-grid, .project-grid, .ai-grid, .exp-grid, .demo-grid {
            grid-template-columns: 1fr;
        }
        .hero { padding: 130px 0 80px; }
        .profile-card { max-width: 520px; }
        .nav-menu { display: none; }
    }

    @media (max-width: 640px) {
        .container { width: min(100% - 28px, 1120px); }
        .nav { height: 64px; }
        .nav-contact { display: none; }
        section { padding: 76px 0; }
        .hero { min-height: auto; padding: 120px 0 70px; }
        .hero h1 { font-size: 2.4rem; }
        .hero-desc { font-size: 0.98rem; }
        .hero-stats { gap: 18px; }
        .stat-num { font-size: 1.6rem; }
        .ai-highlight { flex-direction: column; text-align: center; }
        .profile-card, .about-summary, .point-card,
        .skill-card, .project-content, .contact-card, .demo-card { padding: 22px; }
        .project-image { height: 210px; }
    }
    </style>
</head>

<body>

    <header class="site-header">
        <div class="container nav">
            <a href="#home" class="logo">홍동우<span>.dev</span></a>
            <ul class="nav-menu">
                <li><a href="#about">소개</a></li>
                <li><a href="#experience">경험</a></li>
                <li><a href="#demo">데모</a></li>
                <li><a href="#ai">AI 활용</a></li>
                <li><a href="#skills">기술</a></li>
                <li><a href="#projects">프로젝트</a></li>
            </ul>
            <a href="#contact" class="nav-contact">채용 문의</a>
        </div>
    </header>

    <main>

        <!-- Hero -->
        <section class="hero" id="home">
            <div class="container hero-grid">

                <div class="hero-text">
                    <div class="eyebrow">AI 활용 백엔드 개발자 &middot; 채용 가능</div>

                    <h1>
                        <strong>백엔드 개발자</strong><br>
                        홍동우입니다.
                    </h1>

                    <p class="hero-desc">
                        주어진 스펙만 구현하지 않습니다.<br>
                        운영 중 문제를 발견하면 직접 해결책을 제안하고, 필요한 기술은 빠르게 학습해 실서비스에 적용합니다.<br>
                        PHP·Python·Node.js 백엔드부터 OTT 미디어 처리·쇼핑몰·예약 시스템까지, AI 도구를 활용해 개발 효율을 높이며 일합니다.
                    </p>

                    <div class="hero-stats">
                        <div class="hero-stat">
                            <span class="stat-num">14<span>+</span></span>
                            <span class="stat-label">완료 프로젝트</span>
                        </div>
                        <div class="hero-stat">
                            <span class="stat-num">7<span>+</span></span>
                            <span class="stat-label">개선 제안</span>
                        </div>
                        <div class="hero-stat">
                            <span class="stat-num">AI</span>
                            <span class="stat-label">도구 활용 개발</span>
                        </div>
                    </div>

                    <div class="hero-actions">
                        <a href="#projects" class="btn btn-primary">프로젝트 보기</a>
                        <a href="#contact" class="btn btn-ghost">채용 문의하기</a>
                    </div>

                    <div class="hero-tags">
                        <span>PHP</span>
                        <span>CodeIgniter</span>
                        <span>Laravel</span>
                        <span>Python</span>
                        <span>JavaScript</span>
                        <span>Node.js</span>
                        <span>MySQL</span>
                        <span>MariaDB</span>
                        <span>Linux</span>
                        <span>Nginx</span>
                        <span>AWS S3</span>
                        <span>FFmpeg</span>
                        <span>Claude Code</span>
                        <span>GitHub Copilot</span>
                    </div>
                </div>

                <aside class="profile-card">
                    <div class="available-badge">구직 중 &mdash; 채용 가능</div>

                    <div class="profile-top">
                        <div class="avatar">HD</div>
                        <div class="profile-name">
                            <h2>홍동우</h2>
                            <p>Backend Developer</p>
                        </div>
                    </div>

                    <div class="profile-list">
                        <div class="profile-item">
                            <small>주요 분야</small>
                            <strong>백엔드 · 관리자 · 미디어 처리 · 웹서비스</strong>
                        </div>
                        <div class="profile-item">
                            <small>주요 경험</small>
                            <strong>OTT 플랫폼 · 예약 서비스 · 쇼핑몰 · 앱 · 매크로 </strong>
                        </div>
                        <div class="profile-item">
                            <small>강점</small>
                            <strong>운영 대응 · 기능 개선 · API 개발 · AI 도구 활용</strong>
                        </div>
                    </div>
                </aside>

            </div>
        </section>

        <!-- Why Hire -->
        <section class="why-hire">
            <div class="container">
                <div class="section-head">
                    <span class="label">Why Hire Me</span>
                    <h2>이런 개발자입니다</h2>
                    <p>기술 스택보다 더 중요한 것은 일하는 방식입니다.</p>
                </div>
                <div class="why-grid">

                    <div class="why-card fade-up">
                        <div class="why-icon">01</div>
                        <h3>문제를 스스로 발견합니다</h3>
                        <p>
                            지시받은 것만 만들지 않습니다. 운영 중 비효율이나 오류를 먼저 발견하고,
                            해결책을 직접 제안하고 구현합니다.
                        </p>
                        <div class="why-quote">
                            "제휴사 예약 시스템, 항공편 자동 검증, 오류 영상 알림 등 6건 모두 스스로 제안한 개선입니다."
                        </div>
                    </div>

                    <div class="why-card fade-up">
                        <div class="why-icon">02</div>
                        <h3>필요한 기술은 직접 배웁니다</h3>
                        <p>
                            Swift 경험이 없었지만 외주 없이 직접 학습해 iOS 웹앱을 출시했습니다.
                            낯선 기술 앞에서 멈추지 않고 빠르게 습득해 실서비스에 적용합니다.
                        </p>
                        <div class="why-quote">
                            "모르면 외주 맡기는 것보다 직접 해결하는 것을 먼저 시도합니다."
                        </div>
                    </div>

                    <div class="why-card fade-up">
                        <div class="why-icon">03</div>
                        <h3>AI 도구로 더 빠르게 개발합니다</h3>
                        <p>
                            Claude Code, GitHub Copilot 등 AI 도구를 실무에 적극 활용합니다.
                            반복 작업을 줄이고 코드 품질을 높여 같은 시간에 더 많은 것을 만들어냅니다.
                        </p>
                        <div class="why-quote">
                            "AI는 저를 대체하지 않습니다. 저를 더 빠른 개발자로 만들어줍니다."
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <!-- About -->
        <section class="about" id="about">
            <div class="container">
                <div class="section-head">
                    <span class="label">About</span>
                    <h2>운영 환경을 이해하는 백엔드 개발자입니다</h2>
                    <p>기능 구현에서 끝나지 않고, 실제 운영 중 발생하는 문제를 해결하고 지속적으로 개선하는 개발을 추구합니다.</p>
                </div>

                <div class="about-grid">
                    <div class="about-summary">
                        <h3>웹서비스 백엔드부터 미디어 처리 자동화, DB 성능 개선까지 경험했습니다.</h3>
                        <p>
                            OTT 플랫폼, 예약 서비스, 쇼핑몰, 관리자 페이지, 앱 연동 서비스 등
                            다양한 웹서비스 개발과 유지보수를 진행했습니다.
                            영상 인코딩, TS 변환, 썸네일 생성 자동화, 상태 추적,
                            실시간 알림 구축 등 운영 자동화 경험도 보유하고 있습니다.
                        </p>
                        <p style="margin-top:14px; color:#94a3b8;">
                            지시받은 것만 개발하지 않습니다. 운영 중 발생하는 비효율과 성능 문제를
                            스스로 발견하고, 개선 방향을 제안해 직접 구현하는 방식으로 일합니다.
                            커버링 인덱스를 통한 쿼리 최적화, 이미지 Lazy Loading 도입 등
                            실서비스 성능 개선 경험을 보유하고 있습니다.
                        </p>
                    </div>

                    <div class="about-points">
                        <div class="point-card fade-up">
                            <h4>01. 서비스 운영 중심의 개발</h4>
                            <p>운영 중인 서비스에서 발생하는 오류 수정, 고객 요청사항 반영, 기능 개선, 관리자 페이지 개발을 꾸준히 수행했습니다. 실제 사용자가 있는 서비스를 유지보수한 경험이 강점입니다.</p>
                        </div>
                        <div class="point-card fade-up">
                            <h4>02. 백엔드 API와 관리자 시스템</h4>
                            <p>영상 업로드, 상태 조회, 콘텐츠 관리 API를 개발했고, 회원/포인트/거래/콘텐츠/예약 데이터를 관리하는 관리자 기능을 구현했습니다.</p>
                        </div>
                        <div class="point-card fade-up">
                            <h4>03. 미디어 처리 자동화 경험</h4>
                            <p>FFmpeg 기반 영상 인코딩, TS 변환, 썸네일 생성 자동화 기능을 개발했습니다. 처리 상태 추적과 텔레그램 알림 체계로 운영 대응 속도를 개선했습니다.</p>
                        </div>
                        <div class="point-card fade-up">
                            <h4>04. DB 쿼리 최적화 및 성능 개선</h4>
                            <p>EXPLAIN을 활용한 쿼리 실행 계획 분석으로 병목을 파악하고, 커버링 인덱스 적용으로 불필요한 테이블 접근을 최소화했습니다. 쿼리 성능 향상과 서버 부하 감소를 실서비스에서 경험했습니다.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Experience -->
        <section class="experience" id="experience">
            <div class="container">
                <div class="section-head">
                    <span class="label">Experience</span>
                    <h2>주요 개발 경험</h2>
                    <p>단순 기능 구현을 넘어, 실제 운영 문제를 발견하고 스스로 해결책을 제안한 경험들입니다.</p>
                </div>

                <div class="exp-grid">

                    <div class="exp-card fade-up">
                        <div class="exp-number">01</div>
                        <h3>오류 영상 자동 검수 및 알림 기능 개발</h3>
                        <div class="exp-row problem">
                            <span class="exp-label">문제</span>
                            <p>운영팀이 오류 영상을 확인하기 위해 영상을 직접 재생하며 수동으로 검수해야 하는 비효율적인 구조였습니다.</p>
                        </div>
                        <div class="exp-row solution">
                            <span class="exp-label">해결</span>
                            <p>TS 파일을 자동 검사하여 오류 영상을 필터링하고, 감지 시 해당 코드를 운영팀 텔레그램으로 즉시 전송하는 기능을 개발했습니다.</p>
                        </div>
                        <div class="exp-row result">
                            <span class="exp-label">성과</span>
                            <p>수동 검수 부담 대폭 감소, 오류 대응 효율 향상</p>
                        </div>
                    </div>

                    <div class="exp-card fade-up">
                        <div class="exp-number">02</div>
                        <h3>공통 페이지 구조 개선</h3>
                        <div class="exp-row problem">
                            <span class="exp-label">문제</span>
                            <p>페이지 하나를 수정할 때 여러 위치를 함께 수정해야 하는 구조로 유지보수 부담이 컸습니다.</p>
                        </div>
                        <div class="exp-row solution">
                            <span class="exp-label">해결</span>
                            <p>공통 페이지 구조를 설계하고 적용하여 중복 수정 작업을 제거했습니다.</p>
                        </div>
                        <div class="exp-row result">
                            <span class="exp-label">성과</span>
                            <p>반복 수정 작업 제거, 유지보수 효율성 향상</p>
                        </div>
                    </div>

                    <div class="exp-card fade-up">
                        <div class="exp-number">03</div>
                        <h3>제휴사 전용 예약 및 관리자 페이지 개발</h3>
                        <div class="exp-row problem">
                            <span class="exp-label">문제</span>
                            <p>운영팀이 제휴사의 예약 건을 직접 등록해야 하는 구조로 반복 업무가 많고 처리 효율이 떨어졌습니다.</p>
                        </div>
                        <div class="exp-row solution">
                            <span class="exp-label">해결</span>
                            <p>제휴사 전용 예약 페이지와 관리자 페이지 개발을 직접 제안하고 구현했습니다.</p>
                        </div>
                        <div class="exp-row result">
                            <span class="exp-label">성과</span>
                            <p>운영팀 업무 부담 감소, 예약 처리 효율 향상, 매출 증대 기여</p>
                        </div>
                    </div>

                    <div class="exp-card fade-up">
                        <div class="exp-number">04</div>
                        <h3>항공편 시간 검증 자동화 기능 개발</h3>
                        <div class="exp-row problem">
                            <span class="exp-label">문제</span>
                            <p>공항밴 예약 시 운영팀이 항공편 정보를 별도로 검색하여 고객 입력 시간이 맞는지 직접 확인해야 했습니다.</p>
                        </div>
                        <div class="exp-row solution">
                            <span class="exp-label">해결</span>
                            <p>항공편 시간 조회 사이트를 크롤링하여 고객 입력 시간과 실제 항공편 시간을 자동 비교하고, 불일치 시 예약 단계에서 알림창을 표시했습니다.</p>
                        </div>
                        <div class="exp-row result">
                            <span class="exp-label">성과</span>
                            <p>운영팀 확인 업무 감소, 예약 정보 정확성 향상</p>
                        </div>
                    </div>

                    <div class="exp-card fade-up">
                        <div class="exp-number">05</div>
                        <h3>iOS 웹앱 개발 및 출시</h3>
                        <div class="exp-row problem">
                            <span class="exp-label">문제</span>
                            <p>SNS 사이트 개발 중 iOS 웹앱 개발 요청이 들어왔으나 Swift 경험이 없었습니다.</p>
                        </div>
                        <div class="exp-row solution">
                            <span class="exp-label">해결</span>
                            <p>외주에 의존하지 않고 직접 개발하겠다고 제안했으며, Swift를 빠르게 학습하여 iOS 웹앱을 직접 개발했습니다.</p>
                        </div>
                        <div class="exp-row result">
                            <span class="exp-label">성과</span>
                            <p>앱 성공적 출시, 새로운 기술을 빠르게 학습하고 실서비스에 적용한 경험 축적</p>
                        </div>
                    </div>

                    <div class="exp-card fade-up">
                        <div class="exp-number">06</div>
                        <h3>메인 페이지 성능 개선</h3>
                        <div class="exp-row problem">
                            <span class="exp-label">문제</span>
                            <p>다수의 이미지를 한 번에 로딩하는 구조로 메인 페이지 초기 로딩 속도가 느렸습니다.</p>
                        </div>
                        <div class="exp-row solution">
                            <span class="exp-label">해결</span>
                            <p>스크롤 시 필요한 이미지만 Ajax로 비동기 로딩되도록 구조를 변경했습니다.</p>
                        </div>
                        <div class="exp-row result">
                            <span class="exp-label">성과</span>
                            <p>초기 로딩 부담 감소, 메인 페이지 성능 및 사용자 경험 개선</p>
                        </div>
                    </div>

                    <div class="exp-card fade-up">
                        <div class="exp-number">07</div>
                        <h3>추천인 관련 쿼리 성능 개선</h3>
                        <div class="exp-row problem">
                            <span class="exp-label">문제</span>
                            <p>추천인 관련 기능에서 특정 쿼리의 부하가 크게 발생하여 서비스 성능에 영향을 주는 문제가 있었습니다.</p>
                        </div>
                        <div class="exp-row solution">
                            <span class="exp-label">해결</span>
                            <p>EXPLAIN을 활용하여 쿼리 실행 계획을 분석하고 병목 원인을 확인했습니다. 이후 조회 조건과 반환 컬럼을 고려해 커버링 인덱스를 적용하여 불필요한 테이블 접근을 줄였습니다.</p>
                        </div>
                        <div class="exp-row result">
                            <span class="exp-label">성과</span>
                            <p>쿼리 실행 속도 개선, 데이터 조회 성능 향상 및 서버 부하 감소</p>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <!-- Dev Demo -->
        <section class="dev-demo" id="demo">
            <div class="container">
                <div class="section-head">
                    <span class="label">Live Demo</span>
                    <h2>경험을 직접 확인해보세요</h2>
                    <p>위 경험 섹션에서 설명한 문제 해결 사례 중 두 가지를 직접 조작해볼 수 있도록 재현했습니다. 실제 로직을 단순화한 시뮬레이션입니다.</p>
                </div>

                <div class="demo-grid">

                    <div class="demo-card fade-up">
                        <span class="demo-tag">쿼리 최적화</span>
                        <h3>커버링 인덱스 적용 전후 비교</h3>
                        <p class="demo-desc">추천인 조회 쿼리에 커버링 인덱스를 적용해 불필요한 테이블 접근을 제거했던 경험을 EXPLAIN 결과 기준으로 재현했습니다.</p>

                        <div class="demo-toggle">
                            <button type="button" class="demo-toggle-btn active" data-query="before">인덱스 없음</button>
                            <button type="button" class="demo-toggle-btn" data-query="after">커버링 인덱스</button>
                        </div>

                        <div class="explain-table" id="explainTable"></div>

                        <div class="demo-bars">
                            <div class="demo-bar-row">
                                <span class="demo-bar-label">스캔 행 수</span>
                                <div class="demo-bar-track"><div class="demo-bar-fill" id="rowsBar"></div></div>
                                <span class="demo-bar-value" id="rowsValue"></span>
                            </div>
                            <div class="demo-bar-row">
                                <span class="demo-bar-label">실행 시간</span>
                                <div class="demo-bar-track"><div class="demo-bar-fill" id="timeBar"></div></div>
                                <span class="demo-bar-value" id="timeValue"></span>
                            </div>
                        </div>
                    </div>

                    <div class="demo-card fade-up">
                        <span class="demo-tag">운영 자동화</span>
                        <h3>항공편 시간 자동 검증</h3>
                        <p class="demo-desc">공항밴 예약 시 고객이 입력한 시간과 실제 항공편 시간을 비교해 불일치를 자동으로 감지했던 기능을 재현했습니다.</p>

                        <div class="demo-field">
                            <label for="flightSelect">항공편 선택</label>
                            <select id="flightSelect">
                                <option value="KE123" data-time="10:30">KE123 · 인천 → 제주</option>
                                <option value="7C456" data-time="14:05">7C456 · 김포 → 부산</option>
                                <option value="TW789" data-time="18:20">TW789 · 인천 → 후쿠오카</option>
                            </select>
                        </div>
                        <div class="demo-field">
                            <label for="customerTime">고객이 예약 시 입력한 시간</label>
                            <input type="time" id="customerTime" value="10:45">
                        </div>
                        <button type="button" class="btn btn-primary demo-check-btn" id="flightCheckBtn">시간 검증하기</button>

                        <div class="demo-result" id="flightResult"></div>
                    </div>

                </div>
            </div>
        </section>

        <!-- AI Tools -->
        <section class="ai-section" id="ai">
            <div class="container">
                <div class="section-head">
                    <div class="ai-badge">AI-Powered Development</div>
                    <span class="label">AI 활용</span>
                    <h2>AI를 도구로 삼는 개발자입니다</h2>
                    <p>
                        최신 AI 개발 도구를 실무에 적극 활용합니다.
                        반복 작업을 자동화하고 핵심 비즈니스 로직에 집중해 더 빠르고 품질 높은 결과물을 만들어냅니다.
                    </p>
                </div>

                <div class="ai-grid">

                    <div class="ai-tool-card fade-up">
                        <div class="ai-tool-icon">CC</div>
                        <h3>Claude Code</h3>
                        <div class="tool-sub">Anthropic &middot; AI 코딩 CLI</div>
                        <p>터미널에서 직접 AI와 협업하며 코드를 작성합니다. 복잡한 로직 구현, 리팩터링, 코드 리뷰, 버그 분석을 Claude Code로 처리해 개발 속도를 크게 높입니다.</p>
                    </div>


                    <div class="ai-tool-card fade-up">
                        <div class="ai-tool-icon">GPT</div>
                        <h3>ChatGPT / GPT-4</h3>
                        <div class="tool-sub">OpenAI &middot; AI 아키텍처 설계</div>
                        <p>알고리즘 설계, DB 스키마 검토, 기술 의사결정 과정에서 활용합니다. 복잡한 비즈니스 요구사항을 코드 구조로 변환하는 데 도움을 받습니다.</p>
                    </div>

                    

                </div>

                <div class="ai-highlight">
                    <div class="ai-highlight-icon">&#10003;</div>
                    <p>
                        <strong>AI는 개발자를 대체하지 않습니다. 더 좋은 개발자를 만듭니다.</strong><br>
                        AI 도구를 통해 반복 작업을 줄이고 코드 품질 검토를 자동화하며,
                        그 시간을 더 중요한 설계와 비즈니스 문제 해결에 씁니다.
                        AI와 함께 일하는 개발 방식이 이미 저의 일상입니다.
                    </p>
                </div>

            </div>
        </section>

        <!-- Skills -->
        <section class="skills" id="skills">
            <div class="container">
                <div class="section-head">
                    <span class="label">Skills</span>
                    <h2>기술 스택</h2>
                    <p>실무에서 직접 사용하고 운영해온 기술들입니다.</p>
                </div>

                <div class="skills-grid">
                    <div class="skill-card fade-up">
                        <div class="skill-icon">BE</div>
                        <h3>백엔드 개발</h3>
                        <p>PHP 기반 프레임워크를 중심으로 다양한 웹서비스 백엔드를 개발했습니다.</p>
                        <div class="mini-tags">
                            <span>PHP</span><span>CodeIgniter</span><span>Laravel</span><span>Python</span><span>Node.js</span>
                        </div>
                    </div>
                    <div class="skill-card fade-up">
                        <div class="skill-icon">DB</div>
                        <h3>데이터베이스</h3>
                        <p>관계형 데이터베이스 설계 및 운영, 쿼리 최적화 경험을 보유하고 있습니다.</p>
                        <div class="mini-tags">
                            <span>MySQL</span><span>MariaDB</span>
                        </div>
                    </div>
                    <div class="skill-card fade-up">
                        <div class="skill-icon">SVR</div>
                        <h3>서버 &amp; 인프라</h3>
                        <p>Linux 기반 서버 운영, 웹서버 구성, 클라우드 스토리지 연동 경험이 있습니다.</p>
                        <div class="mini-tags">
                            <span>Linux</span><span>Nginx</span><span>Apache</span><span>AWS S3</span>
                        </div>
                    </div>
                    <div class="skill-card fade-up">
                        <div class="skill-icon">MED</div>
                        <h3>미디어 자동화</h3>
                        <p>FFmpeg를 활용한 영상 인코딩 파이프라인과 자동화 처리 시스템을 구축했습니다.</p>
                        <div class="mini-tags">
                            <span>FFmpeg</span><span>TS 변환</span><span>썸네일 생성</span><span>상태 추적</span>
                        </div>
                    </div>
                    <div class="skill-card fade-up">
                        <div class="skill-icon">SVC</div>
                        <h3>웹서비스 개발</h3>
                        <p>쇼핑몰, 예약 시스템, PG 연동, 채팅 시스템 등 다양한 비즈니스 서비스를 개발했습니다.</p>
                        <div class="mini-tags">
                            <span>쇼핑몰</span><span>예약 시스템</span><span>PG 연동</span><span>채팅 시스템</span>
                        </div>
                    </div>
                    <div class="skill-card fade-up">
                        <div class="skill-icon">FE</div>
                        <h3>프론트엔드</h3>
                        <p>관리자 페이지 및 사용자 화면 개발을 포함한 풀스택 방식의 개발에 참여했습니다.</p>
                        <div class="mini-tags">
                            <span>JavaScript</span><span>HTML</span><span>CSS</span><span>jQuery</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Projects -->
        <section class="projects" id="projects">
            <div class="container">
                <div class="section-head">
                    <span class="label">Projects</span>
                    <h2>주요 프로젝트</h2>
                    <p>실제 개발 및 유지보수에 참여한 작업물입니다. 각 프로젝트에서 담당한 역할과 사용 기술을 정리했습니다.</p>
                </div>

                <div class="project-grid">
                    
                    <article class="project-card clickable-card fade-up" data-url="https://nokr82.cafe24.com/saleon">
                        <div class="project-image">
                            <img src="images/saleon.png" alt="세일온 프로젝트 화면">
                        </div>
                        <div class="project-content">
                            <span class="project-type">알림 서비스</span>
                            <h3>세일온 (SALEON)</h3>
                            <p class="project-desc">
                                한국 패션·뷰티 브랜드의 세일 정보를 구독하고 
                                실시간 푸시 알림으로 받아보는 서비스입니다.
                            </p>
                            <ul class="project-list">
                                <li>FCM 웹 푸시 알림 구현 (Firebase Cloud Messaging)</li>
                                <li>카카오 OAuth 소셜 로그인 연동</li>
                                <li>브랜드 구독 및 세일 피드 기능</li>
                                <li>PWA 적용 (오프라인 지원 · 홈화면 추가)</li>
                                <li>GitHub Actions 기반 FTP 자동 배포 (CI/CD)</li>
                            </ul>
                          
                            <div class="project-actions">
                                <a href="https://nokr82.cafe24.com/saleon" target="_blank" rel="noopener" class="project-btn">사이트 보기</a>
                            </div>
                        </div>
                    </article>



                    <article class="project-card fade-up">
                        <div class="project-image">
                            <img src="images/ott.PNG" alt="OTT 플랫폼 프로젝트 화면">
                        </div>
                        <div class="project-content">
                            <span class="project-type">미디어 스트리밍</span>
                            <h3>OTT 플랫폼</h3>
                            <p class="project-desc">OTT 플랫폼의 백엔드 및 미디어 처리 자동화 파이프라인 전반을 담당했습니다.</p>
                            <ul class="project-list">
                                <li>Python · FFmpeg 기반 영상 인코딩, TS 변환, 썸네일 생성 자동화 기능 개발</li>
                                <li>Node.js 기반 영상 업로드 · 상태 조회 · 콘텐츠 관리 API 개발</li>
                                <li>CodeIgniter 기반 운영용 관리자 페이지 및 백오피스 기능 구현</li>
                                <li>영상 메타데이터 관리 및 처리 상태 추적 기능 개발</li>
                                <li>오류 영상 발생 시 텔레그램 실시간 알림 체계 구축으로 운영 대응 속도 개선</li>
                                <li>예외 처리 및 로그 모니터링 체계 정비로 미디어 처리 파이프라인 안정성 강화</li>
                            </ul>
                            <div class="project-actions">
                                <span class="project-btn disabled">비공개 서비스</span>
                            </div>
                        </div>
                    </article>

                    

                    <article class="project-card clickable-card fade-up" data-url="https://nokr82.cafe24.com/codingduo/shopping">
                        <div class="project-image">
                            <img src="images/giftmoa.png" alt="기프트모아 프로젝트 화면">
                        </div>
                        <div class="project-content">
                            <span class="project-type">쇼핑몰</span>
                            <h3>기프트모아</h3>
                            <p class="project-desc">쇼핑몰 페이지 개발 및 운영 유지보수를 담당한 프로젝트입니다. 상품 관련 기능 수정과 페이지 개선 작업을 진행했습니다.</p>
                            <ul class="project-list">
                                <li>쇼핑몰 페이지 개발 및 유지보수</li>
                                <li>상품 관련 기능 수정</li>
                                <li>운영 중 오류 대응 및 고객 요청사항 반영</li>
                            </ul>
                            <div class="project-actions">
                                <a href="https://nokr82.cafe24.com/codingduo/shopping" target="_blank" rel="noopener" class="project-btn">사이트 보기</a>
                            </div>
                        </div>
                    </article>

                    <article class="project-card clickable-card fade-up" data-url="http://gwanggoya.co.kr/">
                        <div class="project-image">
                            <img src="images/gwanggoya.png" alt="광고야 홈페이지 프로젝트 화면">
                        </div>
                        <div class="project-content">
                            <span class="project-type">커뮤니티 플랫폼</span>
                            <h3>광고야</h3>
                            <p class="project-desc">포인트 기반 지역 광고 커뮤니티 플랫폼의 백엔드 개발 및 운영 관리자 시스템 구축을 담당한 SI 외주 프로젝트입니다.</p>
                            <ul class="project-list">
                                <li>네이버 · 카카오 OAuth 2.0 소셜 로그인 및 이메일 인증 시스템 구축</li>
                                <li>NicePay 결제 연동 및 포인트 충전 · 차감 · 환불 프로세스 구현</li>
                                <li>포인트 적립 보상 및 추천인 리워드 시스템 개발</li>
                                <li>외부 웹페이지 클릭 기반 광고 보상 로직 구현</li>
                                <li>1:1 채팅 기능 및 마켓 주문 · 배송 · 환불 프로세스 개발</li>
                                <li>광고 · 구인구직 · 맛집 체험단 · 부동산 · 중고거래 등 다중 커뮤니티 게시판 구축</li>
                                <li>게시글 HOT · TOP 노출을 위한 포인트 차감 광고 시스템 개발</li>
                                <li>회원 · 게시판 · 배너 · 포인트 설정 · 입금 관리 기능을 포함한 관리자 대시보드 구축</li>
                            </ul>
                            <div class="project-actions">
                                <a href="http://gwanggoya.co.kr/" target="_blank" rel="noopener" class="project-btn">사이트 보기</a>
                            </div>
                        </div>
                    </article>

                    <article class="project-card clickable-card fade-up" data-url="https://tagogayo.co.kr/">
                        <div class="project-image">
                            <img src="images/tagogayo_user.png" alt="타고가요 프로젝트 화면">
                        </div>
                        <div class="project-content">
                            <span class="project-type">O2O 예약 플랫폼</span>
                            <h3>타고가요 · 더스윙</h3>
                            <p class="project-desc">공항 셔틀 · 이동밴 O2O 예약 플랫폼 백엔드 개발 및 상용 서비스 운영 (18,440+ 사용자). 타고가요의 더스윙 인수합병 시 팀 단위 인수인계 및 인프라 마이그레이션 협업 수행.</p>
                            <ul class="project-list">
                                <li>왕복 · 편도 등 4가지 예약 타입 상태 머신 설계 및 기사 배정 시 시간대 충돌 방지 알고리즘 개발</li>
                                <li>BillGate · NicePay · Ksnet · APAA 4개 PG사 결제 통합 및 환불 · 정산 파이프라인 구현</li>
                                <li>DB 서버사이드 금액 재검증 + PG사별 SHA256 / MD5 해시 서명으로 결제 데이터 위변조 방지 구현</li>
                                <li>T-Map API(경로 검색 · 실시간 트래픽 · 거리 계산), 인천공항 항공편 API, Kakao Popbill 알림톡 등 외부 API 5개 이상 연동</li>
                                <li>Firebase FCM 타겟 푸시 및 Kakao 알림톡 8종 템플릿 자동 발송 시스템 구현 (차량 출발 · 도착 · 후기 요청 · 쿠폰 발급 등)</li>
                                <li>고객용 하이브리드 앱 개발 및 App Store · Play Store 출시</li>
                                <li>Android 기사 앱 유지보수 및 FCM 푸시 알림 (Java / Kotlin, Retrofit2)</li>
                                <li>테이블 설계 (예약 · 사용자 · 정산 · 쿠폰 도메인 분리) 및 관리자 페이지 구축</li>
                                <li>쿠폰 자동 발급 · 스탬프 리워드 시스템 개발 및 한 / 영 / 중 다국어 지원</li>
                            </ul>
                            <div class="project-actions">
                                <a href="https://tagogayo.co.kr/" target="_blank" rel="noopener" class="project-btn">사이트 보기</a>
                            </div>
                        </div>
                    </article>

                    <article class="project-card fade-up">
                        <div class="project-image">
                            <img src="images/PG.PNG" alt="PG사 홈페이지 프로젝트 화면">
                        </div>
                        <div class="project-content">
                            <span class="project-type">기업 홈페이지</span>
                            <h3>PG사 홈페이지</h3>
                            <p class="project-desc">PG사 소개 홈페이지를 전담 개발한 프로젝트입니다. 회사 소개와 서비스 안내 페이지 구성을 담당했습니다.</p>
                            <ul class="project-list">
                                <li>회사 소개 홈페이지 신규 개발</li>
                                <li>서비스 안내 페이지 구성</li>
                                <li>기본 게시판 및 콘텐츠 영역 구성</li>
                            </ul>
                            <div class="project-actions">
                                <span class="project-btn disabled">내부 프로젝트</span>
                            </div>
                        </div>
                    </article>

                    <article class="project-card clickable-card fade-up" data-url="https://www.play-kok.com/">
                        <div class="project-image">
                            <img src="images/pk.PNG" alt="Play Kok 프로젝트 화면">
                        </div>
                        <div class="project-content">
                            <span class="project-type">SNS 크리에이터 플랫폼</span>
                            <h3>Play Kok</h3>
                            <p class="project-desc">SNS 크리에이터 후원 플랫폼의 백엔드 및 iOS · Android 하이브리드 앱 개발을 담당했습니다.</p>
                            <ul class="project-list">
                                <li>본인인증 기반 회원가입, 자동 로그인, 계정 찾기, 휴면 회원 관리 기능 개발</li>
                                <li>이미지 · 동영상 게시물 관리, 해시태그 검색, 무한 스크롤, 구독 · 댓글 · 좋아요 · 차단 · 신고 기능 구현</li>
                                <li>자체 포인트 충전 · 후원 · 정산 시스템 설계 및 회원권 결제, 추천인 리워드 자동 분배 로직 구현</li>
                                <li>FCM · APNs 기반 푸시 알림 시스템 구축 및 iOS · Android 하이브리드 앱 스토어 배포</li>
                            </ul>
                            <div class="project-actions">
                                <a href="https://www.play-kok.com/" target="_blank" rel="noopener" class="project-btn">사이트 보기</a>
                            </div>
                        </div>
                    </article>

                    <article class="project-card clickable-card fade-up" data-url="http://www.vmp.company/">
                        <div class="project-image">
                            <img src="images/vmp.PNG" alt="VMP 쇼핑몰 프로젝트 화면">
                        </div>
                        <div class="project-content">
                            <span class="project-type">소셜커머스 플랫폼</span>
                            <h3>VMP</h3>
                            <p class="project-desc">수익 배분형 소셜커머스 플랫폼의 백엔드 개발을 담당했습니다.</p>
                            <ul class="project-list">
                                <li>회원 등급별 권한 관리 및 본인인증 시스템 구축</li>
                                <li>포인트 · 캐시 적립 · 사용 관리 기능 개발</li>
                                <li>KCP · KG이니시스 · 카카오페이 · 네이버페이 결제 연동, 신용카드 · 가상계좌 결제 프로세스 구현</li>
                                <li>상품 · 주문 · 쿠폰 · 위시리스트 등 커머스 기능 및 회원 · 주문 · 결제 · 포인트 관리 백오피스 구축</li>
                                <li>방문자 통계 수집 및 ECharts 기반 대시보드 개발, 일 · 월 · 연별 분석 및 Excel 다운로드 기능 구현</li>
                            </ul>
                            <div class="project-actions">
                                <a href="http://www.vmp.company/" target="_blank" rel="noopener" class="project-btn">사이트 보기</a>
                            </div>
                        </div>
                    </article>

                    <article class="project-card fade-up">
                        <div class="project-image">
                            <img src="images/PG관리자.PNG" alt="PG사 관리자 페이지 프로젝트 화면">
                        </div>
                        <div class="project-content">
                            <span class="project-type">관리자 시스템</span>
                            <h3>PG사 관리자 페이지</h3>
                            <p class="project-desc">내부 운영을 위한 관리자 시스템을 개발한 프로젝트입니다. 데이터 관리 화면과 운영 기능 구현을 담당했습니다.</p>
                            <ul class="project-list">
                                <li>관리자 페이지 전담 개발</li>
                                <li>데이터 관리 화면 구성</li>
                                <li>내부 운영 기능 구현</li>
                            </ul>
                            <div class="project-actions">
                                <span class="project-btn disabled">내부 프로젝트</span>
                            </div>
                        </div>
                    </article>

                    <article class="project-card clickable-card fade-up" data-url="http://play-block.com/">
                        <div class="project-image">
                            <img src="images/PB.PNG" alt="Play Block 프로젝트 화면">
                        </div>
                        <div class="project-content">
                            <span class="project-type">웹사이트 빌더 SaaS</span>
                            <h3>Play Block</h3>
                            <p class="project-desc">웹사이트 빌더 SaaS 플랫폼의 백엔드 전반을 담당했습니다.</p>
                            <ul class="project-list">
                                <li>사이트 에디터 저장 · 게시 시스템, 사이트 복제 및 서브도메인 자동 생성 기능 구현</li>
                                <li>NICE 본인인증 기반 회원가입 프로세스 및 PG 결제 API 연동, 회원권 결제 기능 개발</li>
                                <li>PlayKok 플랫폼과 통합 로그인 연동, 공통 DB 모듈 · 인증 시스템 구축으로 유지보수 효율화</li>
                            </ul>
                            <div class="project-actions">
                                <a href="http://play-block.com/" target="_blank" rel="noopener" class="project-btn">사이트 보기</a>
                            </div>
                        </div>
                    </article>

                    

                    <article class="project-card clickable-card fade-up" data-url="http://www.darich.co.kr/">
                        <div class="project-image">
                            <img src="images/다리치.PNG" alt="다리치커피 홈페이지 프로젝트 화면">
                        </div>
                        <div class="project-content">
                            <span class="project-type">브랜드 홈페이지</span>
                            <h3>다리치커피</h3>
                            <p class="project-desc">커피 브랜드 회사소개 홈페이지를 전담 개발했습니다. 브랜드 소개와 콘텐츠 페이지 구성을 담당했습니다.</p>
                            <ul class="project-list">
                                <li>회사소개 홈페이지 개발</li>
                                <li>브랜드 소개 페이지 구성</li>
                                <li>콘텐츠 페이지 유지보수</li>
                            </ul>
                            <div class="project-actions">
                                <a href="http://www.darich.co.kr/" target="_blank" rel="noopener" class="project-btn">사이트 보기</a>
                            </div>
                        </div>
                    </article>

                </div>
            </div>
        </section>

        <!-- Contact -->
        <section class="contact" id="contact">
            <div class="container">
                <div class="section-head">
                    <span class="label">Contact</span>
                    <h2>함께 일하고 싶습니다</h2>
                    <p>채용 문의나 협업 제안은 아래 이메일로 편하게 연락 주세요. 빠르게 답변드리겠습니다.</p>
                </div>
                <div class="contact-card">
                    <p>운영 환경을 이해하고 문제를 스스로 해결하는 백엔드 개발자를 찾고 계신다면,<br>지금이 좋은 타이밍입니다.</p>
                    <div class="contact-links">
                        <a href="mailto:nokr82@gmail.com" class="primary-link js-email">이메일 보내기</a>
                        <a href="https://github.com/nokr82" target="_blank" rel="noopener">GitHub</a>
                    </div>
                </div>
            </div>
        </section>

    </main>

    <footer class="footer">
        <div class="container">
            <strong>홍동우</strong> &mdash; Backend Developer<br>
            &copy; 2026 Hong Dongwoo. All rights reserved.
        </div>
    </footer>

    <button class="top-btn" id="topBtn" type="button" title="맨 위로">&#8679;</button>

    <div class="toast" id="toast" role="status" aria-live="polite"></div>

    <script>
    const topBtn = document.getElementById('topBtn');
    window.addEventListener('scroll', () => topBtn.classList.toggle('show', window.scrollY > 500));
    topBtn.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));

    const toast = document.getElementById('toast');
    let toastTimer;
    const showToast = msg => {
        toast.textContent = msg;
        toast.classList.add('show');
        clearTimeout(toastTimer);
        toastTimer = setTimeout(() => toast.classList.remove('show'), 2200);
    };
    document.querySelectorAll('.js-email').forEach(el => {
        el.addEventListener('click', () => {
            // 기본 메일 앱이 없어도 항상 반응하도록 주소를 클립보드에 복사
            if (navigator.clipboard) {
                navigator.clipboard
                    .writeText('nokr82@gmail.com')
                    .then(() => showToast('이메일 주소를 복사했습니다 · nokr82@gmail.com'))
                    .catch(() => {});
            }
        });
    });

    document.querySelectorAll('.clickable-card').forEach(card => {
        const open = () => { if (card.dataset.url) window.open(card.dataset.url, '_blank'); };
        const title = card.querySelector('h3');
        card.setAttribute('role', 'link');
        card.setAttribute('tabindex', '0');
        if (title) card.setAttribute('aria-label', title.textContent.trim() + ' 사이트 열기');
        card.addEventListener('click', e => {
            if (e.target.closest('a')) return;
            open();
        });
        card.addEventListener('keydown', e => {
            if (e.target.closest('a')) return;
            if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); open(); }
        });
    });

    // 쿼리 최적화 데모 (EXPLAIN 결과 재현)
    const explainData = {
        before: { type: 'ALL', key: 'NULL', rows: '128,540', extra: 'Using where; Using filesort', rowsRaw: 128540, time: 842 },
        after: { type: 'ref', key: 'idx_referrer_covering', rows: '312', extra: 'Using index', rowsRaw: 312, time: 18 }
    };
    const explainTable = document.getElementById('explainTable');
    const rowsBar = document.getElementById('rowsBar');
    const timeBar = document.getElementById('timeBar');
    const rowsValue = document.getElementById('rowsValue');
    const timeValue = document.getElementById('timeValue');
    const maxRows = explainData.before.rowsRaw;
    const maxTime = explainData.before.time;

    const renderExplain = key => {
        const d = explainData[key];
        explainTable.innerHTML = `
            <div>type<strong>${d.type}</strong></div>
            <div>key<strong>${d.key}</strong></div>
            <div>rows<strong>${d.rows}</strong></div>
            <div>Extra<strong>${d.extra}</strong></div>
        `;
        rowsBar.style.width = (d.rowsRaw / maxRows * 100) + '%';
        timeBar.style.width = (d.time / maxTime * 100) + '%';
        rowsValue.textContent = d.rows;
        timeValue.textContent = d.time + 'ms';
    };
    document.querySelectorAll('.demo-toggle-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            document.querySelectorAll('.demo-toggle-btn').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            renderExplain(btn.dataset.query);
        });
    });
    renderExplain('before');

    // 항공편 시간 자동 검증 데모
    const flightSelect = document.getElementById('flightSelect');
    const customerTime = document.getElementById('customerTime');
    const flightResult = document.getElementById('flightResult');
    const toMinutes = t => { const [h, m] = t.split(':').map(Number); return h * 60 + m; };
    document.getElementById('flightCheckBtn').addEventListener('click', () => {
        const actual = flightSelect.selectedOptions[0].dataset.time;
        const input = customerTime.value;
        if (!input) return;
        const diff = Math.abs(toMinutes(input) - toMinutes(actual));
        flightResult.className = 'demo-result show ' + (diff === 0 ? 'match' : 'mismatch');
        flightResult.textContent = diff === 0
            ? `입력하신 시간이 실제 항공편 시간(${actual})과 일치합니다.`
            : `입력하신 시간과 실제 항공편 시간(${actual})이 ${diff}분 차이납니다. 예약 단계에서 확인이 필요합니다.`;
    });

    const observer = new IntersectionObserver(entries => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.12 });

    document.querySelectorAll('.fade-up').forEach(el => observer.observe(el));

    
</script>

</body>

</html>
