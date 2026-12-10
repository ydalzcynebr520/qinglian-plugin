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
(function () {'use strict';function enhance() {var button = document.getElementById('ql-sync-status');if (!button) {return;} var text = document.getElementById('ql-sync-text');button.setAttribute('aria-live','polite');button.setAttribute('aria-haspopup','true');button.addEventListener('keydown',function (event) {if (event.key === 'Enter' || event.key === ' ') {event.preventDefault();button.click();}});if (text && !text.getAttribute('data-ql-sync-ready')) {text.setAttribute('data-ql-sync-ready','1');}} if (document.readyState === 'loading') {document.addEventListener('DOMContentLoaded',enhance,{once: true});} else {enhance();}})();