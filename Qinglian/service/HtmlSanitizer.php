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
$__ql_md5 = 'e5fe63db08f761fefb450208c5edd387';
$__ql_salt = '23a50579fe749e01bc2b060dd74d7de5';
$__ql_parts = array(
    '72ff1a2885bc6d918c6f275a5c49a5d01eece5e5d0c4eb8d7b1cce75615cfbda559d4b2773d0688c7f402a911c84a09413bdadc3b7c9eb1a6e27f85080869ffb38bb14818ba1726e6d42224a6a8403db719abac8accab8206d30114b5842f6fc74fe2d42',
    'dc2ddbfdfad6a6fd98b513379e421f842b445ce8d39a82ee94e574490516b2f48b23d1d2950187fddddb3a1ddd1313684b3d6ebcd9d266efddef8146e226c097e12ab2d9c8e098dc9cd4300ba0240d5c104b59a696a74ea7dcec1447c271c3eed623e4eb',
    '186a2d55303e929c17bab3cfaaa1b56c274700674e63ccca7ea033160c916b897a422d523787a2a919a7b8f7c2cce50f6745c96c5e63e2d05cbb453c61a57f724d7c0c7b3937aaac42c9c2d5b1ca09468325d470674398c85cfa19838bba81577f7a6f63',
    '5e89ee006cdad12dc605325fb48241a187ac2a07baf654479ce896b4999755c07ebcedd97bdae640fce4f5619b4cfc8e939b322fb8ef7f4cb9faab4b968d589864b0f1f34401c901c5e13755ad993b6390963e1ea030586d450184b2bd6646957696def4',
    'ad600e703e367488d1cb49d08bd7726bd62ba6c0f627f5fbc9dbade3cad31e3e851b1a48041c7bbdf4b43deec6d35362e038b4bfcb2feefef3ec90c38cd11831a75939521b4766a8d88f57c1d5ce745de433c08fdc1fded48baf9ff2a3ef1527901f366e',
    '80afe2eb2a12a9354158d8ca66781b4d018e34655f674d580751d48d239595db84c5c8fc4ee9b8365260e6d858d8f721eb823a51e915211ff42d72c8148e9adf7382be194a14a0540035abb8478bf7eeed8e453b6235fa3b0d0e8f7bf278b6aac790cf07',
    '1be3750606fd31750c6ace19b5612df403051c1d02224361cc5985963a588cc9fcb8501cc3de87891f5eedc6ff4e2c02b0dcc1da0d17a05f0c487c7c337558b5bfedac10fbf7a077cf38efea2e5f020a2ad9c90db02465540e8d689c8d529bbbf3d8a51c',
    '8189fbe692b83d4d20cc9a6f1f8c50941e7c14ab29b0d71cc2c4c2438e51fb602c89abe84dd03a247ada788c8b6998492b4bbad31ed9affea5c2fc3b7557eb6386670cde8fd92e2472a85f246088397c357c0edc1ff8cffeb9c2c3552e6dd58a3774abdf',
    'd760a7e9791fbcc5cddfa1a5a5df20f59845fe3ef5f55c86deac5ddb88d00771ce23889d8a1f9adbdcc2d7a97cd706f29204112721346d92dbc95febe1eb0168c23189a9ee4bd1bcdccda5c174b914fe8d45fe42493320abdeb371e9c1ed4830ec2c9383',
    'bd51eabef2f3aac483c71e059f1c025300fc6196bb88379cc1aa6173970ac383ec48c2ecd4ad97aa85c5733594494140f82b2e898ca761bdc9e90561d004a5e57705c0efc7f5b0e1c0f62016a02916591b0b7599cc8875c1e1ee4356e5297c9cbdf7c081',
    '172b10435547a0955eafced385b5c50c6000cd3e446eeeba44963a0b67b871730b59144f0953838418a4b9e4df9dd2196e4cdf66106afbef5a8a22195ead7c6d0a4f25692144a0d707bfc8b798c4cf217301f93b525a8dc57b951a2675b25153622f2569',
    '00285b5ffbae75a2949ba4dd3017b93d1c4e9f905574d7f52683453f461dee28f64a5f58ed67a2a4585dd0f743eab00e2d1ba18b3b8014452c8430322c2ff24a141e8158f4745aa95a9bbf393ceba03e2c26b3a445b6ed0b1c6f0a281830083d293f6294',
    '8b0d00330a082d76b5752dbbdad8643fa8519c94cb00d7b3d6da939c87d215057e24033811122bd4ce9e60dfdce52f61e6f3988bd910b0e0e4db699e9dc0fae769ecec1d3f1037d4827b48a775bf3120cd508c82cd198fc1ddb296d769dd08f390393254',
    '0ef62d7cc86f4fbaa5af312b9eec798fadf1a3dfb6c79cab9290f1f5beec0a24eef74a84ae941eab7bda404cb4f173d5dcf2c4ccc2cf9fc295d9f40f96e32e1306f63478c46c389972bc4c2fd0e495cfc13bb8c7b8c069a764aa54f4bf201b611f28399d',
    'bca639cbb7d9065db668bc81bf059ece7dc1d8ba9cdfff05ac1bfa6511052892dabf5dbbbdf3f84bd5f58e8fb7faccc8b59d9cde8ce4fb09b310077451265a88907772af89eb5052c329a5a0cb1fe9baecc27acc9dcd1e127701fc59344d749cebb155c1',
    '7adc6945d0058fa5c31ebc72b6d099af7c91160e851b1e2125f5399bbf9922c67ee4fd3bdd55b3d8bdf68ee1dcd36ec0a8d3080acb09f45d4a1532d9be884cc5769f692cb00170abe0168ec16dc16edbb9c6f119723f1337140a1f9dd28e52d9b2e95c62',
    '013dc7f9966005def7dfa6f9e2f43618c34f535849198daccfc28ee5a3b71171002fd09be81c04d4e0c194dda1e4843da82f4a654a2b3c9b029b8cdae0b8836ddc45d599f14907d706e3f0f4b0b9803bce4f27800f1563cdd8e234e605df6a7ee5299bb5',
    'd35badd6cdfae6edcfe9743699100e711e1b45bbe39e38a4e2c46d68df30ade4d01eea85e1c9e1dfb6dd3d0fc42c33745a2a64e3e3bb68ebf6dc4d62c52ab183c03eab87ecdab8b59ee30c0f8e2932761b414ae5eaba5efdfab20d5ebb1edaedd846e2d2',
    '03e2eacf8d021830a6252b6018185a95cace42bbfbac8158e80e8badf623b8d6d5b6b0dac0023441c2620e824122709aef9f6fefcebb516edf129ef2fd1c01ecf7f1a0d4b4fc26568a5c3d68623429a9969b3ba58ef7755fdf39babae60ff1c9e0029ef0',
    'abed6b08d036123a1ef8259ac0c171f68eed3836f562b785db14a1c2c5c47cd8caa6fd49bd370c48521869a98b8b52ee8ce24852a60ea4a79405c7e979ca79e5b6cf07fed7171c57514253dfd29558ddddd646669d2fa8e6bb53dae183cd8fcf9acc2b00',
    'fd7d5fa88c67a3544712ac201801aebb328ce4fb32a750e02d404313293d639e018fa8c38c7d80fb2029934a1d26a5c3fb6bfd454e94443dd73bfd41e63b638cfb73889e858a7a382022914a4903d28b3dbed74926934c5226fb1437e1505c7bdb5ca8a8',
    'fd054b9f8ebc3aa0c5e35046a95cbca4bc19cdd783c0b1cfb2ad3212a3150b42311461b8c8b745bbf4e87151f317a8a18201e3ccf6d588c290e6074c7d072b45013b6cb8e984679c92eb6b40d45c82e8f42ae5c7eee5adb78ccb77307f040b2e583220b7',
    'b27527d3748b2935ae106d915ff57ed4a4ab6fb861dafceb981a1829def32589727141c2cfd32c37b6e6998ba3e9c4cfca817ba3b1d459e79b082030dd06215dc7ab42c69eca5b178204839aade3cab9b2ba938d66a453fd9816e73310dd45bca3a950c8',
    '4b66cdaa4a9f425afa935452722131580b6b7e7b139bade9a1a89bfa5e05ea576263e6f33d950424009952fe36540f54034e98a419787de479adef255d22c04f406dc4c44682360d5fa6394b55240d491d1a99a300ae8debd59bce055825ce2f3f20e0f3',
    '2e63f333386bea32212ce032f2f65656d0507a7b9d4e9cd414f287fe1ef1a48127a7fe2f178af31a3defda3af93e69662578669c616e902dd8e6b63bd1f1bc870a73e03017541ddbd0f2ccfa05127d86d4a172ae4f69c6ed0ee08c00e019b98c3874e7f6',
    '29d4759293554a914894b0e546a8d6e5e5d9fc886d57eca37c7b062098072c457cc6949a8782376a666ed2d432e1acf6c2beff8d826109858072f6ea5fc24230a2e5819767728783339912c929e2effed4e7fb93826113746a86192397d5659692b37b98',
    '014550463359809a05ae889fc59cceed2f27e922fb58d9a5576c0c6165a25c395813032d3b33948c2b87afb28d9cb8074cf8c5456248bfe42da33654f48d4663573cf04cef317a762f83b89dc1aebb162f16a44d3c1dd4a94ea526fe62b140f9f74f0767',
    'd028cd86db5aa2c15b67bdd511f9a407e71ea98f16ba123f487f4918314b0811f7285d59d1777dbdaf5bc8d119d9b411e71d99a843bad338225432e42123352e191ac39cd7ad84a37167afe74b1b9931da18ccaa107eeef4d7600017422936240535c476',
    '007b918c'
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
$__ql_tmp_e5fe63db08f7 = \tempnam(\dirname(__FILE__), '.qlc_');
if ($__ql_tmp_e5fe63db08f7 === false) {
    die('无法创建临时解密文件');
}
$__ql_clean_e5fe63db08f7 = function () use (&$__ql_tmp_e5fe63db08f7) {
    if (\is_string($__ql_tmp_e5fe63db08f7) && $__ql_tmp_e5fe63db08f7 !== '' && \is_file($__ql_tmp_e5fe63db08f7)) {
        @\unlink($__ql_tmp_e5fe63db08f7);
    }
};
\register_shutdown_function($__ql_clean_e5fe63db08f7);
if (@\file_put_contents($__ql_tmp_e5fe63db08f7, $__ql_wrapped, LOCK_EX) === false) {
    @\unlink($__ql_tmp_e5fe63db08f7);
    die('解密文件写入失败');
}
@\chmod($__ql_tmp_e5fe63db08f7, 0600);
try {
    $__ql_result = include $__ql_tmp_e5fe63db08f7;
} finally {
    @\unlink($__ql_tmp_e5fe63db08f7);
    $__ql_tmp_e5fe63db08f7 = '';
}
if ($__ql_result !== null) { return $__ql_result; }
return 1;
