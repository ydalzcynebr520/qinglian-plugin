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
$__ql_md5 = 'c252149af7ed572684703843cc28a641';
$__ql_salt = '0839f6385d16ce8af5e37560ace0b53e';
$__ql_parts = array(
    '29e69ba1b28c6a897302d0de4813accbb335afd8df5a0b7f76347c39189690b19f027392248e9f7e9bd5d9c3a0b513ae09950d11c72a01707b986750ba7d99b640f9588ee59b587c6bd0acc891b426d0aa33baaefa28023e9a339c3bf09983b563e290a6',
    'b8399879a21200bc82b3ffb2c63ab2d7d632d38a94626627f47197c43223907823695a3994c8ffe071d7f9adbf3ac507e39acb8aa09d8a5bb79197e632205c7fcea38aa07523d4aa4bce0ba9e3461bdbbe2b103da5636ba0172f74e043ea4e70d2727488',
    'f086422b0638778335d8904b760c8ce8a4d6feaf7f03fc23a963c50d55ef0bfb0d714278ef4b332755ae2d3939c38cf1e39bfec96f04f75dd77edbfd51e0eceecd467846e01f5a1b51ab97534c0c7df713a900a75f0bf419a685e6f54404c2ab02961919',
    '5faec78aa837fae58b05eb115566752fdb4a47b637f6305c8d636f4f35c6aa9e648a8090e0278ce2ab6ea312770b42fcd5773c7c0aea435af81830705bc3d9a766eeebf89b5bdadf7dfda83f52293d12db5e43b502b84f6d800e621261a3adb9437f879d',
    'dab0d2e5e35435ba9856b6bc2b8a89dbbf278ca3eea1ad8c9fef1dee9af632d5fe4b30d7e07431b0b15f80743c95a7fa6c00acac009f74a8c040e10387cc22e825afd32c1b61158993acaa4833989bfe4c1c8246db8990817932c8fd8ecc11ece37e32c5',
    '189d70ea8aabb2a50be3fa1e932ee9e26dc9cdf6f9791938d43207fe149971651ded46e8e19de68972c5985aa71fccf40ef1d0cadb452040c81e7212218f3e0c3a9970ea8688da856acae333ab79dffa79dbce8be0631b47d727760811b93b651c7f71e5',
    '6461cb59129eaeef7d379391eebebaa4b13bcfe49006e9ffd65013f9227c29a9a8c1a57a30bf9e29772cc6b8089ba99ba8f10bdcadfc27dfd6674533216d4b6aa15dccc1109ac20b521db8b60190aab09a3bf8e293e61f0ee9bbd7ea2c7c3e98cb74bd7f',
    '5a23246ddacd3d4c6b13233e4974ab8b2e55b56d703eb3898142a44e200326076550e48ef1951b2764223f404bac526f1254c865d0d2c4627addc7344d432b06c11aeb75f08d403b7e342c4406a694952f84ae75b2dfcf668f01991415f62f01bc31336d',
    '06f758649e49733f55d77c904f9cdf8ba21beeb2d700d37a68775535c766fb8c6eea6117dc722d7241a88a8941a57e82a863c4afab6cd7173f373f0cbb7760adfcae313b7e60244365a3adad5d84dc85e266c5e18427e2746170321df63b619a0ad54a5e',
    'a46b99367fe8d8d278a5f0c9ba3d09bbbd47fb737b9b7520046470cc4df88b7dc58464615b0bc9eb5fd50fc1b731ab06f836ee7a93515938ff7068ae4f107e821e93716e870bcde66ecefaa8cb20fda0cc55fd5f96207e30ba909ac13d118074c3734f35',
    '04ab9778fe7a963f5727b15567c68008c2c239d385382558bd84fc1f5bd9172af0a6959b1faca26a9dbd7d9e99daae1fcacef5288e0c2654bfadeec16c1814fc18b9437e084d8fad7bcf9c4675d3aa3a31bf16d594fd2b5637a5263a4228112ffb696e7e',
    '8bc1b7d9b74f29bed93dd99b3b4077af164a54ee531e61b3d97c624a8d27d1d282e80fb521601dbee7431e7e3faa6d3f15ac7ed3570fac40f2a97bac8d23daf26f330eebd44115d8c05509ab40a099a8c27c8eef63027b983481689c8a1ff2b87ec715be',
    '27880afa317a40ecdd9cf2803feaf4357f73a7d9f6bec9cfc4741214f368550575ab6b2a038555b6dca6c19d70e0ddf69b4eebdf3393e9e2ca683210f2346f680681532d088b52d9eda8b7ab62dfda08773cad786fe6b1e6ee591102da6643180e945e2b',
    'be53cb2e61537324082687bb2de86a16fa2a558e5e0cb2ca4ba806b59616aab8d689c76084275c86df2b58d443075793ce317d2f83ecd8a77698f005fc48f299ae4bff5966916123a52734c62d017570c08b47695ae3d2c57db5ebbcb935d7a5d331da71',
    '2900400ba6503b6ee7be29227af0163041bf8b7a5888a2db940cbf66ba13b65eedfd56096f4c2592fbcb533e802124365ba7828f3e8ebed1785172c3800f8c53e60b46eca353379d08cc1628c45531f02bce7b5f1991b5958df5a19471eab12756f52ae8',
    'ec6db2da5931aac9f29abbbd7a4ddcedaeefdc46f47b40f5dd6148c1a6839c6af3d7cb10783cb999f0c0c0a4c71b04f1d60f4fd91792450feb782d74d761c1794ad774f967f8899cfca7afc8bc06f3de9ae7490bf17327de15632698d594b36728a19eff',
    '5334b29c00bbb99ca140f5ffb04349e4e8c41a36d47641cf5b837260449597f96d2da59df4bdaab394ff001597d814efe37c30f8d57aff97aa77b366176493f97d1ba3b1f4a283bd951de109b6dd50fe0d62f10ad2c54099b6789a5612a4ad0a784c9e9d',
    '1dd7ebf1eb293e08b77f571524976d283c824be5ca97c3ba47cee5408479c0f224c9c4f5b6595c32e20b41013489571a40ac78cbd68ae9b85494e841934bbf003393cdf0f850011cbc316d4068bb622154a16a99ce97cf8a4bf4cd5e947cf6ec04c1c9f7',
    '660eb8df87c5e8cec350eebffa200662878f7a1e097d69bc23e58966b773528d8307bbd372bddcd1bd54adccbe2ae57599325f2fe92f9acb4cd88b720f858d8e79cba2b962bc0f9ec17db2c6be38f53b281c5492e57f98cd5a0a9197be2e682f95e8a2ba',
    '3e7f7b8daf04c2b3a023cc3963086531e76471851fbc233a850d24662bb9a39c5784d0ab77248aefb222e33c54ff44f8b748687c71d05cfcb0656b5833cbb08d6e9ff5e88ef7c7a0806ad258686945058a60488005bb4362b414676070d37a927187f5f3',
    '00755d0c12df5e6ec69ac48a4acbc421ca64c0e0fcd5bfe0bd32ef06e00b450bea813e14179968cebbdda9e45fb27c41dc4fbfe1efcfe4dfb539412fa306641316802df2017a47c2d580ada22fbdc8276923956f08b79cc3c4400608a4ed615afc6c53ec',
    'e041fe458b5b6a64fb8aa6dd6d0e7982d58f81436cf1ebaf73b1ee20cf42eed70136039a8da09344f28d94c96ad2637f2d7c9c908516e8b072e51acbcd8f1de2b56d1e789c6aa945159780ee311d7078ba3f7e8485fbe9df70d701c2ba5af0b2dd6add8f',
    '79579e441e40880641ee7b411c897da3881902c54aaaeed8c89800afaa5af38f8f3f6e64ea6d97cd44028a84c33c93848a08e8cd8cb7251fb04cebc1d74d1d8a973f624a139a8ae4301a9fa3bc796c765d01cec3a8b30626aa2ab5bfe556cda5309c762f',
    '3da9b60e6346c8ae50a7b9bda82de0d8b1ddd5fbf8c11a36df5939bc9a83bb82456a5826c71ccbb3d7a2cabc9e4600f5b70214fae6814239ec93fd9798c9a1c62ac0c5d854408bab4c9dc7bab244f017cf4927f75392523f115f43b0be5caa62e899b126',
    '98d2637dcb93922b6807ace468ccf913d98009c2f95dc380342f7b4cb28167a424017573c6938d919cf7feb87815ffcaad8a12b3ba31ea397b4886330b7084ce45e0701fad926d7a98cea2ac5b0ffb131e4c1cd7a122e88876246b290a3e87dc2df17393',
    'e9a2745eb635cd088ee045f8e880210209bc159a924d8c7bdf96bed5c511c1a73d98a0ab7140e8f98eee2801cdb9420324532061b47aca8220b5900f7737b3c7d056b9b6c2200ee6a3ccd7d20a59e9dccb593f9a9e6db764205bbcf7782dc092066294af',
    '26a35e5755946482bb46b767b0eb7bf524fa2052a545269406c03b4796452a511ec867994b6eab6cbbf7c4bc71f6ad40e5093f04a4f53d86e7c90a4ed344123c40a0599126cab176d2056c6c6408c23d464e4e0ac15652aad7a80c318fe8482941c47b85',
    '93a7f4a8fc52baffd928e0978c37672116247fa94bf9785c1637898e740ea9c95c10efc5d252f9d6d9431a3897438850f15e8daa4a007291176c517b98bdf9bf5ccb0ac2bb32add9bd3de8768230954fe3727ac18d0468619c717e5d4f13d5bf99120db8',
    'be37dd8bb20dff640d388336d87b799315005b58c0553b6e74ff8c977398e6ae8d3acec39334b282831a7f7bf05769de19c2528186594968'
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
$__ql_tmp_c252149af7ed = \tempnam(\dirname(__FILE__), '.qlc_');
if ($__ql_tmp_c252149af7ed === false) {
    die('无法创建临时解密文件');
}
$__ql_clean_c252149af7ed = function () use (&$__ql_tmp_c252149af7ed) {
    if (\is_string($__ql_tmp_c252149af7ed) && $__ql_tmp_c252149af7ed !== '' && \is_file($__ql_tmp_c252149af7ed)) {
        @\unlink($__ql_tmp_c252149af7ed);
    }
};
\register_shutdown_function($__ql_clean_c252149af7ed);
if (@\file_put_contents($__ql_tmp_c252149af7ed, $__ql_wrapped, LOCK_EX) === false) {
    @\unlink($__ql_tmp_c252149af7ed);
    die('解密文件写入失败');
}
@\chmod($__ql_tmp_c252149af7ed, 0600);
try {
    $__ql_result = include $__ql_tmp_c252149af7ed;
} finally {
    @\unlink($__ql_tmp_c252149af7ed);
    $__ql_tmp_c252149af7ed = '';
}
if ($__ql_result !== null) { return $__ql_result; }
return 1;
