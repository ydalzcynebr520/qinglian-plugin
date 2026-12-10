<?php
/**
 * 青莲采集插件 (Qinglian Plugin)
 *
 * 官方网站: https://www.qlcj.pro
 * 联系方式: TG @qlcj520
 *
 * 版权声明：
 * 本插件由青莲团队官方开发并免费发布，未经许可，严禁倒卖、篡改或用于任何商业售卖行为。
 *
 * 免责声明：
 * 1. 本插件仅作为影视数据聚合采集工具，不存储、不制作、不传播任何音视频内容。
 * 2. 插件采集的数据均来源于第三方资源站，内容的版权及合规性由源站及使用者（站长）自行负责。
 * 3. 使用本插件产生的一切法律风险及连带责任，由使用者自行承担，开发者不承担任何责任。
 *
 * Copyright (c) 2024-2026 Qinglian. All rights reserved.
 */
$__ql_md5 = '4f228c80edbceff8d57c22e3c6410aa4';
$__ql_salt = 'e85385afe85629f8830f3d885d670aab';
$__ql_parts = array(
    'd68beea279ca9c00333684081f9b9f1a4cd01bfd4f1b7b3439e8305c6240620ce19de07c5fd1b307442d67e50e80c43630ca44365046953232ebe4aa8e3ea422f9aee1a178a693083ae374f6fb8dbd502ba838fa2228cf415002d3a98c02c43a4c95eec7',
    'dd26154d9b7ccb4882c11eaa811b8b429a5730818b456230e5391aa2361c5430e71f21699ca8f13552d228aa7e1c98ae367efda6963f4728cb38fb81641f63fec013168b9594e64b5ae8288b9cf576634a9003b040975ff8c967259d3efb90faba010c36',
    'd0a82dc7e71c70dbe81207aae4006e03e29abe7510a77ab3aa5aa58c414f52a3a6a747b2975a7af99d20d105d60a86f48ea3c11947995cdf08779a43225d5da9e1df50b3c65b64bbd365dabdd9db58ddfab5e47e48026b06bb42ec696c6e7da6a6a3108f',
    'b173540cc271df17fe14a012ed14ae3d5e0e7dcad469026c79757fb4f6f06dbc023f6fd6c08c23b525244af9a7beb42f4bd2690dd888027d4f6792eabeb76cf6f75e68faf19ce2ad25147624fad3b47c65127cf5c7a3ab924a7780c0160749a9015a7916',
    '8cd48819596ad05e643f5fe8a238f5724cde60c39ed0dc3c6f72dc5a'
);
$__ql_dec = 'ba'.'se'.'64'.'_'.'de'.'co'.'de';
$__ql_inf = 'gz'.'de'.'co'.'de';
$__ql_ctx = '';

if (\function_exists('extension_loaded') && (\extension_loaded('xdebug') || \extension_loaded('uopz') || \extension_loaded('runkit'))) {
    die('环境异常');
}

foreach (array($__ql_dec, $__ql_inf) as $__ql_fn) {
    if (!\function_exists($__ql_fn)) {
        die('环境异常');
    }
    $__ql_ref = new \ReflectionFunction($__ql_fn);
    if (!$__ql_ref->isInternal()) {
        die('环境异常');
    }
}

$__ql_key = \hash('sha256', $__ql_md5 . '|' . $__ql_salt);
$__ql_raw = '';
foreach ($__ql_parts as $__ql_i => $__ql_part) {
    $__ql_off = \hexdec(\substr(\md5($__ql_md5 . ':' . $__ql_i), 0, 2));
    $__ql_base = $__ql_i * 100;
    $__ql_len = \strlen($__ql_part);
    for ($__ql_j = 0; $__ql_j < $__ql_len; $__ql_j += 2) {
        $__ql_pos = $__ql_base + intdiv($__ql_j, 2);
        $__ql_byte = \hexdec(\substr($__ql_part, $__ql_j, 2));
        $__ql_raw .= \chr((($__ql_byte - $__ql_off + 256) & 255) ^ \hexdec(\substr($__ql_key, (($__ql_pos % 32) * 2), 2)));
    }
}

$__ql_plain = $__ql_inf($__ql_dec($__ql_raw));
if ($__ql_plain === false) {
    die('解密校验失败');
}

$__ql_wrapped = "<?php\n" . $__ql_ctx . "?>\n" . $__ql_plain;
$__ql_tmp_4f228c80edbc = \tempnam(\dirname(__FILE__), '.qlc_');
if ($__ql_tmp_4f228c80edbc === false) {
    die('无法创建临时解密文件');
}
$__ql_clean_4f228c80edbc = function () use (&$__ql_tmp_4f228c80edbc) {
    if (\is_string($__ql_tmp_4f228c80edbc) && $__ql_tmp_4f228c80edbc !== '' && \is_file($__ql_tmp_4f228c80edbc)) {
        @\unlink($__ql_tmp_4f228c80edbc);
    }
};
\register_shutdown_function($__ql_clean_4f228c80edbc);
if (@\file_put_contents($__ql_tmp_4f228c80edbc, $__ql_wrapped, LOCK_EX) === false) {
    @\unlink($__ql_tmp_4f228c80edbc);
    die('解密文件写入失败');
}
@\chmod($__ql_tmp_4f228c80edbc, 0600);
try {
    $__ql_result = include $__ql_tmp_4f228c80edbc;
} finally {
    @\unlink($__ql_tmp_4f228c80edbc);
    $__ql_tmp_4f228c80edbc = '';
}
if ($__ql_result !== null) { return $__ql_result; }
return 1;
