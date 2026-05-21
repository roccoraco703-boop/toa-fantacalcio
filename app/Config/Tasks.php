<?php

namespace Config;

use CodeIgniter\Tasks\Config\Tasks as BaseTasks;

class Tasks extends BaseTasks
{
    public function init()
    {
        $this->task('cleanup')->command('backup:cleanup')->daily('02:00');
        $this->task('backup')->command('backup:run all')->daily('03:00');
        $this->task('cache_refresh')->command('cache:refresh')->hourly();
        $this->task('queue_work')->command('queue:work')->everyMinute();
    }
}
