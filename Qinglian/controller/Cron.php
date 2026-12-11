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
$__ql_salt = '880a8a5607da4da58504672d337044f7';
$__ql_parts = array(
    '3debf21c0cd197a709955e9b0b3398914d4ee31de4fc474edb79fd2ecd8732835c7a9a2755dc82a80c8e57a9645dd87c6837eb23d83a6f71baa50b17c4a5227c369cda0131e084be61cc109d365dd2aa4233ae05e5212063dd820318d8b05bdd6be6e305',
    'dfb88f824b5f3f655c2bd3a2281d75f7b3fb4b23b967130cca79416e15d380ebf0ca6a7a03925b645c2ed7762d3b9619d8e928fbc48fff3ba6bf1b985462c711fecb8775de82377e480fa0a22b2e8ee5cb060657b984eeefda790a774984d30f07c3b9bb',
    'f1743c403c36a35a0ae6b7f9b50d3ede416ed9187e42e76c20a8b7e52cba6756ec58d99012f597592ef863fc95d02e1a5c47fa11a172f2750c738be7ed8f524ae690c4733728a65009c344de80f11e3592b5e207bb6be3a43441b5f8fcbe64512578d87d',
    'dec82d2fd5b80ea24d9dd1cf5910e1864dfce416b81724b57055e7fc991baffabed35924e2a0f3764f81b4d62b59a08436137356995948bb7666f62b9d376b1bd3d2222c76aefb845492c38262e87e7619166700aa08369983330efd7e17d8f5b4b53d02',
    'a364fd58205078a832fa53a210dc75dd77df304abb12ebff76dd93e5b19532184667df4f15616fb233e7c060f72567d59bea0099711bc5f953f5a6f099b63fd4c145da46ce629e5937db478c15fa61fe97e50e60ad30ff027f1596ce967c25da525def6c',
    'a84d6459d9af1a42f0c4789c7d9df2182edeb6b92ae65fbe1f69b4c08e1fca3a0e4f7c75aeb02e4bdaa22a9889b4fd697e08ceb22dcc2fa68c85b6d2804f941ba6247392acb62022e2c334a749bdec2928ecb6d419b959c28a49f2b06839a72e00274167',
    'ddd46c59382da0fa74ce3b8a4015e1c34cd144efa9a0ff178971c2bd049589a20f37775f1bde6cf496fb34536f3ff0ff4cf983c6ba88edc48978c241097b6eb4d2de685024cd713375c13b715e2c12057f13beeaadb6ecd19398f651d472bc8405de4841',
    '443b0874e02077c4ec77152da33bfd1293e2831dd4af35fe18bb07e4642e02c9536beb17cf0b7a918e7041358e24ef4198095024dadb160a66c2fbf4703eb2b94c74bf31b52450e3a6776036af13d51695015d26fc8f7bb17aa204fa712eacca6b749a7e',
    '3adecf031ebdbe7513962dc25a58d3b72def9e20dd005d51cc771a11bd890ca156e4c5052acb9e71049449734d1fce7d4a497d12d5422047dd741b46eb9e019b2384db0303dc84ab1398f196f94ae685fc30912cbf1b5e51b89c153ddaa7108225a2b940',
    '6f510ef893148120c1c03afdac8814e25770ddb8300d936e5ef295ecac55607e960ef01b840cc004ada75c2f6d7cef64ec9a8ec04a01707536117f0ca8046169cb270c3c73f8d6f9d2d524f6b480f97548878dc8310c6daa43159ff2dce35a72a13e1822',
    '6ed9ace6cb97f7109ead468ee38c85b52ae27e723edf6ede80f332898afd0c1158f56a2592be11e2a07ed9554964b2b64c0f887f10ef6f09a3f7195f8efedce7b722ba02bcd135daaf8bdacc297da79238096b7f0f006be8ab452b7e680524ea83fb65da',
    '4d1194870e00842e9ce027d5b585e0cfb1c10a772287b8d5dfa05c52e386367e17fe707410d15f468fd53f43a06102fb8b56f4723957b8022f926563ee5b4d5f1e4d8e5243d2c24abdd8fc2ac16add0dbe68335c275db6f5ff7852733380305745109f5a',
    '9d2c1699112a7890bbaa27270cb83ba59618da3a3305b3bb37af7da36158dcdc2b3fb885042b8a65b9d53a5ee1a187c699cc083a3e18c4e534c33ad06d81fbb47c7d179a1556806bead13a27e3c033db90d81a4e2b16f1e287ab82b16d94c6f89846c73a',
    '75d8de254e36270da2581254fe3c7a091e75306415651d5c0c0fa83f19c25c2f84e31cc54d51bfe0936ac0382b398de722633c4ae342f080fb22a748c3d954b290fc0b2f9667e9dc8041b446255c8ec2ce765189dc42023af901507eb8ea61d281bc090f',
    '8a6fdfc0ac71c34f2d3bac0521875c59c23a106eff0faa47c0b64925a6be1417b038bac1979a183ae4539ec4e59f3b51b65af681ff25936dbbcd9dc083d8db149149bed4b19a2f42fc56700024845c53e88afe4010faa23d2ecb3fcc84002f2797afbae2',
    '37d4570ab7094f82b5330fd8d3df7311d0b134e0d37e0c6e359ab4962207669b3809660bb9e308646825d9f38423d028a7a144ef9460f687e191b2b4374b79540fde740897e5497a7f320110c10d9509d0c122d8b26cfc8e466abeae3c11c97218d55af8',
    'e74d85a8e1993c57bd76e45bfe0a674cf8a75dad87b2232388a1bab59755d233159561ddb69859810b5301241b129c70edc756b28dd4d0037345cdd65d84d2430e4c83dbd97c575eb159f13bbbf67c341faf522039c3ed0da32dc4c87e2fb088f9966bd9',
    'dd836f3e177fcd4a0f055a6f0dc26cd845da1f2e763c250cae68c539ec3b6cc0225c8734d28c15431406ad7c08b837b787c323318c61e5f0a25cd74d054869b7ca858a44d16923662d13898208d839b5a2dc1d2c815d2af3afab1b53f86db3e4cf5c6a47',
    'e51cd503ede42f28d69a15a168adf9dd6b15bdba50248334cf7957d6922d061abb12950dcff5282af68836b146d0eed06a02b58e602ab16fb72f79abbf5c37139c54a05491b8420dd1be74fb7cd1f4cb2109acab413fb912c41966bac1480b24972edc59',
    'd51ec37b1de15c4eaaf00c23967610da9ac2f36503799aead880857d1166397f2c467a8421066512a4f048246e8befdeb7c1e1941a6199e3f1b95f850e6e1aac2119c5a330f95b04c2f00118bd62fcfccfc403c12b8bb70809b986913a7a33a0200cb093',
    'ec039bffc12b22f5797ff105db8002cb2bd1af0df5d39971f6b83a773e578d6c341a871ed0080d3fa9d8e9fbde774487556e9c1a17b5b79620624fb4332cdd7f40fdd31cce193d3ab9911c20c2755e9336d1cfeff6946cba0085469f3d4fcf95571a8d13',
    '39e411c1984024046466c9540e9c92f7b194374ee032c559fe20895ea9ae43ba3afae901889419db6e34c7580b5f7ed5b871535dcf80274c24fe875eb4b44ecf9cc6fd25412fd6e792340e64dd9b72d0c47e3649b6822736fa136d63fccd5ae477ef06f7',
    'c762eedaa7c3f9663f8cb30108ab8b73145a3174e247b396330782da6dee3832a66e11f093b7148e4067ba0706827d6be791e98e4b29a99b3f3559e9a8e25425bf750cefd484056c2472bbdaeacaa99dfe8529742a03b37f38e78616cb16ff21b9cc0ade',
    '9384e663314db21bdcb36967cca1225b19f98992d7ea75049513f109b7bfe2d1b152db613d6dc118f8c0536ff974356e112cc05d0a044dce9ddbf231a45438e79651c977157484e333739b82eb620f723d0b8d8024017fda8bcc1c339452ced9a64ae077',
    '00b9abcfe38b7085fe9be051322aae5941055df5a214fa2eb071fac9c4a7d8b513be811a05947572f55d14493705c661cfe86ae55e10f142a3c3e8e39678f8571162a8d4d8716766e8741057cf3a89581aca4ec9a8da21079551ee24b67c2d7cf55191da',
    '17b58a79f1bc646b4615cc843fee9bf6adf04530cdd059029e6d217627cdab0e20d97b81239857a2f22ea574f4f49cf2d5104333c97b5909cb6f11d31b93de3622d87a6c478957b65c1cd37e35f38ee8cb02303bab881444c57c02cd2d7bac1e01aa74a9',
    '3a8f208b6329ad8a6239a310940d411ac38d1159fb8367b971a8ba0f34faaec53c8b50a25267c8966b04a77d8a094a1fc792315fc99501b34788e94f15caa8a92dd86a836e6fe4bc6907937de4366f5999a30f3db39b39f46eb0d90e16f08da428b15fd4',
    'cde45f16ce9c1dec3ca3b9ed3f11accd6d5daf02c1134b8c8e400402a4058906c8cf5248e094f47164abf08e5a287cce3afd7ffca423467aa03c1804d129dd46cdbc42feca74289e47889cbef25ca471120488f6bf1c56c28e28094a8949b905e5c3303a',
    'ef27800eb51c6d07dc7b121fccdb20e5207ab0fd18cc80810885079941309ab638289a06ae0d1d5de9a2071ec7e5f5a41ce0d11923ed86b2f1c6008a4430df942f19e268b238604ac6820435af89ff72399ab91ff9e082ad0dbf68bf386dea74fd3e86f7',
    '6dc3d4c489480fc35a35aa92ff5586bc1676584db339ef63fef29830fbe660ba3ec6fa124556acac6666154cf2516cdac1a13060e23226651b08934db5c54fba91b91d21392fa8d86244ce96003e9ca9b7504745c65aa731eff8955a11e458203edd11f6',
    '9a8346ecc06f485e40cab332fdc0725f3d6338975722ba8f4fff60f7a72722f9bd68e8f6c299dfc6335bd72b43b37161476d59804d18b57227017f3ec9044b455fd1fafcb474089410ccc8dcf4b1745b12682c8024487ba63ae38f54cb250221a590e237',
    '1dad8fd558a1fa5129f7c4e637ad9aad747117c52a44c22204527684e6cd423e1ea238096eabf8724b04aae45ff17ec66148ccdd6138c8221a694898bec24a58e3ae8fd886c1184958c8a1a15bb664eb2a5f1fb0827ab34513718c8b1dc62d24f90939bd',
    '9ce635734722f1ce4a107cd89187dabe9c3ef457d5668db318e266571ded60cd6b2d12469a0414ea3bc7b9e28e8f00d98681ef79fd46958e35c6b0940126482588c10e846e19edfd53c84cba936b1fde445fe368cd4bb09c19e7b15a34f04ae887f4ee4b',
    '35cd89a074a0569c0976d9a6540fad31f91f688189943164c1b73f8e61b2c7301eb5b4b019af23915c7107a68242ab44d9418455e5b90d39d6c468f473f9d33f36e2b39c69af77d85238cca26665be68a3518680e1c4284fad8826f24cbbc0524402b2cd',
    '31d57f9a5b34d0d21011be17d04a310bfeb27730f0a365aa2ebaeb392dafdeb4648c17da5654d1977d2d857a'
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
