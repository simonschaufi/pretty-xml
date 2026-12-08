<?php

declare(strict_types=1);

namespace PrettyXml\Tests;

use PHPUnit\Framework\TestCase;
use PrettyXml\Formatter;

final class FormatterTest extends TestCase
{
    private Formatter $subject;

    public function setUp(): void
    {
        $this->subject = new Formatter();
    }

    public function testEmptyString(): void
    {
        $input = '';
        $expected = '';
        self::assertEquals($expected, $this->subject->format($input));
    }

    public function testItShouldIndentANestedElement(): void
    {
        $input = '<?xml version="1.0" encoding="UTF-8"?><foo><bar>Baz</bar></foo>';
        $expected = <<<XML
<?xml version="1.0" encoding="UTF-8"?>
<foo>
    <bar>Baz</bar>
</foo>
XML;
        self::assertEquals($expected, $this->subject->format($input));
    }

    public function testItShouldIndentAVeryNestedElement(): void
    {
        $input = '<?xml version="1.0" encoding="UTF-8"?><foo><bar><bacon><bob>Baz</bob></bacon></bar></foo>';
        $expected = <<<XML
<?xml version="1.0" encoding="UTF-8"?>
<foo>
    <bar>
        <bacon>
            <bob>Baz</bob>
        </bacon>
    </bar>
</foo>
XML;
        self::assertEquals($expected, $this->subject->format($input));
    }

    public function testItShouldIndentTwoNestedElements(): void
    {
        $input = '<?xml version="1.0" encoding="UTF-8"?><foo><bar>Baz</bar><egg>Bacon</egg></foo>';
        $expected = <<<XML
<?xml version="1.0" encoding="UTF-8"?>
<foo>
    <bar>Baz</bar>
    <egg>Bacon</egg>
</foo>
XML;
        self::assertEquals($expected, $this->subject->format($input));
    }

    public function testItShouldIndentANestedEmptyElement(): void
    {
        $input = '<?xml version="1.0" encoding="UTF-8"?><foo><bar /></foo>';
        $expected = <<<XML
<?xml version="1.0" encoding="UTF-8"?>
<foo>
    <bar />
</foo>
XML;
        self::assertEquals($expected, $this->subject->format($input));
    }

    public function testItShouldIndentDoubleNestedElements(): void
    {
        $input = '<?xml version="1.0" encoding="UTF-8"?><foo><bar><egg /></bar></foo>';
        $expected = <<<XML
<?xml version="1.0" encoding="UTF-8"?>
<foo>
    <bar>
        <egg />
    </bar>
</foo>
XML;
        self::assertEquals($expected, $this->subject->format($input));
    }

    public function testItShouldIndentANestedElementWithAnAttribute(): void
    {
        $input = '<?xml version="1.0" encoding="UTF-8"?><foo><bar a="b">Baz</bar></foo>';
        $expected = <<<XML
<?xml version="1.0" encoding="UTF-8"?>
<foo>
    <bar a="b">Baz</bar>
</foo>
XML;
        self::assertEquals($expected, $this->subject->format($input));
    }

    public function testItShouldIndentANestedElementWhenParentHasAttributes(): void
    {
        $input = '<?xml version="1.0" encoding="UTF-8"?><foo a="b"><bar>Baz</bar></foo>';
        $expected = <<<XML
<?xml version="1.0" encoding="UTF-8"?>
<foo a="b">
    <bar>Baz</bar>
</foo>
XML;
        self::assertEquals($expected, $this->subject->format($input));
    }

    public function testItShouldChangeTheSizeOfTheIndent(): void
    {
        $this->subject->setIndentSize(2);
        $input = '<?xml version="1.0" encoding="UTF-8"?><foo><bar>Baz</bar></foo>';
        $expected = <<<XML
<?xml version="1.0" encoding="UTF-8"?>
<foo>
  <bar>Baz</bar>
</foo>
XML;
        self::assertEquals($expected, $this->subject->format($input));
    }

