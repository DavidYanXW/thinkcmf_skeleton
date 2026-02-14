<?php
namespace common\util;

class RedisUtil{
 
    private static $redis;
    
    public static function getRedis(){
        if(self::$redis && self::$redis->ping()){
            return self::$redis;
        }
        
        $redis = new \Redis();
        // $redis->connect('127.0.0.1', 6739);
        $redis->connect('122.51.209.235', 26739);
        $redis->auth('57inZ5XbcCxX6cyr');
        $redis->select(3);
        self::$redis = $redis;
        return $redis;
    }
}