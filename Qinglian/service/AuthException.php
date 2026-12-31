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
$__ql_salt = 'd80f0f1723f5b4c61b778ea1dffd109d';
$__ql_parts = array(
    '075988ce4d284112fa22fd9ccdce988bdd8a11fc96f8275f2cb05060555ae8e210596ebc313c19d9f789a6971303da84ed2811f910f51f636ede5d618725ddbfe9327abe234b3f0ce824afca09e2af7e047d110ec0081f7c6be0387c7b3beee3147046b0',
    '42072dedf73ffe8db1e5ea4ff465d7e6b6940b3d24e9614d2b39cea0fa1f65a93f022c8fdf059cb6e8c0e851ae50e49985f96d513701207c4d35c59ff1444cb81c3c6091001fc8a7f7fe0042d152dcddc1fb1f6b0ecd432b680dbc91de2579a9510241f7',
    '1798070af30bff74ba5deefbd502596b73e54b5d5d4ad0dc'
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
