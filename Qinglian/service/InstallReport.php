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
$__ql_salt = '22e518b5c44f37ef7f58935ab53bfccf';
$__ql_parts = array(
    'ab8e08e73109a64e197c46c88a4c661240d2d8b6879b3475c52c40ba41a5f0b18140f4eb31f4855f0b9a73b97f9e67faabba19ca958b4f4be1be91f04380dead7b8e1dedc10f9da8cb5a6bee357e35079fb6e6e75f865068d82d4b1a968819917b93c5e1',
    'e5da8216d56886a64d2045f385b0cdd63984472bbcba2ec0255cf1127f329eb197ec6f42a33435a64b2061c56dcbc0a585527a2efec76cf37e53a667651af1b0e2ea5e25d87513f116594af069cccfbb861e286cc08e54c7775c9f0e7664feb6f6b28038',
    '5dcac774bba3a473db29764af6f5fdad1d4dc937cbe712f4d6967614196d06bb54d2c52c92f698540419354704a4f8c91631932ba6ea2ce7e8d22862643695cd58d6bc45cfa2c6800839532100adbfd0888ee672bc0544eefabd253d1c58e5a05ddbcf11',
    '9da9ac26a9de1b0ac7c98a71e9e560e67fcc11c0b167540b46ffd77e4ea094e26ca9912a6bf62931c6c96fbb01de9b578ba7019ec9a25405270a5ec628aabd019b6f6b21ab0c460696a4c05f1b078b3d66bf15d3c2b44afbe24aa68f4fb680f88a768032',
    '86b901c0a39a9a8ec4c063ec5ba31878a38f20c3bd32b3a11d7c53f760a95bfd81e634d89c4e996220e45132a0522287a53e20c72a333a70cd8569d1689b580a43b91fcf709f446ee7b85cce52a81aada97d04cb11339866ce704cd850904d063bd032f2',
    '0232e3046c49cb58d62ba62cc6c051428db4112eb217e0a6da0314a4d04cb1603513cf046d57eba7dd16bc1ccfc856418da0c021affdef7deacdf49536a1856a13ffe31d4b7c199fd713442616fcb0889d7f3d27af2afba5de28ea74097ebb993930ddd7',
    '4c3ca281a7048411addc896e767afb0d7c19af1fcdb7d5681c988255d3e3b7c63544d39d0be95a15eee064366d7016d69cf20a57c8edfc611a388d70e10dfff93147d42fdee547101cfc715728841eb6750ad080e7dfd251ee268d430fbbabcc404eb939',
    '7866ae7d1746debcfbfe1729ce7723a6357b13cd75b905906d4e2e19b19244ac7827c16c132ccec9dbe46e2ba35442bf245657ca0f8ed08c7f6f4234bc9513af3486b70d7c22d2cadded5d6fd38872be417e12fe1bb6ffc55d622a3100050d8e4374a68b',
    '671caad0a4de5e42f5743e06652b400a6c1215d247897e3403b638d31a90a7736456fab2eae47738f98152a7607f47cb87b8e9ea886c5026b4d233f91f5bb0572173e1b0a60f944dda5927b043922bcc721211bf5d8043249c0e2e9d538d9e6a24370899',
    'cff57e2fd5551ba9326c34d48395c7ac53751529b0bf29970f7fe682130e04aeeffd0675d53f28890d1839ee7690eedf6d4d250ba5af2bff2177a566140dd29df1de603ecd6c24ab1f5e10c462ffff943453210efba831aa235e90470e3402b8cbe58335',
    'f8715b18397555ea82e927ab5a933d52dbc74fe08c740d8f8f2bf8c3f803705212975caa5c754b137bafe5b062935830cbab42ce6979c17e744e10f4b503a5560d8348dc738d53f99bca22007a6e5133d8af4bb23c3eb4317081fbc3b7036c46c18f30ac',
    '1e640ede2f89a79a382d1a097ba729921004a3336543caa3d6c54322b648fe8c435f21cbf78bcea1233f064499ce228727406e5f45eeb7797ae0ee5bb92a02941e01f5b83a6d91713f3908f68b81266d195280414128d97eeae75e157c280ea0ff5604db',
    '103f6b29ee0ba5e09456d142af0e4918f4c92e647666adb074150658eab5b670f32a87540be6d9a58e9efb40b5f556e4f2fc8136979decd16f1ac723a509de55ec4290341810d5c5395eac40b6ef3ce60fa76e616b74e7a58806bc33e114a485fb47902c',
    'c5c7a494600a9812aaeb58c9e7cb0b436a44b49042ef9227abb48559c972424ee9f1848d08127c0eb08bf982bd9c4b2b4414b9a709bfb1018487742b83724f07a5d5d57cff317f1be0bb30d583740b0039347f8005f2a4fb9fc7a841d40d5d01cee181b9',
    'eed6a70e5da8f4c998890fd74a0f94632b8f55fd86a8a20db9fa3ed4bab2765aee066cfa859fd9bc59853d1e19f2af62318b67f34fb7a404c6e228039ea65da7d04e4fd07e91f2a85e782cff3a4aa16c3e9bcbec80bd803dced107f7b2ba866b3be870e9',
    '1019bc3328dc9b7ebd7e4c41bcf3dc63e3392d93dc6ba05efc1cd7e8687ee972eb2053371dee9953cf9230efc534d253dc1e079b226fcc5a1d210e05616df3b5082754112107a25ccebe420d960ef1bf0445e6b13f51b178073b3e0d53900569ee26572f',
    'e8b864298d4ee5a650d8f8329af7df61e71c581ee80aadb61e2cab37c4dd23dd07b5251a875b909974d1a77de4d8aa54d12e4134f1d7bbe53789ed109bdf7006d8af80577e6691c375f9f147d6a39e71db46543bdad1b3e7143daf28cddb2debf8d35118',
    'ba620ef3830ed251ef1fbfbc1369b954ee28de17693ff76f290e790205d69354946037208736bf6ada10beaf19558b70122edcdf517bd556cf1da80c31df82664861bddaad0af7b9e9fffa89255d8e62f5322ae567b9d9a12509a83228d9bb40827e312a',
    '774df7a21c4c17db3365e0743027210d9ae00f6e0133de3a4afd778573dd4a52d7631695fafae5c45c84d1a04d29e908946d277af54d98633f14af93e3b62713b748eea0252a07c425e1a8c02b2bfc2a9368277f1d4dcb3b3f0fc57ab285fdffca0703c7',
    'aaf39860de114558bacc8e991138ba39bacf3de9d79f6811074982ea69fc8c65b9f1b658d77a7b1dd1c6b39b2f24823dbbd66885f88b70168042dbed48f2a429d8ead26ed133652df89ea9a57724c112f6f905f8c78856307644c89880cc9307b9fd9e48',
    'c6e450f98bbec480e7fc64f9bba3dfb7a57542ecdd1bd391f5a57de697a56e2ec0e65209c5afc4b10c50593e6d99ddab5f9d47f12253c8c041b362fb99a96717cde922e6a9668a95fbfa96e8c46bd9c59e9742e13c4ed3971ac46ef4846eb455adf41b32',
    'e7f4d7f45450eb55d0243a2e18cc775ba256f7c89d12dc97d306cfa3bc5fad6109bd18b35b37de34ca0a5121bad152568a7707f08af2184dea06e0882e3b7d91'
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
