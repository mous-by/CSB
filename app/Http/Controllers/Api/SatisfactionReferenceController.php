<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ApiToken;
use App\Models\RapportSatisfaction;
use App\Models\Temoignage;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Avis de satisfaction publiés par une application connectée (même jeton que ses tickets), visibles tout de suite :
 *   POST /api/v1/references/temoignages   → met en ligne (ou retire) un témoignage, reconnu par sa référence dans
 *                                           l'application ; publié seulement avec l'accord de son auteur
 *   POST /api/v1/references/satisfaction  → rapport chiffré de l'application, qui remplace le précédent
 * Les deux répondent l'adresse de la page à partager. Une application ne touche qu'à ses propres témoignages.
 */
class SatisfactionReferenceController extends Controller
{
    public function temoignage(Request $request): JsonResponse
    {
        $data = $request->validate([
            'ref' => ['required', 'string', 'max:64'],
            'publie' => ['required', 'boolean'],
            'auteur' => ['required_if:publie,true', 'nullable', 'string', 'max:150'],
            'fonction' => ['nullable', 'string', 'max:150'],
            'organisation' => ['nullable', 'string', 'max:150'],
            'note' => ['nullable', 'integer', 'between:1,5'],
            'texte' => ['required_if:publie,true', 'nullable', 'string', 'max:1000'],
            'accord_at' => ['nullable', 'date'],
        ]);

        $app = $this->app($request)->name;
        $temoignage = Temoignage::withTrashed()->firstOrNew(['external_app' => $app, 'external_ref' => $data['ref']]);

        if (! $data['publie']) {
            if ($temoignage->exists) {
                $temoignage->update(['is_published' => false]);
            }

            return response()->json(['ok' => true, 'url' => null]);
        }

        $temoignage->fill([
            'author_name' => $data['auteur'],
            'author_title' => $data['fonction'] ?? null,
            'organization' => $data['organisation'] ?? null,
            'rating' => $data['note'] ?? null,
            'content' => $data['texte'],
            'source' => 'application',
            'consent_at' => $data['accord_at'] ?? now(),
            'is_published' => true,
        ]);
        $temoignage->save();
        if ($temoignage->trashed()) {
            $temoignage->restore();
        }

        return response()->json(['ok' => true, 'url' => route('site.temoignages.index')]);
    }

    public function rapport(Request $request): JsonResponse
    {
        $data = $request->validate([
            'total' => ['required', 'integer', 'min:1'],
            'moyenne' => ['nullable', 'numeric', 'between:1,5'],
            'pct_satisfaits' => ['nullable', 'integer', 'between:0,100'],
            'nb_ecoles' => ['nullable', 'integer', 'min:0'],
            'repartition' => ['nullable', 'array'],
            'repartition.*' => ['integer', 'min:0'],
            'points_forts' => ['nullable', 'array', 'max:5'],
            'points_forts.*' => ['string', 'max:80'],
            'depuis' => ['nullable', 'date'],
            'jusqua' => ['nullable', 'date'],
        ]);

        $rapport = RapportSatisfaction::updateOrCreate(['application' => $this->app($request)->name], [
            'total' => $data['total'],
            'moyenne' => $data['moyenne'] ?? null,
            'pct_satisfaits' => $data['pct_satisfaits'] ?? null,
            'nb_ecoles' => $data['nb_ecoles'] ?? 0,
            'repartition' => $data['repartition'] ?? null,
            'points_forts' => $data['points_forts'] ?? [],
            'depuis' => $data['depuis'] ?? null,
            'jusqua' => $data['jusqua'] ?? null,
            'publie_at' => now(),
        ]);

        return response()->json(['ok' => true, 'url' => route('site.temoignages.index').'#'.$rapport->ancre()]);
    }

    private function app(Request $request): ApiToken
    {
        return $request->attributes->get('api_token');
    }
}
