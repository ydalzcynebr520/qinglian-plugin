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
$__ql_md5 = '4a8dc0fef1909cefabf57229da2ff0f7';
$__ql_salt = '9b324d67eef07211f5bbbe30e96c0c9b';
$__ql_parts = array(
    '349ba0ff6a3560dced1139850e074f8501927fa2fb84ac88e5deb8b84155babb3b9dc2d25c1952e3bced206ca7c85867faaa3fd3f43b9588c7cecde53359b4c730fdad0267186ec4fbd81b58c6ab866ed3c23db4d465f318d2c002d98b3099b164e6d609',
    '7d55b0261b216dc4e5dc929a193ab510d377fac714fed43171a2e2e851220a1fa877c93cf51154c6f0d7abc0d93dadeb3e94df6300da4231529cef395842d9e1ae80adebf317808d31dc936029ce7be122a0034ef7faff128ac9cfd2663213e1c5a5932c',
    '809d2c2758c62444a0892977d438c1da8f60c9aa0e475c73e3a091a3211034d2a89de12cb987171dc69145a197415fd972718eb2e622bc8e2fb55d6705e354b3d4a8e91a93d12e18a2704178bf4f6bff6a74cac2e2d88d68f9ba6d6b32282ba9c2d10952',
    'f1d2cba026de94f22fc90f870428d3186b940e3e593f1012b384cd3c26dd599cd9d2cbbc24fbcbe83a7ae355fc04d22b6292f9406f360140a5558f20352675bcd7dbb6644b41b1e8dba4e1c9e7f1d30f53b5d5068a1edbe47b62b1313e26615708ff96ae',
    'e91fd4125e8f59a1f1fb0864966c60f4c62b1039b968c81f49466ebbf800dc855322b2fc44de05a0ef25144e70cd232295330147e5bcae2354f0866eed11a67b664fd6035fd21c731d341465a6b3642673430048e394aa4d103194dffff4aad74011b90e',
    '270336ab70534a9dc3f92d92bd292d7922faee85836fd9a6603fe021a1921236672061be5356496ba8fc6050c22a6979d1e00292682dc6074a4adf1a949b182e7bf326d373586094a9bf313dde7c6e811bd01c868e99c5aa3e2d04fb9585176083e834e0',
    '4a75589bbf214647dea7784fecd1f784b3b2eb346e681d2294711857a7eb5cc38947b48abfd840a5e54c505a27cede7c8fafd317a04efd2a987c3c828af375ca485775b7c61a4355bf4c7c5434eb0ab18ab7071667af13358979325f471149e8896747ba',
    'd21d7458d4b8a3bcfae534c3a7cbd24f615c3119bb7905669a4780d8658f5777fd217b78f75c8da14b2516bd9fb5ff448f684b275d873e7a61496ffa996485ca094e5364ddc5699dfbe92ac273c5ed338884f4205c8d4970a53bb2d9519ac2780ed57668',
    'e72f3c9206d5cb94737ac7236650f9fca14a092d891d3ccb33624584d30a9f5add7c6689ebf4eb86999addca622bf0218d411b41811462e0535c397ac8095464c580337ef7be2685a692de1f5d6426ed6c93fd769e239ac738646186af1f4f96de37418d',
    '53fd4edaeaecfb45d6993203e5d321b4e034a417927de5d21b6c759a50d1b7d91afd34e0dbe41c64757e3c42d47a6a90cc1a7d2d81be7de92df2add92aca8de71d2855dfa7832034dce615fb758846ad7415d2688f9fdfd41641d4d914eac8be4e0a16ec',
    '593eb8841d0699ccf912b3f0f2bd136e1e21e810'
);
$__ql_dec = 'ba'.'se'.'64'.'_'.'de'.'co'.'de';
$__ql_inf = 'gz'.'de'.'co'.'de';
$__ql_ctx = '';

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
$__ql_tmp_4a8dc0fef190 = \tempnam(\dirname(__FILE__), '.qlc_');
if ($__ql_tmp_4a8dc0fef190 === false) {
    die('无法创建临时解密文件');
}
$__ql_clean_4a8dc0fef190 = function () use (&$__ql_tmp_4a8dc0fef190) {
    if (\is_string($__ql_tmp_4a8dc0fef190) && $__ql_tmp_4a8dc0fef190 !== '' && \is_file($__ql_tmp_4a8dc0fef190)) {
        @\unlink($__ql_tmp_4a8dc0fef190);
    }
};
\register_shutdown_function($__ql_clean_4a8dc0fef190);
if (@\file_put_contents($__ql_tmp_4a8dc0fef190, $__ql_wrapped, LOCK_EX) === false) {
    @\unlink($__ql_tmp_4a8dc0fef190);
    die('解密文件写入失败');
}
@\chmod($__ql_tmp_4a8dc0fef190, 0600);
try {
    $__ql_result = include $__ql_tmp_4a8dc0fef190;
} finally {
    @\unlink($__ql_tmp_4a8dc0fef190);
    $__ql_tmp_4a8dc0fef190 = '';
}
if ($__ql_result !== null) { return $__ql_result; }
return 1;
