<?php
// Dùng với plugin Code Snippets: Snippets → Add New, loại PHP, dán phần bên dưới dòng này. Đang chạy trên site là snippet #6.

/**
 * HorseHaki Official - Flagship Single Product Page (CellphoneS x PCMarket)
 * 1. Top Full-Width Header Card (Breadcrumb + semantic H1 Title + Trust Pills)
 * 2. Left Column wrapper (Gallery + 2x2 Commitment Grid underneath)
 * 3. Right Column CellphoneS Promo Box (Voucher LeVi ticket + 3 numbered perks)
 * 4. Related Products: 4 items in 4 columns
 */

// 1. Full-width Product Title Header Bar (fixes missing H1 & breadcrumb placement)
add_action( 'woocommerce_before_single_product_summary', function() {
    global $product;
    if ( ! $product || ! is_a( $product, 'WC_Product' ) ) {
        return;
    }
    $sku = $product->get_sku();
    $rating_count = $product->get_rating_count();
    $average = $product->get_average_rating();
    $in_stock = $product->is_in_stock();
    ?>
    <div class="hh-pdp-top-header">
        <div class="hh-pdp-top-crumb">
            <?php woocommerce_breadcrumb(); ?>
        </div>
        <div class="hh-pdp-title-row">
            <h1 class="hh-pdp-main-title"><?php echo esc_html( get_the_title() ); ?></h1>
            <div class="hh-pdp-meta-pills">
                <?php if ( $rating_count > 0 ) : ?>
                    <span class="hh-pdp-pill is-star">★ <?php echo esc_html( number_format( (float) $average, 1 ) ); ?> (<?php echo intval( $rating_count ); ?> đánh giá)</span>
                <?php else : ?>
                    <span class="hh-pdp-pill is-star">★ Chính hãng 100%</span>
                <?php endif; ?>
                <?php if ( $sku ) : ?>
                    <span class="hh-pdp-pill">SKU: <?php echo esc_html( $sku ); ?></span>
                <?php endif; ?>
                <span class="hh-pdp-pill <?php echo $in_stock ? 'is-stock' : 'is-out'; ?>">
                    <?php echo $in_stock ? '✓ Còn hàng • Miễn phí ship từ 2tr' : 'Tạm hết hàng'; ?>
                </span>
            </div>
        </div>
    </div>
    <?php
}, 5 );

// 2. Wrap Left Column (Sale Badge + Gallery + 2x2 Commitment Grid right below image)
add_action( 'woocommerce_before_single_product_summary', function() {
    echo '<div class="hh-pdp-left-col"><div class="hh-pdp-gallery-card">';
}, 8 );

add_action( 'woocommerce_before_single_product_summary', function() {
    ?>
        </div>
        <div class="hh-pdp-commit-box">
            <div class="hh-pdp-commit-title">🛡️ Cam kết sản phẩm tại HorseHaki</div>
            <div class="hh-pdp-commit-grid">
                <div class="hh-pdp-commit-item"><span>📦</span><span>Mới 100%, nguyên seal đầy đủ phụ kiện chuẩn hãng.</span></div>
                <div class="hh-pdp-commit-item"><span>🔄</span><span>1 ĐỔI 1 trong 30 ngày, bảo hành chính hãng 12 tháng.</span></div>
                <div class="hh-pdp-commit-item"><span>🚀</span><span>Đóng gói chống sốc, miễn phí ship cho đơn từ 2 triệu.</span></div>
                <div class="hh-pdp-commit-item"><span>💳</span><span>Thanh toán COD hoặc chuyển khoản, không phụ phí.</span></div>
            </div>
        </div>
    </div>
    <?php
}, 30 );

// 3. Right Column: CellphoneS Promo Box right under Add-to-Cart / Buy-Now buttons
add_action( 'woocommerce_after_add_to_cart_form', function() {
    ?>
    <div class="hh-pdp-cps-wrap">
        <div class="hh-pdp-promo-box">
            <div class="hh-pdp-promo-head">🎁 Khuyến mãi đi kèm</div>
            <div class="hh-pdp-ticket">
                <div class="hh-pdp-ticket-left">Giảm<br><strong>20%</strong></div>
                <div class="hh-pdp-ticket-mid">
                    <strong>Voucher Hội Viên — Mã LeVi</strong>
                    <span>Áp dụng trực tiếp tại Giỏ hàng / Thanh toán</span>
                </div>
                <button type="button" class="hh-pdp-ticket-btn" onclick="if(navigator.clipboard){navigator.clipboard.writeText('LeVi').catch(function(){});}var b=this,t=b.textContent;b.textContent='Đã chép';setTimeout(function(){b.textContent=t;},2000);">Thu thập</button>
            </div>
            <ul class="hh-pdp-promo-list">
                <li><span class="hh-pdp-num">1</span><span>Nhập mã <strong>LeVi</strong> giảm ngay <strong>20%</strong> cho phụ kiện &amp; gaming gear chính hãng.</span></li>
                <li><span class="hh-pdp-num">2</span><span>Phí ship <strong>30.000đ</strong>, miễn phí cho đơn từ <strong>2 triệu</strong>; thanh toán khi nhận hàng (COD) hoặc chuyển khoản.</span></li>
                <li><span class="hh-pdp-num">3</span><span>Hỗ trợ <strong>1 đổi 1 trong 30 ngày</strong> nếu có lỗi từ nhà sản xuất. <a href="/chinh-sach-doi-tra/">Xem chi tiết</a></span></li>
            </ul>
        </div>
    </div>
    <?php
}, 25 );

// 4. Related Products: 4 cards across 4 balanced columns
add_filter( 'woocommerce_output_related_products_args', function( $args ) {
    $args['posts_per_page'] = 4;
    $args['columns'] = 4;
    return $args;
}, 20 );
