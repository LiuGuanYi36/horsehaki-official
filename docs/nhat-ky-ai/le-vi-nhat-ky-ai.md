<h1>Nhật ký sử dụng AI — SEO, Tốc độ &amp; Bảo mật</h1>
<p>
  <strong>Người thực hiện:</strong> <code>vilepro3-cmd</code> (<code>ViCa</code>)<br>
  <strong>Website / Repo:</strong> <code>horsehaki.id.vn</code> | <code>LiuGuanYi36/horsehaki-official</code><br>
  <strong>Phạm vi:</strong> Sao lưu &amp; khôi phục, bảo mật tài khoản &amp; hiển thị tác giả, SEO &amp; tốc độ
</p>
<hr>

<h2>1. Sao lưu &amp; Khôi phục (WPvivid Backup)</h2>
<ul>
  <li><strong>Mục tiêu:</strong> Khắc phục tình trạng sao lưu đầy đủ gặp lỗi/chỉ ra bản nhỏ (~1 MB), hoàn tất bản sao lưu đầy đủ (<code>Cơ sở dữ liệu + File</code>) và lập quy trình chuẩn cho nhóm.</li>
  <li><strong>Cách dùng AI:</strong> Hỏi hướng dẫn vị trí thư mục lưu trữ sao lưu, cách tạo tài liệu quy trình trong <code>docs/</code> trên GitHub và các bước thực hiện/kiểm tra khi sao lưu và khôi phục bằng <strong>WPvivid Backup</strong> (<code>0.9.140</code>).</li>
  <li>
    <strong>Kết quả đạt được:</strong><br>
    - Hoàn tất bản sao lưu đầy đủ (<code>Dec-17-2026 14:15</code>, <code>188,84 MB</code>, trạng thái <code>Succeeded</code>).<br>
    - Chuẩn bị nội dung tài liệu quy trình (<code>docs/wpvivid-backup-restore.md</code>) để đưa lên kho lưu trữ <code>horsehaki-official</code>.
  </li>
</ul>

<h2>2. Bảo mật tài khoản &amp; hiển thị tác giả (WP 2FA &amp; Hồ sơ WordPress)</h2>
<ul>
  <li><strong>Mục tiêu:</strong> Bật xác thực hai yếu tố (<code>2FA</code>) cho tài khoản quản trị và đảm bảo tên hiển thị công khai trên bài viết không trùng tên đăng nhập.</li>
  <li><strong>Cách dùng AI:</strong> Hỏi cách cấu hình chính sách trên <strong>WP 2FA</strong> (<code>2FA policies</code> / <code>Enforcement and exclusions</code>), cách kích hoạt <code>2FA</code> trong <strong>Hồ sơ</strong> cá nhân, cách đổi <strong>Hiển thị tên công khai như</strong> và kiểm tra tên tác giả trong <strong>Tất cả bài viết</strong>.</li>
  <li>
    <strong>Kết quả đạt được:</strong><br>
    - Đã bật <code>2FA</code> cho tài khoản <code>ViCa</code> với phương thức chính <code>TOTP (one-time code via app)</code> và phương thức dự phòng <code>Backup codes</code> (<code>10 unused backup codes remaining</code>).<br>
    - Đã kiểm tra <strong>Enforcement and exclusions</strong> (thử nghiệm tùy chọn <code>All users</code> và <code>Only for specific users and roles</code> với user <code>ViCa</code> và ô <code>Roles</code>).<br>
    - Đã kiểm tra danh sách bài viết trên <strong>Tất cả bài viết</strong> hiển thị tên tác giả <code>MinhThu</code> (khác tên đăng nhập <code>ViCa</code>).
  </li>
</ul>

<h2>3. SEO &amp; Tốc độ website (Bối cảnh cấu hình WordPress / WooCommerce)</h2>
<ul>
  <li><strong>Mục tiêu:</strong> Rà soát và hỗ trợ các tác vụ liên quan đến tối ưu SEO, hiệu năng/tốc độ (như <strong>LiteSpeed Cache</strong>, <strong>SureRank</strong>) và quy trình quản lý tài liệu/issue trên GitHub.</li>
  <li><strong>Cách dùng AI:</strong> Dùng AI để đối chiếu các bước cấu hình trên trang quản trị WordPress (<code>horsehaki.id.vn</code>), kiểm tra trạng thái thực hiện và cập nhật tiến độ/bằng chứng trên GitHub Issues.</li>
  <li><strong>Kết quả đạt được:</strong> Có bức tranh rõ ràng về các hạng mục đã làm, các điểm cần kiểm tra tiếp và bằng chứng để cập nhật/đóng issue liên quan.</li>
</ul>

<hr>
<h3>Ghi chú sử dụng</h3>
<p>
  <strong>Cách đưa vào dùng nhanh trên GitHub:</strong><br>
  - Dán đoạn mã trên vào file nhật ký trong thư mục <code>docs/nhat-ky-ai</code> trên kho lưu trữ <code>horsehaki-official</code> qua thẻ <strong>Code</strong> rồi bấm commit.<br>
  - Hoặc bổ sung từng phần tương ứng vào file nhật ký hiện có của bạn.
</p>
