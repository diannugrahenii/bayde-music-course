<?php

namespace App\Http\Controllers;

use App\Services\LandingService;

class LandingController extends Controller
{
    public function __construct(
        protected LandingService $landingService,
    ) {}

    public function index()
    {
        return view('siswa.landing', $this->landingService->ambilDataLanding());
    }

    public function tentang()
    {
        return view('siswa.tentang', $this->landingService->ambilDataTentang());
    }
}