# Zerotoprod\Rdfs

![](art/logo.png)

[![Repo](https://img.shields.io/badge/github-gray?logo=github)](https://github.com/zero-to-prod/rdfs)
[![GitHub Actions Workflow Status](https://img.shields.io/github/actions/workflow/status/zero-to-prod/rdfs/test.yml?label=test)](https://github.com/zero-to-prod/rdfs/actions)
[![GitHub Actions Workflow Status](https://img.shields.io/github/actions/workflow/status/zero-to-prod/rdfs/backwards_compatibility.yml?label=backwards_compatibility)](https://github.com/zero-to-prod/rdfs/actions)
[![Packagist Downloads](https://img.shields.io/packagist/dt/zero-to-prod/rdfs?color=blue)](https://packagist.org/packages/zero-to-prod/rdfs/stats)
[![php](https://img.shields.io/packagist/php-v/zero-to-prod/rdfs.svg?color=purple)](https://packagist.org/packages/zero-to-prod/rdfs/stats)
[![Packagist Version](https://img.shields.io/packagist/v/zero-to-prod/rdfs?color=f28d1a)](https://packagist.org/packages/zero-to-prod/rdfs)
[![License](https://img.shields.io/packagist/l/zero-to-prod/rdfs?color=pink)](https://github.com/zero-to-prod/rdfs/blob/main/LICENSE.md)
[![wakatime](https://wakatime.com/badge/github/zero-to-prod/rdfs.svg)](https://wakatime.com/badge/github/zero-to-prod/rdfs)
[![Hits-of-Code](https://hitsofcode.com/github/zero-to-prod/rdfs?branch=main)](https://hitsofcode.com/github/zero-to-prod/rdfs/view?branch=main)

## Contents

- [Introduction](#introduction)
- [Requirements](#requirements)
- [Installation](#installation)
- [Documentation Publishing](#documentation-publishing)
    - [Automatic Documentation Publishing](#automatic-documentation-publishing)
- [Usage](#usage)
- [Local Development](./LOCAL_DEVELOPMENT.md)
- [Contributing](#contributing)

## Introduction

Rdfs Sdk

## Requirements

- PHP 8.2 or higher.

## Installation

Install `Zerotoprod\Rdfs` via [Composer](https://getcomposer.org/):

```bash
composer require zero-to-prod/rdfs
```

This will add the package to your project’s dependencies and create an autoloader entry for it.

## Documentation Publishing

You can publish this README to your local documentation directory.

This can be useful for providing documentation for AI agents.

This can be done using the included script:

```bash
# Publish to default location (./docs/zero-to-prod/rdfs)
vendor/bin/zero-to-prod-rdfs

# Publish to custom directory
vendor/bin/zero-to-prod-rdfs /path/to/your/docs
```

#### Automatic Documentation Publishing

You can automatically publish documentation by adding the following to your `composer.json`:

```json
{
  "scripts": {
    "post-install-cmd": [
      "zero-to-prod-rdfs"
    ],
    "post-update-cmd": [
      "zero-to-prod-rdfs"
    ]
  }
}
```


## Usage



## Contributing

Contributions, issues, and feature requests are welcome!
Feel free to check the [issues](https://github.com/zero-to-prod/rdfs/issues) page if you want to contribute.

1. Fork the repository.
2. Create a new branch (`git checkout -b feature-branch`).
3. Commit changes (`git commit -m 'Add some feature'`).
4. Push to the branch (`git push origin feature-branch`).
5. Create a new Pull Request.
