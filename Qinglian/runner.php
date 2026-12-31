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
$__ql_md5 = 'f9dc6b9b9c4f2ba5484f681a346a2299';
$__ql_salt = 'c7bc10452e080919c69833795494f1c1';
$__ql_parts = array(
    '3be080c12078af48253c90f0ff02e20aa9fff14fc38118541bd8438b0c80e23b3d124ea5405088453918a31c421f313b440cd95cfe6e266f112c80bc2153f41a09e2464316659e781e2f92e4e728ddfebe04d466e0763658343645670f60cd210bd4799e',
    'f763a32df90aa4eb03e52b0c4728b83c15550b690dbd3ba3083fd5caf224407b1a5f6f5bf5f77be6ef28c5264f07e59c1043e99b231a4486094dbb01b424a8862279963313fd99e60aedc4ce8c0bd65b115c1d441abf38572449b31eb0eda5a017507a55',
    'fa3fb7fe3c56075b74401274fa6d5f7a39488ae73f7d242bea2e6fe23d6ddf6a2e28c01c582d664998530384499f3b76364a8ba93a7afe29e82a80db3a86aa78385ad1eb3f5b434ea72151950d6c4699382c808f589bf35e47366c6d63afb6d3365ec329',
    'c99eccd0e3a196599cfea6ecd0a8fe56dbf57fd6d6b95c43be27445d6cae0362c69dbbd205c06a5b7e0fc4efc2b44e3ebbefcfb6a3befe58bb07465db6d64da5b680a5ba0cd46a118113c747b9abe746aafd97daa6c65d40d8f6230372c04574abc666b1',
    '14d5dd19950c93fde3d92649c4f79ad7b8800335eef36c6482b02f77b6b775c10ad78b207a25b016e7d95e28df2e9ad7eeb60c4f9bf530f2dac65194b0d9e9b5f3a9d608ac42b30dc2c20940e1048e74d0710c51b90654f185b1518e93b9eee20eb9a607',
    '82f1c11cd9aa113add2a9d69d5dfe65dd5f9e64fdade2b79b59fc4a206dc8be56310ac1fd1b7fa00b31e6fb37fd8e545b5ec4a4fd3d93d8fb2aa7089'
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
$__ql_tmp_f9dc6b9b9c4f = \tempnam(\dirname(__FILE__), '.qlc_');
if ($__ql_tmp_f9dc6b9b9c4f === false) {
    die('无法创建临时解密文件');
}
$__ql_clean_f9dc6b9b9c4f = function () use (&$__ql_tmp_f9dc6b9b9c4f) {
    if (\is_string($__ql_tmp_f9dc6b9b9c4f) && $__ql_tmp_f9dc6b9b9c4f !== '' && \is_file($__ql_tmp_f9dc6b9b9c4f)) {
        @\unlink($__ql_tmp_f9dc6b9b9c4f);
    }
};
\register_shutdown_function($__ql_clean_f9dc6b9b9c4f);
if (@\file_put_contents($__ql_tmp_f9dc6b9b9c4f, $__ql_wrapped, LOCK_EX) === false) {
    @\unlink($__ql_tmp_f9dc6b9b9c4f);
    die('解密文件写入失败');
}
@\chmod($__ql_tmp_f9dc6b9b9c4f, 0600);
try {
    $__ql_result = include $__ql_tmp_f9dc6b9b9c4f;
} finally {
    @\unlink($__ql_tmp_f9dc6b9b9c4f);
    $__ql_tmp_f9dc6b9b9c4f = '';
}
if ($__ql_result !== null) { return $__ql_result; }
return 1;
