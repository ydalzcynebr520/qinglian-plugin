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
$__ql_md5 = 'bf77d1ba0a96567bd13621fa6c719f1e';
$__ql_salt = 'bbb1bce5aca3e5c0e8ddd39a53d6a15c';
$__ql_parts = array(
    'be09f66bcecd57b08716682a57b69f1d6808a7affd66b7413a364ca3cb1547bd9d05f788fef64d5b561e64308e6b7a1b76318e94ce73b715fa3359badd01188e5f01e650f9fcc1997a3f5adebb887f1c642d6d95e9708b27ef106cc6f4100f71be0df4a6',
    '4c4718fae798c75ffcaaca21cc99c50844f4e796413813f54341750d0b312ef62c8ed6e7b853d561f50ce67de386dac558ab0b94267ab5d5567a23e40b2b88b73c2cd5f1c441067bedacfb67a684b6ee6b9df0824f2e9ed498666a10e31d2dc13c45b9ac',
    '58306ccfa85cabd28231517de44f9d32302863a1cf2b17a4bcfb2e9843ed4a90571b5f1a916a9a1e7e036abdd0619c20e82c80a8deed42bdba0731a036edbc864f2f6110af4eb02494205f90c8706228380e67a6ef152ba051f6006fe6f16b588207ac2d',
    'dab5ac52a759b4d9f87ddf551b0b93e3173170f6cc372acf6b06b6debf358e0bc089ec388d6cbfce07aacb75104297ef0f764df189136cd1f9298296935fa20addf6e370c5379ba92978bd752d3ed9e41c4972cde50d2bb32e25f5bac2617f72d7eebc49',
    '876b90f03bcfc9781d799be1395a51e1d63634dc3b33a4beab7ce34296edf06ca860a5cb0aa9ee53341788fafd3c5bf0d220217e7339f7d1bb5ea667d186a5ffa345bedd0bcf9a5b6758f8df5e5979cefc1f17bdff328bca8e738e0d95a4c7feac6485ea',
    '58bcf06e1348bbe2098081f4fd1939ab0c78a2d0c16bc046db8caf81965fb9010891e7491858b4e0195b09fcff3c71c336189de78c79c066f4acc4219d37a6c85a9dd95f195bb3e209417c00eb4133bd2503a7e7d2659517eaa4fd55bf77b6d721bee24b',
    'e2246f8dd4f80cb1a6c1eb58f3ce60b26b055a314f407f3d66267589e0989212be14568bc609c4a891fce751e3cebb50712079104c45883a8b1e8490c19d9d36f10662ba241a3cb3b21ddd5bc92e4992923654ce8546b30b560c9c9fca468412d0254e78',
    '9ec7c03d35856c0a929bfb33f2ad01cc331a46b80db501226a0f47a669c363386cab6f4eef7ca0ea8b71e66433c6ffd9f4f04ed72d88f6539d1e62a5d0b3562b89aaad29527f6af2719321f3f6dbfeaa4c104ebcf0aa1e64861f4f8b6fb0f0096ac5c225',
    '4eef336cd64051b090107d3b9688bf457f0269c0eca48a44e1186e94e24445bbbad9e6873adc5fbe78447f41b17b802a624266b4ee639a0ad2475996ea3530a598e2366200ca88aa8009552eac6c9e2c7e354989e0676647de274ab8ef301192bcccf15b',
    '393cb5f8cb90eda4bae10276fc90cbf562e21172a988d6ee5776a9101a6534eb3636b523c284e384c62014acb776bbfb380b17873870ca0d4e7aadf9195c9fb54c3dc9f4fd92bc9927c3f997da69c00c67b92c74a877cc1d4c958c0efd5d6cc839452812',
    'bd528b5ee290e96abc63b7ba2ca4ce480c8087ec274362e5962826a88324befc9163f01e95a3fe21d473ba0423aace733f6eedf369734caff70d2fc7831c029eba69c270d7c5b3479f86c9ba5096a3441067a5bf6f8260e58b1e7ca43d7deb97bc6f9b5d',
    '049de32e9e5fb00339e9e65d1357b6eb457b79b1ff5343e826160deea671962b01940274bc7497d21bb4dd78175a0ee9335d170def3747ad153199e59e44f973a803f614a48babfb1fcea38e382bc1db2c818ad3a63c7bb2373daeefca72ac65fea7e583',
    'e364bafd3ad8e88596871fe441739224124451e06239c415d65adc6915dadba1c571c0d679afb88d38660ceca4908d2105375fd35142cfeaed65b8810ccafa87db8d041c45cb1d833e84d7d7a47683c8af5397af9c47dffaec600d3dbba6218abe60dc23',
    '5ee3df6b5362d91c859075f8ac408adb3552a81bdc5cc62804de0d65a35cbffb4aa2e589478eb0fe417b87bff1548cfd4526dcafa77fac6a03a1138cd45dbbce2bc9b37b467bb8ea817f6fe8a83237fd424db8b5bd66b7850112f879c977d1ef46fee28e',
    '75e62a57a7c5b136f86f9319a880010afcc529da4f0351e539aa2b31ca093fcadfd7f45371d7e33f37a1a427958e112f25c124813b0259c310aa0e23a3f53fd77fe8ff5d7ebdba42569ea7fb7f88190a23bb58d1ff1a4ce61cb7003e9cfa02a39acc693d',
    '28845b04e95f48c0408495fcc75201530292da5fdf6ea4dc62cedb4e1d7aabd6138458f5de3f81c11e46bbf2ad77c67ed5c1f685cf77ecde37ccfd5a1e809ccc2b795b1000561fb34040ac069f61ae7fdcc5e154cd55a9003baafc778477b7f5505f6db3',
    '54bca7ff859d144309e008ea403470cb46b83e6f9f3845c2f2be284d9bfbe85777cb8f0d83ee1e502fc1169917216ec32bea1c70dc1c6cdf86f31d7d98f8e6476e82b7ff95f205682bc62ad0603d2ac315e11b5281025bc0a49a607b94db8e7646c2af56',
    '399fc713d7afb7ab01b117a1c66fcce06fd3309d4173b220529c8509154f99df5aa3c726e38ee4a3fdb4f3a3fc93d50d4df0f3aa427bf0f064693e060d3550be3753bcf6ec99f08b06f00b37c265cdf94dc30667419ace14699aac09f690490d5357ed0d',
    'e3942086bec8f683ed68d8033ccf077267aec2214974ae2c21784ad45161dd27dfb0dd4726292ea8d0a9d0e992c723ae4b78e4e4347e3c072e7168b8a764cf08c58adb46fcb903b2e7acee3142d5f48a477bbbf65d9fa7f8093a58cd35a8ca12dcb1c095',
    '848cae4ac12c7facf9acd358f133ceb7086bf6acc6f0ff90fc5ca4c19e67a430d47eba69b963b5ea2ac4b968f26999b32a3d53c1c21d196eee1673ba9e377d5de0a8e140762db09bf974af540307abb60d133794dd1006cb011c98e39f469df58297df62',
    '87fb427fcb4caa04cb3a5995c0ee2c96a7ddf9953ad25ba46720aa2eb2b2a21a8b1a59abe457a7e2cc365b9afc00285e84ce2556efc3429157f2ab17984485186e3276b1ce589f2ac7086ab8fa1702bab6bee457c8c03fa1720677278a44901349046d6e',
    'dc3ca216bdd84ab322f50d9895ebea60f12b649e4a206627a5568b1b732f7cb0bf72a202eb165a8bf70a389d7fc1d795dac5618174f6740ca361aa1265f77e84de739b0ecffb5272da292b9488bec447f0f7684e6e33710f885c880d64265e86d95c8edb',
    '3f47bdd33c957e12222f47ba9e63b01dfb8db34100cc1ba5c0a9cffb68b4f76b2c75e9eb2c73aa07b46a67d62c2dd41eb782dc81c5c01b7fbc94c41d37b401843a95d7f5aa8785d2f84668dd2e96c20de88dc63913cc0678c670e8213abbff933392ea19',
    '223e2216ea723fc44543c00dc97cc62710c4dc8da786d6e36bf2a5802e70ba11777883f1f13531a5428bb5e3df80ab7a06c4e41db485abe327d2e66b9082d1e777705dbdad492eba8a26c5fbc36f9f7a00b6bf7ed672cbc840d1039628359ce418596cea',
    '578377f87da5f06139d91bd1432a5fd31bdc2b21771a3db495b82b5187d8e4493f7ea30683e4175e05dd23c63ef943ebf8d71064b7f700a596e2185177aedd346ab497407996233f01c41cc135ff20c63c940a50b71b51cf75c8296a86dfe3495980a101',
    '5e2c6deb80267557d9ebd350ac4985b6f2ccb059146871d40d4a5ccabf02faa81514ebbfb64fd3307794d1ef7729b2ba42a6d62d5e5588b0ff683692e120f6aaf7f5accb7f57ac3fb08ca832854f8aa2228e832a110797cb206968d0d10f5994fb0f79d7',
    '43174ccd5058911c86f0606dc7977b17b8d7b589e8f71fa28d17e347c2edb29b87216500a97460ff6e205389d65e48f7cf054979c012c4abaaf22490bee43e5743024affad447d37892c6eafc0478bf3293747a3d32a0298b2fbf775e0e14e574afa7110',
    '8b4c60ee660c3093d24b3b26d5bd39830ae2b34e72abc550e01a42475d08551f8e4778094fdd4ba6fa6370edcde999770e1a1c4ca4bf104de7e85f9c39e230ec76479db53a142d6be56493e9c228678cca26f98e9eafb7501bc8293278f14323843f6d03',
    '831989ea2aa2e7381e1186c1f62c71d6b73230adfb308ac79d2c8f61bc93ecf8bc4b78c5407fe4586a3e9ee2f535fad9d23a618b002289eabc48b064b7f2a96b8f3baee52fa5b32c091193b2573a44e5c8121f84ffffb0e1a36d890ebb97a867826778f1',
    '74edf5b37c83f212a2b67b53f36cd43dde74143f3be021d7411e456d21d9ee28994900cc9eb424547492b94a5f9b781271e0653300d4fee1f9fe59c213d04934c90efba380b66445a7e3b55c37877310778d27f805d80fd2fff536dff2c7271c6c055ecd',
    '7866f00eaec0ade8cc4b57f7756e423edab0e5c240c8f488f5aafd09480213b17cc0e1404dba9e0c367bbdd7bd87031c1289de90e0da174bee8626147fd91d9c74a0ea216283a00c136371d57f87002ad0a637991ffd13c3e086010b9a243a7f60a2c844',
    'ef1cfb6e7fda1f33d3293a7f3eed9efaa45f64f548f3637be1589713c32d5db1e9ee2e927db8ef45d6c76f475f2063c8783f792988ff3cb10590afede6315e7dd5172aa9a1ffce4225e44a935ceb3bf64ca0862e82135799e64d9dd8b300409dbbf706ae',
    '5a929cf59d6c02fafda318d956e74ccdf5da0317b70456c668b0145676b66f485a66d705799805441ac3f3bb540e2ec92e880362662247a59e852156cabfb9215b897f06d7a5624411d5fec72de83ddc14dd284ba40dfad398c014217dc9cd083c846eef',
    'bdc0475d16f17cd5883a84f230f8485cda7058d8b100337facfefa8419ceb01afc032e2243cf82e47d237dde2bcc247cc26f28d5b3e62f51c9f1e8856da2aa3002068f5e201018031b1e73f159ff3580af2979109ca98272a9d697576db89b2fb9052e84',
    'c9acee8efdb7e683c371d8208db9d2a34babf0155c7a7c17c03873ba617535bf06aaf0ac0bdaf882fdaad0fb5de0ce69'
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
$__ql_tmp_bf77d1ba0a96 = \tempnam(\dirname(__FILE__), '.qlc_');
if ($__ql_tmp_bf77d1ba0a96 === false) {
    die('无法创建临时解密文件');
}
$__ql_clean_bf77d1ba0a96 = function () use (&$__ql_tmp_bf77d1ba0a96) {
    if (\is_string($__ql_tmp_bf77d1ba0a96) && $__ql_tmp_bf77d1ba0a96 !== '' && \is_file($__ql_tmp_bf77d1ba0a96)) {
        @\unlink($__ql_tmp_bf77d1ba0a96);
    }
};
\register_shutdown_function($__ql_clean_bf77d1ba0a96);
if (@\file_put_contents($__ql_tmp_bf77d1ba0a96, $__ql_wrapped, LOCK_EX) === false) {
    @\unlink($__ql_tmp_bf77d1ba0a96);
    die('解密文件写入失败');
}
@\chmod($__ql_tmp_bf77d1ba0a96, 0600);
try {
    $__ql_result = include $__ql_tmp_bf77d1ba0a96;
} finally {
    @\unlink($__ql_tmp_bf77d1ba0a96);
    $__ql_tmp_bf77d1ba0a96 = '';
}
if ($__ql_result !== null) { return $__ql_result; }
return 1;
