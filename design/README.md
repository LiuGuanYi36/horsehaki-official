# Thiết kế giao diện

Phụ trách: Vũ Đức Thanh.

## Bảng màu (navy–indigo)

| Vai trò | Mã màu |
|---|---|
| Nền tối (header, footer, khối đầu trang) | `#0B1020` |
| Màu chính: nút, liên kết, menu đang chọn | `#4F46E5` (hover `#4338CA`, đậm `#3730A3`) |
| Nền nhạt của khối nhấn | `#EEF2FF` |
| Giá và nhãn giảm giá | `#E11D48` |
| Chữ chính | `#0F172A` |
| Chữ phụ | `#475569` / `#5B6478` |
| Nền trang | `#F5F6FA` |
| Viền | `#E4E7EF` |

Mọi cặp chữ trên nền đạt độ tương phản tối thiểu 4,5:1.

## Bố cục

- Khung nội dung rộng tối đa 1240px, lề 24px (16px trên điện thoại).
- Thẻ bo góc 14px, viền 1px `#E4E7EF`, không đổ bóng đậm.
- Cửa hàng: lưới 4 cột (máy tính bảng 3, điện thoại 2), cột lọc bên trái.
- Giỏ hàng: danh sách bên trái, tổng tiền bên phải và dính khi cuộn.
- Trang Giới thiệu, Liên hệ: khối đầu trang nền navy, không dùng ảnh.

## CSS bổ sung

`custom.css` là bản sao của **Giao diện → Tùy biến → CSS bổ sung**. Mỗi lần sửa CSS trên site, chép toàn bộ ô đó vào `custom.css` rồi commit để giữ lịch sử thay đổi.
