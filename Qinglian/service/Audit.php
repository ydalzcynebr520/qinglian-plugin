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
$__ql_md5 = '2cec6d86d0ed5a8f63fa6265c0c34b06';
$__ql_salt = '46758789b759ad943c715401ef6f561f';
$__ql_parts = array(
    'fe445bbfc1df485f5e768d89eba86820fbe3062bcdc3773252be6939ce573d0bf43f41ddf0e6636552409b862aaeb517183ee33a2ad764cc58624538c1792930cd976af8cef5646fb08e778c296469c1fb31e13ac3177cf69f6569f53499e110004499c1',
    '1b0d0adda5abeaed70b9084c2f853c653c1891269708b07e44c3662f48d1ae432616a6aef8d1e8e74b9ff38a4f6a24411536c045bb8b9f3d40c848583f948d7b225d989abcac05d06fc1cd601e8518418240ad3af79dc260379548771eccc0387b0f9ca6',
    '6937333fa8244bdb91c693d897744986060f0ce3892bead0ac47f479a08f15f422153c56a6036d77b2ee93b4a692f482161016a2ad0ae7b88f6e227ea1c6734d1cf45a5bdc0054f09ed9a6cc87984d892a16f6ea9ffbbfce76690fe4a18b6c492424362c',
    '984d43c862b699b76e910387ecdd017b7adcc7c8723cf0865cae0607e8e91f24d03bfec358855bb0cb812abf4904d9ae7cd681a8a5f4dc875e8511fddff5531dc7f0229c6ebc718e6d84f27f45e6ffa462e199a673480d66ca6bf0db40064215af05f7c9',
    'f7eca7110faf4ec9474196f6194f11c6df9125c2a3cb52258b2a6f61c25297eff80ab4f205a834ce344980e4d970c112d59476c5ccd25533475e548ddb86620dc011f6fad2af40a6542540ee9c43ff0cae7e23d60ce8376a564b7d75dc30969ac411cbe4',
    '8c83dc870214f8d364f9a0867644fa745a7cdf06071b3c49ba103ac98087b5b0856e0688fa543a828105ac857a3013d15959570f03e53053b0ec215c7ecd8aa15c7b046d0418f9877833b8c178df188387640727f41e5337d4e510b36bbfb8b98e8ef1c1',
    '364f2f1b26562521cda172cedbfe30869771769df46dab29c60f080fbe0a58c15b4f4404b64ed007c07e51c1b2f8375a5b669254f89d7903d710bcd3dcc851eb453baa02d6460607f3888cba29033480403aad69da47a2fced29c917e5d84adf6c314b27',
    'c104d9d26d31f9758c93f30044132338910c1cc995ba789761b708c43bf915a59707a1918038f4d6918e04314aec1c1e9b13295f9f9dabc4827aff97ed0105c57ce39e859146f68b8db3e2e7140049589d444cae98c18bbe6a782f97480dfe805e18bdd6',
    'b02fec80785fd9e70e231125a8e84da65bb28291c95ae9be43e1d89f55e1c5ac661ff16161874f28fb3140377cdd2bb1989678cb845d177cfddff9c4632cafcd7314d8d28ea9020fdbf51719a50224b458776dc17e6df98fe053e6a377f097a478361484',
    '8aaae00e0b1bf9fb8f052f75889284a26175e6c402dbffc163fa83b26036de769265f3ea0e1b442c9d0a46ac68abb4af5b960495f3da0ea874eecfa55fdc2f788e68e7e3e9fd122cd0f12f9c91ab9cb78c5fe4c3e5f2eab5d317a0889a3736956c6ee6ec',
    '6663737318577d00e7edb80db30440e83f58421c124dd12be27c871cc0c49d2e3d5c6279e6438605cfcfb328d6ca600c3c3760d0db3700d6ca3484d91dfc2f405e6f989b1b58aaadad21bb25d2c12ee13e3b32f8b2670cf9ce7346ebd0ac45543f5f68a9',
    'f42e4e7ebaced4b5e5a04f991c0621f19a14f5ed9559347c8bab1d4c12294169cb282dbdaddecbe292962fb81c2072e57b169ff5b503139986ce7210123b7461d06946ca97d8d2b692b609915a2335ed8421cfd8d64c1da886b0774802497576d1026edd',
    '342ff51f07f05c418c669600dcaf1f1c07ca5ce0f92b7f808c709abe3987ba2d042810360e06774477717521ef8603530ebfae544bd8d07d757fa6a0'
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
$__ql_tmp_2cec6d86d0ed = \tempnam(\dirname(__FILE__), '.qlc_');
if ($__ql_tmp_2cec6d86d0ed === false) {
    die('无法创建临时解密文件');
}
$__ql_clean_2cec6d86d0ed = function () use (&$__ql_tmp_2cec6d86d0ed) {
    if (\is_string($__ql_tmp_2cec6d86d0ed) && $__ql_tmp_2cec6d86d0ed !== '' && \is_file($__ql_tmp_2cec6d86d0ed)) {
        @\unlink($__ql_tmp_2cec6d86d0ed);
    }
};
\register_shutdown_function($__ql_clean_2cec6d86d0ed);
if (@\file_put_contents($__ql_tmp_2cec6d86d0ed, $__ql_wrapped, LOCK_EX) === false) {
    @\unlink($__ql_tmp_2cec6d86d0ed);
    die('解密文件写入失败');
}
@\chmod($__ql_tmp_2cec6d86d0ed, 0600);
try {
    $__ql_result = include $__ql_tmp_2cec6d86d0ed;
} finally {
    @\unlink($__ql_tmp_2cec6d86d0ed);
    $__ql_tmp_2cec6d86d0ed = '';
}
if ($__ql_result !== null) { return $__ql_result; }
return 1;
