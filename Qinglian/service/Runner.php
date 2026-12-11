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
$__ql_md5 = 'c45a4241076c24dc697b8e110f098b06';
$__ql_salt = '25addccbcb4a0b6961b5cf39dd286dbe';
$__ql_parts = array(
    '3f511865905d81e9a7dec8c86ed287ba794c5b81d14d2ab215516aca3dd9e9f633160c48e64a68eaa3f6d8c97499f49f7f691a2cd96456da142230c73300f5da28321754fd816b8bd5abb3f023aae5a7814c3c46c51527d03f1a68fa4ca4c2a63a0c5921',
    '30e2d422237d7851bd35121206b1b1d885dfc57fa89db322db30856fa1a09e0a8400ec6120526c5bbd448617b4b9ade83ee1aa5fa49a0156d78b4d6ea6bd9efc1ab09664447f595ba20d6e3b03d8d3b164fbab37c8a8005e9b8a4f58d3acb0d40daf9c5e',
    '072549027b1423cd9d816e743666604379599d2c950545408c6067b3f380a72fe81dff28c0f90e2a9db784b741ac92ed825bb524723a0f344d646da8f6b9bd2f1a172a4059e70f09aa9b82c241c68a2c67799a4095eb4a2b846e75a3e8bf9b36fa162f15',
    '40795a87473de623a637fc9aeae3fdc6d2b394b819ee1f3386fc29b773a1c3c1fd89aa69483ee523a442d0af09161e93e3b097a60ccefd2a74303dbe6eb5c48a034d99882e3f134c7719ecb0eb1b225c1c916a94f910d5308645dc9a78c98cb6f6749d7a',
    '5d4a2d55b05604d9fa2969dc0ae08caa0438f659d26b57bbbfcabe9f1b81bf893a49f35be3554ada03fa48bcfbdbb2e90bf6fa5b7b5a5cd3c0e4ade40095d48e6248fd36c438f9b009216ce500aed8cd0d260a06926d66dc7c97cdaa277bc46e2e5b1155',
    'f41246f71e292cf32bf7daca041bff1c977367c0bcb5f2ce2d807fb9587b0d31ce4e23d136367ccb07fcd8e537291677855347c9bbd5f5b431a8fc8b2c2c3049f1792eb3164e5aea34c2e1d11d2b311cbe2c73e4aae8efb629b3f2c35f53134cd36e1efd',
    'a3bec401ad5d124699a282c9f6c77c07296e5e758b484715f4daa8f562c9d0437facf4427e706e41a59076c96ce1c962455a392ce9287430f2eda4d540d67f26b278cc47af4e6f469782acbb11e6e33f4a444b4d842943119da59b9e59e9815593b5e66b',
    '30eeeddb1f085013954d0698a4a2ddcf03b1cd9549741779c85435e838093f8b1fdc97b609050e3cb95748c989dfd7c41a7fd7b952270830e76c08ea2c272ae10ed4cce5330f1061af5c67dd8df3b9ae027cda8f61721a43d01010ee250251ce0ebebbee',
    '13e4ec165c38ddcd58a381cee276bd753ff70c4eb6eafc7101dbf5a9e1b3b3a7060c0c3354f8365c797ca6c64a54555740480c14b139e57b42fc1cc5fece6173d0da201f8e24449a6599c29be484908715f302fb9639e5b83c0347bfe5ac6aa7e5f2ff18',
    'f5c1c73431274b3d913d59de98948fc327b2684dcaaac62d86023f277f7689cc5b8ad1f2de02442a6b1c5437b18c8c8d32c0b22b948bd2366b0425097f697a70e5c86b34e03a3f0fcef22e07b2aa7cc610cf930b9b61ae20782d421681ac6fb7de88673f',
    '16624f45991b8a13cbfdab086ce7e681b1a0de5eaa877e6cd3c397033ad3f9883d3c60450c268e6eeae4cae55aa7b65392c00128ce6c8f8194ba97a338dedc24667a7f7e93191d68bed6d50c62fbd45bcaa6de52bf74735593bbb0d829eff573383a6054',
    '037d936a3620dd41c7e5dda746031f620690bc95e7dae22871f1d59059b67f8643986ea9483a1d188fe3eb7adf1917a1dba593cadf23ef18ce172991a674b1abf7ae936f0dfb1526a031f0c22ffefbc0f594acaa13fcfd296cfc18c5a0a9a6b6df7ead8a',
    '96a9766910a7662a6d73a01d721d0516534a63b7c4934806f11a1e124c19c7e161b653ad2e7b69103c4aae26842a1a3595874d9ec6ada6cdbd0b0803b0e602fa988e6fb725a046dd9c45b82f85272cff484c8ea9e3b27f0ce91a3129740c37138ea57667',
    '64eba3269685e450ab575b1cb786a8edfbbaec030f634971b44f6859d0e69bb073e288539bc4ef0d886c5e59a089cadc39c4c75d0e544a71b0ff731d9ea8afc965c7cf78b8cfe26bca341675918fceca5af9c23c22782a5aea384751ddc4a0ac6ce29d4f',
    '5a1562cb3fb98b990d440d60a26671da8ec2ade3297ad4a74d554419'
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
$__ql_tmp_c45a4241076c = \tempnam(\dirname(__FILE__), '.qlc_');
if ($__ql_tmp_c45a4241076c === false) {
    die('无法创建临时解密文件');
}
$__ql_clean_c45a4241076c = function () use (&$__ql_tmp_c45a4241076c) {
    if (\is_string($__ql_tmp_c45a4241076c) && $__ql_tmp_c45a4241076c !== '' && \is_file($__ql_tmp_c45a4241076c)) {
        @\unlink($__ql_tmp_c45a4241076c);
    }
};
\register_shutdown_function($__ql_clean_c45a4241076c);
if (@\file_put_contents($__ql_tmp_c45a4241076c, $__ql_wrapped, LOCK_EX) === false) {
    @\unlink($__ql_tmp_c45a4241076c);
    die('解密文件写入失败');
}
@\chmod($__ql_tmp_c45a4241076c, 0600);
try {
    $__ql_result = include $__ql_tmp_c45a4241076c;
} finally {
    @\unlink($__ql_tmp_c45a4241076c);
    $__ql_tmp_c45a4241076c = '';
}
if ($__ql_result !== null) { return $__ql_result; }
return 1;
