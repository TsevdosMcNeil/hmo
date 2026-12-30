import { registerBlockStyle, registerBlockVariation } from '@wordpress/blocks';
import { addFilter } from '@wordpress/hooks';

/**
 * Replaces Bud's roots.register.filters / variations / styles.
 * Loads *.filter.js, *.variation.js and *.style.js, as Bud did. They export the same
 * object (or named exports) as before, so those files don't need changes.
 */
const load = (modules) => Object.values(modules).map((module) => module.default ?? module);

load(import.meta.glob('./filters/**/*.filter.{js,jsx}', { eager: true }))
  .forEach(({ hook, name, callback }) => addFilter(hook, name, callback));

load(import.meta.glob('./variations/**/*.variation.{js,jsx}', { eager: true }))
  .forEach(({ block, ...variation }) => registerBlockVariation(block, variation));

load(import.meta.glob('./styles/**/*.style.{js,jsx}', { eager: true }))
  .forEach(({ block, ...style }) => registerBlockStyle(block, style));
