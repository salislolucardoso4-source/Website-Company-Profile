<?php

namespace App\Http\Controllers;

use App\Services\ClientService;
use App\Services\PartnershipService;
use App\Services\PortfolioService;
use App\Services\ServiceCatalogService;
use App\Services\SlideService;
use App\Services\TeamMemberService;
use App\Services\TestimonialService;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function __construct(
        protected SlideService $slideService,
        protected ServiceCatalogService $serviceService,
        protected PortfolioService $portfolioService,
        protected ClientService $clientService,
        protected PartnershipService $partnerService,
        protected TestimonialService $testimonialService,
        protected TeamMemberService $teamMemberService
    ) {}

    public function index(Request $request)
    {
        $slides = $this->slideService->getActiveSlides();
        $featuredServices = $this->serviceService->getFeaturedServices(6);
        $coreServices = $this->serviceService->getActiveServices();
        $featuredPortfolios = $this->portfolioService->getFeaturedProjects(6);
        $clients = $this->clientService->getActiveClients();
        $partnerships = $this->partnerService->getActivePartnerships();
        $teamMembers = $this->teamMemberService->getPublishedTeamMembers();
        $testimonials = $this->testimonialService->getPublishedTestimonials();

        return view('front.home', compact(
            'slides',
            'featuredServices',
            'coreServices',
            'featuredPortfolios',
            'clients',
            'partnerships',
            'teamMembers',
            'testimonials'
        ));
    }

    public function about(Request $request)
    {
        $partnerships = $this->partnerService->getActivePartnerships();
        $teamMembers = $this->teamMemberService->getPublishedTeamMembers();

        return view('front.about', compact('partnerships', 'teamMembers'));
    }

    public function changeLocale(Request $request, string $locale)
    {
        if (in_array($locale, ['en', 'tet', 'pt', 'id'])) {
            session(['locale' => $locale]);
        }

        return redirect()->back();
    }
}
