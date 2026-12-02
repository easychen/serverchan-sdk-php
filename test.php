<?php

include 'src/ServerChan.php';

// ---- 单元测试：只验证 URL 解析，不发真实请求 ----
$cases = [
    ['scx-1-abcdefghijklmnopqrstuvwx', 'https://1.max.ft07.com/scx-1-abcdefghijklmnopqrstuvwx.send'],
    ['scx-98765-abcdefghijklmnopqrstuvwx', 'https://98765.max.ft07.com/scx-98765-abcdefghijklmnopqrstuvwx.send'],
    ['sctp1234tABCDEFGHIJKLMNOPQRSTUVWX', 'https://1234.push.ft07.com/send/sctp1234tABCDEFGHIJKLMNOPQRSTUVWX.send'],
    ['SCT1234Tabcdefghijklmnopqrstuvwx', 'https://sctapi.ftqq.com/SCT1234Tabcdefghijklmnopqrstuvwx.send'],
];

$failed = 0;
foreach ($cases as [$key, $want]) {
    $got = resolveUrl($key);
    if ($got === $want) {
        echo "PASS resolveUrl($key)\n";
    } else {
        echo "FAIL resolveUrl($key) => $got, want $want\n";
        $failed++;
    }
}

foreach (['scx-abc-x', 'scx-0-x', 'scx-1-', 'sctp-bad'] as $bad) {
    try {
        // 不打印解析结果：真实 Key 的 URL 里含 SendKey，等同推送凭证。
        resolveUrl($bad);
        echo "FAIL 非法 Key 应报错: $bad\n";
        $failed++;
    } catch (InvalidArgumentException $e) {
        echo "PASS 非法 Key 报错: $bad\n";
    }
}

// ---- 真实推送：设置环境变量 SERVERCHAN_REAL_SENDKEY 后才执行 ----
$realKey = getenv('SERVERCHAN_REAL_SENDKEY');
if ($realKey) {
    echo "\n--- 真实推送 ---\n";
    $ret = scSend($realKey, '标题 from php sdk', 'desp', ['tags' => '服务器报警|图片']);
    print_r($ret);
    if (!is_array($ret) || ($ret['code'] ?? null) !== 0) {
        echo "FAIL 真实推送\n";
        $failed++;
    } else {
        echo "PASS 真实推送\n";
    }
} else {
    echo "\n（未设置 SERVERCHAN_REAL_SENDKEY，跳过真实推送）\n";
}

exit($failed === 0 ? 0 : 1);
