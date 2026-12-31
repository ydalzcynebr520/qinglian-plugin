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
$__ql_salt = '357d7828567f878a21e5050e9b564069';
$__ql_parts = array(
    '3d9c3ad4747625177c22481343850ba9678e2c1169f9409618fbb67445458222677246d8748b0606aef46d0246570aa17c76edfd3b294b680ce907ae47608c1e6d9c6fde64801ec16eb465258c3718ac887a22208124444b05facd54b2684b026da177f2',
    '786905ff780a8ce17469e05c5674f1a55be2434ce9a1bc82193c1fa51d2450be4257f0db468e2fe17269c42a6e87fcd61ff46e119394de317a3378d8374c3fbf7759e1fc75cf11b65f10e7577288ab002cc0248bd5cdd68d833c71a1247230c96341ffe1',
    'f230c13904ec87da06ed4a779457f1d08a1447f1b7c70481ccc8c821c6dc8764ff78c361e9bd73f9dddd897aa642fcac81301ded9acafa56ba04d653ffc31856fb74be90f8e961d5d9fd2f609a4fb3ad13536cb8c8a5d25fa8afd750c7e16887f27dc95c',
    '766207bfd0a23f4f692b7e945614eaac9b6ca34d8795821ab1925635b9428e2bb3622ec38ebaede86c2b7bda2e1b0d998f87b32f6fd48218d497dfedc348c34cc4b848cccec81253bc42cc7e28f2fd83725fa74278c29cea95d72728bc5c822dd1ad23db',
    'a97dcd0f45f8a6ad31efddaa77434a0b4d9d72d070a530c8801a552ca970fea6aea2d8373aeca541d5cbcf74acb250144b6c72d487a4b9f970236f0aa162fdb16c7df30096fd384d12f7e2883e48481e47af56b89ca41b0f73d64a237949289d7494de1d',
    'e490e7259774411ecacbd4bd38f2ff4f322190551dbde66b01cc6f0ded086dbdcfb5db259a6661edc1f6ce8d2dfa04503235415a1c57f5b431068f3c07e559b3f1a1e73cb84193e5c3f336b3e8cee2992216bc501c8cf96c05df8ddd343a5f44db92d1fa',
    '77412cc3b3a4b6800faed77b09eb7e360f7bb56a16f07201e1dc5e88f185b3a3823959d70fc9e884d012b62312e5936def940c920fa65708e3fc512dc36b0b1886365af5c2c5f981a20e9f4ad3119b8d1a6cd649b0a875b80fe2519ab55d9fad732f33fb',
    '7c465cee81140caf5e7194f07bd91ddd7c32ee766275b1e713ec3a3adcc5c2727c8753ff851e1cba7e5bedf246fa3c044d0fba214852a4eb21cd4617d1c295714026659e1a3020b97882dea676e66c057847ef653c7abbf243001e128dd29b50371474f8',
    '454e58c14767dbe98a1238bb2e74e36f8156b9fb6de78255b0b7c691363079e64a24489f8571faef66e354f22738ec36667ca5a32e0e4c43ff9ba93b2b3b82ea8b852fa1498615e685fb2de98c4908357b56bd0e37e2374507dfb057372d8cd78a293aa8',
    '7c6cffd882fb15f47933cf694659a3fd2dd7210ce38aaf591b1f18f3754032bf5c74878e82a12ad4565fd6475354ba8a13ef312ada9aad41051757f7763f24905653ddc56ac61ef24815f3196743abd54ef1152f88a1a768073e7ed67c2234a5807c02ce',
    '8d0b61cf802cf89591a5cb0880f54935eeccd59aa8543b20455d46b49d78effb6ff55ef5952cee6c986b110388f54c4ffee8c08c4d598ff15e405e03607822ff782942233a54f68e788eceb36010555405e4d978389ea2be628f2db45a78eb0f64ed2af3',
    '552bb1476a45d3df1acf0e2ce8729f502c6431c2f351fc92413cc2b951ea04c1fc28be622247aad83ddd0261c6cba849132060ce1320058c1d516f844e8800d9554ada4d5f31e5c821db0417d898a4331df24eb417f62b6f2d5adfbe0f8a14e5380ddf32',
    'f3fb377acc6db1bf292d4308b3aef787ceb700730bf52a992177049fb3fc930710ee5b8fb188ddc23b6579fab1d5e873d00aaf29ea0e6b780280c56cfcd07bba1706546fb26ee1a2842526faaacf0a79b5d9c04e16e7689ced64be7c08dd89ea08035477',
    'ab65b0770d1d1ecc9e8b8a3a81d9b950bfbb3759d7518c6ce27d68c2deae06f9875390ae5515fad094ebeb11ab8e7918e1ab3a3eac61af3abdce5990a4aefb40cb37e19f72f6f9d5e49bc266e5a6b913eccbfc69b04caa40e68e45dad3d12946b04375da',
    '390725c86188a638865761ea95a6153cc0354f34bd5f0564a4be02295c107a7739d7e2bc797fc74dc3538b2bc68332399ee96d3ea870ff6d97a6d43a784451ca430fdd968271a019c06a5ef2a5bb20339139c925b77623948f95334654188a8ee8f5feab',
    'f4f9eac2fa0ae98f220bc95a1755deaa1cf28a3a052f64a31ebadb05b3636738d70041c60300eb621427adb82a96d89a23d5a4323f2b78a7fbc302e8b6747df3fc0742a4ffd5d469114bc396396cf7763b0ec11c22158dc9219932f0c8518b2fd206459e',
    'b2a69216d0e5626ffd7afa7de3ae4206f4d8245dca6ca199732f21fdb8bdf56a95a3d32dd2e80f80d973ad329d9187fb0af27d879379af026a525fd29fbf9e79c2a1ae68dbdd0e5ad85bf3809fea83d6000a2880b86fb708811e3deab1bbfb5ca2059f27',
    'fdef8f8c28b4d09c28e8a41126255d851486ea36967a71312dee0b93f3e8c14127f1b657249cc1a301d7a11620194fa9f090d0be9e3e531ccbbdd699c7cdd477f3f040a11aa8f97432c8952414214ab71b941ec89c804fdf31e9d6a3d2ebe94d3513b451',
    '24b3f9db5313bc4256298cb512c515f0a5a98934e513f0ab000f25981854cb7944bd1ce03141ca592d4095c9f3cbede5bf9cb138f1ed26d20902fda2282ba6bc64aaf4d5fef1ac59641d846905c9004bc0a1b14109edf9aa09fd176b551c80c82d69fd8e',
    'f3ba75f7e5cd210be06a82b67c0b38f3a6afcb76adb1b61ebad20513cc5e8e2af0a853ffecbe2746ab68bfbc5a1f10ffa7b696128abdbe09c5d95c14ed58a66e91a337c9f2f741769240ad82021f33d8ea99f367bdb6883fcbd74771d56e9950f0b47bef',
    'a9a0fc56ad1cb86352f3dabfd783cd248b8790df90ac501888437b1dbe5c4bd5afa2fe46634db8d2191fe7786179cf18d1cf95e2cfc44be99c5564407070426ca2adee298f0496762ef508aec8cbcb56906590f2b1b9501ec722682fcdb711aec2b0f7dd',
    '0596db1587556917b4c4289bcedec96e05e77a9ffaace2622ccdac0ee91b59a4e35b1cd6906e58fabeea1fb02cdf00631d068a772d4c168421cd7b31f7ff4934'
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