    public function testItShouldChangeTheIndentCharacter(): void
    {
        $this->subject->setIndentCharacter('_');
        $input = '<?xml version="1.0" encoding="UTF-8"?><foo><bar>Baz</bar></foo>';
        $expected = <<<XML
<?xml version="1.0" encoding="UTF-8"?>
<foo>
____<bar>Baz</bar>
</foo>
XML;
        self::assertEquals($expected, $this->subject->format($input));
    }

    public function testItShouldRemoveExistingExcessWhitespace(): void
    {
        $input = <<<XML
<?xml version="1.0" encoding="UTF-8"?>
<foo>
    <bar>Baz</bar>
    <egg>
                <bacon>Yum</bacon>
                        </egg>
</foo>
XML;
        $expected = <<<XML
<?xml version="1.0" encoding="UTF-8"?>
<foo>
    <bar>Baz</bar>
    <egg>
        <bacon>Yum</bacon>
    </egg>
</foo>
XML;
        self::assertEquals($expected, $this->subject->format($input));
    }

    public function testItRespectsWhitespaceInCdataTags(): void
    {
        $input = <<<XML
<?xml version="1.0" encoding="UTF-8"?><foo>
  <bar><![CDATA[some
whitespaced   words
      blah]]></bar></foo>
XML;
        $expected = <<<XML
<?xml version="1.0" encoding="UTF-8"?>
<foo>
    <bar>
        <![CDATA[some
whitespaced   words
      blah]]>
    </bar>
</foo>
XML;
        self::assertEquals($expected, $this->subject->format($input));
    }

    public function testItShouldSupportUnderscoresInTagNames(): void
    {
        $input = '<?xml version="1.0" encoding="UTF-8"?><foo><foo_bar>Baz</foo_bar></foo>';
        $expected = <<<XML
<?xml version="1.0" encoding="UTF-8"?>
<foo>
    <foo_bar>Baz</foo_bar>
</foo>
XML;
        self::assertEquals($expected, $this->subject->format($input));
    }

    public function testSimpleMagentoConfig(): void
    {
        $input = <<<XML
<?xml version="1.0" encoding="UTF-8"?>
<config>
    <modules>
        <Behat_Spec>
            <version>0.1.0</version>
            </Behat_Spec>
            </modules>
            <global>
                <blocks>
                    <behat_spec>
                        <class>Behat_Spec_Block</class>
                        </behat_spec>
                        </blocks>
                        <helpers>
                            <behat_spec>
                                <class>Behat_Spec_Helper</class>
                                </behat_spec>
                                </helpers>
                                <models>
                                    <behat_spec>
                                        <class>Behat_Spec_Model</class>
                                        <resourceModel>behat_spec_resource</resourceModel>
                                    </behat_spec>
                                    <behat_spec_resource>
                                        <class>Behat_Spec_Model_Resource</class>
                                    </behat_spec_resource>
                                </models>
                                </global>
                                <config>
                                    <frontend>
                                        <routers>
                                            <spec>
                                                <use>standard</use>
                                                <args>
                                                    <module>Behat_Spec</module>
                                                    <frontName>spec</frontName>
                                                    </args>
                                                    </spec>
                                                    </routers>
                                                    </frontend>
                                                    </config>
                                                    </config>
XML;

        $expected = <<<XML
<?xml version="1.0" encoding="UTF-8"?>
<config>
    <modules>
        <Behat_Spec>
            <version>0.1.0</version>
        </Behat_Spec>
    </modules>
    <global>
        <blocks>
            <behat_spec>
                <class>Behat_Spec_Block</class>
            </behat_spec>
        </blocks>
        <helpers>
            <behat_spec>
                <class>Behat_Spec_Helper</class>
            </behat_spec>
        </helpers>
        <models>
            <behat_spec>
                <class>Behat_Spec_Model</class>
                <resourceModel>behat_spec_resource</resourceModel>
            </behat_spec>
            <behat_spec_resource>
                <class>Behat_Spec_Model_Resource</class>
            </behat_spec_resource>
        </models>
    </global>
    <config>
        <frontend>
            <routers>
                <spec>
                    <use>standard</use>
                    <args>
                        <module>Behat_Spec</module>
                        <frontName>spec</frontName>
                    </args>
                </spec>
            </routers>
        </frontend>
    </config>
</config>
XML;
        self::assertEquals($expected, $this->subject->format($input));
    }

