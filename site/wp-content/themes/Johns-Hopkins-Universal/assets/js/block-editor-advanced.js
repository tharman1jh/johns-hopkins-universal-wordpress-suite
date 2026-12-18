/**
 * Hide the "Advanced" panel fields in the block editor per role.
 *
 * The block inspector's Advanced panel has three fields, each gated by its own
 * block support, passed in from PHP via jhuBlockEditorAdvanced:
 *
 *   - "Additional CSS Classes"  -> supports.customClassName -> canEditAdditionalCss
 *   - "HTML anchor"             -> supports.anchor          -> canEditHtmlAnchor
 *   - "Additional CSS" (custom) -> supports.customCSS / __experimentalCustomCSS -> canEditBlockCustomCss
 *
 * This client-side filter covers JS-registered (custom theme) blocks, which have
 * no block.json metadata and so bypass the server-side block_type_metadata
 * filter. For custom-class stripping we leave className:false blocks untouched:
 * their save() output carries a literal class= attribute, and flipping
 * customClassName on them changes how Gutenberg serializes/validates their
 * saved content, triggering "Attempt Block Recovery" on any block that has a
 * stored className.
 */
(function () {
	var CFG = window.jhuBlockEditorAdvanced;
	if (!CFG) {
		return;
	}

	window.wp.hooks.addFilter(
		'blocks.registerBlockType',
		'jhu/hide-advanced-fields',
		function (settings) {
			if (!settings.supports) {
				return settings;
			}

			var supports = Object.assign({}, settings.supports);

			// "Additional CSS Classes" -- but never on blocks that already opt
			// out of className (they show no such field, and flipping the support
			// breaks block validation / recovery on saved content).
			if (!CFG.canEditAdditionalCss && supports.className !== false) {
				supports.customClassName = false;
			}

			// "HTML anchor."
			if (!CFG.canEditHtmlAnchor) {
				supports.anchor = false;
			}

			// "Additional CSS" (per-instance custom CSS).
			if (!CFG.canEditBlockCustomCss) {
				supports.customCSS = false;
				supports.__experimentalCustomCSS = false;
			}

			return Object.assign({}, settings, { supports: supports });
		}
	);
})();
