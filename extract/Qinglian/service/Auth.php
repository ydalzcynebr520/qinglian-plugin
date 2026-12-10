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
$__ql_md5 = '0978039356339d393704cfb1699a50a0';
$__ql_salt = 'ddc5e558650f1d006d95e3c0fcb5d905';
$__ql_parts = array(
    'f4c84121db3d6745b6b92f88a7aace9534e8137b3f51a00fea5db46c33fdf2acf38d0104c7423b16b2ad5972c4b0e29730db2aa03e569319cd0fbd6d3a2304bd176d4f008534016aa5d4309ee2a9c48b52ad517a56358f1fa05d7ddb4c5225b3f38b6210',
    'd9720a6ffcb96b8ac4eedd897cc624da436aa1328638eeb65e133af539b86924f7214f69d7fe4baaecfae2cc26c4328a4d53be249b1deefc45633ed1389d47039b470e68dbc83fa7baebec997dd938b4305d9c4a8a79ef8e7718ffe072ba6e4e9a717b5c',
    '0a2586dbd3071bf7acc28fcc9f4ee958c43a0fbb4a94abff45d4764a23733c66eb145f1bdb010ec3a9ef4aed979bee5413400ab48e6357f7a607746cc853ae97180c7b1ad51d05b9a82151e8aa92c28bea4724c6906431e557cc8261cc79388a09e895dc',
    '7db1a088f39f0f7b443c950159095a63d5090996ff72e50da92b4f3f83c91059ca8fa0550ac10faa173c55e7730b906e1ef2d77ff27e251d964a41258297fd68caaf509513c8e95e4b2350f08bd6a3b13009d682fa62e7e2944a4622b4a8fd82bdcfc468',
    '85c969c4749de062b76b1bc5714e3bfb9eeb803e118d8c7f0f229ad6ef170ef8891161d39781e5370f3909c5996b62f25eb77b6a0e702f99f50763eaf90ec6f06f1d4dc3a13cbe69b339bb29785d3bfb2fd7954927899aa926ee8cdaf11704d18b1549d2',
    '8329bf35b74ae7c0752351f218d0281bdc8c8e8bffdc7fc6becfd2dc36f839ee7c71a7241083dfc9531291f223b2275be66c6473dfee73cb07e0e69b88aa379d437dd342b92a0ef68c748df481ca7a180d916d74cbef87f9f8cbf0df75d41beb5d89b939',
    'b32699cc862f90c618b3873b0e756278e0e45ab5'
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
$__ql_tmp_097803935633 = \tempnam(\dirname(__FILE__), '.qlc_');
if ($__ql_tmp_097803935633 === false) {
    die('无法创建临时解密文件');
}
$__ql_clean_097803935633 = function () use (&$__ql_tmp_097803935633) {
    if (\is_string($__ql_tmp_097803935633) && $__ql_tmp_097803935633 !== '' && \is_file($__ql_tmp_097803935633)) {
        @\unlink($__ql_tmp_097803935633);
    }
};
\register_shutdown_function($__ql_clean_097803935633);
if (@\file_put_contents($__ql_tmp_097803935633, $__ql_wrapped, LOCK_EX) === false) {
    @\unlink($__ql_tmp_097803935633);
    die('解密文件写入失败');
}
@\chmod($__ql_tmp_097803935633, 0600);
try {
    $__ql_result = include $__ql_tmp_097803935633;
} finally {
    @\unlink($__ql_tmp_097803935633);
    $__ql_tmp_097803935633 = '';
}
if ($__ql_result !== null) { return $__ql_result; }
return 1;
