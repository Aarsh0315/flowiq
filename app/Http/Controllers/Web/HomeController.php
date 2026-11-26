<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\Content\LandingPageContentService;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function __construct(
        protected LandingPageContentService $contentService
    ) {}

    /**
     * Render the complete FlowIQ Technologies landing page (Sections 01 through 14).
     */
    public function index(): View
    {
        return view('pages.home', $this->contentService->getLandingPageData());
    }
}
