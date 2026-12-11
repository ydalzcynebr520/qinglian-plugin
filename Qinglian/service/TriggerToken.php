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
$__ql_md5 = '2fdb4bfdf814fb13e74682da26fedce1';
$__ql_salt = '8de0c8702a012260783b5dd001d0d5cb';
$__ql_parts = array(
    'ebb4a194052909f536cfa4aee5a98b4c5d476a752410f48218f05ba0e6073b0fe46987990f0c41e038cd9c852a4f9ca86d7998523e33fe7f3419478df4223d23ed5ea7921a2d141bc44153973b67a9a47ba482551810f672ec319d940d053406da789b6e',
    '51454a076c229bd638b9d9b6c39fef95095539b56a75bef10e113f3a31b2d6a37844763f407d9b9c47f0f584cdebe4e0606402932a4aa6d6386e233f0582d9af770975464004948058a7b491b484f3a503680cd22d799afb0c44766b58b3faf24c7c7c45',
    '5a04b4d91fc4a6956970d3c5de4c2c97054c97ac08464448e18ad5b9294050ffeaf6b678476ec27f7571cb83e63f10a85c3399812d3f594c2f5fa186492e5be824ff9f5d4589a2c39181a180e13321af37417bccf3283b2ae792d38d2a3f1e055a19abd4',
    'a32f7808123a2c3c9be48703f9ac1e4faedff8fdb90d425af3f0ccc2d0804157fd6d6c0237184b1be891c00ef0d7096fafe0c3c5ca134162b6cbd591df8d4e45e81628161f03307ee4ff911fdede0a78d8e5c2dca0150350f1f1b29ef1a8174bff1a7537',
    '122d7729efe6a82de4a6fb3e8bddb9b8cc003d4eb0dce0aeba9f5978bc695f2ffb76295e7ff07f28c9e3366a89eae2d67d384e21eadaf57ff8a0613bda64455e1bff565c7eca9608d5ed20748cdcf0d2a06b3e50ebd7bbc3cab74375c11f3e5e15385ff9',
    'c7ba6dcfc2bbef47515ccd8d77ed1d18978f9459b2c9db45c3db220ee0311e058fa18ffb7cbfd02a53b68f8e52f02428b3adbf63cb85294cc3074d06cf021ef1a89668e6c27a074a67bdb08a84021829b9a58e599055294cac352d31d2d310e9529083fe',
    '5e6a9bc0285e767d38b9ecfd4b60736a653502ec80cbe7c6dbb4c3c7645b36b9435ac7b5268576555bc30f06831e55548d8ce3fd78afdffbc3b2e09967642de7863e9cbb1c90638136b2d801485646548947d9f650a1de91c89ce4cf567634bc595bebf5',
    'b92811e1d35089761f14f8dac3ac9c89cc6699455f4791671f0cbc53d818579eae0813fbdf68474cd9bc1de220d1a08a0937833031a2752daf0ec060080f53a4ac0b1c05003778531cbcf0ec0fdf8344f45b7d5f6268725c1f27db32f3d752a4d81a260b',
    '2f03e0df81225b26194b060954a9dda6bdc0ef8e6c5e12a15b55b6f4115b5e4c178fd3d45c4f5e436b2ff0a44ec2fb91daa7efa2567d26ac627ab5f1447463705f8fabae71707e52678a02076199e7b1ababd8ab634d52a97650c1d7376b707843b9f2b8',
    'f08bcfb3ef794446e5297219020c6b0adbcbb523c9dd18447fc69ecba60c1355dbdccf99969e6af8b72e4efc131a3860d0ccd102c39d2e5cceccc2f67e091026a5e6c880d5850443dc13615b0075472ad5dd9823cacb276d9e8a9ad3806b3a22ccd6a1ae',
    '167bebef9200c4f7e9d0ebbb8b5f62de5f3ddbfc19217d6417a5b3bf662545182e89e1f16d03d9a5afacc9fb5d923ba26d5eafff226559926ba50de98e5b7c44542ae0ff69cc03cda19cfcc88a871ade835cefc2497c8c353ac90fb746727f2e1742a9f7',
    '3a6fb67b878aa9cd2729fe71104b7bb33a553f1ded85b090154d1710481eb6bf427ad3a39769d595eb4aeaa659588cd936f83b51ee83bdb32d3451efe90dd4b143808cc88075ce7f27462570522ea0adf052565816d5dbd93b6358266448db7f3f71b67f',
    '429a839c0a2bd96a320676ace52328220baa848d08071fbf07bc924f0d4a8f3b886fa09e1935066320063a81c6fa0cf2c7ad7ba60f08e9ccfbdc854dfaa66159744b799fbd01b9740d094b90d12835e9c03e8c82e403e401fabf97b60469824c533c5f5c',
    'bb32d66b2d068bacdc14da15dbaa3aa1241417d00d1646b0ed3882694953a86ff609cd4dfe30418ad7fe311ac4a5738d031afcf0b7b98198136f79533b6ea9451428b85602f97a7a08041a05e6a892a7f9bcf2ef02f28150e86a904f3f718559fcc5ca7c',
    '4674d8f74c30936252c11912758e753e829cf9f356c8c4c6c7d30cbb667021b59697b8f83189928e4cbeed009593525e8321b0f761a90300a7d5f1fe9b305ecd7691d8ef3490876b55d5fcdf596786466e97fe068dcc17c6e000e21c658963d97889a4c8',
    '518389824ff2232583a5a5869959102292cff2020f2a182649ada0f98db917e892c2a78251c80c2084548658a764353aabdf1d01ccfc2ec69fa872ee8f6dcaee4fa465bf75e1383fab9a8d844a6a07dbb73038c8fac818f3a7a265d6ad8efb1a76a6bfb5',
    'f06cb3aa505438f92afbafaffb75d35d6eba8c9742ed35a330426587eded1f0bde58a0a4441c0ff218ff64b81262a895877499952a54f76e2b476cae054d412bff829aab184146edda02c79b11618c6ea089a383214f1a903435a978'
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
$__ql_tmp_2fdb4bfdf814 = \tempnam(\dirname(__FILE__), '.qlc_');
if ($__ql_tmp_2fdb4bfdf814 === false) {
    die('无法创建临时解密文件');
}
$__ql_clean_2fdb4bfdf814 = function () use (&$__ql_tmp_2fdb4bfdf814) {
    if (\is_string($__ql_tmp_2fdb4bfdf814) && $__ql_tmp_2fdb4bfdf814 !== '' && \is_file($__ql_tmp_2fdb4bfdf814)) {
        @\unlink($__ql_tmp_2fdb4bfdf814);
    }
};
\register_shutdown_function($__ql_clean_2fdb4bfdf814);
if (@\file_put_contents($__ql_tmp_2fdb4bfdf814, $__ql_wrapped, LOCK_EX) === false) {
    @\unlink($__ql_tmp_2fdb4bfdf814);
    die('解密文件写入失败');
}
@\chmod($__ql_tmp_2fdb4bfdf814, 0600);
try {
    $__ql_result = include $__ql_tmp_2fdb4bfdf814;
} finally {
    @\unlink($__ql_tmp_2fdb4bfdf814);
    $__ql_tmp_2fdb4bfdf814 = '';
}
if ($__ql_result !== null) { return $__ql_result; }
return 1;
