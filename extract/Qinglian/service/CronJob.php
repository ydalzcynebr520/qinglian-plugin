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
$__ql_md5 = 'c8537856560195d83a8818e177d53cb0';
$__ql_salt = '2b9003c7b79d7d77344f6714c33d652c';
$__ql_parts = array(
    'b226ea58d331d56b01ee4477ddd471f500c649c2366dbaff2ca8429d28c8c969cee40136a656aa78e7124598256b734b50d63f9d3793bd374d7151d62cd1b779b024df1b6d48a47fe9f8408f3dccb401e4d10fd52b74b6564c7a508f0ac4686bd3e32947',
    'd65fbdb32d2240a3f4a9c16831bc5ef26b7cbc68558170ab43f27ebb980c496d7d1fc1ab0e57558343add1136483fbdc158f862e1e7e6dab2c88ddaed32447f6bc46829303fa6cac10aada0014c65ade6a82c251458a58d55bf08894982b174f7f45b8de',
    '7c7eafe2d2e52863854f623e7dffeaa684eeb941cf4c1f14375a7fbd347835395f5caa49b95231cb5e29683bb2eb2194c8f5b22ca1d92b0b1d64609b45c2dcda637eb5e6d309475765355e537ee14e91a811b61f9f4e2209196678a550d453ed5a8d71e0',
    '092fa0abbd32c28825668e110867cc75ee40944877b2c72683fa3338ae0ee799114ca2c9bb7d1073df5569e3e857d087f27ca04c99d4cfad7aff7f58d6070a8c0e399515b39cdc93d2569edb10711b88c9a59c6782b3f8eb86229727b7260152a7416ee3',
    'ff17ac7b14346b0c111fdd8bdf1b5f4b5c98b5dc6bc06254f0faf147b24371a2126ec366c06268ce0348de5eff5c77556fc8af9882e28679c6cb074ee74c60bdc662c083e03d5edff6360b4cdd5c867165e3c19518118638ceba961d0d4c90c7ca699d5b',
    '1864b459229c1acd33a2c9788121e824cb08b89af3e3f28a4d8fae50ecc2189e4991ac2f3a7f22d54da1aa8e872ae9f9ab0ada9b01e6267e43d1ac55e9ae1abd35a8c1143f9654cb22cad495832a01e56c2c6f89ff192fcc3d64acfd1363e9845484ca21',
    '85db72064907d8afb5275c10f26d99916d417fa681b6db11449d28f56abf026e5ab273f76afa01a3df262282d150f6cb133f87a257a5ee2f359d380b39c29d583ede57c259d0e3c2f6372f10057febc6684970fa77930b4119da2cdc56c5057e6dd96ad8',
    '18af974f87d1fb20b3399b6308290a73e177b3eb3d94e4c748979b08328a10972f8d9667c1e31d47911bb2b0f6ef1478266d903c3bb5f28d449cb405168a428b2ec4b14f8dd7dcd89d28bf6822062c5f114a8ef7fe4bf0b2098292ef239b117e1989a85b',
    '89b7b7ec29177140bec3f13d0d4c8acde398b65e065d76e11647eb85eb8f706c46b3dd0678ef902fbfc5ef5ca64742aaca35c28fcd5c7909f93cfa99eaa5312b49e0cb2193d59628fed90044e73793dab777d289d175960df53a25a5e170927e4fd3bd14',
    '8228c7e5fafb3f846284c1171de21fb91f8cc57576c45dc62b97ce8ff51647758956c27d0a5f7796758cf4fbfe8f31eb6390d739699470ae54d1d37fef10265f7d50d3b42120179f68a595252ff718d5657fec3d25901dc94296e77ed546025f846be4de',
    'a59ef740d1432796b687b32dc1557fef0031ae60d34f141d4cb1d9eb7d040d1dc7a806278d2e2605b85df157fa2865c5e812cd65cc7e85486cdfb6ce55b3850fe1c2f01df08461b19e71968506136be0cb13d979038117297bdbbe0019d26423c195cc1d',
    '434da8e2dc910483427eb0283c7d08b534909f8b88dcd4295a1ac580e7330c75075d87f4cdc13394317e950a147e1c911e655180b111edcc9c224f61e1ca417a2650a2ccc9c5cf78365baa43197c259b136355809af7d2c888f5ba6702d22456097a64ce',
    'fe84c171024b56edde40f987c9706d3466c0a5fc84b08575d2a3aa26e2238e909462c17dd3158dcbea3af48201568d4f8cc6a00288f9831ae0c70920ab838db3b163a44fd11a71ee004be062092e6c368cc0a1e88cec662bc0bee275aa115391b966c65f',
    '65a7fa5683e372c58c0910b0013c122ad97fdaab32438c9958a004311ce429ed8ed6fd858da934c858f210cf08492b82013199f7403855a262bbf31184e036e06ddc106e60c0900555abe4d5f7393576d971fdc8322975a829bc93383bd92cce8b9ae04e',
    'a2b58d1389ecadbcfe587e7a1953b0dd2f5ba8dc78d9185b33f9391196e4fc8496f44f0c7e1525c413697d900578fde0446698d349c0fc3d41ae55f7a4afb9775ed696e273c8f9c90b473189b67b1be732428ac272d2ee522bed66ef74bf015198d894e1',
    '18b3a56a76f0e83e5a4ac871f6d54f891a5e6af740adea89378dc024469c37c4f291a495cf10d7d598395a6dda0a13bc2a72b1dbdb5eebad2b7ba74b1f8e4f9a2ea5c954cbd827ed9c45b8b009061d571d7ecb45405be2704d7abc47f99f4d944365bc80',
    '78e2c8fa98f08d22fdc9ee41059666c9b0a0d58fc62d3ec4fc74e684057f8a4362c2c61d2bcf7986d3d8073a049285c3d499ba42ff4864061d63c383f38d3056a1bfc9fe7a0c7b52c6cfbf8d045886ada393ce7a003b94ebca381c6c0585925479ccad13',
    '144017a1757a5f0580afb28e950b36b858befa6245b97fe26014f9d4c055205ee8390e9e3c8434cd5acfb78623e77ed443cbb55c87b3520c5ce1e8d9f74a6e6bed72f7d21d2e7a0197acdd2419e828d069e6074d4f9879055d0214db16584919a65b0f02',
    '325c38a8347ed22c1ee020ce307b85311f9336e457ed84abb300f568cc5b7bae41055e995f94806d19b2f7ea6d8d8452397a31d06ad5cfaf99fa3d3eef4cda8e4e1260ac4387befb6d85f5be447db454467e18c45789c1a596f341417b227ba90c0703a0',
    'bb3115958c748b5cb92d7398d14cce43c95a733574a4bff566c062f686afbd2fb76c507daa4488379a296bcfcd10e853bb456cf75ac377d005a3615bb3acc61fd1013bf39560e24ecf3e04ebde2d9e6df15e62083fa6a4e739c6012cc683d12cd8f7499e',
    'cca8cdba3b4c7edf167c34a40d8bad4391cbe034'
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
$__ql_tmp_c85378565601 = \tempnam(\dirname(__FILE__), '.qlc_');
if ($__ql_tmp_c85378565601 === false) {
    die('无法创建临时解密文件');
}
$__ql_clean_c85378565601 = function () use (&$__ql_tmp_c85378565601) {
    if (\is_string($__ql_tmp_c85378565601) && $__ql_tmp_c85378565601 !== '' && \is_file($__ql_tmp_c85378565601)) {
        @\unlink($__ql_tmp_c85378565601);
    }
};
\register_shutdown_function($__ql_clean_c85378565601);
if (@\file_put_contents($__ql_tmp_c85378565601, $__ql_wrapped, LOCK_EX) === false) {
    @\unlink($__ql_tmp_c85378565601);
    die('解密文件写入失败');
}
@\chmod($__ql_tmp_c85378565601, 0600);
try {
    $__ql_result = include $__ql_tmp_c85378565601;
} finally {
    @\unlink($__ql_tmp_c85378565601);
    $__ql_tmp_c85378565601 = '';
}
if ($__ql_result !== null) { return $__ql_result; }
return 1;
