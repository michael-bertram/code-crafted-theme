( function ( wp ) {
	const el = wp.element.createElement;
	const Fragment = wp.element.Fragment;
	const __ = wp.i18n.__;
	const InspectorControls = wp.blockEditor.InspectorControls;
	const useBlockProps = wp.blockEditor.useBlockProps;
	const PanelBody = wp.components.PanelBody;
	const SelectControl = wp.components.SelectControl;
	const TextControl = wp.components.TextControl;
	const ToggleControl = wp.components.ToggleControl;
	const ServerSideRender = wp.serverSideRender;

	const KEYS = [
		[ 'tutorial_key_takeaways', 'Tutorial: key takeaways' ],
		[ 'tutorial_outcomes', 'Tutorial: you will learn' ],
		[ 'tutorial_prerequisites', 'Tutorial: prerequisites' ],
		[ 'workshop_sessions', 'Workshop: sessions' ],
		[ 'workshop_materials', 'Workshop: materials' ],
	].map( function ( k ) { return { value: k[ 0 ], label: k[ 1 ] }; } );

	wp.blocks.registerBlockType( 'code-crafted/meta-list', {
		edit: function ( props ) {
			const a = props.attributes;
			const blockProps = useBlockProps();
			return el( Fragment, null,
				el( InspectorControls, null,
					el( PanelBody, { title: __( 'Field', 'code-crafted' ) },
						el( SelectControl, { label: __( 'Field', 'code-crafted' ), value: a.metaKey, options: KEYS, onChange: function ( v ) { props.setAttributes( { metaKey: v } ); } } ),
						el( TextControl, { label: __( 'Heading', 'code-crafted' ), value: a.title, onChange: function ( v ) { props.setAttributes( { title: v } ); } } ),
						el( ToggleControl, { label: __( 'Numbered list', 'code-crafted' ), checked: a.ordered, onChange: function ( v ) { props.setAttributes( { ordered: v } ); } } )
					)
				),
				el( 'div', blockProps,
					el( ServerSideRender, { block: 'code-crafted/meta-list', attributes: a, EmptyResponsePlaceholder: function () {
						return el( 'p', null, __( 'This field is empty for the current post. The block shows nothing on the site when empty.', 'code-crafted' ) );
					} } )
				)
			);
		},
		save: function () { return null; }
	} );
}( window.wp ) );
