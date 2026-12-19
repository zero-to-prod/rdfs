<?php

declare(strict_types=1);

namespace Zerotoprod\Rdfs;

/**
 * The seven characteristic classes of OWL 2 RDF-Based Semantics Table 5.13,
 * valued with their IRIs. Each iff condition reads: p ∈ ICEXT(class) iff
 * p ∈ IP ∧ <condition>, so an absent rdf:type assertion means the
 * characteristic is not asserted.
 *
 * @see https://www.w3.org/TR/owl2-rdf-based-semantics/#table-semcond-characteristics
 */
enum Characteristic: string
{
    /** p ∈ IP ∧ ∀x,y1,y2: (x,y1) ∈ IEXT(p) ∧ (x,y2) ∈ IEXT(p) ⟹ y1 = y2 (Table 5.13). */
    case Functional = 'http://www.w3.org/2002/07/owl#FunctionalProperty';

    /** p ∈ IP ∧ ∀x1,x2,y: (x1,y) ∈ IEXT(p) ∧ (x2,y) ∈ IEXT(p) ⟹ x1 = x2 (Table 5.13). */
    case InverseFunctional = 'http://www.w3.org/2002/07/owl#InverseFunctionalProperty';

    /** p ∈ IP ∧ ∀x,y,z: (x,y) ∈ IEXT(p) ∧ (y,z) ∈ IEXT(p) ⟹ (x,z) ∈ IEXT(p) (Table 5.13). */
    case Transitive = 'http://www.w3.org/2002/07/owl#TransitiveProperty';

    /** p ∈ IP ∧ ∀x,y: (x,y) ∈ IEXT(p) ⟹ (y,x) ∈ IEXT(p) (Table 5.13). */
    case Symmetric = 'http://www.w3.org/2002/07/owl#SymmetricProperty';

    /** p ∈ IP ∧ ∀x,y: (x,y) ∈ IEXT(p) ⟹ (y,x) ∉ IEXT(p) (Table 5.13). */
    case Asymmetric = 'http://www.w3.org/2002/07/owl#AsymmetricProperty';

    /** p ∈ IP ∧ ∀x: (x,x) ∈ IEXT(p) (Table 5.13). */
    case Reflexive = 'http://www.w3.org/2002/07/owl#ReflexiveProperty';

    /** p ∈ IP ∧ ∀x: (x,x) ∉ IEXT(p) (Table 5.13). */
    case Irreflexive = 'http://www.w3.org/2002/07/owl#IrreflexiveProperty';

    /**
     * True for the six characteristics whose axiomatic triple is
     * rdfs:subClassOf owl:ObjectProperty; owl:FunctionalProperty is
     * rdfs:subClassOf rdf:Property (Table 6.1, §6.2). Both parents equal IP
     * (Table 5.2), so this distinction is used only by the optional OWL 2 DL
     * conformance gate (§2.4), not by the semantics.
     *
     * @see https://www.w3.org/TR/owl2-rdf-based-semantics/#table-axiomatic-classes
     */
    public function objectOnly(): bool
    {
        return $this !== self::Functional;
    }
}
