<?php

namespace Database\Seeders;

use App\Models\Professor;
use App\Models\Survey;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use RuntimeException;

class MockDataSeeder extends Seeder
{
    // Define the list of professors to be seeded.
    private const PROFESSORS = [
        ['name' => 'Prof. Agnes Recaña', 'email' => 'agnes@pupcurvey.test'],
        ['name' => 'Prof. Jed Malveda', 'email' => 'jed@pupcurvey.test'],
        ['name' => 'Prof. Joshua Leones', 'email' => 'joshua@pupcurvey.test'],
        ['name' => 'Prof. Reynan Baclle', 'email' => 'reynan@pupcurvey.test'],
        ['name' => 'Prof. Rannard San Gabriel', 'email' => 'rannard@pupcurvey.test'],
    ];

    // Titles of old sample surveys that need to be marked as demo data.
    private const LEGACY_SAMPLE_TITLES = [
        'PUP Calauan Campus Wi-Fi & Laboratory Facilities Feedback',
        'BSIT Capstone Project Readiness & Tech Stack Survey',
        'Student Council Intramurals 2026 T-Shirt Sizing',
    ];

    // Define the structure and content of sample surveys per program.
    private const SAMPLE_SURVEYS = [
        'BSIT' => [
            [
                'title' => 'BSIT Sample: Learning Routines and Digital Study Tools',
                'description' => 'Sample survey for interface preview only. This is not an official PUP study.',
                'sections' => [
                    [
                        'id' => 'study-routines',
                        'title' => 'Study routines',
                        'description' => 'Share general study habits without including personal or sensitive information.',
                        'questions' => [
                            [
                                'id' => 'study-schedule',
                                'type' => 'multiple_choice',
                                'label' => 'How often do you set a study schedule for your computing subjects?',
                                'required' => true,
                                'options' => ['Every week', 'Sometimes', 'Rarely', 'Never'],
                            ],
                            [
                                'id' => 'study-tools',
                                'type' => 'checkboxes',
                                'label' => 'Which tools do you use to organize coursework?',
                                'required' => false,
                                'options' => ['Calendar', 'Task list', 'Learning platform', 'Code repository', 'None'],
                            ],
                            [
                                'id' => 'study-confidence',
                                'type' => 'linear_scale',
                                'label' => 'How confident are you about keeping up with weekly coursework?',
                                'required' => true,
                                'min' => 1,
                                'max' => 5,
                                'min_label' => 'Not confident',
                                'max_label' => 'Very confident',
                            ],
                        ],
                    ],
                    [
                        'id' => 'study-support',
                        'title' => 'Learning support',
                        'description' => 'Identify resources that could make independent study easier.',
                        'questions' => [
                            [
                                'id' => 'support-priority',
                                'type' => 'dropdown',
                                'label' => 'Which resource would be most useful to you?',
                                'required' => true,
                                'options' => ['More guided examples', 'Peer study sessions', 'Recorded lessons', 'Practice exercises'],
                            ],
                            [
                                'id' => 'support-idea',
                                'type' => 'short_answer',
                                'label' => 'What is one practical improvement you would suggest?',
                                'required' => false,
                            ],
                        ],
                    ],
                ],
            ],
            [
                'title' => 'BSIT Sample: Computer Laboratory Access and Project Readiness',
                'description' => 'Demonstration content for the BSIT survey feed; responses are not collected as real research.',
                'sections' => [[
                    'id' => 'lab-access',
                    'title' => 'Laboratory access',
                    'description' => 'Think about general access to computers and study spaces.',
                    'questions' => [
                        [
                            'id' => 'lab-frequency',
                            'type' => 'multiple_choice',
                            'label' => 'How often do you use a campus computer laboratory for coursework?',
                            'required' => true,
                            'options' => ['Several times a week', 'About once a week', 'A few times a month', 'Never'],
                        ],
                        [
                            'id' => 'lab-activities',
                            'type' => 'checkboxes',
                            'label' => 'What do you usually work on in a laboratory?',
                            'required' => false,
                            'options' => ['Programming exercises', 'Group projects', 'Research', 'Online learning', 'Other coursework'],
                        ],
                        [
                            'id' => 'lab-priority',
                            'type' => 'dropdown',
                            'label' => 'Which improvement would help your project work most?',
                            'required' => true,
                            'options' => ['Reliable internet', 'Updated software', 'More available workstations', 'Longer access hours'],
                        ],
                    ],
                ]],
            ],
            [
                'title' => 'BSIT Sample: Use of AI Tools in Introductory Programming',
                'description' => 'A clearly marked sample about learning preferences, not an assessment of individual students.',
                'sections' => [[
                    'id' => 'ai-learning',
                    'title' => 'Learning preferences',
                    'description' => 'Answer about your general experience. Do not enter account names or private data.',
                    'questions' => [
                        [
                            'id' => 'ai-use',
                            'type' => 'multiple_choice',
                            'label' => 'How often do you use AI tools while studying programming?',
                            'required' => true,
                            'options' => ['Often', 'Sometimes', 'Once or twice', 'Never'],
                        ],
                        [
                            'id' => 'ai-tasks',
                            'type' => 'checkboxes',
                            'label' => 'For which learning tasks might you use such tools?',
                            'required' => false,
                            'options' => ['Explaining concepts', 'Reviewing errors', 'Generating practice questions', 'Planning code', 'I do not use them'],
                        ],
                        [
                            'id' => 'ai-guidance',
                            'type' => 'paragraph',
                            'label' => 'What guidance would help students use learning tools responsibly?',
                            'required' => false,
                        ],
                    ],
                ]],
            ],
        ],
        'BTLED' => [
            [
                'title' => 'BTLED Sample: Digital Teaching Resources in Coursework',
                'description' => 'Sample content for previewing a BTLED survey. It does not represent an official campus study.',
                'sections' => [[
                    'id' => 'teaching-resources',
                    'title' => 'Teaching resources',
                    'description' => 'Consider the digital materials you use when preparing learning activities.',
                    'questions' => [
                        [
                            'id' => 'resource-types',
                            'type' => 'checkboxes',
                            'label' => 'Which digital resources do you use for lesson preparation?',
                            'required' => false,
                            'options' => ['Presentation slides', 'Learning videos', 'Online quizzes', 'Digital worksheets', 'Interactive activities'],
                        ],
                        [
                            'id' => 'resource-frequency',
                            'type' => 'multiple_choice',
                            'label' => 'How often do you include a digital resource in a teaching activity?',
                            'required' => true,
                            'options' => ['Every activity', 'Most activities', 'Some activities', 'Not yet'],
                        ],
                        [
                            'id' => 'resource-confidence',
                            'type' => 'linear_scale',
                            'label' => 'How confident are you in choosing a resource for a lesson objective?',
                            'required' => true,
                            'min' => 1,
                            'max' => 5,
                            'min_label' => 'Not confident',
                            'max_label' => 'Very confident',
                        ],
                    ],
                ]],
            ],
            [
                'title' => 'BTLED Sample: Lesson-Planning Confidence and Microteaching',
                'description' => 'Demonstration survey for exploring lesson preparation and practice-teaching support.',
                'sections' => [
                    [
                        'id' => 'lesson-planning',
                        'title' => 'Lesson planning',
                        'description' => 'Reflect on the steps involved in planning a lesson.',
                        'questions' => [
                            [
                                'id' => 'planning-step',
                                'type' => 'dropdown',
                                'label' => 'Which part of lesson planning takes the most preparation?',
                                'required' => true,
                                'options' => ['Writing objectives', 'Choosing activities', 'Preparing materials', 'Planning assessment'],
                            ],
                            [
                                'id' => 'planning-confidence',
                                'type' => 'linear_scale',
                                'label' => 'How confident are you in aligning an activity with a learning objective?',
                                'required' => true,
                                'min' => 1,
                                'max' => 5,
                                'min_label' => 'Not confident',
                                'max_label' => 'Very confident',
                            ],
                        ],
                    ],
                    [
                        'id' => 'microteaching',
                        'title' => 'Practice-teaching support',
                        'description' => 'Choose the kind of preparation that would be most helpful.',
                        'questions' => [[
                            'id' => 'microteaching-support',
                            'type' => 'checkboxes',
                            'label' => 'Which support would help you prepare for microteaching?',
                            'required' => false,
                            'options' => ['Peer feedback', 'Sample lesson plans', 'Practice time', 'Classroom technology orientation'],
                        ]],
                    ],
                ],
            ],
            [
                'title' => 'BTLED Sample: Classroom Technology in Teaching Demonstrations',
                'description' => 'Sample UI content about classroom technology preferences; no actual respondents are included.',
                'sections' => [[
                    'id' => 'classroom-technology',
                    'title' => 'Technology choices',
                    'description' => 'Think about technology that supports, rather than distracts from, a lesson.',
                    'questions' => [
                        [
                            'id' => 'technology-choice',
                            'type' => 'multiple_choice',
                            'label' => 'Which classroom resource would you choose first for a short lesson?',
                            'required' => true,
                            'options' => ['Projector and slides', 'Printed visual aids', 'Interactive quiz', 'Demonstration video'],
                        ],
                        [
                            'id' => 'technology-purpose',
                            'type' => 'checkboxes',
                            'label' => 'What should guide the choice of a classroom technology?',
                            'required' => true,
                            'options' => ['Learning objective', 'Accessibility', 'Available equipment', 'Student participation'],
                        ],
                        [
                            'id' => 'technology-feedback',
                            'type' => 'paragraph',
                            'label' => 'What would make classroom technology easier to use during a lesson?',
                            'required' => false,
                        ],
                    ],
                ]],
            ],
        ],
        'BSENT' => [
            [
                'title' => 'BSENT Sample: Interest in Campus-Based Microenterprises',
                'description' => 'Sample survey for demonstrating entrepreneurship-focused content and the student feed.',
                'sections' => [[
                    'id' => 'microenterprise-interest',
                    'title' => 'Business ideas',
                    'description' => 'Share general preferences; this sample is not a request for financial information.',
                    'questions' => [
                        [
                            'id' => 'business-interest',
                            'type' => 'multiple_choice',
                            'label' => 'How interested are you in planning a small campus-based business?',
                            'required' => true,
                            'options' => ['Very interested', 'Somewhat interested', 'Not sure', 'Not interested'],
                        ],
                        [
                            'id' => 'business-categories',
                            'type' => 'checkboxes',
                            'label' => 'Which product or service areas would you like to explore?',
                            'required' => false,
                            'options' => ['Food products', 'School supplies', 'Digital services', 'Creative products', 'Other'],
                        ],
                        [
                            'id' => 'business-support',
                            'type' => 'dropdown',
                            'label' => 'Which planning resource would be most useful?',
                            'required' => true,
                            'options' => ['Customer research', 'Cost planning', 'Marketing basics', 'Business model examples'],
                        ],
                    ],
                ]],
            ],
            [
                'title' => 'BSENT Sample: Digital Tools for Student Business Planning',
                'description' => 'Demonstration content about common planning tools; it is not an official research request.',
                'sections' => [
                    [
                        'id' => 'planning-tools',
                        'title' => 'Planning tools',
                        'description' => 'Consider tools that help organize a small business idea.',
                        'questions' => [
                            [
                                'id' => 'planning-method',
                                'type' => 'multiple_choice',
                                'label' => 'How would you prefer to organize an early business plan?',
                                'required' => true,
                                'options' => ['Spreadsheet', 'Planning template', 'Project board', 'Notebook'],
                            ],
                            [
                                'id' => 'planning-features',
                                'type' => 'checkboxes',
                                'label' => 'Which feature would help you most?',
                                'required' => false,
                                'options' => ['Cost tracking', 'Task reminders', 'Customer notes', 'Simple charts'],
                            ],
                        ],
                    ],
                    [
                        'id' => 'planning-reflection',
                        'title' => 'Planning support',
                        'description' => 'Consider which information helps turn an idea into a practical plan.',
                        'questions' => [[
                            'id' => 'planning-question',
                            'type' => 'short_answer',
                            'label' => 'What is one question you would research before launching a student business?',
                            'required' => false,
                        ]],
                    ],
                ],
            ],
            [
                'title' => 'BSENT Sample: Sustainable Packaging Preferences',
                'description' => 'Sample interface content about product packaging choices, with no real survey responses.',
                'sections' => [[
                    'id' => 'packaging-preferences',
                    'title' => 'Product packaging',
                    'description' => 'Choose the qualities you value in packaging for a student-made product.',
                    'questions' => [
                        [
                            'id' => 'packaging-priority',
                            'type' => 'multiple_choice',
                            'label' => 'Which packaging quality matters most to you?',
                            'required' => true,
                            'options' => ['Easy to recycle', 'Reusable', 'Keeps the product protected', 'Low cost'],
                        ],
                        [
                            'id' => 'packaging-materials',
                            'type' => 'checkboxes',
                            'label' => 'Which packaging materials would you consider?',
                            'required' => false,
                            'options' => ['Paper', 'Reusable container', 'Recycled material', 'Minimal packaging'],
                        ],
                        [
                            'id' => 'packaging-tradeoff',
                            'type' => 'linear_scale',
                            'label' => 'How willing are you to choose a product with less packaging?',
                            'required' => true,
                            'min' => 1,
                            'max' => 5,
                            'min_label' => 'Not willing',
                            'max_label' => 'Very willing',
                        ],
                    ],
                ]],
            ],
        ],
    ];

