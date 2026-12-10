<?php
/*
 * Các dòng nhóm thêm vào wp-config.php của horsehaki.id.vn.
 * Dán vào wp-config.php, TRƯỚC dòng "That's all, stop editing!".
 * File này KHÔNG chứa mật khẩu database hay khóa bảo mật: những thứ đó chỉ nằm trên máy chủ.
 */

define( 'WP_MEMORY_LIMIT', '256M' );   // Elementor cập nhật từng hết bộ nhớ ở mức 128M.
define( 'DISALLOW_FILE_EDIT', true );  // Khóa sửa code trong trang quản trị.
define( 'WP_POST_REVISIONS', 5 );      // Giữ tối đa 5 bản nháp cũ mỗi trang.
