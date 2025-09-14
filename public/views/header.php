<!doctype html>
<html lang="bn">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Vehicle App</title>

  <!-- Bangla font -->
  <link href="https://fonts.maateen.me/solaiman-lipi/font.css" rel="stylesheet">
  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    /* ===== Palette ===== */
    :root{
      --brand-green:#1abc9c; --brand-green-dark:#0fa384; --brand-blue:#1ea4e9;
      --ink:#27374D; --muted:#6c757d; --line:#e7eff7; --bg:#f6f9fc; --card:#ffffff;
      --shadow: 0 16px 48px rgba(17,30,61,.08);
    }
    body{background:var(--bg); color:var(--ink);
      font-family:"SolaimanLipi",system-ui,-apple-system,"Segoe UI",Roboto,Inter,Arial}
    .btn-brand{background:var(--brand-green); border-color:var(--brand-green); color:#fff}
    .btn-brand:hover{background:var(--brand-green-dark); border-color:var(--brand-green-dark)}
    .search-wrap{background:var(--card); border:1px solid var(--line); border-radius:14px; box-shadow:var(--shadow)}
    .form-control:focus,.form-select:focus{border-color:var(--brand-green); box-shadow:0 0 0 .2rem rgba(26,188,156,.25)}
    .vehicle-card{border:1px solid var(--line); border-radius:18px; background:var(--card); overflow:hidden; box-shadow:var(--shadow)}
    .vehicle-img{height:210px; object-fit:cover; width:100%}
    .vehicle-title{font-weight:800; margin:.25rem 0}
    .vehicle-price{font-weight:800; color:#0b2540}
    .chip{font-size:12px; border:1px solid var(--line); background:#fff; padding:.25rem .5rem; border-radius:999px}
    .page-title{font-weight:800}
    .empty{border:2px dashed var(--line); border-radius:18px; padding:28px; text-align:center; color:var(--muted)}
    .nav-link.active{color:var(--brand-green)!important; font-weight:700}
  </style>
</head>
<body>
 
  <!-- Page container opens here -->
  <main class="container py-4">
