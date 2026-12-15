<?php
declare(strict_types=1);

/**
 * ACHIEVO — CompetitionService
 *
 * NOTE (Frontend-First Stage):
 * Supplies complete curated preview data, search, and filtering logic so every
 * public page, button, filter, and detail view works end-to-end on the frontend.
 * Will be backed by MySQL & external API sync in later backend stages.
 */
class CompetitionService
{
    /**
     * All 10 official ACHIEVO competition categories.
     *
     * @return array<int, array<string, string>>
     */
    public static function getCategories(): array
    {
        return [
            [
                'index' => '01',
                'slug' => 'programming-hackathon',
                'name' => 'Programming & Hackathon',
                'icon' => 'code-2',
                'poster' => 'images/placeholders/poster-programming.svg',
                'description' => 'Competitive programming marathons, algorithmic olympiads, and rapid 24–48 hour software hackathons across Indonesia.',
            ],
            [
                'index' => '02',
                'slug' => 'cyber-security-ctf',
                'name' => 'Cyber Security & CTF',
                'icon' => 'shield',
                'poster' => 'images/placeholders/poster-cybersecurity.svg',
                'description' => 'Jeopardy and Attack-Defense Capture The Flag challenges testing cryptography, forensics, and network security.',
            ],
            [
                'index' => '03',
                'slug' => 'ui-ux-design',
                'name' => 'UI/UX Design',
                'icon' => 'layers',
                'poster' => 'images/placeholders/poster-uiux.svg',
                'description' => 'Human-centered product design, interactive prototyping, and digital accessibility challenges for modern interfaces.',
            ],
            [
                'index' => '04',
                'slug' => 'data-science',
                'name' => 'Data Science',
                'icon' => 'bar-chart-3',
                'poster' => 'images/placeholders/poster-datascience.svg',
                'description' => 'Predictive modeling, statistical analysis, and real-world dataset competitions for analytical problem solvers.',
            ],
            [
                'index' => '05',
                'slug' => 'artificial-intelligence',
                'name' => 'Artificial Intelligence',
                'icon' => 'cpu',
                'poster' => 'images/placeholders/poster-ai.svg',
                'description' => 'Machine learning, computer vision, NLP, and generative AI engineering competitions driving next-gen intelligence.',
            ],
            [
                'index' => '06',
                'slug' => 'robotics-iot',
                'name' => 'Robotics & IoT',
                'icon' => 'bot',
                'poster' => 'images/placeholders/poster-robotics.svg',
                'description' => 'Autonomous robotics, embedded firmware engineering, and smart connected Internet of Things hardware prototypes.',
            ],
            [
                'index' => '07',
                'slug' => 'game-development',
                'name' => 'Game Development',
                'icon' => 'gamepad-2',
                'poster' => 'images/placeholders/poster-gamedev.svg',
                'description' => 'National game jams, interactive storytelling, and indie game engineering showcases from concept to playable build.',
            ],
            [
                'index' => '08',
                'slug' => 'business-startup',
                'name' => 'Business & Startup',
                'icon' => 'briefcase',
                'poster' => 'images/placeholders/poster-business.svg',
                'description' => 'Tech startup pitch competitions, digital business case challenges, and scalable venture strategy tournaments.',
            ],
            [
                'index' => '09',
                'slug' => 'scientific-writing',
                'name' => 'Scientific Writing',
                'icon' => 'file-text',
                'poster' => 'images/placeholders/poster-scientific.svg',
                'description' => 'National scientific papers (LKTI), technology research essays, and academic innovation manuscripts.',
            ],
            [
                'index' => '10',
                'slug' => 'technology-innovation',
                'name' => 'Technology Innovation',
                'icon' => 'sparkles',
                'poster' => 'images/placeholders/poster-innovation.svg',
                'description' => 'Multidisciplinary engineering breakthroughs, sustainable smart-city tech, and applied digital product showcases.',
            ],
        ];
    }

