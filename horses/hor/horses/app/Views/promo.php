
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>متطلبات نظام مديرية الخيول</title>

<style>
@import url('https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&display=swap');

:root{
    --green:#426b5a;
    --green-dark:#2f5143;
    --green-soft:#edf4f0;
    --gold:#b38a55;
    --gold-soft:#faf4ea;
    --red:#b85d5d;
    --red-soft:#fbeeee;
    --blue:#557a98;
    --blue-soft:#eef5fa;
    --purple:#765f78;
    --purple-soft:#f5f0f6;

    --bg:#f5f7f6;
    --white:#fff;
    --text:#29352f;
    --muted:#78837d;
    --border:#e2e8e4;

    --shadow:0 8px 30px rgba(39,60,50,.06);
}

*{
    box-sizing:border-box;
}

html{
    scroll-behavior:smooth;
}

body{
    margin:0;
    background:var(--bg);
    color:var(--text);
    font-family:"Cairo",sans-serif;
    line-height:1.8;
}

a{
    color:inherit;
    text-decoration:none;
}

/* ================= HEADER ================= */

.header{
    background:
        linear-gradient(135deg,rgba(47,81,67,.97),rgba(76,113,96,.94));
    color:white;
    padding:55px 30px 65px;
    position:relative;
    overflow:hidden;
}

.header:after{
    content:"🐎";
    position:absolute;
    left:7%;
    top:5px;
    font-size:190px;
    opacity:.055;
}

.header-inner{
    max-width:1250px;
    margin:auto;
    position:relative;
    z-index:1;
}

.header-label{
    display:inline-block;
    padding:6px 13px;
    border:1px solid rgba(255,255,255,.2);
    background:rgba(255,255,255,.08);
    border-radius:30px;
    font-size:11px;
    margin-bottom:15px;
}

.header h1{
    margin:0 0 10px;
    font-size:32px;
    font-weight:800;
}

.header p{
    max-width:760px;
    margin:0;
    color:rgba(255,255,255,.82);
    font-size:14px;
}

.header-meta{
    display:flex;
    gap:10px;
    flex-wrap:wrap;
    margin-top:25px;
}

.meta{
    background:rgba(255,255,255,.09);
    border:1px solid rgba(255,255,255,.14);
    padding:7px 13px;
    border-radius:8px;
    font-size:11px;
}

/* ================= LAYOUT ================= */

.layout{
    max-width:1250px;
    margin:-25px auto 60px;
    position:relative;
    z-index:2;
    display:grid;
    grid-template-columns:240px 1fr;
    gap:20px;
}

.sidebar{
    background:white;
    border:1px solid var(--border);
    border-radius:16px;
    box-shadow:var(--shadow);
    padding:15px;
    height:max-content;
    position:sticky;
    top:20px;
}

.sidebar-title{
    font-size:12px;
    font-weight:700;
    color:var(--green-dark);
    padding:8px 10px 12px;
}

.sidebar a{
    display:block;
    padding:9px 11px;
    border-radius:8px;
    color:var(--muted);
    font-size:11px;
    margin:2px 0;
}

.sidebar a:hover{
    background:var(--green-soft);
    color:var(--green-dark);
}

.content{
    min-width:0;
}

/* ================= SECTION ================= */

.section{
    background:white;
    border:1px solid var(--border);
    border-radius:16px;
    margin-bottom:20px;
    box-shadow:var(--shadow);
    overflow:hidden;
}

.section-head{
    padding:22px 25px;
    border-bottom:1px solid var(--border);
    display:flex;
    align-items:flex-start;
    gap:15px;
}

.section-number{
    width:38px;
    height:38px;
    flex:none;
    border-radius:11px;
    background:var(--green-soft);
    color:var(--green);
    display:flex;
    justify-content:center;
    align-items:center;
    font-weight:800;
    font-size:13px;
}

.section-head h2{
    margin:0;
    font-size:18px;
    color:var(--green-dark);
}

.section-head p{
    margin:3px 0 0;
    color:var(--muted);
    font-size:11px;
}

.section-body{
    padding:25px;
}

/* ================= INTRO ================= */

