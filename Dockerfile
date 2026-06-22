FROM php:8.1-apache

# Cài đặt các extension MySQLi và PDO chuẩn của PHP cho Docker
RUN docker-php-ext-install mysqli pdo pdo_mysql

# Kích hoạt module rewrite của Apache (rất cần cho các đồ án PHP)
RUN a2enmod rewrite

# Cho phép Apache khởi chạy bình thường
CMD ["apache2-foreground"]