<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PartnerLogo;

class PageController extends Controller
{
    public function about(){
        return view('AboutUs', [
            'title' => 'About us'
        ]);
    }

    public function Blog(){
        return view('Blog', [
            'title' => 'Our Blog'
        ]);
    }

    public function touch(){
        $partnerLogos = PartnerLogo::orderBy('id', 'asc')->get();

        return view('GetInTouch', [
            'title' => 'Get In Touch',
            'partnerLogos' => $partnerLogos,
        ]);
    }

    public function story(){
        return view('Story',[
            'title' => 'Story',
        ]);
    }

    public function home()
    {
        return view('welcome', [
            'title' => 'Naturae — Cold Press Juice',
            'scrollToOrder' => false,
        ]);
    }

    public function pesan()
    {
        return view('welcome', [
            'title' => 'Pesan Naturae Cold Press',
            'scrollToOrder' => true,
        ]);
    }
}
