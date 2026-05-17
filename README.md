# EWEB - ACF Path Dynamic Tags

## Overview

`EWEB - ACF Path Dynamic Tags` extends Elementor Dynamic Tags to retrieve Advanced Custom Fields (ACF) data using path syntax, with support for nested Group and Repeater field structures.

## Registered Dynamic Tags

- `ACF Path: Text`
- `ACF Path: URL`
- `ACF Path: Image URL`

## Main Features

- Dot-path resolution for nested fields (example: `group_name.sub_field`).
- Repeater index targeting for selecting row-based values.
- Options-page retrieval mode (`post_id=options`).
- Post ID override for template and non-standard context rendering.
- Field selector built from discovered ACF groups and fields.
- Manual path fallback for advanced cases.

## Technical Notes

- Current version: `1.1.3`
- WordPress: `5.0+`
- PHP: `7.4+`
- Dependency: ACF + Elementor
- Text domain is not explicitly declared in header yet (normalization pending).

## File Layout

- `eweb-acf-path-dynamic-tags.php`: plugin bootstrap and tag registration.
- `assets/icon.png` and `assets/banner.png`: plugin visual assets.
- `readme.txt`: WordPress-style readme.

## Validation Status (AI-Vault pass)

- PHP syntax check: pass
- PHPCS run: executed, high style/documentation debt detected
- Unit tests: not available in this plugin yet
