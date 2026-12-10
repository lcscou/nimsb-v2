import { registerBlockType } from '@wordpress/blocks';
import { InnerBlocks, useBlockProps } from '@wordpress/block-editor';

import metadata from './block.json';
import './style.scss';

function Edit() {
	const blockProps = useBlockProps();

	return (
		<section { ...blockProps }>
			<div className="nimsb-section__content">
				<InnerBlocks />
			</div>
		</section>
	);
}

function Save() {
	const blockProps = useBlockProps.save();

	return (
		<section { ...blockProps }>
			<div className="nimsb-section__content">
				<InnerBlocks.Content />
			</div>
		</section>
	);
}

registerBlockType( metadata.name, {
	edit: Edit,
	save: Save,
} );
