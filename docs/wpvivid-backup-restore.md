# Quy trình Sao lưu và Khôi phục Website với WPvivid

## 1. Thông tin môi trường
- **Website:** HorseHaki Official (`horsehaki.id.vn`) — Cửa hàng điện tử (WordPress / WooCommerce)
- **Plugin:** WPvivid Backup (`0.9.140`)
- **Thư mục lưu bản sao lưu:** `/home/h048be066c/domains/horsehaki.id.vn/public_html/wp-content/wpvividbackups`
- **Người thực hiện:** `vilepro3-cmd`

## 2. Xử lý lỗi sao lưu đầy đủ (Cơ sở dữ liệu + File)
- **Tình trạng trước đó:** Chỉ sao lưu được phần cơ sở dữ liệu (dung lượng nhỏ khoảng ~1 MB), bản đầy đủ cả file lẫn database gặp lỗi hoặc không hoàn tất.
- **Cách kiểm tra & xử lý:**
  1. Kiểm tra các bản sao lưu cũ trong danh sách và xem **Nhật ký** / **Cài đặt** của WPvivid.
  2. Chạy lại bản sao lưu thủ công với tùy chọn **Cơ sở dữ liệu + File (File WordPress)**.
  3. Xác nhận bản sao lưu đầy đủ mới (`Dec-17-2026 14:15`, `188,84 MB`) hoàn tất thành công (`Succeeded`).

## 3. Các bước Sao lưu (Backup)
1. Vào trang quản trị WordPress → **WPvivid Backup** → **Sao lưu và khôi phục**.
2. Ở mục **Sao lưu thủ công**, chọn **Cơ sở dữ liệu + File (File WordPress)**.
3. Chọn **Tải bản sao lưu về máy** nếu muốn lưu thêm bản dự phòng ngoài máy chủ.
4. Nhấn **Tạo bản sao lưu ngay** và chờ quá trình chạy xong.
5. Kiểm tra lại bản sao lưu mới trong bảng danh sách ở mục **Sao lưu**.

## 4. Các bước Khôi phục (Restore)
1. **Báo trước cho nhóm** trước khi khôi phục vì thao tác này sẽ đưa website quay về trạng thái của bản sao lưu được chọn.
2. Trong bảng danh sách bản sao lưu tại **WPvivid Backup**, tìm bản cần khôi phục (ví dụ: `Dec-17-2026 14:15`) và nhấn **Khôi phục**.
3. Tại màn hình xác nhận khôi phục, nhấn **Khôi phục** và **không đóng trang hoặc chuyển sang trang khác** khi tác vụ đang chạy.
4. Theo dõi tiến trình trong khung nhật ký khôi phục cho đến khi hoàn tất.
5. Kiểm tra lại website sau khôi phục: trang chủ, danh sách sản phẩm, giỏ hàng, thanh toán và hình ảnh hiển thị.
