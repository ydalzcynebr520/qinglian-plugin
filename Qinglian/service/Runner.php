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
$__ql_salt = '5e91457df8d4f761857bab95e80f5157';
$__ql_parts = array(
    'b6e12e2215010ee1955feec9539cace80a484a5e6298dd10ccf77b3b7826e7e8ba8632077bee17d29977fec851dfdfc5046d0b0b7ac1a968cd9c41367e0ff3ccb1a2311368dd1cb3e72a9df11ee4cefd02482d696ed0d872e6a4790b0953c4b8b39c6f5e',
    'cb7ec13a2dfe4e529a6f376893b5c2f5e41c58d94f37c4f190dd877d2a10b8cbf764b97932d1825c9a8a6361e5adbe05ab167bf95b44f2c5949a4f801d2db8b99d14077c0e00735cb5575b7d96d4e49405407aa16f2eefadd09b4d665c1ca691aa130976',
    'd5a61f0158ce422778857d558f11319142ff8e5b5294433213d0717680dc7a27f69ee927932f37cc78ab739aa407ff6739f5c673b5671146d6d4636981154c274498403f7e21362b6ba7719fa4f117aa10dfa94f529e483dfbfe5b664b1b6e1ee4951916',
    '1bb36fb1d249d5424384a9409179eed515e292c6927e35f2f158fc9f5d22a9c2dac3bf8fd14ad6424575bd29b2c00d0428dd9598835ed7eb0794d0966436aa89d897b0b2eb4b2429d25eb92a94c1114bcf046ca272a0ffedf1a949c26a4a62b5e1baccc0',
    'fe3e1c325ba3d343c36f580d3fef8a9c8dc8201667c708e3d54be89efec7ecb32145023c48a89d40baa4392d2e0cb4d78286241cfeb60bcbd26583e51ddbb7ecf9440c596785e66ab0775df44d21d6bb8496144927c9f9c4a616e3abf2b5e7cc2d4f2032',
    '59cdb345c58f3b04600ad8d88b8b395d04cf1af88a36d8cd12caaee3256f1e105f91d66bed8c6b3c440ddaf3b0b92c3a1aef3af18956dbb30ee2d1d151201f685ca6db09cdf44919772fdfbf96bb075d218806dc9c67d9b516fddb991e57046d7ab1eb3f',
    '6a68d5f0f08a14382032ac86936beb1ffbef38749e0e743777de99d2b9041fe94602e5b3bb7f704f1c00b086e145964a6fdb5f2dc46e475a79f1b5f2db3370845b2ebd96eaa171381e12827c7c4a946758c5754ca96f583bce99aa81c2246ed73afbd77a',
    '7501ebeda698665400f179a09623c3ce2ef7f6bf2a7006565b81c24ae1af4e5a620b99a8809528fb1cf337f1b35ef1c517c9ecdb211b190f3ca9f748e5911b105323caf3aa7f261e22c018d59f728faf2fc2c9c5126e2b6473c5df44ecac401f5331bde0',
    '9c54f6d3df9c4c958e2467cdfdbc90c7def3fb2b1795adebba8506fa2ee6b5998d7cd6f6e75ce3846bfbccc5159e78a5dd44fb351c86b4e179662bd631db5f85576a3ae2f1c0d5c26f1aa89cf7cebdb508f7f1de3786b426835d38d02afd68996e82d9d9',
    '6825784c43a6253c6cf3323ca3987ea4c4e757af1354d79cc3b5413906e66f8bbee65e0a14832a2b8e5237e58a809d6ad91d05d14df5c3879eb3231706f984af782cdc4c12bb290eab3c5d55899e6da97b0a247142179f91b59a4408083c89787becd837',
    '44e12546c651676dd6f19ce5051c37df8a46edcde596805a5c33cdc2c577ac602bbb7646d7706314b7f0b908f75c670d6926f2f701b98d731b4acde2cb7ac93c74f9557dd053341ae3dae6e90f4841057140edc1f4a171671c4bb695968ba86b22b97653',
    'd8b3ba94e72cee20269acc357d5d10314901bea3606af8e90e5544c88b35698518527f53d5362e393e98bee498bf28f210f495b86893e9d931bbf8c9b0f397ace464bacd10ef26434d8ea11c88640ccf3a05ae989c8ce3e8cf58099db62accb5fcb4c0b4',
    '5f9d6548b5ec138c26bdaf4eb54c0304ccda4d7a4f37b92ebb99041167cfde3394b2448c97d818a613f09d553f5718230e17635b511153e5ef8c2204831c231c5d9a609a80f33357f3eba740425a2e11bfbca468700e7224d399172a3fd60ec167a1654a',
    'bf26548c3f2bf5a1f6a85d2a2e168eaa965e7b2b1de25f7081193bfba3daaa8fd02f77e1726adedcbd7b60472919e49b9c68b8551cd5747085495077d59c9ee6be0a20ba6169f37a97c3186318ffe88df755b57418f9145bc76e5c0396c0b18bd72f4ae5',
    'b19f711c042c89ab96d4271d2dc204d29c4197e406c4ede9244953fc'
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
