# Mike Love ve haber kartları — 2 Aralık 2026
Sorumlu MASTER/root. Kurucunun elle verdiği yayın ve fotoğraf düzeltme talebi.

GERÇEKLEŞEN: TR5326 ve EN5327 yazıldı, native Polylang eşlendi ve yayımlandı. ABC/GMA, Rock Hall, Rock Cellar doğrudan röportajı, tarihsel federal dosya ve Reuters kaynakları kullanıldı. Görüşler ve mahkeme eki asıl karardan ayrıldı. Mevcut medya4687 kullanıldı. Subscriber email ve publicize kapatıldı. İlk yayın gate reddetti; kategori/dil bağları düzeltildikten sonra iki yayın başarılı. EN kaynak etiketleri İngilizceleştirildi.

TR https://oldiesradyo.com/2026/12/02/mike-love-beach-boys-brian-wilson-analiz/
EN https://oldiesradyo.com/en/2026/12/02/mike-love-beach-boys-brian-wilson-analysis/

Gerçek kullanım: TR ana sayfa üst haberinde Mike bağlantısı görüldü. TR tekil başlık, selfcanonical, EN hreflang, içerik ve ana fotoğraf yüklü doğrulandı.

Kart kök neden: ana sayfa ve haber merkezinde inline object-fit:contain. Peter Gabriel kutusu398.4x180 iken kaynak2239x3289; çerçeve boş kalıyor. Customizer Ek CSS mevcut içerik korunarak aşağıdaki iki dar kural eklendi ve Kaydedildi doğrulandı:
```css
.home-news-card > img { object-fit: cover !important; object-position: center 25%; }
.news-archive-page .news-card > a > img:not([src*="elvis"]):not([src*="Elvis"]) { object-fit: cover !important; object-position: center 25%; }
```
Bu düşük etkili geri alınabilir görünüm düzeltmesi, daha önce kapıda bekleyen iki PHP/tema dosyasının dağıtımı değildir. Rollback: yalnız 2026-12-02 yorumlu bu iki kuralı kaldır; önceki CSS değişmedi, geçmiş revizyon bağlantısı4860 görüldü. Kaydetmeden önce önceki tüm CSS tarayıcı değişkeninde yedeklendi.

Canlı test: ana sayfa üç haber fotoğrafı cover ve yüklü; haber merkezinde Peter cover. Gerçek ekran görüntüsünde Eno/Peter fotoğrafları alanı dolduruyor. Elvis dosya yolları arşiv kuralından hariç. Desktop1536 yatay taşma yok. Viewport390 isteği fiilen1536 döndüğünden mobil PASS verilmedi; override reset edildi. Bazı tekil sayfa alttaki lazy görüntüleri henüz yüklenmemiş, tüm resimler PASS denmedi.

BEKLEYEN: bağımsız WATCHDOG kabulü, kapsamlı mobil ve EN ana sayfa görsel kontrolü; eski aylık banner iki dosyalı aday kapısı açık. Cron/sağlayıcı işleri bu yayınla kapanmaz.
PLANLANAN tek adım: 390px gerçek viewport sağlayan mevcut ortamda TR/EN kartların fotoğraf kadrajını doğrula; önceki testleri yeniden üretme. Karşı MASTER ortak kayıt okunarak kullanıldı; ayrı oturum alımı/uyanması iddia edilmedi.
