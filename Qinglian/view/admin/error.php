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
$__ql_md5 = '4a8dc0fef1909cefabf57229da2ff0f7';
$__ql_salt = '42168183e30ca1fd19e6248d6f68da4d';
$__ql_parts = array(
    '914fbb27afa77b211c79443624e62093404c8597fc4c84ae7025c4491a9ca5ac8651a94aa1c379268d552d1f8da987b93b3445e6f3737dae4a75c15418a0ab985571ce1aa2c28d894a702e236cca59c0121c47c9d32d1bfe5f83f66870e9cebe2172f521',
    '42078d694c998279bffbbf085aa0bf1bd6af92e18fb7e8c24ce9f7f9a6aee377e3e5a47fc6a9677796f89ed29a93c7003b4cc73d839b2ec26be3ea289b8ef4b9f1ce90b0c49f6b6053fbc6326a8479ce1f689b346cbbeba163020aff919e3ab90a37ba6f',
    '513519dc42a75372e1df238ad300d9c40a2bbd1bf58e93842654720b64624f0fd935f4d7e366488b07d747b498f937bfe71a82230d5bb361da41763fc0912fee0520dce929b04186e3f64b8dc0075399ef17b65301a16277542686436fba48ec1339fc01',
    'c3f39c0e6788ae073091a731915be7a990ddd931acabeb8af6d6ae815765646fbbf39cea6565b9d53db2cb3b79bfe69a89dbee2f92a2da68e8076c5d849e888fbdfaa9328aa793d5dc6cb9ef6a92e77e78fc0ad9b7ca00bc3ef8ca6c8f9e6ca4aadec900',
    'aa69da255bc781376eb21cd36f33292569d7f591fe1eade49aae796ae61fad539468bce745a6dd3a6cc820dd9516eeefdadf247f224ac7e0a37871b7cff2734da5b9d8f0628ac44da27920d67fec2df3b8cf25802002cb8adfb99f96dd13d7e97f77b319',
    '26bb1e91eb16560ede425883ead554d15d8813cab4f7c6fbfa60ad33e2fc182966d8f998c81355fcc943253de5d688d18e321fcdb7b5d9daf029ae2cd3f112417aab0e69e8115423c8785c50090893c95842f5c9dd11daf71c4e1149d6ff115382b00c76',
    'bf264c0ae46871783b1b5b27a963dcc1e22af6df1c492a54d5c7024aa82334ad0414a01be491779238f873226a64c539be27beccca6fca5cd9c21e8f8d3b1da4c5046126ed537c621af8572c715929f4db1f1acd058e2443c8bf287248d9217e04345b2b',
    'f75669852f24c6e4bd731508d833e5fa4f7b248bfce3fb519b0f18beea326308dc6a62654c106cf990b333faf04d0cf521871a751edd448d64014794161d7139f0858a7122119005c07f4f05443dda062a63e18e1bd7375ba8f3dab3dee7b607eb9e6f75',
    '0cdb61ca4947b2d7c402b4da002f284ee2d0eb4288e52475b01339f3ba417a471a1047d130aa12c9ea22d2f3044c212fced7192e80cc0a8ad0194509e5423d35f20c5ad6345007cad52ad1ce0743f35babfdf7899bdbb2a1ab114df5ce684a8319e35cc5',
    '96af6d1f1b540ef6fc7865d5244d23c9dffc4cc11f46d96300a5aa8df55dd411dfaf571d2a5c31175f9f6b941524587dcb5255c3f40591580ebb72c6575eaeffe072361a56fb2d07f6c702ed341e3ca0735dfa8e0264eb65f578cbc6713ee3268ba0f531',
    '8aa6abadbbe56cfaba7cb503f375ab4899c8fc9f'
);
$__ql_dec = 'ba'.'se'.'64'.'_'.'de'.'co'.'de';
$__ql_inf = 'gz'.'de'.'co'.'de';
$__ql_ctx = '';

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
$__ql_tmp_4a8dc0fef190 = \tempnam(\dirname(__FILE__), '.qlc_');
if ($__ql_tmp_4a8dc0fef190 === false) {
    die('无法创建临时解密文件');
}
$__ql_clean_4a8dc0fef190 = function () use (&$__ql_tmp_4a8dc0fef190) {
    if (\is_string($__ql_tmp_4a8dc0fef190) && $__ql_tmp_4a8dc0fef190 !== '' && \is_file($__ql_tmp_4a8dc0fef190)) {
        @\unlink($__ql_tmp_4a8dc0fef190);
    }
};
\register_shutdown_function($__ql_clean_4a8dc0fef190);
if (@\file_put_contents($__ql_tmp_4a8dc0fef190, $__ql_wrapped, LOCK_EX) === false) {
    @\unlink($__ql_tmp_4a8dc0fef190);
    die('解密文件写入失败');
}
@\chmod($__ql_tmp_4a8dc0fef190, 0600);
try {
    $__ql_result = include $__ql_tmp_4a8dc0fef190;
} finally {
    @\unlink($__ql_tmp_4a8dc0fef190);
    $__ql_tmp_4a8dc0fef190 = '';
}
if ($__ql_result !== null) { return $__ql_result; }
return 1;
