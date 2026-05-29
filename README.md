# 🛒 MarketSepeti - Full Stack E-Commerce System

Modern, mobil uyumlu ve RESTful mimari kullanılarak geliştirilmiş tam kapsamlı e-ticaret sistemi.

---

# 📌 Proje Hakkında

MarketSepeti, kullanıcıların ürünleri inceleyebildiği, favorilere ekleyebildiği, sepete ürün ekleyebildiği, sipariş oluşturabildiği ve sipariş süreçlerini takip edebildiği modern bir e-ticaret platformudur.

Sistem frontend ve backend katmanlarından oluşmaktadır.

Backend tarafında Laravel Framework ve PostgreSQL kullanılmıştır. Frontend tarafında HTML, CSS, JavaScript ve Bootstrap teknolojileri tercih edilmiştir.

Proje RESTful API mimarisi ile geliştirilmiş olup JWT Authentication altyapısı ile güvenli hale getirilmiştir.

---

# ❗ Problem Tanımı

Günümüzde e-ticaret sistemlerinde ürün yönetimi, kullanıcı işlemleri, sipariş süreçleri ve ödeme sistemlerinin güvenli, performanslı ve sürdürülebilir şekilde yönetilmesi önemli bir ihtiyaç haline gelmiştir.

Bu proje kapsamında kullanıcıların ürünleri görüntüleyebildiği, favorilere ekleyebildiği, sepete ürün ekleyebildiği, sipariş oluşturabildiği ve sipariş süreçlerini takip edebildiği modern bir e-ticaret sistemi geliştirilmiştir.

Projenin temel amacı, gerçek hayatta kullanılan e-ticaret süreçlerini ilişkisel veritabanı yapıları ve modern web teknolojileri kullanarak uygulamalı şekilde gerçekleştirmektir.

---

# 🔍 Yapılan Araştırmalar

Proje geliştirme sürecinde Laravel Framework mimarisi, RESTful API tasarımı ve PostgreSQL veritabanı özellikleri üzerine araştırmalar yapılmıştır.

Özellikle PostgreSQL'in Trigger, View, Index ve Stored Procedure yapılarının kullanım alanları incelenmiş ve proje içerisinde iş kurallarına uygun şekilde uygulanmıştır.

Ayrıca JWT Authentication sistemi, katmanlı yazılım mimarisi (Service Layer), ilişkisel veritabanı tasarımı, normalizasyon kuralları ve performans optimizasyon teknikleri araştırılmıştır.

Karşılaşılan problemlerin çözümünde Laravel ve PostgreSQL resmi dokümantasyonları başta olmak üzere çeşitli teknik kaynaklardan yararlanılmıştır.

---

# 🎯 Proje Amaçları

* Modern e-ticaret süreçlerini uygulamak
* RESTful API mimarisini kullanmak
* PostgreSQL gelişmiş veritabanı özelliklerinden yararlanmak
* Katmanlı yazılım mimarisi geliştirmek
* Frontend ve backend entegrasyonunu sağlamak

---

# 🚀 Sistem Özellikleri

## 👤 Kullanıcı Yönetimi

* Kullanıcı kayıt işlemleri
* Kullanıcı giriş işlemleri
* JWT Authentication
* Profil yönetimi
* Şifre değiştirme
* Adres yönetimi

### Kullanıcı İşlemleri

* Kayıt olma
* Giriş yapma
* Çıkış yapma
* Profil güncelleme
* Şifre değiştirme
* Adres ekleme ve düzenleme

---

## 🛍 Ürün Yönetimi

* Ürün listeleme
* Ürün detay görüntüleme
* Kategori bazlı filtreleme
* Marka bazlı filtreleme
* Ürün görsel galerisi
* Banner sistemi
* Stok yönetimi

### Ürün Özellikleri

* Ürün arama
* Ürün detay sayfası
* Ürün görsel galerisi
* Kategori filtreleme
* Marka filtreleme
* Stok kontrolü

---

## ❤️ Favori Sistemi

* Favorilere ürün ekleme
* Favorilerden ürün kaldırma
* Kullanıcı bazlı favori yönetimi

---

## 🛒 Sepet Sistemi

* Sepete ürün ekleme
* Sepetten ürün kaldırma
* Ürün adet güncelleme
* Dinamik fiyat hesaplama
* Stok kontrolü
* Sepet toplam hesaplama

---

## 📦 Sipariş Sistemi

* Sipariş oluşturma
* Sipariş detay görüntüleme
* Sipariş geçmişi
* Sipariş durum takibi
* Admin sipariş yönetimi
* Otomatik sipariş numarası üretimi

### Sipariş Durumları

* Pending
* Approved
* Supplying
* Packaging
* Shipped
* Out For Delivery
* Delivered
* Completed
* Cancelled

---

## 💳 Cüzdan Sistemi

* Kullanıcı bakiyesi
* Bakiye hareketleri
* Sipariş ödemeleri
* İşlem geçmişi görüntüleme

---

# 🏗 Yazılım Mimarisi

Proje katmanlı mimari kullanılarak geliştirilmiştir.

## Backend Katmanları

* Controllers
* Services
* Requests
* Resources
* Models
* Middleware

Service katmanı kullanılarak iş kuralları Controller katmanından ayrılmıştır.

---

# 🗄 Veritabanı Tasarımı

Projede PostgreSQL veritabanı kullanılmıştır.

## Başlıca Tablolar

