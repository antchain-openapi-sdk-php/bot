<?php

// This file is auto-generated, don't edit it. Thanks.
namespace AntChain\BOT\Models;

use AlibabaCloud\Tea\Model;

class LoginUcAuthRequest extends Model {
    protected $_name = [
        'authToken' => 'auth_token',
        'productInstanceId' => 'product_instance_id',
        'smsVerificationId' => 'sms_verification_id',
        'code' => 'code',
        'consentVersion' => 'consent_version',
        'loginFlow' => 'login_flow',
    ];
    public function validate() {
        Model::validateRequired('smsVerificationId', $this->smsVerificationId, true);
        Model::validateRequired('code', $this->code, true);
        Model::validateRequired('consentVersion', $this->consentVersion, true);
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
        if (null !== $this->smsVerificationId) {
            $res['sms_verification_id'] = $this->smsVerificationId;
        }
        if (null !== $this->code) {
            $res['code'] = $this->code;
        }
        if (null !== $this->consentVersion) {
            $res['consent_version'] = $this->consentVersion;
        }
        if (null !== $this->loginFlow) {
            $res['login_flow'] = $this->loginFlow;
        }
        return $res;
    }
    /**
     * @param array $map
     * @return LoginUcAuthRequest
     */
    public static function fromMap($map = []) {
        $model = new self();
        if(isset($map['auth_token'])){
            $model->authToken = $map['auth_token'];
        }
        if(isset($map['product_instance_id'])){
            $model->productInstanceId = $map['product_instance_id'];
        }
        if(isset($map['sms_verification_id'])){
            $model->smsVerificationId = $map['sms_verification_id'];
        }
        if(isset($map['code'])){
            $model->code = $map['code'];
        }
        if(isset($map['consent_version'])){
            $model->consentVersion = $map['consent_version'];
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

    // 发送验证码返回的编号，≤64 字符
    /**
     * @var string
     */
    public $smsVerificationId;

    // 6 位数字短信验证码
    /**
     * @var string
     */
    public $code;

    // 用户同意条款版本，需与应用配置一致，≤128 字符
    /**
     * @var string
     */
    public $consentVersion;

    // 与发送验证码时传入的登录流程号一致，≤128 字符
    /**
     * @var string
     */
    public $loginFlow;

}
