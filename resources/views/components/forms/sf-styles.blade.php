@once
<style>
    .hopn-sf-section { padding:80px 0; }
    .hopn-sf-grid { display:grid; grid-template-columns:minmax(0,5fr) minmax(0,7fr); gap:56px; align-items:start; }
    .hopn-sf-eyebrow { display:block; font-size:11px; font-weight:700; letter-spacing:.1em; text-transform:uppercase; margin:0 0 14px; }
    .hopn-sf-title { font-size:clamp(24px,3vw,36px); font-weight:800; line-height:1.15; margin:0 0 16px; overflow-wrap:break-word; hyphens:auto; -webkit-hyphens:auto; }
    .hopn-sf-text { font-size:14.5px; line-height:1.75; margin:0 0 16px; max-width:460px; }
    .hopn-sf-mail { font-size:13.5px; }
    .hopn-sf-mail a { text-decoration:underline; text-underline-offset:3px; }

    .hopn-sf { display:grid; gap:20px; }
    .hopn-sf-row { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:20px; }
    .hopn-sf label.hopn-sf-label, .hopn-sf legend.hopn-sf-label { display:block; font-size:13.5px; font-weight:700; margin:0 0 8px; padding:0; }
    .hopn-sf .hopn-sf-opt { font-weight:500; opacity:.75; }
    .hopn-sf .hopn-sf-hint { display:block; font-size:12px; margin:-2px 0 8px; opacity:.8; }
    .hopn-sf input[type="text"], .hopn-sf input[type="email"], .hopn-sf input[type="url"], .hopn-sf textarea {
        width:100%; border-radius:8px; padding:11px 14px; font-size:14.5px; line-height:1.4; border:1px solid; outline:none; transition:border-color .2s ease, box-shadow .2s ease; font-family:inherit; }
    .hopn-sf textarea { min-height:150px; resize:vertical; }
    .hopn-sf select { width:100%; border-radius:8px; padding:11px 42px 11px 14px; font-size:14.5px; line-height:1.4; border:1px solid; outline:none; font-family:inherit; cursor:pointer;
        appearance:none; -webkit-appearance:none; background-repeat:no-repeat; background-position:right 14px center; background-size:14px;
        background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%238FB8CC' stroke-width='2.6' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M6 9l6 6 6-6'/%3E%3C/svg%3E"); transition:border-color .2s ease, box-shadow .2s ease; }
    [dir="rtl"] .hopn-sf select { padding:11px 14px 11px 42px; background-position:left 14px center; }
    .hopn-sf fieldset { border:0; margin:0; padding:0; min-width:0; }
    .hopn-sf-checks { display:grid; grid-template-columns:repeat(auto-fill,minmax(200px,1fr)); gap:12px 20px; }
    .hopn-sf-check { display:flex; align-items:flex-start; gap:10px; font-size:14px; line-height:1.4; cursor:pointer; font-weight:600; }
    .hopn-sf-check input { width:18px; height:18px; margin:1px 0 0; flex:none; accent-color:#245B78; cursor:pointer; }
    .hopn-sf-consent { display:flex; align-items:flex-start; gap:10px; font-size:13.5px; line-height:1.55; font-weight:600; }
    .hopn-sf-consent input { width:18px; height:18px; margin-top:2px; flex:none; accent-color:#245B78; }
    .hopn-sf-consent a { text-decoration:underline; text-underline-offset:3px; }
    .hopn-sf-error { font-size:12.5px; font-weight:600; margin:6px 0 0; }
    .hopn-sf-submit { display:inline-flex; align-items:center; justify-content:center; gap:10px; padding:13px 28px; border-radius:10px; border:1px solid #245B78; background:#245B78; color:#FFFFFF; font-size:14.5px; font-weight:700; cursor:pointer; justify-self:start; transition:transform .25s ease, box-shadow .25s ease, background-color .25s ease; box-shadow:0 10px 24px -14px rgba(15,34,48,.65); }
    .hopn-sf-submit:hover { background:#1D4D66; transform:translateY(-2px); box-shadow:0 16px 30px -14px rgba(15,34,48,.7); }
    .hopn-sf-submit:focus-visible { outline:3px solid #8FB8CC; outline-offset:3px; }

    /* dark (default) */
    html:root[data-theme="dark"] .hopn-sf select { background-color:#0F172A; border-color:#334155; color:#F1F5F9; }
    html:root[data-theme="dark"] .hopn-sf select option { background:#0F172A; color:#F1F5F9; }
    html:root[data-theme="dark"] .hopn-sf select:focus { border-color:#8FB8CC; box-shadow:0 0 0 3px rgba(143,184,204,.25); }
    html:root[data-theme="dark"] .hopn-sf-title { color:#FFFFFF; }
    html:root[data-theme="dark"] .hopn-sf-eyebrow, html:root[data-theme="dark"] .hopn-sf-mail a, html:root[data-theme="dark"] .hopn-sf-text a { color:#8FB8CC; }
    html:root[data-theme="dark"] .hopn-sf-text, html:root[data-theme="dark"] .hopn-sf-mail { color:#CBD5E1; }
    html:root[data-theme="dark"] .hopn-sf .hopn-sf-label, html:root[data-theme="dark"] .hopn-sf-check, html:root[data-theme="dark"] .hopn-sf-consent { color:#E2E8F0; }
    html:root[data-theme="dark"] .hopn-sf .hopn-sf-hint { color:#94A3B8; }
    html:root[data-theme="dark"] .hopn-sf input[type="text"], html:root[data-theme="dark"] .hopn-sf input[type="email"], html:root[data-theme="dark"] .hopn-sf input[type="url"], html:root[data-theme="dark"] .hopn-sf textarea { background:#0F172A; border-color:#334155; color:#F1F5F9; }
    html:root[data-theme="dark"] .hopn-sf input:focus, html:root[data-theme="dark"] .hopn-sf textarea:focus { border-color:#8FB8CC; box-shadow:0 0 0 3px rgba(143,184,204,.25); }
    html:root[data-theme="dark"] .hopn-sf-error { color:#FDA4AF; }
    html:root[data-theme="dark"] .hopn-sf-consent a { color:#8FB8CC; }
    /* light */
    html:root[data-theme="light"] .hopn-sf select { background-color:#FFFFFF; border-color:#9FB3BE; color:#0F2230; background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%23245B78' stroke-width='2.6' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M6 9l6 6 6-6'/%3E%3C/svg%3E"); }
    html:root[data-theme="light"] .hopn-sf select option { background:#FFFFFF; color:#0F2230; }
    html:root[data-theme="light"] .hopn-sf select:focus { border-color:#245B78; box-shadow:0 0 0 3px rgba(36,91,120,.2); }
    html:root[data-theme="light"] .hopn-sf-title { color:#0F2230; }
    html:root[data-theme="light"] .hopn-sf-eyebrow, html:root[data-theme="light"] .hopn-sf-mail a, html:root[data-theme="light"] .hopn-sf-text a { color:#245B78; }
    html:root[data-theme="light"] .hopn-sf-text, html:root[data-theme="light"] .hopn-sf-mail { color:#314656; }
    html:root[data-theme="light"] .hopn-sf .hopn-sf-label, html:root[data-theme="light"] .hopn-sf-check, html:root[data-theme="light"] .hopn-sf-consent { color:#0F2230; }
    html:root[data-theme="light"] .hopn-sf .hopn-sf-hint { color:#526170; }
    html:root[data-theme="light"] .hopn-sf input[type="text"], html:root[data-theme="light"] .hopn-sf input[type="email"], html:root[data-theme="light"] .hopn-sf input[type="url"], html:root[data-theme="light"] .hopn-sf textarea { background:#FFFFFF; border-color:#9FB3BE; color:#0F2230; }
    html:root[data-theme="light"] .hopn-sf input:focus, html:root[data-theme="light"] .hopn-sf textarea:focus { border-color:#245B78; box-shadow:0 0 0 3px rgba(36,91,120,.2); }
    html:root[data-theme="light"] .hopn-sf-error { color:#B42318; }
    html:root[data-theme="light"] .hopn-sf-consent a { color:#245B78; }
    html:root:not([data-theme]) .hopn-sf-title { color:#FFFFFF; }
    /* the site's global light/dark rules recolour <label>; keep every form label one colour */
    html:root[data-theme="light"] .hopn-sf label.hopn-sf-label:not(#hx), html:root[data-theme="light"] .hopn-sf legend.hopn-sf-label:not(#hx),
    html:root[data-theme="light"] .hopn-sf label.hopn-sf-check:not(#hx), html:root[data-theme="light"] .hopn-sf label.hopn-sf-consent:not(#hx) { color:#0F2230 !important; }
    html:root[data-theme="light"] .hopn-sf .hopn-sf-hint:not(#hx) { color:#526170 !important; }
    html:root[data-theme="light"] .hopn-sf p.hopn-sf-error:not(#hx) { color:#B42318 !important; }
    html:root[data-theme="dark"] .hopn-sf p.hopn-sf-error:not(#hx) { color:#FDA4AF !important; }
    html:root[data-theme="dark"] .hopn-sf label.hopn-sf-label:not(#hx), html:root[data-theme="dark"] .hopn-sf legend.hopn-sf-label:not(#hx),
    html:root[data-theme="dark"] .hopn-sf label.hopn-sf-check:not(#hx), html:root[data-theme="dark"] .hopn-sf label.hopn-sf-consent:not(#hx) { color:#E2E8F0 !important; }


    @media (max-width:900px) { .hopn-sf-grid { grid-template-columns:minmax(0,1fr); gap:32px; } .hopn-sf-section { padding:56px 0; } }
    @media (max-width:640px) { .hopn-sf-row { grid-template-columns:minmax(0,1fr); } .hopn-sf-submit { width:100%; justify-self:stretch; } }
    @media (prefers-reduced-motion: reduce) { .hopn-sf-submit { transition:none; } .hopn-sf-submit:hover { transform:none; } }
</style>
@endonce
