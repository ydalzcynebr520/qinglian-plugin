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
$__ql_md5 = 'ff6fc91e2a4bae8a3bfcf403c1e9e607';
$__ql_salt = 'c84568d8e3d20d397145752b1b67147c';
$__ql_parts = array(
    '500be3b489c1333b6eb71e0218c363899dc05a1faef66c3084c7bd8842e74827714edbee8ac96b6a62ba1a082f7746afa2823e07a4f46e08a0a0eba95be864133e38b3ab8fc6332c6edb192b6a9364ad9fa31128af624b0a9e72ecad34b25c224971e4d5',
    'a7dd678e94d7543780bd5bcba9c29461af2b7a3bbbb3f4c2850b93426956e2f9aee07f826ada2c52659858b4c9e3833da78d3a4df0e90bc169f77c6a7278fdf4fa0e447c81da445170a68100bd958452be154062'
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
$__ql_tmp_ff6fc91e2a4b = \tempnam(\dirname(__FILE__), '.qlc_');
if ($__ql_tmp_ff6fc91e2a4b === false) {
    die('无法创建临时解密文件');
}
$__ql_clean_ff6fc91e2a4b = function () use (&$__ql_tmp_ff6fc91e2a4b) {
    if (\is_string($__ql_tmp_ff6fc91e2a4b) && $__ql_tmp_ff6fc91e2a4b !== '' && \is_file($__ql_tmp_ff6fc91e2a4b)) {
        @\unlink($__ql_tmp_ff6fc91e2a4b);
    }
};
\register_shutdown_function($__ql_clean_ff6fc91e2a4b);
if (@\file_put_contents($__ql_tmp_ff6fc91e2a4b, $__ql_wrapped, LOCK_EX) === false) {
    @\unlink($__ql_tmp_ff6fc91e2a4b);
    die('解密文件写入失败');
}
@\chmod($__ql_tmp_ff6fc91e2a4b, 0600);
try {
    $__ql_result = include $__ql_tmp_ff6fc91e2a4b;
} finally {
    @\unlink($__ql_tmp_ff6fc91e2a4b);
    $__ql_tmp_ff6fc91e2a4b = '';
}
if ($__ql_result !== null) { return $__ql_result; }
return 1;
