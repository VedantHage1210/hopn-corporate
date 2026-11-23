<?php
namespace App\Http\Controllers\Public;
use App\Http\Controllers\Controller;
use App\Http\Requests\PartnerInquiryFormRequest;
use App\Http\Requests\ProjectBriefFormRequest;
use App\Http\Requests\ResearchCollaborationFormRequest;
use App\Http\Requests\ServiceApplicationFormRequest;
use App\Models\FormOption;
use App\Models\Program;
use App\Http\Requests\RequestProposalFormRequest;
use App\Http\Requests\TrainingApplicationFormRequest;
use App\Services\LeadService;
use Illuminate\Http\Request;

class LeadController extends Controller
{
    public function __construct(private LeadService $leadService) {}

    public function proposal(RequestProposalFormRequest $request, string $lang)
    {
        $this->leadService->store($request->validated(), 'proposal', $request);
        if ($request->expectsJson()) {
            return response()->json(['message' => 'Thank you! We will be in touch shortly.']);
        }
        return back()->with('proposal_status', 'Thank you! We will be in touch shortly.');
    }

    /** Company service application (bottom of every service page, services overview, "Apply as a company"). */
    public function serviceApplication(ServiceApplicationFormRequest $request, string $lang)
    {
        $data  = $request->validated();
        $needs = empty($data['needs']) ? [] : FormOption::whereIn('id', $data['needs'])->orderBy('sort_order')->pluck('label_en')->all();

        $lines = [];
        if (!empty($data['service_context'])) { $lines[] = 'Service page: ' . $data['service_context']; }
        if (!empty($data['role']))            { $lines[] = 'Role: ' . $data['role']; }
        $lines[] = 'Needs: ' . ($needs ? implode(', ', $needs) : '-');
        $lines[] = '';
        $lines[] = 'Requirements:';
        $lines[] = $data['message'];
        if (!empty($data['brief_url'])) { $lines[] = ''; $lines[] = 'Brief / RFP link: ' . $data['brief_url']; }

        $this->leadService->store([
            'name'    => $data['name'],
            'email'   => $data['email'],
            'company' => $data['company'],
            'message' => implode("\n", $lines),
        ], 'service-application', $request);

        $message = match ($lang) {
            'de' => 'Vielen Dank! Ihre Unternehmensanfrage ist eingegangen. Wir antworten innerhalb von fünf Werktagen.',
            'ar' => 'شكرًا لك! تم استلام طلب شركتك. سنرد خلال خمسة أيام عمل.',
            default => 'Thank you! Your company application has been received. We reply within five working days.',
        };

        if ($request->expectsJson()) {
            return response()->json(['message' => $message]);
        }
        return redirect($this->previousPage('#service-form'))->with('service_application_status', $message);
    }

    /** Project brief page. */
    public function projectBrief(ProjectBriefFormRequest $request, string $lang)
    {
        $data  = $request->validated();
        $label = fn ($id) => $id ? FormOption::where('id', $id)->value('label_en') : null;

        $lines = [];
        if (!empty($data['role']))     { $lines[] = 'Role: ' . $data['role']; }
        if (!empty($data['industry'])) { $lines[] = 'Industry: ' . $data['industry']; }
        $lines[] = 'Company size: ' . ($label($data['company_size'] ?? null) ?: '-');
        $lines[] = 'Focus area: ' . ($label($data['focus_area']) ?: '-');
        $lines[] = 'Desired start: ' . ($label($data['desired_start']) ?: '-');
        $lines[] = 'Budget band: ' . ($label($data['budget_band']) ?: '-');
        $lines[] = '';
        $lines[] = 'Problem to solve:';
        $lines[] = $data['message'];
        if (!empty($data['brief_url'])) { $lines[] = ''; $lines[] = 'Brief / RFP link: ' . $data['brief_url']; }

        $this->leadService->store([
            'name'    => $data['name'],
            'email'   => $data['email'],
            'company' => $data['company'],
            'message' => implode("\n", $lines),
        ], 'project-brief', $request);

        $message = match ($lang) {
            'de' => 'Vielen Dank! Ihr Projektbriefing ist eingegangen. Wir senden eine Bestätigung und antworten innerhalb von fünf Werktagen.',
            'ar' => 'شكرًا لك! تم استلام ملخص مشروعك. سنرسل تأكيدًا ونرد خلال خمسة أيام عمل.',
            default => 'Thank you! Your project brief has been received. We email a confirmation and reply within five working days.',
        };

        if ($request->expectsJson()) {
            return response()->json(['message' => $message]);
        }
        return redirect($this->previousPage('#project-brief-form'))->with('project_brief_status', $message);
    }

