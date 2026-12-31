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
$__ql_salt = '9f00ee942acc78e15315b50f458cf374';
$__ql_parts = array(
    '27a1fd6c68a8ab0dbc623d3a3fa203149df381989788d3b5f62a23ece74c215734efe70a52af9426ab691a1b5605c830b9ed4adf98c1ad97dd3557c2db4a4b2d0c00ea6b698cb425b92f2d2c63f0df0c9da26aa701a8b88df20d5d8bd81f833308a1f85f',
    'e74c30d82bf4cdcedf5b6b094e65ef532059291b62d50d267bb2f5cfec7377020e262fc15203b1ddfe685db2259afe39555855377f9fe42b23b9fdd19d9262fa004977ad4214cdb0f88879d2217d04451e36554196beec2b92bb0db2da6a8f1ae22358b1',
    'a342242f35d477207cb742afa2917a78b51d4472b4143c232e8ed30a35ca9ffc736238f71684b72baeb1ff987a87a3eee02b6486dc31550909c5c5065e8ace25716c01354bc17cfd739043a39974bb84e74d3b9af02ff1204b90e53b43858463834d062d',
    '924844a32842cc0e0f1e0928fc8fb309376ebf868b3815acd9fd3589f2d788a58b49ec77220aae361f24f812f1caaf202bbabd7679551eaf82f0f66d1eb4c37cac08ee706068e0eb20f934fd3ac5bf1ff86db6b88551406ebe363d7bf7d8b1a9d94f3b70',
    '4239c7010b091cd74a6cb534e26eb09b7445219cc0e2f97d0b736390a52e4768efe55dea00010bdc5079693d'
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
