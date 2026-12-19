-- =====================================================
-- "Raqamli marketing xizmatlari" ma'lumotlar bazasi
-- phpMyAdmin > Import orqali yuklang.
-- Diqqat: admin akkaunti bu faylda YO'Q. U setup_admin.php orqali xavfsiz yaratiladi.
-- =====================================================
CREATE DATABASE IF NOT EXISTS raqamli_marketing CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE raqamli_marketing;

-- Foydalanuvchilar (mijozlar va administrator)
CREATE TABLE IF NOT EXISTS users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE,
    phone VARCHAR(20) NULL,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('client','admin') NOT NULL DEFAULT 'client',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Xizmatlar
CREATE TABLE IF NOT EXISTS services (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(100) NOT NULL,
    icon VARCHAR(50) NOT NULL DEFAULT 'bi-megaphone',
    short_desc VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    image VARCHAR(255) NULL,
    price_from DECIMAL(12,2) NOT NULL DEFAULT 0 COMMENT 'Oylik boshlang''ich narx (so''m)',
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Narx paketlari
CREATE TABLE IF NOT EXISTS packages (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(80) NOT NULL,
    price DECIMAL(12,2) NOT NULL,
    period VARCHAR(30) NOT NULL DEFAULT 'oyiga',
    features TEXT NOT NULL COMMENT 'Har bir imkoniyat yangi qatorda',
    is_popular TINYINT(1) NOT NULL DEFAULT 0,
    is_active TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB;

-- Buyurtmalar
CREATE TABLE IF NOT EXISTS orders (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    service_id INT UNSIGNED NOT NULL,
    package_id INT UNSIGNED NULL,
    message TEXT NULL,
    months TINYINT UNSIGNED NOT NULL DEFAULT 1,
    total_price DECIMAL(14,2) NOT NULL DEFAULT 0,
    status ENUM('new','in_progress','completed','cancelled') NOT NULL DEFAULT 'new',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (service_id) REFERENCES services(id) ON DELETE RESTRICT,
    FOREIGN KEY (package_id) REFERENCES packages(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- Aloqa xabarlari
CREATE TABLE IF NOT EXISTS messages (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(120) NOT NULL,
    subject VARCHAR(150) NOT NULL,
    body TEXT NOT NULL,
    is_read TINYINT(1) NOT NULL DEFAULT 0,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Portfolio (is_demo=1 bo'lsa saytda "Demo" belgisi chiqadi)
CREATE TABLE IF NOT EXISTS portfolio (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(120) NOT NULL,
    category VARCHAR(60) NOT NULL,
    description TEXT NOT NULL,
    image VARCHAR(255) NULL,
    is_demo TINYINT(1) NOT NULL DEFAULT 1,
    is_active TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB;

-- Jamoa
CREATE TABLE IF NOT EXISTS team (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    position VARCHAR(100) NOT NULL,
    bio VARCHAR(255) NULL,
    photo VARCHAR(255) NULL,
    is_demo TINYINT(1) NOT NULL DEFAULT 1,
    is_active TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB;

-- Mijozlar fikrlari
CREATE TABLE IF NOT EXISTS testimonials (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    author VARCHAR(100) NOT NULL,
    company VARCHAR(100) NULL,
    body TEXT NOT NULL,
    rating TINYINT UNSIGNED NOT NULL DEFAULT 5,
    is_demo TINYINT(1) NOT NULL DEFAULT 1,
    user_id INT UNSIGNED NULL,
    order_id INT UNSIGNED NULL,
    status ENUM('pending','approved','rejected') NOT NULL DEFAULT 'approved'
) ENGINE=InnoDB;

-- FAQ
CREATE TABLE IF NOT EXISTS faq (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    question VARCHAR(255) NOT NULL,
    answer TEXT NOT NULL,
    sort_order INT NOT NULL DEFAULT 0,
    is_active TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB;

-- ---------------- Namunaviy (DEMO) ma'lumotlar ----------------
INSERT INTO services (title, icon, short_desc, description, price_from) VALUES
('SEO optimallashtirish', 'bi-search', 'Saytingizni Google qidiruvida yuqoriga chiqaramiz.', 'Kalit so''zlarni tahlil qilish, sayt tuzilmasini yaxshilash va havolalar bilan ishlash.', 1200000),
('SMM (ijtimoiy tarmoqlar)', 'bi-people', 'Instagram, Telegram va Facebook sahifalarini yuritish.', 'Kontent reja, dizayn, postlar va auditoriya bilan muloqot.', 1500000),
('Target reklama', 'bi-bullseye', 'Aniq auditoriyaga mo''ljallangan reklama kampaniyalari.', 'Auditoriyani aniqlash, reklama yaratish va natijalarni tahlil qilish.', 1800000),
('Google Ads', 'bi-google', 'Qidiruv va banner reklamalari orqali mijozlar oqimi.', 'Kampaniya sozlash, byudjetni boshqarish va konversiyani oshirish.', 2000000),
('Kontent marketing', 'bi-pencil-square', 'Foydali maqola va materiallar orqali ishonch qozonish.', 'Blog maqolalari, video ssenariylar va email xatlar tayyorlash.', 1000000),
('Veb-dizayn', 'bi-brush', 'Zamonaviy va qulay veb-saytlar yaratish.', 'Sayt dizayni, maketi va ishga tushirilishi.', 2500000);

INSERT INTO packages (name, price, period, features, is_popular) VALUES
('Boshlang''ich', 1500000, 'oyiga', 'Bitta xizmat yo''nalishi\nOylik hisobot\nEmail orqali yordam', 0),
('Biznes', 3500000, 'oyiga', 'Ikki xizmat yo''nalishi\nHaftalik hisobot\nTezkor yordam\nRaqobatchilar tahlili', 1),
('Premium', 7000000, 'oyiga', 'Barcha xizmat yo''nalishlari\nShaxsiy menejer\nKunlik monitoring\nStrategik konsalting', 0);

INSERT INTO portfolio (title, category, description, image, is_demo) VALUES
('Onlayn do''kon SEO loyihasi', 'SEO', 'Demo: namunaviy loyiha tavsifi.', 'assets/img/pf-seo.svg', 1),
('Kafe uchun SMM kampaniyasi', 'SMM', 'Demo: namunaviy loyiha tavsifi.', 'assets/img/pf-smm.svg', 1),
('Ta''lim markazi reklamasi', 'Target', 'Demo: namunaviy loyiha tavsifi.', 'assets/img/pf-target.svg', 1);

INSERT INTO team (full_name, position, bio, is_demo) VALUES
('Demo A''zo 1', 'SEO mutaxassisi', 'Demo: namunaviy jamoa a''zosi.', 1),
('Demo A''zo 2', 'SMM menejer', 'Demo: namunaviy jamoa a''zosi.', 1),
('Demo A''zo 3', 'Dizayner', 'Demo: namunaviy jamoa a''zosi.', 1);

INSERT INTO testimonials (author, company, body, rating, is_demo) VALUES
('Demo mijoz 1', 'Demo kompaniya', 'Demo: namunaviy fikr matni.', 5, 1),
('Demo mijoz 2', 'Demo kompaniya', 'Demo: namunaviy fikr matni.', 5, 1),
('Demo mijoz 3', 'Demo kompaniya', 'Demo: namunaviy fikr matni.', 4, 1);

INSERT INTO faq (question, answer, sort_order) VALUES
('Xizmatga qanday buyurtma beraman?', 'Ro''yxatdan o''ting, tizimga kiring va "Buyurtma berish" bo''limidan xizmatni tanlang.', 1),
('Natijani qachon ko''raman?', 'Xizmat turiga qarab, odatda 1-3 oy ichida sezilarli natija ko''rinadi.', 2),
('Buyurtma holatini qanday kuzataman?', 'Shaxsiy kabinetingizdagi "Buyurtmalarim" bo''limida holat ko''rsatiladi.', 3);
