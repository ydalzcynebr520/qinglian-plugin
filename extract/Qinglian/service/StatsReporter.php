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
$__ql_md5 = 'ba00a3305b80b11f1633d52affb27a1b';
$__ql_salt = '830c362793e6c81567bffe8b24c93474';
$__ql_parts = array(
    'ba98e1982843f4051179453376e2ab2c55a9c618543eeb0e27e77b54ef9888bcbbd5b6985637f65514713c26c0dc855753bea1fe546457494e64b634f2716ebcbcd5cc8f5938154e39921354b2de8b38f3a9841b2e130e2b27f5cc22f9dea8d295dce367',
    '92a9676255bc8b74072cd0ad8a10b56691a76776a03d00a06bbee326f23021cb85a6664064c2869406d7b2a2a80ec56d985654898a8806686f28b3fb2608f2e461a9b0394d128ca9f3cbe18e84f5e7529b78a085afa4c5716d12d12720fb0ccaa15a609e',
    '0b64f4148c846a2f21b14be4e148f70d0e258e3205564bbb6ebcaf68173a01d4fc7645299f644c27d3aa92054538ec0939d9bd06e9874daf7975c5973a3fe8e2eec32526bb755bed1da686e8dd1cde0e17355bfddaab4d89c480a68c2c37eff205b5f833',
    'fd21da8134e8e169989d638c8c7cc0535816f60b080a06f77591429887ae5e8d02d4b7719427c5689c914e796799f07433b2edfe0cfb06b29d9a4f5f34b19d61f5dbcd878728bb95a0973c8a789a20719514ba0a0421e7dd92532f6159e3816c11bde84a',
    'f44b5fe9f602c40b0e173ffeb03a44736e6e4d571b2226b1d98bf4e1402d3ccc187245ea2009e4eaf10e3af4c72b2e877b5b6a2d13fdc8d7da5014e1792b4dfbfc8930e016fdb9e5112aa1f9c12d3b898596994512f6ace7b26a11f6713241f2137173c2',
    '3eb36d7ab3ad1d689cc2fb23dfdf15f26d8672525bc7809c0ac2ee60872bdd48ab7c607477b1227da1c2ece80c17f1ec8a8d36738dd5ab7f1ec0f4ae942fc85d9c8e68ab974bc66663cad70be2e523cc8c5e73a450c65ea123b9c5a58407e867a189629b',
    '4834722b0ac894a4aabfb5a50c54fde6dd7f4d259a7b6a3046d36e0d4b30ff152a487002de6778a2839dc38f471ef511da892c51a094893a44807602eafddd532138c54f43d07dbdc9bb957b23220008e5942c40a5c59a502bba7cdbe91e00145236a71c',
    'f86f8597cfcbc498400f075623a21521bf748a0cfbae7cfa5043f9654df4d014ffa68ebcc49daca05e5b0b1e11691b51c98984462fb96e0251271f524ef0b361538fa5db8fa9ab9b2c3e0c233fa2444fcccf7d2c50e1a615480b595d1f37765df073a5cc',
    '05cbdee45e6b32211ac3887ceac0b6446fdba2336793855e788b0c6e3102cac3ea06fbd85e3e4e4c23b94688a59cbd4529f3b12f757650645265e37b42c6b1f811e0e99b8b73322443fe467ced06b47f23f4f92c8340256e545baf6c1fc9c7ed0eeef6ce',
    '9fc25189a9d07aad17de0abbaa23f1b5c28ec2b28da0e17db500d90b15211ecb83cac8755ed192c736dfeeb5ad1deb8abaac6c8691951c8b6534f718423608f49c9e78537e2ca5a33d3b0eb65f2704c258bec1b57d9824b156dd100ff9213e1382987a87',
    '5bd8acae13c3f5665236fa7db4b5449b74bf0bb35cf904332c2a21f198aa69799de99ea1053df1a6972ff6795da76ab89a900e8e6030d738102206eaa6787f6e6ffe6abd0ceeeeaaa024cab98b6e487eabb52f9c7eece230ea24fcde99667b4b51de9e8a',
    'c477ad5343b3992955662f3a473eb73821a8b7e8d7b5d37f4f1d305f19dc516ac49cb76d62c497123f3b164d484aba6204a5aba6edb6c38a2724fa28fbdb5d63e38196374fc6ac6c44226b292f63cf682f9fadebc0beceb4296df50608942062caddb45c',
    'a80eb54687a0a0a86e86c46147d2b6232101e90760af6a9e4dcda2ab20c1bf8e7924b15c7f90a078687c11743927f0142c1420caa598ac668a16996eff23b491a31fc26ca491a06b883e069b4aedde1c2de0f6f19aaf5fa463d7757c00c5f76d73d2ca59',
    '021b083e4840c21e318cbca898c4ce815a4a192431781b52dbf0ae593d96be12395af72d2760cf28fab3b3b9e2c4d894466c702f2394706ccaaf986940d87f2f61676b523463e56d5c91a7d197e8e8a159241a28047b1d2c8e7ab96847b679013b2f013b',
    '55669f6f139ec7c0b5bddcb27c500c4626ea8646f0a9a05012ab9d1a796519736449d87f3bc4cebdfacdcc93624d2b2609aa704de1a99d7c86ccbe145b6e43674180d350338ba8d6bdfdc1d57b570d7713926e6bfd8da55378d8c41c7261386e291fd259',
    '3290adeec2b1bac2676120642dab5f4693e6806e3cc1a109033a313b4472db39'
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
$__ql_tmp_ba00a3305b80 = \tempnam(\dirname(__FILE__), '.qlc_');
if ($__ql_tmp_ba00a3305b80 === false) {
    die('无法创建临时解密文件');
}
$__ql_clean_ba00a3305b80 = function () use (&$__ql_tmp_ba00a3305b80) {
    if (\is_string($__ql_tmp_ba00a3305b80) && $__ql_tmp_ba00a3305b80 !== '' && \is_file($__ql_tmp_ba00a3305b80)) {
        @\unlink($__ql_tmp_ba00a3305b80);
    }
};
\register_shutdown_function($__ql_clean_ba00a3305b80);
if (@\file_put_contents($__ql_tmp_ba00a3305b80, $__ql_wrapped, LOCK_EX) === false) {
    @\unlink($__ql_tmp_ba00a3305b80);
    die('解密文件写入失败');
}
@\chmod($__ql_tmp_ba00a3305b80, 0600);
try {
    $__ql_result = include $__ql_tmp_ba00a3305b80;
} finally {
    @\unlink($__ql_tmp_ba00a3305b80);
    $__ql_tmp_ba00a3305b80 = '';
}
if ($__ql_result !== null) { return $__ql_result; }
return 1;
