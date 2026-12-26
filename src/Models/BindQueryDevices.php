<?php

// This file is auto-generated, don't edit it. Thanks.
namespace AntChain\BOT\Models;

use AlibabaCloud\Tea\Model;

class BindQueryDevices extends Model {
    protected $_name = [
        'trustDeviceId' => 'trust_device_id',
        'trustProductKey' => 'trust_product_key',
        'deviceName' => 'device_name',
        'bindingVersion' => 'binding_version',
    ];
    public function validate() {}
    public function toMap() {
        $res = [];
        if (null !== $this->trustDeviceId) {
            $res['trust_device_id'] = $this->trustDeviceId;
        }
        if (null !== $this->trustProductKey) {
            $res['trust_product_key'] = $this->trustProductKey;
        }
        if (null !== $this->deviceName) {
            $res['device_name'] = $this->deviceName;
        }
        if (null !== $this->bindingVersion) {
            $res['binding_version'] = $this->bindingVersion;
        }
        return $res;
    }
    /**
     * @param array $map
     * @return BindQueryDevices
     */
    public static function fromMap($map = []) {
        $model = new self();
        if(isset($map['trust_device_id'])){
            $model->trustDeviceId = $map['trust_device_id'];
        }
        if(isset($map['trust_product_key'])){
            $model->trustProductKey = $map['trust_product_key'];
        }
        if(isset($map['device_name'])){
            $model->deviceName = $map['device_name'];
        }
        if(isset($map['binding_version'])){
            $model->bindingVersion = $map['binding_version'];
        }
        return $model;
    }
    // ""
    /**
     * @example ""
     * @var string
     */
    public $trustDeviceId;

    // ""
    /**
     * @example ""
     * @var string
     */
    public $trustProductKey;

    // ""
    /**
     * @example ""
     * @var string
     */
    public $deviceName;

    // ""
    /**
     * @example ""
     * @var string
     */
    public $bindingVersion;

}
