# HorseHaki Official

Website bán thiết bị công nghệ và phụ kiện gaming, xây dựng hoàn toàn bằng phần mềm mã nguồn mở.
Đồ án môn **Phần mềm mã nguồn mở**. Website chạy thật tại **https://horsehaki.id.vn** (chỉ phục vụ học tập, không bán hàng thật).

## Thành viên

| Họ tên | MSSV | Phụ trách |
|---|---|---|
| Vũ Đức Thanh | 126001134 | Thiết kế giao diện & chức năng |
| Mai Ngọc Minh Thư | 126000577 | Nội dung & slide |
| Cao Quốc Nhật | 126001196 | Giấy phép |
| Lê Vi | 126001507 | SEO & Tốc độ, bảo mật & sao lưu|
| Hoàng Vinh Quang | 126001321 | Cập nhật hình ảnh và thông tin sản phẩm, nội dung |

Mỗi thành viên tự điền phần mình phụ trách vào bảng này trong commit đầu tiên của mình.

## Nền tảng

| Thành phần | Vai trò | Giấy phép |
|---|---|---|
| WordPress | Nền tảng website | GPLv2 trở lên |
| WooCommerce | Sản phẩm, giỏ hàng, thanh toán, mã giảm giá | GPLv3 |
| Astra | Giao diện (theme) | GPLv2 trở lên |
| Elementor + Header Footer Elementor | Dựng trang, header, footer | GPLv3 |
| FiboSearch | Tìm kiếm sản phẩm | GPLv2 trở lên |
| WPC Smart Compare | So sánh sản phẩm | GPL (ghi theo readme.txt) |
| **HorseHaki Fixes** | Plugin nhóm tự viết (thư mục `wp-content/plugins/hh-fixes`) | GPLv2 trở lên |
| **Code Snippets** + 2 snippet nhóm tự viết | Trang chi tiết sản phẩm, tìm kiếm tiếng Việt (thư mục `code-snippets`) | GPLv2 trở lên |

Danh sách đầy đủ ở [`docs/giay-phep.md`](docs/giay-phep.md).

## Chức năng chính

- Danh mục, thương hiệu, lọc theo danh mục / thương hiệu / giá / đánh giá, tìm kiếm gợi ý (FiboSearch).
- So sánh tối đa 4 sản phẩm, giỏ hàng trượt, thanh 3 bước Giỏ hàng → Thanh toán → Hoàn tất.
- 2 cách thanh toán ở chế độ thử: COD và chuyển khoản ngân hàng. Mã giảm giá `LEVI` (−20%).
- Giao hàng trong Việt Nam: 30.000đ, miễn phí cho đơn từ 2.000.000đ.
- Tra cứu đơn hàng không cần đăng nhập (`/tra-cuu-don-hang/`), form liên hệ, nút Zalo / Facebook.
- Bảo mật: 2FA cho quản trị, khóa IP sau 5 lần đăng nhập sai, chặn XML-RPC, ẩn danh sách user, chặn chạy PHP trong `uploads`.

Chi tiết từng chức năng do plugin nào đảm nhận: [`docs/chuc-nang.md`](docs/chuc-nang.md).

## Cấu trúc repo

```
wp-content/plugins/hh-fixes/      Plugin nhóm tự viết (8 mục, có chú thích tiếng Việt)
wp-content/languages/plugins/     Bản dịch tiếng Việt cho Modern Cart, Power Coupons
code-snippets/                    2 snippet chạy bằng plugin Code Snippets (trang sản phẩm, tìm kiếm)
server/htaccess-bo-sung.conf      Khối thêm vào .htaccess (chặn xmlrpc, chuyển hướng, header bảo mật, cache)
server/uploads.htaccess           Đặt vào wp-content/uploads/.htaccess
server/wp-config-them-dong.php    Các dòng thêm vào wp-config.php (không chứa mật khẩu)
design/                           Bảng màu, quy ước giao diện, CSS bổ sung
docs/                             Giấy phép, chức năng, hướng dẫn đóng góp
```

Repo **không** chứa lõi WordPress, theme/plugin bên thứ ba, ảnh upload hay cơ sở dữ liệu. Những thứ đó cài từ WordPress.org.

## Cài đặt lại trên máy khác

1. Cài WordPress (PHP 8.1+), rồi cài theme Astra và các plugin trong bảng trên từ WordPress.org.
2. Chép `wp-content/plugins/hh-fixes/` vào site, bật **HorseHaki Fixes** trong trang Plugin.
3. Chép `wp-content/languages/plugins/*` vào cùng đường dẫn trên site.
4. Dán `server/htaccess-bo-sung.conf` lên đầu `.htaccess` (trên khối `# BEGIN WordPress`), chép `server/uploads.htaccess` thành `wp-content/uploads/.htaccess`.
5. Dán các dòng trong `server/wp-config-them-dong.php` vào `wp-config.php`, trước dòng `That's all, stop editing!`.

## Bảo mật repo

**Không bao giờ** commit `wp-config.php`, file `.sql`, file sao lưu `.zip`, mật khẩu, khóa API hay token. `.gitignore` đã chặn sẵn các loại file này. Nếu lỡ commit, báo cả nhóm để đổi mật khẩu ngay, xóa khỏi lịch sử chưa đủ.

## Công cụ AI hỗ trợ

Nhóm có dùng công cụ AI khi xây dựng website và ghi lại ở đây cho minh bạch:

| Công cụ | Đã hỗ trợ |
|---|---|
| Google Antigravity | Tham gia xây dựng website |
| Claude (Anthropic) | Rà soát lỗi và bảo mật, viết plugin HorseHaki Fixes, cấu hình WooCommerce (giao hàng, thanh toán, thương hiệu, bộ lọc), chỉnh bố cục và bảng màu theo mockup, soạn tài liệu trong repo |

Các công cụ AI không thay đổi giấy phép của mã: mọi mã trong repo phát hành theo GPL như bên dưới.
Thành viên phụ trách phần nào phải đọc hiểu và tự giải thích được phần mã đó khi vấn đáp.
Nhật ký dùng AI chi tiết của từng thành viên đặt trong `docs/nhat-ky-ai/`.

## Giấy phép

Mã của nhóm phát hành theo **GNU GPL v3** (xem [`LICENSE`](LICENSE)), tương thích với WordPress và các plugin GPL đang dùng.
