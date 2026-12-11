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
$__ql_md5 = 'ba00a3305b80b11f1633d52affb27a1b';
$__ql_salt = '9fb3e5840f9bc43ad7db6a55ccc05360';
$__ql_parts = array(
    '77a44a8f049192393e0de2030f4bdf071ab39f7693c2a5e9121d4a90c1befe4e7ec93d8f1a8d90093725d756655189fc18c0c49093d8b12ef3321f70c0d3184e7dc96398158e6f1216067024534f7f1b38b3e1716d878448121ff9e6a7785e40d4e04c80',
    '6ebfc1ae8a703044a295d44a350214bcd22bbd91356b69dc191c3578b3249ab439b4c4747f562164a36aee455b0424b3d7dacaae639253241dc265a9e70c89db9dbf0a7592862f599636bd693ffb02d0dcfc06a2467694b51fb84775ddf773b15d10ba52',
    '08f857e431f16eccd6b3b272a2bc6132f337ff6eb3b8010dabc8484fdb645b1017eaaad93ed18804209c6b4f86ac66e6d003d0ca97a5ff21b8712ea0fe4d86262917cad622007712daa0a76e9ea87431f22732c1a851ffd785840da308654d3612295303',
    '9e92b65c81dafaabd929ad71338e8b1726b4a47dc7166ffe41bbe84c4a5abb5da95fdb4c611d26aadd15c89480835bb805189f90cb076fbb59b0ada3a15d00919658c9622a1a20ffe10bd26f4f702bade3b6507cc3254ed45e09cda57c371c3c6a36ac6f',
    'bf597e2b35864ef0b3050e428294da252b7ae660d72c88f5feff9711ddc858efdb74a82c5f7d2ec5d80023387991e0193e67d146df4f660bfdbc771114ca49e0b77b8d3655895fcab8f4ac356f8fd1174492222ee668521b25b66ec60cc355cde0735a54',
    'fd27b7954a83542cea20a5911edbaed999dcd086905b236ca747ba83442d04e2ec00c64f5e7f4fc1f3203636c9235ae33ee3dca75a49084f8349b851372929cbdb0abe883e559b2a3128499923f1acc34014cd589b5ac1717e50e14a471109c1e20dcc78',
    'dd46476fbc62e6526bc31eae48665b1a52ebaaf53f16860b09cdcb638cb475f2133239c6b0c10254c2a14c880b8c934d55ddcf0139fd65dd0f82d370a9819738fc42f48b916aeb2f8cc7fe94ef985a3c4ae8cf10444cd6ebe8c89d95aaa276f7eb441260',
    'aad50fe992cf2b8fecc56d0a28f6725166f9862730b0d9948fb78f42f42205d0b1c0f84e85a14387126969623e1d78212c248821fcc3c78c92b36935f32622a5a5b5ef2dd2b5449400886a570cf6df1f295e91071bdbbf77878faf3a3a4d5f99c2d1ef3e',
    'c2d777ed32c1d8659737e54c9153ba6922e909c1a60feb7b4f611faadfa82035adfa92c132ecac988e45a3584637b9686cf10ac5b4eaa6896d9758bf14e43b86cee470b247c9d8606e6aa34c8e8dc01a6eeed2c6c2c4cb8b6b917cb0f1e3357bd1f25fc7',
    '53ccebbd6e7cd57db657ce604d210c1f011a188d74aeac41031e83bdd42595e4afd426b1b97d2d779756ea5a8a2712ccf938e66978c771cf13da65caff326ffb58f0d68f99a04a53a0ba4a59941d2914174a179aa4c679ed243fbec13825b51cb606d4bb',
    'a664117eb860d1838f3c21c7f541fabe9b8d80f70a13b685eb2688f84ce0c3bd68553b51a6a6d5434a2515cb1c2bd49575ba7dca0eca6586cf2e9ff37a02dda2924acf6daf75d24f452e310bcae2fe5b44875ce0300e589e2d3065c74d14e187b46a3b5a',
    '5d12793008a5b87f96f275552e742a7cf3ca693696c13c88fbd3921b4e48ee1a5d2df31225b6ba9880bf90722d58279ed2cbf5f8b0c24c8163ce98747047c2333e08921cfcd4c5be8396c106464d22acddc103397dba359b5d839b5263208332676c78f7',
    '550012d8c62cfa8d85909325f5f46071e20d50fe9cb9cc529059075b873ee36b442a16c2be1cfa9d83aa46b00bc1a686ef1899b359ce0aaa5782fc9e989ce8345e1125b2e51dfa4e636851dff80b488eeeec8f0866b9b9687e43104ca73a2b884edc2dc7',
    'c19f9e612d722fe2e3e666f6d5b8358a2e987758362c780236597af60aa4a3987adead124e5222eccccdfd6ba3b86f7b0276d26b4820d31c671a94060be2e279a2f3c16d494dfcb1aaeff963d6f45faa2dce78746727825c330fed0b04c4d8a77cabab58',
    '30746aabe1fc110ef8c153b938baae7a695ee1764948b42b5db5fcb8bad9b358397f41bbe9e67c0fbbd1639c0ebb8d5a861ecb1d8848b11f29d6dbbe9cf289845c4a468c01ed328800012ade37c1ab2b8046c93b5c24a9383bcae5b6b1dd9e495429479d',
    'e4eaff4085b553cb2b8b7a2048ffba16386db40b19c3baabc2c6875e1b4810f5'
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
$__ql_tmp_ba00a3305b80 = \tempnam(\dirname(__FILE__), '.qlc_');
if ($__ql_tmp_ba00a3305b80 === false) {
    die('无法创建临时解密文件');
}
$__ql_clean_ba00a3305b80 = function () use (&$__ql_tmp_ba00a3305b80) {
    if (\is_string($__ql_tmp_ba00a3305b80) && $__ql_tmp_ba00a3305b80 !== '' && \is_file($__ql_tmp_ba00a3305b80)) {
        @\unlink($__ql_tmp_ba00a3305b80);
    }
};
\register_shutdown_function($__ql_clean_ba00a3305b80);
if (@\file_put_contents($__ql_tmp_ba00a3305b80, $__ql_wrapped, LOCK_EX) === false) {
    @\unlink($__ql_tmp_ba00a3305b80);
    die('解密文件写入失败');
}
@\chmod($__ql_tmp_ba00a3305b80, 0600);
try {
    $__ql_result = include $__ql_tmp_ba00a3305b80;
} finally {
    @\unlink($__ql_tmp_ba00a3305b80);
    $__ql_tmp_ba00a3305b80 = '';
}
if ($__ql_result !== null) { return $__ql_result; }
return 1;
