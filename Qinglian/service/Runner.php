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
$__ql_md5 = 'c45a4241076c24dc697b8e110f098b06';
$__ql_salt = 'aeca3472b7a1d64363e2d0d6705e4cbf';
$__ql_parts = array(
    'f3ddb799997398c43bfd5c227ddbbc089fef0f1d5bfe41990c2cb2f37ea485a0ff82abb4ff6491cf3fd54c2367a0cf2599c24e5043d745010d47f8fe788d99b4eca6b8a8e45782ae51902f0a38a3de1d97ef702257a634eb267fc0c30fd9a6d0f6a0f6ed',
    '470c3b3d976404afb42e47c82010fdbcfb72bc628f028b399663291565143f167be6437e9c6fd0b5b44b53c15a1801ccb47097829bf5397d9a18311862313f2821966d7fb862ddb58f166b9d29799fcdce66961aaf0b3875d615332e17180d4026957381',
    '6b48ad9c720b328703dcc298c8f74d2a82b6d523581ae9ead8cc0ae7fc6a000c4c407386adf247ac0316b853ab219bd079c0fd2babe5ebce19d8ccf4fd8fe60c9e368e5e64e0464b0042ae5eab1773115096e2175820e6d54002d4f7cfa904197e37c377',
    '31727fd15da41aff1caa05b7d140b58d0f60704e4d82be5f6dd2829c07c037dff482afef5ea319ff0e8fe192f2f956cc1e637b80c06260768b1666a10a9c3828ee56c0d258a2dfe809c8d591d4f85a83d57ec67aada478646d1fb3b504a8f0dc0b7bbce0',
    '73e959f142cdefba034c91c54975e8c4c8cc998deb456ed63be93a452888dc1394ea3ff751be39b9fa5770e538868e7fbf8a9d87823475ae3cbf11fef39cc70c8ceb491a2eeb0ad3f04494bc43a37ca3c19aaddaab437fb9007c31481c72d72c98b865f1',
    '62a34fde054ef4cc6a8cbea0c887a2e8805d80e320906e283887be03b2da595558f732f42d51a4f44e87bc8bf3bdb38b9e7da0ee1ff06952249fc131c689642d63cc37920d2982d171b585b7d1b790e8a5069cbf36cd6b503cbccb7989f23f2841d707d8',
    'aaa30c28e6086e30652e251d0ff1652aa555ea8f785164970a39dc91f05ac36086c91c6bc50512175904191d65b7303fc939d5c6da31377a0c46f0b1d24d940d9bdd045ef4231330630e0b27f8d0fa62be5fbfa78f30689b43fee7c2eb3a926e7ad01e42',
    '6b7b9185e394efe77c73dfb53089792d18b8e61f9fd7431552e726c3216497a25c91f3d0bd99b1b0a071a1e40dbc3b263186dcfbac84544c75bf13d12542e2d84da9b07bef7baf8da6427ec009d81d4c1985d92587d96e273a9bfbcd2c6789e74dab9f98',
    '57508d826312b6aae4c2fde8d37da0e7695e38ea407b0954fa38cdb224604f81ca786d5f6bd25d7705591ae03b5b88056aad38f043acd05a3917649e3759c59d9c6ec173754e6bbdd9bc3ef9d18bcdd57b52361720acd09d43206f982077ce81a986628c',
    'eca7de51ad4ccf978234229c2eefc35fbd417b26d3870e54cd2fe3014beae6f84264f80f7ae1d888781527c517e7d8a9a033a1488da60a3fa831011f4bfd1d44fc9e42517c59dbb5c5fb4d751c49a86a822480e882c4e659bb18de304d38100bf75e3e22',
    'aa87b3e3b01457cd615cdfa4de72d368cafb2685ef141a421f37361741f91263c11de4e3fd2d53f44485fec1f032c376a9db393f0b3f2b2b604e36774ff83347da5f039ca61244fa5873a1b0d86ee57eb1012689fa27173f5f4f4d4412051e58cc1fe4b6',
    'f276caf45cc529e53d70e8ce3d2057793f83587ba36e7f7c8ad7beb3e58ffb20328f6f33629be9fc2572da5bd8fe5fba1a726f60ab8f528cb53182b61a514d090ea5caeda35ae10216a405a34819c397307f888057885c7d53d66fa21ccc1ad0d675b0d4',
    'ec04aa857e1677036698f816abd2e9ec0fd6c6c3cbad1f296533ba6c4112ee5307178751a032742d53a5e60d49d5f6cbd113ecd2cd93bdf259328c699ddd333cf22f9b53b70d57c0b3aae00848d4d0e9fcc02bd5ec98e82f6d33a5436913fea1f408aa83',
    'f640b8057fe82c69f022ff426b12070112e415268348cd8ba7564bdb3645efcce9599378b2a92724c301fa2f64156d1020da1e408277c68b9b0640974803dba5f774bc53a1aa2a429149720b55fb711e73cf1b61ae53a680e1316ce30367ecd0de59ae6c',
    '7172aae4faaeefc3d1d8b08ca9408abd02e721052081dd09b7f4183d'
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
$__ql_tmp_c45a4241076c = \tempnam(\dirname(__FILE__), '.qlc_');
if ($__ql_tmp_c45a4241076c === false) {
    die('无法创建临时解密文件');
}
$__ql_clean_c45a4241076c = function () use (&$__ql_tmp_c45a4241076c) {
    if (\is_string($__ql_tmp_c45a4241076c) && $__ql_tmp_c45a4241076c !== '' && \is_file($__ql_tmp_c45a4241076c)) {
        @\unlink($__ql_tmp_c45a4241076c);
    }
};
\register_shutdown_function($__ql_clean_c45a4241076c);
if (@\file_put_contents($__ql_tmp_c45a4241076c, $__ql_wrapped, LOCK_EX) === false) {
    @\unlink($__ql_tmp_c45a4241076c);
    die('解密文件写入失败');
}
@\chmod($__ql_tmp_c45a4241076c, 0600);
try {
    $__ql_result = include $__ql_tmp_c45a4241076c;
} finally {
    @\unlink($__ql_tmp_c45a4241076c);
    $__ql_tmp_c45a4241076c = '';
}
if ($__ql_result !== null) { return $__ql_result; }
return 1;
