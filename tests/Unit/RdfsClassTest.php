<?php

declare(strict_types=1);

namespace Zerotoprod\Rdfs\Tests;

use PHPUnit\Framework\TestCase;
use Zerotoprod\Rdfs\ClassKind;
use Zerotoprod\Rdfs\RdfsClass;
use Zerotoprod\Rdf\Vocabulary;

#[RdfsClass('urn:a', label: ['A'], annotations: ['urn:note' => ['x'], Vocabulary::seeAlso => ['urn:b']])]
interface A {}

final class RdfsClassTest extends TestCase
{
    public function testRdfsClassOfReadsTheAttribute(): void
    {
        $a = RdfsClass::of(A::class);
        self::assertSame('urn:a', $a->iri);
        self::assertSame(['A'], $a->label);
        self::assertSame(['x'], $a->annotations['urn:note']);
        // rdfs:seeAlso deliberately stays in the annotations bag (mirroring OwlClass).
        self::assertSame(['urn:b'], $a->annotations[Vocabulary::seeAlso]);
    }

    public function testRdfsClassHydratesFromRdfContext(): void
    {
        // rdfs:Literal as the spec describes it (§2.3 —
        // https://www.w3.org/TR/rdf-schema/#ch_literal): "rdfs:Literal is an
        // instance of rdfs:Class. rdfs:Literal is a subclass of rdfs:Resource."
        $literal = RdfsClass::from([
            'iri' => Vocabulary::Literal,
            Vocabulary::type => [Vocabulary::Class_],
            Vocabulary::subClassOf => [Vocabulary::Resource],
            Vocabulary::comment => ['The class of literal values such as strings and integers.'],
            'http://www.w3.org/2004/02/skos/core#definition' => [
                'The class rdfs:Literal is the class of literal values such as strings and integers.',
            ],
        ]);
        self::assertSame(ClassKind::Named, $literal->type);
        self::assertSame([Vocabulary::Resource], $literal->subClassOf);
        self::assertSame(
            ['The class of literal values such as strings and integers.'],
            $literal->comment
        );
        self::assertSame(
            ['The class rdfs:Literal is the class of literal values such as strings and integers.'],
            $literal->annotations['http://www.w3.org/2004/02/skos/core#definition']
        );
    }

    public function testDatatypeKindAndConstructorRoute(): void
    {
        // rdf:langString as the spec describes it (§2.5 —
        // https://www.w3.org/TR/rdf-schema/#ch_langstring): "an instance of
        // rdfs:Datatype and a subclass of rdfs:Literal" ⇒ ClassKind::Datatype.
        $langString = new RdfsClass(
            iri: Vocabulary::langString,
            type: ClassKind::Datatype,
            comment: ['The class of language-tagged string values.'],
        );
        self::assertSame(ClassKind::Datatype, $langString->type);
        self::assertNull($langString->subClassOf);
        self::assertSame(
            ['The class of language-tagged string values.'],
            $langString->comment
        );
        // Untyped term: Named = rdfs:Class fallback (§2.2 —
        // https://www.w3.org/TR/rdf-schema/#ch_class); absent subClassOf ⇒ null (open world).
        $untyped = new RdfsClass(iri: 'urn:untyped');
        self::assertSame(ClassKind::Named, $untyped->type);
        self::assertNull($untyped->subClassOf);
        self::assertSame([], $untyped->label);
        self::assertSame([], $untyped->annotations);
    }

    public function testMissingIriThrows(): void
    {
        $this->expectException(\Zerotoprod\DataModel\PropertyRequiredException::class);
        RdfsClass::from([]);
    }

    public function testKindsBeyondRdfs11AreNotRecognized(): void
    {
        // The RDFS-only twin does not know the OWL 2 kinds sharing the enum: an
        // owl:Restriction typing commits the minimal RDFS claim, Named =
        // rdfs:Class (§2.2 — https://www.w3.org/TR/rdf-schema/#ch_class).
        $restriction = RdfsClass::from([
            'iri' => 'urn:anon-restriction',
            Vocabulary::type => [ClassKind::Restriction->value],
        ]);
        self::assertSame(ClassKind::Named, $restriction->type);
    }
}
