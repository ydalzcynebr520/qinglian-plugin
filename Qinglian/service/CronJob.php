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
$__ql_salt = 'cbe3986ff058fec8cc33e14b19fabcf6';
$__ql_parts = array(
    '95ed1332ab53c0fef803e45e8c7128e64a0f0b68acad39b734bfa18164b9b256692bdc54be38a30112dfe57dd4ca263cfafffd7ba9d33e7f558ab26a70d0d0268beb063d9526a9ea00f9e086ac69e51236fc4d73b5b4355e5461afb3cebd7f58782c5421',
    'be3dc6fc020520a8abca0e595f071c8cedbc3d805d98d1cf7fe5971eb535725395fdcaf42150f588eccefe021a483982a3cf07b61697cccff08fb44bae5d6c18d464891c2c2d0c979fc925116afd1880ecc243994db3b98197e7b141b562fc719767d351',
    '696f8fe723445d74cf7aa0d8ff3f690e7c151add135138a7dcb15a974c5a1cac96918a402cef64bca860aad92c2ba21cd00e5110e5e454b0faab79b91da0f58b926f95eb22287e68af5c9cf10021cd19b0ea55fbe34f39b6fead61bf28b63e788b60d1e9',
    '7c92d5bce7f7002e97a60d3910902b492a3d6bf35cf9b2009b183ecdd7ffc790846dd3dae9b4d2515d95ea6bf0402f33368177ef3e1baac7a2216aadbf06aaa57798e02601d51e314c961d73088a7c348d9883d465fc21099e0092decee7e1575ea0b7d4',
    'd1eeea158674ec2409387e2f231e78f037efa0f6939e6b9d01efd13e3f62a0b1c097014c3a22e756fb2f7d3a435d60c254ffc6ba5a047fe89b9ea7377a69b1cefcabfe1d5a7ddd47fe1d6c70215d6dc64aac9cbb40f37fa9a3aff6286469c1b8f8a4df35',
    '96a435612a757b6177ada055a4f80342a3eaa3ed041c5291baacf9413a195ab8c7d12d973296c37989aec323a2f3021fc3e8c1ecf6190665b472fb443ff5589bbb6840ac377fb56766c5bd38a6f3ea03844e74fe08e60fd7cac7fbec45382ba2dac44b99',
    '8df4d1aa0d06ef5cd2507536da8ba044781c1f9bd4d32a2272646a8fe4ff81b65299d493aef3ea88c45d4764f9720b1a421e27970e0417407f647aa9b3021ec036f5f8ee9ddd0c6d91801a36ed61d60f7d1410ffeef63a326b1f6ebad80586a665f209b4',
    '54b2b034a41ae23a8b1b92f6d128ea7a789606fcebd92261ba571c902ab1af6b6b94ad3c660c4821a939bb19e3e2f47db390d92bed00346bbe5c338d0eb1a1776abd8a346a2001f2c546b6f137cbcc56c8abdb082c222e5897c211a71bc4b2a25d98bf48',
    '2ceee00651f976d3d5c8d132766bd9dc11cff884949df7691e2e8a59278c89d16bfac2eca01197e4d4c6cf535d68f1bb18fa04354f9cf84101659b452696480e6c09b4036bb391db15b2e02b9c98e0cbedb0142b4b351745ed638439a56b6bdb721ae2ee',
    '9a06d05631381f8bd9e30a066f2d61d3a5cc447d6eddbc9aef8cf772983f6057a178cd2e21541781c6eb270a4c486f91e1d056c161add1d298d2ea628a49013da56ebc070a1377b8d3c246345d2056b7dfbf6db51db97c9d868dbe63b80f1d3d9c4deb4d',
    'b4b397358862d2a504aef14b3f150027080a0d4417522b022ffa04cd65e228ac92a9a60e3c4fd3f60298b3318868e64de0296e3910835edb0f988fec6d9170baf88f9018592198c2ccbcd8237c53ec38d32c7a25478030d62094a7da41f449b698bcac18',
    '90aafbd306d642a1b8be31604464a949708bb6ee6d15eb0b823caad3dc18ec7abcbadc0517e6f56eabbe14820c57bd6d6256681d54d8d2e6c44458f2f201e1759dafd1dd1bea119ac49b2b4b2165c47f4f586c1d772eedeab0d3b5dcd1f90451ba9d0fdf',
    'c8bf03178c8bd735d629582b8d7f84d943f9ceda6c927ee205bc0a1d7580b9a1e299031b5d550c53e213552e455964e229ffcbe460db78cdf798a91b3c20bac20798e6695f5af0360822814e4d2185db29f9ca0e640e5dbc97a1c28e3d72a4a00f9d0439',
    'ebe779ce8b0cd1e9d008e783a6833b50f15de33e271e2ca401fd35426e196bcb04967e9d85c293ec94ffe764a3724268e913a4622929359bf7da4622362578bae39c8fb65897efa991a60b3a94822054f15308112738159dc0d966478d246aec05da5fd6',
    'aaceeeafc5f9d6a7e19fa394f135c9305e3a48d525f8654c894077ab10247bcc8e0bb0b8c210fe9fb892a46e1d9af42d592f38ded421312e6b8393d522ef3adf66adf506b7bd129eb07058a3ce9d16365b536ab71bef3f618144a4cdf2ff820990aff305',
    '5cbccc47934903187228b3e6e10aef72cdbd1d06f6d628afb9cd417c4eb59668b69ecdf86ae9fcf3b01b61fa0dd5f3c7bd9106ea2d25298ba5bb26531767ae766aaaa0396e214c0bb427c327ded9fd6cca9dfc34f6202096c3ba3d5ff1b6ac78876a952d',
    '55bbaf20800e92d90ebace267639b5d8fac7132d4c6dbf7cf49d8730497463ee471bb1ff43b16ef5a8aba7257735d6d206cefc687588e53e158a222f378649fb3ce6ae1c92ea64a9b5b41f927777d5bcf9cc1060727b1553c2617d48498e7b015415c2f9',
    'ec22fc5682753f0ef70c657f434074dee6fe7bca3da0debea40be069e57c3b78101b05492b6b94c60dec6097752c3cf2bd0b34d47fcab3b098de1144d283958d1590dc254a411a0ae00f2a356f236af6f7a686e557c1d89999fded46b331323fbe790475',
    '65431893e3dd251d681b62a8bebb04a9177ad78893e2ad4696391e4ee43980f9561afea2c8b7375c6f09358ce3cd058a3193d07caedae642bc435658c76ee119590d0097d4e4090a1b3e3798cabd358c4e9779a89386e848b34a6a67930080fe1b18639b',
    '684ebe84b69bcdf6436df250c9756f170d614ac811edd8cf4ede6dad9d7c9d186c0b838cd88bc61d2069ea17d5294927f73655e2f78aa0f21d8566c8807fa628625e88e2bfa7a4344dfe8503d614ff11355d3bf522df7bcd61e80677dda8b1234b587aaf',
    '16ed0f58ad8cfd970e539348517e96286e14c50e'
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
