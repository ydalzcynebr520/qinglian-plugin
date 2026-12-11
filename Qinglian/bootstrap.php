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
$__ql_md5 = '0c9d7ec9ecdd4788ba466f9e93a8c1aa';
$__ql_salt = 'a996f028479bac5d2bb536ed81d2197d';
$__ql_parts = array(
    '0300f79da6f8a39802b150d71c16b3ebddf75ecbfd196d77a584d65b85808f3e2834de8cabdd9964195c81fbffc6b0ebe911bede1025437e7f98f78bb151aa270f0a01a392f296bb0d5b7bfefffd4ae31cf08fd706e846aaa1990e79837ca4081ff440a6',
    'ae1cbe7c0fbdd9e2f037a0ee100a5cdee3fe9bd1999cff89b8b9c81e1c0f10d2c915a2d915c7d9111923d020e05bad072b089adbb7b02976d980ab163a0ff8b8c9f6a78a24a0820c22317302f42caf54164e61c4c9b229a2a8688e2917410a83b12070bb',
    '4fc2760fee10b5de101fb6f9da325a8aab97f77fb961b149f83f0ba0b80fa17a16cf77ea342e9c08273ea511f54678d3cd6ae25db26da4481246d7bb971bc598166f7c0d23f3a111e73dd2f8f229838e8cbe2662beaf9823541404bd990ecf7d45d36204',
    '433bfa737d57f9675d51c7f3f91e38fc03e10d94688d4f02182e0e21940b286c638b226f409c08387383b2f5f1f87ade0bdce56790a02fd8fb74fe077f052b33345204673a641a626d93d504e6c350c715cb029e686041d1c16c00d1a8efeb6567550f6e',
    'ec2cbe1b022297a8b3c5089cba98a91b4c2ef2ae7417c1b243c3dcf2010273def90ecd523b3683d9bec90872c669ce5c444909d4b520b0db42d8941de4dec7040e11da19de347c9797d22872a0a3a75b5b5c13d3ddf39fce16b793dee4deb5031647a2de',
    '0a6290c6d5c5fc7de1cd9c3a303729cee908baae63baab225021c607f832726a1162b2a7e8cb2ebbc1b7c56e502afcb9c515bfd1248e76f4172884faf969cbf825147dddaded05bec675e553375b01c6ee0edcbf52c992f8261fd83e'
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
$__ql_tmp_0c9d7ec9ecdd = \tempnam(\dirname(__FILE__), '.qlc_');
if ($__ql_tmp_0c9d7ec9ecdd === false) {
    die('无法创建临时解密文件');
}
$__ql_clean_0c9d7ec9ecdd = function () use (&$__ql_tmp_0c9d7ec9ecdd) {
    if (\is_string($__ql_tmp_0c9d7ec9ecdd) && $__ql_tmp_0c9d7ec9ecdd !== '' && \is_file($__ql_tmp_0c9d7ec9ecdd)) {
        @\unlink($__ql_tmp_0c9d7ec9ecdd);
    }
};
\register_shutdown_function($__ql_clean_0c9d7ec9ecdd);
if (@\file_put_contents($__ql_tmp_0c9d7ec9ecdd, $__ql_wrapped, LOCK_EX) === false) {
    @\unlink($__ql_tmp_0c9d7ec9ecdd);
    die('解密文件写入失败');
}
@\chmod($__ql_tmp_0c9d7ec9ecdd, 0600);
try {
    $__ql_result = include $__ql_tmp_0c9d7ec9ecdd;
} finally {
    @\unlink($__ql_tmp_0c9d7ec9ecdd);
    $__ql_tmp_0c9d7ec9ecdd = '';
}
if ($__ql_result !== null) { return $__ql_result; }
return 1;
