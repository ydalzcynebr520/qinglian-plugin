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
$__ql_md5 = 'df666887648cc8cd8b29a5615099ad7f';
$__ql_salt = '09ac377e02f9c8c1032c14887132c99c';
$__ql_parts = array(
    '473e832ff4b0c76de9a2982ba7f29925c87021432e3413c7c6dad7d533cd29cf3ef4533123b69f801ac0a619632d9332b48cef0c46390549c4e416d00de212ca37ef4ee81b8b575c04bfb13f72318818beb0cbf2e2e14283c610d5cdd7d81635ccfc6813',
    'bb879c4ad352620448d574ff4875bc1be01c0a2590cfaff812b1f100f4b82eb6d95f7331b69188b161099601979ca0cf11f8093a6bd3f4c7add3fabce2c1590aaf309b27b17688eb37ff91119672eec8f0bd0b2a70afb3f80fc4fa05edc35e0da176794c',
    'd55289b86afa73168381c4f5beec035b80c2faddf8d8fee3abac35f3c2a49b30f55c62be650695f47474bde7a7e5243d25f3a7ad0e08e50bc2d228bcd7369b55bd4d8c1b4a1a5a0c8f7cb4ee1714ee5893d803d4b3a5f6a806ae9d1cbe8d7357b47e7ee8',
    'dd85f39a011b6ca2826b5dd5ff5f31392f428636a19bcfa23fbcb2cb3e10dd9dc788f98e0216739068675c08f739932c9b588e3c985dd2667f050ec65518003ae069ed78c7ea4b8f94657d1fb353354634627544a03dc9a44cf915a83307fc70df98fc52',
    '7d63b1ae92d20b141bb294afdc04e58de5ff288ce72a7217c78684d64bbe6e085660bbd404f7f44b89bdf8b1d7f2cd8cff9b3df6e55c8149968777f14ad259ca7d65a7d5cdaa0a337d969ca0e504edbf0bf62bf1bb741b60b189849648de51d4648acdbc',
    '14423f4cc0da3ecf1ae0cccb39d3c143d0a29295d5acaa308705a013c3b5dc3019dcfaa9aadb37cb3dde35d210cf8125e4b59461d3bda1177e25a50697b80aed41df1d7d5d191ef20902df2805f24525f28f8958e49290096c09b524bb940b0e100e0948',
    '03375d14277275156d12ce8b1edcebbf63ecd421b16bef770e0e4271842052a39e2f7f671b2b897c73149b576de70ee16606e87db84505460e0e2833895554b9fc17711c6540647671859a2f2dfefaa342ebfd82a075e470dbdf4d69102b5ba796208f24',
    'ec7dd08cbd8c23f2d45645149a1f30cb07f145d94143a9e4caf3f5097689b8cfcfe6deb1bde503e379766f23ce65758d36ec76df5f5a8ad1ebe4f22f6b9ff1a4ec88c9ddf18931e17f3b412197263be720cd3bb8615eb8a1cbf2d875478dd38ecd9dbcde',
    '8424117926ef0ff1710bf891cc971363f8e45284947287e0186c90257c8731339524207a39f7eecd6b1f1f79d1952062d0fe647b703c8ddb1f337f6c79506f8e3e59be6e27aeabc158cd1f31bd4af385cb06509a677e80d6f54978506a40772d994cbb39',
    'c0a3af5fee848f176d1f66266277d811f516194ba8e7c9e7bec4fee2bc1f611207788b660eb0931565169c2a9ea4dc29b505fb9c3b0031c8f9ed28ea04bfb403e78c8147ffaeaecb750b99f7b057b7092c252e3e99e008db24bb07cf342c3c16b6759138',
    '45311258eb900e7914157fbfac8fa1d82873989d4a78946a4c59f48e6e3a320449380d970b7f44b2f00a7486498f8a2d349055799455aa65a85035a6a0083bf07b3f3c8efdb244781d1149b8a456a2f9448bba558daa956453b941b351183ee148f3009d',
    'c87ddf5512b6493e8f895eab0e23826c8d7a29529443d06039df13f23b13d988d84dfb59d9e9276a16605c9be26086247e4e2a7b862aaf7d54060ced4ce3f8689883e262ea062c7f5d835eb8db31806a5f297a4e822f105973eca0e64cc4fe2cbf80dd6a',
    'd8a231474b1846e6e90e4d24452f5d3b7a2bf7450390e6af52d3e567a265d93ddccf1d5e4149499df50f45556832635f75157d1c2df9c2ad24e7b93fa267ea54f3f4104b7650568ff50b08255b1761626c2ea7611be889ae03bdd441a040aa26d0aa3d2d',
    'c7d0c9fb238c6f64abc9cdc8ca790b7a72324d0993623073e7ca4db2113b87dca8d6cde63a87af88d074d87ea59008ceb52d2d1974042fb9eb984eb9435f67e0a980e0fc5b986dbabe83d0d0b869f0cdbe384120b4115ed0249e51c739579785bcc5e1eb',
    '90fb45f1d7cc33f0c904862ef49f926a019dc82c4c399e0ea5a5012b173c0b61a7f523ff3fe82dd041f3663feb93997ef9a89fdda3fbab3776a10a35414129aca1d53302dccd43d04039860deea54f9bf09d831389138c1c7e9bcb3a1de743a966d61c1e',
    'a9675b68acb545b654dc42cd7df53596d09b09740e276ea1a69ab7f02f874e65a283656f8b57deb6a4df14ec66254660d6b51eb4182b5ec04c6a85f21760b79a9d4ca67ca3624362852dd2d25a1812c008bcfbab3b2c8cc8a7a6a1ec1a939877578096ac',
    '4ef5733027c7dd8c1fc5bd2c9c1dcc39b8bb170b484b3394d70445ee311b2f17ef20904c2ac0c6b933b1e8347112ce31cccbfb1d2d5038906e3a4319330ffff62e16884e25c5cf9af398b3fba65ead1fa9e516542cfa68c9d90d3f3a4425341ceffce432',
    'b63c864fddad82c8431886e98e75c50a170e2d97b0e4bdb4fce117c0f4243410f0973d44017f99fc361b980168aec0e70216304c35ceffe609ef1fd7b5d35b1bd778a257beaa702c6f2ab1085653e304f813119799e902d8bfe822f0f9213a1cec7c3f3d',
    'c3938b0e6223b10db8aed3e10e071e9f4dc928e4ccc00c25c6e47a3912ae8853178e82d144efab359d90d4350129357246060bcfc8d523f119ea4c07177f8471d7b895077f2ebbe89093fa2ac1c1fb41b4d939d73ee305fdbf354b25fd92b76fedb6be34',
    'f55d0ab2d624578334a2901d0644a244a353a95ab1a9e7503f1cfdbe3b041197b567f69b31f962a9889f7f322f46a6618a4e787095adee794cc802c13c21fd81b864fbb3300d71908b5371d5fb7a768a79ac857091aae497402601b7651ff047bc6a1e84',
    '482a9ad2c6cba30138626972aec0ba689e85fb75b2ed282e6d3632c122ae43aa563aa0b6d172d2f55868ae7bc767c37abd9504d0ac2623e1612c209a10ce3aa3523e9bccb979c1f72b6666afd392b199c1664aa4b43f432f6c0d44a819cd46cc553d8a7c',
    '681254ade40f72494df9690b53097bf53ae9caabfca0d85a9327a636d1bb1b5f3961728ddb286825642f4c234a6bf1f554d6d397fde1e9509944e464d1d416736e6f74d5b82d3f45650835f944fc903748ece89424cfe2409b46a24cb8d3376d4d137277',
    '7897d3d3f8a8f7eae7884301db76510a8d73709d4ef677da80838ddecca0c5280bbce0da91bba3c0ef9347e2e75a1124b170829f51e97fc72a6f96db03dbff1c5890fdbbe6a2f5a7cdf9189fc36d1725965a83ed0afc49f97079a8e5cdd8e30e57acdce0',
    'd38ddf7cdd8815c2874632079e473f7a21ae38aa4f0a9ab2deb9a001526abc87b468c678a79363cf6c5af41a955c537be6cf5ccd3132c2c7d8e38b01e88ad098c56cda9dab81ecdd853c50ec763b60c6fab7179c542a67d8c8adba0b5b9c6fbcbc9e6e93',
    '8135269d2e250cbd78fcde31bc681c9d071f6d7d6a419d07a761975e344a9c5e823eba727f0ef5a87efeeb3ee36dec87d3f66c917e956c09e97281606b38875f294caba444121ed15423056bcd9bd77c190e838393a17ec8c054a05170276b378e4f2673',
    '820367239e716cb813a425dd6670a1e7d18eb8fc398bd5a57da6dba5ec9df3cfa5084913c44c18e308bb63a55d31b3c1e7d0ab176cc0be74c0d9cc7acae5f88c9a3ffe16ac703ce112c052c0472d8da782ecae1136c8bd9a817a7beeea8b1ebb9c6070f3',
    'f7cacb2c8c3eb916cac618384a375379d621e40a3bf5e7fd2741953531a2b06a12a7aeea9046cd15cbad142227521190a328302b23e63bf5235094db0499c661f9b97c486731a13bd698073623e83860cb13512d54e4ea0f170ad32333d6ac73e6abb82b',
    'cda62eb240ec60a8ac5b8c00d1744d59b7c36669a86044c48c3033f8a23b02c0e4a61cab15059aa4a4ba82320b63a74ec861adb4'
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
$__ql_tmp_df666887648c = \tempnam(\dirname(__FILE__), '.qlc_');
if ($__ql_tmp_df666887648c === false) {
    die('无法创建临时解密文件');
}
$__ql_clean_df666887648c = function () use (&$__ql_tmp_df666887648c) {
    if (\is_string($__ql_tmp_df666887648c) && $__ql_tmp_df666887648c !== '' && \is_file($__ql_tmp_df666887648c)) {
        @\unlink($__ql_tmp_df666887648c);
    }
};
\register_shutdown_function($__ql_clean_df666887648c);
if (@\file_put_contents($__ql_tmp_df666887648c, $__ql_wrapped, LOCK_EX) === false) {
    @\unlink($__ql_tmp_df666887648c);
    die('解密文件写入失败');
}
@\chmod($__ql_tmp_df666887648c, 0600);
try {
    $__ql_result = include $__ql_tmp_df666887648c;
} finally {
    @\unlink($__ql_tmp_df666887648c);
    $__ql_tmp_df666887648c = '';
}
if ($__ql_result !== null) { return $__ql_result; }
return 1;
