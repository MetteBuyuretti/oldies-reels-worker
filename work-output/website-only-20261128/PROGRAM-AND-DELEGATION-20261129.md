# Web sitesi — ana liste ve görev dağılımı
**29.11.2026 | 18:16 TSİ (UTC+3)**  
Operasyon sahibi: WORK MASTER/root. Dayanak: kurucunun bugün “en başta verdiğim çalışma listesini unutma, programı ona göre kur; görev dağılımı yap; kodlama ve uzun işlerde DeepSeek ve Gemini kullan” talimatı.

## İlk iş listesinin kapsamı korunur
İlk iki günlük plandaki altı iş paketi aşağıda tek kabul listesinde tutulur. Kayıt sayısını gün sayısı kabul eden önceki3–4hafta tahmini geçersizdir. Hedef toplam4–5gün, kalan30Kasım–2Aralık. Hedefin gerçekleşmesi teslim/uygulama ve açık bağımlılıklara bağlı; tamamlanmış iş veya süre garantisi değildir.
Her alt kalemin durumu doğrulanmış eksik / önceden düzeltildi / eski-yanlış alarm / ek kontrol gerekiyor olarak ayrılacak; eski arşiv iptal edilmeyecek.

| Kimlik | İlk listedeki iş ve korunacak alt kontroller | Hazırlık sorumlusu | Uygulama / kapanış | Kabul ölçütü |
|---|---|---|---|---|
|WEB01|Haber üretimi ve TR/EN zinciri; cron, kaynaklar, sağlayıcı, taslak/yayın ayrımı, mükerrerlik|DeepSeek kod/teknik aday; Gemini kaynak/editoryal uzun metin|MASTER; kritik işte bağımsız WATCHDOG ayrı|Gerçek doğru TR/EN sonuç, yayın ayarları korunur; sonraki doğal koşu ayrıca|
|WEB02|SEO/indeks/erişim:gerçek404/kırıklink,429,robots,noindex,sitemap,hreflang/canonical,title/meta,OG,ArticleJSON-LD,ENfeaturedimage,orphan/içbağlantı|DeepSeek kanıtlı kusur için dar kod; Gemini URL/kanıt sınıflaması|MASTER canlı örneklem ve dar uygulama|Önemli URL engeli/kusuru düzelmiş; meşruistisnalar korunmuş; Google dış beklemesi ayrı|
|WEB03|TR/EN dil bağı,tam metin,TRsızıntıları;59kayıt ve “kısaEN” iddiası|Gemini Pro,5–10kaynaklı çift/paket|MASTER anlam/kaynak/bağ/çıktı kontrolü|Her gerçek eksik karşılık tamam; mevcut doğru çiftler tekrar çevrilmez|
|WEB04|Haber kartı,aylıkTR/ENbanner,BuAy/GeçmişAylar,doğru fotoğraf/kadraj ve mobil|Gemini Pro güncel tema kaynağı üzerinde dar kod/diff|MASTER390px+masaüstü uygulama/doğrulama|Onaylı tasarım diliyle okunur sonuç,taşma/kırpma yok; bütün tema yeniden tasarlanmaz|
|WEB05|Mevcut haber/hizmet metinleri,kaynaklar,görseller,ilgili bağlantılar|Gemini Pro uzun editoryal ve yabancı kaynak işi|MASTER son kontrol ve mevcut yayın yetkisi|Gerçek kaynak desteği ve eksiksiz metin;Hizmetler/Servicesadları izinsiz değişmez|
|WEB06|Gerçek kullanım ve kapanış:anaTR/ENsayfalar,dilgeçişi,mobil,canlıdinle/oynatıcı/linkler,SEOsonörneklem,doğalkoşu|MASTER; gerektiğinde DeepSeek son kod görüşü|MASTER; gerekli bağımsız WATCHDOG kabulü ayrı|Teknik,gerçekkullanım,süreklilik ayrı kanıt; hiçbir açık iş sessizce kapanmaz|

