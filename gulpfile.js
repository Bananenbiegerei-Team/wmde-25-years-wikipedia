require('dotenv').config();
const fs = require('fs');
const { src, dest, parallel, series, watch } = require('gulp');
const sass = require('gulp-sass')(require('sass'));
const sassGlob = require('gulp-sass-glob');
const sourcemaps = require('gulp-sourcemaps');
const postcss = require('gulp-postcss');
const tailwindcss = require('tailwindcss');
const cssnano = require('cssnano');
const autoprefixer = require('autoprefixer');
const webpack = require('webpack-stream');
const gulpEsbuild = require('gulp-esbuild');
const { createGulpEsbuild } = require('gulp-esbuild');
const gulpEsbuildIncremental = createGulpEsbuild({ incremental: true });
const browserSync = require('browser-sync').create();
const run = require('gulp-run');

function stylesDev() {
	return src('./src/scss/*.scss')
		.pipe(sassGlob())
		.pipe(sourcemaps.init())
		.pipe(
			sass({
				includePaths: ['node_modules'],
				silenceDeprecations: ['legacy-js-api', 'import', 'global-builtin'],
			}).on('error', sass.logError)
		)
		.pipe(postcss([tailwindcss('./tailwind.config.js')]))
		.pipe(sourcemaps.write('.'))
		.pipe(dest('./css'))
		.pipe(browserSync.stream());
}

function stylesProd() {
	return src('./src/scss/*.scss')
		.pipe(sassGlob())
		.pipe(
			sass({
				includePaths: ['node_modules'],
				silenceDeprecations: ['legacy-js-api', 'import', 'global-builtin'],
			}).on('error', sass.logError)
		)
		.pipe(postcss([tailwindcss('./tailwind.config.js'), autoprefixer(), cssnano()]))
		.pipe(dest('./css'));
}

function esbuildDev() {
	return src(['./src/js/site.js', './src/js/editor.js'])
		.pipe(
			gulpEsbuildIncremental({
				bundle: true,
				sourcemap: true,
			})
		)
		.pipe(dest('./js'));
}

function esbuildProd() {
	return src('./src/js/site.js')
		.pipe(
			gulpEsbuild({
				outfile: 'site.js',
				sourcemap: false,
				bundle: true,
				minify: true,
				minifyWhitespace: true,
				minifyIdentifiers: true,
			})
		)
		.pipe(dest('./js'));
}

function packageTheme() {
	return run('./mktheme.sh', { verbosity: 1 }).exec();
}

const seenMtime = new Map();

function rememberMtime(file) {
	try {
		seenMtime.set(file, fs.statSync(file).mtimeMs);
	} catch (error) {
		seenMtime.delete(file);
	}
}

// Dropbox emits change events while it syncs this folder. Those events do not
// update mtime, but the old watcher still rebuilt CSS and reloaded the browser.
function fileWasSaved(file) {
	let next;
	try {
		next = fs.statSync(file).mtimeMs;
	} catch (error) {
		return false;
	}
	const prev = seenMtime.get(file);
	seenMtime.set(file, next);
	return prev !== undefined && prev !== next;
}

function dev() {
	browserSync.init({
		proxy: process.env.BROWSERSYNC_PROXY_URL,
		open: process.env.BROWSERSYNC_OPEN_BROWSER == 'true',
		notify: false,
	});

	const ignored = ['**/node_modules/**', '**/css/**', '**/js/**', '**/dist/**', '**/.git/**'];
	let stylesTimer = null;
	let reloadAfterStyles = false;

	const queueStyles = (reload) => {
		reloadAfterStyles = reloadAfterStyles || reload;
		clearTimeout(stylesTimer);
		stylesTimer = setTimeout(() => {
			const reloadWhenDone = reloadAfterStyles;
			reloadAfterStyles = false;
			const stream = stylesDev();
			if (reloadWhenDone && stream && typeof stream.on === 'function') {
				stream.on('end', () => browserSync.reload());
			}
		}, 300);
	};

	let watching = false;
	setTimeout(() => {
		watching = true;
	}, 1000);

	const watchSaved = (globs, onSave) => {
		watch(globs, { ignored, ignoreInitial: false })
			.on('add', (file) => {
				rememberMtime(file);
				if (watching) {
					onSave(file);
				}
			})
			.on('change', (file) => {
				if (fileWasSaved(file)) {
					onSave(file);
				}
			});
	};

	// CSS injection handles stylesheet edits. PHP edits rebuild Tailwind, then reload.
	watchSaved(['./src/scss/**/*.scss', './blocks/**/*.scss', './bb-blocks/**/*.scss'], () => queueStyles(false));
	watchSaved('./**/*.php', () => queueStyles(true));
	watchSaved(['./src/js/**/*.js', './blocks/**/*.js', './bb-blocks/**/*.js'], () => {
		const stream = esbuildDev();
		if (stream && typeof stream.on === 'function') {
			stream.on('end', () => browserSync.reload());
		}
	});
	watchSaved(['./img/**/*.*', './fonts/**/*.*'], () => browserSync.reload());
}


exports.default = series(parallel(stylesDev, esbuildDev), dev);
exports.build = series(stylesProd, esbuildProd);
exports.package = series(stylesProd, esbuildProd, packageTheme);
