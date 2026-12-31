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
$__ql_salt = '14e0a5eafdffc9a1342274b4137d1901';
$__ql_parts = array(
    '98678abcc976468c397239b25311d77689147bff1e1b8652791d03de889ce1508ff2cae9d5795abf2d764fc8f04beb747d2782141f0c75547e4ffadf8182d7617b1294dd977f20732a8f36d41612bda89f01b9fef7ef7962b31d3a89a7b3b64f8f24a9ad',
    'e7a7298879f061d01873d6a8a7128c4624208b75f3782fc483b4c7519d1da0bfc9f870925eb341f0305fe9edf1109a162e1d905fee5d2f8e9cc4cb759c3882e0ad922d8f5a814df16676e3b8aa0d90284f13b20df7392efca2b7f244d61ba3a9a8a85ca3',
    '8bec8825a772141ad776f7304084c39b157a6e2deff3bea3e131bb2df5ce5bfd6add6de59f7805e6de43e2513855c08fc6803326b3c40a9b02aebd07da2e8dc09dc571e0a9a40ed8db55b9544958ec48f7875914e9c32041bb69c706dec057d18c219726',
    '414aa96bc6eb6707e5f6bb44ca4925b1ae689a325bd5aea8bb502e6604821ea3f6f4a976bff56716f6f67b22a04befbc6553c4db56d96e78c471207c055cf392f61459b666fc81e2eae97e359816dc638b68c5e65e05acc7c671277b3363f3b80134cd8b',
    'b875c1305567c69f24ab5c17caaf28970244cb2303e66dd690e98c1c4b9c171bb45dc967364bc37abc792e17e2caf18ec258b007fccb4ec07abc65103da5bf13c251b5374086e8a420797cbbc3bc2897d338ce24f5b27bb0a9b59a20459cfdb2b669e166',
    '226f9578e88a1ceecac2de56b42beffe0ab36f927c9375008238dbfb0344a1521d27cd699f4324d7acb39e56c719f0bef89385aa5ca981f53b67efbcb55e9f2962330187e66a35a8b3d59a58dd31b5f5dbb68cad50a88dcf4c34e900c828b3573c4f9b74',
    '066674decbd0a122bc52d2d8dc9c81af659d64db'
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
