<?php

declare(strict_types=1);

namespace Zerotoprod\Rdfs;

use Attribute;
use Zerotoprod\DataModel\DataModel;
use Zerotoprod\DataModel\Describe;
use Zerotoprod\Rdf\Vocabulary;

/**
 * Represents one RDF Schema 1.1 property assertion set as a readonly value object.
 *
 * @see https://www.w3.org/TR/rdf-schema/#ch_properties
 *
 * Also usable as an attribute on enum cases whose value is the property's IRI
 * (same \Attribute target as `OwlProperty`). Twin of `OwlProperty`
 * (zero-to-prod/owl) for the RDFS-only assertion sets; the two share every
 * resolved predicate IRI — e.g. `RdfsProperty::domain ===
 * OwlProperty::domain` — so the same RDF context hydrates either model.
 */
#[Attribute(Attribute::TARGET_CLASS_CONSTANT)]
readonly class RdfsProperty
{
    use DataModel;

    /**
     * Convenience constructor: hydrates through the Describe pipeline via
     * self::from() and copies the resolved values onto this readonly instance.
     *
     * Every parameter is optional because DataModel::from() instantiates with
     * `new static()` (no arguments) before hydrating — a required parameter
     * would throw ArgumentCountError on every `from()` call — and the
     * `$iri === null` guard keeps that instantiation path from re-entering
     * hydration (from() then populates the instance itself, in class scope,
     * which is how readonly properties get initialized).
     *
     * `$annotations` (predicate IRI => values) is spread into the context so
     * the assign callable collects it back; keys naming resolved predicates
     * are consumed by their own properties instead.
     *
     * @param array<string, list<string>> $annotations non-resolved predicate IRI => asserted values
     */
    public function __construct(
        ?string $iri = null,
        PropertyKind|string|null $type = null,
        ?array $domain = null,
        ?array $range = null,
        array $subPropertyOf = [],
        array $label = [],
        array $comment = [],
        array $isDefinedBy = [],
        array $annotations = [],
    ) {
        if ($iri === null) {
            return; // from() instantiation: from() hydrates this instance next
        }
        $self = self::from([
            self::iri => $iri,
            ...($type !== null ? [self::type => [$type instanceof PropertyKind ? $type->value : $type]] : []),
            ...($domain !== null ? [self::domain => $domain] : []),
            ...($range !== null ? [self::range => $range] : []),
            self::subPropertyOf => $subPropertyOf,
            self::label => $label,
            self::comment => $comment,
            self::isDefinedBy => $isDefinedBy,
            ...$annotations,
        ]);
        $this->iri = $self->iri;
        $this->type = $self->type;
        $this->domain = $self->domain;
        $this->range = $self->range;
        $this->subPropertyOf = $self->subPropertyOf;
        $this->label = $self->label;
        $this->comment = $self->comment;
        $this->isDefinedBy = $self->isDefinedBy;
        $this->annotations = $self->annotations;
    }

    /** The context key for the property's IRI. */
    public const iri = 'iri';

    /**
     * The property's IRI. `required` throws PropertyRequiredException when the
     * key is absent.
     *
     * @see https://www.w3.org/TR/rdf-schema/#ch_properties
     */
    #[Describe(['required' => true])]
    public string $iri;

    public const type = Vocabulary::type;

    /**
     * rdf:type determines the property kind (§2.8/§5.1.5): the cast picks the
     * most specific kind — rdfs:ContainerMembershipProperty (§5.1.5) over
     * rdf:Property (§2.8) — and falls back to Property = rdf:Property when no
     * more specific kind is asserted.
     *
     * @see https://www.w3.org/TR/rdf-schema/#ch_property
     * @see https://www.w3.org/TR/rdf-schema/#ch_containermembershipproperty
     */
    #[Describe([
        'from' => self::type,          // remap: rdf:type carries the kinds
        'cast' => [self::class, 'castKind'],
        'default' => [self::class, 'defaultKind'],
    ])]
    public PropertyKind $type;

    public const domain = Vocabulary::domain;

    /**
     * rdfs:domain (§3.2): "P rdfs:domain C … states that P is an instance of
     * the class rdf:Property, that C is a instance of the class rdfs:Class
     * and that the resources denoted by the subjects of triples whose
     * predicate is P are instances of the class C." Multiple axioms
     * intersect — the subjects "are instances of all the classes stated by
     * the rdfs:domain properties" — a list, not a single value. Absent ⇒
     * null (open world): the cast owns absence, because DataModel runs `cast`
     * even when the key is absent while `nullable` only fires when there is
     * no cast (and `default => null` is not allowed).
     *
     * @see https://www.w3.org/TR/rdf-schema/#ch_domain
     */
    #[Describe(['from' => self::domain, 'cast' => [self::class, 'nullableIris']])]
    public ?array $domain;

    public const range = Vocabulary::range;

    /**
     * rdfs:range (§3.1): "P rdfs:range C … states that P is an instance of
     * the class rdf:Property, that C is an instance of the class rdfs:Class
     * and that the resources denoted by the objects of triples whose
     * predicate is P are instances of the class C." Multiple axioms intersect
     * — the objects "are instances of all the classes stated by the
     * rdfs:range properties" — a list, not a single value. Absence is handled
     * inside the cast, as for $domain.
     *
     * @see https://www.w3.org/TR/rdf-schema/#ch_range
     */
    #[Describe(['from' => self::range, 'cast' => [self::class, 'nullableIris']])]
    public ?array $range;

    public const subPropertyOf = Vocabulary::subPropertyOf;

    /**
     * rdfs:subPropertyOf (§3.5): "P1 rdfs:subPropertyOf P2 … states that P1 is
     * an instance of rdf:Property, P2 is an instance of rdf:Property and P1
     * is a subproperty of P2"; the property is transitive; repeatable.
     *
     * @see https://www.w3.org/TR/rdf-schema/#ch_subpropertyof
     */
    #[Describe(['from' => self::subPropertyOf, 'cast' => [self::class, 'iris'], 'default' => []])]
    public array $subPropertyOf;

    public const label = Vocabulary::label;

    /**
     * rdfs:label (§3.6): domain rdfs:Resource, range rdfs:Literal ⇒ strings,
     * repeatable; multilingual labels ride on the language tagging of RDF
     * literals (§3.6).
     *
     * @see https://www.w3.org/TR/rdf-schema/#ch_label
     */
    #[Describe(['from' => self::label, 'cast' => [self::class, 'literals'], 'default' => []])]
    public array $label;

    public const comment = Vocabulary::comment;

    /**
     * rdfs:comment (§3.7): domain rdfs:Resource, range rdfs:Literal ⇒
     * strings, repeatable; multilingual documentation rides on language tags
     * (§3.7).
     *
     * @see https://www.w3.org/TR/rdf-schema/#ch_comment
     */
    #[Describe(['from' => self::comment, 'cast' => [self::class, 'literals'], 'default' => []])]
    public array $comment;

    public const isDefinedBy = Vocabulary::isDefinedBy;

    /**
     * rdfs:isDefinedBy (§5.4.2): domain/range rdfs:Resource ⇒ IRIs,
     * repeatable; "rdfs:isDefinedBy is a subproperty of rdfs:seeAlso"
     * (§5.4.2), which stays in the $annotations bag (mirroring OwlProperty).
     *
     * @see https://www.w3.org/TR/rdf-schema/#ch_isdefinedby
     */
    #[Describe(['from' => self::isDefinedBy, 'cast' => [self::class, 'iris'], 'default' => []])]
    public array $isDefinedBy;

    /** Every context key this model resolves itself; everything else lands in $annotations. */
    private const known = [
        self::iri, self::type, self::domain, self::range, self::subPropertyOf,
        self::label, self::comment, self::isDefinedBy,
    ];

    /**
     * Every non-resolved predicate (e.g. skos:definition, rdfs:seeAlso,
     * curation predicates). §4 leaves the use of the vocabulary open ("RDF
     * Schema provides a mechanism for describing this information, but does
     * not say whether or how an application should use it") ⇒ annotations
     * are an open-ended metadata bag, not typed model properties.
     *
     * @see https://www.w3.org/TR/rdf-schema/#ch_domainrange
     */
    #[Describe(['assign' => [self::class, 'collectAnnotations']])]
    public array $annotations;

    /**
     * rdf:type → most specific RDFS 1.1 kind: rdfs:ContainerMembershipProperty
     * (a subclass of rdf:Property, §5.1.5) over the most general kind Property
     * = rdf:Property (§2.8). Kinds beyond RDFS 1.1 (the owl:*Property typings
     * sharing this enum) are not recognized here — an RDFS-only model commits
     * the minimal RDFS claim, rdf:Property (§2.8).
     *
     * @see https://www.w3.org/TR/rdf-schema/#ch_containermembershipproperty
     * @see https://www.w3.org/TR/rdf-schema/#ch_property
     */
    public static function castKind(mixed $types): PropertyKind
    {
        if (in_array(PropertyKind::ContainerMembership->value, (array) $types, true)) {
            return PropertyKind::ContainerMembership;
        }

        return PropertyKind::Property;   // untyped or non-RDFS-typed property term ⇒ rdf:Property (§2.8)
    }

    /**
     * Absent rdf:type ⇒ untyped property term ⇒ rdf:Property (§2.8), the
     * minimal committed claim.
     *
     * @see https://www.w3.org/TR/rdf-schema/#ch_property
     */
    public static function defaultKind(): PropertyKind
    {
        return PropertyKind::Property;
    }

    /**
     * @return string[] predicate-object IRIs
     *
     * @see https://www.w3.org/TR/rdf-schema/#ch_subpropertyof
     * @see https://www.w3.org/TR/rdf-schema/#ch_isdefinedby
     */
    public static function iris(mixed $values): array
    {
        return array_values(array_map('strval', (array) $values));
    }

    /**
     * Cast for the optional lists: an absent key reaches the cast as `null`
     * (DataModel runs `cast` even when the key is absent; `nullable` only
     * applies when there is no cast, and `default => null` is not allowed), so
     * absence → null (open world) and presence → list of IRIs.
     *
     * @return list<string>|null
     *
     * @see https://www.w3.org/TR/rdf-schema/#ch_domain
     * @see https://www.w3.org/TR/rdf-schema/#ch_range
     */
    public static function nullableIris(mixed $values): ?array
    {
        return $values === null ? null : self::iris($values);
    }

    /**
     * Literal values: the range of rdfs:label/rdfs:comment is rdfs:Literal
     * (§3.6, §3.7), "the class of literal values" (§2.3) ⇒ strings.
     *
     * @return string[]
     *
     * @see https://www.w3.org/TR/rdf-schema/#ch_literal
     * @see https://www.w3.org/TR/rdf-schema/#ch_label
     * @see https://www.w3.org/TR/rdf-schema/#ch_comment
     */
    public static function literals(mixed $values): array
    {
        return self::iris($values);
    }

    /**
     * assign callable: $value is always null (data_model.md); the 4-parameter
     * form matches the documented assign signature.
     *
     * @see https://www.w3.org/TR/rdf-schema/#ch_domainrange
     */
    public static function collectAnnotations(
        mixed $value,
        array $context,
        ?\ReflectionAttribute $Attribute,
        \ReflectionProperty $Property
    ): array {
        return array_filter($context, static fn ($key) => !in_array($key, self::known, true), ARRAY_FILTER_USE_KEY);
    }

    /** The attribute attached to a generated enum case whose value is the property's IRI.
     * @param \BackedEnum $p any backed enum case carrying this attribute */
    public static function of(\BackedEnum $p): self
    {
        $a = (new \ReflectionEnumBackedCase($p::class, $p->name))->getAttributes(self::class)[0]
            ?? throw new \LogicException($p::class . "::$p->name has no #[RdfsProperty]");

        return $a->newInstance();
    }
}
