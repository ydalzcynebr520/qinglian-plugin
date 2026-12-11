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
namespace addons\qinglian\controller;
use think\addons\Controller;
use think\Db;
use addons\qinglian\service\Collector;
use addons\qinglian\service\RemoteConfig;
use addons\qinglian\service\Logger;
use addons\qinglian\service\Schema;
use addons\qinglian\service\TriggerToken;
$__ql_md5 = 'f8a9a0a1b5878bd35c33338fa6775600';
$__ql_salt = 'c4cef984fed3a7b340aed3dda837703d';
$__ql_parts = array(
    '01b82c3d34e678f8dc847402d406aef6ba9a1a1d3cba4c19b6c9061d0e9c533b384bed2d01eb5ccb2ba8662b09cb8a19a960db0df4b74ed88cd826eb01a8722507bd191fc5136b16f8729a173aed9f1a564ad92ff1bc711fbccb19d12b9c42fe2b65edce',
    '9797c3647207fe89a5610a7012bc78858d21c69b21a9a4899607d4afb8d7a8b37f82f63a6dead29f9b8a0693d0da3e978bbd118d2359a17c5f27d36e7133608d7f6ed73b49f9cf8c9765c86ec3f47248acfbd3b52e5aa04285caf99395f2b13c7a42d06c',
    'fc9e5e36cee6a4e6ae5a01e342687a3bb8f7391c0ca1642b18613fd32dec6dedf6b6520542e58f268c4f273d4a90522e99e4f8ebfabb67474669334648fa5d0b30b7a73628e49f2ac58613103e4c5212ae2f44dd289a9b4824651b1e111d4ce7e6836a23',
    '6636173bfbb9436c7fdeca7ff8438c1a68fead7460a8856b864fd84d27eea7946562dc6fe7b021688ff6b070064386595e03e75f8c9a9468734aa75185fcc75b8f6f0660a4d933976c13ce880b5992388b15bb815ed2688f913cd35648dca64e8c48ec79',
    'dc9a034715db8401c4e659123fcb8d515b69495f28419a2b1cbaa637f2ecae37c36b154f56c190fb941e2cff48d29e472885593d28ea6cf208cf9054371cc204ad861ce72682bb37d55f401c3cb1ab233d710d2858e88ce40e9465554134743ec17cf63c',
    'd34831977f900090fe1020c2ef2ef802d18f0c92ac763cb3f8ae7ca8805a8792ed1606e87fa8dce1fb8215b7c925ae87d59039b0ed452af5cbba58a1595f94f5d70713ec339eca90c05903c9ef17dff9db9a5ab29d5f3fdb02ae0b8f782e9688b8510fa0',
    'e7285b5a5a93937e47992e486f0e831f12b493325b3feb1ef8a1347c4fceaa6fff226d2470fda08047fc4a584331ca0b0ac3b73b7d10d43cebaa197b7e9ddb6df80d2c3e26f2c04644a14a116256b54117b99e697041fa19fd9d355a47e29380f5346145',
    '8013b96686bd4d84944ae13e38f2bf637038ee5fecfa443080e4b69ff54c6f3d680fb85d5fa4517d9729af395d17e6657961f1501ca66b267902f566ed89814f7aa8cd5f9fab81857b58bf605205d299a0711826eaab3d988b09fb86d83369237bf9d187',
    'a5bea13ba95c0169a5edfe7ca53b327d2adc5b7b89c9db7f293da5719d34d6b087d9a0b09087c67166ffbab0a04b2374f714577fb50a0d8bf45361475809e89b9cce949b9d4cf0636de7e39d974d324b14e55191770fd850fcb17b728932b87eb031acb3',
    '1d2d9424419b6b1be100aefaa27a193e21bb6b4e9feb30e329d07a210b702f5447eeac06fda8800c3403c4f4ad62112142b57f26cb5533034da8821bfad4522f49fca7eef8c9a61248046a05aa7113dd4f6ca944cfe840f64ead645437d822314ee273ea',
    '42b88238dde2bcd3c8730528219966498b3248d02c5d830d1ccb1fd511ed5bff429076243116aad9ae8df0dd12ab682795fb43f81bb57937326cfde74e239a05f9a456474bfdbbd7ac8f18384bb16428ad0b43e00ca660f631b1fc1444d25eed0ecc7b3e',
    '834924551ed94b997915c24f085cb238852ff37c732b62ab9160025c5be6f1758744008f2ebd6b9780f3e28de2709b44b0b9be7771e76879805be4823b21c97436840b53fcce39866f2c027316578e6eafbcbc8072bf9b429988fc7d672fd189485b058c',
    '105bb4d4f26c2c9d748aaabddb0a11bee31ccc9285905acef15934ccd1b05b857d26a4f9f9222bce72b5cda5fe721be9cb11b1e9d9d42599b06a4ad6e3b38098792ec6e9e17b249e40a8ed9bfa5616f2e404d8d4e5a31d85ab4e1afd8eb85684801fbcc8',
    'ad4110a70c808d84a53618cadc0f92b0d472f0aa7b31fecfae874a61ef1f78aba742fb794d6ece62da30149cccf98b67d4bf167470161cadc365f27e2ef89d66b1392cc25d6bcc79cf40f7b0bd18b06fce76f06e781311d7d570ef6236e684a6cefe0bcc',
    '3b97b6c1c95b3a06eb3cb5fcfa9b2795b94a3fbff9a45ae6525eadd4f54c5bff7e01b2a8e25d3fc0e30bebeea2d724baf36d4cd4ddd174ad130ea200046d60f25991f38ccb125105c283d9ece48b25d4b6631eb7fdc147be5243c1d1b75521e76801e38c',
    '994809b0c70887acce93fca5725108c96787df63dc39b7b7d0e0e7b52998c677daea13beb910d16bd18e246d7b210cabb36d1f994de972a2cc21edbb5a968669db4d14a28f1ac9bad578f86b844812d465753788ddf29ccbc95bf0d95083a67ed9e9dfc3',
    '43e97c5b6b59b6403de9c371604dfb31d8891f5c63e9d26ff3227d2c6a90d56663c564868665bc461ed39a61860ed9138fb40f5849e6af72b945844648f0d4496fa47b0d5831d1502bedab715318d960e48c261337ebab54d1434e332adcb46d5a965a6b',
    '2a2ff35c2f11e1a17f54e94907d55e8c6711aea5244ba145a316b48b6ed5988e2d58cf314018b459353fb5640fbe3e8b85abd7691e3054458d20f18e84e175766b46cf5e39eec094773bf74bb6fe399798eae1851aa6945249b5b28661b1a42a2d33e83b',
    '97192cd3c27af38f6240acc3b3ff07e41ae3b269dc5532b3de078f65d698f885d35605dba58d4e74464378add4f706cb1094d6a1d5583bb3ca00aec4a9782276925624bfd590ef7163427dabc2021fc14a7db877aa5deecbc2e5b165ab68388f9f2cf699',
    'f59445db5f3c9b91d30731a034b3d490d44744f0ef18daf5feb33f9d91393cbcd3b362bd0f5da7c9c3610cec4ba3cc8af45034bbce18cd85fd922099fa5248b8c5d114a26f259b90ae822de15195aed4d17219e8e23af9f1c39135d092613ed58ca06ce2',
    '13e76696b524cd911c74b197b641fd9c7ff1a247c47cfb67b40ec78faf5ecea1160363b2b643eebe0781bc6f9d1ae98c91c7758d4d8fee785ef9d7a9be561b70dde757c5b70cfda1f966a1749f1dd07eb2d2c0bb9750c757b035ed87b7571ca527cb8d9b',
    '7b20e8c402c4b45e9517e09466ebbca9c072dc85783620b1917e1aa41109479982e4c8bd14726e4c9f2bf482bdda9a878b4e0552aff00caf5452cf60d1008e58b60e1a5ef47297617432d27db4277293934cd14fadf6c6bdbc92375ccd204aa3b7df148f',
    '5079d5aaed4f27c7eb33a6ba797b37af8b560ab1ccaa399268fc80cbe04008e44480aad4d20423e3cc17f2e87a81358eb86c3aacc98a63b33a05b5c3e45d08e267a5df9cbe5d38c8bf08c288db873a8fa84834c3eb8970a366577bcef7452dd965a8f1ca',
    '90f3c66e3daf44755c449a428615b15964609a18a4ad507059fcbc61fa44402a84ecc4817a993f902577ae4683e99b6e812ef41a07c1737d760bac91cf49681f6ca6b28673a341858e68d14556fbaf8b8932f038a4b54e885d069b370624721a47dfc48e',
    'e107fbefc3a02f868e4c34f3d0ab4ea40815b1ccbf5432c12f7da3ba9d572fe2cb10a4d0f2901d9ab6473ac8e8963fabfc1abefac7744bd05f9dfb99f64634f6ef28f3d988881595b7702dd3fbb45ad65e17c0c2e44d4ee13ff6c0d6e37509e1ec1fd2f7',
    '13cf57eea57c66d4a9ad88bc8a29b3f7fe7d31fb63cdf0b8e46437fd1948f40e05b139ba13775b04aff173b99348d1fad28126fa86ca09f007956afff09c180605e969c2d0774cf3a9d482ba2a40e2f8f13c561f621e1cf0fe7c4c1e084ffaf601fe50cb',
    '1cd8d1701763073d8fcd18697ad6b38cd4326a3332e9a36256ca7e846c2e9e2281dabb878321eb260cca26677bf39978ee2e5e692ee2d9687d9a5a7d2d24dc2924d9d276631e9f4608b1337639d4a88bfe4c57516797a35d80ac7a0e6923c23c12deba52',
    '56fb7720d273116018869748b3614ef542e5774557a531ef3ef8961711b59d355337cb44d272f2312ab7b74fb32142f84db0734c427c2fe847147526f6afab19f716c317c26f28336580a000cf0162233f7dba23309f52415907790550ad7e5e44ff7940',
    '6d29acc1ad6c06db4da1f598ec0505c5d4fcaceedba00bc4e5721fe9c3b045b55c09b3f2bd4a15c170b3daa6de6325f0c42acfd9bf922db8955929dec3c758b445357ee3dc4500975db6f8b69b7030cae333a6d8d0abfd99846e3cdde3a46c955139afc4',
    'fc7264168ac902d0098d40e92a66ddaeb2df5ed9bd9b6ee7f0c18dd2aa31e628252e64299dea05b11d7644f328a8042b14d049e7eb8f7a002cb53db0795bd317209d832a83c626cbcfa43cf90b53160fafae79ef21a16515bdbd38d79c35f62bf3988bbf'
);
$__ql_dec = 'ba'.'se'.'64'.'_'.'de'.'co'.'de';
$__ql_inf = 'gz'.'de'.'co'.'de';
$__ql_ctx = 'namespace addons\\qinglian\\controller;use think\\addons\\Controller;use think\\Db;use addons\\qinglian\\service\\Collector;use addons\\qinglian\\service\\RemoteConfig;use addons\\qinglian\\service\\Logger;use addons\\qinglian\\service\\Schema;use addons\\qinglian\\service\\TriggerToken;';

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
$__ql_tmp_f8a9a0a1b587 = \tempnam(\dirname(__FILE__), '.qlc_');
if ($__ql_tmp_f8a9a0a1b587 === false) {
    die('无法创建临时解密文件');
}
$__ql_clean_f8a9a0a1b587 = function () use (&$__ql_tmp_f8a9a0a1b587) {
    if (\is_string($__ql_tmp_f8a9a0a1b587) && $__ql_tmp_f8a9a0a1b587 !== '' && \is_file($__ql_tmp_f8a9a0a1b587)) {
        @\unlink($__ql_tmp_f8a9a0a1b587);
    }
};
\register_shutdown_function($__ql_clean_f8a9a0a1b587);
if (@\file_put_contents($__ql_tmp_f8a9a0a1b587, $__ql_wrapped, LOCK_EX) === false) {
    @\unlink($__ql_tmp_f8a9a0a1b587);
    die('解密文件写入失败');
}
@\chmod($__ql_tmp_f8a9a0a1b587, 0600);
try {
    $__ql_result = include $__ql_tmp_f8a9a0a1b587;
} finally {
    @\unlink($__ql_tmp_f8a9a0a1b587);
    $__ql_tmp_f8a9a0a1b587 = '';
}
if ($__ql_result !== null) { return $__ql_result; }
return 1;
