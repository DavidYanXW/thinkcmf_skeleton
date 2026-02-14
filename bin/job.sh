#!/bin/bash
source /etc/profile
path=/local/project_path
if [ 'x' == 'x'"$1" ];
then
    echo '参数错误,程序退出'
    exit;
fi
php $path/think $1 $2>> /var/log/job.log
