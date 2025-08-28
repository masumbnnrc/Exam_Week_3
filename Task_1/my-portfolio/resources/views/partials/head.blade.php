{{-- resources/views/partials/head.blade.php (CLEAN) --}}
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>@yield('title', 'Personal Portfolio')</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
:root{
  --ink:#e5e7eb; --muted:#94a3b8; --brand:#38bdf8; --brand-2:#60a5fa;
  --nav-bg:rgba(255,255,255,.06); --panel:rgba(255,255,255,.06); --border:rgba(255,255,255,.12);
}
html,body{height:100%}
body{
  margin:0; color:var(--ink);
  font-family:Inter, system-ui, -apple-system, Segoe UI, Roboto, Helvetica, Arial, sans-serif;
  background:
    radial-gradient(1200px 700px at 80% -10%, rgba(56,189,248,.12), transparent 60%),
    radial-gradient(900px 600px at -10% 110%, rgba(96,165,250,.10), transparent 60%),
    linear-gradient(135deg, #001a3a 0%, #00112a 55%, #000a1c 100%);
  background-attachment: fixed;
}
a{color:var(--ink)} a:hover{color:var(--brand)}
.navbar{background:var(--nav-bg)!important; backdrop-filter:blur(12px); -webkit-backdrop-filter:blur(12px); border-bottom:1px solid var(--border)}
.navbar .navbar-brand{font-family:Montserrat, Inter, sans-serif; color:#fff; letter-spacing:.3px}
.navbar .nav-link{color:#dbeafe!important; font-weight:600; margin-left:.75rem}
.navbar .nav-link:hover,.navbar .nav-link.active{color:var(--brand)!important}
.masthead{min-height:84vh; display:flex; align-items:center; justify-content:center; background:linear-gradient(180deg, rgba(255,255,255,.02), rgba(255,255,255,0));}
.avatar{border:5px solid rgba(255,255,255,.85); box-shadow:0 10px 40px rgba(0,0,0,.5)}
h1,h2,h3,.navbar-brand{font-family:Montserrat, Inter, sans-serif}
.subtle{color:var(--muted)}
.section{padding:80px 0}
.panel{background:var(--panel); border:1px solid var(--border); border-radius:18px; box-shadow:0 10px 40px rgba(0,0,0,.35)}
.divider{height:1px; background:linear-gradient(90deg, transparent, var(--border), transparent)}
.btn-brand{background:linear-gradient(90deg, var(--brand-2), var(--brand)); color:#021024; font-weight:700; border:none; border-radius:999px; padding:.75rem 1.25rem; transition:transform .2s, box-shadow .2s, opacity .2s}
.btn-brand:hover{transform:translateY(-2px); box-shadow:0 12px 24px rgba(0,0,0,.35); opacity:.95}
.btn-ghost{background:transparent; color:#e2e8f0; border:1px solid var(--border); border-radius:999px; padding:.75rem 1.25rem; font-weight:700}
.btn-ghost:hover{border-color:var(--brand); color:var(--brand)}
.badge-skill{background:rgba(148,163,184,.18); color:#cbd5e1; border:1px solid var(--border); border-radius:999px; padding:.5rem .9rem; display:inline-flex; align-items:center; gap:.45rem; font-weight:700}
.card.project-card{background:rgba(255,255,255,.04); border:1px solid var(--border)}
.card.project-card .card-img-top{object-fit:cover;height:220px}
.card.project-card:hover{transform:translateY(-4px); transition:.2s; box-shadow:0 16px 36px rgba(0,0,0,.4)}
footer{background:rgba(0,0,0,.4); border-top:1px solid var(--border); color:#cbd5e1}
footer a{color:#e2e8f0} footer a:hover{color:var(--brand)}
.social a{display:inline-flex;align-items:center;justify-content:center;width:44px;height:44px;border-radius:999px;border:1px solid var(--border);transition:all .2s}
.social a:hover{transform:translateY(-3px);border-color:var(--brand);box-shadow:0 10px 20px rgba(56,189,248,.25)}
</style>
