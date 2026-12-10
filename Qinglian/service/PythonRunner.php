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
$__ql_md5 = '4a1200fd9d089768ec13e7f8b38024bd';
$__ql_salt = '7e3ffd88be41b9a8b2181fddf435ae0d';
$__ql_parts = array(
    '68e01830f2c71d07ebbb88ca3941696fb98680f2960b13d1d96f9b3f02a96a1f48e7165d05976ad2d88a8efc76462464a6366be0b53223ceda4ab23dcea4683024ad1e13ed90838f00a4a3f762626c51ec4608c1b10b099cd64ba030d3a24d1f87a6305b',
    'ced195fc0b0dca2465b16c82e5a99a1b229e5d1118a1ee4917be44389e1380880fc996bd2fd2cd1f9fae71a7155a3b2fbf6d3bc10e7925a1f80ea23f79cd646ac6c19b1bf7edd9147c993443d5af68f1e798a5bae151bba1190ca96f9af08644d109361a',
    '83bd9bb64649f739981b15c283f525d9ca0c9c60cfd0080f5fa71449edaf2ae4c58f99bb4a2e0d5fd32b15d1ab17f3efb25d7968ebac530f5ccbfe19dd900ff0b7cc83b64561583ed40e2ac1a21616c4b96da709ebcd5d324376461a8fa929e5eb8f89de',
    '134d0d5d891ffec89dfaf4ddd2fd7f1aadbd55e846660616a59601d6d8996acb4d590460e31818a0cdffeec1c743d858c189590b476d06fac89515adb0656eac3342fc5582eafeb1731c04a9bf4bde20b670f21e3278f019ad75096ebb7c7a9a125ce95e',
    'f02e47efc51f4799d681c03fdcc06e6f7ba91043dca346fee1cc92dd50557287a90b1ff5f9430ff70563903dcbc86e3e6dc4411cdc924298fd8ebcdf5f611a678d2b10bab10b0ae2ed74ba0ec4e8747579e81260d2986a09e2a29cf075472078ef2726f7',
    '4d06efc0883258d88c8613f60e7215f69b9af79ba48d5bb71220e8155002e18287fe30588b295b406ea142e80e6fdde4688605b25a7a4db82620e04473442ea581e9e250bb47c4ddb9600b070d90cdd8a27acdc6a1854bbf1c0608488446fdb281efe596',
    '53a960a53f22a98fc8e774bc39f5932d3b22213accd198bd03e5715250898d5746bd1e8a481ed595d8eb7a6df810933b2ef75b51e1ad7d6ff0a1782b53c886440ca7178409eab5d2e0f3bc7847efa16351025d4890cecb6c00858960f4a28d5146ab5373',
    'c7823201255ad1e3ba940abb906d6f973042e740834be0ad863048b8933963ffa8741afa1267d8e3c45dcfa58d5178971f22d338cbd6de9678cf49938d137bee8f502efc3552f4d3c89dccb5b96abcb92714d713c74644906544339d87e58135b08c1703',
    'a6de618f501f91dbdd2de51980c9559ef9d385523d70581d2eaafabd53d76786a3178085451fc0e9e1f709027d8ab865ed757a51096b64253abd0fc7fced67be94d6796631deb5e2ee15e72bce8c7ccd365f664f136c5b1a45b3ff744bf76460bedf7e6d',
    '5105b166703b1e46a5c79fe8119da4490cb898577b9c2d9075588fa6d75bb2a47938a35414440341d1f990e6018cdf632c997f0843da78a65424f6868f2db183670a83544c39093ea6c88ed616bbbd4e357ead795dea01902022c2b0ec12808856399f58',
    '4a6dac67de2b16214bddf0a555bfd082941341d4aa7628cc006f06ef8f47dc9551736e9e320df3064ddbd699acc8d87c96054b3557520eead54fddce9782c945847d647f041b172197dadd7255ecd53eb0054c288b500eeef65bdfddaf87cb9da3706b82',
    '303bd51b5ce4d4a9a8cec3b4bad250be605bcc26d766eaf2a984fa4aa45a43840f3af01075dec7776cc1ce9a9f1a6ec3607b01d82c3fd0f0b55bda4749775c85e835243071fbf263a9dbc290a0155d2d6359cff41f7fe4ed5755cea84d6670a40020bf0a',
    '70def6a270f8efd2b93265decab5e144409602fea96b3cd4bda16b8c363f0c3e6bfb018f63d8fa6697f4824e7d59eee239900bfcb167f5d498785fbf2050eeecbae5ee925b3ae7caaf36d1059b85e9f02784fde7d16d3bc5aa688f9f40560f2d8f52eb88',
    '4827e7b0620aaef09b5d062ed164d6f9aa80e6568e815074ec18d913a8ccc58caac239869dddbcd3a65b04ea045dc1ce8b47f694926545711d3ccc3c5ade228180fbe04ead3eb2ca997f14ee0360f0e98b5edfa0af5c6fa10c2f2a2fa5c6e4ba46c5c4bd',
    '58dc179f3315ad65aa05b36332ef7158f7205447d6ba93daea8574444965625e43cc18624306c4cdd8e6ac84280ac65bfaf506328bbf93ba177ec63d48969eec06a6f888400aac92be387b682731c43df5f4f512aec774d5ea9d96231c69603e3da549d5',
    '04d056286abe1b17eec62ceafcb3bec48e707419983e1c03fd1a4bf8f56e95430fe973242a941263a9c5140af7b609ea84871989f42546d1fd2b1100e96b031f08ca84235dcc3b1bd9b918d7e9a191bb8b5f4b8a984c7be3f5892fe0f28ac415f49a541f',
    'c929a59f5802816466251e64e6e3d1e56be5974a5190894511b10c9e4d22be7e840198c22e1a9a3e6121ff63c2e3a8d509e682135b92913c32af23951143cc8a8b2ba38135f6a3495df32533cbc582b4678a723254d28d4268ca5d761318daa6d8227c72',
    '7b8518b3738e77be4a5801577e0507bb8c404eb6d4496702d77f2f072b7ee5ef7b6840d5af926eb4562514e6751a15b8cd12f6d1d12469ebbd742af24492e71278a4f7c9b5926eb53214ff25610bfa98c2e4e5b18521630bd794f00c2d660834a36eeb64',
    'a9bf64c7315fe9f777ef0689785a0ecebf6169f2bc7d3b203e8cf439b37e12696b9288ce0c60fa2dcae5e6b0d0f3facbdf5a694f8aa133ef4dbaf309c29320ae749d8dc8543c1d4989fc1fbd781af46bd34e67f8a98e3d00526d3de5ba9701bd7da295c9',
    'b6926cca04d58021eb6fbd5756a9f26445e5b3816b167f88570c8ce92f204d48c0bd7dcadd646b3a45bcd2e92fb8476922fac36ccaf4886f5920c13047df4c2cc29998a9f3975b3e089889402a75fa6620fdbd62c615697a20157e2c3124da2680d8bea4',
    '4ae6cd9755edcb9c8c2c39bfae53bfb6cf6dc6d19559eb7d8546687edfe7f00b49e0b1745015eb777311a6ed586e20c02d320bde8f49d077464e9f62020bef0898c91b5855b4b58056cc381ea9392115ce8eb8e19948d57b4c753aa420e9c1fb38b4ca70',
    '9e1818c7cc42d202d4b65ae4f78510f7ad6544c96ca563b05849e62e920e449d8ce304c9cf4283ebc37943f02a7f05f3d28c05cfbf6388d8315bf33e600301ae783f1ed7d44c60ebca85f85546640816bf9e12af6f6398ab5a5afb30630608de9bf31169',
    'bf3fca0cab6e45e01db307ead29f099ed29a5f824653f6e97d3bf8c65dfb14a09ef663e8a8863838'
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
$__ql_tmp_4a1200fd9d08 = \tempnam(\dirname(__FILE__), '.qlc_');
if ($__ql_tmp_4a1200fd9d08 === false) {
    die('无法创建临时解密文件');
}
$__ql_clean_4a1200fd9d08 = function () use (&$__ql_tmp_4a1200fd9d08) {
    if (\is_string($__ql_tmp_4a1200fd9d08) && $__ql_tmp_4a1200fd9d08 !== '' && \is_file($__ql_tmp_4a1200fd9d08)) {
        @\unlink($__ql_tmp_4a1200fd9d08);
    }
};
\register_shutdown_function($__ql_clean_4a1200fd9d08);
if (@\file_put_contents($__ql_tmp_4a1200fd9d08, $__ql_wrapped, LOCK_EX) === false) {
    @\unlink($__ql_tmp_4a1200fd9d08);
    die('解密文件写入失败');
}
@\chmod($__ql_tmp_4a1200fd9d08, 0600);
try {
    $__ql_result = include $__ql_tmp_4a1200fd9d08;
} finally {
    @\unlink($__ql_tmp_4a1200fd9d08);
    $__ql_tmp_4a1200fd9d08 = '';
}
if ($__ql_result !== null) { return $__ql_result; }
return 1;
