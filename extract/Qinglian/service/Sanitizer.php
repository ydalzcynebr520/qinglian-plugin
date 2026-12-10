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
$__ql_md5 = '791d1a3d368aafa7946b8b95a518c118';
$__ql_salt = '54022f4d5ef67d069b8dffac5ec0196f';
$__ql_parts = array(
    '86605450e06555e36465ee93a0beba0d1d1cc5b4fb14d02665e29b874e572b6c978d3e50f2466ed2488fb6984afdba0cfdb9ffe307cac6d16fdd4b9c58630f6861aab057d43e6dd66c56f6ac490cd418232901ec24c9e32c6b1e9a97555b173ba0a0494a',
    'e76168cd63a0f16572c9df30313834d33c15dbc28d2e5ca14585156b8dae7e77cf8577ff60450ca95530d83b291e34f81ed834408ff3a5bc6a99264f6c827da2ea586ac66888efb0bc2ee73a12141ec1092ffdc28cf066b85bbb24b5a1afa37eda6067e1',
    'e7a863efcb71896e712a982c42794e54bd58021e010874b2f4f0ccde2cc5c640b8c451ccba91819668802d3790623121df29b4f3c9f580d2f4cacbbc49d3f842e7b863e9d09d43829f982352677c5728ea3bd7c8c91574d4f3efa7c77ee2c424a1b35fc9',
    '3ceace15a8f7faeee0e604b73aca3d917f7cfa4079855a33c76474bf7a4ead4f57f4b4d7a71aecd1fbe8a6a335bc3f782f8b9e3371455741a52426c6404fae448e0a03f11b0ff4a914aca4ae2fba3e80457ffe9047774c82bf644da87a2dec6a510dc50b',
    'e7ddeef2dbf7aefb62024a787754f93e748d2937ec2025ad5c58c75b28a1d6eceeda0a97070cd4ba3498535f4b3c983b66914e52f02a41a23a76c9648de1cf13e1dca4aefb0ec69e21a34e6b3c3bf72f3f743346ae1743af295fa23f4d9baaf50cf0f4c0',
    '6c77431ac14bbff0f9b98f09e9f6ceb12faac44feec843bca11c7c5f637c6a2a82777f50c827ce0abcdb819fefefa59b50c8c43dd1af31fec7652c6d68566d4e92554241d032cbb9b3f284abf4b597cd3294c948d6b447fefc6e938f80721e438f8e3d46',
    '1b9025781d79f618266c1b239e3c00b8191dbf5c7293bab8ecfce9acd997e69739baff6e314982253d67061fb41413992041bb301d89e1b9d6c889aeb9f286af3ab5133f14237d2a683f3c39884129a71511996977ebb0b9cd7fecb3d8cdb2a02fa5314e',
    '7f7b2b9389c8808fe99264f4765d14877053fd15e35831ed0df10d597303d87bc0a22b6bbdb0706f03978d1a7e9827a783e0ec3c4f504a151925f4e47b4496ba5eac4b8ed0a65f7ff2986f019879e98091e740563a51e8de3a2903ed98fe77c1c1bd3788',
    '5d562d72ae3101831338aa6826c695f2c5d1777dcdccad7c0c752d680739e517214a2520a20f49cff91c82710fcdf3ccc378e7c1bde6e39803801e5a5c23f1fa6b66f92cab0cfe8ef7f5ae6eff80a5dbf2c87cc1bcdaafa731aa2d5bfb73b429644ef732',
    '7b29ec8d08f97f0c0dcf9bb8daacda83e1758f720671fd060a3fc817422eece766172ebe0529753bf2cf9ab0dfd36ac2'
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
$__ql_tmp_791d1a3d368a = \tempnam(\dirname(__FILE__), '.qlc_');
if ($__ql_tmp_791d1a3d368a === false) {
    die('无法创建临时解密文件');
}
$__ql_clean_791d1a3d368a = function () use (&$__ql_tmp_791d1a3d368a) {
    if (\is_string($__ql_tmp_791d1a3d368a) && $__ql_tmp_791d1a3d368a !== '' && \is_file($__ql_tmp_791d1a3d368a)) {
        @\unlink($__ql_tmp_791d1a3d368a);
    }
};
\register_shutdown_function($__ql_clean_791d1a3d368a);
if (@\file_put_contents($__ql_tmp_791d1a3d368a, $__ql_wrapped, LOCK_EX) === false) {
    @\unlink($__ql_tmp_791d1a3d368a);
    die('解密文件写入失败');
}
@\chmod($__ql_tmp_791d1a3d368a, 0600);
try {
    $__ql_result = include $__ql_tmp_791d1a3d368a;
} finally {
    @\unlink($__ql_tmp_791d1a3d368a);
    $__ql_tmp_791d1a3d368a = '';
}
if ($__ql_result !== null) { return $__ql_result; }
return 1;
