const defaultConfig = require('@wordpress/scripts/config/webpack.config');

// Adds the shared Swiper bundle next to the auto-discovered block.json entries.
const baseEntry = defaultConfig.entry;

module.exports = {
	...defaultConfig,
	entry: () => ({
		...(typeof baseEntry === 'function' ? baseEntry() : baseEntry),
		'swiper/index': './src/swiper/index.ts',
	}),
};