    /**
     * Curated frontend showcase items across all 10 categories with full detail metadata.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function getAllPreviewCompetitions(): array
    {
        static $cached = null;
        if ($cached !== null) {
            return $cached;
        }

        $raw = [
            // 01. Programming & Hackathon
            [
                'slug' => 'compfest-competitive-programming-2026',
                'title' => 'COMPFEST National Competitive Programming',
                'category_slug' => 'programming-hackathon',
                'category_name' => 'Programming & Hackathon',
                'organizer' => 'Fakultas Ilmu Komputer Universitas Indonesia',
                'deadline' => '2026-12-22',
                'days_left' => 8,
                'format' => 'Hybrid',
                'level' => 'University',
                'fee' => 'Paid',
                'fee_label' => 'Rp 100.000 / Team',
                'status' => 'Closing Soon',
                'prize' => 'Rp 45.000.000 Total Prize Pool + Trophy & Certificate',
                'location' => 'Online Preliminary & Fasilkom UI Depok (Final)',
                'team_size' => '3 Students / Team',
                'poster' => 'images/placeholders/poster-programming.svg',
                'source_url' => 'https://compfest.id',
                'registration_url' => 'https://compfest.id/competition/cp',
                'featured' => true,
            ],
            [
                'slug' => 'arkavidia-hackathon-itb-2026',
                'title' => 'ARKAVIDIA 48-Hour National Hackathon',
                'category_slug' => 'programming-hackathon',
                'category_name' => 'Programming & Hackathon',
                'organizer' => 'HMIF Institut Teknologi Bandung',
                'deadline' => '2027-01-08',
                'days_left' => 25,
                'format' => 'Hybrid',
                'level' => 'University',
                'fee' => 'Paid',
                'fee_label' => 'Rp 120.000 / Team',
                'status' => 'Open',
                'prize' => 'Rp 36.000.000 Total Prize + Mentorship Session',
                'location' => 'Online Sprint & ITB Ganesha Campus, Bandung',
                'team_size' => '2–4 Students / Team',
                'poster' => 'images/placeholders/poster-programming.svg',
                'source_url' => 'https://arkavidia.com',
                'registration_url' => 'https://arkavidia.com/competition/hackathon',
                'featured' => true,
            ],
            [
                'slug' => 'schematics-npc-its-2026',
                'title' => 'Schematics National Programming Contest (NPC)',
                'category_slug' => 'programming-hackathon',
                'category_name' => 'Programming & Hackathon',
                'organizer' => 'Teknik Informatika ITS Surabaya',
                'deadline' => '2027-01-14',
                'days_left' => 31,
                'format' => 'Online',
                'level' => 'High School & University',
                'fee' => 'Paid',
                'fee_label' => 'Rp 75.000 / Team',
                'status' => 'Open',
                'prize' => 'Rp 28.000.000 Total Prize + National E-Certificate',
                'location' => 'Fully Online via Official Judge Platform',
                'team_size' => '1–3 Students / Team',
                'poster' => 'images/placeholders/poster-programming.svg',
                'source_url' => 'https://schematics.its.ac.id',
                'registration_url' => 'https://schematics.its.ac.id/npc',
                'featured' => false,
            ],
            [
                'slug' => 'inc-binus-algorithmic-challenge',
                'title' => 'Indonesia National Contest (INC) Algorithmic Series',
                'category_slug' => 'programming-hackathon',
                'category_name' => 'Programming & Hackathon',
                'organizer' => 'BINUS University & ICPC Indonesia',
                'deadline' => '2027-01-24',
                'days_left' => 41,
                'format' => 'Online',
                'level' => 'University',
                'fee' => 'Free',
                'fee_label' => 'Free Registration',
                'status' => 'Open',
                'prize' => 'ICPC Regional Qualification Ticket + Rp 20.000.000',
                'location' => 'Online National Qualifier',
                'team_size' => '3 Students / Team',
                'poster' => 'images/placeholders/poster-programming.svg',
                'source_url' => 'https://competition.binus.ac.id/inc',
                'registration_url' => 'https://competition.binus.ac.id/inc/register',
                'featured' => false,
            ],
            [
                'slug' => 'find-it-ugm-hackathon',
                'title' => 'FIND IT! UGM Software Engineering Hackathon',
                'category_slug' => 'programming-hackathon',
                'category_name' => 'Programming & Hackathon',
                'organizer' => 'KMTETI Universitas Gadjah Mada',
                'deadline' => '2027-02-02',
                'days_left' => 50,
                'format' => 'Hybrid',
                'level' => 'University',
                'fee' => 'Paid',
                'fee_label' => 'Rp 90.000 / Team',
                'status' => 'Open',
                'prize' => 'Rp 30.000.000 Total Prize + Industry Showcase',
                'location' => 'Online & DTETI UGM Yogyakarta',
                'team_size' => '2–3 Students / Team',
                'poster' => 'images/placeholders/poster-programming.svg',
                'source_url' => 'https://find-it.id',
                'registration_url' => 'https://find-it.id/hackathon',
                'featured' => false,
            ],

            // 02. Cyber Security & CTF
            [
                'slug' => 'gemastik-cyber-security-ctf',
                'title' => 'GEMASTIK National Cyber Security & CTF Division',
                'category_slug' => 'cyber-security-ctf',
                'category_name' => 'Cyber Security & CTF',
                'organizer' => 'BPTI Kemendikbudristek RI',
                'deadline' => '2026-12-20',
                'days_left' => 6,
                'format' => 'Hybrid',
                'level' => 'University',
                'fee' => 'Free',
                'fee_label' => 'Free (University Delegation)',
                'status' => 'Closing Soon',
                'prize' => 'National Gold/Silver/Bronze Medals + Ministry Award',
                'location' => 'Online Qualifier & National Host University',
                'team_size' => '3 Students / Team',
                'poster' => 'images/placeholders/poster-cybersecurity.svg',
                'source_url' => 'https://pusatprestasinasional.kemdikbud.go.id',
                'registration_url' => 'https://gemastik.kemdikbud.go.id',
                'featured' => true,
            ],
            [
                'slug' => 'cyber-jawara-national-ctf',
                'title' => 'Cyber Jawara National Security Arena',
                'category_slug' => 'cyber-security-ctf',
                'category_name' => 'Cyber Security & CTF',
                'organizer' => 'ID-SIRTII / BSSN & CSIRT Indonesia',
                'deadline' => '2027-01-05',
                'days_left' => 22,
                'format' => 'Offline',
                'level' => 'High School & University',
                'fee' => 'Free',
                'fee_label' => 'Free Registration',
                'status' => 'Open',
                'prize' => 'Rp 50.000.000 + ASEAN Cyber SEA Game Qualification',
                'location' => 'Jakarta Convention Hall, DKI Jakarta',
                'team_size' => '3 Students / Team',
                'poster' => 'images/placeholders/poster-cybersecurity.svg',
                'source_url' => 'https://cyberjawara.id',
                'registration_url' => 'https://cyberjawara.id/register',
                'featured' => false,
            ],
            [
                'slug' => 'netcomp-ugm-capture-the-flag',
                'title' => 'NetComp UGM Capture The Flag Championship',
                'category_slug' => 'cyber-security-ctf',
                'category_name' => 'Cyber Security & CTF',
                'organizer' => 'Sekolah Vokasi Universitas Gadjah Mada',
                'deadline' => '2027-01-19',
                'days_left' => 36,
                'format' => 'Online',
                'level' => 'High School & University',
                'fee' => 'Paid',
                'fee_label' => 'Rp 65.000 / Team',
                'status' => 'Open',
                'prize' => 'Rp 18.000.000 Total Prize + Security Vouchers',
                'location' => 'Fully Online CTFd Infrastructure',
                'team_size' => '1–3 Students / Team',
                'poster' => 'images/placeholders/poster-cybersecurity.svg',
                'source_url' => 'https://netcomp.id',
                'registration_url' => 'https://netcomp.id/ctf',
                'featured' => false,
            ],
            [
                'slug' => 'ara-its-cyber-defense-ctf',
                'title' => 'ARA ITS Attack-Defense Security Challenge',
                'category_slug' => 'cyber-security-ctf',
                'category_name' => 'Cyber Security & CTF',
                'organizer' => 'Teknologi Informasi ITS Surabaya',
                'deadline' => '2027-01-29',
                'days_left' => 46,
                'format' => 'Hybrid',
                'level' => 'University',
                'fee' => 'Paid',
                'fee_label' => 'Rp 80.000 / Team',
                'status' => 'Open',
                'prize' => 'Rp 22.000.000 Total Prize + Trophy',
                'location' => 'Online Jeopardy & ITS Surabaya Final',
                'team_size' => '2–3 Students / Team',
                'poster' => 'images/placeholders/poster-cybersecurity.svg',
                'source_url' => 'https://ara-its.id',
                'registration_url' => 'https://ara-its.id/ctf',
                'featured' => false,
            ],

            // 03. UI/UX Design
            [
                'slug' => 'it-today-ipb-ux-design',
                'title' => 'IT Today IPB National UX Design Competition',
                'category_slug' => 'ui-ux-design',
                'category_name' => 'UI/UX Design',
                'organizer' => 'Ilmu Komputer IPB University',
                'deadline' => '2026-12-24',
                'days_left' => 10,
                'format' => 'Hybrid',
                'level' => 'University',
                'fee' => 'Paid',
                'fee_label' => 'Rp 85.000 / Team',
                'status' => 'Closing Soon',
                'prize' => 'Rp 25.000.000 Total Prize + Portfolio Review',
                'location' => 'Online Submission & IPB Dramaga, Bogor',
                'team_size' => '2–3 Students / Team',
                'poster' => 'images/placeholders/poster-uiux.svg',
                'source_url' => 'https://ittoday.id',
                'registration_url' => 'https://ittoday.id/ux-today',
                'featured' => true,
            ],
            [
                'slug' => 'hology-ub-ui-ux-challenge',
                'title' => 'HOLOGY FILKOM UB Interface Design Challenge',
                'category_slug' => 'ui-ux-design',
                'category_name' => 'UI/UX Design',
                'organizer' => 'FILKOM Universitas Brawijaya',
                'deadline' => '2027-01-11',
                'days_left' => 28,
                'format' => 'Online',
                'level' => 'High School & University',
                'fee' => 'Paid',
                'fee_label' => 'Rp 70.000 / Team',
                'status' => 'Open',
                'prize' => 'Rp 16.000.000 Total Prize + Design Kit',
                'location' => 'Fully Online Presentation & Pitch',
                'team_size' => '1–3 Students / Team',
                'poster' => 'images/placeholders/poster-uiux.svg',
                'source_url' => 'https://hology.ub.ac.id',
                'registration_url' => 'https://hology.ub.ac.id/uiux',
                'featured' => false,
            ],
            [
                'slug' => 'techcomfest-polines-uiux',
                'title' => 'Techcomfest National UI/UX Product Sprint',
                'category_slug' => 'ui-ux-design',
                'category_name' => 'UI/UX Design',
                'organizer' => 'UKM PCC Politeknik Negeri Semarang',
                'deadline' => '2027-01-21',
                'days_left' => 38,
                'format' => 'Online',
                'level' => 'High School & University',
                'fee' => 'Free',
                'fee_label' => 'Free Registration',
                'status' => 'Open',
                'prize' => 'Rp 12.000.000 Total Prize + National Certificate',
                'location' => 'Online Design Sprint',
                'team_size' => '2–3 Students / Team',
                'poster' => 'images/placeholders/poster-uiux.svg',
                'source_url' => 'https://techcomfest.ukmpcc.org',
                'registration_url' => 'https://techcomfest.ukmpcc.org/register',
                'featured' => false,
            ],
            [
                'slug' => 'ifest-unpad-product-design',
                'title' => 'IFest UNPAD Human-Centered Design Jam',
                'category_slug' => 'ui-ux-design',
                'category_name' => 'UI/UX Design',
                'organizer' => 'HIMATIF Universitas Padjadjaran',
                'deadline' => '2027-02-04',
                'days_left' => 52,
                'format' => 'Hybrid',
                'level' => 'University',
                'fee' => 'Paid',
                'fee_label' => 'Rp 75.000 / Team',
                'status' => 'Open',
                'prize' => 'Rp 18.000.000 Total Prize + Trophy',
                'location' => 'Online & Universitas Padjadjaran Jatinangor',
                'team_size' => '2–3 Students / Team',
                'poster' => 'images/placeholders/poster-uiux.svg',
                'source_url' => 'https://ifest.unpad.ac.id',
                'registration_url' => 'https://ifest.unpad.ac.id/uiux',
                'featured' => false,
            ],

            // 04. Data Science
            [
                'slug' => 'satria-data-national-analytics',
                'title' => 'SATRIA DATA National Big Data Challenge',
                'category_slug' => 'data-science',
                'category_name' => 'Data Science',
                'organizer' => 'Puspresnas Kemendikbudristek',
                'deadline' => '2026-12-27',
                'days_left' => 13,
                'format' => 'Hybrid',
                'level' => 'University',
                'fee' => 'Free',
                'fee_label' => 'Free (University Official Track)',
                'status' => 'Closing Soon',
                'prize' => 'National Medals + Research Recognition Award',
                'location' => 'Online Modeling & National Final Venue',
                'team_size' => '3 Students / Team',
                'poster' => 'images/placeholders/poster-datascience.svg',
                'source_url' => 'https://pusatprestasinasional.kemdikbud.go.id',
                'registration_url' => 'https://satriadata.kemdikbud.go.id',
                'featured' => true,
            ],
            [
                'slug' => 'datathon-ristek-ui',
                'title' => 'RISTEK Datathon Predictive Modeling Cup',
                'category_slug' => 'data-science',
                'category_name' => 'Data Science',
                'organizer' => 'RISTEK Fakultas Ilmu Komputer UI',
                'deadline' => '2027-01-12',
                'days_left' => 29,
                'format' => 'Online',
                'level' => 'University',
                'fee' => 'Free',
                'fee_label' => 'Free Registration',
                'status' => 'Open',
                'prize' => 'Rp 30.000.000 Total Prize + Fast-Track Internship',
                'location' => 'Online Kaggle-Style Evaluation',
                'team_size' => '2–3 Students / Team',
                'poster' => 'images/placeholders/poster-datascience.svg',
                'source_url' => 'https://ristek.cs.ui.ac.id',
                'registration_url' => 'https://datathon.ristek.cs.ui.ac.id',
                'featured' => false,
            ],
            [
                'slug' => 'data-slayer-telkom-university',
                'title' => 'Data Slayer National Machine Learning & Analytics',
                'category_slug' => 'data-science',
                'category_name' => 'Data Science',
                'organizer' => 'Telkom University Purwokerto',
                'deadline' => '2027-01-23',
                'days_left' => 40,
                'format' => 'Online',
                'level' => 'High School & University',
                'fee' => 'Paid',
                'fee_label' => 'Rp 60.000 / Team',
                'status' => 'Open',
                'prize' => 'Rp 15.000.000 Total Prize + E-Certificate',
                'location' => 'Fully Online Competition',
                'team_size' => '1–3 Students / Team',
                'poster' => 'images/placeholders/poster-datascience.svg',
                'source_url' => 'https://dataslayer.telkomuniversity.ac.id',
                'registration_url' => 'https://dataslayer.telkomuniversity.ac.id/register',
                'featured' => false,
            ],
            [
                'slug' => 'gammafest-ipb-data-science',
                'title' => 'GAMMAFEST National Data Science Olympiad',
                'category_slug' => 'data-science',
                'category_name' => 'Data Science',
                'organizer' => 'Statistika & Sains Data IPB University',
                'deadline' => '2027-02-05',
                'days_left' => 53,
                'format' => 'Hybrid',
                'level' => 'University',
                'fee' => 'Paid',
                'fee_label' => 'Rp 95.000 / Team',
                'status' => 'Open',
                'prize' => 'Rp 24.000.000 Total Prize + Trophy',
                'location' => 'Online & IPB University Bogor',
                'team_size' => '2–3 Students / Team',
                'poster' => 'images/placeholders/poster-datascience.svg',
                'source_url' => 'https://gammafest.ipb.ac.id',
                'registration_url' => 'https://gammafest.ipb.ac.id/register',
                'featured' => false,
            ],

            // 05. Artificial Intelligence
            [
                'slug' => 'indo-ai-innovation-summit-challenge',
                'title' => 'Indonesia Generative AI Engineering Challenge',
                'category_slug' => 'artificial-intelligence',
                'category_name' => 'Artificial Intelligence',
                'organizer' => 'KORIKA & AI Center ITB',
                'deadline' => '2026-12-23',
                'days_left' => 9,
                'format' => 'Hybrid',
                'level' => 'University',
                'fee' => 'Free',
                'fee_label' => 'Free Registration',
                'status' => 'Closing Soon',
                'prize' => 'Rp 60.000.000 + Cloud GPU Compute Credits',
                'location' => 'Online Build Phase & Jakarta Summit Pitch',
                'team_size' => '2–4 Students / Team',
                'poster' => 'images/placeholders/poster-ai.svg',
                'source_url' => 'https://korika.id',
                'registration_url' => 'https://korika.id/ai-challenge',
                'featured' => true,
            ],
            [
                'slug' => 'joints-ugm-ai-vision-track',
                'title' => 'JOINTS UGM Applied AI & Computer Vision Track',
                'category_slug' => 'artificial-intelligence',
                'category_name' => 'Artificial Intelligence',
                'organizer' => 'HIMAKOM Universitas Gadjah Mada',
                'deadline' => '2027-01-15',
                'days_left' => 32,
                'format' => 'Online',
                'level' => 'University',
                'fee' => 'Paid',
                'fee_label' => 'Rp 85.000 / Team',
                'status' => 'Open',
                'prize' => 'Rp 22.000.000 Total Prize + Research Showcase',
                'location' => 'Fully Online Benchmark & Demo',
                'team_size' => '2–3 Students / Team',
                'poster' => 'images/placeholders/poster-ai.svg',
                'source_url' => 'https://joints.id',
                'registration_url' => 'https://joints.id/ai-track',
                'featured' => false,
            ],
            [
                'slug' => 'ai-youth-olympiad-indonesia',
                'title' => 'National High School AI Builders Olympiad',
                'category_slug' => 'artificial-intelligence',
                'category_name' => 'Artificial Intelligence',
                'organizer' => 'Indonesia AI Society',
                'deadline' => '2027-01-26',
                'days_left' => 43,
                'format' => 'Online',
                'level' => 'High School',
                'fee' => 'Free',
                'fee_label' => 'Free Registration',
                'status' => 'Open',
                'prize' => 'Rp 15.000.000 + IOAI National Training Camp',
                'location' => 'Fully Online Selection',
                'team_size' => '1–2 Students / Team',
                'poster' => 'images/placeholders/poster-ai.svg',
                'source_url' => 'https://iais.or.id',
                'registration_url' => 'https://iais.or.id/youth-olympiad',
                'featured' => false,
            ],
            [
                'slug' => 'compfest-ai-agent-track',
                'title' => 'Autonomous Agent & NLP Benchmark Challenge',
                'category_slug' => 'artificial-intelligence',
                'category_name' => 'Artificial Intelligence',
                'organizer' => 'Lab AI Universitas Indonesia',
                'deadline' => '2027-02-08',
                'days_left' => 56,
                'format' => 'Hybrid',
                'level' => 'University',
                'fee' => 'Paid',
                'fee_label' => 'Rp 90.000 / Team',
                'status' => 'Open',
                'prize' => 'Rp 32.000.000 + GPU Lab Grant',
                'location' => 'Online Evaluation & Depok Demo Day',
                'team_size' => '2–3 Students / Team',
                'poster' => 'images/placeholders/poster-ai.svg',
                'source_url' => 'https://cs.ui.ac.id',
                'registration_url' => 'https://cs.ui.ac.id/ai-benchmark',
                'featured' => false,
            ],

            // 06. Robotics & IoT
            [
                'slug' => 'kri-kontes-robot-indonesia',
                'title' => 'Kontes Robot Indonesia (KRI) Autonomous Division',
                'category_slug' => 'robotics-iot',
                'category_name' => 'Robotics & IoT',
                'organizer' => 'Balai Pengembangan Talenta Indonesia',
                'deadline' => '2027-01-03',
                'days_left' => 20,
                'format' => 'Offline',
                'level' => 'University',
                'fee' => 'Free',
                'fee_label' => 'Free (Campus Official Delegation)',
                'status' => 'Open',
                'prize' => 'National Robotics Trophy + International ABU Robocon Ticket',
                'location' => 'National Robotics Arena, Semarang',
                'team_size' => '3–6 Students / Team',
                'poster' => 'images/placeholders/poster-robotics.svg',
                'source_url' => 'https://kontesrobotindonesia.id',
                'registration_url' => 'https://kontesrobotindonesia.id/register',
                'featured' => false,
            ],
            [
                'slug' => 'elination-uny-iot-challenge',
                'title' => 'ELINATION Smart IoT & Embedded Hardware Cup',
                'category_slug' => 'robotics-iot',
                'category_name' => 'Robotics & IoT',
                'organizer' => 'Teknik Elektronika UNY',
                'deadline' => '2027-01-16',
                'days_left' => 33,
                'format' => 'Hybrid',
                'level' => 'High School & University',
                'fee' => 'Paid',
                'fee_label' => 'Rp 110.000 / Team',
                'status' => 'Open',
                'prize' => 'Rp 18.000.000 + Hardware Dev Kits',
                'location' => 'Online Proposal & UNY Yogyakarta Exhibition',
                'team_size' => '2–3 Students / Team',
                'poster' => 'images/placeholders/poster-robotics.svg',
                'source_url' => 'https://elination.uny.ac.id',
                'registration_url' => 'https://elination.uny.ac.id/iot',
                'featured' => false,
            ],
            [
                'slug' => 'baronas-its-line-follower',
                'title' => 'BARONAS National Robotics & Line Tracer Arena',
                'category_slug' => 'robotics-iot',
                'category_name' => 'Robotics & IoT',
                'organizer' => 'Teknik Elektro ITS Surabaya',
                'deadline' => '2027-01-28',
                'days_left' => 45,
                'format' => 'Offline',
                'level' => 'High School & University',
                'fee' => 'Paid',
                'fee_label' => 'Rp 150.000 / Team',
                'status' => 'Open',
                'prize' => 'Rp 25.000.000 Total Prize + ITS Trophy',
                'location' => 'Graha Sepuluh Nopember, ITS Surabaya',
                'team_size' => '2–3 Students / Team',
                'poster' => 'images/placeholders/poster-robotics.svg',
                'source_url' => 'https://evolution-its.com/baronas',
                'registration_url' => 'https://evolution-its.com/baronas/register',
                'featured' => false,
            ],
            [
                'slug' => 'technocorner-ugm-iot-dev',
                'title' => 'Technocorner UGM Industrial IoT Prototyping',
                'category_slug' => 'robotics-iot',
                'category_name' => 'Robotics & IoT',
                'organizer' => 'DTETI Universitas Gadjah Mada',
                'deadline' => '2027-02-06',
                'days_left' => 54,
                'format' => 'Hybrid',
                'level' => 'University',
                'fee' => 'Paid',
                'fee_label' => 'Rp 100.000 / Team',
                'status' => 'Open',
                'prize' => 'Rp 20.000.000 Total Prize + Certificate',
                'location' => 'Online Selection & UGM Yogyakarta Final',
                'team_size' => '2–3 Students / Team',
                'poster' => 'images/placeholders/poster-robotics.svg',
                'source_url' => 'https://technocorner.id',
                'registration_url' => 'https://technocorner.id/iot-dev',
                'featured' => false,
            ],

            // 07. Game Development
            [
                'slug' => 'gimjam-indonesia-national',
                'title' => 'GIMJAM Indonesia 72-Hour National Game Jam',
                'category_slug' => 'game-development',
                'category_name' => 'Game Development',
                'organizer' => 'Asosiasi Game Indonesia (AGI)',
                'deadline' => '2026-12-26',
                'days_left' => 12,
                'format' => 'Online',
                'level' => 'High School & University',
                'fee' => 'Free',
                'fee_label' => 'Free Registration',
                'status' => 'Closing Soon',
                'prize' => 'Rp 30.000.000 + Publisher Pitch Access',
                'location' => 'Fully Online via Itch.io & Discord',
                'team_size' => '1–4 Members / Team',
                'poster' => 'images/placeholders/poster-gamedev.svg',
                'source_url' => 'https://agi.or.id',
                'registration_url' => 'https://agi.or.id/gimjam',
                'featured' => false,
            ],
            [
                'slug' => 'gemastik-game-dev-track',
                'title' => 'GEMASTIK Interactive Game Engineering Division',
                'category_slug' => 'game-development',
                'category_name' => 'Game Development',
                'organizer' => 'BPTI Kemendikbudristek RI',
                'deadline' => '2027-01-13',
                'days_left' => 30,
                'format' => 'Hybrid',
                'level' => 'University',
                'fee' => 'Free',
                'fee_label' => 'Free (University Delegation)',
                'status' => 'Open',
                'prize' => 'National Medals + Official Showcase Booth',
                'location' => 'Online Evaluation & National Final Expo',
                'team_size' => '3 Students / Team',
                'poster' => 'images/placeholders/poster-gamedev.svg',
                'source_url' => 'https://gemastik.kemdikbud.go.id',
                'registration_url' => 'https://gemastik.kemdikbud.go.id/game-dev',
                'featured' => false,
            ],
            [
                'slug' => 'incube-itb-indie-showcase',
                'title' => 'GIM ITB Indie Game Design & Prototype Showcase',
                'category_slug' => 'game-development',
                'category_name' => 'Game Development',
                'organizer' => 'GIM Institut Teknologi Bandung',
                'deadline' => '2027-01-25',
                'days_left' => 42,
                'format' => 'Online',
                'level' => 'High School & University',
                'fee' => 'Paid',
                'fee_label' => 'Rp 50.000 / Team',
                'status' => 'Open',
                'prize' => 'Rp 14.000.000 + Indie Studio Mentorship',
                'location' => 'Fully Online Playtest & Judging',
                'team_size' => '2–4 Members / Team',
                'poster' => 'images/placeholders/poster-gamedev.svg',
                'source_url' => 'https://gimitb.com',
                'registration_url' => 'https://gimitb.com/showcase',
                'featured' => false,
            ],
            [
                'slug' => 'pens-game-tech-festival',
                'title' => 'PENS GameTech National Interactive Arena',
                'category_slug' => 'game-development',
                'category_name' => 'Game Development',
                'organizer' => 'Politeknik Elektronika Negeri Surabaya',
                'deadline' => '2027-02-09',
                'days_left' => 57,
                'format' => 'Hybrid',
                'level' => 'University',
                'fee' => 'Paid',
                'fee_label' => 'Rp 75.000 / Team',
                'status' => 'Open',
                'prize' => 'Rp 18.000.000 + Expo Booth',
                'location' => 'Online & PENS Campus Surabaya',
                'team_size' => '2–4 Students / Team',
                'poster' => 'images/placeholders/poster-gamedev.svg',
                'source_url' => 'https://pens.ac.id',
                'registration_url' => 'https://pens.ac.id/gametech',
                'featured' => false,
            ],

            // 08. Business & Startup
            [
                'slug' => 'ganesha-business-festival-itb',
                'title' => 'Ganesha Business Festival Tech Startup Pitch',
                'category_slug' => 'business-startup',
                'category_name' => 'Business & Startup',
                'organizer' => 'SBM Institut Teknologi Bandung',
                'deadline' => '2026-12-28',
                'days_left' => 14,
                'format' => 'Hybrid',
                'level' => 'University',
                'fee' => 'Paid',
                'fee_label' => 'Rp 125.000 / Team',
                'status' => 'Closing Soon',
                'prize' => 'Rp 40.000.000 + VC Pitching Session',
                'location' => 'Online Pitch Deck & SBM ITB Bandung',
                'team_size' => '2–3 Students / Team',
                'poster' => 'images/placeholders/poster-business.svg',
                'source_url' => 'https://ganeshabusinessfest.com',
                'registration_url' => 'https://ganeshabusinessfest.com/startup-pitch',
                'featured' => false,
            ],
            [
                'slug' => 'ideation-ui-venture-case',
                'title' => 'UI Digital Venture & Business IT Case Cup',
                'category_slug' => 'business-startup',
                'category_name' => 'Business & Startup',
                'organizer' => 'FEB & Fasilkom Universitas Indonesia',
                'deadline' => '2027-01-17',
                'days_left' => 34,
                'format' => 'Online',
                'level' => 'University',
                'fee' => 'Paid',
                'fee_label' => 'Rp 90.000 / Team',
                'status' => 'Open',
                'prize' => 'Rp 25.000.000 + Consulting Workshop',
                'location' => 'Fully Online Case Presentation',
                'team_size' => '3 Students / Team',
                'poster' => 'images/placeholders/poster-business.svg',
                'source_url' => 'https://feb.ui.ac.id',
                'registration_url' => 'https://feb.ui.ac.id/digital-venture-cup',
                'featured' => false,
            ],
            [
                'slug' => 'startup-sprint-unair',
                'title' => 'Airlangga Youth Digital Startup Sprint',
                'category_slug' => 'business-startup',
                'category_name' => 'Business & Startup',
                'organizer' => 'Universitas Airlangga Surabaya',
                'deadline' => '2027-01-30',
                'days_left' => 47,
                'format' => 'Hybrid',
                'level' => 'High School & University',
                'fee' => 'Free',
                'fee_label' => 'Free Registration',
                'status' => 'Open',
                'prize' => 'Rp 20.000.000 Seed Grant + Incubation',
                'location' => 'Online Bootcamp & UNAIR Surabaya',
                'team_size' => '2–4 Students / Team',
                'poster' => 'images/placeholders/poster-business.svg',
                'source_url' => 'https://unair.ac.id',
                'registration_url' => 'https://unair.ac.id/startup-sprint',
                'featured' => false,
            ],
            [
                'slug' => 'prasmul-tech-business-plan',
                'title' => 'Prasetiya Mulya National Tech Venture Plan',
                'category_slug' => 'business-startup',
                'category_name' => 'Business & Startup',
                'organizer' => 'Universitas Prasetiya Mulya',
                'deadline' => '2027-02-10',
                'days_left' => 58,
                'format' => 'Offline',
                'level' => 'High School & University',
                'fee' => 'Paid',
                'fee_label' => 'Rp 100.000 / Team',
                'status' => 'Open',
                'prize' => 'Rp 35.000.000 Total Prize + Founders Trophy',
                'location' => 'BSD Campus, Tangerang',
                'team_size' => '3 Students / Team',
                'poster' => 'images/placeholders/poster-business.svg',
                'source_url' => 'https://prasetiyamulya.ac.id',
                'registration_url' => 'https://prasetiyamulya.ac.id/tech-venture',
                'featured' => false,
            ],

            // 09. Scientific Writing
            [
                'slug' => 'lkti-nasional-pimnas-tech',
                'title' => 'LKTI Nasional Riset & Rekayasa Teknologi',
                'category_slug' => 'scientific-writing',
                'category_name' => 'Scientific Writing',
                'organizer' => 'Direktorat Belmawa & Universitas Diponegoro',
                'deadline' => '2027-01-04',
                'days_left' => 21,
                'format' => 'Hybrid',
                'level' => 'University',
                'fee' => 'Paid',
                'fee_label' => 'Rp 65.000 / Team',
                'status' => 'Open',
                'prize' => 'Rp 20.000.000 + SINTA Journal Publication Support',
                'location' => 'Online Full Paper & UNDIP Semarang',
                'team_size' => '2–3 Students / Team',
                'poster' => 'images/placeholders/poster-scientific.svg',
                'source_url' => 'https://undip.ac.id',
                'registration_url' => 'https://undip.ac.id/lkti-teknologi',
                'featured' => false,
            ],
            [
                'slug' => 'nyia-brin-scientific-paper',
                'title' => 'National Young Inventors Scientific Paper Track',
                'category_slug' => 'scientific-writing',
                'category_name' => 'Scientific Writing',
                'organizer' => 'BRIN — Badan Riset dan Inovasi Nasional',
                'deadline' => '2027-01-18',
                'days_left' => 35,
                'format' => 'Online',
                'level' => 'High School',
                'fee' => 'Free',
                'fee_label' => 'Free Registration',
                'status' => 'Open',
                'prize' => 'BRIN National Medals + International Science Fair Entry',
                'location' => 'Fully Online Manuscript & Defense',
                'team_size' => '1–2 Students / Team',
                'poster' => 'images/placeholders/poster-scientific.svg',
                'source_url' => 'https://brin.go.id',
                'registration_url' => 'https://kompetisi.brin.go.id',
                'featured' => false,
            ],
            [
                'slug' => 'its-science-essay-olympiad',
                'title' => 'ITS National Technology Essay & Paper Olympiad',
                'category_slug' => 'scientific-writing',
                'category_name' => 'Scientific Writing',
                'organizer' => 'UKM Penalaran ITS Surabaya',
                'deadline' => '2027-01-31',
                'days_left' => 48,
                'format' => 'Online',
                'level' => 'High School & University',
                'fee' => 'Paid',
                'fee_label' => 'Rp 45.000 / Paper',
                'status' => 'Open',
                'prize' => 'Rp 12.000.000 + Digital Proceedings ISBN',
                'location' => 'Fully Online Evaluation',
                'team_size' => '1–3 Students / Team',
                'poster' => 'images/placeholders/poster-scientific.svg',
                'source_url' => 'https://its.ac.id',
                'registration_url' => 'https://its.ac.id/penalaran-essay',
                'featured' => false,
            ],
            [
                'slug' => 'ugm-future-tech-manuscript',
                'title' => 'Gadjah Mada Scientific Innovation Manuscript',
                'category_slug' => 'scientific-writing',
                'category_name' => 'Scientific Writing',
                'organizer' => 'UKM Penelitian Universitas Gadjah Mada',
                'deadline' => '2027-02-11',
                'days_left' => 59,
                'format' => 'Hybrid',
                'level' => 'University',
                'fee' => 'Paid',
                'fee_label' => 'Rp 70.000 / Team',
                'status' => 'Open',
                'prize' => 'Rp 16.000.000 + Research Trophy',
                'location' => 'Online & UGM Yogyakarta Symposium',
                'team_size' => '2–3 Students / Team',
                'poster' => 'images/placeholders/poster-scientific.svg',
                'source_url' => 'https://ukmpenelitian.ugm.ac.id',
                'registration_url' => 'https://ukmpenelitian.ugm.ac.id/manuscript',
                'featured' => false,
            ],

            // 10. Technology Innovation
            [
                'slug' => 'innovillage-digital-social-tech',
                'title' => 'Innovillage National Sociopreneur Tech Innovation',
                'category_slug' => 'technology-innovation',
                'category_name' => 'Technology Innovation',
                'organizer' => 'Telkom Indonesia & Telkom University',
                'deadline' => '2026-12-25',
                'days_left' => 11,
                'format' => 'Hybrid',
                'level' => 'University',
                'fee' => 'Free',
                'fee_label' => 'Free Registration + Implementation Grant',
                'status' => 'Closing Soon',
                'prize' => 'Implementation Funding up to Rp 25.000.000 / Project',
                'location' => 'Online Pitch & Community Implementation Across Indonesia',
                'team_size' => '2–3 Students + 1 Lecturer',
                'poster' => 'images/placeholders/poster-innovation.svg',
                'source_url' => 'https://innovillage.id',
                'registration_url' => 'https://innovillage.id/register',
                'featured' => false,
            ],
            [
                'slug' => 'smart-city-expo-student-challenge',
                'title' => 'Indonesia Smart City Engineering Showcase',
                'category_slug' => 'technology-innovation',
                'category_name' => 'Technology Innovation',
                'organizer' => 'Institut Teknologi Sepuluh Nopember',
                'deadline' => '2027-01-19',
                'days_left' => 36,
                'format' => 'Offline',
                'level' => 'University',
                'fee' => 'Paid',
                'fee_label' => 'Rp 100.000 / Team',
                'status' => 'Open',
                'prize' => 'Rp 30.000.000 + Municipal Pilot Opportunity',
                'location' => 'Surabaya Convention Exhibition',
                'team_size' => '3 Students / Team',
                'poster' => 'images/placeholders/poster-innovation.svg',
                'source_url' => 'https://its.ac.id/smartcity',
                'registration_url' => 'https://its.ac.id/smartcity/apply',
                'featured' => false,
            ],
            [
                'slug' => 'greentech-highschool-innovation',
                'title' => 'Nusantara GreenTech Youth Innovation Award',
                'category_slug' => 'technology-innovation',
                'category_name' => 'Technology Innovation',
                'organizer' => 'Komunitas Inovator Muda Indonesia',
                'deadline' => '2027-02-01',
                'days_left' => 49,
                'format' => 'Online',
                'level' => 'High School',
                'fee' => 'Free',
                'fee_label' => 'Free Registration',
                'status' => 'Open',
                'prize' => 'Rp 15.000.000 + Sustainability Innovation Grant',
                'location' => 'Fully Online Prototype Demo',
                'team_size' => '2–3 Students / Team',
                'poster' => 'images/placeholders/poster-innovation.svg',
                'source_url' => 'https://inovatorindonesia.org',
                'registration_url' => 'https://inovatorindonesia.org/greentech',
                'featured' => false,
            ],
            [
                'slug' => 'ideafuse-national-tech-showcase',
                'title' => 'IdeaFuse National Applied Technology Product Cup',
                'category_slug' => 'technology-innovation',
                'category_name' => 'Technology Innovation',
                'organizer' => 'Mikroskil & National Tech Network',
                'deadline' => '2027-02-12',
                'days_left' => 60,
                'format' => 'Hybrid',
                'level' => 'High School & University',
                'fee' => 'Paid',
                'fee_label' => 'Rp 80.000 / Team',
                'status' => 'Open',
                'prize' => 'Rp 24.000.000 Total Prize + National Certificate',
                'location' => 'Online Demo & Medan Final Showcase',
                'team_size' => '2–3 Students / Team',
                'poster' => 'images/placeholders/poster-innovation.svg',
                'source_url' => 'https://ideafuse.mikroskil.ac.id',
                'registration_url' => 'https://ideafuse.mikroskil.ac.id/register',
                'featured' => false,
            ],
        ];

        // Attach rich default editorial description & eligibility requirements to every item
        $cached = array_map(static function (array $item): array {
            $item['description'] = sprintf(
                "%s is a national-scale %s competition organized by %s. Designed for %s students across Indonesia, this challenge tests technical depth, originality, and real-world execution through structured elimination rounds and expert jury evaluation.\n\nParticipants will tackle curated problem statements aligned with current industry and academic standards, showcase working solutions or research artifacts, and compete for national recognition and prizes.",
                $item['title'],
                strtolower($item['category_name']),
                $item['organizer'],
                strtolower($item['level'])
            );

            $item['eligibility'] = [
                'Active ' . $item['level'] . ' student enrolled in an Indonesian institution (valid Student ID / KTM / Kartu Pelajar required).',
                'Team composition: ' . $item['team_size'] . ' (members may be from the same institution unless cross-campus teams are permitted by the official guidebook).',
                'All submitted code, designs, prototypes, or papers must be original work created for this competition.',
                'Participants must complete official registration and document verification before ' . format_deadline($item['deadline']) . '.',
            ];

            return $item;
        }, $raw);

        return $cached;
    }

    /**
     * Find a single competition by slug.
     *
     * @return array<string, mixed>|null
     */
    public static function findBySlug(string $slug): ?array
    {
        foreach (self::getAllPreviewCompetitions() as $item) {
            if ($item['slug'] === $slug) {
                return $item;
            }
        }
        return null;
    }

