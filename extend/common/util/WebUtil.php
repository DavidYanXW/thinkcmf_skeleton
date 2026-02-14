<?php

namespace common\util;

class ResultEntity
{
    public $code;
    public $msg;
}

class WebUtil
{


    /**
     * 正常成功
     *
     * @var integer
     */
    const SUCCESS_CODE = 1;

    const ERROR_CODE = 0;

    /**
     * 参数错误
     */
    const PARAMS_ERROR_CODE = 400;

    /*
     * 未登录
     */
    const NO_LOGIN = 401;

    /**
     * 无权限
     *
     * @var integer
     */
    const NO_AUTH = 403;

    /**
     * 服务器错误
     *
     * @var integer
     */
    const SERVER_ERROR = 500;

    /**
     * 参数错误提示
     */
    const PARAMS_ERROR_MSG = '参数错误';

    // 业务账号 8xx

    /**
     * 余额不足
     */
    const BALANCE_NOT_ENOUGH_CODE = 888;

    /**
     * 没有登录提示
     */
    const NO_LOGIN_MSG = '未登录';

    /**
     * 没有权限提示
     */
    const NO_AUTH_MSG = '无权限';

    /**
     * 被禁用提示
     */
    const NO_AUTH_FORBIDDEN_MSG = '账号被禁用';

    const BALANCE_NOT_ENOUGH_MSG = '余额不足';

    /**
     * 后台接口使用
     * @return int
     */
    public static function getPage()
    {
        $page = request()->param('page', 1, 'intval');
        $page > 0 ?: 1;
        return $page;
    }

    public static function getSize()
    {
        $size = request()->param('pageSize', 10, 'intval');
        $size >= 0 ?: 10;
        return $size;
    }

    /**
     * 后台分页数据 pagination
     * @param int $page
     * @param int $size
     * @param int $count
     * @return []
     */
    public static function getPagination($page, $size, $count)
    {
        return [
            'total' => $count,
            'pageSize' => $size,
            'current' => intval($page),
        ];
    }

    public static function getPageSize($count, $size)
    {
        return (int)ceil($count / $size);
    }

    public static function getMsg($code = 0, $msg = '')
    {
        return ['code' => $code, 'msg' => $msg];
    }

    public static function getList($count = 0, $list = [])
    {
        return ['count' => $count, 'list' => $list];
    }
}