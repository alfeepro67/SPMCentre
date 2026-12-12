<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>About Us | SPMCentre</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --ink: #0f2a1d;
            --green: #14452f;
            --mint: #bdf0cf;
            --mint-2: #e3f7ea;
            --tint: #f4f5fd;
            --panel: #eceefb;
            --line: #e4e6f2;
            --text: #3b4540;
            --muted: #5d6762;
            --bg: #fff
        }

        * {
            box-sizing: border-box;
            margin: 0
        }

        body {
            font-family: Inter, system-ui, sans-serif;
            color: var(--text);
            background: var(--bg);
            line-height: 1.55;
            font-size: 15px
        }

        a {
            color: inherit;
            text-decoration: none
        }

        :focus-visible {
            outline: 2px solid var(--green);
            outline-offset: 3px
        }

        .wrap {
            max-width: 1000px;
            margin: 0 auto;
            padding: 0 20px
        }

        .eyebrow {
            font-size: 11px;
            font-weight: 600;
            letter-spacing: .06em;
            text-transform: uppercase;
            color: var(--green)
        }

        h1,
        h2,
        h3 {
            color: var(--ink);
            letter-spacing: -.02em;
            line-height: 1.2
        }

        /* nav */
        nav {
            border-bottom: 1px solid var(--line);
            background: #fff;
            position: sticky;
            top: 0;
            z-index: 10
        }

        nav .wrap {
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 56px;
            max-width: 1100px
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 600;
            font-size: 18px;
            color: var(--ink)
        }

        .logo {
            width: 26px;
            height: 26px;
            border-radius: 7px;
            background: var(--green);
            display: grid;
            place-items: center
        }

        .logo svg {
            width: 15px;
            height: 15px;
            stroke: #fff;
            fill: none;
            stroke-width: 2
        }

        .links {
            display: flex;
            align-items: center;
            gap: 22px;
            font-size: 13px;
            font-weight: 500
        }

        .links .on {
            border-bottom: 2px solid var(--ink);
            padding-bottom: 2px;
            color: var(--ink)
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: var(--green);
            color: #fff;
            border-radius: 999px;
            padding: 9px 20px;
            font-weight: 600;
            font-size: 13px
        }

        .avatar {
            width: 20px;
            height: 20px;
            border-radius: 50%;
            background: var(--ink)
        }

        /* hero */
        .hero {
            background: var(--tint);
            text-align: center;
            padding: 42px 20px 38px
        }

        .badge {
            display: inline-flex;
            gap: 6px;
            align-items: center;
            background: var(--mint);
            color: var(--green);
            font-size: 10px;
            font-weight: 600;
            letter-spacing: .05em;
            text-transform: uppercase;
            padding: 4px 12px;
            border-radius: 999px
        }

        .hero h1 {
            font-size: clamp(28px, 5vw, 44px);
            font-weight: 700;
            margin: 20px auto 18px;
            max-width: 640px
        }

        .hero p {
            max-width: 430px;
            margin: 0 auto;
            font-size: 13px;
            color: var(--muted)
        }

        .chips {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 6px 22px;
            margin-top: 22px;
            font-size: 11px;
            color: var(--muted)
        }

        .chips span::before {
            content: "";
            display: inline-block;
            width: 8px;
            height: 8px;
            border: 1.5px solid var(--green);
            border-radius: 50%;
            margin-right: 7px
        }

        /* intro */
        .intro {
            display: grid;
            grid-template-columns: 300px 1fr;
            gap: 36px;
            padding: 40px 20px 36px
        }

        .bench {
            background: var(--tint);
            border: 1px solid var(--line);
            border-radius: 14px;
            padding: 22px 16px 16px
        }

        .bench-h {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 14px
        }

        .bench-h h3 {
            font-size: 15px;
            font-weight: 600;
            margin-top: 3px
        }

        .ico {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: var(--mint);
            display: grid;
            place-items: center
        }

        .ico svg {
            width: 15px;
            height: 15px;
            stroke: var(--green);
            fill: none;
            stroke-width: 2
        }

        .stat {
            background: #fff;
            border: 1px solid var(--line);
            border-radius: 10px;
            padding: 14px 14px 12px;
            margin-bottom: 10px
        }

        .stat-top {
            display: flex;
            justify-content: space-between;
            align-items: center
        }

        .stat b {
            font-size: 28px;
            color: var(--ink);
            font-weight: 700;
            letter-spacing: -.02em
        }

        .stat b.g {
            color: var(--green)
        }

        .tag {
            font-size: 9px;
            font-weight: 600;
            background: var(--mint);
            color: var(--green);
            padding: 2px 9px;
            border-radius: 999px
        }

        .stat p {
            font-size: 11px;
            color: var(--muted);
            margin-top: 4px;
            line-height: 1.4
        }

        .bench-f {
            display: flex;
            justify-content: space-between;
            font-size: 10.5px;
            margin-top: 16px;
            color: var(--muted)
        }

        .bench-f b {
            color: var(--ink);
            font-weight: 600
        }

        .story h2 {
            font-size: clamp(22px, 3vw, 28px);
            font-weight: 700;
            margin: 8px 0 18px
        }

        .story p {
            font-size: 12.5px;
            color: var(--muted);
            margin-bottom: 14px
        }

        .pair {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-top: 20px
        }

        .pt {
            display: flex;
            gap: 10px
        }

        .pt .ico {
            flex: none;
            width: 30px;
            height: 30px;
            display: grid;
            place-items: center;
        }

        .pt b {
            display: block;
            color: var(--ink);
            font-size: 13px;
            font-weight: 600
        }

        .pt span {
            font-size: 11px;
            color: var(--muted);
            display: block;
            line-height: 1.45;
            margin-top: 2px
        }

        /* standard */
        .std {
            background: var(--tint);
            padding: 30px 0 42px;
            text-align: center
        }

        .std h2 {
            font-size: 22px;
            font-weight: 700;
            margin: 6px 0 6px
        }

        .std>.wrap>p {
            font-size: 11.5px;
            color: var(--muted)
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;
            margin-top: 22px;
            text-align: left
        }

        .card {
            background: #fff;
            border: 1px solid var(--line);
            border-radius: 12px;
            padding: 20px 16px 16px;
            display: flex;
            flex-direction: column
        }

        .card .ico {
            border-radius: 8px;
            width: 30px;
            height: 30px;
            margin-bottom: 14px
        }

        .card h3 {
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 10px
        }

        .card p {
            font-size: 11px;
            color: var(--muted);
            flex: 1
        }

        .foot {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 16px;
            background: var(--tint);
            border: 1px solid var(--line);
            border-radius: 6px;
            padding: 8px 12px;
            font-size: 10px;
            font-weight: 500;
            color: var(--green)
        }

        .foot svg {
            width: 12px;
            height: 12px;
            stroke: var(--green);
            fill: none;
            stroke-width: 2
        }

        /* origin */
        .origin {
            background: var(--panel);
            border-radius: 14px;
            padding: 18px 20px;
            margin: 26px 20px 28px;
            max-width: 960px
        }

        @media(min-width:1000px) {
            .origin {
                margin-left: auto;
                margin-right: auto
            }
        }

        .o-row {
            display: flex;
            align-items: center;
            gap: 14px;
            flex-wrap: wrap
        }

        .o-row .logo {
            width: 34px;
            height: 34px;
            border-radius: 9px
        }

        .o-info {
            flex: 1;
            min-width: 220px
        }

        .o-info b {
            display: block;
            color: var(--ink);
            font-size: 14px;
            font-weight: 600
        }

        .o-info span {
            font-size: 11px;
            color: var(--muted)
        }

        .pill {
            background: #fff;
            border: 1px solid var(--line);
            border-radius: 6px;
            padding: 8px 16px;
            font-size: 12px;
            font-weight: 500;
            color: var(--ink)
        }

        .adv {
            display: flex;
            flex-wrap: wrap;
            gap: 6px 22px;
            align-items: center;
            background: var(--tint);
            border-radius: 8px;
            padding: 11px 16px;
            margin-top: 14px;
            font-size: 11px
        }

        .adv b {
            font-size: 9.5px;
            letter-spacing: .06em;
            text-transform: uppercase;
            color: var(--ink)
        }

        .adv span::before {
            content: "";
            display: inline-block;
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: var(--green);
            margin-right: 6px
        }

        /* team */
        .team-h {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            margin-bottom: 12px;
            flex-wrap: wrap;
            gap: 6px
        }

        .team-h h2 {
            font-size: 16px;
            font-weight: 600;
            margin-top: 2px
        }

        .team-h span {
            font-size: 10.5px;
            color: var(--muted)
        }

        .team {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 12px;
            padding-bottom: 36px
        }

        .m {
            background: var(--tint);
            border: 1px solid var(--line);
            border-radius: 10px;
            padding: 14px 12px 12px
        }

        .av {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background: var(--ink);
            color: #fff;
            font-size: 10.5px;
            font-weight: 600;
            display: grid;
            place-items: center;
            border: 2px solid var(--mint);
            margin-bottom: 12px
        }

        .m h3 {
            font-size: 13px;
            font-weight: 600
        }

        .m .role {
            font-size: 9px;
            color: var(--green);
            font-weight: 500;
            margin-bottom: 8px
        }

        .m p {
            font-size: 10px;
            color: var(--muted);
            line-height: 1.45;
            min-height: 44px
        }

        .m .role {
            min-height: 26px
        }

        .m small {
            display: block;
            font-size: 9px;
            color: var(--muted);
            margin-top: 12px
        }

        /* notice */
        .notice-band {
            background: var(--tint);
            padding: 26px 0
        }

        .notice {
            background: #fff;
            border: 1px solid var(--line);
            border-radius: 12px;
            padding: 20px;
            display: flex;
            gap: 14px;
            align-items: center;
            flex-wrap: wrap
        }

        .notice .ico {
            border-radius: 8px;
            flex: none;
            align-self: flex-start
        }

        .notice div {
            flex: 1;
            min-width: 260px
        }

        .notice .eyebrow span {
            font-weight: 400;
            text-transform: none;
            letter-spacing: 0;
            color: var(--muted)
        }

        .notice p {
            font-size: 10.5px;
            color: var(--muted);
            margin-top: 6px
        }

        .notice p b {
            color: var(--ink)
        }

        .notice .btn {
            border-radius: 8px;
            padding: 12px 24px
        }

        /* footer */
        footer {
            border-top: 1px solid var(--ink);
            padding: 26px 0 30px;
            font-size: 11px;
            color: var(--muted)
        }

        footer .wrap {
            display: grid;
            grid-template-columns: 1.2fr 1fr 1fr;
            gap: 30px
        }

        footer .brand {
            font-size: 14px;
            margin-bottom: 12px
        }

        footer .logo {
            width: 18px;
            height: 18px;
            border-radius: 5px
        }

        footer .logo svg {
            width: 11px;
            height: 11px
        }

        footer h4 {
            font-size: 12.5px;
            letter-spacing: .04em;
            text-transform: uppercase;
            color: var(--ink);
            font-weight: 600;
            margin-bottom: 10px
        }

        footer h4+div,
        footer .col a {
            display: block;
            margin-bottom: 6px
        }

        footer .col a:hover {
            color: var(--ink)
        }

        footer .n {
            font-weight: 600;
            color: var(--ink);
            font-size: 12.5px
        }

        @media(max-width:820px) {
            .links a:not(.on):not(.btn) {
                display: none
            }

            .intro {
                grid-template-columns: 1fr
            }

            .cards {
                grid-template-columns: 1fr
            }

            .team {
                grid-template-columns: 1fr 1fr
            }

            footer .wrap {
                grid-template-columns: 1fr
            }

            .pair {
                grid-template-columns: 1fr
            }
        }
    </style>
