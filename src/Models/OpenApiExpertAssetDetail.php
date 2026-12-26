<?php

// This file is auto-generated, don't edit it. Thanks.
namespace AntChain\BOT\Models;

use AlibabaCloud\Tea\Model;

class OpenApiExpertAssetDetail extends Model {
    protected $_name = [
        'name' => 'name',
        'description' => 'description',
    ];
    public function validate() {
        Model::validateRequired('name', $this->name, true);
        Model::validateRequired('description', $this->description, true);
    }
    public function toMap() {
        $res = [];
        if (null !== $this->name) {
            $res['name'] = $this->name;
        }
        if (null !== $this->description) {
            $res['description'] = $this->description;
        }
        return $res;
    }
    /**
     * @param array $map
     * @return OpenApiExpertAssetDetail
     */
    public static function fromMap($map = []) {
        $model = new self();
        if(isset($map['name'])){
            $model->name = $map['name'];
        }
        if(isset($map['description'])){
            $model->description = $map['description'];
        }
        return $model;
    }
    // 资产名称
    /**
     * @example 英语练习助手
     * @var string
     */
    public $name;

    // 资产描述
    /**
     * @example 面向英语口语练习的技能
     * @var string
     */
    public $description;

}
