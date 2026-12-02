<?php

// class ScSendOptions
// {
//     public $tags;
//     public $short;
//     public $noip;
//     public $channel;
//     public $openid;
// }

// class ScSendResponse
// {
//     public $code;
//     public $message;
//     public $data;
// }

/**
 * 根据 SendKey 前缀解析推送入口（不做网络请求）：
 *   scx-<uid>-<token>  → Server酱 Max   : https://<uid>.max.ft07.com/<key>.send
 *   sctp<uid>t<token>  → Server酱³(SC3) : https://<uid>.push.ft07.com/send/<key>.send
 *   其余（SCT…）        → Server酱Turbo : https://sctapi.ftqq.com/<key>.send
 *
 * 注意：Max 的 Key 区分大小写，不做任何大小写转换。
 * Key 以 scx- / sctp 开头但格式非法时抛出 InvalidArgumentException，不会静默回落到 Turbo 入口。
 *
 * @param string $sendkey
 * @return string
 */
function resolveUrl($sendkey)
{
    $key = trim((string)$sendkey);

    if (strpos($key, 'scx-') === 0) {
        // uid 为正整数（无前导 0），后面跟非空的 Key 主体
        if (!preg_match('/^scx-([1-9][0-9]{0,19})-(.+)$/', $key, $matches)) {
            throw new InvalidArgumentException(
                'invalid sendkey format for "scx-" (expected scx-<uid>-<token>)');
        }
        return "https://{$matches[1]}.max.ft07.com/{$key}.send";
    }

    if (strpos($key, 'sctp') === 0) {
        if (!preg_match('/^sctp(\d+)t/', $key, $matches)) {
            throw new InvalidArgumentException('invalid sendkey format for "sctp"');
        }
        return "https://{$matches[1]}.push.ft07.com/send/{$key}.send";
    }

    return "https://sctapi.ftqq.com/{$key}.send";
}

function scSend($sendkey, $title, $desp = '', $options = null)
{
    $url = resolveUrl($sendkey);

    $params = array_merge([
        'title' => $title,
        'desp' => $desp
    ], (array)$options);

    $payload = json_encode($params);

    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
    curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type:application/json;charset=utf-8'));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    $response = curl_exec($ch);
    curl_close($ch);

    $result = json_decode($response, true);

    return $result;
}
