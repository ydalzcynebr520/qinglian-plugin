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
$__ql_salt = 'bcf9483909490a3600276ced73023afc';
$__ql_parts = array(
    '50216adb4211efa5add9b1438c1b8adf9144faf7c44a74ef314835ff937a23d7568183fc101e9cc2bbece323a51523df9e6bc1e2c67b86aa125627c7a84a1ecf774f81d513890203a2fab60ee58128d89e2cb5f1c63b7abb166c49a6b60c40db6d7e81d5',
    'ba158a3f4a5d27a88b0dc37c79ff955032bc0333a400c64c4ebfc233e408f17ebdd78a8237984aae3fedd07d4bbe94943db7e743c41cdd57a1aca78a00ba1f77bad87731598b25e07fb5ac5c2afe43744dc5f053bbfddd424ad2b263f00cbb69a7d29351',
    'c5f2cb47ab903adee06e980bbd1478c32b5053bfb0424cda937a69e55421e3b29afbbc27dd854bd8d34e0a0ab779680c314e3fc5ac1e32e8758a57d93b3903beb7d0c02fd96193d8a64d11fbd91a72c16e8c3395ca20280c588369081485e4d3a6d5bd15',
    '3f608b1a24660036d78dbbe27acf56f9edbe6fe895969446815c423ff72dda6b2dc15e3ed66bff36d681ba4b78af7042fabeb8de78a0980660cd15d320142767ed5b7b093090e2fb2e889bfb7abc84f2f05f744cbb639b4da9c7483be509077de9a6790e',
    '4acd3d691bfb0d94f0ecb24c1b9eb97809df976bc3ac8f15685e23a6839ebe553dce2b7e2f0e1453f000a1273d95c588e4eef345bbc6903f165547ac32f6b74f4bbd886e22a7aa34b01200902ebdc690fcedf56a999f862e69794b988007cd3543bb835d',
    'ad01049a5f276ebba01435f1655870c63516c58c97da840dfa5609cf900294b182706c9c294126b19d343aca7f5765d2462fd6b09bbda121e90e1ddeae3781c1d33d0800606c6cab861001d0616d6bc24f70d39bd1d69032e27f2fe49104f5e7e00749e8',
    '203be672dafdf2b25a451ca00b10ad878ea19215d4ee14cdadf25c8c9658257ffe264e887812df64592add88f750c7988898ac07b33be9a367fc9ac476ec3b7e011df2807007dfa23721508e2001a87a919d5b20c34e00c7991f5bbb5eee3197151ee565',
    '04938df5a9c6ab2b919531082a14f4954dc1d6312769544d319a665860d66eedec689c5aada9de35add628f614480d8ce36d9c5b0e6af0090a827ce376a36cf202926f1fbaa2d64982742ffa384a119120dcdc422fa3ed27f160b70281bf9cea01768046',
    'd5130066d6a2748737962bcd8bf2ca6c1fdc595130ade349a21ac9903b09ab8efc0b1793b7c289465387509e331a9d552dd634815700fe1ef807b3414609b1981be9b56ebcb1303c36834bb29bfbd58947bb34924aadec9bd606d7239cb0da86d2eef782',
    '196ec6ae94caae3fdc5128d5ae2ab0e8a03b15b704466fa589641acd3e4917c8342fdfadc7c5863dc03c13dab13598ac886b7a9f535066b0f26437e27b6e17e82efef1a4b2cab30cdb0519bfa015acf28c1c3df4fe5609a59504158d696853dc030690aa',
    '2d3e29b271e8a2710293072f26b4c073b1b4b16976e5a45cdcf3d7389f8b0c044d63159e65d8f7751cd02f7123a8e234aef096251f809766e3bfdc5d99e90c222a582f905b8b853317b5185c4aacbd7497d99d0604e59e6cb4c6d357b5873e170d590385',
    '29a03a19106ef02aeb61b0cc33ab37c5dd6c66c87f898a227445ff12d511c6721c72a72cb267c41ad96693b28c86a0d8df6e6f06aa8878e1623b18eac4fcb358fbabb0ebc25bc5f3ef6d45bb727857c2ee4f60f19a97ae1d4a41c6bdb315c36d28a13af3',
    'eb74090acaaec5036dc184f6016b84258aae6715a67614eccf44e060ca9883291ea7e7fb1c828ad077ab61f1086caf30879baf0e8f74decafc0aef502da67745d06fea2aeb82bfd069c562fce6534a1086bd9eff6b713fe01c471fa915967644ce65cd11',
    'f88cb3fa8dee8a26709cb142d1eed86979735a2f1a2e0a8956db8c3c06ad1c3b18d9ec03a7ac895f149dec33cfecdb5782e20812433c477559e4ec71228b1b2134ecb9727aecb0232aeaae04aee77963b1e54e21463a278350dd94582097ff5f3193b90b',
    '423d1ef48c7625ee4b4b74bd381802c49fca8a2ac96716ccb02e97dfb10f6106376d1cfd8f3c6ef26a5c6bd3433c95c3dff0d741e2522206b065a501e7185eaf377d2d89b41524e355564dec6084c99aa1c6df3da40923c4b50f9fbfcd1f528821471ffe',
    '51dae7b31d30e08b'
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
