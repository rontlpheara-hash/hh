<!doctype html>
<html lang="km">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'គ្រប់គ្រងស្តុក') | {{ config('app.name', 'ហាង') }}</title>
    <style>
        :root{font-family:Inter,"Noto Sans Khmer",system-ui,-apple-system,"Segoe UI",sans-serif;color:#172033;background:#f5f7fc;font-synthesis:none}
        *{box-sizing:border-box}body{margin:0}a{color:#4b55c5;text-decoration:none}a:hover{text-decoration:underline}
        .shell{min-height:100vh;display:grid;grid-template-columns:258px minmax(0,1fr)}.sidebar{background:linear-gradient(165deg,#172554 0%,#26377a 68%,#49348b 100%);color:#e4eaff;padding:25px 17px;box-shadow:7px 0 30px #18264a12}
        .brand{font-size:20px;font-weight:850;letter-spacing:-.3px;color:#fff;padding:5px 13px 25px}.brand-sub{display:block;margin-top:5px;font-size:11px;letter-spacing:.5px;color:#b9c7ff;font-weight:550}
        .nav{display:grid;gap:5px}.nav-section{margin:18px 12px 6px;color:#aebcf0;font-size:10px;font-weight:800;letter-spacing:1.2px;text-transform:uppercase}
        .nav a,.nav button{display:block;width:100%;border:0;background:transparent;color:#dbe5ff;text-align:left;padding:10px 12px;border-radius:10px;font:inherit;font-size:13px;cursor:pointer;transition:background .15s,transform .15s}
        .nav a:hover,.nav button:hover,.nav a.active{background:#ffffff1a;color:white;text-decoration:none}.nav a.active{box-shadow:inset 3px 0 #91a5ff}
        .nav .logout{border-top:1px solid #ffffff25;margin-top:20px;padding-top:14px}
        main{min-width:0;padding:32px clamp(18px,3vw,44px)}.top{display:flex;justify-content:space-between;align-items:center;gap:14px;margin-bottom:25px}
        h1{font-size:25px;letter-spacing:-.5px;margin:0 0 5px}h2{font-size:17px;margin:0 0 15px}.muted{color:#73809a;font-size:13px}
        .card{background:#fff;border:1px solid #e8ebf3;border-radius:16px;padding:22px;margin-bottom:20px;box-shadow:0 8px 26px #1b2b4d08}
        .stats{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:16px;margin-bottom:20px}.stats-four{grid-template-columns:repeat(4,minmax(0,1fr))}
        .stat{background:linear-gradient(145deg,#fff,#fbfcff);border:1px solid #e8ebf3;border-radius:15px;padding:20px;box-shadow:0 6px 20px #1b2b4d07}
        .stat strong{display:block;font-size:29px;letter-spacing:-.6px;margin:8px 0}.stat .stat-icon{display:inline-grid;place-items:center;width:34px;height:34px;border-radius:10px;background:#eef0ff;color:#4b55c5}
        .row{display:flex;gap:12px;align-items:center;flex-wrap:wrap}.spread{justify-content:space-between}
        .btn{display:inline-flex;align-items:center;justify-content:center;gap:6px;border:0;border-radius:9px;background:linear-gradient(135deg,#5965dc,#7548c8);color:white;padding:10px 14px;font:inherit;font-size:13px;font-weight:700;cursor:pointer;box-shadow:0 4px 10px #5965dc1c;transition:transform .15s,filter .15s}
        .btn:hover{filter:brightness(.96);transform:translateY(-1px);color:white;text-decoration:none}.btn:disabled{opacity:.55;cursor:not-allowed;transform:none}.btn.secondary{background:#eef0ff;color:#444db4;box-shadow:none}.btn.danger{background:#fff0f0;color:#a52a35;box-shadow:none}
        input,select,textarea{width:100%;border:1px solid #dce1ed;border-radius:9px;padding:10px 12px;font:inherit;font-size:14px;background:#fff;color:#172033}
        input:focus,select:focus,textarea:focus{outline:3px solid #5965dc20;border-color:#7c85e7}
        .field{display:grid;gap:6px;margin-bottom:15px}.field label{font-weight:700;font-size:13px}.form-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:14px}
        .table-wrap{overflow-x:auto;border-radius:10px}table{width:100%;border-collapse:collapse;font-size:13px}th,td{text-align:left;padding:13px 11px;border-bottom:1px solid #edf0f6;vertical-align:top}th{font-size:11px;color:#77819a;font-weight:800;white-space:nowrap;text-transform:uppercase;letter-spacing:.3px}tbody tr:hover{background:#fafbff}
        .badge{display:inline-block;border-radius:20px;padding:5px 10px;background:#e8f7ef;color:#187345;font-size:11px;font-weight:800}.badge.low{background:#fff2dc;color:#945b00}
        .alert{padding:13px 16px;border-radius:11px;margin-bottom:16px;font-size:14px}.alert.success{background:#e9f8ef;color:#17663f;border:1px solid #ccebd8}.alert.error{background:#fff0f0;color:#a52a35;border:1px solid #f4d0d4}
        .inline-form{display:grid;grid-template-columns:95px 75px minmax(120px,1fr) auto;gap:6px;min-width:410px}.inline-form input,.inline-form select{padding:8px;font-size:12px}
        .actions{display:flex;gap:8px;align-items:center;flex-wrap:wrap}.pagination{margin-top:16px}.pagination nav{display:flex;justify-content:space-between}
        .login-page{min-height:100vh;display:grid;place-items:center;padding:20px;background:radial-gradient(ellipse at top left,#e5e8ff,transparent 55%),#f5f7fc}.login-card{width:min(440px,100%);background:#fff;padding:34px;border-radius:20px;border:1px solid #e8ebf3;box-shadow:0 20px 60px #1b2b4d15}
        .line-stack{display:grid;gap:10px}.line-item{display:grid;grid-template-columns:minmax(220px,2fr) minmax(100px,.7fr) minmax(130px,1fr) auto;gap:12px;align-items:end}
        .line-item .field{margin:0}.card-lite{padding:14px;background:#fafbff;border:1px solid #e9edf6;border-radius:12px}.line-subtotal{font-weight:800;padding:11px 3px;white-space:nowrap}
        .total-box{margin-top:15px;padding:16px 18px;background:#f3f4ff;border-radius:12px;font-weight:700}.total-box strong{font-size:23px;color:#4b55c5}
        .pos-grid{display:grid;grid-template-columns:minmax(0,1.65fr) minmax(290px,.85fr);gap:18px;align-items:start}.checkout{position:sticky;top:20px}
        .amount-block{display:flex;justify-content:space-between;align-items:baseline;gap:12px;padding:14px 0;border-bottom:1px solid #edf0f6}.amount-block strong{font-size:20px}.amount-block.change{color:#187345;border-bottom:0}
        @media(max-width:1100px){.pos-grid{grid-template-columns:1fr}.checkout{position:static}.stats-four{grid-template-columns:repeat(2,minmax(0,1fr))}}
        @media(max-width:850px){.shell{grid-template-columns:1fr}.sidebar{padding:14px}.brand{padding:5px 10px 12px}.brand-sub{display:inline;margin-left:8px}.nav{grid-template-columns:repeat(3,minmax(0,1fr));gap:4px}.nav-section{display:none}.nav a,.nav button{padding:9px 8px;font-size:12px}.nav .logout{grid-column:span 3;margin:0;padding:0;border:0}main{padding:22px 16px}}
        @media(max-width:560px){.stats,.stats-four,.form-grid{grid-template-columns:1fr}.top{align-items:flex-start;gap:12px;flex-direction:column}.nav{grid-template-columns:repeat(2,minmax(0,1fr))}.nav .logout{grid-column:span 2}.card{padding:15px}.line-item{grid-template-columns:1fr 100px}.line-item .line-subtotal{padding:0}.line-item .remove-line{justify-self:end}}
        @media(prefers-reduced-motion:reduce){*,*::before,*::after{transition:none!important;scroll-behavior:auto!important}}
    </style>
</head>
<body>
@yield('body')
@hasSection('content')
    @yield('content')
    </main>
</div>
@endif
</body>
</html>
