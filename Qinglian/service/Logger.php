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
$__ql_md5 = '663aec550d53e033bdbb08d0b4bd00ba';
$__ql_salt = 'a08dce8a656275022341f5e1bd0dc3fd';
$__ql_parts = array(
    'bbb01eebc834931b486fdaf7c9c5ed3c6275c1837b6db5ccef55225bf4192016add047ec9a4b002c3e5ac8d7b0cb943c4d1afa56793cc7c9cc4b3013ff691d0e8cfe45e5995c9e6d174ccdeaf0cf8f3b4d7dfe85797cbb98d8210e32d16f431a96cf45e5',
    '34002eadd7b7907c767f60dba6ae4ad4e9e7425466cdbdb86520c5f24b79a56e33ba2e18aafa6572429f53da1cef4b10eeec262486b1a6ab320ba8cb574bd36734bd53bbcce98a84824737fbfdaf9cf01e1e313481d0a6be69f5b5a2477df77931bf37db',
    '4084f003bedecd3d331ff37f9273b9a0e55d142b07614f1ba8eb2dd5de34bf1c2f5dd7e308dbbc3b807fc17e884ea9efef6328210b7d31299edb23e9c11c9f505226dbdb0c0ff43b557cba8f266db3a2b0213451ed832b4dc3f22df89e70c83d2383d6f1',
    '240af67b519545caa2b4fc03405c8b65445f6ea7004560360b77e6c98cc333173217e35fa79c46caa3c0f92a327c719e175fb59d1d4f5cf6d6a2f165a3be0e1bf20d06ac5dbf1b875bb9dcda406f5d6e41be718bd2f4573d23ace4cd5a672e41f63408af',
    'fbfe88dde6ce4e7132b7b7a07effbcb73490e35b39cf33abe3fc7a6268544bb810fd620ae2bb533232b3c8c35cf8c8c7397da73541b134d1b1036e60356c52eefa0e3ddaefe26951729de9dc8be0c7cf217ec15a23bc2aa4dedf72746b593cd8120c4ae9',
    '7c60c3bb99545307f171383290e724d6bf39a11e0c78e9d1c5e4982e5d51c92d5731abb9ef361b0df4513b0996e829c2d004b23a0813ccfdd6bc843f7f68dc5d0664c7dd9a1f5517eb6d040f8cde27d2c543b70d4e7ce5eeddc9b2014453b07b095a8ac5',
    '5ef00f066b1ceff16fb6e8b095f391150943b7c19f8081ecdc21b50847fd6662c01927eccd2fe22370d92998713363060bee95cbc0b16c063a4bbf5027297c5bbb1203f4d52ae2e192d2147eaae684e40647c674b0a095ea48f0b6572f27727ad7111011',
    '29b68cb600355f3b177a159eb57a5d49323347907aba0dd164c3253926618f9141c99d99045a922523b90c6087a624501817017edbb92995dbdb3b063090918e2baf72600f519a590897136ca3a4384d5b2a415f627434b3a4bdf8df437461962cd38185',
    '7064cc7650c55019a4f4828970804fc9ee0b84c5e1ec242c60a5b0ec8eacaacd517cd3832da525dcc8e1757a48683cf8e00569150ad93d3f3abcc6b563acb4d7329af15e32d694a6a1e56266608544ac16ec690617ec2b7a9cb9a2d72d0ddbc57b7db392',
    '935baa20015cd59bd9dfaf365d7beb6c6f5cd494ca3b4811de07190ca5f853d8ae1a83235263dd99f5f284396264c328572cbb7c8d1d51049507342390bf53f8b42b8d3a275cd8c8debb7e1c7344e766437b7cd7c02b2e11f267164c82d917ec8923ec34',
    'a0e0525e3c3e2d92d1c24ca3f1db015077c17ec50986a79d07428b4825b66892c0bd6e72484e5896ef8164ddf4e723176885998940e394a7f86ea06d23d468b4a7c6543c561d0ad0c4e473f07de3fc57518c92aa5b869dad4f778f472f9a1a8180c75849',
    'f60ac73c3d9d15969ea0efe9f5406a59f4896787d61a4612fa6adba86a7f2fce07281a498398f9a6b09bd4d3ce51814cf28f6e45c3173cd1ec58b4603f961a2c28fd118a73ac008f9a9406dab8634a5e03ae5d32b308622dc46e224b507b2a11fbf7c752',
    'bcc52ea6a18504e42f4c4f5a228c8364f51f9b25204bf87e629e47140742f086515610774fb1cbef355e72651b8bb071202a731e19513a6079b818242834fc629fbe45c6c0b1feef235871583db44d51210c62eff554db4a999d08cd4044fd63a19422a5',
    'c5b9f4174f819b8205bdb081283d9c59ffa0f69dad886f3d5151f99db3de65c7e5ac2b2665bf9cc341bced742a3b9767f8b5647cc0da32514e3a5990efbc66a58999fa4f347f757f4b87abc34338bd5327d232abc1dc523f534f3179f1e84ae3dcf2fa2e',
    '04483158f315262fb0fa28adc245a6321274f10604f1992f837fdc538660a0e5f1183351f05f6d3391ed37e3b921f135524eacedef048d258314ce6d10579f8cf1082245cb762722ae0711fcda59ad0c0c18c4f1a9bf8c67865ed4331a5093abe7523052',
    'be39e4f276a12c7b'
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
$__ql_tmp_663aec550d53 = \tempnam(\dirname(__FILE__), '.qlc_');
if ($__ql_tmp_663aec550d53 === false) {
    die('无法创建临时解密文件');
}
$__ql_clean_663aec550d53 = function () use (&$__ql_tmp_663aec550d53) {
    if (\is_string($__ql_tmp_663aec550d53) && $__ql_tmp_663aec550d53 !== '' && \is_file($__ql_tmp_663aec550d53)) {
        @\unlink($__ql_tmp_663aec550d53);
    }
};
\register_shutdown_function($__ql_clean_663aec550d53);
if (@\file_put_contents($__ql_tmp_663aec550d53, $__ql_wrapped, LOCK_EX) === false) {
    @\unlink($__ql_tmp_663aec550d53);
    die('解密文件写入失败');
}
@\chmod($__ql_tmp_663aec550d53, 0600);
try {
    $__ql_result = include $__ql_tmp_663aec550d53;
} finally {
    @\unlink($__ql_tmp_663aec550d53);
    $__ql_tmp_663aec550d53 = '';
}
if ($__ql_result !== null) { return $__ql_result; }
return 1;
