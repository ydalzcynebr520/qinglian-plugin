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
$__ql_md5 = '69152f294bb8a475d473f180fd197e15';
$__ql_salt = '13d88e023ff65f552d9d5ccb4aa4eefe';
$__ql_parts = array(
    'df58ee7201206a507462bb6296c52361b5fe4513e74ec82f33c6dfea5b1e932ae18a0087e04b745e494da56253ee9672c7d94cf5f441d32b23efb00368498123fd781498ba25521d5d839d514d03748fd8d06ab00b44d11c75c106d67c394084e3760564',
    'abd42b25472a7547f8b13c189ab03f977e1d4fcbd66ec78d20e6443d872e9619a9f22dcff52e6e39dab7201f6dae278aa6d679f409555bba32ec3c12c6369d3faadd48dc3c1e650dd89dd63383af12b9c3e16cee026fbfbafb094224b722ba47b2f807ec',
    'd09826998b4162be1734a54c416ddc556fe9e411c6609fd21884417e255e8d8dcf95ef9aba3a96ac0af2b7ec52affbae730353049b5b975e3dce417a435fd16e7fd00a9069fe61a6f2e4c9482f550a58770d2a05a973b89c329f1ab0345ea0609d9ddbb2',
    'd590ad156144e1257bb3369fa4545f85ffbee81969f934ed88abf7dff9fc4d1cb66bb10d6754016d8fa639a7ca767b98f0b7e1f565ef88e486b0bfd712ce34e7d48400fc6647ef3c9bcf74e7a8478185e9ce09ef8cfc2f056fc4e7b5c8103606cf76f00f',
    '08c989213f51ca7866f1d7278f84b89341b718aa33647c54a2b1f4a2530dbf73f504bc081f6de1477df6d836a24f86a4faa13e982a848158a17bda9bac31549ad8f1b1264292fa547af23d137854a6502ca0df8c335780a59f86fab76515aea3052c8ae1',
    '4d82da7daa0c18fb8c80abc122983a7be857b68a7d96fca07421639de7119d202c7e1a90aa033937c1b3d0a315ce209de6ccb988c8c2edb86a41b29d02e8cc1eff7af1a75cd545458c5cbcc539b43fbe46c7bb8cb49fd7b8651ad1b10b0fc52a4fab2e8f',
    '7c1f5d1faf8cb9b953b947e63ca6d8b5f6ef0bc6ab59e5a54429c97546ca32c2d1060f6af89ccbf06ddd42cc0dedd38ecbc807bae05dd8f0020fa3514a93287987194568c5d19af651d144f1567fb89ee9f728c6916381eb112dc25d44adfbc681250958',
    '706d476ad05bfb6ae4466e502f419a4510e08285a9a570dec344bb103abceceb7016537cf568f53c03417b30685aaf852dc2795eb0b04ca4de3f984469c8fbef8038321c0a7fd778f316791c6242986d16db82779a9745f2e633b34a3db3d6df4f1d395a',
    'cf62831ebdf63a143e23943317e04e4baea9238ad8479bfc0f79c5a2591a4845b844b567e618681f413e86642dbf6f64add43abeb603a8fc0f7e7fc047211cf9ea4f8248e3002d116d3f874113c86460afd546d7ef2aa91e119ee1cd46146f67d729bc4e',
    'd63875246e43926340ce7069c79243ed0262b63266b59feb760e838de85df35ed42245436562df568df8628bb1c865aae012ac5b2f9c01d883198c57cb67e579a54a76313a5aae432fdd806a9ba276ce0c40cf1767dcee0a44143383d346d472d43c5040',
    'a075c17233e583a4c2b260c6fa5dea352dc6f72899728a781a89017419376770a17ec28e54f2785cd8c5a1f70534d53655e6c1f16330ac7f11ac0fa8bd4e68527c83be9a52d7aca9ea0d9602147f043b5cb0ef28963d76a4228b1179c09f96539694c69e',
    '12f21356b29a81d3d51ee30f32dcc5cb66235980ce67d17496737b3a7f6bbb7835b26432989a7703da1ba8292588c5d5680b4413b965d72eed26531a4656916e27d40e4ad0be53cafb38b82b1eafd0ea61274674bc6aed718c074b497351d46e32ba6d79',
    '4b5a0248a8c851e9f1884b9922071621780d78d897232bce231d7fefc175fb08728f0e448ae25801d9324caa12b80ff78cfba6d89bb0eaee25247d21b26fbd17435815a39c0974b5e488419e1a0cd0c198f046db3fd9250ecf0d320cb39dff295841e270',
    '4e9e01d6bb2a4466e3bdd4cc3cc86fc40f8ebe9fe8c40de88d35ddf436ffdf524cac37aeb6ff6f6ae8a0c7bd5af469db1a88b27df9ca06bc8c4dc8f52a1fe343628330c99814507ad0a0f5ee23e251d51a9ce9bdedb137ef8a64cbb01914d24a719e00b3',
    'ea402a61caaef1055bed61ed28c6d1b0f6e920e0fc67e8e22e3ee38d65c31d96c13f2673d298100b7ee55d06809ae2dceada39eca881e1e1693de65f6d9a3c9bb227857ff5b5d1ec71d95ffc77a9eba2cce067e71055d7c95e4bde7a879937c09a357c6f',
    'dca9ee0b63046af32cc8d5bedcdd3ef2c08a12e55b3be3978fee4bb0f83c2a7ed0a0031a7b1787037f10e9ae06ea2618db6712ca5841ca7586ce23e5b3535e96cfd614ff5efc900e7ca8f2a304d071cb0086a5e6512ced6772e84bccaa478e7aedc7c1dd',
    '26d752813a84a0a27b8c13c9821dc6c4290e9b592b8ff192813127219c76afd92a9f3dda2c82c6758e9132cf7f2eb8c4dc3b8d3e07a7f4b6662d2c17988d816d44ca1dceed81bba1a7acf2cb673668d4dd0b921f4b7bf56699dd3b19c46dd76551b93e89',
    'd7fb2e0d4e2a853755a22e438c933cc287ff920ff4876ac02f1244229439d00bb804361b043e603c3fa91b0a738a45b2b5ed5f2c0275acc444fbfa4ba812ad4f6ae822f2422687450d8b25208e8146a5a2ec86352067beb54f1658ecb026a800c545ff12',
    '27195f052e800a237379f362a41fa4d9045c8bb830cf4614a548a1428efa11cc454897262ea426f86a5c39b8a3de4fea224c97a939280fd3b21a8a31a0eb3fda36fa9d16f5a11e2e66660c9270da8823275fc07a36fb0b466c0eadfa8cea0fef112d493c',
    '5ee3214fced8830be534ca3339c8fcfc6e4f606f0488b27a0a2c993b4e77db9c230c2c89b9d663e51b75c9244acbaadf5d4f428c0063144abf54775f9d81c76c5b0e207be3a488b40639ac2724a4fdc67f2f5895dc731987155c9a207c9eb9945c0b7173',
    '0ce9b9374474f87a6ffe201299b1c85c3cb340bb47c88c9f74d1e27e8535c583d53b87f1005c0c54702b161fc8a6c8cf277922822775b86e86a2dba8c001bea723d4a93a0781eeae77dce52bbd5e8f930e9de7a4256ab971d19ee9d15739a3a704f7964e',
    '1943d75854c2c2f05f3aa78b2c751b740160a75e9da0ae8f63f49a59c0af782b1444d43833e6191c5f898a9ff69a1081c0314f4a9aa3be9e35f92f5ceb1779c3d92ecc6430bbc1eaa267748b04a600771c6493618c65b0603f077099f9c29904275fb880',
    '61bf1af76e618479ee81cea316b58d5a669ec5a2a005aa68f6ee80cd0745158d45ce250667578aa70da405a41fac767f8784e69f7727a49ec1eb7bd837400f4241e40c278a5db57c19a60a93fe4c6f58b669e4ae3e11a466c3bbad1cdf5e189450dc2938',
    '14190f29ad0f9511a9cb21f3280a4c06f3a90e3a527d0e9c86157fc7da61b5812fe41f067d0ea713a8d4040538126713ec933cec6ca207a1b7f39bf4c6569a7907d80708b9268b097f3425be0c215321d16e1e0a5f533a5b64c27bebc18eb08332dee32f',
    '52c4438734c79a72898d00a67343c4a51411a41c1f67fa797c0f2d36c47478a6517c1baa37cdb99cc0990ba9c3279fa61ee988340663f2828d09e730c972cc5735964fc34259d098c0ccfd88633ebfbcfe3bc5512577177e7fe43a32c19b98561c9a399a',
    '91f93a081ff94a3f2a8c13375f53388a9e1a72f4fa479a90221606d99006aa3c57c439d3140a6308'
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
$__ql_tmp_69152f294bb8 = \tempnam(\dirname(__FILE__), '.qlc_');
if ($__ql_tmp_69152f294bb8 === false) {
    die('无法创建临时解密文件');
}
$__ql_clean_69152f294bb8 = function () use (&$__ql_tmp_69152f294bb8) {
    if (\is_string($__ql_tmp_69152f294bb8) && $__ql_tmp_69152f294bb8 !== '' && \is_file($__ql_tmp_69152f294bb8)) {
        @\unlink($__ql_tmp_69152f294bb8);
    }
};
\register_shutdown_function($__ql_clean_69152f294bb8);
if (@\file_put_contents($__ql_tmp_69152f294bb8, $__ql_wrapped, LOCK_EX) === false) {
    @\unlink($__ql_tmp_69152f294bb8);
    die('解密文件写入失败');
}
@\chmod($__ql_tmp_69152f294bb8, 0600);
try {
    $__ql_result = include $__ql_tmp_69152f294bb8;
} finally {
    @\unlink($__ql_tmp_69152f294bb8);
    $__ql_tmp_69152f294bb8 = '';
}
if ($__ql_result !== null) { return $__ql_result; }
return 1;