</head>

<body>
    <svg width="0" height="0" style="position:absolute">
        <defs>
            <symbol id="cap" viewBox="0 0 24 24">
                <path d="M22 10 12 5 2 10l10 5 10-5zM6 12v5c3 2 9 2 12 0v-5" />
            </symbol>
            <symbol id="shield" viewBox="0 0 24 24">
                <path d="M12 3 4 6v6c0 5 3.5 8 8 9 4.5-1 8-4 8-9V6l-8-3zM9 12l2 2 4-4" />
            </symbol>
        </defs>
    </svg>

    <nav>
        <div class="wrap">
            <a class="brand" href="index.php"><span class="logo"><svg>
                        <use href="#cap" />
                    </svg></span>SPMCentre</a>
            <div class="links">
                <a href="spm-timetable.php">SPM Timetable</a><a class="on" href="about.php" aria-current="page">About Us</a><a href="login.php">Log In</a>
                <a class="btn" href="signup.php">Sign Up</a><span class="avatar" aria-hidden="true"></span>
            </div>
        </div>
    </nav>

    <header class="hero">
        <span class="badge">&#10003; About SPMCentre</span>
        <h1>Equitable, Distraction-Free SPM Revision for Every Student in Malaysia</h1>
        <p>Democratizing academic excellence through direct, open access to authentic state trial examination papers and certified marking schemes for secondary school candidates across all 14 states and federal territories.</p>
        <div class="chips"><span>Aligned to KSSM Standard</span><span>UN SDG 4 Champion</span><span>Verified Skema Jawapan</span></div>
    </header>

    <main>
        <section class="wrap intro">
            <aside class="bench">
                <div class="bench-h">
                    <div>
                        <div class="eyebrow">National Footprint</div>
                        <h3>Academic Benchmark</h3>
                    </div><span class="ico"><svg viewBox="0 0 24 24">
                            <circle cx="11" cy="11" r="6" />
                            <path d="m20 20-4-4" />
                        </svg></span>
                </div>
                <div class="stat">
                    <div class="stat-top"><b>420,000+</b><span class="tag">National</span></div>
                    <p>Annual Sijil Pelajaran Malaysia (SPM) Candidates nationwide</p>
                </div>
                <div class="stat">
                    <div class="stat-top"><b>16</b><span class="tag">Coverage</span></div>
                    <p>States, Federal Territories &amp; Specialized Clusters (MRSM, SBP)</p>
                </div>
                <div class="stat">
                    <div class="stat-top"><b class="g">100%</b><span class="tag">Non-profit</span></div>
                    <p>Free, open access with absolutely zero monetized pop-ups</p>
                </div>
                <div class="bench-f"><span>Aggregated Revision Hub</span><b>Updated for 2026 Cohort</b></div>
            </aside>
            <div class="story">
                <div class="eyebrow">Bridging Educational Disparities</div>
                <h2>Every candidate deserves premier revision materials, regardless of geography or background.</h2>
                <p>In Malaysia's highly competitive pre-tertiary landscape, trial examination papers curated by reputable State Education Departments (Jabatan Pendidikan Negeri) and premier boarding institutions serve as the definitive benchmark for mastery. Historically, access to these crucial papers has been fragmented, inequitable, and buried beneath predatory paywalls or ad-laden download mirrors.</p>
                <p>SPMCentre fundamentally dismantles this systemic divide. Aligned strictly with the United Nations Sustainable Development Goal 4 (Ensure inclusive and equitable quality education), our digital repository centralizes, validates, and indexes authoritative papers directly for students, teachers, and rural learning centers across Sabah, Sarawak, and the Peninsular states.</p>
                <div class="pair">
                    <div class="pt"><span class="ico"><svg viewBox="0 0 24 24">
                                <path d="m5 12 5 5 9-10" />
                            </svg></span>
                        <div><b>Equal Opportunity</b><span>Leveling the playing field between elite urban centers and rural classrooms.</span></div>
                    </div>
                    <div class="pt"><span class="ico"><svg viewBox="0 0 24 24">
                                <path d="M13 2 4 14h7l-1 8 9-12h-7z" />
                            </svg></span>
                        <div><b>Zero Friction</b><span>Instant downloads, no mandatory phone numbers, and no locked PDF schemes.</span></div>
                    </div>
                </div>
            </div>
        </section>

        <section class="std">
            <div class="wrap">
                <div class="eyebrow">Our Guiding Standard</div>
                <h2>Built Around Student Needs</h2>
                <p>Engineered as an institutional-grade repository prioritizing reliability, readability, and immediate utility.</p>
                <div class="cards">
                    <article class="card"><span class="ico"><svg viewBox="0 0 24 24">
                                <rect x="3" y="4" width="18" height="14" rx="2" />
                                <path d="m9 9 6 6M15 9l-6 6" />
                            </svg></span>
                        <h3>Verified &amp; Admin-Curated</h3>
                        <p>Every upload is methodically vetted against official KSSM syllabus specifications. We cross-verify papers from MRSM, SBP, and all State Education Departments (JPN) to guarantee complete questions alongside authentic Skema Jawapan.</p>
                        <div class="foot">Integrity Assured <svg>
                                <use href="#shield" />
                            </svg></div>
                    </article>
                    <article class="card"><span class="ico"><svg viewBox="0 0 24 24">
                                <path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12z" />
                                <circle cx="12" cy="12" r="3" />
                            </svg></span>
                        <h3>Built for Accessibility (WCAG)</h3>
                        <p>Designed with strict adherence to WCAG AA guidelines. We prioritize high contrast, legible typography, and lightweight asset bundles to ensure smooth functionality on entry-level smartphones and sluggish school connections.</p>
                        <div class="foot">High Contrast &amp; Low Latency <svg viewBox="0 0 24 24">
                                <circle cx="12" cy="12" r="9" />
                                <path d="m12 12 4-3" />
                            </svg></div>
                    </article>
                    <article class="card"><span class="ico"><svg viewBox="0 0 24 24">
                                <circle cx="12" cy="12" r="9" />
                                <path d="m5.6 5.6 12.8 12.8" />
                            </svg></span>
                        <h3>100% Free &amp; Ad-Free</h3>
                        <p>Exam preparation demands undivided concentration. SPMCentre contains zero intrusive banners, zero affiliate trackers, and zero paywalls. Our code and repository remain permanently dedicated to public educational interest.</p>
                        <div class="foot">Zero Monetization Noise <svg viewBox="0 0 24 24">
                                <path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9M3 3l18 18" />
                            </svg></div>
                    </article>
                </div>
            </div>
        </section>

        <section class="origin">
            <div class="o-row">
                <span class="logo"><svg>
                        <use href="#cap" />
                    </svg></span>
                <div class="o-info">
                    <div class="eyebrow" style="font-size:9px;color:var(--muted)">Coursework Origin</div><b>Universiti Teknikal Malaysia Melaka (UTeM)</b><span>Faculty of Information and Communication Technology &bull; Diploma in Computer Science</span>
                </div>
                <span class="pill">&lt;&gt; Web Programming Coursework Project</span>
            </div>
            <div class="adv"><b>Academic Advisors:</b><span>Madam Norazlin</span><span>Madam Azlianor</span><span>Sir Mailasan</span></div>
        </section>

        <section class="wrap">
            <div class="team-h">
                <div>
                    <div class="eyebrow" style="font-size:9.5px">Engineering Collective</div>
                    <h2>Student Development Team</h2>
                </div><span>5-Member Dedicated Cohort</span>
            </div>
            <div class="team">
                <article class="m">
                    <div class="av">AS</div>
                    <h3>Azim Sukhaimi</h3>
                    <div class="role">Project Manager, System Analyst, Backend Engineer</div>
                    <p>Project planning, system analysis &amp; server-side development.</p><small>UTeM FTMK</small>
                </article>
                <article class="m">
                    <div class="av">AD</div>
                    <h3>Alfee Danieal</h3>
                    <div class="role">System Analyst, Frontend Engineer</div>
                    <p>Requirements analysis, page interactions &amp; interface development.</p><small>UTeM FTMK</small>
                </article>
                <article class="m">
                    <div class="av">FK</div>
                    <h3>Felia Khalisa</h3>
                    <div class="role">Backend Engineer</div>
                    <p>Server-side logic, database integration &amp; core application features.</p><small>UTeM FTMK</small>
                </article>
                <article class="m">
                    <div class="av">SS</div>
                    <h3>Sayidah Shafiyah</h3>
                    <div class="role">Frontend Engineer</div>
                    <p>Responsive layouts, UI components &amp; client-side behaviour.</p><small>UTeM FTMK</small>
                </article>
                <article class="m">
                    <div class="av">SH</div>
                    <h3>Shamir</h3>
                    <div class="role">Frontend Engineer</div>
                    <p>Page structure, styling &amp; user-facing interface development.</p><small>UTeM FTMK</small>
                </article>
            </div>
        </section>

        <section class="notice-band">
            <div class="wrap">
                <div class="notice">
                    <span class="ico"><svg>
                            <use href="#shield" />
                        </svg></span>
                    <div>
                        <div class="eyebrow" style="font-size:9.5px">Educational Fair Use Notice <span>&bull; Non-Commercial Archive</span></div>
                        <p>All examination papers, official question sets, and marking rubrics archived on SPMCentre remain the exclusive intellectual property of the Malaysian Examinations Syndicate (Lembaga Peperiksaan Malaysia - KPM), State Education Departments (JPN), and respective contributing secondary institutions. These assets are compiled and indexed strictly under <b>non-commercial educational fair use</b> to support student study and revision. We claim no ownership over examination content.</p>
                    </div>
                    <a class="btn" href="../index.php">Browse Exam Papers &rarr;</a>
                </div>
            </div>
        </section>
    </main>

    <footer>
        <div class="wrap">
            <div>
                <a class="brand" href="../index.php"><span class="logo"><svg>
                            <use href="#cap" />
                        </svg></span>SPMCentre</a>
                <div>&copy; 2026 SPMCentre. All rights reserved.</div>
                <div style="margin-top:4px">The authoritative academic repository for national examination revision.</div>
            </div>
            <div>
                <h4>Archive Statistics</h4>
                <div><span class="n">3,500+</span> Exam Papers</div>
                <div><span class="n">2,800+</span> Marking Schemes</div>
            </div>
            <nav class="col" style="all:unset;display:block" aria-label="Platform">
                <h4>Platform</h4>
                <a href="../index.php">Browse Papers</a>
                <a href="spm-timetable.php">SPM Timetable</a>
                <a href="about.php">About Us</a>
            </nav>
        </div>
    </footer>
</body>

</html>