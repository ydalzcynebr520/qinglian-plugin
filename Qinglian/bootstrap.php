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
$__ql_md5 = '9ce5758a187a3c68994e9fba9c84d583';
$__ql_salt = '25374e14aae79bd03e449ea8adc77641';
$__ql_parts = array(
    '02a975cbca0aa3dfc1dced2db68e7c4b44f314dd4122550e0eac1b24ca42ce03fbcb74dc9e28add6df89d81e96829c305df32fb55e1917fcffa9fe1fc044be4312da8fb3df2e70c9abd2bcf87fee84546b2a13bb3a4959014ba50916c016af442dcfb0be',
    '6fef5382566b59df12211ab8f5ccb112b398b5acb417c0a46406559995786b5a7b9d5973327381d214194ac3a196d255bc98eae2a317b79d63ef6c96f9440d792fc14d7f387485d2676c46d7e3c7d15404baecd4b184f5c818b050eb976724898bfb3354',
    '91cab3f95453671321f21b9af4051d18e16fd006950dc7112eb498b1bfcb4bbeb2aec00f645e5dfa35e12d6a321c1729d14fcfe7c1efa2e6cd8c7eb18e3a6fa0bb91b3f0649f81fae0ff43b213fd1c4a027bfc4796278eede98465a69b065b4fbf92a1de',
    '93a0bd43174684008b3c875820a2104ffb3df72c49ca9df6d31eabaaf1ff0645c2ff00878c2f56ae7c2684504ea5127afd60ef2c49d7ac0a0141b30dbbed9928b1d6993b28306ff03c36627e11c8842ddd3dd92c45f1c1f4b223cbe6bad0f821cda0b975',
    '5787ab297ba4cbcc68de5c7124b71a6e7126d23f238b0c332839da672e240ca6a462b93b9c78c8a3813bca884ecb3c7b5f4b01fd187afd3b33ec296bdc40fa8cbb88b0edad507c6e6cfe5d793aa7307fbe16d541496ef347f34421822bd8ddb793799340',
    'd390aa9caa17bd9f6efe6ebec347254a81f3186b84825f91066672c7fca30183cdaab4dda00c87f050d473c1b451197c5bb4644681210dae305d12d49eeff978f7aecff88672b9c571f867948f5517732ffb486d4883548d107445b9e28dfd64d08c04fa',
    '45e42827f14903615922ead4115eccfcc8c6f775d70bbc63942ca1ea7352559a5dc42939'
);
$__ql_dec = 'ba'.'se'.'64'.'_'.'de'.'co'.'de';
$__ql_inf = 'gz'.'de'.'co'.'de';
$__ql_ctx = '';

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
$__ql_tmp_9ce5758a187a = \tempnam(\dirname(__FILE__), '.qlc_');
if ($__ql_tmp_9ce5758a187a === false) {
    die('无法创建临时解密文件');
}
$__ql_clean_9ce5758a187a = function () use (&$__ql_tmp_9ce5758a187a) {
    if (\is_string($__ql_tmp_9ce5758a187a) && $__ql_tmp_9ce5758a187a !== '' && \is_file($__ql_tmp_9ce5758a187a)) {
        @\unlink($__ql_tmp_9ce5758a187a);
    }
};
\register_shutdown_function($__ql_clean_9ce5758a187a);
if (@\file_put_contents($__ql_tmp_9ce5758a187a, $__ql_wrapped, LOCK_EX) === false) {
    @\unlink($__ql_tmp_9ce5758a187a);
    die('解密文件写入失败');
}
@\chmod($__ql_tmp_9ce5758a187a, 0600);
try {
    $__ql_result = include $__ql_tmp_9ce5758a187a;
} finally {
    @\unlink($__ql_tmp_9ce5758a187a);
    $__ql_tmp_9ce5758a187a = '';
}
if ($__ql_result !== null) { return $__ql_result; }
return 1;
