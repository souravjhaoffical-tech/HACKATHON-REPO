<?php
session_start();

// Agar user pehle se login hai to seedha uske dashboard pe bhejo
if (isset($_SESSION['user'])) {
    header('Location: ' . ($_SESSION['user']['role'] === 'manager' ? 'manager/dashboard.php' : 'employee/dashboard.php'));
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>JoinFlow - Employee Onboarding Made Simple</title>
<style>
    :root {
        --primary: #4f46e5;
        --primary-dark: #3730a3;
        --accent: #f59e0b;
        --danger: #dc2626;
        --success: #16a34a;
        --text: #1e293b;
        --muted: #64748b;
        --bg: #f8fafc;
        --card: #ffffff;
        --border: #e2e8f0;
    }
    * { margin: 0; padding: 0; box-sizing: border-box; }
    html { scroll-behavior: smooth; }
    body { font-family: "Segoe UI", Arial, sans-serif; color: var(--text); background: var(--bg); line-height: 1.6; }
    a { text-decoration: none; color: inherit; }
    .container { max-width: 1100px; margin: 0 auto; padding: 0 24px; }

    /* NAVBAR */
    nav { background: #fff; border-bottom: 1px solid var(--border); position: sticky; top: 0; z-index: 10; }
    nav .container { display: flex; align-items: center; justify-content: space-between; height: 64px; }
    .logo { font-size: 22px; font-weight: 800; color: var(--primary); }
    .logo span { color: var(--accent); }
    .nav-links { display: flex; align-items: center; gap: 28px; font-size: 15px; color: var(--muted); }
    .nav-links a:hover { color: var(--primary); }
    .btn { display: inline-block; padding: 11px 24px; border-radius: 8px; font-weight: 600; font-size: 15px; border: 2px solid var(--primary); transition: .2s; }
    .btn-primary { background: var(--primary); color: #fff; }
    .btn-primary:hover { background: var(--primary-dark); border-color: var(--primary-dark); }
    .btn-outline { color: var(--primary); background: transparent; }
    .btn-outline:hover { background: var(--primary); color: #fff; }

    /* HERO */
    .hero { background: linear-gradient(135deg, #eef2ff 0%, #ffffff 60%); padding: 90px 0 80px; }
    .hero .container { display: grid; grid-template-columns: 1.1fr 1fr; gap: 50px; align-items: center; }
    .badge { display: inline-block; background: #e0e7ff; color: var(--primary); padding: 6px 14px; border-radius: 20px; font-size: 13px; font-weight: 600; margin-bottom: 18px; }
    .hero h1 { font-size: 48px; line-height: 1.15; margin-bottom: 18px; }
    .hero h1 span { color: var(--primary); }
    .hero p { font-size: 18px; color: var(--muted); margin-bottom: 30px; }
    .hero-btns { display: flex; gap: 14px; flex-wrap: wrap; }

    /* HERO PREVIEW CARD */
    .preview { background: var(--card); border: 1px solid var(--border); border-radius: 16px; padding: 24px; box-shadow: 0 20px 40px rgba(79,70,229,.12); }
    .preview h4 { font-size: 15px; margin-bottom: 4px; }
    .preview small { color: var(--muted); }
    .bar { background: #e2e8f0; border-radius: 10px; height: 10px; margin: 12px 0 18px; overflow: hidden; }
    .bar div { width: 60%; height: 100%; background: var(--primary); }
    .task { display: flex; align-items: center; justify-content: space-between; padding: 11px 12px; border-radius: 8px; margin-bottom: 8px; font-size: 14px; border: 1px solid var(--border); }
    .task.done { background: #f0fdf4; color: var(--success); }
    .task.late { background: #fef2f2; border-color: #fecaca; color: var(--danger); font-weight: 600; }
    .tag { font-size: 12px; padding: 3px 10px; border-radius: 12px; background: #fee2e2; }
    .task.done .tag { background: #dcfce7; }

    /* SECTIONS */
    section { padding: 80px 0; }
    .section-title { text-align: center; margin-bottom: 50px; }
    .section-title h2 { font-size: 34px; margin-bottom: 10px; }
    .section-title p { color: var(--muted); font-size: 17px; }

    /* PROBLEM */
    .problem { background: #fff; text-align: center; }
    .problem p { max-width: 700px; margin: 0 auto; font-size: 19px; color: var(--muted); }
    .problem p b { color: var(--text); }

    /* STEPS */
    .grid-3 { display: grid; grid-template-columns: repeat(3, 1fr); gap: 24px; }
    .card { background: var(--card); border: 1px solid var(--border); border-radius: 14px; padding: 30px; transition: .2s; }
    .card:hover { transform: translateY(-5px); box-shadow: 0 12px 30px rgba(0,0,0,.08); }
    .step-no { width: 44px; height: 44px; background: var(--primary); color: #fff; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 18px; margin-bottom: 16px; }
    .card h3 { margin-bottom: 8px; font-size: 20px; }
    .card p { color: var(--muted); font-size: 15px; }
    .icon { font-size: 34px; margin-bottom: 12px; }

    /* FEATURES */
    .features { background: #fff; }

    /* STATS */
    .stats { background: var(--primary); color: #fff; padding: 60px 0; }
    .stats .container { display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; text-align: center; }
    .stats h3 { font-size: 40px; }
    .stats p { opacity: .85; }

    /* CTA */
    .cta { text-align: center; }
    .cta h2 { font-size: 34px; margin-bottom: 12px; }
    .cta p { color: var(--muted); margin-bottom: 28px; font-size: 18px; }

    /* FOOTER */
    footer { background: #0f172a; color: #94a3b8; padding: 36px 0; text-align: center; font-size: 14px; }
    footer b { color: #fff; }

    @media (max-width: 800px) {
        .hero .container, .grid-3, .stats .container { grid-template-columns: 1fr; }
        .hero h1 { font-size: 34px; }
        .nav-links a.hide-m { display: none; }
    }
</style>
</head>
<body>

<!-- NAVBAR -->
<nav>
    <div class="container">
        <a href="index.php" class="logo">Join<span>Flow</span></a>
        <div class="nav-links">
            <a href="#how" class="hide-m">How it works</a>
            <a href="#features" class="hide-m">Features</a>
            <a href="#roles" class="hide-m">For Teams</a>
            <a href="login.php" class="btn btn-primary">Login</a>
        </div>
    </div>
</nav>

<!-- HERO -->
<header class="hero">
    <div class="container">
        <div>
            <span class="badge">Onboarding Checklist Tool</span>
            <h1>Naye joiners ko <span>pehle din se</span> track pe rakho</h1>
            <p>Manager role ke hisaab se checklist banata hai, new joiner tasks tick karta hai, aur overdue tasks ke saath ye bhi dikhta hai ki <b>kaun block kar raha hai</b>.</p>
            <div class="hero-btns">
                <a href="login.php" class="btn btn-primary">Get Started</a>
                <a href="#how" class="btn btn-outline">See how it works</a>
            </div>
        </div>

        <div class="preview">
            <h4>Rahul Sharma - Developer</h4>
            <small>Joined 5 days ago</small>
            <div class="bar"><div></div></div>
            <div class="task done"><span>&#10003; Laptop setup</span><span class="tag">Done</span></div>
            <div class="task done"><span>&#10003; Sign offer documents</span><span class="tag">Done</span></div>
            <div class="task late"><span>&#9888; Email &amp; Slack access</span><span class="tag">Blocked by IT</span></div>
            <div class="task"><span>Meet your team lead</span><span class="tag" style="background:#e0e7ff;color:#4f46e5;">Due in 2 days</span></div>
        </div>
    </div>
</header>

<!-- PROBLEM -->
<section class="problem">
    <div class="container">
        <div class="section-title">
            <h2>Same sawaal, har naye joiner ke</h2>
        </div>
        <p>Naye log pehla hafta poochte rehte hain <b>"mera laptop kab milega?"</b>, <b>"access kisne dena hai?"</b>. JoinFlow mein sab kuch ek checklist mein hota hai: <b>kaun sa task, kiska, aur kab tak</b>.</p>
    </div>
</section>

<!-- HOW IT WORKS -->
<section id="how">
    <div class="container">
        <div class="section-title">
            <h2>Kaise kaam karta hai</h2>
            <p>Sirf 3 simple steps</p>
        </div>
        <div class="grid-3">
            <div class="card">
                <div class="step-no">1</div>
                <h3>Template banao</h3>
                <p>Manager har job role ke liye checklist banata hai, har task ke saath owner aur due days.</p>
            </div>
            <div class="card">
                <div class="step-no">2</div>
                <h3>Employee add karo</h3>
                <p>Employee add karte hi us role ke saare tasks apne aap assign ho jate hain, joining date se due date ke saath.</p>
            </div>
            <div class="card">
                <div class="step-no">3</div>
                <h3>Track karo</h3>
                <p>New joiner tasks tick karta hai, manager progress dekhta hai aur overdue tasks highlight hote hain.</p>
            </div>
        </div>
    </div>
</section>

<!-- FEATURES -->
<section id="features" class="features">
    <div class="container">
        <div class="section-title">
            <h2>Features</h2>
            <p>Onboarding ke liye jo chahiye, sab ek jagah</p>
        </div>
        <div class="grid-3">
            <div class="card"><div class="icon">&#128221;</div><h3>Role-based Templates</h3><p>Developer, Designer, Sales, har role ki apni checklist.</p></div>
            <div class="card"><div class="icon">&#128100;</div><h3>Task Owners</h3><p>Har task ka owner fix hota hai: Employee, Manager, HR ya IT.</p></div>
            <div class="card"><div class="icon">&#128197;</div><h3>Auto Due Dates</h3><p>Due date = joining date + days. Haath se date nahi daalni padti.</p></div>
            <div class="card"><div class="icon">&#9989;</div><h3>One-click Tick</h3><p>Employee ek click mein task complete mark kar deta hai.</p></div>
            <div class="card"><div class="icon">&#128308;</div><h3>Overdue Highlight</h3><p>Late tasks alag se dikhte hain, kitne din late hain wo bhi.</p></div>
            <div class="card"><div class="icon">&#128202;</div><h3>Progress Reports</h3><p>Har employee ka progress percentage aur blocked-by list.</p></div>
        </div>
    </div>
</section>

<!-- ROLES -->
<section id="roles">
    <div class="container">
        <div class="section-title">
            <h2>Kiske liye kya</h2>
        </div>
        <div class="grid-3" style="grid-template-columns: repeat(2, 1fr);">
            <div class="card">
                <div class="icon">&#128188;</div>
                <h3>Manager</h3>
                <p>Employees manage karo, templates banao, tasks assign karo aur reports mein dekho ki kaun kahan atka hai.</p>
            </div>
            <div class="card">
                <div class="icon">&#127891;</div>
                <h3>New Joiner</h3>
                <p>Apne saare tasks ek jagah dekho, due dates jaano aur complete hone pe tick karo.</p>
            </div>
        </div>
    </div>
</section>

<!-- STATS -->
<div class="stats">
    <div class="container">
        <div><h3>100%</h3><p>Clear ownership</p></div>
        <div><h3>1 click</h3><p>Task complete</p></div>
        <div><h3>Auto</h3><p>Due dates</p></div>
        <div><h3>Live</h3><p>Progress tracking</p></div>
    </div>
</div>

<!-- CTA -->
<section class="cta">
    <div class="container">
        <h2>Onboarding ko simple banao</h2>
        <p>Aaj hi login karo aur pehla template banao.</p>
        <a href="login.php" class="btn btn-primary">Login to JoinFlow</a>
    </div>
</section>

<!-- FOOTER -->
<footer>
    <div class="container">
        <p><b>JoinFlow</b> &copy; 2026 &middot; College Hackathon Project</p>
    </div>
</footer>

</body>
</html>