# wp-asset-graph-compiler

**Automated Chrome DevTools Protocol (CDP) coverage compiler for high-SKU WordPress & WooCommerce stacks.**

Stop spending 4 hours manually toggling handles in Script Manager on every client build. `wp-asset-graph-compiler` crawls your staging routes via Playwright, collects V8 JS/CSS byte-level coverage over CDP, maps dead assets back to WordPress `$wp_scripts` handles, and compiles a clean, conditional **MU-plugin** with built-in safety whitelists for **WooCommerce, WoodMart, Elementor Pro, and CURCY Pro**.

## Why Build This?
- Perfmatters' native JSON export excludes Script Manager rules because they are bound to per-site Post IDs.
- Blindly dequeuing scripts breaks WooCommerce checkout, AJAX shop filters, and variation swatches.
- This compiler pairs real mobile viewport coverage with a deterministic handle whitelist so you can audit and ship route-level asset pruning in under 60 seconds.

## Quick Start

1. **Install the staging bridge:**
   Copy `wp-bridge/asset-graph-manifest.php` into `wp-content/mu-plugins/` and add a secret token to `wp-config.php`:
   ```php
   define( 'WP_ASSET_GRAPH_TOKEN', 'replace-with-strong-token' );
