# pretty-xml

A tiny library for pretty printing XML, inspired purely from DomDocument's lack
of ability to configure indent distance.

[![Latest Stable Version](https://poser.pugx.org/simonschaufi/pretty-xml/v/stable)](https://packagist.org/packages/simonschaufi/pretty-xml)
[![Total Downloads](https://poser.pugx.org/simonschaufi/pretty-xml/downloads)](https://packagist.org/packages/simonschaufi/pretty-xml)

## Usage

### Installation

The recommended way to install the extension is using [Composer][1].

Run the following command:

```bash
composer require simonschaufi/pretty-xml
```

### How to use

#### Prettify

To use, give it a badly indented (but well-formed and valid) XML string:

```php
use PrettyXml\Formatter;

$formatter = new Formatter();
echo "<pre>" . htmlspecialchars($formatter->format('<?xml version="1.0" encoding="UTF-8"?><foo><bar>Baz</bar></foo>')) . "</pre>";
```

You can also change the size of the indent:

```php
$formatter->setIndentSize(2);
```

And you can change the indent character:

```php
$formatter->setIndentCharacter("\t");
```

By default, a CDATA section is moved to its own indented line, which adds whitespace to the text of its element.
You can keep CDATA sections inline, like text content:

```php
$formatter->setInlineCdata(true);
// <item><![CDATA[Some <b>text</b>]]></item>
```

#### Minify

```php
use PrettyXml\Formatter;

$formatter = new Formatter();
echo htmlspecialchars($formatter->minify(<<<XML
<?xml version="1.0" encoding="UTF-8"?>
<foo>
    <bar>Baz</bar>
</foo>
XML));

// keep comments
echo htmlspecialchars($formatter->minify(<<<XML
<?xml version="1.0" encoding="UTF-8"?>
<foo>
    <!-- comment -->
    <bar>Baz</bar>
</foo>
XML, true));
```

## Thanks

Thanks to [vkBeautify](https://github.com/vkiryukhin/vkBeautify/blob/master/vkbeautify.js) for their algorithm.

[1]: https://getcomposer.org/
