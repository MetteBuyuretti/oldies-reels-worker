# Haber cron kurtarma adayı — Paket 004
29 Kasım 2026 | 12:37 TSİ (UTC+3)
Sorumlu: WORK MASTER/root. Durum: TEST EDİLDİ (yalnız izole aday); CANLIDA değil.

## GERÇEKLEŞEN
Kayıtlı package002 Scheduler üzerine tek birleşik aday hazırlandı: önceki sır içermeyen catch tanısı korundu; normal init sonunda ve eski bootstrap haber dalında ortak ensureNewsSourceEvent kullanıldı. İzleme kapalıysa kayıt oluşturmaz. Mevcut haber event'ine dokunmaz; beklenmeyen recurrence için sabit tanı verir. Eksik event yalnız oldies_15_minutes=900 ve boş args ile planlanır; dönüş, timestamp varlığı ve recurrence tekrar okunur. Başarısızlıkta 900 saniyelik transient beklemesi yeni isteklerde kör tekrarı sınırlar. Diğer schedule metotları ve yayın ayarları değiştirilmedi.

PHP 8.4.28 mevcut geçici runtime'da -n ile çalıştırıldı. İki sözdizimi kontrolü ve sekiz senaryo PASS: normal init+yalnız haber+gelecek timestamp+ardışık mükerrersizlik; mevcut event; false; WP_Error; başarılı dönüşe rağmen eksik readback; yanlış mevcut recurrence; monitoring kapalı; init öncesi bootstrap/diğer event koruması.
Önceki altı test sırf tekrar için çalıştırılmadı. Yeni harness yalnız yeni planlama akışını kapsar; eski catch testi bu birleşik dosyada yeniden çalıştırılmadı.
İlk iç içe PowerShell komutunda dış shell değişkenleri genişlettiği için PHP başlamadı; test sonucu sayılmadı. Kaydedilmiş .ps1 runner ile düzeltildi ve süreç tamamlandı.

Kaynak: PR48 head 41964c80d7afc39035f39259dd871c42986a2e2d; kayıtlı baseline blob 39b72b30950c6ae040860fcbeb2fb3a6ed0923f8. Canlı kaynağın bugünkü hash'i doğrulanamadı. WordPress connector dosya/cron okuması sağlamadı; Browser aracı Unknown tool döndürdü. SSH/offline erişim kör tekrarı yapılmadı; alternatif hesap/izin açılmadı.
Aday SHA256: dc1371106ce99861ab030e49a3614f85bc3a6b6e1a69d0c348ff01bc35edd359
Test SHA256: bddb5c20dc9ba4b4457dd40b063f7166bce3d1eb35dfbe2e166b3c1d22479ef9

## BEKLEYEN
- İlk eksik canlı kanıt: aktif Scheduler hash'i ile adayın dayanağını eşleştir; mevcut sağlayıcının sır göstermeyen sağlık kaydını al. Provider çağrısı/API tüketimi bu pakette yok.
- Transient atomik lock değildir. Eşzamanlı isteklerde tam mükerrersizlik ve gerçek WordPress filtre/API davranışı entegrasyonda kanıtlanmalı. Sekiz senaryo WP stub'larıdır; canlı veya süreklilik kabulü değildir.
- Bağımsız WATCHDOG, mevcut yedek/staging ve kritik canlı onay sınırları korunur. PR48 deploy edilebilir plugin paketi sayılmaz.
- Gerçek ziyaretçi sonucu: bu pakette canlı değişiklik yok; haber akışı onarılmış veya yeni çıktı üretmiş sayılmadı. 28 Kasım haber event ABSENT kanıtı tekrar ölçülmedi.
- TR/EN ve görsel işler bu tek haber paketi içinde açılmadı. İlk on tam çift ve önceki EN1937/5199 düzeltmeleri korunuyor.

## PLANLANAN
Sonraki tek adım: yetkili kaynak okuması yeniden kullanılabilir olduğunda aktif Scheduler hash'i ve sağlayıcının redakte sağlık kanıtını aynı dar haber paketinde al; eşleşme olmadan aday merge/deploy/cron onarımı yapma. Erişim engeli değişmeden tekrar denenmez.
