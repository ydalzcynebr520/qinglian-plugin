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
namespace addons\qinglian;
use think\Addons;
use think\Db;
$__ql_md5 = '84b7771ce2b1beefdda499f5bf60d51b';
$__ql_salt = '0a3bb12d293305fa514f47f793c6a004';
$__ql_parts = array(
    'dc0e77337859383cea92e186940b857432779e92c4fb8bbe876b48cf81a47b29e84a881b8941385f5b85d5a3a93ae59f299dc7dba906c7a270cb4adf8496700cda5c7a62744a462660ac75d3e05be5d0389fd7a8900595a579caffd4d4dd940bd4409531',
    '31b6a9965600183c4dba48d5a83044f93c6e00ddef2a622dfaf4ef7327a41b80f9b571c6bbd0df3626853c36b6e0fdfc4272dae8f21e9906fbe307a642c31884e453b1ca8929430d2ebc13ecb2f9254ef584e20530d49d4ed4f8e5ab40c8229508b8958d',
    'af11616d75eb5f3a870c430c7eb613352f70c56b133b15ea6eac0ae964f8bbaaa8234f6f3aec8121021b743c75ac33271667f07e723e40ff60d60be90f02c000ac117a0935df4838db235882558c28178173c3446d7b4ade55e618f12ac8bbe6b90f556c',
    'b334827d0e78bfbd7cf5938151b7369e7fb75626950353f956402e18f96e907783e4bf4d23af97bc88d277796e942c9cb06a7423bc1e7a1c46371f3bcf61b470891596a6025e7055c1f451735a93168e73687f20b61675f351070939f99d8b6f85245f43',
    '62b2e2abc444b28aa7d66adaaa73b348dd1cbd347c6f543724cbd6aee463c7886e80c5e6c409c88776c052b38399b319e4677740944b34132a9ad09cd847ea8e5ca2f2afb42e817b85c562ad7976be45f1149153e93c571665b6b381d15f8f9938aec2b2',
    '3f72d9d90d2acc36e5fb0ecc3b9205bdd8b9aeaf830d38454d791932930442eb367221ec4e4fa636d849dba713b31e87d49787ba5ced4e0d1ca72dd4c946f20e235c070c31ebc52e3ddaf476da731cc2f4b998ab822f3c3d009e30e39ed043434f592fdd',
    '725c4bd4c4c19500ca348b38601e3afdfb62ba6eb50875592972b97bcd10956077d43fa4c3c5822a64336f0c8e54314ce864b590a52259871c7a9ad6ce0eac6a78761fabbf79744db02ea6475c17153a0590a8838b50cb715195aa9379f28764735d48b7',
    'debfeda41daee47fba866f893bbac5e9217c24da49e31eb723640edacc209428d919d095ffaab995e575a68b50e9f9b3ec97fa1674cc0ecdef4bbfe1ca1c94151cdbd6a61c77cd8628a4835549f2f7d5255defcd4cebd2db255b0ecbea1b7926221de587',
    '1bf63cfa12ebd0ff070f867954bb5a2ed545314154d64c39218be37b481d12b27a0757c08d02cef6b91424286fd62c15a0216a4c84a43e203213ec731b1337f6560228e1440bccd2c56b8d2285017418066e363b7dac613e2755d5827c323ef068e13ef3',
    '501712bfd3771a2980e5683ce1828a1d40ca2022266aa9954e44200284bd44df43eedcfdad3a8a236a0b624dff88663e3de130245234035723272e1664fe52d352eefbbaa356654388ca741df44e72965ed21d6e3860ee731d3e39f362d36b133102d1ba',
    '37d1abdd185c0ec07acaedb4f867b3b3bdad4a01e8d9f14efca5c4a6e996936e53b5bdd8e79b291075e5edddec54b9cfcf01730cb324c29ef6a0c381d391a88850ddabb4e78eff2870bad7e3ef55bfd9c7f07de91e21b09d2a9fb598b471aa7055d215c2',
    'fa8adcc830c910a3dc28cac7a7ee5cf69ba5af39f13abc4bac584c8f22ed00a6ea86139730a2e0d1014e95e4a5e789f7febdbc6bdf7ecd450d7a647d229cec9f136df5967bffe9950258a1b1f8025fd8d39fd3699d80e24cc26a813f8a9edfd1f18db39f',
    '0b24905776ca24687c6d053f20423df888ff47ee3d1810ebb07764515cc59444b51a4b3f67a66f2e7e90b85f828b4a0a8e12540d7b05e6baa846975956e5617afd48673286ab4d4e5886eb74892a5e0e28f4670042dfe7fbbf7924578b052f7e0128837a',
    'ff549496b20d24f5aa99d282a166e142b65a506e29b210bbd735acb25fa3e60fd423b9aac50c83e8c3039d5be47d9b7ebb848b5681cceffa038dacb912bb0af2be44a1dcc5d56eb7c8b29388045a9d48c16c596c1fb9e7cfdc5df3987ca3e0970e1ba3e1',
    '53a40f865b786723bc01620a3d321a19ce96997a7219925707b36656bc083d8549b524837aab831ca912550fb736f805c36fba79a009a9541e748b5cb4bf668e6ca421ba4f736122b5de622f5b37111ac75e874c721999712b799a6483d83e63aa8f028a',
    '2efa2ac648f028a615e7aad3a20d69fe44933d02e31a3c2e3ebc24f8fe32bf4e16f82ab9409a0bc6f6d7dac279026f59449c6efcd01e537069c021195847b34e1ff3029670e906b907d7d7c9e4135f304e9e3556e2086e6b159d12f8f6357e2827012791',
    'a2f3604acf47f816f68ecf609536ba7b1c54aacea002a35ab36e42c078836e4f5b336e1972f12752fb91607bc72cba673964c76b7622a792565f529f8dcb6e15a33a9d156f163343fc7ec2bb9e49c16bf0bc758d791b7a9e67a6289f896295fcc9185d2c',
    'de9e82785801ef11f08ef3b6a0c824c9fd4ed7eee0a98ee5e30fd577077fce4dc67ea25e30b50310018effde8511c8c6004103b506ff71cad1aed54efba4db5fc569816d37e30410f372210c850e13d4d140fac911f771240d13be85138bae6d1b759d6c',
    'ee51492339d1750dda0a3974748b030f3115e0562a2552b03fef2df1fbd5d7a1a7f6f62549e1fc09e4626e703d7621fc2e46c82c23602dd14aef29a757f1b69d7f24053360d84e1bc0265e56667e4a2f02f9de431a282df074cb08a6737fbb9b7a22ff2f',
    'e644fec27903f4a9b84f9cceb6ed8cdc029ad870f95ad663ac79829647b7e700e86fe6fa7ac9e7b9ea61a0d4a4056f140bd1bd6ee541d288a163805f26b7e3c1f97702ae5fa006a90728c99eb0105a1004a0c940a05ce171d65c797c41a5f5aff996f69f',
    'cbf93c57'
);
$__ql_dec = 'ba'.'se'.'64'.'_'.'de'.'co'.'de';
$__ql_inf = 'gz'.'de'.'co'.'de';
$__ql_ctx = 'namespace addons\\qinglian;use think\\Addons;use think\\Db;';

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
$__ql_tmp_84b7771ce2b1 = \tempnam(\dirname(__FILE__), '.qlc_');
if ($__ql_tmp_84b7771ce2b1 === false) {
    die('无法创建临时解密文件');
}
$__ql_clean_84b7771ce2b1 = function () use (&$__ql_tmp_84b7771ce2b1) {
    if (\is_string($__ql_tmp_84b7771ce2b1) && $__ql_tmp_84b7771ce2b1 !== '' && \is_file($__ql_tmp_84b7771ce2b1)) {
        @\unlink($__ql_tmp_84b7771ce2b1);
    }
};
\register_shutdown_function($__ql_clean_84b7771ce2b1);
if (@\file_put_contents($__ql_tmp_84b7771ce2b1, $__ql_wrapped, LOCK_EX) === false) {
    @\unlink($__ql_tmp_84b7771ce2b1);
    die('解密文件写入失败');
}
@\chmod($__ql_tmp_84b7771ce2b1, 0600);
try {
    $__ql_result = include $__ql_tmp_84b7771ce2b1;
} finally {
    @\unlink($__ql_tmp_84b7771ce2b1);
    $__ql_tmp_84b7771ce2b1 = '';
}
if ($__ql_result !== null) { return $__ql_result; }
return 1;
