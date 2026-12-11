<?php
declare(strict_types=1);
namespace OldiesRadyo\SocialAutomation\Security {
    class SettingsManager { public bool $monitor = true; public function isNewsMonitoringEnabled(): bool { return $this->monitor; } }
}
namespace OldiesRadyo\SocialAutomation\Cron {
    function add_filter($hook, $cb) { $GLOBALS['filters'][$hook][]=$cb; }
    function add_action(...$args) { $GLOBALS['actions'][]=$args[0]; }
    function __($text, $domain) { return $text; }
    function wp_next_scheduled($hook, $args=[]) { if($args!==[])throw new \Exception('args'); return $GLOBALS['events'][$hook]['ts']??false; }
    function wp_get_schedule($hook, $args=[]) { return $GLOBALS['events'][$hook]['recurrence']??false; }
    function get_transient($key) { return $GLOBALS['transients'][$key]??false; }
    function set_transient($key,$value,$ttl) { $GLOBALS['transients'][$key]=$value; $GLOBALS['ttls'][$key]=$ttl; }
    function delete_transient($key) { unset($GLOBALS['transients'][$key]); }
    function is_wp_error($v) { return $v instanceof \WP_Error; }
    function error_log($message) { $GLOBALS['logs'][]=$message; }
    function wp_clear_scheduled_hook($hook) { throw new \Exception('unexpected clear'); }
    function wp_schedule_event($ts,$recurrence,$hook,$args=[],$error=false) {
        $GLOBALS['calls'][]=[$ts,$recurrence,$hook,$args,$error];
        $s=[]; foreach($GLOBALS['filters']['cron_schedules']??[] as $cb)$s=$cb($s);
        if(($s[$recurrence]['interval']??null)!==900)throw new \Exception('interval unavailable');
        if($args!==[] || !$error)throw new \Exception('schedule signature');
        if($GLOBALS['mode']==='false')return false;
        if($GLOBALS['mode']==='error')return new \WP_Error();
        if($GLOBALS['mode']!=='readback')$GLOBALS['events'][$hook]=['ts'=>$ts,'recurrence'=>$recurrence];
        return true;
    }
}
namespace {
    class WP_Error {}
    define('ABSPATH',__DIR__);
    require __DIR__.'/Scheduler-package004.php';
    use OldiesRadyo\SocialAutomation\Cron\Scheduler;
    use OldiesRadyo\SocialAutomation\Security\SettingsManager;
    class Fixture extends Scheduler { public function rescheduleDailyPost(): void { $GLOBALS['daily_calls']++; } }
    function check($ok,$msg) { if(!$ok)throw new \Exception($msg); }
    function fixture($mode='success',$monitor=true) {
        foreach(['events','transients','ttls','filters','actions','calls','logs'] as $key)$GLOBALS[$key]=[];
        $GLOBALS['mode']=$mode; $GLOBALS['daily_calls']=0;
        $r=new \ReflectionClass(Fixture::class); $s=$r->newInstanceWithoutConstructor();
        $p=new \ReflectionProperty(Scheduler::class,'settingsManager'); $settings=new SettingsManager(); $settings->monitor=$monitor; $p->setValue($s,$settings);
        $p=new \ReflectionProperty(Scheduler::class,'etsyProductSync'); $p->setValue($s,null);
        return $s;
    }
    $hook=Scheduler::CRON_NEWS_SOURCE_CHECK;
    $s=fixture(); $before=time(); $s->init();
    check(count($GLOBALS['calls'])===1,'normal init missing event');
    check($GLOBALS['calls'][0][2]===$hook && $GLOBALS['daily_calls']===0,'news only');
    check($GLOBALS['calls'][0][0]>=$before+300 && $GLOBALS['calls'][0][0]<=time()+300,'timestamp');
    check(!$GLOBALS['transients'],'success cooldown removed');
    $s->ensureNewsSourceEvent(); check(count($GLOBALS['calls'])===1,'duplicate call');
    echo "PASS normal init / news only / timestamp / repeat idempotence\n";
    $s=fixture(); $GLOBALS['events'][$hook]=['ts'=>123,'recurrence'=>'oldies_15_minutes']; $s->init();
    check(!$GLOBALS['calls'] && $GLOBALS['events'][$hook]['ts']===123,'existing changed');
    echo "PASS existing event preserved\n";
    foreach(['false','error','readback'] as $mode) {
        $s=fixture($mode); $s->init(); $s->ensureNewsSourceEvent();
        check(count($GLOBALS['calls'])===1 && count($GLOBALS['logs'])===1,'failure not bounded');
        check(($GLOBALS['ttls']['oldies_news_schedule_failure']??0)===900,'cooldown');
        check($GLOBALS['logs'][0]==='Oldies news schedule: registration failed or readback mismatch','redaction');
        echo "PASS $mode / fixed diagnostic / bounded attempt\n";
    }
    $s=fixture(); $GLOBALS['events'][$hook]=['ts'=>123,'recurrence'=>'hourly']; $s->init(); $s->ensureNewsSourceEvent();
    check(!$GLOBALS['calls'] && count($GLOBALS['logs'])===1 && $GLOBALS['events'][$hook]['recurrence']==='hourly','unexpected recurrence changed');
    echo "PASS unexpected recurrence reported and preserved\n";
    $s=fixture('success',false); $s->init();
    check(!$GLOBALS['calls'] && !$GLOBALS['transients'] && !$GLOBALS['logs'],'monitoring disabled mutation');
    echo "PASS monitoring disabled\n";
    $s=fixture();
    foreach([Scheduler::CRON_TOKEN_HEALTH,Scheduler::CRON_VIDEO_PERIODIC_CLEANUP,Scheduler::CRON_RETENTION_CLEANUP] as $h)$GLOBALS['events'][$h]=['ts'=>111,'recurrence'=>'daily'];
    $other=$GLOBALS['events']; $s->scheduleDefaultEvents();
    check(count($GLOBALS['calls'])===1 && $GLOBALS['calls'][0][2]===$hook,'bootstrap non-news schedule mutation');
    foreach($other as $h=>$event)check($GLOBALS['events'][$h]===$event,'non-news event changed');
    echo "PASS pre-init bootstrap / news-only recurrence / other events preserved\n";
    echo "ALL 8 SCENARIOS PASS; isolated stubs only, no WordPress integration or provider calls\n";
}
