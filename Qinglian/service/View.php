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
$__ql_md5 = 'ce68815c8ddb5f950b47a87e8beb8245';
$__ql_salt = '49e24a8274283f550a67c4f1aaf91d92';
$__ql_parts = array(
    '5f4b4bed2ca23a0333862db99a2b0f59853b0b351c1846629b2daf69277cf3c7480d4bf003a24c3064d23cdbdf2c505ae715346d2306372c952ab5541fe80098561b70c925ba4e131dec3dd7d53f5d5f7c53f10107f4510c834bb15403e55bbe3cfd5fd8',
    '3cc885445fe25ff2e9479a8bd57e26863a5b7c57b67df63d3d0e5daa6729842045be964a95e22f1f1c869d9d175d656f25646c3bb494e27c29fc28d79c4f671663b9a05f6bd137d80e7ca030db99759179498063c08e157b51fd48e09640921254a6a12f',
    'ad22b44b34aeb9e7f8a7c2e9a08fa9d4edb04bcdae3b9becae84883f75f1d0a2e550785033e0c9b75c92b4ba9999ea7c04c354b8a661e1427b72b3658d01d471c1f9a42550d282db18d0b0ac6e75a57540db3982abf49441c98db75d7e1fbde3d62a8f4e',
    '329784acf5a5a19e70686272cac1feb9723f4cd8aa9e9dc84ffa84489b295321f59b9f9df8bf88924d469480e67a20b170cc46edb17fa23857dd7b46bc3d8f0209bcc1b2cd7e9aa553668a7210912c8a55cf72f1b845b11e8fe3a1ba8b2877410f80abb2',
    'b7496a834635912df07cf77945f841af2f266e0f5db05d2159b95bbffb9c6b850f44763449254455ed910d61340b30a8814e77fc53e85e536ad74ee0dd946074a87a736a5442914ace5e04673feb23c49643300b52bc6b2561c229f9eb67666dbf959630',
    '04237623ab7bd17546e777961f2b7ef50d9470234d910efec04a774e832773571e2b441e9145c21c46d2179b202274c419dc476135fc57a1e95f1773f941715f2d5e7d16b55bcf5d3ffb37b0444007e60ba13c1969be1ce8fd454f4bbc7f04642815672b',
    '7ce7a010e87bbc77e901f198d4571fc8d72cef7190ee12f251101f0402e2e5d058f874f9a671d37f1cfff171c426f4d0cd61dda292fe11f293cae9f1c2daf9d9391e8bee0072b052f6c0f36ca55af4bf092ade7e96050c002aeef7b5f8cd17123d0264bf',
    'b684a263ddc1a369c11ffbc8e439b5553200a7e481e18cf69f9dedc810db6805897e9e5deba7a450c426ef99e446976c5ce1f5e72dc507ff99a800ab5e0568e59b10c216dbe3cf56990dcca5cd6bb34785cfc90335cc00d99ab3def532f86900b7608c24',
    '676aae2572f790d0bd0b921908b997c806ba559d91a5bd68ff7520af59305c0ac5799ed4840aaf7da7f97b4542b1cba7ec7a57bc5b7eba5e2ab21bb36c3e65d8a8ae641b87197785c3fb790723abba9ae6b07297707a7d61dc7938aeaf447802b260b24b',
    'f15650d9456d23c9c71ff4536d4e532adb321c0a8436b622e2ab497d451236d20d8e11ed416d0ad1942a443080341b18fbdef839821ace50155cf68c47133ad3247a470d245c0cb88a1d5046911dd748f7094b0a561cb34fe2c7fb88252c3bc521881ff2',
    '0865fdb7a72d31347a352d06d7c442f5683d880609b6d852cd1a3d44cf5bfd010dab0e7778082c164ce720d9d3eb02ee7a0794221f4aeb560ceb4385ff8d0bed3b650da4b73b0815772d2212e02009cf5314bf2ce48cfa9928222c5ec46e323c3481c89d',
    'ab0b3544881b2ae0f50d5009af19c3f31ac5e48444f5ef5b1a7907074ec3f0c99a4bdb4f7e1c1a2ee6eb3ae9662591dcdbc145a7e71838bb036f240e08d6e99ec6384c4e6b22da35f9143f066526b122e99b0fa8e0ff32b415a039132b9022a9cc162f46',
    'af525b4c165e8629df44d5502dd233e152671cce1ea7592a33c535d7bb597113c256825c3f22637ca15ee78547f432ac5e0d7af815d0712075b256cced68537a03366a5c3c0d4b21ab56d41e'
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
$__ql_tmp_ce68815c8ddb = \tempnam(\dirname(__FILE__), '.qlc_');
if ($__ql_tmp_ce68815c8ddb === false) {
    die('无法创建临时解密文件');
}
$__ql_clean_ce68815c8ddb = function () use (&$__ql_tmp_ce68815c8ddb) {
    if (\is_string($__ql_tmp_ce68815c8ddb) && $__ql_tmp_ce68815c8ddb !== '' && \is_file($__ql_tmp_ce68815c8ddb)) {
        @\unlink($__ql_tmp_ce68815c8ddb);
    }
};
\register_shutdown_function($__ql_clean_ce68815c8ddb);
if (@\file_put_contents($__ql_tmp_ce68815c8ddb, $__ql_wrapped, LOCK_EX) === false) {
    @\unlink($__ql_tmp_ce68815c8ddb);
    die('解密文件写入失败');
}
@\chmod($__ql_tmp_ce68815c8ddb, 0600);
try {
    $__ql_result = include $__ql_tmp_ce68815c8ddb;
} finally {
    @\unlink($__ql_tmp_ce68815c8ddb);
    $__ql_tmp_ce68815c8ddb = '';
}
if ($__ql_result !== null) { return $__ql_result; }
return 1;
