# Contributing to DigiFlash

Thank you for your interest in contributing to DigiFlash! We appreciate your support and welcome contributions from the community.

## Table of Contents

-   [Code of Conduct](#code-of-conduct)
-   [How Can I Contribute?](#how-can-i-contribute)
-   [Getting Started](#getting-started)
-   [Development Workflow](#development-workflow)
-   [Coding Standards](#coding-standards)
-   [Submitting Pull Requests](#submitting-pull-requests)
-   [Reporting Bugs](#reporting-bugs)
-   [Suggesting Enhancements](#suggesting-enhancements)

## Code of Conduct

By participating in this project, you agree to maintain a respectful and inclusive environment for everyone. Please be kind and courteous in all interactions.

## How Can I Contribute?

There are many ways to contribute to DigiFlash:

-   **Report bugs** - Help us identify and fix issues
-   **Suggest enhancements** - Share ideas for new features or improvements
-   **Improve documentation** - Help make our docs clearer and more comprehensive
-   **Submit pull requests** - Contribute code, patterns, or design improvements
-   **Create block patterns** - Design new block patterns for the pattern library
-   **Test releases** - Try out beta versions and provide feedback
-   **Translate** - Help make DigiFlash available in more languages

## Getting Started

### Prerequisites

Before contributing, ensure you have:

-   WordPress 6.0 or higher installed locally
-   PHP 7.4 or higher
-   Basic understanding of WordPress block themes
-   Familiarity with Git and GitHub

### Setting Up Development Environment

1. Fork the repository on GitHub
2. Clone your fork locally:
    ```bash
    git clone https://github.com/your-username/digiflash.git
    cd digiflash
    ```
3. Create a symlink in your WordPress themes directory:
    ```bash
    ln -s /path/to/digiflash /path/to/wordpress/wp-content/themes/digiflash
    ```
4. Activate the theme in your WordPress admin panel

## Development Workflow

1. **Create a new branch** for your feature or bugfix:

    ```bash
    git checkout -b feature/your-feature-name
    ```

    or

    ```bash
    git checkout -b fix/bug-description
    ```

2. **Make your changes** following our coding standards

3. **Test thoroughly** in multiple browsers and screen sizes

4. **Commit your changes** with clear, descriptive commit messages:

    ```bash
    git commit -m "Add: New block pattern for hero section"
    ```

5. **Push to your fork**:

    ```bash
    git push origin feature/your-feature-name
    ```

6. **Submit a pull request** to the main repository

## Coding Standards

### WordPress Standards

DigiFlash follows WordPress coding standards:

-   [WordPress PHP Coding Standards](https://developer.wordpress.org/coding-standards/wordpress-coding-standards/php/)
-   [WordPress HTML Coding Standards](https://developer.wordpress.org/coding-standards/wordpress-coding-standards/html/)
-   [WordPress CSS Coding Standards](https://developer.wordpress.org/coding-standards/wordpress-coding-standards/css/)
-   [WordPress JavaScript Coding Standards](https://developer.wordpress.org/coding-standards/wordpress-coding-standards/javascript/)

### Theme-Specific Guidelines

-   Use semantic HTML5 elements
-   Ensure accessibility (WCAG 2.1 AA compliance)
-   Maintain responsive design across all breakpoints
-   Optimize for performance (minimize HTTP requests, optimize images)
-   Follow block theme best practices
-   Use theme.json for global styles and settings
-   Document your code with clear comments

### File Organization

```
digiflash/
├── assets/
│   ├── css/
│   ├── js/
│   └── images/
├── parts/
│   ├── header.html
│   ├── footer.html
│   └── ...
├── patterns/
│   ├── hero.php
│   ├── features.php
│   └── ...
├── templates/
│   ├── index.html
│   ├── single.html
│   └── ...
├── functions.php
├── style.css
├── theme.json
└── README.md
```

## Submitting Pull Requests

### Before Submitting

-   Ensure your code follows WordPress coding standards
-   Test your changes thoroughly
-   Update documentation if needed
-   Add or update tests if applicable
-   Make sure your branch is up to date with the main branch

### Pull Request Process

1. Fill out the pull request template completely
2. Link any related issues
3. Provide a clear description of what your PR does
4. Include screenshots for visual changes
5. Be responsive to feedback and requested changes

### PR Title Format

Use clear, descriptive titles with prefixes:

-   `Add:` for new features
-   `Fix:` for bug fixes
-   `Update:` for updates to existing features
-   `Refactor:` for code refactoring
-   `Docs:` for documentation changes
-   `Style:` for styling changes

Example: `Add: New testimonial block pattern`

## Reporting Bugs

### Before Reporting

-   Check if the bug has already been reported in [Issues](../../issues)
-   Test with default WordPress themes to ensure it's DigiFlash-specific
-   Gather information about your environment

### Bug Report Should Include

-   **Description**: Clear description of the bug
-   **Steps to Reproduce**: Numbered steps to reproduce the issue
-   **Expected Behavior**: What should happen
-   **Actual Behavior**: What actually happens
-   **Screenshots**: If applicable
-   **Environment**:
    -   WordPress version
    -   PHP version
    -   Browser and version
    -   DigiFlash version

## Suggesting Enhancements

We love feature suggestions! When suggesting an enhancement:

1. Check if it's already been suggested in [Issues](../../issues)
2. Provide a clear use case for the feature
3. Explain how it would benefit DigiFlash users
4. Include mockups or examples if possible

## Questions?

If you have questions about contributing, feel free to:

-   Open a [Discussion](../../discussions)
-   Ask in an existing issue
-   Contact the maintainers

---

Thank you for contributing to DigiFlash! Your efforts help make this theme better for everyone.
