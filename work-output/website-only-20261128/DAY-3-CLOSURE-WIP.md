# Web sitesi — günlük kapanış kaydı

30 Kasım 2026 | 12:19 TSİ (UTC+3)  
Sorumlu: WORK MASTER/root  
Paket: GEM-VISUAL — haber kartları, aylık banner ve mobil kullanım kabul adayı

## GERÇEKLEŞEN

- Güncel iki dosyalı aday ortak kayda işlendi. PHP şablonunda Türkçe büyük harf normalizasyonundaki birleşik nokta temizlendi; **EKİM** eşleşmesi düzeltildi. İki gerçek Elvis görseli, isteğe bağlı filtrelerden sonra da korunan `contain/blur-fill` yolunda tutuldu. Aylık tarih rozeti 14px oldu.
- Resmî WordPress Playground ortamında WordPress 7.1.5 + PHP 8.4.27 ile gerçek şablon çalıştırması tamamlandı: **18/18 PASS**. TR/EN render, iki gerçek Elvis varlığı, aylık bölümlendirme, bağlantı/ALT, odak allowlist, bilinmeyen ay fallback'i ve eksik görsel fallback'i doğrulandı.
- WordPress üzerindeki özel taslak önizlemelerde gerçek tema ve gerçek haber bağlantılarıyla **8/8 ekran testi PASS**: TR ve EN için 390/768/1200/1440px; yatay taşma 0/8, oran kontrolü 8/8, TR 10 günlük+2 aylık kart, EN 11 günlük+2 aylık kart. Eylül/Ağustos ve September/August etiketleri doğru; Elvis kartları `contain`.
- Gerçek ziyaretçi sonucu: bu paket canlı haber merkezine kurulmadı; aktif tema ve genel sayfalar değişmedi. Bu nedenle bu blok ziyaretçiye yeni görünüm vermedi ve canlı regresyon oluşturmadı. Önceki gerçek düzeltme olan EN haber önbelleği sonucu 24 kart olarak korunuyor.
- Kanıtlar:
  - [Nihai PHP adayı](https://github.com/MetteBuyuretti/oldies-reels-worker/blob/main/work-output/website-only-20261128/day3/visual/banner-candidate/page-muzik-haberleri.php)
  - [Nihai CSS adayı](https://github.com/MetteBuyuretti/oldies-reels-worker/blob/main/work-output/website-only-20261128/day3/visual/banner-candidate/monthly-banners.css)
  - [WordPress 18/18 test kaydı](https://github.com/MetteBuyuretti/oldies-reels-worker/blob/main/work-output/website-only-20261128/day3/visual/wp-template-tests.json)
  - [Sekiz genişlik önizleme kaydı](https://github.com/MetteBuyuretti/oldies-reels-worker/blob/main/work-output/website-only-20261128/day3/visual/viewport-tests.json)

## BEKLEYEN

- Bu sonuç adayın teknik ve özel önizleme kabulünü tamamlar; canlı tema kabulü değildir. Mevcut sınır gereği dış WORK WATCHDOG alımı ve kurucu görsel/canlı onayı gelmeden tema dağıtımı yapılmadı.
- Haber sağlayıcı/API anahtarı ve gerçek doğal cron sürekliliği ayrı WEB01 engeli olarak açık. API English panelindeki anahtar yokluğu da sürüyor. Bu görsel paket bu engelleri kapatmış sayılmaz.
- Eski arşiv çevirileri ve legacy EN alias sınıflandırması ayrı paketlerde açık; 860–864/1937–1941 ve TR630/EN1714 tekrar üretilmeyecek.

## PLANLANAN

Sonraki tek adım: özel TR/EN önizleme ve yukarıdaki iki kanıt dosyasını dış WORK WATCHDOG ile kurucunun mevcut görsel/canlı kabul kapısına sunmak. Kabul gelirse yalnız pinli iki dosyalı diff geri dönüş planıyla uygulanacak; gelmeden deploy/merge yapılmayacak.
