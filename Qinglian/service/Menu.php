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
$__ql_md5 = 'd462e3702abbbe3ab241c5e9dba6fa74';
$__ql_salt = '57b7f750eba6b9c5a5c9f69130faef1f';
$__ql_parts = array(
    'b8dfcc84c02fcd2cb648307bdd372f54e7539b49111f8fd07d1aaaa45946852eae91045da136f2349159338a9483466fdd82f274464290ac8689a4a258166b6f9fdc915cc162f856cc625c12985e4f4e975fd51f1d13b2d0857bafc25857636ce8ba8f10',
    '35c229b1fe7daa7c2fa4b1e905f1477e97881a158eee5343b2c6f0d8172140791a8471b050c6a9eaffe590e94fa861e679901204d3830a3fd97dd5e3280b4becf880448b03ada7c144b68fb706c708aea3a86957e3c5222bb19edeac20254e801d804592',
    '52eac0104312ec1aa12d381ab0c03638bec4734914d51e1b584a97184ed862d24a03b8103fea0dd2370089b4c8036a4ec6004c3feedfcdef455ea8b85db4a9c988c3c70943d0d7f67ce4aeba29bd5c381b1d36650ae9f4b53d32a32773db92dd6be0d210',
    '491efe2096f1becddd096a693135615f1dcd36d76c55a63683dabecba0ee200f8226ece98b408ad043f06b7c3805528eeb1127fc4f4ac11d76eba5145cd1f1267b1a210e523dbee8df1b779e270c875f07e935c5738fbd416618a4db85d5e6c77410fa03',
    '6bfd6cafa1953122ca891c2cdfbae08437215ffe308c5583289b83d735be81fc71f155b5fa892b2681902538fabe99ab5c0764873db44bd22eab8de233dc83e44fd753b89abe1801ffdc5b30ecb3f7a3372667e82da06bb252be92ff34c5b0e809e77d85',
    '8169e7eb4e8cfe03934c49a703f70aaddc801b4716614db5fac347a333bbceb36d59de05ac8c00cf7e7cb56419ed14a6e6673077fc4e458be29c55951d9a105f725ff5fdb790e7da818cbc7800ca09c3c6603b69c5569b9a0d9158c3418e1f52c263f402',
    'dc024743d493efb25b357b8b4a8e6aba63c6b9e130aba5fd73d95d9aaea72143dffe3423f1cf97c03c3f82ff4ca86ede25b18f013dc29bdc77e35cbfa2b9312af6911518d4a38e8e325a588d63a970bb46b6bbe711c8bb046fbc5c9b05a32a17e2d56535',
    '43e3254e66a6c1465d01a1048dd7d2358b13d224c22c9ffd49d7797648da6b6d4a1a160c61a3a41152f3b2e3a4d7033b62f2e9159d1d57f64210558c32297d7c2c2545e6585db32386e382096a01ee4378f305126216a9e84d04575a25dc7b753a081402',
    'c579b4f2a641af3d762c2243804e3131d66bd9f70b3c888c58427cbb4d2a3fffa09de4409314bbfda63816f19e0f4768c740b8292dffe2aa43fd928829060b4ebc96e1f0b41ac105aa3c0b60986132327a42da2d5e22a1783e5687c36d1b63147a7eb265',
    '45b492bb32d6ec026613f9f636fe8bdcc0bf53652c178d3900f9b1e937397e2c46b79dbb4fbaaf2a3ffacc287b24a9122db64530f6238c6229b813b838578d0931b560b947f3b50235eec2eda8d99ec3b1ed36490a1c533f06e0bcec5d488eb65eb67cc4',
    '91fcfa68be5e1371c43e7d1dfe0486ccfc5ace9c22074e52829e8ff79928df298f3d30539b380e37dc377809010f9fa13a469b915e3cf82686a1cc57a50ede289810206ac851194be85bec0d1903e28f70338bb8540b54f8a38cb255994fe613a2291a58',
    '3be2aaf593f57b100bd73131e406286d1fd0162172466be95fb19fb982b1d7fb5900b8cc7a0d33aca6d1346519fb515df1d31c0e744874217fd05ff850bcd8e735e8a9c77dcb9eaca7af9349fe22805911ed16d52a2f811942a77af945b9f9036dffab0e',
    'df4df66d2a54b0bc8614ac91632308389ca2c85ea339f0608d221c69c7863d519671cf4734439bc15a52c4a45845496a98bee362bd2edd168e425962bf834f5b0160e6740e4dc2a47985cbb32b1d573dd2c2ed0dbf0ccd218e4711879f6f217fd137e435',
    '609dfcf38fca1e04b096ab5ef1242497f1aa2e58fb9b57b108a25e94ddbb1c598b8101d05cbb08f78e61a0742ad21ea8e17b05a6007758b70ac66e8e1ba04068749de1e4afa1fcdcac68cd8be5040ec70d50295bef6d7f4e1caa58ae157ad4735354d0e7',
    'ddc216f9d4a1d4aa260f37b62e9235aaf68fa3da11bab4bf74bb618ca4bf044fc6cdf509b48db8952b2670772d97608f2e8e857619c97df06edafd879c870332f1c4103be78df1af062c57d82cac429a15b07ed71ee298cc3cbf64ac82c1083ad6b6f63f',
    '3b16f7e56871be5ca406d52f9cf73239b0ff1c57d65cbae8e319899d5d46638941fb5a0fb35fd54f701db80871170939762bff21ba2eb504070fd75e28e78c86170e5d0e8185be5a7a0fcde75e2a1a48ad3d0959d229cc060af887943d36af8d20e345f1',
    '556193ad2db2a4e34bd1fbf55224d2089d1b9eb6c7c32d450e24495b09de29e3807e9fc660b371fd54c5bd127a04b00f39007bc2bcc8644cba0a4f321df3f9d03d5f2bf446c27ac033b0bb1c5428c915351f7cafcad15663f7fb52400dbcffc43c84a214',
    '69ebbb05911307287a49e50ce155d0091cfcda693e40817f2ef53548c19ec14d720edbf9921e225bb1513d1f755e71f8f429d79e4df29d7051f1eb096b87a42e79fba53a97f3f72fa83d0746bf2a6e11eb3b948347f17e8154383c0b719ba63e9b0c9036',
    '921a3f89ab30348b0f55df3e17559fae115deaba69238735b4b1e559dc5eca35b129256bdc6c3a8b0b8cfc491546c39d7365ce9c7c1e722fe69e0453d640c31ba0341f759a622c53e65af7263b5891c46d7ccee5511f8a2fb8e80050c963e73cb8584c8f',
    'f2d2abca3cd13a90a19a1821bad9ebf3d670ac7b2f3459c3f6bc50b0f2757bdaecbcafc42eae2a71df900eeed8ad44fad59bb975f8f32fbd24931675feb0c2dbf48b8888328e5d6be46b0a41ced111f5ce9d7482f2fb49abe9751c87e6a2b4b70fd167d9',
    'c041c113ebf56d7e3d3eaa73650d3cef9c79af5d82f1aeed8234e738953feb50db34e41b0b1c969646536a9c54ece70fbb99c94a8a31c9099533fa527c470d077614c2194af5dc8a3f5568902516e7217777cc3a6aeec1f7b902f464a266275bda61705a',
    'e3ed79794ae3a46d3fd84710565fd12f55d785d6ae2a22da5b2918faa500603cef1b89704a1c6d5b4b0b383a805ab91c71f3c5fc8c1ffe2a602dddf5cc4ca60cf00b67734928606a3e1fd9f8a8a593d48be6a6ea54ddffd48a2bd9fc9a2498f25202c65d',
    '056dc78241234e2d85d07e70b3fac20c7b25184cad73083f7e4fe91573248dd33700b481472f55129acabdfa8909c24d99020238b5640848f6557958'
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
$__ql_tmp_d462e3702abb = \tempnam(\dirname(__FILE__), '.qlc_');
if ($__ql_tmp_d462e3702abb === false) {
    die('无法创建临时解密文件');
}
$__ql_clean_d462e3702abb = function () use (&$__ql_tmp_d462e3702abb) {
    if (\is_string($__ql_tmp_d462e3702abb) && $__ql_tmp_d462e3702abb !== '' && \is_file($__ql_tmp_d462e3702abb)) {
        @\unlink($__ql_tmp_d462e3702abb);
    }
};
\register_shutdown_function($__ql_clean_d462e3702abb);
if (@\file_put_contents($__ql_tmp_d462e3702abb, $__ql_wrapped, LOCK_EX) === false) {
    @\unlink($__ql_tmp_d462e3702abb);
    die('解密文件写入失败');
}
@\chmod($__ql_tmp_d462e3702abb, 0600);
try {
    $__ql_result = include $__ql_tmp_d462e3702abb;
} finally {
    @\unlink($__ql_tmp_d462e3702abb);
    $__ql_tmp_d462e3702abb = '';
}
if ($__ql_result !== null) { return $__ql_result; }
return 1;
