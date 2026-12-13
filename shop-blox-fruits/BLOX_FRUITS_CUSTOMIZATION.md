# Blox Fruits Store - Ghi chú chuyển đổi

- Giao diện và dữ liệu mẫu đã được đổi từ Ngọc Rồng Online sang Blox Fruits.
- Các danh mục mẫu: Sea 1, Sea 2, Sea 3, trái ác quỷ hiếm và tài khoản level max.
- Dịch vụ mẫu: cày level, mastery, fragments và awaken trái.
- Các ảnh game cũ trong dữ liệu mẫu đã được thay bằng ảnh placeholder có chữ Blox Fruits. Thay URL placeholder bằng ảnh shop của bạn trong trang quản trị hoặc các file seeder.
- Các file seeder đã được cập nhật cho lần cài đặt mới. Nếu đang dùng database cũ, dữ liệu đã lưu trong database không tự đổi theo source. Sao lưu database trước khi cập nhật dữ liệu; không chạy `php artisan migrate:fresh --seed` trên database đang có đơn hàng/người dùng vì lệnh này xóa dữ liệu.
- Giữ nguyên cấu trúc Laravel, đăng nhập, nạp tiền, quản trị, đơn hàng và các chức năng nền hiện có.
- Giữ thông tin ghi công/tác giả gốc của source.
