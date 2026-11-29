# WEB-DS-CODE-20261129-02
Düzenleme:29.11.2026 | 18:12 TSİ (UTC+3)
Operasyon sahibi WORK MASTER; hazırlayıcı DeepSeek. Kapsam yalnız mevcut web haber zamanlayıcısı. Kurucu bugün kodlama ve uzun işlerde DeepSeek/Gemini kullanımını istedi.

Durum:29Kasım etkin Scheduler hash'i d20ede9f243f23795f44dd0049610d643a60f46f6990c5fe1ad09cb600fc93cf ile baseline eşit. News cron exact kaydı0; monitoring1; auto_publish0. SettingsManager'ın oldies_social_openai_api_key DB kaydı0; bu bağımsız konfigürasyon engeli, anahtar isteme/kopyalama yok.
Package004 aday SHA256 dc1371106ce99861ab030e49a3614f85bc3a6b6e1a69d0c348ff01bc35edd359. PHP8.4.28 iki syntax/8izolefixture PASS geçmiş kayıt; gerçekWP/eşzamanlılık/provider/canlıPASS değil. Önceki görüşündeki “interval yalnız koşul içinde kayıtlı” eleştirisi baseline init'te zaten add_filter bulunduğu için geçersiz; bunu tekrar etme.

Tek görev: Aşağıdaki adayın eşzamanlı2WordPressisteği altında kayıp/gereksiz/mükerrer planlama riskini incele. Kanıtlanmış açık varsa en küçük haber-kapsamlı unified diff ve anlamlı test eki üret. Ayrı kalıcı altyapı, bütüncronreset, sosyal/Etsy değişikliği yok. Açıkyoksa gerekçeyi somut interleaving ile göster; sırf diff üretmek için değişiklik yapma. Transient atomik lock sayılmayacak. Lock önereceksen staleowner/release/cache ve diğer isteklerde cronoption lost-update sınırlarını açıkla; garanti iddiası yapma. Kod ve test önerisidir, çalıştırmadıysan ÇALIŞTIRILMADI de.

Korunacaklar:diğer Scheduler metotları, auto_publish0, monitoring anahtarı, mevcutevent/time/recurrence, providerçağrıları ve finallycleanup. Baseline/candidateyi baştan yazma; aynı dosyada başka yazara görev yok.
Başarı ölçütü:gerçek açık veinterleaving→darpatch→birlikte/ardışık istek ayrımı→hata/cooldown/release testleri→açık runtime sınırı. Çıktı ALINDI görevkimliği; ardından ençok6bulgu, gerekiyorsa unifieddiff+testeki ve teksonrakiadım. WATCHDOGkabulüdeğilsin. Site/hesap/cron/anahtar/ücret/kurulum yetkisi yok.
Geri dönüş:öneri uygulanmamış aday; canlı değişiklik yok. Teslim yeri buDeepSeeksohbeti; MASTERkalıcıortakkaydaalır. İlk kontrol:bu mesajın sonrasında gerçek cevap; arkaplançalışma varsayılmaz.

