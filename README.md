1. Giới thiệu

Dự án Website Thương Mại Điện Tử Bán Laptop Tích Hợp Chatbot AI Thông Minh được xây dựng nhằm cung cấp một nền tảng mua sắm laptop trực tuyến hiện đại, thân thiện với người dùng.
Hệ thống cho phép khách hàng tìm kiếm, lựa chọn và đặt mua laptop, đồng thời nhận được tư vấn tự động thông minh thông qua chatbot AI hoạt động 24/7.

Chatbot được tích hợp trí tuệ nhân tạo thông qua OpenRouter.ai, hỗ trợ trả lời câu hỏi, tư vấn cấu hình và gợi ý sản phẩm phù hợp với nhu cầu thực tế của người dùng.

2. Mục tiêu của dự án
Xây dựng website bán laptop hoàn chỉnh bằng Laravel 9.x
Ứng dụng AI Chatbot để nâng cao trải nghiệm khách hàng
Áp dụng mô hình MVC và các chuẩn phát triển phần mềm hiện đại
Phục vụ mục đích học tập, nghiên cứu và thực hành

3. Công nghệ sử dụng
Thành phần	Công nghệ
Backend	PHP – Laravel Framework 9.x
Frontend	Blade Template, HTML5, CSS3, JavaScript
Cơ sở dữ liệu	MySQL
Server cục bộ	XAMPP
Chatbot AI	OpenRouter.ai (LLM API)
ORM	Eloquent ORM
Xác thực	Laravel Authentication

4. Kiến trúc hệ thống
Kiến trúc MVC (Model – View – Controller)
Định tuyến RESTful
Tách lớp xử lý Chatbot theo mô hình Service
Quản lý cấu hình và bảo mật bằng biến môi trường (.env)

5. Cấu trúc thư mục
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   ├── Models/
│   └── Services/
│       └── ChatbotService.php
├── resources/
│   ├── views/
│   ├── css/
│   └── js/
│       └── chatbot.js
├── routes/
│   └── web.php
├── database/
│   ├── migrations/
│   └── seeders/
├── public/
├── .env
└── README.md

6. Yêu cầu hệ thống
PHP >= 8.0
Composer
MySQL
XAMPP
Trình duyệt web hiện đại
Tài khoản OpenRouter.ai và API Key

7. Cài đặt và cấu hình
7.1 Clone dự án
git clone https://github.com/Vhd-1403/Khoa-luan-tot-nghiep.git
cd laptop-ecommerce-chatbot
7.2 Cài đặt thư viện
composer install
7.3 Cấu hình môi trường

Tạo file .env và cấu hình:

APP_NAME=TECHPC EXTREME
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=web_ban_hang
DB_USERNAME=root
DB_PASSWORD=

OPENROUTER_API_KEY=your_openrouter_api_key
OPENROUTER_MODEL=openai/gpt-4o-mini

Tạo khóa ứng dụng:

php artisan key:generate
7.4 Cấu hình cơ sở dữ liệu
Mở phpMyAdmin
Tạo database: Web_ban_hang
Chạy migrate và seeder:
php artisan migrate
php artisan db:seed
7.5 Chạy ứng dụng
php artisan serve

Truy cập:

http://localhost:8000

8. Chức năng Chatbot AI Thông Minh
Trò chuyện bằng ngôn ngữ tự nhiên
Tư vấn laptop theo:
Ngân sách
Mục đích sử dụng (học tập, văn phòng, gaming, đồ họa)
Truy xuất dữ liệu sản phẩm từ hệ thống
Hỗ trợ khách hàng 24/7

9. Các chức năng chính
Người dùng
Đăng ký, đăng nhập tài khoản
Xem danh sách laptop
Tìm kiếm và lọc sản phẩm
Giỏ hàng và đặt hàng
Chatbot AI tư vấn
Quản trị viên
Quản lý sản phẩm và danh mục
Quản lý đơn hàng
Quản lý người dùng

10. Bảo mật
CSRF Protection
Kiểm tra và validate dữ liệu đầu vào
Phân quyền người dùng (Admin / User)
Bảo mật API Key bằng .env

11. Hướng phát triển
Tích hợp nhiều phương thức thanh toán trực tuyến (VCB, MoMo, ...)
Gợi ý sản phẩm cá nhân hóa bằng AI
Chatbot đa ngôn ngữ

12. Thông tin tác giả
Họ và tên: Vũ Hải Đăng
Trường: Trường Công Nghệ(NCT), Đại học Kinh tế Quốc dân (NEU)
Chuyên ngành: CNTT
13. Giấy phép

Dự án được xây dựng phục vụ mục đích học tập và nghiên cứu cá nhân, không sử dụng cho mục đích thương mại.