    public function run(): void
    {
        // Restrict this seeder to local and testing environments.
        if (! app()->environment(['local', 'testing'])) {
            throw new RuntimeException('MockDataSeeder is restricted to local and testing environments.');
        }

        // Mark legacy survey titles as demo data for backward compatibility.
        Survey::query()
            ->whereIn('title', self::LEGACY_SAMPLE_TITLES)
            ->update(['is_demo' => true]);

        // Execute the seeding methods in order.
        $this->seedProfessorAccounts();
        $this->seedStudentAccounts();
        $this->seedSampleSurveys();
    }

    private function seedProfessorAccounts(): void
    {
        // Create a user and professor record for each defined professor.
        foreach (self::PROFESSORS as $attributes) {
            $user = $this->firstOrCreateDemoUser([
                'name' => $attributes['name'],
                'email' => $attributes['email'],
                'student_id' => null,
                'program' => null,
                'year_level' => null,
                'role' => 'professor',
                'status' => 'active',
                'wallet_balance' => 0,
            ], showCredentials: true);

            $professor = Professor::query()
                ->where('name', $attributes['name'])
                ->first();
            $existingUserProfile = Professor::query()
                ->where('user_id', $user->id)
                ->first();

            if ($professor?->user_id && $professor->user_id !== $user->id) {
                $linkedUser = User::find($professor->user_id);

                if (! $linkedUser?->is_demo || $linkedUser->role !== 'professor') {
                    throw new RuntimeException("The professor name {$attributes['name']} is assigned to a non-demo account.");
                }
            }

            // Reuse the seeded account's existing profile so reruns repair old mismatched links.
            $professor ??= $existingUserProfile;

            if (! $professor) {
                $professor = new Professor(['name' => $attributes['name']]);
            }

            if ($existingUserProfile && $existingUserProfile->isNot($professor)) {
                $existingUserProfile->user_id = null;
                $existingUserProfile->save();
            }

            // Keep the canonical demo profile linked and active without deleting ledger history.
            $professor->forceFill([
                'name' => $attributes['name'],
                'user_id' => $user->id,
                'is_active' => true,
            ])->save();
        }
    }

