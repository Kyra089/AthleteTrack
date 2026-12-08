<!DOCTYPE html>
<!-- saved from url=(0051)file:///C:/xampp/htdocs/athletetrack/index.php.html -->
<html lang="ms"><head><meta http-equiv="Content-Type" content="text/html; charset=UTF-8">

<meta name="viewport" content="width=device-width,initial-scale=1">
<title>AthleteTrack</title>
<link rel="icon" type="image/svg+xml" href="logo.svg">
<link rel="preconnect" href="https://fonts.googleapis.com/">
<link href="./index_files/css2" rel="stylesheet">
<link href="fonts/fonts.css" rel="stylesheet">
<style>
*{box-sizing:border-box;margin:0;padding:0;}
:root{
  --pri:#E8871E;--pri-d:#BF6E12;--pri-l:#FDF0DF;--pri-l2:#FBDFB8;
  --ink:#0F1B2B;--steel:#1C2E45;--steel-2:#2A4162;
  --bg:#F5F6F8;--surface:#FFFFFF;--border:#E5E7EB;--border-d:#D1D5DB;
  --tx:#0F1B2B;--tx2:#64748B;--tx3:#9CA3AF;
  --gn:#15803D;--gn-l:#DCFCE7;--gn-d:#166534;
  --am:#B45309;--am-l:#FEF3C7;--am-d:#92400E;
  --rd:#DC2626;--rd-l:#FEE2E2;--rd-d:#991B1B;
  --blue:#1D4ED8;--blue-l:#DBEAFE;
  --radius:10px;--radius-sm:7px;--radius-lg:16px;
  --shadow:0 1px 2px rgba(15,27,43,.06);
  --shadow-md:0 1px 0 rgba(15,27,43,.04),0 6px 20px rgba(15,27,43,.07);
  --shadow-lg:0 20px 45px rgba(15,27,43,.16);
  --font-display:'Barlow Condensed','Barlow',sans-serif;
  --font-mono:'IBM Plex Mono',monospace;
}
body{font-family:'Barlow',system-ui,-apple-system,'Segoe UI',sans-serif;background:var(--bg);color:var(--tx);font-size:13.5px;line-height:1.5;}
.page{display:none;min-height:100vh;flex-direction:column;}
.page.active{display:flex;}
h1,h2,.logo,.pg-title,.auth-h,.modal-title,.metric-val,.card-title,.stat-tile-val,.profile-name{font-family:var(--font-display);}
.font-mono-num{font-family:var(--font-mono);}
.bar-val{font-family:var(--font-display);}

