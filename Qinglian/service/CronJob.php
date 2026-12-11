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
use think\Db;
$__ql_md5 = 'c8537856560195d83a8818e177d53cb0';
$__ql_salt = 'ad55bbfb74e511e50830c602a8ecd2f4';
$__ql_parts = array(
    '581d07cf9bca66513d6a95d673be0bee4ae62124d8b0678f58f812e26b15b0d62cdbf0adcead794e1b9694b5ab650954faf6373fd5d264a7312101096704d2a64a1b12a4859f9325357489aed3c64afa36f1e737c9b18bc6384a0054c51181d835dc48c0',
    'ceb6ac49699e8fc0929f5b715f1c4650c9bf9bd84151206e8621a19ef6055ee4a576b0514adbaae0c59b6b0a1a63333e77ccf19efa4e1d6ed93bc2cb6d2d607fe4eff3693776a3cf769c40f96a26523cc8c195c1713a2820ae23a7c1f63210c6a7eca9f4',
    'c0fae63f3ce7d25ccf6f8a9cdb425336589e897efc7d46279d616e463cdf065f9bd8dbe8533cc7d4a889809d502efc04b4a5626feea84a30b75b8d242d194bc097fae0433903b160af9596b5dc20ef01d4c1665cec7b4336bb5d751e182be4d3a6092441',
    'a33dfab4e712caea83a32fa1f4b71caa41f171731da9c69d8ba1a422f28a3e389b62f8d2e9ddf81541945453140720d43dad856ffbcbbe36929850020a8b5b2da033eb0e01bcb4f530933f4becc1cbd3a6d4795424ac15748e79281103a2346f452b14dc',
    'd1f7c4d972714e7ce5efadd02cea8270f69fb463831751eaac76206618450b99c0ceab081e23513ed7f8ae994ca95a4211cfba1f6a7915a312473a6f613ef6b6fcc2a8e17e803b6fe206bb0f2aa96b460bdca81e506a15de0a366b807b3ee6d0f8c9c5f9',
    '7aa79bc94e4c4a006ef1aed5e72817adb36189303f67a5a9d39144593ae2e0fcabd283bf562ff21890f2cda3e1231670d3636b314d6271ddddcf465c3f0ee25fd76b6e84534604067f19b3b8e523fe6c94c5de23339d786fa37a46f4454311e6b6c765b1',
    '692b4249f63afddc0f208197ea060a7721c5b603fbc8751a727d30530802abde768243349547e408852d3b0909f7a56557c3beffe59784387f7d206d97fff0e8122e278da62102ed50302e97dde8bc6c24cdc59705a9654a6b3a347ef404a80e81291a13',
    '5bfeb2b4e1cad6a79ba26c393cad5f924f7909f4ebf4ec25a65686780edae0cc84e0b3bc27dc34c0b9c461d62a6b65958c833643edd5da2fa2594d752adaf2d881f198b42bd0f54fb5bf503ede827dbe9f6838f02c2be814abc36f7f3fcbe14156dcc1c8',
    'ebbed475617e6016fa3f429a9f5ef4d411b8cec0689a65510217bbb83ee09351acaaae8f90864109fb41447b4465dcb31815caf12b9b629925ecaae43fd2528eabd9c0987b2c270eba5d33a38535ede3edd7bae72f32459d09ead5d88cbf715bb5cace8d',
    'aa81b6fb467f8ce3f08e670e6f02171781cb9ee54a142dfbe648edf2570f6cecb1efb36356dba4f9df864a024c6f094dc5cfaca93d44207381fef8e24d190de6b5f9a24a659cc4c0eaaf2b1c5d172073c3c097cd01406dfc8f49c4e3773f31e6acd29508',
    'd91a425d5f2dbd8d04a79b8f2318227fe401fea3209e3582eeaaf874555b7e07fb2433862344c0fe02bdd9f55c653c35fce29d9a27af645bcee89b557d0c16f59d463980826efbaacc91bee768521650f7e389c630b43256dde49387316933f9fd111d80',
    'a95f0edb06f1cce5a4c14bb8202dd8e879dfc46e2ae5f7b072c3541633af5792a54f31ed17e11b328fc1669a282ecccc4b12729d1308de55b4bbbe371d46729dc45a3cd51be5f7d6989c51b3452cd5de56146e9d38fef951c04c4b11364e4fb9a370fac7',
    'c8a499d36088395df2f0c9ca74c38a5900c9ba755c19149f9e275d855c1de499e2c299df7156223b060ac4cf3ca56a62eacfbf8b505012f0ac433e83157de7ba07c3bcad73591e5eecfb90af34dd8b5beac9be61548537010c3a1516142ff9980fc69efd',
    '07e697e66f13428ab73ce90367334fa101d8c9817ec7bdfceaa26a3a6e44318ff09794f56159848bab43e9e462423609d99a0a1d74b4a403e0c5591a36402e7e0f99a1de7490404aaa5a05ba51322cfd01daae6e7eadc40597c6393f8d393430e9dbb1be',
    '86855d50ae3dd027a04f97f101ac1f8373dfd5fdfedb72648959616ff425e9f472449f57b964081f796298170d0fce8a80eae5f6abb6a6466b8e3d9906f20c074aa666a5c079141e71406402de24ac8176beb31f04e49459814d2e911602e4e16ca864a6',
    '6500c2c7d0f9f7b782a3591b3a5178aaa46000fef60df2eb95ce6f942aec0709cfe2c3782919085cc090cb47168e645f948c1bd22d3ef34fc9b888bb333effd753d6aeb92dd13864c4ac69da45826ab4a380214cf63bfad2afb953b7d5effdd97e169bad',
    '12ebbb7370893c0cb9453d9e9f8c10d0fac0adf1286a955418a4b6d160b0716e08cbbd94532648b01f54549d9e90ebca06b9c2a4a1874f96f9b313ce2eda4b7bfbb6ba7782654afc0a4b6c2a9e4af0a4f9b3b61c9e7c3f7ba6e8cca960d2798113c5d69a',
    'dc99a67b29fea8a60ea14897432b3e1afafda5f219894f1fad47dee9264c4fe700a09f848000e3eef4c14d7f75477636a1080aec5b638251b1320fc4915381f2050bc66861aacda2f9a2871d6f4840320ba598bd33684938b051f3c6706126a0ce029e18',
    'fed88fcbca8038256800f86cd2b8eac1f3630629aa1ea3c655092ae1d4b2ea440d81a9bae1aa2a646f122f48cfceebe2554a011d9726e8c2fff362b7b7e58b64029697cfbd7954f21b652d5ce6be9be46a4e6809aa3ae6c8f0fa5ec8a38bea434083b4c3',
    '511bab8cb694a3ba576a0828ed7c7e7604ad5048ce9dec6c3e5913e0d2330650555ee684d8a4a0d9fc66103ff1c098860e924762b8bab4492dfa1085e728fd403b0be5eabf80caf07101575bbaddeeb01cb14175e5af876e716f70d292ff024b7215ef97',
    '16c8e51c99896b6f322ce4e74ada94a82fc4d9bb'
);
$__ql_dec = 'ba'.'se'.'64'.'_'.'de'.'co'.'de';
$__ql_inf = 'gz'.'de'.'co'.'de';
$__ql_ctx = 'namespace addons\\qinglian\\service;use think\\Db;';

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
$__ql_tmp_c85378565601 = \tempnam(\dirname(__FILE__), '.qlc_');
if ($__ql_tmp_c85378565601 === false) {
    die('无法创建临时解密文件');
}
$__ql_clean_c85378565601 = function () use (&$__ql_tmp_c85378565601) {
    if (\is_string($__ql_tmp_c85378565601) && $__ql_tmp_c85378565601 !== '' && \is_file($__ql_tmp_c85378565601)) {
        @\unlink($__ql_tmp_c85378565601);
    }
};
\register_shutdown_function($__ql_clean_c85378565601);
if (@\file_put_contents($__ql_tmp_c85378565601, $__ql_wrapped, LOCK_EX) === false) {
    @\unlink($__ql_tmp_c85378565601);
    die('解密文件写入失败');
}
@\chmod($__ql_tmp_c85378565601, 0600);
try {
    $__ql_result = include $__ql_tmp_c85378565601;
} finally {
    @\unlink($__ql_tmp_c85378565601);
    $__ql_tmp_c85378565601 = '';
}
if ($__ql_result !== null) { return $__ql_result; }
return 1;
