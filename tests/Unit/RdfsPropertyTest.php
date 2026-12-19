<?php

declare(strict_types=1);

namespace Zerotoprod\Rdfs\Tests;

use PHPUnit\Framework\TestCase;
use Zerotoprod\Rdfs\PropertyKind;
use Zerotoprod\Rdfs\RdfsProperty;
use Zerotoprod\Rdf\Vocabulary;

enum E: string
{
    #[RdfsProperty(Vocabulary::domain, domain: [Vocabulary::Property], range: [Vocabulary::Class_])]
    case Domain = Vocabulary::domain;
}

final class RdfsPropertyTest extends TestCase
{
    public function testRdfsPropertyHydratesFromRdfContext(): void
    {
        // rdfs:range as the spec describes it (§3.1 —
        // https://www.w3.org/TR/rdf-schema/#ch_range; §6.2 Table —
        // https://www.w3.org/TR/rdf-schema/#ch_sumproperties): applied to
        // properties, its rdfs:domain is rdf:Property and its rdfs:range is
        // rdfs:Class.
        $range = RdfsProperty::from([
            'iri' => Vocabulary::range,
            Vocabulary::type => [Vocabulary::Property],
            Vocabulary::domain => [Vocabulary::Property],
            Vocabulary::range => [Vocabulary::Class_],
            Vocabulary::comment => ['A range of the subject property.'],
            'http://www.w3.org/2004/02/skos/core#definition' => [
                'rdfs:range is an instance of rdf:Property that is used to state that the values of a property are instances of one or more classes.',
            ],
        ]);
        self::assertSame(PropertyKind::Property, $range->type);
        self::assertSame([Vocabulary::Property], $range->domain);
        self::assertSame([Vocabulary::Class_], $range->range);
        self::assertSame(['A range of the subject property.'], $range->comment);
        self::assertSame(
            ['rdfs:range is an instance of rdf:Property that is used to state that the values of a property are instances of one or more classes.'],
            $range->annotations['http://www.w3.org/2004/02/skos/core#definition']
        );
    }

    public function testContainerMembershipKind(): void
    {
        // rdf:_1 (§5.1.5 —
        // https://www.w3.org/TR/rdf-schema/#ch_containermembershipproperty;
        // §6.2 closing paragraph —
        // https://www.w3.org/TR/rdf-schema/#ch_sumproperties): an instance of
        // rdfs:ContainerMembershipProperty and a subproperty of rdfs:member.
        $first = new RdfsProperty(
            iri: Vocabulary::membership(1),
            type: PropertyKind::ContainerMembership,
            domain: [Vocabulary::Resource],
            range: [Vocabulary::Resource],
            subPropertyOf: [Vocabulary::member],
        );
        self::assertSame(PropertyKind::ContainerMembership, $first->type);
        self::assertSame([Vocabulary::member], $first->subPropertyOf);
        self::assertSame([Vocabulary::Resource], $first->domain);
        self::assertSame(Vocabulary::rdf . '_1', $first->iri);
        // Untyped property term: rdf:Property fallback (§2.8 —
        // https://www.w3.org/TR/rdf-schema/#ch_property);
        // absent domain/range ⇒ null (open world); absent subPropertyOf ⇒ [].
        $untyped = new RdfsProperty(iri: Vocabulary::member);
        self::assertSame(PropertyKind::Property, $untyped->type);
        self::assertNull($untyped->domain);
        self::assertNull($untyped->range);
        self::assertSame([], $untyped->subPropertyOf);
        self::assertSame([], $untyped->annotations);
    }

    public function testRdfsPropertyOfReadsTheAttribute(): void
    {
        $p = RdfsProperty::of(E::Domain);
        self::assertSame(Vocabulary::domain, $p->iri);
        self::assertSame([Vocabulary::Property], $p->domain);
        self::assertSame([Vocabulary::Class_], $p->range);
    }

    public function testVocabularyMembershipFactory(): void
    {
        self::assertSame(Vocabulary::rdf . '_1', Vocabulary::membership(1));
        self::assertSame(Vocabulary::rdf . '_17', Vocabulary::membership(17));
        $this->expectException(\DomainException::class);
        Vocabulary::membership(0);
    }

    public function testKindsBeyondRdfs11AreNotRecognized(): void
    {
        // The RDFS-only twin does not know the OWL 2 kinds sharing the enum: an
        // owl:ObjectProperty typing commits the minimal RDFS claim, Property =
        // rdf:Property (§2.8 — https://www.w3.org/TR/rdf-schema/#ch_property).
        $owlTyped = RdfsProperty::from([
            'iri' => 'urn:owl-typed',
            Vocabulary::type => [PropertyKind::Object->value],
        ]);
        self::assertSame(PropertyKind::Property, $owlTyped->type);
    }
}
