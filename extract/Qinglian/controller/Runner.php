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
$__ql_salt = 'a151e3ae3b0046f5c7570c47e3c1529f';
$__ql_parts = array(
    '593cf6bb91de2d1e7468ff6771cbc6c913b524b44147ef06eddf550eb8a25999030529c1c08720faa1632252eb707eb0f4cf10de385bfbf2a5ad6c19b794ff9355f03bb07f851e0c7e650bfcdecc9fe115c51fa1696a0626957f4116ede333753cfe12a2',
    'a3ae62199e853474b0a2cbf4301245e68e634f7e9ea8782116aa7fbb6a534ecb99e72a6fa57a4f5ae1bfeb1649151add46895248d6aa924de0ab8acd734929efec135e18ba587922dfd0a10e51174dee7e814b4ba1c67733f2bb8fd779192dc8c0fc336f',
    '8d5f2358fe8385c349871cb37b323e23eca46106eca649bf13203bb684fa0b0bba5a685adfbc8fa4528324d52d517e659cc23f21f58a7aa4643236b1d3d94a3aad6f3d71ef9ea3d739f381be'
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
