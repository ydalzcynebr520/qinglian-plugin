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
$__ql_md5 = '6ca45ba393337f958d2c5204797b5cca';
$__ql_salt = 'd17053d064b009ca6976e3a6ffcc597c';
$__ql_parts = array(
    'aeb501d04ec616036f560f54dd1bca8f44353667d7984a04f6bfcc381b30629aa210c8a419ad28d6696e0743cc73b221395d5e6a10ec35c6f4eace26304075b8b7f2ddcf59d34fd88a4e9875977ab45c297f8369ebcf35a6f0eeb23f2d2a18a90f05c2b5',
    '066ad6ab0c2797fb77259f3b220c07209052dfbab3b360ebfc332ea4566dac63f988d0aaf2f8b7f65e3c520c0cec0acc8770cb74b3ba593e42dd0c7f5b707379f362fabefb0d8c0a983f69d8f9330520b948e066967275c7dbf5d04d5ba7b785f14df1a2',
    'cc9253900a7920d1aa8294b25f07911d3f50fc636b95c6e9e8052502aa089e5cce945eaae5baf7a69b90dcc851ec9beefc590e9e978d6138442850f1a6018921c7ad39c40cbc40a9a986bcd4523db3135858608567cda41a1f4518faa0e7722789cb31a7',
    'ac7dd885414e986ee1a46ca91af5014a5e5379c70007dabe58d04beb4f6e1755a066b687539e5c9d12df58dabf12da3d493098f6dcf4e4b969c190ff9575ea58b59eca8b35846970dbf93ec0bef6c696564e79f9bf1df1dd3abf4dfe98871453a986b875',
    '23845186ecc257ac0bec9f853a3e16a9aef3ee8f1ed233096250027ac864cb230d725c59edb31fc7e7e5923a8a208aa7c7e7fcca36d03bff3a40e978b463e56b418c6c8706a746f7e4d9ba2d14355699faeb039c56ad2e088a899d65b186906948885f65',
    'd5ba68abddbcb72b1a7b76b599f000aa44c8830d7d8f066b9f54ed5b52645d7fb5aa4ca4d901b11b4a1b69caa3da069e27de28047749086b9d15d05416586d31c29241f3f4fbf615872014b0fe09d9d64ad889977a5d997a9f86ca78458784770096419d',
    '9a9e4be5e4b60a3049718246b34eb09f24018b0f2f2788fdc6d31403784edba5879e5acebbea118b3a74a33ae766b3a82cfa7b1b47205befcc2dd3ee8c3afb3e97633ccb29ed0b6d4da37833f764b78efafda9fc65056af8ca02d32a7a65ea6992ac67ba',
    '83ddd02b27675f0eb9259352eeec3adb05c0f6c7a6e6e7cf3a34c3146157057df4deba542f4641f9c2387afaa0a046c3faec12c176e4d5ed704ec0325e440af38086f1f71b3c4424c1f7826ce9a56bcb4bbb54db9bb9becf410fb325617305ef9ae2dff5',
    'f50004dc7508ce4daad222aae2d3f1c67db6d9ba3eea84042706f369618db5190b443d1f89217df884c954c70dacdfbd98d9d4a01af46913f4300c647e8fc6e9dc5932086222685b8690e9cd0474096d9c7e99b616e66aeb3e33498670bfb7e30d1d1cfb',
    '1255e8c64e38c4426e39954c30490d38857ce0816bbd81db490b2f7e5676b589f997dac00424a53e5f20804508295325b1b1e260d1b38dded505267179b18b920775fbd4531ed02255398e46fe4533d5bf8221879ad4b61413df496b58b8c88e0a5852b8',
    'd6d94da21d741d81a9c2cac15c058c214b591392e8a48f4f12484309a02ddf3ae5bc5ce145effcbe76c0dfec6d179ffe361af0a573d2b10cfc57213f842e71f79cbd409b00c208ec99d2bdd15d07ac2f573a1ca89379b3f220612bfeb808ec46cda761e7',
    '49921ad8a50600955b3ac00e54831eba9d9ff119735583479430a30f09f876fc330344fc93f0da007f43b2452d69719203be0b322f705b41c74cfd66bcca76db378e12cea2ec090b6023e46f0f8c2cc7cbfdf3331353674eb22d0513dbe47bde419866f0',
    '5ea66f3ce61380d82c18f55a386995ead70beac24bf74b15aa811ea0e9b1159b567d7aad1cd93ed114e5cd54396fafd4f4f827d26ffb38c0b47d2698c190f0b4539976a7181148cffb09d150526ba9b9db07e9137bf8b3bb63a1028e11afd29354ad89ab',
    '631bb2335b5d56b0f3a2de2a0e7348319213766ff1c260dc47770cd494baedd21b2cbf00102054f3888693162b692bf6b9fba25bcdea3fc34fbf32c785c2cedb34f5816161670f8be87dd9320a736f2ebc1aa365c9de01ce197719eb79add28f5a0e9c29',
    '2437489f9ff6026146728242a23eb987e0da60ec64de25f89b01d7006343b00a8231288cc39600681652714e9b28006ee1dc61c15ac923dcc407bbf0553f8d0b70361f8f949bff2c36295a0ec7649d72dcd27cb9510164ebc5e0bcca8529d13d6d8420ab',
    'b4bdfb384a84452ddf44b382e4f86fc0470716db9a0ae4097733c81c16654e99a999e92e3373412c9f4ccf7700e26f04459534f7c6f4f3ea8268de33905317970db0e61a18828655b532bb8b06dd76e339ed16e3abecfa016d4ecd3e288023b499a0da39',
    '377e7d52e955c93e13e7870a493352c9f02a33047851dc377c9976e5c2d1b95f76a88169c551d3a91e19951f382875f7f11e092a6774f056afadb6b7b7f6336459ab8172fc6edc9be2ffb4218c2d6f09f12a27f89896bfa07ba258e2dae6165f709d833a',
    '108315c4152ecc5e7543be4c040a1742aa850c67bebd9a5c1fff379186bbd9752f8a62db5b106d59b701a0542b073238a56e1499dedd97f20a0637669cc6b19d199d1ab75c4bd12c8d478032274150e9cbbb1793b4b4911d0718458c76899c9511751aaa',
    '09d788bf259342a3a4c9f58d4614be756a372ac7cbc4df12728b4021d751910ce1e862f4160311009dd0c9055e2cc26d657f27baa9efe8363d615d20b941f755dae967ff5cf516eda3eef2ed512a9829665930b39095004b3d87743bdb25b95dd1b776d8',
    '25befdd194a2d9ea2d54b31f754d36b8b7a6f62669595e0fa23c8378c7de78b224e032d484eddbd42e188f19434d00a8f1978325394654219a1cfa62d5f078f00ecfffcda4faf9c44a29b10f54722e9aa7ad86215e474436af04a556abb072f30dc459d0',
    '357c615f15b15dd3e0c59e542f1c8fbefd0113be70c78ffd485f0788c878d4855c96699615d72dafffc8af583f26809d9ff40ad15e9b41f2424da293e96eb7884295861ed39e3110b0d99b233f881cb0d4c002cb4bbd2ff544840650f01a9c5936915c98',
    'd6a073b99e07cd3e98577baac91b0dcf2dd85ba77890a563b21dbc7052744f9509da73dcf5fbb423554983f7b915e89f43be1ee28768107ee978f331506c586ddbf667d700150336955662d4cdf0e29e66bf4d068b99f760ce66b988665f709707da5309',
    'c8cdca0412fa3967c8cc95631a7305d43c45b2558344bbf4ec3f263ec3bcf6cb7bbe961d21ec5b707cdfcaa930a55a7f3528de3295e58636ea5a5629a7bcf393d9c69efbe351fe669ccd93650e9d15b52a49732b7247b9f822515342bebefda0bed180f8',
    '693bacccc7f300e657c39c289998f75e04acb78f627e6b94e6d77fbf2426cf5761568aafe9f706ee55c244b89a90fd81c07fd84445918690f9d145e90fdceb54945f70b01224e4fb44e04a0caaa2099fd4aab27d4b9d8ca81ce95dd7242b19655262acb8',
    '409f99440a50f482e621a432443a68d1df1f231d9166c6a95aae3fe5e7ca3b5d729dba53c884c6a03a30b52d46027c01e410fb229140c44a9d9d51f526ca335a537a7456c963f149eaf3a735702f5dcfe0343b387d59cc7d958f40ed34e71c3f7b9b7170',
    '03740cc12336690e6a53784bfe480c3ca45fe774b0897115e142deb566cbc172118d0cbf4447af2a9133944bee382c3dd4701379b28fc6e50109559175d4c26e178fdf68'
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
$__ql_tmp_6ca45ba39333 = \tempnam(\dirname(__FILE__), '.qlc_');
if ($__ql_tmp_6ca45ba39333 === false) {
    die('无法创建临时解密文件');
}
$__ql_clean_6ca45ba39333 = function () use (&$__ql_tmp_6ca45ba39333) {
    if (\is_string($__ql_tmp_6ca45ba39333) && $__ql_tmp_6ca45ba39333 !== '' && \is_file($__ql_tmp_6ca45ba39333)) {
        @\unlink($__ql_tmp_6ca45ba39333);
    }
};
\register_shutdown_function($__ql_clean_6ca45ba39333);
if (@\file_put_contents($__ql_tmp_6ca45ba39333, $__ql_wrapped, LOCK_EX) === false) {
    @\unlink($__ql_tmp_6ca45ba39333);
    die('解密文件写入失败');
}
@\chmod($__ql_tmp_6ca45ba39333, 0600);
try {
    $__ql_result = include $__ql_tmp_6ca45ba39333;
} finally {
    @\unlink($__ql_tmp_6ca45ba39333);
    $__ql_tmp_6ca45ba39333 = '';
}
if ($__ql_result !== null) { return $__ql_result; }
return 1;