    public function testXmlWithHTMLComments(): void
    {
        $input = <<<XML
<?xml version="1.0"?>
<config>
    <!-- comment -->
    <type>select</type>
</config>
XML;

        $expected = <<<XML
<?xml version="1.0"?>
<config>
    <!-- comment -->
    <type>select</type>
</config>
XML;
        self::assertEquals($expected, $this->subject->format($input));
    }

    public function testKeepXmlWithIndentedHTMLComments(): void
    {
        $input = <<<XML
<?xml version="1.0"?>
<T3DataStructure>
    <sheets>
        <!--
            ################################
              SHEET General Settings
            ################################
        -->
        <sDEF>
            <ROOT>
                <sheetTitle>Settings</sheetTitle>
            </ROOT>
        </sDEF>
    </sheets>
</T3DataStructure>
XML;

        $expected = <<<XML
<?xml version="1.0"?>
<T3DataStructure>
    <sheets>
        <!--
            ################################
              SHEET General Settings
            ################################
        -->
        <sDEF>
            <ROOT>
                <sheetTitle>Settings</sheetTitle>
            </ROOT>
        </sDEF>
    </sheets>
</T3DataStructure>
XML;
        self::assertEquals($expected, $this->subject->format($input));
    }

    public function testWithEmptyTag(): void
    {
        $input = '<?xml version="1.0" encoding="UTF-8"?><foo><bar></bar></foo>';
        $expected = <<<XML
<?xml version="1.0" encoding="UTF-8"?>
<foo>
    <bar></bar>
</foo>
XML;
        self::assertEquals($expected, $this->subject->format($input));
    }

    public function testWithEmptyMultilineTag(): void
    {
        $input = <<<XML
<?xml version="1.0"?>
<foo>
    <bar>
    </bar>
</foo>
XML;
        $expected = <<<XML
<?xml version="1.0"?>
<foo>
    <bar></bar>
</foo>
XML;
        self::assertEquals($expected, $this->subject->format($input));
    }

    public function testWithSelfClosingTag(): void
    {
        $input = <<<XML
<?xml version="1.0"?>
<foo>
    <bar/>
</foo>
XML;
        $expected = <<<XML
<?xml version="1.0"?>
<foo>
    <bar/>
</foo>
XML;
        self::assertEquals($expected, $this->subject->format($input));
    }

    public function testRSSFeed(): void
    {
        $input = <<<XML
<?xml version="1.0" encoding="UTF-8"?>
<rss version="2.0"
    xmlns:content="http://purl.org/rss/1.0/modules/content/"
    xmlns:wfw="http://wellformedweb.org/CommentAPI/"
    xmlns:dc="http://purl.org/dc/elements/1.1/"
    xmlns:atom="http://www.w3.org/2005/Atom"
    xmlns:sy="http://purl.org/rss/1.0/modules/syndication/"
    xmlns:slash="http://purl.org/rss/1.0/modules/slash/"
>
    <channel>
        <title>Example</title>
    </channel>
</rss>
XML;

        $expected = <<<XML
<?xml version="1.0" encoding="UTF-8"?>
<rss version="2.0"
    xmlns:content="http://purl.org/rss/1.0/modules/content/"
    xmlns:wfw="http://wellformedweb.org/CommentAPI/"
    xmlns:dc="http://purl.org/dc/elements/1.1/"
    xmlns:atom="http://www.w3.org/2005/Atom"
    xmlns:sy="http://purl.org/rss/1.0/modules/syndication/"
    xmlns:slash="http://purl.org/rss/1.0/modules/slash/"
>
    <channel>
        <title>Example</title>
    </channel>
</rss>
XML;
        self::assertEquals($expected, $this->subject->format($input));
    }

