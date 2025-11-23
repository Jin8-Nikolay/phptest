# Run every day at 24:00
0 24 * * * /usr/bin/php /path/to/project/yii cron/notifier-active-users >> /path/to/project/runtime/logs/cron.log 2>&1
