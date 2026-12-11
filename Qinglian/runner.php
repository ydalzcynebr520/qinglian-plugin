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
$__ql_salt = '0e2c4d91049a9a4030c9a2ce76fc741d';
$__ql_parts = array(
    '3ec72d34e0dbe144ac189a6773aac721ed4c6ed7ca0ca34fee6ce671a9e514a93c191f3000e3fa49c03cbd93b647382410bf56c4ff1f99740098e162b4d2428c08c917d2d6d2ec749303986b6b80c4e5fab757fedd07894bc592e485a6c507830ecb2417',
    'b7c6b131721e8e62878d1025037535b41a0a964cbe59d83d9fb8132cf10defecdacadd576e13815f7b50ae0f1b9a68140f0c349eb07ee7689eeaed77b70dd701e20cc42f9829a35f7e45afe7d8965be30ef37031c95bdb7983aef598b304da27d7b5e859',
    '8163bd87c09eec5228d597fcfd5aaa770ac4e981e0f25ac5e947385dfd10ed6eb554aaa5e4854d6064c686ec4e28ce7b25c6e88fe5f540c7eb433764fa1b187cc346db72c39328675b74d41d0a5bd3940be023a9c7142dd0443f3bf2235224d7ad42a9b0',
    '4546d7c9af5413c19bc953f163549df0346ab148d5a08bcc7eca7659e7c219eb4a45a0cbc935efc379b831f27148ad1854708128a0a7a9d77b6a74593dba572c3a58bea3c021ef8986a4325a8a5784e04562d944a5df8acf989b9107f9ac5ffd271e7da8',
    'd8425aa190d900027645832b6986d465b977b2b8ae987e6007dc49f03aff8cbac64c08987bb063297a45bb4e4e8fd465ebcdb9dedb9aa2f64fea671b3c21d0ceb7fe5170a99360f28f5ea8264c79c00ad18ab9dc79a986f50cdd67051701d3d9c26e216f',
    '85c634016a56721c32b5d3f7d6c6b1d29594d44b51b231f03947dfbbca290e7d64a75902624b99265c81a12d7cc1b2ca7581784b58b527063ef26b90'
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
