<?php

// This file is auto-generated, don't edit it. Thanks.
namespace AntChain\BOT\Models;

use AlibabaCloud\Tea\Model;

class PublishUcAuthRequest extends Model {
    protected $_name = [
        'authToken' => 'auth_token',
        'productInstanceId' => 'product_instance_id',
        'phone' => 'phone',
        'loginFlow' => 'login_flow',
    ];
    public function validate() {
        Model::validateRequired('phone', $this->phone, true);
        Model::validateRequired('loginFlow', $this->loginFlow, true);
    }
    public function toMap() {
        $res = [];
        if (null !== $this->authToken) {
            $res['auth_token'] = $this->authToken;
        }
        if (null !== $this->productInstanceId) {
            $res['product_instance_id'] = $this->productInstanceId;
        }
        if (null !== $this->phone) {
            $res['phone'] = $this->phone;
        }
        if (null !== $this->loginFlow) {
            $res['login_flow'] = $this->loginFlow;
        }
        return $res;
    }
    /**
     * @param array $map
     * @return PublishUcAuthRequest
     */
    public static function fromMap($map = []) {
        $model = new self();
        if(isset($map['auth_token'])){
            $model->authToken = $map['auth_token'];
        }
        if(isset($map['product_instance_id'])){
            $model->productInstanceId = $map['product_instance_id'];
        }
        if(isset($map['phone'])){
            $model->phone = $map['phone'];
        }
        if(isset($map['login_flow'])){
            $model->loginFlow = $map['login_flow'];
        }
        return $model;
    }
    // OAuth模式下的授权token
    /**
     * @var string
     */
    public $authToken;

    /**
     * @var string
     */
    public $productInstanceId;

    // 手机号，支持 +86 前缀或 11 位大陆手机号，≤16 字符
    /**
     * @var string
     */
    public $phone;

    // 登录流程号，≤128 字符；同一流程内验证码才有效
    /**
     * @var string
     */
    public $loginFlow;

}
