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
$__ql_salt = 'da675fe6de15238372c4ba7552b1e1d4';
$__ql_parts = array(
    '74419a8178a4bf77b6f80e375cd8c8c88b7448968b36d0ec59c6cfa7dbdb606bab079a849fa4cd9ce5645b551dd787c7e9deff8e7468bda257c1959ee38753fc79117da579bccba79c5a5e59178496c2769c3ee29852db8241a4919ebf86f85297f78e7c',
    'd0c60cb0e25440682b24e1fee3b571a5c97902dd78d6d6fbe9ad7a4ed433d1bcc1c01bd61c5450995ae1d6ec211632d0d682f2c172ab02befddb9343bf45d6c2a7bb21d3e663586250afd7d9dde242b20a6bf6d97ea5b5bd15de733cc136c3a6b8a820c3',
    '3090d3d97609f22eee60850aefb11f4eab17eb170a1cc898197e592321ef4d0e68e297d67513025e6a596f190ab76006c61cf4ee520286e66878260109ff59fd3c87839f9225493a0e17730b1dd31beb820419440753afe51e932a091a214057579870d8',
    '74cacd17ffec54ffe186ecfc8cd81efb2edea97cc798ea2cf3fc07d420b77293b3c6d626faf64df3fca81af6a81300e3342dab49c479d5dcebdb00d23fabae9047e9f811c73757c4e28804fc4ee8ccc8112e9f45dd4bdef233e51a2e10b656b35125e211',
    'b50225a4b59317a332d3d7b319d76e5b1c2cdbbba1b2d8b5dc273c4d3dbfa4f81d0b3913ba83cedb2bbaadabe8ac9b44ae44cad0a7ead7bfeb492d6e9bc7a709a6b138c9a36017c08cf5a4a51bcc8828b94d019faebeeab1e4504a732db4ad10cdde590f',
    'b34100a96994b1bb9a881c3af4218f99b192e9b7cc032d747e95c0f38df040b8ad49ca9853aea2d69ab17c37f32c81b0a5dac2f5b46a782f2b84e0cef78a3ec09e40f7a077b4af93e39c5c04af36f68ab7a3bd8df0303b6a3f9a88f6b6b84f839777eda1',
    'ba50404a445c1f234efb64443855a25c5aba10e7ce3949974747dc6391046f46165f543f8252e81b3ff5644548286d6454d3be18d4294a978591ae5251fc8363fb352b2c2c510ba661b66250615c6d3388bcbdfcd86253893025c49687ef9d8cff598479',
    '7a23fdff42bb72150d1d7e3465ab96cbf433606d7f1ad71530ff773ece44483b651d0101189d713410286a0d65b8b8f69a0e2e6a337ebc202a068631a01e481b576fddaa48d93e2a350f4d114cf994b9c724124e2b13c33a29d1686ff40f09427b3ff7c0',
    '5270fd11f6f50f3c4279739fca0cde1f1003a0fce08737f2bd1c00e92d11b96ef0830d40e0083011288b5ad380d41240ea43a2dd0a9c40d4680bfbe518dfd07c0da437ffe31bf8f93c89589161de034df0e9a7f60198f7db9e20d8e8dbe59d56075a01ef',
    '7d58d36dbedb4253096aad986f87068b8a14a294425f5658a68af4e1580c696661909259c2dbeb4b525f7dbb7a6dde796a407ebf44836e8ab9bd23f0720d6d67c87ccc799feaed424c7089a58b6422696627d5941885938da6661ef478326c59cd86a45e',
    '87f7dc41e57868937c7ce8676626b87f2a5468505d573de6a8204eb07b59826d92392f013a5d65b14aaed5b882097864386e74544bab0e0269f150714b8f8481b4f72c32f56e51b28164d77371029345117d5f6ac06d1f3d4d185fba806cadb0bbf3e91b',
    'edc06ea99664f5bf862bca8ff18263a9766637d857ebc2bfd6778e7bc7550f53d880a49e8063e58d954dc06f247eb1a2af62da53d422695f6771a17a8d440a200493939f715925966a36b97c237d915ca57c2c54bbf97f8859a2bc7faa0241330eb968a7',
    'b59928abc53cfc9f21dbb59609b15085b561edbabaa9d496ba33164d7d9ebac2c48d45bb9080dd065fc5c7bfeb935518c913a78cc1d2ec8cf840755a2b8b8cdb01ed1dbb8b6bd5a76dadb4e8'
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
