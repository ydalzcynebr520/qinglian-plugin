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
$__ql_md5 = '4a8dc0fef1909cefabf57229da2ff0f7';
$__ql_salt = 'fe2a8453f3dc9ef8f3b86f545bb03990';
$__ql_parts = array(
    '28dc21ab0df4c22fbbf2dec7f1637037efcfd000046efc2da964ca9895a6cd6b2fda43c6fbd8d018ead6f7aec8243715ecb710d10b19052d0334b7059fa2c3573cba2c9608d9b477adebf492a94f291c059f0aeeeb8fa37d964200f9e7dba68178a95795',
    'dc16e657ed14140a04806f64471d0406de4d2a5cd878e211d5cbcfb87ddf89eb4938cb7123242d08d1734e6e071afc2933b22fc03c5c3411f6d1026984ff5a2d0b3fe7c2251e29cf1080768e37092e3317c613b9337cf532def4e2c27aef942d24e60181',
    'aeae936d772a030ece6456b5bb22713fd3eac3ca6a7c6b430f5f108fbed1760176aeb66696ebf8e7985c928bb01bcf44aedb7cd29271cb1e4372dcbb62a256e062a3ce58743511ead47d8eb2c82dbb1aa6d6c0a276ab7a38ed7decb7d56981da74baae90',
    '0e766c6a3803e33018ab1faa489af13807e7016e850091061445d78ff8e63edef6766c8e32e6fc3a455833c0407ef04b0ee906707bf980ec4214156be31d1afef87f59961d24de3ae4ce516c2353f1efff06e2965ee15a38dc23f35af01d3615e75b795c',
    '17ec253c536de9be35712644ea3951e4d2ee8f0d582706d6f72753f919a47daf45edff522dc055bb33871a2e0c1816b281f682fb44fb20d206fd5b280c75c3a9343c23494aac2cc859ba1a45fa0255b69f067ffc46532498423c2d252290878d52fee840',
    '3e15861034d5607d572840c2d16cae4583395cdc517a846c3de3fdcf737563947efa71198fd45f8b54254d00ce6bea45349f48df563c6f492ba6fec88270459c720596e82fd24a744d72440db239ed4d7a8f2edb409070685fd1e1a56782466a6a12a4fb',
    '86e742bb6b725937d268f9a34b9085cf45a9846e51ccfaf0a24c47a5b0c1ac264dd5a6aa6b8b4fd5d18bd1a6888f9c2761acbc5d7ff21af8a6416b7895d9851f8cc5679762495425f38bfda093aa70e27ca4605c4813f4dfb744659d503bb9054df5559a',
    '7e6c8148087524705ba66ef675b6bb898400d4efa966b8bca329b03ba1f1695751588a28e3990e75aa668c0c8dcc96866e04ead18f5c8fa85c27bf155dde7baa657b62340988ea895aaa78f7a1bcc87565e811ea8a527cb2a01562369528c05862a48738',
    'b372bb3ea39689e9657ba26943acd8b26f4d38a770078cf877d42fa42f33920ab13de5558e3369b7479b84843fcfd1cb7b564e9378f2720397da3b9a5c3465f4d941b4529a7d30b834a3835d3cc8c3bf9e802c6093014a1c74d253a6534e62c6b27ac241',
    'b4bc94317cd7d487b9f51539b3ceeeaee75eb43ad607dfb2779f824a5c8e36857dbcae2b8ddfb3a6921a1bf8c2a79dd2b3f8ed48bd4487c989c99a09fe8d0c737ae98f2cb980b776bb423251a39d79b78bff820dcb25e5b47a8ae30908ad49aaf1cbcc1f',
    'eb2b1d3e006abc960bf5025afbdb43c9628702f0'
);
$__ql_dec = 'ba'.'se'.'64'.'_'.'de'.'co'.'de';
$__ql_inf = 'gz'.'de'.'co'.'de';
$__ql_ctx = '';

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
$__ql_tmp_4a8dc0fef190 = \tempnam(\dirname(__FILE__), '.qlc_');
if ($__ql_tmp_4a8dc0fef190 === false) {
    die('无法创建临时解密文件');
}
$__ql_clean_4a8dc0fef190 = function () use (&$__ql_tmp_4a8dc0fef190) {
    if (\is_string($__ql_tmp_4a8dc0fef190) && $__ql_tmp_4a8dc0fef190 !== '' && \is_file($__ql_tmp_4a8dc0fef190)) {
        @\unlink($__ql_tmp_4a8dc0fef190);
    }
};
\register_shutdown_function($__ql_clean_4a8dc0fef190);
if (@\file_put_contents($__ql_tmp_4a8dc0fef190, $__ql_wrapped, LOCK_EX) === false) {
    @\unlink($__ql_tmp_4a8dc0fef190);
    die('解密文件写入失败');
}
@\chmod($__ql_tmp_4a8dc0fef190, 0600);
try {
    $__ql_result = include $__ql_tmp_4a8dc0fef190;
} finally {
    @\unlink($__ql_tmp_4a8dc0fef190);
    $__ql_tmp_4a8dc0fef190 = '';
}
if ($__ql_result !== null) { return $__ql_result; }
return 1;
