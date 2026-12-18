import { copyFile, mkdir } from 'node:fs/promises';
import { fileURLToPath } from 'node:url';
const source = new URL('../node_modules/bootstrap/dist/css/bootstrap.min.css', import.meta.url);
const outputDirectory = new URL('../public/assets/vendor/', import.meta.url);
const destination = new URL('../public/assets/vendor/bootstrap.min.css', import.meta.url);

await mkdir(outputDirectory, { recursive: true });
await copyFile(source, destination);
console.log(`Copied Bootstrap CSS to ${fileURLToPath(destination)}`);
