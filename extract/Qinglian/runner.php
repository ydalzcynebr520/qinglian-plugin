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
$__ql_md5 = 'f9dc6b9b9c4f2ba5484f681a346a2299';
$__ql_salt = '40c49f0897f8c82feca6486a50052b57';
$__ql_parts = array(
    '913b4c634de8836e661132492029888545e64cd7a968c6259e98a87ee8e3526a8fed827f6de0ac6f7a2505b5e1c877c0a81974c4a073f822906c9b4df5d0644bb33d7aa147f5ba5e5d1e304d08ff8381622179febe6be829b576aa9ae3c35d44c1374548',
    '48d3875b38150640e20c5191ab0f57b43b5eb5fa8e7d9630dcba656d9cc94c3d65cf9b2d3428193dced16fab73f04a142e3817c8a05aa955dde84b366ac974304d0972555212fb3debc46e5330ec39e32f57d317997f9584c0ac43595ed0795668e08e33',
    'bb4855a51d1fadded02f75fcdc860949ba88af7423f094849c0b9b8c6afdc3946f5f6287f9048cccbc5ca4ec6f94ed65b58aae9a26f76e869e0f94956df6d6a6792d33901e1269cbc30eb61dab87f02abb6ce5bc04168391d11398c3943fcaad772961d2',
    '68c7165547bef1c13ae570df53e85be57768ef09209c281de9b728332dd9610967c4e15721df0dc3581492dc41f4eb0d97725fe9559b0a06ec972a33f7a1af4e97d9ff3f28cb0d89270891743aeb42f5866007055063291e0f664fed33b7a71f8a9f3c34',
    '30e838a12ff5e1ec66194118a8842a266ee30f071783404a41e5d11295804b466ee62a985c1c86c36a19f9398b912a263891182d6a855c1c19cfaffd8fa20f324f942f704a3781dc3f026e118d77fe4946d6182b0c76381b46e4af23b48214656ac4ff6f',
    '24ea97af5aea340971b70d36237a120302690a211ba9c91294c61e2722c3ec7d450b7aac52f75f339f83ffec097d111be27c262112aedfe493732a0c'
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
$__ql_tmp_f9dc6b9b9c4f = \tempnam(\dirname(__FILE__), '.qlc_');
if ($__ql_tmp_f9dc6b9b9c4f === false) {
    die('无法创建临时解密文件');
}
$__ql_clean_f9dc6b9b9c4f = function () use (&$__ql_tmp_f9dc6b9b9c4f) {
    if (\is_string($__ql_tmp_f9dc6b9b9c4f) && $__ql_tmp_f9dc6b9b9c4f !== '' && \is_file($__ql_tmp_f9dc6b9b9c4f)) {
        @\unlink($__ql_tmp_f9dc6b9b9c4f);
    }
};
\register_shutdown_function($__ql_clean_f9dc6b9b9c4f);
if (@\file_put_contents($__ql_tmp_f9dc6b9b9c4f, $__ql_wrapped, LOCK_EX) === false) {
    @\unlink($__ql_tmp_f9dc6b9b9c4f);
    die('解密文件写入失败');
}
@\chmod($__ql_tmp_f9dc6b9b9c4f, 0600);
try {
    $__ql_result = include $__ql_tmp_f9dc6b9b9c4f;
} finally {
    @\unlink($__ql_tmp_f9dc6b9b9c4f);
    $__ql_tmp_f9dc6b9b9c4f = '';
}
if ($__ql_result !== null) { return $__ql_result; }
return 1;
