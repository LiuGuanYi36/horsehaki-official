# Code Snippets của HorseHaki

Các đoạn mã nhỏ chạy bằng plugin **Code Snippets** (mã nguồn mở, GPL-2.0) thay vì sửa file của theme hay plugin khác, nên cập nhật Astra/WooCommerce không làm mất thay đổi.

| File | Snippet trên site | Làm gì |
|---|---|---|
| `hh-hop-khuyen-mai-trang-san-pham.php` | #6 | Trang chi tiết sản phẩm: thanh tiêu đề + breadcrumb, nhãn trạng thái (còn hàng/hết hàng lấy từ WooCommerce), lưới 2×2 cam kết, hộp khuyến mãi mã LeVi, 4 sản phẩm tương tự |
| `hh-tim-kiem.php` | #7 | Ô tìm kiếm Tin tức chỉ tìm bài viết; lượt tìm `/?s=` chuyển sang kết quả sản phẩm; Việt hóa trang kết quả tìm kiếm của Astra |
| `hh-huy-don-hang.php` | #8 | Khách tự hủy đơn chưa giao (chờ thanh toán, tạm giữ, đang xử lý) ở Tài khoản và trang Tra cứu đơn hàng; hỏi lại trước khi hủy; đổi mục "Compare" trong menu Tài khoản thành "So sánh" |
| `hh-tin-tuc-va-gio-hang.php` | #9 | Tiêu đề H1 "Tin tức" cho trang bài viết; số trên biểu tượng giỏ hàng ở header điện thoại/máy tính bảng lấy theo giỏ hàng thật (trước đây luôn hiện 0) |

Các sửa lỗi bảo mật và chức năng khác nằm trong plugin riêng `wp-content/plugins/hh-fixes/`.

## Cài lại trên site khác

1. Cài plugin Code Snippets từ wordpress.org.
2. Snippets → Add New, chọn loại **PHP**.
3. Dán nội dung file, **bỏ dòng `<?php` đầu tiên** (Code Snippets tự thêm), đặt tên, chọn "Run snippet everywhere", bấm **Save and Activate**.

## Khi sửa snippet trên site

Sửa xong trên site thì chép lại vào file tương ứng ở đây và commit, để repo luôn khớp với site.
