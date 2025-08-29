const plugins = [
    require('postcss-import'),
    require('postcss-nested-ancestors'),
    require('postcss-nested'),
    require('autoprefixer'),
];

// Only add cssnano for production builds (minified versions)
if (process.env.NODE_ENV === 'production') {
    plugins.push(
        require('cssnano')({
            preset: ['default', {
                discardComments: {
                    removeAll: true,
                },
            }],
        })
    );
}

module.exports = {
    plugins: plugins,
};