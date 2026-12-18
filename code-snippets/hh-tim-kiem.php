<?php
// Dùng với plugin Code Snippets: Snippets → Add New, loại PHP, dán phần bên dưới dòng này. Đang chạy trên site là snippet #7.

/**
 * HorseHaki – Tìm kiếm tiếng Việt và đúng loại nội dung.
 *
 * 1. Ô tìm kiếm ở trang Tin tức (khối Tìm kiếm của WordPress) chỉ tìm bài viết.
 * 2. Lượt tìm không ghi rõ loại nội dung (/?s=...) chuyển sang trang kết quả
 *    sản phẩm của WooCommerce, để sản phẩm không hiện dạng bài viết kèm tên tác giả.
 * 3. Việt hóa tiêu đề và mô tả trang kết quả tìm kiếm của Astra (Astra lấy chữ
 *    "Search Results for:" từ cài đặt giao diện nên phải thay trên trang).
 */

// 1. Khối Tìm kiếm (Tin tức, trang 404) chỉ tìm bài viết.
add_filter( 'render_block_core/search', function ( $html ) {
	if ( false === strpos( $html, 'name="post_type"' ) ) {
		$html = str_replace( '</form>', '<input type="hidden" name="post_type" value="post"></form>', $html );
	}
	return $html;
} );

// 2. Lượt tìm không có post_type: chuyển sang kết quả sản phẩm.
add_action( 'template_redirect', function () {
	if ( is_admin() || ! is_search() || ! empty( $_GET['post_type'] ) ) {
		return;
	}
	$url = add_query_arg(
		array(
			's'         => rawurlencode( get_search_query( false ) ),
			'post_type' => 'product',
		),
		home_url( '/' )
	);
	wp_safe_redirect( $url, 302 );
	exit;
}, 5 );

// 3. Việt hóa trang kết quả tìm kiếm.
add_filter( 'gettext', function ( $translation, $text, $domain ) {
	$map = array(
		'Search Results for: %s'                       => 'Kết quả tìm kiếm cho: %s',
		'Search Results for:'                          => 'Kết quả tìm kiếm cho:',
		'Here are the search results for your search.' => 'Dưới đây là các kết quả phù hợp với từ khóa của bạn.',
	);
	return isset( $map[ $text ] ) ? $map[ $text ] : $translation;
}, 20, 3 );

add_action( 'template_redirect', function () {
	if ( ! is_search() || is_admin() ) {
		return;
	}
	ob_start( function ( $html ) {
		return str_replace(
			array( 'Search Results for:', 'Here are the search results for your search.' ),
			array( 'Kết quả tìm kiếm cho:', 'Dưới đây là các kết quả phù hợp với từ khóa của bạn.' ),
			$html
		);
	} );
} );
