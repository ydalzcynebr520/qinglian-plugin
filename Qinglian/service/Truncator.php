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
$__ql_salt = '4c3ebb1bf9e430435f90549a72530d9b';
$__ql_parts = array(
    '28d239fd42980254ecca120fe967c376c6b364d36dc50ae947fd3a9f753d83aed12838c5b48911791acc143b2c6bf397d5ad652074d2040a66d612a55319b84ad9d3f804568b1078063823150f8cc6972751a4c4903f11e97ac210a8940c8ab9090c0503',
    '1c1480e64fa26fa887f496f24d0c135efe5d504ce193a2c5b068e91b3b7e6e55de267e09643c839e931c62ba44f5e35bbb5873912753a616fc7413109b95a75ed51c950e64649ea6752748cc2df8c361ca5f7292e230731ed882050d3e98a16bda168be2',
    'e6df1efbe790b046b38e24a149ae0c1127cefa9751d87f35f4e4e9e5358af085d7deca04fc48b027ba9654c24eaafbdb48d01f8050fd7435f10f1ed12891e62cd4a7dce9e189d926a79425c86ba0f51425afc46654dd7f39090f06b6228de624bda7cbed',
    'd45f78369b5fe1c51a6ac8b409deab40109c5839bab5bfa6e3429c047c65ba9db10d94318e5347c4e48ca8c9fc6aa543eb825857b5729b9d584293026ba0bbaace3d7eee7d36f280f9d38fe0f0cbb64c1f9c3e55a7a6cfa05b519be3b98299dc974b8835',
    '991b6bc01b9bb0fa3204b28638fa091ffcd1daa22d2fe727c5baedc1d771945c99516d8a58bddcac3d99cf5d34025162daebd68b1b28cc6989b4abf6fe63c6619117318718b0dec610fcd91e5ed54b49eff9b9c5775bb820b1fad7eff4579328ed776dee',
    '0a9fb4c2e480d82d01d0e3357ab7a882093698e68d9e86c1a529c2e6c83ee36aec92d1b855d1e026f593e659aeabd0a61a5389108a72c0c8a33a9d0f7521fe87368eb0d40183c0e52cbc5325d6a6b48e1a4fb3f58d6b8f92'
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
