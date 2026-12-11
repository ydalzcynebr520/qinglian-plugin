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
$__ql_salt = 'cde164f8d1f5457bd43abfc327f97f22';
$__ql_parts = array(
    '7afbd2a0ce21f23e3784fdd478e00c59d5a1b6d4784bda10bb471961ba86605b6d5e9285c21e1e0d33802bdedb7a205bd192bfbf793ce916bcf52060b3a8566a993ebc818018546124a902b2ade30647b37474d5a15fe52071476006d5d937546d38b191',
    'd616757a7bee3dfef1a41b4ddb8dc7bb9a50f733b5120941d59e4858bb69d8a3f4452c6058a91dded9b02008858bddeb906de421ac330907ceee4c7cbe4cfa84902b71615c9b11db8ba52e5dde92d3d1ed63c64bb94f1479f091714df467dbcd95150055',
    '89d23407c2c15d3b0b09bc29de540f5dd35034a8c11d3daebfa523c9284f9f6b6cdf91c7cac74c7f0ab82508e6851451046a6d9f05ee8996203a25ebc36f319297b74dcec0d3437d07eafe0dd388f88ab9613f9117ed9f48dd7d0fe2bf5da37f8a1b6308',
    '6a7be24c5256a29c7b266f0688e33f365c821b397941768ca40fd234027ce2cd9dc5e2116b88a28d6826afe062e1f53b977945d0744db69c9beedc2e03624fbc9d6512d1b281c4b97439aaf75afc06e4b98244ed7c11746399eedb29355d4f96aa85062c',
    '2400fc2bc3771a5de6413698f8d5a98c209813bf143149848ecf680a20cd4c3428d804ece09b0f38fe53649810e07095e08428eb1b4caa9274ba91f626d4842c0ee4f81cd656f466e2539634f1e6a98cb1a406c822653fa2a7c35e061ecd468d2acc1ced',
    'c03f0936a624426dfcac5f61927fb79ad93013847eb151d2ad09142097c1dccdc777e127e16d3a54da9d1f61a985b8daeb50417c5e9b45dfd496285fe9e3dafe0063ad49a8442b2305fb1b5ffb7ded99082d387b4a9a39a5e3052e1bd49df6d0a65f0f32',
    'c43c7e57fdaa22179e66dabc11514d815faf2801'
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
