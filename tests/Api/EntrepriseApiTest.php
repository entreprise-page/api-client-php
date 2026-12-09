<?php

declare(strict_types=1);

namespace EntreprisePage\ApiClient\Tests\Api;

use EntreprisePage\ApiClient\Query\RechercheEntrepriseQuery;
use EntreprisePage\ApiClient\Tests\ApiTestCase;

final class EntrepriseApiTest extends ApiTestCase
{
    public function testRecupererHydrateLEntreprise(): void
    {
        $this->http->willRespondWithFixture('entreprise.json');

        $entreprise = $this->client->entreprises()->get('009743865');

        self::assertSame('https://api.test/v1/organisation/entreprise/009743865', (string) $this->http->lastRequest()->getUri());
        self::assertSame('009743865', $entreprise->siren);
        self::assertSame('ASS COPRO 1 A 5 R VICTOR HUGO', $entreprise->denominationSociale);
        self::assertSame(9110, $entreprise->formeJuridique->code);
        self::assertNull($entreprise->formeJuridique->abreviation);
        self::assertNull($entreprise->capitalSocial);
        self::assertNotNull($entreprise->siegeSocial);
        self::assertNotNull($entreprise->siegeSocial->adresse->commune);
        self::assertSame('RENNES', $entreprise->siegeSocial->adresse->commune->libelle);
        self::assertNotNull($entreprise->siegeSocial->adresse->coordonnees);
        self::assertSame(48.112573, $entreprise->siegeSocial->adresse->coordonnees->latitude);
        self::assertNull($entreprise->registre->rcs, 'rcs est omis par l\'API quand il est absent');
        self::assertSame([], $entreprise->finances);
        self::assertSame('https://www.google.fr', $entreprise->contact->siteWeb);
        self::assertSame('contact@google.fr', $entreprise->contact->email);
        self::assertSame('+33142685300', $entreprise->contact->telephone);
        self::assertSame('actif', $entreprise->meta->statut->code);
        self::assertNull($entreprise->meta->statut->date);
        self::assertSame('Dupont', $entreprise->dirigeant->personnePhysique[0]->nom);
        self::assertTrue($entreprise->dirigeant->personnePhysique[0]->actif);
        self::assertSame('ERNST & YOUNG ET AUTRES', $entreprise->dirigeant->personneMorale[0]->denomination);
        self::assertFalse($entreprise->dirigeant->personneMorale[0]->actif, 'Un ancien dirigeant est conservé, inactif');
    }

    public function testRechercherAvecUneChaine(): void
    {
        $this->http->willRespondWithFixture('recherche_entreprise.json');

        $resultat = $this->client->entreprises()->search('victor hugo');

        self::assertSame(['query' => 'victor hugo'], $this->lastQuery());
        self::assertSame(1, $resultat->page);
        self::assertCount(2, $resultat->resultats);
        self::assertSame('009743865', $resultat->resultats[0]->siren);
        self::assertNull($resultat->resultats[0]->distanceMetres);
        self::assertSame('cessee', $resultat->resultats[1]->meta->statut->code);
        self::assertSame('2019-12-31', $resultat->resultats[1]->meta->statut->date);
    }

    public function testRechercherEncodeTousLesCriteres(): void
    {
        $this->http->willRespondWithFixture('recherche_entreprise.json');

        $this->client->entreprises()->search(
            RechercheEntrepriseQuery::create('plombier')
                ->withActivites(['43.22A', '43.22B'])
                ->withCategoriesJuridiques([5499, 5710])
                ->withActif(false)
                ->withZone(45.7672724, 4.8340594, 15)
                ->withDepartements(['69', '2A'])
                ->withRegion('84')
                ->withCodesPostaux(['69250', '69001'])
                ->withPage(2)
                ->withParPage(50)
        );

        self::assertSame([
            'query' => 'plombier',
            'activite' => '43.22A,43.22B',
            'categorie_juridique' => '5499,5710',
            'actif' => 'false',
            'latitude' => '45.7672724',
            'longitude' => '4.8340594',
            'rayon' => '15',
            'departement' => '69,2A',
            'region' => '84',
            'code_postal' => '69250,69001',
            'page' => '2',
            'par_page' => '50',
        ], $this->lastQuery());
    }

    public function testSuggerer(): void
    {
        $this->http->willRespondWithFixture('suggestions.json');

        $suggestions = $this->client->entreprises()->suggest('gain', 2);

        self::assertSame(['query' => 'gain', 'limit' => '2'], $this->lastQuery());
        self::assertCount(2, $suggestions);
        self::assertSame('gain-emile-s-a-r-l-097380463', $suggestions[1]->slug);
        self::assertTrue($suggestions[1]->active);
    }
}