    /**
     * Find a category by slug.
     *
     * @return array<string, string>|null
     */
    public static function getCategoryBySlug(string $slug): ?array
    {
        foreach (self::getCategories() as $cat) {
            if ($cat['slug'] === $slug) {
                return $cat;
            }
        }
        return null;
    }

    /**
     * Count competitions per category slug.
     *
     * @return array<string, int>
     */
    public static function getCategoryCounts(): array
    {
        $counts = [];
        foreach (self::getAllPreviewCompetitions() as $item) {
            $slug = $item['category_slug'];
            $counts[$slug] = ($counts[$slug] ?? 0) + 1;
        }
        return $counts;
    }

    /**
     * Featured competitions for the primary homepage showcase carousel.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function getFeatured(): array
    {
        return array_values(array_filter(
            self::getAllPreviewCompetitions(),
            static fn(array $item): bool => !empty($item['featured'])
        ));
    }

    /**
     * Competitions grouped by category slug.
     *
     * @return array<string, array<int, array<string, mixed>>>
     */
    public static function getGroupedByCategory(): array
    {
        $grouped = [];
        foreach (self::getAllPreviewCompetitions() as $item) {
            $grouped[$item['category_slug']][] = $item;
        }
        return $grouped;
    }

    /**
     * Nearest upcoming registration deadlines.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function getUpcomingDeadlines(int $limit = 6): array
    {
        $items = self::getAllPreviewCompetitions();
        usort($items, static fn(array $a, array $b): int => strcmp($a['deadline'], $b['deadline']));
        return array_slice($items, 0, $limit);
    }

    /**
     * Related competitions from the same category (excluding current).
     *
     * @return array<int, array<string, mixed>>
     */
    public static function getRelated(string $categorySlug, string $excludeSlug, int $limit = 4): array
    {
        $related = array_values(array_filter(
            self::getAllPreviewCompetitions(),
            static fn(array $item): bool => $item['category_slug'] === $categorySlug && $item['slug'] !== $excludeSlug
        ));

        return array_slice($related, 0, $limit);
    }

