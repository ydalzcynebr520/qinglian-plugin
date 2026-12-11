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
$__ql_salt = '02bceb4b4f1a60a76b28d1cd18be20ae';
$__ql_parts = array(
    '04bd9354c533da50af414e55247af1ae68ecbf3d57b1a862137136e32b2f78ce5ba2b031b733b667aa4e6e603eb545af3fb77f6c62c1980130ca57eb052f8579fbb98e36e42b82458c121b3547d8509605d2d9683da8a25b0db14d793430a9a81493ab0b',
    '0d79a87fc88362797a0d69b66b069e5b73c5d7732fd02c9c1664ba9c2ee39b74d34bf545a5606b7a7dab6aa961d206686efa912740012800281fa9b01fb0c9500f5fae3ba932812e47e653e12bd49e7a5405c04e11e9710b5733f8b140aba08bbc80ef8c',
    '08bdbec6c139c9e7a754159b9b43fac48652a049737f05e46cf038721acc31830eabb2d2d3369e06aceae1abc4240d8c6239cd37686c3f206cebd8c528ac19a7dac5c4a9b417b4f29b3141d3ae3ff2705839a22eb48cf0286920ec7249cbf19e1c7bc5bd',
    '318bb661f9948ccbfc8347d2d6af3234f7059c67ca443e18b00e4f127c19e22824861258f69384cd156675ee0e94103bd2be3d5f154356c6941d840f411a17c50377146cbc3aa0fbf7a135c60ba7f58fd1bb4b46c05c9613a91b74e187190b20038cbc5d',
    'cc60e278734df17c8624ad407c8617f1832ffeda3e9627960ab38e77e036c239a24e55a3de390a698934b3f46476ece8910a5bb11b9cf1b9feb1b3a4cdfcb839c228f0c3be35eb7c6e347af4888707f6a0f441d146b427de06829872b158d8e1d13e567c',
    'b05d45ca9413d67b99c92d66cf6a45ff87c777ff49f8fb9b1092ad44a67b73dfa56e30bbbb21f284f2d1452fa72a1a06330324ec42b6db04df919556a6805ef6dc4457c5f0180f9299e48142a75e1bf73f0a71f24bf6dbf2e059966da8695d0f9377169b',
    '3980798b481fe9a63dbfe243dd73c5349d75735423fe54d944e88a6972e4af3e3bda41df1623e5a26cb4fd67e475e952ad2623717ef919a867c38c6c61d6a22c2dcf7de927569ba52daa8a66fb7390289c45794f28e378b16af58c6940c2c32120c248dd',
    'd6bca84223545d1293243ae15f1d1c240852173d2484452fc98b4724fd791d78e9dca03eef4470d6b2f1532240f7dc2b0fab2e6522ab9534f99c5eedd4b52a8bdae9a04ad46050029c17a9e5481505360eb0fe6317508500fa7d4fe7d886159fcee26d8a',
    'cb2546f969dd65be27ede2a9e97cd334a32d6810af7c30fea614126295f22c46a62345058cd82b0f5907fef6f07be945ff925bfbd44e53a8ab70df5c9ac73c45953530f464fc7a082ab510d3dc72d5420e7382adf76524fcee130583d0c67f1b003c27d9',
    '2a92d194dea79aa990cec8f98ee3d3668d0fda7979229a1e4d76d2d9ace5cb8dea7ee6a210a596ac6f0aadf9c02cd2c04a370bbf512bb3325d7909074be8f5b20f84cd94d4bf8fb8770f6411ad451facaa3df378741bb543'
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
