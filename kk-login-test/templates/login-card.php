<?php
/**
 * การ์ดฟอร์ม Login — ใช้ใน shortcode [kk_login_test]
 *
 * @var array $atts
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$error_code = isset( $_GET['kklt_error'] ) ? sanitize_text_field( wp_unslash( $_GET['kklt_error'] ) ) : '';
$redirect   = ! empty( $atts['redirect'] ) ? $atts['redirect'] : home_url( '/' );
?>
<div class="kklt-card">
	<?php if ( is_user_logged_in() ) : ?>
		<?php $user = wp_get_current_user(); ?>
		<h2>สวัสดี, <?php echo esc_html( $user->display_name ); ?></h2>
		<p class="kklt-sub">คุณเข้าสู่ระบบอยู่แล้ว</p>
		<p>
			<a class="kklt-btn" href="<?php echo esc_url( admin_url() ); ?>">ไปที่แดชบอร์ด</a>
		</p>
		<p class="kklt-links">
			<a href="<?php echo esc_url( wp_logout_url( get_permalink() ) ); ?>">ออกจากระบบ</a>
		</p>
	<?php else : ?>
		<h2>เข้าสู่ระบบ</h2>
		<p class="kklt-sub">กรอกชื่อผู้ใช้และรหัสผ่านเพื่อดำเนินการต่อ</p>

		<?php if ( '1' === $error_code ) : ?>
			<div class="kklt-alert" role="alert">ชื่อผู้ใช้หรือรหัสผ่านไม่ถูกต้อง</div>
		<?php elseif ( '2' === $error_code ) : ?>
			<div class="kklt-alert" role="alert">กรุณากรอกชื่อผู้ใช้และรหัสผ่านให้ครบ</div>
		<?php endif; ?>

		<form class="kklt-form" name="kklt-login" action="<?php echo esc_url( site_url( 'wp-login.php', 'login_post' ) ); ?>" method="post">
			<input type="hidden" name="kklt_form" value="1">
			<input type="hidden" name="redirect_to" value="<?php echo esc_url( $redirect ); ?>">

			<label for="kklt-user">อีเมลหรือชื่อผู้ใช้</label>
			<input id="kklt-user" type="text" name="log" autocomplete="username" required>

			<label for="kklt-pass">รหัสผ่าน</label>
			<div class="kklt-pass-wrap">
				<input id="kklt-pass" type="password" name="pwd" autocomplete="current-password" required>
				<button type="button" class="kklt-toggle" aria-label="แสดงหรือซ่อนรหัสผ่าน" data-kklt-toggle>แสดง</button>
			</div>

			<div class="kklt-row">
				<label class="kklt-check">
					<input type="checkbox" name="rememberme" value="forever"> จดจำฉันไว้
				</label>
				<a href="<?php echo esc_url( wp_lostpassword_url( get_permalink() ) ); ?>">ลืมรหัสผ่าน?</a>
			</div>

			<button type="submit" class="kklt-btn">เข้าสู่ระบบ</button>
		</form>

		<?php if ( get_option( 'users_can_register' ) ) : ?>
			<p class="kklt-links">ยังไม่มีบัญชี? <a href="<?php echo esc_url( wp_registration_url() ); ?>">สมัครสมาชิก</a></p>
		<?php endif; ?>
	<?php endif; ?>
</div>
