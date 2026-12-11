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
$__ql_salt = 'd1f7dae6bda1d60ab954355b23f8c514';
$__ql_parts = array(
    '931ffbb7fc6b97394e62033f5492269fde855e2af89afd5ec3cabebf2a6ceca93dc313a8ca6d724e4675ee5a9c30bd820065807ff06a0f4dae06a9ca88a305ae9ebcb8b4077c294c567017358d31ac9cdf83535ce168109fc7c9dec5627f17ad7923f0bc',
    'f25867493d32d55f7630c976c16a5929ff72c531e3b8a8b1628703bc88e0f0dec9882d892b68d23b6d5ccf81c86a4679fa5abd31cfffcce5896703ee88e3bcd91c827d304a4301514f55c585ac96702d176bfe9ed2b9ad16294908d899a9aec61893a338',
    'd5a675d6fab13dcf4008e1994dcc5ab9712c4035add9681b172625377b10daabb8d17509f3ce79eb20dec4ab62035ad032454053bdda8b65e93b7b277ffff9bef8e6439be49a54f71cdbdaa173cc6fca42573e1dcdf19021fc44864f8ee3b3fb9bb68ec8',
    '632fb14e91673b53f445bd7484c0b3b90d60dbae4db79086c744421f4c26d5076003fa44d9772950d42e9573aab980862351e8845ca3e3b09e3701000623a6fe626f851c962b5b51e63d9a267f7b7b980d44dfad64f5ef93d62d4f620843c20c3ffef179',
    'e3806f570c940757c5fcf83259a425d351e22cc93482a07c768fea439673cc89c79b916537b40341e4f13efa4abf0bf286390cc222c04158556016ae8b4ddcbc207f6e9af4a12768c206ecce41be37f6a6dd223005aabd7194523354824debb8daae8f77',
    '6fdd427b5719701bddbd4e26f16f490827eadc869099668dd0ab71da1dc9c4d346ad747d300724ff80db2c52bd5e6c0e48d2e1ba86a54be5bc9f08c618bff79e51d9427b531e18fb98e03f2bd9343f101bbcdbdb898350decba6fccc28e9fad343bf3f80',
    '150b0dcf80b442f78ffe33f7109da774585b44899c7f2fbb0ba0ca6709bc3784d92be3f062a9322195e926d236bcb88b81911871a179f19b0b9798a50aad1dc3d0ef0e4782b02e03bcd818dc3bafb7606f5b2b8b975ff9b2f08b867803bc2c75fedafb09',
    '4c49d065388c9d62953432eee41480e622d46f11750e2edbaa02b2e36d6d688d372690861f54bb8d9e412ef0e20cc5021ed55e1995221df4911d95dd80ad6990d334877d42cca051c41339d42f06873c23057849ab2f12f8a841cbfd685c6d8bea1b9f65',
    '60b6f87ef86a462f2c37ef3553219947976b4700b040e50bb9cd93ab393ca79418a3c1f1ba51fc022848f51c4528f45691337101d42ce96e928d81962d51c4b56aef91a5d83f1533fc43c21869099651d736704fdb67d011b0d6f0a30465c5925c98ea84',
    'fa8c68862a48eb3b7420ca95bf6d744d16870d5aaef1b3aa368e1cc45fbdebd317639551762bfe826b50a99dc2615274cf761c53c6bb17b2319a04a67dd51ea8c074805e222bfa876247c074b6708052e3950b4ec3cebcba887af6c98fd4e0de19942285',
    'dfcb6acf0af55c1b5cf706e77e06b2df91647b59f71281502b4b9c457df824da1bc6682c2b33582e960d3a0c701a7cc89978b7a2dc36824c29724eabaa3927ecf3d9ae29fcd265e940ff1bf48c1398cd6269544fe6277f4ed16a8650940922bf10098329',
    '8f402dadee7f8070027dcb3e0adab5254874e8e6a5e3c1c92f9b539a68471e677669d5910cb08c701083105b0e102fb547921acb81d20c16188aaa3c684305476baed89fd991944617951b4e0dfadb2eb4a22ae775bf1bbed6a2354c733ffd617a4acf8a',
    '00b8a1ac48ba6e8f2afe34f6b1d4482ddd3007ff54dfd69f9b945fa7e7eb1bc93adbc07c5ac563a52b14ff237eb641fec1154bf959b2b692b5883fabe6aff9a421d1d87b71cb64821a12f93594b93e10e5f70d5e1dc77e7689796499deed2df419c4cd7d',
    'd593998bb4a5b19a1650f3c38ba90a00d049881e372cfd2f4f29a091cf663f26bd499539d1d19a104d5104cc55caf7a9fc52707f1a4ccb528219b641f178774b058bed4097e7a399774dc8ce8bc0d5c60a6c16394343dd34793cc190b4859237ec710c48',
    '786e8285143acf664577c988a40fe300e8dfb813540d98ff6d5c3e149153c4efbc8f947f4126c99a518ab394de425506f607b5fe3207840d81010b35a74f7efab3618466153dd395268976829a36404006eec80e15148b4974255ce6da2abf0683976862',
    'be974ee2c7f64af31cbba86da16d4992b268568affcbaf8744a11a5ef5dddef0c1ad3708a6fb19031ea1b3945c7b318eca88e5b5dcc2aa5d52b83fcb04ff030358ad0801b93fe90652c6bc5867a64681a660e3c7faa3c88c2ca3548706eaf1dd7abb4207',
    'c1f712f2429aa68c76602854a4c8dfa0ff74c9a83db62f642cf134d652bb3b01c7ee45f34e9cbd637b9f2dbe9b530a93fcccb3663cbaf17cddddf5f0898a3f0197e043074ec3546d7a7d4c6aba5ed6c2d292725c3b852e7a09dadce084ca49029a0f3ef3',
    '43f8da8182c949a9bbfa2dc919c7d49653c2798c1b390134b5e84938ee40201c7eeaf185dfb92f9fee8e3bdd09d9eaac57ec46a607282b3ea2ba4c49fd0e1f166db400a09db076b5b8b817e45debdf933be15cf81f390d04b9da6156fe3d56025ee2fc87',
    '3d2e0588834ad28ab880892dd360f445d4f9b8a43b67fdc485aae9bce192211d282706347642d685b6844a1ee76a1752cad49db55b55eec37a17ebd8c9645e1e526b0f4e6643a57aba4d4534e778078cfbca16185765ecd56cc5f1ad184f9b7f2e480f4d',
    '4206f5417a546b05b763de24b6b6a3a7f93ecd7d3d7983a0c72e15165619d00163019a5fb2742341c962d521859d86822972d4840b95bce6de463e084e2bc33072267b24a3476612d72ae00599d3837b583af478577ae378da333a100933ed2b6d0e7b17',
    '15c5b47a299f30d3f70802147cb160197825600636b6ce70a8925c9be48e0fe723b1d38230d93673ea43eb5a6dcc2839860a5ffb41b0b16f909916d29f83eadfffb0e4a45aba559f2822ef1c9de75c1fd766f5552ad8699399a05199a06ceb9611bcbe9a',
    '098110a6bcb12cea6da402d57fd519ec276e8e938351f65c7732e85cc872ad49e8761531ba0ad5ca64a3f8c18011c3e9cf9d8b406a36fd5b765ec46fd25f7e341cadf053ebc0e7cb43712cf69bd610ce005e91546a5bfc4c7c5cd776e5aaab64f4aacb3c',
    'aca9e0ba30661cfe9fab1b1bd66a90335d39d55c562fe89ccd68915d119a2132dee1b0da5c97ebd59ec7eadaed5b82543368f3349832af53e59ca653f08def37e6e124d44184f6dc92dfffb9f69a99668861f95e9c36d04ae37a5c4dfe96bf3cfd06b8b5',
    '6fd32206b5092804f6c6aa6d938d4d7fa5624fcff391cda436992b5be9d5f9f85790fc2e71e32b0931c3996c75662d62c37d0ecefdd1a5ab45d3ef80eb2fe34c789a31e0c2ffeb11fabc946a89643dc0cbc6fdd318c295ad289f31870dfae8d8bac3452e',
    '361303d311745f9b412717896449bf47a0507430d29db52de5ddbdc6806703ac8ac415dd18747c213557c9557490b996d45a6b4511711894aea6c4bd3d9ae8c667a51009ef719c4a316e15414f96c547e39c61290a621a25a3caad9f3854e3d47fb413bd',
    '249552744b55425d9a5dcbbcf1b0b450227c436bdff7ce05b1ac2acd5fcc2101f7b7b15b9860334c9a6ff2b504899355fb9332c405cc0808728b34178df613e12675a8666780017f9f5141a6cfa96c6e3499116bcbd7f9de728528ef8ef020f83081c55f',
    'fb03c9064911ce4eb61636f9872b6d48756462c8131bba8c18859b71b82637e103e8bc444fe78520b647292eca36bbddb473817e160ba17e558c6a747923dfecd900ceec1a4b771a975501febb48b0e093b08c90ef2caeb2456d6c87bd0719f9d8e4a8d8',
    '8f26be6cf5823b71f268122ebdcda9a7243ee3a179b418c6c058781e4d2e161c688dc991a7827c24f283e88dcaa1cada3f84f9a25cbd12b7bd8b202b315dc6266852b096b6624827e67d1a4fcfd6d3d955980ec937c908c7fa926b4d7a33ea268d8ba35c',
    '89676e3dcb4dd137daa2c5c02665e58b67c3fbbeea740c1e0b1ff944671ba07ac26a7d15ea74a419b4c0c1051e81d5d68301f297e4787618'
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
