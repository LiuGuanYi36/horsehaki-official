<?php
// Dùng với plugin Code Snippets: Snippets → Add New, loại PHP, dán phần bên dưới dòng này. Đang chạy trên site là snippet #8.

/**
 * HorseHaki – Khách tự hủy đơn hàng.
 *
 * Mặc định WooCommerce chỉ cho hủy đơn "Chờ thanh toán" hoặc "Thất bại".
 * Snippet này cho hủy thêm đơn "Tạm giữ" (chờ chuyển khoản) và "Đang xử lý"
 * (COD, chưa giao). Đơn "Đã hoàn thành" (đã giao) thì không hủy được.
 *
 * Nút hủy hiện ở:
 * - Tài khoản → Đơn hàng và trang chi tiết đơn (nút "Hủy" sẵn có của WooCommerce).
 * - Trang Tra cứu đơn hàng (khách không đăng nhập, nhập mã đơn + email): snippet tự thêm nút.
 * Hủy xong WooCommerce tự trả lại tồn kho, ghi chú vào đơn và gửi email "Đơn bị hủy" cho quản trị.
 */

// 1. Các trạng thái khách được tự hủy.
add_filter( 'woocommerce_valid_order_statuses_for_cancel', function ( $statuses ) {
	return array_values( array_unique( array_merge( (array) $statuses, array( 'pending', 'failed', 'on-hold', 'processing' ) ) ) );
} );

// 2. Trang Tra cứu đơn hàng: thêm nút "Hủy đơn hàng" dưới bảng chi tiết đơn.
add_action( 'woocommerce_order_details_after_order_table', function ( $order ) {
	if ( ! did_action( 'woocommerce_track_order' ) || ! $order instanceof WC_Order ) {
		return;
	}
	$statuses = apply_filters( 'woocommerce_valid_order_statuses_for_cancel', array( 'pending', 'failed' ), $order );
	// Chỉ chủ đơn mới thấy nút: đơn của khách vãng lai, hoặc đúng tài khoản đang đăng nhập.
	if ( ! $order->has_status( $statuses ) || (int) $order->get_user_id() !== get_current_user_id() ) {
		return;
	}
	$back = add_query_arg( 'da-huy', $order->get_order_number(), home_url( '/tra-cuu-don-hang/' ) );
	printf(
		'<p class="hh-cancel-order"><a class="button hh-cancel-order-btn" href="%s">Hủy đơn hàng</a></p>',
		esc_url( $order->get_cancel_order_url( $back ) )
	);
} );

// 3. Thông báo trên trang Tra cứu đơn hàng sau khi hủy.
add_filter( 'the_content', function ( $content ) {
	if ( ! is_page( 'tra-cuu-don-hang' ) || ! isset( $_GET['da-huy'] ) || ! in_the_loop() || ! is_main_query() ) {
		return $content;
	}
	if ( function_exists( 'wc_clear_notices' ) ) {
		wc_clear_notices(); // Tránh thông báo tiếng Anh/trùng lặp hiện lại ở trang sau.
	}
	$msg = sprintf( 'Đã hủy đơn hàng #%d.', absint( $_GET['da-huy'] ) );
	return '<div class="woocommerce-message" role="alert">' . esc_html( $msg ) . '</div>' . $content;
} );

// 4. Hỏi lại trước khi hủy, tránh bấm nhầm; nút hủy viền đỏ để khác các nút khác.
add_action( 'wp_footer', function () {
	if ( ! function_exists( 'is_account_page' ) ) {
		return;
	}
	if ( ! is_account_page() && ! is_order_received_page() && ! is_page( 'tra-cuu-don-hang' ) ) {
		return;
	}
	?>
	<style>.hh-cancel-order{margin-top:16px}.hh-cancel-order .hh-cancel-order-btn,.woocommerce-account .woocommerce-button.cancel{background:#fff!important;color:#dc2626!important;border:1px solid #dc2626!important}</style>
	<script>
	document.addEventListener( 'click', function ( e ) {
		var a = e.target.closest( 'a[href*="cancel_order=true"]' );
		if ( a && ! window.confirm( 'Bạn chắc chắn muốn hủy đơn hàng này? Đơn đã hủy không khôi phục được.' ) ) {
			e.preventDefault();
		}
	} );
	</script>
	<?php
} );

// 5. Menu Tài khoản: plugin WPC Smart Compare thêm mục "Compare" tiếng Anh, đổi thành "So sánh".
add_filter( 'woocommerce_account_menu_items', function ( $items ) {
	if ( isset( $items['compare'] ) ) {
		$items['compare'] = 'So sánh';
	}
	return $items;
}, PHP_INT_MAX );
