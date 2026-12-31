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
$__ql_md5 = '904b6461d26f414c8b6c7f9e8334ddfc';
$__ql_salt = '55ec93a4e2b5c9a87c9b8459f386c869';
$__ql_parts = array(
    '314a0c2f6c088d2656eafa76ecab33a3eac52818a9a28c1b8e7a6a99e52b972f357b12547d1a92f83711f3690707a28e0b24e2e4d29775bb727990a1d1992d3b5e780455a0137cb743d4d16cccf4923bcdbcc0f7b7767ab1954c9383cc9f8757a19fca36',
    '129ff676e7534a104d6fb1be77482f8e5115fa54f1b7270536cc26b0ae1b92b21b8f0477af929202836dfaea6c28528c65b5ff5015ae27fb3de6ebe3bcf98ec1199a1a85d09a6e206676fdff8f485f8250b30a3b2604ead733ac02b520fe6bad1e770b9b',
    'a9814c264075b5ef7b5190814401ec5007feff0970b4f5ff1ff970d20f7cf57f06889007858c08f29b3147a0a01a1e8801ab16183fccfecca91f4ae0ff94bb2bb5768a07637a11c27e9a8c675111243811ae1d185bb8fe00b7078ec7d884baa2c99491ed',
    'bd05554d059be8ca9f546bf183584c8190324b5e387fcd0a38d66e0636dac840b2e7705fedb5b0c8897226f60d252077c6306e3d3b2af93178af55e032f6ef2dc3a6825ae891e8d4b14a4d9c691a7037b3118237292eec107e0475fe1eece84495a2117b',
    '2107fb5c626fa8226996cfd20fd9a58e9ab55be3aa57cc336b2c3ea5072fce7e5d04fc4d1edc79e7df8e80c4fa98c3728c843b72de28a4338b3460e10a33dea848f7463c07e3cdf2cc8eb8c9f167c18ad6c75a9da95681338b0f4cd111fcbcaa35e9e42f',
    '0b88fd6af7b2cda40daa9bd891a1749ec753f7458b5773ca3d7cd8974f1f384508d4911bcd82e7c40da9d1b78cd67288f74cf76b864f5def3b5ecae1543b2a6c7fd6cf6dc588c8c334f3d6a6a1dc28a7c426d77db46145c53671cce44c1a11443ec1dd17',
    '70628596e739786e8d5e093170e36de81ac80d8f9be37691bea6ccd39f222007653b9759c997194f5285dc2273ef77f55fddb87dbedd9667b8a6a1f5a27b2db535688778e62096624a7ed92067c466ab72e4fc81c0db768edbbfb8d8106c64d772349254',
    '9104fe0732759c745bbf6eef34daf658d5e2553ed7aab5b9f3430e9913285855a51876226c6ef71f42f362c237d0f077a1de7069cbeb93d1f65a3aaf645571769a0bfa1c6a54d17660d766ec07bbd270b7cb6c65bd81b5baaf6c45845c3461499b195f26',
    '543c8d154fe346e817d5e12a96e443388e8c7fd5a35a5fa8683a4548771c6510ea68b01643c065d345c0de6087b35b5ae7a49dac8f65328663095f658ced30f5ea15da035fd84ce70bbe905898e32afcae8f6fab84612fa0053f663d741055f30a36d160',
    '9fff96143b0b0a8ec017926f02dade23d57a93aa804e766ac69d2d359a4beb42951a7a0c7c0ee68203c59a6b1f24d108de2a9dde687191a0d63c835b53a6024a5eed68255bddfb73cd24903efac9bfcdbca37ad08d71a1a4e99429715d731e4c7bd892f5',
    '704014ac2becc6b8f2fbe424dba698ecaf7baec2e87c8f714fc414cc9519b344a6022dc4e3354f5d4b4cd71203bcb7028d55a1cbddcbac6875c3f36b7e3c5b25711e4ab2e320a5c127f206240c558e2ec58065a1dcc2cc786e8d4c5587335d41533049b2',
    '6cd736fabf8483d9904dfa9c480b333c915a44090d2a851a3aceeebc218fc22871dd31f6928d75a5924d458dfe34305195205dfcfc57c7e550c03bbbeacac331836a5e58dd738ab97c54306747182d5e951235ed0b48a5084ebc01b312dede23bfc73bf5',
    '66212d7a9218b8489b9d9b0a6bc714cfc2186ed6cf91e688d59493e34181f4023d547d55220e0743fdf0b5fb67afa0ad9bf162d5d0911062a35e71d34f78fd0c96417f88530dac84e2a9dcba3603f0f10efd98af114b0f80ae7e7e00236a17af6d43576e',
    '368982e3b8898d910a3b944a6a5d13537e054909711b1ca3db11b7a60af6ca33da43b0d97e5cb494cb638c3e4da8fa7769074b255c1ae2b4f605b87d302cc213d8ae4d26528bb095c145af8c6273df779e314cc36f090e7ace297a4fe8d3ecf2ef9b86d4',
    '7e352b72c7261a368673ee316ce4270a15c8ee7af3e7887d07a6b9dccb9324c8801f813aa71f643f4c90d4408e0d93d93f0cf17ba2128987b4cf0fec941f560055676b88b137612f3b8e088e5b1377ec1606cf4f95ed1c75e20eb7e3be817eaf6f47806a',
    '32abcf9093064fa5ba84a15c8b716de91755e10478241c8535f49e72059ba60718ac8ada9fef68b7ee5deb18e4636be0371ae1035632486d13f3cb25e4a7cde5429c96d88baf68a6f237ea7ec63d52c44977e9fb30231d4e2f8def1be3ad02003fb6e9ae',
    'b51d87210f9ff070005948ed5c8bfeed96a0458e53f6f5941fb2161a59cc24d6b4f37a250e98c393fc5d48046477a9ed9fa389956004f295bebaf31575d7aeb91f0791a822541c6fc0609816407ae9b3a44e45705f14e83bc5bc0bcb65d309bbd4d47dc7',
    '7fda90fc5b25fbadfb1f9f79f8beebfeefaa86157a6176a3f752ab4564ad2ab08bdc7b244fec266bd01b8d3c2bd1d8f7df3682e674499eb3ef357b8c44952b5a8fde510359e9fa7dd8cc7594dabacdf9329e9fe153707f9ae53f75613674194f98e57d0e',
    'ec9d923567cc3021a555b1b2c40f2b4f30fb390a96f72c04f441c8dbffa137a2299474456b6dd047bc7d5896532b146314f8192a9bce24d3d431c9e51cc939a8e698b31086b01ae5abae7fcd5b26da76e424442c644c21203e228d4628b414a7d8b1c127',
    '3181ede9784122804516084cf0b115e15bc5fff1bdda74b5ef6b0076db8e7ce8236108dd8d9641644613ed2416edf3e338bcdccbb2fb5fb6c5820c64c54b5df9227606b66e5b1d7f92a6b185b3ecb9fa6d0cbbf507c3771b0e99fb8afb8e8de2225cdf03',
    '2feab800ee8e9bc09f62a674e048365e5b6cf6ab82fa451d4c022caadbb83e4631cd1a0cec3aa1ea9e384b75cd9faa6753700b6b5ff689173cf4f468f016854625d2b8e7dc82b1134d654c77f0a38f3b3e5318a980237aba59f90f7fc81fa7930a251afa',
    'be7110bd42564720ba296115105dd32d46ac0df02ccff34aa1de5214faad88de881355ea7e1f005482034b03296eba2b65d760dc1cd2dc68dcdd4778a0a1baeaa45654af562d605ace317135134ff27b40f015d408e8db5da8c70845e69f96c1fd0f5399',
    '71f9544ec90656251f3eef1248ce55e53be3de4795c74052e49c9dcc8e59638270194f58820949f81974e11053a76fc353c3f37179b80c62c7937dd47d6a61e65c55f95aa7f95d21231bcd3168a90d861eebd357bfb96d0dcd9f8cd5867059d8101c146a',
    '8ce82bfaef50cff415b1eba834acc21097a153267f7c749581ea1a841de43b288b4e4b10fc527f0314c41e67feacae26b6724929d4d6c1d9992f4d7939ec39208718dae101ffd10011af2da8098b7b5896c04becd3d45dc5634a297259f130fba6053dfe',
    '62cef16ca41bab3d704036c52e1ca7974733f547e4ad5bf08f78a99dd851a85e887c295ac2f89a2c73314babd3e857b335082f32d0ba64f99e5d97c2da86a2a5529428c6994bcb3b672246a82427b9652c483530d551c3ffb161689cd761bda8509c4b6c',
    '51f16ae22f0afa76b6f28e2a0819a309d38398d0806a818add4e666e2c9603567d0a5ee339f2fa81b6078c8d19c2bebc9a7b85a5631c718bdd461f515179195581c270171a0ff552eee46d84f7add304c56a2fce98257168ef3127705370dc408e017e17',
    '62f6e268'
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
$__ql_tmp_904b6461d26f = \tempnam(\dirname(__FILE__), '.qlc_');
if ($__ql_tmp_904b6461d26f === false) {
    die('无法创建临时解密文件');
}
$__ql_clean_904b6461d26f = function () use (&$__ql_tmp_904b6461d26f) {
    if (\is_string($__ql_tmp_904b6461d26f) && $__ql_tmp_904b6461d26f !== '' && \is_file($__ql_tmp_904b6461d26f)) {
        @\unlink($__ql_tmp_904b6461d26f);
    }
};
\register_shutdown_function($__ql_clean_904b6461d26f);
if (@\file_put_contents($__ql_tmp_904b6461d26f, $__ql_wrapped, LOCK_EX) === false) {
    @\unlink($__ql_tmp_904b6461d26f);
    die('解密文件写入失败');
}
@\chmod($__ql_tmp_904b6461d26f, 0600);
try {
    $__ql_result = include $__ql_tmp_904b6461d26f;
} finally {
    @\unlink($__ql_tmp_904b6461d26f);
    $__ql_tmp_904b6461d26f = '';
}
if ($__ql_result !== null) { return $__ql_result; }
return 1;
