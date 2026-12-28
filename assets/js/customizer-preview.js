/**
 * Senja Store — Customizer live preview (vanilla JS, zero jQuery).
 * Updates colour pickers, rounded corner picker, and Liquid Glass tokens instantly.
 */
(function (api) {
	'use strict';

	if (!api) {
		return;
	}

	var config = window.senjaStorePreviewConfig || {};
	var colorPresets = config.colorPresets || {};
	var radiusPresets = config.radiusPresets || {};
	var glassPresets = config.glassPresets || {};
	var root = document.documentElement.style;

	function cleanHex(hex, fallback) {
		if (typeof hex !== 'string') {
			return fallback;
		}
		var trimmed = hex.trim();
		if (/^#[0-9a-fA-F]{6}$/.test(trimmed)) {
			return trimmed;
		}
		if (/^#[0-9a-fA-F]{3}$/.test(trimmed)) {
			return '#' + trimmed[1] + trimmed[1] + trimmed[2] + trimmed[2] + trimmed[3] + trimmed[3];
		}
		return fallback;
	}

	function hexToRgb(hex, fallback) {
		var h = cleanHex(hex, fallback).slice(1);
		return parseInt(h.slice(0, 2), 16) + ', ' + parseInt(h.slice(2, 4), 16) + ', ' + parseInt(h.slice(4, 6), 16);
	}

	function darkenHex(hex, factor, fallback) {
		var h = cleanHex(hex, fallback).slice(1);
		var r = Math.max(0, Math.min(255, Math.round(parseInt(h.slice(0, 2), 16) * factor)));
		var g = Math.max(0, Math.min(255, Math.round(parseInt(h.slice(2, 4), 16) * factor)));
		var b = Math.max(0, Math.min(255, Math.round(parseInt(h.slice(4, 6), 16) * factor)));
		return '#' + [r, g, b].map(function (n) { return ('0' + n.toString(16)).slice(-2); }).join('');
	}

	function applyColors() {
		var presetKey = api('senja_color_preset') ? api('senja_color_preset').get() : 'ocean';
		var primary = api('senja_primary_color') ? api('senja_primary_color').get() : '#0B79DF';
		var accent = api('senja_accent_color') ? api('senja_accent_color').get() : '#B45309';
		var bg = api('senja_bg_color') ? api('senja_bg_color').get() : '#F8FAFC';

		if (presetKey !== 'ocean' && presetKey !== 'custom' && colorPresets[presetKey]) {
			primary = colorPresets[presetKey].primary;
			accent = colorPresets[presetKey].accent;
			bg = colorPresets[presetKey].bg;
		}

		primary = cleanHex(primary, '#0B79DF');
		accent = cleanHex(accent, '#B45309');
		bg = cleanHex(bg, '#F8FAFC');

		root.setProperty('--senja-primary', primary);
		root.setProperty('--senja-primary-rgb', hexToRgb(primary, '#0B79DF'));
		root.setProperty('--senja-primary-dark', darkenHex(primary, 0.82, '#0B79DF'));
		root.setProperty('--senja-footer-bg', darkenHex(primary, 0.52, '#0B79DF'));
		root.setProperty('--senja-accent', accent);
		root.setProperty('--senja-accent-2', darkenHex(accent, 0.88, '#B45309'));
		root.setProperty('--senja-accent-rgb', hexToRgb(accent, '#B45309'));
		root.setProperty('--senja-bg', bg);
	}

	function applyRadius() {
		var key = api('senja_border_radius') ? api('senja_border_radius').get() : 'subtle';
		var preset = radiusPresets[key] || radiusPresets.subtle;
		if (!preset) {
			return;
		}
		root.setProperty('--senja-radius-sm', preset.sm);
		root.setProperty('--senja-radius', preset.base);
		root.setProperty('--senja-radius-lg', preset.lg);
		root.setProperty('--senja-radius-btn', preset.btn);
		root.setProperty('--senja-radius-input', preset.input);
		document.body.className = document.body.className.replace(/\bsenja-radius-[a-z]+\b/g, '').trim() + ' senja-radius-' + key;
	}

	function applyGlass() {
		var enabled = api('senja_glass_enabled') ? !!api('senja_glass_enabled').get() : true;
		document.body.classList.toggle('senja-solid-surface', !enabled);

		if (!enabled) {
			root.setProperty('--senja-glass-bg', '#ffffff');
			root.setProperty('--senja-glass-bg-strong', '#ffffff');
			root.setProperty('--senja-glass-bg-soft', '#ffffff');
			root.setProperty('--senja-glass-border', '#e5e7eb');
			root.setProperty('--senja-glass-border-soft', '#e5e7eb');
			root.setProperty('--senja-glass-blur', 'none');
			root.setProperty('--senja-glass-shadow', '0 1px 3px rgba(15,23,42,0.06),0 1px 2px rgba(15,23,42,0.04)');
			root.setProperty('--senja-glass-shadow-lg', '0 10px 30px rgba(15,23,42,0.08),0 1px 2px rgba(15,23,42,0.04)');
			return;
		}

		var presetKey = api('senja_glass_preset') ? api('senja_glass_preset').get() : 'ocean';
		var opacity = api('senja_glass_opacity') ? parseInt(api('senja_glass_opacity').get(), 10) : 74;
		var blur = api('senja_glass_blur') ? parseInt(api('senja_glass_blur').get(), 10) : 14;
		var tint = api('senja_glass_tint_color') ? api('senja_glass_tint_color').get() : '#F0F9FF';
		var glow1 = api('senja_glass_glow_primary') ? api('senja_glass_glow_primary').get() : '#0284C7';
		var glow2 = api('senja_glass_glow_secondary') ? api('senja_glass_glow_secondary').get() : '#06B6D4';
		var baseGrad = (glassPresets.ocean && glassPresets.ocean.base) ? glassPresets.ocean.base : ['#e0f2fe', '#f8fafc', '#ecfeff'];

		if (presetKey !== 'ocean' && presetKey !== 'custom' && glassPresets[presetKey]) {
			tint = glassPresets[presetKey].tint;
			glow1 = glassPresets[presetKey].glow1;
			glow2 = glassPresets[presetKey].glow2;
			baseGrad = glassPresets[presetKey].base;
		}

		opacity = Math.max(45, Math.min(95, isNaN(opacity) ? 74 : opacity));
		blur = Math.max(0, Math.min(28, isNaN(blur) ? 14 : blur));

		var tintRgb = hexToRgb(tint, '#F0F9FF');
		var g1Rgb = hexToRgb(glow1, '#0284C7');
		var g2Rgb = hexToRgb(glow2, '#06B6D4');
		var aStrong = (opacity / 100).toFixed(2);
		var aBase = Math.max(0.35, (opacity - 12) / 100).toFixed(2);
		var aSoft = Math.max(0.25, (opacity - 26) / 100).toFixed(2);

		root.setProperty('--senja-glass-bg', 'rgba(' + tintRgb + ',' + aBase + ')');
		root.setProperty('--senja-glass-bg-strong', 'rgba(' + tintRgb + ',' + aStrong + ')');
		root.setProperty('--senja-glass-bg-soft', 'rgba(' + tintRgb + ',' + aSoft + ')');
		root.setProperty('--senja-glass-border', 'rgba(255,255,255,0.7)');
		root.setProperty('--senja-glass-border-soft', 'rgba(255,255,255,0.5)');
		root.setProperty('--senja-glass-blur', 'blur(' + blur + 'px) saturate(150%)');
		root.setProperty('--senja-glass-teal', 'rgba(' + g1Rgb + ',0.16)');
		root.setProperty('--senja-glass-amber', 'rgba(' + g2Rgb + ',0.18)');
		root.setProperty('--senja-glass-shadow', '0 8px 32px rgba(' + g1Rgb + ',0.12),inset 0 1px 0 rgba(255,255,255,0.75)');
		root.setProperty('--senja-glass-shadow-lg', '0 20px 48px rgba(' + g1Rgb + ',0.16),inset 0 1px 0 rgba(255,255,255,0.8),inset 0 -1px 0 rgba(255,255,255,0.25)');
		root.setProperty('--senja-mesh-1', 'rgba(' + g1Rgb + ',0.38)');
		root.setProperty('--senja-mesh-1-soft', 'rgba(' + g1Rgb + ',0.24)');
		root.setProperty('--senja-mesh-2', 'rgba(' + g2Rgb + ',0.34)');
		root.setProperty('--senja-mesh-2-soft', 'rgba(' + g2Rgb + ',0.22)');
		root.setProperty('--senja-mesh-base-start', baseGrad[0]);
		root.setProperty('--senja-mesh-base-mid', baseGrad[1]);
		root.setProperty('--senja-mesh-base-end', baseGrad[2]);
	}

	['senja_color_preset', 'senja_primary_color', 'senja_accent_color', 'senja_bg_color'].forEach(function (id) {
		api(id, function (setting) { setting.bind(applyColors); });
	});

	api('senja_border_radius', function (setting) {
		setting.bind(applyRadius);
	});

	[
		'senja_glass_enabled',
		'senja_glass_preset',
		'senja_glass_tint_color',
		'senja_glass_glow_primary',
		'senja_glass_glow_secondary',
		'senja_glass_opacity',
		'senja_glass_blur'
	].forEach(function (id) {
		api(id, function (setting) { setting.bind(applyGlass); });
	});
})(window.wp && window.wp.customize);
