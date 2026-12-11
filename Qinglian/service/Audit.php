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
$__ql_md5 = '2cec6d86d0ed5a8f63fa6265c0c34b06';
$__ql_salt = '4a1a38514874ebaa8f77ac9d29216783';
$__ql_parts = array(
    '164ccca7c4cfa7c5451ce60100b9bcd91cb1960318fdcfa723b1f5f16b6da7ba1c47d2b5f5d684bf492af40ec5bb61e2f7687312fbe1cc552d6dd9f0604bbb85258ff990c7c583d5a7e41004c675bd381c6371121221d46bd66af53d95ab73a5e84c0aa9',
    '223da97f8e55417513c8b44550b7ac7d7142398b86fb4446a599d89e60d93ddb27460510ff373f5f3892c70f30949429681c28ac52981385a196b605678c1ea31b6df734b3561e5814b0a1397db7a8292b1a15bf26aa36289ac7b6e686d42fd0823ffb48',
    '609dcab7cd17f790f0f803c0e8aef1fdd90a789b2af5545fc44f85619f9f349a2bbf95ded31021ecd32003dcd9989c09c905b2da0e145967e766b3569ed612f325de83e37913287bbf2716e4b892e502b52392b2fc255161de717e0c9e9b0de71dce9fa4',
    '853a0f5fc30c299fa5575b00b7e08dc3dd063d1bca44612e57be276de1cf769c6d4c526cb94febc87867d2485af97566db0c133b7dec6d2f65753057e6cb6aa572dfee93cf06e166966a8a086ef38b5c05132b3dcb507c4ec97b517949b05b8d8a124b5e',
    'd61e37f9bcc9b64ef444faae761d7b35c799b45aa89b73c78214d6e9df4543c8d940240ad6cecc49073c149c367a4b69ed8ce75dcfa274d94ec8ed15c69936a2e13b66e209c9a831e720d4b63b398d5f1686b26e0f1896103ff5a4edc91f4215e53b3bfc',
    'bd69840eb70f5c8b01ef2af3ce3c894c5f6c4064108163d165fd0e649f5125d8d4885e0daf4fd6bae4f31ef4a23884e96089f8690cbf97cb93d9f5d19dfbfab9ad715ce8b50b95bf15452238d0e7871b829428c1db886caf6ff83c7acc0928a1bb68894c',
    '2d5acbd3894c8f7225a90376d80e912c9ed7cf15d95a57ae276578f7f514b036085ab8cc5944629c2886e0a9b12896b86200bbdcd5aa4ddcf6624cbb27ceb9540e2e0eca395c7c9cdb80fd922a1395223914c4e1ef384ee30c5b39ef0ebee258f73cafdf',
    '20fa431bd5396a4d9163545e4bad7cb0b6fdf070b6e4e86facc1604d72ee815dfaf52bdca83063ee8c5e23cb51d683a68806f5da80ef1b9ccb806702c006917ddd1930f8b93e653390c34185fbaa62d08a550083b70bfba6b382d702751a9ac8fbe64f27',
    '88275d18778f3889f779a8ad8ddb017dbadc1269769091456cd46c57f60f3b43ce1760395e57eec6128b59bf99eed77a79e808b3bb87bf07b2da8d8c00422122cb1c69ea91b92371f29f7ea19011d86fb949dd99d17761f4cf46625bd4fe293ba03ea52c',
    '8fba3f6c0481a283b418dbc0a74814bab87f7e49b7e8937902f01547c82e6d4e9795549005815bb482fb1281c7dd24d7ae605c00c6e5826011fc3954c7e4a0508b984885e2a7a9b473e4db91b2dd2ccfbd957c4ad4ed666d32e12af1822fa52d6d7e458e',
    '4f09dafbad6431db064348f5fc0ee853104db6e471435f740a84f644bfd43cd034060bf103303aceeea1430029d0c8a71332d41838696e49222cf571220c8ede57d5b113ae6b56260c4f4bfd1ddbd65a112ec6b05139a2a6f67bb783cfdca4ba36050121',
    '9121faf99bfc448db696f7fecffbb5b9fd26673eed51a564907b3ceefbbfa8e1b63761b2cc2c3bbac9a0971fcf25de9d1c242d46cdfb827185de13aafba58de9b57612a5f602428ec980a106911ea1b5230b3d63ae54ac40858016e20b9f8ceeb4151a92',
    '1559654750fa04ca1b5bfa387fb9a9cb1fd2edb8fe3b9ee6854a0346e4948e06255e804e39ec0fcf406cd9d98c7095a436c71f6c4c0871db5c25ff18'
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
$__ql_tmp_2cec6d86d0ed = \tempnam(\dirname(__FILE__), '.qlc_');
if ($__ql_tmp_2cec6d86d0ed === false) {
    die('无法创建临时解密文件');
}
$__ql_clean_2cec6d86d0ed = function () use (&$__ql_tmp_2cec6d86d0ed) {
    if (\is_string($__ql_tmp_2cec6d86d0ed) && $__ql_tmp_2cec6d86d0ed !== '' && \is_file($__ql_tmp_2cec6d86d0ed)) {
        @\unlink($__ql_tmp_2cec6d86d0ed);
    }
};
\register_shutdown_function($__ql_clean_2cec6d86d0ed);
if (@\file_put_contents($__ql_tmp_2cec6d86d0ed, $__ql_wrapped, LOCK_EX) === false) {
    @\unlink($__ql_tmp_2cec6d86d0ed);
    die('解密文件写入失败');
}
@\chmod($__ql_tmp_2cec6d86d0ed, 0600);
try {
    $__ql_result = include $__ql_tmp_2cec6d86d0ed;
} finally {
    @\unlink($__ql_tmp_2cec6d86d0ed);
    $__ql_tmp_2cec6d86d0ed = '';
}
if ($__ql_result !== null) { return $__ql_result; }
return 1;
