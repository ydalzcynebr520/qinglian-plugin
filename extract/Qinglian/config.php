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
$__ql_md5 = '83cf90e884f24ff76540fdb4cdaf0c67';
$__ql_salt = '0c9767a881a4fa5cf12ff4c0035e2a67';
$__ql_parts = array(
    'bedefa3893fcfb58c67f903ec46b2bad377c8afe316fa1a5b47663c6831b1efca0dbed279804cb67b3978d2b4a5b30a8386e93001e80b16ac16c918f6c1223f2b813c91e98feea75c6668930b0612ac2326a5d07da4dbc9caebbbdc1811514d8b7113b1f',
    '99e3d56cc990a1418f6e4dca2186cf0a28a8949a72a8ad9d714c3e0fba3bfb3cb40c1475c97496178f6e4fb93574601d1a8692b9a2a6b4c2'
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

$__ql_wrapped = "<?php\n" . $__ql_ctx . $__ql_plain;
$__ql_tmp_83cf90e884f2 = \tempnam(\dirname(__FILE__), '.qlc_');
if ($__ql_tmp_83cf90e884f2 === false) {
    die('无法创建临时解密文件');
}
$__ql_clean_83cf90e884f2 = function () use (&$__ql_tmp_83cf90e884f2) {
    if (\is_string($__ql_tmp_83cf90e884f2) && $__ql_tmp_83cf90e884f2 !== '' && \is_file($__ql_tmp_83cf90e884f2)) {
        @\unlink($__ql_tmp_83cf90e884f2);
    }
};
\register_shutdown_function($__ql_clean_83cf90e884f2);
if (@\file_put_contents($__ql_tmp_83cf90e884f2, $__ql_wrapped, LOCK_EX) === false) {
    @\unlink($__ql_tmp_83cf90e884f2);
    die('解密文件写入失败');
}
@\chmod($__ql_tmp_83cf90e884f2, 0600);
try {
    $__ql_result = include $__ql_tmp_83cf90e884f2;
} finally {
    @\unlink($__ql_tmp_83cf90e884f2);
    $__ql_tmp_83cf90e884f2 = '';
}
if ($__ql_result !== null) { return $__ql_result; }
return 1;
