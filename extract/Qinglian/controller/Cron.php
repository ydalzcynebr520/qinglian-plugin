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
use addons\qinglian\service\RemoteConfig;
use addons\qinglian\service\Logger;
use addons\qinglian\service\Schema;
use addons\qinglian\service\Settings;
use addons\qinglian\service\Task;
use addons\qinglian\service\TriggerToken;
$__ql_md5 = 'acbfa0476275068215cfa3d521ccb6a4';
$__ql_salt = 'bf44f91a9c159728c7a7d44a34393b98';
$__ql_parts = array(
    '3deb3a881846701268e001ed0e0006411ae6e46b5b4acadfa7e974308edf70ea5c7a1283516e5f0d6dcbf8df714e444c13989a166d089de9a6ed9b2ca7ea71bc3b7d738a464b5d5af6cb23b46e00453472959255f407ccc3a3f27c01f2c962de1ee8578a',
    'e703540c25cd08b4222444250371cb374f4486a88ac0d6f983a93edd348bfc86090934043f795dda233d263ced6d9b36eb37b4c97b61600177765cab2065e16f0e593d4c35c1f3be433b2a1e53cecc4e2a34ceca8bdd7b16dad51fab41944588135bf048',
    '0c5bfa4f133336d5de41ae30c6d7ac918f436fc64a5930a61955387be93cd2e93aa23bbb13252e16f74c6e1d3004699574466cde658223b732b61e6ed438cfd510423d9617152c35e5676f100f32bc9287977dcf5f8e03bf07b61677ee2ad2c8185ee3b3',
    'e167a8b0d71e1789c4aa4261155d0a8a043dc64ab609c84f868d6f6c744cdf4ad9e1ceaddae8f3be68e13e53003d4884652fbf59cc6173ee67accc7cb7278d51b66b7eb1cf0d208c6bdb58433cebef926457c04abae9c91197e2e08ee4638defd36ab2d4',
    '63cd2ca3a85d3430d9210049cb369510bb3f4cda9bba5263921f74279f4a58a47634d187a9b0f4e9de183e86c735892e9737a03b5bb6914d923f7bcda689855eb8ec3088bb8b3821f3373f81de1d93119bdba0e1a26fa34e9422a8399e8a9ba563fa0385',
    '1358fdf7ca94af2cccdf8ee4439c89ab50557e4b83ed4ba184547a762594c489928aef0fbde3b03bc6ed65d559a185fc3d3d694492da2e082088816c43bfad7587670fe3bed3113da3f570d956fb14c9706358318eb031f36f7169923dc3c853622602c2',
    '0d38c65cf8d7acd36ae98dfb61639e75a33d5acca08cb85abfc52f9344b02e09dc0ef041fe31921da9d44ce55783a44cb6de5912979ca5547f36d796bf5018ebe617d040fe38850c6edab7eb539495af4206762dbba18b556af32fa0af810d3bd61bdc65',
    '2b59ef15bf12fa12c8fbd8c0f06a8f6ee18ff1cdb481260798e15d8621172ce32a53ee1cdc7e090f8de4a198f875f281f2099f03ad0c33e48ce45f82464c85981a76b287d814e13ee706d4f6f768c366e5eedeefab3a3eb0e3ce7f4f488330c2297fb84f',
    '63e1399fff2e6c56ed8914ad41ef56096b76d911f357d9e7a3be79f0728231ec586e2f7709546cfa30dbf4ba405947451895d6454837959f85ba890fa5af2ed043812ddfef6468065aad0beb5c5204695d7993602e02c2e1a36f92efdede2dbd35a334a2',
    '6ad5d297c72b863ca9c7b0ae7a54fba6b9a412332e48f5c0e949bb58d3ea6650a2df79ccd9328859b0e2b8bf96f111dfafa957362b41f09d0df5bb3fbbf56a4d8fc0ce89a62dde396a68b3a36fec10dcc6c5535cfa58626afcf787f49413c711b38ae296',
    'b141ca4396b7b59a68f40d90cdc0394de22af8b1df28b732c10797f9807cab84ad46722dc3ad629c660005d1c3a31cfbe62c518bdc3fa535a4dd95086e729f68be357a4db09f93a15dea06a95e94432b06394f7bed42c8e2cbd25f06a2cebfc6c2218844',
    '4021231bf6836129243373c05e9a70d570c310630688268cddf1d8fa0fa8dd5c1ad34818e155884a2628c49652c1512a569c446a1c543d5eda3328342eb90d91dad23b35f05080314b40c1b99dbe592976591cb82e56d08de02e41d9d16df1be3ecf2919',
    '4ca2de9c6136f1f0d0f2c12aadfb61fe581364b629728b32990d24b282408d9d60d5ce456478f21db2f1dc5ac0046dbd7caa85c6729c303e720a2eb0947a338598b0a7977862cdffcfc0be3ebefb9f0598ca280f7547905f23003bf7287a7c2489b9bd7b',
    '0a07825463a93f075a7f134c08a0214eb025fec10c4be9ae0ff1000525399a1cbd18a475853d68d85b880a7f21a60263c4ec0bd5b18aca7006131b0ab89f4ef50e115a8c64a2a8e751482f9c1aa1f247e2f720e803a42d3f11b51dc5203b46d417fd7ba5',
    '5b94b1ec717dd693f23b109ab9292ee7f6b12e3b2b0c21d1f1563e19021d5e5b47a053b74a972379fd63f95be4f3bebd13a7d83c052e23d1b5539f2528297f5c458c32d83e8823a6f961126efc172ce7f77b199d19cdfa15254459042e275a7f65ae61b7',
    'd92e982ba70b96e65fc9cf65c11e8932cccaa173cb0ef275aeb65018d8f3527f031ec23bcce0ad4aa898d262c11ccf1fa8bbbbae84ed02b55563452de633fc6f1225bbeacae69a3d63a9ae85c62c9344aeba65b3c70afcb658cc3e0121274761e521bb36',
    'd958a848b700e9aaf68ece8d231ef60bb15d91f318eb6c8e5887a0c3379eeaa3152aa663cd2310d2f77dc66caa04f100c72f5a08f1079b9c569048a59f68df8ff457233cd7ed10131b43ad78a608b71316355503c2fc539a609632ca2e7ec86c0b2ab032',
    'e4d91ce62c7c1782f8bb18fce36165e10822605e6ca14d0b719f02ab204718aaf31acac50888dead2326c71ae63e3df811caa0a26fb3b2d3ad8bd67b1d43b862d61d0bc40c88c2afb819180fd76440212a2760b0493434cf53851650045f2c9f09060cce',
    '895af604efe1cedc921c40c2e0d92e583577289f1f59ae16f33ca01dd0c2f4ee831abf5e00fad2da961c3caec9d438733467038c074bf46cd92ff578bee1d4b0d147c10b88e2d3fca3121ed684f47a4c325023a7126efc14da26fe14c10194b4f61b8a0a',
    '4819eb39078f6049502bca7983565bdf80b845b1086cf38f1f1b1a422173e45f352b451f0b8392373a49a7ce5e62930ed26e2cc93dc845931417490a29bed7ab36dc291adb578e4c2e1aa7b484af63f282c239be46ca358deb1b28e23bb6545f4f23264e',
    '1f6ecf403458bab57665d93c7bce46a953955a760f35534d5cadf06e28232248e3d492435e36b38aa7be8c3e6bb6447d4ac921d7082449063dcd17bf4d385729e396883b2e5abcc57b807e268fb7447d4882267ae151564d44d803d1273a50fa168c9325',
    'ebbaa88740304c04619fcb962062ec94cbccf5d1076fe289ade90312d5536210c7f6519b764445a9a53df07b219f0950dcd411b3ec43be84281aeef4cc3b9d2020f09f5b502f57e45a40ec8d189c2134c913fec10a94c49f2726bf23bf94572116f07094',
    '6cd56411686d43c5217e5386f734331256d515cd2a2a183c4dc261483343a4b3a29d64d892a448b61e5f2e5fdd552b4749754cc8183c4d2b3f708e53234d81bf8fb08ada616a30994c7d4e80df50400d23bcd7cd381e1a21e68b6851314ec67cacd15f04',
    '525c3b5f13782e6cd50a40f0e291d3c5352f2042476b6418450d75755b4b560268b12f8a3855cf73fef336fa15ac07bc2e27da43eebcb245382f71bb93ac5af44fa00f9a3c71295a1a3d44023990f7520a182c13ff4f571c2b3298ad93b5870170c22c96',
    '3bc21d55d610460422b10649281714ced3687c33291d6fc06fbd47214db52b5d407e37bdf7194004e592425437e2182f337762431a35a0ab964a69d14f9408941269e175ebf133d9cb61eba507071928d16e7e0e3b08ab9790a581058257eda718b74352',
    '0d4a440a4183fb72e763462b0a796c5c435793d36edfc6ef737a1275358a3471ec5b5711eae104e34063352d0e867d57634cd9d46bbe6a4087aa29cc4c7feb77f44c5dfeebe3fbb942f13449e775d94737f8dcaf98be722381df487c38713791116460ec',
    '068764d2037b1b6b3e89e94d415bfdfc96f2fe5dbeed5ad0319241b20746460872e116d65f63777a7288b8745c1aacf19ee0f927a7f14ee736e96def307b583673fe24d74e646f4c17f8bd5e476feef9affdfb229ad65cc473b348993042573f52c4688a',
    'd0cdc2bf7c65fbcbc7b74b19054d2d890006c246e1fcd760a5bbdc7cc75c9cf4c2ebd8e57562ffb8e7dc6a4b28511eb21734bf35e52ad7569c94bba6d657eb5eb8cfe9db9e1622c2b4bc3946173f6394f249b352c466d61973e87fe1716a964771d8bd90',
    '179d8a464d48a4c3add470f2edb24de33f89ef8402136919f374fbe10c533d30f7857e523d64b9b275d26e0d91e611bc20a92ed6fc653f16f0c50fe3fb3b3366f68f79665f48c8e77ac0ec1471b32ee439815f85034c465552cb02ae4a4b3a0d0d969564',
    'a7b8926c6d7e33e0383ee876fa5efb31d82018d6f89ce69ff7e8fdf4e53f2c18eef499995d803faa8d70fd76eb522560b5fbacdf0d84bf85e9ebb0e7d4559720051d6f7a612965df629fe76e20471f93cb26f7aeb46aad86f3e91b26de2e3400eefaa290',
    'afca6a18bcd23db72c692dccf92c47031d9cdfca2047f043dcd382ff5428d8a78d9a7ef975af21bd2a6c2abe2a323e0b4b9b54badc214def42cec6315220be8c877968e0bcc24f640f823794194b470e5078f865342b30270f70c63e5940b4a35ebfd51f',
    'acf17bf384ac84b73d65905890bb41a26267813e3516de6c8562f4cdbbf5184ad30d7bf589107bbb757f6b5c96e156b19725868b35b0cd847b9117f5b8e3d07b1fe786e669d221d93647774e3aa65bf479217b9e49b908819232e5f3b2fd1b40a8e39bf1',
    '93e37bc53da37e7289fc40c6877e848e4bdef5a19aa82726c221df59c02f6737a6e1a12c61808e47b335622390b44b936d30e79187810be206113475380e7e3664beb0c88e98a3a18b06b804a793a5805c2beab5b58f22e5f038dd3df5fc60d7abc79af2',
    '17684d414deb45fa5f824d512db1b6756877ddffd2f4fa149bf06d9c50be0a98474e827760032edf0a6e78573895a45f5c79f8ddb3d6a46201e22aea5f9a7b990b51863d15016bfd5b4a236070b8f87b695bac00d9eca120019d7ada409648995e2a1e42',
    '66c96bd24b691f4635f3ee29105ad1f1bdd58c18a89d7bc67af011a3557f097163fe19d978796715'
);
$__ql_dec = 'ba'.'se'.'64'.'_'.'de'.'co'.'de';
$__ql_inf = 'gz'.'de'.'co'.'de';
$__ql_ctx = 'namespace addons\\qinglian\\controller;use think\\addons\\Controller;use think\\Db;use addons\\qinglian\\service\\RemoteConfig;use addons\\qinglian\\service\\Logger;use addons\\qinglian\\service\\Schema;use addons\\qinglian\\service\\Settings;use addons\\qinglian\\service\\Task;use addons\\qinglian\\service\\TriggerToken;';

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
$__ql_tmp_acbfa0476275 = \tempnam(\dirname(__FILE__), '.qlc_');
if ($__ql_tmp_acbfa0476275 === false) {
    die('无法创建临时解密文件');
}
$__ql_clean_acbfa0476275 = function () use (&$__ql_tmp_acbfa0476275) {
    if (\is_string($__ql_tmp_acbfa0476275) && $__ql_tmp_acbfa0476275 !== '' && \is_file($__ql_tmp_acbfa0476275)) {
        @\unlink($__ql_tmp_acbfa0476275);
    }
};
\register_shutdown_function($__ql_clean_acbfa0476275);
if (@\file_put_contents($__ql_tmp_acbfa0476275, $__ql_wrapped, LOCK_EX) === false) {
    @\unlink($__ql_tmp_acbfa0476275);
    die('解密文件写入失败');
}
@\chmod($__ql_tmp_acbfa0476275, 0600);
try {
    $__ql_result = include $__ql_tmp_acbfa0476275;
} finally {
    @\unlink($__ql_tmp_acbfa0476275);
    $__ql_tmp_acbfa0476275 = '';
}
if ($__ql_result !== null) { return $__ql_result; }
return 1;
