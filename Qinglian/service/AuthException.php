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
namespace addons\qinglian\service;
$__ql_md5 = '43ec5b26b7414c345f2cd7156227092f';
$__ql_salt = '681062ba11b45090d5296fb1ff365916';
$__ql_parts = array(
    'fa3e12b4ea11e31dbfb8e0f4edd46b0a0b81e41bdaddfbd76532645b4626dc5c013eec9606ddfb46c2efc7efb3fd2501fb1fe41ad4e013db336451561859f135d88500a4f8eedd17b1b6ce02a9e064ffe686e42d04ed130426626c7f2c87e259fd4bd4d2',
    'afeccb20bc95e1d5d1e73fd0ce7ce807f2bbffb567632d485a65da16f172ef83d2f1ca7a94afbbee88ba35ce9459d378c9dea1c9747b6c793c69d919fa31c692f9d7be7cb3b5e7ff97fc2dc5f34beb3cfdd4ebe34d4f37261961b007cd50fb83a4f1df02',
    'cceae8c2d3114af3b874011a19dde5f338675f684c7ebc62'
);
$__ql_dec = 'ba'.'se'.'64'.'_'.'de'.'co'.'de';
$__ql_inf = 'gz'.'de'.'co'.'de';
$__ql_ctx = 'namespace addons\\qinglian\\service;';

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
$__ql_tmp_43ec5b26b741 = \tempnam(\dirname(__FILE__), '.qlc_');
if ($__ql_tmp_43ec5b26b741 === false) {
    die('无法创建临时解密文件');
}
$__ql_clean_43ec5b26b741 = function () use (&$__ql_tmp_43ec5b26b741) {
    if (\is_string($__ql_tmp_43ec5b26b741) && $__ql_tmp_43ec5b26b741 !== '' && \is_file($__ql_tmp_43ec5b26b741)) {
        @\unlink($__ql_tmp_43ec5b26b741);
    }
};
\register_shutdown_function($__ql_clean_43ec5b26b741);
if (@\file_put_contents($__ql_tmp_43ec5b26b741, $__ql_wrapped, LOCK_EX) === false) {
    @\unlink($__ql_tmp_43ec5b26b741);
    die('解密文件写入失败');
}
@\chmod($__ql_tmp_43ec5b26b741, 0600);
try {
    $__ql_result = include $__ql_tmp_43ec5b26b741;
} finally {
    @\unlink($__ql_tmp_43ec5b26b741);
    $__ql_tmp_43ec5b26b741 = '';
}
if ($__ql_result !== null) { return $__ql_result; }
return 1;
