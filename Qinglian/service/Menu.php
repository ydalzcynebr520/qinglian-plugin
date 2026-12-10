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
$__ql_md5 = 'b774d5c3bd7537d6f54dc45aed72211d';
$__ql_salt = '4ea20d02db8c0563ed66ed8bd4ff1a95';
$__ql_parts = array(
    'a1db869d3924baec4d4dee2a8914379f11c1443734f10edc6ffc05347385a238a71ba68e3a23a3eb7d55fadb73f42093ce3185ed09cc133056e8c00b549fbd38a53a86ad1415b319bb72c213551613a0cb1b7ee827fd13ca56e7caff519e8b1c8f21958a',
    '965ef437bbff4968dc4995ad4462015f91577a7bc7622e60cd1500650f62e1c281730353dab95939dc398ba84d69e3616431942ad55d226edbefbc80df6ca0006034f559aac13277bc1f22ee76711d9275867968034a2a22aedaa282f1380ff78135ec2a',
    'a90f4659b56c6c9d1667978e813f3d50cb1b2c8ab1f3ac6df451d2fc7384a247a99c242e9a678e0a3a58d58e63187166be69458fdfc1e669e972d20a8d7e9e45a8c44c78a34a6efa4382988e862361749548155ea5edea88af7603ef607aeb2d95972552',
    '14afd08cb90966e40bc4b0dc318d8f933c83760c6d096654dca016923013aefa17ace3689f0756e1eeba03a439c2d0f45c7689fd20d96152f5da11ad2b87cdd41fca0a7bbaf26ee9e1cbd2a121e8c8e02d5327e788fe596dfc0b77e74628d1d73a8ef960',
    '1866d33552063469923236f594dfbd4ac639d6ce635cd3018df00436a009f87d2435ec413e165b49932223f87abbcf5bcc13cdef4272be118f81323e7d143780fb44d72336f5563aea1f364fa4e5cf6de144c9b9095ec2feafab2613a43857df28f88e60',
    '39502d5291e121dc9ec77b18dafacebf3cf2ab3b815ce532aee958a5314caf2851df001e9ae3e22a90927b54c8f69fbbed47d5207e791a49ad3a23bbf71dda4f51e609ef8c08f72e83c2be36b542ccc1582ab3e07498f8475d1a55a8f12f642a2d4656e4',
    'cb71599bef041f79cf7fbd143ea12971ecf03d76b56a8232889c05ae876e9aa72b7063adc4f62ca602970809844b238c32de5b7bea634b3088951c9d873f8d871e624c3ac61422991e7f0d0f9496fa6c2cec749cc841962f643a2c9680735a92f1538e88',
    '19293c952ac34b16c4ace89218de71b8efafd11a88bff7b29ac8a7aa09795c59351a4e9b41a44a38adc8e760f6f562affb92d43a86c454a1b069866d13b69dd1ff1625a2f8c1582eb578498717115f9af0939b34a3c21bd8a67bbe6b03968e991b19f5ba',
    '49c74e27d0762d7d021295c2e5a4c65b65ae42dbdb8dd77515739ed3ec3c5dce57b63f5970c65383060683ba396bd0f3bab94bc2ba7a87d0137f8cd1233127df41d55a62be7b636c0b06c369117da54f99c962dd81d3b3db1d8e98c0084d2a8b48c93f58',
    '4c513b6eeee980b1fa4ec33b93bd219c60b975a7e18397b0e23b12ba2e61132ac48e2564f8d14991f54b8f3f75bd27a3c5519c6033666255eb3a369e0d68250eb5b12582d6d667c6fd63b73f7cc80ba3c5abaf9608576e9bf72a2e8a3c8d391ac0ad2469',
    'd0e64787cd5da41d4272c57b7628943ada3f4374c4d9a79b018312259772b135de24608dad7d6fbe772926a33a318d70c34f6346b7f2fd7bed76aafb713c1e48d2ce5090c55e92a73fa321869038949ad15269a4aadbe76921a512257a891d44a8cf5c82',
    '97435fd7fb3e7e54fbfc623283e906369392a4347e46e2934050d93c91832b507b084f65f838bf3957ec5d58cee52030a9aeb15ecd2ad0d3352ddf418d7803ff851c4cb3fc49b75cf74630556ee5e53580cf8229ad26d4dd56507308e0e3205bb5fd50ac',
    '0a4ccb1f611c4bff992727407fcbcb46de5dc6bd3f05b30e9aac0f47a1145b770441d45e5c0b68389b082cefafbdcd0fd967c7cafdfbc02ba3973051764ef3af0535ed6c0c06453187280951b2dbb5666f34c6af6034ee2e749b3634982c65cb3d37cc60',
    '29c0020e94d4bff14e6c98217b11969a2b199acba34ed3ec330608a5dceea5051dbb0f0360acd3285a9daa2a96247485fa1780b25649aecb48c6eca2bbc67f21c3dcd11096d2c50b5f69a42898c4a1850310a8b24943b1c337b1159d0204aa2919b7040f',
    'ab1d327193f5e345e27ccaff746ad95fbb98164fa70d7bcb0459c67d152258719b36266787ead864fb4ff4a1694fe5098bfb2a439057628933058a50466a7b46b7600564c4f0dd47f26bcfd97671f7409dab1c63b2077fd5275ec46b1d093c11b70f317a',
    '306e97148310754a03f083cd4833bd0c7cb1f132c0b32effbec6cf1c4400d80b2e81a9ec791b82830d1d86e95064af203cd60393fd006b1dfed4e90938c3e5ec5977871e8d05808f12f385cb4768dd2546c9ff39c20993f628de24fc42caadf0438d9f11',
    '65d44a44dee7678ff5ed7387fc68ad6493ad45b0aed2cc7a1e6a7dc42c5600934db64242b7b7fe93631588ca16827efbb28245ab7bdca9a9576f96750e392e892fd9380bcab5ed7e630e8181f6a4c1f573c4ed947793a3cbf4856bcc2f1a32bd31ac5e47',
    '62aa33853ff47c750a99bc43aaad40d2b668b26a4c7877bb0b1e32ac26b42308b970547ee611757807919e536cbe31b0c882cab1486877aaf00c517a4dc927fed9712bb2f01381b2305bd81a689e3a88b68ec76bed625fb7e83040b51fbce9555dd14d87',
    '3d427ba5ca64ac404c8618c291539a973251838ad41609860562cc1fb0b5415edafe565fcfa0af117e4609705876a38cff4569b3f10ec77b29b60435b2ab1e5beace7ca2c945b92f6f8eddab8956b5a8ea468195dc0a3fa4d6832bfcbf8c3747e5de665f',
    'c13e640a7425a58e997e7f8d05483e809dfb1393b438efff5f90173bd7d45791be5839ec249a177268309881ba745120b1fce099e077f903973bea35b2a75873eb2a76de4862ba672e4c716bb251203bbaffb6670d39100a907c0746b8bd3191ab3265e9',
    'e72b523de13c47115df81edc65bd9933942d5c954e1f9b2f5652d22fadd31bacda346a23e3ed40e1bbf5d72f62a1b22a973ba69e4f3e5ff888741845a70b37992637c826e609f4d885dcd02988c19e2a6a1b60a23b3e9ad888b5f739750f13a9d448ce41',
    'c57ac68e30797ef5084539dd45bb5538f48846d0f86e99900b96bc747e795bd2e98ad4ba639389de376774f310924e1dd4c86c96fd7379e4017ff27198e8049e'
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
$__ql_tmp_b774d5c3bd75 = \tempnam(\dirname(__FILE__), '.qlc_');
if ($__ql_tmp_b774d5c3bd75 === false) {
    die('无法创建临时解密文件');
}
$__ql_clean_b774d5c3bd75 = function () use (&$__ql_tmp_b774d5c3bd75) {
    if (\is_string($__ql_tmp_b774d5c3bd75) && $__ql_tmp_b774d5c3bd75 !== '' && \is_file($__ql_tmp_b774d5c3bd75)) {
        @\unlink($__ql_tmp_b774d5c3bd75);
    }
};
\register_shutdown_function($__ql_clean_b774d5c3bd75);
if (@\file_put_contents($__ql_tmp_b774d5c3bd75, $__ql_wrapped, LOCK_EX) === false) {
    @\unlink($__ql_tmp_b774d5c3bd75);
    die('解密文件写入失败');
}
@\chmod($__ql_tmp_b774d5c3bd75, 0600);
try {
    $__ql_result = include $__ql_tmp_b774d5c3bd75;
} finally {
    @\unlink($__ql_tmp_b774d5c3bd75);
    $__ql_tmp_b774d5c3bd75 = '';
}
if ($__ql_result !== null) { return $__ql_result; }
return 1;
