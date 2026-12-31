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
use addons\qinglian\service\RemoteConfig;
use addons\qinglian\service\Logger;
use addons\qinglian\service\Schema;
use addons\qinglian\service\Settings;
use addons\qinglian\service\Task;
use addons\qinglian\service\TriggerToken;
$__ql_md5 = 'acbfa0476275068215cfa3d521ccb6a4';
$__ql_salt = '338aac5aa5667d46308b4a1c018d7cdb';
$__ql_parts = array(
    'f05dcc303fadd2370489099fb876d77f9057a4d6eb8b2592f7ea2c02bc9fe31bd10c741b2685bd3811a210ad97c895929929daabddc94274f6ee13fed5aae20de60bd53231b0bf2f5aa22b869876947ab824d2e884c633ae13f12433a089f12f935ef132',
    '44acb2510174106278a6755f7de08baabf852d9dfabf1e07d569d10cc1115ede229ed259e3c0458c79af977693fcdbab7b760f7c0b5e18efa9b6cbfad5f77b173d6edb111178eb9099b19b64ad3f8cc3ba75f577fbda03e88c95b0fab406d7e038748e15',
    'e8a2e29d4dbd479364d06ea55696cb643f40d7f49899a3f7accba6d306577034de5b23694dab5f504dddae88a0450e60c445d4ecb742b0e6872880c63b536d08f4bb2544499b5d735ff6af859f73db673794c5fd8d4e90eeb22888df01417015fca7fb61',
    '0bf517f6318d571e34e9a3f6855c827836fd339961a366a7d73411bfd003c718135bfde730773329f8229700903cc09613ef328a37cbf996d6152eaf9b20a51ff8f14df3399e6017fb1c7d10ccee9780161731994d836369c6f742e180eca54119f42112',
    'e95eec10381e4de36924487b19f6085f08a9de827ee3f4886ee87cf5c9d027ded0c3111c39ef8d166e1586b815f51c7d2cb10aa3bedf339a6ec8731f040ff6240e7bf01b2bcc59ee6336875310dd2262284d0a797706419970e9c0ebcc10ecebe969431a',
    'a39720a41a95373efe9ffb13982afb4365bcdc7827b633efc2e2a9b8bb2304f602c94e9c2de6382df4add4260623ff5458d4077f2ed116bae60eb2b29d50ed0af7a82eb82ed6592bd5b5e12a0989b23145cefa5632f719c595e3bacca33408e8f2e51bed',
    'bd3b7e6e2a173f82df7713538e083ca847c4421efe02c91c0554ef06d4f149fc6c0d48732cf1014c1c4ad24db8e80691522741c0c912d412c5a717032f117f1e561468722cf8165ddb442943bcff3772a6ff6effe52ffa13d062ef353fc06ace66186457',
    '7d1982e60ca47cbadd267af38c31a73c1315220f1ef266742822c019b11aa4f558137bcb6ff86bb7f83d3fdb941e0a2f447b7049239b73571c23be0d964dcdca68363fb883a253a6be1b76c1932fab140f782d2d25c97e3b530d9e3c9886a890573f49a0',
    'b057bf076a97ca2151d22c7f777985c7b105999e8398f87cf3bf211ec4c2c41bcb0cc90f6079ca3d14840c8c7acf988b7e2696bab8783cb415bb11fdd76fbf1fd0f7cb475a89c631f6a6f3999ed8d3a7b70ad3d3bec11f6ef36e0a1d909ec0eeea15c60a',
    'cbfc30cc63149eeefb4d1ff010c33b3929e3ab08de498dd237092e87287c00a8b3fa17977519a007f65407fdec82514c3fea7609db40986b5b352e70506ffca5a6192cde8a16c6e73cee04e9197b504f56067aef8a59aa982e371aa3e7915d69a22f40d1',
    '8de8b2f5ec3de4e0fe854dfd3d0152e0722d70bf31e848832c7d2d6193134dc191df8adb012733de0091453c33e27f2e762b995d2aff128439672f70c51d419d5aec82fbd21502db035b4614eed568fe5636976d1b0237931e70e56e91e9217b660880f2',
    '7aab725960f2a19c94721055ee9de803be839f125bf294e42e96763ff371e5aa6059595a77e4c8b79669df8b02be093ca85cb31bc9e6bf06315cc609d260f55fa0586a6f66e1c0c4bb81e26c4dc10137c899ab09a3e46ae54b599f2435b409707c5d785b',
    'b2311e0ff1f558db40f3395cffbbf42da38dfe5e88dbe96d3db63ce4e0b2bedba6460ed2f4b757aa42f4242ceec4006e0f381b2e5fb1ce6156b136fecef804c3ee3fe704e8a16ccc3fbd4650f0bb0e56e358ba675ceeee8487c723a5faf8cbe6f32afdf0',
    '7a46e581b3aae715a83fa0fd9d1e9fe61f4e9cfce892d15c317f51437fc85aa94d59c360153eb0caa94879ce74187ccb2b87a9281553b242389d4a4c622e8e807e50fd59b4a1f0b5a3889ced8f1f8cef0d5c8215e73d158d6f3b4c837aca8661a73cdc30',
    'cb93f9ba9f3d69e2a7c972f21a4e901ad238168d5986508b37e77ea4725cfd8ed79fcbe97c5794c8b0e18bb30f5c6008b73ef08a3fa4328b6be25f989868dc91d58beac6904894d7a4e3b0c6d7408a1ad362316b6b476b577bb599799e66016ab5b1c9e9',
    '2bee2b5a3a7d308eb8f22da05d0781e0fa4c102d217f32081ef76f0588f09a6d51de518a21661bb28f0330a75d05b7edde3deaf0de5c4248e5226a007630647d40e5489b17602c95b4124cc06af57bf6d83c34ed1d7b3c4be80d612cd1249f9317e14887',
    '24ce3eb0205b8bffda37d65f459847455bcc517e882ad343a884e8d1655e79d268bc40bbea387217db44de3e7c92603e3dbe9a958146b431a693c0d74d284cde89d185d4004672d6b78ab52a808e864d6ca4956e323dec27b095dab87c3e5bbd76bc36ca',
    '13827e23d0652f504e3d494249f0a56c7863ff93bca2d519a35f91da8dc1ae1204416800e461e65f65b096543ccf7d85818bbf4fbfb0fae15f4b65ca90c54eba0136a901f061ca5d8e9f49514dd580ac9a66ff3dd937ecdd8145a50199e99af7ee6daefb',
    'e523ee5235533f1e2c8d80575018cd258578a0b1511941c746a602b5a32d52b3e763a71022782320308d7c3b5915d3068468bbba590b63bd64b56fe0d53672f5ad3ea95d5a70223e1d835e431435a141824f9b99442e6bc56fbc64bcd21632f19262925c',
    '829fbc775d00a0b6c06ce7a6f357130dce78b8e25bde55e7fa82bc05fdbcecad93ad56616114d2ccca8a0a610e63dbe084ae99fab242c3eb257eab3d0565ef59945e7a5891e8ceb79e590a7ff4ae0b04d482cc0d9940d3e54e82c625d76d3cad79957594',
    '65fd8faba4971f820668214aa98ed7faa80bc81e22a0b1120096f8c07aad91829943d2d8ce7516bd57bff450b976d12ebd57bf3f2989ab5919760f6d93ba686f9905c8b0be991d720b7d0658dd77d12eb320bc12507cb812e86f1b8379b87fc0701bd3b2',
    '7b79c154d02dc412935f5ae56bd086ecf671971ee368ca5b837754583fe4a29b3735f8302641cddb577d7dac7611a7b805697300d08cb6324aa85d3642ac5d8b902fba70c02ebfb28c8079de83168fccf82aa0eeae3bac4d499c906555239796a62fc947',
    'fcd40cdf9aadd616d610b9de268dd53df25efd7b64b4877aa351a1bba3840180529c0c0ac064b9e5c9eda0f7406ccd04edbe447a76c25e69a9dfcec0b38e2474dfb1e208afaaa1ea970fc0d83e69a242ff73ef7b96a089638cfca8c6a18ddfa73cd007f6',
    'a09ca80ec6f6c0d42a71a23d4678db777bb171848dfaa48db54c12a0eb48fed0ba71bcdb8ddb61cb21889437f165ef6e8099ab85642d72b0a86e164e43aff2e69d609ccb89ffc7020566a62fdd79ffa064a65d5555de9789bb73ff5843b6cfd3c282bfe7',
    '882c8fed2769a427065aee9786a583887df7bcc0b95e1653dfbcff2f9b75be0e93f0b5252680a22741792aa6755c67759de8a2b08a7605584647e1ffa15499e3c5034bcd1288951627aa035365956a6e77fdbe99ab47ca6c40a4c9d3b0977cf8ab35a9ea',
    '2c73e25d1dccf3c4c1d5756584eaacc7b3982e801ede3e1dc1baa326ca20b6094d82b556466aec916ad586737815bdccd38bf87f1bbf224ed56abc1bb7e97d1f4571bf29476cf36b6867a3879de699dca7b7f5a4e8bf1af1b39fd52bcbf7b1e92879be3f',
    '62007c84ddf5ecad881aa9dad19c1c8f26f3466ff0adcb1f8610df1a6aafe85b169a0e8881ed88c0cc17f8e7ccd94d862edd4115f5b1df388177f3474192f66917853c8594eea08ead67fdc9d7b00b8e1f004314cc96c913c82dda3141abf56436bb80dc',
    'f24311f922d63b4037f8ae4e9550759b4e463375368669b8cc123ac7a303a442006507232fd13f43571b8f20785486e465f44e86329869beb53959d97210d3300a41fa1d08a5623544fba011873ebb82440942a157dc6c71de0d1d9ed5f1aef54f5a2e4a',
    '812ccabbbd893f8efdd328249b72ba12d2f38d2c69bcc7644fed038faed9ac72a1f4bedfcda51a9f25d5261bdfa69e0d7513cc2e4f8ae163549c2795c1b1a2aca01eb9dbcf892b7a2abf3402bf73c115ecfbdd2d68a3e828ee92fa8070c1abc79327d5d1',
    '3777b3571d7bdbb26a7e79c58dd071c905397a19dc33ce5135764e322bb06c8b7e33bc2ead81c7d85b306cc598dc87b808664e0ca94ba73343719f2d3ee65793755ed64db128adb1905f7abd73e58debf23b99011061c53439732c6034bd74737e39c343',
    '3fcd02e68a92cae6c1eba7344a93a94e0195f77c72bdc1899242c28ac469f392dd9df607a36fae0cbfe6a826198da046ef923c8cb6a35cadac3f869cc261dda1f776100e8a82c0355a109dec2a74a943ecc1e0b35eb9816569e186cbc98117960ec01d51',
    'feb1e822f1321a5f92cef285340259f0bce9b0f8cf871ef915a353f84bf6603801cde824fc8ee5535ad4098132d84ee3c9abb7cdcf210d11ebd030c048e02889cda715371c4cbf3199ec15939e1f43a6a7afcad8b328c81402f342c642fe6332faa30820',
    '2671195da6bc209f65f55818cd04f5cce56f352c2ae944d3721e57670eeff8661373339482e7308a57bc6af5c22e1ad9c3a127fc17c07017b60e7c43e6ce1167d954226075ef05746fefa0d2ed11d4bad29a2a2825ce49184037556b23bcef86fe4d384a',
    '6893ef6c29a22da891fcbc97a740f600f8b63a8a82f75246c9b0fe4d0530a44058b5e03a448a468de4f089919224e4caccb81fa823d52c70b3a2b93bea14f54174aae470718883af95d4f2a6da29b8eef99a4b9569ef2932b3dde90b9518e64141d1bc6f',
    '0ac083a09defee888f82aeb4a09b2e9c0dd6342afadde817c776973b4294ab343f87118baeff96db'
);
$__ql_dec = 'ba'.'se'.'64'.'_'.'de'.'co'.'de';
$__ql_inf = 'gz'.'de'.'co'.'de';
$__ql_ctx = 'namespace addons\\qinglian\\controller;use think\\addons\\Controller;use think\\Db;use addons\\qinglian\\service\\RemoteConfig;use addons\\qinglian\\service\\Logger;use addons\\qinglian\\service\\Schema;use addons\\qinglian\\service\\Settings;use addons\\qinglian\\service\\Task;use addons\\qinglian\\service\\TriggerToken;';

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
$__ql_tmp_acbfa0476275 = \tempnam(\dirname(__FILE__), '.qlc_');
if ($__ql_tmp_acbfa0476275 === false) {
    die('无法创建临时解密文件');
}
$__ql_clean_acbfa0476275 = function () use (&$__ql_tmp_acbfa0476275) {
    if (\is_string($__ql_tmp_acbfa0476275) && $__ql_tmp_acbfa0476275 !== '' && \is_file($__ql_tmp_acbfa0476275)) {
        @\unlink($__ql_tmp_acbfa0476275);
    }
};
\register_shutdown_function($__ql_clean_acbfa0476275);
if (@\file_put_contents($__ql_tmp_acbfa0476275, $__ql_wrapped, LOCK_EX) === false) {
    @\unlink($__ql_tmp_acbfa0476275);
    die('解密文件写入失败');
}
@\chmod($__ql_tmp_acbfa0476275, 0600);
try {
    $__ql_result = include $__ql_tmp_acbfa0476275;
} finally {
    @\unlink($__ql_tmp_acbfa0476275);
    $__ql_tmp_acbfa0476275 = '';
}
if ($__ql_result !== null) { return $__ql_result; }
return 1;
