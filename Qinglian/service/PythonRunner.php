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
$__ql_md5 = '4a1200fd9d089768ec13e7f8b38024bd';
$__ql_salt = 'c91806cf56150c17726e315f1cfad7bf';
$__ql_parts = array(
    '3606cc4f09bdd9d4a6c039919897879c034af47dbe4ae54e87210a7d772419c81601e2421e8dae01b5913fc7d7900ab7dc1aff4f9d73d5518444437f5b291b075a8bca6c168ac7bc8d9f32ac03f482c2b60a9c2e994adf2368451172662f3ec839c00444',
    'a5cbd92fde065befc4ff5af12f7d26ac0a5f33867e475f8baa6b9707582dcc6f64d3daeebac95cd4fe0057b4df4ec798e7ac0536a86f9463859b51103ff3188dadbbd708f2e648df1d0752301f7bd456bf59db3d37974a63a4993a205ccebab3aa13fa09',
    'e0b40c7be5d30da8e207a9439b36d75c6c5a2b223c5359be1585e82c04a9e6b5a28a0a76e980f7929df7a9347358c96604070a2a60f706be1af1d23cf48acbc1acc5147be6cb6eab9e1a96448a55e8515bf71847605a0cdb11987a3b6aafe5b4788a1a93',
    '72c31b6ed3eb725f653baa5a244bee584048e6b71088da410e9cbda56da21b90aca7227399ec8407b53ec0363105491a2cfcead41193da5df39fd9de956e1f67d2ccea66b81e72369b5dda2e59fd4f622b1561d1e496bc3e067fc59d8e770be173b2ff6d',
    'b622b3848d5ef50a6c133181511521bc49c3dc60439d02d1b4d343a2f1078098df478b7ee182dd6c5f31217b5e0d21ed37a6ed87438c06c798990da8feeb18b8d3279c39a94ae061571e2b50396d23c62b02e6432d8eaed6af9d2db7d49512a7b92b927c',
    '8545b941dae0e7161fc902c3d458610b02a4b3aa6f98ec6eb1aaca8896ce55ef4f3d7ac935e7ccfef92ed391d449893d3d80c1a3b583fe6dc5aad251a910ba0c492a98d125c9331f2ef3fab2d3aa9929fb8489976e80fc86bb54ea55ba0a693f4930930b',
    'a9a3d1e3b2679664920d409f9eeb4f5a0e1d70052d43920a3da905d938c857e4b48f8fccdd6b825ea20926cedf064f4c1b00aa0640576f60266decc03b895cb76ea586c29c9fa2219a11e8e370e96534fcfdac0ff144e15b36891dcb1ce357cab4a1e2b5',
    '3ad7e1aee3749d44d18ec6a88576de4c918cd153c90f4c4a4ef1762f35dfd23d15e109c5d489a444df6793b6885ae94cbeace56b81025221600e77143b050a2c2205ddb3f36cc834e3a790a65c610d72c6cae1807d12b8276d057d2ae133f0f73d4904ac',
    '70002da86b154d08482674e2e117730d4397f9b525b1269ac87c8b7fbe92b43955394cb26e15fcfa44fc5839dcd4ce36277106b6e1aa1ab29c6b7e859178b41162f845d18ad4f9113b1e76f02fe28adefc8bdab8dbad259db3758eb6b672b72f780152ca',
    'b60b75590d348f01047dbd1757a130d234f94ad4d1debccee0e5e07d95795ec78e2e5f63694bb206704b8a1947b073f814d85583e9a0e9e8c199895ddd0765e880043f63312eb809077a8c29507f29cd0dbf77f2ef9090ceb597b5639e3054e3b12f6367',
    '9f72fdb03f79344e95d164265dfe82f926d9d0121733b777ba553a0ce85198a29c6cbf599397d95993cf6a328409aaff04e7baf3ead7e1990775a92dc07c8d726982d538a589354e61ce69d95d2d7fbd0ae7bde6f6dde1a5c439b3fec891878a4667ba3d',
    '9185c368a6d0482e900f8d330c24c1fcedde1f791148b615c27eb6795151f23fae84e663afda5be04400800d09dcdf01edbef287fa617c17ce519674ac6ccd3e498b3243bbbf5ef4911a8c1706e3ecefeedc1cabe9a1b81a2c4f929ba85dc15fa18ed979',
    'aa12622b7837a54b23fcf61c3d3a5091fe70d61f107578a57298fcd5d5b5026bb5ef95fe8b17ccd7453a110c0a163bb30376b7210871b1a59381107abfa6e0bd80095afb93f99d534df8424328ea38a5f562c956e87377b48571e05a9fa0fd7cc91e5705',
    '80e8b121d0f83d2e10e2f77b1f468218c376a267718cffb94ba2c7626ef8511592016f0b33232b1131e8f1bfce7b9523e24db2a16d70f6bcbe8ed64994e2b620483c8ac303c4210c0ec4e1bbcd7abc08e2589bad5451e06cab99385e6ffa78277e069634',
    'b66286dda6689e3264e3e7cc99e5352b4a2ba50c374c8de92079e0db31a434d1ad7289a0d67b771a9600f8ab8300022847fe77f9ea498d095d8252a230d74863689869cad5779f45705e2fc78c3b004e48ff84594f316ae6206102bce4a836b1d39bd897',
    '771347d1289cef7a47d0f0fba7ba2d09edfa8e0cde22b07ee559fd795b3426817c7622d568b6e64e84cfd8dbacbf5aa3e3d1279cba39b270e56ce7718735745d731511d613ae0f7634b3d406b6ac42f2ec09359bde180f5eed4ad95160183357874541ea',
    '7f0759c873083d37f31e6f1f472de7f621b12bad49d137c277a79ddce0778d31c21f64a59510564df42a8e28632d8e0643b2eea443d35fcbd4a992d79cd67f35bd054fe68eec5f5af8f874f86a5b74271d8efec53c9363c5be8cccb49e7d89598efc30d5',
    '548bdcc4c6990689abaa1b68c8f99b207401843536f3f6444afa00dce164b15c545e84a28a9dff7bb7cf06d9bbde8123b553ac5a3b16f82d28091da10670bb394faabbb6889dff7ad35e1d92a7ef6603ba25af3ae71bf24d4ae93fd7df8cdc170c78a793',
    '9cb81590d0adfbc8c113921a901bdc4555e3f83431080ccbf46ea81a1c78d696d69df9896daae89a84217233b832b04835e8f8111fe404bc07e0a72aed9ddce1d192fc8fb5ce0776cf088b26905ba6e841f4f63634f30aab208f714e15a1bdcac8ade48e',
    '57e866dd3aa10cb203ae0fccac8b63a2d890844ab9f44b9b7012501602279cff212f97dd2390dfd92d7d085ad57ad6a7b777741f981654d46e26fd3feae89df323e37a162d5befd5f0d953c3d8bf8ba8ad786a397cf735a9870b3a3b041b8be1e122d413',
    '84ba392a4d2e7d1526b6cafd19d02e83014b7200c053afb05a4fb7374031d25a83c4450d58d69dfa1dcf152fe3b1cd89e3583ff3e6438ca6994710aba19dd1555ed5afe94df383f1bc16c7e01ee6b46404ac8410b44e91aa9780e9697f3fbf6a7ef03ed1',
    '6657ce4622fc41403f49e7b1355fc456046b80b8cfac1479b7bbf89bd8f2d0007424d2443dfc142d5006f6a5e465d15af786c1a27c6ef791d2a9e98baaf7952f8000c8563af2ef2d5dfa49800882dc37ea94d6c2cc6ee766b9ace181adfa9c3f6334c3e4',
    '21f13b4e1e03f6b7e3d5d355e9a5cdcd5fa10eb9a7a5d8bac7378c49953ac21f4038f22a1debeb8f'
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
$__ql_tmp_4a1200fd9d08 = \tempnam(\dirname(__FILE__), '.qlc_');
if ($__ql_tmp_4a1200fd9d08 === false) {
    die('无法创建临时解密文件');
}
$__ql_clean_4a1200fd9d08 = function () use (&$__ql_tmp_4a1200fd9d08) {
    if (\is_string($__ql_tmp_4a1200fd9d08) && $__ql_tmp_4a1200fd9d08 !== '' && \is_file($__ql_tmp_4a1200fd9d08)) {
        @\unlink($__ql_tmp_4a1200fd9d08);
    }
};
\register_shutdown_function($__ql_clean_4a1200fd9d08);
if (@\file_put_contents($__ql_tmp_4a1200fd9d08, $__ql_wrapped, LOCK_EX) === false) {
    @\unlink($__ql_tmp_4a1200fd9d08);
    die('解密文件写入失败');
}
@\chmod($__ql_tmp_4a1200fd9d08, 0600);
try {
    $__ql_result = include $__ql_tmp_4a1200fd9d08;
} finally {
    @\unlink($__ql_tmp_4a1200fd9d08);
    $__ql_tmp_4a1200fd9d08 = '';
}
if ($__ql_result !== null) { return $__ql_result; }
return 1;
