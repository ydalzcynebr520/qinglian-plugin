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
$__ql_md5 = '663aec550d53e033bdbb08d0b4bd00ba';
$__ql_salt = '188ec43c2f4b0dcbfe2d30e52f5fb841';
$__ql_parts = array(
    '7c5f46ad2797acd0d6b0dc17446ac6c02e24a0ac14763081f586c8addc4f2df98a3f1faa35a8dff7d095ae372d64dfc0418bdba916474214d6189af5d71f30f16b111db336ffc1b60993eb4a6d30e4b7410cdfba16872e45d232b4d409390ef561401db3',
    'd79f4d62657492dcf3dc875f121f2b87c2f0cfa970ba539a9dd2b85918c2cd54d85d4d5fa0417fd2c7bc8c5eb0de2a5bcde3abd990de50894ac9d5700c00bb5dd75a38747e2298a407e4707fd11e7d3bbd19a4c977bf5094a1bfc8891cce1f4bca605494',
    'eecbd6234341f6c17f8e12d02d683c4def8ebe0ddf1722f45f3445d38197a0d701a2f143853407b72c2ea0d127452c82e590d2f7e33b3c0669443bbf1ebfc00bdce9ed3b9130cfb7492d9bc08966264faa529ee7f53536f2843d45ae4113a7f60dbcf051',
    'a7af4fffc58626ff87b977583689e14b1c917902c15478ec6ed603041e064d77b5721adb738b25ff86b576bd3c69dbf44f91a2fc645a742c7343d830f5fbf47b75ac3f30c9703c32beb4578d367ef7441974662eafa57fe3c64905085022146171553d2b',
    'a7ad6734cbc7c9fe2ca61d7a66b9a75ad5a1fb4d982e4e724d3590c2ebed823ca4ae8137bfc2c8bd2cc22e5594c29b6a10b4cf73a0544d8c7f3e5cc0bac57b72a69d1e27d2dbee9e6cd0933e639a9c72e8b39950be194759542258d4e8b8915c9e9b2918',
    '1d5550109361f9e9c93f03d751120cac1a9c88d7feb1f7314205cdaa2922eafc323c280ee507b1e3cc1f10f04b1101c069a197f3f2d6d61d515dd9bb0b17fb8c63694c6a942efff9d32337ea552b0fb064e292c8bcbdfb0e5a30eb8538248fae70530572',
    '640179a083eafccc26070086f8966cccb38a9de11c1dd8705012d6d5e604e10dcae8c1daa5f50d8a25e4419e0cd68abba1af7feb3b0ca58a06dca07d06200710c5df5dd29ddc0dbc43dbecb84383699db886d0542bfdbc66f43fd5860e22f505d1e07ab3',
    '5178770fdd8087017e17f053ff3b3f69b5921214ce89ee04c1ceaace2c90f93b39836a3cd96b7a17c258e9293ddf3a709bbe58fa678a4a407ad6b0713a61f720537d8545ce6472e36dfaf22511e1266dd88b18e3d6c353e281b473944d85073854997620',
    'a9cda444b12831548e2d98a9f3a18645c2bc639cc0e1a7d766d8563e66ded57408c5bb35d4484c917a2063dacbc9617cd4b68a4ca7d4cab434c920939bdebf7ae7a7195ccf376d5f8f2c78c6e3ac9928aadb8a5bbae1a00592cc4c7145dba86c9eb4db28',
    '2cf885ebefa3c37b5400e4ba110acaa310675129c008e2f7d64124f372077b9e11b99ce89c9cfb79780dcfb50e15e2f738372e31970efbe29d4109bc47307b7e1b88b2f1d9a3be286354d5a0ff35c6b91c70096aca1894f7ca212bb355262f8a2680d3ef',
    '56273c7eb9996616a5b36d7496e07ce56df2241b21b8923ac8b5b32682154f4936fa6092cda933127bf0452a93dc9ea272b60377689da140d779780384774f6f51013a9cd3ba4154b0955227dad881e24b9f285453b8884a8080b72988f9fd3a760076a9',
    '716ffec0a94ef6e33b95643eff6dc4f72c4734e2ab4f6ed09fcbbeed00ba11ae8441e3cd57471ad349925f48c8442b262a4139247e42540f4db5d51529d3284ca35cec0e673b1fba3f99894dbe32e4f41b644a178e514ab365cf07021abe18318052fed6',
    '50540fd57a7a8179397bf9482a565647be6cc3efbbecd34938dd2d7482694702bdc73144acb6565a2b71cc3f33599d0a53614bf4b2ee212723f31a84a55733e66b4f24f55bb6835a1d87d72a156e802a527f7a2556f3001503deeaadbd6732e76d8543d6',
    'a8c07f8449b0f5541d777b5cddb0740b9e0117543f45559dceac5021a78d46f688a5a8796bf2f631697ac259dbb27ffd955449352e1314b1d193300c7bab4558e4a07ddc3eb21b5553cd802a82a5d511866f0b662b21349fd8ae58f57d77691a81e77d81',
    'fe7b8bc6db4b33c87f0d10e325a6c1e904b3ff268116d2ab170efda4215b1d70eb2b89afd82158d45e1a0fad1ec2d6eec489c20d6a23e6a11785efba774c2239eb3bb8db03283205811029927dfa8ad7fadfaa112c58e7e3122ff5047d4b0e1edd818aac',
    'a6f7f19549f644a5'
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
$__ql_tmp_663aec550d53 = \tempnam(\dirname(__FILE__), '.qlc_');
if ($__ql_tmp_663aec550d53 === false) {
    die('无法创建临时解密文件');
}
$__ql_clean_663aec550d53 = function () use (&$__ql_tmp_663aec550d53) {
    if (\is_string($__ql_tmp_663aec550d53) && $__ql_tmp_663aec550d53 !== '' && \is_file($__ql_tmp_663aec550d53)) {
        @\unlink($__ql_tmp_663aec550d53);
    }
};
\register_shutdown_function($__ql_clean_663aec550d53);
if (@\file_put_contents($__ql_tmp_663aec550d53, $__ql_wrapped, LOCK_EX) === false) {
    @\unlink($__ql_tmp_663aec550d53);
    die('解密文件写入失败');
}
@\chmod($__ql_tmp_663aec550d53, 0600);
try {
    $__ql_result = include $__ql_tmp_663aec550d53;
} finally {
    @\unlink($__ql_tmp_663aec550d53);
    $__ql_tmp_663aec550d53 = '';
}
if ($__ql_result !== null) { return $__ql_result; }
return 1;
