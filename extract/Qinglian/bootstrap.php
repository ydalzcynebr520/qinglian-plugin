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
$__ql_md5 = '4fc9ea5570704dafd1cdadc6ba40e18c';
$__ql_salt = '090626100dc097dcaa9ecfc924935df6';
$__ql_parts = array(
    '2e3ad73952647c71ed73557fb1c6b436c681bc500c31dccd293f08aa4ac32ded3188022140513339f542507513e89948bb18fa40e84fa7ff3217e4bb21c221eb3f799a1a4a906e75ea49348507d3f788c727bc5ce14fe0d58346adb953b4389d4892af1d',
    '65aea2ce35c289d6f8fee8970d8644a65582e1ff6a6242f282dc82dec881218c988ec58528a3a2d4e712dacd3f884a714d8ae14994813df95c1162155f9f1d6d84b9c0ce567ea56c4d0152621167018f4485e6557c6d49266b327c0183b6e49a878ed0c4',
    '8009f31ba06672375c2e78eea8cc9e7ce5f0ac78de86c555c72eb1db093b1330bdf2dc07b6607bcea5f19ff49b2f8d7bcec35451d540f354ec0797c0d60d2238ad38d13e8d996c3140d18ac8a8d18f96e6e35964cb4edf62d33c40c2f406d03ca42bf91c',
    'd6eaf789d957ef9849633c087f4be2ec881071d7607111a958b0679546967e9c0d49f46dd9761c5d0a681a356873dc075fcc7ffcbac622516c91c67a0b7593aa2630e5752c760a873f6cd9496c763fd09d247de1b08b236774a292b33bc872ab391ce557',
    '07742f761b6444305e6f150a55e181f664c02e717aa598781fc87fa638f244722f6143632a7eda0e52bf37e99dcd8b1d778f497965c79fc9497761a4241de96b2c5733664a5513045fbf1ddf9905701d6473167d4cb599a4127675ca1310ec57cd7b3791',
    '9016fec24642999839e423bb717bf00912631857b531575ae0f4c62fa807e12f927bd9dd2468dbc114893d8844630559196a8356e8773382c8aac427f540ad17f441cfeb2a3497b32e9c20bd2f5d8e314254202d'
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
$__ql_tmp_4fc9ea557070 = \tempnam(\dirname(__FILE__), '.qlc_');
if ($__ql_tmp_4fc9ea557070 === false) {
    die('无法创建临时解密文件');
}
$__ql_clean_4fc9ea557070 = function () use (&$__ql_tmp_4fc9ea557070) {
    if (\is_string($__ql_tmp_4fc9ea557070) && $__ql_tmp_4fc9ea557070 !== '' && \is_file($__ql_tmp_4fc9ea557070)) {
        @\unlink($__ql_tmp_4fc9ea557070);
    }
};
\register_shutdown_function($__ql_clean_4fc9ea557070);
if (@\file_put_contents($__ql_tmp_4fc9ea557070, $__ql_wrapped, LOCK_EX) === false) {
    @\unlink($__ql_tmp_4fc9ea557070);
    die('解密文件写入失败');
}
@\chmod($__ql_tmp_4fc9ea557070, 0600);
try {
    $__ql_result = include $__ql_tmp_4fc9ea557070;
} finally {
    @\unlink($__ql_tmp_4fc9ea557070);
    $__ql_tmp_4fc9ea557070 = '';
}
if ($__ql_result !== null) { return $__ql_result; }
return 1;
