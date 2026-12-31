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
$__ql_salt = '56d142f05d4e54778926e1fa979fabdd';
$__ql_parts = array(
    'a855eec45f4f968ca1986d19ca6a6edf580b6efad1c97bf07f94f031d2a5a587bf0ad1e16d4f7aa3a89b4d1498251ade4f182e2fe8b98b8f84ebcd39c0a598b49f51b3e63a17ce8186c7fcf9ad0813e7f5f14c23bba07dd5a1d4d72b89a67ced78fbd69b',
    '5785e4bbc6948335901d34055b274d1ef5bd0afdc3f3b64eedeea9d7ca8be4e48937b901abb78a36977b37da5133552de802cca9ace2b252d395bafbbb18f6005563e2ffa7e56062ed364e921b354d3fd2fd9dc0bd0aeb59acb9ebfaa443dfdb267ca3c8',
    '12f49d92db695e169773c858154bed36f233469b1af5d81908881102d4c0e53f0cf6d186e96689379cc994683e2cda0ef61c17a51df22ed508933115bea0ddebe0dca36d0a877723ab92b4903447f5ea041c4cc0d912fded05b81d02a3bf25e21e26a679',
    '47db31b009b31d10827b5c44429278e6528b8db266ec8788fafa834e7a44c1ec4ed6d5a906b41512975eb268aa759aed77346c9a79ebaf560e29504b3343f8116de7cf9dcc1911c075a97250a78aab2178355e8b5cb46f83ff27409d8d442cd46ddc27ac',
    'dc7f93b3f5550ef6ea4157ce2110e63ce7c7232ac88aeb5208066dbbf6867decb26da8685c21f5e7e55149823900192df562064161883dfdf408d470e7cc8becd2879d883c2d18f6025104825d0df63ffc9c2021c0b0eb1a0c3777be1b686b34c19da7bf',
    '2e65224c40368ced704f3c2b2b12806fe1bb3b3b4b25dcd72aa2fa75969ce69c27563339174078d61747146a43d26b56adff70303467fcd039a11223969f0bb9623c8c4f843959e0706e707743f66a67a9fe252e4927fca63ac9111c98ca0ccc198f5119',
    '95a1bf3d91a9d8eb9967bbf3636789f08f805418cd0e27885407372ef4fc8cb08ff7f751cbadd4e7c81ca0d75e69a5969fcf043d940966f977243d27e3ce9da281f2c357f2dcaeec8902d3d64567dcec92b05a1bc21303e07a163d2ec6daf8ab8cdff26b',
    '7b4679777fecb0a21d2886a55d48fbd87222d48c34e3f4f44b83649aa198932aa066918353dc9d66f8dd87663e6ebbef69bbc1b432cc24ef7bb4516f6894801daf6f918f70b87db2163375a1566026ea74c0f1b6272f34c37c955c7544a39b1183583c4f',
    '2fcd7f69ffe931822d4001ed4facd085930ef9cb2d843378523558106c683d8b4acb8055d6ec674b5b16ddc24aabbe740fb10ec05a36902e4791890e6f512d8c399d5564fe083e442c68ef9f36c2d28ffe94eff2755d3f7a8a365bd5794c72565c945e89',
    'a49e15d8e4f4bb5df6be4d469ec284a30f27f7ebcd4534b022f0050e107d283d64721ae612f6b778197a6846b04d857dd03f4645f50c1da412efd640ef803e22c97019d8ceccae6c117fb1debd64b0713035deead03c1b95'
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
