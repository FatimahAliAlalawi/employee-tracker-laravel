<!doctype html>
<html lang="ar" dir="rtl">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>تسجيل الدخول — <?php echo e( $system_name ); ?></title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@600;700;800&family=Tajawal:wght@400;500;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?php echo e( asset( 'tracker/tracker.css' ) ); ?>?v=<?php echo e( ET_VERSION ); ?>">
<style>html,body{margin:0;background:#F5F6F8;}</style>
</head>
<body>
<div id="et-app" class="et-app" dir="rtl">
	<div class="et-card et-card--picker et-login">
		<div class="et-badge-top"><?php echo e( $system_name ); ?></div>
		<h1 class="et-title">تسجيل الدخول</h1>
		<p class="et-subtitle">للموظفين والإدارة — ادخل ببريدك الإلكتروني وكلمة المرور</p>
		<form class="et-login-form" method="post" action="<?php echo e( url( '/login' ) ); ?>">
			<input type="hidden" name="_token" value="<?php echo e( csrf_token() ); ?>">
			<label class="et-label" for="et-login-email">البريد الإلكتروني</label>
			<input type="email" id="et-login-email" name="email" class="et-search-input et-login-input" dir="ltr" autocomplete="username" inputmode="email" value="<?php echo e( $email ); ?>" required <?php echo $email === '' ? 'autofocus' : ''; ?>>
			<label class="et-label" for="et-login-password">كلمة المرور</label>
			<div class="et-pass-wrap">
				<input type="password" id="et-login-password" name="password" class="et-search-input et-login-input" dir="ltr" autocomplete="current-password" required <?php echo $email !== '' ? 'autofocus' : ''; ?>>
				<button type="button" class="et-pass-toggle" data-target="et-login-password" aria-label="إظهار كلمة المرور" aria-pressed="false">إظهار</button>
			</div>
			<?php if ( $error !== '' ) : ?>
				<div class="et-inline-msg et-inline-msg--error" role="alert"><?php echo e( $error ); ?></div>
			<?php endif; ?>
			<button type="submit" class="et-submit-btn">دخول</button>
		</form>
		<p class="et-login-help">نسيت كلمة المرور؟ تواصل مع الإدارة لإعادة تعيينها.</p>
	</div>
</div>
<script>
document.querySelectorAll('.et-pass-toggle').forEach(function(btn){
	btn.addEventListener('click', function(){
		var input = document.getElementById(btn.getAttribute('data-target'));
		var show = input.type === 'password';
		input.type = show ? 'text' : 'password';
		btn.textContent = show ? 'إخفاء' : 'إظهار';
		btn.setAttribute('aria-pressed', show ? 'true' : 'false');
		btn.setAttribute('aria-label', show ? 'إخفاء كلمة المرور' : 'إظهار كلمة المرور');
		input.focus();
	});
});
try { if (localStorage.getItem('et-dark-mode') === '1') document.getElementById('et-app').classList.add('et-dark'); } catch (e) {}
</script>
</body>
</html>
