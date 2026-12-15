<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Support\PolicyPageContent;

class PagesController extends Controller
{
    public function index($link)
    {
        $firstCharacter = substr($link, 0, 1);
        if ($firstCharacter !== '/') {
            $link = '/' . $link;
        }

        $page = Page::where('link', $link)
            ->where('status', 'publish')
            ->first();

        if (!empty($page)) {
            $isPolicyPage = PolicyPageContent::appliesTo($link);
            $data = [
                'pageTitle' => $page->title,
                'pageDescription' => $page->seo_description,
                'pageRobot' => $page->robot ? 'index, follow, all' : 'NOODP, nofollow, noindex',
                'page' => $page,
                'isPolicyPage' => $isPolicyPage,
                'pageContent' => $isPolicyPage
                    ? PolicyPageContent::format((string) $page->content, $link, (string) $page->title)
                    : $page->content,
            ];

            return view('web.default.pages.other_pages', $data);
        }

        abort(404);
    }
}
