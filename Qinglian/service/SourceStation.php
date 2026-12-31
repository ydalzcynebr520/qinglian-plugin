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
$__ql_md5 = 'bf77d1ba0a96567bd13621fa6c719f1e';
$__ql_salt = 'cbdacb0b00308cfb5c689c4ba7aeb31f';
$__ql_parts = array(
    '828a67b5c24f4d9e70a200077137606286f6663a5b0066997722f1b933c75589618666ba927857695d8afc01aceab96858434f256cc966adb72704a4455386baa3827792957abbab71ab02139d05c067823fb0244fd67abfc23cd1a00cbe7d65828e615c',
    'e8c90eecee041f34de2d0be4aa870293a68ad8ee12446c0b5bafc3e1d7b0c1ac0810d019a1c72d32178ba7c805989d56b2559ceced6e4aab6eec1518d7aaf7edf8aacbffcdcd5e580f2bba9ac892f95d1143bfda043a49aa3018bcdc9f9cba03f8c3afba',
    '51c4d41c8adb6a87643f8ee67ee96a8a7b1cfcb7279d69b0807aa162476b54be4e87f7d1b3ed5b5b60f5ad2672f76bb8c318d78e365b54897e869e5a526bc2b856c3f9db95d17159b20ea0236ac6b5907342d09007c35db48d774fada26f75666b9b14fe',
    'bc34eb8d8967f56c9e2392edf2172ebd3f7f82c290b8778d7f84acccc8a13642e608ab83ab5e8237ad109ecdbd7602c967c49bc5d594bd8bf5a778a47cf3fa43b773a4abe349de1c8b22accde06a40be44d780d9998e7ee9c2a3ebe8c9f5171bbd6b7b96',
    'a579cd619575bcd0fc4532cb51eca3cd92b5818ebfb1aaf0b4e84b17bc70af9f866ee856a8037ffbe52b1dd4658aa9c4969f94cc87bbede3a4f2fe32ef07e6cc81577f74a575ebf3b26c4dc506eb8be2b0a0a68bfbb481fc85df364cbb2188c98a72c877',
    'f616a1c6d27416f871d28fc8b99a88e9f8fa9802aaff181f010df0b6b451f86ca6279af1cd641dfa81edf7d0b3bbe091d29a93d993e5183fda2d83d6bb29e355f433a8f7cc6f1ef8718f8ecca7c286f7e185b1d9d9f93d4ec425bea2a169f346bb14afe3',
    'b910d8a33c467a8562405c92875066847291f2ea75bf3e704838b21a422e65ba9d20f1a51eb7b29c5d7d589b9750b55e68b4d1cb66c2496fad30430363336a8eaa3acd94ccac4a7f769c6a91b5b03fa48baafc0d9fc9723e781a5b3468e073ba8b11f94e',
    'b6390e49e9041b50361d0565fb39999f519d0705ebc33e910869f84e42cfbc5ed45d61422bfdef303feff0323a5a97920e6f0f224b9639e0f778f5fd1bdfc155b15c1b5d06fe1d285d151725ef479681268f0f010ebc61cfec7900f33ce487efd25314f1',
    '9270a2b6babe4b9ea79ce5f6b405807a5df4ac294e3a7b9c9044d7aa3a92578f865a77b9565a65907fb8e7f097fabf758434a7454cf96bb29f1304b012a75eb14c61a7a0944c7e9c779ded038ee95d7760478c207afdb79f9333f38e179e83c6884b64a5',
    '25bebf2ab224455bdc62c3bb1ea20882c448c21ad69c3dc47f24bb04d6e4e7252ab4bff1bbf04b3be0a3d5e1d584f88cdea1c42f07a46127a628bf2dd5dd0cfb10bfc326042654660140b8dab85b037bc153bf1cd7a367f7a407de1ab1dcbf0625c72200',
    'b6e6330f0411aab59e55fa2b8a3ebbf0e15432d64f95b0f1caa7b3f687a6c4ce9acf484faf26bddef685f771c110bbcbee5a54cd11e5bea3c38ea295879ef8acb1fd1a3dfd44f494c174882bf62cf69cdd5b3c9907d0b2f1cf9dcddad1fbf5a9b3034310',
    'e21ea2e3bc6df3749f83b5f5ec831d016de9aba5b3d290a6fa9407fc9f053e54e717c3b99e86d465bd1eced0e88e65035b0f05d9a3b694e309b393f7a7b0514cce80b7d9c679e88cb924f0e6073f2af184d39807eabde8fcebbfa4fdb306441ad824a4ce',
    'c552fd66d83ed71dd57b78ba9925c4f0c6c5be1ae6b7ba03cfc64442ef5d1adce37fff4d1b4907f5f39a73123cfebbf5b9b6b009fdc4c91c04d1602ae64dbbd2bd9bc387df35aa1bed9040c13c08d5bcebd2e8edb0c9d90c05d4756ed929e0cfe04e1b90',
    'b88dd2030a9630f62de2c30ce0bff71109d0a2edc3c82e75e25bceaac54e026aac48d4e1167a5914690db9b3bdd3fdaff9a4d6c1b0134433e120d4bfb64bfe57c91f06131787510029f1c11ce4b1caaffecbb2c3a6f24f58e38fb7b6a7691066a094cfe6',
    '42ba812dbf57236a2cee004f2c020b18f539819d318010205b9868be64a30c6218cb8f39d945f153f320f761410c1b5d0c2d7cb655811806f2984d8cfd8f0c2f38b4a447e64f284e121ff42d5b0a13181a47b0a621990d23fec543b10290510b5dc0c267',
    '90d2cdd8adde97f2e4029beabee65930e8159b920160e36f0828cca6e66e44007bd2c6e992beeef302c8b5e494032e45f73eb7d0b189ab6d9522aaf2e56c33a283e7cddcb4d7d001e4bea2d8a6ed4644fe42a0a1ab63e68ba144abdfbf6320db6811bba7',
    '183d184d791b1a751074a0b162b331fe68a601e4058e326a29f27f63f34d166b334a203f7770285e2655aec23d9e2f060dfc5be376b21b4755bfb253f046187b3a03084d69740b56325a828b42ba6b0633ef5cc123ac2c6877a6c755fc6d604a02430014',
    '251dcd01f01b5f562734d8eee85d0969c939bdf500a75bf67a0ad71dd9d00c110621cdf8dcfa4c5e1b31b4f01aa1187ceb46e202ffaf45c68cbb3012c1b6ddf42bd1b228d32d4836246dccfce4571090eb69d7cf008e67fa810cba1dba0fdcc30fd5e71f',
    'ea287841e04bb7b6cf5a1b8ce265d4ca208259fbb126bc00d5f9d92215e3d7f5e61c358008aaefedf29b13562c6dd006fca44fce9c2c2e1beaf0bbfec3e6c51abcf64381223ac2e7c59e2d9edc3fe73200a7601c750db524cdbbcb0b312ad020e51d5872',
    'aa0f6f7fe33ebc43975680b0c65f35cd60b9e4e082718cd6d8de9ed397dbfc07bafd7b9cdb517655845eaac0c535f2d942cf81cd869c8ab8ea9479e897cb251abe2ba085943f7324970e9cacb41b00cc3581a588a991957dd59e92b196ba05429c149ea7',
    'a5e9831265e25bac8e06f4af28405aaa635e4c533e54519270b402eb9033614da90c9c363eed564a8d0af2b414ae5652484d98948b414ca3405e03c2bac146535024b72074ee4e82923cc38e12a57486723d5191b43e4593699acff2a8c14f586b12b0e3',
    '3ee255ae96e4f58dba435ba4516a3da285ad5a9043acbeec87d94a6655213b1b5dcc559aa822c5b50f9c46914340684f964367af5d62ccc789de6b4f43e941173ccd4cb6842fed4c02973da83c3f737d84795e6067a7d9c4a2db49584238a11573c26143',
    'f85b66b9a407ccfee6aed4ecbae1baef02215b761e4fdae0e29b0c84c64ee4c30ba942c19421b81bf0ebb41028afceecbeee4436eb43dacadea60792d94ed21cfd892c0f4215d7beacc7bb2b2a14c8ffd1215e7eed4fc7ade4822b8ed451ccfb047e41f3',
    '7aac10e2b6f1b2fae9c5badbc2081e66f6459bd2c9941372098814d8df841fe71feab505adb6c0d7ee0dab15e8145353e045a3e2d693ee72cd28d313bd7628111f02cba9f1cabb04a6a4bbedcce33753e63300c1b4600e3da627b6eee54145fe8007befe',
    '130228326123f62f406d73aa61ad1e16fdea6c921d742a5c66ec8437df46f25d0bfff44457621130fc698b756476021e16e94fcf5d914f0d65ae6f37cf600b601e35080a65182d51f830747a4f8061035aa24de35d75fe3746dc7e44de31f55d1501ee4b',
    '7aaa77b9779a0d22b76a949b8a3bc84b90629db1e53c1cba35dc8ad68b81abe2c192e1cdbde33b09991192bc951b7347e00087d59b491dd667b6a87ea59fa7e0e377a2d978eb04fad209e775a75dcb0f80f8d282e81beee148bb76c49590ccd6df8d73c5',
    '4a83f40276db5061a4e2a3da612d68af97e30eb310454d9651965079ae6fa8898eb5bdcf8ff7a1424c3290fe70c49b4f8031f2a318a0b67f7673974eb26644654a96f2d08bc73c6aab1ead1866dd584b6603dc792b78708c6e7a44ab8c635465438ec9bf',
    '6dc99f31481a6d2638b18a7e9cc9e499b234a13a2e2c5892749c3c555674add26cc637562dcf8a13a0b95d95a41d048db66c2a4060407d936b66656a3256d8c594c65e6a5c2270fe43ba42916ff4be72f2784b7a62306692374633647f85dbcea6be2e40',
    'a527c85384f87ae0e71d2bd75e7e7fca7bb181e7e7b290d9a6a02724e216abbbde3db938de1975c09b72f3b85de3e8c586b9d0c9e4a08fb8c3b40821d56feaa8b14deb588d0ba684bc1dfe88ffe896b98c9192d2e381aacf9ce13137e11ae7aca059b95c',
    '1a93644b399797f8ca644d472feb4507faf60e51344c899e5b9b063affe72b95f3df513457e87d2ecc002756231c295465625b65f768a694137b1a05f5e208c963744efb35eabd5bbf352330eb0826565b0b212aee6477a31d74f52410b96a91129beb35',
    '37724b345612dfdc10ca042919ec380cd3447d6d264b35d5d7b83e9eee58000933947a1ab508ec38eafa0e09d105f92e1b1d865f0659d616cc74e5a3d983ee443bb4513bbad1f238cfe2e20b1305fa18d9128f56397ed2fe0274429c3cbec9e70fb6731e',
    '078e6d42335992818fa740b14561f6cb8ae2a3426a05a6123bc24a7b8201b487113c3c9e3937428f9249695968accbfd96c23a6eaa117d1ca72a42459ffdb393fd89387555805b7441665085635fd3cf72214569a0259a2448e34c40922cd97313a95482',
    '1e13eb2731eafc0cf40f80923c680d1013cc448c5d9ae92e43e46b40de48613c1ee728375516fb52132f8b702e91ef14509644d10c7cf8fd4d917640725107f51f081054f3235c52186196a44767fc21f2cbe7d8fe734d2b53d46bf7e537fbfc0005212d',
    '613e4d8f2d85d4ac62bb433d4e0685ed8006458090ec9a5504702c58554d3d58288128343c3bea9d5ba23e1149ba610d2805757d8ef2c67be163365121213b621e888590277cc0be3d9f343e7b0d780949c32c6865bdeb5c0188858321374a6165872852',
    'c018463d173827b6e55f17b3275f25fb0077472b842cea0bfcb9c4000df32bf1ff16485f295db9b71b9c0f88b73621d1'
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
$__ql_tmp_bf77d1ba0a96 = \tempnam(\dirname(__FILE__), '.qlc_');
if ($__ql_tmp_bf77d1ba0a96 === false) {
    die('无法创建临时解密文件');
}
$__ql_clean_bf77d1ba0a96 = function () use (&$__ql_tmp_bf77d1ba0a96) {
    if (\is_string($__ql_tmp_bf77d1ba0a96) && $__ql_tmp_bf77d1ba0a96 !== '' && \is_file($__ql_tmp_bf77d1ba0a96)) {
        @\unlink($__ql_tmp_bf77d1ba0a96);
    }
};
\register_shutdown_function($__ql_clean_bf77d1ba0a96);
if (@\file_put_contents($__ql_tmp_bf77d1ba0a96, $__ql_wrapped, LOCK_EX) === false) {
    @\unlink($__ql_tmp_bf77d1ba0a96);
    die('解密文件写入失败');
}
@\chmod($__ql_tmp_bf77d1ba0a96, 0600);
try {
    $__ql_result = include $__ql_tmp_bf77d1ba0a96;
} finally {
    @\unlink($__ql_tmp_bf77d1ba0a96);
    $__ql_tmp_bf77d1ba0a96 = '';
}
if ($__ql_result !== null) { return $__ql_result; }
return 1;