    public function testRSSFeedWithOneLineRssTagAttributes(): void
    {
        $input = <<<XML
<?xml version="1.0" encoding="UTF-8"?>
<rss version="2.0" xmlns:content="http://purl.org/rss/1.0/modules/content/" xmlns:wfw="http://wellformedweb.org/CommentAPI/" xmlns:dc="http://purl.org/dc/elements/1.1/" xmlns:atom="http://www.w3.org/2005/Atom" xmlns:sy="http://purl.org/rss/1.0/modules/syndication/" xmlns:slash="http://purl.org/rss/1.0/modules/slash/">
    <channel>
        <title>Example</title>
    </channel>
</rss>
XML;

        $expected = <<<XML
<?xml version="1.0" encoding="UTF-8"?>
<rss version="2.0"
    xmlns:content="http://purl.org/rss/1.0/modules/content/"
    xmlns:wfw="http://wellformedweb.org/CommentAPI/"
    xmlns:dc="http://purl.org/dc/elements/1.1/"
    xmlns:atom="http://www.w3.org/2005/Atom"
    xmlns:sy="http://purl.org/rss/1.0/modules/syndication/"
    xmlns:slash="http://purl.org/rss/1.0/modules/slash/">
    <channel>
        <title>Example</title>
    </channel>
</rss>
XML;
        self::assertEquals($expected, $this->subject->format($input));
    }

    public function testIssue6(): void
    {
        $input = '<foo xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance"><bar></bar></foo>';
        $expected = <<<XML
<foo
    xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance">
    <bar></bar>
</foo>
XML;
        self::assertEquals($expected, $this->subject->format($input));
    }

    public function testIssue6WithDoubleSlash(): void
    {
        $input = '<foo xmlns:xsi="//"><bar></bar></foo>';
        $expected = <<<XML
<foo
    xmlns:xsi="//">
    <bar></bar>
</foo>
XML;
        self::assertEquals($expected, $this->subject->format($input));
    }

    // Atomic sections: comments, CDATA and doctype declarations

    public function testItDoesNotCrashOnCdataInsideAComment(): void
    {
        $input = <<<XML
<?xml version="1.0" encoding="UTF-8"?>
<!-- Example: <![CDATA[<a><b>x</b></a>]]> </b></a> -->
<root>
    <item>v</item>
</root>
XML;
        $expected = <<<XML
<?xml version="1.0" encoding="UTF-8"?>
<!-- Example: <![CDATA[<a><b>x</b></a>]]> </b></a> -->
<root>
    <item>v</item>
</root>
XML;
        self::assertEquals($expected, $this->subject->format($input));
    }

    public function testItKeepsMarkupInsideACommentIntact(): void
    {
        $input = <<<XML
<?xml version="1.0" encoding="UTF-8"?>
<root>
    <!-- <config>
        <foo>bar</foo>
    </config> -->
    <item>v</item>
</root>
XML;
        $expected = <<<XML
<?xml version="1.0" encoding="UTF-8"?>
<root>
    <!-- <config>
        <foo>bar</foo>
    </config> -->
    <item>v</item>
</root>
XML;
        self::assertEquals($expected, $this->subject->format($input));
    }

    public function testItKeepsWhitespaceBetweenTagsInsideCdata(): void
    {
        $input = <<<XML
<?xml version="1.0" encoding="UTF-8"?>
<root>
    <item><![CDATA[<config>
    <foo>bar</foo>
</config>]]></item>
</root>
XML;
        $expected = <<<XML
<?xml version="1.0" encoding="UTF-8"?>
<root>
    <item>
        <![CDATA[<config>
    <foo>bar</foo>
</config>]]>
    </item>
</root>
XML;
        self::assertEquals($expected, $this->subject->format($input));
    }

