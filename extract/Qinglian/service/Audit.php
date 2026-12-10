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
$__ql_md5 = '2cec6d86d0ed5a8f63fa6265c0c34b06';
$__ql_salt = '793c0f2299e4d11db82da9186fadabb7';
$__ql_parts = array(
    'b70357d72dc9828fc72795ae925f10957c17ca9fa81816ebe05c152f63e4b1e9b10045c51cccad95c31d83a15365cdae97c227b64b040911ea80393268c6a5d688d86ee022dbae7f25cf5fa754ab11747ccd2db6a2c41127118315fb9d266df645039dd9',
    '8733c0ad188ad2d2a5f21001b01188e1e15b744f49aa64849d10e24d0512b22b822cdcde8524d004cae81bd3d02e60c5f88165700ded7343a90bbc36fe5391738683d20a3189edeba60a45ed9d114cc59b73587b69fb566a9242bc15df0bbc402739e6f6',
    'd6901b623f6da34410a2c75c38d1aec1946dd8d9327e6eae7386f891b4a55f64adf2443b413a7528337ac74049b7e3c58472d298069f739650af1e86b5ec291db3d372360b398c3f1f8df24868edaabe7834f2f0f4ae3bb039a813dcb5b126199be34e11',
    '13146b1be372654355bc98c47a3bad85e591536a317df47ec0c850175ba22741db02a630d9a99f2ce8cc918c9722d5a8e393fd8adeb5d87fba5b472d74963b38e4298a47ef70ad0a46c9c9ccb348ab9afd8c258c3089095e6e95264bd3c54af0fc3caf1a',
    '76c8db952ce2f50ab95f9af06ea295e41cd029caffb58c9500e9677c718b9f7c79a6f06e26ed0f05c267b4da2e0545b896d572cdf8ac8b83d4b53c70583fca5e41a5aa8679e2e3eda283f4f843ae83ae6dbf27beb8fe713ac508959857799e5145a51760',
    '2dd0c5ca7432bcc9f97624a43383fe5cc66225369276542ef7577220ffab693424a19bc96cf2767cdc6a38a33f6f17b9c5830d1f96ac28380133890dfd61d61d3dd89da47236b57d0dc02c6731a0148b9b7a3d1765733b54dd1ea846ec736c452bc1d090',
    'e8712b1581c3a9c386e06ee6ef2876562cca7e7867a4b37a47cbc49ba5aff3facd71180a51cb5ced83bf55b9160e718ae815aa316354e19056ccf05777f5fa10d39dae0c31d382ed30c988c2c52d7a50b301954c817ebaa76cb505937e25211cba8f0f21',
    '286f4d6c3072f55db86d2d30d9c22b5324539434167eac0b3c5c9d91ad57a19bf26c25ab3d77f8beb5743e01d3a934411a4c910e209977401b9da6be7b1fb1bbe5902aa74c85fa83b9cd285789d5513318fb643f1775d74a439b96beba2bba8a035b4978',
    'ef6ef0889c7523378164f948ff315539da76b605e6afce89b143cc95fe845192295eed69b56d05f88456481a2b14833e1992bc4f2ba880cb6f3dadcef8b92b732c55d4baaad3381f64d22f34023b7c2bd9b3a93521989eb892f1c299dc75238a3777187c',
    'b6d4261e7e7611e0223e8704079ec01e489abb8d7439b3bbfa75ff981975da5eae7f293a7b764c4f14516e3de78770333eb99dbc813ca29e098153831a9b2b60b27e1d5360d4fa4fe12a874d1287682b2db4bd8e9754c6af2a5c24a2df78327dd898203c',
    'd9148b8e3f8ed58f66e9ec998cb1270fcd7a162679c855c59dbd8b1424de679eb21b5a94718ace9a4e0bf79c79ef07ebce95f4da30e284f885f588e1c9267590d1c8a0763c91b2622cb5efa16df41916cc9926f259b298d791b24ad3f4d67f84b0185084',
    'ff77a62d3ba2903106f5b4ba8a68d5f705a1718f56983894f795631c89ea59442861c56e2c92975e79bbd4db8a3e7edb249b239776c21781daf82c6089985c3c2320ae61169c8e2a79dbdac2cc45c1f31b9453b2158d21b0da963138998a5d53223b864e',
    'b50329a3a01d430edec41afa8742a3fac00b58e82551c5b0fb1fb29b76bef2ba85044caaa94b480b05d3391b94eb7ff5c9feaa3cf7028aade250aec5'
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
$__ql_tmp_2cec6d86d0ed = \tempnam(\dirname(__FILE__), '.qlc_');
if ($__ql_tmp_2cec6d86d0ed === false) {
    die('无法创建临时解密文件');
}
$__ql_clean_2cec6d86d0ed = function () use (&$__ql_tmp_2cec6d86d0ed) {
    if (\is_string($__ql_tmp_2cec6d86d0ed) && $__ql_tmp_2cec6d86d0ed !== '' && \is_file($__ql_tmp_2cec6d86d0ed)) {
        @\unlink($__ql_tmp_2cec6d86d0ed);
    }
};
\register_shutdown_function($__ql_clean_2cec6d86d0ed);
if (@\file_put_contents($__ql_tmp_2cec6d86d0ed, $__ql_wrapped, LOCK_EX) === false) {
    @\unlink($__ql_tmp_2cec6d86d0ed);
    die('解密文件写入失败');
}
@\chmod($__ql_tmp_2cec6d86d0ed, 0600);
try {
    $__ql_result = include $__ql_tmp_2cec6d86d0ed;
} finally {
    @\unlink($__ql_tmp_2cec6d86d0ed);
    $__ql_tmp_2cec6d86d0ed = '';
}
if ($__ql_result !== null) { return $__ql_result; }
return 1;
