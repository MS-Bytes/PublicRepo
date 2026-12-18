(function (wp) {
	if (!wp || !wp.blocks || !window.INCC_BLOCKS) return;
	var el = wp.element.createElement, be = wp.blockEditor, c = wp.components, SSR = wp.serverSideRender;
	window.INCC_BLOCKS.forEach(function (d) {
		wp.blocks.registerBlockType(d.name, {
			apiVersion: 3, title: d.title, icon: d.icon, category: 'incc', attributes: d.attributes,
			supports: { html: false, align: ['full', 'wide'] },
			edit: function (p) {
				var props = be.useBlockProps({ className: 'incc-edit' });
				var ctl = d.controls.map(function (x) {
					var v = p.attributes[x.k], set = function (n) { var o = {}; o[x.k] = n; p.setAttributes(o); };
					if (x.t === 'select') return el(c.SelectControl, { key: x.k, label: x.l, value: v, options: x.o, onChange: set, __nextHasNoMarginBottom: true });
					if (x.t === 'toggle') return el(c.ToggleControl, { key: x.k, label: x.l, checked: !!v, onChange: set, __nextHasNoMarginBottom: true });
					return el(c.TextControl, { key: x.k, label: x.l, value: v, onChange: set, __nextHasNoMarginBottom: true });
				});
				return el('div', props,
					el(be.InspectorControls, null, el(c.PanelBody, { title: 'Settings', initialOpen: true }, ctl)),
					el('div', { className: 'incc-edit-label' }, d.title),
					el(SSR, { block: d.name, attributes: p.attributes, httpMethod: 'POST' }));
			},
			save: function () { return null; }
		});
	});
})(window.wp);
