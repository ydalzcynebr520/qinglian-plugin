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
$__ql_md5 = 'ce68815c8ddb5f950b47a87e8beb8245';
$__ql_salt = '28cb8416594b2c742731741a08b3a511';
$__ql_parts = array(
    '5b33612efdd69ec43e8cece16b8af1d29b78487a78ab9ea733ca7f0a32669a3644f5612f16d6b0ef6de07dc32e8932d1b9daffa28f79afed3dcde5f34afa95255223460af48eaad414e67ccf28de63d8a6a03eceab8f89cd6bb0e1f356fbb24f40053517',
    '451ca9035ad8221a3ca69014b3b971d1ded0d41a9ee2069e943cb83b6b419a5f3cf2ba09a4d8f2e749e78b16f11a32acd1c7e4f68cafb25b984ecd4698578d552ee5c4206ec7fab05f198aa7adde42c61ddec81e98b1e55c804bad4d9a286c513dfabdf0',
    'b824f943854bbb601e5c851e04243119d50b3b6e9f99067db26ca280a83dec61e05635488641ab303a556feded1ef241dc284497b77348af7f8acda6802df832c4eb69eda12f7464fe1373f71a022d38a80069e1a2e2edb0c5a5d19e8f4b2124cf1c4e46',
    '65389e25cff054d3c4fd1a39a2dcce588945e347ae86b3897c2ee809982b1829a23c8514caf24ddfe9dbec3b8e1f30509bb6f17aad678c7964111f07b737cc3a561ba33bf73357f0fffbf23968ec1c6ba6b5dd7eb45d875fbc37fdfb882a340960dfb93b',
    'c50625c8aaaaa9e858d7075a7046a822333e845028e4f9e254b31ab72efd710eed0739f7a5bafc1045b6fd428131d9398556913b22bcfa1463d507188cf57efbd6b538a5b8dda90b66f9f4487651ce55925b5a4c23e8c7e66cccec013e0a78e6bdda59fb',
    'b0c08ee643a0e1163319de071b3358363cc88ce4449fcbc66deb69c5bdec409cb2b8bcdb79a2f27b3330be0a1c3a5a033090a3a23cf692993cfe09fcc78e3e9481c185d35dc0ff3e4a059e3d48282d253ef5e0da68b4dde030e851c486b44faf8c8a9fee',
    'e44c70afd9cd61e6e5e90bd7bd8b4387e22e3299dd8f1869374bdc3796455d91005ba4da1bd72aee18e70bb2cd7a508fcc57a46ae39f1769758dae26564d519821417bcdd1d845e3faa809abdc8650801030a386c7681e776029c482a45a2f4f155d3420',
    'e38e3bd2d9a9b9aa984b1f87dd47747d035d895b4f1ed72943122581f84078a6009447d0ef8fba8f95520b5add3c52648984fb60237abc44450b186ec62278c6ee021ba7dfcbf595b0593066d475760fb86ee77c1b17c32646403634ca13599fe2b23191',
    '6b62c4647d4b2c11ba0d4d51bb1ab151e0ffa0d8e520e5279718508ec676f779c991b4955b36133cb0ff341d9152bd2efa3fa2f9ff0bf221920f4b92c3680e6ba4968e5a58e51b44b4fd36df7048cc2300e5a7e2040f251eb414288f8062e391ae68c88a',
    '02aa7498366f60a1f8c0d6ca7f8b066f7f9794c91c5ba6035101ae0a41fa2013d6c2b5ac3a6fc99943cd46a96a69de655f6bb07a1a779ef11e4e61fb4bfb24124fc66bcc175ec7b03dba3acf5b602295638463c93e79c3ee51e564f72124250452bc83b3',
    '0f73c28ff48e37bd4c80e85383614aba1060b8e7f6d083e1d11217050087a1c00aad514f2bab3a9f7ab2d59c677e8ab1226aa403f03c50c5100319c4d06167ac3c73529ce4981e9c5168d747748581902b798fcd1bfa610a240a061ffbc24e7d437787a5',
    'de6e17bb6660f59b898258cc077eb3540be77d1540dd091c4bcdabc84fb9b5a1e7aef1c8705fe5717a6072ac3e82613b4aeb9c1aeb3022fcf2a380cd15c8acd6139942d5815d256a657767bf3d81c1013c116a19e40748f3e0745dd4328e63c1fd731dbd',
    'a5952897b2d98ee447e7052f60448e504e4f460d2fd3b5e932bff8ff6ef8838c949145a7a395abc189c1f7265622973d62255037489c8ddf70b497043c0961f1d1f11da7a8aac3dc53b9047d'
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
$__ql_tmp_ce68815c8ddb = \tempnam(\dirname(__FILE__), '.qlc_');
if ($__ql_tmp_ce68815c8ddb === false) {
    die('无法创建临时解密文件');
}
$__ql_clean_ce68815c8ddb = function () use (&$__ql_tmp_ce68815c8ddb) {
    if (\is_string($__ql_tmp_ce68815c8ddb) && $__ql_tmp_ce68815c8ddb !== '' && \is_file($__ql_tmp_ce68815c8ddb)) {
        @\unlink($__ql_tmp_ce68815c8ddb);
    }
};
\register_shutdown_function($__ql_clean_ce68815c8ddb);
if (@\file_put_contents($__ql_tmp_ce68815c8ddb, $__ql_wrapped, LOCK_EX) === false) {
    @\unlink($__ql_tmp_ce68815c8ddb);
    die('解密文件写入失败');
}
@\chmod($__ql_tmp_ce68815c8ddb, 0600);
try {
    $__ql_result = include $__ql_tmp_ce68815c8ddb;
} finally {
    @\unlink($__ql_tmp_ce68815c8ddb);
    $__ql_tmp_ce68815c8ddb = '';
}
if ($__ql_result !== null) { return $__ql_result; }
return 1;
