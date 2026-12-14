#!/usr/bin/env node
/**
 * Membuat turunan WebP untuk setiap PNG di `public/images`.
 *
 * Penggunaan:
 *   npm run images:webp
 *   npm run images:webp -- --force      # tulis ulang meski sudah ada
 *   npm run images:webp -- --dry-run    # tampilkan rencana tanpa menulis
 *
 * Berkas PNG asli tidak pernah diubah. Nama turunan sama dengan nama asli,
 * hanya ekstensinya menjadi `.webp`, sehingga resolver aset dapat menemukannya
 * lewat kunci `webp` / `webps` / `webp_template` di `config/presentation.php`.
 *
 * Pengaturan encoder sengaja sama dengan Fase 8: quality 92, alpha 100,
 * effort 6. Tidak ada resize/upscaling dan metadata EXIF dipertahankan
 * seminimal mungkin agar ukuran tetap kecil.
 */

import { readdir, stat, writeFile } from 'node:fs/promises';
import { basename, dirname, extname, join, relative } from 'node:path';
import { fileURLToPath } from 'node:url';
import sharp from 'sharp';

const IMAGES_ROOT = fileURLToPath(new URL('../public/images/', import.meta.url));
const force = process.argv.includes('--force');
const dryRun = process.argv.includes('--dry-run');
const MAX_DEPTH = 4;

// Logo brand sengaja memakai format asli agar bentuk/warna identitas tidak
// berubah oleh kompresi lossy. Aset lain memakai WebP + fallback PNG.
const SKIP_DIRECTORIES = new Set(['_test', 'brand']);

const kb = (bytes) => `${Math.round(bytes / 1024)} KB`;

async function collectPngFiles(directory, depth = 0) {
    if (depth > MAX_DEPTH) return [];

    const entries = await readdir(directory, { withFileTypes: true });
    const files = [];

    for (const entry of entries) {
        const fullPath = join(directory, entry.name);

        if (entry.isDirectory()) {
            if (SKIP_DIRECTORIES.has(entry.name) || entry.name.startsWith('.')) continue;
            files.push(...(await collectPngFiles(fullPath, depth + 1)));
        } else if (entry.isFile() && extname(entry.name).toLowerCase() === '.png') {
            files.push(fullPath);
        }
    }

    return files;
}

async function exists(file) {
    try {
        await stat(file);
        return true;
    } catch {
        return false;
    }
}

async function main() {
    const pngFiles = (await collectPngFiles(IMAGES_ROOT)).sort();
    let processed = 0;
    let skipped = 0;
    let failed = 0;
    let sourceBytes = 0;
    let outputBytes = 0;

    for (const png of pngFiles) {
        const output = png.slice(0, -extname(png).length) + '.webp';
        const label = relative(IMAGES_ROOT, png).replaceAll('\\', '/');

        if (!force && (await exists(output))) {
            const [sourceInfo, outputInfo] = await Promise.all([stat(png), stat(output)]);

            if (outputInfo.mtimeMs >= sourceInfo.mtimeMs) {
                skipped += 1;
                console.log(`lewati   ${label} (WebP sudah ada, gunakan --force untuk menulis ulang)`);
                continue;
            }
        }

        try {
            const original = await stat(png);
            const buffer = await sharp(png)
                .webp({ quality: 92, alphaQuality: 100, effort: 6, smartSubsample: true })
                .toBuffer();

            if (!dryRun) {
                await writeFile(output, buffer);
            }

            processed += 1;
            sourceBytes += original.size;
            outputBytes += buffer.length;

            console.log(
                `${dryRun ? 'rencana' : 'tulis  '} ${label.padEnd(46)} ${kb(original.size).padStart(8)} -> ${kb(buffer.length).padStart(7)}`,
            );
        } catch (error) {
            failed += 1;
            console.error(`gagal    ${label}: ${error.message}`);
        }
    }

    if (processed > 0) {
        const percent = Math.round((outputBytes / sourceBytes) * 100);
        console.log(
            `\n${dryRun ? 'Rencana' : 'Selesai'}: ${processed} gambar, ${kb(sourceBytes)} -> ${kb(outputBytes)} (${percent}%).`,
        );
    } else {
        console.log('\nTidak ada PNG yang perlu diproses.');
    }

    console.log(`Dilewati: ${skipped}. Gagal: ${failed}.`);
    console.log(`Folder: ${basename(dirname(IMAGES_ROOT))}/images`);

    if (failed > 0) process.exitCode = 1;
}

main().catch((error) => {
    console.error(error);
    process.exitCode = 1;
});
