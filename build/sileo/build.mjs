import { build } from 'esbuild';
import { copyFileSync, readFileSync } from 'node:fs';

const assets = '../../assets/';
const license = file => readFileSync('node_modules/' + file, 'utf8').trim();
const notices = [
    'Sileo by Aaryan (https://github.com/hiaaryan/sileo) — MIT License',
    'React, React DOM and Scheduler\n' + license('react/LICENSE'),
    'Motion, Motion DOM and Motion Utils\n' + license('motion/LICENSE.md'),
    'Framer Motion\n' + license('framer-motion/LICENSE.md'),
    'tslib\n' + license('tslib/LICENSE.txt'),
];

// The Content-Security-Policy blocks styles written by scripts, so Sileo's
// come from assets/sileo.css instead.
const stylesFromFile = {
    name: 'styles-from-file',
    setup({ onLoad }) {
        onLoad({ filter: /sileo\/dist\/index\.mjs$/ }, ({ path }) => {
            const source = readFileSync(path, 'utf8');
            const contents = source.replace(/^__insertCSS\(".*"\);?$/m, '');
            if (contents === source) throw new Error('Sileo changed how it adds its styles. Update build.mjs.');
            return { contents, loader: 'js' };
        });
    },
};

await build({
    entryPoints: ['index.jsx'],
    outfile: assets + 'sileo.min.js',
    bundle: true, format: 'esm', minify: true, target: 'es2020',
    jsx: 'automatic', define: { 'process.env.NODE_ENV': '"production"' },
    legalComments: 'inline',
    plugins: [stylesFromFile],
    banner: { js: '/*! Generated with npm run build in build/sileo.\n' + notices.join('\n\n') + '\n*/' },
});
copyFileSync('node_modules/sileo/dist/styles.css', assets + 'sileo.css');