    /** Research collaboration proposal ("Collaborate with us" page). */
    public function researchCollaboration(ResearchCollaborationFormRequest $request, string $lang)
    {
        $data  = $request->validated();
        $types = empty($data['collaboration']) ? [] : FormOption::whereIn('id', $data['collaboration'])->orderBy('sort_order')->pluck('label_en')->all();
        $progs = empty($data['programs']) ? [] : Program::whereIn('id', $data['programs'])->orderBy('id')->pluck('title_en')->all();

        $lines = [];
        if (!empty($data['role']))    { $lines[] = 'Role: ' . $data['role']; }
        if (!empty($data['country'])) { $lines[] = 'Country: ' . $data['country']; }
        if (!empty($data['website'])) { $lines[] = 'Website: ' . $data['website']; }
        $lines[] = 'Collaboration: ' . ($types ? implode(', ', $types) : '-');
        $lines[] = 'Lab programmes: ' . ($progs ? implode(', ', $progs) : '-');
        $lines[] = '';
        $lines[] = 'To explore together:';
        $lines[] = $data['message'];
        if (!empty($data['brief_url'])) { $lines[] = ''; $lines[] = 'Brief / RFP link: ' . $data['brief_url']; }

        $this->leadService->store([
            'name'    => $data['name'],
            'email'   => $data['email'],
            'company' => $data['company'],
            'message' => implode("\n", $lines),
        ], 'research-collaboration', $request);

        $message = match ($lang) {
            'de' => 'Vielen Dank! Ihr Forschungsvorschlag ist eingegangen. Wir melden uns in Kürze.',
            'ar' => 'شكرًا لك! تم استلام مقترحك البحثي. سنعاود الاتصال بك قريبًا.',
            default => 'Thank you! Your research proposal has been received. We will get back to you soon.',
        };

        if ($request->expectsJson()) {
            return response()->json(['message' => $message]);
        }
        return redirect($this->previousPage('#collab-form'))->with('research_collaboration_status', $message);
    }

    /** The page the form was sent from, scrolled back to the form. */
    private function previousPage(string $fragment): string
    {
        $previous = strtok((string) url()->previous(), '#');
        return ($previous ?: url('/')) . $fragment;
    }

    public function partnerInquiry(PartnerInquiryFormRequest $request, string $lang)
    {
        $this->leadService->store($request->validated(), 'partner-inquiry', $request);
        if ($request->expectsJson()) {
            return response()->json(['message' => 'Thank you for your partner inquiry!']);
        }
        return back()->with('status', 'Thank you for your partner inquiry!');
    }

  public function trainingApplication(TrainingApplicationFormRequest $request, string $lang)
    {
        $programName = $request->program_of_interest ?? 'Training Program';
        
        $data = $request->validated();
        
        $originalMessage = $request->message ?? '';
        $data['message'] = 'Program: ' . $programName . ($originalMessage ? "\n\n" . $originalMessage : '');
        
        $this->leadService->store($data, 'training-application: ' . $programName, $request);
        
        if ($request->expectsJson()) {
            return response()->json(['message' => 'Your training application has been received!']);
        }
        
        return back()->with('status', 'Your training application has been received!');
    }

public function eventRegistration(Request $request, string $lang)
{
    $request->validate([
        'first_name'   => 'required|string|max:255',
        'last_name'    => 'required|string|max:255',
        'email'        => 'required|email|max:255',
        'gdpr_consent' => 'required|accepted',
    ]);

    $eventTitle = $request->event_title ?? 'Event';
    $eventType  = $request->event_interest ?? 'event';

    $this->leadService->store([
        'name'    => $request->first_name . ' ' . $request->last_name,
        'email'   => $request->email,
        'company' => $request->company,
        'message' => 'Registered for: ' . $eventTitle . ' | Type: ' . $eventType . ($request->message ? "\n\nNote: " . $request->message : ''),
    ], 'event-registration: ' . $eventTitle, $request);

    return back()->with('event_success', '✅ Your registration for "' . $eventTitle . '" has been received! We will contact you soon.');
}

    public function startupApplication(Request $request, string $lang)
    {
        $request->validate([
            'founder_name'  => 'required|string|max:255',
            'email'         => 'required|email|max:255',
            'startup_name'  => 'required|string|max:255',
            'gdpr_consent'  => 'required|accepted',
        ]);

        $this->leadService->store([
            'name'          => $request->founder_name,
            'email'         => $request->email,
            'company'       => $request->startup_name,
            'industry'      => $request->industry,
            'stage'         => $request->stage,
            'message'       => $request->message,
            'gdpr_consent'  => true,
        ], 'startup-application', $request);

        return back()->with('startup_success', 'Thank you! Your startup application has been received.');
    }

    public function requestDeck(Request $request, string $lang)
    {
        $request->validate([
            'name'         => 'required|string|max:255',
            'email'        => 'required|email|max:255',
            'company'      => 'nullable|string|max:255',
            'gdpr_consent' => 'required|accepted',
            // Honeypot: real visitors never see or fill this field.
            'website'      => 'prohibited',
        ]);

        $this->leadService->store([
            'name'    => $request->name,
            'email'   => $request->email,
            'company' => $request->company,
            'message' => 'Requested the investor deck.' . ($request->message ? "\n\n" . $request->message : ''),
        ], 'investor-deck-request', $request);

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Thank you — the deck will be sent to you shortly.']);
        }

        return back()->with('status', 'Thank you — the deck will be sent to you shortly.');
    }

  public function bookCall(Request $request, string $lang)
{
    $request->validate([
        'first_name'   => 'required|string|max:255',
        'last_name'    => 'required|string|max:255',
        'email'        => 'required|email|max:255',
        'gdpr_consent' => 'required|accepted',
    ]);

    $this->leadService->store([
        'name'    => $request->first_name . ' ' . $request->last_name,
        'email'   => $request->email,
        'company' => $request->company,
        'message' => 'Topic: ' . ($request->topic ?? 'N/A') . ' | Time: ' . ($request->preferred_time ?? 'Flexible') . ($request->message ? "\n\n" . $request->message : ''),
    ], 'book-call', $request);

    return back()->with('book_call_success', 'Thank you! We will contact you shortly to confirm your call.');
}


    
}