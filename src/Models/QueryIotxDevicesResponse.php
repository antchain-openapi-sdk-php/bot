<?php

// This file is auto-generated, don't edit it. Thanks.
namespace AntChain\BOT\Models;

use AlibabaCloud\Tea\Model;

use AntChain\BOT\Models\BindQueryDevices;

class QueryIotxDevicesResponse extends Model {
    protected $_name = [
        'reqMsgId' => 'req_msg_id',
        'resultCode' => 'result_code',
        'resultMsg' => 'result_msg',
        'operationId' => 'operation_id',
        'trustDeviceId' => 'trust_device_id',
        'state' => 'state',
        'bindingVersion' => 'binding_version',
        'devices' => 'devices',
        'nextCursor' => 'next_cursor',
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
        if (null !== $this->operationId) {
            $res['operation_id'] = $this->operationId;
        }
        if (null !== $this->trustDeviceId) {
            $res['trust_device_id'] = $this->trustDeviceId;
        }
        if (null !== $this->state) {
            $res['state'] = $this->state;
        }
        if (null !== $this->bindingVersion) {
            $res['binding_version'] = $this->bindingVersion;
        }
        if (null !== $this->devices) {
            $res['devices'] = [];
            if(null !== $this->devices && is_array($this->devices)){
                $n = 0;
                foreach($this->devices as $item){
                    $res['devices'][$n++] = null !== $item ? $item->toMap() : $item;
                }
            }
        }
        if (null !== $this->nextCursor) {
            $res['next_cursor'] = $this->nextCursor;
        }
        return $res;
    }
    /**
     * @param array $map
     * @return QueryIotxDevicesResponse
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
        if(isset($map['operation_id'])){
            $model->operationId = $map['operation_id'];
        }
        if(isset($map['trust_device_id'])){
            $model->trustDeviceId = $map['trust_device_id'];
        }
        if(isset($map['state'])){
            $model->state = $map['state'];
        }
        if(isset($map['binding_version'])){
            $model->bindingVersion = $map['binding_version'];
        }
        if(isset($map['devices'])){
            if(!empty($map['devices'])){
                $model->devices = [];
                $n = 0;
                foreach($map['devices'] as $item) {
                    $model->devices[$n++] = null !== $item ? BindQueryDevices::fromMap($item) : $item;
                }
            }
        }
        if(isset($map['next_cursor'])){
            $model->nextCursor = $map['next_cursor'];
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

    // 操作号
    /**
     * @var string
     */
    public $operationId;

    // 信任设备 ID
    /**
     * @var string
     */
    public $trustDeviceId;

    // BOUND / UNBOUND
    /**
     * @var string
     */
    public $state;

    // 操作后的绑定版本
    /**
     * @var string
     */
    public $bindingVersion;

    // array	设备列表，元素为 { trustDeviceId, trustProductKey, deviceName, bindingVersion }
    /**
     * @var BindQueryDevices[]
     */
    public $devices;

    // 下一页游标；没有更多时为 null
    /**
     * @var string
     */
    public $nextCursor;

}
