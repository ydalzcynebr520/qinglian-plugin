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
namespace addons\qinglian;
use think\Addons;
use think\Db;
$__ql_md5 = '84b7771ce2b1beefdda499f5bf60d51b';
$__ql_salt = '979974f63b2a33f7a7a9586d1f803a56';
$__ql_parts = array(
    'ee165a606a427256a604433bd45d39352e0e99496eb5f68b7af2466d11615807f25249f8975a7231b717375e69f0195a3508c42487ac5ab771524c7d14576366f064572d6e3184ecb45a170ea00d19092c06d45fe2abecb48853fd7244203f6506483c5e',
    '3f9fefc80a52ba730d8c8492a49b41b002106f4ae0a1600f6ab7b2cd71ac845df79c379827827d79e6b37071ba8bf8b5fc4c753ffd959b246ba09a5854cb8759ea7af794d5bba1c2ee8a5fabbe5220874b3a8d123f5f9fec84bbb85556c07dc80691d353',
    '13bfffa835c193f38ba548c32870c24826e9c30da3fef2bca0a4fbde72df819c1c95f1a67ac2b5dcf6b677f32f7aa2561ff2f21ce2fbc3a5aedefade05d97ec618bfd8cc758d8cf5d78e53b90f5a8d6674fec526ddbebd88a7eeedd62cef81e00dc1f3a9',
    '73e6ce3e02dfbaf4a6af408a42403880cff82bfce70b30cc5c196c2a4de02e3c4336f30e2f0892f55a90dc82651b2a7a202d1101ce1609294c1e5d0973ef122349c7dae50ef96d1c63aee288591c1870c32702c2c41e0ece432e430b4d2b2d2445f61308',
    '5607dd64828203d3ae5b6878fa3630fe0f14286f7a489a6d805d3467a4190b456a19ca2d82bb6dd67f3950951358306bfa6f6e63a2647a117e08725998f52e4f58f7ed6892d814f2904c60cb293329fffb1c5450eb539510c1645534912d43543c03bd69',
    '014c764e02a1ced475b893726d9a9aa0d690e8b1df5f9a8a0dcf55759f6f47a2084cce3b41c4a4d4888ac65985bb815adabe41a4007facc2dc516193c5adf7c7dd22681b3e60c70cad99a9c8cc7b839ffa90deb5debd9e7240687ca4927b468af127c04a',
    '6be54d7634001a4edc2c22335e457cef6f10182f753e291c3507be447fbee8d5864d418633042de4522b3edf902b73228416534d65f4254e20df9d0d80c051bb85eb218d2f3837ff063607246240cf3469e24a3acb060f344decad4cd39cf6d16ae44a59',
    '4e82725a47a6799cb4adb593df6863a4e14a689b454e1970d91a9f0bc1a996ca49588b6755a2a48ae79ee091cc37977a2c6d364f78650986cdf16ef4c39596b38c9e89584a6f9099268bc147d5a09998e5a73b884046d594d7219f1ae39677c4725c7a35',
    '09eedfdf180212dd53c1e8b214098ef5d9aa340826249f6a2a04e51d98da0708a8ffc49d7feb14e425c2c2e32face0ceacc667053656ad73399cea15cbd4e2c4cc0af3fc46e2860819fdebe945b3b8db02d93bf23f4e0a5524dad324ecf5dbcabae9dde6',
    '52f058b11f05bcf840b39cfddddb8de69288c1971bf3ab379e0113d0b6c5ed143d151ef341acecde2abd9e0c03dd6105932fd1954fa90175d3e601bcd606dfa050153db84fa807fe4800b0dcf0b775cd3480c43b29e5f051cdfff69dd8cbc6e02fd997b8',
    'db3f4da8d8925a7d6e5ff26bbe0d522ac83448df389866a8529d9171db6dd9a8bf635b8d27515d4d713cf2a6ca224cfed68875ae6365955868a89296d17ae68ec42b4d7127604365744fd49cc51f6604be797b076e60a35734a7a07bb29ae4a6c1407383',
    'ba3820892c34135caee22fdab2675a984b687c8f3f426d20ae7f0659c67f5e73aa3c475a2c3be38ac7fc44cdb46e8b956e806f1d51765c220b619e6bc64a8a5ad323415b7f56e65ec8b23800017b5db6235e581f9378471fb891bf29de507d88b1436762',
    '17bb8d0e1c88bf5387f20361d005f89ab207ec0347f14a09440902121c17d007b1c54e062d6c147d8517b641f2cce7c89c0adfe889dc24b84cb8f90a96b7a5c1099f62eb4c69b65d4b01ed52f9edd3c412ecccf5400625f93307c20c4bd7f3bd05bf86c3',
    'c5ae3f05c18222933a564f408b6e421fbc730a74bd246e7897876879534ce346aee11a01ce8385c61344882936758863b96dd18ce51a9139c33f68721e140f3b04fe32cfce5a70d918758e3a1652861db3859376c32789849c2f3f53784cdd5eb4e950ca',
    '56290d68eb3514f5c609172d4b19581f6a283b2fb2c7d61a031a690d5e52ec7c40302261caeaf8bed71a242cb10dba3377bd1c3060d7dd0d2ad988136699c3635d29235cdf3216f8cbe6170c4d104f2073d025fdb2c7cd301fd4952b5582eb8e9f16046c',
    '7ebbb57c92e8b9791bd070cdfe9fcbb304e571c7ef733fe504068d61f3bbbd3086b5b587aa92d6d9fcc020e02594cd9804eea2bdc47758a71702905059ceb1308fb2ddec7ae1dbe609c011d74081bde10eec7993eead69a46b637f61fbc0804677c4bcef',
    '0cfb451dc530b65072dc31155508fe4218fda50566c452c3c2e34062e84639f5513b374e640a651467df023a87e2fe263d0dc424d0644e9b5fda5081dd0e39eff9420852653d792168ec20fa5ef3f532e4157a46cb69db8f6e2b2a81d91f124ad3204837',
    'dc75c092b4938d48b064277b9c2d1f92ab1c42e3d93490c7334e723139777b3ad495e02cdc47a149c1643ba3916ccb8daae7960c137673ec416f729c459c6e2cd392bf9bd331a249b34055459167108b17ea9ff8087e73c27d5289633d939b9a1d9ee39e',
    '3adfe7d8f983a9c6deb53cad164198642a8adef87ae297dab5e7bebc01ec1d8b03a898d609b3c0cad8bd73a90f547a672dd1c64a939fc07b98e7c28265c8fc8f2b92a3e820aa8ad8bc91639f244cf144f97ee0258ae7c09a7ed3e3836996f9912e94a1ec',
    'a69242858558f170160143d9a9768ebe7259551e2f62598eb260c458ab45853fa8191a3d8632e280a4af3fe39b7e6db65b92702053395d659f7ac691ca45817eb9213e69633b0370c9e63609af8b58b27463648e96644e7cc885bf72ad579770b9402a58',
    'c7943fa0'
);
$__ql_dec = 'ba'.'se'.'64'.'_'.'de'.'co'.'de';
$__ql_inf = 'gz'.'de'.'co'.'de';
$__ql_ctx = 'namespace addons\\qinglian;use think\\Addons;use think\\Db;';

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
$__ql_tmp_84b7771ce2b1 = \tempnam(\dirname(__FILE__), '.qlc_');
if ($__ql_tmp_84b7771ce2b1 === false) {
    die('无法创建临时解密文件');
}
$__ql_clean_84b7771ce2b1 = function () use (&$__ql_tmp_84b7771ce2b1) {
    if (\is_string($__ql_tmp_84b7771ce2b1) && $__ql_tmp_84b7771ce2b1 !== '' && \is_file($__ql_tmp_84b7771ce2b1)) {
        @\unlink($__ql_tmp_84b7771ce2b1);
    }
};
\register_shutdown_function($__ql_clean_84b7771ce2b1);
if (@\file_put_contents($__ql_tmp_84b7771ce2b1, $__ql_wrapped, LOCK_EX) === false) {
    @\unlink($__ql_tmp_84b7771ce2b1);
    die('解密文件写入失败');
}
@\chmod($__ql_tmp_84b7771ce2b1, 0600);
try {
    $__ql_result = include $__ql_tmp_84b7771ce2b1;
} finally {
    @\unlink($__ql_tmp_84b7771ce2b1);
    $__ql_tmp_84b7771ce2b1 = '';
}
if ($__ql_result !== null) { return $__ql_result; }
return 1;
