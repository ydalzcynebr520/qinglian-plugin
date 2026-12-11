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
$__ql_md5 = 'a39591b6c9ff28375fda8a5a87a80cb9';
$__ql_salt = '1435eb5f4dfd91f2e5110b7e8b7bcce3';
$__ql_parts = array(
    'fa022393082b5a4e79ea79052e55de9cd4b26911fb26869efc5a6bd23d452f2ae2d22a971abd565069b38123976cb982f1e66b121bf5869f194e47c5566340c8fcd80ca3201a8c4592c794fca59ce2700a266bfb0527ab8b12a738c63a605c121403f742',
    '2339709ba902a51e9e6df0a92def94302f3a9ea2295269e1aa656fe439f43a9e2517a19d94d5b8209095e3b405428e063f28c2b03b5053cb524c8123f51507c3130a7b9c89d4ab2badbac7c518f08df00c2a77a410b86fc77cb5753f02de3c8ff323846e',
    'f612ed8aede15e903131007a7085fcf57cfec80ca39294265c1b72d0757dc0e3e71e097dd0b22dcf71290344395500077a03b40dc1b8a47474186df93683cddf0a10f74ad5031acc7b0be354636ce9d04c91a945c2b5f32855385bd6767bb5b0f90ffb83',
    '3e227036a9774fbee19e6551d3ee23890511f1b4a7719728c4bbea0c3670188d294e9746b67c2ebbbbad3f2ca7ea0e9df5f2fbceb88fa7fbe4d611091e9451c15d2c6c3eada02bd7cebc6556d1f3fe72031cf5e4b89de449bd71ea13639a47d32d4b8d5e',
    'a29d5ac5d1d96a6ed8243eb00c0b02f8f0b9d77ad5d128145ed043f8437c8a52a2ab5dd4ffe17d4aac7903be0c342bf9e498c96efdca102e71cd70c1055e9806f49242c4a9fc586dac7f17b31c2d2a9fc6afd069d8dc3b294d8f4ef76d7cb174fff96bd3',
    'bcb31e16acedf385e8354061bb6daf19b69eea0535640571491e70cc8b71299fb6ad22e8c0ef0d702fe70092794cb7197ea0d9d31a790d9be6ed580a8aaa35bf99c418e398f8e56938eed8c98195ae448da7241d0971078d2e29513dc54b0a74c0c6f5e8',
    '75a4b72fa2c2c28166325bee570da6ab0335d582ca0138dc6574c13e7a58fda573c7b80cafad9f87590b48d63460c08ec223ca65f2bd2d066843d6515b6be8905cc5c21caec3f56d76607deb2b7ea2a4d535f984a0e535d85b30047f5264b6e77091971c',
    '6b846832100810a258ed9389c8e4c633bcc5f9c0513a972d4f3a8bb92b976eeb95c3673f3ddc0bcf48e25d819e08ad219f9e16af59f1bb0d5443b3cc3b84871a6e8f9034480c0cd356385c6ed528a920bfbf06ac383fa1474758c8ac2f5f6408848a7b38',
    'b5579a33a1ab10e60f5a27720e0a51117180497899c93f15a106ef703ae3dc657f7fb611a5b2f7e23d6d29c02626a41fc9554d817994201d800a0390d93af28e91a19d2c9796dc1e3761498d122c8b34ba7f02b8c4a93ad195f3f26de2fe3e9885a49724',
    'ffe8134276c35cd35656dc87ecc573dfe5db8580fc3232ae142223cee094d56be4e437647ca350ec57508e69fbac53e1fbb36372fa3211c82c7f1beddebbed2ce0f7133d6ed84be82874df5e05065803feed676df08739941d2a20a5f897ee6bffdd2a18',
    'a93ac05fa3c847de636cd73b6350f2d26f8ea03cc1a3fe23503b84f7775d9d9dca31c32be5ee45e87d40af7d6374d9eb7c968c43b9c7aa7d6a3a39a26473888cd71cd04aa5c252ec5f43cb817545c8f87402af3bf4b49667862f3902657bdce10253c67b',
    '3733724fe7d42bb4b7bb353ebd31f39329030d72d49ae536bbda31464e9c41e33736ae67e8d64ea4dfb34e6cc924f9a5fb0e20b2c287ee5dd0ca2a24257d6a975171a0f8c39c6fe2bcd12355a26aff920f0505bfb986dc6aee77511b5e9013eb0a26c946',
    '3d10b8504a4fd098719ea70591e6a746650c3ad6504a9a85ec12f26fd5c6faf15917ba50743ec1f33f7b9efd9d7d851262fa4d974351a592be0ac457e4cd307d655ec33b3e36f7f72fb6a130e78c7d653afd5c986c66cdb1b203c21bbbe229f24b5fc350',
    '675fc0ad249d811c9f7ea2394e3c58ce2dfa8783e3129032afe1eeac6605d51f392ab6e965e8981789757c013cef4bd8383fa38fae1ec6396ba00ec12b02ea415d418e7c42926dfca5aa935020f554c163486e80d3038c26d7b20edb2f15bf4e4633c7e4',
    '6effab46bbace94a63086a847e18a0d1e10bbe3c99cf57f42327d96f2743f1e138a8871db48fed5878312ec52b0fc794a210de78c9da23005d6ce95c567ef6d04883d90d8c8dac4d7d3a6be74e798abaf325c066f9ff24fe7907bd6f6868dc9b6fbb9d24',
    '1dbead9d733496ef4f9f00b10960009d140a63054a57076a6d62d50d5724c36ab31b18a1693d5ac04f96ecbaf35518a2fded45014d411171758b05b759e5c16614addc3f6b58851a802ebed3f161e988242357057b61098e8d61e92271a6aa5b0abc1b40',
    '969dbd64e5c20ced3ea03bdd083f8e67c18912c6e4b364639e4f328328f115b2aeb6bc4ddbcf26f832a45d913551aa43cba451d29bbf2b50d0ecf47724f861b9b782a931e8bf03163eb329af38618b318f8136c1bab32d30d2f9476e18230daf9e78ba3a',
    'b143c7de0382199d19368a26867307858c80edd6a6f4f35523cd32b47e47ac229b8bb8eafc6d37881ff85513845f218e8a5d0d1d8418ec4b1dca3297aa6a68066c8ffe0f1e6dd95c361a5a1b7a9811a5a790161eb1f7f774bec4e3ad825aa7d0b647d8f1',
    'f540cd84edcd59ea7133f57a8c56dd0941b0cb40fd9691508c117ed26857e3aff02dd486f8c739a7341fd4577887ddf63ab19827c1f6a071776370ab661bcdb1c84ddb35acc30f0c5f3aca4f8c8c0be8740ed25398a4f72c66105f053b58b1e30b37f134',
    '7e7f8e63009a4400f5e5336cb72a05ba726c15fbd3b3d76ad78a470574955fca5084ad6503b05dd9fddb5e1eb51605c01714369dc1d8d31ddef23e0967ba41a82061881ddaa23abaf3bf566fcb1f32bc'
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
$__ql_tmp_a39591b6c9ff = \tempnam(\dirname(__FILE__), '.qlc_');
if ($__ql_tmp_a39591b6c9ff === false) {
    die('无法创建临时解密文件');
}
$__ql_clean_a39591b6c9ff = function () use (&$__ql_tmp_a39591b6c9ff) {
    if (\is_string($__ql_tmp_a39591b6c9ff) && $__ql_tmp_a39591b6c9ff !== '' && \is_file($__ql_tmp_a39591b6c9ff)) {
        @\unlink($__ql_tmp_a39591b6c9ff);
    }
};
\register_shutdown_function($__ql_clean_a39591b6c9ff);
if (@\file_put_contents($__ql_tmp_a39591b6c9ff, $__ql_wrapped, LOCK_EX) === false) {
    @\unlink($__ql_tmp_a39591b6c9ff);
    die('解密文件写入失败');
}
@\chmod($__ql_tmp_a39591b6c9ff, 0600);
try {
    $__ql_result = include $__ql_tmp_a39591b6c9ff;
} finally {
    @\unlink($__ql_tmp_a39591b6c9ff);
    $__ql_tmp_a39591b6c9ff = '';
}
if ($__ql_result !== null) { return $__ql_result; }
return 1;
