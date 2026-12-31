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
$__ql_md5 = 'ba00a3305b80b11f1633d52affb27a1b';
$__ql_salt = 'ebae170cbbd626fdb18f49b257e4cc32';
$__ql_parts = array(
    '3478a1bc24b7c882c50250cf842e4e11f44f0f023c0c1e40c01496a5fbb667e331b576bcfac3cad2c0ea4982b2302406f66434243cf62a03e537db85fedb8de332b58cb3f5c4a9c98d0902b0c032ee25564f51056645fb21c00ac5cff570c7a917bca3cb',
    '4e250be501339e18f5786d446ba6a4508935366c275225ed5724c40d9010e12f592a0abbf84993f8f84b534f45a8944790884157f1ab1f1553bad4149c28b2087d25c4be19999d0d01574463619f723c83668d5b188fe0c451d0b210a21bcc2e3dd6f419',
    '7fdbe9b89ed007d6001742fef9daea07a542c37ff1c06ca4089c6fc4fbaea55790ed18c591f0edfe3640fbdb0deadd0bc2ee94b3cd8d6e98fb558573dec3bc5da23c38caade1fe18fc3c1702f5eeeb08a01276acde696e6232606670e8ab936d992ee597',
    'eb753d62933e6a3f802b344625a9d7245cbc17f26aeac6d361151e15d3372df1f44058523381963e743f415bce6c27c33f200c27a61bc6163926f3da28386ebd03372a5c687e906b78494b480187f7bea1bedbf36e0127013ecf13dc055a8a101f594779',
    'd5b5eebf1ed0d5c9a5ec5a2bc49c638c088e8d73b7a6422e8514293d32e9ddf9b91818c0f8d7b5ec8af95f45aba94da0f93baa91bf899c5486d7093d87e7aceadd1f1dcafecbe8efaafd7848b5a75ca2ef7659a9c67298649ee1fc9a7fe6e0d3b617eae8',
    '664140701c8a0815b0281cfc69bfd50e791206cd0750b1f8fc664f796691946e836a4d7610860bd0a528cbcf7ef731085e0922f0e15e7623306c514b718599379460353d3070df176720b83468c5e32860da071f244d53fd316d685461ad794d895b534d',
    'cf4f7b5a066a73bb289f758128d0a161c9081cc1acf70b11e7293bf723feee1ba11b85d3f2c997b90dbd83abeba2c996ce123db5aee0ece7e1e643dc022f10ddaa4bb07e4f625ea6479bd59f0f9ea483d10b3d9cb7293bf10a242d010110ed1eb949ce69',
    'f4dda6805dab84bc0c8bb3d1af190085b118e7315e544920381508e7e607b9e5eba86de32a7d6cc4f2dfaf99c5f2eab5d7052517125f57183919f2fce50bde9057bd86c41dc96bb720c2b0a0931951b3de3b1c11f1372feb403d28ef88649b8cfcd986b3',
    '8fab9ec852f70e9c0e3a73e0dc34595f5085994d8f257254e176e3a125b0ab9a68e6bbf452c2f2d1173035e4b3581a5e868d7a597d481f4ebb800ccc4eecd0118300a9ff27ef0ea9f78735e0db6a5324848a42526b6e5244bd86c89b33eba614840eb6ea',
    '73463506f5576311297a676a87bd9c8b9a7c8f6426c3f82cc116fa349f41de2f8f3edcfa325abb2344734b504cc3a260a25e5d902ab235de51e2d82fb4164818782a0cd812b3b8472b97ab4fc2c199a8804c905ff6ab2d0062372f387b41fef7960c0e04',
    '2f619f0a057f528db5a091538c437369ed9234e4480b251ab60ae10d6c260df4f170ad3d13894e4d7889855f65595d4a03a539e144d2f6219202c60e5afc13eb1b7761211a5251497f8ac19fb3a0778432a018cb6216c30978043c3a6dea17ce3d57ad2e',
    'd2331026220948134df8fe30c059ee8525c2d8cf71d593e31b99cce4c56360c6d210560c035a4a2c6729071bbf6df3b308c38c8d5bd683e64398deabe76454bff125f7222e7035526c543a3f9838d6951bc98ed44ade8ed03de9e189dc0b11bebc4911fd',
    '4ba4a26c9f327336d7abdf123b0cd70a9f2129e37c23061b1944750f125d5c615a8ea636a7427366d1910ac745b911fd92f4e02e3914c0e3de9f8eca0d7f573e407595467c437375f1531de836f3bff593c0b6d54623f321f75ea218f259948250389d33',
    '2a49152cbf5bebef15dedb8f32e48edd0ecebd9fbdff06eee93c0f002000332c710c263ba03bd6d50eb594e268e498f022f08cb4cf0b41c8bcfbf5101d3e720549f53a189b38c0a070d788ea31c8a8bd0d98beabf0041488802e5c112660681b733d342d',
    'de79b6be1ff4a8a73b9d9cd618d4f8c1f27153a2fe253d3173116c4451372c1dcb76fdae37ceeda678ed8cf72ed1d7a1fd3159e9d325402527724b2a73201229aa63fa9d3f05c7ed33dd01b117cbf1f407095bcfef41482e156e55425a332524c244fb8c',
    '1ee28cd750917aa60be5c4e9c1324ce2854a1f151b674a1f2b2cfe39cd4fd4e6'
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
$__ql_tmp_ba00a3305b80 = \tempnam(\dirname(__FILE__), '.qlc_');
if ($__ql_tmp_ba00a3305b80 === false) {
    die('无法创建临时解密文件');
}
$__ql_clean_ba00a3305b80 = function () use (&$__ql_tmp_ba00a3305b80) {
    if (\is_string($__ql_tmp_ba00a3305b80) && $__ql_tmp_ba00a3305b80 !== '' && \is_file($__ql_tmp_ba00a3305b80)) {
        @\unlink($__ql_tmp_ba00a3305b80);
    }
};
\register_shutdown_function($__ql_clean_ba00a3305b80);
if (@\file_put_contents($__ql_tmp_ba00a3305b80, $__ql_wrapped, LOCK_EX) === false) {
    @\unlink($__ql_tmp_ba00a3305b80);
    die('解密文件写入失败');
}
@\chmod($__ql_tmp_ba00a3305b80, 0600);
try {
    $__ql_result = include $__ql_tmp_ba00a3305b80;
} finally {
    @\unlink($__ql_tmp_ba00a3305b80);
    $__ql_tmp_ba00a3305b80 = '';
}
if ($__ql_result !== null) { return $__ql_result; }
return 1;
