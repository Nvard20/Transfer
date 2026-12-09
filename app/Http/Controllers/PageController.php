<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class PageController extends Controller
{
    public function home(): View
    {
        return $this->page('pages.home');
    }

    public function prices(): View
    {
        return $this->page('pages.prices');
    }

    public function about(): View
    {
        return $this->page('pages.about');
    }

    public function faq(): View
    {
        return $this->page('pages.faq');
    }

    public function contact(): View
    {
        return $this->page('pages.contact');
    }
}
