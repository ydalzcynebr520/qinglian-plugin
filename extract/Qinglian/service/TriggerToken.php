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
$__ql_salt = 'f25330a58d0dbb4aa4ee02550693a263';
$__ql_parts = array(
    '6cda7cf39dcac721586ccf3f46293eb2a9fab86aed0fa86fa82eb15eb0d92862630f62f697e7ff34566ef71491cf315e99cc4a4df734aa9284d7b54bbaf4264e6a3842f582c6d2f7a29a4006a0e7145a8721604ae10fa29f5cef6f5243d32f6b5d1e7e11',
    'c92a086b8e8574479f396cccbf22b18e4056edd8da37c8b3c44320d7b258b340e02b3453a2da740de07040feb156bafb2967d6fe9a08d094f23c3cd28668bc4cef66372aa2a37b11ff2701ebc839adbe4a6bd8bf9d3becb9c6166986db599f11d4133e29',
    '7c5d154ac244599fcd0b85d0254978b4750aa96abe18556364247a1cb1e90e2bcc9b13e7aaee2db5c1068d9a1d3ec483acf1a7c3770d405fae457e27d11b194482620aeeac094d79a5f677952a326d9cc703c58ab9f61e7d663c7030b2eae0217c78fe43',
    '04afcd726e877227d2e7536e49ee680d648de7103ae727b96b9f8eae3227aec65aedd9784ba51500a192146340957f2d65b2dc2849f924812ea497fd3d2aa1d44f969d6c63be6e65adfc45726e9c7c3a12b7dd3123ff66b3699ef0f2130ff8da589ac04d',
    '5e821924b8e7745254e86d0051afd84b49e61aaf28859ed21cfa88e75de9cc4577b96777c8ed4b3b59a1442c539cef2900ce29c46287b7e316f980cc3fe4f21857b4fc71c5cb425b65af4a3252aae12d1d9119ad63aa799f2c129ee6689fe918597b3114',
    '80b7193c127d250917aeb022fac3fa791f7e56b5d02cb2b6225bb5143caee0fc58a0e310ec8146e81d84ae21cf9aff894b8081c7ede084bb22879a1c4b5de0085f931c4912b81d08218bcd2505a8fb884188ccb5f2f084bb49b5bae74e88eed099912f11',
    '0e2c0dfeee308b92b553cf20b3313146c7942f5bd94b74e0c72ffdbe2b5a02d6931cd1f7f0378bbada69ac27fb731740afed4e8ed12f8ca1df2da2a43061d9ccd6800ef9d23e5eaeb75cb324c03b8840aba23885a921890bdc479eb61d7708d70919bdb7',
    '83d6207e52f62ed797adb606a14dc51a2de6ee8f73cc5f4ee809707048d6816078b61e685efea4e95125dffe3e38c11970b718a69ded3b48f80f6c8398cd856272d9155a7d0d53f29425aed82d3adeb395db0a756eab4051e8268f8da31588628ecc0b38',
    'ac29bd3cf9851982fba42178fb2970ecd915c9a5355dde040b17e8b6db2959b99475ae37d4381c67c9901715f142660bbe32c9990f7edad9f238ebb3fe465495dc75064d09173c36c5e52576fe197aebef2e9e902a4e9efce612cf95ed19878dc0538f5b',
    '58f48dcf0d1e9bd742a9c7536ea12501a2c8613e599f4e064594b13625f676b673838dc574f9958910aedb765f97166b89cf055f73df381e147ecd0bfdf375c52d798adc3722dbd23b93d4116cb809218cde6c3e5a89512f64b8b52e03911fc144a9e3d2',
    'f4d44c5eed8019adbd159dd0525caebb0f7fc5bee3738ad1948f0e5cde92877c0ce63660128384fffb39ff10149107f7fd1c01bdd8176ea7e88fb04af63c3e70b6c5378e064c6ed70549cac35384e6bbf31ec100134e7be0b973b254be453d8af59d8e86',
    'd7ef49d1c3fd7fd8f02cb2c68009c57184072aba702f932d8dec552c66832330dffa40a9b31e9390344bb691a916b69b80262e666f59a212b505134bcb74e542de00f77ecc129c66f04779cbc2f0b26fa624538397ff78fcb3f6161282a9fef0e2f149c5',
    'ae1549b5d12ead9582c4806e9bf5253d8ed05fec80f6e11b6959ebc0a8ca24b564bc6eb3e234527890c4ac3f7cc8018d4ad358c377f527305d39d8be9b26d68f78e053aa06008d879dc7995287da1896412467df6cda26dd5866c625a1e935a697efad75',
    'f42faa887dc4616e96e6eb425ed095c09cc1d9246b772f1f50b82d7f9dd05e5abd0881aaaef2ab48a1cc143d45cb58ec7bbbbe049954d4277aef268da7b95b3cdb298481b2b7643852b62b7263d26dca91193003604bd4bf45ea1b99a3b63f70b3c47657',
    'b632eab9025e88c7d567bc35ed3d336aa4f75262bd4831f0f326cea41f6ff518e6590ab6f75789bbcb68c81f0d38944aa5c29b6602296eb61328ab19522fb2e0064feab1fa3e94bed27bd940c1444862d0fc2d97e64c6af0dc7db8032c86aff408470e06',
    '07559c15d288c8441b506372f7f465912b4f5d08f39dce3b92accc1e3d77e52ac870be15d0b2ef811cc144bcc9c960a9125fb2073847f8db58a93e093fab342c097680d4f4b7d362337b4b7028c36e4c16b083420e7bceee709f39411d4c11d83c74a6e2',
    '73569609b8ebfa25885c101e5cf526d7c237c27cfbee617ec000d3c5b71f30b65d428507cc034d4e7a583b4975e23d9fabf9777ef357a3d3bb05ba6cbfff4e967c187f08b0de0451b865d82a76e1d9c48ce46d88d84c6eadc4f77fba'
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
