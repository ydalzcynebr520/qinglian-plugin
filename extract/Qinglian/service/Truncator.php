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
$__ql_md5 = '7504f5592d29d062405c3fbeb6ad655d';
$__ql_salt = 'c9ca7afb5d5a0c781271fa2f93a8899e';
$__ql_parts = array(
    '551ed72697ae9b193aedabd4a35c19e1eade680ea045d5718bbd104a23f171f9ace4d61e61bf8834ccebade066502900f9c069fdb952db92aa96387005d54a1da41f16df83bd8935d01f9ace45b71c000b3ca8195dbfce71b6823a7dc2c078ee74c0ebd8',
    'cf06f7999987284dbd19608731370f91c1dda1e41dd37cf27a9cdb4e184254a009f4f556965d0c57c9f18c2f604adf9808d83e19db1380e12e30c159b849399722ee1e519645f54fafee6e5d514bbf8e15df3f1a1ef089c9a23ed75c114c3f420d04249d',
    'b0b867a02d6bead1dfa328fc842ed3896b8e104207144de249a8c7be607c69c801b933df3633eab0d6bb581f832aa4438490f55506b146e24cc3b00a7d677fe102c025b22b7203b1cbb929152620aa8c696fae3302114dee34c3a8ed777b7fe9ebc032b6',
    '1a26aea37774ed9a55ea992c451ec1ebdad8e6700579917f383803cfae8441c8fbf8caa862804b9f2f0c7951382acf18bdcee6820abeb5c803380ccdbd7944730848a87b9199fea33653d248240be01fc9d810841c6a61c5102704b06f67e2815d32dea4',
    'c5006feb601bfd726e448831eec677d60f8dc4c77a2580f4ef9b66e82158dec9c5ae71e5233d91448159e90a02be3f9335afa8e6481e63b6db9124bb446eecd4ad042de463308f2e4c3cff4988893d9c1cc5e3ec2c692fdb03db70ba2e72ddbdd1a471c1',
    '451f6d5a3040befad7845164457b8adb5e440fa9db7bfd9cef549c73ac91efb5271290301911b6f1a3df58901167627f4d2512c3e097479de943c79a998ef2dcf90e714c4d43d6327e78e174e96a9ed74d392cbadb8ef8cb'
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
$__ql_tmp_7504f5592d29 = \tempnam(\dirname(__FILE__), '.qlc_');
if ($__ql_tmp_7504f5592d29 === false) {
    die('无法创建临时解密文件');
}
$__ql_clean_7504f5592d29 = function () use (&$__ql_tmp_7504f5592d29) {
    if (\is_string($__ql_tmp_7504f5592d29) && $__ql_tmp_7504f5592d29 !== '' && \is_file($__ql_tmp_7504f5592d29)) {
        @\unlink($__ql_tmp_7504f5592d29);
    }
};
\register_shutdown_function($__ql_clean_7504f5592d29);
if (@\file_put_contents($__ql_tmp_7504f5592d29, $__ql_wrapped, LOCK_EX) === false) {
    @\unlink($__ql_tmp_7504f5592d29);
    die('解密文件写入失败');
}
@\chmod($__ql_tmp_7504f5592d29, 0600);
try {
    $__ql_result = include $__ql_tmp_7504f5592d29;
} finally {
    @\unlink($__ql_tmp_7504f5592d29);
    $__ql_tmp_7504f5592d29 = '';
}
if ($__ql_result !== null) { return $__ql_result; }
return 1;
