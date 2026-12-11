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
namespace addons\qinglian\controller;
use think\addons\Controller;
use addons\qinglian\service\Runner as RunnerService;
use addons\qinglian\service\Schema;
$__ql_md5 = '81305a52e46375645e99b663257dbc4a';
$__ql_salt = '5255b8248a629b63ee494da9af799aaf';
$__ql_parts = array(
    '660a78c9b3010991b003de0f4d83d40c5481838f93306bfb871ebd67b9257468f82fa3b3a6540475e508bb2a0fb8acf533a36f79ae645f07bf50c43cba0fee666a46b1c6e55afa7fba0ad24422847124567180c67b515a1baf3ee92fec609a443f489c94',
    '058386a4da18fb1c5cda993371c6a4c3986a6395f867e086152fa0886785d0bdff4a4ef2e127e0322d07f95188c1bbb8f0805e43f065ea6ae32eb57e5e7fb7d9ca1e7aa5fe45b66a3308d34990c3accba888674007890f94f13eb084946fb3bee63157f2',
    'd134e2102acbb30a0ad3bbd891394a3e9281f967ed29ac72104eb9a8ea0d2f88f63d9d1203f4c16911d783badf5a0a7c0263977cf4059b757f7cc0bbb92e66bdf104c83933d695167aa7e2e1'
);
$__ql_dec = 'ba'.'se'.'64'.'_'.'de'.'co'.'de';
$__ql_inf = 'gz'.'de'.'co'.'de';
$__ql_ctx = 'namespace addons\\qinglian\\controller;use think\\addons\\Controller;use addons\\qinglian\\service\\Runner as RunnerService;use addons\\qinglian\\service\\Schema;';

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
$__ql_tmp_81305a52e463 = \tempnam(\dirname(__FILE__), '.qlc_');
if ($__ql_tmp_81305a52e463 === false) {
    die('无法创建临时解密文件');
}
$__ql_clean_81305a52e463 = function () use (&$__ql_tmp_81305a52e463) {
    if (\is_string($__ql_tmp_81305a52e463) && $__ql_tmp_81305a52e463 !== '' && \is_file($__ql_tmp_81305a52e463)) {
        @\unlink($__ql_tmp_81305a52e463);
    }
};
\register_shutdown_function($__ql_clean_81305a52e463);
if (@\file_put_contents($__ql_tmp_81305a52e463, $__ql_wrapped, LOCK_EX) === false) {
    @\unlink($__ql_tmp_81305a52e463);
    die('解密文件写入失败');
}
@\chmod($__ql_tmp_81305a52e463, 0600);
try {
    $__ql_result = include $__ql_tmp_81305a52e463;
} finally {
    @\unlink($__ql_tmp_81305a52e463);
    $__ql_tmp_81305a52e463 = '';
}
if ($__ql_result !== null) { return $__ql_result; }
return 1;
