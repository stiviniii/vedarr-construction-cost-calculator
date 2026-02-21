import { registerBlockType } from '@wordpress/blocks';
import { useBlockProps, InspectorControls } from '@wordpress/block-editor';
import { PanelBody, TextControl } from '@wordpress/components';
import metadata from './block.json';

registerBlockType(metadata.name, {
    edit: ({ attributes, setAttributes }) => {
        const { areaField, basicMultipliers, standardMultipliers, luxuryMultipliers } = attributes;

        const updateMultiplier = (tier, key, value) => {
            const attrName = `${tier}Multipliers`;
            const newMultipliers = { ...attributes[attrName], [key]: parseFloat(value) || 0 };
            setAttributes({ [attrName]: newMultipliers });
        };

        const renderTierControls = (tier, label, multipliers) => (
            <PanelBody title={`${label} Multipliers`} initialOpen={false}>
                {Object.keys(multipliers).map((key) => (
                    <TextControl
                        key={key}
                        label={key.charAt(0).toUpperCase() + key.slice(1).replace(/([A-Z])/g, ' $1')}
                        type="number"
                        value={multipliers[key]}
                        onChange={(val) => updateMultiplier(tier, key, val)}
                    />
                ))}
            </PanelBody>
        );

        return (
            <>
                <InspectorControls>
                    <PanelBody title="Core Settings">
                        <TextControl
                            label="Area Field Name"
                            help="The ACF field name to use for the area calculation. Defaults to 'area'."
                            value={areaField}
                            onChange={(value) => setAttributes({ areaField: value })}
                        />
                    </PanelBody>
                    {renderTierControls('basic', 'Basic', basicMultipliers)}
                    {renderTierControls('standard', 'Standard', standardMultipliers)}
                    {renderTierControls('luxury', 'Luxury', luxuryMultipliers)}
                </InspectorControls>
                <div {...useBlockProps()}>
                    <div style={{ padding: '20px', border: '2px dashed #ccc', textAlign: 'center', background: '#f9f9f9', borderRadius: '8px' }}>
                        <strong style={{ display: 'block', fontSize: '1.1rem', marginBottom: '5px' }}>Vedarr Construction Cost Calculator</strong>
                        <p style={{ margin: '0 0 10px 0', color: '#666' }}>Using area from ACF field: <code>{areaField || 'area'}</code></p>
                        <div style={{ fontSize: '0.85rem', color: '#444' }}>
                            <span style={{ marginRight: '10px' }}>🟢 Defaults loaded</span>
                            <span>⚙️ Customize in Sidebar</span>
                        </div>
                    </div>
                </div>
            </>
        );
    },
    save: () => null, // Dynamic block
});
