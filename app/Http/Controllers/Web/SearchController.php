<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Role;
use App\Models\Webinar;
use App\User;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function index(Request $request)
    {
        return $this->search($request, 1, getTemplate() . '.pages.search');
    }

    public function canada(Request $request)
    {
        return $this->search($request, 3, getTemplate() . '.pages.canada.search');
    }

    public function egy(Request $request)
    {
        return $this->search($request, 4, getTemplate() . '.pages.egypt.search');
    }

    public function uae(Request $request)
    {
        return $this->search($request, 2, getTemplate() . '.pages.uae.search');
    }

    /**
     * Search only within the branch (site) the visitor is on.
     */
    private function search(Request $request, $branchId, $view)
    {
        $data = [];

        $search = trim((string)$request->get('search', ''));

        if (mb_strlen($search) >= 2) {
            $patterns = $this->fuzzyPatterns($search);

            // First try results containing every word; if none, accept any word.
            $webinars = collect();
            $products = collect();
            $users = collect();

            foreach ([true, false] as $matchAll) {
                $webinars = $this->applyFuzzy(
                    Webinar::where('status', 'active')
                        ->where('private', false)
                        ->where('branch_id', $branchId),
                    $patterns, $matchAll, function ($query, $pattern, $boolean) {
                        $boolean === 'and'
                            ? $query->whereTranslationLike('title', $pattern)
                            : $query->orWhereTranslationLike('title', $pattern);
                    })
                    ->with([
                        'teacher' => function ($query) {
                            $query->select('id', 'full_name', 'avatar', 'avatar_settings');
                        },
                        'reviews'
                    ])
                    ->get();

                $products = $this->applyFuzzy(
                    Product::where('status', 'active')
                        ->where('branch_id', $branchId),
                    $patterns, $matchAll, function ($query, $pattern, $boolean) {
                        $boolean === 'and'
                            ? $query->whereTranslationLike('title', $pattern)
                            : $query->orWhereTranslationLike('title', $pattern);
                    })
                    ->with([
                        'creator' => function ($query) {
                            $query->select('id', 'full_name', 'avatar', 'avatar_settings');
                        }
                    ])
                    ->get();

                $users = $this->applyFuzzy(
                    User::where('status', 'active')
                        ->where('branch_id', $branchId)
                        ->whereIn('role_name', [Role::$teacher, Role::$organization]),
                    $patterns, $matchAll, function ($query, $pattern, $boolean) {
                        $query->where(function ($query) use ($pattern) {
                            $query->where('full_name', 'like', $pattern)
                                ->orWhere('email', 'like', $pattern)
                                ->orWhere('mobile', 'like', $pattern);
                        }, null, null, $boolean);
                    })
                    ->with([
                        'webinars' => function ($query) use ($branchId) {
                            $query->where('status', 'active')
                                ->where('branch_id', $branchId);
                        }
                    ])
                    ->get();

                if ($webinars->isNotEmpty() or $products->isNotEmpty() or $users->isNotEmpty() or count($patterns) < 2) {
                    break;
                }
            }

            $teachers = $users->where('role_name', Role::$teacher);
            $organizations = $users->where('role_name', Role::$organization);

            $seoSettings = getSeoMetas('search');
            $pageTitle = !empty($seoSettings['title']) ? $seoSettings['title'] : trans('site.search_page_title');
            $pageDescription = !empty($seoSettings['description']) ? $seoSettings['description'] : trans('site.search_page_title');
            $pageRobot = getPageRobot('search');

            $data = [
                'pageTitle' => $pageTitle,
                'pageDescription' => $pageDescription,
                'pageRobot' => $pageRobot,
                'resultCount' => count($webinars) + count($teachers) + count($organizations),
                'webinars' => $webinars,
                'teachers' => $teachers,
                'organizations' => $organizations,
                'products' => $products,
            ];
        }

        return view($view, $data);
    }

    /**
     * Wrap the per-word conditions in one group: AND (all words) or OR (any word).
     */
    private function applyFuzzy($query, array $patterns, bool $matchAll, callable $condition)
    {
        return $query->where(function ($query) use ($patterns, $matchAll, $condition) {
            foreach ($patterns as $pattern) {
                $condition($query, $pattern, $matchAll ? 'and' : 'or');
            }
        });
    }

    /**
     * Turn the search text into tolerant LIKE patterns, one per word:
     * - words are matched independently and in any order
     * - Arabic letters that are often typed interchangeably (أ إ آ ا / ة ه / ى ي)
     *   become a single-character wildcard, so "اداره" finds "إدارة"
     * - the Arabic definite article "ال" is ignored, so "التسويق" finds "تسويق"
     */
    private function fuzzyPatterns(string $search): array
    {
        $search = mb_substr($search, 0, 100);
        // Remove tashkeel/tatweel, then escape LIKE wildcards typed by the user.
        $search = preg_replace('/[\x{064B}-\x{0652}\x{0640}]/u', '', $search);
        $search = str_replace(['\\', '%', '_'], ['\\\\', '\%', '\_'], $search);

        $words = preg_split('/\s+/u', $search, -1, PREG_SPLIT_NO_EMPTY);

        $patterns = [];
        foreach ($words as $word) {
            if (mb_strlen($word) > 4 and mb_substr($word, 0, 2) === 'ال') {
                $word = mb_substr($word, 2);
            }

            if (mb_strlen($word) < 2) {
                continue;
            }

            $word = preg_replace('/[أإآاةهىي]/u', '_', $word);
            $patterns[] = '%' . $word . '%';
        }

        if (empty($patterns)) {
            $patterns[] = '%' . $search . '%';
        }

        return array_values(array_unique(array_slice($patterns, 0, 6)));
    }
}
