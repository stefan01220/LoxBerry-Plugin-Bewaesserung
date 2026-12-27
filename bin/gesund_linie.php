<?php
/* Angaben fuer den Healthcheck (bin/healthcheck, gesund.php). */
return array(
    'name' => 'Bewässerung vorausschauend',
    'bibliothek' => 'html/bw_lib.php',
    'lage' => 'bw_gesund_lage',
    'vorher' => function () { bw_nur_lesen(true); },
    'takt' => array('cron.01min'),
    'konfig' => array('bewaesserung.json' => '.backup.json', 'zonen.json' => '.backup.zonen.json',
        'quellen_zuordnung.json' => '.backup.quellen_zuordnung.json'),
);
