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
(function () {'use strict';var KEY = 'cms_theme_mode';var root = document.documentElement;function normalize(mode) {return mode === 'dark' ? 'dark' : 'light';} function read() {var saved = null;try {saved = window.localStorage.getItem(KEY);} catch (e) {} if (saved === 'dark' || saved === 'light') {return saved;} try {var legacy = window.localStorage.getItem('ql-theme');if (legacy === 'dark' || legacy === 'light') {return legacy;}} catch (e) {} return root.getAttribute('data-theme') === 'dark' ? 'dark' : 'light';} function paintMeta(mode) {var meta = document.querySelector('meta[name="theme-color"]');if (meta) {meta.setAttribute('content',mode === 'dark' ? '#0f172a' : '#f8fafc');}} function updateButtons(mode) {var dark = mode === 'dark';document.querySelectorAll('[data-theme-toggle]').forEach(function (button) {button.setAttribute('aria-pressed',dark ? 'true' : 'false');button.setAttribute('aria-label',dark ? '切换浅色模式' : '切换深色模式');button.setAttribute('title',dark ? '切换浅色模式' : '切换深色模式');});} function apply(mode,persist) {var next = normalize(mode);root.setAttribute('data-theme',next);root.style.colorScheme = next;if (persist) {try {window.localStorage.setItem(KEY,next);} catch (e) {}} updateButtons(next);paintMeta(next);try {window.dispatchEvent(new CustomEvent('ql:themechange',{detail: {mode: next}}));} catch (e) {} return next;} function init() {apply(read(),false);document.querySelectorAll('[data-theme-toggle]').forEach(function (button) {if (button.getAttribute('data-ql-theme-bound') === '1') {return;} button.setAttribute('data-ql-theme-bound','1');button.addEventListener('click',function (event) {if (event) {event.preventDefault();} apply(root.getAttribute('data-theme') === 'dark' ? 'light' : 'dark',true);});});} window.QinglianTheme = {key: KEY,current: function () {return root.getAttribute('data-theme') === 'dark' ? 'dark' : 'light';},set: function (mode) {return apply(mode,true);},toggle: function () {return apply(this.current() === 'dark' ? 'light' : 'dark',true);}};window.QL_REMOTE_THEME = true;if (document.readyState === 'loading') {document.addEventListener('DOMContentLoaded',init,{once: true});} else {init();}})();