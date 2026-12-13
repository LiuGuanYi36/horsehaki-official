# Nhật ký sử dụng AI – Vũ Đức Thanh (126001134)

Phần phụ trách: **thiết kế giao diện và chức năng** của website https://horsehaki.id.vn.

> Ngày ghi theo lịch sử trò chuyện và log máy chủ; mục nào ghi "khoảng" là ước lượng.

## Cách mình phân vai cho AI

Mình làm việc với AI như một công trình xây dựng:

| Vai | Ai | Làm gì |
|---|---|---|
| **Chủ đầu tư** | Mình | Đặt yêu cầu và ràng buộc (mã nguồn mở, hạn chế code, không số liệu giả), duyệt bản vẽ, quyết định cuối cùng, giữ mọi chìa khóa (mật khẩu, khóa API, mã xác minh) |
| **Kiến trúc sư** | **Claude** (Anthropic) | Khảo sát hiện trạng (đọc mã nguồn, log), chẩn đoán lỗi, vẽ bản thiết kế (mockup, bảng màu, bố cục), viết bản vẽ kỹ thuật (plugin `hh-fixes`, CSS), nghiệm thu bằng số liệu đo được |
| **Đốc công** | **Gemini** (Google) | Chuyển việc cần làm thành phiếu giao việc (lệnh `/plan`) cho thợ, chia rõ phần nào mình tự làm tay |
| **Thợ xây** | **Google Antigravity** | Vào wp-admin bằng trình duyệt tích hợp, thi công theo phiếu giao việc, chụp ảnh và nộp báo cáo nghiệm thu |

Phân vai này là cách tổ chức chính, không phải lần nào cũng đúng tuyệt đối. Ở Lần 6–10, Claude vừa thiết kế vừa trực tiếp thi công qua trình duyệt vì việc cần đo đạc và chỉnh nhiều vòng. Ở Lần 5, Antigravity làm khi chưa có bản vẽ, và đó chính là lần phát sinh lỗi (xem phần Bài học).

Quy tắc an toàn công trường:

- **Mình tự đăng nhập** wp-admin, DirectAdmin, GitHub và tự nhập mã xác minh; AI không được nhập mật khẩu hay khóa API.
- Mọi thao tác **xóa** (plugin, ảnh, tài khoản) phải liệt kê và hỏi mình trước.
- Trước mỗi đợt sửa lớn phải **sao lưu database** (WPvivid).
- Thợ báo "xong" thì kiến trúc sư hoặc mình **nghiệm thu trên trang thật** (tab ẩn danh, `curl -I`, đặt đơn thử).

---

## Lần 1 – Khảo sát hiện trạng (Kiến trúc sư: Claude, đầu tháng 12/2026, trước 03/12)

- **Mình hỏi:** gửi bản sao lưu `horsehaki_id_vn.zip` (toàn bộ mã nguồn kèm log truy cập và log lỗi PHP) cùng câu hỏi:
  > "Kiểm tra xem trang web bị lỗi ở đâu, cần sửa những gì và bổ sung những gì. Đây là trang web làm hoàn toàn bằng mã nguồn mở, được phép dùng code nhưng phải hạn chế."

  Mình nêu rõ hai ràng buộc của môn học: chỉ dùng phần mềm mã nguồn mở, và hạn chế tự viết code. Vì vậy với mỗi lỗi, mình cần biết sửa bằng cài đặt hay plugin có sẵn được không, trước khi tính đến chuyện viết code.
- **Kiến trúc sư làm:** báo cáo khảo sát chỉ ra 5 lỗi cần sửa ngay: đang bị dò mật khẩu qua `wp-login.php` và `xmlrpc.php`, lộ danh sách tên đăng nhập qua REST API, hai trang thanh toán cùng tồn tại (WooCommerce và CartFlows), ô tìm kiếm tự viết lỗi 400/404, một số chữ sai và chưa dịch. Kèm danh sách plugin thừa và việc nên bổ sung, xuất thành tài liệu checklist.
- **Mình dùng thế nào:** làm theo thứ tự ưu tiên trong checklist; tự tắt CartFlows để chỉ còn một trang thanh toán.
- **Nghiệm thu:** gửi lại bản sao lưu mới (03/12, 06/12) để đối chiếu log trước/sau.

