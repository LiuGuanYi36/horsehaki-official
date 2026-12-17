# Nhật ký sử dụng AI – Cao Quốc Nhật

**Phần phụ trách:** dọn dung lượng ảnh/cache trên WordPress & DirectAdmin, cấu hình bảo mật WP 2FA & tên hiển thị công khai, và rà soát giấy phép plugin cùng nguồn ảnh trong `docs/giay-phep.md` cho trang web https://horsehaki.id.vn.  
Ngày ghi theo lịch sử thao tác và ghi chú công việc; bất kỳ mục nào ghi "khoảng" hoặc "hôm nay" đều bám sát thực tế triển khai.

## Cách mình làm việc với AI

Mình dùng AI như công cụ hỗ trợ tra cứu, hướng dẫn thao tác và rà soát từng bước:

* **Mình:** tự đăng nhập wp-admin, DirectAdmin và GitHub, tự thao tác trên giao diện/tệp tin, giữ toàn bộ thông tin đăng nhập và khóa bảo mật, tự kiểm tra lại kết quả trên trang thật.
* **AI (Gemini):** chỉ dẫn vị trí cài đặt/thư mục, gợi ý cách xử lý và cách kiểm tra giấy phép/nguồn ảnh khi thực hiện các issue.

### Quy tắc an toàn mình áp dụng:

* Tự đăng nhập wp-admin, DirectAdmin và GitHub; không dán mật khẩu, mã xác thực, khóa API hay nội dung **wp-config.php** vào nhật ký.
* Chỉ thao tác đúng phần liên quan, lưu/xuất bản xong thì kiểm tra lại trên giao diện hoặc bản xem trước trước khi cập nhật issue trên GitHub.

### Lần 1 – Dọn dung lượng ảnh thừa và cache Starter Templates (17/12/2026)

* **Mình hỏi:** cách thực hiện Issue #20 để dọn ảnh anime, ảnh thử, cache Starter Templates (~72 MB) và tệp `backup.zip` cũ trên WordPress và DirectAdmin.
* **AI làm:** hướng dẫn rà soát ảnh chưa đính kèm trong Thư viện Media (lưu ý không xóa nhầm ảnh logo/favicon), chỉ đường dẫn trên DirectAdmin để xóa `uploads/astra-sites` và `uploads/ast-block-templates-json` (~72 MB), đồng thời nhắc giữ nguyên thư mục `uploads/2018` và báo nhóm trước khi xóa.
* **Mình sử dụng cách nào:** nhận issue trên GitHub, báo nhóm trước khi thao tác, dọn ảnh thử/ảnh không dùng trong Thư viện Media và xóa các thư mục cache Starter Templates trên DirectAdmin theo đúng lưu ý.
* **Tự kiểm tra ra sao:** mở trình duyệt ẩn danh kiểm tra lại `horsehaki.id.vn` xác nhận logo, favicon và ảnh sản phẩm vẫn hiển thị bình thường, không bị vỡ giao diện.

### Lần 2 – Bật WP 2FA cho tài khoản quản trị và đổi tên hiển thị công khai (17/12/2026)

* **Mình hỏi:** cách bật **WP 2FA** cho tài khoản quản trị theo Issue #2, cách xử lý màn hình hỏi phạm vi áp dụng 2FA và cách đổi tên hiển thị công khai để không trùng tên đăng nhập.
* **AI làm:** hướng dẫn chọn **Only for specific users and roles** thay vì **All users** (để áp dụng cho vai trò quản trị và tránh làm phiền khách hàng mua sắm), nhắc lưu **Backup codes** (mã dự phòng) và chỉ cách đổi **Tên hiển thị công khai** trong mục Hồ sơ.
* **Mình sử dụng cách nào:** chạy trình hướng dẫn WP 2FA cho vai trò quản trị, thiết lập ứng dụng Authenticator trên điện thoại, lưu mã dự phòng và đổi tên hiển thị công khai khác với tên đăng nhập.
* **Tự kiểm tra ra sao:** đăng nhập thử lại ở cửa sổ ẩn danh xác nhận hệ thống yêu cầu mã 2FA từ điện thoại và tên tác giả trên bài viết không còn trùng tên đăng nhập.

### Lần 3 – Tra cứu giấy phép GPL của plugin và lập mục nguồn ảnh trong `docs/giay-phep.md` (17/12/2026)

* **Mình hỏi:** cách kiểm tra giấy phép GPL của **Modern Cart**, **Power Coupons** (khi trên trang WordPress.org chưa thấy dòng giấy phép ở cột bên phải) và cách điền mục nguồn ảnh cho Issue #23.
* **AI làm:** hướng dẫn mở tab **Development** hoặc tải file zip trên trang plugin (như `https://wordpress.org/plugins/power-coupons/`) hay xem `readme.txt` qua đường dẫn SVN `https://plugins.svn.wordpress.org/<slug-plugin>/trunk/readme.txt` để đọc dòng `License:`, đồng thời gợi ý cách điền bảng nguồn ảnh 3 cột (`Ảnh | Nguồn | Ghi chú`) trong `docs/giay-phep.md`.
* **Mình sử dụng cách nào:** đối chiếu trực tiếp dòng `License:` của plugin để cập nhật vào bảng trong `docs/giay-phep.md` và điền thông tin xuất xứ, loại giấy phép/mục đích sử dụng vào bảng nguồn ảnh.
* **Tự kiểm tra ra sao:** mở lại tệp `docs/giay-phep.md` trên GitHub kiểm tra các cột của bảng hiển thị gọn gàng, đúng định dạng trước khi cập nhật và đóng issue.

### Tự đánh giá

* AI hỗ trợ nhanh ở bước định vị chỗ cài đặt, cách tra cứu giấy phép trong tệp `readme.txt` và gợi ý các bước tự kiểm tra.
* Việc thao tác trực tiếp trên hệ thống, giữ kín thông tin bảo mật và kiểm chứng lại kết quả luôn do mình thực hiện và chịu trách nhiệm.
