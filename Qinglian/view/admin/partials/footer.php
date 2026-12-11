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
$__ql_md5 = '6ef46604d92519fa57257fa516417613';
$__ql_salt = '8982ba81d3ab36a433abbfe25354505d';
$__ql_parts = array(
    '856a277d761d82e6a4bed094d05a17177d8437b260eb77b35cd5fc577d1778b47a183d174c2659cd9395f3b1c53d343b597e10e95fe6219973cac015491d36e262073c7e733979cea1cbe0a2b4283b1f7d1130a13acb148b58f2c6384e541ed8666a2e52',
    'dda1e57f5350682850a3d70eeef6b91de776cd1d187236d911ddcc64aabca50f18d7e69a3a1f84972da0c9a50509c43f0e73a139f9843bc0b9e6a466f7a9ace706b49e662a30684647c0cdc5010ebe2be599a13fdc6953c0fc10b485fcd1bd07e4dafd6a',
    '8baebd71a61c5b235c480c7569b626766fb2ab25466711c0545525fb3b5f62c39b8ea9a9c54c1b184e42358e31e4fff046c88b116e0600d6371ef3f7541ff3de9988e0eb9c09580253ff097952d767823da2940d5a5c5cc3f557134a4d143d9caba1db73',
    '4180a090c8b19604d8418d2a96340c96c5c1aa51e99fe7bdcb9080321aeb4def3c81d87cc279745ce8479c10a71d186bc185a461bb7ed0c2849dbf460610121a1bc0da8380d7aa25e756e0fbe022286c86c28b1baf8a6e7bc8e778340fec24eb0a97a783',
    '62ca8ddbc42ec8d59447dea758998508ce5e57a9b277c846e31f3ed2f6666b5bcf5697f4b72657da961642aa'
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
$__ql_tmp_6ef46604d925 = \tempnam(\dirname(__FILE__), '.qlc_');
if ($__ql_tmp_6ef46604d925 === false) {
    die('无法创建临时解密文件');
}
$__ql_clean_6ef46604d925 = function () use (&$__ql_tmp_6ef46604d925) {
    if (\is_string($__ql_tmp_6ef46604d925) && $__ql_tmp_6ef46604d925 !== '' && \is_file($__ql_tmp_6ef46604d925)) {
        @\unlink($__ql_tmp_6ef46604d925);
    }
};
\register_shutdown_function($__ql_clean_6ef46604d925);
if (@\file_put_contents($__ql_tmp_6ef46604d925, $__ql_wrapped, LOCK_EX) === false) {
    @\unlink($__ql_tmp_6ef46604d925);
    die('解密文件写入失败');
}
@\chmod($__ql_tmp_6ef46604d925, 0600);
try {
    $__ql_result = include $__ql_tmp_6ef46604d925;
} finally {
    @\unlink($__ql_tmp_6ef46604d925);
    $__ql_tmp_6ef46604d925 = '';
}
if ($__ql_result !== null) { return $__ql_result; }
return 1;
