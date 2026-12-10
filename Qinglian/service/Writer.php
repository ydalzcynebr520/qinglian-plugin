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
$__ql_salt = '4eeeb4b1dc9555ec77b1c8574811b2b8';
$__ql_parts = array(
    '4bd646efc6e05ad44fc47a289c2cebaa5a7ab3b9bd556a2bd103c9a361534efb85f24e0010e22fbf370f6f51548ed4c7845a09f0b545a43cd8c7de6e7f3c63f866e981fcd1cf68c14716a63e658be5b56378becb2443a372bd04a9a1295839f741d229f4',
    'acf528c23ed046462e8abed1456faeb8c437305eb113dd952b2e65e6501327060fc56a02300a4932457eb8c64c6fc1e8b98f285ec5ccb981804e65c450108311e2c73adb51e17a589767caca28a317bcdc3e7371c012d83a6070260a61fa691edeb664d3',
    'cc44ecbdd20f3866bcfb8c2a8c07edac87852b11c6c2c66dcf73e05f41239b46a937ec029bf474429ce1291c27d0ed9d486c2bf7b6c1a933b18ec26f4534bc33e984beb4ac08193ea0e893323607dc9b385a29f9a6caae77c495bf875850f276a65413cf',
    '2b5588a30d5cf6c4b9125245bab588552607fde015e659ce81afff96598850103861bfad556c90bf99690a4694bcab6a0c3a0ada24fa1ee8e4bc40b5ff891f153a15acd51a38d6c2a71a0513adfab074261b01df1ca83abb8cca12d3fde943031768c880',
    '6773d6c8cd4f9466f305c356624b470599376111fafd5dc57b29675c4e9df1f443982cf6f26f9874d610099e715869284ef0411aecc384e95cfa9bb553a3e1c19c74d709357eb455f8fbdfaa7a5555246e0c6bf8cfd580d09df8be4b5aa3d2cd5ea136e8',
    '2ebacdae655c3bbfd6a6ac78b91e8050610d9d2f9533df8688d9481fa1be6d4407eae7acfe6e17dbb784cefc852fb5460225a0fb7f07daee94c5312b94c4422d0c7ecdae695723df9f87a16191698a4865379e5a7c29d5f583c03525a4de3f440a94ccb1',
    '3f12dab3575b604d57477e3fda026ae955f9c97264ad2ae687ab0fd84c7fcc550bf2f094798250d35d1c6b2afcdf79d28c33958a5993e806879441164b52aa96062ed96b59578c31742d5124f5ec7afd7ef9a2745fcde0e77480db07427f9764e843e8ad',
    '13e2ee9300bdd89a5f6ff373edb6f1ddda3e768cf101b76c6f3d45f27bb47329300d2eb4d7a5f2b5585eef71ef6e4cf9e63b8784112dc88358e222106a747e2c0cdb25cb0a7dd5a98a90fc8d22640a43db2b6d542f24cb8761fe40f072c57a2ff1f4fd93',
    '28e731d6b28d03863995761efb43a0b21378f28fed137a1e83a8a84f022349ca50fa08a9f0a63db31de670330d3ebd9b0d30c8929967763b9ce8ae7a063a26e7229e58ed92b4548209e943ff315b9ba85331c9c0a22c3b207e9fbb472bfe23bc24c51fcc',
    'b0af29f723ae62242c8eafac43620ddecf549a27d8ccc08e4d253e1227e8260bd1d854ac77c96f99337ed0a4466ea7e316298726b002ec964a3126f0350053f00ac7419f2bc973903a65b9cd327bf9c1a24a983bb1efc79e6f51541b57012906cfa75ff8',
    'e865ddc6d2135760e0f2ad7641d31fcc9f934635befbe37ee394e78d477de75d0c68df25f3d563451a18817dafbf11fba77f8abed5cfe082e19d1573603ce44bf4773930d4344e92bc0aa06553c605de4c8e6933cfbedd8019b5bd884e6ce17817a70430',
    '379af8b8727c25dfbf4a386f180fea495f8b861c6d2e7c01e5d0920f71e99b604e8fd0dc88ab21dfd148834a24d9049960693cf539ff51eededd6bed71dd9440a34ccdc6558619b5da72a85f23efc8527b394c193d12620620c578dd66e17c6a52b0d6e3',
    '84c5061d0b8fe3a0f86d01da78ada657a563d0470a0a990ca02edc9e9f91141eb6de670d1988ee92f95732bfa79f9f54793e94511f377919a62abca29ecd2e4ba5cc4f0a327ef1b508592cd19da0a0429d4cd2266322c135921bd7b0a68f02fb9db9620c',
    '9c38265abe04be764d67510d53d853c806de45cb42c67c18778fc59c5371a695047e2a2c9fd8c534166a22f61df73ee1c2d52dea1fa64e394a7fafec6d83eebccc40622dc9c2d07570666604531120fed4bf57b0369d5c1b515eac953092dbc8a5167715',
    '8ecf7521eb11f1b00dae00d06eac267de585350c0c1f61bae94fc383d4084f02caae5f233a0de7cc19dbfecc947d1477f76d38e5ea257db4050e76a66e0ce907c1dc6f42ee16f5bfeedc3bdad08901bd078845154d3a7670f02aa5759bf554f371a69b46',
    'b7ae6c347f21911be6f66b029e0bd67b5ad61d217bd64416036caf8d03520bd4a894953e5e4c624be40c70db63ddae8782b60efe58bf41ec1595ca98f230f6a79194aa578108b24e08eb7f175840b9886ebe08ec7e9e23fdeb6ec174f04504b973626051',
    '79445d4a0c0769d77dfaab6d5c6a08077b811e19fe8b9a733e3229b28b525d4b8f1d8a4b08097a00783da6c763c1d50c80c92cd7ff875c6b0f46e8cc60a3614b5f2b8c3f08de93f679dfc75382b411dd569feded00c09b6dd34911bc5d636738523c794b',
    '090b9b408f6fc8b2e39818349dcc6905169deeb92d4836d88e8fab62a669d5443815b43cd21fa288b6e402288dd6533b12b7d197315920da99d1aa1fb55bd64e274fbd21940afbaef0da2e19d9e866047ebecfc529483ae882b18304b66c9f5a181db93a',
    '4ad082915b5ca9b13485f29c0c356936aabec588423e1f1a3df52214aba762da1fc9811d1e649dae3a81b1afa82f8a21b4e3d099226c4c0d32c8200003d11dd9550598472e65cec13658aea5a81d9a5f05edeb341e3c4e0b341a3ae5d2ea58f839a69844',
    '0a58bca8fe47c6967e28691580b7904b32252bc705cc3ee891c15497477b4d0a2b5b8f8a36678ed28c2d4210afd0b166020936d253c005aea4a9fba54f893a171a38b6cd1f54cb819e6573348b9ab0574f2116ce1fcb1ed0a0b8f79d149170242570b6d2',
    '91ba59e9f0d4bbc2214915b8938a7e4fb054a52ef0198f2199f8e5948cb406eea7ae3af1e996c1a2200e207ea673c6efbe5fa633fb23742291ff8bd9d7dd23f67bb329131f75e26ef22f1cc076807a498f13b01df4fbacfea8fad092d8d6223f95c75709',
    'ca3ca579e62af986344d641f471e4e14e1eb510888b375653f98af034c77f2b82b43a05ee8d1c0a63d4a56f348e28c1119c04cdb61dc6e623e8cdbe84e6a19c5d7508544b91bbaa75a584acc532d5726c6fb4ec761b96f35446ec0e1619ff4d5af4f366b',
    'de28ab9e677d3aac67fe62d310e54dde64df4c539e91adb1495bfcced8559663acf0db7e3330492366f23312b7f843bd2ec26e3b6090e6fa61a7efe4a9627c66b4f0f7784a5b580e4a0a46f1b0b55cab79c78855548cc5036785b1debb592c490bcbe391',
    '766a80387d36733c3ce369fa84f3ca865db414d46f841615f96c9688f752e4948ea99ee0a92c7041ebe65afb8208aa6b8b9bd5d581c43e1a0a766273f5f80e707183932e7a50b03940e957fd8e0abac98370e6d894b74e1ce76a9c54e32df5b4b35a67e0',
    '7ec24e0bd7c722e24ccd96923c63baf2245b0d9f1342225c0fe0ca62774025fa42115c05d2c73ddc38bd444e2c3ec0ab505516d6d42e8b65d817af9946314a101ff059d1b9ce5db33c08985a8738bcf25f8f18bacb3d8d54d1f3da833f7b450247e15ee5',
    'd5d6a4275af7c35662c706d56db31ddfdbb7b85eed1e01a9aa53881fa721683931dc70fa8dfeb2636295e7dc887e3ee64260bd95d749d3a4697456e555474e19dc2269ef5ede847857b318eb4b9ee5fdf95e9e5e013ee6c2699e8a3d563d6940fa1684f6',
    '0261540d012ba3633209bb8acee0da197fc995ecdc04d8bae0d0e6998289fa8cfa8e414bf7556c893254c09d8bd9480cc2ba761add34ffc80db92f9cbf882281e4664fe3f2f1728f1b4a688d7a032311617d5734f8130c64fd9835bf83a4d874e58235ef',
    '4780b3c57985b6e2ab2b7d3bafe8d6834b6545eb31e9510e0adb39d758d08f333037b0a82385f5b3ab50735cb414b576381b57ec241057df03a861ca34ff3f2d3074c99b3a65b1b8a75a85229ddfa8751e2f2c136f14410fb0a52ea86bd95b2d4539ced5',
    '0d72d9ac88206408e8e990641f3c43d92ff044e6b4994bad10c5822d3f81a7953e6fd2a4a93911269ecb94212718338c3bb22dcf9a9539b3'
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
