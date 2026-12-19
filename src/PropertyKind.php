<?php

declare(strict_types=1);

namespace Zerotoprod\Rdfs;

/**
 * The property kinds asserted on property terms across the package family:
 * RDFS 1.1 asserts rdfs:ContainerMembershipProperty (§5.1.5) and rdf:Property
 * (§2.8), and the OWL 2 RDF-Based Semantics adds the sub-parts of
 * owl:ObjectProperty (Table 5.2: owl:DatatypeProperty = IODP,
 * owl:AnnotationProperty = IOAP, owl:OntologyProperty = IOXP).
 *
 * Cases are ordered most-specific first: §5.1.5 makes
 * rdfs:ContainerMembershipProperty "a subclass of rdf:Property", Table 5.1
 * makes IODP/IOAP/IOXP sub-parts of IP, and Table 6.5 axiomatizes
 * owl:ObjectProperty rdfs:subClassOf rdf:Property, so every more specific kind
 * also satisfies rdf:Property, the most general kind.
 *
 * @see https://www.w3.org/TR/rdf-schema/#ch_containermembershipproperty
 * @see https://www.w3.org/TR/rdf-schema/#ch_property
 * @see https://www.w3.org/TR/owl2-rdf-based-semantics/#table-semcond-classes
 */
enum PropertyKind: string
{
    /** An instance of rdfs:ContainerMembershipProperty — one of rdf:_1,
     * rdf:_2, rdf:_3 …, each of which is a subproperty of rdfs:member
     * (§5.1.5, §6.2 closing paragraph).
     *
     * @see https://www.w3.org/TR/rdf-schema/#ch_containermembershipproperty
     * @see https://www.w3.org/TR/rdf-schema/#ch_sumproperties
     */
    case ContainerMembership = 'http://www.w3.org/2000/01/rdf-schema#ContainerMembershipProperty';

    /** An instance of owl:DatatypeProperty — = IODP ⊆ IP (Table 5.2);
     * IEXT(x) ⊆ IR × LV (Table 5.1) ⇒ scalar PHP values.
     *
     * @see https://www.w3.org/TR/owl2-rdf-based-semantics/#table-semcond-parts
     */
    case Datatype = 'http://www.w3.org/2002/07/owl#DatatypeProperty';

    /** An instance of owl:AnnotationProperty — = IOAP ⊆ IP (Table 5.2);
     * IEXT(x) ⊆ IR × IR (Table 5.1).
     *
     * @see https://www.w3.org/TR/owl2-rdf-based-semantics/#table-semcond-parts
     */
    case Annotation = 'http://www.w3.org/2002/07/owl#AnnotationProperty';

    /** An instance of owl:OntologyProperty — = IOXP ⊆ IP (Table 5.2);
     * IEXT(x) ⊆ IX × IX (Table 5.1).
     *
     * @see https://www.w3.org/TR/owl2-rdf-based-semantics/#table-semcond-parts
     */
    case Ontology = 'http://www.w3.org/2002/07/owl#OntologyProperty';

    /** An instance of owl:ObjectProperty — = IP, the most general OWL kind
     * (Table 5.2); rdfs:ContainerMembershipProperty, IODP, IOAP and IOXP all
     * satisfy it (Table 5.1, Table 6.5).
     *
     * @see https://www.w3.org/TR/owl2-rdf-based-semantics/#table-semcond-classes
     */
    case Object = 'http://www.w3.org/2002/07/owl#ObjectProperty';

    /** An instance of rdf:Property — the most general kind (§2.8; = IP,
     * Table 5.2: rdf:Property = IP); the cast fallback when no more specific
     * kind is asserted.
     *
     * @see https://www.w3.org/TR/rdf-schema/#ch_property
     * @see https://www.w3.org/TR/owl2-rdf-based-semantics/#table-semcond-classes
     */
    case Property = 'http://www.w3.org/1999/02/22-rdf-syntax-ns#Property';
}
