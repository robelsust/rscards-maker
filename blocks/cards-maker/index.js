(function (wp) {
    var registerBlockType = wp.blocks.registerBlockType;
    var el = wp.element.createElement;
    var __ = wp.i18n.__;
    var useBlockProps = wp.blockEditor.useBlockProps;

    registerBlockType('rscards-maker/card-creator', {
        edit: function () {
            var blockProps = useBlockProps({
                className: 'rscards-block-editor-preview'
            });

            return el(
                'div',
                blockProps,
                el('div', { className: 'rscards-block-editor-icon' }, '💌'),
                el('h4', { className: 'rscards-block-editor-title' }, __('RsCards Greeting Card Maker', 'rscards-maker')),
                el('p', { className: 'rscards-block-editor-desc' }, __('Visitors will see the interactive greeting card selector, customizer, live preview, and email sender here.', 'rscards-maker'))
            );
        },
        save: function () {
            return null; // Rendered dynamically by PHP
        }
    });
})(window.wp);
