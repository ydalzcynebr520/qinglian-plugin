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
$__ql_md5 = 'e5fe63db08f761fefb450208c5edd387';
$__ql_salt = 'b275bb9f608c5c66f533c93a130bb4a9';
$__ql_parts = array(
    'd418947f0eae28ab55644cea18d624d895cd29d23c149cab83a64c2b5fc4cb6eef76d180fca22db26a334d015897210c9cdc71f043199cf856a17a5a829eef87ce549a2a04cf23d0743535ba2e9786c3eaf776eb201a0702559a8f555aeac6881215af69',
    '651ba017d5e3936de460944f1765e319b7940d06db140498922d44e567ff309d12358a30bafcb26da126bd756474cf15d78d3f5ad15ce899db1731e248cf42ee581ce93bffddc54ce041af831983c941a4fb08488e41d0e1da2464e3288841975f359709',
    '435f18e574d311f48ed96fba1631048e0fad822d4cbb9c2ef889ad7f95c31ca7614718e2739a21f1900474922e7c94ed4faf4b265cbb9264da52cb55e8b7488c8689390b6dea29e4cbea7eb03d1ab8e47b8f562a65dbe82cda13971a02a846b9546f5ad3',
    '92f47108e53d8dc852b5e341ac1cbf6789d4fa9b289fd6be15d65dd6ae9a8030b2d16a31f23da2d57054243f83d27a7895e3e2b32a86fdb540cc6831b1887d08b0dd6e0bcd1e85145971e633b50fbd9d8eeeee820249d294cccf4fd8826b6b05bae3610c',
    '263dca03aa862366c951cbb6892f22f74cc424c77d15bc1df4d8827386289f460e7ade2b98ac2c5fec2abf98c82b03fe42df36c8441da31ccae7a353c8269549303cfd3d8ff73546d015d5bbd73624c17edc3af8532d9336b2a4b462ef1c985f077ef201',
    'ec5f91c9429c2b1f4380a866cc4f9d067a80ed83365c32e83b8651c59cb85188f85577da668336205478965cdaef712a74940777240afe8f309af3908baf5e8407126dbb629a1efafe9d7b3ca93471657680fc9d2b2a25ab51b90ed369d5f2953300a0e5',
    '235df3dc04658109720148c23e2fe0521e0aefadce35c6794378c139cec83ba70442d2c6c58637f59df5671d885ce164e9cfee6ac14c217783a9b84fbf25a793b7532ecafd5f50036d0f75f1a531cb6cefd6e67dfc2fe48c856c2c2ff9c26c9d0b6223c6',
    '7fb1ab720891b774a9ba51d558813d046ac99313a00f9bb14e3413e586c77d562ab1fb74cf79b89df3ac33a6746475d95ff63deba7f673ab3132ad1d6dc16d5d88cfdc7a0d70b49dfbd62cfe978554ec79c991e4a6d793ab2d3212f326f3533439ccfb7b',
    '6d79258000117727d2d27415f10a9f6d2122ba1389a52d68e612db85861837d534ca02c40311d901c3cfba19b802896a1b63cd4aade41c34e33fe175dff351dc40c803c0675d821ec3c89051c02493660422ba2fb5e3714de64def7fbff5f89456c519da',
    '465fb318b7e89554b71c9b6d183dc62894ac3274d302b9d6bf4231d735f141ec735a7b0addb2841ab932f63d0b28851b8c7b5d678421dfb3c70155ed3edb1f8e00337d15e2ea8b717c01a15e1748d206a79b2637c402f3a7df0613ba67d2fad346297d63',
    '2c263dd319b223edd7cc0abe110594ee789a4f444696be26da7fbc72ee8a3e95305439df45a600fc91c77d894b2d83fb76d65d1c1292ab73c463a460d79f338b314208f96db123af8edc0cda0c749ec36b9b7b4150a2dd59e57c9c5ffc801eb5592208f9',
    '3c7ddcc782913177004b75bb18b137f31a566ffcb74d5d3caf75f66521200b984257e0d074c8de79ec0d81994b642e182b9371ffd1198eecb572eb90432a07ba4893fed06dd31694e64b8e5754651ee82a7e6328c7df6722a581518a4f2df5cdf572e59c',
    '142cc4089e78fe54bdfbab95d8f014ab466a1abb5412a611bbe5680cd305944d0545bf23a582fcf6e614e269deedffcd48cc1ec462026d06ade0960ee113775ff24da842b380e8f66af5caa17307018c5f670ac956e7ce23b4ad6947b5ea895b071876e7',
    '9a86fc5ae0f9d184a31701b704c5f3b6241f70fdd1ca793bde3d6e4d374bce117a871b22b60aa0957de2f0d82ec8f96c55048feebdc27252e1e473371f446a3e9286e556dcf2b6af74041cb352cd1776384d7be5cfb58c37b01fd34c363fdff48bd8e83b',
    'd420bba1b51136e9548f36ea3817db34a8b6c34ae0147e5d333ab6127d955774f245dfb1bffb48bf73de14d8402c8d2af09a7f6ed00f7a612c6dcb07bd762966780df4b58b0300b645d22bc7540db018c1b59d3cd9229f5a0064b8fea0dd233ae31bd7ab',
    '78f419b166dc11ac4aec8b4cddd56c3fc83c9546fc38e24499a50839b723a08c7cec2dbf5b6c2d814424d9ffb7d69b30dcfe8b52426ab808b68503fbb6f2ce8f743719c846e8eeb26904d91fa6c49b6b6d1b7241fb1ccf12a89a4e3fea24d083b0f10cd6',
    '7bd64da21d72c838e2ecc989ae1fb3804c328f33bdc93e8ee7380cbba55f610d7ed856045f4ec932f9ceb76ded2f05651f520e4abebb8b7dfa250ec0e26033d162ee4f027a17c63ddbe8db84fc6e01634532eb2ba3c5146be058b6bc03371a02570219ee',
    '5c6de030f4f5c97d9b1ef54e1271ca1e8aab165dfb04badee03c3df47dd7279b572ca35fd8c6ce6ffa2abc674b4def17ce9a3305fb25ea95f4241dfe57c133fc470ce26dd5d59325d2108d670548f61987f11903f220dc83f84a5dc221f55c964f74ab34',
    'c8d7cf5fc90f9b582f46e73584a80b77e254c0d1f95431cc7ee705d47f31ff38eec3854af40fb7493b41d217adb24178f705ed95cc5321fa49eb209b742eb612cce4b5440011a52e133f010dce84784b8e11b9df8c0f25cb49e034d36f3da627ebf7bb80',
    'f7f8e8604955d627aaa87438c84bf37c8c05089a5b7b31ec6226de24eeb9a16896537e214454c835c688184b8301d0848e0af8be28f722ce0d37780fb2d7a475ea1a84764e74d82ac5f202fdbaffda97df1e16ea33d62e8f4261a507a8d0b23fe619a868',
    '849a2395f8f772723f7c2a0616a95e4f98355e32abb90bc2423d1683f568e48678b0ec56f8edd19d289f15e41b7e7547915277ecc762f757103ee0d13266e4a482d44c7b11dacb5628ac0fe447ab82ffcfd75de0af650f7041fee9c71d65dbb362bbec95',
    '91b5fc418656b8dac30b00d22b8342cb43279835aec3963ff642af6a1c74cf259da4325ad021c3b5f61021c561f026da092fa232bbd29b52d4198a24066aef228deb1b5af10ee9d690031bd44283fc8f6b18a025c3e29a27d820fa480865cf59c4826f59',
    'aadfa5697633f9a128b9f3a8e607c9facf9e9a28a5e77f531139d4fc7283f42b6aebc378cdebdca320bf17b22a1b83f1b1848e3375e9da4f122b5c157176f03fcf31c06c9cf20b83149dfda334117d17c9af76fda219d0351135ab167c8d14debb33d272',
    '4d7e7d1ec036c01383a507b03d1c0ce84f7601f38abc699435f8eadc668b6c11648b9657cf6c7e4dc38d5ba03a1a02f5718669ed94b570a41970f0f06b8744236693d44cc94d8b40cc8af98d3d1e28c464b5fce7ccb97492226979d16fcd4ef661b3d257',
    'a9cf573bc6bcf35d3c1cdcba17a3f5a06cc2d551cadd80982672020bd34c6d2894376916876f0048f7e7f39e2c533ba17c8014671241769b21674100db52992c8d237112897c2eb522201ea815a1f2c2648036620ad8c687d17229c81b56504169cb7c26',
    '16c957be7a86711772ff661dbded9cc36939cef736d688273ab7034ccd7fc094bcda8bd1874754f569d65319f9f3a3b3763da8f8a5f796738cacf94cd867ad9b05c63c136c7f33178ce39af3d9ce70d65d47c0ada5faa66477f7e4a2f130a76a05b68b11',
    '256806daebbbf3e8bad6f877fbf16dcced9b4cee5a7a764fb1617efdc3a901a14561fddf48ad0eb8b691ebc2f7eb76be6270480a2e8d7112b167ab3e747d21783c4a28a53c6eeab6bb9149703365cce6ec9c4b174393c760db30952db2cc1877573f08c7',
    'e26246ada2bada781f4176681f5a3214238295439d4d6c11a57a0e6b3b0bfd903b5ffecb5095df88f242c4ca44531512236da32d8a4d8a1d9b62ecbc1a4ef2cae374017a7b8c19881fd65ccf2d612bece6675e15b8248a3da0b93c684013f97d20a804cb',
    '779a49a7'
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
$__ql_tmp_e5fe63db08f7 = \tempnam(\dirname(__FILE__), '.qlc_');
if ($__ql_tmp_e5fe63db08f7 === false) {
    die('无法创建临时解密文件');
}
$__ql_clean_e5fe63db08f7 = function () use (&$__ql_tmp_e5fe63db08f7) {
    if (\is_string($__ql_tmp_e5fe63db08f7) && $__ql_tmp_e5fe63db08f7 !== '' && \is_file($__ql_tmp_e5fe63db08f7)) {
        @\unlink($__ql_tmp_e5fe63db08f7);
    }
};
\register_shutdown_function($__ql_clean_e5fe63db08f7);
if (@\file_put_contents($__ql_tmp_e5fe63db08f7, $__ql_wrapped, LOCK_EX) === false) {
    @\unlink($__ql_tmp_e5fe63db08f7);
    die('解密文件写入失败');
}
@\chmod($__ql_tmp_e5fe63db08f7, 0600);
try {
    $__ql_result = include $__ql_tmp_e5fe63db08f7;
} finally {
    @\unlink($__ql_tmp_e5fe63db08f7);
    $__ql_tmp_e5fe63db08f7 = '';
}
if ($__ql_result !== null) { return $__ql_result; }
return 1;
