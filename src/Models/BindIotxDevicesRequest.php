<?php

// This file is auto-generated, don't edit it. Thanks.
namespace AntChain\BOT\Models;

use AlibabaCloud\Tea\Model;

class BindIotxDevicesRequest extends Model {
    protected $_name = [
        'authToken' => 'auth_token',
        'productInstanceId' => 'product_instance_id',
        'consumerToken' => 'consumer_token',
        'operationId' => 'operation_id',
        'trustDeviceId' => 'trust_device_id',
        'trustProductKey' => 'trust_product_key',
        'deviceName' => 'device_name',
    ];
    public function validate() {
        Model::validateRequired('consumerToken', $this->consumerToken, true);
        Model::validateRequired('operationId', $this->operationId, true);
        Model::validateRequired('trustProductKey', $this->trustProductKey, true);
        Model::validateRequired('deviceName', $this->deviceName, true);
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
        if (null !== $this->operationId) {
            $res['operation_id'] = $this->operationId;
        }
        if (null !== $this->trustDeviceId) {
            $res['trust_device_id'] = $this->trustDeviceId;
        }
        if (null !== $this->trustProductKey) {
            $res['trust_product_key'] = $this->trustProductKey;
        }
        if (null !== $this->deviceName) {
            $res['device_name'] = $this->deviceName;
        }
        return $res;
    }
    /**
     * @param array $map
     * @return BindIotxDevicesRequest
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
        if(isset($map['operation_id'])){
            $model->operationId = $map['operation_id'];
        }
        if(isset($map['trust_device_id'])){
            $model->trustDeviceId = $map['trust_device_id'];
        }
        if(isset($map['trust_product_key'])){
            $model->trustProductKey = $map['trust_product_key'];
        }
        if(isset($map['device_name'])){
            $model->deviceName = $map['device_name'];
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

    // 幂等操作号，≤128 字符
    /**
     * @var string
     */
    public $operationId;

    // 信任设备 ID，≤128 字符；与 trustProductKey+deviceName 二选一
    /**
     * @var string
     */
    public $trustDeviceId;

    // 信任产品 Key，≤128 字符；需与 deviceName 同时传
    /**
     * @var string
     */
    public $trustProductKey;

    // 设备名称，≤255 字符；需与 trustProductKey 同时传
    /**
     * @var string
     */
    public $deviceName;

}
