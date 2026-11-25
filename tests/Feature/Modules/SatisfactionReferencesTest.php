<?php

namespace Tests\Feature\Modules;

use App\Models\ApiToken;
use App\Models\RapportSatisfaction;
use App\Models\Temoignage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** Avis de satisfaction publiés par une application connectée : témoignages et rapport, en ligne tout de suite. */
class SatisfactionReferencesTest extends TestCase
{
    use RefreshDatabase;

    private function jeton(string $nom = 'KalanNet', string $portee = ApiToken::SCOPE_TICKETS): array
    {
        [, $jeton] = ApiToken::issue($nom, null, $portee);

        return ['Authorization' => 'Bearer '.$jeton, 'Accept' => 'application/json'];
    }

    private function avis(array $autres = []): array
    {
        return $autres + [
            'ref' => 'avis-7', 'publie' => true, 'auteur' => 'Idi DIALLO', 'fonction' => 'Promoteur',
            'organisation' => 'Collège Modèle, Ségou', 'note' => 5, 'texte' => 'KalanNet nous fait gagner un temps fou.',
        ];
    }

    public function test_un_temoignage_publie_apparait_aussitot_puis_se_retire(): void
    {
        $entetes = $this->jeton();

        $this->postJson('/api/v1/references/temoignages', $this->avis(), $entetes)
            ->assertOk()->assertJson(['ok' => true, 'url' => route('site.temoignages.index')]);
        $this->get('/temoignages')->assertOk()->assertSee('KalanNet nous fait gagner un temps fou.')->assertSee('Promoteur — Collège Modèle, Ségou');

        // Republier le même avis met à jour la même fiche.
        $this->postJson('/api/v1/references/temoignages', $this->avis(['texte' => 'Encore mieux cette année.']), $entetes)->assertOk();
        $this->assertSame(1, Temoignage::where('external_ref', 'avis-7')->count());

        $this->postJson('/api/v1/references/temoignages', ['ref' => 'avis-7', 'publie' => false], $entetes)->assertOk();
        $this->get('/temoignages')->assertDontSee('Encore mieux cette année.');
    }

    public function test_une_application_ne_touche_qu_a_ses_temoignages(): void
    {
        $this->postJson('/api/v1/references/temoignages', $this->avis(), $this->jeton())->assertOk();
        $this->postJson('/api/v1/references/temoignages', ['ref' => 'avis-7', 'publie' => false], $this->jeton('DojoManager'))->assertOk();

        $this->assertTrue(Temoignage::where('external_app', 'KalanNet')->where('external_ref', 'avis-7')->value('is_published'));
    }

    public function test_le_rapport_s_affiche_et_remplace_le_precedent(): void
    {
        $entetes = $this->jeton();
        $rapport = ['total' => 40, 'moyenne' => 4.6, 'pct_satisfaits' => 92, 'nb_ecoles' => 12, 'repartition' => [1 => 0, 2 => 1, 3 => 2, 4 => 10, 5 => 27], 'points_forts' => ['Facile à utiliser', 'Notes et bulletins'], 'depuis' => '2025-11-25'];

        $this->postJson('/api/v1/references/satisfaction', $rapport, $entetes)
            ->assertOk()->assertJson(['url' => route('site.temoignages.index').'#satisfaction-kalannet']);
        $this->get('/temoignages')->assertOk()->assertSee('Satisfaction des utilisateurs de KalanNet')->assertSee('92 %')->assertSee('Notes et bulletins');

        $this->postJson('/api/v1/references/satisfaction', ['total' => 41, 'moyenne' => 4.7] + $rapport, $entetes)->assertOk();
        $this->assertSame(1, RapportSatisfaction::count());
        $this->assertSame(41, RapportSatisfaction::first()->total);
    }

    public function test_sans_jeton_valide_rien_n_est_publie(): void
    {
        $this->postJson('/api/v1/references/satisfaction', ['total' => 3])->assertUnauthorized();
        $this->postJson('/api/v1/references/temoignages', $this->avis(), ['Authorization' => 'Bearer faux', 'Accept' => 'application/json'])->assertUnauthorized();
        $this->assertSame(0, Temoignage::count());
    }
}
