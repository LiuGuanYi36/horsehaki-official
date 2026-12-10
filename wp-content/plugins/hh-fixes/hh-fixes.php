<?php
/**
 * Plugin Name: HorseHaki Fixes
 * Description: Vá nhỏ cho horsehaki.id.vn: không lộ tên đăng nhập, giới hạn đăng nhập sai, tắt XML-RPC, giảm tải admin-ajax.
 * Version: 1.0.0
 * Requires PHP: 7.4
 * License: GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

/* ---------- 1. Không để lộ tên đăng nhập ---------- */

// REST API: khách chưa đăng nhập không xem được danh sách user.
add_filter( 'rest_endpoints', function ( $endpoints ) {
	if ( ! is_user_logged_in() ) {
		unset( $endpoints['/wp/v2/users'] );
		unset( $endpoints['/wp/v2/users/(?P<id>[\d]+)'] );
	}
	return $endpoints;
} );

// ?author=N và /author/... chuyển về trang chủ (chạy trước redirect_canonical).
add_action( 'template_redirect', function () {
	if ( is_author() || isset( $_GET['author'] ) ) {
		wp_safe_redirect( home_url( '/' ), 301 );
		exit;
	}
}, 1 );

// Sitemap lõi của WordPress không liệt kê user.
add_filter( 'wp_sitemaps_add_provider', function ( $provider, $name ) {
	return 'users' === $name ? false : $provider;
}, 10, 2 );

// Thông báo lỗi đăng nhập không cho biết tên đăng nhập có tồn tại hay không.
add_filter( 'login_errors', function ( $errors ) {
	if ( false !== strpos( $errors, 'thử lại sau 15 phút' ) ) {
		return $errors;
	}
	return 'Thông tin đăng nhập không đúng.';
} );

/* ---------- 2. Giới hạn đăng nhập sai: 5 lần / 15 phút cho mỗi IP ---------- */
// Dùng REMOTE_ADDR. Nếu sau này đặt site sau Cloudflare/proxy thì cần đổi cách lấy IP.

function hh_fixes_fail_key() {
	$ip = isset( $_SERVER['REMOTE_ADDR'] ) ? $_SERVER['REMOTE_ADDR'] : '';
	return 'hh_login_fail_' . md5( $ip );
}

add_action( 'wp_login_failed', function () {
	set_transient( hh_fixes_fail_key(), (int) get_transient( hh_fixes_fail_key() ) + 1, 15 * MINUTE_IN_SECONDS );
} );

add_filter( 'authenticate', function ( $user ) {
	if ( (int) get_transient( hh_fixes_fail_key() ) >= 5 ) {
		return new WP_Error( 'hh_login_locked', 'Bạn đã nhập sai quá nhiều lần. Vui lòng thử lại sau 15 phút.' );
	}
	return $user;
}, 99 );

add_action( 'wp_login', function () {
	delete_transient( hh_fixes_fail_key() );
} );

/* ---------- 3. Tắt XML-RPC (lớp dự phòng; chặn chính nằm ở .htaccess) ---------- */
add_filter( 'xmlrpc_enabled', '__return_false' );

/* ---------- 4. Giảm tải admin-ajax: Heartbeat 60 giây/lần thay vì 15 giây ---------- */
add_filter( 'heartbeat_settings', function ( $settings ) {
	$settings['interval'] = 60;
	return $settings;
} );


/* ---------- 5. Nhãn giảm giá hiện phần trăm thật (vd. -10%) thay cho "Giảm giá!" ---------- */

function hh_fixes_sale_percent( $product ) {
	if ( ! $product || ! is_object( $product ) || ! $product->is_on_sale() ) {
		return '';
	}
	$regular = (float) $product->get_regular_price();
	$sale    = (float) $product->get_sale_price();
	if ( $regular <= 0 || $sale <= 0 || $sale >= $regular ) {
		return '';
	}
	return '-' . (int) round( ( $regular - $sale ) / $regular * 100 ) . '%';
}

// Thẻ sản phẩm kiểu "modern" của Astra (trang chủ, cửa hàng, danh mục).
add_filter( 'astra_addon_shop_cards_buttons_html', function ( $html, $product ) {
	$percent = hh_fixes_sale_percent( $product );
	if ( '' === $percent ) {
		return $html;
	}
	return preg_replace( '/(<span[^>]*ast-onsale-card[^>]*>)[^<]*(<\/span>)/', '${1}' . $percent . '${2}', $html, 1 );
}, 20, 2 );

// Nhãn giảm giá chuẩn của WooCommerce (trang chi tiết sản phẩm).
add_filter( 'woocommerce_sale_flash', function ( $html, $post, $product ) {
	$percent = hh_fixes_sale_percent( $product );
	if ( '' === $percent ) {
		return $html;
	}
	return preg_replace( '/>[^<]*<\/span>\s*$/', '>' . $percent . '</span>', $html, 1 );
}, 20, 3 );


/* ---------- 6. Thanh 3 bước: Giỏ hàng → Thanh toán → Hoàn tất ---------- */

function hh_fixes_steps( $current ) {
	static $styled = false;
	if ( ! $styled ) {
		$styled = true;
		echo '<style>.hh-steps{list-style:none;margin:0 0 24px;padding:0;display:flex;flex-wrap:wrap;gap:8px 28px;font-weight:700;font-size:14px}.hh-step{display:flex;align-items:center;gap:8px;color:#5b6478}.hh-step__num{width:28px;height:28px;border-radius:50%;border:2px solid #c3c9d6;display:inline-flex;align-items:center;justify-content:center;font-size:13px}.hh-step--current{color:#4f46e5}.hh-step--current .hh-step__num{background:#4f46e5;border-color:#4f46e5;color:#fff}.hh-step--done{color:#15803d}.hh-step--done .hh-step__num{background:#15803d;border-color:#15803d;color:#fff}</style>';
	}
	$steps = array( 1 => 'Giỏ hàng', 2 => 'Thanh toán', 3 => 'Hoàn tất' );
	echo '<ol class="hh-steps" aria-label="Các bước mua hàng">';
	foreach ( $steps as $n => $label ) {
		$state = $n < $current ? 'done' : ( $n === $current ? 'current' : 'todo' );
		printf(
			'<li class="hh-step hh-step--%1$s"%2$s><span class="hh-step__num">%3$s</span>%4$s</li>',
			esc_attr( $state ),
			$n === $current ? ' aria-current="step"' : '',
			$n < $current ? '✓' : (int) $n,
			esc_html( $label )
		);
	}
	echo '</ol>';
}

add_action( 'woocommerce_before_cart', function () {
	hh_fixes_steps( 1 );
} );

add_action( 'woocommerce_before_checkout_form', function () {
	hh_fixes_steps( 2 );
}, 5 );

add_action( 'woocommerce_before_thankyou', function () {
	hh_fixes_steps( 3 );
} );

/* ---------- 7. Việt hóa nhãn "Shipment" ở bảng tổng đơn hàng ---------- */
add_filter( 'woocommerce_shipping_package_name', function ( $name, $i ) {
	return $i > 0 ? 'Giao hàng ' . ( $i + 1 ) : 'Giao hàng';
}, 10, 2 );

/* ---------- 8. Tab "Thông số kỹ thuật" lên đầu trang sản phẩm ---------- */
add_filter( 'woocommerce_product_tabs', function ( $tabs ) {
	if ( isset( $tabs['additional_information'] ) ) {
		$tabs['additional_information']['title']    = 'Thông số kỹ thuật';
		$tabs['additional_information']['priority'] = 5;
	}
	return $tabs;
}, 98 );
