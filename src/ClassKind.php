<?php

declare(strict_types=1);

namespace Zerotoprod\Rdfs;

/**
 * The vocabulary-class kinds asserted on class terms across the package family:
 * RDFS 1.1 asserts rdfs:Datatype (§2.4) and rdfs:Class (§2.2), and the OWL 2
 * RDF-Based Semantics adds owl:Restriction (Table 5.2) on top of those same two
 * RDFS typings.
 *
 * Cases are ordered most-specific first: §2.4 makes each instance of
 * rdfs:Datatype a subclass of rdfs:Literal, and §2 states "all datatypes are
 * classes", so a term typed rdfs:Datatype also satisfies rdfs:Class; Table 5.1
 * makes IDC (rdfs:Datatype) a sub-part of IC, and Table 6.1 axiomatizes
 * owl:Restriction rdfs:subClassOf owl:Class, so a datatype or restriction also
 * satisfies the most general kind.
 *
 * @see https://www.w3.org/TR/rdf-schema/#ch_classes
 * @see https://www.w3.org/TR/owl2-rdf-based-semantics/#table-semcond-classes
 */
enum ClassKind: string
{
    /** An instance of rdfs:Datatype — a datatype, i.e. a subclass of
     * rdfs:Literal (§2.4; = IDC in the OWL 2 RDF-Based Semantics, Table 5.2,
     * which also covers the legacy twin owl:DataRange); covers rdf:langString
     * (§2.5), rdf:HTML (§2.6) and rdf:XMLLiteral (§2.7), whose instances are
     * members of the datatype's value space (§2: "the instances of a class
     * that is a datatype are the members of the value space of the datatype").
     *
     * @see https://www.w3.org/TR/rdf-schema/#ch_datatype
     * @see https://www.w3.org/TR/rdf-schema/#ch_langstring
     * @see https://www.w3.org/TR/rdf-schema/#ch_html
     * @see https://www.w3.org/TR/rdf-schema/#ch_xmlliteral
     * @see https://www.w3.org/TR/owl2-rdf-based-semantics/#table-semcond-parts
     */
    case Datatype = 'http://www.w3.org/2000/01/rdf-schema#Datatype';

    /** An instance of owl:Restriction — ⊆ IC (OWL 2 RDF-Based Semantics,
     * Table 5.2); axiomatic parent owl:Class (Table 6.1) — the kind of
     * restriction nodes (anonymous in OWL 2 DL, nameable in OWL 2 Full).
     *
     * @see https://www.w3.org/TR/owl2-rdf-based-semantics/#table-semcond-classes
     * @see https://www.w3.org/TR/owl2-rdf-based-semantics/#table-axiomatic-classes
     */
    case Restriction = 'http://www.w3.org/2002/07/owl#Restriction';

    /** An instance of rdfs:Class — the most general kind (§2.2); = IC in the
     * OWL 2 RDF-Based Semantics (Table 5.2: "rdfs:Class = IC likewise", with
     * Table 6.5: rdfs:Class rdfs:subClassOf owl:Class); the cast fallback when
     * no more specific kind is asserted.
     *
     * @see https://www.w3.org/TR/rdf-schema/#ch_class
     * @see https://www.w3.org/TR/owl2-rdf-based-semantics/#table-semcond-classes
     */
    case Named = 'http://www.w3.org/2000/01/rdf-schema#Class';
}
