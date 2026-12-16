<?php

namespace Database\Seeders;

use App\Models\CoachingInstitute;
use App\Models\CoachingInstituteReview;
use Illuminate\Database\Seeder;

class CoachingInstituteSeeder extends Seeder
{
    public function run(): void
    {
        $sankalp = CoachingInstitute::updateOrCreate(
            ['slug' => 'sankalp-competitive-academy'],
            [
                'name' => 'Sankalp Competitive Academy',
                'is_verified' => true,
                'is_featured' => true,
                'status' => true,
                'rating' => 4.8,
                'review_count' => 312,
                'rating_breakdown' => ['5' => 78, '4' => 16, '3' => 4, '2' => 1, '1' => 1],
                'city' => 'Alwar',
                'state' => 'Rajasthan',
                'address' => 'Plot 14, Manu Marg, Near Nangli Circle',
                'landmark' => 'Opp. Company Garden',
                'pincode' => '301001',
                'map_area_label' => 'Manu Marg • 200m from Nangli Circle',
                'google_map_url' => 'https://www.google.com/maps/search/?api=1&query=Sankalp+Competitive+Academy+Manu+Marg+Alwar+Rajasthan',
                'established_year' => '2014',
                'phone' => '+91 98290 45120',
                'email' => 'admissions@sankalpalwar.edu.in',
                'website' => 'www.sankalpalwar.edu.in',
                'opening_hours' => 'Mon – Sat: 7:00 AM – 8:30 PM',
                'cover_image' => 'https://images.unsplash.com/photo-1524178232363-1fb2b075b655?q=80&w=1600&auto=format&fit=crop',
                'logo' => 'https://images.unsplash.com/photo-1532012197267-da84d127e765?q=80&w=800&auto=format&fit=crop',
                'tagline' => 'Leading coaching institute in Alwar for UPSC, RPSC RAS, SSC CGL, Banking, and NEET/JEE preparation—combining experienced subject mentors, bilingual study material, and dedicated 12-hour reading rooms.',
                'exam_tags' => ['UPSC & RPSC', 'SSC CGL & CHSL', 'Banking & Railway', 'NEET & JEE'],
                'quick_metrics' => [
                    ['icon' => 'school', 'label' => 'Courses Available', 'value' => '18+ Programs', 'color' => 'primary'],
                    ['icon' => 'currency_rupee', 'label' => 'Fees Starting From', 'value' => '₹14,500', 'color' => 'secondary'],
                    ['icon' => 'workspace_premium', 'label' => 'Experience', 'value' => '12+ Years', 'color' => 'accent'],
                    ['icon' => 'groups', 'label' => 'Students Enrolled', 'value' => '4,200+', 'color' => 'primary'],
                ],
                'about_heading' => 'About Sankalp Competitive Academy',
                'about_intro' => 'Founded in 2014 in the heart of Alwar, Sankalp Competitive Academy has guided over 4,200 aspirants across Rajasthan toward careers in civil services, central government departments, banking, and premier medical & engineering colleges.',
                'about_specialization' => 'Core Specialization: Dedicated wings for UPSC CSE & RPSC RAS (Prelims + Mains + Interview), SSC CGL/CHSL/GD, IBPS/SBI PO & Clerk, and NEET/JEE Foundation batches for Class 11–12 & droppers.',
                'about_cards' => [
                    [
                        'icon' => 'psychology',
                        'title' => 'Teaching Methodology',
                        'description' => 'Concept-first classroom lectures followed by daily 20-question practice sheets, weekly OMR/CBT mock tests, and 1-on-1 mentor feedback.',
                    ],
                    [
                        'icon' => 'verified_user',
                        'title' => 'Why Students Choose Us',
                        'description' => 'Small batch sizes (max 45 students), bilingual Hindi & English notes, and complimentary access to our air-conditioned reading library.',
                    ],
                ],
                'courses' => [
                    [
                        'category' => 'upsc',
                        'category_label' => 'UPSC / RPSC RAS',
                        'badge_text' => 'Seats Open',
                        'badge_variant' => 'success',
                        'title' => 'RPSC RAS & UPSC Integrated Foundation',
                        'duration' => '12 Months',
                        'mode' => 'Offline & Hybrid',
                        'fee_label' => '₹48,000',
                        'details' => 'Comprehensive coverage of Prelims, Mains GS papers, Rajasthan GK, CSAT, and Interview guidance with daily answer writing evaluation and bilingual printed notes.',
                    ],
                    [
                        'category' => 'ssc',
                        'category_label' => 'SSC CGL / CHSL',
                        'badge_text' => 'Starts 15 Dec',
                        'badge_variant' => 'success',
                        'title' => 'SSC CGL Tier I & II Target Batch',
                        'duration' => '8 Months',
                        'mode' => 'Offline Classroom',
                        'fee_label' => '₹18,500',
                        'details' => 'Targeted Quantitative Aptitude, Reasoning, English Comprehension, and General Awareness modules paired with 60+ full-length CBT mock tests.',
                    ],
                    [
                        'category' => 'ssc',
                        'category_label' => 'Banking & Railway',
                        'badge_text' => 'Morning & Evening',
                        'badge_variant' => 'success',
                        'title' => 'IBPS PO, SBI Clerk & RRB NTPC',
                        'duration' => '6 Months',
                        'mode' => 'Online & Offline',
                        'fee_label' => '₹14,500',
                        'details' => 'Speed math drills, data interpretation workshops, banking awareness capsules, and sectional timed speed tests in morning and evening shifts.',
                    ],
                    [
                        'category' => 'neet',
                        'category_label' => 'NEET / JEE',
                        'badge_text' => '8 Seats Left',
                        'badge_variant' => 'accent',
                        'title' => 'NEET UG & JEE Main Dropper Batch',
                        'duration' => '10 Months',
                        'mode' => 'Offline + Test Series',
                        'fee_label' => 'Enquire for Fees',
                        'details' => 'Intensive NCERT-first Physics, Chemistry, and Biology/Mathematics classroom instruction with weekly NTA-pattern OMR tests and daily doubt counters.',
                    ],
                ],
                'faculty' => [
                    [
                        'name' => 'Dr. Rajesh Sharma',
                        'role' => 'Quantitative Aptitude',
                        'experience' => '14+ Years',
                        'qualification' => 'Ph.D., IIT Roorkee',
                        'bio' => 'Known for shortcut calculation frameworks and visual geometry drills for SSC CGL & Banking aspirants.',
                        'photo' => 'https://images.unsplash.com/photo-1568602471122-7832951cc4c5?q=80&w=400&auto=format&fit=crop',
                    ],
                    [
                        'name' => 'Priya Rathore',
                        'role' => 'Polity & General Studies',
                        'experience' => '11+ Years',
                        'qualification' => 'M.A. Pol. Sci., JNU',
                        'bio' => 'Former UPSC Mains & RPSC interviewee mentoring students in answer writing and Rajasthan GK.',
                        'photo' => 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?q=80&w=400&auto=format&fit=crop',
                    ],
                    [
                        'name' => 'Amit Verma',
                        'role' => 'Physics (NEET & JEE)',
                        'experience' => '9+ Years',
                        'qualification' => 'B.Tech, NIT Jaipur',
                        'bio' => 'Specializes in mechanics and electrodynamics with daily numerical doubt-solving clinics.',
                        'photo' => 'https://images.unsplash.com/photo-1560250097-0b93528c311a?q=80&w=400&auto=format&fit=crop',
                    ],
                ],
                'featured_facilities' => [
                    [
                        'title' => 'Smart Classrooms',
                        'subtitle' => '4K interactive boards & acoustic-treated halls',
                        'icon' => 'cast_for_education',
                        'image' => 'https://images.unsplash.com/photo-1580582932707-520aed937b7b?q=80&w=1200&auto=format&fit=crop',
                    ],
                    [
                        'title' => 'Library / Reading Room',
                        'subtitle' => '120-seat quiet study hall open 7 AM – 9 PM',
                        'icon' => 'local_library',
                        'image' => 'https://images.unsplash.com/photo-1521587760476-6c12a4b040da?q=80&w=1200&auto=format&fit=crop',
                    ],
                ],
                'facility_tags' => [
                    ['icon' => 'ac_unit', 'label' => 'Air Conditioning'],
                    ['icon' => 'wifi', 'label' => 'High-Speed WiFi'],
                    ['icon' => 'menu_book', 'label' => 'Printed Study Material'],
                    ['icon' => 'computer', 'label' => 'Online Test Series'],
                    ['icon' => 'forum', 'label' => 'Doubt Clearing Sessions'],
                    ['icon' => 'diversity_3', 'label' => 'Separate Batches'],
                ],
                'gallery' => [
                    ['title' => 'Classroom Session', 'image' => 'https://images.unsplash.com/photo-1524178232363-1fb2b075b655?q=80&w=1600&auto=format&fit=crop', 'is_video' => false, 'video_url' => ''],
                    ['title' => 'Reading Room Interior', 'image' => 'https://images.unsplash.com/photo-1521587760476-6c12a4b040da?q=80&w=1200&auto=format&fit=crop', 'is_video' => false, 'video_url' => ''],
                    ['title' => 'Exterior Building', 'image' => 'https://images.unsplash.com/photo-1562774053-701939374585?q=80&w=1200&auto=format&fit=crop', 'is_video' => false, 'video_url' => ''],
                    ['title' => 'Events & Seminars', 'image' => 'https://images.unsplash.com/photo-1580582932707-520aed937b7b?q=80&w=1200&auto=format&fit=crop', 'is_video' => false, 'video_url' => ''],
                    ['title' => 'Faculty Mentorship', 'image' => 'https://images.unsplash.com/photo-1568602471122-7832951cc4c5?q=80&w=400&auto=format&fit=crop', 'is_video' => false, 'video_url' => ''],
                    ['title' => 'Watch Campus Video (2:15)', 'image' => 'https://images.unsplash.com/photo-1509062522246-3755977927d7?q=80&w=1200&auto=format&fit=crop', 'is_video' => true, 'video_url' => ''],
                ],
                'results_subtitle' => 'Verified student selections across 2023–2025 examination cycles.',
                'result_stats' => [
                    ['value' => '142+', 'label' => 'Final Selections (2023–25)', 'color' => 'primary'],
                    ['value' => '38', 'label' => 'RPSC RAS & State PCS Ranks', 'color' => 'secondary'],
                    ['value' => '64', 'label' => 'SSC CGL & Bank PO Offers', 'color' => 'accent'],
                ],
                'toppers' => [
                    [
                        'name' => 'Ananya Yadav',
                        'rank_badge' => 'Rank 42 • RPSC RAS',
                        'quote' => 'Daily mains answer evaluation and Priya ma\'am\'s polity notes helped me improve my GS score by 38 marks.',
                        'photo' => 'https://images.unsplash.com/photo-1544717305-2782549b5136?q=80&w=400&auto=format&fit=crop',
                    ],
                    [
                        'name' => 'Rohit Meena',
                        'rank_badge' => 'AIR 186 • SSC CGL',
                        'quote' => 'The CBT test series and morning quant drills built my speed to clear Tier II in my very first attempt.',
                        'photo' => 'https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?q=80&w=400&auto=format&fit=crop',
                    ],
                ],
                'enquiry_settings' => [
                    'badge_text' => 'Free Academic Counselling',
                    'heading' => 'Get Free Counselling / Enquire Now',
                    'subtitle' => 'Get course details, batch timings, and scholarship support directly from our academic mentors.',
                    'button_text' => 'Submit Enquiry',
                    'success_message' => 'Thank you! Your enquiry has been sent to Sankalp Competitive Academy. A counsellor will call you within 2 hours.',
                    'image' => 'https://images.unsplash.com/photo-1522202176988-66273c2fd55f?q=80&w=1000&auto=format&fit=crop',
                    'learning_modes' => ['Offline', 'Online', 'Hybrid'],
                    'show_message' => true,
                    'custom_fields' => [],
                ],
                'seo_title' => 'Sankalp Competitive Academy, Alwar | UPSC, SSC & NEET Coaching',
                'meta_description' => 'Explore Sankalp Competitive Academy in Alwar—UPSC, RPSC RAS, SSC CGL, Banking & NEET/JEE coaching batches, faculty mentors, fee structure, results, and counselling.',
            ]
        );

        if ($sankalp->reviews()->count() === 0) {
            CoachingInstituteReview::create([
                'coaching_institute_id' => $sankalp->id,
                'student_name' => 'Karanveer Singh',
                'batch_label' => 'SSC CGL Target Batch',
                'review_date_label' => '14 Nov 2026',
                'rating' => 5.0,
                'comment' => 'Teachers explain every concept from basics. The evening doubt counter and quiet reading room saved me from needing a separate library membership.',
                'is_verified' => true,
                'status' => true,
            ]);
            CoachingInstituteReview::create([
                'coaching_institute_id' => $sankalp->id,
                'student_name' => 'Neha Gupta',
                'batch_label' => 'RPSC RAS Foundation',
                'review_date_label' => '02 Nov 2026',
                'rating' => 4.5,
                'comment' => 'Very structured syllabus tracker and bilingual handouts. Parking outside the campus can get busy around 9 AM, so arriving 10 minutes early helps.',
                'is_verified' => true,
                'status' => true,
            ]);
        }

        // Seed comparable Alwar institutes so Similar Institutes section and directory are dynamic
        $peers = [
            [
                'slug' => 'chanakya-ias-ras-centre',
                'name' => 'Chanakya IAS & RAS Centre',
                'rating' => 4.7,
                'review_count' => 184,
                'address' => 'Scheme No. 2, Near Bhagat Singh Circle',
                'landmark' => 'Near Railway Station Road',
                'established_year' => '2016',
                'phone' => '+91 98290 55410',
                'cover_image' => 'https://images.unsplash.com/photo-1509062522246-3755977927d7?q=80&w=1200&auto=format&fit=crop',
                'logo' => 'https://images.unsplash.com/photo-1523050854058-8df90110c9f1?q=80&w=800&auto=format&fit=crop',
                'tagline' => 'Dedicated civil services mentorship center in Alwar specializing in UPSC CSE, RPSC RAS Mains test series, and interview workshops.',
                'exam_tags' => ['UPSC CSE', 'RPSC RAS', 'State PCS'],
                'courses' => [
                    [
                        'category' => 'upsc',
                        'category_label' => 'UPSC / RPSC RAS',
                        'badge_text' => 'Seats Open',
                        'badge_variant' => 'success',
                        'title' => 'RPSC RAS Prelims + Mains Complete Batch',
                        'duration' => '12 Months',
                        'mode' => 'Offline Classroom',
                        'fee_label' => '₹44,000',
                        'details' => 'Full GS I–IV + Essay + Hindi/English Mains evaluation and weekly mock tests.',
                    ],
                    [
                        'category' => 'upsc',
                        'category_label' => 'UPSC CSE',
                        'badge_text' => 'Weekend Batch',
                        'badge_variant' => 'success',
                        'title' => 'UPSC Foundation General Studies',
                        'duration' => '14 Months',
                        'mode' => 'Hybrid',
                        'fee_label' => '₹52,000',
                        'details' => 'NCERT foundation plus standard GS and CSAT mentorship with small cohorts.',
                    ],
                ],
                'review_sample' => ['student_name' => 'Vikram Rathore', 'batch_label' => 'RPSC RAS Batch', 'rating' => 4.8, 'comment' => 'Detailed Mains answer copy feedback and peaceful current affairs sessions.'],
            ],
            [
                'slug' => 'apex-science-neet-academy',
                'name' => 'Apex Science & NEET Academy',
                'rating' => 4.6,
                'review_count' => 218,
                'address' => 'Station Road, Near Hope Circus',
                'landmark' => 'Opp. District Library Hall',
                'established_year' => '2015',
                'phone' => '+91 98290 66230',
                'cover_image' => 'https://images.unsplash.com/photo-1577896851231-70ef18881754?q=80&w=1200&auto=format&fit=crop',
                'logo' => 'https://images.unsplash.com/photo-1532094349884-543bc11b234d?q=80&w=800&auto=format&fit=crop',
                'tagline' => 'Focused medical & engineering entrance coaching institute in Alwar for NEET UG, JEE Main, and Class 11–12 integrated board batches.',
                'exam_tags' => ['NEET UG', 'JEE Main', 'Class 11–12'],
                'courses' => [
                    [
                        'category' => 'neet',
                        'category_label' => 'NEET UG',
                        'badge_text' => 'New Batch',
                        'badge_variant' => 'success',
                        'title' => 'NEET UG Two-Year Classroom Program',
                        'duration' => '24 Months',
                        'mode' => 'Offline + OMR Tests',
                        'fee_label' => '₹62,000',
                        'details' => 'Biology, Chemistry, and Physics from NCERT fundamentals with weekly rank tests.',
                    ],
                    [
                        'category' => 'neet',
                        'category_label' => 'JEE Main',
                        'badge_text' => 'Limited Seats',
                        'badge_variant' => 'accent',
                        'title' => 'JEE Main Target & Test Series',
                        'duration' => '10 Months',
                        'mode' => 'Offline Classroom',
                        'fee_label' => '₹54,000',
                        'details' => 'Concept strengthening and daily numerical clinics for Class 12 & droppers.',
                    ],
                ],
                'review_sample' => ['student_name' => 'Muskan Jain', 'batch_label' => 'NEET Dropper Batch', 'rating' => 4.7, 'comment' => 'Regular NCERT mock tests and Physics doubt desks helped boost my mock score consistently.'],
            ],
            [
                'slug' => 'vidya-sagar-ssc-banking',
                'name' => 'Vidya Sagar SSC & Banking',
                'rating' => 4.5,
                'review_count' => 165,
                'address' => 'Bhagat Singh Circle, Kala Kuan Road',
                'landmark' => 'Near Central Cooperative Bank',
                'established_year' => '2017',
                'phone' => '+91 98290 77815',
                'cover_image' => 'https://images.unsplash.com/photo-1497366216548-37526070297c?q=80&w=1200&auto=format&fit=crop',
                'logo' => 'https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?q=80&w=800&auto=format&fit=crop',
                'tagline' => 'Practical government exam coaching hub in Alwar for SSC CGL, CHSL, IBPS PO, SBI Clerk, and Railway CBT exams.',
                'exam_tags' => ['SSC CGL', 'IBPS PO', 'Railway'],
                'courses' => [
                    [
                        'category' => 'ssc',
                        'category_label' => 'SSC CGL / CHSL',
                        'badge_text' => 'Seats Open',
                        'badge_variant' => 'success',
                        'title' => 'SSC CGL Integrated Batch',
                        'duration' => '8 Months',
                        'mode' => 'Offline Classroom',
                        'fee_label' => '₹16,500',
                        'details' => 'Quant, Reasoning, English, and GK classes with bilingual practice booklets and CBT mocks.',
                    ],
                    [
                        'category' => 'ssc',
                        'category_label' => 'Banking & Railway',
                        'badge_text' => 'Morning Shift',
                        'badge_variant' => 'success',
                        'title' => 'IBPS PO & Clerk Fast-Track',
                        'duration' => '5 Months',
                        'mode' => 'Offline & Online',
                        'fee_label' => '₹13,500',
                        'details' => 'Daily puzzle drills, DI practice labs, and interview preparation.',
                    ],
                ],
                'review_sample' => ['student_name' => 'Deepak Saini', 'batch_label' => 'IBPS PO Batch', 'rating' => 4.5, 'comment' => 'Great maths shortcuts and computer lab test sessions every Saturday.'],
            ],
        ];

        foreach ($peers as $p) {
            $sampleReview = $p['review_sample'];
            unset($p['review_sample']);

            $courseTitles = array_values(array_filter(array_map(fn ($c) => $c['title'] ?? '', $p['courses'] ?? [])));
            $primaryCourse = $courseTitles[0] ?? 'Foundation Batch';

            $rec = CoachingInstitute::updateOrCreate(
                ['slug' => $p['slug']],
                array_merge([
                    'is_verified' => true,
                    'is_featured' => false,
                    'status' => true,
                    'rating_breakdown' => ['5' => 72, '4' => 19, '3' => 6, '2' => 2, '1' => 1],
                    'city' => 'Alwar',
                    'state' => 'Rajasthan',
                    'pincode' => '301001',
                    'opening_hours' => 'Mon – Sat: 7:30 AM – 8:00 PM',
                    'quick_metrics' => [
                        ['icon' => 'school', 'label' => 'Courses Available', 'value' => '8+ Programs', 'color' => 'primary'],
                        ['icon' => 'currency_rupee', 'label' => 'Fees Starting From', 'value' => $p['courses'][0]['fee_label'] ?? '₹15,000', 'color' => 'secondary'],
                        ['icon' => 'workspace_premium', 'label' => 'Established', 'value' => 'Since ' . $p['established_year'], 'color' => 'accent'],
                        ['icon' => 'groups', 'label' => 'Batch Size', 'value' => '35–45 Seats', 'color' => 'primary'],
                    ],
                    'about_heading' => 'About ' . $p['name'],
                    'about_intro' => $p['tagline'],
                    'about_cards' => [
                        ['icon' => 'psychology', 'title' => 'Teaching Methodology', 'description' => 'Structured daily lectures paired with weekly topic assessments and doubt support.'],
                        ['icon' => 'verified_user', 'title' => 'Student Support', 'description' => 'Printed study material, small batch mentoring, and dedicated reading zone.'],
                    ],
                    'facility_tags' => [
                        ['icon' => 'ac_unit', 'label' => 'Air Conditioning'],
                        ['icon' => 'wifi', 'label' => 'High-Speed WiFi'],
                        ['icon' => 'menu_book', 'label' => 'Printed Notes'],
                        ['icon' => 'computer', 'label' => 'Test Series'],
                    ],
                    'faculty' => [
                        [
                            'name' => 'Prof. Arvind Saxena',
                            'role' => $primaryCourse,
                            'experience' => '12+ Years',
                            'qualification' => 'M.A., NET Qualified',
                            'bio' => 'Mentors core foundation batches at ' . $p['name'] . ' with structured daily practice sheets.',
                            'photo' => 'https://images.unsplash.com/photo-1560250097-0b93528c311a?auto=format&fit=crop&w=400&q=80',
                        ],
                        [
                            'name' => 'Meenakshi Choudhary',
                            'role' => 'General Studies & Strategy',
                            'experience' => '9+ Years',
                            'qualification' => 'M.Phil., Senior Faculty',
                            'bio' => 'Focuses on answer writing, weekly test feedback, and exam-specific revision plans.',
                            'photo' => 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&w=400&q=80',
                        ],
                        [
                            'name' => 'Raghavendra Singh',
                            'role' => 'Test Series & Doubt Clinic',
                            'experience' => '8+ Years',
                            'qualification' => 'B.Tech, Subject Specialist',
                            'bio' => 'Conducts evening doubt-solving sessions and sectional mock test reviews.',
                            'photo' => 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?auto=format&fit=crop&w=400&q=80',
                        ],
                    ],
                    'featured_facilities' => [
                        [
                            'badge' => 'Academic Block',
                            'title' => 'Air-Conditioned Smart Classrooms',
                            'description' => 'Spacious seating with digital boards and clear acoustics for uninterrupted classroom sessions.',
                            'image' => 'https://images.unsplash.com/photo-1580582932707-520aed937b7b?auto=format&fit=crop&w=900&q=80',
                        ],
                        [
                            'badge' => 'Self-Study Zone',
                            'title' => 'Quiet Reading Library & Test Lab',
                            'description' => 'Dedicated post-class reading desks with high-speed WiFi and curated competitive reference books.',
                            'image' => 'https://images.unsplash.com/photo-1521587760476-6c12a4b040da?auto=format&fit=crop&w=900&q=80',
                        ],
                    ],
                    'gallery' => [
                        [
                            'title' => $p['name'] . ' Main Classroom',
                            'category' => 'Classroom',
                            'image' => 'https://images.unsplash.com/photo-1524178232363-1fb2b075b655?auto=format&fit=crop&w=900&q=80',
                        ],
                        [
                            'title' => 'Reference Library',
                            'category' => 'Library',
                            'image' => 'https://images.unsplash.com/photo-1507842217343-583bb7270b66?auto=format&fit=crop&w=900&q=80',
                        ],
                        [
                            'title' => 'Test Series & Evaluation',
                            'category' => 'Test Lab',
                            'image' => 'https://images.unsplash.com/photo-1434030216411-0b793f4b4173?auto=format&fit=crop&w=900&q=80',
                        ],
                    ],
                    'result_stats' => [
                        ['value' => '180+', 'label' => 'Total Selections', 'color' => 'primary'],
                        ['value' => '45', 'label' => 'Top Rankers', 'color' => 'secondary'],
                        ['value' => '92%', 'label' => 'Course Completion', 'color' => 'accent'],
                    ],
                    'toppers' => [
                        [
                            'name' => 'Ankit Khandelwal',
                            'rank_badge' => 'Top Ranker',
                            'exam_year' => $primaryCourse . ' • 2025',
                            'quote' => 'Structured mentorship and daily test series at ' . $p['name'] . ' helped me clear ' . $primaryCourse . '.',
                            'photo' => 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=300&q=80',
                        ],
                        [
                            'name' => 'Pooja Shekhawat',
                            'rank_badge' => 'Merit List',
                            'exam_year' => 'Alwar Topper • 2025',
                            'quote' => 'Regular mock test analysis and quiet reading room access made a major difference in my preparation.',
                            'photo' => 'https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=crop&w=300&q=80',
                        ],
                    ],
                    'enquiry_settings' => [
                        'badge_text' => 'Free Academic Counselling',
                        'heading' => 'Get Free Counselling / Enquire Now',
                        'subtitle' => 'Get course details and batch information directly from ' . $p['name'] . '.',
                        'button_text' => 'Submit Enquiry',
                        'success_message' => 'Thank you! A counsellor from ' . $p['name'] . ' will contact you shortly.',
                        'image' => null,
                        'learning_modes' => ['Offline', 'Online', 'Hybrid'],
                        'show_message' => true,
                        'custom_fields' => [],
                    ],
                ], $p)
            );

            if ($rec->reviews()->count() === 0) {
                CoachingInstituteReview::create([
                    'coaching_institute_id' => $rec->id,
                    'student_name' => $sampleReview['student_name'],
                    'batch_label' => $sampleReview['batch_label'],
                    'review_date_label' => '10 Nov 2026',
                    'rating' => $sampleReview['rating'],
                    'comment' => $sampleReview['comment'],
                    'is_verified' => true,
                    'status' => true,
                ]);
            }
        }
    }
}

