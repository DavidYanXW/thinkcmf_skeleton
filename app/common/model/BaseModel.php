<?php
// +----------------------------------------------------------------------
// | ThinkCMF [ WE CAN DO IT MORE SIMPLE ]
// +----------------------------------------------------------------------
// | Copyright (c) 2013-2019 http://www.thinkcmf.com All rights reserved.
// +----------------------------------------------------------------------
// | Licensed ( http://www.apache.org/licenses/LICENSE-2.0 )
// +----------------------------------------------------------------------
// | Author: 老猫 <thinkcmf@126.com>
// +----------------------------------------------------------------------
namespace app\common\model;

use think\Model;
use common\util\Instance;

class BaseModel extends Model
{
    use Instance;
    // 直接使用配置参数名
    protected $type = [
        'more' => 'array',
    ];

    public function getTables(){
        return $this->name;
    }

    public function getDbCon(){
        return db($this->getTables(), null, false);
    }

    /**
     * 根据id查询实体
     *
     * @param int $id
     * @return array
     */
    public function getItemById($id) {
        $res = $this->getDbCon()->where('id', $id)->find();
        return $res;
    }

    /**
     * 根据id查询实体
     *
     * @param int $id
     * @return array
     */
    public function getItemByWhere($where,$field='*') {
        return $this->getDbCon()->field($field)->where($where)->find();
    }


    /**
     * 插入一条数据,返回插入id
     *
     * @param [] $data
     * @return number
     */
    public function insert($data) {
        return $this->getDbCon()->insertGetId($data);
    }


    /**
     * 根据条件获取列表,分页
     *
     * @param array $where
     * @param number $page
     * @param number $size
     * @param string $sort
     * @return array
     */
    public function getList($where = [], $page = 1, $size = 10, $sort = 'id desc',$field ='*') {
        $list = $this->getDbCon()->field($field)->where($where)
            ->order($sort)
            ->page($page, $size)
            ->select();
        return collection($list)->toArray();
    }

    /**
     * 获取该条件下的所有列表
     *
     * @param array $where
     * @param string $sort
     * @return array
     */
    public function getAllList($where = [], $sort = 'id desc', $field = '*') {
        $list = $this->getDbCon()->field($field)
            ->where($where)
            ->order($sort)
            ->select();
        return collection($list)->toArray();
    }

    /**
     * 获取列表长度
     *
     * @param array $where
     * @return number|string
     */
    public function getListCount($where = []) {
        return $this->getDbCon()->where($where)->count();
    }

    /**
     *
     * @param [] $where
     * @return number|string
     */
    public function getCount($where) {
        return $this->getDbCon()->where($where)->count('id');
    }

    /**
     * 获取某个字段去重个数
     *
     * @param [] $where
     * @param string $field
     * @return number
     */
    public function getDistinctCount($where, $fields = []) {
        $fs = [];
        if (is_array($fields)) {
            foreach ($fields as $field) {
                $fs[] = "count(distinct $field) as $field";
            }
        } else {
            $fs[] = "count(distinct $fields) as $fields";
        }

        $item = $this->getDbCon()->field(implode(',', $fs))
            ->where($where)
            ->find();
        if ($item) {
            return $item;
        }
        return null;
    }

    /**
     * 后台数据分页
     *
     */
    public function paginateList($where=[],$paras=[],$size = 10,$order = 'id desc', $config=[]){
        $size >50 && $size = 50;
        $query = $this->getDbCon()->where($where)
            ->order($order)
            ->paginate($size, false, $config);
        $list = $query->toArray();
        $query->appends($paras);
        return [
            $list['data'],   //数据
            $query->render(),  //分页字符串
            $list['total'],     //总数
            $list['last_page']   //总页数
        ];

    }

}