## Lần 2 – Bản vẽ kỹ thuật phần bảo mật (Kiến trúc sư: Claude, bật trên site lúc 16:26 ngày 03/12)

- **Mình hỏi:** sau khi đọc checklist ở Lần 1, mình nhờ viết code cho những lỗi không sửa được bằng cài đặt trong wp-admin:
  > "Những phần nào có thể sửa bằng code thì cứ sửa đi."

  Câu hỏi này vẫn theo ràng buộc ở Lần 1: chỉ viết code cho phần không có plugin mã nguồn mở hay cài đặt nào làm được, và viết càng ít càng tốt.
- **Kiến trúc sư làm:** viết plugin nhỏ `hh-fixes` (ẩn danh sách user, giới hạn 5 lần đăng nhập sai / 15 phút cho mỗi IP, tắt XML-RPC, giảm tải heartbeat), khối bổ sung cho `.htaccess`, bản dịch tiếng Việt cho Modern Cart và Power Coupons, favicon, kèm hướng dẫn lắp đặt.
- **Mình lắp đặt:** tự tải từng file lên DirectAdmin theo hướng dẫn, tự bật plugin trong wp-admin.
- **Nghiệm thu:** log 03–06/12 cho thấy `/wp-json/wp/v2/users` trả 404, 11 lượt dò `?author=` bị chuyển về trang chủ, `xmlrpc.php` bị chặn ở web server, đăng nhập sai giảm từ 76 lần/2 ngày xuống 2 lần/3 ngày.

## Lần 3 – Giao việc cho thợ (Đốc công: Gemini → Thợ xây: Antigravity, sau 06/12)

- **Mình hỏi Gemini:** dán bản đối chiếu log 03–06/12 của kiến trúc sư (phần nào của gói sửa lỗi đã có tác dụng, phần nào còn lỗi) và hỏi cách xử lý các việc còn lại: hết bộ nhớ PHP khi cập nhật Elementor, ô tìm kiếm tự viết còn gây lỗi 400/404, SureRank quét liên tục gây lỗi 400, `/thanh-toan/` báo 404, nội dung trang chủ chưa sửa, plugin và ảnh thử chưa dọn, tài khoản quản trị cũ chưa thay. Mình hỏi luôn việc nào nên tự làm tay, việc nào có thể giao cho Antigravity, rồi hỏi tiếp:
  > "Lệnh cho Antigravity."

  để có phiếu giao việc `/plan` dán thẳng vào Antigravity. Trước khi giao, mình đọc lại phiếu để chắc thợ sẽ dừng cho mình tự đăng nhập và hỏi mình trước mỗi thao tác xóa.
- **Đốc công làm:** chia hai luồng: (1) mình tự sửa file hệ thống trong DirectAdmin; (2) giao phần wp-admin cho thợ bằng lệnh `/plan`, trong lệnh ghi rõ "DỪNG LẠI để tôi tự đăng nhập" và "hỏi xác nhận trước khi xóa".
- **Thợ xây làm (theo báo cáo nghiệm thu):** sửa câu "Chúng tôi không nghe" thành "Chúng tôi lắng nghe", Việt hóa form liên hệ, dọn khoảng trắng Footer, chuyển nút giỏ hàng nổi sang trái để không đè chữ, đổi tiêu đề trang Thanh toán; tắt Page Level Checks của SureRank; gỡ ô tìm kiếm tự viết để dùng FiboSearch; cập nhật UAE lên 2.9.8 để vá lỗ hổng XSS.
- **Nghiệm thu:** mình mở lại trang Liên hệ, trang chủ ở tab ẩn danh; tìm "razer" bằng FiboSearch trả kết quả, không còn lỗi 400/404.

## Lần 4 – Hạng mục kết cấu: `wp-config.php` và `.htaccess` (Đốc công: Gemini)

- **Mình hỏi:** hai câu hỏi nối tiếp nhau:
  1. Log báo hết bộ nhớ PHP (128 MB) lúc Elementor cập nhật, gây 2 lỗi fatal. Mình hỏi cần thêm những dòng nào vào `wp-config.php`, đặt ở vị trí nào trong file, và có cần nâng `memory_limit` trong DirectAdmin cho khớp không.
  2. Mình đã thêm `RedirectMatch 301 ^/thanh-toan/?$ /checkout-2/` vào `.htaccess` mà `/thanh-toan/` vẫn trả 404. Mình hỏi vì sao dòng đó không chạy, sửa thế nào, và kiểm tra lại thế nào cho chắc.
