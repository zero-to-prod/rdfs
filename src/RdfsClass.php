<?php

declare(strict_types=1);

namespace Zerotoprod\Rdfs;

use Attribute;
use Zerotoprod\DataModel\DataModel;
use Zerotoprod\DataModel\Describe;
use Zerotoprod\Rdf\Vocabulary;

/**
 * Represents one RDF Schema 1.1 class assertion set as a readonly value object.
 *
 * @see https://www.w3.org/TR/rdf-schema/#ch_classes
 *
 * Also usable as an attribute on interfaces/classes whose identity is the
 * class's IRI (same \Attribute target as `OwlClass`). Twin of `OwlClass`
 * (zero-to-prod/owl) for the RDFS-only assertion sets; the two share every
 * resolved predicate IRI — e.g. `RdfsClass::subClassOf ===
 * OwlClass::subClassOf` — so the same RDF context hydrates either model.
 */
#[Attribute(Attribute::TARGET_CLASS)]
readonly class RdfsClass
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
        ClassKind|string|null $type = null,
        ?array $subClassOf = null,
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
            ...($type !== null ? [self::type => [$type instanceof ClassKind ? $type->value : $type]] : []),
            ...($subClassOf !== null ? [self::subClassOf => $subClassOf] : []),
            self::label => $label,
            self::comment => $comment,
            self::isDefinedBy => $isDefinedBy,
            ...$annotations,
        ]);
        $this->iri = $self->iri;
        $this->type = $self->type;
        $this->subClassOf = $self->subClassOf;
        $this->label = $self->label;
        $this->comment = $self->comment;
        $this->isDefinedBy = $self->isDefinedBy;
        $this->annotations = $self->annotations;
    }

    /** The context key for the class's IRI. */
    public const iri = 'iri';

    /**
     * The class's IRI. `required` throws PropertyRequiredException when the
     * key is absent — classes are resources "often identified by IRIs" (§2).
     *
     * @see https://www.w3.org/TR/rdf-schema/#ch_classes
     */
    #[Describe(['required' => true])]
    public string $iri;

    public const type = Vocabulary::type;

    /**
     * rdf:type determines the vocabulary-class kind (§2): the cast picks the
     * most specific kind — rdfs:Datatype (§2.4) over rdfs:Class (§2.2) — and
     * falls back to Named = rdfs:Class when no more specific kind is asserted.
     *
     * @see https://www.w3.org/TR/rdf-schema/#ch_classes
     * @see https://www.w3.org/TR/rdf-schema/#ch_datatype
     * @see https://www.w3.org/TR/rdf-schema/#ch_class
     */
    #[Describe([
        'from' => self::type,          // remap: rdf:type carries the kinds
        'cast' => [self::class, 'castKind'],
        'default' => [self::class, 'defaultKind'],
    ])]
    public ClassKind $type;

    public const subClassOf = Vocabulary::subClassOf;

    /**
     * rdfs:subClassOf (§3.4): "C1 rdfs:subClassOf C2 … states that C1 is an
     * instance of rdfs:Class, C2 is an instance of rdfs:Class and C1 is a
     * subclass of C2"; the property is transitive. Multiple axioms are
     * several inclusion conditions — a list. Absent ⇒ null (open world): §2.1
     * entails every class rdfs:subClassOf rdfs:Resource ("All other classes
     * are subclasses of this class"), so absence must not be misread as "no
     * superclass" — the entailed superclass belongs to an inference layer.
     * The cast owns absence, because DataModel runs `cast` even when the key
     * is absent while `nullable` only fires when there is no cast (and
     * `default => null` is not allowed).
     *
     * @see https://www.w3.org/TR/rdf-schema/#ch_subclassof
     * @see https://www.w3.org/TR/rdf-schema/#ch_resource
     */
    #[Describe(['from' => self::subClassOf, 'cast' => [self::class, 'nullableIris']])]
    public ?array $subClassOf;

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
     * repeatable; "a subproperty of rdfs:seeAlso" (§5.4.2), which stays in
     * the $annotations bag (mirroring OwlClass).
     *
     * @see https://www.w3.org/TR/rdf-schema/#ch_isdefinedby
     */
    #[Describe(['from' => self::isDefinedBy, 'cast' => [self::class, 'iris'], 'default' => []])]
    public array $isDefinedBy;

    /** Every context key this model resolves itself; everything else lands in $annotations. */
    private const known = [
        self::iri, self::type, self::subClassOf, self::label, self::comment, self::isDefinedBy,
    ];

    /**
     * Every non-resolved predicate (e.g. skos:definition, rdfs:seeAlso).
     * The spec leaves annotation open-ended — §3.7: "vocabularies defined in
     * other namespaces may be used to provide richer documentation" — so
     * annotations are a metadata bag, not typed model properties.
     *
     * @see https://www.w3.org/TR/rdf-schema/#ch_comment
     * @see https://www.w3.org/TR/rdf-schema/#ch_domainrange
     */
    #[Describe(['assign' => [self::class, 'collectAnnotations']])]
    public array $annotations;

    /**
     * rdf:type → most specific RDFS 1.1 vocabulary class. The Datatype kind
     * covers the §2.4 typing (rdfs:Datatype); it precedes the most general
     * kind Named = rdfs:Class (§2.2), because §2.4 makes every instance of
     * rdfs:Datatype a subclass of rdfs:Literal and §2 makes all datatypes
     * classes. Kinds beyond RDFS 1.1 (e.g. ClassKind::Restriction) are not
     * recognized here: an RDFS-only model commits the minimal RDFS claim.
     *
     * @see https://www.w3.org/TR/rdf-schema/#ch_classes
     * @see https://www.w3.org/TR/rdf-schema/#ch_datatype
     * @see https://www.w3.org/TR/rdf-schema/#ch_class
     */
    public static function castKind(mixed $types): ClassKind
    {
        if (in_array(ClassKind::Datatype->value, (array) $types, true)) {
            return ClassKind::Datatype;   // §2.4: a datatype is a subclass of rdfs:Literal
        }

        return ClassKind::Named;   // no more-specific kind asserted ⇒ rdfs:Class (§2.2), the minimal committed claim
    }

    /**
     * Absent rdf:type ⇒ untyped term ⇒ rdfs:Class (§2.2), the minimal
     * committed claim.
     *
     * @see https://www.w3.org/TR/rdf-schema/#ch_class
     */
    public static function defaultKind(): ClassKind
    {
        return ClassKind::Named;
    }

    /**
     * @return string[] predicate-object IRIs
     *
     * @see https://www.w3.org/TR/rdf-schema/#ch_subclassof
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
     * @see https://www.w3.org/TR/rdf-schema/#ch_subclassof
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

    /** The attribute attached to a generated interface/class whose identity is the class's IRI.
     * @param class-string $class */
    public static function of(string $class): self
    {
        $a = (new \ReflectionClass($class))->getAttributes(self::class)[0]
            ?? throw new \LogicException("$class is not an rdfs:Class");

        return $a->newInstance();
    }
}
