#!/bin/bash
source /etc/profile
path=/local/project_path
if [ 'x' == 'x'"$1" ];
then
    echo '参数错误,程序退出'
    exit;
fi
command=php
$command $path/think  queue:work  --daemon --queue $1 >> /var/log/queue_job.log
