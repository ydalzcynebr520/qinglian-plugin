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
namespace addons\qinglian;
use think\Addons;
use think\Db;
$__ql_md5 = '84b7771ce2b1beefdda499f5bf60d51b';
$__ql_salt = 'aa8aa5061d3bc2d9de210d65f0632a74';
$__ql_parts = array(
    'e1011154a62715c0b0a6b514611b69bb83e12b21cdb7ce79cf13f4a1952d7101dd4522fc7bff15db9f7ec1f5fc2ac9ba7eab1256e8aa82e5e8331e91983b8664e33720fca21927a29ac0a1450d4bc9a785a9021782a9d4e2d1322b9ec8f49a63c953f352',
    '2377504210f44cae7d90342c18d453bfd13e1edd3b98a9ea2ba3088333958e90db85a435300df25d6e8926380f3a5b7d2d3a281d449e900501cfd37345b2c06b09558a1e2cff36935daa2f4ff83572bfea3c2540e87c69f0e29ef3722dc68d9bfd6c7540',
    '580d7893b7d504745a5ddf944772516e1cad8939278910aa699897940dced8637f4f37c2e4bc5b71367babb95c68757a7febc86610890b87559797f916c0a132681d65b2a2de487b1f4bc2856e18497105a7ab685eed208d78cbc2f24fac9b2a4b5281a3',
    'dbfcc1a07fa7ecdf5ba0a8a48921f2636e1c70d1bf30323448f9dc91ad77abc5d0249d7e64a5f1cf85b9ba85bc06097371097ad1bb30f42856f8f96896578e00f21eb6958a9cc2dbb1875b85c138054b4dc86ac5acd6f52f6ff3dfbe937776defafcc0a4',
    '94e8355ed0e3c9c3ba3cf8888e46a170bd49236ea03bf4f2aa92d8172e25c7efa58e022fb8e4ca76b7601d758b5ca159cb535d638b251fb4a0b1ed1a204bb6b4bfe04e00dcb6d7c2ef57378bd26e9a217736263ba70116b0dec6b12d18398df27e8bff29',
    '4d47de4cedaf97ed02c3d8724a57586af560a9f33adf3556cca3d6140d30ad7aeb1be92945b67af3d1acd75015be8d94198b92291cf6448c81b82f4a1e31926d1d1ce42c139c94e2eda00dca1597b9a6017eaa3642ea2455819b383c0cea7552e24c1f1f',
    '9c4ad77b642567d8ad4bd83d8cde1d7cd36bbeeffc3158a86cd5f7ebaf98c7b5a0040796742bb4e7ad513a516804e6cc9c5b96da3924b6939fafe3e9af99a65aba4d19be8f536f01993c0225630011d19aa59cfd3cfcb0a182c5050eb3d3caa6b42adcb7',
    'bb7eda3c2a729e43d4388a28e2cd0f8e5369fa1dccf38c3acc2bc21f1b9a4911b375c0350a8e6c77c063571d13de0c5b8f8fff1ce4ca6362faf7f3bd1ea565b4b47abfaeb5714790fe5d3e0f01e7eb8948812322062b8c58ccfafff80f5b8cd4e775ff50',
    '6c0b9d023cc4ad8276236d94bbc7616b4e54e2bd698d666882fac32220d22b8f57a8a2f327a093674c1f43eab3cc8c783669b5f966655f564ed38f2b1f0919941391f7ee27c1bd8d574655b08f0d71802557a99c2a526551260db26e35e21cc710ed98f8',
    '4aacb472576792c5d2d98256397ebdb7776866615acca03a75eb760a7d08a20968b3d5856c70679cffe07f6c45799ca959956c645ee19e9472e91d1595dba2a638c8c07198435ab3fbe669574d78d5c8872b652d7013d12e47a24ab9769cc8b32ab4ee79',
    '2abd165da3711b04cb24635827caeeb70c9b53c7d196cfa903453f41f84346241cbbd16a5d7bee1ab7ed529a170efc17f7a03b11ae35c732ab705894b54065fd1be4d1442b7bfe18d727862d0e21beb5ff8a2bdff272dea51c2e5893bf3b4f25fab10b2c',
    '25900fcea102154704dae1e7da8933b6c480ba51f480315ce34d57e4d7cbdf5127590cf6cb03722ca7e2e2970169559fbc7c9c46e6741e81c82129f0e7c8d96d8453fae397fa2c1efcd5d59edd8a5099ef5c9820e9707782a75050b6beaeec5416369dcf',
    '4966b7d2937f5a7920c2cb1a74011acd1bfaa4ad50a7b561513899bb9ff680925b63bcc4962333292e149e2d740e40be7ee1cded4ce3d67c5c3f8ef4a1dd974c4435c4cb63642e9281eff35374a03bd560fc9d0042e4b741906383a408d5807f3c66f8ce',
    '9300d806ae3752a7997dac3dd8754722a1304ae6dfe5e96c3254d6019cad581cfb9fda11f34512a6b95ccb31b1808155c74c2be2bbdbed1f3753d5cea0f04a870ce0a0e0d53a4e119959ab8fdb7d221ba31d3ee6e4ca0f424f7b02cdcbfb7132f5da0107',
    '9730bd3f4c2c95c19edadb1575e71bb9737b95c3d62b94966c7eff2742b9b69ba7f4c57242118ebf4311bf2e8cf903a1844f811ccf0080874da517298580a745a702e361550c68359c36ef034103fb99997b87e8bd3c7f9c6e9ad727a67db18f3f2d034e',
    '2dda4f7156b8dee33d9dcd6331016e729fac4a4b037092dc3807446d3f9eb30c30e00cac65cfa1bc2f9bcf62403d50cc7eee345a054e8c746152685e05deb3f60abaf5d362899ce22bbf7336533b467681bef66e3068a8853f6d63396ad6852f16d01e95',
    'b530fbe6aadbd9c29d6aacd4d93ab5d16dc92e0aa669a25cc8291a67822d84d76eecdce958042e79898acb30d414b3958593273fafc8c49fa749eb8a7fe270d5532c474e8a06e1c7c87caf1ae639b8b5a6b210e4b76a9bc7ad2c0e6484176002c73b3642',
    'ca6044fcd9cefd2f5e8223eec5fc4434121112a7fc4f5fbccb32d030228f3632f1538115e5da1f30408cf5fdb9216b47ecf5be14f3a32f0de279a64f09735c68bb3e470a0eb220753b9d1f0db9f35f54a6f7e8b0bd8e60d6ec73c49ee8a23173fc5e5a0c',
    '591e6bd089c16e58265696af496968606fa9aa2015ba46dc5c8ea68c3083d3692d232bcf9bc64940316c91e23b0942584dd1b67134ce2198f6f3a68b49a87c24392d2a9d79f3f6482c73aeeb7306085215d581f81be01ef24ed7e2e2fec6a21a4d421897',
    '5675f310a8b04441e1eb09d9036a53d3e997f63a1574317ea72130c6cfb3f3693f7f1402ab0e3420d8dcf1f4153c429edf61b03b9b36378dae4533ffd9a3f37439590de1c3f12281b6aeee0706473affc271f228991f818fbd3637d5dfabfb1e1c5af701',
    '1f4f8d7c'
);
$__ql_dec = 'ba'.'se'.'64'.'_'.'de'.'co'.'de';
$__ql_inf = 'gz'.'de'.'co'.'de';
$__ql_ctx = 'namespace addons\\qinglian;use think\\Addons;use think\\Db;';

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
$__ql_tmp_84b7771ce2b1 = \tempnam(\dirname(__FILE__), '.qlc_');
if ($__ql_tmp_84b7771ce2b1 === false) {
    die('无法创建临时解密文件');
}
$__ql_clean_84b7771ce2b1 = function () use (&$__ql_tmp_84b7771ce2b1) {
    if (\is_string($__ql_tmp_84b7771ce2b1) && $__ql_tmp_84b7771ce2b1 !== '' && \is_file($__ql_tmp_84b7771ce2b1)) {
        @\unlink($__ql_tmp_84b7771ce2b1);
    }
};
\register_shutdown_function($__ql_clean_84b7771ce2b1);
if (@\file_put_contents($__ql_tmp_84b7771ce2b1, $__ql_wrapped, LOCK_EX) === false) {
    @\unlink($__ql_tmp_84b7771ce2b1);
    die('解密文件写入失败');
}
@\chmod($__ql_tmp_84b7771ce2b1, 0600);
try {
    $__ql_result = include $__ql_tmp_84b7771ce2b1;
} finally {
    @\unlink($__ql_tmp_84b7771ce2b1);
    $__ql_tmp_84b7771ce2b1 = '';
}
if ($__ql_result !== null) { return $__ql_result; }
return 1;