    public function testItDoesNotLeakIndentationAfterACommentContainingMarkup(): void
    {
        $input = <<<XML
<?xml version="1.0" encoding="UTF-8"?>
<root>
    <!-- <b>bold</b> and <![CDATA[x]]> -->
    <first>a</first>
    <second>b</second>
</root>
XML;
        $expected = <<<XML
<?xml version="1.0" encoding="UTF-8"?>
<root>
    <!-- <b>bold</b> and <![CDATA[x]]> -->
    <first>a</first>
    <second>b</second>
</root>
XML;
        self::assertEquals($expected, $this->subject->format($input));
    }

    public function testItKeepsADoctypeWithAnInternalSubsetOnOneLine(): void
    {
        $input = <<<XML
<?xml version="1.0" encoding="UTF-8"?>
<!DOCTYPE root [<!ENTITY foo "bar"><!ENTITY baz "qux">]>
<root>
    <item>v</item>
</root>
XML;
        $expected = <<<XML
<?xml version="1.0" encoding="UTF-8"?>
<!DOCTYPE root [<!ENTITY foo "bar"><!ENTITY baz "qux">]>
<root>
    <item>v</item>
</root>
XML;
        self::assertEquals($expected, $this->subject->format($input));
    }

    public function testItDoesNotCrashOnUnbalancedMarkup(): void
    {
        $input = '<?xml version="1.0" encoding="UTF-8"?><foo></foo></bar></baz>';
        $expected = <<<XML
<?xml version="1.0" encoding="UTF-8"?>
<foo></foo>
</bar>
</baz>
XML;
        self::assertEquals($expected, $this->subject->format($input));
    }

    public function testItDoesNotTreatCdataContentAsNamespaceDeclarations(): void
    {
        $input = <<<XML
<?xml version="1.0" encoding="UTF-8"?>
<root>
    <item><![CDATA[use xmlns:foo="bar" here]]></item>
</root>
XML;
        $expected = <<<XML
<?xml version="1.0" encoding="UTF-8"?>
<root>
    <item>
        <![CDATA[use xmlns:foo="bar" here]]>
    </item>
</root>
XML;
        self::assertEquals($expected, $this->subject->format($input));
    }

    // Minify

    public function testSimplyMinify(): void
    {
        $input = <<<XML
<?xml version="1.0" encoding="UTF-8"?>
<foo>
    <bar>Baz</bar>
</foo>
XML;

        $expected = '<?xml version="1.0" encoding="UTF-8"?><foo><bar>Baz</bar></foo>';

        self::assertEquals($expected, $this->subject->minify($input));
    }

    public function testSimplyMinifyAndRemoveComments(): void
    {
        $input = <<<XML
<?xml version="1.0" encoding="UTF-8"?>
<foo>
    <!-- comment -->
    <bar>Baz</bar>
</foo>
XML;

        $expected = '<?xml version="1.0" encoding="UTF-8"?><foo><bar>Baz</bar></foo>';

        self::assertEquals($expected, $this->subject->minify($input));
    }

    public function testSimplyMinifyAndKeepComments(): void
    {
        $input = <<<XML
<?xml version="1.0" encoding="UTF-8"?>
<foo>
    <!-- comment -->
    <bar>Baz</bar>
</foo>
XML;

        $expected = '<?xml version="1.0" encoding="UTF-8"?><foo><!-- comment --><bar>Baz</bar></foo>';

        self::assertEquals($expected, $this->subject->minify($input, true));
    }

    public function testMinifyXMLAttributes(): void
    {
        $input = <<<XML
<?xml
    version = "1.0"
    encoding = "UTF-8"
    ?>
<foo foo = "bar"
    baz = "qux"
>
    <!-- comment -->
    <bar>Baz</bar>
</foo>
XML;

        $expected = '<?xml version="1.0" encoding="UTF-8"?><foo foo="bar" baz="qux"><!-- comment --><bar>Baz</bar></foo>';

        self::assertEquals($expected, $this->subject->minify($input, true));
    }

