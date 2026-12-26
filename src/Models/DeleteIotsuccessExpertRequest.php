<?php

// This file is auto-generated, don't edit it. Thanks.
namespace AntChain\BOT\Models;

use AlibabaCloud\Tea\Model;

class DeleteIotsuccessExpertRequest extends Model {
    protected $_name = [
        'authToken' => 'auth_token',
        'productInstanceId' => 'product_instance_id',
        'instanceId' => 'instance_id',
        'expertId' => 'expert_id',
        'expectedRevision' => 'expected_revision',
    ];
    public function validate() {
        Model::validateRequired('instanceId', $this->instanceId, true);
        Model::validateRequired('expertId', $this->expertId, true);
        Model::validateRequired('expectedRevision', $this->expectedRevision, true);
    }
    public function toMap() {
        $res = [];
        if (null !== $this->authToken) {
            $res['auth_token'] = $this->authToken;
        }
        if (null !== $this->productInstanceId) {
            $res['product_instance_id'] = $this->productInstanceId;
        }
        if (null !== $this->instanceId) {
            $res['instance_id'] = $this->instanceId;
        }
        if (null !== $this->expertId) {
            $res['expert_id'] = $this->expertId;
        }
        if (null !== $this->expectedRevision) {
            $res['expected_revision'] = $this->expectedRevision;
        }
        return $res;
    }
    /**
     * @param array $map
     * @return DeleteIotsuccessExpertRequest
     */
    public static function fromMap($map = []) {
        $model = new self();
        if(isset($map['auth_token'])){
            $model->authToken = $map['auth_token'];
        }
        if(isset($map['product_instance_id'])){
            $model->productInstanceId = $map['product_instance_id'];
        }
        if(isset($map['instance_id'])){
            $model->instanceId = $map['instance_id'];
        }
        if(isset($map['expert_id'])){
            $model->expertId = $map['expert_id'];
        }
        if(isset($map['expected_revision'])){
            $model->expectedRevision = $map['expected_revision'];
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

    // 云实例ID，认证租户内归属校验
    /**
     * @var string
     */
    public $instanceId;

    // 待删除的客户专家ID
    /**
     * @var string
     */
    public $expertId;

    // 乐观修订号，必须与专家当前修订一致
    /**
     * @var string
     */
    public $expectedRevision;

}
