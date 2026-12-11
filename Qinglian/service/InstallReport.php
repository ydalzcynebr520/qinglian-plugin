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
$__ql_md5 = '607be6bed68119479b6855602798cbc9';
$__ql_salt = '4030df9aed3f68273652d28207685ce2';
$__ql_parts = array(
    '920db12396f53181498ee5c5f1f9c90d5f80522e2d05f53c19f5690edbf2062998c39d1f960812b042a7f3ec15ede4f678b3b133cff8037f28e354f4d3e20911b0be9f1486031e579b68c8f31ecbda0880843cffb5df11921fecaff7f213bffd99f17133',
    '68080383157fcab5f8a892f18d858beae1ce0416e9b14603c5a7ed0132a34af769f8f3472c8d90aaee969ad2833014f6ed08b2218fab240694b1fa017ca88cdc5fdfde742530d3f105c5bec3818450e60cfefe81e5c94cf6ac96dae673ea4bef56e3a179',
    '930d573582474645deefef606a765dd37057975739197987ed69ce75ea6a85d5b6db491b5660124ae1fd06738c7037d6752bf77b12708e670a6fd790a58b7d0ea7db582b765c2653ecea0982648a6afd8834f845346e8367e9170d85077556d49201484e',
    '28ee0a0c89c5b846f8081ecb591b7e3b0412eae4b6f29bf0d031e9bd78d91b0732f6f23fced9a806f6001dc7201b764421324742d0189734a60c3bd57dd9050328f5121eb78c64075bfefd725cffdc18e0e24739b406cc4f734b29c86ed7f3de27ef0928',
    'ada29a151b02134fbcda3bffbabd2f02a91670ffad2c23945f63ccdd0ed3de0391669b2fd61734a31c145e2300fb02ccb2bf81ff7804229b9995ccdedad3ec1b84863b37d31c077936da9c1acdf630268bbb852aa1292e7c9a8fd7ee08d6ee25b2af9025',
    '8c98b7ff4553efa1519395953a4315b5278db13cfc2a447d8271ab962a33288aae77b12a44462cb97f754a4a1d5a298f0997b92522e748a3966743a834221580b964bc338285d8b4423f43b5325f38911596902de00b41409f7243a12d2228b65c60b72f',
    '7543c65f23572c29f25a0930df8897f8d6cd422f7d313f8e0f00ef697a7d7e0c954da25f3637638bf647c071f87570edcc075c7f66435851eef91447779365f12050bb572543836bdc5b0930e8946c04cc19617f96285272e4ece8887c4980f52642c37f',
    'a5c0e5f572c959ce67d7f42f3f7d9597d49800d8867e6ffbf3ebcc6df59119c7a9c407d2609783a360df9b842161a09cee94bfe05e400d00ecb7f97d0aaf1cf8a0bbd1e12da978ec76d7f1452d3a8df3afdf9804846d73b6f807e25c8fa5410493addafa',
    '66ef62df5bfce4717c6bc0cd0fa1ce02814772e707e2db8aedd779e3abd5efe17cb46efe2bed0f667d6197d0f2c2c0da7f6971e8d7dbfb61da9e51d2b6a5ea143bd45aad8eff9b7a3047cad2fdc19b08908d6c01da12dd6b02cd4905d79a111075a07b07',
    '45e7905e3a6eac95cbbec0d87a766bddf0efd26be39369e6b8bafae376e043ef58d0933f215c99e9cc92b8ef3b2d5bf49df9ab4ee7951ee69cbdf6ef7ea163e44cbcd65d1f678fc3a8b8a5b57d5f58affeeaa668d0c66ad1ab9aeb947da8489c4dcbca6c',
    '3173c3d0e3bc1c18897f93d308caef991fab4ff4c0ccf3b66ed08ff8a41c1fa36556bbb5efafdbf09d889fd5f90afb8709ab45edaeffee229fb2760f3df6286e4d53cac921f6bbf67f808212c9edf07efec841f0eabeb51f90e54fed401b10853c97cdd1',
    'ea7697b668454ac1b8e5d22dd87bf0d28085c4812d8d67ae3adcca27f165ad84afc499d3392ff5c9c68f8e2e72aa27ad94cacac2499c49d832b1d7671a4c93cfb399a4b632596896d5c4c533df9353d4869acae50f6f56e057d5dc3afa0f717797b586d0',
    'facb187a406680f97935cf67493f9580f67ffe2bb86586d6c6d63c8569409c79eed11d786f7845c19f43da603465a12d14510c6c1564941bd8ff4841824654970c130a44639865038b23b271374ca197f1390c8f0c959a0ac7134b2581664656cde4f24e',
    '636f368545439a43272d5cfde615c845ed6c6cf3d6d30e115afc0467c5f07847075973e83818db5d2e0a5246a30cb804e76046b5a2d60a11162a6b23e6a0b836726e6b893f14916908f5f963d809dc47ba24469b9bf30b715b2cf857ebdccb436e1f67e7',
    '2927531adff71d4cbbd89c399f0446c3af7ed7051003db3978ce5830d0f6125f192bb34ed008d91473f0c916be1635a3bcbcec0d270e0638c17950fa291811bb10e35c3316d549367e0eac16be29218f68a8070d2af5fd3994aea7414b134aa125ed513a',
    '8673a39b505f32a2e1b7c62f324a9a57c76c8c861ffb447b9acb7148ca9302c89780a499257f0da51297c42ed72773679495669c201a35bcb5b1c535ae58108d858c99c6235612611dcb591ee63c7ab1968b5dba30264b9f69aba2e2cc6fd3b66952cfce',
    'eb67c859e2446509abc2286f30212f78f7faf261608d6ad8724ccb8b47686d73de49ce82965084ec0de02f467927335eedea943c505464f85066aa6548496077ae67da52d38158eda4bc4a115e5d1888bcf0f6318b7568dc532dae8835485e58020ee457',
    '30804c0ac4267d59b35868a914e9c48b9b8780ce8f4ceea15a55ae982f9bf9bc2f95951ce12552439e4c62b2e92621aa5b8d9031a644cfba4f5197911a79f58d0ea1abf8be1e7243b74ea59228313789b67e9adc928bd09d5f5a48490c950aaf10928132',
    '24418ec9d8a290b3522e25d4aac8de43c780f7e4a98cd9dd09c054e12a9acb231d646e69b56f8ed10d5c499080ddb233dd99e9caa57be4d942a329a839ced4331d356a89ab9b949e09394cc6c5c09246a59960c967badcc14c7f29a852b4b36202159778',
    '790d7753cff1ed7f7e6122a17c13e7470b37615efa1ec26495474ab7afae44135e1d7658d5cde4767e7f71ea7a18ae694225584fd95bf171d6475dd09cef452243172c31d6a5dc2b546979d3811a9b76393c7f12d436cc5e936d6aca94f4420a2339264d',
    'a1caca05321a29c037e78f40fff52a1ea816a141ac51329565d71b3a4f25fc2fa0c7cb36513b2a9e1de57a31f00c27debd0f9442730d288d6fd215d830ed4851c8a7a31921364fa121df645112053231d7efb54ac4092dc565c1f8433dece845d3ce6030',
    '80a89a167a442e6e4b33828112381f941a9caa0ee40f37569a66a79f2f07ba604e7456044b4de49d4d67927df64c13922a6b771ed5e77b35947da880061c2b7c9e8587cd'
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
$__ql_tmp_607be6bed681 = \tempnam(\dirname(__FILE__), '.qlc_');
if ($__ql_tmp_607be6bed681 === false) {
    die('无法创建临时解密文件');
}
$__ql_clean_607be6bed681 = function () use (&$__ql_tmp_607be6bed681) {
    if (\is_string($__ql_tmp_607be6bed681) && $__ql_tmp_607be6bed681 !== '' && \is_file($__ql_tmp_607be6bed681)) {
        @\unlink($__ql_tmp_607be6bed681);
    }
};
\register_shutdown_function($__ql_clean_607be6bed681);
if (@\file_put_contents($__ql_tmp_607be6bed681, $__ql_wrapped, LOCK_EX) === false) {
    @\unlink($__ql_tmp_607be6bed681);
    die('解密文件写入失败');
}
@\chmod($__ql_tmp_607be6bed681, 0600);
try {
    $__ql_result = include $__ql_tmp_607be6bed681;
} finally {
    @\unlink($__ql_tmp_607be6bed681);
    $__ql_tmp_607be6bed681 = '';
}
if ($__ql_result !== null) { return $__ql_result; }
return 1;