    public function testMinifyXMLAttributesInMultipleLines(): void
    {
        $input = <<<XML
<?xml
    version="1.0"
    encoding="UTF-8"
    ?>
<foo foo="bar"
    baz="qux"
>
    <!-- comment -->
    <bar>Baz</bar>
</foo>
XML;

        $expected = '<?xml version="1.0" encoding="UTF-8"?><foo foo="bar" baz="qux"><!-- comment --><bar>Baz</bar></foo>';

        self::assertEquals($expected, $this->subject->minify($input, true));
    }

    public function testMinifyRSSFeed(): void
    {
        $input = <<<XML
<?xml version="1.0" encoding="UTF-8"?>
<rss version="2.0"
    xmlns:content="http://purl.org/rss/1.0/modules/content/"
    xmlns:wfw="http://wellformedweb.org/CommentAPI/"
    xmlns:dc="http://purl.org/dc/elements/1.1/"
    xmlns:atom="http://www.w3.org/2005/Atom"
    xmlns:sy="http://purl.org/rss/1.0/modules/syndication/"
    xmlns:slash="http://purl.org/rss/1.0/modules/slash/"
>
    <channel>
        <title>Example</title>
    </channel>
</rss>
XML;

        $expected = <<<XML
<?xml version="1.0" encoding="UTF-8"?><rss version="2.0" xmlns:content="http://purl.org/rss/1.0/modules/content/" xmlns:wfw="http://wellformedweb.org/CommentAPI/" xmlns:dc="http://purl.org/dc/elements/1.1/" xmlns:atom="http://www.w3.org/2005/Atom" xmlns:sy="http://purl.org/rss/1.0/modules/syndication/" xmlns:slash="http://purl.org/rss/1.0/modules/slash/"><channel><title>Example</title></channel></rss>
XML;
        self::assertEquals($expected, $this->subject->minify($input));
    }

    public function testMinifyKeepsCdataContentIntact(): void
    {
        $input = <<<XML
<?xml version="1.0" encoding="UTF-8"?>
<foo>
    <bar><![CDATA[some
whitespaced   words
      blah]]></bar>
</foo>
XML;

        $expected = '<?xml version="1.0" encoding="UTF-8"?><foo><bar><![CDATA[some' . "\n"
            . 'whitespaced   words' . "\n"
            . '      blah]]></bar></foo>';

        self::assertEquals($expected, $this->subject->minify($input));
    }

    public function testItDoesNotAddABlankLineAfterATextNode(): void
    {
        $input = <<<XML
<?xml version="1.0" encoding="utf-8" standalone="yes"?>
<T3DataStructure>
	<ROOT>
		<config>
			plain text
			<type>select</type>
		</config>
	</ROOT>
</T3DataStructure>
XML;
        $expected = <<<XML
<?xml version="1.0" encoding="utf-8" standalone="yes"?>
<T3DataStructure>
    <ROOT>
        <config>
			plain text
            <type>select</type>
        </config>
    </ROOT>
</T3DataStructure>
XML;

        self::assertEquals($expected, $this->subject->format($input));
    }

    public function testItKeepsCdataOnItsOwnLineByDefault(): void
    {
        $input = '<root><item><![CDATA[Some <b>text</b>]]></item></root>';
        $expected = <<<XML
<root>
    <item>
        <![CDATA[Some <b>text</b>]]>
    </item>
</root>
XML;

        self::assertEquals($expected, $this->subject->format($input));
    }

    public function testItKeepsCdataInlineWhenEnabled(): void
    {
        $this->subject->setInlineCdata(true);
        $input = '<?xml version="1.0" encoding="UTF-8"?><root><item><![CDATA[Some <b>text</b>]]></item><other>Text</other></root>';
        $expected = <<<XML
<?xml version="1.0" encoding="UTF-8"?>
<root>
    <item><![CDATA[Some <b>text</b>]]></item>
    <other>Text</other>
</root>
XML;

        self::assertEquals($expected, $this->subject->format($input));
    }