.intro{
    background:linear-gradient(135deg,#f7faf8,#fff);
}

.intro-grid{
    display:grid;
    grid-template-columns:1.4fr 1fr;
    gap:20px;
}

.intro-text h2{
    margin:0 0 10px;
    color:var(--green-dark);
    font-size:21px;
}

.intro-text p{
    color:#65716b;
    font-size:13px;
}

.info-box{
    background:var(--green-soft);
    border:1px solid #dce9e2;
    padding:18px;
    border-radius:12px;
}

.info-box strong{
    display:block;
    color:var(--green-dark);
    font-size:12px;
    margin-bottom:5px;
}

.info-box p{
    margin:0;
    color:#64726b;
    font-size:11px;
}

/* ================= MODULES ================= */

.modules{
    display:grid;
    grid-template-columns:repeat(2,1fr);
    gap:14px;
}

.module{
    border:1px solid var(--border);
    border-radius:13px;
    padding:18px;
    transition:.2s;
    background:#fff;
}

.module:hover{
    border-color:#b7c9c0;
    transform:translateY(-2px);
}

.module-top{
    display:flex;
    align-items:center;
    gap:11px;
    margin-bottom:12px;
}

.module-icon{
    width:42px;
    height:42px;
    border-radius:11px;
    display:flex;
    justify-content:center;
    align-items:center;
    font-size:20px;
}

.module h3{
    margin:0;
    font-size:14px;
    color:var(--green-dark);
}

.module small{
    color:var(--muted);
    font-size:9px;
}

.module p{
    color:#69756f;
    font-size:11px;
    margin:0;
}

.green-icon{
    background:var(--green-soft);
}

.gold-icon{
    background:var(--gold-soft);
}

.blue-icon{
    background:var(--blue-soft);
}

.purple-icon{
    background:var(--purple-soft);
}

/* ================= REQUIREMENTS ================= */

.requirements{
    display:grid;
    gap:10px;
}

.req{
    display:flex;
    gap:12px;
    padding:12px 14px;
    border:1px solid #e7ece9;
    border-radius:10px;
    background:#fcfdfc;
}

.req-num{
    width:25px;
    height:25px;
    flex:none;
    background:var(--green-soft);
    color:var(--green);
    border-radius:7px;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:10px;
    font-weight:bold;
}

.req-content{
    flex:1;
}

.req strong{
    display:block;
    font-size:12px;
    color:#39463f;
}

.req p{
    margin:2px 0 0;
    font-size:10px;
    color:var(--muted);
}

/* ================= SUB SECTIONS ================= */

.subsection{
    margin-top:24px;
}

.subsection:first-child{
    margin-top:0;
}

.subsection h3{
    font-size:14px;
    color:var(--green-dark);
    margin:0 0 13px;
    padding-bottom:8px;
    border-bottom:1px solid var(--border);
}

/* ================= FEATURE LIST ================= */

.feature-list{
    display:grid;
    grid-template-columns:repeat(2,1fr);
    gap:9px;
}

.feature{
    background:#fafcfb;
    border:1px solid #e8edea;
    padding:10px 12px;
    border-radius:9px;
    font-size:11px;
    color:#5e6964;
}

.feature:before{
    content:"✓";
    color:var(--green);
    font-weight:bold;
    margin-left:7px;
}

/* ================= IMPORTANT RULES ================= */

.rules{
    display:grid;
    gap:12px;
}

.rule{
    display:flex;
    gap:13px;
    padding:15px;
    border-radius:11px;
    border:1px solid;
}

.rule-icon{
    width:35px;
    height:35px;
    flex:none;
    display:flex;
    justify-content:center;
    align-items:center;
    border-radius:9px;
    font-size:16px;
}

.rule h4{
    margin:0 0 2px;
    font-size:12px;
}

.rule p{
    margin:0;
    font-size:10px;
    color:#6d7772;
}

.rule.warning{
    background:var(--gold-soft);
    border-color:#eee1cc;
}

.rule.warning .rule-icon{
    background:#f2dfbf;
    color:var(--gold);
}

.rule.danger{
    background:var(--red-soft);
    border-color:#f0dada;
}

.rule.danger .rule-icon{
    background:#f3d3d3;
    color:var(--red);
}

.rule.info{
    background:var(--blue-soft);
    border-color:#dae8f1;
}

.rule.info .rule-icon{
    background:#d8e8f3;
    color:var(--blue);
}

.rule.success{
    background:var(--green-soft);
    border-color:#d9e8e0;
}

.rule.success .rule-icon{
    background:#d6e7df;
    color:var(--green);
}

/* ================= FLOW ================= */

.flow{
    display:flex;
    align-items:center;
    gap:8px;
    overflow-x:auto;
    padding:8px 2px 15px;
}

.flow-step{
    min-width:135px;
    padding:13px;
    border:1px solid var(--border);
    background:#fff;
    border-radius:10px;
    text-align:center;
}

.flow-step strong{
    display:block;
    color:var(--green-dark);
    font-size:11px;
}

.flow-step span{
    color:var(--muted);
    font-size:9px;
}

.arrow{
    color:#a5b2ab;
    font-size:18px;
}

/* ================= FILTER GRID ================= */

.filter-grid{
    display:grid;
    grid-template-columns:repeat(3,1fr);
    gap:10px;
}

.filter-item{
    border:1px solid var(--border);
    padding:12px;
    border-radius:9px;
    background:#fbfcfb;
}

.filter-item strong{
    display:block;
    font-size:11px;
    color:var(--green-dark);
}

.filter-item span{
    font-size:9px;
    color:var(--muted);
}

/* ================= PEDIGREE ================= */

.pedigree-preview{
    background:#fafcfb;
    border:1px solid var(--border);
    border-radius:12px;
    padding:20px;
}

.pedigree-levels{
    display:grid;
    grid-template-columns:repeat(4,1fr);
    gap:8px;
    align-items:center;
}

.pedigree-box{
    padding:12px 8px;
    background:white;
    border:1px solid #dce5e0;
    border-radius:9px;
    text-align:center;
}

.pedigree-box.main{
    background:var(--green-soft);
    border-color:#a9c3b6;
}

.pedigree-box strong{
    display:block;
    font-size:10px;
    color:var(--green-dark);
}

.pedigree-box span{
    display:block;
    font-size:8px;
    color:var(--muted);
}

/* ================= BOOK ================= */

.book-steps{
    display:grid;
    grid-template-columns:repeat(4,1fr);
    gap:10px;
}

.book-step{
    padding:14px;
    background:#fafcfb;
    border:1px solid var(--border);
    border-radius:10px;
}

.book-step b{
    display:flex;
    width:26px;
    height:26px;
    align-items:center;
    justify-content:center;
    background:var(--green);
    color:#fff;
    border-radius:7px;
    font-size:10px;
    margin-bottom:8px;
}

.book-step strong{
    display:block;
    font-size:11px;
}

.book-step span{
    color:var(--muted);
    font-size:9px;
}

/* ================= FOOTER ================= */

.footer{
    max-width:1250px;
    margin:0 auto 40px;
    text-align:center;
    color:#9aa39f;
    font-size:10px;
}

/* ================= RESPONSIVE ================= */

@media(max-width:950px){

    .layout{
        grid-template-columns:1fr;
        margin:15px;
    }

    .sidebar{
        position:static;
    }

    .sidebar nav{
        display:grid;
        grid-template-columns:repeat(3,1fr);
        gap:3px;
    }

    .sidebar-title{
        grid-column:1/-1;
    }

    .intro-grid,
    .modules{
        grid-template-columns:1fr;
    }

    .feature-list{
        grid-template-columns:1fr;
    }

    .filter-grid{
        grid-template-columns:repeat(2,1fr);
    }

    .book-steps{
        grid-template-columns:repeat(2,1fr);
    }

    .header{
        padding:40px 20px;
    }
}

@media(max-width:600px){

    .header h1{
        font-size:24px;
    }

    .section-body,
    .section-head{
        padding:17px;
    }

    .sidebar nav{
        grid-template-columns:repeat(2,1fr);
    }

    .filter-grid,
    .book-steps{
        grid-template-columns:1fr;
    }

    .pedigree-levels{
        grid-template-columns:1fr;
    }
}

/* ================= PRINT OPTIMIZATION ================= */
@page{
    size:A4;
    margin:9mm 10mm;
}

@media print{
    *{
        -webkit-print-color-adjust:exact !important;
        print-color-adjust:exact !important;
        box-shadow:none !important;
        text-shadow:none !important;
    }

    html, body{
        background:#fff !important;
        color:#222 !important;
        font-family:"Cairo", Arial, sans-serif;
        font-size:8.5pt;
        line-height:1.35;
    }

    body{
        margin:0 !important;
    }

    /* عناصر مخصصة للشاشة فقط */
    .sidebar,
    .footer,
    .header-label,
    .header-meta{
        display:none !important;
    }

    /* رأس مختصر للطباعة */
    .header{
        background:#fff !important;
        color:#222 !important;
        padding:0 0 5mm !important;
        margin:0 !important;
        border-bottom:1.5pt solid #426b5a;
        overflow:visible;
    }

    .header:after{
        display:none !important;
    }

    .header-inner{
        max-width:none !important;
        margin:0 !important;
    }

    .header h1{
        color:#2f5143 !important;
        font-size:18pt !important;
        line-height:1.2;
        margin:0 0 2mm !important;
    }

    .header p{
        max-width:none !important;
        color:#555 !important;
        font-size:8.5pt !important;
        line-height:1.4;
        margin:0 !important;
    }

    /* إلغاء تخطيط الشريط الجانبي وتوسيع المحتوى */
    .layout{
        display:block !important;
        max-width:none !important;
        width:100% !important;
        margin:4mm 0 0 !important;
    }

    .content{
        width:100% !important;
    }

    /* ضغط البطاقات والأقسام */
    .section{
        border:0 !important;
        border-radius:0 !important;
        margin:0 0 4mm !important;
        overflow:visible !important;
        background:#fff !important;
        break-inside:auto;
        page-break-inside:auto;
    }

    .section-head{
        padding:2mm 0 1.5mm !important;
        gap:2mm !important;
        border-bottom:1px solid #bfcac4 !important;
        break-after:avoid-page;
        page-break-after:avoid;
    }

    .section-number{
        width:7mm !important;
        height:7mm !important;
        border-radius:2mm !important;
        font-size:8pt !important;
    }

    .section-head h2{
        font-size:12pt !important;
        line-height:1.25;
    }

    .section-head p{
        font-size:7.5pt !important;
        margin-top:0 !important;
    }

    .section-body{
        padding:2.5mm 0 !important;
    }

    .intro-grid{
        grid-template-columns:1.6fr 1fr !important;
        gap:3mm !important;
    }

    .intro-text h2{
        font-size:12pt !important;
        margin-bottom:1mm !important;
    }

    .intro-text p{
        font-size:8pt !important;
        margin:1mm 0 !important;
        line-height:1.4;
    }

    .info-box{
        padding:2.5mm !important;
        border-radius:2mm !important;
    }

    .info-box strong{
        font-size:8pt !important;
        margin-bottom:.5mm !important;
    }

    .info-box p{
        font-size:7.5pt !important;
        line-height:1.35;
    }

    /* شبكات أكثر كثافة لتقليل عدد الصفحات */
    .modules{
        grid-template-columns:repeat(3,1fr) !important;
        gap:2mm !important;
    }

    .module{
        padding:2.5mm !important;
        border-radius:2mm !important;
        break-inside:avoid;
        page-break-inside:avoid;
    }

    .module-top{
        gap:1.5mm !important;
        margin-bottom:1mm !important;
    }

    .module-icon{
        width:7mm !important;
        height:7mm !important;
        border-radius:2mm !important;
        font-size:11pt !important;
    }

    .module h3{
        font-size:8.5pt !important;
    }

    .module small{
        font-size:6pt !important;
    }

    .module p{
        font-size:7pt !important;
        line-height:1.35;
    }

    .subsection{
        margin-top:3mm !important;
        break-inside:auto;
        page-break-inside:auto;
    }

    .subsection h3{
        font-size:9.5pt !important;
        margin:0 0 1.5mm !important;
        padding-bottom:1mm !important;
        break-after:avoid-page;
        page-break-after:avoid;
    }

    .feature-list{
        grid-template-columns:repeat(3,1fr) !important;
        gap:1.3mm !important;
    }

    .feature{
        padding:1.5mm 2mm !important;
        border-radius:1.5mm !important;
        font-size:7pt !important;
        line-height:1.3;
        break-inside:avoid;
        page-break-inside:avoid;
    }

    .requirements,
    .rules{
        gap:1.5mm !important;
    }

    .req{
        gap:1.5mm !important;
        padding:1.7mm 2mm !important;
        border-radius:1.5mm !important;
        break-inside:avoid;
        page-break-inside:avoid;
    }

    .req-num{
        width:5mm !important;
        height:5mm !important;
        border-radius:1.2mm !important;
        font-size:6.5pt !important;
    }

    .req strong{
        font-size:7.5pt !important;
    }

    .req p{
        font-size:6.8pt !important;
        line-height:1.3;
        margin-top:.5mm !important;
    }

    .rule{
        gap:2mm !important;
        padding:2mm !important;
        border-radius:1.5mm !important;
        break-inside:avoid;
        page-break-inside:avoid;
    }

    .rule-icon{
        width:6mm !important;
        height:6mm !important;
        border-radius:1.5mm !important;
        font-size:8pt !important;
    }

    .rule h4{
        font-size:7.5pt !important;
    }

    .rule p{
        font-size:6.8pt !important;
        line-height:1.3;
    }

    /* إبقاء سير العمل في سطر واحد */
    .flow{
        overflow:visible !important;
        gap:1mm !important;
        padding:1mm 0 2mm !important;
    }

    .flow-step{
        min-width:0 !important;
        flex:1 1 0 !important;
        padding:1.7mm 1mm !important;
        border-radius:1.5mm !important;
        break-inside:avoid;
    }

    .flow-step strong{
        font-size:7pt !important;
    }

    .flow-step span{
        font-size:5.8pt !important;
    }

    .arrow{
        font-size:9pt !important;
    }

    .filter-grid{
        grid-template-columns:repeat(4,1fr) !important;
        gap:1.5mm !important;
    }

    .filter-item{
        padding:1.7mm !important;
        border-radius:1.5mm !important;
        break-inside:avoid;
    }

    .filter-item strong{
        font-size:7pt !important;
    }

    .filter-item span{
        font-size:6pt !important;
    }

    .pedigree-preview{
        padding:2.5mm !important;
        border-radius:2mm !important;
        break-inside:avoid;
    }

    .pedigree-levels{
        gap:1.5mm !important;
    }

    .pedigree-box{
        padding:2mm 1mm !important;
        border-radius:1.5mm !important;
    }

    .pedigree-box strong{
        font-size:7pt !important;
    }

    .pedigree-box span{
        font-size:6pt !important;
    }

    .book-steps{
        grid-template-columns:repeat(4,1fr) !important;
        gap:1.5mm !important;
    }

    .book-step{
        padding:2mm !important;
        border-radius:1.5mm !important;
        break-inside:avoid;
    }

    .book-step b{
        width:5mm !important;
        height:5mm !important;
        border-radius:1mm !important;
        font-size:6pt !important;
        margin-bottom:1mm !important;
    }

    .book-step strong{
        font-size:7pt !important;
    }

    .book-step span{
        font-size:6pt !important;
    }

    /* منع العناوين من الانفصال عن أول محتوى بعدها */
    h1,h2,h3,h4,strong{
        orphans:3;
        widows:3;
    }

    p{
        orphans:2;
        widows:2;
    }

    /* إزالة تأثيرات hover والتحريك */
    .module:hover{
        transform:none !important;
    }
}


/* ================= UPDATED FOOTER ================= */
.footer{
    max-width:1250px;
    margin:18px auto 35px;
    padding:12px 18px;
    display:grid;
    grid-template-columns:1fr 2fr 1fr;
    align-items:center;
    border-top:1px solid var(--border);
    color:var(--green-dark);
    font-size:14px;
    font-weight:700;
    direction:rtl;
}
.footer-center{
    text-align:center;
    font-size:16px;
    font-weight:800;
}
.footer-side{
    text-align:right;
    font-size:14px;
    font-weight:700;
}
.footer-spacer{
    visibility:hidden;
}

@media print{
    .footer{
        display:grid !important;
        grid-template-columns:1fr 2fr 1fr !important;
        width:100% !important;
        max-width:none !important;
        margin:4mm 0 0 !important;
        padding:2.5mm 0 0 !important;
        border-top:1pt solid #426b5a !important;
        color:#2f5143 !important;
        font-size:9.5pt !important;
        font-weight:700 !important;
        break-inside:avoid;
        page-break-inside:avoid;
    }
    .footer-center{
        text-align:center !important;
        font-size:11pt !important;
        font-weight:800 !important;
    }
    .footer-side{
        text-align:right !important;
        font-size:9.5pt !important;
        font-weight:700 !important;
    }
}


/* ================= PDF DOWNLOAD + FINAL FOOTER ================= */
.pdf-download{
    position:fixed;
    left:22px;
    bottom:22px;
    z-index:9999;
    border:0;
    border-radius:10px;
    padding:12px 20px;
    background:var(--green-dark);
    color:#fff;
    font-family:"Cairo",sans-serif;
    font-size:14px;
    font-weight:800;
    cursor:pointer;
    box-shadow:0 7px 22px rgba(47,81,67,.22);
}
.pdf-download:hover{ background:var(--green); }

.footer{
    max-width:1250px;
    margin:22px auto 35px;
    padding:14px 20px 8px;
    display:grid;
    grid-template-columns:1fr 2fr 1fr;
    align-items:center;
    border-top:1px solid var(--border);
    color:var(--green-dark);
    direction:rtl;
}
.footer-center{
    grid-column:2;
    text-align:center;
    font-size:18px;
    font-weight:800;
}
.footer-side{
    grid-column:1;
    text-align:right;
    font-size:16px;
    font-weight:800;
}
.footer-spacer{ grid-column:3; visibility:hidden; }

@media print{
    .pdf-download{ display:none !important; }
    body{ padding-bottom:15mm !important; }
    .footer{
        display:grid !important;
        grid-template-columns:1fr 2fr 1fr !important;
        width:100% !important;
        max-width:none !important;
        margin:5mm 0 0 !important;
        padding:3mm 0 0 !important;
        border-top:1pt solid #426b5a !important;
        color:#2f5143 !important;
        break-inside:avoid !important;
        page-break-inside:avoid !important;
    }
    .footer-center{
        grid-column:2 !important;
        text-align:center !important;
        font-size:12.5pt !important;
        font-weight:800 !important;
    }
    .footer-side{
        grid-column:1 !important;
        text-align:right !important;
        font-size:11.5pt !important;
        font-weight:800 !important;
    }
    .footer-spacer{ grid-column:3 !important; }
}


/* ================= RTL BOX ORDER ================= */
.modules,
.feature-list,
.filter-grid,
.book-steps,
.pedigree-levels{
    direction:rtl;
}

.modules > *,
.feature-list > *,
.filter-grid > *,
.book-steps > *,
.pedigree-levels > *{
    direction:rtl;
    text-align:right;
}

.requirements,
.rules{
    direction:rtl;
}

.req,
.rule,
.module-top{
    flex-direction:row;
    direction:rtl;
    text-align:right;
}

/* يبدأ مسار الحالات من اليمين أيضاً */
.flow{
    direction:rtl;
}
.flow-step{
    direction:rtl;
}

@media print{
    .modules,
    .feature-list,
    .filter-grid,
    .book-steps,
    .pedigree-levels,
    .requirements,
    .rules,
    .flow{
        direction:rtl !important;
    }
}


.pdf-download{
    text-decoration:none !important;
    display:inline-flex;
    align-items:center;
    justify-content:center;
}

</style>
</head>


<body>
<a class="pdf-download" href="data:application/pdf;base64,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" download="متطلبات_برنامج_ادارة_الخيول.pdf" title="تنزيل ملف PDF مباشرة">تنزيل PDF</a>


<!-- =====================================================
     HEADER
===================================================== -->

<header class="header">

    <div class="header-inner">

        <div class="header-label">
            وثيقة عرض المتطلبات
        </div>

        <h1>نظام إدارة مديرية الخيول</h1>

        <p>
            تصور شامل للمتطلبات الوظيفية والإدارية لنظام إدارة الخيول العربية،
            العينات، التسجيل، الملكية، الاستيراد والتصدير، الفعاليات والأنساب.
        </p>

        <div class="header-meta">
            <span class="meta">إدارة الخيول</span>
            <span class="meta">إدارة العينات</span>
            <span class="meta">التسجيل والملكية</span>
            <span class="meta">الأنساب</span>
            <span class="meta">التقارير</span>
            <span class="meta">المراقبة والتدقيق</span>
        </div>

    </div>

</header>


<div class="layout">

<!-- =====================================================
     SIDE NAV
===================================================== -->

<aside class="sidebar">

    <div class="sidebar-title">محتويات المتطلبات</div>

    <nav>

        <a href="#overview">نظرة عامة</a>
        <a href="#modules">خريطة النظام</a>
        <a href="#samples">01 — دائرة العينات</a>
        <a href="#registration">02 — دائرة التسجيل</a>
        <a href="#import">03 — الاستيراد والتصدير</a>
        <a href="#events">04 — الفعاليات</a>
        <a href="#pedigree">05 — دائرة الأنساب</a>
        <a href="#rules">قواعد العمل</a>
        <a href="#filters">البحث والفلترة</a>
        <a href="#history">سجل التعديلات</a>
        <a href="#audit">مراقبة المستخدمين</a>
        <a href="#book">كتاب الأنساب</a>

    </nav>

</aside>


<!-- =====================================================
     CONTENT
===================================================== -->

<main class="content">


<!-- ================= OVERVIEW ================= -->

<section class="section intro" id="overview">

    <div class="section-body">

        <div class="intro-grid">

            <div class="intro-text">

                <h2>فكرة النظام</h2>

                <p>
                    نظام مركزي لإدارة بيانات الخيول العربية منذ تسجيل العينة
                    وإجراء الفحوصات المختبرية، مروراً بالتسجيل والوشم والملكية،
                    وصولاً إلى الأنساب والمهرجانات والاستيراد والتصدير.
                </p>

                <p>
                    يعتمد النظام على ربط بيانات الخيل مع الأب والأم والمالك
                    والمولد والرسن ونتائج المختبر والوشم والملكية وسجل جميع
                    التعديلات التي تتم على البيانات.
                </p>

            </div>

            <div class="info-box">

                <strong>الهدف الرئيسي</strong>

                <p>
                    إنشاء مصدر بيانات موحد وموثوق لبيانات الخيول، مع المحافظة
                    على التاريخ السابق للبيانات وإتاحة البحث والتدقيق والطباعة
                    وإعداد كتب الأنساب والتقارير الرسمية.
                </p>

            </div>

        </div>

    </div>

</section>


<!-- ================= MODULES ================= -->

<section class="section" id="modules">

    <div class="section-head">

        <div class="section-number">01</div>

        <div>
            <h2>خريطة النظام</h2>
            <p>الأقسام الرئيسية المقترحة للنظام</p>
        </div>

    </div>

    <div class="section-body">

        <div class="modules">

            <div class="module">
                <div class="module-top">
                    <div class="module-icon green-icon">🧬</div>
                    <div>
                        <h3>دائرة العينات</h3>
                        <small>Samples Management</small>
                    </div>
                </div>
                <p>
                    تسجيل الخيل والعينات والأبوين ونتائج المختبر ومتابعة حالات
                    المطابقة والاستبعاد.
                </p>
            </div>

            <div class="module">
                <div class="module-top">
                    <div class="module-icon gold-icon">📋</div>
                    <div>
                        <h3>دائرة التسجيل</h3>
                        <small>Registration</small>
                    </div>
                </div>
                <p>
                    إدارة الخيول والمالكين والمولدين والرسون والملكية والبيانات
                    الذاتية للخيل.
                </p>
            </div>

            <div class="module">
                <div class="module-top">
                    <div class="module-icon blue-icon">↔</div>
                    <div>
                        <h3>الاستيراد والتصدير</h3>
                        <small>Import & Export</small>
                    </div>
                </div>
                <p>
                    إدارة بيانات المصدر والمستورد والبلد وتفاصيل عمليات الاستيراد
                    والتصدير.
                </p>
            </div>

            <div class="module">
                <div class="module-top">
                    <div class="module-icon purple-icon">🏆</div>
                    <div>
                        <h3>المهرجانات والفعاليات</h3>
                        <small>Events</small>
                    </div>
                </div>
                <p>
                    إنشاء الفعاليات وإضافة الخيول المشاركة وربط الفعاليات
                    بالذاتية الخاصة بكل خيل.
                </p>
            </div>

            <div class="module">
                <div class="module-top">
                    <div class="module-icon green-icon">🌳</div>
                    <div>
                        <h3>دائرة الأنساب</h3>
                        <small>Pedigree</small>
                    </div>
                </div>
                <p>
                    تدقيق بيانات النسب وإعداد مخطط الأنساب حتى الجيل الرابع
                    وإصدار كتاب الأنساب.
                </p>
            </div>

            <div class="module">
                <div class="module-top">
                    <div class="module-icon gold-icon">📊</div>
                    <div>
                        <h3>التقارير والإحصائيات</h3>
                        <small>Reports</small>
                    </div>
                </div>
                <p>
                    تقارير الخيول والعينات والملكية والاستيراد والتصدير والإحصائيات
                    السنوية.
                </p>
            </div>

        </div>

    </div>

</section>


<!-- ================= SAMPLES ================= -->

<section class="section" id="samples">

    <div class="section-head">

        <div class="section-number">02</div>

        <div>
            <h2>دائرة العينات</h2>
            <p>تسجيل العينات وإدارة نتائج المختبر</p>
        </div>

    </div>

    <div class="section-body">

        <div class="subsection">

            <h3>بيانات العينة المطلوبة</h3>

            <div class="feature-list">

                <div class="feature">اسم الخيل العربي</div>
                <div class="feature">اسم الخيل الإنكليزي</div>
                <div class="feature">رقم عينة الخيل</div>
                <div class="feature">رقم الطرد</div>
                <div class="feature">تاريخ / سنة ميلاد الخيل</div>
                <div class="feature">المحافظة</div>
                <div class="feature">اللون</div>
                <div class="feature">الجنس</div>
                <div class="feature">نوع العينة A / B / C</div>
                <div class="feature">صورة الخيل الأولى والثانية</div>

            </div>

        </div>


        <div class="subsection">

            <h3>ربط الأب والأم</h3>

            <div class="requirements">

                <div class="req">

                    <div class="req-num">1</div>

                    <div class="req-content">
                        <strong>رقم عينة الأب</strong>
                        <p>
                            عند إدخال رقم عينة الأب يتم جلب اسم الأب العربي،
                            الاسم الأجنبي، رقم الوشم وتاريخ الولادة.
                        </p>
                    </div>

                </div>

                <div class="req">

                    <div class="req-num">2</div>

                    <div class="req-content">
                        <strong>رقم عينة الأم</strong>
                        <p>
                            عند إدخال رقم عينة الأم يتم جلب بيانات الأم تلقائياً.
                        </p>
                    </div>

                </div>

                <div class="req">

                    <div class="req-num">3</div>

                    <div class="req-content">
                        <strong>توريث بيانات الأم</strong>
                        <p>
                            يتم جلب الرسن ومالك الخيل تلقائياً من بيانات الأم.
                        </p>
                    </div>

                </div>

            </div>

        </div>


        <div class="subsection">

            <h3>إدارة نتائج المختبر</h3>

            <div class="feature-list">

                <div class="feature">إدخال رقم المخبر</div>
                <div class="feature">إدخال نتيجة المخبر</div>
                <div class="feature">إضافة الملاحظات</div>
                <div class="feature">فلترة النتائج حسب الحالة</div>
                <div class="feature">تعديل بيانات العينات</div>
                <div class="feature">طباعة نموذج الإرسال باللغة العربية</div>
                <div class="feature">طباعة نموذج الإرسال باللغة الإنكليزية</div>
                <div class="feature">طباعة إعادة الإرسالية للمخبر</div>

            </div>

        </div>


        <div class="subsection">

            <h3>حالات نتائج المختبر</h3>

            <div class="flow">

                <div class="flow-step">
                    <strong>العينة</strong>
                    <span>تسجيل بيانات الخيل</span>
                </div>

                <div class="arrow">←</div>

                <div class="flow-step">
                    <strong>المخبر</strong>
                    <span>إدخال نتيجة الفحص</span>
                </div>

                <div class="arrow">←</div>

                <div class="flow-step">
                    <strong>مطابق للأبوين</strong>
                    <span>النتيجة المقبولة</span>
                </div>

                <div class="arrow">←</div>

                <div class="flow-step">
                    <strong>قيد الوشم</strong>
                    <span>تغيير حالة الخيل</span>
                </div>

                <div class="arrow">←</div>

                <div class="flow-step">
                    <strong>تم الوشم</strong>
                    <span>بعد إدخال رقم الوشم</span>
                </div>

            </div>

        </div>

    </div>

</section>


<!-- ================= REGISTRATION ================= -->

<section class="section" id="registration">

    <div class="section-head">

        <div class="section-number">03</div>

        <div>
            <h2>دائرة التسجيل</h2>
            <p>إدارة بيانات الخيل والمالكين والمولدين والملكية</p>
        </div>

    </div>

    <div class="section-body">

        <div class="subsection">

            <h3>البيانات الأساسية</h3>

            <div class="modules">

                <div class="module">
                    <div class="module-top">
                        <div class="module-icon green-icon">👤</div>
                        <div>
                            <h3>المالكون</h3>
                        </div>
                    </div>
                    <p>
                        اسم عربي، اسم إنكليزي، رقم الهاتف، العنوان وصورة الهوية،
                        مع إمكانية الإضافة والتعديل.
                    </p>
                </div>

                <div class="module">
                    <div class="module-top">
                        <div class="module-icon gold-icon">♞</div>
                        <div>
                            <h3>المولدون</h3>
                        </div>
                    </div>
                    <p>
                        بيانات المولد العربي والإنكليزي والهاتف والعنوان وصورة الهوية.
                    </p>
                </div>

                <div class="module">
                    <div class="module-top">
                        <div class="module-icon blue-icon">🏇</div>
                        <div>
                            <h3>الرسون</h3>
                        </div>
                    </div>
                    <p>
                        إضافة وإدارة اسم الرسن باللغة العربية والإنكليزية.
                    </p>
                </div>

            </div>

        </div>


        <div class="subsection">

            <h3>ذاتية الخيل</h3>

            <div class="feature-list">

                <div class="feature">البحث برقم العينة</div>
                <div class="feature">عرض جميع بيانات الخيل</div>
                <div class="feature">عرض صور الخيل</div>
                <div class="feature">إضافة رقم الوشم</div>
                <div class="feature">توليد رقم UELN</div>
                <div class="feature">إضافة الملاحظات</div>
                <div class="feature">عرض المالك الحالي</div>
                <div class="feature">عرض الملكية السابقة</div>
                <div class="feature">عرض الأب والأم والأجداد</div>
                <div class="feature">عرض المشاركات في الفعاليات</div>

            </div>

        </div>


        <div class="subsection">

            <h3>نقل ملكية الخيل</h3>

            <div class="requirements">

                <div class="req">
                    <div class="req-num">1</div>
                    <div class="req-content">
                        <strong>اختيار المالك الجديد</strong>
                        <p>يتم اختيار المالك من قائمة المالكين المسجلين.</p>
                    </div>
                </div>

                <div class="req">
                    <div class="req-num">2</div>
                    <div class="req-content">
                        <strong>ربط الخيل</strong>
                        <p>إدخال رقم عينة الخيل، ثم جلب اسم الخيل ورقم الوشم تلقائياً.</p>
                    </div>
                </div>

                <div class="req">
                    <div class="req-num">3</div>
                    <div class="req-content">
                        <strong>حفظ تاريخ الملكية</strong>
                        <p>حفظ المالك السابق والمالك الجديد وتاريخ النقل وصورة الإجراء.</p>
                    </div>
                </div>

            </div>

        </div>

    </div>

</section>


<!-- ================= IMPORT ================= -->

<section class="section" id="import">

    <div class="section-head">

        <div class="section-number">04</div>

        <div>
            <h2>دائرة الاستيراد والتصدير</h2>
            <p>إدارة عمليات الاستيراد والتصدير المرتبطة بالخيول</p>
        </div>

    </div>

    <div class="section-body">

        <div class="modules">

            <div class="module">

                <div class="module-top">

                    <div class="module-icon blue-icon">↑</div>

                    <div>
                        <h3>التصدير</h3>
                    </div>

                </div>

                <p>
                    إدخال اسم المصدر من قائمة، اسم الجهة المصدر لها،
                    البلد، رقم الهاتف، العنوان وباقي تفاصيل عملية التصدير.
                </p>

            </div>

            <div class="module">

                <div class="module-top">

                    <div class="module-icon gold-icon">↓</div>

                    <div>
                        <h3>الاستيراد</h3>
                    </div>

                </div>

                <p>
                    إدخال اسم المستورد، الجهة المستورد منها، البلد،
                    وباقي تفاصيل العملية.
                </p>

            </div>

        </div>

    </div>

</section>


<!-- ================= EVENTS ================= -->

<section class="section" id="events">

    <div class="section-head">

        <div class="section-number">05</div>

        <div>
            <h2>المهرجانات والفعاليات</h2>
            <p>إدارة الفعاليات والخيول المشاركة فيها</p>
        </div>

    </div>

    <div class="section-body">

        <div class="subsection">

            <h3>بيانات الفعالية</h3>

            <div class="feature-list">

                <div class="feature">اسم الفعالية</div>
                <div class="feature">تاريخ بدء الفعالية</div>
                <div class="feature">تاريخ انتهاء الفعالية</div>
                <div class="feature">وقت الفعالية</div>
                <div class="feature">الجهة المنظمة</div>
                <div class="feature">المكان</div>
                <div class="feature">المحافظة</div>

            </div>

        </div>


        <div class="subsection">

            <h3>إضافة الخيول</h3>

            <div class="requirements">

                <div class="req">

                    <div class="req-num">1</div>

                    <div class="req-content">

                        <strong>البحث عن الخيل</strong>

                        <p>
                            يمكن إضافة الخيل إلى الفعالية عن طريق رقم العينة
                            أو رقم الوشم.
                        </p>

                    </div>

                </div>

                <div class="req">

                    <div class="req-num">2</div>

                    <div class="req-content">

                        <strong>جلب بيانات الخيل تلقائياً</strong>

                        <p>
                            بعد العثور على الخيل يظهر اسم الخيل والجنس واللون
                            ورقم العينة ورقم الوشم.
                        </p>

                    </div>

                </div>

                <div class="req">

                    <div class="req-num">3</div>

                    <div class="req-content">

                        <strong>ربط الفعالية بالذاتية</strong>

                        <p>
                            يظهر اسم الفعالية ضمن ذاتية الخيل في سجل مشاركاته.
                        </p>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>


<!-- ================= RULES ================= -->

<section class="section" id="rules">

    <div class="section-head">

        <div class="section-number">06</div>

        <div>
            <h2>قواعد العمل والتحقق</h2>
            <p>القواعد التي يجب أن يطبقها النظام تلقائياً</p>
        </div>

    </div>

    <div class="section-body">

        <div class="rules">

            <div class="rule danger">

                <div class="rule-icon">!</div>

                <div>

                    <h4>منع التكرار</h4>

                    <p>
                        إظهار رسالة خطأ عند إدخال رقم عينة أو اسم خيل أو رقم وشم
                        موجود مسبقاً.
                    </p>

                </div>

            </div>


            <div class="rule warning">

                <div class="rule-icon">11</div>

                <div>

                    <h4>الفترة بين ولادات الأم</h4>

                    <p>
                        إذا كانت الأم قد أنجبت خيلاً سابقاً، فلا يسمح النظام
                        بتسجيل ولادة جديدة لنفس الأم قبل مرور المدة المحددة
                        والبالغة تقريباً 11 شهراً.
                    </p>

                </div>

            </div>


            <div class="rule success">

                <div class="rule-icon">✓</div>

                <div>

                    <h4>مطابقة الأبويين</h4>

                    <p>
                        عند حصول الخيل على نتيجة «مطابق للأبويين» تتحول حالة الخيل
                        تلقائياً إلى «قيد الوشم».
                    </p>

                </div>

            </div>


            <div class="rule info">

                <div class="rule-icon">U</div>

                <div>

                    <h4>رقم UELN</h4>

                    <p>
                        عند إدخال رقم الوشم يقوم النظام بتوليد الرقم الموحد
                        UELN وفق الصيغة المعتمدة، مع الاحتفاظ برقم الوشم.
                    </p>

                </div>

            </div>


            <div class="rule success">

                <div class="rule-icon">✓</div>

                <div>

                    <h4>حالة الوشم</h4>

                    <p>
                        عند إدخال رقم الوشم تتغير حالة الخيل تلقائياً إلى
                        «تم الوشم».
                    </p>

                </div>

            </div>


            <div class="rule danger">

                <div class="rule-icon">↗</div>

                <div>

                    <h4>استبعاد الأب أو الأم</h4>

                    <p>
                        إذا كانت نتيجة الأم مستبعدة، يتم تطبيق حالة «مستبعد الأم»
                        تلقائياً على الأبناء المرتبطين بها، ونفس القاعدة للأب.
                    </p>

                </div>

            </div>


            <div class="rule warning">

                <div class="rule-icon">EN</div>

                <div>

                    <h4>اسم الخيل باللغة الإنكليزية</h4>

                    <p>
                        يجب ألا يتجاوز اسم الخيل باللغة الإنكليزية 17 محرفاً
                        أو أقل، مع منع تكراره.
                    </p>

                </div>

            </div>


            <div class="rule info">

                <div class="rule-icon">↶</div>

                <div>

                    <h4>العينات المستبعدة</h4>

                    <p>
                        في حالة استبعاد الأب أو الأم أو الأبويين يتم إظهار رقم
                        العينة السابقة وحفظه تاريخياً، مع إمكانية تسجيل الرقم الجديد.
                    </p>

                </div>

            </div>

        </div>

    </div>

</section>


<!-- ================= FILTERS ================= -->

<section class="section" id="filters">

    <div class="section-head">

        <div class="section-number">07</div>

        <div>
            <h2>البحث والفلترة</h2>
            <p>إمكانية البحث في بيانات النظام من عدة معايير</p>
        </div>

    </div>

    <div class="section-body">

        <div class="filter-grid">

            <div class="filter-item">
                <strong>رقم العينة</strong>
                <span>من رقم إلى رقم</span>
            </div>

            <div class="filter-item">
                <strong>رقم الطرد</strong>
                <span>البحث المباشر</span>
            </div>

            <div class="filter-item">
                <strong>رقم الوشم</strong>
                <span>البحث بالوشم</span>
            </div>

            <div class="filter-item">
                <strong>اسم الخيل</strong>
                <span>عربي / إنكليزي</span>
            </div>

            <div class="filter-item">
                <strong>الجنس</strong>
                <span>ذكر / أنثى</span>
            </div>

            <div class="filter-item">
                <strong>اللون</strong>
                <span>حسب لون الخيل</span>
            </div>

            <div class="filter-item">
                <strong>حالة الخيل</strong>
                <span>قيد الوشم / تم الوشم</span>
            </div>

            <div class="filter-item">
                <strong>نتيجة المختبر</strong>
                <span>مطابق / مستبعد</span>
            </div>

            <div class="filter-item">
                <strong>تاريخ الميلاد</strong>
                <span>من تاريخ إلى تاريخ</span>
            </div>

            <div class="filter-item">
                <strong>المالك</strong>
                <span>عرض جميع خيوله</span>
            </div>

            <div class="filter-item">
                <strong>المولد</strong>
                <span>عرض الخيول المرتبطة به</span>
            </div>

            <div class="filter-item">
                <strong>الملاحظات</strong>
                <span>البحث ضمن الملاحظات</span>
            </div>

        </div>

    </div>

</section>


<!-- ================= HISTORY ================= -->

<section class="section" id="history">

    <div class="section-head">

        <div class="section-number">08</div>

        <div>
            <h2>سجل تعديلات الخيل</h2>
            <p>الحفاظ على التاريخ الكامل للتغييرات</p>
        </div>

    </div>

    <div class="section-body">

        <div class="info-box" style="margin-bottom:18px">

            <strong>الفكرة الأساسية</strong>

            <p>
                عند البحث باستخدام رقم العينة أو رقم الوشم يظهر للمستخدم
                تاريخ جميع التعديلات التي تمت على الخيل، مع معرفة القيمة
                القديمة والجديدة ومن قام بالتعديل وتاريخ ووقت التعديل.
            </p>

        </div>


        <div class="feature-list">

            <div class="feature">رقم العينة أو الوشم</div>
            <div class="feature">نوع التعديل</div>
            <div class="feature">القيمة القديمة</div>
            <div class="feature">القيمة الجديدة</div>
            <div class="feature">اسم المستخدم</div>
            <div class="feature">التاريخ والوقت</div>
            <div class="feature">القسم الذي قام بالتعديل</div>
            <div class="feature">سبب / ملاحظات التعديل</div>

        </div>

    </div>

</section>


<!-- ================= AUDIT ================= -->

<section class="section" id="audit">

    <div class="section-head">

        <div class="section-number">09</div>

        <div>
            <h2>نظام مراقبة المستخدمين</h2>
            <p>تسجيل جميع الإجراءات داخل النظام</p>
        </div>

    </div>

    <div class="section-body">

        <div class="modules">

            <div class="module">
                <div class="module-top">
                    <div class="module-icon green-icon">＋</div>
                    <div><h3>الإضافة</h3></div>
                </div>
                <p>تسجيل المستخدم الذي قام بإضافة أي بيانات جديدة.</p>
            </div>

            <div class="module">
                <div class="module-top">
                    <div class="module-icon blue-icon">✎</div>
                    <div><h3>التعديل</h3></div>
                </div>
                <p>تسجيل جميع التعديلات والقيم السابقة والجديدة.</p>
            </div>

            <div class="module">
                <div class="module-top">
                    <div class="module-icon gold-icon">🖨</div>
                    <div><h3>الطباعة</h3></div>
                </div>
                <p>معرفة المستخدم الذي قام بطباعة النماذج والتقارير.</p>
            </div>

            <div class="module">
                <div class="module-top">
                    <div class="module-icon purple-icon">🔎</div>
                    <div><h3>البحث والاستعراض</h3></div>
                </div>
                <p>تسجيل عمليات الوصول والاستعراض حسب صلاحيات النظام.</p>
            </div>

        </div>

    </div>

</section>


<!-- ================= PEDIGREE ================= -->

<section class="section" id="pedigree">

    <div class="section-head">

        <div class="section-number">10</div>

        <div>
            <h2>دائرة الأنساب</h2>
            <p>تدقيق البيانات وتشكيل النسب وإعداد كتاب الأنساب</p>
        </div>

    </div>

    <div class="section-body">

        <div class="subsection">

            <h3>التدقيق</h3>

            <div class="feature-list">

                <div class="feature">تدقيق الاسم العربي</div>
                <div class="feature">تدقيق الاسم الإنكليزي</div>
                <div class="feature">تدقيق اسم المولد</div>
                <div class="feature">تدقيق الرسن</div>
                <div class="feature">تدقيق الجنس</div>
                <div class="feature">تدقيق اللون</div>
                <div class="feature">تدقيق تاريخ الميلاد</div>
                <div class="feature">اكتشاف البيانات الناقصة</div>

            </div>

        </div>


        <div class="subsection">

            <h3>تشكيل بيانات النسب</h3>

            <div class="requirements">

                <div class="req">

                    <div class="req-num">1</div>

                    <div class="req-content">

                        <strong>تحديد النطاق</strong>

                        <p>
                            تشكيل بيانات النسب من رقم وشم إلى رقم وشم.
                        </p>

                    </div>

                </div>

                <div class="req">

                    <div class="req-num">2</div>

                    <div class="req-content">

                        <strong>التدقيق الكامل</strong>

                        <p>
                            تدقيق الأم والأب والجد والجدة والأجيال المرتبطة.
                        </p>

                    </div>

                </div>

                <div class="req">

                    <div class="req-num">3</div>

                    <div class="req-content">

                        <strong>استكمال البيانات</strong>

                        <p>
                            إمكانية تعديل البيانات الناقصة وإكمال بيانات النسب.
                        </p>

                    </div>

                </div>

            </div>

        </div>


        <div class="subsection">

            <h3>مخطط النسب — حتى الجيل الرابع</h3>

            <div class="pedigree-preview">

                <div class="pedigree-levels">

                    <div class="pedigree-box">
                        <strong>الجد الأب</strong>
                        <span>رقم الوشم</span>
                    </div>

                    <div class="pedigree-box">
                        <strong>الأب</strong>
                        <span>رقم الوشم</span>
                    </div>

                    <div class="pedigree-box main">
                        <strong>الخيل</strong>
                        <span>رقم الوشم</span>
                    </div>

                    <div class="pedigree-box">
                        <strong>الأم</strong>
                        <span>رقم الوشم</span>
                    </div>

                </div>

            </div>

        </div>

    </div>

</section>


<!-- ================= BOOK ================= -->

<section class="section" id="book">

    <div class="section-head">

        <div class="section-number">11</div>

        <div>
            <h2>كتاب الأنساب</h2>
            <p>المحتوى المقترح لكتاب الأنساب الرسمي</p>
        </div>

    </div>

    <div class="section-body">

        <div class="book-steps">

            <div class="book-step">
                <b>01</b>
                <strong>اللوغو</strong>
                <span>شعار الجهة الرسمي</span>
            </div>

            <div class="book-step">
                <b>02</b>
                <strong>الآية والحديث</strong>
                <span>المحتوى الديني المعتمد</span>
            </div>

            <div class="book-step">
                <b>03</b>
                <strong>كتاب الوزارة</strong>
                <span>الكتاب الرسمي</span>
            </div>

            <div class="book-step">
                <b>04</b>
                <strong>الفهرس</strong>
                <span>يتم تشكيله حسب المحتوى</span>
            </div>

            <div class="book-step">
                <b>05</b>
                <strong>مقدمة الوزير</strong>
                <span>مقدمة قابلة للتغيير</span>
            </div>

            <div class="book-step">
                <b>06</b>
                <strong>الدراسات الإحصائية</strong>
                <span>إحصائيات الخيول</span>
            </div>

            <div class="book-step">
                <b>07</b>
                <strong>جداول السلالات</strong>
                <span>حسب الرسن والترتيب الأبجدي</span>
            </div>

            <div class="book-step">
                <b>08</b>
                <strong>النسخة الإنكليزية</strong>
                <span>بنفس ترتيب الصفحات</span>
            </div>

        </div>


        <div class="subsection">

            <h3>الإحصائيات المطلوبة</h3>

            <div class="feature-list">

                <div class="feature">عدد الإناث</div>
                <div class="feature">عدد الذكور</div>
                <div class="feature">عدد الإناث المستوردة</div>
                <div class="feature">عدد الذكور المستوردة</div>
                <div class="feature">عدد الإناث المصدرة</div>
                <div class="feature">عدد الذكور المصدرة</div>
                <div class="feature">عدد الإناث النافقة</div>
                <div class="feature">عدد الذكور النافقة</div>

            </div>

        </div>


        <div class="subsection">

            <h3>جداول الأنساب</h3>

            <div class="requirements">

                <div class="req">

                    <div class="req-num">A</div>

                    <div class="req-content">

                        <strong>جدول حسب السلالات / الرسن</strong>

                        <p>
                            ترتيب الرسون حسب الترتيب الأبجدي العربي، ويظهر اسم الخيل،
                            اسم ورقم وشم الأب، اسم ورقم وشم الأم، ورقم وشم الخيل.
                        </p>

                    </div>

                </div>


                <div class="req">

                    <div class="req-num">B</div>

                    <div class="req-content">

                        <strong>جدول حسب الترتيب الأبجدي</strong>

                        <p>
                            اسم الخيل ورقم الوشم.
                        </p>

                    </div>

                </div>


                <div class="req">

                    <div class="req-num">C</div>

                    <div class="req-content">

                        <strong>جدول حسب الآباء</strong>

                        <p>
                            اسم الخيل، رقم الوشم، سنة الميلاد، اسم الأب،
                            رقم وشم الأب وسنة ولادة الأب.
                        </p>

                    </div>

                </div>


                <div class="req">

                    <div class="req-num">D</div>

                    <div class="req-content">

                        <strong>مخطط الأنساب</strong>

                        <p>
                            إظهار مخطط النسب حتى الجيل الرابع.
                        </p>

                    </div>

                </div>

            </div>

        </div>


        <div class="info-box" style="margin-top:22px">

            <strong>النسخة العربية والإنكليزية</strong>

            <p>
                يتم إعداد النسخة العربية والنسخة الإنكليزية بنفس الترتيب
                مع الحفاظ على أرقام الصفحات المتطابقة بين النسختين.
            </p>

        </div>

    </div>

</section>


<!-- ================= NAME CHANGE ================= -->

<section class="section">

    <div class="section-head">

        <div class="section-number">12</div>

        <div>
            <h2>تغيير اسم الخيل</h2>
            <p>إدارة طلبات تغيير أسماء الخيول</p>
        </div>

    </div>

    <div class="section-body">

        <div class="rules">

            <div class="rule warning">

                <div class="rule-icon">✎</div>

                <div>

                    <h4>التحقق من الاسم الجديد</h4>

                    <p>
                        يجب ألا يكون الاسم الجديد مكرراً في الجدول الأساسي
                        أو مستخدماً ضمن كتب الأنساب التي تمت طباعتها سابقاً.
                    </p>

                </div>

            </div>

        </div>


        <div style="margin-top:18px">

            <div class="feature-list">

                <div class="feature">اسم الخيل الجديد</div>
                <div class="feature">المحافظة</div>
                <div class="feature">تاريخ تقديم الطلب</div>
                <div class="feature">رقم الإيصال</div>
                <div class="feature">رقم الكتاب</div>
                <div class="feature">الملاحظات</div>

            </div>

        </div>

    </div>

</section>


</main>

</div>


<footer class="footer">
    <div class="footer-side">مديرية الخيول</div>
    <div class="footer-center">متطلبات برنامج ادارة الخيول</div>
    <div class="footer-side footer-spacer"></div>
</footer>

</body>
</html>
