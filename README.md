# Oto Galeri Uygulaması

PHP (PDO) ve MySQL kullanılarak geliştirilmiş üyelik ve araç listeleme uygulaması.

## Kurulum
1. `ayarlar.ornek.php` dosyasını `ayarlar.php` olarak kopyalayın.
2. Veritabanı bilgilerinizi (`$host`, `$dbname`, `$username`, `$password`) `ayarlar.php` içine girin.
3. `oto_galeri.sql` dosyasını phpMyAdmin üzerinden veritabanınıza aktarın.

## Güvenlik ve Şifre Ayrımı
Hassas bağlantı bilgileri `ayarlar.php` içinde tutulur ve `.gitignore` ile depoya gönderilmez.

![Güvenlik Kontrolü](guvenlik-kontrol.png)
