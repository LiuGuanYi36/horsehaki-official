<h1>Nhật ký sử dụng AI – Hoàng Vinh Quang</h1><br>
<p><strong>Phần phụ trách:</strong> hỗ trợ cập nhật nội dung/chân trang, tài liệu nguồn ảnh và rà soát thao tác trên trang web <a href="https://horsehaki.id.vn">https://horsehaki.id.vn</a>.<br>
Ngày ghi theo lịch sử thao tác và ghi chú công việc; bất kỳ mục nào ghi "khoảng" hoặc "hôm nay" đều bám sát thực tế triển khai.</p><br>

<h2>Cách mình làm việc với AI</h2><br>
<p>Mình dùng AI như công cụ hỗ trợ tra cứu, hướng dẫn thao tác và rà soát từng bước:</p>
<ul>
  <li><strong>Mình:</strong> tự đăng nhập wp-admin và GitHub, tự thao tác trên giao diện/mã nguồn, giữ toàn bộ thông tin đăng nhập và khóa bảo mật, tự kiểm tra lại kết quả trên trang thật.</li>
  <li><strong>AI (Gemini / Chế độ AI):</strong> chỉ dẫn vị trí cài đặt/khối mã, gợi ý cách xử lý và giải thích quy tắc an toàn thông tin khi ghi nhật ký.</li>
</ul><br>

<h3>Quy tắc an toàn mình áp dụng:</h3>
<ul>
  <li>Tự đăng nhập wp-admin và GitHub; không dán mật khẩu, khóa API hay nội dung <strong>wp-config.php</strong> vào nhật ký.</li>
  <li>Chỉ sửa đúng phần liên quan, lưu/xuất bản xong thì kiểm tra lại trên giao diện hoặc bản xem trước trước khi cập nhật issue trên GitHub.</li>
</ul><br>

<h3>Lần 1 – Gỡ mục "Tuyển dụng" khỏi Footer Elementor và chuyển trang về Bản nháp (16/12/2026)</h3>
<ul>
  <li><strong>Mình hỏi:</strong> cách mở đúng chỗ chứa cột <strong>Khám phá</strong> ở chân trang website để xóa mục <strong>Tuyển dụng</strong>, và cách chuyển trang <strong>Tuyển dụng</strong> về <strong>Bản nháp</strong> để xử lý Issue #7.</li>
  <li><strong>AI làm:</strong> chỉ ra mẫu <strong>Footer — Elementor</strong> (trong trình tạo Header &amp; Footer Elementor), hướng dẫn tìm thẻ <code>&lt;li&gt;</code> chứa <code>tuyen-dung</code> dưới mục <strong>Khám phá</strong> trong khung <strong>Sửa HTML</strong>, lưu ý không cần chỉnh nhầm tab <strong>Thiết lập Menu</strong>, và hướng dẫn đổi trạng thái trang <strong>Tuyển dụng</strong> sang <strong>Bản nháp</strong>.</li>
  <li><strong>Mình sử dụng cách nào:</strong> mở mẫu <strong>Footer — Elementor</strong>, xóa dòng liên kết <strong>Tuyển dụng</strong> trong khối HTML cột <strong>Khám phá</strong>, bấm <strong>Xuất bản</strong>, sau đó chuyển trang <strong>Tuyển dụng</strong> sang trạng thái <strong>Bản nháp</strong>.</li>
  <li><strong>Tự kiểm tra ra sao:</strong> quan sát khung xem trước và trang <strong>Tuyển dụng</strong> xác nhận mục <strong>Tuyển dụng</strong> đã được gỡ khỏi chân trang và trạng thái trang là <strong>Bản nháp</strong>.</li>
</ul><br>

<h3>Lần 2 – Cập nhật nguồn ảnh sản phẩm trong tài liệu giấy phép (13/12/2026)</h3>
<ul>
  <li><strong>Mình hỏi:</strong> cách rà soát và cập nhật danh sách nguồn ảnh sản phẩm trong <strong>docs/giay-phep.md</strong> cho đúng quy chuẩn ghi chú phục vụ mục đích học tập.</li>
  <li><strong>AI làm:</strong> hướng dẫn đối chiếu danh sách sản phẩm, chuẩn hóa mô tả mục đích học tập và kiểm tra định dạng bảng/đường dẫn nguồn trước khi lưu tài liệu.</li>
  <li><strong>Mình sử dụng cách nào:</strong> cập nhật nội dung nguồn ảnh vào <strong>docs/giay-phep.md</strong> trên kho lưu trữ <strong>horsehaki-official</strong> theo đúng danh sách sản phẩm đã đối chiếu.</li>
  <li><strong>Tự kiểm tra ra sao:</strong> xem lại phần hiển thị trên GitHub để đảm bảo các dòng/cột rõ ràng, đường dẫn hợp lệ và không còn thông tin dư thừa.</li>
</ul><br>

<h3>Lần 3 – Tìm hiểu quy tắc bảo mật khi viết nhật ký dùng AI (17/12/2026)</h3>
<ul>
  <li><strong>Mình hỏi:</strong> giải thích ý nghĩa của yêu cầu <strong>"Không dán mật khẩu, khóa API hay nội dung wp-config vào nhật ký"</strong> và cho ví dụ các dạng thông tin cần tránh khi làm Issue #24.</li>
  <li><strong>AI làm:</strong> phân tích rủi ro lộ mật khẩu đăng nhập, khóa API dịch vụ ngoài và cấu hình <strong>wp-config.php</strong> trên repo GitHub, đồng thời chỉ cách viết nhật ký an toàn chỉ nêu thao tác và kết quả kiểm tra.</li>
  <li><strong>Mình sử dụng cách nào:</strong> áp dụng nguyên tắc chỉ ghi tên tệp, đường dẫn, thao tác và kết quả kiểm tra khi soạn file nhật ký cá nhân tại <strong>docs/nhat-ky-ai/hoang-vinh-quang.md</strong>.</li>
  <li><strong>Tự kiểm tra ra sao:</strong> rà soát toàn bộ nội dung nhật ký trước khi commit để chắc chắn không chứa mật khẩu, khóa API hay đoạn cấu hình nhạy cảm nào.</li>
</ul><br>

<h3>Tự đánh giá</h3>
<ul>
  <li>AI hỗ trợ nhanh ở bước định vị chỗ sửa (như khối HTML trong <strong>Footer — Elementor</strong>), giải thích quy tắc và gợi ý cách kiểm tra.</li>
  <li>Việc thao tác trực tiếp trên hệ thống, giữ kín thông tin bảo mật và kiểm chứng lại kết quả luôn do mình thực hiện và chịu trách nhiệm.</li>