    public function testItKeepsCdataMixedWithTextInlineWhenEnabled(): void
    {
        $this->subject->setInlineCdata(true);
        $input = '<root><item>before <![CDATA[<i>x</i>]]> after</item></root>';
        $expected = <<<XML
<root>
    <item>before <![CDATA[<i>x</i>]]> after</item>
</root>
XML;

        self::assertEquals($expected, $this->subject->format($input));
    }

    public function testItKeepsAdjacentCdataSectionsInlineWhenEnabled(): void
    {
        $this->subject->setInlineCdata(true);
        $input = '<root><item><![CDATA[a]]><![CDATA[b]]></item></root>';
        $expected = <<<XML
<root>
    <item><![CDATA[a]]><![CDATA[b]]></item>
</root>
XML;

        self::assertEquals($expected, $this->subject->format($input));
    }

    public function testItKeepsCdataContentIntactWhenInlineIsEnabled(): void
    {
        $this->subject->setInlineCdata(true);
        $input = <<<XML
<foo><bar><![CDATA[some
whitespaced   words <!-- not a comment --> <baz xmlns:a="b">
      blah]]></bar></foo>
XML;
        $expected = <<<XML
<foo>
    <bar><![CDATA[some
whitespaced   words <!-- not a comment --> <baz xmlns:a="b">
      blah]]></bar>
</foo>
XML;

        self::assertEquals($expected, $this->subject->format($input));
    }

    public function testItStillMovesCommentsToTheirOwnLineWhenCdataInlineIsEnabled(): void
    {
        $this->subject->setInlineCdata(true);
        $input = '<root><!-- comment --><item><![CDATA[a]]></item></root>';
        $expected = <<<XML
<root>
    <!-- comment -->
    <item><![CDATA[a]]></item>
</root>
XML;

        self::assertEquals($expected, $this->subject->format($input));
    }

    /**
     * Formatting already-formatted output must be a no-op, otherwise a
     * format-process-format cycle never reaches a fixpoint.
     *
     * @dataProvider idempotenceProvider
     */
    public function testFormattingIsIdempotent(string $input): void
    {
        $once = $this->subject->format($input);

        self::assertEquals($once, $this->subject->format($once));
    }

    public static function idempotenceProvider(): array
    {
        return [
            'text node before an element' => ["<r>\n\ttext\n\t<e>1</e>\n</r>"],
            'character entity as text' => ["<r>\n\t&#xA0;\n\t<e>1</e>\n</r>"],
            'mixed content' => ['<p>hello <b>world</b> tail <i>x</i></p>'],
            'text node before cdata' => ["<r>\n\ttext\n\t<![CDATA[keep   me\n raw]]>\n\t<e/>\n</r>"],
            'text node before a comment' => ["<r>\n\ttext\n\t<!-- c -->\n\t<e>1</e>\n</r>"],
            'text node after an element' => ["<r>\n\t<e>1</e>\n\ttail text\n</r>"],
            'nested elements only' => ["<?xml version=\"1.0\"?>\n<a>\n\t<b>c</b>\n</a>"],
        ];
    }

    /**
     * @dataProvider inlineCdataIdempotenceProvider
     */
    public function testFormattingWithInlineCdataIsIdempotent(string $input): void
    {
        $this->subject->setInlineCdata(true);
        $once = $this->subject->format($input);

        self::assertEquals($once, $this->subject->format($once));
    }

    public static function inlineCdataIdempotenceProvider(): array
    {
        return [
            'cdata only' => ['<r><e><![CDATA[a <b>b</b>]]></e></r>'],
            'cdata mixed with text' => ['<r><e>before <![CDATA[x]]> after</e></r>'],
            'text node before cdata' => ["<r>\n\ttext\n\t<![CDATA[keep   me\n raw]]>\n\t<e/>\n</r>"],
            'cdata next to a comment' => ['<r><!-- c --><e><![CDATA[a]]></e></r>'],
        ];
    }
}
