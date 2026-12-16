# Dükkan denetimi ve yayın durumu
**16.12.2026 | 12:35 TSİ — WORK WATCHDOG**
Kurucu 15Aralık paketini değerlendirmeyi ve uygunsa yayımlamayı istedi.

## GERÇEKLEŞEN
Library Oldies_Dukkan_WP_Son_Tur_Paketi_20261215.zip güncel sürümü alındı. İçindeki dar yedek manifestindeki15 dosyanın SHA256 kontrolü PASS. TR5421/EN5422 draft içerikleri native WordPress API'den okundu; mobil375/390 önizlemeler iki dilde tarayıcıda görsel olarak kontrol edildi. Üç ürün, büyük kırpılmayan fotoğraflar ve sade mobil başlık uygun bulundu.
Önizleme içeriği canlıya doğrudan kopyalanmaya uygun değildi: CSS draft ID'lerine bağlıydı, yayımlanmadı bandı vardı ve dil seçici scripti özel preview adreslerine gidiyordu.
Bu işaretler temizlendi; CSS1390/1717'ye uyarlandı. Script kaldırılarak mevcut native dil geçişi korundu. Yeni taslaklar yayımlanmadı/çoğaltılmadı.
Native WordPress pages-update ile1390(TR) ve1717(EN) mevcut publish sayfaların content alanları kaydedildi; API dönüşü content korundu, stripping uyarısı yok.

## CANLIDA / İNGİLİZCE
https://oldiesradyo.com/en/shop/
Tarayıcıda gerçek live render doğrulandı:
- #oldies-shop-live görünür,3 ürün.
-3 görsel complete/naturalWidth>0, object-fit:contain; açıklayıcı ALT.
- Etsy hedefleri4525643026,4582791127,4609353877.
- TR/EN linkleri gerçek1390/1717 permalinki; preview=true linki0.
- Masaüstü screenshot görsel kontrol: tam tişört, kupa ve battaniye,3 sütun, korunmuş renk/tipografi.
Etsy landing kabulü15Aralık paketindeki6click auditine dayanıyor; bu oturumda yeni Etsy stok/fiyat/satıcı oturumu testi yapılmadı.

## BEKLEYEN / TÜRKÇE
https://oldiesradyo.com/oldies-dukkan/
Türkçe1390 post_content yeni tasarımı içeriyor, fakat page-oldies-dukkan.php bu içeriği basmadığından live eski6ürün vitrini gösteriyor. Gerçek live DOM'da #oldies-shop-live yok; productCount6. Yeni Türkçe tasarım CANLIDA sayılmıyor.
Tema düzenleyiciden dosya okundu. Hazırlanan dar değişiklik: yalnız1390 ve onaylı id="oldies-shop-live" marker'ı varsa get_header→the_content→get_footer yolunu kullanmak, aksi durumda eski şablonu aynen korumak. Diğer sayfa/tema işlevlerine dokunmuyor.
**Otomatik onay incelemesi tema PHP düzenleme eylemini reddetti:** sayfa yayını onayının canlı tema PHP değişikliğini özel olarak yetkilendirmediği gerekçesi. Bu ret aşılmadı. Sonraki UI okumada dosya hâlâ özgün başlangıçla aynı; PHP değişikliği kaydedilmedi.
Kurucudan bu tek tema dosyasındaki dar yayın yönlendirmesi için açık onay gerekiyor. Onaydan sonra1390 canlı içerik, mobil menü/görünüm, dil geçişi ve mevcut geri dönüş doğrulanmalı.

## Diğer sınırlar
GA4 click receipt mülk izni yokluğundan açık; Share&Save satıcı girişi/etkinliği doğrulanmadı. Bunlar ticari ölçüm eksikleridir, tasarımın doğrulanmış görünümünü geçersiz kılmaz.
Bu yayın otomatik Etsy katalog senkronizasyonu kurmadı. Satış/ziyaret artışı kanıtı yok.
Yedek: Library libfile_df63a631b028819190227af865d94037 içindeki Oldies_Dukkan_Yayin_Oncesi_Yedek_20261215.zip. İlk içerik değerleri TR boş, EN eski Gutenberg tanıtımı; orijinal tema PHP yedekte. Geri dönüşte yalnız ilgili2content alanı ve gerektiğinde tek PHP dosyası kapsamı.
Genel sonuç: İngilizce yayın PASS; Türkçe içerik hazır, canlı tema yönlendirmesi ONAY BEKLİYOR; genel iş kapanmadı.