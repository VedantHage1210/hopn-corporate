<?php
namespace App\Http\Controllers\Public;
use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Models\Program;
use App\Models\TeamMember;
use App\Models\Partner;
use App\Models\Job;

class PageController extends Controller
{
    public function about()
    {
        $page        = Page::where('slug', 'about')->first();
        $teamMembers = TeamMember::where('visible', true)
                                 ->orderBy('sort_order')
                                 ->get();
        $aboutPartners = Partner::where('visible', true)->orderBy('sort_order')->take(8)->get();
        $openJobs      = Job::where('is_active', true)->count();
        return view('public.pages.about', compact('page', 'teamMembers', 'aboutPartners', 'openJobs'));
    }

    /**
     * Dedicated Founder & Team page (brief item 13) — separate from the
     * About page's team strip, with the founder(s) featured first.
     */
    public function team()
    {
        $founders = TeamMember::where('visible', true)
                               ->where(function ($q) {
                                   $q->where('is_founder', true)->orWhere('is_cofounder', true);
                               })
                               ->orderByDesc('is_founder')
                               ->orderBy('sort_order')
                               ->get();

        $teamMembers = TeamMember::where('visible', true)
                                  ->where('is_founder', false)
                                  ->where('is_cofounder', false)
                                  ->orderBy('sort_order')
                                  ->get();

        return view('public.pages.team', compact('founders', 'teamMembers'));
    }

    /** "Collaborate with us": content comes from the CMS page (slug "collaborate"), plus the research collaboration form. */
    public function collaborate(string $lang)
    {
        $page = Page::where('slug', 'collaborate')->first();
        if ($page && !$page->is_published) {
            $page = null;
        }
        $programs = Program::where('is_published', true)->orderBy('id')->get();

        return view('public.collaborate', compact('page', 'programs', 'lang'));
    }

    /** "Project brief": intro + the project brief form. */
    public function projectBrief(string $lang)
    {
        return view('public.project-brief', compact('lang'));
    }

    public function show(string $lang, string $slug)
    {
        $page = Page::with('blocks')->where('slug', $slug)
                    ->published()
                    ->firstOrFail();

        return view('public.pages.show', compact('page', 'lang'));
    }

    /**
     * Signed preview link — same view as the public page, but bypasses
     * the published-only restriction. Only reachable via a valid,
     * time-limited signature (see the 'signed' middleware on this route),
     * so a draft is never guessable/public.
     */
    public function preview(string $lang, string $slug)
    {
        $page = Page::with('blocks')->where('slug', $slug)->firstOrFail();

        return view('public.pages.show', compact('page', 'lang'))
            ->with('isPreview', true);
    }
}