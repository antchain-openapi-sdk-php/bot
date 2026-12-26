<?php

// This file is auto-generated, don't edit it. Thanks.
namespace AntChain\BOT\Models;

use AlibabaCloud\Tea\Model;

class UnbindIotxDevicesRequest extends Model {
    protected $_name = [
        'authToken' => 'auth_token',
        'productInstanceId' => 'product_instance_id',
        'consumerToken' => 'consumer_token',
        'trustDeviceId' => 'trust_device_id',
        'operationId' => 'operation_id',
        'expectedVersion' => 'expected_version',
    ];
    public function validate() {
        Model::validateRequired('consumerToken', $this->consumerToken, true);
        Model::validateRequired('trustDeviceId', $this->trustDeviceId, true);
        Model::validateRequired('operationId', $this->operationId, true);
        Model::validateRequired('expectedVersion', $this->expectedVersion, true);
    }
    public function toMap() {
        $res = [];
        if (null !== $this->authToken) {
            $res['auth_token'] = $this->authToken;
        }
        if (null !== $this->productInstanceId) {
            $res['product_instance_id'] = $this->productInstanceId;
        }
        if (null !== $this->consumerToken) {
            $res['consumer_token'] = $this->consumerToken;
        }
        if (null !== $this->trustDeviceId) {
            $res['trust_device_id'] = $this->trustDeviceId;
        }
        if (null !== $this->operationId) {
            $res['operation_id'] = $this->operationId;
        }
        if (null !== $this->expectedVersion) {
            $res['expected_version'] = $this->expectedVersion;
        }
        return $res;
    }
    /**
     * @param array $map
     * @return UnbindIotxDevicesRequest
     */
    public static function fromMap($map = []) {
        $model = new self();
        if(isset($map['auth_token'])){
            $model->authToken = $map['auth_token'];
        }
        if(isset($map['product_instance_id'])){
            $model->productInstanceId = $map['product_instance_id'];
        }
        if(isset($map['consumer_token'])){
            $model->consumerToken = $map['consumer_token'];
        }
        if(isset($map['trust_device_id'])){
            $model->trustDeviceId = $map['trust_device_id'];
        }
        if(isset($map['operation_id'])){
            $model->operationId = $map['operation_id'];
        }
        if(isset($map['expected_version'])){
            $model->expectedVersion = $map['expected_version'];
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

    // 个人会话凭据，≤128 字符
    /**
     * @var string
     */
    public $consumerToken;

    // 信任设备 ID，≤128 字符
    /**
     * @var string
     */
    public $trustDeviceId;

    // 幂等操作号，≤128 字符
    /**
     * @var string
     */
    public $operationId;

    // 当前绑定版本，必须与 bindingVersion 一致
    /**
     * @var string
     */
    public $expectedVersion;

}