## Görev sınırları ve çakışma önleme
DeepSeek:uzun teknik akıl yürütme,kod ve anlamlı test adayı. Gemini Pro:uzun kaynaklı içerik/çeviri,mevcuttema için görünüm kodu. Aynı kaynak dosyada aynı anda iki yazar yok. Birinin hazırladığı aynı işi diğerine baştan yaptırma.
MASTER:kaynak/version/hash/yedek,veriyi hazırlama,teslim alma,gerçek test,uygulama ve kapanış. Taslak/yayın/canlı kabul ayrımı korunur.
WATCHDOG:bağımsız kontrol;DeepSeek/Gemini sonucu kendiliğinden WATCHDOGkabulü değildir. Work2aynıbitmişPHPtestlerini tekrar yapmayacak;yalnız kanıtlı kapasite ve açık dar iş varsa.
Önce Gemini Pro kimlik/üyelik doğrulanır; yanlış/eski hesapta görev gönderilmez. Yerel komut gereken sonraki işlerde mevcut yeni yerel bağlantılar önceliklidir; sınırlıRemoteDesktopkotası varsayılan yol değildir.

## Şimdi gerçekten iletilen paketler
29Kasım tarayıcı kontrolü kurucudan geri alındı. Mevcut Gemini hesabının menüsünde MetteBuyuretti ve AIPro açıkça doğrulandı. İki görev mevcut ilgili sohbetlere fiilen gönderildi; yanıt üretimi görüldü, nihai teslim henüz bu kayıt anında okunmadı.
- WEB-DS-CODE-20261129-02:Package004'ün eşzamanlı WordPressisteklerinde haber planlama davranışı; kanıtlı kusur varsa en küçükdiff ve anlamlıtesteki. Tam ilgili metotlar ve iki sabitcommitkaynaklinki sağlandı. Mevcut8fixtureyenidenyaptırılmıyor. [DeepSeek](https://chat.deepseek.com/a/chat/s/0de7a4f0-13a0-43ac-a08e-11b833bb6000)
- WEB-GEM-TRIAGE-20261129-03:12hizmet/navigasyon+1quizkaydı için gerçekENkarşılık/eskirota/eksik ayrımı; kaynaklı13satır ve sonraki5gerçekeksik. [Gemini Pro](https://gemini.google.com/u/2/app/6718abb7294f320f?pageId=none)
Bu iletimler canlıWordPressdeğişikliği değildir. Görevhazırlama/iletim/ALINDI/teslim/uygulama/kabul ayrı kaydedilir. Yanıt üretimi geceboyusürekli çalışma varsayımı değildir.

## Sıradaki kodlama ve uzun iş paketleri
- Gemini WEB-GEM-VISUAL:haber kartı/aylıkbanner+mobil için güncel4tema dosyası ve önce/sonraörnekleri verilince başlayacak. Girdi gelmeden varsayımsal “uygulanabilir” kod yok. DeepSeek bu tema dosyalarına eşzamanlı yazar olmayacak.
- Gemini WEB-GEM-EN:triage sonrası kaynakları doğrulanan5–10gerçekeksik; zaten tam ilk10çift yeniden üretilmez. Arşiv haberlerindeki tarih/sağlık/vefat iddiaları yabancı kaynakla doğrulanır.
- DeepSeek WEB-DS-SEO:yalnız kanıtlıschema/rota/erişim kusurunun güncelkaynağı verilince tekdarpatch; eski17exact301/9RSS/headv0.1.2onarımı tekrarlanmaz.

## Kalan günlerin programı
| Gün | MASTER'ın kapanış hedefi | Hazırlık akışı |
|---|---|---|
|30Kasım /Gün3|Haber engelleri ve ana sayfa/dil/oynatıcı kusurları; ilk teslimlerin uygulanması|DeepSeek haber kodu;Gemini13kayıt teslimi ve ilk gerçekENpaketi|
|1Aralık /Gün4|Dil,kopya,rota ve kart/banner/mobil düzeltmeleri|Gemini kaynaklıEN+tema diff;DeepSeek gerektiği kadar SEO kodu|
|2Aralık /Gün5|Kalan editoryal/SEO işleri,gerçekkullanım ve doğal haber koşusu,kapanış|Hazır teslimleri tamamla;sonuçları teklistede doğrula|

Mevcut iki günlük blok/kota koruma ilkesi ve diğer projelere rezerv korunur; yeni kota veya ücret varsayımı yok. Bu program yeni otomasyon oluşturmaz; bugünkü kullanıcı isteğiyle görev dağılımı ve iki mevcut dışsohbetgönderimi yapıldı. Karşısohbetlere sürekli otomatik uyanma yeteneği kanıtlanmış değil.

## Engeller, sahipler ve sonraki kontrol
- Haber APIanahtarı:kurucu ilgiliWPalanına güvenli giriş;MASTERsırgöstermeyenconfigdoğrulaması. Anahtar sohbette istenmez; bu bekleme bağımsızdil/görselişini durdurmaz.
- Entegrasyon/eşzamanlılık/kritikcanlıkapı:MASTERgünceladaydan gerçektest ve geri dönüşü yönetir; bağımsızincelemenin gerçek alımı ayrıca gerekir.
- Gemini görselkodgirdileri:MASTER4günceltema dosyasını birdefa toplar; eski/varsayımsaldosyayı güncel diye vermez.
- Kontrol:bu aktif oturumda ilk iki yanıtın alınması; kalan bağımlı paketler sonraki dar bloğun ilk işi. Genel “çalışılıyor” yerine görevID,teslim ve tekeksikadım yazılır.

## Durum
GERÇEKLEŞEN:ilkaltıişkorundu,program/görevmatrisihazır,iki gerçek dışgönderim.
BEKLEYEN:nihaiteslim veMASTERkabulü,APIgirişi,temadosyasıgirdileri,gerçekuygulama/bağımsızkabul.
PLANLANAN:kalanpaketler ve30Kasım–2Aralıkkapanışhedefleri.

## Güncel teslim/kontrol eki — 29.11.2026 | 18:20 TSİ
GERÇEKLEŞEN:İki operatör ALINDI ve nihai ilk teslim verdi. DeepSeek'in ilk gerekçesi resmi wp_schedule_event kaynağına aykırıydı; MASTER geri gönderdi, DeepSeek iddiasını ve diffini geri çekti. Yorumdan ibaret test iskeleti gerçektest sayılmadı; hiçbir yeni kod uygulanmadı. Kalan eşzamanlılık sınırı için gerçekWPentegrasyon kanıtı gerekiyor.
Gemini12TR/5ENsayfaya doğrudan erişemedi;MASTER224/2753/EN1714görünürmetinlerini tarayıcıdan sağlayınca üçsayfa karşılaştırmasını teslim etti. Liste/şablon farkı var;buüçsayfa üzerinden bütün13kayıt için kabul verilmedi. Diğer11TRkaynak girdisi sonraki paket.
MASTER native Polylang readback:EN1714 zaten **TR630** ile bağlıdır.224/2753'e EN1714 taşınmayacak. Gemini'nin “aktif/eski” etiketi yalnız bu üç metinden kesinrota kararı sayılmadı. Gerçekilk listekorundu; yanlışçiftkurmakvegereksizyenidençeviri engellendi.
BEKLEYEN:Geminigörselkod için4günceltemadosyası;dil/hizmet devamı için diğer11TRgörünürmetni;haber konfigürasyonu ve entegrasyon/bağımsızkabul.
Kanıt:[Gerçek alımlar,teslimler,MASTERdüzeltmesi](dispatch/RECEIPTS-20261129.json).
