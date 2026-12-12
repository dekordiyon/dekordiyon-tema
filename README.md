# Dekordiyon

dekordiyon.com için eklentisiz, hızlı WordPress altyapısı.

- `tema/dekordiyon/` — klasik PHP teması (mobil öncelikli, satır içi CSS, tek ertelenmiş JS).
- `site-eklentisi/` — zorunlu site eklentisi (mu-plugin): panel, reklam alanları, SEO, popüler sayaç, yönlendirmeler, güvenlik, önbellek, analitik.

## Kurulum (önce test kopyasında)

1. Eklentiler › Yeni ekle › Eklenti yükle: `dekordiyon-site.zip` yükleyip etkinleştirin.
2. Görünüm › Temalar › Yeni ekle › Tema yükle: `dekordiyon-tema.zip` yükleyip etkinleştirin.
3. Tema etkinleşince Hesaplama Araçları (4 araç sayfası) ve Kategoriler sayfası otomatik oluşur.
4. Ayarlar › Dekordiyon: reklam alanları, sosyal hesaplar, GA4, video bandı, altbilgi bağlantıları, yönlendirmeler, hesaplama değerleri.
5. Ayarlar › Dekordiyon › Aktarım: Rank Math SEO verileri ve yönlendirmeleri (Rank Math'i kaldırmadan önce).
6. Menüler: Görünüm › Menüler'de "Ana menü" ve isteğe bağlı "Mobil menü".
7. Yazar imzası: varsayılan olarak tüm yazılarda "Dekordiyon Yayın Ekibi" ve logo görünür (Ayarlar › Dekordiyon › Genel). Kapatılırsa Kullanıcılar › Profil'deki unvan, fotoğraf ve biyografi kullanılır.

Zip dosyaları: `site-eklentisi` için kök klasör `dekordiyon-site/`, tema için `dekordiyon/`.

## LiteSpeed önbelleği (eklentisiz)

`.htaccess` dosyasının en üstüne:

```
<IfModule LiteSpeed>
CacheLookup on
</IfModule>
<IfModule mod_expires.c>
ExpiresActive On
ExpiresByType image/avif "access plus 1 year"
ExpiresByType image/webp "access plus 1 year"
ExpiresByType image/jpeg "access plus 1 year"
ExpiresByType font/woff2 "access plus 1 year"
ExpiresByType text/javascript "access plus 1 year"
ExpiresByType application/javascript "access plus 1 year"
</IfModule>
```

Doğrulama: giriş yapmadan bir sayfayı iki kez açın; yanıt başlığında `X-LiteSpeed-Cache: hit` görünmeli. Görünmezse LiteSpeed Cache eklentisi tek istisna olarak kurulur.

## AdSense

- Otomatik reklamlar KAPALI olmalı (yerleşimi tema yapar). Offerwall ve Avrupa onay penceresi AdSense › Gizlilik ve mesajlaşma'dan açılır.
- Her alana AdSense birim kodu (ya da yalnızca birim numarası) girilir. Kutu ölçüsü sabittir, kayma olmaz.
- Sponsor kodu girilirse tarih aralığında sponsor, sonra otomatik AdSense gösterilir.
- Yazı düzenleme ekranındaki "Bu yazıda reklam gösterme" kutusu o yazıdaki tüm reklamları kapatır.

## Yazı içi araçlar

- Hesaplama kutusu: `[hesaplama arac="boya" metin="Salonunuz için kaç litre boya gerektiğini hesaplayın."]` (perde, boya, fayans, duvar).
- YouTube bağlantısı/gömmesi otomatik olarak hafif kutuya çevrilir (tıklanana kadar YouTube yüklenmez).
- İçindekiler: yazıda 3 ya da daha fazla H2 varsa otomatik.
- Yazı içi reklamlar: 3. paragraf sonrası, yazının ortası, SSS başlığı öncesi ya da ~%80; 600 kelime altı 1, 600–1200 arası 2, üstü 3 reklam.

## Test kopyasında kontrol edilecekler

- GenerateBlocks / GP Premium bloklarının eski yazılarda görünümü.
- Code Snippets içindeki kodların karşılığı.
- LuckyWP İçindekiler kısa kodlarının kaldırılması.
- PageSpeed (mobil ve masaüstü) ve CLS ölçümü.
