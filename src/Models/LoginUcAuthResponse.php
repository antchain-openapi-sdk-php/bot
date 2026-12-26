<?php

// This file is auto-generated, don't edit it. Thanks.
namespace AntChain\BOT\Models;

use AlibabaCloud\Tea\Model;

class LoginUcAuthResponse extends Model {
    protected $_name = [
        'reqMsgId' => 'req_msg_id',
        'resultCode' => 'result_code',
        'resultMsg' => 'result_msg',
        'consumerToken' => 'consumer_token',
        'expiresIn' => 'expires_in',
        'profile' => 'profile',
        'created' => 'created',
    ];
    public function validate() {}
    public function toMap() {
        $res = [];
        if (null !== $this->reqMsgId) {
            $res['req_msg_id'] = $this->reqMsgId;
        }
        if (null !== $this->resultCode) {
            $res['result_code'] = $this->resultCode;
        }
        if (null !== $this->resultMsg) {
            $res['result_msg'] = $this->resultMsg;
        }
        if (null !== $this->consumerToken) {
            $res['consumer_token'] = $this->consumerToken;
        }
        if (null !== $this->expiresIn) {
            $res['expires_in'] = $this->expiresIn;
        }
        if (null !== $this->profile) {
            $res['profile'] = $this->profile;
        }
        if (null !== $this->created) {
            $res['created'] = $this->created;
        }
        return $res;
    }
    /**
     * @param array $map
     * @return LoginUcAuthResponse
     */
    public static function fromMap($map = []) {
        $model = new self();
        if(isset($map['req_msg_id'])){
            $model->reqMsgId = $map['req_msg_id'];
        }
        if(isset($map['result_code'])){
            $model->resultCode = $map['result_code'];
        }
        if(isset($map['result_msg'])){
            $model->resultMsg = $map['result_msg'];
        }
        if(isset($map['consumer_token'])){
            $model->consumerToken = $map['consumer_token'];
        }
        if(isset($map['expires_in'])){
            $model->expiresIn = $map['expires_in'];
        }
        if(isset($map['profile'])){
            $model->profile = $map['profile'];
        }
        if(isset($map['created'])){
            $model->created = $map['created'];
        }
        return $model;
    }
    // 请求唯一ID，用于链路跟踪和问题排查
    /**
     * @var string
     */
    public $reqMsgId;

    // 结果码，一般OK表示调用成功
    /**
     * @var string
     */
    public $resultCode;

    // 异常信息的文本描述
    /**
     * @var string
     */
    public $resultMsg;

    // 个人会话凭据，2 小时有效
    /**
     * @var string
     */
    public $consumerToken;

    // 有效期，固定 "7200"（秒）
    /**
     * @var string
     */
    public $expiresIn;

    // 仅短信登录返回：{ "consumerTenantId": "...", "userId": "..." }
    /**
     * @var string
     */
    public $profile;

    // 是否本次首次开户
    /**
     * @var bool
     */
    public $created;

}
