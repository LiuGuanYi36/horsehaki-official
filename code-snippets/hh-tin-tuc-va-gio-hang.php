<?php
/**
 * HorseHaki – Tiêu đề trang Tin tức và số giỏ hàng trên header điện thoại.
 * 1. Trang Tin tức (trang bài viết) chưa có tiêu đề H1: in khung tiêu đề giống "Cửa hàng".
 * 2. Header điện thoại/máy tính bảng luôn hiện 0 ở biểu tượng giỏ hàng: lấy số từ nút giỏ hàng nổi (Modern Cart) và cập nhật khi thêm/xóa sản phẩm.
 */
add_action( 'astra_primary_content_top', function () {
	if ( ! is_home() ) { return; }
	$page_id = (int) get_option( 'page_for_posts' );
	$title   = $page_id ? get_the_title( $page_id ) : 'Tin tức';
	printf( '<section class="ast-archive-description hh-blog-head"><h1 class="page-title ast-archive-title">%s</h1></section>', esc_html( $title ) );
} );
add_action( 'wp_footer', function () {
	?>
<style>.hh-blog-head{background:#fff;border:1px solid #e7eaf3;border-left:4px solid #4f46e5;border-radius:14px;padding:16px 20px!important;margin:0 0 22px!important}.hh-blog-head .page-title{margin:0;font-size:clamp(24px,2.6vw,32px);font-weight:800;color:#0b1020}</style>
<script>
(function(){
	function sync(){
		var src=document.querySelector('.moderncart-floating-cart-count');
		if(!src){return;}
		var n=(src.textContent||'0').replace(/[^0-9]/g,'')||'0';
		document.querySelectorAll('.hh-cart-count').forEach(function(el){ if(el.textContent!==n){ el.textContent=n; } });
	}
	document.addEventListener('DOMContentLoaded',function(){
		sync();
		var src=document.querySelector('.moderncart-floating-cart-count');
		if(src){ new MutationObserver(sync).observe(src,{childList:true,characterData:true,subtree:true}); }
		if(window.jQuery){ jQuery(document.body).on('added_to_cart removed_from_cart wc_fragments_refreshed updated_cart_totals',function(){ setTimeout(sync,300); }); }
	});
})();
</script>
	<?php
} );
