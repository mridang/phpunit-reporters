# phpunit-reporters

**phpunit-reporters** is a PHPUnit extension that displays code coverage results in Jest/Istanbul's console format with a directory tree structure.

##### Why?

Using phpunit-reporters lets you see coverage in Jest's familiar table format right in your terminal. The reporter organizes files into a directory tree, shows uncovered line ranges (e.g., `5-12,18`), and applies the same color coding as Jest so your PHP coverage reports look exactly like your JavaScript ones.

## Usage

Add the package to your project:

```bash
composer require --dev mridang/phpunit-reporters
```

Then register the extension in your `phpunit.xml`. PHPUnit only loads extensions that are listed here, so the table does not appear without this step:

```xml
<phpunit>
  <!-- ... -->
  <extensions>
    <bootstrap class="Mridang\PHPUnitReporters\CoverageTableExtension"/>
  </extensions>
</phpunit>
```

Then run your tests with coverage:

```bash
vendor/bin/phpunit --coverage-clover build/coverage/clover.xml
```

The Jest-style coverage table appears at the end of your test run.

#### Options

The extension reads coverage data from the clover.xml report that PHPUnit writes, at the end of the run. By default it reads `build/coverage/clover.xml`. To use a different file, set the optional `cloverPath` parameter. It must match the path you pass to `--coverage-clover`:

```xml
<extensions>
  <bootstrap class="Mridang\PHPUnitReporters\CoverageTableExtension">
    <parameter name="cloverPath" value="build/logs/clover.xml"/>
  </bootstrap>
</extensions>
```

```bash
vendor/bin/phpunit --coverage-clover build/logs/clover.xml
```

If the file does not exist, the extension prints a notice instead of the table. The table fits itself to the terminal width.

Ensure Xdebug or PCOV is installed and configured for coverage collection.

## Contributing

Contributions are welcome! If you find a bug or have suggestions for improvement, please open an issue or submit a pull request.

## License

Apache License 2.0 © 2025 Mridang Agarwalla
