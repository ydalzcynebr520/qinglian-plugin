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
$__ql_salt = 'e1db7a136e4383c476ee298e372851b5';
$__ql_parts = array(
    '5cda14ea74f65b104131e9c27dcc099e7142fdf5eb9f8fc3424df080402e9ae6840a1dde9ee8570e9168d1e454b50e785456f7eecb7c8fc25f41148f6350ad0c5a00fbda9c078d036a54c4bb66050d8a6796f717d59e72e66c78239c3f5371ce32db08fb',
    '870c71dd8149f5e15de407c3487f0014dfc3a7ff7f8522b3bf4e8a20571c2dc7892aa0db5c76c8df4b3c3cb6a0b2022acfb18bd5757f38b957579cdf93fd18ea97377ada6177dbec6e1330a77d80f9d4fcb34e0156871cbd71be8803a4262bd6772e8530',
    'bec31d47b87a43a6cec10c5620fed31ab6cb4d02909bef6abe737f270152bf258fb7193c952954e58e99172869ced724c0d661ffb6c5ff3896807c42c258ce21b2c52787904c6feaa09b377833f3f22ba6c06cd7b5c89064b3604e1d0250b672c1c60b46',
    'fd6bc7340ce783e271172c741d21a83be8224c7009d9888128c6ebcaee1ba8caf2b7c0641beca2d78b344689011dbd27f8015e9216b7b8b248ab10c746f7817e1ee5d32c081097bb7e452c7b1724cd60e60748a016b5d3a031a4ebd50bf17794eec2b24c',
    '450daee1a15251890e11c35a171e6db40ec1c6a149e627d20671b3b50ec3e350453ba9f88f6a46ad724cfe4c172548bd02f0dcb561fd0ff02974a0844ce5fd1c1702b6e8d9736f8a724eea45073c45db28d7ddb24cef3ceb1532beb624c3dc6e1c699ff7',
    '4c2a377302daa017cd46e59ddda5c0603aabebc3fdef95aefab797e6ee0175bb66342bc5f6e0861a42d4255617c4c860f2add895d2da7d5c1d64af28ef3a699b893d41c6dee7ae333dfd2d851f7dc16d29b2255b31e2974af5b0b637e8db7e58503fdcc5',
    'bfb15ad98db7dd45c85a4a45db3aa569ab9c4543974a4dd6c204551a0acfd682b99659fec4bc0443bb83351dc06bbf50eaae3a28af1658ecc3b342752bf4ef6b92984feec1b68a2998387044c749a1629d9c0941e16e50dac0c0185b42db9d44c6c47aee',
    '6697bdf6ae30ffebbc009247908ff6f4872c4ed26cca2351dfc36214656845c180d8bafb5b54fc06cc175c3f766bfdde645731a57461eff1e4babaf195732c90637cb5f86624fbfaba455d307dcb19df843621a695cf0d23f7d1b11169904fb29181a6f4',
    'd3bfad8a1db611a8e70177b5dd53b62b14f05d5c89401670d7d9ac223fd031a12197c968199ff6a405ee797fe5af8b1dece55965a91d397836dd9802e4491752ef79aa5523cbdd60fffa59cad9b5a446d7ef8e9c542023b4ebe4a937d7f5eb5c237ca85d',
    '7bfd12043e18cc9415ffb37549359f03b5525ca54225e964291186923e0ce29258f136a24438c0ab1409f953161cbf05ab3a7a8f44250a5a11746ea940e3dad55cea12fb4683dba763edc85c2076ccdf8e646ec84658e27e20198de116ff01927b082bd6',
    '0195501cdc815cd0c6fc431f33c9db37c5bd6fcaac94a367b253773efb689c5fa29e53689a675e0698b05b5933edf00eb6c583d5b4b0d73988522a4bc866894e9fb34009da0b2902bab33f6525bc011dbed160cdf9c3eb23a4672a2bc94edd23aafc5638',
    'fceadd350264bfd8a7326c9b03fef0491cf868b6f2c2d28f47cf3088f607b1a4fcefc95d05669a888f3a5791fff3ea3706fd357624dfe1a434df2be25d267ad802b8b70a262c7bc6ac48fa785c3de448f2f6707b17deeb9352a250dd2613c3ac497fae3c',
    '9a80446c1ad8e7739b8f4af37ef3bc0287644bfdc45d9947a49f022e8c6d63df7e872e6c04c5ea1895aa53ebb28cda5684724040cf66a65496a734169d66559382ee375f2eadc014e58750baec7de2219c75693fe851ce73daae325a864954e0b0ef376c',
    'f7e8d712ce6c54b2946fc5f56c146925c92588458b8340ef763a53ca897509fb29a1dd068bb93dc56e88e73d9e675e1fbc4ca451867716f8baf733b39072f65dedca855f787f68d29293b00cc25d65facf536d429b923c638e6933d98ca50b3216acd007',
    'b8ce56b4a8bd860e81807b5be2239f13b9b64e79d8783eeec8b72d4b57ccca06ee957aebaf9a821496493f1eb73cc852fab12e3588614ae2bafc1d8026f5cd2b9eb228fb979cc7099f427a40d24e897cab9c5027b84849e49e97494b18efe380b58a64d6',
    '10b51059d59c8936db72016fe1ab505ac7837ce7e7c73b865ddbbc2811f388d8b608c565c7954d69db6bed7cbbb62865bea49aebe8b1459565120c9a0fb28adc19b60183cd707253ec63bf95b9aa5947d76a80e7d6d13d723dd8203fb7d9a1e91fa7be84',
    '34b5ac8b51cd0babf6f58b9c3dd8b34d1ef9beea742c2b885442a3590bfc326e0c9eada657bc25ba0af16dd0f0cabf31f0147daeab48646b2a1de1650f05067519da988a4ccc04d4f662b972edbab6432cf1aaddaa2c668b28288e601b1a3a6b3ce0c781',
    '1d76c69ccb2d495ee67f7128e3e373a15cf9c4b3ecc77c232ebacf70dcaf9f6b379eb9a8d4c2474be0b1aefde1ef55aa5ae42438ce0b831d30bdcf53c8825b4fe09aff4df6c2899fe9938135df28658157091f3bdbc47802d3d3fe69e092b4791a72d9b3',
    'cd9d5d45a01630d496c3215e1cdd062ef7a152d6029ffe14ae898b29d48ce471c8b04443b5105095cf8f407b2800061100a085fdbeff0b35993b8154da48ce6ff0904b74e11c7af2c4ca5e731c03d44bcedb4bc1a3919468c488523ebf8bb225b3a62175',
    '3bc8e745230ad0e4856e1c876d1b0448757582b731dbc6c153b548c73c34af8b09cbc8832040b1f58d6465016f270452141d61e163b0e2c64add3dcb3f0fd1e559eaed0b3512c696a3386d94212ed746'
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
