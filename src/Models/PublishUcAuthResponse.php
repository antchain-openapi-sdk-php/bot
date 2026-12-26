<?php

// This file is auto-generated, don't edit it. Thanks.
namespace AntChain\BOT\Models;

use AlibabaCloud\Tea\Model;

class PublishUcAuthResponse extends Model {
    protected $_name = [
        'reqMsgId' => 'req_msg_id',
        'resultCode' => 'result_code',
        'resultMsg' => 'result_msg',
        'smsVerificationId' => 'sms_verification_id',
        'expiresIn' => 'expires_in',
        'retryAfter' => 'retry_after',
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
        if (null !== $this->smsVerificationId) {
            $res['sms_verification_id'] = $this->smsVerificationId;
        }
        if (null !== $this->expiresIn) {
            $res['expires_in'] = $this->expiresIn;
        }
        if (null !== $this->retryAfter) {
            $res['retry_after'] = $this->retryAfter;
        }
        return $res;
    }
    /**
     * @param array $map
     * @return PublishUcAuthResponse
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
        if(isset($map['sms_verification_id'])){
            $model->smsVerificationId = $map['sms_verification_id'];
        }
        if(isset($map['expires_in'])){
            $model->expiresIn = $map['expires_in'];
        }
        if(isset($map['retry_after'])){
            $model->retryAfter = $map['retry_after'];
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

    // 验证码编号，登录时传入
    /**
     * @var string
     */
    public $smsVerificationId;

    // 验证码有效期，固定 "300"（秒）
    /**
     * @var string
     */
    public $expiresIn;

    // string	重发冷却时间，固定 "60"（秒）
    /**
     * @var string
     */
    public $retryAfter;

}
