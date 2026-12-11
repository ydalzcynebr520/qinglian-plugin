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
$__ql_salt = '70af63fe39d70822e2b9fe011b36b78c';
$__ql_parts = array(
    '5b5701201f250fb459275d5af0f923fdaab2da899ace38c1c7879af79b81c5925d89eb59425afd0a6494835ab1c2960bd4e5bf6785c123bdd72e4916a866cf8b8177e74a9820a7c9403e7b69b7b774eec3dcf51e5ec151c0fb6776c8a53f0924687ce15a',
    'd8d1b1c1110221da614a399aa19591d5df5dddaeb339399373334adf4436a4f5f9d1c557d44917007c833db562a6ac40347ce94a7d3830bb520abade25fbbbd0d209b0bd02f138fb4d590aa7748c9346cd72d766803b46bb7c04563f0239be42ebdd8e73',
    '9d6dc69123eb942f2fe751abc825c93813988136f6ce0863ac922388745bdbd69f7dbe93e2fba9490b1afb96712b6039e2c18101d596f78885a523cd5e5943dc5d74cb9c0c2095362a3b17a3bfe283530c5d9802f795fd6bb59ff7635c7e45066c54895a',
    '6d4de09a79705ea00651dd832ebccf7391ea54a3e30080c9bab86340d804ffaf4b5bab8a389259ac1a57d83739af125e4fe441affbc164d7c4d7211fd11a06c46752df97366a9ce7bc3709863607ec73420349a3d81a85c5bec4968ba9cd0dce602b1a86',
    '1e2206a349ed63fbc6b8ac24d8a8ff66a6b813675c77c6fc7d46a04fd3dac011c62d10b0adf14d2ae6a4aa37f881ef4982b7266149be12397f81a061d4f34e33eedc25b35f0e6ae2f4b5bd183dc3eb7d95aa047f5c811326844cb965f5049f42ecdd184f',
    'c20468d942ac86060bb3e1839ea034ce875c35ee6555a1740414a421fd1b49d0b8fcbffd429aad25d8bcde7ea5a13193c99247ea8a6cc4920deb6120f4461857aad65b14f36bbf4b0696f965a0ce22808c7c4bf3875f8b931207d05209541fa66aee7cfb',
    '0fbed12a2cdd26a3f2d3528feb974b10bf82d3a74a17cb47fa0e5cd5bf09a7611cbde16c21d7fd9cdbbf498eacf85161a598cbaf08faf775326438d4c74c985b66ddd82a10af277fdee955e0a1883938b49ddfa61b38c16e534f3ce3ba538b745ae5e061',
    '017604816060d5142c21e8b159345a17a49f790dedd5b51d23a128f3a17d86f90151bd3b5e7cd4493813dbb74d235033bd9560eca3f0b41c589e2eb2fa6257eeb358c4456f73ec3a0f1d91c238364f15a0cb79dfccecf46d728f1cb6ab7e76fc9b470528',
    '5353d62afd0be99c002b312193abf1e293e4db34378b07877461399f794b7afd4e6293f91d2cc393210c5205aaa959e591c7b4fb47a71787745b17c29f66e5245c6dd10e1bfecba73a1c550290755fdc95cde25f0d8b20a5715262db913e79163130c9fa',
    '2529fef823744929dfb24f0dbbe3ee71749c1faaae783c059956f8188777ea3b832991a82a357a39d1cd8598a6fa086384af18098f757deaa4719d23877c07364330acb9162c531ca7cc7d0c99fdec7f2aa977a7af1b5e0cc151ff24684cb02f822af4a1',
    '635c8d6bbdefa129cec3ce70720063c4c48975fab0a7d44665a521683d34fa1861669371d0ea8904b814ee428e023fc7bd7d9cf0e076be357974ffa2a46cb4dd394a8467d9b3a2bacfbf097e73be9ec8c77589efb68f204d90a8ff526aa71ddf574e9a45',
    '84bb45e685c5fd1252933099a35b2cfc8b46920f4844e3074376e2a04f81752cc7844ecec3c5f955828611a292592cf0f846ad754360f53f2842f8ef0a275337a1a14fd3e100cc817394709dc2665cccb462aa17744dc71a720ae7ad1c0f7930989c58f4',
    '5b7795f2b23dbc54a5c2e45e522a53c3f02b862dd02d9040e2c825ea606a08a28a8352bb1a5bc34f43c4da719d2e4ac61ef0942dbfc07b3cdeb6dbc93856ef8e6b8b57fe234015965ec2166444eb6427df1d9eee25dc8a8ffae7e0ba4b562a3036929726',
    'f12d90602ce4d32b72b30f83dbcd6eb9aef95e279aabd7b42c16bc762b4823d3cb4fad3126c7e854fcc033a7ded9488aef970837c399c6b73921d5131a5e66ecc351e97b0bc6c4791ee9fe93add6727eeff9081eb5b4ac97fc2fccfc41607385e72d953b',
    '820702654adb37a8f005739cd29a561fa9ccd9b424590a66726156ece44ffd7a2d05fe8385de1bb7c5f566b3a79f8c42bbaddfac4950ee68566392a6f65da47c2204024492e08ba602e766b5a1c35c49e9ac0ba3663ceb15246778f2e229c64c31e6e968',
    '32fa1fb014df60c1cc145d29b815e1d6332ea98b3f8c6ef41052b18528fed1672e1695b7df0797a3b1c8937da8d4fdd6474cab8b2b9985a9b526ae8033e7ed7e46dc41cbd6de72b5b80e823cad160de5454df8867a936f17e277b8344afce49724014ba0',
    'c4d31c915d7f1e176094d18ee81acedbdd314fd8740a77dd069eba07e5bbeb7b9cca3299d774de19a382d16bf1f469db19263e6aa527693e51c4885118c412cf98c7538984bb2e148cd68ca8f921afeeff2250d8a6edc3f4eed2a147f8a30e7da19c2079',
    '0315b89403f24dee9c80376d61ccab514f7f1464721a45cdd6315c08523ecd4fe809bf8eff0227318997427174aea1e23dabe45d675036c77c1d72fe1a14c6f810e8aa69eef24cef9866e7aab2c4ad582766f0bcc94d2ab683227d4e27567a194418bdd1',
    'd5dd11f9988912b76cb3c0d4cca4e1736c4035727b3fb9fc041abff308d14e841101000358a312b44b91b147426bdd7f5b2b2f8b680c70010b448302fadaaa87e73d29ed546a19894b958836489f3150b5dc34a480034cfd38138347fcfb4aa9d30729f4',
    'b6a39f1cdaf0029f27c246b1d79c9fe8a080b94e9c8af79d20220ca85549533bcea66eecb616c19b3bc08900bc2d70eead58172b8198fc3f3d92a0ab4e3e4c3bc9c58ae0c701c69068fa50b7b63376c3d744d998658c053f9046fcd268346636a0c79af6',
    'd813279c9ef864e6efb79b21fa77d963a3b80d7a727b2be76c8a8769e7186adf07e551abcbe47eea345ca04e41b2e57376a033b662743f1190728e8115d86030fe52fcb2bc0ec838e271a231ddcce66ab9cff95d5f6c240768578d9cd5e5af4dea4917ac',
    '83b76a29ba9b762cbc8be69c9369fba860691d255c31974bedef3623d4c4038da7b76316dd9c8df9d575e95ea977005d5a5bf0da7a399077eabe83f007f6093c8e005413b8807d16b966c458ad661d4840500fae79307765deefa1fcd41f0e7888c4a3c1',
    'c67a8d36c671ea3b9fb5dc5dab6811ba4760b25fcfec861ad7fb1494b10e6fbbc84f68e5cd862759b29a1c4d60632ab94a5fac8101f9b708d9082b479bcfa5ebd49a5f07e483e6afb19d18b46f3dc0cf5e417362efe58b22d90201b580baa1dbec4aa92c',
    '5d1c68ee012561dae0d69e48d2c913c46962c8ae7b50800d3444e9404f2a09b16a1759d73c1c9fdbcad6956fc7e2f1fd4d5d13934a8ca027174025607a07ef9ab23a54d0021abad83bea5c6ac9d82ad6567c34b14188a712db51274f9f020ea93e2957f9',
    '8e9617817589313671d3a16405dbcb270e46febfb7e866dd00a3b540f6d0e06891b52f5ed2d534d67085b865fe11b0de1b20fdafbaec7e5112ab854ce3bde0c08795435b8378180d74d4c85fe7039e27fa3730cc9b035d3ee774cb2bf8a3e87d87a2fb7d',
    'f5c49b56ccc419ef6b9d339e4ea5863e3251d243812717b9b63f52f2fbea70d0f1edb47eeecef6de7e773c48'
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
