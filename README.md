# exponential-editor-assets

The browser libraries of Exponential Code (extension `exp_code`), as an Exponential extension
(`exponential_editor_assets`): Monaco Editor 0.57.0 and codicons 0.0.36, unchanged npm releases, pinned and checked
against the SHA-256 of their tarballs.

- `build/fetch.sh` fetches and unpacks the pinned versions; `build/fetch.sh --verify` checks every file against
  `MANIFEST.sha256`.
- Files: `design/standard/lib/<library>/<version>/`.
- Licenses: MIT (Monaco Editor, codicons code), CC-BY-4.0 (codicon icons); the full texts are in
  `THIRD_PARTY_LICENSES.txt`.
