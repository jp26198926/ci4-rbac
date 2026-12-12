#!/usr/bin/env node
/**
 * Build script — obfuscates app JS sources into public/assets/js/app/.
 *
 * Sources live in app/Views/<module>/script/<name>.js
 * Output is written to public/assets/js/app/<name>.js (same basename).
 *
 * Usage: node build-js.js
 */
const fs = require('fs');
const path = require('path');
const JavaScriptObfuscator = require('javascript-obfuscator');

const VIEWS_DIR = path.join(__dirname, 'app', 'Views');
const OUT_DIR = path.join(__dirname, 'public', 'assets', 'js', 'app');

const OBFUSCATE_OPTIONS = {
    compact: true,
    // NOTE: selfDefending / controlFlowFlattening / deadCodeInjection break jQuery 2 ready
    // ("Invalid array length"). Keep string + identifier obfuscation only.
    controlFlowFlattening: false,
    deadCodeInjection: false,
    identifierNamesGenerator: 'hexadecimal',
    renameGlobals: false,
    selfDefending: false,
    splitStrings: true,
    splitStringsChunkLength: 8,
    stringArray: true,
    stringArrayEncoding: ['base64'],
    stringArrayThreshold: 0.75,
    transformObjectKeys: false,
    unicodeEscapeSequence: false,
};

function findSources() {
    const sources = [];
    for (const entry of fs.readdirSync(VIEWS_DIR, { withFileTypes: true })) {
        if (!entry.isDirectory()) {
            continue;
        }
        const scriptDir = path.join(VIEWS_DIR, entry.name, 'script');
        if (!fs.existsSync(scriptDir)) {
            continue;
        }
        for (const file of fs.readdirSync(scriptDir)) {
            if (file.endsWith('.js')) {
                sources.push(path.join(scriptDir, file));
            }
        }
    }
    return sources;
}

fs.mkdirSync(OUT_DIR, { recursive: true });

const sources = findSources();
if (sources.length === 0) {
    console.error('No sources found under app/Views/*/script/*.js');
    process.exit(1);
}

for (const input of sources) {
    const name = path.basename(input);
    const output = path.join(OUT_DIR, name);
    const code = fs.readFileSync(input, 'utf8');
    const result = JavaScriptObfuscator.obfuscate(code, OBFUSCATE_OPTIONS);
    fs.writeFileSync(output, result.getObfuscatedCode(), 'utf8');
    console.log(`  ${path.relative(__dirname, input)} -> ${path.relative(__dirname, output)}`);
}

console.log(`\nObfuscated ${sources.length} files.`);