/* ── Topbar ── */
.topbar{display:flex;align-items:center;justify-content:space-between;padding:0 28px;height:56px;background:var(--surface);border-bottom:1px solid var(--border);flex-shrink:0;position:sticky;top:0;z-index:100;}
.logo{display:flex;align-items:center;gap:10px;font-size:15px;font-weight:600;color:var(--tx);}
.logo-mark{width:30px;height:30px;border-radius:8px;background:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'%3E%3Cdefs%3E%3ClinearGradient id='g' x1='0' y1='0' x2='1' y2='1'%3E%3Cstop offset='0' stop-color='%23F7A43C'/%3E%3Cstop offset='1' stop-color='%23D2560B'/%3E%3C/linearGradient%3E%3CclipPath id='c'%3E%3Crect width='32' height='32' rx='8'/%3E%3C/clipPath%3E%3C/defs%3E%3Cg clip-path='url(%23c)'%3E%3Crect width='32' height='32' fill='url(%23g)'/%3E%3Cpath d='M-2 28.5C7 23 25 23 34 28.5' stroke='%23fff' stroke-opacity='.35' stroke-width='1.5' fill='none'/%3E%3Cpath d='M-2 32.5C7 27 25 27 34 32.5' stroke='%23fff' stroke-opacity='.2' stroke-width='1.5' fill='none'/%3E%3C/g%3E%3Cg stroke='%23fff' stroke-linecap='round' stroke-linejoin='round' fill='none'%3E%3Cpath d='M4.5 11.5h4.5M3.5 15h3.5M5 18.5h3' stroke-opacity='.7' stroke-width='1.5'/%3E%3Cg stroke-width='2.4'%3E%3Cpath d='M18.6 10.2 15.6 16.4'/%3E%3Cpath d='M18.2 11.2 21.4 13.6 24 12.4'/%3E%3Cpath d='M17.6 11.6 13.6 12.2 11.8 10.2'/%3E%3Cpath d='M15.6 16.4 19.6 18.8 18.6 23.4'/%3E%3Cpath d='M15.6 16.4 13.2 20.4 9.4 21.4'/%3E%3C/g%3E%3C/g%3E%3Ccircle cx='20.4' cy='6.6' r='2.5' fill='%23fff'/%3E%3C/svg%3E") center/contain no-repeat;flex-shrink:0;}

/* ── Buttons ── */
.btn{display:inline-flex;align-items:center;justify-content:center;gap:6px;font-size:13px;font-weight:500;padding:9px 16px;border-radius:var(--radius-sm);cursor:pointer;border:1.5px solid transparent;font-family:inherit;transition:background .12s,border-color .12s,color .12s;white-space:nowrap;}
.btn-primary{background:var(--pri);color:#fff;border-color:var(--pri);}
.btn-primary:hover{background:var(--pri-d);border-color:var(--pri-d);}
.btn-outline{background:var(--surface);color:var(--tx);border-color:var(--border-d);}
.btn-outline:hover{background:var(--bg);border-color:var(--tx3);}
.btn-danger{background:var(--rd);color:#fff;border-color:var(--rd);}
.btn-dark{background:var(--tx);color:#fff;border-color:var(--tx);}
.btn-ghost{background:transparent;color:var(--tx2);border-color:transparent;}
.btn-ghost:hover{background:var(--bg);}
.btn-sm{padding:6px 12px;font-size:12px;}
.btn-block{width:100%;}
.btn-lg{padding:12px 22px;font-size:14px;}

/* ── Inputs ── */
.fg{margin-bottom:14px;}
.fg label{display:block;font-size:12px;font-weight:500;color:var(--tx2);margin-bottom:5px;}
.fg .req{color:var(--rd);margin-left:2px;}
.inp{width:100%;border:1.5px solid var(--border);background:var(--surface);border-radius:var(--radius-sm);padding:9px 12px;font-size:13.5px;color:var(--tx);font-family:inherit;outline:none;transition:border-color .12s;}
.inp:focus{border-color:var(--pri);}
select.inp{cursor:pointer;}
.inp-with-btn{display:flex;gap:8px;}
.inp-with-btn .inp{flex:1;}
.pass-wrap{position:relative;}
.pass-wrap .inp{padding-right:40px;}
.pass-toggle{position:absolute;right:6px;top:50%;transform:translateY(-50%);background:none;border:0;padding:6px;color:var(--tx3);cursor:pointer;display:flex;}
.pass-toggle:hover,.pass-toggle.on{color:var(--tx);}

/* ── Cards ── */
.card{background:var(--surface);border-radius:var(--radius);border:1px solid var(--border);box-shadow:var(--shadow);}
.card-body{padding:18px 20px;}
.card-title{font-size:13.5px;font-weight:600;color:var(--tx);margin-bottom:14px;}

/* ── Sidebar ── */
.app-body{display:flex;flex:1;overflow:hidden;}
.sidebar{width:220px;flex-shrink:0;background:linear-gradient(180deg,var(--ink),var(--steel));border-right:1px solid rgba(255,255,255,.06);display:flex;flex-direction:column;}
.sidebar-nav{flex:1;padding:8px 0;}
.nav-item{padding:10px 20px;font-size:13.5px;color:rgba(255,255,255,.62);cursor:pointer;display:flex;align-items:center;gap:10px;border-right:3px solid transparent;transition:background .12s,color .12s;}
.nav-item:hover{background:rgba(255,255,255,.06);color:#fff;}
.nav-item.active{background:rgba(232,135,30,.16);color:var(--pri-l2);font-weight:600;border-right-color:var(--pri);}
.sidebar-user{padding:14px 18px;border-top:1px solid rgba(255,255,255,.08);display:flex;align-items:center;gap:10px;}
.sidebar-user .av{width:32px;height:32px;border-radius:50%;background:var(--pri);color:#fff;display:flex;align-items:center;justify-content:center;font-size:11px;font-weight:700;flex-shrink:0;font-family:var(--font-mono);}
.sidebar-user b{font-size:13px;color:#fff;display:block;}
.sidebar-user span{font-size:11.5px;color:rgba(255,255,255,.45);}

/* ── Content ── */
.content{flex:1;padding:24px 28px;overflow-y:auto;}
.pg-title{font-size:18px;font-weight:700;color:var(--tx);margin-bottom:2px;}
.pg-sub{font-size:12.5px;color:var(--tx2);margin-bottom:20px;}
.pg-hd{display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:18px;}
.pg-hd .left .pg-title{margin-bottom:2px;}
.pg-hd .left .pg-sub{margin-bottom:0;}

/* ── Badges ── */
.badge{display:inline-flex;align-items:center;gap:4px;font-size:11px;font-weight:600;padding:3px 9px;border-radius:20px;letter-spacing:.1px;}
.badge-success{background:var(--gn-l);color:var(--gn-d);}
.badge-warning{background:var(--am-l);color:var(--am-d);}
.badge-danger{background:var(--rd-l);color:var(--rd-d);}
.badge-info{background:var(--blue-l);color:var(--blue);}
.badge-default{background:var(--bg);color:var(--tx2);border:1px solid var(--border);}
.badge-primary{background:var(--pri-l);color:var(--pri-d);}

/* ── Table ── */
.tbl-wrap{overflow:hidden;border-radius:var(--radius-lg);border:1px solid var(--border);background:var(--surface);box-shadow:var(--shadow-md);}
table{width:100%;border-collapse:collapse;font-size:13px;}
thead{background:var(--bg);}
th{padding:12px 14px;text-align:left;font-size:10.5px;font-weight:600;color:var(--tx2);letter-spacing:.05em;text-transform:uppercase;border-bottom:1px solid var(--border);}
td{padding:12px 14px;border-bottom:1px solid var(--border);vertical-align:middle;}
tbody tr:last-child td{border-bottom:none;}
tbody tr{transition:background .12s ease;}
tbody tr:hover{background:rgba(232,135,30,.045);}
.ic-btn{width:30px;height:30px;border-radius:6px;border:1px solid var(--border);background:var(--surface);cursor:pointer;display:inline-flex;align-items:center;justify-content:center;font-size:14px;vertical-align:middle;margin-left:4px;transition:background .1s;}
.ic-btn:hover{background:var(--bg);}

/* ── Metrics ── */
.metrics{display:grid;grid-template-columns:repeat(4,1fr);gap:14px;margin-bottom:20px;}
.metric{position:relative;background:var(--surface);border:1px solid var(--border);border-radius:var(--radius-lg);padding:18px 20px;box-shadow:var(--shadow-md);overflow:hidden;transition:box-shadow .18s ease,transform .18s ease;}
.metric::before{content:"";position:absolute;inset:0 0 auto 0;height:3px;background:linear-gradient(90deg,var(--pri),transparent);}
.metric-top{display:flex;align-items:center;justify-content:space-between;margin-bottom:10px;}
.metric-label{font-size:12px;color:var(--tx2);font-weight:500;}
.metric-ic{width:34px;height:34px;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:16px;}
.metric-val{font-size:27px;font-weight:700;color:var(--tx);line-height:1;}
.metric-note{font-size:11.5px;color:var(--tx3);margin-top:4px;}
.card{transition:box-shadow .18s ease;}
.card:hover,.metric:hover{box-shadow:var(--shadow-lg);}

/* ── Auth ── */
.auth-layout{display:flex;flex:1;min-height:calc(100vh - 56px);width:100%;}
.auth-form{flex:1;padding:48px 52px;display:flex;flex-direction:column;justify-content:center;}
.auth-form>*{width:100%;max-width:460px;margin-left:auto;margin-right:auto;}
.auth-panel{width:380px;flex-shrink:0;background:var(--pri);color:#fff;display:flex;flex-direction:column;align-items:center;justify-content:center;padding:40px;text-align:center;}
.auth-panel-ic{width:60px;height:60px;border-radius:14px;background:rgba(255,255,255,.18);margin:0 auto 20px;display:flex;align-items:center;justify-content:center;}
.auth-panel-ic::after{content:'';width:40px;height:40px;background:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'%3E%3Cg stroke='%23fff' stroke-linecap='round' stroke-linejoin='round' fill='none'%3E%3Cpath d='M4.5 11.5h4.5M3.5 15h3.5M5 18.5h3' stroke-opacity='.7' stroke-width='1.5'/%3E%3Cg stroke-width='2.4'%3E%3Cpath d='M18.6 10.2 15.6 16.4'/%3E%3Cpath d='M18.2 11.2 21.4 13.6 24 12.4'/%3E%3Cpath d='M17.6 11.6 13.6 12.2 11.8 10.2'/%3E%3Cpath d='M15.6 16.4 19.6 18.8 18.6 23.4'/%3E%3Cpath d='M15.6 16.4 13.2 20.4 9.4 21.4'/%3E%3C/g%3E%3C/g%3E%3Ccircle cx='20.4' cy='6.6' r='2.5' fill='%23fff'/%3E%3C/svg%3E") center/contain no-repeat;display:block;}
.auth-panel h2{font-size:22px;font-weight:700;margin-bottom:8px;}
.auth-panel p{font-size:13px;opacity:.85;line-height:1.65;}
.auth-h{font-size:20px;font-weight:700;margin-bottom:4px;}
.auth-sub{font-size:13px;color:var(--tx2);margin-bottom:24px;}
.back-link{display:inline-flex;align-items:center;gap:5px;font-size:13px;color:var(--tx2);cursor:pointer;margin-bottom:20px;}
.back-link:hover{color:var(--pri);}

/* ── Segment ── */
.seg{display:flex;background:var(--bg);border:1.5px solid var(--border);border-radius:var(--radius-sm);padding:3px;gap:3px;margin-bottom:18px;}
.seg-btn{flex:1;text-align:center;padding:8px;border-radius:5px;cursor:pointer;font-size:13px;font-weight:500;color:var(--tx2);transition:.12s;}
.seg-btn.on{background:var(--surface);color:var(--pri-d);box-shadow:0 1px 3px rgba(0,0,0,.1);}

/* ── Steps ── */
.steps{display:flex;align-items:center;margin-bottom:24px;}
.step-wrap{display:flex;align-items:center;flex:1;}
.step-wrap:last-child{flex:none;}
.step-dot{width:26px;height:26px;border-radius:50%;border:2px solid var(--border);background:var(--surface);display:flex;align-items:center;justify-content:center;font-size:11px;font-weight:600;color:var(--tx3);flex-shrink:0;}
.step-dot.done{background:var(--pri);border-color:var(--pri);color:#fff;}
.step-dot.active{border-color:var(--pri);color:var(--pri);}
.step-lbl{font-size:11px;color:var(--tx3);margin-top:4px;text-align:center;}
.step-inner{display:flex;flex-direction:column;align-items:center;}
.step-line{flex:1;height:2px;background:var(--border);margin:0 4px;margin-bottom:18px;}
.step-line.done{background:var(--pri);}

/* ── Invoice ── */
.inv-card{border:1px solid var(--border);border-radius:var(--radius-lg);overflow:hidden;box-shadow:var(--shadow-md);}
.inv-head{background:linear-gradient(135deg,var(--ink),var(--steel-2));padding:16px 18px;display:flex;justify-content:space-between;align-items:center;color:#fff;}
.inv-head .no{font-size:11px;opacity:.65;margin-bottom:3px;font-family:var(--font-mono);letter-spacing:.03em;}
.inv-head .num{font-size:15px;font-weight:700;font-family:var(--font-mono);color:var(--pri-l2);}
.inv-row{display:flex;justify-content:space-between;align-items:center;padding:10px 18px;border-bottom:1px solid var(--border);}
.inv-row:last-child{border-bottom:none;}
.inv-row .k{font-size:13px;color:var(--tx2);}
.inv-row .v{font-size:13px;font-weight:500;}
.inv-total{display:flex;justify-content:space-between;align-items:center;padding:14px 18px;background:var(--pri-l);border-top:1px solid var(--pri-l2);}
.inv-total .tl{font-size:12.5px;color:var(--tx2);}
.inv-total .tv{font-size:22px;font-weight:700;color:var(--pri-d);font-family:var(--font-display);}

/* ── Upload Zone ── */
.upload-zone{border:2px dashed var(--pri-l2);border-radius:var(--radius);padding:24px;text-align:center;background:var(--pri-l);cursor:pointer;}
.upload-zone:hover{border-color:var(--pri);}
.upload-zone .icon{margin-bottom:6px;color:var(--pri);display:flex;justify-content:center;}
.upload-zone p{font-size:13px;font-weight:500;color:var(--pri-d);}
.upload-zone small{font-size:12px;color:var(--tx3);}

/* ── Profile ── */
.profile-hd{display:flex;align-items:center;gap:18px;padding-bottom:20px;border-bottom:1px solid var(--border);margin-bottom:20px;}
.profile-av{width:68px;height:68px;border-radius:50%;background:var(--pri-l);color:var(--pri-d);display:flex;align-items:center;justify-content:center;font-size:24px;font-weight:700;}
.profile-name{font-size:18px;font-weight:700;}
.info-grid{display:grid;grid-template-columns:1fr 1fr;gap:0;}
.info-row{display:flex;flex-direction:column;padding:12px 0;border-bottom:1px solid var(--border);}
.info-row:nth-child(odd){padding-right:24px;}
.info-row:nth-child(even){padding-left:24px;border-left:1px solid var(--border);}
.info-label{font-size:11.5px;color:var(--tx3);font-weight:500;text-transform:uppercase;letter-spacing:.3px;margin-bottom:4px;}
.info-val{font-size:13.5px;color:var(--tx);font-weight:500;}

/* ── Pakej Cards ── */
.pkg-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:16px;}
.pkg-card{border:1.5px solid var(--border);border-radius:var(--radius);overflow:hidden;background:var(--surface);}
.pkg-card.mine{border-color:var(--pri);}
.pkg-banner{aspect-ratio:1131/1600;display:flex;align-items:center;justify-content:center;padding:16px;text-align:center;background-color:var(--ink);}
.pkg-banner p{font-size:13px;font-weight:700;color:#fff;line-height:1.4;}
.pkg-info{padding:16px;}
.pkg-name{font-size:14px;font-weight:600;margin-bottom:3px;}
.pkg-detail{font-size:12px;color:var(--tx2);margin-bottom:10px;}
.pkg-price{font-size:18px;font-weight:700;color:var(--pri);}
.pkg-price small{font-size:12px;font-weight:400;color:var(--tx2);}

/* ── Chart (CSS bars) ── */
.bar-chart{display:flex;align-items:flex-end;gap:10px;height:130px;padding:8px 4px 0;border-bottom:1px solid var(--border);}
.bar-col{flex:1;display:flex;flex-direction:column;align-items:center;gap:6px;}
.bar-col .bar{width:100%;max-width:38px;background:linear-gradient(180deg,var(--pri),var(--pri-d));border-radius:6px 6px 0 0;transition:opacity .15s ease,transform .15s ease;}
.bar-col:hover .bar{opacity:.85;transform:scaleY(1.01);}
.bar-col .bar-lbl{font-size:10.5px;color:var(--tx3);text-align:center;line-height:1.4;}
.bar-col .bar-val{font-size:10.5px;color:var(--tx);font-weight:600;}

/* ── Diverging Bar Chart (Acara vs % Perubahan) ── */
/* Cadangan acara (AI) */
.ca-utama{border-left:6px solid var(--pri);background:var(--pri-l);padding:12px 16px;margin-bottom:12px;}
.ca-utama.neutral{border-left-color:var(--border-d);background:var(--bg);}
.ca-utama small{display:block;font-size:12.5px;color:var(--tx2);}
.ca-utama b{display:block;font-family:var(--font-display);font-style:italic;font-weight:900;font-size:26px;line-height:1.15;text-transform:uppercase;}
.ca-skrol{overflow-x:auto;}
.ca-skrol table{min-width:560px;}
.ca-bar{display:flex;align-items:center;gap:10px;white-space:nowrap;}
.ca-bar .prog-wrap{flex:1;min-width:80px;}
.ca-nota{font-size:12.5px;color:var(--tx2);margin-top:10px;}
.gt-grid{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:14px;}
.gt{border:1px solid var(--border);border-radius:4px;padding:10px 10px 4px;min-width:0;break-inside:avoid;}
.gt-hd{display:flex;justify-content:space-between;gap:8px;font-size:13px;font-weight:600;}
.gt svg{display:block;width:100%;height:auto;}
.gt-kosong{padding:50px 0;text-align:center;font-size:13px;color:var(--tx3);}
.gt-nota{font-size:12.5px;color:var(--tx2);margin-top:10px;}
.rp .gt-grid{grid-template-columns:1fr 1fr;gap:10px;}
.rp td{font-size:11.5px;}
.rp .gt-nota{font-size:10px;margin-top:8px;}

/* ── Progress Bar ── */
.prog-wrap{height:6px;background:var(--border);border-radius:6px;overflow:hidden;margin:6px 0;}
.prog{height:100%;border-radius:6px;background:var(--gn);transition:width .3s ease;}
.prog.warn{background:var(--am);}
.prog.danger{background:var(--rd);}

/* ── Tick ── */
.tick{width:30px;height:30px;border-radius:7px;border:1.5px solid var(--border);background:var(--surface);cursor:pointer;display:inline-flex;align-items:center;justify-content:center;font-size:14px;font-weight:700;transition:.12s;}
.tick.hadir{background:var(--gn);border-color:var(--gn);color:#fff;}
.tick.tidak{background:var(--rd);border-color:var(--rd);color:#fff;}
.tick2{width:27px;height:27px;border-radius:50%;border:none;cursor:pointer;display:inline-flex;align-items:center;justify-content:center;font-size:13px;font-weight:700;color:#fff;transition:.12s;margin:0 3px;opacity:.3;}
.tick2:hover{opacity:.65;}
.tick2.on{opacity:1;}
.tick2.on:hover{opacity:1;}
.tick2.hadir-btn{background:var(--gn);}
.tick2.tidak-btn{background:var(--rd);}

/* ── Modal ── */
.modal-bg{position:fixed;inset:0;background:rgba(0,0,0,.4);z-index:500;display:none;align-items:center;justify-content:center;padding:20px;}
.modal-bg.open{display:flex;}
.modal{background:var(--surface);border-radius:var(--radius-lg);width:100%;max-width:480px;box-shadow:var(--shadow-lg);max-height:90vh;display:flex;flex-direction:column;}
.modal-hd{padding:20px 22px 16px;border-bottom:1px solid var(--border);display:flex;align-items:flex-start;justify-content:space-between;flex-shrink:0;}
.modal-title{font-size:15px;font-weight:700;}
.modal-sub{font-size:12px;color:var(--tx2);margin-top:2px;}
.modal-close{background:none;border:none;font-size:18px;cursor:pointer;color:var(--tx3);padding:0 0 0 10px;line-height:1;}
.modal-close:hover{color:var(--tx);}
.modal-body{padding:20px 22px;overflow-y:auto;flex:1;}
.modal-ft{padding:14px 22px;border-top:1px solid var(--border);display:flex;gap:10px;justify-content:flex-end;flex-shrink:0;}

/* ── Grid ── */
.g2{display:grid;grid-template-columns:1fr 1fr;gap:12px;}
.g3{display:grid;grid-template-columns:1fr 1fr 1fr;gap:12px;}
.gap-row{display:flex;gap:10px;align-items:center;flex-wrap:wrap;}

/* ── Misc ── */
.divider{border:0;border-top:1px solid var(--border);margin:16px 0;}
.notif-bar{background:var(--am-l);border:1px solid #FDE68A;border-radius:var(--radius-sm);padding:10px 14px;font-size:12.5px;color:var(--am-d);margin-bottom:16px;}
.search-row{display:flex;gap:10px;align-items:center;margin-bottom:16px;}
.search-row .inp{max-width:220px;}
.empty{text-align:center;padding:40px;color:var(--tx3);}
a.link{color:var(--pri);cursor:pointer;text-decoration:underline;}

/* ── Toast ── */
#toast{position:fixed;bottom:24px;left:50%;transform:translateX(-50%) translateY(30px);background:var(--tx);color:#fff;padding:12px 20px;border-radius:var(--radius);font-size:13px;font-weight:500;opacity:0;transition:.25s;pointer-events:none;z-index:9999;box-shadow:var(--shadow-lg);}
#toast.show{opacity:1;transform:translateX(-50%) translateY(0);}

/* ── Landing Hero ── */
.hero{background:linear-gradient(160deg,#0f1e14 0%,#1a3a1e 40%,#2d1a0a 100%);min-height:340px;display:flex;align-items:center;justify-content:center;position:relative;overflow:hidden;}
.hero-content{position:relative;text-align:center;color:#fff;padding:40px 20px;}
.hero-tag{display:inline-block;background:rgba(234,106,26,.3);border:1px solid rgba(234,106,26,.5);border-radius:20px;padding:4px 14px;font-size:12px;font-weight:500;margin-bottom:16px;}
.hero h1{font-size:36px;font-weight:800;margin-bottom:10px;letter-spacing:-.5px;}
.hero p{font-size:14px;opacity:.8;margin-bottom:24px;}
.hero-btns{display:flex;gap:10px;justify-content:center;}
.hero-btn-pri{background:var(--pri);color:#fff;border:none;padding:12px 24px;border-radius:var(--radius-sm);font-size:14px;font-weight:600;cursor:pointer;}
.hero-btn-sec{background:transparent;color:#fff;border:1.5px solid rgba(255,255,255,.4);padding:12px 24px;border-radius:var(--radius-sm);font-size:14px;font-weight:600;cursor:pointer;}
.landing-section{padding:32px 40px;}
.section-title{font-size:16px;font-weight:700;margin-bottom:6px;}
.section-sub{font-size:13px;color:var(--tx2);margin-bottom:20px;}
.feat-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:14px;}
.feat-card{background:var(--surface);border:1px solid var(--border);border-radius:var(--radius);padding:18px;}
.feat-icon{width:38px;height:38px;border-radius:9px;background:var(--pri-l);color:var(--pri-d);display:flex;align-items:center;justify-content:center;font-size:18px;margin-bottom:12px;}
.feat-title{font-size:13.5px;font-weight:600;margin-bottom:4px;}
.feat-desc{font-size:12.5px;color:var(--tx2);line-height:1.55;}
.footer{background:var(--tx);color:#9CA3AF;padding:20px 40px;font-size:12px;display:flex;justify-content:center;align-items:center;margin-top:auto;}

/* ── Global polish ── */
button{transition:background-color .12s ease,border-color .12s ease,color .12s ease,transform .1s ease,box-shadow .12s ease;}
.btn:active,.ic-btn:active{transform:translateY(1px);}
.btn-primary{box-shadow:0 1px 2px rgba(232,135,30,.35);}
.pkg-card{transition:box-shadow .18s ease,transform .18s ease;}
.pkg-card:hover{box-shadow:var(--shadow-lg);transform:translateY(-2px);}
::-webkit-scrollbar{width:8px;height:8px;}
::-webkit-scrollbar-thumb{background:#c7ccd4;border-radius:8px;}
.fg.locked label{color:var(--tx3);}
.fg.locked .inp{background:var(--bg);color:var(--tx2);cursor:not-allowed;border-color:var(--border);}
.fg.locked small{display:block;margin-top:5px;font-size:11px;color:var(--tx3);}

/* ── Report Preview / Print ── */
.report-modal-card{background:var(--surface);border-radius:var(--radius-lg);overflow:hidden;box-shadow:var(--shadow-lg);max-width:720px;width:100%;max-height:92vh;display:flex;flex-direction:column;}
.report-banner{background:linear-gradient(135deg,var(--ink),var(--steel));color:#fff;padding:14px 22px;display:flex;align-items:center;justify-content:space-between;gap:12px;flex-shrink:0;}
.report-banner span{font-family:var(--font-mono);font-size:11px;letter-spacing:.05em;color:rgba(255,255,255,.65);}
.report-close{background:rgba(255,255,255,.12);border:none;color:#fff;width:28px;height:28px;border-radius:50%;cursor:pointer;font-size:12px;line-height:1;}
.report-close:hover{background:rgba(255,255,255,.22);}
.report-body{padding:28px 32px;overflow-y:auto;}
.report-letterhead{text-align:center;margin-bottom:14px;}
.report-letterhead h3{font-family:var(--font-display);font-size:15px;font-weight:700;letter-spacing:.02em;}
.report-letterhead p{font-size:11px;color:var(--tx2);margin-top:2px;}
.report-title{text-align:center;font-weight:700;font-size:14.5px;margin-bottom:2px;}
.report-sub{text-align:center;font-size:12px;color:var(--tx2);margin-bottom:14px;}
.report-meta{display:flex;justify-content:space-between;font-size:10.5px;color:var(--tx3);font-family:var(--font-mono);margin-bottom:14px;}
.report-ft{padding:14px 22px;border-top:1px solid var(--border);display:flex;gap:10px;flex-shrink:0;}
/* Laporan rasmi (pratonton & cetak A4) */
.report-modal-card{max-width:860px;}
.report-body{background:#E9E8E6;padding:22px;}
.rp{background:#fff;color:#22262C;max-width:794px;margin:0 auto;padding:30px 34px 26px;box-shadow:0 2px 14px rgba(0,0,0,.12);font-size:12px;line-height:1.5;}
.rp-hd{display:flex;align-items:center;gap:14px;padding-bottom:12px;border-bottom:3px solid #2B3038;}
.rp-hd img{width:52px;height:52px;flex-shrink:0;}
.rp-hd .org{flex:1;min-width:0;}
.rp-hd .org b{display:block;font-family:var(--font-display);font-style:italic;font-weight:900;font-size:21px;letter-spacing:.02em;text-transform:uppercase;line-height:1.05;}
.rp-hd .org span{display:block;font-size:10.5px;color:#4E535B;}
.rp-hd .cop{text-align:right;font-size:10px;color:#4E535B;}
.rp-hd .cop strong{display:inline-block;background:#FF5A1F;color:#fff;font-family:var(--font-display);font-style:italic;font-weight:800;font-size:11px;letter-spacing:.06em;padding:3px 12px;transform:skewX(-10deg);margin-bottom:4px;}
.rp-band{margin:14px 0;padding:12px 16px;background:linear-gradient(105deg,#FF5A1F 0 78%,#2B3038 78% 84%,#FF5A1F 84% 88%,#fff 88% 89%,#FF5A1F 89%);color:#fff;}
.rp-band h2{font-family:var(--font-display);font-style:italic;font-weight:900;font-size:24px;text-transform:uppercase;line-height:1.05;margin:0;}
.rp-band p{font-size:11.5px;margin:3px 0 0;opacity:.95;}
.rp-info{display:grid;grid-template-columns:repeat(auto-fit,minmax(150px,1fr));border:1px solid #CFCFD1;margin-bottom:6px;}
.rp-info div{padding:7px 10px;border-right:1px solid #E4E4E5;border-bottom:1px solid #E4E4E5;}
.rp-info small{display:block;font-size:9px;font-weight:700;letter-spacing:.06em;text-transform:uppercase;color:#8A8F97;}
.rp-info b{font-size:12px;font-weight:600;}
.rp-h{font-family:var(--font-display);font-style:italic;font-weight:800;font-size:14px;text-transform:uppercase;letter-spacing:.03em;margin:16px 0 8px;display:flex;align-items:center;gap:8px;}
.rp-h::before{content:'';width:14px;height:14px;background:#FF5A1F;transform:skewX(-14deg);}
.rp-stats{display:grid;grid-template-columns:repeat(4,1fr);gap:8px;}
.rp-stat{border:1px solid #E4E4E5;border-left:5px solid #FF5A1F;padding:8px 10px;}
.rp-stat small{display:block;font-size:9px;font-weight:700;letter-spacing:.06em;text-transform:uppercase;color:#8A8F97;}
.rp-stat b{font-family:var(--font-display);font-style:italic;font-weight:900;font-size:26px;line-height:1.1;}
.rp table{width:100%;border-collapse:collapse;font-size:11.5px;}
.rp th{background:#2B3038;color:#fff;font-size:9.5px;letter-spacing:.06em;text-transform:uppercase;text-align:left;padding:7px 8px;}
.rp td{padding:6px 8px;border-bottom:1px solid #E4E4E5;vertical-align:middle;}
.rp tr:nth-child(even) td{background:#FAF9F8;}
.rp th.c,.rp td.c,.rp .c{text-align:center;}
.rp .bar{height:7px;background:#EDEDEE;min-width:60px;}
.rp .bar i{display:block;height:100%;}
.rp .tag{display:inline-block;font-size:9.5px;font-weight:700;padding:1px 8px;border-radius:2px;white-space:nowrap;}
.rp .t-gn{background:#DDF5E7;color:#137A43;}
.rp .t-am{background:#FFEFE8;color:#B4400E;}
.rp .t-rd{background:#FDE3E1;color:#B4231B;}
.rp .t-gr{background:#EDEDEE;color:#4E535B;}
.rp-ulasan{border:1px dashed #CFCFD1;background:#FAF9F8;padding:9px 12px;margin-top:12px;font-size:11.5px;}
.rp-ulasan>b:first-child{font-family:var(--font-display);font-style:italic;text-transform:uppercase;letter-spacing:.03em;margin-right:6px;}
.rp-legend{font-size:10px;color:#4E535B;margin-top:8px;display:flex;gap:14px;flex-wrap:wrap;align-items:center;}
.rp-sign{display:grid;grid-template-columns:1fr 1fr;gap:40px;margin-top:30px;font-size:11px;}
.rp-sign .ln{border-top:1px solid #22262C;margin-top:40px;padding-top:4px;}
.rp-ft{margin-top:22px;padding-top:8px;border-top:1px solid #E4E4E5;display:flex;justify-content:space-between;gap:10px;font-size:9.5px;color:#8A8F97;}
@media screen and (max-width:760px){
  .report-body{padding:8px;}
  .rp{padding:16px 14px;}
  .rp-stats{grid-template-columns:1fr 1fr;}
  .rp table{display:block;overflow-x:auto;}
}
@page{size:A4;margin:10mm;}
@media print{
  body{background:#fff!important;}
  body>*:not(#modal-laporan-preview){display:none!important;}
  #modal-laporan-preview{position:static!important;display:block!important;background:none!important;padding:0!important;}
  .report-modal-card{max-width:none!important;max-height:none!important;box-shadow:none!important;border-radius:0!important;overflow:visible!important;display:block!important;}
  .report-body{background:#fff!important;padding:0!important;overflow:visible!important;}
  .rp{box-shadow:none;max-width:none;padding:0;}
  .rp-h{margin-top:11px;}
  .rp-sign{margin-top:16px;}
  .rp-sign .ln{margin-top:28px;}
  .rp-ft{margin-top:12px;}
  .rp,.rp *{-webkit-print-color-adjust:exact;print-color-adjust:exact;}
  .rp tr,.rp-stat,.rp-sign,.rp-ulasan{break-inside:avoid;}
  .rp thead{display:table-header-group;}
  .no-print{display:none!important;}
}

/* ══ Tema Pecut Oren — oren #FF5A1F, arang #2B3038, putih; hijau/merah hanya untuk status ══ */
:root{
  --pri:#FF5A1F;--pri-d:#D9440F;--pri-l:#FFEFE8;--pri-l2:#FFD3C2;
  --ink:#2B3038;--steel:#343A43;--steel-2:#404751;
  --bg:#F6F5F3;--surface:#FFFFFF;--border:#E4E4E5;--border-d:#CFCFD1;
  --tx:#22262C;--tx2:#4E535B;--tx3:#8A8F97;
  --gn:#1E9E5A;--gn-l:#DDF5E7;--gn-d:#137A43;
  --am:#D9440F;--am-l:#FFEFE8;--am-d:#B8390C;
  --rd:#E0352B;--rd-l:#FDE3E1;--rd-d:#B4231B;
  --blue:#121417;--blue-l:#EDEDEE;
  --font-display:'Saira Condensed','Barlow Condensed',sans-serif;
  --laju:linear-gradient(105deg,#FF5A1F 0 66%,#2B3038 66% 73%,#FF5A1F 73% 79%,#FFFFFF 79% 80.5%,#FF5A1F 80.5%);
}
.logo-mark{background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'%3E%3Cdefs%3E%3ClinearGradient id='g' x1='0' y1='0' x2='1' y2='1'%3E%3Cstop offset='0' stop-color='%23FF7A45'/%3E%3Cstop offset='1' stop-color='%23D9440F'/%3E%3C/linearGradient%3E%3CclipPath id='c'%3E%3Crect width='32' height='32' rx='8'/%3E%3C/clipPath%3E%3C/defs%3E%3Cg clip-path='url(%23c)'%3E%3Crect width='32' height='32' fill='url(%23g)'/%3E%3Cpath d='M-2 28.5C7 23 25 23 34 28.5' stroke='%23fff' stroke-opacity='.35' stroke-width='1.5' fill='none'/%3E%3Cpath d='M-2 32.5C7 27 25 27 34 32.5' stroke='%23fff' stroke-opacity='.2' stroke-width='1.5' fill='none'/%3E%3C/g%3E%3Cg stroke='%23fff' stroke-linecap='round' stroke-linejoin='round' fill='none'%3E%3Cpath d='M4.5 11.5h4.5M3.5 15h3.5M5 18.5h3' stroke-opacity='.7' stroke-width='1.5'/%3E%3Cg stroke-width='2.4'%3E%3Cpath d='M18.6 10.2 15.6 16.4'/%3E%3Cpath d='M18.2 11.2 21.4 13.6 24 12.4'/%3E%3Cpath d='M17.6 11.6 13.6 12.2 11.8 10.2'/%3E%3Cpath d='M15.6 16.4 19.6 18.8 18.6 23.4'/%3E%3Cpath d='M15.6 16.4 13.2 20.4 9.4 21.4'/%3E%3C/g%3E%3C/g%3E%3Ccircle cx='20.4' cy='6.6' r='2.5' fill='%23fff'/%3E%3C/svg%3E");}
.logo{font-family:var(--font-display);font-style:italic;font-weight:900;font-size:18px;}
.topbar{border-bottom:3px solid var(--pri);}
.btn-primary{box-shadow:none;}
.btn-dark{background:var(--ink);}
/* Sidebar */
.sidebar{background:var(--ink);}
.nav-item{color:rgba(255,255,255,.82);}
.sidebar-user span{color:rgba(255,255,255,.65);}
.nav-item{margin:2px 10px;border-radius:4px;border-right:0;padding:9px 12px;}
.nav-item.active{background:var(--pri);color:#fff;font-weight:700;transform:skewX(-9deg);}
.sidebar-user .av{background:var(--pri);}
/* Jalur tajuk halaman */
.content{padding-top:0;}
.content>.pg-hd,.content>.pg-title:first-child{margin:0 -28px 20px;padding:20px 28px 18px;background:var(--laju);color:#fff;align-items:center;}
.content>.pg-title:first-child{display:block;}
.pg-title{font-style:italic;font-weight:900;font-size:36px;text-transform:uppercase;letter-spacing:.01em;line-height:1.05;}
.content>.pg-hd .pg-title{color:#fff;margin:0;}
.content>.pg-title:first-child{color:#fff;}
.content>.pg-hd .pg-sub{color:rgba(255,255,255,.85);}
.content>.pg-hd .btn-primary{background:var(--ink);border-color:var(--ink);color:#fff;}
.content>.pg-hd .btn-outline{background:transparent;color:#fff;border-color:rgba(255,255,255,.7);}
/* Kad statistik */
.metric{border-radius:4px;border-left:6px solid var(--pri);clip-path:polygon(0 0,100% 0,96% 100%,0 100%);}
.metric::before{display:none;}
.metric-label{text-transform:uppercase;letter-spacing:.07em;font-weight:700;font-size:11.5px;}
.metric-val{font-style:italic;font-weight:900;font-size:44px;}
.metric-ic{background:var(--pri-l)!important;color:var(--pri)!important;border-radius:4px;}
.card{border-radius:4px;}
.card-title{display:inline-block;font-style:italic;font-weight:900;font-size:17px;text-transform:uppercase;letter-spacing:.02em;background:var(--ink);color:#fff;padding:3px 28px 3px 10px;max-width:100%;clip-path:polygon(0 0,100% 0,calc(100% - 14px) 100%,0 100%);}
.bar-col .bar{background:var(--pri);transform:skewX(-8deg);border-radius:2px 2px 0 0;}
.bar-val{font-style:italic;font-weight:800;}
.tbl-wrap{border-radius:4px;}
thead{background:var(--ink);}
th{color:#fff;}
tbody tr:hover{background:var(--pri-l);}
.ic-btn{border-radius:4px;}
/* Butang tanda kehadiran / sahkan bayaran */
.tick2.hadir-btn{background:var(--gn);}
.tick2.tidak-btn{background:var(--rd);}
.prog{background:var(--gn);}
/* Halaman awam & auth */
.auth-panel{background:var(--laju);}
/* Log masuk & daftar: penuh skrin, panel oren lebih lebar supaya borang tidak tenggelam dalam ruang kosong */
.auth-form{background:var(--surface);}
.auth-form>*{max-width:480px;}
.auth-panel{width:44%;}
.auth-panel h2{font-size:44px;}
.auth-panel h2{font-style:italic;font-weight:900;font-size:36px;text-transform:uppercase;}
.auth-h{font-style:italic;font-weight:900;font-size:28px;text-transform:uppercase;}
.hero h1{font-family:var(--font-display);font-style:italic;font-weight:900;font-size:54px;text-transform:uppercase;}
.hero-tag{background:var(--pri);border-color:var(--pri);}
.section-title{font-family:var(--font-display);font-style:italic;font-weight:900;font-size:28px;text-transform:uppercase;}
.pkg-card{border-radius:4px;}
.pkg-price{font-family:var(--font-display);font-style:italic;font-weight:900;font-size:24px;}
.footer{background:var(--ink);}
.seg-btn.on{background:var(--ink);color:#fff;}
.step-dot.done{background:var(--pri);border-color:var(--pri);}
/* Invois, profil, laporan */
.inv-card{border-radius:4px;}
.inv-head{background:var(--ink);border-bottom:4px solid var(--pri);}
.inv-head .num{color:var(--pri);}
.inv-total .tv{font-style:italic;font-weight:900;font-size:28px;color:var(--pri);}
.profile-hd{background:var(--ink);color:#fff;border-radius:4px;padding:20px;border-bottom:4px solid var(--pri);}
.profile-hd .profile-av{background:var(--pri);color:#fff;}
.profile-hd .profile-name{color:#fff;font-style:italic;font-weight:900;font-size:28px;text-transform:uppercase;}
.report-banner{background:var(--ink);border-bottom:4px solid var(--pri);}
.modal{border-radius:6px;}
.modal-title{font-style:italic;font-weight:900;font-size:22px;text-transform:uppercase;}
#toast{background:var(--ink);border-left:5px solid var(--pri);}
/* Podium Top 3 */
.podium{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));align-items:end;gap:16px;background:var(--ink);border-radius:4px;padding:22px 24px 0;margin:0 0 18px;overflow:hidden;}
.podium .pod{display:flex;flex-direction:column;align-items:center;gap:6px;min-width:0;}
.podium .nm{font-weight:700;font-size:13px;text-align:center;line-height:1.25;color:#fff;}
.podium .t{font-family:var(--font-display);font-style:italic;font-weight:900;font-size:22px;color:#C9CACD;}
.podium .medal{display:none;}
.podium[hidden]{display:none;}
.ikon-amaran{display:inline-flex;vertical-align:-2px;}
.podium .blk{width:100%;max-width:200px;display:grid;place-items:center;font-family:var(--font-display);font-style:italic;font-weight:900;font-size:44px;transform:skewX(-8deg);border-radius:3px 3px 0 0;}
.podium .p1 .blk{height:110px;background:var(--pri);color:#fff;}
.podium .p2 .blk{height:80px;background:#fff;color:var(--ink);}
.podium .p3 .blk{height:58px;background:#5A5D63;color:#fff;}
/* ── Kebolehbacaan: saiz teks lebih besar dan kelabu lebih gelap (kontras cukup untuk dibaca) ── */
:root{--tx2:#3F444B;--tx3:#646973;}
body{font-size:15px;line-height:1.55;}
.fg label{font-size:13.5px;font-weight:600;color:var(--tx);}
.inp{font-size:15px;padding:10px 13px;}
.inp::placeholder{color:#8A8F97;}
.btn{font-size:14px;font-weight:600;}
.btn-sm{font-size:13px;}
td{font-size:14px;}
th{font-size:11.5px;}
.nav-item{font-size:15px;color:rgba(255,255,255,.9);}
.badge{font-size:12px;}
.metric-label{font-size:12.5px;}
.metric-note{font-size:13px;}
.step-lbl{font-size:12.5px;}
.info-label{font-size:12.5px;}
.bar-col .bar-lbl{font-size:12px;}
.sidebar-user span{font-size:12.5px;}
.toast,#toast{font-size:14px;}
.badge{white-space:nowrap;}
td:last-child{white-space:nowrap;}
#atlet-tbody td:nth-child(2),#jurulatih-tbody td:nth-child(2){white-space:nowrap;}

/* Kad prestasi atlet (dashboard atlet) */
.kad-prestasi{padding:0;overflow:hidden;}
.kp-kepala{background:linear-gradient(105deg,var(--ink) 0 74%,var(--pri) 74% 80%,var(--ink) 80% 84%,var(--pri) 84%);color:#fff;padding:14px 18px;}
.kp-kepala small{display:block;font-size:11.5px;letter-spacing:.12em;font-weight:700;opacity:.8;}
.kp-kepala b{display:block;font-family:var(--font-display);font-style:italic;font-weight:900;font-size:22px;text-transform:uppercase;line-height:1.1;}
.kp-kepala span{font-size:13px;opacity:.9;}
.kad-prestasi table thead th{background:transparent;color:#fff;padding:10px 18px 4px;}
.kad-prestasi td{padding:9px 18px;font-variant-numeric:tabular-nums;}
.kad-prestasi td.n{text-align:right;font-weight:700;}
.kp-tag{display:inline-block;font-size:12.5px;font-weight:700;padding:2px 9px;border-radius:3px;white-space:nowrap;}
.kp-naik{background:var(--gn-l);color:var(--gn-d);}
.kp-kekal{background:var(--blue-l);color:var(--tx2);}
.kp-turun{background:var(--rd-l);color:var(--rd-d);}
.kp-bawah{border-top:1px solid var(--border);padding:10px 18px 14px;}
.kp-bawah small{display:block;font-size:11px;letter-spacing:.08em;text-transform:uppercase;color:var(--tx3);font-weight:700;}
.kp-bawah b{font-family:var(--font-display);font-style:italic;font-weight:800;font-size:19px;text-transform:uppercase;color:var(--pri-d);}

/* Lencana pencapaian atlet */
.lencana-grid{display:grid;grid-template-columns:repeat(5,minmax(0,1fr));gap:12px;}
.lencana{display:flex;flex-direction:column;align-items:center;text-align:center;gap:8px;padding:16px 10px;border:1px solid var(--border);border-radius:6px;background:var(--surface);transition:transform .15s ease;}
.lencana .ik{width:62px;height:62px;display:flex;align-items:center;justify-content:center;clip-path:polygon(25% 4%,75% 4%,100% 50%,75% 96%,25% 96%,0 50%);background:var(--pri);color:#fff;}
.lencana b{font-family:var(--font-display);font-style:italic;font-weight:800;font-size:15px;text-transform:uppercase;line-height:1.1;}
.lencana small{font-size:12.5px;color:var(--tx2);line-height:1.35;}
.lencana.dapat{border-color:var(--pri);box-shadow:0 6px 16px rgba(255,90,31,.18);}
.lencana.dapat:hover{transform:translateY(-3px);}
.lencana.kunci{opacity:.5;}
.lencana.kunci .ik{background:var(--border-d);}
@media screen and (max-width:760px){.lencana-grid{grid-template-columns:repeat(2,minmax(0,1fr));}}

/* ── Skrin kecil (telefon) ── */
.nav-togol{display:none;}
@media screen and (max-width:760px){
  .topbar{padding:0 14px;gap:10px;}
  .nav-togol{display:flex;align-items:center;justify-content:center;width:36px;height:36px;border:0;border-radius:4px;background:var(--ink);color:#fff;cursor:pointer;flex-shrink:0;}
  .topbar .logo{flex:1;}
  .app-body{position:relative;}
  .sidebar{position:fixed;top:56px;bottom:0;left:0;width:240px;z-index:450;transform:translateX(-100%);transition:transform .2s ease;overflow-y:auto;}
  .page.nav-buka .sidebar{transform:none;box-shadow:0 0 0 100vmax rgba(0,0,0,.35);}
  .content{padding:0 16px 24px;min-width:0;}
  .content>.pg-hd,.content>.pg-title:first-child{margin:0 -16px 16px;padding:16px;}
  .pg-hd{flex-wrap:wrap;gap:10px;}
  .metrics{grid-template-columns:1fr 1fr;gap:10px;}
  .info-grid,.pkg-grid,.g2,.g3,.feat-grid{grid-template-columns:1fr;}
  .content [style*="repeat(3,1fr)"]{grid-template-columns:1fr!important;}
  .content [style*="repeat(4,1fr)"]{grid-template-columns:1fr 1fr!important;}
  .tbl-wrap{overflow-x:auto;}
  .tbl-wrap table{min-width:620px;}
  .auth-panel{display:none;}
  .auth-form{padding:28px 20px;}
  .podium{gap:8px;padding:16px 10px;}
  .metric{min-width:0;padding:14px 14px 14px 16px;}
  .metric-val{font-size:30px;}
  .card,.content>div{min-width:0;}
  .bar-chart{overflow-x:auto;gap:6px;}
  .gt-grid,.rp .gt-grid{grid-template-columns:1fr;}
  .bar-col{min-width:34px;}
}
/* ── Animasi ringan: gerakan masuk sahaja, rupa akhir tidak berubah. Dimatikan semasa mencetak dan bagi pengguna "reduced motion". ── */
@media screen and (prefers-reduced-motion:no-preference){
  @keyframes an-naik{from{opacity:0;transform:translateY(14px);}}
  @keyframes an-pudar{from{opacity:0;}}
  @keyframes an-timbul{from{opacity:0;transform:translateY(16px) scale(.97);}}
  @keyframes an-bar{from{clip-path:inset(100% 0 0 0);}to{clip-path:inset(0);}}
  @keyframes an-podium{from{opacity:0;transform:translateY(90px);}}
  @keyframes an-lebar{from{width:0;}}
  @keyframes an-garis{from{stroke-dasharray:600;stroke-dashoffset:600;}to{stroke-dasharray:600;stroke-dashoffset:0;}}
  /* Halaman: tajuk dahulu, kemudian kandungan */
  .content>*{animation:an-naik .4s ease-out .06s backwards;}
  .content>.pg-hd,.content>.pg-title:first-child{animation:an-pudar .3s ease-out backwards;}
  .metrics>*,.lencana-grid>*,#landing-pakej>*{animation:an-naik .4s ease-out backwards;}
  .metrics>:nth-child(2),.lencana-grid>:nth-child(2),#landing-pakej>:nth-child(2){animation-delay:.08s;}
  .metrics>:nth-child(3),.lencana-grid>:nth-child(3),#landing-pakej>:nth-child(3){animation-delay:.16s;}
  .metrics>:nth-child(4),.lencana-grid>:nth-child(4),#landing-pakej>:nth-child(4){animation-delay:.24s;}
  .lencana-grid>:nth-child(5),#landing-pakej>:nth-child(5){animation-delay:.32s;}
  #landing-pakej>:nth-child(6){animation-delay:.4s;}
  .hero-content>*{animation:an-naik .5s ease-out backwards;}
  .hero-content>:nth-child(2){animation-delay:.1s;}
  .hero-content>:nth-child(3){animation-delay:.2s;}
  .hero-content>:nth-child(4){animation-delay:.3s;}
  .auth-form>*{animation:an-naik .4s ease-out backwards;}
  .auth-panel>*{animation:an-naik .5s ease-out .12s backwards;}
  /* Tetingkap */
  .modal-bg.open{animation:an-pudar .18s ease-out;}
  .modal-bg.open>*{animation:an-timbul .24s ease-out;}
  /* Data: bar, podium, peratus dan graf garis */
  .bar-col .bar{animation:an-bar .6s cubic-bezier(.2,.8,.3,1) .15s backwards;}
  .prog{animation:an-lebar .7s ease-out;}
  .podium .pod{animation:an-podium .5s cubic-bezier(.2,.9,.3,1.1) backwards;}
  .podium .p2{animation-delay:.12s;}
  .podium .p1{animation-delay:.28s;}
  .gt polyline{animation:an-garis .9s ease-out;}
  .gt circle,.gt circle+text{animation:an-pudar .4s ease-out .45s backwards;}
  /* Butang */
  .btn,.hero-btn-pri,.hero-btn-sec{transition:transform .12s ease,background .12s ease,border-color .12s ease;}
  .btn:active,.hero-btn-pri:active,.hero-btn-sec:active,.ic-btn:active,.tick2:active{transform:scale(.95);}
}
</style>
</head>
<body>
<div id="toast"></div>
<div class="page active" id="p-landing">
    <div class="topbar"><div class="logo" onclick="logoutAction()" style="cursor:pointer;"><div class="logo-mark"></div><span>AthleteTrack</span></div><div style="display:flex;gap:8px;"><button class="btn btn-outline btn-sm" onclick="go(&#39;p-daftar&#39;)">Daftar</button><button class="btn btn-primary btn-sm" onclick="go(&#39;p-login&#39;)">Log Masuk</button></div></div>
<div class="hero" style="background-image:linear-gradient(180deg,rgba(0,0,0,.35) 0%,rgba(0,0,0,.55) 100%),url(&#39;stadium.jpeg&#39;);background-size:cover;background-position:center;">
      <div class="hero-content">
        <div class="hero-tag">Kompleks Belia &amp; Sukan Selangor, Shah Alam</div>
        <h1>Kelab Olahraga Shah Alam</h1>
        <p>Platform pengurusan atlet yang bersepadu.</p>
        <div class="hero-btns">
          <button class="hero-btn-pri" onclick="go(&#39;p-daftar&#39;)">Daftar Sekarang</button>
          <button class="hero-btn-sec" onclick="go(&#39;p-login&#39;)">Log Masuk</button>
        </div>
      </div>
    </div>
    <div class="landing-section">
      <div class="section-title">Pelbagai pilihan pakej yang menarik!</div>
      <div class="section-sub">Yuran bulanan termasuk bimbingan jurulatih bertauliah. Baju-T RM25.00 (bayaran sekali sahaja).</div>
      <div class="pkg-grid" id="landing-pakej">
        <div class="pkg-card" onclick="go(&#39;p-login&#39;)">
          <div class="pkg-banner" style="background-image:url(&#39;weekday package.jfif&#39;);background-size:contain;background-repeat:no-repeat;background-position:center;"></div>
          <div class="pkg-info">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:3px;">
              <span class="pkg-name">Pakej Hari Biasa</span>
            </div>
            <div class="pkg-detail">Isnin &amp; Khamis · Pilih 1 sesi: 5.00–6.15ptg atau 8.00–9.15mlm · Track &amp; Field (Larian Pecut &amp; Latihan Asas Olahraga)</div>
            <div class="pkg-price">RM180<small>/bulan</small></div>
          </div>
        </div>
        <div class="pkg-card" onclick="go(&#39;p-login&#39;)">
          <div class="pkg-banner" style="background-image:url(&#39;weekend package.jfif&#39;);background-size:contain;background-repeat:no-repeat;background-position:center;"></div>
          <div class="pkg-info">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:3px;">
              <span class="pkg-name">Pakej Hari Sabtu</span>
            </div>
            <div class="pkg-detail">Sabtu · Petang (5.00–6.30ptg) · Track &amp; Field (Larian Pecut &amp; Latihan Asas Olahraga)</div>
            <div class="pkg-price">RM160<small>/bulan</small></div>
          </div>
        </div>
        <div class="pkg-card" onclick="go(&#39;p-login&#39;)">
          <div class="pkg-banner" style="background-image:url(&#39;high jump.jfif&#39;);background-size:contain;background-repeat:no-repeat;background-position:center;"></div>
          <div class="pkg-info">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:3px;">
              <span class="pkg-name">Pakej Lompat Tinggi</span>
            </div>
            <div class="pkg-detail">Sabtu · Petang (5.00–6.30ptg)</div>
            <div class="pkg-price">RM160<small>/bulan</small></div>
          </div>
        </div>
        <div class="pkg-card" onclick="go(&#39;p-login&#39;)">
          <div class="pkg-banner" style="background-image:url(&#39;lontar peluru.jfif&#39;);background-size:contain;background-repeat:no-repeat;background-position:center;"></div>
          <div class="pkg-info">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:3px;">
              <span class="pkg-name">Pakej Latihan Lontaran</span>
            </div>
            <div class="pkg-detail">Isnin · Malam (8.00–9.00mlm) · Javelin, Shot Put, Discus</div>
            <div class="pkg-price">RM160<small>/bulan</small></div>
          </div>
        </div>
        <div class="pkg-card" onclick="go(&#39;p-login&#39;)">
          <div class="pkg-banner" style="background-image:url(&#39;mid long distance.jfif&#39;);background-size:contain;background-repeat:no-repeat;background-position:center;"></div>
          <div class="pkg-info">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:3px;">
              <span class="pkg-name">Pakej Larian Jarak Jauh (Dewasa)</span>
            </div>
            <div class="pkg-detail">Isnin &amp; Khamis · Malam (8.00–9.15mlm) · Dewasa, tiada had umur</div>
            <div class="pkg-price">RM180<small>/bulan</small></div>
          </div>
        </div>
        <div class="pkg-card" onclick="go(&#39;p-login&#39;)">
          <div class="pkg-banner" style="background-image:url(&#39;mid long distance (9-18).jfif&#39;);background-size:contain;background-repeat:no-repeat;background-position:center;"></div>
          <div class="pkg-info">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:3px;">
              <span class="pkg-name">Pakej Larian Jarak Jauh (9-18 Tahun)</span>
            </div>
            <div class="pkg-detail">Isnin &amp; Khamis · Malam (8.00–9.15mlm) · Kanak-kanak &amp; belia 9-18 tahun</div>
            <div class="pkg-price">RM180<small>/bulan</small></div>
          </div>
        </div></div>
    </div>
    <div class="footer">
      <span>© Kelab Olahraga Shah Alam</span>
    </div></div>
<div class="page" id="p-login">
    <div class="topbar"><div class="logo" onclick="logoutAction()" style="cursor:pointer;"><div class="logo-mark"></div><span>AthleteTrack</span></div><button class="btn btn-primary btn-sm" onclick="go(&#39;p-daftar&#39;)">Daftar</button></div>
    <div class="auth-layout">
      <div class="auth-form">
        <span class="back-link" onclick="logoutAction()">← Kembali</span>
        <div class="auth-h">Log Masuk</div>
        <div class="seg">
          <div class="seg-btn on" id="seg-atlet" onclick="setSeg(&#39;atlet&#39;)">Atlet</div>
          <div class="seg-btn" id="seg-admin" onclick="setSeg(&#39;admin&#39;)">Admin</div>
        </div>
        <div class="fg"><label>E-mel / No. Kad Pengenalan<span class="req">*</span></label><input class="inp" id="login-kp" type="text" placeholder="Masukkan e-mel atau No. KP"></div>
        <div class="fg"><label>Kata Laluan<span class="req">*</span></label><div class="pass-wrap"><input class="inp" id="login-pass" type="password" placeholder="Masukkan kata laluan"><button type="button" class="pass-toggle" onclick="togolKataLaluan(this)" aria-label="Tunjuk kata laluan" tabindex="-1"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg></button></div></div>
        <div style="text-align:right;margin-bottom:18px;"><a class="link" style="font-size:12.5px;" onclick="go(&#39;p-lupa&#39;)">Lupa kata laluan?</a></div>
        <button class="btn btn-dark btn-block btn-lg" onclick="loginAction()">Log Masuk</button>
      </div>
      <div class="auth-panel">
        <div class="auth-panel-ic"></div>
        <h2>Selamat Kembali!</h2>
        <p>Sistem Pengurusan<br>Kelab Olahraga Shah Alam</p>
      </div>
    </div></div>
<div class="page" id="p-lupa">
    <div class="topbar"><div class="logo" onclick="logoutAction()" style="cursor:pointer;"><div class="logo-mark"></div><span>AthleteTrack</span></div><button class="btn btn-primary btn-sm" onclick="go(&#39;p-daftar&#39;)">Daftar</button></div>
    <div class="auth-layout">
      <div class="auth-form">
        <span class="back-link" onclick="go(&#39;p-login&#39;)">← Kembali ke Log Masuk</span>
        <div class="auth-h">Lupa Kata Laluan?</div>
        <div class="fg"><label>Alamat E-mel<span class="req">*</span></label><input class="inp" id="lupa-email" type="email" placeholder="nama@emel.com"></div>
        <button class="btn btn-dark btn-block btn-lg" onclick="lupaKataLaluan()">Hantar Kata Laluan Baharu</button>
        <p style="font-size:12px;color:var(--tx3);text-align:center;margin-top:12px;">Semak folder <em>spam</em> jika tiada e-mel dalam 5 minit.</p>
      </div>
      <div class="auth-panel">
        <div class="auth-panel-ic"></div>
        <h2>Selamat Kembali!</h2>
        <p>Sistem Pengurusan<br>Kelab Olahraga Shah Alam</p>
      </div>
    </div></div>
<div class="page" id="p-daftar">
    <div class="topbar"><div class="logo" onclick="logoutAction()" style="cursor:pointer;"><div class="logo-mark"></div><span>AthleteTrack</span></div><button class="btn btn-primary btn-sm" onclick="go(&#39;p-login&#39;)">Log Masuk</button></div>
    <div class="auth-layout">
      <div class="auth-form">
        <span class="back-link" onclick="logoutAction()">← Kembali</span>
        <div class="steps"><div class="step-inner"><div class="step-dot active">1</div><div class="step-lbl">Akaun</div></div><div class="step-line "></div><div class="step-inner"><div class="step-dot ">2</div><div class="step-lbl">Maklumat</div></div><div class="step-line "></div><div class="step-inner"><div class="step-dot ">3</div><div class="step-lbl">Persetujuan</div></div><div class="step-line "></div><div class="step-inner"><div class="step-dot ">4</div><div class="step-lbl">Invois</div></div></div>
        <div class="auth-h">Daftar Akaun</div>
        <div class="fg"><label>Alamat E-mel<span class="req">*</span></label><input class="inp" id="daftar-email" type="email" placeholder="nama@emel.com"></div>
        <div class="fg"><label>Cipta kata laluan<span class="req">*</span></label><div class="pass-wrap"><input class="inp" id="daftar-pass" type="password" placeholder="Sekurang-kurangnya 8 aksara"><button type="button" class="pass-toggle" onclick="togolKataLaluan(this)" aria-label="Tunjuk kata laluan" tabindex="-1"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg></button></div></div>
        <div class="fg"><label>Sahkan kata laluan<span class="req">*</span></label><div class="pass-wrap"><input class="inp" id="daftar-pass-sahkan" type="password" placeholder="Masukkan semula kata laluan"><button type="button" class="pass-toggle" onclick="togolKataLaluan(this)" aria-label="Tunjuk kata laluan" tabindex="-1"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg></button></div></div>
        <button class="btn btn-dark btn-block btn-lg" onclick="semakLangkahDaftar(&#39;akaun&#39;)">Seterusnya</button>
      </div>
      <div class="auth-panel">
        <div class="auth-panel-ic"></div>
        <h2>Selamat Datang!</h2>
        <p>Sistem Pengurusan<br>Kelab Olahraga Shah Alam</p>
      </div>
    </div></div>
<div class="page" id="p-daftar2">
    <div class="topbar"><div class="logo" onclick="logoutAction()" style="cursor:pointer;"><div class="logo-mark"></div><span>AthleteTrack</span></div><button class="btn btn-primary btn-sm" onclick="go(&#39;p-login&#39;)">Log Masuk</button></div>
    <div class="auth-layout">
      <div class="auth-form">
        <span class="back-link" onclick="go(&#39;p-daftar&#39;)">← Kembali</span>
        <div class="steps"><div class="step-inner"><div class="step-dot done">✓</div><div class="step-lbl">Akaun</div></div><div class="step-line done"></div><div class="step-inner"><div class="step-dot active">2</div><div class="step-lbl">Maklumat</div></div><div class="step-line "></div><div class="step-inner"><div class="step-dot ">3</div><div class="step-lbl">Persetujuan</div></div><div class="step-line "></div><div class="step-inner"><div class="step-dot ">4</div><div class="step-lbl">Invois</div></div></div>
        <div class="auth-h">Maklumat Atlet</div>
        <div class="fg"><label>Pilih pakej<span class="req">*</span></label><select class="inp" id="daftarPakej"><option value="">-- Pilih pakej --</option><option value="Hari Biasa">Pakej Hari Biasa (Track &amp; Field, Isnin &amp; Khamis) — RM180/bulan</option><option value="Hari Sabtu">Pakej Hari Sabtu (Track &amp; Field, Sabtu) — RM160/bulan</option><option value="Lompat Tinggi">Pakej Lompat Tinggi (Sabtu) — RM160/bulan</option><option value="Latihan Lontaran">Pakej Latihan Lontaran (Isnin) — RM160/bulan</option><option value="Larian Jarak Jauh (Dewasa)">Pakej Larian Jarak Jauh (Dewasa) (Isnin &amp; Khamis) — RM180/bulan</option><option value="Larian Jarak Jauh (9-18 Tahun)">Pakej Larian Jarak Jauh (9-18 Tahun) (Isnin &amp; Khamis) — RM180/bulan</option></select></div>
        <div class="fg"><label>Nama penuh<span class="req">*</span></label><input class="inp" id="daftar-nama" type="text" placeholder="Seperti dalam kad pengenalan"></div>
        <div class="fg"><label>No. kad pengenalan<span class="req">*</span></label><input class="inp" id="daftar-kp" type="text" placeholder="Contoh: 010101-01-0101"></div>
        <div class="fg"><label>Tarikh lahir<span class="req">*</span></label><input class="inp" id="daftar-tarikhlahir" type="date" placeholder=""></div>
        <button class="btn btn-dark btn-block btn-lg" onclick="semakLangkahDaftar(&#39;atlet&#39;)">Seterusnya</button>
      </div>
      <div class="auth-panel">
        <div class="auth-panel-ic"></div>
        <h2>Selamat Datang!</h2>
        <p>Sistem Pengurusan<br>Kelab Olahraga Shah Alam</p>
      </div>
    </div></div>
<div class="page" id="p-daftar3">
    <div class="topbar"><div class="logo" onclick="logoutAction()" style="cursor:pointer;"><div class="logo-mark"></div><span>AthleteTrack</span></div><button class="btn btn-primary btn-sm" onclick="go(&#39;p-login&#39;)">Log Masuk</button></div>
    <div class="auth-layout">
      <div class="auth-form">
        <span class="back-link" onclick="go(&#39;p-daftar2&#39;)">← Kembali</span>
        <div class="steps"><div class="step-inner"><div class="step-dot done">✓</div><div class="step-lbl">Akaun</div></div><div class="step-line done"></div><div class="step-inner"><div class="step-dot active">2</div><div class="step-lbl">Maklumat</div></div><div class="step-line "></div><div class="step-inner"><div class="step-dot ">3</div><div class="step-lbl">Persetujuan</div></div><div class="step-line "></div><div class="step-inner"><div class="step-dot ">4</div><div class="step-lbl">Invois</div></div></div>
        <div class="auth-h">Maklumat Waris</div>
        <div class="fg"><label>Nama ibu/bapa/penjaga<span class="req">*</span></label><input class="inp" id="daftar-namapenjaga" type="text" placeholder="Nama penuh"></div>
        <div class="fg"><label>No. telefon ibu/bapa/penjaga<span class="req">*</span></label><input class="inp" id="daftar-telpenjaga" type="tel" placeholder="Contoh: 012-3456789"></div>
        <div class="fg"><label>Alamat e-mel ibu/bapa/penjaga<span class="req">*</span></label><input class="inp" id="daftar-emelpenjaga" type="email" placeholder="emel@contoh.com"></div>
        <div class="fg"><label>Nama Institusi</label><input class="inp" id="daftar-sekolah" type="text" placeholder="Nama institusi (jika ada)"></div>
        <div class="fg"><label>Sesi latihan<span class="req">*</span></label><select class="inp" id="daftarSesi"><option>-- Pilih sesi --</option></select></div>
        <button class="btn btn-dark btn-block btn-lg" onclick="semakLangkahDaftar(&#39;waris&#39;)">Seterusnya</button>
      </div>
      <div class="auth-panel">
        <div class="auth-panel-ic"></div>
        <h2>Selamat Datang!</h2>
        <p>Sistem Pengurusan<br>Kelab Olahraga Shah Alam</p>
      </div>
    </div></div>
<div class="page" id="p-bersetuju">
    <div class="topbar"><div class="logo" onclick="logoutAction()" style="cursor:pointer;"><div class="logo-mark"></div><span>AthleteTrack</span></div><button class="btn btn-primary btn-sm" onclick="go(&#39;p-login&#39;)">Log Masuk</button></div>
    <div class="auth-layout">
      <div class="auth-form">
        <span class="back-link" onclick="go(&#39;p-daftar3&#39;)">← Kembali</span>
        <div class="steps"><div class="step-inner"><div class="step-dot done">✓</div><div class="step-lbl">Akaun</div></div><div class="step-line done"></div><div class="step-inner"><div class="step-dot done">✓</div><div class="step-lbl">Maklumat</div></div><div class="step-line done"></div><div class="step-inner"><div class="step-dot active">3</div><div class="step-lbl">Persetujuan</div></div><div class="step-line "></div><div class="step-inner"><div class="step-dot ">4</div><div class="step-lbl">Invois</div></div></div>
        <div class="auth-h">Persetujuan Penyertaan</div>
        <div style="background:var(--bg);border:1px solid var(--border);border-radius:var(--radius-sm);padding:14px 16px;margin-bottom:20px;font-size:13px;line-height:1.7;">
          <p><strong>Saya BERSETUJU</strong> untuk mengambil bahagian dalam program ini.<br>
          <em style="font-size:12px;color:var(--tx2);">I AGREE to take part in this programme.</em></p>
        </div>
        <div style="display:flex;flex-direction:column;gap:12px;margin-bottom:24px;">
          <label style="display:flex;align-items:center;gap:12px;cursor:pointer;font-size:13.5px;" onclick="pilihPersetujuan(true)">
            <div class="radio-item on" id="r-agree">
              <div class="radio-bulat" style="width:18px;height:18px;border-radius:50%;border:2px solid var(--pri);background:var(--pri);display:flex;align-items:center;justify-content:center;">
                <div style="width:7px;height:7px;border-radius:50%;background:#fff;"></div>
              </div>
            </div>
            Bersetuju (Agree)
          </label>
          <label style="display:flex;align-items:center;gap:12px;cursor:pointer;font-size:13.5px;" onclick="pilihPersetujuan(false)">
            <div class="radio-item" id="r-disagree">
              <div class="radio-bulat" style="width:18px;height:18px;border-radius:50%;border:2px solid var(--border-d);background:var(--surface);display:flex;align-items:center;justify-content:center;">
                <div style="width:7px;height:7px;border-radius:50%;background:#fff;"></div>
              </div>
            </div>
            Tidak Bersetuju (Disagree)
          </label>
        </div>
        <button class="btn btn-dark btn-block btn-lg" onclick="teruskanPersetujuan()">Teruskan</button>
      </div>
      <div class="auth-panel">
        <div class="auth-panel-ic"></div>
        <h2>Selamat Datang!</h2>
        <p>Sistem Pengurusan<br>Kelab Olahraga Shah Alam</p>
      </div>
    </div></div>
<div class="page" id="p-deklarasi">
    <div class="topbar"><div class="logo" onclick="logoutAction()" style="cursor:pointer;"><div class="logo-mark"></div><span>AthleteTrack</span></div><button class="btn btn-primary btn-sm" onclick="go(&#39;p-login&#39;)">Log Masuk</button></div>
    <div class="auth-layout">
      <div class="auth-form">
        <span class="back-link" onclick="go(&#39;p-bersetuju&#39;)">← Kembali</span>
        <div class="steps"><div class="step-inner"><div class="step-dot done">✓</div><div class="step-lbl">Akaun</div></div><div class="step-line done"></div><div class="step-inner"><div class="step-dot done">✓</div><div class="step-lbl">Maklumat</div></div><div class="step-line done"></div><div class="step-inner"><div class="step-dot active">3</div><div class="step-lbl">Persetujuan</div></div><div class="step-line "></div><div class="step-inner"><div class="step-dot ">4</div><div class="step-lbl">Invois</div></div></div>
        <div class="auth-h">Pengakuan dan Deklarasi</div>
        <div style="background:var(--bg);border:1px solid var(--border);border-radius:var(--radius-sm);padding:16px;font-size:13px;line-height:1.75;margin-bottom:20px;">
          <p style="margin-bottom:10px;"><strong>1.</strong> Saya mengaku semua maklumat di atas adalah benar.<br>
          <em style="font-size:12px;color:var(--tx2);">I acknowledge all the information given above is true.</em></p>
          <p><strong>2.</strong> Saya dan peserta bersetuju mematuhi semua peraturan dan syarat yang ditetapkan oleh penganjur program SHAH ALAM TRACK AND FIELD ACADEMY.<br>
          <em style="font-size:12px;color:var(--tx2);">The participant and I agree to abide to all the rules set by the organiser.</em></p>
        </div>
        <label style="display:flex;align-items:center;gap:10px;cursor:pointer;font-size:13px;margin-bottom:24px;padding:12px;background:var(--pri-l);border-radius:var(--radius-sm);border:1px solid var(--pri-l2);">
          <input type="checkbox" id="deklarasi-setuju" style="width:16px;height:16px;accent-color:var(--pri);">
          <span>Saya bersetuju dengan terma dan syarat di atas.</span>
        </label>
        <button class="btn btn-dark btn-block btn-lg" onclick="daftarAction()">Teruskan</button>
      </div>
      <div class="auth-panel">
        <div class="auth-panel-ic"></div>
        <h2>Selamat Datang!</h2>
        <p>Sistem Pengurusan<br>Kelab Olahraga Shah Alam</p>
      </div>
    </div></div>
<div class="page" id="p-invois">
    <div class="topbar"><div class="logo" onclick="logoutAction()" style="cursor:pointer;"><div class="logo-mark"></div><span>AthleteTrack</span></div><button class="btn btn-primary btn-sm" onclick="go(&#39;p-login&#39;)">Log Masuk</button></div>
    <div class="auth-layout">
      <div class="auth-form">
        <span class="back-link" onclick="go(&#39;p-deklarasi&#39;)">← Kembali</span>
        <div class="steps"><div class="step-inner"><div class="step-dot done">✓</div><div class="step-lbl">Akaun</div></div><div class="step-line done"></div><div class="step-inner"><div class="step-dot done">✓</div><div class="step-lbl">Maklumat</div></div><div class="step-line done"></div><div class="step-inner"><div class="step-dot done">✓</div><div class="step-lbl">Persetujuan</div></div><div class="step-line done"></div><div class="step-inner"><div class="step-dot active">4</div><div class="step-lbl">Invois</div></div></div>
        <div class="auth-h">Invois Anda</div>
        <div class="inv-card" style="margin-bottom:16px;">
          <div class="inv-head">
            <div><div class="no">No. Invois</div><div class="num" id="daftar-inv-no">-</div></div>
            <span class="badge badge-warning">Belum Bayar</span>
          </div>
          <div class="inv-row"><span class="k">Nama atlet</span><span class="v" id="daftar-inv-nama">-</span></div>
          <div class="inv-row"><span class="k">Pakej dipilih</span><span class="v" id="daftar-inv-pakej">-</span></div>
          <div class="inv-row"><span class="k">Baju-T (sekali sahaja)</span><span class="v" id="daftar-inv-baju">-</span></div>
          <div class="inv-row"><span class="k">Yuran bulanan</span><span class="v" id="daftar-inv-yuran">-</span></div>
          <div class="inv-row"><span class="k">Tarikh akhir bayar</span><span class="v" style="color:var(--rd);font-weight:600;" id="daftar-inv-tarikh">-</span></div>
          <div class="inv-total"><span class="tl">Jumlah perlu dibayar</span><span class="tv" id="daftar-inv-jumlah">-</span></div>
        </div>
        <div style="background:var(--bg);border:1px solid var(--border);border-radius:var(--radius-sm);padding:12px 14px;margin-bottom:16px;font-size:12.5px;">
          <strong>Maklumat Pembayaran:</strong> Maybank &nbsp;5621-0685-7064 &nbsp;(Shah Alam Athletics)<br>
          <span style="color:var(--tx2);">Selepas membuat pembayaran, muat naik bukti pembayaran di bawah.</span>
        </div>
        <input type="file" id="daftar-bukti-input" accept=".jpg,.jpeg,.png,.pdf,image/jpeg,image/png,application/pdf" style="display:none;" onchange="hantarBuktiPendaftaran(this)">
        <div class="upload-zone" style="margin-bottom:12px;" onclick="document.getElementById(&#39;daftar-bukti-input&#39;).click()">
          <div class="icon"><svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 16V4M7 9l5-5 5 5"/><path d="M4 16v3a1 1 0 0 0 1 1h14a1 1 0 0 0 1-1v-3"/></svg></div>
          <p>Klik untuk memuat naik bukti pembayaran</p>
          <small>JPG, PNG atau PDF · maksimum 5MB</small>
        </div>
        <p style="font-size:11.5px;color:var(--tx3);margin-top:10px;text-align:center;">* Pembayaran pertama <strong>wajib diselesaikan</strong> untuk melengkapkan pendaftaran sebagai atlet.</p>
      </div>
      <div class="auth-panel">
        <div class="auth-panel-ic"></div>
        <h2>Selamat Datang!</h2>
        <p>Sistem Pengurusan<br>Kelab Olahraga Shah Alam</p>
      </div>
    </div></div>
<div class="page" id="p-dash-atlet">
    <div class="topbar"><div class="logo"><div class="logo-mark"></div><span>AthleteTrack</span></div><button class="btn btn-primary btn-sm" onclick="logoutAction()">Log Keluar</button></div>
    <div class="app-body">
      <nav class="sidebar"><div class="nav-item active" onclick="go(&#39;p-dash-atlet&#39;)">Dashboard</div><div class="nav-item" onclick="go(&#39;p-profil-atlet&#39;)">Profil</div><div class="nav-item" onclick="go(&#39;p-bayar-atlet&#39;)">Pembayaran</div><div class="sidebar-user" onclick="go(&#39;p-profil-atlet&#39;)" style="cursor:pointer;"><div class="av">AB</div><div><b>Ali bin Abu</b><span>Atlet</span></div></div></nav>
      <div class="content">
        <div class="pg-title">Dashboard</div>
        <div class="notif-bar" id="dashInvoisNotif" style="display:none;"><span class="ikon-amaran"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 4 2.8 19.5h18.4z"/><path d="M12 10v4M12 17h.01"/></svg></span> <span id="dash-notif-teks"></span> <a class="link" onclick="go(&#39;p-bayar-atlet&#39;)">Bayar sekarang →</a></div>
        <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:14px;margin-bottom:20px;">
          <div class="card card-body">
            <div class="metric-label" style="margin-bottom:6px;">Pakej Semasa</div>
            <div style="font-size:15px;font-weight:600;" id="dash-pakej">-</div>
            <div style="font-size:12px;color:var(--tx2);margin-top:2px;" id="dash-pakej-info">-</div>
          </div>
          <div class="card card-body">
            <div class="metric-label" style="margin-bottom:6px;" id="dash-hadir-label">Kehadiran</div>
            <div class="metric-val" style="color:var(--gn);" id="dash-hadir-pct">–</div>
            <div class="metric-note" id="dash-hadir-note">-</div>
          </div>
          <div class="card card-body">
            <div class="metric-label" style="margin-bottom:6px;">Status Yuran</div>
            <div style="margin-top:4px;" id="dash-yuran-badge"><span class="badge badge-default">-</span></div>
            <div class="metric-note" style="margin-top:6px;" id="dash-yuran-bulan">-</div>
          </div>
        </div>
        <div class="g2">
          <div class="card kad-prestasi">
            <div class="kp-kepala"><small id="dash-kp-bulan">KAD PRESTASI</small><b id="dash-kp-nama">-</b><span id="dash-kp-pakej">-</span></div>
            <table>
              <thead><tr><th>Acara</th><th style="text-align:right;">Bacaan</th><th>Berbanding purata 3 bulan</th></tr></thead>
              <tbody id="dash-prestasi-tbody">
                <tr><td colspan="3" style="text-align:center;color:var(--tx3);">Memuatkan...</td></tr>
              </tbody>
            </table>
            <div class="kp-bawah"><small>Paling meningkat</small><b id="dash-kp-terbaik">-</b></div>
          </div>
          <div class="card card-body">
            <div class="card-title">Kehadiran Bulan Ini</div>
            <div style="display:flex;justify-content:space-between;font-size:13px;margin-bottom:6px;"><span id="dash-hadir-bulan">-</span><span style="font-weight:600;" id="dash-hadir-sesi">0 / 0 sesi</span></div>
            <div class="prog-wrap"><div class="prog" style="width:0%;" id="dash-hadir-prog"></div></div>
            <div style="font-size:12.5px;color:var(--tx2);margin-top:10px;">Latihan seterusnya: <strong id="dash-latihan-seterusnya">-</strong></div>
          </div>
        </div>
        <div class="card card-body" style="margin-top:16px;">
          <div class="card-title">Lencana Pencapaian</div>
          <div class="lencana-grid" id="dash-lencana"></div>
        </div>
      </div>
    </div></div>
<div class="page" id="p-profil-atlet">
    <div class="topbar"><div class="logo"><div class="logo-mark"></div><span>AthleteTrack</span></div><button class="btn btn-primary btn-sm" onclick="logoutAction()">Log Keluar</button></div>
    <div class="app-body">
      <nav class="sidebar"><div class="nav-item" onclick="go(&#39;p-dash-atlet&#39;)">Dashboard</div><div class="nav-item active" onclick="go(&#39;p-profil-atlet&#39;)">Profil</div><div class="nav-item" onclick="go(&#39;p-bayar-atlet&#39;)">Pembayaran</div><div class="sidebar-user" onclick="go(&#39;p-profil-atlet&#39;)" style="cursor:pointer;"><div class="av">AB</div><div><b>Ali bin Abu</b><span>Atlet</span></div></div></nav>
    <div class="content">
        <div class="pg-hd">
          <div class="left"><div class="pg-title">Profil Saya</div></div>
          <button class="btn btn-primary btn-sm" onclick="openModal(&#39;modal-kemaskini-atlet-profil&#39;)">Kemaskini Profil</button>
      </div>
        <div class="card card-body">
          <div class="profile-hd">
            <div class="profile-av" id="atlet-avatar">-</div>
            <div><div class="profile-name" id="atlet-nama">Memuatkan...</div><span class="badge badge-success">Atlet Aktif</span></div>
          </div>
          <div class="info-grid">
            <div class="info-row"><div class="info-label">Nama Penuh</div><div class="info-val" id="atlet-nama-penuh">Memuatkan...</div></div>
            <div class="info-row"><div class="info-label">No. Kad Pengenalan</div><div class="info-val" id="atlet-no-kp">-</div></div>
            <div class="info-row"><div class="info-label">Tarikh Lahir</div><div class="info-val" id="atlet-tarikh-lahir">-</div></div>
            <div class="info-row"><div class="info-label">Pakej Sukan</div><div class="info-val" id="atlet-pakej">-</div></div>
            <div class="info-row"><div class="info-label">Sesi Latihan</div><div class="info-val" id="atlet-sesi">-</div></div>
            <div class="info-row"><div class="info-label">Nama Ibu/Bapa</div><div class="info-val" id="atlet-nama-waris">-</div></div>
            <div class="info-row"><div class="info-label">No. Telefon Waris</div><div class="info-val" id="atlet-tel-waris">-</div></div>
            <div class="info-row"><div class="info-label">E-mel</div><div class="info-val" id="atlet-emel">-</div></div>
            <div class="info-row"><div class="info-label">Kata Laluan</div><div class="info-val">••••••••••</div></div>
            <div class="info-row"><div class="info-label">Nama Institusi</div><div class="info-val" id="atlet-sekolah">-</div></div>
          </div>
        </div>
      </div>
    </div></div>
<div class="page" id="p-bayar-atlet">
    <div class="topbar"><div class="logo"><div class="logo-mark"></div><span>AthleteTrack</span></div><button class="btn btn-primary btn-sm" onclick="logoutAction()">Log Keluar</button></div>
    <div class="app-body">
      <nav class="sidebar"><div class="nav-item" onclick="go(&#39;p-dash-atlet&#39;)">Dashboard</div><div class="nav-item" onclick="go(&#39;p-profil-atlet&#39;)">Profil</div><div class="nav-item active" onclick="go(&#39;p-bayar-atlet&#39;)">Pembayaran</div><div class="sidebar-user" onclick="go(&#39;p-profil-atlet&#39;)" style="cursor:pointer;"><div class="av">AB</div><div><b>Ali bin Abu</b><span>Atlet</span></div></div></nav>
      <div class="content">
        <div class="pg-title">Pembayaran</div>
        <div class="g2" style="margin-bottom:18px;">
          <div class="card card-body">
            <div class="card-title">Muat Naik Bukti Pembayaran</div>
            <div class="fg"><label>Bulan<span class="req">*</span></label><select class="inp" id="bayar-bulan" onchange="updateInvoisBulan()"></select></div>
            <input type="file" id="bukti-input" accept=".jpg,.jpeg,.png,.pdf,image/jpeg,image/png,application/pdf" style="display:none;" onchange="hantarBukti(this)">
            <div class="upload-zone" onclick="pilihFailBukti()">
              <div class="icon"><svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 16V4M7 9l5-5 5 5"/><path d="M4 16v3a1 1 0 0 0 1 1h14a1 1 0 0 0 1-1v-3"/></svg></div>
              <p>Klik untuk memilih fail</p>
              <small>JPG, PNG atau PDF · maksimum 5MB</small>
            </div>
          </div>
          <div class="card card-body" id="invoisTerkiniCard">
            <div class="card-title" id="invois-card-title">Invois</div>
            <div class="inv-card">
              <div class="inv-head">
                <div><div class="no" id="invois-no">-</div></div>
                <span class="badge badge-warning" id="invois-status-badge">-</span>
              </div>
              <div class="inv-row"><span class="k">Jumlah</span><span class="v" id="invois-jumlah" style="font-size:16px;font-weight:700;">-</span></div>
              <div class="inv-row"><span class="k">Tarikh akhir</span><span class="v" id="invois-tarikh-akhir" style="color:var(--rd);">-</span></div>
              <div class="inv-row" id="invois-bukti-row" style="display:none;"><span class="k">Bukti pembayaran</span><span class="v"><a class="link" style="font-size:12.5px;margin-right:12px;" id="invois-lihat-bukti" onclick="lihatBuktiSaya()">Lihat</a><a class="link" style="font-size:12.5px;color:var(--rd);" id="invois-padam-bukti" onclick="padamBuktiSaya()">Padam</a></span></div>
            </div>
            <div style="background:var(--bg);border-radius:var(--radius-sm);padding:11px 13px;margin-top:12px;font-size:12.5px;color:var(--tx2);">
              Bayar melalui pindahan bank ke:<br><strong style="color:var(--tx);">Maybank: 5621-0685-7064</strong> (Shah Alam Athletics)
            </div>
          </div>
          <div class="card card-body" id="invoisPaidMsg" style="display:none;align-items:center;justify-content:center;text-align:center;flex-direction:column;gap:8px;">
            <span style="color:var(--pri);display:inline-flex;"><svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M8 12.5l2.5 2.5L16 9.5"/></svg></span>
            <p style="font-weight:600;">Semua yuran telah dibayar</p>
            <p style="font-size:12.5px;color:var(--tx2);">Tiada invois tertunggak buat masa ini.</p>
          </div>
        </div>
        <div class="card" style="padding:0;overflow:hidden;">
          <div style="padding:16px 20px 12px;border-bottom:1px solid var(--border);"><div class="card-title" style="margin-bottom:0;">Sejarah Pembayaran</div></div>
          <div style="overflow-x:auto;"><table>
            <thead><tr><th>Bulan</th><th>Pakej</th><th>Amaun</th><th>Tarikh Bayar</th><th>Status</th><th>Bukti</th></tr></thead>
            <tbody id="sejarah-bayar-tbody">
              <tr><td colspan="6" style="text-align:center;padding:24px;">Memuatkan rekod pembayaran...</td></tr>
            </tbody>
          </table></div>
        </div>
      </div>
    </div></div>
<div class="page" id="p-dash-admin">
    <div class="topbar"><div class="logo"><div class="logo-mark"></div><span>AthleteTrack</span></div><button class="btn btn-primary btn-sm" onclick="logoutAction()">Log Keluar</button></div>
    <div class="app-body">
      <nav class="sidebar"><div class="nav-item active" onclick="go(&#39;p-dash-admin&#39;)">Dashboard</div><div class="nav-item" onclick="go(&#39;p-profil-admin&#39;)">Profil</div><div class="nav-item" onclick="go(&#39;p-atlet-admin&#39;)">Senarai Atlet</div><div class="nav-item" onclick="go(&#39;p-pakej-admin&#39;)">Pakej Sukan</div><div class="nav-item" onclick="go(&#39;p-bayar-admin&#39;)">Pembayaran</div><div class="nav-item" onclick="go(&#39;p-prestasi-admin&#39;)">Prestasi</div><div class="nav-item" onclick="go(&#39;p-hadir-admin&#39;)">Kehadiran</div><div class="nav-item" onclick="go(&#39;p-jurulatih-admin&#39;)">Jurulatih</div><div class="sidebar-user" onclick="go(&#39;p-profil-admin&#39;)" style="cursor:pointer;"><div class="av">AM</div><div><b>Ahmad</b><span>Admin</span></div></div></nav>
      <div class="content">
        <div class="pg-title">Dashboard</div>
        <div class="metrics">
          <div class="metric">
            <div class="metric-top"><div class="metric-label">Jumlah Atlet</div><div class="metric-ic" style="background:var(--pri-l);color:var(--pri);"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 20v-1.5a3.5 3.5 0 0 0-3.5-3.5h-5A3.5 3.5 0 0 0 4 18.5V20"/><circle cx="10" cy="8" r="3.5"/><path d="M20 20v-1.5a3.5 3.5 0 0 0-2.5-3.35M15.5 4.6a3.5 3.5 0 0 1 0 6.8"/></svg></div></div>
            <div class="metric-val" id="dash-admin-atlet">–</div>
            <div class="metric-note">Atlet berdaftar</div>
          </div>
          <div class="metric">
            <div class="metric-top"><div class="metric-label" id="dash-admin-kutipan-label">Kutipan Yuran</div><div class="metric-ic" style="background:var(--gn-l);color:var(--gn);"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="6" width="18" height="13" rx="2.5"/><path d="M3 10h18M16 14.5h2"/></svg></div></div>
            <div class="metric-val" id="dash-admin-kutipan">–</div>
            <div class="metric-note" id="dash-admin-kutipan-note">-</div>
          </div>
          <div class="metric">
            <div class="metric-top"><div class="metric-label">Purata Kehadiran</div><div class="metric-ic" style="background:var(--blue-l);color:var(--blue);"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3.5" y="5" width="17" height="15" rx="2.5"/><path d="M8 3v4M16 3v4M3.5 10h17M9 15l2 2 4-4"/></svg></div></div>
            <div class="metric-val" id="dash-admin-hadir">–</div>
            <div class="metric-note" id="dash-admin-hadir-note">-</div>
          </div>
          <div class="metric">
            <div class="metric-top"><div class="metric-label">Yuran Tertunggak</div><div class="metric-ic" style="background:var(--rd-l);color:var(--rd);"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 4 2.8 19.5h18.4z"/><path d="M12 10v4M12 17h.01"/></svg></div></div>
            <div class="metric-val" style="color:var(--rd);" id="dash-admin-tertunggak">–</div>
            <div class="metric-note">Atlet belum membayar</div>
          </div>
        </div>
        <div class="g2">
          <div class="card card-body">
            <div class="card-title" id="dash-admin-carta-title">Kutipan Yuran (RM)</div>
            <div class="bar-chart" id="dash-admin-carta"></div>
          </div>
          <div class="card card-body" id="dash-admin-terkini">
            <div class="card-title">Pendaftaran Terkini</div>
          </div>
        </div>
      </div>
    </div></div>
<div class="page" id="p-profil-admin">
    <div class="topbar"><div class="logo"><div class="logo-mark"></div><span>AthleteTrack</span></div><button class="btn btn-primary btn-sm" onclick="logoutAction()">Log Keluar</button></div>
    <div class="app-body">
      <nav class="sidebar"><div class="nav-item" onclick="go(&#39;p-dash-admin&#39;)">Dashboard</div><div class="nav-item active" onclick="go(&#39;p-profil-admin&#39;)">Profil</div><div class="nav-item" onclick="go(&#39;p-atlet-admin&#39;)">Senarai Atlet</div><div class="nav-item" onclick="go(&#39;p-pakej-admin&#39;)">Pakej Sukan</div><div class="nav-item" onclick="go(&#39;p-bayar-admin&#39;)">Pembayaran</div><div class="nav-item" onclick="go(&#39;p-prestasi-admin&#39;)">Prestasi</div><div class="nav-item" onclick="go(&#39;p-hadir-admin&#39;)">Kehadiran</div><div class="nav-item" onclick="go(&#39;p-jurulatih-admin&#39;)">Jurulatih</div><div class="sidebar-user" onclick="go(&#39;p-profil-admin&#39;)" style="cursor:pointer;"><div class="av">AM</div><div><b>Ahmad</b><span>Admin</span></div></div></nav>
      <div class="content">
        <div class="pg-hd">
          <div class="left"><div class="pg-title">Profil Admin</div></div>
          <button class="btn btn-primary btn-sm" onclick="openModal(&#39;modal-kemaskini-admin-profil&#39;)">Kemaskini Profil</button>
        </div>

<div class="card card-body">
    <div class="profile-hd">
        <div class="profile-av" id="admin-avatar">AD</div>
        <div>
            <div class="profile-name" id="admin-nama">Memuatkan...</div>
            <span class="badge badge-primary">Admin</span>
        </div>
    </div>

    <div class="info-grid">
        <div class="info-row">
            <div class="info-label">Nama Penuh</div>
            <div class="info-val" id="admin-nama-penuh">Memuatkan...</div>
        </div>

        <div class="info-row">
            <div class="info-label">No. Kad Pengenalan</div>
            <div class="info-val" id="admin-no-kp">-</div>
        </div>

        <div class="info-row">
            <div class="info-label">Tarikh Lahir</div>
            <div class="info-val" id="admin-tarikh-lahir">-</div>
        </div>

        <div class="info-row">
            <div class="info-label">No. Telefon</div>
            <div class="info-val" id="admin-no-telefon">-</div>
        </div>

        <div class="info-row">
            <div class="info-label">E-mel</div>
            <div class="info-val" id="admin-emel">-</div>
        </div>

        <div class="info-row">
            <div class="info-label">Kata Laluan</div>
            <div class="info-val">••••••••••</div>
        </div>
    </div>
</div>
      </div>
    </div></div>
<div class="page" id="p-atlet-admin">
    <div class="topbar"><div class="logo"><div class="logo-mark"></div><span>AthleteTrack</span></div><button class="btn btn-primary btn-sm" onclick="logoutAction()">Log Keluar</button></div>
    <div class="app-body">
      <nav class="sidebar"><div class="nav-item" onclick="go(&#39;p-dash-admin&#39;)">Dashboard</div><div class="nav-item" onclick="go(&#39;p-profil-admin&#39;)">Profil</div><div class="nav-item active" onclick="go(&#39;p-atlet-admin&#39;)">Senarai Atlet</div><div class="nav-item" onclick="go(&#39;p-pakej-admin&#39;)">Pakej Sukan</div><div class="nav-item" onclick="go(&#39;p-bayar-admin&#39;)">Pembayaran</div><div class="nav-item" onclick="go(&#39;p-prestasi-admin&#39;)">Prestasi</div><div class="nav-item" onclick="go(&#39;p-hadir-admin&#39;)">Kehadiran</div><div class="nav-item" onclick="go(&#39;p-jurulatih-admin&#39;)">Jurulatih</div><div class="sidebar-user" onclick="go(&#39;p-profil-admin&#39;)" style="cursor:pointer;"><div class="av">AM</div><div><b>Ahmad</b><span>Admin</span></div></div></nav>
      <div class="content">
        <div class="pg-hd">
          <div class="left"><div class="pg-title">Senarai Atlet</div></div>
          <div class="gap-row">
            <input class="inp" id="atlet-search" oninput="filterAtlet()" placeholder="Cari nama atau No. KP..." style="width:220px;">
            <select class="inp" id="atlet-pakej-filter" onchange="filterAtlet()" style="width:180px;"><option>Semua Pakej</option><option>Pakej Hari Sabtu</option><option>Pakej Hari Biasa</option><option>Pakej Lompat Tinggi</option><option>Pakej Latihan Lontaran</option><option>Pakej Larian Jarak Jauh (Dewasa)</option><option>Pakej Larian Jarak Jauh (9-18 Tahun)</option></select>
            <button class="btn btn-outline btn-sm" onclick="openReportAtlet()">Jana PDF</button>
          </div>
        </div>
        <div class="tbl-wrap">
          <table>
            <thead><tr><th>Nama Atlet</th><th>No. KP</th><th>Pakej</th><th>E-mel</th><th>Status</th><th>Tindakan</th></tr></thead>
<tbody id="atlet-tbody">
  <tr>
    <td colspan="6" style="text-align:center;padding:24px;">
      Memuatkan data atlet...
    </td>
  </tr>
</tbody>
          </table>
        </div>
      </div>
    </div></div>
<div class="page" id="p-pakej-admin">
    <div class="topbar"><div class="logo"><div class="logo-mark"></div><span>AthleteTrack</span></div><button class="btn btn-primary btn-sm" onclick="logoutAction()">Log Keluar</button></div>
    <div class="app-body">
      <nav class="sidebar"><div class="nav-item" onclick="go(&#39;p-dash-admin&#39;)">Dashboard</div><div class="nav-item" onclick="go(&#39;p-profil-admin&#39;)">Profil</div><div class="nav-item" onclick="go(&#39;p-atlet-admin&#39;)">Senarai Atlet</div><div class="nav-item active" onclick="go(&#39;p-pakej-admin&#39;)">Pakej Sukan</div><div class="nav-item" onclick="go(&#39;p-bayar-admin&#39;)">Pembayaran</div><div class="nav-item" onclick="go(&#39;p-prestasi-admin&#39;)">Prestasi</div><div class="nav-item" onclick="go(&#39;p-hadir-admin&#39;)">Kehadiran</div><div class="nav-item" onclick="go(&#39;p-jurulatih-admin&#39;)">Jurulatih</div><div class="sidebar-user" onclick="go(&#39;p-profil-admin&#39;)" style="cursor:pointer;"><div class="av">AM</div><div><b>Ahmad</b><span>Admin</span></div></div></nav>
      <div class="content">
        <div class="pg-hd">
          <div class="left"><div class="pg-title">Pakej Sukan</div></div>
          <button class="btn btn-primary btn-sm" onclick="openModal(&#39;modal-tambah-pakej&#39;)">+ Tambah Pakej</button>
        </div>
        <div class="tbl-wrap">
          <table>
            <thead><tr><th>Poster</th><th>Nama Pakej</th><th>Sukan</th><th>Hari</th><th>Sesi</th><th>Yuran</th><th>Tindakan</th></tr></thead>
            <tbody id="pakej-tbody"><tr><td colspan="7" style="text-align:center;padding:24px;">Memuatkan data pakej...</td></tr></tbody>
          </table>
        </div>
      </div>
    </div></div>
<div class="page" id="p-bayar-admin">
    <div class="topbar"><div class="logo"><div class="logo-mark"></div><span>AthleteTrack</span></div><button class="btn btn-primary btn-sm" onclick="logoutAction()">Log Keluar</button></div>
    <div class="app-body">
      <nav class="sidebar"><div class="nav-item" onclick="go(&#39;p-dash-admin&#39;)">Dashboard</div><div class="nav-item" onclick="go(&#39;p-profil-admin&#39;)">Profil</div><div class="nav-item" onclick="go(&#39;p-atlet-admin&#39;)">Senarai Atlet</div><div class="nav-item" onclick="go(&#39;p-pakej-admin&#39;)">Pakej Sukan</div><div class="nav-item active" onclick="go(&#39;p-bayar-admin&#39;)">Pembayaran</div><div class="nav-item" onclick="go(&#39;p-prestasi-admin&#39;)">Prestasi</div><div class="nav-item" onclick="go(&#39;p-hadir-admin&#39;)">Kehadiran</div><div class="nav-item" onclick="go(&#39;p-jurulatih-admin&#39;)">Jurulatih</div><div class="sidebar-user" onclick="go(&#39;p-profil-admin&#39;)" style="cursor:pointer;"><div class="av">AM</div><div><b>Ahmad</b><span>Admin</span></div></div></nav>
      <div class="content">
        <div class="pg-hd">
          <div class="left"><div class="pg-title">Pengurusan Pembayaran</div></div>
          <div class="gap-row">
            <input class="inp" id="bayar-search" oninput="filterBayar()" placeholder="Cari atlet..." style="width:190px;">
            <select class="inp" id="bayar-pakej-filter" onchange="filterBayar()" style="width:190px;"><option>Semua Pakej</option><option>Pakej Hari Sabtu</option><option>Pakej Hari Biasa</option><option>Pakej Lompat Tinggi</option><option>Pakej Latihan Lontaran</option><option>Pakej Larian Jarak Jauh (Dewasa)</option><option>Pakej Larian Jarak Jauh (9-18 Tahun)</option></select>
            <select class="inp" id="bayar-bulan-filter" onchange="filterBayar()" style="width:150px;"><option>Semua Bulan</option></select>
          </div>
        </div>
        <div class="tbl-wrap">
          <table>
            <thead><tr><th>Nama Atlet</th><th>Bulan</th><th>Pakej</th><th>Amaun</th><th>Bukti</th><th>Status</th><th style="text-align:center;">Disemak</th></tr></thead>
            <tbody id="bayar-tbody"><tr><td colspan="7" style="text-align:center;padding:24px;">Memuatkan rekod pembayaran...</td></tr></tbody>
          </table>
        </div>
        <div style="display:flex;align-items:center;gap:14px;margin-top:14px;">
          <button class="btn btn-primary" onclick="saveBayar()">Simpan Perubahan</button>
          <span style="font-size:13px;color:var(--tx2);">Disahkan: <strong id="bayar-confirmed-count" style="color:var(--gn);">0</strong> / 0</span>
        </div>
      </div>
    </div></div>
<div class="page" id="p-prestasi-admin">
    <div class="topbar"><div class="logo"><div class="logo-mark"></div><span>AthleteTrack</span></div><button class="btn btn-primary btn-sm" onclick="logoutAction()">Log Keluar</button></div>
    <div class="app-body">
      <nav class="sidebar"><div class="nav-item" onclick="go(&#39;p-dash-admin&#39;)">Dashboard</div><div class="nav-item" onclick="go(&#39;p-profil-admin&#39;)">Profil</div><div class="nav-item" onclick="go(&#39;p-atlet-admin&#39;)">Senarai Atlet</div><div class="nav-item" onclick="go(&#39;p-pakej-admin&#39;)">Pakej Sukan</div><div class="nav-item" onclick="go(&#39;p-bayar-admin&#39;)">Pembayaran</div><div class="nav-item active" onclick="go(&#39;p-prestasi-admin&#39;)">Prestasi</div><div class="nav-item" onclick="go(&#39;p-hadir-admin&#39;)">Kehadiran</div><div class="nav-item" onclick="go(&#39;p-jurulatih-admin&#39;)">Jurulatih</div><div class="sidebar-user" onclick="go(&#39;p-profil-admin&#39;)" style="cursor:pointer;"><div class="av">AM</div><div><b>Ahmad</b><span>Admin</span></div></div></nav>
      <div class="content">
        <div class="pg-hd">
          <div class="left"><div class="pg-title">Prestasi Atlet</div></div>
        </div>
        <div class="seg" style="max-width:300px;">
          <div class="seg-btn on" id="seg-prestasi-individu" onclick="setPrestasiView(&#39;individu&#39;)">Individu</div>
          <div class="seg-btn" id="seg-prestasi-keseluruhan" onclick="setPrestasiView(&#39;keseluruhan&#39;)">Keseluruhan</div>
        </div>
        <div id="prestasi-view-individu">
          <div class="gap-row" style="margin-bottom:14px;">
            <select class="inp" id="prestasi-athlete" onchange="updatePrestasiIndividu()" style="width:180px;"></select>
            <button class="btn btn-outline btn-sm" onclick="openModal(&#39;modal-tambah-prestasi&#39;)">+ Tambah Rekod</button>
            <button class="btn btn-primary btn-sm" onclick="openReportPrestasi()">Jana Graf</button>
          </div>
          <div class="tbl-wrap" style="margin-bottom:16px;">
            <table>
              <thead><tr><th>Acara</th><th style="text-align:center;">Purata 3 Bulan Sebelumnya<br><span class="prestasi-bln-lepas" style="font-weight:400;text-transform:none;font-size:11px;">(-)</span></th><th style="text-align:center;">Bulan Ini<br><span class="prestasi-bln-ini" style="font-weight:400;text-transform:none;font-size:11px;">(-)</span></th><th style="text-align:center;">Perubahan</th><th>Tindakan</th></tr></thead>
              <tbody id="prestasi-individu-tbody"></tbody>
            </table>
          </div>
          <div class="card card-body">
            <div class="card-title" id="prestasi-graf-title">Graf Prestasi</div>
            <div id="prestasi-bar-chart"></div>
          </div>
          <div class="card card-body" style="margin-top:16px;">
            <div class="card-title">Cadangan Acara (AI)</div>
            <div id="prestasi-cadangan"></div>
          </div>
        </div>
        <div id="prestasi-view-keseluruhan" style="display:none;">
          <div class="gap-row" style="margin-bottom:14px;">
            <select class="inp" id="prestasi-pakej-filter" onchange="updatePrestasiKeseluruhan()" style="width:200px;"><option>Semua Pakej</option><option>Pakej Hari Sabtu</option><option>Pakej Hari Biasa</option><option>Pakej Lompat Tinggi</option><option>Pakej Latihan Lontaran</option><option>Pakej Larian Jarak Jauh (Dewasa)</option><option>Pakej Larian Jarak Jauh (9-18 Tahun)</option></select>
            <select class="inp" id="prestasi-acara-filter" onchange="updatePrestasiKeseluruhan()" style="width:200px;"><option>Larian 100m (saat)</option><option>Lompat Jauh (m)</option><option>Lompat Tinggi (m)</option><option>Lontar Peluru (m)</option></select>
            <span style="font-size:12.5px;color:var(--tx2);" id="prestasi-top3-note">Menunjukkan 3 atlet terbaik bulan ini</span>
          </div>
          <div class="podium" id="prestasi-podium" hidden></div>
          <div class="tbl-wrap">
            <table>
              <thead><tr><th>#</th><th>Nama Atlet</th><th>Pakej</th><th style="text-align:center;">Purata 3 Bulan Sebelumnya<br><span class="prestasi-bln-lepas" style="font-weight:400;text-transform:none;font-size:11px;">(-)</span></th><th style="text-align:center;">Bulan Ini<br><span class="prestasi-bln-ini" style="font-weight:400;text-transform:none;font-size:11px;">(-)</span></th><th style="text-align:center;">Perubahan</th></tr></thead>
              <tbody id="prestasi-keseluruhan-tbody"></tbody>
            </table>
          </div>
        </div>
      </div>
    </div></div>
<div class="page" id="p-hadir-admin">
    <div class="topbar"><div class="logo"><div class="logo-mark"></div><span>AthleteTrack</span></div><button class="btn btn-primary btn-sm" onclick="logoutAction()">Log Keluar</button></div>
    <div class="app-body">
      <nav class="sidebar"><div class="nav-item" onclick="go(&#39;p-dash-admin&#39;)">Dashboard</div><div class="nav-item" onclick="go(&#39;p-profil-admin&#39;)">Profil</div><div class="nav-item" onclick="go(&#39;p-atlet-admin&#39;)">Senarai Atlet</div><div class="nav-item" onclick="go(&#39;p-pakej-admin&#39;)">Pakej Sukan</div><div class="nav-item" onclick="go(&#39;p-bayar-admin&#39;)">Pembayaran</div><div class="nav-item" onclick="go(&#39;p-prestasi-admin&#39;)">Prestasi</div><div class="nav-item active" onclick="go(&#39;p-hadir-admin&#39;)">Kehadiran</div><div class="nav-item" onclick="go(&#39;p-jurulatih-admin&#39;)">Jurulatih</div><div class="sidebar-user" onclick="go(&#39;p-profil-admin&#39;)" style="cursor:pointer;"><div class="av">AM</div><div><b>Ahmad</b><span>Admin</span></div></div></nav>
      <div class="content">
        <div class="pg-hd">
          <div class="left"><div class="pg-title">Kehadiran Atlet</div></div>
        </div>
        <div class="seg" style="max-width:320px;">
          <div class="seg-btn on" id="seg-hadir-tanda" onclick="setHadirView(&#39;tanda&#39;)">Tanda Kehadiran</div>
          <div class="seg-btn" id="seg-hadir-laporan" onclick="setHadirView(&#39;laporan&#39;)">Laporan</div>
        </div>
        <div id="hadir-view-tanda">
        <div class="gap-row" style="margin:14px 0;">
            <input class="inp" type="date" id="hadir-tarikh" value="" onchange="loadHadir()" style="width:160px;">
            <select class="inp" id="hadir-pakej-filter" onchange="filterHadir()" style="width:180px;"><option>Semua Pakej</option><option>Pakej Hari Sabtu</option><option>Pakej Hari Biasa</option><option>Pakej Lompat Tinggi</option><option>Pakej Latihan Lontaran</option><option>Pakej Larian Jarak Jauh (Dewasa)</option><option>Pakej Larian Jarak Jauh (9-18 Tahun)</option></select>
            <select class="inp" id="hadir-sesi-filter" onchange="filterHadir()" style="width:190px;"><option>Semua Sesi</option><option>Sesi Petang</option><option>Sesi Malam</option></select>
            <button class="btn btn-outline btn-sm" onclick="tickAll()">✓ Semua Hadir</button>
        </div>
        <div id="hadir-info-hari" style="font-size:12.5px;color:var(--tx2);margin:-4px 0 14px;"></div>
        <div class="tbl-wrap" style="margin-bottom:14px;">
          <table>
            <thead><tr><th>Nama Atlet</th><th>Pakej</th><th style="text-align:center;">Kehadiran</th><th style="text-align:center;">Peratus</th><th style="text-align:center;">Status</th><th>Tindakan</th></tr></thead>
            <tbody id="hadir-tbody"><tr><td colspan="6" style="text-align:center;padding:24px;">Memuatkan data kehadiran...</td></tr></tbody>
          </table>
        </div>
        <div style="display:flex;align-items:center;gap:14px;">
          <button class="btn btn-primary" onclick="simpanKehadiran()">Simpan Kehadiran</button>
          <span style="font-size:13px;color:var(--tx2);">Hadir ditanda: <strong id="hadir-count" style="color:var(--gn);">0</strong> / <span id="hadir-total">0</span></span>
        </div>
        </div>
        <div id="hadir-view-laporan" style="display:none;">
          <div class="seg" style="max-width:280px;margin-bottom:14px;">
            <div class="seg-btn on" id="seg-laporan-individu" onclick="setLaporanView(&#39;individu&#39;)">Individu</div>
            <div class="seg-btn" id="seg-laporan-keseluruhan" onclick="setLaporanView(&#39;keseluruhan&#39;)">Keseluruhan</div>
          </div>
          <div id="laporan-view-individu">
            <div class="gap-row" style="margin-bottom:14px;flex-wrap:wrap;">
              <select class="inp" id="laporan-pakej-individu" onchange="onLaporanPakejIndividuChange()" style="width:170px;"><option>Semua Pakej</option><option>Pakej Hari Sabtu</option><option>Pakej Hari Biasa</option><option>Pakej Lompat Tinggi</option><option>Pakej Latihan Lontaran</option><option>Pakej Larian Jarak Jauh (Dewasa)</option><option>Pakej Larian Jarak Jauh (9-18 Tahun)</option></select>
              <select class="inp" id="laporan-athlete" onchange="updateLaporanIndividu()" style="width:180px;"></select>
              <select class="inp" id="laporan-bulan-individu" onchange="setLaporanBulanIndividu()" style="width:170px;"></select>
              <input type="hidden" id="laporan-dari" value="">
              <input type="hidden" id="laporan-hingga" value="">
              <button class="btn btn-primary btn-sm" onclick="openReportHadirIndividu()">Jana Laporan</button>
            </div>
            <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:14px;margin-bottom:16px;" id="laporan-individu-stats"></div>
            <div class="tbl-wrap">
              <table>
                <thead><tr><th>Tarikh</th><th>Status</th></tr></thead>
                <tbody id="laporan-individu-log"></tbody>
              </table>
            </div>
          </div>
          <div id="laporan-view-keseluruhan" style="display:none;">
            <div class="gap-row" style="margin-bottom:14px;flex-wrap:wrap;">
              <select class="inp" id="laporan-pakej-filter" onchange="updateLaporanKeseluruhan()" style="width:170px;"><option>Semua Pakej</option><option>Pakej Hari Sabtu</option><option>Pakej Hari Biasa</option><option>Pakej Lompat Tinggi</option><option>Pakej Latihan Lontaran</option><option>Pakej Larian Jarak Jauh (Dewasa)</option><option>Pakej Larian Jarak Jauh (9-18 Tahun)</option></select>
              <select class="inp" id="laporan-bulan-keseluruhan" onchange="setLaporanBulanKeseluruhan()" style="width:170px;"></select>
              <input type="hidden" id="laporan-k-dari" value="">
              <input type="hidden" id="laporan-k-hingga" value="">
              <button class="btn btn-primary btn-sm" onclick="openReportHadirKeseluruhan()">Jana Laporan</button>
            </div>
            <div class="tbl-wrap">
              <table>
                <thead><tr><th>#</th><th>Nama Atlet</th><th>Pakej</th><th style="text-align:center;">Hadir</th><th style="text-align:center;">Tidak Hadir</th><th style="text-align:center;">Peratus</th></tr></thead>
                <tbody id="laporan-keseluruhan-tbody"></tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </div></div>
<div class="page" id="p-jurulatih-admin">
    <div class="topbar"><div class="logo"><div class="logo-mark"></div><span>AthleteTrack</span></div><button class="btn btn-primary btn-sm" onclick="logoutAction()">Log Keluar</button></div>
    <div class="app-body">
      <nav class="sidebar"><div class="nav-item" onclick="go(&#39;p-dash-admin&#39;)">Dashboard</div><div class="nav-item" onclick="go(&#39;p-profil-admin&#39;)">Profil</div><div class="nav-item" onclick="go(&#39;p-atlet-admin&#39;)">Senarai Atlet</div><div class="nav-item" onclick="go(&#39;p-pakej-admin&#39;)">Pakej Sukan</div><div class="nav-item" onclick="go(&#39;p-bayar-admin&#39;)">Pembayaran</div><div class="nav-item" onclick="go(&#39;p-prestasi-admin&#39;)">Prestasi</div><div class="nav-item" onclick="go(&#39;p-hadir-admin&#39;)">Kehadiran</div><div class="nav-item active" onclick="go(&#39;p-jurulatih-admin&#39;)">Jurulatih</div><div class="sidebar-user" onclick="go(&#39;p-profil-admin&#39;)" style="cursor:pointer;"><div class="av">AM</div><div><b>Ahmad</b><span>Admin</span></div></div></nav>
      <div class="content">
        <div class="pg-hd">
          <div class="left"><div class="pg-title">Senarai Jurulatih</div></div>
          <button class="btn btn-primary btn-sm" onclick="openModal(&#39;modal-tambah-jurulatih&#39;)">+ Tambah Jurulatih</button>
        </div>
        <div class="tbl-wrap">
          <table>
            <thead><tr><th>Nama</th><th>No. KP</th><th>Kepakaran</th><th>Pakej</th><th>No. Telefon</th><th>E-mel</th><th>Tindakan</th></tr></thead>
            <tbody id="jurulatih-tbody"><tr><td colspan="7" style="text-align:center;padding:24px;">Memuatkan data jurulatih...</td></tr></tbody>
          </table>
        </div>
      </div>
    </div></div>

<div class="modal-bg" id="modal-laporan-preview">
  <div class="report-modal-card">
    <div class="report-banner no-print">
      <span>PRATONTON LAPORAN</span>
      <button class="report-close" onclick="closeModal(&#39;modal-laporan-preview&#39;)">✕</button>
    </div>
    <div class="report-body" id="reportPrintArea"></div>
    <div class="report-ft no-print">
      <button class="btn btn-outline" style="flex:1;" onclick="closeModal(&#39;modal-laporan-preview&#39;)">Tutup</button>
      <button class="btn btn-primary" style="flex:1;" onclick="window.print()"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 9V3h12v6"/><rect x="4" y="9" width="16" height="8" rx="1"/><path d="M8 14h8v7H8z"/></svg> Cetak / Muat Turun PDF</button>
    </div>
  </div>
</div>

<div class="modal-bg" id="modal-padam">
  <div class="modal">
    <div class="modal-hd">
      <div><div class="modal-title">Padam Rekod Ini?</div><div class="modal-sub">Tindakan ini tidak boleh dibatalkan.</div></div>
      <button class="modal-close" onclick="closeModal(&#39;modal-padam&#39;)">✕</button>
    </div>
    <div class="modal-body"><div style="text-align:center;padding:10px 0;"><div style="margin-bottom:10px;color:var(--pri);display:flex;justify-content:center;"><svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 7h16M10 11v6M14 11v6M6 7l1 13h10l1-13M9 7V4h6v3"/></svg></div><p style="color:var(--tx2);font-size:13.5px;line-height:1.65;">Data yang dipadam tidak dapat dipulihkan.<br>Adakah anda pasti mahu meneruskan?</p></div></div>
    <div class="modal-ft"><button class="btn btn-outline" onclick="closeModal(this.closest(&#39;.modal-bg&#39;).id)">Batal</button>
<button class="btn btn-danger" onclick="sahkanPadam()">Ya, Padam</button>
  </div>
  </div>
</div>
<div class="modal-bg" id="modal-kemaskini-atlet">
  <div class="modal">
    <div class="modal-hd">
      <div><div class="modal-title">Kemaskini Maklumat Atlet</div><div class="modal-sub">Ubah butiran atlet yang dipilih</div></div>
      <button class="modal-close" onclick="closeModal(&#39;modal-kemaskini-atlet&#39;)">✕</button>
    </div>
    <div class="modal-body"><div class="fg"><label>Nama Penuh<span class="req">*</span></label><input class="inp" id="m-atlet-nama" type="text" placeholder="Nama penuh"></div><div class="fg"><label>No. Kad Pengenalan<span class="req">*</span></label><input class="inp" id="m-atlet-kp" type="text" placeholder="Contoh: 010101-01-0101"></div><div class="g2"><div class="fg"><label>Tarikh Lahir<span class="req">*</span></label><input class="inp" id="m-atlet-tarikhlahir" type="date" placeholder=""></div><div class="fg"><label>Pakej Sukan<span class="req">*</span></label><select class="inp" id="m-atlet-pakej"><option>Pakej Hari Sabtu</option><option>Pakej Hari Biasa</option><option>Pakej Lompat Tinggi</option><option>Pakej Latihan Lontaran</option><option>Pakej Larian Jarak Jauh (Dewasa)</option><option>Pakej Larian Jarak Jauh (9-18 Tahun)</option></select></div></div><div class="fg"><label>Sesi Latihan<span class="req">*</span></label><select class="inp" id="m-atlet-sesi"><option>Sesi Petang (5.00pm – 6.15pm)</option><option>Sesi Malam (8.00pm – 9.15pm)</option></select></div><div class="fg"><label>No. Telefon Waris<span class="req">*</span></label><input class="inp" id="m-atlet-telwaris" type="tel" placeholder="012-xxxxxxx"></div><div class="fg"><label>E-mel<span class="req">*</span></label><input class="inp" id="m-atlet-emel" type="email" placeholder="emel@gmail.com"></div></div>
    <div class="modal-ft"><button class="btn btn-outline" onclick="closeModal(this.closest(&#39;.modal-bg&#39;).id)">Batal</button>
    <button class="btn btn-primary" onclick="sahkanKemaskini(function(){simpanKemaskiniAtlet()})">Simpan</button>
</div>
  </div>
</div>
<div class="modal-bg" id="modal-kemaskini-atlet-profil">
  <div class="modal">
    <div class="modal-hd">
      <div><div class="modal-title">Kemaskini Profil</div><div class="modal-sub">Ubah maklumat dan kata laluan akaun anda</div></div>
      <button class="modal-close" onclick="closeModal(&#39;modal-kemaskini-atlet-profil&#39;)">✕</button>
    </div>
    <div class="modal-body">
      <p style="font-size:11.5px;font-weight:600;color:var(--tx3);text-transform:uppercase;letter-spacing:.04em;margin-bottom:10px;">Maklumat Tetap (Hubungi Admin untuk Kemaskini)</p>
<div class="g2">
  <div class="fg locked">
    <label>No. Kad Pengenalan</label>
    <input class="inp" id="profil-atlet-kp" type="text" value="" disabled>
  </div>
  <div class="fg locked">
    <label>Tarikh Lahir</label>
    <input class="inp" id="profil-atlet-tarikhlahir" type="date" value="" disabled>
  </div>
</div>

<div class="g2">
  <div class="fg locked">
    <label>Pakej Sukan</label>
    <input class="inp" id="profil-atlet-pakej" type="text" value="" disabled>
  </div>
  <div class="fg locked">
    <label>Sesi Latihan</label>
    <input class="inp" id="profil-atlet-sesi" type="text" value="" disabled>
  </div>
</div>
      <hr class="divider">
      <div class="fg"><label>Nama Penuh<span class="req">*</span></label><input class="inp" id="profil-atlet-nama" type="text" placeholder="Nama penuh"></div><div class="fg"><label>Nama Ibu/Bapa<span class="req">*</span></label><input class="inp" id="profil-atlet-namawaris" type="text" placeholder="Nama ibu/bapa/penjaga"></div><div class="fg"><label>Nama Institusi</label><input class="inp" id="profil-atlet-sekolah" type="text" placeholder="Kosongkan jika tidak bersekolah"></div><div class="fg"><label>No. Telefon Waris<span class="req">*</span></label><input class="inp" id="profil-atlet-telwaris" type="tel" placeholder="012-xxxxxxx"></div><div class="fg"><label>Alamat E-mel<span class="req">*</span></label><input class="inp" id="profil-atlet-emel" type="email" placeholder="emel@gmail.com"></div><hr class="divider"><p style="font-size:12.5px;font-weight:600;color:var(--tx2);margin-bottom:12px;">TUKAR KATA LALUAN</p><div class="fg"><label>Kata laluan semasa</label><div class="pass-wrap"><input class="inp" id="profil-atlet-pass-lama" type="password" placeholder=""><button type="button" class="pass-toggle" onclick="togolKataLaluan(this)" aria-label="Tunjuk kata laluan" tabindex="-1"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg></button></div></div><div class="fg"><label>Kata laluan baharu</label><div class="pass-wrap"><input class="inp" id="profil-atlet-pass-baru" type="password" placeholder="Sekurang-kurangnya 8 aksara"><button type="button" class="pass-toggle" onclick="togolKataLaluan(this)" aria-label="Tunjuk kata laluan" tabindex="-1"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg></button></div></div><div class="fg"><label>Sahkan kata laluan</label><div class="pass-wrap"><input class="inp" id="profil-atlet-pass-sahkan" type="password" placeholder=""><button type="button" class="pass-toggle" onclick="togolKataLaluan(this)" aria-label="Tunjuk kata laluan" tabindex="-1"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg></button></div></div></div>
<div class="modal-ft">
  <button class="btn btn-outline" onclick="closeModal(this.closest('.modal-bg').id)">Batal</button>
  <button class="btn btn-primary" onclick="sahkanKemaskini(function(){simpanProfilAtlet()})">Simpan</button>
</div>
</div>
</div>
<div class="modal-bg" id="modal-kemaskini-admin-profil">
  <div class="modal">
    <div class="modal-hd">
      <div><div class="modal-title">Kemaskini Profil Admin</div><div class="modal-sub">Ubah maklumat dan kata laluan akaun admin</div></div>
      <button class="modal-close" onclick="closeModal(&#39;modal-kemaskini-admin-profil&#39;)">✕</button>
    </div>
    <div class="modal-body">
      <div class="fg"><label>Nama Penuh<span class="req">*</span></label><input class="inp" id="profil-admin-nama" type="text" placeholder="Nama penuh"></div>
      <div class="g2">
        <div class="fg"><label>No. Kad Pengenalan</label><input class="inp" id="profil-admin-kp" type="text" value="" placeholder="Contoh: 820609-01-5371"></div>
        <div class="fg"><label>Tarikh Lahir</label><input class="inp" id="profil-admin-tarikhlahir" type="date" value=""></div>
      </div>
      <div class="fg"><label>No. Telefon</label><input class="inp" id="profil-admin-tel" type="tel" placeholder="019-xxxxxxx"></div><div class="fg"><label>Alamat E-mel<span class="req">*</span></label><input class="inp" id="profil-admin-emel" type="email" placeholder="emel@kosa.my"></div><hr class="divider"><p style="font-size:12.5px;font-weight:600;color:var(--tx2);margin-bottom:12px;">TUKAR KATA LALUAN</p><div class="fg"><label>Kata laluan semasa</label><div class="pass-wrap"><input class="inp" id="profil-admin-pass-lama" type="password" placeholder=""><button type="button" class="pass-toggle" onclick="togolKataLaluan(this)" aria-label="Tunjuk kata laluan" tabindex="-1"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg></button></div></div><div class="fg"><label>Kata laluan baharu</label><div class="pass-wrap"><input class="inp" id="profil-admin-pass-baru" type="password" placeholder=""><button type="button" class="pass-toggle" onclick="togolKataLaluan(this)" aria-label="Tunjuk kata laluan" tabindex="-1"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg></button></div></div><div class="fg"><label>Sahkan kata laluan</label><div class="pass-wrap"><input class="inp" id="profil-admin-pass-sahkan" type="password" placeholder=""><button type="button" class="pass-toggle" onclick="togolKataLaluan(this)" aria-label="Tunjuk kata laluan" tabindex="-1"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg></button></div></div></div>
    <div class="modal-ft"><button class="btn btn-outline" onclick="closeModal(this.closest(&#39;.modal-bg&#39;).id)">Batal</button><button class="btn btn-primary" onclick="sahkanKemaskini(function(){simpanProfilAdmin()})">Simpan</button></div>
  </div>
</div>
<div class="modal-bg" id="modal-tambah-pakej">
  <div class="modal">
    <div class="modal-hd">
      <div><div class="modal-title">Tambah Pakej Sukan</div><div class="modal-sub">Isi butiran pakej latihan baharu</div></div>
      <button class="modal-close" onclick="closeModal(&#39;modal-tambah-pakej&#39;)">✕</button>
    </div>
    <div class="modal-body"><div class="fg"><label>Nama Pakej<span class="req">*</span></label><input class="inp" id="m-pakej-nama" type="text" placeholder="Contoh: Pakej Hari Sabtu"></div><div class="fg"><label>Sukan<span class="req">*</span></label><input class="inp" id="m-pakej-sukan" type="text" placeholder="Contoh: Track &amp; Field (Larian Pecut &amp; Asas)"></div><div class="g2"><div class="fg"><label>Hari Latihan<span class="req">*</span></label><input class="inp" id="m-pakej-hari" type="text" placeholder="Contoh: Isnin &amp; Khamis"></div><div class="fg"><label>Yuran (RM)<span class="req">*</span></label><input class="inp" id="m-pakej-yuran" type="number" placeholder="Contoh: 180"></div></div><div class="fg"><label>Sesi<span class="req">*</span></label><select class="inp" id="m-pakej-sesi"><option>Pagi</option><option>Petang</option><option>Malam</option><option>Petang / Malam</option></select></div><div class="fg"><label>Poster Pakej</label><input type="file" id="m-pakej-poster" accept="image/jpeg,image/png" style="display:none;" onchange="pilihPoster(this)"><div class="upload-zone" onclick="document.getElementById(&#39;m-pakej-poster&#39;).click()"><div class="icon"><svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 16V4M7 9l5-5 5 5"/><path d="M4 16v3a1 1 0 0 0 1 1h14a1 1 0 0 0 1-1v-3"/></svg></div><p>Klik untuk memuat naik poster</p><small>JPG atau PNG · 600x800px dicadangkan</small></div></div></div>
    <div class="modal-ft"><button class="btn btn-outline" onclick="closeModal(this.closest(&#39;.modal-bg&#39;).id)">Batal</button><button class="btn btn-primary" onclick="simpanPakej(&#39;tambah&#39;)">Simpan</button></div>
  </div>
</div>
<div class="modal-bg" id="modal-kemaskini-pakej">
  <div class="modal">
    <div class="modal-hd">
      <div><div class="modal-title">Kemaskini Pakej Sukan</div><div class="modal-sub">Ubah butiran pakej yang dipilih</div></div>
      <button class="modal-close" onclick="closeModal(&#39;modal-kemaskini-pakej&#39;)">✕</button>
    </div>
    <div class="modal-body"><div class="fg"><label>Nama Pakej<span class="req">*</span></label><input class="inp" id="m-pakej-edit-nama" type="text" placeholder="Contoh: Pakej Hari Sabtu"></div><div class="fg"><label>Sukan<span class="req">*</span></label><input class="inp" id="m-pakej-edit-sukan" type="text" placeholder="Contoh: Track &amp; Field (Larian Pecut &amp; Asas)"></div><div class="g2"><div class="fg"><label>Hari Latihan<span class="req">*</span></label><input class="inp" id="m-pakej-edit-hari" type="text" placeholder="Contoh: Isnin &amp; Khamis"></div><div class="fg"><label>Yuran (RM)<span class="req">*</span></label><input class="inp" id="m-pakej-edit-yuran" type="number" placeholder="Contoh: 180"></div></div><div class="fg"><label>Sesi<span class="req">*</span></label><select class="inp" id="m-pakej-edit-sesi"><option>Pagi</option><option>Petang</option><option>Malam</option><option>Petang / Malam</option></select></div><div class="fg"><label>Poster Pakej</label><input type="file" id="m-pakej-edit-poster" accept="image/jpeg,image/png" style="display:none;" onchange="pilihPoster(this)"><div class="upload-zone" onclick="document.getElementById(&#39;m-pakej-edit-poster&#39;).click()"><div class="icon"><svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 16V4M7 9l5-5 5 5"/><path d="M4 16v3a1 1 0 0 0 1 1h14a1 1 0 0 0 1-1v-3"/></svg></div><p>Klik untuk memuat naik poster</p><small>JPG atau PNG · 600x800px dicadangkan</small></div></div></div>
    <div class="modal-ft"><button class="btn btn-outline" onclick="closeModal(this.closest(&#39;.modal-bg&#39;).id)">Batal</button><button class="btn btn-primary" onclick="sahkanKemaskini(function(){simpanPakej(&#39;kemaskini&#39;)})">Simpan</button></div>
  </div>
</div>
<div class="modal-bg" id="modal-tambah-prestasi">
  <div class="modal">
    <div class="modal-hd">
      <div><div class="modal-title">Tambah Rekod Prestasi</div><div class="modal-sub">Rekod bacaan prestasi atlet</div></div>
      <button class="modal-close" onclick="closeModal(&#39;modal-tambah-prestasi&#39;)">✕</button>
    </div>
    <div class="modal-body"><div class="fg"><label>Atlet<span class="req">*</span></label><select class="inp" id="m-prestasi-atlet"></select></div><div class="fg"><label>Acara<span class="req">*</span></label><select class="inp" id="m-prestasi-acara"><option>Larian 100m (saat)</option><option>Lompat Jauh (m)</option><option>Lompat Tinggi (m)</option><option>Lontar Peluru (m)</option></select></div><div class="g2"><div class="fg"><label>Bulan<span class="req">*</span></label><select class="inp" id="m-prestasi-bulan"></select></div><div class="fg"><label>Bacaan<span class="req">*</span></label><input class="inp" id="m-prestasi-bacaan" type="number" placeholder="Contoh: 13.5"></div></div></div>
    <div class="modal-ft"><button class="btn btn-outline" onclick="closeModal(this.closest(&#39;.modal-bg&#39;).id)">Batal</button><button class="btn btn-primary" onclick="simpanPrestasi(&#39;tambah&#39;)">Simpan</button></div>
  </div>
</div>
<div class="modal-bg" id="modal-kemaskini-prestasi">
  <div class="modal">
    <div class="modal-hd">
      <div><div class="modal-title">Kemaskini Rekod Prestasi</div><div class="modal-sub">Ubah bacaan prestasi yang dipilih</div></div>
      <button class="modal-close" onclick="closeModal(&#39;modal-kemaskini-prestasi&#39;)">✕</button>
    </div>
    <div class="modal-body"><div class="fg"><label>Atlet<span class="req">*</span></label><select class="inp" id="m-prestasi-edit-atlet"></select></div><div class="fg"><label>Acara<span class="req">*</span></label><select class="inp" id="m-prestasi-edit-acara"><option>Larian 100m (saat)</option><option>Lompat Jauh (m)</option><option>Lompat Tinggi (m)</option><option>Lontar Peluru (m)</option></select></div><div class="g2"><div class="fg"><label>Bulan<span class="req">*</span></label><select class="inp" id="m-prestasi-edit-bulan"></select></div><div class="fg"><label>Bacaan<span class="req">*</span></label><input class="inp" id="m-prestasi-edit-bacaan" type="number" placeholder="Contoh: 13.5"></div></div></div>
    <div class="modal-ft"><button class="btn btn-outline" onclick="closeModal(this.closest(&#39;.modal-bg&#39;).id)">Batal</button><button class="btn btn-primary" onclick="sahkanKemaskini(function(){simpanPrestasi(&#39;kemaskini&#39;)})">Simpan</button></div>
  </div>
</div>
<div class="modal-bg" id="modal-kemaskini-hadir">
  <div class="modal">
    <div class="modal-hd">
      <div><div class="modal-title">Kemaskini Kehadiran</div><div class="modal-sub">Ubah rekod kehadiran yang dipilih</div></div>
      <button class="modal-close" onclick="closeModal(&#39;modal-kemaskini-hadir&#39;)">✕</button>
    </div>
    <div class="modal-body"><div class="fg"><label>Atlet<span class="req">*</span></label><select class="inp" id="m-hadir-atlet"></select></div><div class="g2"><div class="fg"><label>Tarikh<span class="req">*</span></label><input class="inp" id="m-hadir-tarikh" type="date" placeholder=""></div><div class="fg"><label>Sesi<span class="req">*</span></label><select class="inp" id="m-hadir-sesi"><option>Sesi Pagi</option><option>Sesi Petang</option><option>Sesi Malam</option></select></div></div><div class="fg"><label>Status<span class="req">*</span></label><select class="inp" id="m-hadir-status"><option>Hadir</option><option>Tidak Hadir</option></select></div></div>
    <div class="modal-ft"><button class="btn btn-outline" onclick="closeModal(this.closest(&#39;.modal-bg&#39;).id)">Batal</button><button class="btn btn-primary" onclick="sahkanKemaskini(function(){simpanKemaskiniHadir()})">Simpan</button></div>
  </div>
</div>
<div class="modal-bg" id="modal-tambah-jurulatih">
  <div class="modal">
    <div class="modal-hd">
      <div><div class="modal-title">Tambah Jurulatih</div><div class="modal-sub">Isi maklumat jurulatih baharu</div></div>
      <button class="modal-close" onclick="closeModal(&#39;modal-tambah-jurulatih&#39;)">✕</button>
    </div>
    <div class="modal-body"><div class="fg"><label>Nama Penuh<span class="req">*</span></label><input class="inp" id="m-jurulatih-nama" type="text" placeholder="Nama penuh jurulatih"></div><div class="fg"><label>No. Kad Pengenalan<span class="req">*</span></label><input class="inp" id="m-jurulatih-kp" type="text" placeholder="Contoh: 850412-10-5566"></div><div class="g2"><div class="fg"><label>Tarikh Lahir<span class="req">*</span></label><input class="inp" id="m-jurulatih-tarikhlahir" type="date" placeholder=""></div><div class="fg"><label>Kepakaran<span class="req">*</span></label><select class="inp" id="m-jurulatih-kepakaran"><option>Pecut 100m</option><option>Pecut 200m</option><option>Lompat Jauh</option><option>Lompat Tinggi</option><option>Larian Jarak Jauh</option><option>Maraton</option></select></div></div><div class="fg"><label>Pakej Sukan<span class="req">*</span></label><select class="inp" id="m-jurulatih-pakej"></select></div><div class="g2"><div class="fg"><label>No. Telefon<span class="req">*</span></label><input class="inp" id="m-jurulatih-tel" type="tel" placeholder="012-xxxxxxx"></div><div class="fg"><label>E-mel<span class="req">*</span></label><input class="inp" id="m-jurulatih-emel" type="email" placeholder="nama@kosa.my"></div></div><hr class="divider"><p style="font-size:12.5px;font-weight:600;color:var(--tx2);margin-bottom:12px;">MAKLUMAT WARIS</p><div class="fg"><label>Nama Waris<span class="req">*</span></label><input class="inp" id="m-jurulatih-namawaris" type="text" placeholder="Nama waris terdekat"></div><div class="g2"><div class="fg"><label>No. Telefon Waris<span class="req">*</span></label><input class="inp" id="m-jurulatih-telwaris" type="tel" placeholder="012-xxxxxxx"></div><div class="fg"><label>E-mel Waris</label><input class="inp" id="m-jurulatih-emelwaris" type="email" placeholder=""></div></div></div>
    <div class="modal-ft"><button class="btn btn-outline" onclick="closeModal(this.closest(&#39;.modal-bg&#39;).id)">Batal</button><button class="btn btn-primary" onclick="simpanJurulatih(&#39;tambah&#39;)">Simpan</button></div>
  </div>
</div>
<div class="modal-bg" id="modal-kemaskini-jurulatih">
  <div class="modal">
    <div class="modal-hd">
      <div><div class="modal-title">Kemaskini Maklumat Jurulatih</div><div class="modal-sub">Ubah butiran jurulatih yang dipilih</div></div>
      <button class="modal-close" onclick="closeModal(&#39;modal-kemaskini-jurulatih&#39;)">✕</button>
    </div>
    <div class="modal-body"><div class="fg"><label>Nama Penuh<span class="req">*</span></label><input class="inp" id="m-jurulatih-edit-nama" type="text" placeholder="Nama penuh jurulatih"></div><div class="fg"><label>No. Kad Pengenalan<span class="req">*</span></label><input class="inp" id="m-jurulatih-edit-kp" type="text" placeholder="Contoh: 850412-10-5566"></div><div class="g2"><div class="fg"><label>Tarikh Lahir<span class="req">*</span></label><input class="inp" id="m-jurulatih-edit-tarikhlahir" type="date" placeholder=""></div><div class="fg"><label>Kepakaran<span class="req">*</span></label><select class="inp" id="m-jurulatih-edit-kepakaran"><option>Pecut 100m</option><option>Pecut 200m</option><option>Lompat Jauh</option><option>Lompat Tinggi</option><option>Larian Jarak Jauh</option><option>Maraton</option></select></div></div><div class="fg"><label>Pakej Sukan<span class="req">*</span></label><select class="inp" id="m-jurulatih-edit-pakej"></select></div><div class="g2"><div class="fg"><label>No. Telefon<span class="req">*</span></label><input class="inp" id="m-jurulatih-edit-tel" type="tel" placeholder="012-xxxxxxx"></div><div class="fg"><label>E-mel<span class="req">*</span></label><input class="inp" id="m-jurulatih-edit-emel" type="email" placeholder="nama@kosa.my"></div></div><hr class="divider"><p style="font-size:12.5px;font-weight:600;color:var(--tx2);margin-bottom:12px;">MAKLUMAT WARIS</p><div class="fg"><label>Nama Waris<span class="req">*</span></label><input class="inp" id="m-jurulatih-edit-namawaris" type="text" placeholder="Nama waris terdekat"></div><div class="g2"><div class="fg"><label>No. Telefon Waris<span class="req">*</span></label><input class="inp" id="m-jurulatih-edit-telwaris" type="tel" placeholder="012-xxxxxxx"></div><div class="fg"><label>E-mel Waris</label><input class="inp" id="m-jurulatih-edit-emelwaris" type="email" placeholder=""></div></div></div>
    <div class="modal-ft"><button class="btn btn-outline" onclick="closeModal(this.closest(&#39;.modal-bg&#39;).id)">Batal</button><button class="btn btn-primary" onclick="sahkanKemaskini(function(){simpanJurulatih(&#39;kemaskini&#39;)})">Simpan</button></div>
  </div>
</div>
<div class="modal-bg" id="modal-sahkan">
  <div class="modal">
    <div class="modal-hd">
      <div><div class="modal-title" id="sahkan-tajuk">Simpan Perubahan?</div><div class="modal-sub" id="sahkan-sub">Sila semak sebelum meneruskan.</div></div>
      <button class="modal-close" onclick="closeModal(&#39;modal-sahkan&#39;)">✕</button>
    </div>
    <div class="modal-body"><p style="text-align:center;color:var(--tx2);font-size:13.5px;line-height:1.65;padding:10px 0;" id="sahkan-mesej">Adakah anda pasti mahu meneruskan?</p></div>
    <div class="modal-ft"><button class="btn btn-outline" onclick="closeModal(&#39;modal-sahkan&#39;)">Batal</button>
<button class="btn btn-primary" id="sahkan-butang" onclick="teruskanSahkan()">Ya, Simpan</button>
  </div>
  </div>
</div>
<script>
/* ── Sesi pengguna & navigasi ── */
var SESI=null; // {id, nama, peranan} pengguna yang sedang log masuk
var HALAMAN_ATLET=['p-dash-atlet','p-profil-atlet','p-bayar-atlet'];
var HALAMAN_ADMIN=['p-dash-admin','p-profil-admin','p-atlet-admin','p-pakej-admin','p-bayar-admin','p-prestasi-admin','p-hadir-admin','p-jurulatih-admin'];
function perananHalaman(id){return HALAMAN_ADMIN.indexOf(id)>-1?'admin':HALAMAN_ATLET.indexOf(id)>-1?'atlet':null;}
function dashboardPeranan(){return SESI&&SESI.peranan==='admin'?'p-dash-admin':'p-dash-atlet';}
function simpanStorage(k,v){try{if(v===null)sessionStorage.removeItem(k);else sessionStorage.setItem(k,v);}catch(e){}}
function bacaStorage(k){try{return sessionStorage.getItem(k);}catch(e){return null;}}

function go(id) {
    // Halaman admin/atlet hanya boleh dibuka oleh pengguna dengan peranan yang betul.
    var perlu = perananHalaman(id);
    if (perlu && (!SESI || SESI.peranan !== perlu)) {
        id = SESI ? dashboardPeranan() : 'p-login';
        perlu = perananHalaman(id);
    }
    // Carta alir atlet: pembayaran pertama wajib dibuat sebelum boleh ke dashboard.
    if (perlu === 'atlet' && SESI.invois_daftar) {
        DAFTAR_INVOIS = SESI.invois_daftar;
        id = 'p-invois';
        toast('Sila buat pembayaran.');
    }

    document.querySelectorAll('.page').forEach(p => p.classList.remove('active'));

    var el = document.getElementById(id);

    if (el) {
        el.classList.add('active');
        window.scrollTo(0, 0);
    }

    if (SESI && perananHalaman(id)) simpanStorage('at_halaman', id);
    paparNamaPengguna();

    var pemuat = PEMUAT_HALAMAN[id];
    if (pemuat) pemuat();
}
function inisial(nama){
  return String(nama||'').trim().split(/\s+/).filter(Boolean).slice(0,2).map(function(p){return p.charAt(0);}).join('').toUpperCase()||'-';
}
// Nama & avatar di sidebar sentiasa mengikut akaun yang sedang log masuk.
function paparNamaPengguna(){
  if(!SESI)return;
  document.querySelectorAll('.sidebar-user').forEach(function(su){
    var av=su.querySelector('.av'),b=su.querySelector('b');
    if(av)av.textContent=inisial(SESI.nama);
    if(b)b.textContent=SESI.nama;
  });
}

/* ── Utiliti ── */
function esc(teks){
  return String(teks ?? '').replace(/[&<>"']/g,function(a){return {'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[a];});
}
function rm2(n){return 'RM'+Number(n||0).toLocaleString('en-MY',{minimumFractionDigits:2,maximumFractionDigits:2});}
function rm0(n){return 'RM'+Number(n||0).toLocaleString('en-MY',{maximumFractionDigits:2});}
// Panggilan API: pulangkan JSON jika berjaya, jika tidak lemparkan Error dengan mesej pelayan.
async function api(url,opts){
  var r=await fetch(url,Object.assign({credentials:'same-origin'},opts||{}));
  var j;
  try{j=await r.json();}catch(e){throw new Error('Sistem menghadapi masalah. Sila cuba lagi.');}
  if(r.status===401&&SESI){
    SESI=null;simpanStorage('at_halaman',null);
    toast('Sesi anda telah tamat. Sila log masuk semula.');go('p-login');
  }
  if(!r.ok||!j.success)throw new Error(j.message||'Permintaan gagal. Sila cuba lagi.');
  return j;
}
function postJson(url,data){
  return api(url,{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify(data)});
}
function ralat(error,mesejLalai){
  console.error(error);
  toast(error&&error.message&&error.message!=='Failed to fetch'?error.message:(mesejLalai||'Sistem tidak dapat dihubungi. Sila cuba lagi.'));
}
function bulanSemasaKod(offset){var d=new Date();d.setDate(1);d.setMonth(d.getMonth()+(offset||0));return d.getFullYear()+'-'+String(d.getMonth()+1).padStart(2,'0');}
function namaBulanKod(kod){var p=kod.split('-');return BULAN_MS[parseInt(p[1],10)-1]+' '+p[0];}
function tarikhHariIni(){var d=new Date();return d.getFullYear()+'-'+String(d.getMonth()+1).padStart(2,'0')+'-'+String(d.getDate()).padStart(2,'0');}

var PAKEJ_SESI={
  'Hari Biasa':['Sesi Petang (5.00pm – 6.15pm)','Sesi Malam (8.00pm – 9.15pm)'],
  'Hari Sabtu':['Sesi Petang (5.00pm – 6.30pm)'],
  'Lompat Tinggi':['Sesi Petang (5.00pm – 6.30pm)'],
  'Latihan Lontaran':['Sesi Malam (8.00pm – 9.00pm)'],
  'Larian Jarak Jauh (Dewasa)':['Sesi Malam (8.00pm – 9.15pm)'],
  'Larian Jarak Jauh (9-18 Tahun)':['Sesi Malam (8.00pm – 9.15pm)']
};
function updateDaftarSesi(){
  var pakej=document.getElementById('daftarPakej').value;
  var sesiSel=document.getElementById('daftarSesi');
  var opts=pakej?(PAKEJ_SESI[pakej]||sesiUntukPakej(pakej)):null;
  if(!opts||!opts.length){sesiSel.innerHTML='<option>-- Pilih sesi --</option>';return;}
  sesiSel.innerHTML=opts.map(function(s){return '<option>'+s+'</option>';}).join('');
}
// Pilihan sesi bagi pakej (nama penuh "Pakej ..."), termasuk pakej baharu yang ditambah admin.
function sesiUntukPakej(namaPakej){
  var kunci=String(namaPakej||'').replace(/^Pakej /,'');
  if(PAKEJ_SESI[kunci])return PAKEJ_SESI[kunci];
  var p=(PAKEJ_SENARAI||[]).find(function(x){return x.nama_pakej===namaPakej;});
  var jenis=p&&p.sesi?p.sesi.split('/').map(function(s){return s.trim();}).filter(Boolean):['Pagi','Petang','Malam'];
  return jenis.map(function(s){return 'Sesi '+s;});
}

/* ── Pembayaran atlet ── */
var ATLET_YURAN={sudahBayar:true};
var INVOIS_BULAN_DATA={};
var STATUS_BAYAR={
  belum:{teks:'Belum Bayar',badge:'badge-warning'},
  menunggu_sahkan:{teks:'Menunggu',badge:'badge-warning'},
  sudah:{teks:'Disahkan',badge:'badge-success'},
  ditolak:{teks:'Ditolak',badge:'badge-danger'}
};
function updateInvoisBulan(){
  var bulan=document.getElementById('bayar-bulan').value;
  var d=INVOIS_BULAN_DATA[bulan];
  if(!d)return;
  document.getElementById('invois-card-title').textContent='Invois ('+bulan+')';
  document.getElementById('invois-no').textContent=d.no;
  document.getElementById('invois-jumlah').textContent=d.jumlah;
  document.getElementById('invois-tarikh-akhir').textContent=d.tarikhAkhir;
  var badge=document.getElementById('invois-status-badge');
  badge.textContent=d.status;
  badge.className='badge '+d.badgeClass;
  // Bukti boleh dipadam selagi belum disemak admin.
  document.getElementById('invois-bukti-row').style.display=d.adaBukti?'':'none';
  document.getElementById('invois-padam-bukti').style.display=d.kod==='menunggu_sahkan'?'':'none';
}
function refreshAtletInvois(){
  // Kad invois dipaparkan selagi ada invois yang belum disahkan (termasuk yang menunggu pengesahan).
  var belum=!ATLET_YURAN.sudahBayar;
  var card=document.getElementById('invoisTerkiniCard');
  if(card)card.style.display=belum?'':'none';
  var paidMsg=document.getElementById('invoisPaidMsg');
  if(paidMsg)paidMsg.style.display=belum?'none':'flex';
  updateInvoisBulan();
}
async function muatkanPembayaranAtlet(){
  var tbody=document.getElementById('sejarah-bayar-tbody');
  try{
    var invois=(await api('api/pembayaran-atlet.php')).data;
    INVOIS_BULAN_DATA={};
    var idPertama=Math.min.apply(null,invois.map(function(i){return i.id;}));
    invois.forEach(function(i){
      var st=STATUS_BAYAR[i.status]||STATUS_BAYAR.belum;
      INVOIS_BULAN_DATA[i.bulan]={id:i.id,no:i.no,jumlah:rm2(i.jumlah),tarikhAkhir:formatTarikh(i.tarikh_akhir),status:st.teks,badgeClass:st.badge,kod:i.status,adaBukti:i.ada_bukti,pertama:i.id===idPertama};
    });
    var belumSah=invois.filter(function(i){return i.status!=='sudah';});
    var tertunggak=invois.filter(function(i){return i.status==='belum'||i.status==='ditolak';});
    ATLET_YURAN.sudahBayar=belumSah.length===0;
    var sel=document.getElementById('bayar-bulan');
    var dipilih=sel.value;
    sel.innerHTML=invois.map(function(i){return '<option>'+esc(i.bulan)+'</option>';}).join('');
    if(INVOIS_BULAN_DATA[dipilih])sel.value=dipilih;
    else if(tertunggak.length)sel.value=tertunggak[tertunggak.length-1].bulan;
    else if(belumSah.length)sel.value=belumSah[belumSah.length-1].bulan;
    tbody.innerHTML=invois.length?invois.map(function(i){
      var st=STATUS_BAYAR[i.status]||STATUS_BAYAR.belum;
      var tebal=(i.status==='belum'||i.status==='ditolak')?'font-weight:600;':'';
      var tarikh=i.tarikh_bayar?'<td>'+formatTarikh(i.tarikh_bayar)+'</td>':'<td style="color:var(--tx3);">–</td>';
      return '<tr><td style="'+tebal+'">'+esc(i.bulan)+'</td><td>'+esc(i.pakej)+'</td><td style="'+tebal+'">'+rm2(i.jumlah)+'</td>'+tarikh+'<td><span class="badge '+st.badge+'">'+st.teks+'</span></td>'+
        (i.ada_bukti?'<td><a class="link" style="font-size:12.5px;" onclick="lihatBukti('+i.id+')">Lihat</a></td>':'<td style="color:var(--tx3);">–</td>')+'</tr>';
    }).join(''):'<tr><td colspan="6" style="text-align:center;color:var(--tx3);padding:24px;">Tiada rekod pembayaran.</td></tr>';
    refreshAtletInvois();
  }catch(error){
    tbody.innerHTML='<tr><td colspan="6" style="text-align:center;padding:24px;">Data gagal dimuatkan. Sila cuba lagi.</td></tr>';
    ralat(error);
  }
}
function pilihFailBukti(){
  var d=INVOIS_BULAN_DATA[document.getElementById('bayar-bulan').value];
  if(!d){toast('Tiada invois untuk dibayar.');return;}
  if(d.kod==='sudah'){toast('Invois ini telah disahkan. Tiada bayaran diperlukan.');return;}
  document.getElementById('bukti-input').click();
}
async function muatNaikBukti(pembayaranId,fail){
  if(!fail)return false;
  if(fail.size>5*1024*1024){toast('Gagal muat naik. Saiz fail melebihi 5MB.');return false;}
  var fd=new FormData();
  fd.append('pembayaran_id',pembayaranId);
  fd.append('bukti',fail);
  try{
    var res=await api('api/upload-bukti.php',{method:'POST',body:fd});
    toast(res.message);
    return true;
  }catch(error){ralat(error,'Gagal muat naik. Sistem tidak dapat dihubungi.');return false;}
}
async function hantarBukti(input){
  var d=INVOIS_BULAN_DATA[document.getElementById('bayar-bulan').value];
  var fail=input.files[0];
  input.value='';
  if(!d||!fail)return;
  if(await muatNaikBukti(d.id,fail))muatkanPembayaranAtlet();
}
function lihatBuktiSaya(){
  var d=INVOIS_BULAN_DATA[document.getElementById('bayar-bulan').value];
  if(d)lihatBukti(d.id);
}
function padamBuktiSaya(){
  var d=INVOIS_BULAN_DATA[document.getElementById('bayar-bulan').value];
  if(!d)return;
  mintaSahkan({
    tajuk:'Padam Bukti Pembayaran?',
    sub:'Tindakan ini tidak boleh dibatalkan.',
    mesej:d.pertama
      ?'Bukti yuran pendaftaran akan dipadam dan status anda kembali <strong>Belum Berdaftar</strong>.<br>Anda perlu memuat naik bukti pembayaran baharu dengan segera.'
      :'Bukti pembayaran bagi '+esc(d.no)+' akan dipadam.<br>Anda perlu memuat naik bukti pembayaran baharu.',
    butang:'Ya, Padam',bahaya:true
  },function(){return teruskanPadamBukti(d);});
}
async function teruskanPadamBukti(d){
  try{
    var res=await postJson('api/padam-bukti.php',{pembayaran_id:d.id});
    toast(res.message);
    // Bukti yuran pendaftaran dipadam: atlet kembali "Belum Berdaftar" dan mesti membuat pembayaran semula.
    if(d.pertama){
      SESI=(await api('api/sesi.php')).data||SESI;
      go('p-dash-atlet');
      return;
    }
    muatkanPembayaranAtlet();
  }catch(error){ralat(error);}
}

function togolKataLaluan(btn){
  var inp=btn.parentNode.querySelector('input');
  var tunjuk=inp.type==='password';
  inp.type=tunjuk?'text':'password';
  btn.classList.toggle('on',tunjuk);
  btn.setAttribute('aria-label',tunjuk?'Sembunyi kata laluan':'Tunjuk kata laluan');
}

/* ── Pendaftaran (carta alir atlet, Rajah 32) ── */
var DAFTAR_INVOIS=null;
function dataDaftar(){
  var nilai=function(id){return (document.getElementById(id).value||'').trim();};
  return {
    email:nilai('daftar-email'),kata_laluan:document.getElementById('daftar-pass').value||'',
    kata_laluan_sahkan:document.getElementById('daftar-pass-sahkan').value||'',
    pakej:document.getElementById('daftarPakej').value,nama:nilai('daftar-nama'),no_kp:nilai('daftar-kp'),
    tarikh_lahir:document.getElementById('daftar-tarikhlahir').value,
    nama_waris:nilai('daftar-namapenjaga'),no_telefon_waris:nilai('daftar-telpenjaga'),
    emel_waris:nilai('daftar-emelpenjaga'),sekolah:nilai('daftar-sekolah'),
    sesi:document.getElementById('daftarSesi').value
  };
}
// Setiap langkah disemak oleh pelayan sebelum ke langkah seterusnya.
async function semakLangkahDaftar(langkah){
  var seterusnya={akaun:'p-daftar2',atlet:'p-daftar3',waris:'p-bersetuju'}[langkah];
  var data=dataDaftar();
  data.semak=langkah;
  try{
    await postJson('api/daftar.php',data);
    if(langkah==='atlet')updateDaftarSesi();
    go(seterusnya);
  }catch(error){ralat(error,'Pendaftaran tidak berjaya. Sila cuba lagi.');}
}
var PERSETUJUAN=true;
function pilihPersetujuan(setuju){
  PERSETUJUAN=setuju;
  [['r-agree',setuju],['r-disagree',!setuju]].forEach(function(x){
    var bulat=document.querySelector('#'+x[0]+' .radio-bulat');
    document.getElementById(x[0]).classList.toggle('on',x[1]);
    bulat.style.borderColor=x[1]?'var(--pri)':'var(--border-d)';
    bulat.style.background=x[1]?'var(--pri)':'var(--surface)';
  });
}
function teruskanPersetujuan(){
  if(!PERSETUJUAN){toast('Anda perlu bersetuju untuk mengambil bahagian bagi meneruskan pendaftaran.');return;}
  go('p-deklarasi');
}
// Pakej baharu yang ditambah admin turut dipaparkan dalam borang pendaftaran.
async function muatPakejDaftar(){
  try{
    var senarai=await muatPakejSenarai();
    var sel=document.getElementById('daftarPakej');
    // Buang pakej yang telah dipadam dan betulkan harga yang telah ditukar oleh admin.
    Array.from(sel.options).slice(1).forEach(function(o){
      var p=senarai.find(function(x){return x.nama_pakej==='Pakej '+o.value||x.nama_pakej===o.value;});
      if(p)o.textContent=o.textContent.replace(/RM[\d,.]+\/bulan$/,rm0(p.harga)+'/bulan');else o.remove();
    });
    var ada=Array.from(sel.options).map(function(o){return o.value.indexOf('Pakej ')===0?o.value:'Pakej '+o.value;});
    senarai.forEach(function(p){
      if(ada.indexOf(p.nama_pakej)<0){
        sel.add(new Option(p.nama_pakej+' ('+(p.sukan||'')+', '+(p.hari||'')+') — '+rm0(p.harga)+'/bulan',p.nama_pakej));
        ada.push(p.nama_pakej);
      }
    });
  }catch(error){console.error(error);}
}
async function daftarAction(){
  var setuju=document.getElementById('deklarasi-setuju');
  if(!setuju || !setuju.checked){toast('Sila tandakan persetujuan terma dan syarat.');return;}
  var button=document.querySelector('#p-deklarasi button.btn-dark');
  if(button)button.disabled=true;
  try{
    var result=await postJson('api/daftar.php',dataDaftar());
    SESI={id:result.data.id,nama:result.data.nama,peranan:'atlet',invois_daftar:result.data.invois_daftar};
    DAFTAR_INVOIS=result.data.invois_daftar;
    ['daftar-pass','daftar-pass-sahkan'].forEach(function(i){var e=document.getElementById(i);e.value='';e.type='password';e.parentNode.querySelector('.pass-toggle').classList.remove('on');});
    toast('Pendaftaran berjaya disimpan!');
    go('p-invois');
  }catch(error){
    ralat(error,'Pendaftaran tidak berjaya. Sila cuba lagi.');
  }finally{
    if(button)button.disabled=false;
  }
}
function paparInvoisPendaftaran(){
  var i=DAFTAR_INVOIS;
  if(!i)return;
  document.getElementById('daftar-inv-no').textContent=i.no;
  document.getElementById('daftar-inv-nama').textContent=i.nama;
  document.getElementById('daftar-inv-pakej').textContent=i.pakej;
  document.getElementById('daftar-inv-baju').textContent=rm2(i.baju);
  document.getElementById('daftar-inv-yuran').textContent=rm2(i.yuran);
  document.getElementById('daftar-inv-tarikh').textContent=formatTarikh(i.tarikh_akhir);
  document.getElementById('daftar-inv-jumlah').textContent=rm2(i.jumlah);
  var badge=document.querySelector('#p-invois .inv-head .badge');
  badge.textContent=i.status==='ditolak'?'Bukti Ditolak':'Belum Bayar';
  badge.className='badge '+(i.status==='ditolak'?'badge-danger':'badge-warning');
}
async function hantarBuktiPendaftaran(input){
  var fail=input.files[0];
  input.value='';
  if(!fail)return;
  if(!DAFTAR_INVOIS||!SESI){toast('Sila log masuk untuk memuat naik bukti pembayaran.');go('p-login');return;}
  if(await muatNaikBukti(DAFTAR_INVOIS.id,fail)){
    SESI.invois_daftar=null;
    DAFTAR_INVOIS=null;
    toast('Bukti pembayaran dimuat naik. Pendaftaran anda sedang diproses.');
    setTimeout(()=>go('p-dash-atlet'),1600);
  }
}

/* ── Log masuk / log keluar ── */
async function loginAction() {
  var seg = document.querySelector('.seg-btn.on');
  var peranan = seg && seg.id === 'seg-admin' ? 'admin' : 'atlet';

  var noKP = (document.getElementById('login-kp').value || '').trim();
  var password = document.getElementById('login-pass').value || '';

  if (!noKP || !password) {
    toast(peranan === 'admin' ? 'Sila masukkan e-mel dan kata laluan.' : 'Sila masukkan e-mel atau No. KP dan kata laluan.');
    return;
  }

  var button = document.querySelector('#p-login button.btn-dark');
  if (button) button.disabled = true;

  try {
    var response = await fetch('api/login.php', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json'
      },
      body: JSON.stringify({
        no_kp: noKP,
        password: password,
        peranan: peranan
      })
    });

    var result = await response.json();

    if (!response.ok || !result.success) {
      toast(result.message || 'Log masuk gagal. Sila semak maklumat anda.');
      return;
    }

    SESI = result.data;
    document.getElementById('login-pass').value = '';
    toast('Log masuk berjaya!');

    if (peranan === 'admin') {
      go('p-dash-admin');
    } else {
      go('p-dash-atlet');
    }

  } catch (error) {
    console.error(error);
    toast('Sistem tidak dapat dihubungi. Sila cuba sebentar lagi.');
  } finally {
    if (button) button.disabled = false;
  }
}
function setSeg(r) {
  document.getElementById('seg-atlet').classList.toggle('on', r === 'atlet');
  document.getElementById('seg-admin').classList.toggle('on', r === 'admin');

  var label = document.querySelector('#p-login .fg label');
  var input = document.getElementById('login-kp');

  if (r === 'admin') {
    label.innerHTML = 'E-mel<span class="req">*</span>';
    input.placeholder = 'Masukkan e-mel Admin';
    input.type = 'email';
  } else {
    label.innerHTML = 'E-mel / No. Kad Pengenalan<span class="req">*</span>';
    input.placeholder = 'Masukkan e-mel atau No. KP';
    input.type = 'text';
  }
}
// Carta alir: lupa kata laluan -> masukkan e-mel berdaftar -> terima kata laluan baharu.
async function lupaKataLaluan(){
  var email=(document.getElementById('lupa-email').value||'').trim();
  if(!email){toast('Sila masukkan alamat e-mel berdaftar.');return;}
  var button=document.querySelector('#p-lupa button.btn-dark');
  if(button)button.disabled=true;
  try{
    var res=await postJson('api/lupa-kata-laluan.php',{email:email});
    toast(res.message);
    document.getElementById('lupa-email').value='';
    setTimeout(function(){go('p-login');},2200);
  }catch(error){ralat(error);}
  finally{if(button)button.disabled=false;}
}
async function logoutAction() {
  // Logo dan "Kembali" pada halaman awam juga memanggil fungsi ini: jika belum log masuk, terus ke laman utama.
  if (!SESI) {
    go('p-landing');
    return;
  }

  try {
    const response = await fetch('api/logout.php', {
      method: 'POST'
    });

    const result = await response.json();

    if (!response.ok || !result.success) {
      toast('Log keluar gagal. Sila cuba lagi.');
      return;
    }

    // Muat semula halaman supaya tiada data pengguna sebelumnya kekal dalam paparan.
    SESI = null;
    simpanStorage('at_halaman', null);
    simpanStorage('at_toast', 'Log keluar berjaya!');
    location.reload();

  } catch (error) {
    console.error(error);
    toast('Sistem tidak dapat dihubungi. Sila cuba lagi.');
  }
}

/* ── Profil atlet ── */
async function muatkanProfilAtlet() {
  try {
    const response = await fetch('api/profil-atlet.php');
    const result = await response.json();

    if (!response.ok || !result.success) {
      toast(result.message || 'Maklumat profil gagal dimuatkan.');
      return;
    }

    const atlet = result.data;

    document.getElementById('profil-atlet-kp').value =
      atlet.no_kp || '';

    document.getElementById('profil-atlet-tarikhlahir').value =
      atlet.tarikh_lahir || '';

    document.getElementById('profil-atlet-pakej').value =
      atlet.pakej || '';

    document.getElementById('profil-atlet-sesi').value =
      atlet.sesi || '';

    document.getElementById('profil-atlet-nama').value =
      atlet.nama || '';

    document.getElementById('profil-atlet-telwaris').value =
      atlet.no_telefon_waris || '';

    document.getElementById('profil-atlet-namawaris').value =
      atlet.nama_waris || '';

    document.getElementById('profil-atlet-sekolah').value =
      atlet.sekolah || '';

    document.getElementById('profil-atlet-emel').value =
      atlet.email || '';

    ['profil-atlet-pass-lama','profil-atlet-pass-baru','profil-atlet-pass-sahkan'].forEach(function(i){var e=document.getElementById(i);e.value='';e.type='password';e.parentNode.querySelector('.pass-toggle').classList.remove('on');});

  } catch (error) {
    console.error(error);
    toast('Tidak dapat memuatkan profil atlet.');
  }
}
// Paparan halaman "Profil Saya" atlet.
async function muatkanHalamanProfilAtlet(){
  try{
    var a=(await api('api/profil-atlet.php')).data;
    var isi=function(id,v){document.getElementById(id).textContent=(v===null||v===undefined||v==='')?'-':v;};
    document.getElementById('atlet-avatar').textContent=inisial(a.nama);
    isi('atlet-nama',a.nama);
    isi('atlet-nama-penuh',a.nama);
    isi('atlet-no-kp',a.no_kp);
    isi('atlet-tarikh-lahir',a.tarikh_lahir?formatTarikh(a.tarikh_lahir):'');
    isi('atlet-pakej',a.pakej);
    isi('atlet-sesi',a.sesi);
    isi('atlet-nama-waris',a.nama_waris);
    isi('atlet-tel-waris',a.no_telefon_waris);
    isi('atlet-emel',a.email);
    isi('atlet-sekolah',a.sekolah);
    // Kategori atlet mengikut resit yuran pendaftaran dan tempoh pendaftaran.
    var badge=document.querySelector('#p-profil-atlet .profile-hd .badge');
    var kat=KATEGORI_ATLET[a.kategori]||KATEGORI_ATLET.belum;
    badge.textContent=kat.teks;
    badge.className='badge '+kat.badge;
  }catch(error){ralat(error,'Maklumat profil gagal dimuatkan.');}
}
var ADMIN_PROFIL=null;
async function muatkanProfilAdmin() {
    try {
        const response = await fetch('api/profil-admin.php', {
            method: 'GET',
            credentials: 'same-origin'
        });

        const result = await response.json();

        if (!response.ok || !result.success) {
            console.error('Gagal memuatkan profil admin:', result.message);
            return;
        }

        const admin = result.data;
        ADMIN_PROFIL = admin;

        const isi = function(id, nilai) {
            const el = document.getElementById(id);
            if (el) el.textContent = nilai || '-';
        };

        isi('admin-nama', admin.nama);
        isi('admin-nama-penuh', admin.nama);
        isi('admin-no-kp', admin.no_kp);
        isi('admin-tarikh-lahir', admin.tarikh_lahir ? formatTarikh(admin.tarikh_lahir) : '');
        isi('admin-no-telefon', admin.telefon);
        isi('admin-emel', admin.email);

        const avatarElement = document.getElementById('admin-avatar');
        if (avatarElement) {
            avatarElement.textContent = inisial(admin.nama || 'AD');
        }

    } catch (error) {
        console.error('Ralat memuatkan profil admin:', error);
    }
}
async function isiModalProfilAdmin(){
  if(!ADMIN_PROFIL)await muatkanProfilAdmin();
  var a=ADMIN_PROFIL||{};
  document.getElementById('profil-admin-kp').value=a.no_kp||'';
  document.getElementById('profil-admin-tarikhlahir').value=a.tarikh_lahir||'';
  document.getElementById('profil-admin-nama').value=a.nama||'';
  document.getElementById('profil-admin-tel').value=a.telefon||'';
  document.getElementById('profil-admin-emel').value=a.email||'';
  ['profil-admin-pass-lama','profil-admin-pass-baru','profil-admin-pass-sahkan'].forEach(function(i){var e=document.getElementById(i);e.value='';e.type='password';e.parentNode.querySelector('.pass-toggle').classList.remove('on');});
}
async function simpanProfilAdmin(){
  var data={
    nama:document.getElementById('profil-admin-nama').value.trim(),
    no_kp:document.getElementById('profil-admin-kp').value.trim(),
    tarikh_lahir:document.getElementById('profil-admin-tarikhlahir').value,
    telefon:document.getElementById('profil-admin-tel').value.trim(),
    email:document.getElementById('profil-admin-emel').value.trim(),
    pass_lama:document.getElementById('profil-admin-pass-lama').value,
    pass_baru:document.getElementById('profil-admin-pass-baru').value,
    pass_sahkan:document.getElementById('profil-admin-pass-sahkan').value
  };
  if(!data.nama||!data.email){toast('Gagal kemaskini maklumat. Sila lengkapkan nama dan e-mel.');return;}
  try{
    var res=await postJson('api/kemaskini-profil-admin.php',data);
    ADMIN_PROFIL=null;
    SESI.nama=data.nama;
    paparNamaPengguna();
    closeModal('modal-kemaskini-admin-profil');
    toast(res.message);
    muatkanProfilAdmin();
  }catch(error){ralat(error);}
}
async function simpanProfilAtlet() {
  const nama = document.getElementById('profil-atlet-nama').value.trim();
  const telefon = document.getElementById('profil-atlet-telwaris').value.trim();
  const email = document.getElementById('profil-atlet-emel').value.trim();
  const namaWaris = document.getElementById('profil-atlet-namawaris').value.trim();
  const sekolah = document.getElementById('profil-atlet-sekolah').value.trim();

  const passLama = document.getElementById('profil-atlet-pass-lama').value;
  const passBaru = document.getElementById('profil-atlet-pass-baru').value;
  const passSahkan = document.getElementById('profil-atlet-pass-sahkan').value;

  if (!nama || !namaWaris || !telefon || !email) {
    toast('Gagal kemaskini maklumat. Sila lengkapkan nama, nama ibu/bapa, telefon waris dan e-mel.');
    return;
  }

  if ((passLama || passBaru || passSahkan) && passBaru !== passSahkan) {
    toast('Gagal kemaskini kata laluan. Pengesahan kata laluan baharu tidak sama.');
    return;
  }

  try {
    const response = await fetch('api/kemaskini-profil.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({
        nama: nama,
        no_telefon_waris: telefon,
        email: email,
        nama_waris: namaWaris,
        sekolah: sekolah,
        pass_lama: passLama,
        pass_baru: passBaru,
        pass_sahkan: passSahkan
      })
    });

    const result = await response.json();

    if (!response.ok || !result.success) {
      toast(result.message || 'Gagal kemaskini maklumat.');
      return;
    }

    toast(result.message || 'Profil berjaya dikemaskini!');
    closeModal('modal-kemaskini-atlet-profil');
    SESI.nama = nama;
    paparNamaPengguna();
    muatkanHalamanProfilAtlet();

  } catch (error) {
    console.error(error);
    toast('Sistem tidak dapat dihubungi. Sila cuba lagi.');
  }
}

/* ── Pengurusan atlet (admin) ── */
async function simpanKemaskiniAtlet() {
  const nama = document.getElementById('m-atlet-nama').value.trim();
  const noKP = document.getElementById('m-atlet-kp').value.trim();
  const tarikhLahir = document.getElementById('m-atlet-tarikhlahir').value;
  const pakej = document.getElementById('m-atlet-pakej').value;
  const sesi = document.getElementById('m-atlet-sesi').value;
  const telefon = document.getElementById('m-atlet-telwaris').value.trim();
  const email = document.getElementById('m-atlet-emel').value.trim();

  if (!nama || !noKP || !tarikhLahir || !pakej || !sesi || !telefon || !email) {
    toast('Gagal kemaskini maklumat. Sila lengkapkan semua maklumat.');
    return;
  }

  try {
    const response = await fetch('api/kemaskini-atlet.php', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json'
      },
      body: JSON.stringify({
        id: atletUntukDikemaskini,
        nama: nama,
        no_kp: noKP,
        tarikh_lahir: tarikhLahir,
        pakej: pakej,
        sesi: sesi,
        no_telefon_waris: telefon,
        email: email
      })
    });

    const result = await response.json();

    if (!response.ok || !result.success) {
      toast(result.message || 'Gagal kemaskini maklumat.');
      return;
    }

    closeModal('modal-kemaskini-atlet');
    toast('Maklumat atlet berjaya dikemaskini!');

    await loadAtlet();

  } catch (error) {
    console.error(error);
    toast('Sistem tidak dapat dihubungi. Sila cuba lagi.');
  }
}

function openModal(id) {
  document.getElementById(id).classList.add('open');

  if (id === 'modal-kemaskini-atlet-profil') {
    muatkanProfilAtlet();
  } else if (id === 'modal-kemaskini-admin-profil') {
    isiModalProfilAdmin();
  } else if (id === 'modal-tambah-pakej') {
    ['m-pakej-nama','m-pakej-sukan','m-pakej-hari','m-pakej-yuran','m-pakej-poster'].forEach(function(i){document.getElementById(i).value='';});
  } else if (id === 'modal-tambah-prestasi') {
    sediaModalPrestasi();
  } else if (id === 'modal-tambah-jurulatih') {
    ['nama','kp','tarikhlahir','pakej','tel','emel','namawaris','telwaris','emelwaris'].forEach(function(f){document.getElementById('m-jurulatih-'+f).value='';});
  }
}
function closeModal(id){document.getElementById(id).classList.remove('open');}

/* ── Pengesahan sebelum simpan / padam ── */
var SAHKAN_FN=null;
function mintaSahkan(o,fn){
  document.getElementById('sahkan-tajuk').textContent=o.tajuk||'Simpan Perubahan?';
  document.getElementById('sahkan-sub').textContent=o.sub||'Sila semak sebelum meneruskan.';
  document.getElementById('sahkan-mesej').innerHTML=o.mesej||'Adakah anda pasti mahu menyimpan perubahan ini?';
  var b=document.getElementById('sahkan-butang');
  b.textContent=o.butang||'Ya, Simpan';
  b.className='btn '+(o.bahaya?'btn-danger':'btn-primary');
  SAHKAN_FN=fn;
  openModal('modal-sahkan');
}
function sahkanKemaskini(fn){mintaSahkan({},fn);}
async function teruskanSahkan(){
  var fn=SAHKAN_FN;SAHKAN_FN=null;
  closeModal('modal-sahkan');
  if(fn)await fn();
}
document.querySelectorAll('.modal-bg').forEach(m=>{m.onclick=function(e){if(e.target===this)this.classList.remove('open');};});
var toastT;
function toast(msg){var t=document.getElementById('toast');t.textContent=msg;t.classList.add('show');clearTimeout(toastT);toastT=setTimeout(()=>t.classList.remove('show'),Math.max(2200,String(msg).length*60));}

/* ── Padam (modal dikongsi oleh semua modul) ── */
var PADAM_SASARAN=null; // {jenis, id}
function pilihPadam(jenis,id){PADAM_SASARAN={jenis:jenis,id:id};openModal('modal-padam');}
async function sahkanPadam(){
  if(!PADAM_SASARAN){toast('Sila pilih rekod yang hendak dipadam.');return;}
  var s=PADAM_SASARAN;
  if(s.jenis==='atlet'){await padamAtlet();return;}
  try{
    var res;
    if(s.jenis==='pakej'){
      var fd=new FormData();fd.append('aksi','padam');fd.append('id',s.id);
      res=await api('api/pakej.php',{method:'POST',body:fd});
      loadPakej();
    }else if(s.jenis==='jurulatih'){
      res=await postJson('api/jurulatih.php',{aksi:'padam',id:s.id});
      loadJurulatih();
    }else if(s.jenis==='prestasi'){
      res=await postJson('api/prestasi.php',{aksi:'padam',id:s.id});
      loadPrestasi();
    }else if(s.jenis==='hadir'){
      res=await postJson('api/mark-hadir.php',{tarikh:s.id.tarikh,rekod:[{atlet_id:s.id.atlet_id,status:''}]});
      res.message='Rekod kehadiran berjaya dipadam.';
      loadHadir();
    }
    closeModal('modal-padam');
    PADAM_SASARAN=null;
    toast(res.message);
  }catch(error){ralat(error);}
}

/* ── Kehadiran (admin) ── */
var HADIR_STATE=[];
var HADIR_ROWS=[];
function hadirBadge(status){return status==='hadir'?'<span class="badge badge-success">Hadir</span>':status==='tidak'?'<span class="badge badge-danger">Tidak Hadir</span>':'<span class="badge badge-default">Belum Ditanda</span>';}
function markHadir(el,i,status){
  var tr=el.closest('tr');
  var nxt=HADIR_STATE[i]===status?'':status;
  HADIR_STATE[i]=nxt;
  tr.querySelector('.hadir-btn').classList.toggle('on',nxt==='hadir');
  tr.querySelector('.tidak-btn').classList.toggle('on',nxt==='tidak');
  var sc=tr.querySelector('.st-cell');
  if(sc)sc.innerHTML=hadirBadge(nxt);
  updateCount();
}
function tickAll(){var rows=document.querySelectorAll('#hadir-tbody tr[data-i]');rows.forEach(function(tr){if(tr.style.display==='none')return;var i=+tr.dataset.i;tr.querySelector('.hadir-btn').classList.add('on');tr.querySelector('.tidak-btn').classList.remove('on');HADIR_STATE[i]='hadir';var sc=tr.querySelector('.st-cell');if(sc)sc.innerHTML=hadirBadge('hadir');});updateCount();}
function updateCount(){
  var rows=document.querySelectorAll('#hadir-tbody tr[data-i]');
  var visible=0,present=0;
  rows.forEach(function(tr){
    if(tr.style.display==='none')return;
    visible++;
    if(HADIR_STATE[+tr.dataset.i]==='hadir')present++;
  });
  var el=document.getElementById('hadir-count');if(el)el.textContent=present;
  var totalEl=document.getElementById('hadir-total');if(totalEl)totalEl.textContent=visible;
}
function filterHadir(){
  var pk=document.getElementById('hadir-pakej-filter').value;
  var ss=document.getElementById('hadir-sesi-filter').value;
  document.querySelectorAll('#hadir-tbody tr[data-i]').forEach(function(tr){
    var okPakej=pk==='Semua Pakej'||tr.dataset.pakej===pk;
    var okSesi=ss==='Semua Sesi'||tr.dataset.sesi.indexOf(ss)===0;
    tr.style.display=(okPakej&&okSesi)?'':'none';
  });
  updateCount();
}
function setHadirView(v){
  document.getElementById('seg-hadir-tanda').classList.toggle('on',v==='tanda');
  document.getElementById('seg-hadir-laporan').classList.toggle('on',v==='laporan');
  document.getElementById('hadir-view-tanda').style.display=v==='tanda'?'':'none';
  document.getElementById('hadir-view-laporan').style.display=v==='laporan'?'':'none';
  if(v==='laporan'){segarLaporan();}
}
function setLaporanView(v){
  document.getElementById('seg-laporan-individu').classList.toggle('on',v==='individu');
  document.getElementById('seg-laporan-keseluruhan').classList.toggle('on',v==='keseluruhan');
  document.getElementById('laporan-view-individu').style.display=v==='individu'?'':'none';
  document.getElementById('laporan-view-keseluruhan').style.display=v==='keseluruhan'?'':'none';
}
function hariLatihanSemuaPakej(){
  return hariLatihanIndeks((PAKEJ_SENARAI||[]).map(function(p){return p.hari;}).join(' '));
}
function paparInfoHariLatihan(tarikh){
  var el=document.getElementById('hadir-info-hari');
  if(!PAKEJ_SENARAI){el.textContent='';return;}
  var hariNo=new Date(tarikh+'T00:00:00').getDay(),nama=HARI_MINGGU[hariNo];
  var pakej=PAKEJ_SENARAI.filter(function(p){return hariLatihanIndeks(p.hari).indexOf(hariNo)>-1;}).map(function(p){return p.nama_pakej;});
  var semua=PAKEJ_SENARAI.map(function(p){return p.hari;}).join(' ');
  var seterusnya=latihanSeterusnya(semua,'');
  el.innerHTML=(pakej.length
    ?'<strong>'+nama+'</strong> — sesi latihan: '+esc(pakej.join(', '))+'.'
    :'<strong style="color:var(--rd);">Tiada sesi latihan dijadualkan pada hari '+nama+'.</strong>')+
    ' Sesi seterusnya: <strong>'+esc(seterusnya)+'</strong>';
}
async function loadHadirHalaman(){
  if(!PAKEJ_SENARAI){try{await muatPakejSenarai();}catch(e){}}
  // Dibuka pada tarikh hari ini; tarikh lepas boleh dipilih, tarikh akan datang tidak.
  var t=document.getElementById('hadir-tarikh');
  t.value=tarikhHariIni();
  t.max=tarikhHariIni();
  // Dibuka pada hari latihan terkini (hari ini jika ada latihan).
  var h=hariLatihanSemuaPakej();
  if(h.length){var d=new Date();for(var n=0;n<7&&h.indexOf(d.getDay())<0;n++)d.setDate(d.getDate()-1);t.value=isoTarikh(d);}
  document.getElementById('m-hadir-tarikh').max=tarikhHariIni();
  sediaBulanLaporan();
  loadHadir();
  if(document.getElementById('hadir-view-laporan').style.display!=='none')segarLaporan();
}
async function loadHadir(){
  var tbody=document.getElementById('hadir-tbody');
  var tarikh=document.getElementById('hadir-tarikh').value;
  if(!tarikh){toast('Sila pilih tarikh latihan.');return;}
  paparInfoHariLatihan(tarikh);
  try{
    var d=(await api('api/get-hadir.php?tarikh='+encodeURIComponent(tarikh))).data;
    HADIR_ROWS=d.atlet;
    HADIR_STATE=d.atlet.map(function(a){return a.status||'';});
    tbody.innerHTML=d.atlet.length?d.atlet.map(function(a,i){
      var pct=a.peratus,warna=pctColor(pct),kelas=pct==null?'':pct>=80?'':pct>=60?'warn':'danger';
      return '<tr data-i="'+i+'" data-pakej="'+esc(a.pakej)+'" data-sesi="'+esc(a.sesi||'')+'">'+
        '<td style="font-weight:500;">'+esc(a.nama)+'</td><td>'+esc(a.pakej)+'</td>'+
        '<td style="text-align:center;"><span class="tick2 hadir-btn'+(a.status==='hadir'?' on':'')+'" onclick="markHadir(this,'+i+',\'hadir\')">✓</span><span class="tick2 tidak-btn'+(a.status==='tidak'?' on':'')+'" onclick="markHadir(this,'+i+',\'tidak\')">✗</span></td>'+
        '<td style="text-align:center;"><div style="font-weight:600;color:'+warna+';margin-bottom:4px;">'+(pct==null?'–':pct+'%')+'</div>'+
        '<div class="prog-wrap" style="width:80px;margin:0 auto;"><div class="prog '+kelas+'" style="width:'+(pct||0)+'%;"></div></div></td>'+
        '<td style="text-align:center;" class="st-cell">'+hadirBadge(a.status)+'</td>'+
        '<td><button class="ic-btn" style="color:var(--pri-d)" onclick="bukaKemaskiniHadir('+i+')"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 20h4L19 9l-4-4L4 16z"/><path d="M14 6l4 4"/></svg></button><button class="ic-btn" style="color:var(--rd)" onclick="padamHadir('+i+')"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 7h16M10 11v6M14 11v6M6 7l1 13h10l1-13M9 7V4h6v3"/></svg></button></td></tr>';
    }).join(''):'<tr><td colspan="6" style="text-align:center;color:var(--tx3);padding:24px;">Tiada atlet yang ada latihan pada tarikh ini.</td></tr>';
    filterHadir();
  }catch(error){
    tbody.innerHTML='<tr><td colspan="6" style="text-align:center;padding:24px;">Data gagal dimuatkan. Sila cuba lagi.</td></tr>';
    ralat(error);
  }
}
async function simpanKehadiran(){
  var tarikh=document.getElementById('hadir-tarikh').value;
  if(!tarikh){toast('Sila pilih tarikh latihan.');return;}
  if(!HADIR_ROWS.length){toast('Tiada atlet untuk ditanda.');return;}
  mintaSahkan({tajuk:'Simpan Kehadiran?',mesej:'Kehadiran bagi '+formatTarikh(tarikh)+' akan disimpan.<br>Adakah anda pasti?'},function(){return hantarKehadiran(tarikh);});
}
async function hantarKehadiran(tarikh){
  try{
    var res=await postJson('api/mark-hadir.php',{tarikh:tarikh,rekod:HADIR_ROWS.map(function(a,i){return {atlet_id:a.id,status:HADIR_STATE[i]||''};})});
    toast(res.message);
    loadHadir();
  }catch(error){ralat(error);}
}
function bukaKemaskiniHadir(i){
  var a=HADIR_ROWS[i];
  var sel=document.getElementById('m-hadir-atlet');
  sel.innerHTML=HADIR_ROWS.map(function(x){return '<option value="'+x.id+'">'+esc(x.nama)+'</option>';}).join('');
  sel.value=a.id;
  document.getElementById('m-hadir-tarikh').value=document.getElementById('hadir-tarikh').value;
  document.getElementById('m-hadir-status').value=HADIR_STATE[i]==='tidak'?'Tidak Hadir':'Hadir';
  openModal('modal-kemaskini-hadir');
}
async function simpanKemaskiniHadir(){
  var atletId=document.getElementById('m-hadir-atlet').value;
  var tarikh=document.getElementById('m-hadir-tarikh').value;
  var status=document.getElementById('m-hadir-status').value==='Tidak Hadir'?'tidak':'hadir';
  if(!atletId||!tarikh){toast('Gagal kemaskini maklumat. Sila lengkapkan atlet dan tarikh.');return;}
  try{
    var res=await postJson('api/mark-hadir.php',{tarikh:tarikh,rekod:[{atlet_id:+atletId,status:status}]});
    closeModal('modal-kemaskini-hadir');
    toast(res.message);
    loadHadir();
  }catch(error){ralat(error);}
}
function padamHadir(i){
  if(!HADIR_STATE[i]){toast('Tiada rekod kehadiran untuk dipadam pada tarikh ini.');return;}
  pilihPadam('hadir',{atlet_id:HADIR_ROWS[i].id,tarikh:document.getElementById('hadir-tarikh').value});
}
var HADIR_PAKEJ={};   // id atlet -> pakej
var HADIR_NAMA={};    // id atlet -> nama
var HADIR_LOG={};     // id atlet -> {tarikh: status}
var HADIR_SESI={};    // id atlet -> sesi latihan
var BULAN_MS=['Januari','Februari','Mac','April','Mei','Jun','Julai','Ogos','September','Oktober','November','Disember'];
var BULAN_PENDEK=['Jan','Feb','Mac','Apr','Mei','Jun','Jul','Ogos','Sep','Okt','Nov','Dis'];
function formatTarikh(d){if(!d)return '-';var p=String(d).slice(0,10).split('-');return parseInt(p[2],10)+' '+BULAN_MS[parseInt(p[1],10)-1]+' '+p[0];}
function hadirStatusBadge(s){return s==='hadir'?'<span class="badge badge-success">Hadir</span>':'<span class="badge badge-danger">Tidak Hadir</span>';}
function computeHadirStats(athlete,dari,hingga){
  var log=HADIR_LOG[athlete]||{};
  var dates=Object.keys(log).filter(function(d){return d>=dari&&d<=hingga;}).sort();
  var hadir=0,tidak=0;
  dates.forEach(function(d){if(log[d]==='hadir')hadir++;else tidak++;});
  var total=dates.length;
  var pct=total?Math.round(hadir/total*100):null;
  return {dates:dates,hadir:hadir,tidak:tidak,total:total,pct:pct};
}
function pctColor(pct){return pct==null?'var(--tx3)':pct>=80?'var(--gn)':pct>=60?'var(--am)':'var(--rd)';}
var LAPORAN_BULAN_RANGE={};
// Pilihan bulan laporan: bulan semasa (hingga hari ini) dan 11 bulan sebelumnya.
function sediaBulanLaporan(){
  LAPORAN_BULAN_RANGE={};
  for(var o=0;o>=-11;o--){
    var kod=bulanSemasaKod(o),p=kod.split('-');
    var akhir=new Date(+p[0],+p[1],0).getDate();
    LAPORAN_BULAN_RANGE[namaBulanKod(kod)]=[kod+'-01',o===0?tarikhHariIni():kod+'-'+String(akhir).padStart(2,'0')];
  }
  var opts=Object.keys(LAPORAN_BULAN_RANGE).map(function(b){return '<option>'+b+'</option>';}).join('');
  [['laporan-bulan-individu','laporan-dari','laporan-hingga'],['laporan-bulan-keseluruhan','laporan-k-dari','laporan-k-hingga']].forEach(function(x){
    var sel=document.getElementById(x[0]);
    if(sel.options.length>1)return; // sudah disediakan
    sel.innerHTML=opts;
    var r=LAPORAN_BULAN_RANGE[sel.value];
    document.getElementById(x[1]).value=r[0];
    document.getElementById(x[2]).value=r[1];
  });
}
// Muatkan rekod kehadiran bagi julat yang meliputi kedua-dua laporan, kemudian papar semula.
async function segarLaporan(){
  var tarikh=[document.getElementById('laporan-dari').value,document.getElementById('laporan-hingga').value,
              document.getElementById('laporan-k-dari').value,document.getElementById('laporan-k-hingga').value].filter(Boolean).sort();
  if(!tarikh.length)return;
  try{
    var d=(await api('api/get-hadir.php?dari='+tarikh[0]+'&hingga='+tarikh[tarikh.length-1])).data;
    HADIR_PAKEJ={};HADIR_NAMA={};HADIR_LOG={};
    d.atlet.forEach(function(a){HADIR_PAKEJ[a.id]=a.pakej;HADIR_NAMA[a.id]=a.nama;HADIR_SESI[a.id]=a.sesi;HADIR_LOG[a.id]={};});
    d.rekod.forEach(function(r){if(HADIR_LOG[r.atlet_id])HADIR_LOG[r.atlet_id][r.tarikh]=r.status;});
    onLaporanPakejIndividuChange();
    updateLaporanKeseluruhan();
  }catch(error){ralat(error);}
}
function setLaporanBulanIndividu(){
  var b=document.getElementById('laporan-bulan-individu').value;
  var r=LAPORAN_BULAN_RANGE[b];
  document.getElementById('laporan-dari').value=r[0];
  document.getElementById('laporan-hingga').value=r[1];
  segarLaporan();
}
function setLaporanBulanKeseluruhan(){
  var b=document.getElementById('laporan-bulan-keseluruhan').value;
  var r=LAPORAN_BULAN_RANGE[b];
  document.getElementById('laporan-k-dari').value=r[0];
  document.getElementById('laporan-k-hingga').value=r[1];
  segarLaporan();
}
function onLaporanPakejIndividuChange(){
  var pk=document.getElementById('laporan-pakej-individu').value;
  var sel=document.getElementById('laporan-athlete');
  var dipilih=sel.value;
  var athletes=Object.keys(HADIR_PAKEJ).filter(function(a){return pk==='Semua Pakej'||HADIR_PAKEJ[a]===pk;});
  athletes.sort(function(x,y){return HADIR_NAMA[x].localeCompare(HADIR_NAMA[y]);});
  sel.innerHTML=athletes.map(function(a){return '<option value="'+a+'">'+esc(HADIR_NAMA[a])+'</option>';}).join('');
  if(athletes.indexOf(dipilih)>-1)sel.value=dipilih;
  updateLaporanIndividu();
}
function updateLaporanIndividu(){
  var athlete=document.getElementById('laporan-athlete').value;
  var dari=document.getElementById('laporan-dari').value;
  var hingga=document.getElementById('laporan-hingga').value;
  var statsEl=document.getElementById('laporan-individu-stats');
  var logEl=document.getElementById('laporan-individu-log');
  if(!athlete){statsEl.innerHTML='';logEl.innerHTML='<tr><td colspan="2" style="text-align:center;color:var(--tx3);padding:20px;">Tiada atlet.</td></tr>';return;}
  var s=computeHadirStats(athlete,dari,hingga);
  statsEl.innerHTML=
    '<div class="card card-body"><div class="metric-label" style="margin-bottom:6px;">Jumlah Sesi</div><div class="metric-val">'+s.total+'</div></div>'+
    '<div class="card card-body"><div class="metric-label" style="margin-bottom:6px;">Hadir</div><div class="metric-val" style="color:var(--gn);">'+s.hadir+'</div></div>'+
    '<div class="card card-body"><div class="metric-label" style="margin-bottom:6px;">Tidak Hadir</div><div class="metric-val" style="color:var(--rd);">'+s.tidak+'</div></div>'+
    '<div class="card card-body"><div class="metric-label" style="margin-bottom:6px;">Peratus Kehadiran</div><div class="metric-val" style="color:'+pctColor(s.pct)+';">'+(s.pct==null?'–':s.pct+'%')+'</div></div>';
  var log=HADIR_LOG[athlete]||{};
  logEl.innerHTML=s.dates.length?s.dates.map(function(d){
    return '<tr><td>'+formatTarikh(d)+'</td><td>'+hadirStatusBadge(log[d])+'</td></tr>';
  }).join(''):'<tr><td colspan="2" style="text-align:center;color:var(--tx3);padding:20px;">Tiada sesi dalam julat tarikh ini.</td></tr>';
}
function updateLaporanKeseluruhan(){
  var pk=document.getElementById('laporan-pakej-filter').value;
  var dari=document.getElementById('laporan-k-dari').value;
  var hingga=document.getElementById('laporan-k-hingga').value;
  var athletes=Object.keys(HADIR_PAKEJ).filter(function(a){return pk==='Semua Pakej'||HADIR_PAKEJ[a]===pk;});
  var rows=athletes.map(function(a){return {nama:HADIR_NAMA[a],pakej:HADIR_PAKEJ[a],s:computeHadirStats(a,dari,hingga)};});
  rows.sort(function(x,y){
    if(x.s.pct==null)return 1;
    if(y.s.pct==null)return -1;
    return y.s.pct-x.s.pct;
  });
  document.getElementById('laporan-keseluruhan-tbody').innerHTML=rows.length?rows.map(function(r,i){
    var pctTxt=r.s.pct==null?'<span style="color:var(--tx3);">–</span>':'<span style="font-weight:700;color:'+pctColor(r.s.pct)+';">'+r.s.pct+'%</span>';
    return '<tr><td style="font-weight:600;color:var(--pri-d);">#'+(i+1)+'</td><td style="font-weight:500;">'+esc(r.nama)+'</td><td>'+esc(r.pakej)+'</td><td style="text-align:center;">'+r.s.hadir+'</td><td style="text-align:center;">'+r.s.tidak+'</td><td style="text-align:center;">'+pctTxt+'</td></tr>';
  }).join(''):'<tr><td colspan="6" style="text-align:center;color:var(--tx3);padding:20px;">Tiada rekod.</td></tr>';
}

/* ── Report Preview / Print ── */
// Laporan rasmi: kepala surat kelab, tajuk, maklumat laporan, kandungan, tandatangan dan kaki laporan.
function showReportPreview(title,sub,bodyHtml,info){
  var kini=new Date();
  var tarikh=kini.toLocaleDateString('ms-MY',{day:'2-digit',month:'long',year:'numeric'});
  var masa=kini.toLocaleTimeString('ms-MY',{hour:'2-digit',minute:'2-digit'});
  document.getElementById('reportPrintArea').innerHTML='<div class="rp">'+
    '<div class="rp-hd"><img src="logo.svg" alt=""><div class="org"><b>Kelab Olahraga Shah Alam</b><span>Kompleks Belia &amp; Sukan Selangor, Shah Alam</span><span>Sistem Pengurusan Atlet AthleteTrack</span></div>'+
    '<div class="cop"><strong>LAPORAN RASMI</strong><br>Tarikh: '+tarikh+'</div></div>'+
    '<div class="rp-band"><h2>'+title+'</h2>'+(sub?'<p>'+sub+'</p>':'')+'</div>'+
    (info&&info.length?'<div class="rp-info">'+info.map(function(x){return '<div><small>'+x[0]+'</small><b>'+x[1]+'</b></div>';}).join('')+'</div>':'')+
    bodyHtml+
    '<div class="rp-sign"><div>Disediakan oleh:<div class="ln"><b>'+esc(SESI?SESI.nama:'-')+'</b><br>Admin Kelab Olahraga Shah Alam</div></div>'+
    '<div>Disahkan oleh:<div class="ln"><b>&nbsp;</b><br>Ketua Jurulatih / Pengurus Kelab</div></div></div>'+
    '<div class="rp-ft"><span>Laporan ini dijana secara automatik oleh sistem AthleteTrack.</span><span>Dijana pada '+tarikh+', '+masa+'</span></div>'+
    '</div>';
  openModal('modal-laporan-preview');
}
function openReportAtlet(){
  var rows=Array.from(document.querySelectorAll('#atlet-tbody tr')).filter(function(tr){var td=tr.querySelectorAll('td');return tr.style.display!=='none'&&td.length>=5&&td[4].textContent.trim()!==KATEGORI_ATLET.belum.teks;});
  var body='<table>'+
    '<thead><tr><th style="text-align:left;padding:8px 6px;">Nama Atlet</th><th style="text-align:left;padding:8px 6px;">No. KP</th><th style="text-align:left;padding:8px 6px;">Pakej</th><th style="text-align:left;padding:8px 6px;">E-mel</th><th style="text-align:left;padding:8px 6px;">Status</th></tr></thead><tbody>'+
    rows.map(function(tr){
      var td=tr.querySelectorAll('td');
      return '<tr style="border-bottom:1px solid var(--border);">'+
        '<td style="padding:8px 6px;">'+esc(td[0].textContent.trim())+'</td>'+
        '<td style="padding:8px 6px;">'+esc(td[1].textContent.trim())+'</td>'+
        '<td style="padding:8px 6px;">'+esc(td[2].textContent.trim())+'</td>'+
        '<td style="padding:8px 6px;">'+esc(td[3].textContent.trim())+'</td>'+
        '<td style="padding:8px 6px;">'+esc(td[4].textContent.trim())+'</td></tr>';
    }).join('')+
    '</tbody></table>'+
    '<p style="font-size:11px;color:#8A8F97;margin-top:10px;">Jumlah rekod: '+rows.length+'</p>';
  showReportPreview('Senarai Atlet Berdaftar','Senarai atlet berdaftar mengikut pakej semasa',body,[['Pakej',esc(document.getElementById('atlet-pakej-filter').value)],['Bilangan Atlet',rows.length]]);
}
// Tahap kehadiran mengikut peratus (sama dengan warna peratus dalam sistem).
function tahapHadir(pct){
  if(pct==null)return '<span class="tag t-gr">Tiada Rekod</span>';
  return pct>=80?'<span class="tag t-gn">Cemerlang</span>':pct>=60?'<span class="tag t-am">Sederhana</span>':'<span class="tag t-rd">Perlu Perhatian</span>';
}
function warnaPct(pct){return pct==null?null:pct>=80?'#1E9E5A':pct>=60?'#D9440F':'#E0352B';}
function rpStat(label,nilai,warna){return '<div class="rp-stat"'+(warna?' style="border-left-color:'+warna+'"':'')+'><small>'+label+'</small><b'+(warna?' style="color:'+warna+'"':'')+'>'+nilai+'</b></div>';}
function hariPakej(namaPakej){var p=(PAKEJ_SENARAI||[]).find(function(x){return x.nama_pakej===namaPakej;});return p?p.hari:'-';}
function openReportPrestasi(){
  updatePrestasiIndividu();
  var athlete=document.getElementById('prestasi-athlete').value;
  if(!athlete){toast('Tiada atlet untuk dijana graf.');return;}
  var naik=0,turun=0,kekal=0,jumlahPct=0,bilPct=0;
  var baris=PRESTASI_ACARA.map(function(acara){
    var d=dataPrestasi(athlete,acara);
    if(d.lepas==null&&d.ini==null)return null;
    var pc=prestasiPctVal(acara,d.lepas,d.ini);
    if(pc!=null){bilPct++;jumlahPct+=pc;if(Math.abs(pc)<0.05)kekal++;else if(pc>0)naik++;else turun++;}
    return {acara:acara,d:d,dp:2,pc:pc};
  }).filter(Boolean);
  if(!baris.length){toast('Atlet ini belum mempunyai rekod prestasi.');return;}
  var bl=julatBulanPrestasi(),bi=PRESTASI_BULAN.ini.nama;
  var purata=bilPct?jumlahPct/bilPct:null;
  var stats='<div class="rp-stats">'+rpStat('Acara Dinilai',baris.length)+rpStat('Meningkat',naik,'#1E9E5A')+rpStat('Menurun',turun,'#E0352B')+
    rpStat('Purata Perubahan',purata==null?'–':(purata>=0?'+':'')+purata.toFixed(1)+'%',purata==null?null:purata>=0?'#1E9E5A':'#E0352B')+'</div>';
  var graf=grafGarisHtml(athlete,true);
  var jadual='<table><thead><tr><th>Acara</th><th class="c">Purata '+esc(bl)+'</th><th class="c">'+esc(bi)+'</th><th class="c">Perubahan</th><th class="c">Status</th></tr></thead><tbody>'+
    baris.map(function(r){
      var st=r.d.ini==null?'<span class="tag t-am">Belum Dinilai</span>':r.pc==null?'<span class="tag t-gr">Rekod Pertama</span>':Math.abs(r.pc)<0.05?'<span class="tag t-gr">Kekal</span>':r.pc>0?'<span class="tag t-gn">Meningkat</span>':'<span class="tag t-rd">Menurun</span>';
      return '<tr><td><b>'+esc(r.acara)+'</b></td><td class="c">'+(r.d.lepas!=null?Number(r.d.lepas).toFixed(r.dp):'–')+'</td><td class="c"><b>'+(r.d.ini!=null?Number(r.d.ini).toFixed(r.dp):'–')+'</b></td><td class="c">'+(r.d.ini==null?'–':prestasiChangeHtml(r.acara,r.d.lepas,r.d.ini))+'</td><td class="c">'+st+'</td></tr>';
    }).join('')+'</tbody></table>';
  var belumIni=baris.filter(function(r){return r.d.ini==null;}).length;
  var ulasan=purata==null?(belumIni?'Penilaian prestasi bulan '+esc(bi)+' belum direkodkan bagi atlet ini.':'Rekod pertama atlet direkodkan. Perbandingan akan dipaparkan selepas penilaian bulan seterusnya.')
    :naik===bilPct?'Prestasi atlet <b>meningkat</b> dalam semua acara yang dinilai. Teruskan program latihan semasa.'
    :kekal===bilPct?'Prestasi atlet <b>kekal</b> dalam semua acara yang dinilai.'
    :naik>0?'Prestasi atlet meningkat dalam <b>'+naik+' daripada '+bilPct+'</b> acara'+(turun?'. Acara yang menurun perlu diberi tumpuan dalam latihan akan datang.':', manakala acara lain kekal.')
    :turun===0?'Prestasi atlet kekal dalam acara yang dinilai.'
    :'Prestasi atlet <b>menurun</b> dalam acara yang dinilai. Jurulatih disarankan menilai semula program latihan atlet.';
  var pk=PRESTASI_PAKEJ[athlete]||'-';
  var info=[['Nama Atlet',esc(PRESTASI_NAMA[athlete])],['Pakej',esc(pk)],['Hari Latihan',esc(hariPakej(pk))],['Perbandingan',esc(bi)+' dengan purata '+esc(bl)]];
  showReportPreview('Graf Prestasi Atlet','Pencapaian bulan ini berbanding purata 3 bulan sebelumnya',
    '<div class="rp-h">Ringkasan</div>'+stats+'<div class="rp-h">Graf Bulanan</div>'+graf+'<div class="rp-h">Butiran Pencapaian</div>'+jadual+
    '<div class="rp-ulasan"><b>Ulasan:</b>'+ulasan+'</div>',info);
}
function openReportHadirIndividu(){
  updateLaporanIndividu();
  var athlete=document.getElementById('laporan-athlete').value;
  if(!athlete){toast('Tiada atlet untuk dijana laporan.');return;}
  var dari=document.getElementById('laporan-dari').value;
  var hingga=document.getElementById('laporan-hingga').value;
  var s=computeHadirStats(athlete,dari,hingga),log=HADIR_LOG[athlete]||{};
  var stats='<div class="rp-stats">'+rpStat('Jumlah Sesi',s.total)+rpStat('Hadir',s.hadir,'#1E9E5A')+rpStat('Tidak Hadir',s.tidak,'#E0352B')+
    rpStat('Peratus Kehadiran',s.pct==null?'–':s.pct+'%',warnaPct(s.pct))+'</div>';
  var jadual='<table><thead><tr><th style="width:44px">Bil.</th><th>Tarikh</th><th>Hari</th><th class="c">Status</th></tr></thead><tbody>'+
    (s.dates.length?s.dates.map(function(d,i){
      return '<tr><td>'+(i+1)+'</td><td>'+formatTarikh(d)+'</td><td>'+HARI_MINGGU[new Date(d+'T00:00:00').getDay()]+'</td><td class="c">'+(log[d]==='hadir'?'<span class="tag t-gn">Hadir</span>':'<span class="tag t-rd">Tidak Hadir</span>')+'</td></tr>';
    }).join(''):'<tr><td colspan="4" class="c" style="padding:16px;color:#8A8F97">Tiada sesi direkodkan dalam tempoh ini.</td></tr>')+'</tbody></table>';
  var ulasan=s.pct==null?'Tiada rekod kehadiran dalam tempoh ini.'
    :s.pct>=80?'Kehadiran atlet <b>cemerlang</b> dan konsisten sepanjang tempoh ini.'
    :s.pct>=60?'Kehadiran atlet <b>sederhana</b>. Atlet digalakkan hadir dengan lebih konsisten.'
    :'Kehadiran atlet <b>rendah</b> dan memerlukan perhatian. Ibu bapa atau penjaga wajar dimaklumkan.';
  var pk=HADIR_PAKEJ[athlete]||'-';
  var info=[['Nama Atlet',esc(HADIR_NAMA[athlete]||'-')],['Pakej',esc(pk)],['Hari &amp; Sesi Latihan',esc(hariPakej(pk))+' &middot; '+esc(String(HADIR_SESI[athlete]||'-'))],['Tempoh Laporan',formatTarikh(dari)+' &ndash; '+formatTarikh(hingga)]];
  showReportPreview('Laporan Kehadiran Atlet','Rekod kehadiran sesi latihan individu',
    '<div class="rp-h">Ringkasan Kehadiran</div>'+stats+'<div class="rp-h">Rekod Sesi Latihan</div>'+jadual+'<div class="rp-ulasan"><b>Ulasan:</b>'+ulasan+'</div>',info);
}
function openReportHadirKeseluruhan(){
  updateLaporanKeseluruhan();
  var pk=document.getElementById('laporan-pakej-filter').value;
  var dari=document.getElementById('laporan-k-dari').value;
  var hingga=document.getElementById('laporan-k-hingga').value;
  var rows=Object.keys(HADIR_PAKEJ).filter(function(a){return pk==='Semua Pakej'||HADIR_PAKEJ[a]===pk;})
    .map(function(a){return {nama:HADIR_NAMA[a],pakej:HADIR_PAKEJ[a],s:computeHadirStats(a,dari,hingga)};});
  if(!rows.length){toast('Tiada atlet untuk dijana laporan.');return;}
  rows.sort(function(x,y){if(x.s.pct==null)return 1;if(y.s.pct==null)return -1;return y.s.pct-x.s.pct||x.nama.localeCompare(y.nama);});
  var ada=rows.filter(function(r){return r.s.pct!=null;});
  var purata=ada.length?Math.round(ada.reduce(function(t,r){return t+r.s.pct;},0)/ada.length):null;
  var cemerlang=ada.filter(function(r){return r.s.pct>=80;}).length,perhatian=ada.filter(function(r){return r.s.pct<60;}).length;
  var stats='<div class="rp-stats">'+rpStat('Bilangan Atlet',rows.length)+rpStat('Purata Kehadiran',purata==null?'–':purata+'%',warnaPct(purata))+
    rpStat('Cemerlang (&ge;80%)',cemerlang,'#1E9E5A')+rpStat('Perlu Perhatian (&lt;60%)',perhatian,'#E0352B')+'</div>';
  var jadual='<table><thead><tr><th style="width:40px">#</th><th>Nama Atlet</th><th>Pakej</th><th class="c">Hadir</th><th class="c">Tidak</th><th style="width:130px">Peratus</th><th class="c">Tahap</th></tr></thead><tbody>'+
    rows.map(function(r,i){
      var w=r.s.pct||0,warna=r.s.pct==null?'#B9BCC1':r.s.pct>=80?'#1E9E5A':r.s.pct>=60?'#FF5A1F':'#E0352B';
      return '<tr><td><b style="color:#D9440F">'+(r.s.pct==null?'–':i+1)+'</b></td><td><b>'+esc(r.nama)+'</b></td><td>'+esc(r.pakej)+'</td><td class="c">'+r.s.hadir+'</td><td class="c">'+r.s.tidak+'</td>'+
        '<td><div style="display:flex;align-items:center;gap:6px"><div class="bar" style="flex:1"><i style="width:'+w+'%;background:'+warna+'"></i></div><b style="min-width:34px;text-align:right">'+(r.s.pct==null?'–':r.s.pct+'%')+'</b></div></td><td class="c">'+tahapHadir(r.s.pct)+'</td></tr>';
    }).join('')+'</tbody></table>'+
    '<div class="rp-legend"><span><span class="tag t-gn">Cemerlang</span> &ge; 80%</span><span><span class="tag t-am">Sederhana</span> 60% &ndash; 79%</span><span><span class="tag t-rd">Perlu Perhatian</span> &lt; 60%</span></div>';
  var ulasan=purata==null?'Tiada rekod kehadiran dalam tempoh ini.'
    :'Purata kehadiran atlet ialah <b>'+purata+'%</b>. Seramai <b>'+cemerlang+'</b> atlet mencapai tahap cemerlang'+(perhatian?', manakala <b>'+perhatian+'</b> atlet memerlukan perhatian dan pemantauan susulan.':' dan tiada atlet di bawah 60%.');
  var info=[['Pakej',esc(pk)],['Tempoh Laporan',formatTarikh(dari)+' &ndash; '+formatTarikh(hingga)],['Atlet Dengan Rekod',ada.length+' / '+rows.length]];
  showReportPreview('Laporan Kehadiran Keseluruhan','Ringkasan kehadiran sesi latihan semua atlet berdaftar',
    '<div class="rp-h">Ringkasan</div>'+stats+'<div class="rp-h">Kedudukan Kehadiran Atlet</div>'+jadual+'<div class="rp-ulasan"><b>Ulasan:</b>'+ulasan+'</div>',info);
}

function filterAtlet(){
  var q=(document.getElementById('atlet-search').value||'').toLowerCase();
  var pk=document.getElementById('atlet-pakej-filter').value;
  document.querySelectorAll('#atlet-tbody tr').forEach(function(tr){
    if(tr.children.length<3)return;
    var nama=tr.children[0].textContent.toLowerCase();
    var kp=tr.children[1].textContent.toLowerCase();
    var pakej=tr.children[2].textContent.trim();
    var match=(pk==='Semua Pakej'||pakej===pk)&&(nama.indexOf(q)>-1||kp.indexOf(q)>-1);
    tr.style.display=match?'':'none';
  });
}

/* ── Pembayaran (admin) ── */
var BAYAR_DIRTY=false;
function filterBayar(){
  var q=(document.getElementById('bayar-search').value||'').toLowerCase();
  var bln=document.getElementById('bayar-bulan-filter').value;
  var pk=document.getElementById('bayar-pakej-filter').value;
  document.querySelectorAll('#bayar-tbody tr[data-id]').forEach(function(tr){
    var nama=tr.children[0].textContent.toLowerCase();
    var pakej=tr.children[2].textContent.trim();
    var bulanOk=(bln==='Semua Bulan'||tr.dataset.bulan===bln);
    var pakejOk=(pk==='Semua Pakej'||pakej===pk);
    var searchOk=nama.indexOf(q)>-1;
    tr.style.display=(bulanOk&&pakejOk&&searchOk)?'':'none';
  });
  updateBayarCount();
}
function markBayar(el,status){
  var tr=el.closest('tr');
  var yesBtn=tr.querySelector('.hadir-btn');
  var noBtn=tr.querySelector('.tidak-btn');
  var current=yesBtn.classList.contains('on')?'sah':(noBtn.classList.contains('on')?'tolak':'');
  var next=current===status?'':status;
  yesBtn.classList.toggle('on',next==='sah');
  noBtn.classList.toggle('on',next==='tolak');
  var sc=tr.querySelector('.pay-status');
  if(sc)sc.innerHTML=next==='sah'?'<span class="badge badge-success">Disahkan</span>':next==='tolak'?'<span class="badge badge-danger">Ditolak</span>':'<span class="badge badge-warning">Menunggu</span>';
  if(next==='tolak'){
    toast('Bukti pembayaran akan ditolak. Atlet perlu memuat naik bukti baharu.');
  }else if(next==='sah'&&tr.dataset.newReg==='true'){
    toast('Pembayaran pendaftaran disahkan! Atlet kini berdaftar.');
  }
  tr.dataset.status=next;
  BAYAR_DIRTY=true;
  updateBayarCount();
}
function updateBayarCount(){
  var confirmed=0,total=0;
  document.querySelectorAll('#bayar-tbody tr[data-id]').forEach(function(tr){
    if(tr.style.display==='none')return;
    total++;
    if(tr.querySelector('.pay-status').textContent.trim()==='Disahkan')confirmed++;
  });
  var el=document.getElementById('bayar-confirmed-count');
  if(el)el.textContent=confirmed;
  if(el&&el.nextSibling)el.nextSibling.textContent=' / '+total;
}
async function saveBayar(){
  var perubahan=Array.from(document.querySelectorAll('#bayar-tbody tr[data-id]'))
    .filter(function(tr){return tr.dataset.status!==tr.dataset.asal;})
    .map(function(tr){return {id:+tr.dataset.id,status:tr.dataset.status};});
  if(!BAYAR_DIRTY||!perubahan.length){toast('Tiada perubahan untuk disimpan.');return;}
  mintaSahkan({mesej:'Status '+perubahan.length+' pembayaran akan dikemaskini.<br>Adakah anda pasti?'},function(){return hantarBayar(perubahan);});
}
async function hantarBayar(perubahan){
  try{
    var res=await postJson('api/pembayaran-admin.php',{perubahan:perubahan});
    BAYAR_DIRTY=false;
    toast(res.message);
    loadBayarAdmin();
  }catch(error){ralat(error);}
}
async function loadBayarAdmin(){
  var tbody=document.getElementById('bayar-tbody');
  try{
    var j=await api('api/pembayaran-admin.php');
    var tick={sudah:'sah',ditolak:'tolak'};
    var label={belum:['Belum Ada Bukti','badge-danger'],menunggu_sahkan:['Menunggu','badge-warning'],sudah:['Disahkan','badge-success'],ditolak:['Ditolak','badge-danger']};
    tbody.innerHTML=j.data.length?j.data.map(function(p){
      var st=label[p.status]||label.belum,t=tick[p.status]||'';
      var baru=p.pendaftaran_baharu?' <span class="badge badge-info" style="font-size:9px;vertical-align:middle;">Pendaftaran Baharu</span>':'';
      var bukti=p.ada_bukti?'<td><a class="link" style="font-size:12.5px;" onclick="lihatBukti('+p.id+')">Lihat Bukti</a></td>':'<td style="color:var(--tx3);font-size:12.5px;">Belum dimuat naik</td>';
      var semak=p.ada_bukti?'<td style="text-align:center;"><span class="tick2 hadir-btn'+(t==='sah'?' on':'')+'" onclick="markBayar(this,\'sah\')" title="Sahkan pembayaran">✓</span><span class="tick2 tidak-btn'+(t==='tolak'?' on':'')+'" onclick="markBayar(this,\'tolak\')" title="Tolak pembayaran">✗</span></td>':'<td style="text-align:center;"><span style="color:var(--tx3);">–</span></td>';
      return '<tr data-id="'+p.id+'" data-kod="'+p.status+'" data-bulan="'+esc(p.bulan)+'" data-asal="'+t+'" data-status="'+t+'"'+(p.pendaftaran_baharu?' data-new-reg="true"':'')+'>'+
        '<td style="font-weight:500;">'+esc(p.nama)+baru+'</td><td>'+esc(p.bulan)+'</td><td>'+esc(p.pakej)+'</td><td style="font-weight:500;">'+rm2(p.jumlah)+'</td>'+
        bukti+'<td class="pay-status"><span class="badge '+st[1]+'">'+st[0]+'</span></td>'+semak+'</tr>';
    }).join(''):'<tr><td colspan="7" style="text-align:center;color:var(--tx3);padding:24px;">Tiada rekod pembayaran.</td></tr>';
    var sel=document.getElementById('bayar-bulan-filter');
    var dipilih=sel.value;
    var senaraiBulan=[];
    j.data.forEach(function(p){if(senaraiBulan.indexOf(p.bulan)<0)senaraiBulan.push(p.bulan);});
    sel.innerHTML=senaraiBulan.map(function(b){return '<option>'+esc(b)+'</option>';}).join('')+'<option>Semua Bulan</option>';
    // Kali pertama: papar bulan semasa (seperti reka bentuk asal); selepas itu kekalkan pilihan admin.
    if(!sel.dataset.sedia){dipilih=j.bulan_semasa;sel.dataset.sedia='1';}
    sel.value=senaraiBulan.indexOf(dipilih)>-1||dipilih==='Semua Bulan'?dipilih:'Semua Bulan';
    BAYAR_DIRTY=false;
    filterBayar();
  }catch(error){
    tbody.innerHTML='<tr><td colspan="7" style="text-align:center;padding:24px;">Data gagal dimuatkan. Sila cuba lagi.</td></tr>';
    ralat(error);
  }
}
function lihatBukti(id){window.open('api/lihat-bukti.php?id='+encodeURIComponent(id),'_blank');}

/* ── Prestasi (admin) ── */
var PRESTASI_ACARA=['Larian 100m (saat)','Lompat Jauh (m)','Lompat Tinggi (m)','Lontar Peluru (m)'];
var PRESTASI_LOWER_BETTER={'Larian 100m (saat)':true,'Lompat Jauh (m)':false,'Lompat Tinggi (m)':false,'Lontar Peluru (m)':false};
var PRESTASI_DP={'Larian 100m (saat)':2,'Lompat Jauh (m)':2,'Lompat Tinggi (m)':2,'Lontar Peluru (m)':2};
var PRESTASI_PAKEJ={};  // id atlet -> pakej
var PRESTASI_NAMA={};   // id atlet -> nama
var PRESTASI_DATA={};   // id atlet -> acara -> {ini, lepas (purata 3 bulan sebelum), bulan:{kod:{v,id}}}
var PRESTASI_BULAN={ini:{kod:bulanSemasaKod(0),nama:namaBulanKod(bulanSemasaKod(0))},sebelum:[-3,-2,-1].map(function(n){var k=bulanSemasaKod(n);return {kod:k,nama:namaBulanKod(k)};})};
// Julat 3 bulan sebelum, cth. "Sep – Nov 2026" (tahun ditulis dua kali jika berlainan).
function julatBulanPrestasi(){
  var b=PRESTASI_BULAN.sebelum,a=b[0].nama.split(' '),z=b[b.length-1].nama.split(' ');
  return a[0].slice(0,3)+(a[1]===z[1]?'':' '+a[1])+' – '+z[0].slice(0,3)+' '+z[1];
}
function dataPrestasi(athlete,acara){return (PRESTASI_DATA[athlete]&&PRESTASI_DATA[athlete][acara])||{lepas:null,ini:null,bulan:{}};}
// Rekod terbaharu atlet bagi satu acara (untuk kemaskini / padam).
function rekodTerbaharu(d){var k=Object.keys(d.bulan).sort().pop();return k?{kod:k,v:d.bulan[k].v,id:d.bulan[k].id}:null;}
async function loadPrestasi(){
  try{
    if(!PAKEJ_SENARAI)muatPakejSenarai().catch(function(){});
    var d=(await api('api/prestasi.php')).data;
    PRESTASI_BULAN={ini:d.bulan_ini,sebelum:d.bulan_sebelum};
    PRESTASI_PAKEJ={};PRESTASI_NAMA={};PRESTASI_DATA={};
    d.atlet.forEach(function(a){PRESTASI_PAKEJ[a.id]=a.pakej;PRESTASI_NAMA[a.id]=a.nama;PRESTASI_DATA[a.id]={};});
    d.rekod.forEach(function(r){
      if(!PRESTASI_DATA[r.atlet_id])return;
      var x=PRESTASI_DATA[r.atlet_id][r.acara]||(PRESTASI_DATA[r.atlet_id][r.acara]={lepas:null,ini:null,bulan:{}});
      x.bulan[r.bulan]={v:r.markah,id:r.id};
    });
    Object.keys(PRESTASI_DATA).forEach(function(a){Object.keys(PRESTASI_DATA[a]).forEach(function(acara){
      var x=PRESTASI_DATA[a][acara],ini=x.bulan[d.bulan_ini.kod];
      var lama=d.bulan_sebelum.filter(function(b){return x.bulan[b.kod];}).map(function(b){return x.bulan[b.kod].v;});
      x.ini=ini?ini.v:null;
      x.lepas=lama.length?lama.reduce(function(t,v){return t+v;},0)/lama.length:null;
    });});
    document.querySelectorAll('.prestasi-bln-lepas').forEach(function(e){e.textContent='('+julatBulanPrestasi()+')';});
    document.querySelectorAll('.prestasi-bln-ini').forEach(function(e){e.textContent='('+d.bulan_ini.nama+')';});
    document.getElementById('prestasi-top3-note').textContent='Menunjukkan 3 atlet terbaik bulan ini ('+d.bulan_ini.nama+')';
    var sel=document.getElementById('prestasi-athlete');
    var dipilih=sel.value;
    sel.innerHTML=d.atlet.map(function(a){return '<option value="'+a.id+'">'+esc(a.nama)+'</option>';}).join('');
    if(PRESTASI_NAMA[dipilih])sel.value=dipilih;
    updatePrestasiIndividu();
    updatePrestasiKeseluruhan();
  }catch(error){ralat(error);}
}
function prestasiActionBtns(acara){return '<td><button class="ic-btn" style="color:var(--pri-d)" onclick="bukaKemaskiniPrestasi(\''+acara+'\')">&#9998;</button><button class="ic-btn" style="color:var(--rd)" onclick="padamPrestasi(\''+acara+'\')">&#128465;</button></td>';}
function prestasiChangeHtml(acara,lepas,ini){
  if(lepas==null||ini==null)return '<span style="color:var(--tx3);font-weight:500;">'+(ini!=null?'Rekod pertama':lepas!=null?'Belum dinilai':'Tiada rekod')+'</span>';
  var lowerBetter=PRESTASI_LOWER_BETTER[acara];
  var pct=lowerBetter?((lepas-ini)/lepas*100):((ini-lepas)/lepas*100);
  if(Math.abs(pct)<0.05)return '<span style="color:var(--tx3);font-weight:700;">&ndash; 0.0%</span>';
  var improved=pct>=0;
  var arrow=improved?'&#8593;':'&#8595;';
  var color=improved?'var(--gn)':'var(--rd)';
  return '<span style="color:'+color+';font-weight:700;">'+arrow+' '+(improved?'+':'')+pct.toFixed(1)+'%</span>';
}
function prestasiCell(v,dp,bold){
  if(v==null)return '<td style="text-align:center;color:var(--tx3);'+(bold?'font-weight:600;':'')+'">&ndash;</td>';
  return '<td style="text-align:center;'+(bold?'font-weight:600;':'')+'">'+v.toFixed(dp)+'</td>';
}
function setPrestasiView(v){
  document.getElementById('seg-prestasi-individu').classList.toggle('on',v==='individu');
  document.getElementById('seg-prestasi-keseluruhan').classList.toggle('on',v==='keseluruhan');
  document.getElementById('prestasi-view-individu').style.display=v==='individu'?'':'none';
  document.getElementById('prestasi-view-keseluruhan').style.display=v==='keseluruhan'?'':'none';
  if(v==='keseluruhan')updatePrestasiKeseluruhan();
}
function renderPrestasiIndividuTbl(){
  var athlete=document.getElementById('prestasi-athlete').value;
  var tbody=document.getElementById('prestasi-individu-tbody');
  if(!athlete){tbody.innerHTML='<tr><td colspan="5" style="text-align:center;color:var(--tx3);padding:24px;">Tiada atlet berdaftar.</td></tr>';return;}
  tbody.innerHTML=PRESTASI_ACARA.map(function(acara){
    var d=dataPrestasi(athlete,acara),dp=PRESTASI_DP[acara];
    var cells=prestasiCell(d.lepas,dp,false)+prestasiCell(d.ini,dp,true);
    var change=prestasiChangeHtml(acara,d.lepas,d.ini);
    return '<tr><td style="font-weight:500;">'+acara+'</td>'+cells+'<td style="text-align:center;">'+change+'</td>'+prestasiActionBtns(acara)+'</tr>';
  }).join('');
}
function prestasiPctVal(acara,lepas,ini){
  if(lepas==null||ini==null)return null;
  var lowerBetter=PRESTASI_LOWER_BETTER[acara];
  return lowerBetter?((lepas-ini)/lepas*100):((ini-lepas)/lepas*100);
}
// Graf garis satu acara: bacaan setiap bulan; garis putus-putus = purata 3 bulan sebelum.
// Paksi larian diterbalikkan supaya garis naik sentiasa bermaksud prestasi lebih baik.
function grafGarisAcara(athlete,acara,laporan){
  var d=dataPrestasi(athlete,acara),bulan=PRESTASI_BULAN.sebelum.concat([PRESTASI_BULAN.ini]);
  var hd='<div class="gt-hd"><span>'+esc(acara)+'</span><span>'+prestasiChangeHtml(acara,d.lepas,d.ini)+'</span></div>';
  var titik=bulan.map(function(b,i){return d.bulan[b.kod]?{i:i,v:d.bulan[b.kod].v}:null;}).filter(Boolean);
  if(!titik.length)return '<div class="gt">'+hd+'<div class="gt-kosong">Tiada rekod</div></div>';
  var nilai=titik.map(function(t){return t.v;}),min=Math.min.apply(null,nilai),max=Math.max.apply(null,nilai);
  // Julat paksi sekurang-kurangnya 5% supaya perubahan kecil tidak nampak keterlaluan.
  var tengah=(min+max)/2,julat=Math.max(max-min,tengah*0.05);
  // Saiz lukisan: lebar dan rendah untuk laporan supaya muat satu halaman A4.
  var w=laporan?340:260,h=laporan?94:130,asas=h-22,x=function(i){return 28+i*(w-56)/3;};
  var y=function(v){var n=(v-tengah)/julat;return (laporan?46:66)+(PRESTASI_LOWER_BETTER[acara]?n:-n)*(laporan?34:56);};
  var svg='<svg viewBox="0 0 '+w+' '+h+'" role="img" aria-label="Graf '+esc(acara)+'"><line x1="10" y1="'+asas+'" x2="'+(w-10)+'" y2="'+asas+'" stroke="#CFCFD1"/>';
  if(d.lepas!=null)svg+='<line x1="10" y1="'+y(d.lepas).toFixed(1)+'" x2="'+(w-10)+'" y2="'+y(d.lepas).toFixed(1)+'" stroke="#8A8F97" stroke-dasharray="4 4"/>';
  svg+='<polyline fill="none" stroke="#2B3038" stroke-width="2.5" stroke-linejoin="round" points="'+titik.map(function(t){return x(t.i)+','+y(t.v).toFixed(1);}).join(' ')+'"/>';
  titik.forEach(function(t){
    var ini=t.i===bulan.length-1;
    svg+='<circle cx="'+x(t.i)+'" cy="'+y(t.v).toFixed(1)+'" r="'+(ini?6:4)+'" fill="'+(ini?'#FF5A1F':'#2B3038')+'"/>'+
      '<text x="'+x(t.i)+'" y="'+(y(t.v)-11).toFixed(1)+'" text-anchor="middle" font-size="12" font-weight="700" fill="'+(ini?'#D9440F':'#22262C')+'" stroke="#fff" stroke-width="3" paint-order="stroke">'+t.v.toFixed(2)+'</text>';
  });
  bulan.forEach(function(b,i){svg+='<text x="'+x(i)+'" y="'+(h-6)+'" text-anchor="middle" font-size="12" fill="#4E535B">'+b.nama.slice(0,3)+'</text>';});
  return '<div class="gt">'+hd+svg+'</svg></div>';
}
function grafGarisHtml(athlete,laporan){
  return '<div class="gt-grid">'+PRESTASI_ACARA.map(function(a){return grafGarisAcara(athlete,a,laporan);}).join('')+'</div>'+
    '<div class="gt-nota">Garis naik = prestasi lebih baik. Garis putus-putus = purata 3 bulan sebelumnya ('+julatBulanPrestasi()+').</div>';
}
function renderPrestasiGraf(){
  var athlete=document.getElementById('prestasi-athlete').value;
  document.getElementById('prestasi-bar-chart').innerHTML=athlete?grafGarisHtml(athlete):'';
  document.getElementById('prestasi-graf-title').textContent='Graf Prestasi'+(athlete?' · '+PRESTASI_NAMA[athlete]:'');
}
function updatePrestasiIndividu(){renderPrestasiIndividuTbl();renderPrestasiGraf();muatCadanganAcara();}
// Cadangan acara (AI): dikira oleh api/cadangan-acara.php. Jika gagal, bahagian prestasi lain tidak terjejas.
async function muatCadanganAcara(){
  var el=document.getElementById('prestasi-cadangan'),athlete=document.getElementById('prestasi-athlete').value;
  if(!athlete){el.innerHTML='';return;}
  var html;
  try{html=cadanganAcaraHtml((await api('api/cadangan-acara.php?atlet_id='+encodeURIComponent(athlete))).data);}
  catch(error){console.error(error);html='<div class="ca-nota">Cadangan acara tidak dapat dipaparkan sekarang.</div>';}
  // Abaikan jawapan lama jika admin sudah memilih atlet lain.
  if(document.getElementById('prestasi-athlete').value===athlete)el.innerHTML=html;
}
function cadanganAcaraHtml(d){
  if(!d.cukup_data)return '<div class="ca-utama neutral"><b>Belum cukup data</b><small>Atlet perlu mempunyai rekod sekurang-kurangnya 2 acara dalam 4 bulan terkini, dan kelab perlu sekurang-kurangnya 10 atlet lain bagi setiap acara.</small></div>';
  var t=d.acara[0],nama=function(a){return esc(a.split(' (')[0]);};
  var utama=d.cadangan
    ?'<div class="ca-utama"><small>Acara dicadangkan</small><b>'+nama(d.cadangan)+'</b><small>Bacaan '+t.beza.toFixed(1)+'% lebih baik daripada jangkaan umur '+d.umur+' tahun, mengatasi '+t.diatasi+' daripada '+t.jumlah+' atlet lain selepas umur diambil kira.</small></div>'
    :'<div class="ca-utama neutral"><b>Tiada acara menonjol</b><small>Acara terkuat setakat ini ialah <strong>'+nama(t.acara)+'</strong>, tetapi belum cukup menonjol untuk dicadangkan. Teruskan latihan umum dan semak semula bulan depan.</small></div>';
  var baris=d.acara.map(function(a){
    var u=a.acara.indexOf('(saat)')>-1?' s':' m';
    var warna=Math.abs(a.beza)<0.05?'var(--tx2)':a.beza>0?'var(--gn)':'var(--rd)';
    return '<tr><td style="font-weight:'+(a.acara===d.cadangan?700:500)+';">'+nama(a.acara)+'</td><td style="text-align:center;">'+a.bacaan.toFixed(2)+u+'</td><td style="text-align:center;">'+a.jangkaan.toFixed(2)+u+'</td>'+
      '<td style="text-align:center;font-weight:700;color:'+warna+';">'+(a.beza>0?'+':'')+a.beza.toFixed(1)+'%</td>'+
      '<td><div class="ca-bar"><div class="prog-wrap"><div class="prog" style="width:'+a.peratus+'%;background:'+(a.acara===d.cadangan?'var(--pri)':'var(--tx3)')+';"></div></div>'+a.diatasi+' / '+a.jumlah+'</div></td></tr>';
  }).join('');
  return utama+'<div class="ca-skrol"><table><thead><tr><th>Acara</th><th style="text-align:center;">Purata Atlet</th><th style="text-align:center;">Jangkaan Umur</th><th style="text-align:center;">Beza</th><th>Atlet Diatasi</th></tr></thead><tbody>'+baris+'</tbody></table></div>'+
    '<div class="ca-nota">'+(d.sebaya<5?'<strong>Keyakinan rendah:</strong> hanya '+d.sebaya+' atlet lain yang hampir sebaya. ':'')+'Purata atlet = bulan ini dan 3 bulan sebelumnya. Cadangan sahaja, keputusan akhir oleh jurulatih.</div>';
}
function updatePrestasiKeseluruhan(){
  var acara=document.getElementById('prestasi-acara-filter').value;
  var dp=PRESTASI_DP[acara],lowerBetter=PRESTASI_LOWER_BETTER[acara];
  var pk=document.getElementById('prestasi-pakej-filter').value;
  var rows=Object.keys(PRESTASI_DATA).filter(function(a){return pk==='Semua Pakej'||PRESTASI_PAKEJ[a]===pk;}).map(function(a){
    var d=dataPrestasi(a,acara);
    return {nama:PRESTASI_NAMA[a],pakej:PRESTASI_PAKEJ[a],d:d};
  }).filter(function(r){return r.d.ini!=null;});
  rows.sort(function(x,y){
    return lowerBetter?(x.d.ini-y.d.ini):(y.d.ini-x.d.ini);
  });
  rows=rows.slice(0,3);
  // Podium Top 3: tempat ke-2, ke-1, ke-3 (kiri ke kanan).
  var podium=document.getElementById('prestasi-podium');
  podium.hidden=!rows.length;
  podium.innerHTML=[[1,'p2'],[0,'p1'],[2,'p3']].filter(function(u){return rows[u[0]];}).map(function(u){
    var r=rows[u[0]];
    return '<div class="pod '+u[1]+'"><span class="nm">'+esc(r.nama)+'</span><span class="t">'+Number(r.d.ini).toFixed(dp)+'</span><div class="blk">'+(u[0]+1)+'</div></div>';
  }).join('');
  document.getElementById('prestasi-keseluruhan-tbody').innerHTML=rows.length?rows.map(function(r,i){
    var cells=prestasiCell(r.d.lepas,dp,false)+prestasiCell(r.d.ini,dp,true);
    var change=prestasiChangeHtml(acara,r.d.lepas,r.d.ini);
    return '<tr><td style="font-weight:600;color:var(--pri-d);">#'+(i+1)+'</td><td style="font-weight:500;">'+esc(r.nama)+'</td><td>'+esc(r.pakej)+'</td>'+cells+'<td style="text-align:center;">'+change+'</td></tr>';
  }).join(''):'<tr><td colspan="6" style="text-align:center;color:var(--tx3);padding:24px;">Tiada rekod prestasi bulan ini untuk acara ini.</td></tr>';
}
function pilihanAtletPrestasi(){
  return Object.keys(PRESTASI_NAMA).sort(function(x,y){return PRESTASI_NAMA[x].localeCompare(PRESTASI_NAMA[y]);})
    .map(function(a){return '<option value="'+a+'">'+esc(PRESTASI_NAMA[a])+'</option>';}).join('');
}
function pilihanBulanPrestasi(){
  var o='';for(var i=0;i>=-3;i--){var k=bulanSemasaKod(i);o+='<option value="'+k+'">'+namaBulanKod(k)+'</option>';}return o;
}
function sediaModalPrestasi(){
  document.getElementById('m-prestasi-atlet').innerHTML=pilihanAtletPrestasi();
  document.getElementById('m-prestasi-atlet').value=document.getElementById('prestasi-athlete').value;
  document.getElementById('m-prestasi-bulan').innerHTML=pilihanBulanPrestasi();
  document.getElementById('m-prestasi-bacaan').value='';
}
var PRESTASI_EDIT_ID=null;
function bukaKemaskiniPrestasi(acara){
  var athlete=document.getElementById('prestasi-athlete').value;
  var d=dataPrestasi(athlete,acara);
  var guna=rekodTerbaharu(d);
  if(!guna){
    // Tiada rekod lagi: buka borang tambah dengan acara ini dipilih.
    openModal('modal-tambah-prestasi');
    document.getElementById('m-prestasi-acara').value=acara;
    return;
  }
  PRESTASI_EDIT_ID=guna.id;
  document.getElementById('m-prestasi-edit-atlet').innerHTML=pilihanAtletPrestasi();
  document.getElementById('m-prestasi-edit-atlet').value=athlete;
  document.getElementById('m-prestasi-edit-acara').value=acara;
  document.getElementById('m-prestasi-edit-bulan').innerHTML=pilihanBulanPrestasi();
  document.getElementById('m-prestasi-edit-bulan').value=guna.kod;
  document.getElementById('m-prestasi-edit-bacaan').value=guna.v;
  openModal('modal-kemaskini-prestasi');
}
function padamPrestasi(acara){
  var d=dataPrestasi(document.getElementById('prestasi-athlete').value,acara);
  var r=rekodTerbaharu(d);
  if(!r){toast('Tiada rekod prestasi untuk dipadam.');return;}
  pilihPadam('prestasi',r.id);
}
async function simpanPrestasi(aksi){
  var p=aksi==='tambah'?'m-prestasi-':'m-prestasi-edit-';
  var data={
    aksi:aksi,
    id:aksi==='kemaskini'?PRESTASI_EDIT_ID:undefined,
    atlet_id:+document.getElementById(p+'atlet').value,
    acara:document.getElementById(p+'acara').value,
    bulan:document.getElementById(p+'bulan').value,
    bacaan:document.getElementById(p+'bacaan').value
  };
  if(!data.atlet_id||!data.acara||!data.bulan||!data.bacaan){toast('Gagal kemaskini maklumat. Sila lengkapkan semua maklumat prestasi.');return;}
  try{
    var res=await postJson('api/prestasi.php',data);
    closeModal(aksi==='tambah'?'modal-tambah-prestasi':'modal-kemaskini-prestasi');
    document.getElementById('prestasi-athlete').value=data.atlet_id;
    toast(res.message);
    loadPrestasi();
  }catch(error){ralat(error);}
}

/* ── Pakej sukan (admin) ── */
var PAKEJ_SENARAI=null;
var PAKEJ_EDIT_ID=null;
async function muatPakejSenarai(){
  PAKEJ_SENARAI=(await api('api/pakej.php')).data;
  isiPenapisPakej();
  return PAKEJ_SENARAI;
}
// Penapis pakej di semua halaman admin mengikut pangkalan data (pilihan semasa dikekalkan).
function isiPenapisPakej(){
  ['atlet-pakej-filter','bayar-pakej-filter','prestasi-pakej-filter','hadir-pakej-filter','laporan-pakej-individu','laporan-pakej-filter'].forEach(function(id){
    var sel=document.getElementById(id),nilai=sel.value;
    sel.innerHTML='<option>Semua Pakej</option>'+PAKEJ_SENARAI.map(function(p){return '<option>'+esc(p.nama_pakej)+'</option>';}).join('');
    sel.value=nilai;
    if(sel.selectedIndex<0)sel.selectedIndex=0;
  });
}
async function loadPakej(){
  var tbody=document.getElementById('pakej-tbody');
  try{
    var pakej=await muatPakejSenarai();
    tbody.innerHTML=pakej.length?pakej.map(function(p){
      var poster=p.poster?'background-image:url(&#39;'+esc(encodeURI(p.poster))+'&#39;);background-size:cover;background-position:center;':'background:var(--bg);';
      return '<tr>'+
        '<td><div style="width:48px;height:38px;border-radius:6px;'+poster+'"></div></td>'+
        '<td style="font-weight:500;">'+esc(p.nama_pakej)+'</td>'+
        '<td style="color:var(--tx2);">'+esc(p.sukan)+'</td>'+
        '<td>'+esc(p.hari)+'</td>'+
        '<td>'+esc(p.sesi)+'</td>'+
        '<td style="font-weight:500;">'+rm0(p.harga)+'/bulan</td>'+
        '<td><button class="ic-btn" style="color:var(--pri-d)" onclick="pilihPakej('+p.id+')"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 20h4L19 9l-4-4L4 16z"/><path d="M14 6l4 4"/></svg></button><button class="ic-btn" style="color:var(--rd)" onclick="pilihPadam(\'pakej\','+p.id+')"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 7h16M10 11v6M14 11v6M6 7l1 13h10l1-13M9 7V4h6v3"/></svg></button></td></tr>';
    }).join(''):'<tr><td colspan="7" style="text-align:center;color:var(--tx3);padding:24px;">Tiada pakej.</td></tr>';
  }catch(error){
    tbody.innerHTML='<tr><td colspan="7" style="text-align:center;padding:24px;">Data gagal dimuatkan. Sila cuba lagi.</td></tr>';
    ralat(error);
  }
}
function pilihPakej(id){
  var p=(PAKEJ_SENARAI||[]).find(function(x){return x.id===id;});
  if(!p){toast('Pakej tidak dijumpai.');return;}
  PAKEJ_EDIT_ID=id;
  document.getElementById('m-pakej-edit-nama').value=p.nama_pakej||'';
  document.getElementById('m-pakej-edit-sukan').value=p.sukan||'';
  document.getElementById('m-pakej-edit-hari').value=p.hari||'';
  document.getElementById('m-pakej-edit-yuran').value=p.harga;
  var sesiSel=document.getElementById('m-pakej-edit-sesi');
  if(!Array.from(sesiSel.options).some(function(o){return o.value===p.sesi;})&&p.sesi){sesiSel.add(new Option(p.sesi,p.sesi));}
  sesiSel.value=p.sesi||'Pagi';
  document.getElementById('m-pakej-edit-poster').value='';
  openModal('modal-kemaskini-pakej');
}
function pilihPoster(input){if(input.files[0])toast('Poster dipilih: '+input.files[0].name);}
async function simpanPakej(aksi){
  var p=aksi==='tambah'?'m-pakej-':'m-pakej-edit-';
  var fd=new FormData();
  fd.append('aksi',aksi);
  if(aksi==='kemaskini')fd.append('id',PAKEJ_EDIT_ID);
  fd.append('nama_pakej',document.getElementById(p+'nama').value.trim());
  fd.append('sukan',document.getElementById(p+'sukan').value.trim());
  fd.append('hari',document.getElementById(p+'hari').value.trim());
  fd.append('harga',document.getElementById(p+'yuran').value);
  fd.append('sesi',document.getElementById(p+'sesi').value);
  var poster=document.getElementById(p+'poster').files[0];
  if(poster)fd.append('poster',poster);
  if(!fd.get('nama_pakej')||!fd.get('sukan')||!fd.get('hari')||!fd.get('harga')){toast('Gagal kemaskini maklumat. Sila lengkapkan semua maklumat pakej.');return;}
  try{
    var res=await api('api/pakej.php',{method:'POST',body:fd});
    closeModal(aksi==='tambah'?'modal-tambah-pakej':'modal-kemaskini-pakej');
    toast(res.message);
    loadPakej();
  }catch(error){ralat(error);}
}

/* ── Jurulatih (admin) ── */
var JURULATIH_SENARAI=[];
var JURULATIH_EDIT_ID=null;
var MEDAN_JURULATIH={nama:'nama',kp:'no_kp',tarikhlahir:'tarikh_lahir',kepakaran:'kepakaran',pakej:'pakej_id',tel:'telefon',emel:'email',namawaris:'nama_waris',telwaris:'telefon_waris',emelwaris:'emel_waris'};
async function loadJurulatih(){
  var tbody=document.getElementById('jurulatih-tbody');
  try{
    JURULATIH_SENARAI=(await api('api/jurulatih.php')).data;
    isiPilihanPakejJurulatih();
    tbody.innerHTML=JURULATIH_SENARAI.length?JURULATIH_SENARAI.map(function(j){
      return '<tr>'+
        '<td style="font-weight:500;">'+esc(j.nama)+'</td><td style="color:var(--tx2);">'+esc(j.no_kp||'-')+'</td>'+
        '<td>'+(j.kepakaran?'<span class="badge badge-primary">'+esc(j.kepakaran)+'</span>':'-')+'</td><td>'+esc(j.pakej||'-')+'</td><td>'+esc(j.telefon||'-')+'</td><td style="color:var(--tx2);">'+esc(j.email||'-')+'</td>'+
        '<td><button class="ic-btn" style="color:var(--pri-d)" onclick="pilihJurulatih('+j.id+')"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 20h4L19 9l-4-4L4 16z"/><path d="M14 6l4 4"/></svg></button><button class="ic-btn" style="color:var(--rd)" onclick="pilihPadam(\'jurulatih\','+j.id+')"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 7h16M10 11v6M14 11v6M6 7l1 13h10l1-13M9 7V4h6v3"/></svg></button></td></tr>';
    }).join(''):'<tr><td colspan="7" style="text-align:center;color:var(--tx3);padding:24px;">Tiada rekod jurulatih. Klik "+ Tambah Jurulatih" untuk menambah.</td></tr>';
  }catch(error){
    tbody.innerHTML='<tr><td colspan="7" style="text-align:center;padding:24px;">Data gagal dimuatkan. Sila cuba lagi.</td></tr>';
    ralat(error);
  }
}
async function isiPilihanPakejJurulatih(){
  try{
    var senarai=await muatPakejSenarai();
    var pilihan='<option value="">-- Pilih pakej --</option>'+senarai.map(function(p){return '<option value="'+p.id+'">'+esc(p.nama_pakej)+'</option>';}).join('');
    ['m-jurulatih-pakej','m-jurulatih-edit-pakej'].forEach(function(id){
      var sel=document.getElementById(id);
      var nilai=sel.value;
      sel.innerHTML=pilihan;
      sel.value=nilai;
    });
  }catch(error){console.error(error);}
}
function pilihJurulatih(id){
  var j=JURULATIH_SENARAI.find(function(x){return +x.id===id;});
  if(!j){toast('Rekod jurulatih tidak dijumpai.');return;}
  JURULATIH_EDIT_ID=id;
  Object.keys(MEDAN_JURULATIH).forEach(function(f){document.getElementById('m-jurulatih-edit-'+f).value=j[MEDAN_JURULATIH[f]]||'';});
  openModal('modal-kemaskini-jurulatih');
}
async function simpanJurulatih(aksi){
  var p=aksi==='tambah'?'m-jurulatih-':'m-jurulatih-edit-';
  var data={aksi:aksi};
  if(aksi==='kemaskini')data.id=JURULATIH_EDIT_ID;
  Object.keys(MEDAN_JURULATIH).forEach(function(f){data[MEDAN_JURULATIH[f]]=document.getElementById(p+f).value.trim();});
  if(['nama','no_kp','tarikh_lahir','kepakaran','pakej_id','telefon','email','nama_waris','telefon_waris'].some(function(k){return !data[k];})){
    toast('Gagal kemaskini maklumat. Sila lengkapkan semua maklumat wajib jurulatih.');return;
  }
  try{
    var res=await postJson('api/jurulatih.php',data);
    closeModal(aksi==='tambah'?'modal-tambah-jurulatih':'modal-kemaskini-jurulatih');
    toast(res.message);
    loadJurulatih();
  }catch(error){ralat(error);}
}

/* ── Dashboard ── */
function masaLalu(t){
  if(!t)return '';
  var saat=(Date.now()-new Date(String(t).replace(' ','T')).getTime())/1000;
  if(isNaN(saat))return '';
  if(saat<60)return 'baru sahaja';
  if(saat<3600)return Math.floor(saat/60)+' minit lalu';
  if(saat<86400)return Math.floor(saat/3600)+' jam lalu';
  return Math.floor(saat/86400)+' hari lalu';
}
async function muatkanDashboardAdmin(){
  try{
    var d=(await api('api/dashboard-admin.php')).data;
    var bln=d.bulan_semasa.split(' ');
    var idx=BULAN_MS.indexOf(bln[0]);
    document.getElementById('dash-admin-atlet').textContent=d.jumlah_atlet;
    document.getElementById('dash-admin-kutipan-label').textContent='Kutipan Yuran ('+BULAN_PENDEK[idx]+')';
    document.getElementById('dash-admin-kutipan').textContent=rm0(d.kutipan_bulan_ini);
    document.getElementById('dash-admin-kutipan-note').textContent='Daripada '+d.bil_atlet_bayar+' atlet';
    document.getElementById('dash-admin-hadir').textContent=d.kehadiran_purata==null?'–':d.kehadiran_purata+'%';
    document.getElementById('dash-admin-hadir-note').textContent=d.bulan_semasa;
    document.getElementById('dash-admin-tertunggak').textContent=d.tertunggak;
    document.getElementById('dash-admin-carta-title').textContent='Kutipan Yuran '+bln[1]+' (RM)';
    var maks=d.carta.reduce(function(m,c){return Math.max(m,c.jumlah);},0);
    document.getElementById('dash-admin-carta').innerHTML=d.carta.map(function(c,i){
      var h=maks>0?Math.round(c.jumlah/maks*79):0;
      return '<div class="bar-col"><div class="bar-val">'+rm0(c.jumlah)+'</div><div class="bar" style="height:'+h+'px;"></div><div class="bar-lbl">'+BULAN_PENDEK[i]+'</div></div>';
    }).join('');
    var gayaAv='width:34px;height:34px;border-radius:50%;background:var(--pri-l);color:var(--pri-d);display:flex;align-items:center;justify-content:center;font-size:11px;font-weight:700;flex-shrink:0;';
    document.getElementById('dash-admin-terkini').innerHTML='<div class="card-title">Pendaftaran Terkini</div>'+(d.terkini.length?d.terkini.map(function(a){
      var masa=masaLalu(a.tarikh_daftar);
      return '<div style="display:flex;align-items:center;gap:12px;padding:11px 0;border-bottom:1px solid var(--border);">'+
        '<div class="av" style="'+gayaAv+'">'+esc(inisial(a.nama))+'</div>'+
        '<div><div style="font-weight:500;">'+esc(a.nama)+'</div><div style="font-size:12px;color:var(--tx2);">'+esc(a.pakej||'-')+(masa?' · '+masa:'')+'</div></div></div>';
    }).join(''):'<div class="empty">Tiada pendaftaran.</div>');
  }catch(error){ralat(error,'Data dashboard gagal dimuatkan.');}
}
var HARI_MINGGU=['Ahad','Isnin','Selasa','Rabu','Khamis','Jumaat','Sabtu'];
function hariLatihanIndeks(hari){
  return HARI_MINGGU.map(function(h,i){return String(hari||'').indexOf(h)>-1?i:-1;}).filter(function(i){return i>-1;});
}
function isoTarikh(d){return d.getFullYear()+'-'+String(d.getMonth()+1).padStart(2,'0')+'-'+String(d.getDate()).padStart(2,'0');}
// Masa sesi daripada teks sesi atlet, cth. "Sesi Malam (8.00pm – 9.15pm)" -> "8.00pm – 9.15pm".
function masaSesi(sesi){var m=String(sesi||'').match(/\(([^)]+)\)/);return m?m[1]:'';}
function jamTamatSesi(sesi){
  var m=masaSesi(sesi).match(/(\d{1,2})(?:[.:](\d{2}))?\s*(am|pm)\s*$/i);
  if(!m)return 24;
  var j=+m[1]%12+(m[3].toLowerCase()==='pm'?12:0);
  return j+(+(m[2]||0))/60;
}
// Bilangan sesi latihan dalam bulan semasa mengikut hari tetap pakej.
function sesiDalamBulan(hari){
  var h=hariLatihanIndeks(hari),d=new Date(),b=d.getMonth(),n=0;
  d=new Date(d.getFullYear(),b,1);
  while(d.getMonth()===b){if(h.indexOf(d.getDay())>-1)n++;d.setDate(d.getDate()+1);}
  return n;
}
// Tarikh latihan seterusnya; sesi hari ini dilangkau jika masanya sudah tamat.
function latihanSeterusnya(hari,sesi){
  var h=hariLatihanIndeks(hari);
  if(!h.length)return '-';
  var d=new Date(),masa=masaSesi(sesi);
  if(d.getHours()+d.getMinutes()/60>=jamTamatSesi(sesi))d.setDate(d.getDate()+1);
  for(var n=0;n<8;n++){
    if(h.indexOf(d.getDay())>-1)return HARI_MINGGU[d.getDay()]+', '+formatTarikh(isoTarikh(d))+(masa?' · '+masa:'');
    d.setDate(d.getDate()+1);
  }
  return '-';
}
async function muatkanDashboardAtlet(){
  try{
    var d=(await api('api/dashboard-atlet.php')).data;
    var sesiPendek=String(d.atlet.sesi||'').split(' (')[0];
    document.getElementById('dash-pakej').textContent=d.atlet.pakej||'-';
    document.getElementById('dash-pakej-info').textContent=(sesiPendek||'-')+(d.harga!=null?' · '+rm0(d.harga)+'/bulan':'');
    var pct=d.jumlah_sesi?Math.round(d.hadir/d.jumlah_sesi*100):null;
    document.getElementById('dash-hadir-label').textContent='Kehadiran '+d.bulan_semasa;
    var pctEl=document.getElementById('dash-hadir-pct');
    pctEl.textContent=pct==null?'–':pct+'%';
    pctEl.style.color=pct==null?'var(--tx3)':pctColor(pct);
    document.getElementById('dash-hadir-note').textContent=d.hadir+' daripada '+d.jumlah_sesi+' sesi direkod';
    var sebulan=sesiDalamBulan(d.hari);
    document.getElementById('dash-hadir-bulan').textContent=d.bulan_semasa+' · '+sebulan+' sesi sebulan ('+(d.hari||'-')+')';
    document.getElementById('dash-hadir-sesi').textContent='Hadir '+d.hadir+' / '+sebulan;
    var prog=document.getElementById('dash-hadir-prog');
    prog.style.width=(sebulan?Math.min(100,Math.round(d.hadir/sebulan*100)):0)+'%';
    prog.className='prog'+(pct==null||pct>=80?'':pct>=60?' warn':' danger');
    document.getElementById('dash-latihan-seterusnya').textContent=latihanSeterusnya(d.hari,d.atlet.sesi);
    var inv=d.invois_terkini;
    var st=inv?(STATUS_BAYAR[inv.status]||STATUS_BAYAR.belum):null;
    document.getElementById('dash-yuran-badge').innerHTML=st?'<span class="badge '+st.badge+'">'+st.teks+'</span>':'<span class="badge badge-default">Tiada Invois</span>';
    document.getElementById('dash-yuran-bulan').textContent=inv?inv.bulan:'-';
    var t=d.invois_tertunggak;
    ATLET_YURAN.sudahBayar=!t;
    if(t){
      document.getElementById('dash-notif-teks').textContent=t.status==='ditolak'
        ?'Bukti pembayaran invois '+t.bulan+' ditolak ('+rm2(t.jumlah)+'). Sila muat naik semula.'
        :'Invois '+t.bulan+' belum dibayar ('+rm2(t.jumlah)+').';
    }
    document.getElementById('dashInvoisNotif').style.display=t?'':'none';
    // Kad prestasi: bacaan terkini 4 acara dan perubahan berbanding purata 3 bulan sebelumnya.
    document.getElementById('dash-kp-bulan').textContent='KAD PRESTASI · '+String(d.bulan_prestasi||d.bulan_semasa).toUpperCase();
    document.getElementById('dash-kp-nama').textContent=d.atlet.nama||'-';
    document.getElementById('dash-kp-pakej').textContent=d.atlet.pakej||'-';
    var ikutAcara={},terbaik=null;
    d.prestasi.forEach(function(p){ikutAcara[p.acara]=p;});
    document.getElementById('dash-prestasi-tbody').innerHTML=PRESTASI_ACARA.map(function(acara){
      var p=ikutAcara[acara],unit=acara.indexOf('(saat)')>-1?' s':' m';
      if(!p)return '<tr><td>'+esc(acara.split(' (')[0])+'</td><td class="n" style="color:var(--tx3);font-weight:500;">&ndash;</td><td style="color:var(--tx3);">Tiada rekod</td></tr>';
      var pc=prestasiPctVal(acara,p.sebelum,p.terkini);
      if(pc!=null&&pc>=0.05&&(!terbaik||pc>terbaik.pc))terbaik={acara:acara,pc:pc};
      var tag=pc==null?'<span class="kp-tag kp-kekal">Rekod pertama</span>'
        :Math.abs(pc)<0.05?'<span class="kp-tag kp-kekal">Kekal</span>'
        :pc>0?'<span class="kp-tag kp-naik">&#8593; Meningkat '+pc.toFixed(1)+'%</span>'
        :'<span class="kp-tag kp-turun">&#8595; Menurun '+Math.abs(pc).toFixed(1)+'%</span>';
      return '<tr><td>'+esc(acara.split(' (')[0])+'</td><td class="n">'+Number(p.terkini).toFixed(2)+unit+'</td><td>'+tag+'</td></tr>';
    }).join('');
    document.getElementById('dash-kp-terbaik').textContent=terbaik?terbaik.acara.split(' (')[0]+' +'+terbaik.pc.toFixed(1)+'%':'-';
    paparLencana(d);
  }catch(error){ralat(error,'Data dashboard gagal dimuatkan.');}
}

// Lencana pencapaian atlet (dikira daripada data dashboard; lencana belum dicapai dipaparkan pudar).
var IKON_LENCANA={
  api:'<path d="M12 22c4 0 7-3 7-7 0-4-3-6-4-10-2 2-3 4-3 6-1-1-2-2-2-4-2 2-5 5-5 8 0 4 3 7 7 7z"/>',
  tanda:'<path d="M4 12l5 5L20 6"/>',
  naik:'<path d="M3 17l6-6 4 4 8-8"/><path d="M14 7h7v7"/>',
  bintang:'<path d="M12 3l2.8 5.7 6.2.9-4.5 4.4 1 6.2L12 17.3 6.5 20.2l1-6.2L3 9.6l6.2-.9z"/>',
  dompet:'<rect x="3" y="6" width="18" height="13" rx="2"/><path d="M3 10h18"/><circle cx="16.5" cy="14.5" r="1.2"/>'
};
function paparLencana(d){
  var pct=d.jumlah_sesi?Math.round(d.hadir/d.jumlah_sesi*100):null;
  var naik=d.prestasi.filter(function(p){var v=prestasiPctVal(p.acara,p.sebelum,p.terkini);return v!=null&&v>=0.05;}).length;
  var senarai=[
    ['api','Kehadiran Sempurna','Hadir 100% sesi latihan bulan ini',pct===100&&d.jumlah_sesi>=2],
    ['tanda','Atlet Komited','Kehadiran 80% ke atas bulan ini',pct!=null&&pct>=80],
    ['naik','Prestasi Meningkat',naik?'Meningkat dalam '+naik+' acara':'Tingkatkan prestasi dalam mana-mana acara',naik>0],
    ['bintang','Serba Boleh','Meningkat dalam 3 acara atau lebih',naik>=3],
    ['dompet','Yuran Dijelaskan','Tiada yuran tertunggak',!d.invois_tertunggak]
  ];
  document.getElementById('dash-lencana').innerHTML=senarai.map(function(l){
    return '<div class="lencana '+(l[3]?'dapat':'kunci')+'" title="'+(l[3]?'Dicapai':'Belum dicapai')+'"><div class="ik"><svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">'+IKON_LENCANA[l[0]]+'</svg></div><b>'+l[1]+'</b><small>'+l[2]+'</small></div>';
  }).join('');
}
// Kategori atlet: belum bayar yuran pendaftaran / baharu (< 1 bulan) / berdaftar (>= 1 bulan).
var KATEGORI_ATLET={
  belum:{teks:'Belum Berdaftar',badge:'badge-danger'},
  baharu:{teks:'Atlet Baharu',badge:'badge-info'},
  berdaftar:{teks:'Atlet Berdaftar',badge:'badge-success'}
};
function badgeStatusAtlet(kategori){
  var kat=KATEGORI_ATLET[kategori]||KATEGORI_ATLET.belum;
  return '<span class="badge '+kat.badge+'">'+kat.teks+'</span>';
}
async function loadAtlet() {
  const tbody = document.getElementById('atlet-tbody');

  try {
    const response = await fetch('api/senarai-atlet.php');
    const result = await response.json();

    if (!response.ok || !result.success) {
      throw new Error('Data atlet gagal dimuatkan.');
    }

    if (result.data.length === 0) {
      tbody.innerHTML = `
        <tr>
          <td colspan="6" style="text-align:center;padding:24px;">
            Tiada rekod atlet.
          </td>
        </tr>`;
      return;
    }

    tbody.innerHTML = result.data.map(function(atlet) {
      const selamat = esc;

      return `
        <tr>
          <td><div style="font-weight:500;">${selamat(atlet.nama)}</div></td>
          <td style="color:var(--tx2);">${selamat(atlet.no_kp)}</td>
          <td>${selamat(atlet.pakej)}</td>
          <td style="color:var(--tx2);">${selamat(atlet.email)}</td>
          <td>${badgeStatusAtlet(atlet.kategori)}</td>
          <td>
<button class="ic-btn" style="color:var(--pri-d)"
  onclick="pilihAtletUntukDikemaskini(${Number(atlet.id)})" title="Kemaskini"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 20h4L19 9l-4-4L4 16z"/><path d="M14 6l4 4"/></svg></button>
<button class="ic-btn" style="color:var(--rd)"
  onclick="pilihAtletUntukDipadam(${Number(atlet.id)})" title="Padam"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 7h16M10 11v6M14 11v6M6 7l1 13h10l1-13M9 7V4h6v3"/></svg></button>
          </td>
        </tr>`;
    }).join('');

    filterAtlet();

  } catch (error) {
    console.error(error);
    tbody.innerHTML = `
      <tr>
        <td colspan="6" style="text-align:center;padding:24px;">
          Data gagal dimuatkan. Sila cuba lagi.
        </td>
      </tr>`;
  }
}

let atletUntukDipadam = null;
function pilihAtletUntukDipadam(id) {
  atletUntukDipadam = id;
  PADAM_SASARAN = {jenis: 'atlet', id: id};
  openModal('modal-padam');
}
let atletUntukDikemaskini = null;

// Pilihan sesi dalam modal kemaskini atlet mengikut pakej yang dipilih.
function isiSesiModalAtlet(sesiSemasa){
  const sesiSelect = document.getElementById('m-atlet-sesi');
  const pilihan = sesiUntukPakej(document.getElementById('m-atlet-pakej').value);
  sesiSelect.innerHTML = pilihan.map(s => '<option>' + esc(s) + '</option>').join('');
  if (sesiSemasa && pilihan.indexOf(sesiSemasa) > -1) sesiSelect.value = sesiSemasa;
}
document.getElementById('m-atlet-pakej').addEventListener('change', function(){ isiSesiModalAtlet(); });

async function pilihAtletUntukDikemaskini(id) {
  atletUntukDikemaskini = id;

  try {
    const response = await fetch('api/senarai-atlet.php');
    const result = await response.json();

    if (!response.ok || !result.success) {
      toast('Maklumat atlet gagal dimuatkan.');
      return;
    }

    const atlet = result.data.find(item => Number(item.id) === Number(id));

    if (!atlet) {
      toast('Rekod atlet tidak dijumpai.');
      return;
    }

    document.getElementById('m-atlet-nama').value = atlet.nama || '';
    document.getElementById('m-atlet-kp').value = atlet.no_kp || '';
    document.getElementById('m-atlet-tarikhlahir').value = atlet.tarikh_lahir || '';
    document.getElementById('m-atlet-emel').value = atlet.email || '';

    // Senarai pakej diambil daripada pangkalan data (termasuk pakej baharu).
    const pakejSelect = document.getElementById('m-atlet-pakej');
    try {
      const senarai = await muatPakejSenarai();
      if (senarai.length) {
        pakejSelect.innerHTML = senarai.map(p => '<option>' + esc(p.nama_pakej) + '</option>').join('');
      }
    } catch (e) { console.error(e); }
    const pakejPilihan = Array.from(pakejSelect.options).find(
      option => option.value === atlet.pakej || option.textContent === atlet.pakej
    );
    if (pakejPilihan) pakejSelect.value = pakejPilihan.value;

    isiSesiModalAtlet(atlet.sesi);

    document.getElementById('m-atlet-telwaris').value = atlet.no_telefon_waris || '';

    openModal('modal-kemaskini-atlet');

  } catch (error) {
    console.error(error);
    toast('Tidak dapat memuatkan maklumat atlet.');
  }
}
async function padamAtlet() {
  if (!atletUntukDipadam) {
    toast('Sila pilih rekod atlet yang hendak dipadam.');
    return;
  }

  try {
    const response = await fetch('api/padam-atlet.php', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json'
      },
      body: JSON.stringify({
        id: atletUntukDipadam
      })
    });

    const result = await response.json();

    if (!response.ok || !result.success) {
      toast(result.message || 'Rekod atlet gagal dipadam.');
      return;
    }

    closeModal('modal-padam');
    atletUntukDipadam = null;
    PADAM_SASARAN = null;

    toast('Rekod atlet berjaya dipadam!');

    await loadAtlet();

  } catch (error) {
    console.error(error);
    toast('Sistem tidak dapat dihubungi. Sila cuba lagi.');
  }
}

// Fungsi pemuat data bagi setiap halaman (dipanggil oleh go()).
// Kad pakej halaman utama mengikut jadual pakej_sukan (pakej baharu admin turut dipaparkan).
async function muatPakejLanding(){
  try{
    var senarai=await muatPakejSenarai();
    if(!senarai.length)return;
    document.getElementById('landing-pakej').innerHTML=senarai.map(function(p){
      var poster=p.poster?"background-image:url('"+esc(encodeURI(p.poster))+"');background-size:contain;background-repeat:no-repeat;background-position:center;":'background:var(--bg);';
      var sesi=(PAKEJ_SESI[p.nama_pakej.replace(/^Pakej /,'')]||[]).map(function(s){return s.replace(/^Sesi /,'');}).join(' atau ')||p.sesi;
      var butiran=[p.hari,sesi,p.sukan].filter(Boolean).map(esc).join(' · ');
      return '<div class="pkg-card" onclick="go(&#39;p-login&#39;)"><div class="pkg-banner" style="'+poster+'"></div><div class="pkg-info">'+
        '<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:3px;"><span class="pkg-name">'+esc(p.nama_pakej)+'</span></div>'+
        '<div class="pkg-detail">'+butiran+'</div><div class="pkg-price">RM'+Math.round(p.harga)+'<small>/bulan</small></div></div></div>';
    }).join('');
  }catch(error){console.error(error);}
}
var PEMUAT_HALAMAN={
  'p-landing':muatPakejLanding,
  'p-daftar2':muatPakejDaftar,
  'p-invois':paparInvoisPendaftaran,
  'p-dash-atlet':muatkanDashboardAtlet,
  'p-profil-atlet':muatkanHalamanProfilAtlet,
  'p-bayar-atlet':muatkanPembayaranAtlet,
  'p-dash-admin':muatkanDashboardAdmin,
  'p-profil-admin':muatkanProfilAdmin,
  'p-atlet-admin':loadAtlet,
  'p-pakej-admin':loadPakej,
  'p-bayar-admin':loadBayarAdmin,
  'p-prestasi-admin':loadPrestasi,
  'p-hadir-admin':loadHadirHalaman,
  'p-jurulatih-admin':loadJurulatih
};

// Semasa halaman dimuat (atau dimuat semula), pulihkan sesi log masuk jika masih sah.
(async function mulaAplikasi(){
  // Butang menu untuk skrin kecil: buka/tutup sidebar setiap halaman.
  document.querySelectorAll('.page').forEach(function(pg){
    var tb=pg.querySelector('.topbar'),sb=pg.querySelector('.sidebar');
    if(!tb||!sb)return;
    var b=document.createElement('button');
    b.type='button';b.className='nav-togol';b.setAttribute('aria-label','Menu');
    b.innerHTML='<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"><path d="M4 7h16M4 12h16M4 17h16"/></svg>';
    b.onclick=function(){pg.classList.toggle('nav-buka');};
    tb.insertBefore(b,tb.firstChild);
    sb.addEventListener('click',function(e){if(e.target.closest('.nav-item'))pg.classList.remove('nav-buka');});
  });
  muatPakejLanding();
  var mesej=bacaStorage('at_toast');
  if(mesej){simpanStorage('at_toast',null);toast(mesej);}
  try{
    var j=await api('api/sesi.php');
    if(j.data){
      SESI=j.data;
      var simpan=bacaStorage('at_halaman');
      go(simpan&&perananHalaman(simpan)===SESI.peranan?simpan:dashboardPeranan());
    }
  }catch(error){console.error(error);}
})();
</script>
<script src="pembantu.js"></script>

</body></html>