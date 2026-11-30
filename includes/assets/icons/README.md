# Icons

A subset of [Lucide](https://lucide.dev) (ISC license, with the MIT license of the Feather
icons it keeps; the full text is in `LICENSE`), used by the Product Hero and the About block.

- Package: `lucide-static` **1.70.0**, from the npm registry.
- Integrity (sha512): `A9UgY98g94IuHQY7rl7/AFwHX7T1qNpzryim+Kw5CGhdV2STobtBY+ib/Z44ohyqXEJB88gvXFAeJ87uOOHKLw==`;
  SHA-256 of the tarball: `3d1f09df1c468abe512ee6d6596db0dc773fa46c61050e365f0c5fee5120f16a`.
- `icons.json` holds, for each icon, the inner markup of its 24 × 24 drawing (stroke 2, round
  caps and joins). The PHP draws it inline on the site and the editor imports the same file.
- To change the subset or the version: download the package, check the integrity above against
  the registry, copy the icons by name and update this file and the version in `icons.json`.
- `pause` and `timer` were added from the same package and version (HERO-002, E11): the button that pauses the video and the icon of the countdown. Their drawing is the one of the file `icons/<name>.svg` of the package, whose integrity is checked above.
- `headphones` and `ear-off` were added from the same package and version, for the About block. The tarball was downloaded again and its SHA-256 matched the one above.
- Sixty icons were added from the same package and version on 2026-11-20 (arrows and marks, people, places, devices, materials and nature, among others). The tarball was downloaded again, its SHA-256 matched the one above, and the forty-seven icons the plugin had were found identical in it.
