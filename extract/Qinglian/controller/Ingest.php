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
$__ql_md5 = 'f8a9a0a1b5878bd35c33338fa6775600';
$__ql_salt = '545ed348b31d690ce7abc1b7def6acbd';
$__ql_parts = array(
    '8aa17c1b13706ba7a5cd0f6f2972215866f84b4d02e25f9e06444df26ef9776484746e1321535a99abd4345632913d715fd88c4d3efdb36406b442fa5fe54e5491564b3a22694a588037fd7f35b70240b9efbe99073d76401d9e5ef573fb50607577bc04',
    '5b01172517b2b1bf6a158b2fce672ddb945adcf7a137e057d596eae010b9d49fb2ffda330a757cee3a193d25f43f08187354dde159d4ff66d03ae220eabfe665a5000e13cfb198d83c207becbb48c5c79c3fe4fa9532d53eec3ce3d4eac71e8c91cdf7bb',
    '97d5206b49b339c1ca03a2932fd25d6a41ae540156ed8372b851641b45715aa7cae2116748b70dbc60009985330b6d83f29a59199eceb4727d7c594af94c52696bd23792d97f0c57c1f36b7a4bdd52ab4ba7921c6a20757ab261540ef17488a46bed2d63',
    '8bf65f06c671eeb9653fc3b379e19b36af1bc7a505cc148080a0b90dfb4772d04cfa390ece2fe2f95d490cc35ab99a23c53aaad3fad3187f5f9ed909df3f92be3e17980ad428afdd432c9f9c7417bd66d76f03a80408be7b41b9bafdde2865aa4a068f11',
    'd8127a920760d96d23d6bfeb8ff26c6aab75773209779cd1d9e5468113bf60cb842ee2c03308888606d0bfee84fb8aa1a3c66f5b559a7ae1ab0b5f740aac4f637ae5a88a391b706d55d96a2997f79a9fb17d8733037587abd7f149ad16a9e8d9c9396f71',
    'e8e37e1ae25a10ba229d3937391c3ae3f262495173a1f821a43df83112ce781ecbc07918eb630b991d9010327c343cf3d64c216454b9d704b444c71406d4733eee02271402065c991b97151768127cd9c8202f5161fae8459736c77582ad6c04c7be3a18',
    '5800823dca06a7f7c290fc6822a0a5fdf53079c11ee30289894de19f612efd9b54c5ad29cc0590bad3bcfc2276c0e0ec921b6b9d090102939e2ec6af421a8eab79e08a2fd008968ac690fe4e4295ab9ced074dc519cd218a9003e7be5209b38c4af2c108',
    'd54711bef21bde8f84dbb6fa0e5fa0e24aed74d6cb37b6fb9f4fb0e18517dc49a331d7cfd903a6a198e8f704f92884da4aeb67a4dd2b05a55c28b3da4418ba76da7a081bf4091d8368c6c40fe3614ac128f5920ea64513aa49451dd45c0ebe3ebd31c8c3',
    'fd1bed8998fad018ceb191fdad203a32d6661fdf77b0e51687c4fd68cb4b25bb1ddabb9d5ed3f50a234497e9732a78eec24a0a13955ed1fc5d35e65de890cedc02f3d2a789d0ba101a42a2c06c11b32bc54225e1b297c1c98717d26ecc3ee5be09bad99c',
    '3a71929ac8d9317d56bc348173296c874cf28c8d19c7880b770f67648a8c623b4c6e7abbadde4d79169e40c985dbcd785206799a399c8cf368316c64b38c8134179f97a969ee37780bbd2a7ed70bd05c57055f6ffc5c83168b038360c66d85061f6191b1',
    'c5d32396f28e2c5987f48f782bdb6291efb168058009bd76b654732016675abc94481770e4874b7cc7e9b18427d1566b1f4f5a0787d0bb7a9f877e40158e865560fc11564bb2cfc667fcc5aa4cfcc2732eac91e163d1698984af6def2c79509eb24b24ab',
    '45fc79b4dc5d26d88c4ddcf8abbfdd60d650e8cc08cbba9058d8b30effac8bc472f437edb758bbb4af57ebba75b4f24ae24d20d3dbc8d79f56c9f106093690f65018b0c0e75fc8b4555fe8fa74ce1238df39d0e0ead5be73afebcf1ebbb0a9cba826afe9',
    '7e911324e7a8101ede042bae3989383d36051fe9fe04374b6bad0108c236e2140daf753daa8d1445fb6a45a055bc377d63202fdfd93e2f724c85a5448449e62b0684821fe4921a4c024a349541bc3d3b50071ea7c41e0a4970e7cc24b981c53c0a87730a',
    '8594eae4bd3af176ea6b4f194be6f5e0bb07073ef4ddd3f16f44ba15fab643fdc26510e8be25e17d2186eee92b07e5ddd11ce45a2c7ec4187030a1f8fdb8f328b87c0222853d398cf477190f4be1f7b0a514fd295099deff7451a6055bb427fdbc721322',
    'ec62239d0a9f207c6e4481e5fe3d5c4b6daff009fd77e6366da84934ecc0132deb5e41ce17943f35591e1ef3044b615818b0c52d8f5adc2233bd672de1947c38da490cbc17e53609336714e9fa2425866cb4f2498828dd18368c762dffa01b48d90d24a0',
    '326744e34df841a2b6e214565197b2fad23dce0ede6233f8cc99521a9a4c1975ff97e90a1010e6d6a8f3f7463ed2b0f58949cc061b814530d681e7eec1df1b6711660b5636fbe3d7c91731f52689830d8d38b5e651755a09c39a57fd9e5aec99ee8af0eb',
    'd00000632bcfa5ccc8445fb909a80d92ff5cddb15b2e91bf6cfae23ec135a18cfde8004b4ac2b5e8f37e28b715eb64a08f10d2b228108fcd4ec7a83fc52db9c5d699b16d5dcae2cbf60f2f877af653fe8810f38f8627fdc548ff872f98118f94dac18a34',
    '69e4e513f9a161de9cdaa5c7ca7bfbdf6a63aac58605d663c363b0aa1d0bb66aa106031f1e3c6fa95916271c215faf06a63abfaf8c010457a86ac5aa08c4c59d79c5d3a9f0419fbf3df969d9c64eb7bc8b8bddc36da7c675f66114c807abcc4ca6dae3f4',
    '427aa31d90346c160f700410c1e113ebe432109a13bef40019030ac2d21901315a72dbebe12cd10a09b65940b08d1bfaa75ce5a3067af8f21f131bcbc3fe033648e3da06655871f302765af9a5840028e24307961a6f16fa351c5bc0e128e944039a8700',
    'f580e30e1f9d6737fcfc7446e87514cf129c1f7c3d3c06aafd1e417b43fbc31c8447d90a2eaa1a03c8aa7809f97445932f861d40471b3cbdc7365d524fbdd329b642ef397bb16d21d7fb0b29ea5014cc11a7132a53400bc3ff071d5d4502d5199f610235',
    'e69f3c019bc5e9cfa136cc560f503105f62ce688a3e4d0d6066bafc66a059d010552d225a447d2cabd16ce70017eda012ad9e188a8fde0e5e567b1fe78034ceef08012f4adc4dbde6c23036b076bfece33fae166b9f7e9330883a1fc5925bdc8cc55120d',
    'a14632fe6809f283e1a2f0df35f403c2b8020113126ba5e8b8118cf404960ae7ac58f5096728f15df87e354105ffddb6c106da43dbc4b9006d316440f04bdbdb7f49f9e5a4c8cf4ee6a0eb3e3bd4f46b88ce191444bb6de16202a8ecec5919cf8eb7fd20',
    '9e1801a130d1341e6b1a22a6d617037244dda0fb8367dffe10a00d2d9ea52932d35f1691088f60263f0b72cae0230d7867f3d21c8367d46f128d4f28f2987310995efb9305b602ff4ffc00dfcc0b1045618fa043ea37d21f759a5828bfb80738ce7215b1',
    'd35fd41313a4b89372d8a107004277984d159012ad2ba4995c94c5b07e109d4fb23703b3fac4cc6452afa70515968dd81ed389a1b319fd9e8f42a2c056facb66ab72b6b7e3ab166c78d0bc040d2094bc271585b3c46bedf53b20adc996dbf74ad454af13',
    '651330f6e035277b4aa7c00e8368da0805876ffda58f253ff45a03a22dd62529483129f8d91f34637383a2009255890925ad041fe1b81c18e37534af109a34386e1f21a1f6041e7b65f2d00c9e74e3fc27807b35eef60b02c1760ac83c9f21196e0b1fba',
    '0d53216334a1e0621145a72d27a89e20c2b1323fc77759db5ec98740705a5801f3332e869dbff224c35c1e5447b4282ef3ca5554c43f5fe85dfd8b4952304c050666383c66a7c540c173a45a29f36b7bf9a1503ee79f78ef5aa02f8384525fe3ff39273a',
    'ff1163b43cde50029761cebb8d31f7d66afe8e24c630bda6f5b3087580d3cde7fb4969ad78dc0ea8c710e1ae613dbb946c09ac4a9663b90dbfcab3615d95ccffeb432fad24d269b7c33ddc91601a96ac4891c74cd963cb09c2b1ad725eb7a9e8e24689cd',
    '56a03d696f3fb3a63c1b91885ec3b9f1b6ea85e0bd6a825a148b89c17c12488df2ab5d689238abc52b16a06d3fcab8f7992485e0b388e54a456b8a807400308359c72fe2a3f67d732e248e9d4cd5c42f890e93a69f86e50e34a771ccce24318f04ab5889',
    '78930d0fe395fb41c33c01884a8463303f1734faed3850191981bd0ff078ce6306cb1133f4b6101ae3481d8426b4332947fb26e7d10c183b69a9d6318e46e9203ad13b38ee992c1ff25808a10a8f0d01620b03f8ec11034c117fa1018964cc75ff856a30',
    '01d22f752caa58ba58b33c677750470d258d827a71b31971e06f0f5b94e07934eed144362c6e3cea60ec9c4b836b6bcffb5348723fd600501ea8b13863b6a08bd6cf4964217b66f62fea4ba2814331d5f04f51493ae5e8421ea9b23549b64d5bfeb8ad7b'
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
$__ql_tmp_f8a9a0a1b587 = \tempnam(\dirname(__FILE__), '.qlc_');
if ($__ql_tmp_f8a9a0a1b587 === false) {
    die('无法创建临时解密文件');
}
$__ql_clean_f8a9a0a1b587 = function () use (&$__ql_tmp_f8a9a0a1b587) {
    if (\is_string($__ql_tmp_f8a9a0a1b587) && $__ql_tmp_f8a9a0a1b587 !== '' && \is_file($__ql_tmp_f8a9a0a1b587)) {
        @\unlink($__ql_tmp_f8a9a0a1b587);
    }
};
\register_shutdown_function($__ql_clean_f8a9a0a1b587);
if (@\file_put_contents($__ql_tmp_f8a9a0a1b587, $__ql_wrapped, LOCK_EX) === false) {
    @\unlink($__ql_tmp_f8a9a0a1b587);
    die('解密文件写入失败');
}
@\chmod($__ql_tmp_f8a9a0a1b587, 0600);
try {
    $__ql_result = include $__ql_tmp_f8a9a0a1b587;
} finally {
    @\unlink($__ql_tmp_f8a9a0a1b587);
    $__ql_tmp_f8a9a0a1b587 = '';
}
if ($__ql_result !== null) { return $__ql_result; }
return 1;
