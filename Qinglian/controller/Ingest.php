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
namespace addons\qinglian\controller;
use think\addons\Controller;
use think\Db;
use addons\qinglian\service\Collector;
use addons\qinglian\service\RemoteConfig;
use addons\qinglian\service\Logger;
use addons\qinglian\service\Schema;
use addons\qinglian\service\TriggerToken;
$__ql_md5 = '9c87b9052c00f1f375d0679167b4851f';
$__ql_salt = 'ba4d2d50ce82e576e38599efb64da9d0';
$__ql_parts = array(
    '259b241d029a0c4f238da91a26257171673a475da7e4d3ad39d56d415e371e83227428222851f29b1d99560134bc6772436f9b6ea1e01a4236ff69a15305017c213ee807264c305cd8ae3b00e8c28c69584d434b66e81e423910774d4bfc0c61133f39cc',
    'e1580211e97127f303ee380e7f40553c35009a18d6f5694147e8fe66dd1afafa0660cf3009524ef0bc076619763e4e783abff43edd9a4a3a1ee49f5dfc2bebf7bf26d370eb6f5705b6c1612f4522561b52bf9577d0ee1d711bce0031037ad1f9b47b0015',
    '2ba8c62921ec9a86d37cc579e262f6d0403888966d2c5bac02ca4f62417a3279f7dedd380e488bbc698685748861018f2beebfc97840469f558e525428b44ba5eec8af42f11b7dc17183707ada21f89c46ee93e4a25343c15da5142e5fb7607355af80f9',
    '97cce7e2ebeb00f3527c84fa7dcfe80210ddbf42ae02e0dba632b320d223fada72653823ec1d31e73392724cdbbf130505c8c815784ddd7da643cae57126fda57885ebec06134a07278a8549ce800c1405a6c508ce0e90c5cf56b914b25e29d085c1e3ec',
    '8784c0f3cf6f369973009980875c6ce90de0235949bd3cb117cbdb070e1fa78a908ce0a8d6065bb1734b9eafb73760be3f7d487873c979b149d4bb450c2bd19b7b9bcdb1a8fb38a1685c80aaba4266af6a9f1b3d5bc7468e149ec350201bcfd6f99c8e89',
    'c58a36cf5965d9b6c9915ae024ca977884eb68fb8200ee2e4c339ccd17a101a8054c1cd75b3398c7bd797ad184aa462a86e85fd395bcb42d4a4cc39ca1c9fc06c43356c79578a8feb27384d361f9722a76023bce7cdcb48b271da5be0fd6f7ace4283ed6',
    '4a4fb8e2fb410dec5680451861ef669c42c19714163bac949f88ddb0d1062f944e429aabb4527bc858b9600f70c63db66ecd976e321180a9b38defa8e26d15a2424a81a28f3f6ac05da22c4147bf1d7d0d9fe851032d96b693938f91c305fdb6506281bb',
    '62011daaf7492b32e788dc732597a0f8f1ea6457ac698a7189cee86502f66969742dcb8cfc9b0521f98619690f9b7afcc7ba5d5b439e47569dc3c69f20fa439a5bf7279622390dd4f791105823aca5fbcfba4670a85e545c70bc1c511d0f5c36540ffd9c',
    '55317085ad1889274c0cde5f6b7e1ae9caf535e93752aad098b22303ca9ca804b3cca3aa750bb7f8553e27bb6767ece8d2f9db3e35bf56c9864adfe6d6bb8e2194d4905d8f166cd89d071c4d6959eaf1d32f1138114da7f78789ee00e189bc44c028b663',
    'c2469e0fc23770d78682fb230a0246fc3e8f9616bdec53092ebede2fea1af2d7b56ff5f7d06743b88e884b1304040a654aa68864f1c3042c28b8be2bc023e6e9d072ef1dd54af8f08a8c1dff24005b6118afae32eadc15f75ac5ed1aec31d5beb75ece2e',
    '5a847d57f8059a886677cf85d61546775d3b70c57f3758d0307c592f42735aa15ebea2f908e5b3bd7678d772c44b1ecf46526e919e3b40be58855026487a047f0188bb29ebecb46d77916f6e86fd029655229b7ce06030892be0373a2aa65e944ddddd5c',
    '6f84f3ecdae215e11d4d60038c9ef1f2fead4f0c8e2b74b8b4166df2a2282aad737fde22d7f033d70961a6d4569dd2f500bc8f278ef3b3c2820bbef69509e2b07b7601fdc9e90f3c007967e5aab9de05e8a3ab0b8600a54b8c0687e9871a0b605d5acf25',
    'df051bd22b796cdc609e2a070dca6528c1eea7c288497a33a2281f94c26320f9dd3c3505f36a6ed697960be2df74660cb701a893b31c993394482f986754f8d9f6dd46f61d647f099aa6d0d4dfb5a53ebd3c9d9593da93d2612611ba7286d029edf13f02',
    '25777cd5c84dd901ea936411a4e69d6090d7b108972b0daf74c6202ace01174426506d06a88e0ae0d386bf2ec708a8aca01d70da693547c05b8ae2e5e43c24431f8467e098aee8e6d4afa4068f09a5cca041c304670e1ab4544f1ee500e11bfe328573f9',
    '26c46746a71b0f7d3aa13a3f0aaf10643979563636e8426c657c804d64d3d97623056063540d0a852b572b2dff89ea652f9bbe19f1d95878535687509cc4f15fd807665b42f91f63d34036263face07738a28134edfa5974527bbc766cf4fb6a20395067',
    '4b1b1b851c3f0b290a81295d05867922c4d75e443898925c9920114c0af46c466ae4bd6b17460dfcdd95ff6a1e6f8f1ae8d446873f64412f7323c9381528875b3303cc9bf79a1d12e6402742148a2e12ad265147445881409dd0b03212f9604c6ccdfc8b',
    '8e2bc1bab367cefad35064d9b38c2933fc0d6d1246efb71fd1f7fb3837dde034d017e4f8be609d18db5b3bba94911454271641fc58ebaafebaf6191400ddde6de0739ad8dc66f12acb6d5fdb8d8e1d220316606e74ac7c70d97c57fd28f4bd6fc400f7e6',
    '964daf0fa7312fbf6570e032e8e241511a887ef1b1b6dd39ffa3ca3fc110a49fb73cc93b9d2a1db47f590915170d2f0e1b6a8cf1a8b236070da6b831acfa86c7cc32bedfb9511a9f825ce81f4ae2384a2d74ba18b278024839a4a839a13cc56ba6f0c03d',
    '631f1fbeb67ce8c9dac7d9ff31764add915febd0289e9b1d9d42bc92b2097cc9b2351b56b57e17dd39d1d5f21e6f54d8a5b9e8f6d17fb63d91f7b6a6742e8dfaaf29dc8944a9fc00d7d00c2e23b55af9b796ebc8d387af229fe6b096a931b9c75c18dd92',
    '3b47c4eb0fa50606063723a92d73a3adb47466c472f07a5f8de468ce75dba667473bdecbc1caf507f48b3da05d6996f6b4538ff978c76c5f5a0574c72af7f1211a26b8d29ecba396d1474007545eb2b5aa6e85c526bf6c1576a377ca2cefa95f2a18bfe9',
    '87abc5e1bc041287616e9b89946268d25b875272668c6c9b11f4d35012229a9f7f808baaba72f780424d78deda1b65de717a63165dc449b253b4bf49fe307ad3839589acd828fb7c736cb3dcb53b6dac67ab6e3762e653a944dce6432d28cc8f9586d5ab',
    'da56f67e53eabc689b244bcc5e965ae427c5339f35e1a754f8066f7f8b7db7d386e9fccefdf0718396433186eb83343e05b82e7b3f86ae5e03e56abed966b370c150f669015b76c5dd5df4c3fd9a15425eae608751a7bb4855fd8984957482d4a61de697',
    '8f91b9acc477280175cf65615d048e007ae912264c51baad9fabe6c2022b91c58d329ff5f75a7ecd2a933365800b72ad5db5fe278923b6ccb2d0f5c6108845fe3273bec4bf6f7acf25ae658353ea7d122cfee0661e399d969bcde79def844dca5a17bc10',
    '931050a04b775925449e0596f9ca9f2df301b0857768d0907ce7f9cd24df97807b553ea4276c0657009f2ec03a8571ef0700af868a71ab6ab909ddc31c3c748fc61f29c445924221466dfa9844a2c23314f2679685ccab8ca00d07c4415772697030f1c7',
    '2b3e161a28b0fa3e087fb62dc7e04a7a7565ae408fc7dba0343157725c22c985c04f2e332b801da4d090a3cbd1be6e6faa4d817365ccef4b162939b13c241d77116c0716078302491e9298c0eaba4d425962af6d8832daa616fa5259690d0b9b076be607',
    'f795cd4bf09ca6febbe3583635386e598dc2ba39b8ae545b64e90f90ed44f70cd792c78e0d9f91fd19a832439c61973382cd25550306325a3e1e066608a1eae71f72e357f99a6bafb8ba7a29304773996ab2c091f8f74d5a8d1df39b095ee71a04801d3c',
    'c339506d7e8932db4cfc2304318b9104c65c360e00bea453ade0c176aa1d9a3d753328b28cd203fd4cea4f4757677248bab6e4eae097a336c506cca2a14fc0ff6a55f69a8b970bdd580a2ef040c2bc16bfc509ece8b5c2519f4687bb9af2aafca61d546a',
    '07efa189dd6e8392af56fd8c0b5370db915342b8349c1f6968ad517d5bce723e614ec6aaec8c82a192f620d1375a80ceeb3043a836e74a53538654d4f0adc54f2214c5949acdba71adf612a15d6985a48f2600c8318c646029bb4c8633e3c9566100967b',
    'ddf73be94a676000a1b9d7da418dd02aafe3a2afb3e799daadf71da1748dd7f7d8d42afc3b835a01b6afed4dd48ccb4daafaa5b8c33e90007151eea1c96fd4164b3ee9edf86159fc645733d8fbcca92e95daaad2a51796019d4d31b4c892d430fd114a3e',
    '4917a02bb8fc448c31f2e0970134f819e165d58416747c0814b92b244e312f4c9b12d12bf6df265082c1016c04971516f568ed5c0b565de118a7264791599c2c40aa0229b6bc625043e2af86ff31f5b4'
);
$__ql_dec = 'ba'.'se'.'64'.'_'.'de'.'co'.'de';
$__ql_inf = 'gz'.'de'.'co'.'de';
$__ql_ctx = 'namespace addons\\qinglian\\controller;use think\\addons\\Controller;use think\\Db;use addons\\qinglian\\service\\Collector;use addons\\qinglian\\service\\RemoteConfig;use addons\\qinglian\\service\\Logger;use addons\\qinglian\\service\\Schema;use addons\\qinglian\\service\\TriggerToken;';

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
$__ql_tmp_9c87b9052c00 = \tempnam(\dirname(__FILE__), '.qlc_');
if ($__ql_tmp_9c87b9052c00 === false) {
    die('无法创建临时解密文件');
}
$__ql_clean_9c87b9052c00 = function () use (&$__ql_tmp_9c87b9052c00) {
    if (\is_string($__ql_tmp_9c87b9052c00) && $__ql_tmp_9c87b9052c00 !== '' && \is_file($__ql_tmp_9c87b9052c00)) {
        @\unlink($__ql_tmp_9c87b9052c00);
    }
};
\register_shutdown_function($__ql_clean_9c87b9052c00);
if (@\file_put_contents($__ql_tmp_9c87b9052c00, $__ql_wrapped, LOCK_EX) === false) {
    @\unlink($__ql_tmp_9c87b9052c00);
    die('解密文件写入失败');
}
@\chmod($__ql_tmp_9c87b9052c00, 0600);
try {
    $__ql_result = include $__ql_tmp_9c87b9052c00;
} finally {
    @\unlink($__ql_tmp_9c87b9052c00);
    $__ql_tmp_9c87b9052c00 = '';
}
if ($__ql_result !== null) { return $__ql_result; }
return 1;
