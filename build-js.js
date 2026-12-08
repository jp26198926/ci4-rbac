#!/usr/bin/env node
/**
 * Build script — minifies app JS files with Terser.
 * Usage: node build-js.js
 */
const { execSync } = require('child_process');
const fs = require('fs');
const path = require('path');

const SRC_DIR = path.join(__dirname, 'public', 'assets', 'js', 'app');
const files = fs.readdirSync(SRC_DIR).filter(f => f.endsWith('.js') && !f.endsWith('.min.js'));

for (const file of files) {
    const input = path.join(SRC_DIR, file);
    const output = path.join(SRC_DIR, file.replace('.js', '.min.js'));
    execSync(`npx terser "${input}" -o "${output}" -c -m`, { stdio: 'inherit' });
    console.log(`  ${file} -> ${path.basename(output)}`);
}

console.log(`\nMinified ${files.length} files.`);
