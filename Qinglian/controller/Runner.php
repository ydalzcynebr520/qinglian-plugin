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
$__ql_salt = 'd0e5da01a81923dc24ee533c0a0a9f95';
$__ql_parts = array(
    '010d609bf75860e1ffc64d1c375904161130e7e0be9ab0966bbf0c49b74b60b95b343ba16a0d6dc516c96c2525263c2bf256dbcac38ebca2238df55eb839fab30d41299029ff4faf09c74147145a61fe0f40ec75d677c576139f1851ee0a4ed5244b44c2',
    '39281df42bdb6a216a5489393695f81203d00eee1cc83364179594db428058eb436175a230e4912f1b29291b4f92e709cb9a139854ca1988e19481ed3b7a7fcf969521f54f06477725266323579010fa13b20a9b23a63c76f36484f7316a7be81a7a6ca2',
    '22f57103343943404306d787e8dffd936e842849eb4f60df6b5151d62e744ad825fc2e051912515f4c0aefe9bac0bdd51ea24a5ef66b6fc41c7f48d17d530bed42c5773e2930652c337ab692'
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
