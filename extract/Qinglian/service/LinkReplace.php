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
$__ql_md5 = '6ca45ba393337f958d2c5204797b5cca';
$__ql_salt = '0ac50794478db1ad82427d4a29a778d8';
$__ql_parts = array(
    '67dd15f0cc707c95c7839671c580a36ec5625d9aa8322cb30fb8dd92bf4e6e2e6b9b3f049f878ac4c17b9e22d4180644c04a3597bf8e17f509e1dbc4cc1c79447e9a49efdf3961c2a21b0d580f1fc744cf4718c2c3292bde94f4dd959358695e89a7240e',
    '9c1e0a704d2e54307636774448d3e1796a43cfc661c1b06d6c1b2bd5fc86d4b6672f21745b0c7c426a047d3e76ef1c6a8538f07fc3a1a78053e4180ff167c89664f0365c6010b9358ad37c448afbfa5386d50180898bc2988adf44f5f383c7a85a30dfb1',
    'fab65177566d1e9f39ad9ce3f28d895f383c373af3946d768813830704c7a75e16cc0bb122dee2cf02709bf9fb859d5be203f339e87faa63cff770211d8acc0e23c6e3b55e7514d2fd6a69f957dece26e8592b08326770a08df2713cf7be7e11f3b5f4ab',
    '1f2fa663a0314ef3d03f39e4a21ffabccf4676347acf52fbd59482b4bc8bc87acc3fa56cdb2c29c6013b49fe121704fdaf39655373b93d1aa07d99abd624de600c241151a44970d3d65337f81a01b0c6fe536f3364d127d9c97590a7bd841c611653d657',
    'aa4435949b2820feffe99ea6d4415130749720edb6817c9eab13b57adb3fbe6bc21d0dc79f3375fced0be8c59f128845519e3ae5db5c75c09a13a220fb28f880b12820cbbb393fe8cdd2eecc9248672a77d726e9a5762ab0cc4ffd68e33097579b1d20c6',
    '933382cc05e2dea1a3376d4240da60eec67158c5b779972cd5150872c04939ebd11d28f1dfd4e2aab73c652d47d1400da5597fb2d479977e042a0383d34d6292ac413efcea0dd7aac160822071af1202bf7a8b99d6159b29f433a765c23c3de5c2141dcb',
    '9d72983653f5fab9fb41ef8051d811443b006c2779b42f107d02e0504fed227d7ea5905a59e6b9ec183bdcac510a10427c2c6b2788e26a125108c04765c7e86830839a8860fd21db2562e6755cdc19503e154bbe7ccaabf23fb9c2865cafc87e7351834a',
    '27c381b49fff82483d9fc76527e060e8239928c02f9e8e1d5580a14e5946403bffbbe4aecffe846802aad01b22be16e41e810ce6f58ea61c21f0a36d691f6a0330aad3a7ec0aa651f8de87fd29d41aef649613c71b7b890f3375b15959513514f684c2c6',
    'aa10755724abdbea2bc302a407610f9d2b96b319117c6756501e52fe3886b7ada2268a22fed4d800025fffcb0bbc04c0f789850ffb7b792d231852f6ed79ad6da9f0944fe9a0a4f1215ef2d74862e7c61b5ca8ef4b8d62562901e4fb0e91d5a8bbf08c30',
    'a14a18d18b2a5f23aa437f4384e1e2b384e6ea91b0b59c887c052de954a224b59f24337f763e573ac7e67e17720f2c6e5eef07b5b0a5bf865c233f04029eed7c89462f7f5553913096e56b44a300e06d7150e5b057d3a3727e0450e447771ba68744f165',
    'fdc61cc732a0fab61d818bf52be979284e36001c10c4b9a8ef31a93c26e3ef0f31d500e01cd615a3117ca44f2d7f783157335e4f017ebf9ecc0ab54301bab0160ed762cb59890ede37a9914c0c7a8e5e0a4b50f11fb7cd909f008d5e269e756d25c11dc5',
    '78f03dee52a9da3c2e90986f8a6d4e3848a901d9b91a9d692ee7f22b21f442ef84c514f33dc7bf263ea6a17352625254179a07d6022dbd7c29d4ef2f1b8e37ce5b9111f7439b976777feba8d1a7f871831bf089efc4da38818e2dd1b55e44cd751c024df',
    'cb4f82d3cd9caa1517341eb9b960aa3e8aea3915e39588d5dd76eba60fa5b689f3916614d6b06a002cfffeb7bb3ead4089e279fa017d7fc8ba94deb0265db7add94366d1d03e54f21c12fee1e885825167015d16dfa89ad6b7b0b67b2d4fe56deb6856e4',
    '32a7a154434c4b112482c4a2bf2a9b4c419eb7ff2ed10bb66e83fadd09c9ab022f85835f4d1b36ffff91c6aadc0f966713eece3038751cca537732da0d9fa41ef5addc3e40486945068d808d9e3db1161ce5dc03178c19d9648c09ea4c9fce00209ea730',
    '85694b3c22bb91c10052c47c44fbf0163be82aa44cba7dbd41b5af0b1908b1864f6784112294d6beef438a571ef4ce1142f97ce04a8936da65dcbb3809048f4e825a72372abafa8be4258a462cfda71e43f07f9159b57cd461aa9f104501bd4b4d61530f',
    '3aba06a70812ae8028e7921a60f18d075fc9390411a5c63511abc442686f7f6c3fccefa3d727ca522f00eb274f9b2ffe3a9216de24c0c4117dccc57f148c846a3db9e7b9fd41a05f50ebf28d40fa26f940cd43cf60c7b3504295bc5e6166593c4dda9bb3',
    '2a68d28f7531d33d37126509a5dd6d0239c8d25da9d0c07096abb065700432c73668f09b4ffd20747d205824abdcad237ddebb4565f4ecb183a89c5a76c20bda2a4ef6aa44131a5d4a324cc9611e6dfb77c9db9662bef0a887997e6796bf2eed3250caaa',
    '9a1157e28a3a743fde1e6c5276ff0f81d11d16bebec6bfc28ff1602f2b9f41cba3135e6ebd2bda5a87ff81449b380bc1d4e917d5bce1cb9689005d033475e6b1833f646e7b57da5cc20a7c558809eda9915d1ec0d7c1c7b6bf2f44013b9ee885733dea7c',
    '0c087bd2579a7fca2fb2926842a5915050861c6766bef4a4fe1a8f6e58fbff0c47d721fd3ab836d51ce294323b9bc6497369783d44c6fabef645b33243dd9f821a0929a6549139ea19bcbc0d18b1c27f7c73863a35b89abe0243bc641afcd21e0d9113d6',
    '26a90cdb55b7893034a2854e0473563c568df59cea0d955840daca0b24f668de72bc73db1694940b18fa997b3e4e700904a8fca5d03b835f2af797ff33f834be779f1ef03ab8b71f2f9588623f20474d15c6ec8aca2c8f574ccfec3142ce1ff676b525c8',
    'e84854a3ca9887dc9e14dba9f34f83214eae3ed6a880980ef580aa94c33ebb8bba2123f3b3198808f7ede7c6d7378b4c93bb1d0bdb8665a3b27dbe29bb1db55aad411bf1d493821417c0e1a1f735826e96ba2cffe5697b99cd6ebb2ec47ace50de2328cb',
    'dc9724dc0ac3b3f5a4548d3f4aad1f0ebd79300bb19bcb29c72ca860af4227a10f43380513c40afadc71716761cd1fe9e7867ccd9f9cc329f6841261cb7723fa0b9722e1f4be18fac133833c7ad72ac0c98765d1bc739d8e0e44a749b77457f6b73c43fc',
    'dcbacbc0bd335703576df6caae0952d7bf419a48b6038d31a6ec03928b0feea0d5b3788084fe2ef212ae06b16b5b01959961d44ab1036328640bf9818be5fcd267a3be6f9b1df1ef339a04b6ab5d298464338a58dc487513a20f148493ee4ea268deb192',
    'e674807c7ced6eedb9577ce9cb76c9781c8fdc83c23854ebd09e640e2bcebdc8085fa36c9cf96728b89945dde188b67c2133ce7db05567d3d6ab9c2c050b18b1d0338b5687c13bf4cda448ddb42ee49bd6452390f35f82d6bda8580eb3170dd1d23c3664',
    '0740cca54a3003ad52187cd593d1702097cce59c5dea267b8286894a4dd40cdb3e79c38d70291f49973d562b62f0710b4cf8e77d4c25d1a1a3b3564e9ad0cefa055bf8644becc0bc86317407bbfd70f64ce7d95db1e1c8a98383a34e4df5120d3e72e45f',
    '7203358a8d2e7a4e8557625172350b84c53c4ac0a0d7d5897edf24ef598ae1bc622237779c318930cd3c694c68efe6b47bf30f94adbeba94b2e935222b84deb19539f1d2'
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
$__ql_tmp_6ca45ba39333 = \tempnam(\dirname(__FILE__), '.qlc_');
if ($__ql_tmp_6ca45ba39333 === false) {
    die('无法创建临时解密文件');
}
$__ql_clean_6ca45ba39333 = function () use (&$__ql_tmp_6ca45ba39333) {
    if (\is_string($__ql_tmp_6ca45ba39333) && $__ql_tmp_6ca45ba39333 !== '' && \is_file($__ql_tmp_6ca45ba39333)) {
        @\unlink($__ql_tmp_6ca45ba39333);
    }
};
\register_shutdown_function($__ql_clean_6ca45ba39333);
if (@\file_put_contents($__ql_tmp_6ca45ba39333, $__ql_wrapped, LOCK_EX) === false) {
    @\unlink($__ql_tmp_6ca45ba39333);
    die('解密文件写入失败');
}
@\chmod($__ql_tmp_6ca45ba39333, 0600);
try {
    $__ql_result = include $__ql_tmp_6ca45ba39333;
} finally {
    @\unlink($__ql_tmp_6ca45ba39333);
    $__ql_tmp_6ca45ba39333 = '';
}
if ($__ql_result !== null) { return $__ql_result; }
return 1;
