<?php
/**
 * Template เต็มหน้าจอสำหรับหน้า KK Login Test
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>KK Login Test</title>
	<?php wp_head(); ?>
</head>
<body <?php body_class( 'kklt-body' ); ?>>
<?php wp_body_open(); ?>

<main class="kklt-landing">
	<section class="kklt-hero">
		<span class="kklt-badge">KK Login Test</span>
		<h1>ยินดีต้อนรับกลับมา</h1>
		<p>เข้าสู่ระบบเพื่อจัดการบัญชีของคุณ ปลอดภัย รวดเร็ว และใช้งานง่ายทั้งบนมือถือและคอมพิวเตอร์</p>
		<ul class="kklt-features">
			<li>เข้าสู่ระบบด้วยบัญชี WordPress เดิม</li>
			<li>รองรับทุกขนาดหน้าจอ</li>
			<li>รองรับโหมดมืดอัตโนมัติ</li>
		</ul>
	</section>

	<section class="kklt-panel">
		<?php echo do_shortcode( '[kk_login_test]' ); ?>
	</section>
</main>

<?php wp_footer(); ?>
</body>
</html>
