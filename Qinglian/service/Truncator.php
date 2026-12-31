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
$__ql_md5 = '7504f5592d29d062405c3fbeb6ad655d';
$__ql_salt = '951fd8e3bd24afb8f65cb1e8014f4e81';
$__ql_parts = array(
    '5caac5c62d385a6287d96756509c1ac14c5cb2a8de57631f0bcd5c0d1f2c1cbfa550c4fedb29494f71df616295902a205f42b35bc7406dfc2ae674373908275badab043f392b484e6d2b564cb6771f20adbe72bf23ad781f36f2763afe1d15a87d74f938',
    '4574b8b4f693dccf10d95da7d7b5e5f78fcff77e9d83c8379657880c0fd662408386b6fff929d8d5fcb1894fbacc15f24ae6cc475b43c4a862839e1fafbd2b376c7cddfcf951a9cd1eae6f3db7c9f5ec3bcdc9489e60d5906e716c1e0ac02da28776e3b8',
    '4dcc2b229e2be9b13921729aba3c25a7ebbe5c05fbc9e024405cd51e1aea28737ccd7f5d8573e9d030398279bd3852ed04a03912faeceb244537a2aa07f13e5a7fb46930983200d12d3b737318325ca2e9df62f4fecce0283d37bacd0ded3e5296b47e34',
    '2be6afc311f237006bfcef86c5ae0daea68bc92a0e0d83dfcea244f651780d464a38cbc808fe11f9911a0f7fb89a03d1c191c948014aa76879a24bf8428d10f13508a59bf71b28458c41286aa4bb14dab58ba346131e736576b1431514932e03f0f2dfc4',
    '1f823949ae0d478ceed454f4e2e9a4100839b6a7d08f3f1d5ca71a6a7018dbe91f2c377fe92b43da01a935cbcef1dc512e23bac60288245b70c5583d552eedf407868382a94245d0cccc3b8cc4e6e25a2311d58ca6fb703648e72c385b32dc9d73263723',
    '7b0d1b78b090f2bfabdf7e264e0f9c7ba8d65014288f311a5e1499934e1335539904fa8299a1fab8df847b4a1a1374dfb7b351fa23630b1f5c03c67aff102c3ec7200766cd731a7782abce36e21e9077b7afeb03287a3c49'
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
$__ql_tmp_7504f5592d29 = \tempnam(\dirname(__FILE__), '.qlc_');
if ($__ql_tmp_7504f5592d29 === false) {
    die('无法创建临时解密文件');
}
$__ql_clean_7504f5592d29 = function () use (&$__ql_tmp_7504f5592d29) {
    if (\is_string($__ql_tmp_7504f5592d29) && $__ql_tmp_7504f5592d29 !== '' && \is_file($__ql_tmp_7504f5592d29)) {
        @\unlink($__ql_tmp_7504f5592d29);
    }
};
\register_shutdown_function($__ql_clean_7504f5592d29);
if (@\file_put_contents($__ql_tmp_7504f5592d29, $__ql_wrapped, LOCK_EX) === false) {
    @\unlink($__ql_tmp_7504f5592d29);
    die('解密文件写入失败');
}
@\chmod($__ql_tmp_7504f5592d29, 0600);
try {
    $__ql_result = include $__ql_tmp_7504f5592d29;
} finally {
    @\unlink($__ql_tmp_7504f5592d29);
    $__ql_tmp_7504f5592d29 = '';
}
if ($__ql_result !== null) { return $__ql_result; }
return 1;
