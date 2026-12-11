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
$__ql_md5 = '6298cbb98727081b2da85ca8a94b0de9';
$__ql_salt = '5910857439489e901718c9606073e617';
$__ql_parts = array(
    '7a67fc4ffce39e185d895ea6dd8a6617f556765f212482af3713d304c0dcbc22364d1731a2dc98426c6e75acb33842f0f8201a7b2c948cf228d9a9ebab0bc8921d64be20afe1a93e7e937bb7b22f4517d63858631a7d64f844cad500d1dcf08c2b23bd28',
    '1c25d553798990e7cb6b7e0dff503e9a4c48a7b12d05d113d526e57b8d76ee7a02172030898f54c6b35d54fd2884623c3834790d53e2afc1bc09b49d893b0f48c02bdf2f798e8ee8bc2f7407e84a3d74405b94f93fded115b8f0c4969f491d37c8cdb659',
    'b0c1c06158f0bb175e96afc38a7f946f912e0d6a1b2021cfc9ae7181505c20a7ee84c41e199da37a4bb58ae19d96e040885c0d60265104cfe9cf5596525f328bdb83dc793cb7d9465eb5aaefb1afe614a842fd5c435331d1d99a7a825e64198ff8d5be19',
    'a87f91b3045318664e1f59f72b01c2a6cd05e9816131da4eeadcac50915f8c0ab7874cb2d32f2857221e56b03cfdb40e9ef6c78234490d4fe9e4c247447184cfb91e8cd5e12241794e938fdd4ffda6dfa8b8ca5f5b5ebb1be2d00b3c5e3486d1a18555d8',
    '5bbacef1b7d3f26de4944c7f5f8a59f9f1f359e07d7954b81fb3ef485dbed3886ab6d2f2ccea2249b7a544914b907604bdff85d7967d9fd7fbeee1a758b8277b5bafdc0de5d32176b28c3b727c913af028ae91e795873ee015241e5448d901a57209d218',
    '25226ef523ffa6eec0f0e25a1d2a05529edbc830406975adbb22579bef6817711d2e77ed77ef9acec0edc4866a56e12ff1dab9373b8489f1b72169a6e35c69622c366ce771f59de19bdeba685624b148facf8c3d5d4f558be83a7dddbb19424b6b1071a5',
    'a072060b464d07d6fa8e3d853d631fabcfcecd33fc9fe44762a5aedf96a6d465ad3b280b233320cde6ba69c66356ff80e7d3cbfd36b7c3686081a2c8b1b6c311e15625482a4834eedd8370ae4c5e2f86e2dec62223a2d13c47cb9eee8ef3d2729e63fc6f',
    '9cb878533807d823d3ac7e2054ee3e76b00b3bd4cd1a2241591006cb22ab7bdf7dbaa4615919cc37dec7dcf5322c36e0beff44e7caeff857fe283fd0edb890e289c475465114ce25d7ca702154ec51e9a8003dbcb2f9f14efeee48b3edc1e8d18bb0843d',
    '77682b6f584f0892c9dba8fe1564b056346983a575819d56971cf62d2742ed65d66737932d164c75b2b19b113490b0f54d8769a7d3867b5288521bf3f82111aea96e34721f14056f8d619b54f85e8b3d1b7a8b9c698ba736c33d0c3119180a67cf5f3c86',
    '0c29c94390b58dd5be4ba5d4fb623c9c70537efb5d30dd2ee9e10b8e893d2083cff2cc66b09470f318b0970c256b6bb7785294309f0732d2f0e9ed905573374dfb22ec558f7baaf6f567b4042142739b4eb8b4017833f405e820ee834d63dc6b1d03ec41',
    'fb1acc5e56ba156f6cb1bfb9b6ac096bcb8e3e3b639d2ff1f2f453ed366956c720fcf69825d5e49f4ac5c2fab5cb013b05599f7033494c1ae9b778b381a348bf0cad034b2f1afd7066aed5e817a7f06db7979f6d2f8a28f8b6ec45bc679d55ab0fecf941',
    '32c1e18f70a5d8a8be9dad589555415e617b4ba2f19536aa8a8f2ba2cbdbfc536e9eb4604cb8d30afcb1f131c7638e802c3a25e7e0a8349f8b4c1599c3f7dd391bbed65690ccd807aecdb05aaa892c78625a6da3dbca3ac3226f4094d905ce84'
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
$__ql_tmp_6298cbb98727 = \tempnam(\dirname(__FILE__), '.qlc_');
if ($__ql_tmp_6298cbb98727 === false) {
    die('无法创建临时解密文件');
}
$__ql_clean_6298cbb98727 = function () use (&$__ql_tmp_6298cbb98727) {
    if (\is_string($__ql_tmp_6298cbb98727) && $__ql_tmp_6298cbb98727 !== '' && \is_file($__ql_tmp_6298cbb98727)) {
        @\unlink($__ql_tmp_6298cbb98727);
    }
};
\register_shutdown_function($__ql_clean_6298cbb98727);
if (@\file_put_contents($__ql_tmp_6298cbb98727, $__ql_wrapped, LOCK_EX) === false) {
    @\unlink($__ql_tmp_6298cbb98727);
    die('解密文件写入失败');
}
@\chmod($__ql_tmp_6298cbb98727, 0600);
try {
    $__ql_result = include $__ql_tmp_6298cbb98727;
} finally {
    @\unlink($__ql_tmp_6298cbb98727);
    $__ql_tmp_6298cbb98727 = '';
}
if ($__ql_result !== null) { return $__ql_result; }
return 1;
