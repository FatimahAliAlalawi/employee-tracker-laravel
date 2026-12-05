<!doctype html>
<html lang="ar" dir="rtl">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>{{ $title }} — {{ $systemName }}</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@600;700;800&family=Tajawal:wght@400;500;700;800&display=swap" rel="stylesheet">
@include('admin.base-styles')
@include('admin.styles')
</head>
<body>
<div class="adm-shell">
  <aside class="adm-side">
    <div class="adm-brand">{{ $systemName }}<small>لوحة الإدارة</small></div>
    <nav class="adm-nav">
      @foreach ($menu as $slug => $label)
        <a href="{{ url('/admin/'.$slug) }}" class="{{ $slug === $page ? 'active' : '' }}">{{ $label }}</a>
      @endforeach
      <a href="{{ url('/') }}" target="_blank" rel="noopener">↗ صفحة الموظفين</a>
    </nav>
    <div class="adm-foot">
      {{ auth()->user()->name }}
      <form method="post" action="{{ route('logout') }}">
        <input type="hidden" name="_token" value="{{ csrf_token() }}">
        <button type="submit">تسجيل الخروج</button>
      </form>
    </div>
  </aside>
  <main class="adm-main">
    {!! $html !!}
  </main>
</div>
</body>
</html>
