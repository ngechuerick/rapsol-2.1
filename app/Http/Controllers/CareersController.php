<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Throwable;

class CareersController extends Controller
{
    /**
     * All open positions, keyed by slug. The slug is the URL.
     *
     * Add or remove a role here. Each one needs: num, dept, tag, title, type,
     * mode, about, responsibilities and requirements. 'salary' is optional
     * and shows as "Competitive" when left out.
     */
    private function allJobs(): array
    {
        $jobs = [
            [
                'slug'   => 'senior-fullstack-engineer',
                'num'    => '01',
                'dept'   => 'Engineering',
                'tag'    => 'Technology',
                'title'  => 'Senior Full-Stack Engineer',
                'type'   => 'Full-time',
                'mode'   => 'On-site',
                'about'  => 'You will design, build and ship web platforms and business systems for our clients, owning features from the database through to the interface.',
                'responsibilities' => [
                    'Design and build web applications, APIs and integrations end to end',
                    'Turn client requirements into clear technical plans and estimates',
                    'Review code, mentor other engineers and raise the quality of what we ship',
                    'Own deployments, monitoring and production support for the systems you build',
                ],
                'requirements' => [
                    'Strong proficiency in at least one backend language (PHP/Laravel, Python, Node.js) and a modern frontend framework (React, Vue)',
                    'Solid experience with relational databases and API design',
                    'A track record of taking products from idea to production',
                    'Clear written and spoken communication with clients and colleagues',
                ],
            ],
            [
                'slug'   => 'ai-ml-engineer',
                'num'    => '02',
                'dept'   => 'Engineering',
                'tag'    => 'Technology',
                'title'  => 'AI / ML Engineer',
                'type'   => 'Full-time',
                'mode'   => 'Hybrid',
                'about'  => 'You will build data and AI features that solve real problems for our clients, from analytics pipelines to models running in production.',
                'responsibilities' => [
                    'Build, evaluate and deploy machine learning models and AI-powered features',
                    'Design data pipelines that keep models supplied with clean, reliable data',
                    'Work with clients to find where data and AI create measurable value',
                    'Document your approach so results can be explained and reproduced',
                ],
                'requirements' => [
                    'Strong Python skills and experience with common ML and data libraries',
                    'Practical experience taking a model from notebook to production',
                    'Good grounding in statistics, SQL and data modelling',
                    'The ability to explain technical results to non-technical people',
                ],
            ],
            [
                'slug'   => 'senior-uiux-designer',
                'num'    => '03',
                'dept'   => 'Product',
                'tag'    => 'Design',
                'title'  => 'Senior UI/UX Designer',
                'type'   => 'Full-time',
                'mode'   => 'Hybrid',
                'about'  => 'You will lead design on client products, from early research and flows through to polished, accessible interfaces our engineers can build.',
                'responsibilities' => [
                    'Run user research and turn findings into flows, wireframes and prototypes',
                    'Produce high-fidelity interface designs and maintain design systems',
                    'Work closely with engineers through build so the result matches the design',
                    'Present and explain design decisions to clients',
                ],
                'requirements' => [
                    'A portfolio of shipped web and mobile products',
                    'Fluency in Figma or an equivalent design tool',
                    'A good understanding of accessibility and responsive design',
                    'Experience working alongside developers in an iterative process',
                ],
            ],
            [
                'slug'   => 'mobile-developer',
                'num'    => '04',
                'dept'   => 'Engineering',
                'tag'    => 'Technology',
                'title'  => 'Mobile Developer (React Native)',
                'type'   => 'Full-time',
                'mode'   => 'On-site',
                'about'  => 'You will build cross-platform mobile apps for iOS and Android, from first prototype to app store release and beyond.',
                'responsibilities' => [
                    'Build and maintain React Native apps for iOS and Android',
                    'Integrate apps with backend APIs and third-party services, including mobile payments',
                    'Manage releases to the App Store and Google Play',
                    'Profile and improve performance on low-end devices and slow networks',
                ],
                'requirements' => [
                    'Solid experience shipping React Native apps to both stores',
                    'Strong JavaScript or TypeScript skills',
                    'An understanding of offline-first patterns and mobile security basics',
                    'Care for detail in how an app looks, feels and performs',
                ],
            ],
            [
                'slug'   => 'business-strategy-consultant',
                'num'    => '05',
                'dept'   => 'Strategy',
                'tag'    => 'Consulting',
                'title'  => 'Business Strategy Consultant',
                'type'   => 'Full-time',
                'mode'   => 'On-site',
                'about'  => 'You will work directly with client leadership teams to diagnose problems, shape strategy and see recommendations through to delivery.',
                'responsibilities' => [
                    'Lead client workshops, interviews and analysis',
                    'Build clear, evidence-based recommendations and business cases',
                    'Support clients through implementation, not just the report',
                    'Help grow our consulting practice and client relationships',
                ],
                'requirements' => [
                    'Experience in consulting, strategy or a similar analytical role',
                    'Strong analytical, financial and presentation skills',
                    'Knowledge of the East African business environment',
                    'Confidence working with senior stakeholders',
                ],
            ],
            [
                'slug'   => 'financial-analyst',
                'num'    => '06',
                'dept'   => 'Finance',
                'tag'    => 'Finance',
                'title'  => 'Financial Analyst',
                'type'   => 'Full-time',
                'mode'   => 'On-site',
                'about'  => 'You will support our advisory work with financial modelling, analysis and reporting that clients can rely on to make decisions.',
                'responsibilities' => [
                    'Build and maintain financial models, forecasts and valuations',
                    'Analyse client financial data and present clear findings',
                    'Prepare reports and presentations for client and internal use',
                    'Keep up with market, regulatory and industry developments',
                ],
                'requirements' => [
                    'A degree in finance, accounting, economics or a related field',
                    'Advanced spreadsheet and financial modelling skills',
                    'Progress towards CPA, ACCA or CFA is an advantage',
                    'High attention to detail and accuracy',
                ],
            ],
            [
                'slug'   => 'digital-marketing-manager',
                'num'    => '07',
                'dept'   => 'Marketing',
                'tag'    => 'Growth',
                'title'  => 'Digital Marketing Manager',
                'type'   => 'Full-time',
                'mode'   => 'Hybrid',
                'about'  => 'You will own how Rapsoltech shows up online and help our clients grow through search, content and paid channels.',
                'responsibilities' => [
                    'Develop and execute Rapsoltech\'s content and digital marketing strategy',
                    'Plan and run SEO, social, email and paid campaigns',
                    'Measure results and report on what is and is not working',
                    'Support client engagements with marketing and SEO expertise',
                ],
                'requirements' => [
                    'Proven experience running digital marketing campaigns',
                    'Strong working knowledge of SEO and analytics tools',
                    'Excellent writing and editing skills',
                    'A data-driven, test-and-learn approach',
                ],
            ],
            [
                'slug'   => 'project-manager',
                'num'    => '08',
                'dept'   => 'Operations',
                'tag'    => 'Operations',
                'title'  => 'Project Manager',
                'type'   => 'Full-time',
                'mode'   => 'On-site',
                'about'  => 'You will keep client projects on scope, on time and on budget, and be the person clients trust to tell them where things stand.',
                'responsibilities' => [
                    'Plan, schedule and track projects from kickoff to handover',
                    'Manage scope, risks, budgets and client communication',
                    'Coordinate engineers, designers and consultants across engagements',
                    'Contribute to improving our internal project delivery processes and templates',
                ],
                'requirements' => [
                    'Experience managing technology or consulting projects',
                    'Working knowledge of agile and traditional delivery methods',
                    'Strong organisation and stakeholder management skills',
                    'A PMP, PRINCE2 or similar certification is an advantage',
                ],
            ],
        ];

        return collect($jobs)
            ->map(fn (array $job) => $job + ['description' => $this->describe($job)])
            ->keyBy('slug')
            ->all();
    }

