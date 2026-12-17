<h1>Nhật ký sử dụng AI – Hoàng Vinh Quang</h1><br>
Phần phụ trách: hỗ trợ cập nhật nội dung/chân trang, tài liệu nguồn ảnh và rà soát thao tác trên trang web https://horsehaki.id.vn.
Ngày ghi theo lịch sử thao tác và ghi chú công việc; bất kỳ mục nào ghi "khoảng" hoặc "hôm nay" đều bám sát thực tế triển khai.
Cách mình làm việc với AI
Mình dùng AI như công cụ hỗ trợ tra cứu, hướng dẫn thao tác và rà soát từng bước:
Mình: Tự đăng nhập wp-admin và GitHub, tự thao tác trên giao diện/mã nguồn, giữ toàn bộ thông tin đăng nhập và khóa bảo mật, tự kiểm tra lại kết quả trên trang thật.
AI (Gemini / Chế độ AI): Chỉ dẫn vị trí cài đặt/khối mã, gợi ý cách xử lý và giải thích quy tắc an toàn thông tin khi ghi nhật ký.
Quy tắc an toàn mình áp dụng:
Tự đăng nhập wp-admin và GitHub; không dán mật khẩu, khóa API hay nội dung wp-config.php vào nhật ký.
Chỉ sửa đúng phần liên quan, lưu/xuất bản xong thì kiểm tra lại trên giao diện hoặc bản xem trước trước khi cập nhật issue trên GitHub.
Lần 1 – Gỡ mục "Tuyển dụng" khỏi Footer Elementor và chuyển trang về Bản nháp
Mình hỏi: cách mở đúng chỗ chứa cột Khám phá ở chân trang website để xóa mục Tuyển dụng, và cách chuyển trang Tuyển dụng về Bản nháp để xử lý Issue #7.
AI làm: chỉ ra mẫu Footer — Elementor (trong trình tạo Header & Footer Elementor), hướng dẫn tìm thẻ <li> chứa tuyen-dung dưới mục Khám phá trong khung Sửa HTML, lưu ý không cần chỉnh nhầm tab Thiết lập Menu, và hướng dẫn đổi trạng thái trang Tuyển dụng sang Bản nháp.
Mình sử dụng cách nào: mở mẫu Footer — Elementor, xóa dòng liên kết Tuyển dụng trong khối HTML cột Khám phá, bấm Xuất bản, sau đó chuyển trang Tuyển dụng sang trạng thái Bản nháp.
Tự kiểm tra ra sao: quan sát khung xem trước và trang Tuyển dụng xác nhận mục Tuyển dụng đã được gỡ khỏi chân trang và trạng thái trang là Bản nháp.
Lần 2 – Cập nhật nguồn ảnh sản phẩm trong tài liệu giấy phép
Mình hỏi: cách rà soát và cập nhật danh sách nguồn ảnh sản phẩm trong docs/giay-phep.md cho đúng quy chuẩn ghi chú phục vụ mục đích học tập.
AI làm: hướng dẫn đối chiếu danh sách sản phẩm, chuẩn hóa mô tả mục đích học tập và kiểm tra định dạng bảng/đường dẫn nguồn trước khi lưu tài liệu.
Mình sử dụng cách nào: cập nhật nội dung nguồn ảnh vào docs/giay-phep.md trên kho lưu trữ horsehaki-official theo đúng danh sách sản phẩm đã đối chiếu.
Tự kiểm tra ra sao: xem lại phần hiển thị trên GitHub để đảm bảo các dòng/cột rõ ràng, đường dẫn hợp lệ và không còn thông tin dư thừa.
Lần 3 – Tìm hiểu quy tắc bảo mật khi viết nhật ký dùng AI
Mình hỏi: giải thích ý nghĩa của yêu cầu "Không dán mật khẩu, khóa API hay nội dung wp-config vào nhật ký" và cho ví dụ các dạng thông tin cần tránh khi làm Issue #24.
AI làm: phân tích rủi ro lộ mật khẩu đăng nhập, khóa API dịch vụ ngoài và cấu hình wp-config.php trên repo GitHub, đồng thời chỉ cách viết nhật ký an toàn chỉ nêu thao tác và kết quả kiểm tra.
Mình sử dụng cách nào: áp dụng nguyên tắc chỉ ghi tên tệp, đường dẫn, thao tác và kết quả kiểm tra khi soạn file nhật ký cá nhân tại docs/nhat-ky-ai/hoang-vinh-quang.md.
Tự kiểm tra ra sao: rà soát toàn bộ nội dung nhật ký trước khi commit để chắc chắn không chứa mật khẩu, khóa API hay đoạn cấu hình nhạy cảm nào.
Tự đánh giá
AI hỗ trợ nhanh ở bước định vị chỗ sửa (như khối HTML trong Footer — Elementor), giải thích quy tắc và gợi ý cách kiểm tra.
Việc thao tác trực tiếp trên hệ thống, giữ kín thông tin bảo mật và kiểm chứng lại kết quả luôn do mình thực hiện và chịu trách nhiệm.