    private function seedStudentAccounts(): void
    {
        // Create sample student accounts for each program.
        foreach (
            [
                ['name' => 'Demo BSIT Student', 'email' => 'student.bsit@pupcurvey.test', 'student_id' => '2026-90001-CL-1', 'program' => 'BSIT', 'year_level' => 3],
                ['name' => 'Demo BTLED Student', 'email' => 'student.btled@pupcurvey.test', 'student_id' => '2026-90002-CL-1', 'program' => 'BTLED', 'year_level' => 2],
                ['name' => 'Demo BSENT Student', 'email' => 'student.bsent@pupcurvey.test', 'student_id' => '2026-90003-CL-1', 'program' => 'BSENT', 'year_level' => 2],
            ] as $attributes
        ) {
            $this->firstOrCreateDemoUser([
                ...$attributes,
                'role' => 'user',
                'status' => 'active',
                'wallet_balance' => 0,
            ], showCredentials: true);
        }

        // Create a research team account for each program to own the sample surveys.
        foreach (array_keys(self::SAMPLE_SURVEYS) as $program) {
            $this->firstOrCreateDemoUser([
                'name' => "{$program} Research Team",
                'email' => strtolower($program) . '.researcher@pupcurvey.test',
                'student_id' => null,
                'program' => $program,
                'year_level' => null,
                'role' => 'user',
                'status' => 'active',
                'wallet_balance' => 0,
            ]);
        }
    }

