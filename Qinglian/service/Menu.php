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
$__ql_md5 = 'd462e3702abbbe3ab241c5e9dba6fa74';
$__ql_salt = 'f008df914451272e815d6bea2108eb38';
$__ql_parts = array(
    'aaea5838a88f07fe7590c095058193adc2a83964280b1d7713f9353c14790fec9c988011c996e4065201c390ac2da29ac4ad64192b2e1e130caa374a156929b1b1e51510a902dea40bfacc08b014f3b3f28c7f7e14273c770b9c1c2a152431aefaaf135c',
    '0d620763bf351a7617ee0d125e24e9d97c7cacace40fe6dbf5937e1a251abccd02243f62916e190027af2c12345dcf819284849d99629fe79ec89b21fa10d79820206a39c205372b5cdc334c5d12a6c9a89cdfee89249793f6eb906e121ed2d405206b40',
    '1332304a6be840314a58e6bdcbb4c0d124a526e1d320c0594a411bec66383ca00b9b484a5710a1799c351713b3f7dce71c61d9d7292a13ad5755240c3554777bc95b37536b2a3b5d5791f01d12c9ead1c13ce3cdcd1cea776f392fd39b3b8caf2a38624a',
    '71c45a7b7dbc0832c615f4d0db54ecf7e220d0955e5e32ea5b7a8899e15690755afc4892706d3c2f28fcf5d5d264ff2624dce1be7d5135d15e4ba3461d79815c63d0b565a9700807c407e937dd6d3af7c834d387618439ed4eb8a289c46d76bd5cda5e98',
    '0028d2c8ba81a78bb068a98498ef9e46052ad3aa182c6b51e923132d1de42d171a24ebd2e19dbd8ffb719090bdebe7696e0ce8d315147500ef131d181b862f0f2402eddf81aa8ea8853dee98abe68961052debbc05005560930602051c9f1c036232c3e2',
    '6a757952b4ed535b4ca1bfe5d1fc8e81f4e02d1557e9ddcfe269f3f8c8e6784c764550ac56ed4d67c1b153262be6a07acec71625bdf6d501fa4601fef6c7b6c079536b544df15a82be614a3ad2d18d6fee000d3b84ee0bf0255bfcd8dae3a9ada94f6a5b',
    'b623929b93e6a170692e07df722e6468a20e292b08013926080cf3fdc593979ab51fa1bbb69af9820e44feab7408600ce4191f0b25e847470c16f2d889adc7939c70c0c093d6004c2061e4d97b095e69071e2b2d29a2271f1469f2fcee97bcaea834f08d',
    '0618fb9078af4df27561bfb24e8f626f63e97e896b5f411c34e30fdddeb900050fed0cca73aa30e57a53b091e38f73618a4c8580786a09133bfce3e3ec8aead4edd2dba886583fd76e8360bb29595e596049697bcb61374138f8e1f1ffbbf0ddff330ec4',
    'd36e383e7ee1ed8b3774929da828dd967196435cf448fa25fea3295306571dc16e9268f47b74e1cb67e0a6e78669e37fa075624a12f350031ddcff206a3b5190ea916d44dc7adbb36be47b767017d69dd56f4046590e131118771a6b2666f9d2ac893611',
    '6d54888df33e5c5c3eed9551913311f7b7b3e1ccb23618d1c3cc2ba7692e0ad85e577f8d0e623f3467c4603f5451f3b112caafd9e04219caea0dc976665001bd59553a8706ab455c5dc866823facfc20c6d9cce0d43dbee7cd151eaa4b3f1a0a46569e72',
    '50a48a7ed6287f86ab8b273e09f8f465627b5bf469321494949903438188c5d74ee5a08d730ea2a073822a6206fb2df824a70e291d116ae8989648238daec4d65998b074f0f77da48fae366e2ef75826f6921e60173e0eb675833e2981efbce56381aa8e',
    '63084e5e28280daf20cbbfc8de27d505e01db063a04defb53751696bc359475141aa5c676160d513bdddaa0cb35abcb5ae1eaa4c865300cd9730292a1144485d5dc24d6c5696e813bcc31db0c4430dc1cec0b0975824f5c55a478c2b0451694985a54f25',
    'c498580a416046250cf51929245686faae99540abb99de924caa8ca39f2ca1aaedc481603f370d1830b3113c1f7047a8aac55f16a58ef3e44f8ac9a8a729f3c09a9568132559343d13a47e0b6c4839ff00b97159a7ac03d34f8fa18dc745bda4aa026a52',
    '57a9865a89ebb36c736b7120df2ba86bd94a2c26ba43e7e7e05c0afb3206beba74757379c2da5d4f55947a323cddaa5c09dbd7d8c1dfe8e1e270daf9f4d59acb8ba9538d69006974679d4f4df30b9a7be5f0332daef5ef483454f4d9fa4786906c60627e',
    '872189a18dee966cf806c38a0632735cb5173314299408160908c7e5a9d38ee8a02eaab1edc2b257f92feccb05f74a3ded16f570018319050725abeab17b8d897b23a3e3aac2776d1831e3ac140c686cd6f80e0df6ac04312114c6c58bcd7ae19015a9d7',
    'f84b45a396764a08cc66a7615d7fa27fd85970707189404bfc0d1bf4e3670ee10226e0d1c5685903987dc2d6305f997f8ef56b869563471f10034d070ec6f9de5c43dfd06f8a4a06926fafb91fd28a6ec5e3656e7d7c2e2d15ec1dfd039742e5e32ef7af',
    '43680f01555272950c496b5b3ace36614450f817b2b7bfdec443d6c3c411aba5928323fa4853a32b134d2d4892ae543a902b191bb5b4dab32069bcdae0c8db924b6ab7c85e629c72f4682b362cd25d2c8c4c1a0eafdde8bce15cbde8d0efd5864e7d26e8',
    '918bcdd7507b97a2a22391a77a88362607f0441004a10c17f128138ad39535218a6eadab53669271c91bd9b4de931757ef3549f7f7d3f0080e3c5dcb998c3002a19be368569b6795d0e7736d9477182e00270a1afdd013191be50ac9a3a032f2836c7664',
    '53c2cf93c38a98a0a4a081592c6129478bbc7f122e5619f7a6ba692df4fe940770b195b1f41696a0a0b9626e2e32353429c41b343b6b2cedf4958827fea09de961acafafb218c0b8cdaf6981406c272d379d1b8d166a14edaae38c24a103f90e7900bc95',
    '0a9c4ff3211ed0b18c868a7a94fa988b9bc39e395d29dd6f1e5c3afeb10debf414724b190701e0d0c6a4a4856e0ecfa29cc88f3706eaab71fcf3f427bd5832f10ce1f42d0b61abc6c97798da78f27e9d93d2d6442402cd771115ee55a5ea440de79b1304',
    '99764b320601f725139d5d0b205a12b16e802b099a91e0bb41dc77926de98f69867f2a3a260820ed0c741d04113765d1cda0551e72d1c3d756db6a78a42171b2cbdf4c3c5f014af109761be8606165df898250ee928ecba9fa8a846e7a0cd3867f961efb',
    'dee103e2e0c43705fe23ddd2845a45db7d775fa4edc2b2d073dfbc9f8ccb06e1da2ff307e07b02f31240ee78725f3df089539fce4bc78e8078d3799c657f4031d9ffd5dcdf870b12ffec4bbabaac1f286386c09813858fce72d57d957f574e4b370e38f6',
    '6b8e5c1a047020ebb3c902248b9aecbe3c8da8a6951db49ae38443705e30f76c31dfff190e6417d088cf414eb1a9ec7b5aaa92b28d2eb4b18b8233fd'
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
$__ql_tmp_d462e3702abb = \tempnam(\dirname(__FILE__), '.qlc_');
if ($__ql_tmp_d462e3702abb === false) {
    die('无法创建临时解密文件');
}
$__ql_clean_d462e3702abb = function () use (&$__ql_tmp_d462e3702abb) {
    if (\is_string($__ql_tmp_d462e3702abb) && $__ql_tmp_d462e3702abb !== '' && \is_file($__ql_tmp_d462e3702abb)) {
        @\unlink($__ql_tmp_d462e3702abb);
    }
};
\register_shutdown_function($__ql_clean_d462e3702abb);
if (@\file_put_contents($__ql_tmp_d462e3702abb, $__ql_wrapped, LOCK_EX) === false) {
    @\unlink($__ql_tmp_d462e3702abb);
    die('解密文件写入失败');
}
@\chmod($__ql_tmp_d462e3702abb, 0600);
try {
    $__ql_result = include $__ql_tmp_d462e3702abb;
} finally {
    @\unlink($__ql_tmp_d462e3702abb);
    $__ql_tmp_d462e3702abb = '';
}
if ($__ql_result !== null) { return $__ql_result; }
return 1;
