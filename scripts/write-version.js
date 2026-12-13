#!/usr/bin/env node
/**
 * Writes WRITEPATH/version.json (or version.json at project root) from the git tag.
 * Usage: node scripts/write-version.js
 * Run after tagging a release (e.g. git tag v1.4.0).
 */
const { execSync } = require('child_process');
const fs = require('fs');
const path = require('path');

const root = path.join(__dirname, '..');
const outDir = process.env.VERSION_OUT_DIR || path.join(root, 'writable');
const outFile = path.join(outDir, 'version.json');

const run = (cmd) => {
    try {
        return execSync(cmd, { cwd: root, encoding: 'utf8' }).trim();
    } catch {
        return '';
    }
};

let tag = run('git describe --tags --abbrev=0');
let version = tag.replace(/^v/i, '') || 'dev';
const commit = run('git rev-parse --short HEAD');
const builtAt = new Date().toISOString();

const payload = { version, commit, built_at: builtAt };

fs.mkdirSync(outDir, { recursive: true });
fs.writeFileSync(outFile, JSON.stringify(payload, null, 2) + '\n', 'utf8');
console.log(`Wrote ${path.relative(root, outFile)}:`, payload);
