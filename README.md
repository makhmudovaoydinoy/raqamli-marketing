# Raqamli marketing xizmatlari

Raqamli marketing agentligi uchun veb-sayt: ochiq sahifalar, mijozlar kabineti, buyurtma tizimi va admin panel.
**Muallif:** Maxmudova Oydinoy  
**Texnologiyalar:** PHP 8+, MySQL 8+, HTML5, CSS3, JavaScript, Bootstrap 5 (Laravel va Node.js ishlatilmagan).

> Portfolio, jamoa a'zolari, mijoz fikrlari, narxlar, telefon va Telegram — **demo (namunaviy)** ma'lumotlar. Saytda ular «Demo» deb belgilangan.

## 1. XAMPP orqali ishga tushirish

1. Loyiha papkasini `C:\xampp\htdocs\raqamli-marketing` ichiga joylang.
2. XAMPP Control Panel'da **Apache** va **MySQL** ni yoqing.
3. Brauzerda `http://localhost/phpmyadmin` → **Import** → `database.sql` ni tanlang → **Import**.
4. `config/config.local.example.php` faylidan nusxa olib, nusxasini `config/config.local.php` deb nomlang. Unda MySQL login/parolini va `base_url` qiymatini o'zingizning kompyuteringizga moslang. `config.local.php` maxfiy fayl, GitHub'ga yuklanmaydi.
5. Administrator yarating (terminalni loyiha papkasida oching):
   ```
   C:\xampp\php\php.exe setup_admin.php
   ```
   Email va parol so'raladi. Parol faylda saqlanmaydi, faqat hash ko'rinishida bazaga yoziladi.
6. Saytni oching: `http://localhost/raqamli-marketing/`
   Admin panel: tizimga admin sifatida kirganingizda avtomatik `admin/` ga o'tasiz.

> Bootstrap, ikonlar, shriftlar va Chart.js internetdan (CDN) yuklanadi, shuning uchun ishlashda internet kerak.

## 2. Xizmat rasmlari va boshqarish

Xizmat kartalarida namunaviy vizual rasmlar ishlatiladi. Admin panel → Xizmatlar bo'limidan yangi xizmat qo'shish, mavjudini tahrirlash va JPG/PNG/WEBP rasm yuklash mumkin. Saytdagi «Boshqa xizmat bo'yicha so'rov yuborish» tugmasi mijozni Aloqa sahifasiga olib boradi; xizmat katalogiga yangi xizmatni faqat admin qo'shadi.

## 3. 1-bosqichdagi bazani yangilash (ma'lumotlarni yo'qotmasdan)

Agar `database.sql` ni avval import qilgan va mijozlar ro'yxatdan o'tgan bo'lsa, **qayta import qilmang**. Buning o'rniga:
```
C:\xampp\php\php.exe migrate_stage2.php
```
Skript faqat yangi ustunlarni qo'shadi, mavjud ma'lumotlarga tegmaydi va ikki marta ishga tushirsa ham zarar qilmaydi.

## 4. Imkoniyatlar

**Ochiq sahifalar:** Bosh sahifa, Biz haqimizda, Xizmatlar (qidiruv), Portfolio (kategoriya filtri), Narxlar (paketlarni taqqoslash + kalkulyator), Jamoa, Mijozlar fikrlari, FAQ, Aloqa (xabar bazaga saqlanadi).

**Mijoz:** ro'yxatdan o'tish, kirish/chiqish, shaxsiy kabinet, profilni tahrirlash, parolni o'zgartirish, buyurtma berish (narx avtomatik hisoblanadi), buyurtmalar tarixi, holatni kuzatish (Yangi → Jarayonda → Bajarildi / Bekor qilindi), «Yangi» buyurtmani bekor qilish, bajarilgan buyurtma uchun fikr qoldirish.

