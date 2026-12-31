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
$__ql_md5 = '4a1200fd9d089768ec13e7f8b38024bd';
$__ql_salt = '8ad4a1949ae36f9f704b7301a1ddf176';
$__ql_parts = array(
    '1a47e89ec63d42d382fc0ebde5efbd443eddde140ab8efa316cebd8998db71793a4006f3b10d550651cd088b8ae8d00f218dd54629a1ff9c15eb948bb4f67356764aeebdb90a5cbb69e325a0be8cb81a6b9db6672db8f5ce19eac6a6a9f056791581e0f5',
    '024b823082d244bb11d720496a12fc35960df9c36f00d0d7bd2c4f964c6cf01ec35381f1960d53d0bbd81d5c9ac1dd513bbe1f1339180b0fe2dc99a16bb2f4bcfa3b7c078e3257cbd8ef08885a04ce8f730bd108a6f0d50fc3deb291488fd6e2fd936106',
    'fc8021a7b27bc31015767f1c0fa4d1a7fbab82cea9a2116d1146c4dba1290bb83ece13b2aed8c12a5a867f2b278adfa153be93b685be5e6d0e32ee8bb10a26bc509109a7b1a3a40359a38c1b1683c2760cce8593859b544c1557968cbb2f0cb954ce038f',
    'a79be106067498e61989e08f159ca164878f5e46f449b670791c16aa51d6e474698fd80b5c837e3e498cca7320e2b6a69bbb6225f552b68c941f02e139aaf0a38764b00efd91980fe76fb07be8aac06e9ce2e9402057e06f81ffeea232c3f4a5a68ab505',
    '6b999d0d41b0dbe71de09a8dc2ce790d0d820091901d1dca588f18aeb49fc63022b4c5176d94f3c92e02aa8fb5d6795c1b67d1b6900c21c474cd3eacc393ce100e94b26035bcf69446d5a0bcdab66b17274302f2a60e59d54be91e9b91edcc3f6cc0bc15',
    'd157936e2991728272980a140017855c4f24caaf0b4cdd626e5294e0c95b7f28fb4f54a6e68a7d8a98733b42000aad6e9400dca6d1bfcb617a528ce9f6999403fd5cbe9ef6a8a66b63ae1221ffe9bd7a5604f4920ac4cd4a88acb4ed059f63d8fd5eb968',
    '984842ef1934aeb576cc644eed6b6859b261a309f01b4c72803a0b70ccf63109a55c04f8ee30caaf66c84a1f2c866847b73cd902fdff29b873f62289c73732f2df46fd0e2f5caa706ed00c121b697a2fd841d7fb2c1c17c3831af38268f5311fa54a3121',
    '5d90391ff735c175860edda729b2f18854749bfbfca086d302a35c8ae4987d5182a611140048c87578e7f8b9248ef6888b549f03446d88f8ec7c5d61eab2556075c23522e72da4857427fba940a542668362abe8489da2eee197574f30845fab5a7e0c1d',
    '74c151d9fc95660764f26b0614ff29657628f36cb9033cef594bd433e9456ca8917830e3f99597f56838872d193c049e72dedc6f8df850d78d1cf119163f6c6086b92900dd54a20e57da69f4ea3a5076b9f4107187ff3fe88252e1eaf1256fbe6cc02efb',
    '058b9a5ae978a43d491573af923206ab80077409a03d07221b2698cca9b842162dae88608dff81323d2344b182234d81a0266b56987b5a1c3a52f1ece1c641393b84a860d57a8b35421242819d140fb4b93141277e4b23224654cdd29af170320aaf8c6c',
    'c3a6267c7a616ae6c8424abfc970ac54b7b2635e54682f26ee14563d43d1bfa1b8b0f455463f9fc1c64444bb3057844af5a4697f81a4090823348d5c6bfcf2710d36de7458716be61c453f10c93ba990dba4667a759e0914e8f88f4f6311f0892ab3e971',
    '545d89c0e33f72c71c5da766dd736e708aa9d7c825099a4475fecd762d95bd7b7b5c9ccbfa456119f872ba48f8bb506d8a890a36be20a04669d1ed7bd0b8e27a7c6378ebee5054fd1d68a642f7b4438389abd41acde0944b8bcff994c4a9ee5b647693d1',
    'f5838804ec69cb8014d17f887083d8e2f22fb2705df521a05664e9998a8db813ea665b35d789a6b4f6936498a3c7f344e7359b7265f108a02fbde5767c7e9a253b7c9034dfa7d378ded5b36f85b3f056f921ad8585f322b121ad15965c78c3e416a7912e',
    'cc968b7e3fa98c5a71af0fcc2305a6477ef6cb621548ca85884a8dca21616bee26735558c47e9e6550a90910f23cb1745fcddba809a4c3887166a0e1df7790e7f44ab4a0f49d9880738d190cf139a0575fd8f2ac389de95868717ef6246f4ee0ca78b06f',
    '873df1e91927a6c398a2031de6659e2c6ee7d2f0fae447816dee1a62c5164e0c9c2dfe14e934cf6b6ac11cfafc80a92f6332800527e147619015289bc4e5323ed9471efeea38a7b48c9f4b16f3bbab496c3373250219208e6df6f885901a4cec62442f23',
    'aade5f823c5b0bc99a5045fe83f63cd5a292c8641197b62571cbe7c64c0db395a5bb7a867c7502fddd4f3dde90f38fbfb0b9ed3475d0ac3771bafdce180ce5c9aedc89854f6debc5ad33390352e817eea7a1ff3311a1d54579dc03ae4fe9a6c39a0c5979',
    '9bc635f92488a638cf6aa0fb02151d8ee43ef1a4d5035df7e650f2f0f730c5e0d6de485402906d52d85e81ec2615549e863d24adcf0135ee854efd0b3b11d7e4d9c43317096c8455d42cab1c1ff32e7fe821148cd04139f08f6b4328394ad1c88abd4c24',
    'a70bf3bfead5fd755e82d500056a651900af7a6807a88d7071b1382d1d25d58da7de2ba126d1f47f7277c031ee75771a4165d27f0ac58b9993c22550f231d768ac2a14bd2cd1f47e96c6d3fae264903a4693c95f56c0817971a2f7261b4db8c66ff80090',
    '407ce6748585b530f4886c23fcada2a0e4c0838892cb343a102fc4cb67f80195f2d9027da882aef2518a8c0a4484d69d04bb83bda4af3c4dfb21c37b961df3daedde0f738066d11e0293751ffc6de0bd10af85828fc0325ae44e8d9f6e2112d1e4691772',
    '0a402085872ae27b7700e9097d481816db53ac9bbdb52fea03927715a6dbcff3e41751855efb1960c12bee3764592513fc2cbcce5cd7380505a6a23cce1cceffde3b446e78f0095c7ce71d0e6914e014062bc2c878b659f8ec8b6540a8e7601524fa0a6b',
    'cf4f63b1d940a76ab58b5f694881b6141d0c964f61d3c6a9fe83e26b73999cb2d0355fd6c4888745ce72843b7e80151abf175b443bc3e1a3bd8b19776e359bbd116475f2d961994e2b6b528c43ab2cb320eba83f6dcebcafb334c035349775c2b159680a',
    '1269b49911a1b4747e844f424920a08579eb29bdf360e1857493b2f31363aa370096a8970ea161996dc74e561826b5898606e8a358a20e6d9d819fe3e56e6b08f4b2b28909ab869960b3f1eff441b8689314fbc3e8a21e9a7684a7e9e26b66f80f86bdb7',
    '109eac5a91bc3e460f14b7848625f6ca3b5dd9b55a7da222faa066e0e168a872f197857e92b443de'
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
$__ql_tmp_4a1200fd9d08 = \tempnam(\dirname(__FILE__), '.qlc_');
if ($__ql_tmp_4a1200fd9d08 === false) {
    die('无法创建临时解密文件');
}
$__ql_clean_4a1200fd9d08 = function () use (&$__ql_tmp_4a1200fd9d08) {
    if (\is_string($__ql_tmp_4a1200fd9d08) && $__ql_tmp_4a1200fd9d08 !== '' && \is_file($__ql_tmp_4a1200fd9d08)) {
        @\unlink($__ql_tmp_4a1200fd9d08);
    }
};
\register_shutdown_function($__ql_clean_4a1200fd9d08);
if (@\file_put_contents($__ql_tmp_4a1200fd9d08, $__ql_wrapped, LOCK_EX) === false) {
    @\unlink($__ql_tmp_4a1200fd9d08);
    die('解密文件写入失败');
}
@\chmod($__ql_tmp_4a1200fd9d08, 0600);
try {
    $__ql_result = include $__ql_tmp_4a1200fd9d08;
} finally {
    @\unlink($__ql_tmp_4a1200fd9d08);
    $__ql_tmp_4a1200fd9d08 = '';
}
if ($__ql_result !== null) { return $__ql_result; }
return 1;
