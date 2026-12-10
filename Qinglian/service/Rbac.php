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
$__ql_md5 = '683fef947dd251825c48345da2c4d29a';
$__ql_salt = 'b9cc01806095403b6a0e952b73789e0b';
$__ql_parts = array(
    'fe6fbee7150e4b6c2ac2ad6182d305cc394161af409a553c413663ada733244065f4c1c6270e67432fcd8d6ce0a031c9625e217a49aa651b3e0d42a58933110b056be3c1f45613610d91bc41e57d3cb41c3b477656cf53415ff65cb7c034fd162e01c680',
    '1d463b5b4f02c38dd8a65dd0746d40c95aec24697d153bd29a382e2e1071f4014374662122e1ca8edf005e0f7e7958ba8793623d52443fcea4833d422122e6e51f203d1f2eb3a01aa5cd67c7347f40a87dac7314832c66c5db6f6c433e390ffe6c3f7c68',
    '893eddba23e4b549c2a9d309c4dccbaa988dd10fe7ab59725e7ee1dd8a7dc45f932c11be31dfb22cbd9387f99bfbc062d476a401f4c0b3ae5e79413a785dcccb5746e39552fea050cecca7e1c5d8a376c676cfec28a084965fce4ddd597e84c295fce6d1',
    '8f66ca7b2cfd1a9d136cfad804ecfb827be110d9bcd697a3c0b7e22e019a8114866bfe762ffe229bfe8dc4b4dcd71d79462af1f12fd57f39c4e8152bbc9938b9a5622892e9df066d203a04dcdde428454527dfb4c6ce3fa8b9ea25bd069a6c2ca565d07f',
    'b5b5a0469ce6a482b867dcf2f8ba63639ddd534d8ecbd6728f342d633e1fd61fdfa7ab11b512db93bb77c63ef0caa0768f7cf626abc584dd7b3214b82f51a41fbfcd92f1d51eba82e0778f3e0cbb73688282f046766dd6ba8301376653fdc447b0d7ac4a',
    'c736f4a006d807391dddc1d4b5f8708c97feeadbc4771caf7227a16abfd6f151ce45e1a5eddefb5266d599a19db87b79e3c2b510bb353cf88128a938bfd90824f36baa9bc2d3de441dc0edd09d0c7a84efbb000ed2753cde8240aa4fbd100721bc20e3c5',
    '47434cc1c45b5d341f718bd02d2a741018f69440859340bb79413497598b62044d1d74ad9a575130720690fc1428587628a5c465dc900dce566e329e4abd6f165b1448a3a32a27332f18e3f10b2a210c19c69a438a8e6cd3535c329767a9161752057d8f',
    '4a30fcd029e68085e3e9e7c5e69e3b30aaa72b97091de741f274fa0eebbe0846751014ccddf68d41c21ce606c5787b17b1561a7f0b16174622432bc326f2fb51660514b8bad2ad95ccf6f8c1cd966622ac490a8116e92772216602c10ac1205d520eb9f8',
    'b9b36f86b9a8f4a2a66e41958715e75ac2c4fe22c813e1e4f4d7db1421b6c0b4a0b5707a9cadbeebd4881d0a9216d567e6e7092dfb65a6c2fdab0e1a1edbb0b3afa38587b4c9e7e4a3362fe77e47e95cd7dee47be04ed5e6bcd8d85144e2ebad06ae8e66',
    '5a617eb85d26fb952e39b413c57c8138b4f68d5fa767b1e4d99a8667c67338209ab579c68b24f7c0d1f5c113939380ce73ce5c99bf6ea8f0e99d557969760e477faf7ab8573eeec4d9f858eba69ab5da93e4c45ea25ea601'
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
$__ql_tmp_683fef947dd2 = \tempnam(\dirname(__FILE__), '.qlc_');
if ($__ql_tmp_683fef947dd2 === false) {
    die('无法创建临时解密文件');
}
$__ql_clean_683fef947dd2 = function () use (&$__ql_tmp_683fef947dd2) {
    if (\is_string($__ql_tmp_683fef947dd2) && $__ql_tmp_683fef947dd2 !== '' && \is_file($__ql_tmp_683fef947dd2)) {
        @\unlink($__ql_tmp_683fef947dd2);
    }
};
\register_shutdown_function($__ql_clean_683fef947dd2);
if (@\file_put_contents($__ql_tmp_683fef947dd2, $__ql_wrapped, LOCK_EX) === false) {
    @\unlink($__ql_tmp_683fef947dd2);
    die('解密文件写入失败');
}
@\chmod($__ql_tmp_683fef947dd2, 0600);
try {
    $__ql_result = include $__ql_tmp_683fef947dd2;
} finally {
    @\unlink($__ql_tmp_683fef947dd2);
    $__ql_tmp_683fef947dd2 = '';
}
if ($__ql_result !== null) { return $__ql_result; }
return 1;