Mevcut adayın ilgili tam metotları:
```php
public function init(): void
    {
        add_filter('cron_schedules', [$this, 'registerCustomCronIntervals']);

        add_action(self::CRON_DAILY_POST, [$this, 'handleDailyPostExecution']);
        add_action(self::CRON_TOKEN_HEALTH, [$this, 'handleTokenHealthCheck']);
        add_action(self::CRON_CLEANUP_HOOK, [$this, 'handleDelayedMediaCleanup'], 10, 1);
        add_action(self::CRON_VIDEO_CLEANUP_HOOK, [$this, 'handleDelayedVideoCleanup'], 10, 1);
        add_action(self::CRON_VIDEO_PERIODIC_CLEANUP, [$this, 'handleVideoPeriodicCleanup']);
        add_action(self::CRON_ASYNC_VIDEO_RENDER, [$this, 'handleAsyncVideoRender'], 10, 1);

        // News Automation Cron Hook
        add_action(self::CRON_NEWS_SOURCE_CHECK, [$this, 'handleNewsSourceCheckExecution']);
        add_action(self::CRON_RETENTION_CLEANUP, [$this, 'handleRetentionCleanup']);
        add_action(self::CRON_ETSY_PRODUCT_SYNC, [$this, 'handleEtsyProductSync']);

        // News-only recovery on normal initialization; no cycle is triggered here.
        $this->ensureNewsSourceEvent();
    }

    /**
     * Registers 15-minute custom cron schedule.
     *
     * @param array<string, mixed> $schedules
     * @return array<string, mixed>
     */
    public function registerCustomCronIntervals(array $schedules): array
    {
        $schedules['oldies_5_minutes'] = [
            'interval' => 300,
            'display'  => __('Her 5 Dakikada Bir — Etsy Product Sync (Oldies Radyo)', 'oldies-radyo-social-automation'),
        ];
        $schedules['oldies_15_minutes'] = [
            'interval' => 900,
            'display'  => __('Her 15 Dakikada Bir (Oldies Radyo)', 'oldies-radyo-social-automation'),
        ];
        return $schedules;
    }

    /**
     * Sets up scheduled cron events upon plugin activation or settings update.
     */
    public function scheduleDefaultEvents(): void
    {
        // 1. Daily Token Health Check (Runs every 24 hours)
        if (!wp_next_scheduled(self::CRON_TOKEN_HEALTH)) {
            wp_schedule_event(time() + 3600, 'daily', self::CRON_TOKEN_HEALTH);
        }

        // 2. Video Temp Files Periodic Cleanup (Runs hourly)
        if (!wp_next_scheduled(self::CRON_VIDEO_PERIODIC_CLEANUP)) {
            wp_schedule_event(time() + 1800, 'hourly', self::CRON_VIDEO_PERIODIC_CLEANUP);
        }

        // 3. News Sources 15-Minute Monitoring Check
        $this->ensureNewsSourceEvent();

        // 4. Database retention cleanup (daily, lightweight)
        if (!wp_next_scheduled(self::CRON_RETENTION_CLEANUP)) {
            wp_schedule_event(time() + 2700, 'daily', self::CRON_RETENTION_CLEANUP);
        }

        // 5. Etsy Product listing detection — separate isolated pipeline.
        if ($this->etsyProductSync && !wp_next_scheduled(self::CRON_ETSY_PRODUCT_SYNC)) {
            wp_schedule_event(time() + 180, 'oldies_5_minutes', self::CRON_ETSY_PRODUCT_SYNC);
        }

        // 6. Daily Automatic Post (if enabled)
        $this->rescheduleDailyPost();
    }


    /**
     * Candidate only: recover a missing news event without rescheduling other hooks.
     * Failure cooldown bounds repeated attempts. This is not an atomic DB lock.
     * Existing events with unexpected recurrence are reported, never rewritten.
     */
    public function ensureNewsSourceEvent(): void
    {
        if (!$this->settingsManager->isNewsMonitoringEnabled()) {
            return;
        }

        $args = [];
        $cooldown = 'oldies_news_schedule_failure';
        if (wp_next_scheduled(self::CRON_NEWS_SOURCE_CHECK, $args)) {
            if (wp_get_schedule(self::CRON_NEWS_SOURCE_CHECK, $args) !== 'oldies_15_minutes'
                && !get_transient($cooldown)) {
                set_transient($cooldown, 1, 900);
                error_log('Oldies news schedule: unexpected recurrence; no change made');
            }
            return;
        }
        if (get_transient($cooldown)) {
            return;
        }

        // Works during activation/version bootstrap before init registers all intervals.
        add_filter('cron_schedules', static function (array $schedules): array {
            $schedules['oldies_15_minutes'] = [
                'interval' => 900,
                'display' => 'Her 15 Dakikada Bir (Oldies Radyo)',
            ];
            return $schedules;
        });
        set_transient($cooldown, 1, 900);
        $result = wp_schedule_event(time() + 300, 'oldies_15_minutes', self::CRON_NEWS_SOURCE_CHECK, $args, true);
        if (is_wp_error($result) || $result !== true
            || !wp_next_scheduled(self::CRON_NEWS_SOURCE_CHECK, $args)
            || wp_get_schedule(self::CRON_NEWS_SOURCE_CHECK, $args) !== 'oldies_15_minutes') {
            // Fixed string: no provider URL, error message, key or payload is logged.
            error_log('Oldies news schedule: registration failed or readback mismatch');
            return;
        }
        delete_transient($cooldown);
    }

    /**
     * Reschedules daily post based on user-selected time in Europe/Istanbul timezone.
     */
    
```
Tam aday/test gerekirse salt-okunur kaynak:
https://github.com/MetteBuyuretti/oldies-reels-worker/blob/87db3b538ddf38fc500cd92d40646d4c821c53af/work-output/website-only-20261128/package004/candidate/src/Cron/Scheduler.php
https://github.com/MetteBuyuretti/oldies-reels-worker/blob/87db3b538ddf38fc500cd92d40646d4c821c53af/work-output/website-only-20261128/package004/test-package004.php
Linke erişemiyorsan görmediğin testi okudum deme; gereklitektek kaynak parçalarınıiste.