    private function seedSampleSurveys(): void
    {
        // Iterate through each program and its associated surveys.
        foreach (self::SAMPLE_SURVEYS as $program => $surveys) {
            $researcher = User::where('email', strtolower($program) . '.researcher@pupcurvey.test')->firstOrFail();

            foreach ($surveys as $survey) {
                // Create or update the sample survey with the defined schema.
                Survey::updateOrCreate(
                    [
                        'user_id' => $researcher->id,
                        'title' => $survey['title'],
                    ],
                    [
                        'description' => $survey['description'],
                        'target_programs' => [$program],
                        'target_year_levels' => ['ALL'],
                        'schema' => ['sections' => $survey['sections']],
                        'target_respondents' => 30,
                        'deadline_at' => null,
                        'is_closed' => false,
                        'shuffle_questions' => false,
                        'collect_respondent_info' => false,
                        'status' => 'approved',
                        'rejection_reason' => null,
                        'is_demo' => true,
                    ],
                );
            }
        }
    }

    private function firstOrCreateDemoUser(array $attributes, bool $showCredentials = false): User
    {
        // Generate a secure random password for the demo user.
        $password = Str::password(28, symbols: false);

        // Create the user if they do not already exist.
        $user = User::firstOrCreate(
            ['email' => $attributes['email']],
            [
                ...$attributes,
                'password' => $password,
                'is_demo' => true,
            ],
        );

        // Prevent overwriting existing non-demo accounts.
        if (! $user->is_demo || $user->role !== $attributes['role']) {
            throw new RuntimeException("The demo email {$attributes['email']} is already assigned to a non-demo or different-role account.");
        }

        // Print generated credentials to the console for newly created accounts.
        if ($user->wasRecentlyCreated && $showCredentials && $this->command && ! app()->runningUnitTests()) {
            $this->command->getOutput()->writeln([
                '<info>Demo sign-in account created</info>',
                'Email: ' . $attributes['email'],
                'Initial password: ' . $password,
                '',
            ]);
        }

        return $user;
    }
}
