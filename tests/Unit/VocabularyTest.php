<?php

declare(strict_types=1);

namespace Zerotoprod\Rdfs\Tests;

use PHPUnit\Framework\TestCase;
use Zerotoprod\Rdf\Vocabulary;

final class VocabularyTest extends TestCase
{
    public function testNamespaces(): void
    {
        self::assertSame('http://www.w3.org/1999/02/22-rdf-syntax-ns#', Vocabulary::rdf);
        self::assertSame('http://www.w3.org/2000/01/rdf-schema#', Vocabulary::rdfs);
    }

    public function testClassTermsResolveAgainstTheSummaryTable(): void
    {
        // §6.1 Table (https://www.w3.org/TR/rdf-schema/#ch_sumclasses) — every class IRI is namespace + local name.
        self::assertSame(Vocabulary::rdfs . 'Resource', Vocabulary::Resource);
        self::assertSame(Vocabulary::rdfs . 'Class', Vocabulary::Class_);
        self::assertSame(Vocabulary::rdfs . 'Literal', Vocabulary::Literal);
        self::assertSame(Vocabulary::rdfs . 'Datatype', Vocabulary::Datatype);
        self::assertSame(Vocabulary::rdf . 'langString', Vocabulary::langString);
        self::assertSame(Vocabulary::rdf . 'HTML', Vocabulary::HTML);
        self::assertSame(Vocabulary::rdf . 'XMLLiteral', Vocabulary::XMLLiteral);
        self::assertSame(Vocabulary::rdf . 'Property', Vocabulary::Property);
        self::assertSame(Vocabulary::rdf . 'Statement', Vocabulary::Statement);
        self::assertSame(Vocabulary::rdf . 'Bag', Vocabulary::Bag);
        self::assertSame(Vocabulary::rdf . 'Seq', Vocabulary::Seq);
        self::assertSame(Vocabulary::rdf . 'Alt', Vocabulary::Alt);
        self::assertSame(Vocabulary::rdfs . 'Container', Vocabulary::Container);
        self::assertSame(Vocabulary::rdfs . 'ContainerMembershipProperty', Vocabulary::ContainerMembershipProperty);
        self::assertSame(Vocabulary::rdf . 'List', Vocabulary::List);
    }

    public function testPropertyTermsResolveAgainstTheSummaryTable(): void
    {
        // §6.2 Table (https://www.w3.org/TR/rdf-schema/#ch_sumproperties) plus its closing
        // paragraph (rdf:nil) — every property IRI is namespace + local name.
        self::assertSame(Vocabulary::rdf . 'type', Vocabulary::type);
        self::assertSame(Vocabulary::rdfs . 'subClassOf', Vocabulary::subClassOf);
        self::assertSame(Vocabulary::rdfs . 'subPropertyOf', Vocabulary::subPropertyOf);
        self::assertSame(Vocabulary::rdfs . 'domain', Vocabulary::domain);
        self::assertSame(Vocabulary::rdfs . 'range', Vocabulary::range);
        self::assertSame(Vocabulary::rdfs . 'label', Vocabulary::label);
        self::assertSame(Vocabulary::rdfs . 'comment', Vocabulary::comment);
        self::assertSame(Vocabulary::rdfs . 'member', Vocabulary::member);
        self::assertSame(Vocabulary::rdf . 'first', Vocabulary::first);
        self::assertSame(Vocabulary::rdf . 'rest', Vocabulary::rest);
        self::assertSame(Vocabulary::rdfs . 'seeAlso', Vocabulary::seeAlso);
        self::assertSame(Vocabulary::rdfs . 'isDefinedBy', Vocabulary::isDefinedBy);
        self::assertSame(Vocabulary::rdf . 'value', Vocabulary::value);
        self::assertSame(Vocabulary::rdf . 'subject', Vocabulary::subject);
        self::assertSame(Vocabulary::rdf . 'predicate', Vocabulary::predicate);
        self::assertSame(Vocabulary::rdf . 'object', Vocabulary::object);
        self::assertSame(Vocabulary::rdf . 'nil', Vocabulary::nil);
    }
}
