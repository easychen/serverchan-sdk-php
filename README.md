# serverchan-sdk-php

Server酱官方PHP SDK，兼容 Server酱 Max、Server酱³ (SC3) 与 Server酱 Turbo。

**按 SendKey 前缀自动选择推送入口**：

| SendKey 形态 | 平台 | 实际请求地址 |
|---|---|---|
| `scx-<uid>-<token>` | Server酱 Max | `https://<uid>.max.ft07.com/<sendkey>.send` |
| `sctp<uid>t<token>` | Server酱³ (SC3) | `https://<uid>.push.ft07.com/send/<sendkey>.send` |
| 其余（`SCT…`） | Server酱 Turbo | `https://sctapi.ftqq.com/<sendkey>.send` |

> Max 的 Key 区分大小写，SDK 不做大小写转换。Key 以 `scx-` / `sctp` 开头但格式非法时会抛
> `InvalidArgumentException`，不会静默回落到 Turbo 入口。想在不发请求的情况下确认某个 Key 会打到哪个地址，
> 可以用 `resolveUrl($sendkey)`。

## Install composer package
```bash
composer require easychen/serverchan-sdk
```

## Use it

```php
$ret = scSend('sendkey', 'title', 'desp', ['noip' => 1,'tags'=>'服务器报警|图片']);
print_r($ret);
```

## 查询推送地址

```php
$url = resolveUrl('scx-1-xxxxxxxxxxxxxxxxxxxxxxxx');
// https://1.max.ft07.com/scx-1-xxxxxxxxxxxxxxxxxxxxxxxx.send
```

## 测试

```bash
php test.php                                    # 单元测试（不联网）
SERVERCHAN_REAL_SENDKEY='scx-...' php test.php  # 附带真实推送
```