**Administrator:** dashboard (statistika va grafiklar), buyurtmalar (qidiruv, filtr, holat, CSV yuklab olish), mijozlar, xizmatlar, paketlar va narxlar, portfolio (rasm yuklash), jamoa (surat yuklash), fikrlarni tasdiqlash/rad etish, kelgan xabarlar, FAQ.

**Narx qoidasi:** narx = (paket narxi yoki xizmatning oylik narxi) × oylar soni. 6+ oy: 10%, 12 oy: 15% chegirma. Narx brauzerda ko'rsatiladi, lekin buyurtma saqlanayotganda **serverda qayta hisoblanadi**.

## 5. Xavfsizlik

| Himoya | Qayerda |
|---|---|
| SQL injection: PDO + prepared statements | `includes/db.php`, barcha so'rovlar |
| Parollar: `password_hash()` / `password_verify()` | `register.php`, `login.php`, `profile.php` |
| CSRF token (har bir POST forma) | `includes/functions.php` → `csrf_field()`, `csrf_verify()` |
| XSS: chiqarishda `e()` (htmlspecialchars) | barcha sahifalar |
| Session: HttpOnly, SameSite, `session_regenerate_id` | `includes/functions.php` |
| Rollar: har bir admin sahifa `admin_layout.php` orqali tekshiriladi | `includes/admin_layout.php` |
| Mijoz faqat o'z buyurtmasini ko'radi (`user_id` sharti) | `client/order_view.php` |
| Ro'yxatdan o'tganda rol doim `client` | `register.php` |
| Admin faqat terminaldan yaratiladi | `setup_admin.php` |
| Rasm yuklash: hajm, haqiqiy MIME turi, tasodifiy nom; `uploads/` da PHP ishlamaydi | `upload_image()`, `uploads/.htaccess` |
| Login urinishlari cheklangan; aloqa formasida spam himoyasi | `login.php`, `contact.php` |
| CSV injection himoyasi | `admin/orders_export.php` |
| Maxfiy sozlamalar GitHub'ga yuklanmaydi | `.gitignore` → `config/config.local.php` |

## 6. Papka tuzilmasi

```
index.php, about.php, services.php, portfolio.php,
pricing.php, team.php, testimonials.php, faq.php, contact.php   ← ochiq sahifalar
register.php, login.php, logout.php                             ← kirish tizimi
client/      ← mijoz kabineti (dashboard, order_new, orders, order_view, profile, review)
admin/       ← admin panel (index, orders, clients, services, packages, portfolio, team, testimonials, messages, faq)
includes/    ← db.php, functions.php, header/footer, admin_layout.php, crud.php, order_query.php
config/      ← config.php, config.local.php (maxfiy, GitHub'ga yuklanmaydi)
assets/      ← css, js, img (SVG illustratsiyalar)
uploads/     ← admin yuklagan rasmlar
database.sql, migrate_stage2.php, setup_admin.php
```

## 7. Namoyish uchun tushuntirish rejasi

1. **Oqim:** brauzer → `.php` sahifa → `includes/functions.php` (session, himoya) → `db()` orqali MySQL → HTML.
2. **Xavfsizlik:** `e()`, `csrf_verify()`, prepared statements nima uchun kerakligini ko'rsating.
3. **Buyurtma:** mijoz buyurtma beradi → admin holatni o'zgartiradi → mijoz kabinetida holat yangilanadi.
4. **Universal CRUD:** `includes/crud.php` bitta kod bilan xizmat, paket, portfolio, jamoa va FAQ'ni boshqaradi, har bir sahifa faqat sozlama beradi.
5. **Grafiklar:** `admin/index.php` ma'lumotni JSON qilib beradi, `assets/js/admin-charts.js` Chart.js bilan chizadi.

## 8. Sozlash

- Telefon, Telegram va email: `config/config.php` (hozir demo qiymatlar).
- Demo yozuvlarni admin paneldan o'chirish yoki «Demo» belgisini olib tashlash mumkin.