- **Đốc công trả lời:** thêm `WP_MEMORY_LIMIT 256M`, `DISALLOW_FILE_EDIT`, `WP_POST_REVISIONS 5`; với `/thanh-toan/`, Gemini chỉ ra `RedirectMatch` không chạy trên máy chủ này và đổi sang `RewriteRule`.
- **Nghiệm thu:** chạy `curl.exe -I https://horsehaki.id.vn/thanh-toan/` và `/gio-hang/`, cả hai trả `301` về `/checkout-2/` và `/cart/`.
- **Lưu ý bảo mật:** đây là phần móng của công trình nên mình tự làm trong DirectAdmin, không giao cho thợ; `wp-config.php` không đưa lên GitHub (đã chặn trong `.gitignore`), repo chỉ có phần bổ sung đã bỏ thông tin bí mật (`server/`).

## Lần 5 – Thợ tự làm khi chưa có bản vẽ: trang sản phẩm kiểu CellphoneS (Thợ xây: Antigravity, trước đợt đổi màu 10/12)

- **Mình hỏi:** ba yêu cầu nối tiếp trong cùng một phiên, giao thẳng cho Antigravity:
  1. > "Tham khảo design https://cellphones.com.vn/"

     Lúc này site vẫn dùng tông đen – đỏ. Mình muốn học cách một site bán lẻ lớn trình bày thẻ sản phẩm, khu ưu đãi và trang chi tiết sản phẩm, rồi áp dụng cho HorseHaki.
  2. Sau khi xem kết quả, trang chi tiết sản phẩm vẫn lệch và thô nên mình yêu cầu:
     > "Design lại các trang sản phẩm."
  3. Thử mua hàng trên trang mới, mình thấy nút chính nên nằm trên cùng:
     > "Cho Mua ngay lên trên và Thêm giỏ hàng bên dưới."
