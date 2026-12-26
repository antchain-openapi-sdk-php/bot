<?php

// This file is auto-generated, don't edit it. Thanks.
namespace AntChain\BOT\Models;

use AlibabaCloud\Tea\Model;

class QueryIotxDevicesRequest extends Model {
    protected $_name = [
        'authToken' => 'auth_token',
        'productInstanceId' => 'product_instance_id',
        'consumerToken' => 'consumer_token',
        'operationId' => 'operation_id',
        'cursor' => 'cursor',
        'limit' => 'limit',
    ];
    public function validate() {
        Model::validateRequired('consumerToken', $this->consumerToken, true);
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
        if (null !== $this->cursor) {
            $res['cursor'] = $this->cursor;
        }
        if (null !== $this->limit) {
            $res['limit'] = $this->limit;
        }
        return $res;
    }
    /**
     * @param array $map
     * @return QueryIotxDevicesRequest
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
        if(isset($map['cursor'])){
            $model->cursor = $map['cursor'];
        }
        if(isset($map['limit'])){
            $model->limit = $map['limit'];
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

    // 查询单次操作回执，≤128 字符；不能与 cursor/limit 同时传
    /**
     * @var string
     */
    public $operationId;

    // 分页游标，≤256 字符
    /**
     * @var string
     */
    public $cursor;

    // 每页数量，默认 20，最大 100
    /**
     * @var int
     */
    public $limit;

}
