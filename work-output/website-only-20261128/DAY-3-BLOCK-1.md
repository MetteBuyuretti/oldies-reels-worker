# WEB — 3. gün, ek çalışma bloğu
30 Kasım 2026 | 04:26 TSİ (UTC+3)
Sorumlu: WORK MASTER/root. Kapsam: mevcut altı paketli programın WEB04 haber kartları bölümü. Genel web işi kapanmadı.

## GERÇEKLEŞEN — HAZIRLANIYOR
- Kurucu onaylı V3.0 anayasa ve son ortak durum esas alındı; 29 Kasım iki blok kaydından sonra kurucunun ek çalışma isteğiyle devam edildi. 4–5 günlük toplam hedef ve altı paketlik ilk liste korunuyor.
- Kurulu 7.3.7.1 temanın dört kaynağı tema düzenleyicisinden salt okunur alındı; kaydet düğmesine basılmadı. Baseline dosyaları ve SHA256/byte kimlikleri verification.json'da. Şablonun gerçek haber renderer'ı olduğu önceki eşleme korunuyor; TR630/EN1714 çiftine dokunulmadı.
- Doğru Mette Buyuretti AI Pro hesap menüsü görev gönderilmeden doğrulandı. Gemini WEB-GEM-VISUAL-20261130-01 görevini aldı ve PHP/CSS teslim etti. MASTER önceki ortak a>div padding ve image height kurallarını inceledi; figure medya kapsayıcısı, yalnız haber arşivi CSS kapsamı, 4:3 çerçeve, portrede keskin contain ve aynı resimden karartılmış bulanık katman hazırlandı. EN sabit cover yerine mevcut TR ölçütüyle aynı metadata oran kuralına geçti. Genel sorgu/sıra/kategori/dil, mevcut aylık/günlük ayrımı ve metinler korunuyor.
- MASTER, dekoratif katmanı boş ALT ve aria-hidden img yaptı; inline CSS URL kullanımını kaldırdı ve focal değerlerini sınırladı. İki farklı Elvis dosyası açıkça korundu. DeepSeek incelemesi ardından koruma opsiyonel filtrelerden sonra da sabitlendi.
- Altı gerçek haberden önizleme HTML'i oluşturuldu: iki farklı Elvis, Ağustos/Eylül aylık kapağı, Brian Eno ve Peter Gabriel. Mevcut tam stil dosyası ve aday CSS içerir. Builder çalıştı:6kart/6anlamlıgörsel/4dekoratifkatman. Görseller internet adreslerinden gelir; içerik/başlık/görsel üretimi yapılmadı.

## Görev devri ve inceleme
Gemini: https://gemini.google.com/u/2/app/6718abb7294f320f?pageId=none — WEB-GEM-VISUAL-20261130-01, gönderim04:16TSİ; ALINDI ve teslim görüldü.
DeepSeek: https://chat.deepseek.com/a/chat/s/41ebfc19-7f19-40e7-9fef-92c12491c771 — WEB-DS-VISUAL-20261130-01, gönderim04:22TSİ; ALINDI ve final statik inceleme görüldü. Bu kişi/oturum WORK WATCHDOG değildir.

DeepSeek'in nihai teslimi:

