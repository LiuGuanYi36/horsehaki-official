=== HorseHaki Fixes ===
Contributors: horsehaki-team
Requires at least: 6.5
Requires PHP: 7.4
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Plugin nhỏ nhóm HorseHaki tự viết cho horsehaki.id.vn.

== Mô tả ==

Mỗi mục là một đoạn ngắn, có chú thích tiếng Việt trong hh-fixes.php:

1. Không để lộ tên đăng nhập: ẩn /wp/v2/users với khách, ?author=N về trang chủ, sitemap không liệt kê user, thông báo lỗi đăng nhập chung chung.
2. Khóa IP 15 phút sau 5 lần đăng nhập sai.
3. Tắt XML-RPC.
4. Heartbeat 60 giây/lần để giảm tải admin-ajax.
5. Nhãn giảm giá hiện phần trăm thật (-10%) thay cho "Giảm giá!".
6. Thanh 3 bước Giỏ hàng → Thanh toán → Hoàn tất.
7. Việt hóa nhãn "Shipment" thành "Giao hàng".
8. Tab "Thông số kỹ thuật" lên đầu trang sản phẩm.

== Cài đặt ==

Chép thư mục hh-fixes vào wp-content/plugins/, rồi bật "HorseHaki Fixes" trong trang Plugin.
Nếu site đặt sau Cloudflare hoặc proxy, đổi cách lấy IP ở mục 2.
