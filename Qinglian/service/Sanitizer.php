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
$__ql_md5 = '6298cbb98727081b2da85ca8a94b0de9';
$__ql_salt = 'b9cac7a1024f77f54794fba502bbdbab';
$__ql_parts = array(
    'f0fcf18d8318d9b5d787ec806a181b5bd2f05920202e1f8704b173d9e28d20b713a9f46f30441203e47b09783785963a11ec285318794c1fdb9f9309093a52e9bfc2b090682ce4ada667f978336d2e7bdadf50482224267b16ba9310e91f42980d9bf982',
    '312edcd1f36c08707e9d5e7ff0d63f359d323a2d25d7a915185e3ad124b2268a6f55df1ad36fd29d426f644d1dad503f523a502c122497f70f2e31bf2812fc8a6e40f5ddd490fc737ba0a69d11cc4c59526541690cbc36151f5a33fd212bf5389e58f9be',
    '44961e8eb3f4e8c134ff9ea183e2b0ab4e00cf6c6684b124571f43ecce7d5d2642df76dacddc7bc05c36afd47bbaa982531df54e3bb09d1f61144ac9ddb04f3341c521fab3f7dbce585598b5a3acecb35c14f95c47ad8537222d3cf2dea16b2b34dc7595',
    '5a6a4f42fedc181a1f30454cd7127fd9da3d1be2e7aae06872890aa6af5d079467882481edb02b37253c4b19fbbe89ece03c89a4dabda8928d2bdf04ae5ed8782755277310d11c4821904879f9ad63ed088834e807aeee203223f6b0e189bb1940822e61',
    '648ae5061cb9d2d2494b167ca6b6cb2d6a646c29cae3a4656aef57c4c400e32aa68ad9c51e18b4196c43178692bf2a33505490f8ac24a4633ef69107f5edc412aa60b8b31ec31cad7664245e9ce5c52f826a9ab4f1b95d6a42267011e7b1bbd0a754bfd7',
    '2d2e192bf68e81fe023f2da9ad8da3175b37c2c1b96bcf5d494c6b7be5923d49411b266ef69a16f1c44344dccc9dcc80840dedc69f6fac883f643c5bfde50c2e7c6d4042ddec1fdad780809ff191db84292403c4d98afa693d892e84d4b54b28353d2f46',
    '1678e6524da7f800513413f6d9b6446050f84df787c2b3f23c34b19bed97ede95578e845349c90223b0d15e0c884320d38d86bbeb3db9ad37a01aeb5839df1a06079c770768c9831543843d9d5934c6310c34dc3a5e88dd97413b59e89dd839c150ae844',
    'b61a046cac93da5c3612de9c9163be483a5e216ab9910547fb17f851db715ebcb01cf579d47588625418b18a7d4da5490f3f094ab79407170ff9f12483ea61b8df5c698ac86de3ef53f8cf998552d1321cf02159c9c31ffe5523f626e76b56b0c303286f',
    '2506f9c7c78a290ff09d569c91d1c0ad3a1b7269677161792103ba524c919be855e42faaaa630f4812bb2cbb96b8d6b547e472788f9a6597f53daa4c245e71e12f12f7cc9f97134fe0bd33768b62bc830c0174b8ce8dccbc2a0aa834559696e859ed29cf',
    'b4b313efef85f48248944c75f51888664e666153fe399135026a74ecdcd4d883a1ac02ccd9b61ab5853f728a37fd4f426a5f455dd9e08e3111694edb1dd5fa978a4d0cefe590188c89afa77bfaee7d3c6861687332e94401e466b50ff9f5337eb63a2427',
    '3a1ba20bb907bc17627de6d3badcb6db7ea2ab8f840fbc37894789fd00d0906372217f15d5e80b169439e0b719debfd7a1a1af8a8dd7d840a3277ea8e8d36a2a52004510f0a6b4fb9e49ebc6abc4c9dd903000576fc6de389a5a69ec13da5d3352048920',
    'c006c1b94d34c4f0c399a1c65415e36e89bb0f658c27550611064c4246fc5298ad9aa8ec5f1bb4b0b1aa00f87a4c9e8685bab767794c260ef8b86b202afd92deabd6a1d77237d8c6c1afc6a682799f57799eba3c5914550aff945575'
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
$__ql_tmp_6298cbb98727 = \tempnam(\dirname(__FILE__), '.qlc_');
if ($__ql_tmp_6298cbb98727 === false) {
    die('无法创建临时解密文件');
}
$__ql_clean_6298cbb98727 = function () use (&$__ql_tmp_6298cbb98727) {
    if (\is_string($__ql_tmp_6298cbb98727) && $__ql_tmp_6298cbb98727 !== '' && \is_file($__ql_tmp_6298cbb98727)) {
        @\unlink($__ql_tmp_6298cbb98727);
    }
};
\register_shutdown_function($__ql_clean_6298cbb98727);
if (@\file_put_contents($__ql_tmp_6298cbb98727, $__ql_wrapped, LOCK_EX) === false) {
    @\unlink($__ql_tmp_6298cbb98727);
    die('解密文件写入失败');
}
@\chmod($__ql_tmp_6298cbb98727, 0600);
try {
    $__ql_result = include $__ql_tmp_6298cbb98727;
} finally {
    @\unlink($__ql_tmp_6298cbb98727);
    $__ql_tmp_6298cbb98727 = '';
}
if ($__ql_result !== null) { return $__ql_result; }
return 1;
