<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

use App\Models\CmsMenu;
use App\Models\CmsModule;
use App\Models\CmsSection;
use App\Models\CmsArticle;

class CmsFrontendController extends Controller
{
    public function home()
    {
        $pageSlug = 'home';

        $section = CmsSection::query()
            ->where('slug', $pageSlug)
            ->first();

        $menuModel = $this->getMenuModel('header');
        $mainMenu  = $this->normalizeMenu($menuModel);

        $modules = CmsModule::query()
            ->where('is_published', 1)
            ->orderBy('ordering')
            ->get();

        $modules = $this->filterModulesForPage($modules, $pageSlug);

        return view('frontend.home', [
            'mainMenu'     => $mainMenu,
            'section'      => $section,
            'modules'      => $modules,
            'pageSlug'     => $pageSlug,
            'heroTitle'    => $section?->title ?? 'Bienvenue sur VizaFlow',
            'heroSubtitle' => $section?->description ?? 'Votre plateforme moderne pour suivre et gérer vos demandes de visa.',
        ]);
    }

    /**
     * ✅ FIX: ta route /page/{slug} pointe ici, donc on délègue à section()
     */
    public function page(Request $request, string $slug)
    {
        return $this->section($request, $slug);
    }

    public function section(Request $request, string $slug)
    {
        $section = CmsSection::query()
            ->where('slug', $slug)
            ->firstOrFail();

        $menuModel = $this->getMenuModel('header');
        $mainMenu  = $this->normalizeMenu($menuModel);

        $modules = CmsModule::query()
            ->where('is_published', 1)
            ->orderBy('ordering')
            ->get();

        $modules = $this->filterModulesForPage($modules, $slug);

        return view('frontend.section', [
            'mainMenu' => $mainMenu,
            'section'  => $section,
            'modules'  => $modules,
            'pageSlug' => $slug,
        ]);
    }

    public function article(string $slug)
    {
        $article = CmsArticle::query()
            ->where('slug', $slug)
            ->firstOrFail();

        $menuModel = $this->getMenuModel('header');
        $mainMenu  = $this->normalizeMenu($menuModel);

        return view('frontend.article', [
            'mainMenu' => $mainMenu,
            'article'  => $article,
        ]);
    }

    /**
     * ✅ FIX: /visa/demande
     * TLSContact-like : si connecté => aller au create (mon-espace)
     * sinon => envoyer vers login/register
     */
    public function visaRequestForm(Request $request)
    {
        if (Auth::check()) {
            return redirect()->route('user.applications.create');
        }

        // utilisateur non authentifié
        return redirect()
            ->route('account.show')
            ->with('info', 'Connectez-vous pour démarrer votre demande de visa.');
    }

    public function suivi()
    {
        return view('frontend.applications.suivi', [
            'currentTitle' => 'Suivre ma demande – VizaFlow',
        ]);
    }

    public function suiviCheck(Request $request)
    {
        $data = $request->validate([
            'reference' => ['required', 'string', 'min:6', 'max:50'],
            'last_name' => ['required', 'string', 'min:2', 'max:80'],
        ], [
            'reference.required' => 'Veuillez saisir votre numéro de dossier.',
            'last_name.required' => 'Veuillez saisir votre nom.',
        ]);

        $reference = trim($data['reference']);
        $lastName  = Str::lower(trim($data['last_name']));

        $application = null; // TODO: brancher modèle réel

        if (!$application) {
            return back()
                ->withInput()
                ->withErrors([
                    'reference' => "Aucun dossier trouvé avec ces informations. Vérifiez le numéro et le nom.",
                ]);
        }

        return view('frontend.applications.suivi', [
            'currentTitle' => 'Suivre ma demande – VizaFlow',
            'application'  => $application,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Menu helpers
    |--------------------------------------------------------------------------
    */
    private function getMenuModel(string $location): ?CmsMenu
    {
        $cacheKey = "vizaflow-cache-cms_menu_{$location}_model";

        return Cache::remember($cacheKey, 60 * 30, function () use ($location) {
            return CmsMenu::query()
                ->where('location', $location)
                ->with(['items' => function ($q) {
                    $q->where('is_visible', 1)
                      ->where('is_published', 1)
                      ->orderBy('ordering')
                      ->with(['children' => function ($qq) {
                          $qq->where('is_visible', 1)
                             ->where('is_published', 1)
                             ->orderBy('ordering');
                      }]);
                }])
                ->first();
        });
    }

    private function normalizeMenu(?CmsMenu $menuModel): array
    {
        if (!$menuModel) {
            return $this->getMainMenuFallback();
        }

        $items = $menuModel->items ?? collect();
        $roots = $items->whereNull('parent_id')->values();

        return $roots->map(function ($item) {
            return [
                'label'    => $item->title,
                'url'      => $item->url ?: '#',
                'children' => collect($item->children ?? [])->map(function ($child) {
                    return [
                        'label'    => $child->title,
                        'url'      => $child->url ?: '#',
                        'children' => [],
                    ];
                })->values()->all(),
            ];
        })->values()->all();
    }

    private function filterModulesForPage($modules, string $pageSlug)
    {
        return $modules->filter(function ($module) use ($pageSlug) {
            if (empty($module->visibility_rules)) {
                return true;
            }

            $rules = is_array($module->visibility_rules)
                ? $module->visibility_rules
                : (json_decode($module->visibility_rules, true) ?: []);

            $pages        = $rules['pages'] ?? null;
            $excludePages = $rules['exclude_pages'] ?? [];

            if (is_array($excludePages) && in_array($pageSlug, $excludePages, true)) {
                return false;
            }

            if (is_array($pages)) {
                return in_array($pageSlug, $pages, true);
            }

            return true;
        })->values();
    }

    private function getMainMenuFallback(): array
    {
        return [
            ['label' => 'Accueil', 'url' => route('front.home'), 'children' => []],
            ['label' => 'Demande de visa', 'url' => route('front.visa.demande'), 'children' => []],
            ['label' => 'Préparer mon dossier', 'url' => route('front.visa.preparer'), 'children' => []],
            ['label' => 'Prendre rendez-vous', 'url' => route('front.appointments.reservation'), 'children' => []],
            ['label' => 'Suivre ma demande', 'url' => route('front.applications.suivi'), 'children' => []],
            ['label' => 'Contact', 'url' => route('contact.show'), 'children' => []],
        ];
    }
	
	public function centres()
	{
		return view('front.centres'); // crée resources/views/front/centres.blade.php
	}
	
	public function aide()
	{
		return view('front.aide');
	}
	
	public function centresPartenaires()
	{
		// Exemple de données statiques (remplace par un modèle Centres si tu en as un)
		$centres = [
			[
				'name' => 'EMYO Facilitator - Mokolo',
				'address' => 'Mokolo, Yaoundé',
				'phone' => '+237 123 456 789',
				'email' => 'mokolo@emyo.cm',
				'hours' => 'Lun-Ven: 8h-17h',
			],
			[
				'name' => 'EMYO Facilitator - Simbock',
				'address' => 'Simbock, Yaoundé',
				'phone' => '+237 987 654 321',
				'email' => 'simbock@emyo.cm',
				'hours' => 'Lun-Ven: 8h-17h',
			],
			// Ajoute plus si besoin
		];

		return view('front.centres-partenaires', compact('centres'));
	}
}