- **Thợ xây làm:**
  - Thẻ sản phẩm (trang chủ, cửa hàng): thêm thanh "Mã LeVi giảm thêm 20%" dưới giá, nhãn góc "Trả góp 0%".
  - Trang chủ: thanh 8 thương hiệu bấm vào lọc sản phẩm, hai hộp Ưu đãi sinh viên/hội viên và Ưu đãi thanh toán/dịch vụ.
  - Trang chi tiết sản phẩm: tìm ra 4 nguyên nhân làm trang lệch (cột bên trống chiếm 319px, thiếu thẻ `<h1>` tên sản phẩm, nút "Thêm vào giỏ hàng" gãy 2 dòng, nhãn chồng nhau ở "Sản phẩm tương tự") rồi làm lại bố cục 2 cột rộng 1200px; thêm hộp "Khuyến mãi đi kèm" có vé mã LeVi bấm để sao chép và lưới 2×2 "Cam kết sản phẩm" (Code Snippet #6), áp dụng cho cả 20 sản phẩm.
  - Đổi thứ tự nút: "Mua ngay" ở hàng trên cạnh ô số lượng, "Thêm vào giỏ hàng" chiếm cả chiều rộng ở hàng dưới.
- **Nghiệm thu:**
  - Thợ tự kiểm: CSS xuất bản 0 lỗi, xóa cache LiteSpeed, chụp lại trên máy tính (1440×900) và điện thoại (390×844) với 2 sản phẩm Aqara Smart Lock U200 và Razer Viper V3 Pro. Trong lúc chụp, nó tự phát hiện thêm 2 lỗi CSS (nút bị co do `::before` của clearfix, chữ tab "Mô tả" trùng màu nền) và sửa luôn.
  - Mình tự kiểm: Ctrl + F5 xem từng trang, thử bấm mua. Yêu cầu đổi thứ tự nút ở bước 3 chính là kết quả của lần tự kiểm này.
- **Bài học:** lần này không có kiến trúc sư vẽ trước, thợ vừa tự thiết kế vừa thi công, nên bắt chước CellphoneS quá sát và thêm cả những thứ shop không có thật ("Trả góp 0%", hạng hội viên Silver). Ở Lần 7, kiến trúc sư vẽ lại toàn bộ và bỏ các nhãn này. Hộp khuyến mãi mã LeVi và lưới cam kết thì đúng với chính sách của shop nên giữ lại; ngày 13/12 mình kiểm lại trang chi tiết sản phẩm, hai phần này vẫn hiển thị đúng. Từ đó mình rút ra: **thợ giỏi thi công nhưng cần bản vẽ**, phần "làm gì, không làm gì" phải do kiến trúc sư và mình quyết trước.

## Lần 6 – Đối chiếu hồ sơ yêu cầu và khảo sát công trình mẫu (Kiến trúc sư: Claude, khoảng 07–10/12)

- **Mình hỏi:** ba bước:
  1. Gửi file tiêu chí chấm điểm của môn và nhờ đối chiếu xem site đang đạt và thiếu tiêu chí nào. Mình nói rõ mình chỉ phụ trách **thiết kế và chức năng**, phần nội dung, SEO và báo cáo để các thành viên khác tự làm.
  2. Nhờ tham khảo ba site bán đồ công nghệ thật là pcmarket.vn, ryorder.vn và cellphones.com.vn để xem họ có tính năng gì mà site mình nên có.
  3. Chốt yêu cầu:
     > "So sánh sản phẩm như CellphoneS. Không nên bắt chước dòng 'Đã bán 0/20 suất' vì site không có số liệu thật."

  Tức là chỉ lấy tính năng có ích thật, không thêm chi tiết tạo cảm giác khan hàng giả.
- **Kiến trúc sư làm:** đối chiếu từng tiêu chí (vì vậy giữ Site Kit, AI Engine và nút Zalo/Facebook theo yêu cầu rubric); chọn plugin WPC Smart Compare (GPL) cho tính năng so sánh, tự cài, Việt hóa và chọn trường hiển thị.
- **Nghiệm thu:** thêm 4 sản phẩm vào bảng so sánh, mở bảng hiển thị đúng.

## Lần 7 – Bản vẽ tổng thể và thi công lại giao diện (Kiến trúc sư: Claude, 10/12)

- **Mình hỏi:** "Thiết kế lại tất cả các trang." Khi kiến trúc sư hỏi cách làm, mình chọn **vẽ mockup trước, duyệt xong mới sửa site thật**, áp dụng cho tất cả các trang. Xem mockup xong, mình đổi ý về màu:
  > "Đổi sang tông màu hiện đại phù hợp với sản phẩm."

  Sau đó mình yêu cầu đưa bố cục mockup lên site thật, lần lượt từng trang. Cuối cùng:
  > "Bỏ ảnh anime đi, cái đó chỉ đặt ở đó khi không có gì để đặt, thiết kế lại."

  Mình cũng gửi danh sách 5 thành viên kèm MSSV và vai trò để làm phần đội ngũ trên trang Giới thiệu.
- **Kiến trúc sư làm:** bản vẽ mockup 13 trang trên canvas; sau khi mình duyệt thì trực tiếp thi công lên site thật: bảng màu navy – indigo, nhãn giảm giá hiện % thật, thanh 3 bước Giỏ hàng → Thanh toán → Hoàn tất, bộ lọc thương hiệu (tạo 12 thương hiệu cho 20 sản phẩm), lưới cửa hàng 4 cột, giỏ hàng 2 cột, khối đầu trang Giới thiệu/Liên hệ, phần đội ngũ 5 người và bảng giấy phép.
- **Nghiệm thu:** sao lưu database trước khi sửa; xem lại từng trang sau khi xóa cache; bỏ các cam kết không có thật còn sót từ Lần 5 như "Trả góp 0%", "Đặc quyền Silver".

## Lần 8 – Kiểm định công năng sử dụng (Kiến trúc sư: Claude, 10/12)

- **Mình hỏi:**
  > "Chỉnh lại bố cục cho người dùng dễ nhìn, dễ dùng, dễ thao tác."

  Đây là yêu cầu sau khi đã thiết kế lại xong: giao diện đã đẹp, giờ cần xem người dùng thật có thao tác thuận tiện không, cả trên máy tính lẫn điện thoại.
- **Kiến trúc sư làm:** đo trên khung 390px: bộ lọc cửa hàng bị đẩy xuống dưới 12 sản phẩm (cách đầu trang ~3.580px) → đưa lên đầu (~840px); nút bấm tối thiểu 44px; chữ tối thiểu 12–13px; nút nổi trên điện thoại từ 5 còn 3.
- **Sai và tự sửa:** một luật CSS cho link ở footer làm lệch 3 nút nổi Zalo/Facebook/điện thoại; phát hiện khi nghiệm thu lại và sửa ngay.

## Lần 9 – Hồ sơ hoàn công: GitHub và phân công (Kiến trúc sư: Claude, 10–13/12)

- **Mình hỏi:** "Làm GitHub", chọn repo **công khai** và tạo repo mới thay cho repo cũ. Mình bổ sung: "Antigravity có tham gia xây dựng" để README ghi đúng các công cụ AI đã dùng. Sau đó gửi ảnh hồ sơ GitHub của 4 thành viên và nhờ "thêm thành viên".
- **Kiến trúc sư làm:** tạo repo `LiuGuanYi36/horsehaki-official` (README, LICENSE GPL-3.0, `.gitignore` chặn `wp-config.php`, `.sql`, `.zip`), mời 4 thành viên làm cộng tác viên, lập bảng phân công 32 việc theo rubric, chép CSS bổ sung lên `design/custom.css` (kiểm bằng mã băm, khớp 100%).
- **Mình làm:** tự đăng nhập GitHub và tự nhập mã xác minh email khi GitHub yêu cầu.

## Lần 10 – Chạy thử trước bàn giao và chatbot AI (Kiến trúc sư: Claude, 13/12)

- **Mình hỏi:** trước hết nhờ kiểm tra site còn thiếu những việc gì để lập bảng phân công cho cả nhóm, sau đó:
  > "Làm tất cả công việc của tôi."

  Khi được hỏi lại, mình trả lời: giữ chatbot và **mình tự nhập khóa API**; đơn đặt thử thì gửi về email quản trị; Facebook page chưa tạo nên để lại. Khóa OpenAI không dùng được nên mình yêu cầu "tạo sẵn Gemini để tôi dán vào", rồi tự dán khóa Gemini.
- **Kết quả chạy thử:**
  - Đặt đơn thử #8396 (COD, mã LEVI giảm đúng 20%, miễn phí ship) và #8397 (chuyển khoản), email đơn hàng được gửi, tra cứu đơn chạy đúng, sau đó hủy cả 2 đơn.
  - Gửi thử form Liên hệ, tin nhắn được lưu; đổi lời cảm ơn sang tiếng Việt.
  - Chatbot "Trợ lý HorseHaki" (AI Engine): khóa OpenAI báo hết credit nên chuyển sang Google Gemini; `gemini-3.5-flash` quá tải, `gemini-2.5-flash` đã ngừng cho người dùng mới, cuối cùng dùng `gemini-3.5-flash-lite`. Hỏi thử về phí ship và mã LEVI, chatbot trả lời đúng bằng tiếng Việt.
- **Mình làm:** tự dán khóa API vào AI Engine.

---

## Tự đánh giá

- **Kiến trúc sư (Claude)** mạnh nhất ở khảo sát và thiết kế: đọc log, tìm nguyên nhân lỗi, vẽ mockup, đo đạc bố cục bằng số liệu cụ thể.
- **Thợ xây (Antigravity)** mạnh ở thi công lặp lại trong wp-admin theo phiếu giao việc rõ ràng (Lần 3 làm đúng hết 6 hạng mục). Khi không có bản vẽ (Lần 5) thì dễ làm thừa.
- **Đốc công (Gemini)** hữu ích nhất ở việc chia việc: phần nào thợ làm được, phần nào mình phải tự làm tay vì liên quan bảo mật.
- AI **có sai**: thêm nhãn "Trả góp 0%" không có thật, luật CSS làm lệch nút nổi, `RedirectMatch` không chạy, chọn model chatbot không dùng được. Cả bốn đều được phát hiện nhờ **nghiệm thu trên trang thật**, không tin ngay câu "đã xong".
- Các quyết định thiết kế (vẽ mockup trước, đổi màu, bỏ ảnh anime, không làm số liệu giả) là **mình chọn**; AI đưa phương án và làm theo.
- Việc còn tự làm tay: đổi mật khẩu database và Salts, bật 2FA, kiểm tra giao diện trên điện thoại thật.
