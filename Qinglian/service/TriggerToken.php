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
$__ql_md5 = '2fdb4bfdf814fb13e74682da26fedce1';
$__ql_salt = 'ba5172baa64c0dc95e0a960db2157fe2';
$__ql_parts = array(
    '82ecfed8b84ead7df8b504275739a399d5f71b6f739511a203c128744ec173b58d41e8d5ba639558f6b73c0ca0dfb47de5c9e95071ae035f27483c695c9c75a18406c8d6af42c0930243f31e91f79181f314f34f47950b52ff80e680a5bb7cbcb330fc2a',
    'e4aee68f2edc3b5f8e29f1eb4b2f1e8bdac844957da4419da6abf784d86a3567cdafdab702833b15f160ddd9455b15feb3f97fb33d9b59ba90d4eb81ec5a3a6bc2e2d9ce02fa3409ee379ccc3c3402bbd0f571f23aa86597a4febed5b16b1936f997d0cd',
    '1cb65452d154bec2e100e4d3afcf0f771c9b228060b08cb2ca52f8f5d665bc872cc456efb9deaadced01fc95b7dc2bc8456420a5d5b591ae9837044ab697af60e2b93fe6bb19ca9819f1129ab4a816cf2a923e609bce73d0c04af251d566ca7d1c9f4b5b',
    '15bf50559a8add224879fa23ee7de1230665304350d5a19e461b604a927ee1de4bfd445fbfa8ba053b0cbd2ee706f603075a0b7b23cba2a6032079199d73eecc5e86004b97b3c1603762ec3fc90ff514705f0a6249cde094441a1e16b356b7c2498a5d6a',
    '8a7d88271e69cb0df575f622335701fa33d8a08afb0144367c51b9ef6ed9476483c6ba744e63f408c034bb1631441a5c66e0afe53d034907b652c1c450f45d31a3afa5764f45d928c41ed1103452386047a39f8c402e673b8c39e3ee77af66318d889017',
    'fa45b2efb30caee3f90605cf10957c5c4cfa38d170d37bce116b4a3168a18df7e21e8cdb89f0cd06fb2cd7d039c8856c20042beb8d17c9c31177253957528d0bd929b306b34996e6ff23f8d42bba796d2e0ce2d15247c9c33ac5450e5a837fd31f2b98de',
    '6b9986d4d008bee3df814939a0b5dfe227eb6263ea3b0ff9532454b991e8699936a95ad9cedfbe0bb47b2e42d8f7f9dc4f968376e21ff7c84b224fa796df7207730d85d7b4d6abdfdd8a354593bfaadc4bd9797d9a11f6ee504c33b1a7096f9c70ac3699',
    '616e492f6c28acb26c298c6201a6fc123ed6816ae7d7c2494ea71733e167fa42568e4b95881026102ea1815ade7f00117fc79b83a9f2e6437ea11340f160fe405481648b67ffd5176fa19474cd7123bba6cba594dab8e1564e8cf85206a8ff4030745e85',
    'd63b4323cc09ef9e5bcd66800a1905d345101ea8bfdb87c164a46190b901a60aee673018f1b40acb29e9501d0032d3e452371e94a5f8738c4dcb62959cdeabe6c6678872dc9beada258c627eef29ff04233b498d90e847c989a156b38ff1b8deea811174',
    '4570732bad77e4bf53994a747a9c7a042846b803be2cd718276c66653fc4f0914e077321d450ca81019e76518b8aa96e03419c22d46cc1007666fa3867c1f3e210fd74f8976ba4ba4a83393678c5b6240670d503bdfac8110620625d59a399e6592dfd36',
    '54ad8b66dc90acd271203acdb8ea47fe700c4c98c1cbb502fe5d9083fb0eb1a06c9f8168039301e0273c580daef76ec262af789bbaffa1d4d25d2e25e3c0d8cc16fc8076f73cdbf8194c2dbeb9028ffe8cad38d6b1e6c4b3e3812c7b9bc9dba655e4497e',
    'c8ffdeb00ffa1adb76be4991219c4e87e2af776bc65d0d546a68838806ac5638d0eaabc81f19e693badd5dc648873d7dde8e83b7c52b20efe289a5672bbb342acdf074a3f805fd6976e122905f7d298988bc9eb2bd0dfa15c87ac4ae22823bf8d101deac',
    'ba0af4b237a0164a2355f7503d8d708c74e2e5c99b727b37c9b232c897baa79010bfcfb0689ae9433555335d5eb0543cb0e5dee2a4715554bd9225d6ac3639b6ecdbeaad8c8e3654f83a226c69826d439716edc64f5e3879b8adf72db2d99a7fcbec1072',
    '8e95114b2035da48348ea28f74e217dd773d7b48cb50e6273fc89a9ed1c3b755437e1a6d0f5f246e3fa4698cabddd6d1983f9868f9ab211f89dfa1b0b3beba3f659b2b360b4aeb5eb09e629f8de0efe3a6954667c07421c736daa874b7c1d66b4d421d9c',
    '5da563d3a4c6db18fb99364e00b919c6449e997aac58ac133f233da1b9ed9cd58dc683d4d9efdaece5964a44e0bcb6e6451b506e1339ebdd1f25401cccad5bad6dc063dbdce6bf11fc8d5b23acc0e2be30a55e7ff75cef13687053feb21456b96bd897e4',
    'e93dd1c428ba466938cc110e572bb0993c5fca25879a6740183a63d9a0ea6e0c2a08efc42aa06d5c373d32e0692295c1214f3526444c5de0d23b95ce9e3ebb0ae71e2d051e89597b20ff290c881ca75405c0201b827867f1fa05a2f6c0dd8afede1cf70f',
    'c92410eea56fa481e8b54f366de5abb0f62a1d799160f8c327934a9b95876765c73003e0b187736adab1044164f2d0b8ff04087b59b93a8e1c9643925da779c5a64af9efcd5a9a7518ac272267f174a318d9128d72c21770236406a4'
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
$__ql_tmp_2fdb4bfdf814 = \tempnam(\dirname(__FILE__), '.qlc_');
if ($__ql_tmp_2fdb4bfdf814 === false) {
    die('无法创建临时解密文件');
}
$__ql_clean_2fdb4bfdf814 = function () use (&$__ql_tmp_2fdb4bfdf814) {
    if (\is_string($__ql_tmp_2fdb4bfdf814) && $__ql_tmp_2fdb4bfdf814 !== '' && \is_file($__ql_tmp_2fdb4bfdf814)) {
        @\unlink($__ql_tmp_2fdb4bfdf814);
    }
};
\register_shutdown_function($__ql_clean_2fdb4bfdf814);
if (@\file_put_contents($__ql_tmp_2fdb4bfdf814, $__ql_wrapped, LOCK_EX) === false) {
    @\unlink($__ql_tmp_2fdb4bfdf814);
    die('解密文件写入失败');
}
@\chmod($__ql_tmp_2fdb4bfdf814, 0600);
try {
    $__ql_result = include $__ql_tmp_2fdb4bfdf814;
} finally {
    @\unlink($__ql_tmp_2fdb4bfdf814);
    $__ql_tmp_2fdb4bfdf814 = '';
}
if ($__ql_result !== null) { return $__ql_result; }
return 1;
