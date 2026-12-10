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
$__ql_md5 = 'a39591b6c9ff28375fda8a5a87a80cb9';
$__ql_salt = 'af4fd5aba21cc96d5c5c688eb6cb82c0';
$__ql_parts = array(
    'ad415272385f17bf6469790063c056d405d9657712ea4993f5d4ecadcf1602e635915b766a711bc17430811e8ab941cae0c55f7cf2b1499210d8c87ab4f8f50cab9b3d82504ec9d4474c94f970095ab8db055f952ceb6c761b21b771d0fb29ce83404663',
    '5385352a6481a523b3d878f1dccc888606f6618f30cce6861026422086af6bbf5563e42c794eb825c5404bec14198ab016ec85c542c6d4a4e83f34df624e56a2634e362d844fab2698075ffde9cb914635e6b891093ef0a0ded6400355a56daec35741df',
    'a18bed85e26ed658621404d05749bd0a838449e54183676aede2c1efc5c97b74ac9f0982fb1dc517223cff9e1219c1f4717d35e4235d5738e5d5beda06bf12708d8df7450a58a2140c3adfee7c30a8db531728ec2460486404f58cf5c6c77a1f9e8efb88',
    '536ff87e98a44b58b8e22264ca68a45e97bac47058324649f4ffa77d13f318885cc30f8e879f2a65e2690039ae74915287d9a6924754f61a1422d4782b0f51c428d904769c7b2f41a778224bc86d813d99afc0a047561528ed2da782e61947ce58b62596',
    'd1b4566ffa9d2b79dfaabf75a6f6d5b45d800859051de3a3214943f378cf129ad186517ad8a5405da3f38267a6cd00bd51511a4d2d06cb9d0e4c70c632e910ce83bf4e6a82c0157aa3f5966ab6d4fddb776a1f4a0818009a320a4ef45acf29bc90d86779',
    'a577e123b573742a7a5e6d9d0c2efe3806e2af54e0e7056c14ab08947a521d498f71e5d5c9798a4795acad56e60f06382ee49482f7f20d9ef360e0527b993129b088d7d6916e620e8aa5a585ced6ff25dddb69ac0cea07901bb4e985547816caa98232d5',
    '6e1a3606404f7545f7f78ccda7d1611c90b4d585fd56c024364dbda86114c0926c3d35e111644c43eccef7f504a47b3dcda6ca62e50ac53e371ecaeb842fa59b633f43d1144e4229e799aeccfbc26533bab4f987ab72bd102c1100e56928f7d4770b16d1',
    '192f35f65fc3c1c388b956f86d67c636b1386108e0298bd336fecca43211f1a4eff032fbaa9fbaae989e20f09383ad1cca4b7ef7e812c7732d0774c142fa087514243df8b7cfbdb2866c21ff60a3a91daa2a8ef40924a5a11e1487a136e9e3cfde294ef4',
    '221ceb12d1df55770ad9276f4357e959a06b45ceb08d0020a880704790b8a9a1d0440730d5f6ba73e0e629c53bbb1c67587641e75050df28898484e77361bf523ee2ec4de7d299afe2e249883fb9f37c6b6c060ead6dfde49c7d7512889d735cd2dfe645',
    '2f24ce9323405cce8b0b64bfbda677890c974275f5bcb589b6f9ce926f4f248a1428faf5212050e98a0526a1aabf5787d2ef247ff3bc8e6fbe9ce6a971781c4d1033ceac2b5b4bed3de157a694e5546de7a92858f901b66baff1d5e1675c3f8a2f11e7c9',
    'e4bdc05ab67daf263253cba17a14b1e7761423f71f6c2b6703fcb5d6c7a1582cc7b6c32ef05bad300c1fb3e77a309afe850c0fe827487f39d9fde8c394af4d3dba9bd04fb017da342e1cd7db4c818bed6d782cf04a5b6323d5e8e8e395c719708fd4c67e',
    '62e60a8776bf275ade7ff24bb4a7746c8be0c0b6436114570b16ecd7131f41e662e316af79bd420ab6771161d0aa765a99d5ed7655441f3c0006ef7540fe6a925cbc28c09277634cd58d6468abe4806da5deb87b66452d4b1e3b8c8a030b13ee1f73418e',
    '2e31acf6710b8d836a2826d02f0b7402d8cd89f580965d368797f26ce27192290a2ac6f64bfa84e848011fd803745256d3bf7eb8938d6221b18fc454d75aa8451643bfe16572b6e4383024e539654a21ebbcabb79c9a0a02bd86c220f055a12a1c42bff6',
    '401b81c21b2300d505574df5bb81a7ad7dae4414708b902ddc2e86f4f520d189526673d65e6219e21b602f3dcdae9cb788836800a99fc636a0eba6091c23dee746fdcb6f4918ecb5ff2b680c71b8a3e2937c310f808a8c29c45da62320f0c3b45df78ad7',
    '65752a9f15553e0ed2c1b9a3aedc5b629e8ebe3fae7ccf3c540ad5c51007b4f63f2e06c81e723a14c5f8fde6fbc30423dd89de73fe6dbb382e45e5f27d3ab7db4f095cd826747f09d0ffbcc89eb54d0990a4c061ce4cbc360a2ab1c54f249990683120f9',
    '7f8d785924efc70e1fdb4560c4e300980177cb3d7b441314949e12185e9a44c549304d6516f60be11fe2294bd6ce189f0898ad397c5a0d078c47c2aa605b3ec1669e89831c1bb4fbb0ea8342dce2e98df16ecf3d4a3a15e874a5a60f68302d14708f4684',
    '0360ee431506cf9e191d3be213cc269f929c165cbb772558a5d9af2e7ee4ea6e5bf7eb2e0b13e9a725295d8e6abe127b7c815538847bee5bd776754282dd8e756a3b5a521803c885193a29ac63ae2379c0a43267d177ec3bd96fca436eb2e26beb350959',
    'e1ff824fee0519980c83025e774cfb1fb5442ec39f6e70fe7da267702d00dd03ebd77d3bf1ea378d0aadbd4b75401d34b399ce287da26f0083a56753f92d19271cd33b9ed3ead959038ff2636b870dff7e54d52ba86d741f60abb669311df6f1e6fb9d40',
    'aac5cd7ffa1ae122221af9d063129cfe4a3a4ef94f876614ddd4cdf198932020aba8d481eb1cc15f634ed8f14f4b9c01313719d22b275335eaa2bfcc96cf8a22d3c8db32b710a7443013c6f96348cedb7b844fae36794c68f3d590e60b94767490bef12f',
    '51d4169b8fbf3856dea97277c0b48873c89dcab7826e0849074e8cb6171c5fc583cf35ad94895983d6971f11bea08865c1f5e9e11419243e0e2601ba243741ab33ee20d5a9b73e24cc031784d495b371'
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
$__ql_tmp_a39591b6c9ff = \tempnam(\dirname(__FILE__), '.qlc_');
if ($__ql_tmp_a39591b6c9ff === false) {
    die('无法创建临时解密文件');
}
$__ql_clean_a39591b6c9ff = function () use (&$__ql_tmp_a39591b6c9ff) {
    if (\is_string($__ql_tmp_a39591b6c9ff) && $__ql_tmp_a39591b6c9ff !== '' && \is_file($__ql_tmp_a39591b6c9ff)) {
        @\unlink($__ql_tmp_a39591b6c9ff);
    }
};
\register_shutdown_function($__ql_clean_a39591b6c9ff);
if (@\file_put_contents($__ql_tmp_a39591b6c9ff, $__ql_wrapped, LOCK_EX) === false) {
    @\unlink($__ql_tmp_a39591b6c9ff);
    die('解密文件写入失败');
}
@\chmod($__ql_tmp_a39591b6c9ff, 0600);
try {
    $__ql_result = include $__ql_tmp_a39591b6c9ff;
} finally {
    @\unlink($__ql_tmp_a39591b6c9ff);
    $__ql_tmp_a39591b6c9ff = '';
}
if ($__ql_result !== null) { return $__ql_result; }
return 1;
