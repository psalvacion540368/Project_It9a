<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PageController extends Controller
{
    public function aboutUs()
    {
        return $this->renderPage('about-us');
    }

    public function faqs()
    {
        return $this->renderPage('faqs');
    }

    public function privacy()
    {
        return $this->renderPage('privacy');
    }

    public function termsOfUse()
    {
        return $this->renderPage('termsofuse');
    }

    private function renderPage($pagetype)
    {
        $pageData = DB::table('tblpages')
            ->where('type', $pagetype)
            ->select('type', 'detail', 'PageName')
            ->get();

        return view('page', compact('pageData'));
    }
}