> ALINDI — WEB-DS-VISUAL-20261130-01
> 
> Statik inceleme yapıldı; PHP/browser/render çalıştırma veya canlı test yok. Blocker yok. Staging ve 390px render pending; bu yanıt operasyonel pass değildir.
> 
> Bulgular, önem sırasıyla:
> 
> Orta — Elvis “no crop” garantisi filtre sonrası kesin değil. Basename kontrolü iki Elvis asset’ini contain yapıyor, ancak sonrasında oldies_news_card_media_config filtresi mode=cover döndürürse crop tekrar mümkün. Filtre kaydı yoksa etkisiz; varsa gereksinim ihlal edilir. Düzeltme: filtre sonrası Elvis basename’leri için mode=contain, focal=center center tekrar sabitlenmeli.
> 
> Orta/Düşük — TR image_mode sözleşmesi statik olarak doğrulanamıyor. TR tarafı oldies_latest_news_items() çıktısına güveniyor; bu helper image_mode döndürmüyorsa tüm TR kartları varsayılan contain/blurfill olur. Bu, mevcut cover davranışını geniş ölçüde değiştirebilir; helper çıktısı ayrıca doğrulanmalı.
> 
> Düşük — Focal regex bazı geçerli object-position değerlerini reddediyor. top, bottom, left, right gibi tek anahtar kelimeler regex’te yok; filtre bunları döndürürse sessizce fallback’e düşer. Blocker değil; regex’e tek anahtar kelime alternatifleri eklenebilir.
> 
> Düşük — Blurfill aynı full-size asset’i iki kez yüklüyor. Arka plan ve ön plan aynı src; srcset/sizes yok. Görsel doğruluk açısından sorun değil, mobilde decode/payload maliyeti olabilir. Blocker değil.
> 
> Ek statik not: Yeni CSS selector’ları eski .news-card img { height:240px/220px } kuralından daha spesifik görünüyor; aspect-ratio:4/3 ve height:100% override’ı statik olarak engellenmiş değil.

MASTER değerlendirmesi: (1) Elvis filtre sonrası koruması somut iyileştirme olarak uygulandı. (2) TR image_mode alanı güncel functions.php oldies_latest_news_items kaynağında mevcut; önerilen eksiklik bu kaynakta görülmüyor. (3) Focal girdileri kasıtlı dar allowlist; desteklenen iki bileşenli biçimler yeterli, kapsam genişletilmedi. (4) Aynı src iki imgde kullanılıyor; iki ağ transferi yapıldığı ölçülmedi ve iddia edilmiyor. Decode/görsel yükü stagingde değerlendirilecek.

## Doğrulamanın sınırı — BEKLEYEN
Statik altı kontrol olumlu: EN query seçenekleri, TR helper çağrısı, iki Elvis kimliği, dekoratif erişilebilirlik, sayfa kapsamlı CSS ve4:3 kuralı. Bunlar PHP yürütmesi ya da görsel kabul değildir.
Bu oturumda PHP çalıştırıcısı yok; mevcut Chromium başlatıcısının gerçek ikilisi yok. Başka görevlerde geçmişte alınmış PHP PASS bu adaya aktarılmadı. Önizlemenin data URL ile açılması tarayıcı URL protokol güvenlik kuralıyla reddedildi; bu engel aşılmadı. HTML dosyası mevcut fakat390px/masaüstü render testi yapılmadı. WordPress staging, ana sayfa regresyon, bağımsız WATCHDOG, kurucu görsel/canlı kabul ve canlı uygulama bekliyor. Canlı tema/ayar/içerik/cron değişikliği0; yeni ücret/abonelik/otomasyon0. OPERASYONEL PASS yok.

## PLANLANAN / ilk eksik adım
1. MASTER: bu kaydedilmiş adayla izinli staging ortamında PHP lint/render +390px/masaüstü kontrol; ikinci kez kaynak toplama veya yeniden kod üretme yapma. Kontrol zamanı: bir sonraki yetkili web çalışma bloğunun başı. Risk: mevcut global CSS ve resim yükü; rollback: aday kurulmamış, kurulumda pinli baseline'a tam dönüş.
2. MASTER: aylık bannerı ayrı aşamada gerçek içerik ay/yılı ve TR/EN Bu Ay/Geçmiş Aylar seçimine göre tamamla; bu kart paketi bannerı bitirmiş sayılmaz.
3. WORK WATCHDOG bağımsız alım/kabul bekliyor; teknik DeepSeek incelemesi onun yerine geçmez. Kurucuya görsel onay ancak doğrulanmış staging sunumuyla yöneltilecek.
4. WEB01 anahtar/gerçek cron-konkurensi ve diğer WEB02/03/05/06 maddeleri açık; önceki testler/tamamlanmış çeviriler tekrarlanmayacak.

Dosyalar: day3/visual/candidate/page-muzik-haberleri.php, candidate/news-cards.css, preview.html, build-preview.py, live-cards.json, verification.json ve baseline/.
