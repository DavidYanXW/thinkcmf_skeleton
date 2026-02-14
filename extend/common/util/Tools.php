<?php

namespace common\util;


class Tools
{
    /**
     * 获取预览二维码
     */
    public static function getPreviewCode($code = '')
    {
        return url('index/qrcode/index', ['code' => $code]);

    }

    public static function getTime()
    {
        return date('Y-m-d H:i:s');
    }

    public static function getDate()
    {
        return date('Y-m-d');
    }

    /**
     * 日期转换时间戳
     *
     */
    public static function date2time($str)
    {
        return !$str ?: strtotime($str);
    }

    /**
     * 时间戳转换指定格式的日期
     *
     */
    public static function time2date($time, $format = 'Y-m-d')
    {
        return !$time ? '' : date($format, $time);
    }

    /**
     * 格式化手机号
     * type  1 隐藏中间4位  2 获取手机尾号(后4位)
     */
    public static function formatMobile($mobile, $type = 1)
    {
        if ($mobile) {
            switch ($type) {
                case 1:
                    $ret = substr($mobile, 0, 3) . '****' . substr($mobile, -4);
                    break;
                case 2:
                    $ret = substr($mobile, -4);
                    break;

                default:
                    $ret = '';
                    break;
            }
            return $ret;
        }
        return '';
    }

    /**
     * 上传工具函数
     *
     */
    public static function upload($file, $basePath = '', $type = 1, $s = 1)
    {
        $size = 10485760; // 1024 * 1024 * 10; 10m
        $path = 'upload';
        $basePath && $path .= DS . $basePath;
        if ($type == 1) {
            $info = $file->validate([
                'size' => $size,
                'ext' => 'jpg,jpeg,png,gif'
            ])->rule('md5')
                ->move(ROOT_PATH . 'public' . DS . $path);
        } elseif ($type == 3) {
            $info = $file->validate([
                'size' => 10 * 1024 * 1024,
                'ext' => 'xls,xlsx,pdf',
            ])->move(ROOT_PATH . 'public' . DS . $path);
        } else {
            $info = $file->validate([
                'size' => 20 * 1024 * 1024,
                'ext' => 'avi,mov,rmvb,rm,flv,mp4,3gp',
            ])->move(ROOT_PATH . 'public' . DS . $path);
        }

        if ($info) {
            $url = DS . $path . DS . $info->getSaveName();
            $url = str_replace("\\", "/", $url);
            return [
                $url,
                $s == 1 ? '成功' : $info->getInfo()['name'],
            ];
        } else {
            return [
                false,
                $file->getError()
            ];
        }
    }

    /**
     * 获取字符串分割以后最后一个字符
     * @param $str
     * @param $split
     * @return mixed|string
     */
    public static function getSplitLastStr($str, $split = '-')
    {
        $strs = explode(MemberUtil::sepStr(), $str);
        return trim($strs[count($strs) - 1]);
    }

    /**
     * 方法描述：字符截取 支持UTF8/GBK
     * @param $string
     * @param int $length
     * @param string $dot
     * @param string $charset
     * @return mixed|string
     * 注意：
     */
    public static function str_cut($string, $length = 120, $dot = '...', $charset = 'UTF-8')
    {
        if (empty($length)) {
            $length = 120;
        }

        $str = strip_tags($string);
        $stringLenght = mb_strlen($str);
        if($stringLenght < $length){
            return $string;
        }
        return mb_substr($str, 0, $length, $charset) . $dot;
    }


}