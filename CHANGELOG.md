## [2.2.1](https://github.com/monguz-it/jira-client/compare/v2.2.0...v2.2.1) (2026-11-30)

### Bug Fixes

* **ci:** use Node 26 for semantic-release ([eedaae1](https://github.com/monguz-it/jira-client/commit/eedaae1b756a6b6c868a1be7b480b168ff2f5d8e))

# [2.2.0](https://github.com/monguz-it/jira-client/compare/v2.1.2...v2.2.0) (2026-11-28)


### Bug Fixes

* **search:** escape quotes and backslashes in JQL values ([88ae25b](https://github.com/monguz-it/jira-client/commit/88ae25b2f41b5968dc5342462710c740d527a4eb))


### Features

* **rank:** add rank command to reorder issues ([6e4b360](https://github.com/monguz-it/jira-client/commit/6e4b360a5455dfeef603b9ab28efeb0164694853))

## [2.1.2](https://github.com/monguz-it/jira-client/compare/v2.1.1...v2.1.2) (2026-10-04)


### Bug Fixes

* **deps:** patch js-yaml and undici transitive vulnerabilities ([9fbd9aa](https://github.com/monguz-it/jira-client/commit/9fbd9aae7396745d124b8aa1da5397ae2f2aa85b))

## [2.1.1](https://github.com/monguz-it/jira-client/compare/v2.1.0...v2.1.1) (2026-10-04)


### Bug Fixes

* **search:** migrate to /rest/api/3/search/jql endpoint ([71b5629](https://github.com/monguz-it/jira-client/commit/71b562970187dea73f62cfa7d55a1e482c506b78))

# [2.1.0](https://github.com/monguz-it/jira-client/compare/v2.0.0...v2.1.0) (2026-09-28)


### Features

* **create:** add --priority option to create and update ([053c10a](https://github.com/monguz-it/jira-client/commit/053c10aa0589ab2a8d5d5dd4db038cfeef5038a8))

# [2.0.0](https://github.com/monguz-it/jira-client/compare/v1.5.0...v2.0.0) (2026-09-28)


### Features

* **create:** rename --epic to --parent and enrich issue type errors ([f6eac40](https://github.com/monguz-it/jira-client/commit/f6eac40d122eca3bb68ac5913a052599a7c314c6))


### BREAKING CHANGES

* **create:** the --epic option is removed; use --parent instead.

# [1.5.0](https://github.com/monguz-it/jira-client/compare/v1.4.0...v1.5.0) (2026-09-28)


### Features

* **show:** list subtasks in issue detail ([445e715](https://github.com/monguz-it/jira-client/commit/445e715aa033be2f9f96ac84553c7d600e0e8cc5))

# [1.4.0](https://github.com/monguz-it/jira-client/compare/v1.3.0...v1.4.0) (2026-09-15)


### Features

* preserve newlines in description and comment bodies ([81da646](https://github.com/monguz-it/jira-client/commit/81da6464378c5f1a39218c83899d9f548aec5e5d))

# [1.3.0](https://github.com/monguz-it/jira-client/compare/v1.2.0...v1.3.0) (2026-06-18)


### Features

* add board command with auto-discovery ([c5cdf88](https://github.com/monguz-it/jira-client/commit/c5cdf888d71391b14c63273994e7e01eb012bff7))

# [1.2.0](https://github.com/monguz-it/jira-client/compare/v1.1.0...v1.2.0) (2026-06-18)


### Features

* add update command and improve validation ([39c0d4c](https://github.com/monguz-it/jira-client/commit/39c0d4c8491ed9f94095d3b84423ca8062cf42a1))

# [1.1.0](https://github.com/monguz-it/jira-client/compare/v1.0.0...v1.1.0) (2026-06-18)


### Features

* add --label and --epic options to search and create commands ([d6821ac](https://github.com/monguz-it/jira-client/commit/d6821ac533f26b10d1c1ae08b8aa952a5b2cf6ed))

# 1.0.0 (2026-06-18)


### Features

* initial release of jira-client CLI tool ([4cbef62](https://github.com/monguz-it/jira-client/commit/4cbef62330bf922db7e2976980f005c8b71c92c2))

# 1.0.0 (2026-06-18)


### Features

* initial release of jira-client CLI tool ([4cbef62](https://github.com/monguz-it/jira-client/commit/4cbef62330bf922db7e2976980f005c8b71c92c2))

# 1.0.0 (2026-06-18)


### Features

* initial release of jira-client CLI tool ([4cbef62](https://github.com/monguz-it/jira-client/commit/4cbef62330bf922db7e2976980f005c8b71c92c2))