    /**
     * Build the HTML body of a job page from its plain-text parts. The parts
     * are written in this file, but they are escaped anyway so a stray "<"
     * or "&" in a bullet cannot break the page.
     */
    private function describe(array $job): string
    {
        $list = fn (array $items) => '<ul>' . collect($items)
            ->map(fn (string $item) => '<li>' . e($item) . '</li>')
            ->implode('') . '</ul>';

        return '<h2>About the role</h2><p>' . e($job['about']) . '</p>'
            . '<h2>What you will do</h2>' . $list($job['responsibilities'])
            . '<h2>What we are looking for</h2>' . $list($job['requirements']);
    }

    /**
     * Careers listing page.
     */
    public function index()
    {
        $jobs = $this->allJobs();

        return view('careers', compact('jobs'));
    }

    /**
     * Individual job detail page.
     */
    public function show(string $slug)
    {
        $job = $this->allJobs()[$slug] ?? null;

        abort_if(!$job, 404);

        return view('career-detail', compact('job'));
    }

    /**
     * Validate an application, store the CV privately and email it, with
     * the CV attached, to the site inbox.
     */
    public function apply(Request $request, string $slug)
    {
        $job = $this->allJobs()[$slug] ?? null;

        abort_if(!$job, 404);

        $validated = $request->validate([
            'name'      => ['required', 'string', 'min:2', 'max:100'],
            'email'     => ['required', 'email', 'max:150'],
            'phone'     => ['nullable', 'string', 'max:30'],
            'linkedin'  => ['nullable', 'url', 'max:200'],
            'portfolio' => ['nullable', 'url', 'max:200'],
            'cv'        => ['required', 'file', 'mimes:pdf,doc,docx', 'max:5120'],
            'cover'     => ['required', 'string', 'min:50', 'max:3000'],
            'role'      => ['required', 'string'],
        ], [
            'name.required'  => 'Please enter your full name.',
            'email.required' => 'Please enter your email address.',
            'cv.required'    => 'Please attach your CV.',
            'cv.mimes'       => 'CV must be a PDF, DOC, or DOCX file.',
            'cv.max'         => 'CV must be under 5MB.',
            'cover.required' => 'Please tell us why you want to join.',
            'cover.min'      => 'Please write at least 50 characters.',
        ]);

        // Store CV in private storage
        $cv     = $request->file('cv');
        $cvPath = $cv->store('applications/' . $slug . '/' . date('Y-m'), 'local');

        // Every value the applicant typed is escaped before it goes into the
        // HTML body of the notification.
        $rows = [
            'Role'      => $job['title'],
            'Name'      => $validated['name'],
            'Email'     => $validated['email'],
            'Phone'     => $validated['phone'] ?? 'Not provided',
            'LinkedIn'  => $validated['linkedin'] ?? 'Not provided',
            'Portfolio' => $validated['portfolio'] ?? 'Not provided',
        ];

        $html = '<h2>New Job Application</h2>';
        foreach ($rows as $label => $value) {
            $html .= '<p><strong>' . $label . ':</strong> ' . e($value) . '</p>';
        }
        $html .= '<hr><p><strong>Cover note:</strong></p><p>' . nl2br(e($validated['cover'])) . '</p>';
        $html .= '<hr><p><strong>CV:</strong> attached (also stored on the server at ' . e($cvPath) . ')</p>';

        try {
            Mail::html($html, function ($message) use ($validated, $job, $cvPath, $cv) {
                $message
                    ->to(config('mail.contact_address'))
                    ->replyTo($validated['email'], $validated['name'])
                    ->subject("New Application: {$job['title']} | {$validated['name']}")
                    ->attach(Storage::disk('local')->path($cvPath), [
                        'as'   => 'CV - ' . Str::slug($validated['name']) . '.' . $cv->getClientOriginalExtension(),
                        'mime' => $cv->getMimeType(),
                    ]);
            });
        } catch (Throwable $e) {
            Log::error('Job application could not be emailed', [
                'error' => $e->getMessage(),
                'from'  => $validated['email'],
                'cv'    => $cvPath,
            ]);

            return redirect()
                ->to(route('careers.show', $slug) . '#apply')
                ->withInput()
                ->withErrors(['mail' => 'Sorry, we could not submit your application just now. Please try again shortly.']);
        }

        return redirect()
            ->to(route('careers.show', $slug) . '#apply')
            ->with('applied', true);
    }
}
