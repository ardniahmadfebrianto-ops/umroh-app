<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Minishlink\WebPush\Subscription as WebPushSubscription;

class PushSubscription extends Model
{
    protected $fillable = ['user_id', 'endpoint', 'endpoint_hash', 'public_key', 'auth_token', 'content_encoding'];

    public function toWebPushSubscription(): WebPushSubscription
    {
        return WebPushSubscription::create([
            'endpoint' => $this->endpoint,
            'keys' => ['p256dh' => $this->public_key, 'auth' => $this->auth_token],
            'contentEncoding' => $this->content_encoding,
        ]);
    }
}