    /**
     * Search and filter competitions by keyword, category, level, format, fee, status, and sort order.
     *
     * @param array<string, string> $params
     * @return array<int, array<string, mixed>>
     */
    public static function filter(array $params): array
    {
        $q = strtolower(trim($params['q'] ?? ''));
        $category = trim($params['category'] ?? '');
        $level = trim($params['level'] ?? '');
        $format = trim($params['format'] ?? '');
        $fee = trim($params['fee'] ?? '');
        $status = trim($params['status'] ?? '');
        $sort = trim($params['sort'] ?? 'featured');

        $results = array_values(array_filter(
            self::getAllPreviewCompetitions(),
            static function (array $item) use ($q, $category, $level, $format, $fee, $status): bool {
                if ($q !== '') {
                    $haystack = strtolower(
                        $item['title'] . ' ' .
                        $item['organizer'] . ' ' .
                        $item['category_name'] . ' ' .
                        $item['location'] . ' ' .
                        $item['level']
                    );
                    if (!str_contains($haystack, $q)) {
                        return false;
                    }
                }

                if ($category !== '' && $item['category_slug'] !== $category) {
                    return false;
                }

                if ($level !== '') {
                    if ($level === 'High School' && !str_contains($item['level'], 'High School')) {
                        return false;
                    }
                    if ($level === 'University' && !str_contains($item['level'], 'University')) {
                        return false;
                    }
                }

                if ($format !== '' && strcasecmp($item['format'], $format) !== 0) {
                    return false;
                }

                if ($fee !== '' && strcasecmp($item['fee'], $fee) !== 0) {
                    return false;
                }

                if ($status !== '' && strcasecmp($item['status'], $status) !== 0) {
                    return false;
                }

                return true;
            }
        ));

        if ($sort === 'deadline') {
            usort($results, static fn(array $a, array $b): int => strcmp($a['deadline'], $b['deadline']));
        } elseif ($sort === 'az') {
            usort($results, static fn(array $a, array $b): int => strcmp($a['title'], $b['title']));
        } else {
            // Featured first, then nearest deadline
            usort($results, static function (array $a, array $b): int {
                $featDiff = (int) !empty($b['featured']) <=> (int) !empty($a['featured']);
                return $featDiff !== 0 ? $featDiff : strcmp($a['deadline'], $b['deadline']);
            });
        }

        return $results;
    }
}
