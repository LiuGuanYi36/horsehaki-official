# Hướng dẫn đóng góp

Rubric chấm commit của **từng thành viên, đều qua các tuần**. Mỗi người commit phần mình làm bằng tài khoản GitHub của mình.

## Lần đầu

1. Chủ repo vào **Settings → Collaborators → Add people**, mời tài khoản GitHub của từng thành viên.
2. Mỗi thành viên nhận lời mời trong email, rồi:
   ```
   git clone https://github.com/<chủ-repo>/horsehaki-official.git
   cd horsehaki-official
   git config user.name "Họ Tên"
   git config user.email "email-dùng-cho-github@..."
   ```
   Không quen dòng lệnh thì dùng GitHub Desktop, hoặc sửa file ngay trên github.com (nút bút chì → Commit changes).

## Mỗi lần làm

```
git pull
# sửa file
git add <file>
git commit -m "Mô tả ngắn việc đã làm"
git push
```

Viết commit bằng tiếng Việt, nói rõ làm gì: `Thêm bảng giấy phép ảnh sản phẩm`, `Sửa CSS giỏ hàng 2 cột`.

## Gợi ý phần việc để commit

- Điền phần phụ trách của mình vào bảng thành viên trong `README.md`.
- Giấy phép, nguồn ảnh: `docs/giay-phep.md`.
- Nội dung chính sách bảo hành, đổi trả, bảo mật: `docs/noi-dung/`.
- Bài viết (20 bài): lưu bản nháp vào `docs/bai-viet/`.
- Nhật ký dùng AI: `docs/nhat-ky-ai/<ten>.md`.
- Code: `wp-content/plugins/hh-fixes/hh-fixes.php`, CSS: `design/custom.css`.

## Không được commit

`wp-config.php`, file `.sql`, file sao lưu, mật khẩu, khóa API. Lộ những thứ này bị trừ điểm.