* users
* addresses
* cities
* districts
* neighborhoods
* categories
* brands
* products
* product_images
* cart_items
* favorites
* reviews
* orders
* order_items
* wallets
* wallet_transactions
* banners

---

# ⚡ PostgreSQL Özellikleri

Bu projede PostgreSQL'in gelişmiş veritabanı özelliklerinden yararlanılmıştır.

## Trigger

### decrease_stock_trigger

Sipariş oluşturulduğunda ürün stoklarını otomatik olarak azaltır.

### restore_stock_trigger

Sipariş iptal edildiğinde ürün stoklarını otomatik olarak geri yükler.

### order_number_trigger

Yeni siparişler için benzersiz sipariş numarası üretir.

---

## View

### order_summary_view

Sipariş, kullanıcı ve ödeme bilgilerini tek sorguda listelemek amacıyla oluşturulmuştur.

İçerdiği bilgiler:

* Sipariş numarası
* Kullanıcı e-posta bilgisi
* Sipariş tutarı
* Sipariş durumu
* Ödeme durumu
* Oluşturulma tarihi

---

## Index

### products_slug_index

Ürün detay sayfasındaki slug sorgularını hızlandırır.

### orders_order_number_index

Sipariş numarası ile yapılan sorguları hızlandırır.

---

## Stored Procedure

### approve_order(order_id)

Siparişi Approved durumuna getirir.

### complete_order(order_id)

Siparişi Completed durumuna getirir.

---

# 🔐 Güvenlik

* JWT Authentication
* Middleware koruması
* Yetkilendirme kontrolleri
* Kullanıcı bazlı veri erişimi
* API doğrulama kuralları

---

# 🛠 Kullanılan Teknolojiler

## Backend

* PHP
* Laravel
* PostgreSQL
* JWT Authentication
* RESTful API

## Frontend

* HTML5
* CSS3
* JavaScript
* Bootstrap 5

## Araçlar

* Postman
* Git
* GitHub
* pgAdmin
* SQL Server Management Studio

---

# 📊 ER Diagram

Veritabanı yapısı ER Diagram kullanılarak modellenmiştir.

![ER Diagram](docs/er-diagram.png)

### PDF Versiyonu

[ER Diagram PDF](docs/er-diagram.pdf)

---

# 🔄 Sistem Akış Diyagramı

Sipariş oluşturma ve sipariş yönetim süreçleri aşağıdaki diyagramda gösterilmektedir.

![Akış Diyagramı](docs/akis-diyagrami.png)

### PDF Versiyonu

[Akış Diyagramı PDF](docs/akis-diyagrami.pdf)

---

# 📂 Proje Yapısı

```text
app/
database/
docs/
public/
resources/
routes/
screenshots/
storage/
tests/
```

---

# 📸 Sistem Görselleri

## Ana Sayfa Banner

![Ana Sayfa](screenshots/home-banner.png)

---

## Öne Çıkan Ürünler

![Öne Çıkan Ürünler](screenshots/featured-products.png)

---

## Ürün Listeleme Sayfası

![Ürünler](screenshots/products-page.png)

---

## Ürün Detay Sayfası

![Ürün Detay](screenshots/product-detail.png)

---

## Favoriler

![Favoriler](screenshots/favorites.png)

---

## Sepet

![Sepet](screenshots/cart.png)

---

## Sipariş Oluşturma

![Checkout](screenshots/checkout-page.png)

---

## Kullanıcı Profil Sayfası

![Profil](screenshots/profile-page.png)

---

## Sipariş Geçmişi

![Siparişlerim](screenshots/my-orders.png)

---

## Adres Yönetimi

![Adresler](screenshots/addresses-page.png)

---

## Cüzdan Sistemi

![Cüzdan](screenshots/wallet-page.png)

---

## Hakkımızda Sayfası

![Hakkımızda](screenshots/about-page.png)

---

## İletişim Sayfası

![İletişim](screenshots/contact-page.png)

---

# 👨‍💼 Admin Panel

## Dashboard

![Dashboard](screenshots/admin-dashboard.png)

---

## Ürün Yönetimi

![Ürün Yönetimi](screenshots/admin-products.png)

---

## Ürün Ekleme

![Ürün Ekle](screenshots/admin-add-product.png)

---

## Kategori ve Marka Yönetimi

![Özellik Yönetimi](screenshots/admin-features.png)

---

## Sipariş Yönetimi

![Sipariş Yönetimi](screenshots/admin-orders.png)

---

## Banner Yönetimi

![Banner Yönetimi](screenshots/admin-banners.png)

---

## Kullanıcı Yönetimi

![Kullanıcı Yönetimi](screenshots/admin-users.png)

---

# 👨‍💻 Geliştirici

Bu proje Veritabanı Yönetim Sistemleri dersi kapsamında geliştirilmiştir.

Projede PostgreSQL'in gelişmiş özellikleri olan Trigger, View, Index ve Stored Procedure yapıları aktif olarak kullanılmıştır.

Sistem; kullanıcı yönetimi, ürün yönetimi, favori sistemi, sepet işlemleri, sipariş süreçleri, cüzdan sistemi ve yönetim paneli modüllerinden oluşmaktadır.

Amaç, modern bir e-ticaret sistemini hem yazılım mimarisi hem de veritabanı yönetimi açısından uygulamalı olarak geliştirmektir.


# 📚 Referanslar

- https://laravel.com/docs
- https://www.postgresql.org/docs
- https://jwt-auth.readthedocs.io
- https://getbootstrap.com/docs