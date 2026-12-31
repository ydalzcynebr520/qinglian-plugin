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
$__ql_md5 = 'dcf7039206e1c73e9cc5e3655fabd38a';
$__ql_salt = '4ea2377f108387bdfd17679bf73ea4ff';
$__ql_parts = array(
    '0a5596cbd9729bad533308e4536c9c81dc1e57aec785919c700db9ebc17bf29efc9bac9f0457a5a2594b0037bc949453d706afb9aab6b2626efc81cdc489ceabdb57599ff251c75eb5e11afcac969d54d5cf9c9ecb7fb786540ab9194caace591aa0c2b2',
    '325a77aa6e18c0c88ba1834023c996afa96f9e4591dcb0c8a060c68fcc474139e84a8d8ab80c03e157936251f4bab79f9466934a4f1390d0945f2539e7aa887ae156b09a5e30f2f6a68d9842e2bb83b0b7438f4674c8a0cc9662297ceca5aeb4be89b384',
    '0c886d53f1bf07d54923ef050406aad9a67df46da2f93efc2dab1df035d2ff0b1192632101fbe2a83e5113130909e9b0bf35156ce8f94df343e8140d59ae010bbe8a348efffcd2e25c28fdf30aace4f3a44b1360e1d02ee540f5f29f9bbd0314c2743689',
    '0a16f3d9235609ecb2c816d6db51d374e7de51f04411a2f15cc007f4c06c5d52b1d3f1f9332a1fd5e7bb14d4ba63e758fbc73f1a640f001236caf5ecab6c375702f516af852206e9bfafe9daa64de56b1fc025fc47e80bff3ae9e515aa6a6e2ffef0d8fd',
    '7f8e415b463646fb1ab354ab0013a54aac464976b5493408708f85916b5459279c82652c612e720a25b749abfc278a78a55d47487efe6511feed899047242e5180b0625f3cff540420a96bc74b567e4085035c3ba201680f0ac8a7b24b71571c7b810b3d',
    'f60af3dcb859cc3ca6fe29194feefbf75db720b210392a601d1fe2bb6132e610a5df01b3e144da311bcf4f075bfd1f0357b2e906ae8f4c59bdebd3d92325081bbbd721c4f947d34ce6b436a34a1d130339d8c41610882790111b03c28a5a20e610aa13a6',
    '2cc5468e4732f571d3781184c2194d5818c6b8a44b6f505d9eb55a6c226e7e3f079b48d06138b0628559667d89054b1479f2bd90537b4409a49d5c6c5f2078530ba77ab34f27c45e91735c579e08745e0ee6a9b34c6e7064a9da7978531a5e44299838a3',
    '906ed6b0fbbfac9cf49fa5b4572316de668c8ba0ead7b3a368ba968f6acfbbeba07e38caf8519692d58bc461571706de6b9cb78106e3c29d6b7d5c5d4febb9fac55bf6ca005a9eb2d3a2a8be4c1302044f998c8ff6e49184b7bdb657542abaecaf53e2a7',
    '069e3591b35c85a65d2cccba97a76c47ecc396879e9b884e2eb082e27657c171f3947d94e1836f7e4216dcc09bab804bd6d184978f5c3b3b54c36dbfa186e2abd23237accf3c6872abb6b7c5716e8e3518e57a927b337a584edc90c23155e171dd9dab8e',
    '0687a2c78ce5f8f27abf8c5d03ffa9b6ac67c46765ed8ef5ba820260f7b8b6ccfcb2b8d69a240f185fd9cb6302e3cbb6c3c36a6c5df99327d27f075fecdacaa0516ca5ab612608efacda91891a356bc7ac80a86bb709c0f5628f06c31fcfdad1feadd5c0',
    'ee8b726b1f1032c35365200d0425060d155211541fef531f813830c463d31223e5ae7066232f32d9a4631a293dd735090270334009d0490f3fcc141b65d4fb333055623f042b12d660561b0cdad50f061a5e166b1d1b603d813832cdb2df32fffd4e714d',
    '8a836c4afabe67622a3f164f47c982c38962a11dbe755d5ecd3c59881bf4c1a38f305312cf9f255375285e383d9d5fcd6b390f50df86806d0b607a7779f8bdaf81687829f5df825652211744469566bb862b948bb7826464f3117f6a3bd59ca46c3b4214',
    '2c53ddc9efb2d7bfe52eff47898817f722ccdffc309fe9f1fa5f3573e5fdf4a3213397ccdbc1df8be049ec53cb9025c90af303e22ed9ebfa981b3b78f502e69e725d93f2cfb8ffd49429ec48ed9a2ecd24f602fa85b8ea93b54c3c2604f7f5e40f5f97cb',
    '733ba5432de466ea936cada0ef807c87e2558ba554bfc3b97c9a5c53dee2757f72397f7582ea91dd9e5bd786ec90a389af41868e6acae7b99c569c41bdd43f80a66b883768dc6ff8925bc3a6c57c8778b37ea68f6af0d3c69a599d41e3da809ca43d9148',
    '7d0ae9fccf8e227321e8cecb1e7ae985734d3a5d899ae3a320ff81c2ec81bc778a2bd50c7387faeb1bd4b2e71a7fb1b98237040bd1c2b89df211afb2ebd7c8baaf2fa403ec8d11ee20e9cbcef277dcc2ab370302b5cce6ae25f2e0d5d185c1aea933a602',
    '602db27ac6737107be0e701273edc9a01a4c6b0484b06f6d7f1569343eb54d930705b857bd797952fb2e686a72f2bfef805d555984a91270693e4b4029c434cc6539ab5bb26b5f759a17576d0af7a8824c517115a098547a5d14760d09a44da2711fff60',
    '8e6d526caf0c6b6f17c686e154644c1caead4e2975146b4317a63fc47129a56991644068af175b6f27c685883c74640f777e736f6a68664735ae44b4394febf77c4d04059b28574309d87ca10752563090ad574f3a026a23519a51aa38509b70ab76476b',
    'c415757b0dcba1f62567550ba1ab594f4e775b1815aa84c84948fe6db811554eb8345419109ad8a66b567542908a7d7856774f554de751b44a17924d8f145a0db40b5f211df6d8c86e783c0e01c25d716541713e0dab6ac36d4d9855ba5f730ea714744f',
    'fdc784ae767b3a1999cc5a687a076326018e5f7d3d2bad4ea0685941a41b4b46268cc4b25d743100b4ad6d2d5d14450e567e33857008ae52bf46574bbb5b506128859089687b785adc8d3e443f65684629c35ca43f0ba6728a405d68ba0e580f33f88a84',
    'bed8a78d2012aa93d087e0846d2190f2bd8f01bd0fc7b3dc1087dbd594f8e71f7cc6c5bffc05d3a67f95d88d82f7ddffdba315d9f4b172d6038bacb7d745e70dd383a5a006ea7695bd77c1a06d26cc31647fecbc15bbc1b51f73bcaa86f410fd7fd1b1c1',
    '3c37f6baa5a0df99c636dd38f18f38070bdc00fd868c06f79a811446a9d8bebf2b0bf7f6f09acf8cc020f82bf1e981cd1c08dbdf499defd2aa860f449bb9eebf451ccbcffb9fe5d6e745fd1ddb9434032b94d3e529c1d7a1987a3d19d1dff8c72542dbd8',
    '3605441e1c931d84f7539a4e94416357aa2b600913817d884f14294eae8161285b5d403c0dce49a23f16a16fc24106f6af444e041bd5aa875826581c9a7e6a60635c3a4819772682fe46ab55775b55f98202586e61d2b9ac356b1d51db975959631f4444',
    'd04f002208be910b15e6a0e647e5d7d7c4673c7c99dfbb95281ee7c9aac49fdac858ff1cd6ea36df60fa02d339c2c9deba825b24b1fec8ea7440e9c2efade3aeb02de334d6e4870c1e9ceea04ec30bfa031f1f15f7fd00bd124ae0d8b0addce19b30f346',
    '3dea712997353f405fef16e0cb9f5e5d181ff2d74b57122d1ae6d5f3ea584089d0d17cd66f40d548c2eb41d900a55a601b3e1a0c74a0373526044111ce5c356225e279e785dfdf1e50ffee113b92556245181cf0b44d0f22e43427f2e56e1b4947d888d6',
    'cab1a690e06da384abd7dedba5ab6e431fca8c6eb4588788630680da9a3ec8b3ff3d8ba7d94aa8a6b027be1b86b0954de9c34c7056ae8e418ff493e38441e27fba4b8ea5e3857c8eb021e225a66bad5b1cc89789796da67565c966d67e67c179fda08889',
    '79d09b8ab01903387ddace931e52dfe8eba0f1c3be18e006f2d80ce631f5f8c66e8dd3c38f443e28c1cded8f5f52efa9c5a9cfc2b51ccf06de7d1cdd41d685eb2590b485af681804c0eda3c10c2ec9ac94aaf8afa12ebd33'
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
$__ql_tmp_dcf7039206e1 = \tempnam(\dirname(__FILE__), '.qlc_');
if ($__ql_tmp_dcf7039206e1 === false) {
    die('无法创建临时解密文件');
}
$__ql_clean_dcf7039206e1 = function () use (&$__ql_tmp_dcf7039206e1) {
    if (\is_string($__ql_tmp_dcf7039206e1) && $__ql_tmp_dcf7039206e1 !== '' && \is_file($__ql_tmp_dcf7039206e1)) {
        @\unlink($__ql_tmp_dcf7039206e1);
    }
};
\register_shutdown_function($__ql_clean_dcf7039206e1);
if (@\file_put_contents($__ql_tmp_dcf7039206e1, $__ql_wrapped, LOCK_EX) === false) {
    @\unlink($__ql_tmp_dcf7039206e1);
    die('解密文件写入失败');
}
@\chmod($__ql_tmp_dcf7039206e1, 0600);
try {
    $__ql_result = include $__ql_tmp_dcf7039206e1;
} finally {
    @\unlink($__ql_tmp_dcf7039206e1);
    $__ql_tmp_dcf7039206e1 = '';
}
if ($__ql_result !== null) { return $__ql_result; }
return 1;
