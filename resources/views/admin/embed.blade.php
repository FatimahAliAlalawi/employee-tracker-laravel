<!doctype html>
<html lang="ar" dir="rtl">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>{{ $title }} — {{ $systemName }}</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@600;700;800&family=Tajawal:wght@400;500;700;800&display=swap" rel="stylesheet">
@include('admin.base-styles')
@include('admin.styles')
<style>
/* داخل صفحة الإدارة: بدون شريط جانبي ولا خلفية — يندمج مع المحتوى */
html,body{background:transparent;}
body{padding:0 2px 8px;}
.et-wrap{max-width:none;}
.et-wrap h1.et-h1{margin-top:4px;}
</style>
</head>
<body>
{!! $html !!}
<script>
// يبقى القسم داخل صفحة الإدارة حتى بعد البحث والتصفية (نماذج GET لا تحمل embed تلقائيًا)
document.querySelectorAll('form').forEach(function (f) {
  if ((f.getAttribute('method') || 'get').toLowerCase() === 'get' && !f.querySelector('input[name="embed"]')) {
    var i = document.createElement('input');
    i.type = 'hidden'; i.name = 'embed'; i.value = '1';
    f.appendChild(i);
  }
});
// يبلغ صفحة الإدارة بارتفاع المحتوى حتى يظهر كاملًا بلا شريط تمرير داخلي
function etReportHeight() {
  if (window.parent !== window) {
    window.parent.postMessage({ etEmbedHeight: document.documentElement.scrollHeight + 4 }, window.location.origin);
  }
}
window.addEventListener('load', etReportHeight);
if (window.ResizeObserver) new ResizeObserver(etReportHeight).observe(document.body);
// لو فُتح القسم مباشرة (خارج صفحة الإدارة) نرجع لصفحة الإدارة على نفس القسم
if (window.parent === window) {
  window.location.replace('/admin#{{ $page }}');
}
</script>
</body>
</html>
