<?php

namespace Database\Seeders;

use App\Models\SeoPage;
use Illuminate\Database\Seeder;

class SeoPageSeeder extends Seeder
{
    /**
     * Populate static and core discovery pages in the seo_pages table.
     */
    public function run(): void
    {
        $pages = [
            [
                'page_key' => 'home',
                'route_path' => '/',
                'seo_title' => 'Find Study Libraries, Reading Rooms & Tutors Near You',
                'meta_description' => 'Find best study libraries in India, silent AC reading rooms near you, verified home tutors, and coaching institutes. Compare fees, amenities, and book a visit.',
                'focus_keyword' => 'find libraries near you',
                'secondary_keywords' => 'best study libraries in India, find reading rooms near you, study room membership',
                'long_tail_keywords' => 'silent AC study library near me, affordable study room for UPSC and NEET preparation, verified home tutors near me',
                'seo_heading' => 'Find Best Study Libraries, Reading Rooms & Tutors Near You',
                'seo_content' => "## Find Silent Study Libraries & Reading Rooms Near You\nFocused exam preparation starts with a calm, distraction-free workspace. FindStudyRoom connects students and competitive exam aspirants across India with verified private study libraries and dedicated reading halls. Compare monthly seat fees, seating shifts, high-speed Wi-Fi, air-conditioned study cabins, power backup, locker storage, and verified addresses before scheduling a visit.\n\n## Discover Verified Home Tutors & Competitive Coaching Institutes\nAlongside self-study libraries, learners frequently need personalized academic guidance. Browse verified 1-on-1 home tutors and online educators covering CBSE, ICSE, State Boards, JEE, NEET, and competitive entrance tests. You can also explore specialized coaching institutes, skill academies, and movement studios with structured batch timings and direct inquiry support.\n\n## Why Students Choose FindStudyRoom Across India\nStudying from home often brings noise interruptions, inconsistent routines, or limited desk ergonomics. Dedicated reading rooms build daily discipline with quiet peer accountability, comfortable seating, individual desk lighting, and flexible morning, afternoon, evening, or full-day shift memberships tailored to serious learners.",
                'faq_items' => [
                    [
                        'question' => 'How do I find a quiet study library or reading room near me?',
                        'answer' => 'Select the Library tab in the homepage search box, filter by your city, study category, or monthly budget, and compare verified reading rooms with real photos, shift timings, amenities, and direct contact details.',
                    ],
                    [
                        'question' => 'What facilities do study libraries on FindStudyRoom typically offer?',
                        'answer' => 'Depending on the library, common amenities include silent AC study zones, fiber Wi-Fi, individual charging points, dedicated lockers, RO drinking water, daily newspapers, and CCTV monitoring.',
                    ],
                    [
                        'question' => 'Can I list my study library, tutoring profile, or coaching academy?',
                        'answer' => 'Yes. Library owners, private tutors, and coaching institutes can register on FindStudyRoom to showcase seat plans, timings, subjects, photos, and inquiry details directly to local students.',
                    ],
                ],
                'meta_robots' => 'index, follow',
                'og_title' => 'Find Study Libraries, Reading Rooms & Tutors Near You',
                'og_description' => 'Find best study libraries in India, silent AC reading rooms near you, verified home tutors, and coaching institutes. Compare fees, amenities, and book a visit.',
                'schema_type' => 'WebSite',
            ],
            [
                'page_key' => 'libraries.index',
                'route_path' => '/all-libraries',
                'seo_title' => 'Best Study Libraries in India | Reading Rooms & Fees',
                'meta_description' => 'Browse verified study libraries and silent reading rooms across India. Compare monthly fees, AC, Wi-Fi, seating shifts, and book your study seat online.',
                'focus_keyword' => 'best study libraries in India',
                'secondary_keywords' => 'study rooms near me, reading rooms in India, library membership fees',
                'long_tail_keywords' => 'quiet study library for competitive exam preparation, self study centre with Wi-Fi and AC',
                'seo_heading' => 'Best Study Libraries & Reading Rooms Across India',
                'seo_content' => "## Browse Verified Study Rooms by State and District\nFinding the ideal self-study space begins with exploring verified libraries in your state and district. FindStudyRoom organizes reading rooms built for UPSC, RPSC, SSC, State PCS, Judiciary, CA, NEET, and JEE aspirants so you can evaluate real addresses, available seating shifts, monthly fees, and verified amenities side-by-side.\n\n## Essential Amenities to Check Before Joining a Reading Room\nBefore booking a monthly membership, compare desk spacing, air conditioning, high-speed Wi-Fi reliability, backup power, locker access, washroom hygiene, and pin-drop silence policies. Choosing a reading room close to your accommodation saves commute time and keeps your revision schedule consistent.\n\n## Flexible Morning, Evening & Full-Day Study Shifts\nEvery student follows a distinct routine. Many study libraries on FindStudyRoom provide half-day morning shifts, afternoon slots, evening sessions, and reserved full-day or 24-hour cabins. Compare transparent pricing plans directly on each library profile and contact the center to reserve a trial seat.",
                'faq_items' => [
                    [
                        'question' => 'What is the monthly fee for a study library in India?',
                        'answer' => 'Monthly study library fees vary by city, AC vs non-AC seating, reserved locker cabins, and shift length (half-day, full-day, or extended hours). Each listing shows its starting monthly plan clearly.',
                    ],
                    [
                        'question' => 'How can I browse reading rooms in my city?',
                        'answer' => 'Choose your state from the directory cards or use the search tool to view all verified study libraries in your specific district and neighborhood.',
                    ],
                ],
                'meta_robots' => 'index, follow',
                'og_title' => 'Best Study Libraries in India | Reading Rooms & Fees',
                'og_description' => 'Browse verified study libraries and silent reading rooms across India. Compare monthly fees, AC, Wi-Fi, seating shifts, and book your study seat online.',
                'schema_type' => 'CollectionPage',
            ],
            [
                'page_key' => 'tutors.index',
                'route_path' => '/all-tutors',
                'seo_title' => 'Best Home & Online Tutors Near You | FindStudyRoom',
                'meta_description' => 'Browse verified home tutors and online tutors across school boards and entrance exams. Compare experience, hourly fees, demo classes, and book 1-on-1 tuition.',
                'focus_keyword' => 'best tutors near me',
                'secondary_keywords' => 'home tutors, online tutors, personal tuition teacher, JEE NEET board exam tutors',
                'long_tail_keywords' => 'best home tutors for class 10 and 12, verified online tutors in India, 1-on-1 private tutor fees',
                'seo_heading' => 'Best Verified Home & Online Tutors Near You',
                'seo_content' => "## Find Experienced Home Tutors & Online Mentors\nOne-on-one academic mentoring helps students resolve conceptual doubts faster than crowded lecture batches. FindStudyRoom connects parents and learners with verified home tutors and online teachers across school subjects, languages, foundation olympiads, and competitive entrance exams.\n\n## Compare Teaching Modes, Subjects & Transparent Hourly Rates\nEach tutor profile displays core teaching subjects, covered boards and classes, years of classroom or tutoring experience, hourly tuition rates, and preferred instruction modes including Home Tuition, Online, or Offline coaching. Transparent details simplify shortlisting educators within your budget.\n\n## Personalized Pacing for Board & Entrance Exam Preparation\nWhether a student needs steady weekly practice for Mathematics and Science in CBSE or RBSE boards or targeted test-taking strategies for JEE and NEET, individual tutoring adapts directly to chapter-wise weaknesses and exam timelines.",
                'faq_items' => [
                    [
                        'question' => 'Can I choose between home tutors and online tutors?',
                        'answer' => 'Yes. Each tutor profile specifies their available teaching mode—Home Tuition, Online, or Offline—alongside covered subjects, experience, and hourly fees.',
                    ],
                    [
                        'question' => 'How do I check tutor qualifications and tuition fees?',
                        'answer' => 'Open any tutor profile to review their educational bio, subjects taught, years of experience, and hourly rate before requesting a demo class.',
                    ],
                ],
                'meta_robots' => 'index, follow',
                'og_title' => 'Best Home & Online Tutors Near You | FindStudyRoom',
                'og_description' => 'Browse verified home tutors and online tutors across school boards and entrance exams. Compare experience, hourly fees, demo classes, and book 1-on-1 tuition.',
                'schema_type' => 'CollectionPage',
            ],
            [
                'page_key' => 'coachings.index',
                'route_path' => '/sports-and-hobby',
                'seo_title' => 'Best Coaching Institutes, Sports & Hobby Academies',
                'meta_description' => 'Explore verified coaching institutes, competitive exam centers, martial arts dojos, and hobby academies in India. Compare batches, fees, and book trial sessions.',
                'focus_keyword' => 'best coaching institutes near me',
                'secondary_keywords' => 'competitive exam coaching, martial arts and sports coaching, verified coaching academies',
                'long_tail_keywords' => 'best coaching institute with batch schedule and fees, book free trial coaching class',
                'seo_heading' => 'Best Coaching Institutes, Sports & Hobby Academies',
                'seo_content' => "## Verified Coaching Institutes & Skill Development Academies\nChoosing the right coaching institute influences exam readiness, consistency, and practical skill growth. On FindStudyRoom, learners can compare competitive exam coaching centers, martial arts academies, fitness studios, and creative hobby institutions side-by-side.\n\n## Review Real Class Schedules, Mentors & Fee Plans\nEvery coaching listing provides transparent details about offered programs, experienced instructors, weekly morning and evening batch timings, monthly or quarterly membership plans, and exact institute location landmarks so prospective students know what to expect.\n\n## Book Trial Sessions Before Long-Term Enrollment\nFilter academies by city or category to shortlist relevant institutes nearby, review verified batch facilities, and request a trial session or academic counseling callback directly from the academy page.",
                'faq_items' => [
                    [
                        'question' => 'What types of institutes are listed in the Coaching & Hobby directory?',
                        'answer' => 'You can discover competitive exam coaching centers, martial arts dojos, yoga and movement studios, sports training centers, and skill-building hobby academies.',
                    ],
                    [
                        'question' => 'Can I enquire or request a demo session directly?',
                        'answer' => 'Yes. Visit any coaching academy profile to view available classes, schedules, and submit an enquiry or trial class request directly to the institute.',
                    ],
                ],
                'meta_robots' => 'index, follow',
                'og_title' => 'Best Coaching Institutes, Sports & Hobby Academies',
                'og_description' => 'Explore verified coaching institutes, competitive exam centers, martial arts dojos, and hobby academies in India. Compare batches, fees, and book trial sessions.',
                'schema_type' => 'CollectionPage',
            ],
            [
                'page_key' => 'blogs.index',
                'route_path' => '/blog',
                'seo_title' => 'Study Tips, Exam Guides & Library Blogs | FindStudyRoom',
                'meta_description' => 'Read expert study guides, UPSC/NEET/JEE preparation tips, and reading library comparison blogs on FindStudyRoom to boost daily focus and exam results.',
                'focus_keyword' => 'study tips and exam preparation blogs',
                'secondary_keywords' => 'how to study in a reading library, UPSC preparation tips, library vs home study',
                'long_tail_keywords' => 'best study habits for competitive exams in India, how to choose a quiet reading room',
                'seo_heading' => 'Latest Study Stories, Exam Guides & Student Tips',
                'seo_content' => "## Practical Study Guides for Competitive Exam Aspirants\nConsistent academic progress pairs disciplined habits with an enabling study environment. The FindStudyRoom Blog publishes actionable guides tailored for UPSC, State PCS, SSC, NEET, JEE, and board exam learners across India.\n\n## How to Compare Reading Rooms & Build Focus Routines\nExplore city-specific library guides, reading room checklists, memory-retention strategies, time-blocking frameworks, and honest comparisons between studying at home versus dedicated self-study centers.\n\n## Built for Students, Parents & Education Partners\nWhether you are selecting your first reading room cabin, preparing a revision schedule months ahead of exams, or evaluating private tutoring support, our articles turn practical student questions into clear next steps.",
                'faq_items' => null,
                'meta_robots' => 'index, follow',
                'og_title' => 'Study Tips, Exam Guides & Library Blogs | FindStudyRoom',
                'og_description' => 'Read expert study guides, UPSC/NEET/JEE preparation tips, and reading library comparison blogs on FindStudyRoom to boost daily focus and exam results.',
                'schema_type' => 'Blog',
            ],
            [
                'page_key' => 'about',
                'route_path' => '/about',
                'seo_title' => 'About Us | FindStudyRoom - Study Libraries & Tutors',
                'meta_description' => 'Learn about FindStudyRoom—India’s discovery platform connecting students with verified study libraries, silent reading rooms, home tutors, and coaching academies.',
                'focus_keyword' => 'about FindStudyRoom',
                'secondary_keywords' => 'study libraries in India, verified reading rooms, home tutors platform, coaching directory',
                'long_tail_keywords' => 'about FindStudyRoom student study space and tutor platform',
                'seo_heading' => 'About FindStudyRoom',
                'seo_content' => "## Why FindStudyRoom Exists\nStudents preparing for competitive examinations and school boards often struggle to locate quiet, dependable study libraries or qualified tutors without relying on scattered word-of-mouth referrals. FindStudyRoom brings verified study spaces, private reading rooms, 1-on-1 tutors, and coaching institutes together in a clean, searchable directory.\n\n## Verified Information Without Middleman Friction\nWe prioritize real listing accuracy—highlighting transparent fee structures, operating hours, available amenities, and authentic location details so learners and parents can compare options quickly and connect directly with educators and library owners.\n\n## Empowering Local Study Libraries & Educators\nAlongside helping students discover better learning spaces, FindStudyRoom equips independent library owners and coaching academies with digital visibility, lead enquiries, and modern seat-and-shift management tools.",
                'faq_items' => null,
                'meta_robots' => 'index, follow',
                'og_title' => 'About Us | FindStudyRoom - Study Libraries & Tutors',
                'og_description' => 'Learn about FindStudyRoom—India’s discovery platform connecting students with verified study libraries, silent reading rooms, home tutors, and coaching academies.',
                'schema_type' => 'AboutPage',
            ],
            [
                'page_key' => 'faq',
                'route_path' => '/faq',
                'seo_title' => 'Frequently Asked Questions | FindStudyRoom Help Guide',
                'meta_description' => 'Get answers to frequently asked questions about FindStudyRoom—booking study libraries, comparing reading rooms, finding tutors, and listing coaching institutes.',
                'focus_keyword' => 'FindStudyRoom FAQ',
                'secondary_keywords' => 'study library booking questions, tutor enquiry FAQ, FindStudyRoom help',
                'long_tail_keywords' => 'how to book a study library seat on FindStudyRoom, how to list reading room online',
                'seo_heading' => 'Frequently Asked Questions',
                'seo_content' => "## Everything You Need to Know About FindStudyRoom\nExplore quick answers to common student, parent, tutor, and library partner questions—including how library discovery works, what shift options exist, how tutor profiles are verified, and how study center owners can list and manage their spaces.\n\n## Still Have Specific Booking or Partnership Questions?\nIf your question is about a particular study library seat, shift fee, or coaching batch, reach out directly from that listing’s enquiry form or contact our platform support team through the Contact Us page.",
                'faq_items' => null,
                'meta_robots' => 'index, follow',
                'og_title' => 'Frequently Asked Questions | FindStudyRoom Help Guide',
                'og_description' => 'Get answers to frequently asked questions about FindStudyRoom—booking study libraries, comparing reading rooms, finding tutors, and listing coaching institutes.',
                'schema_type' => 'FAQPage',
            ],
            [
                'page_key' => 'contact',
                'route_path' => '/contact-us',
                'seo_title' => 'Contact FindStudyRoom | Support & Business Enquiries',
                'meta_description' => 'Contact FindStudyRoom support for library bookings, home tutor requests, coaching partnerships, and listing your study library or academy across India.',
                'focus_keyword' => 'contact FindStudyRoom',
                'secondary_keywords' => 'FindStudyRoom customer support, list study library enquiry, tutor support India',
                'long_tail_keywords' => 'FindStudyRoom support email phone number WhatsApp library listing help',
                'seo_heading' => 'Contact FindStudyRoom',
                'seo_content' => "## Student Support for Libraries & Tutors\nNeed assistance comparing study libraries in your city or connecting with a verified tutor? Write to our support team using the contact form or reach out by email or phone during business hours for quick guidance.\n\n## Partner With FindStudyRoom\nStudy library founders, coaching institute directors, and independent tutors can connect with our onboarding team to publish verified profiles, showcase gallery photos, update seat plans, and manage student enquiries across India.",
                'faq_items' => null,
                'meta_robots' => 'index, follow',
                'og_title' => 'Contact FindStudyRoom | Support & Business Enquiries',
                'og_description' => 'Contact FindStudyRoom support for library bookings, home tutor requests, coaching partnerships, and listing your study library or academy across India.',
                'schema_type' => 'ContactPage',
            ],
            [
                'page_key' => 'privacy',
                'route_path' => '/privacy-policy',
                'seo_title' => 'Privacy Policy | FindStudyRoom Data & Security Guide',
                'meta_description' => 'Read the FindStudyRoom Privacy Policy to learn how we collect, protect, and safeguard student, library partner, tutor, and coaching account information.',
                'focus_keyword' => 'FindStudyRoom privacy policy',
                'secondary_keywords' => 'FindStudyRoom data security, user privacy India, student account protection',
                'long_tail_keywords' => 'how FindStudyRoom collects uses and protects user account information',
                'seo_heading' => 'Privacy Policy',
                'seo_content' => "## Transparent Data Handling for Students & Partners\nFindStudyRoom respects the privacy of every learner, parent, tutor, and study library partner using our platform. Information submitted during account registration or booking enquiries is used solely to deliver search results, showcase authentic listings, and connect students with requested educators or study centers.\n\n## Security & Information Control\nAccount credentials are stored securely, and users may contact FindStudyRoom support at any time to update listing details or request account data removal in accordance with applicable standards.",
                'faq_items' => null,
                'meta_robots' => 'index, follow',
                'og_title' => 'Privacy Policy | FindStudyRoom Data & Security Guide',
                'og_description' => 'Read the FindStudyRoom Privacy Policy to learn how we collect, protect, and safeguard student, library partner, tutor, and coaching account information.',
                'schema_type' => 'WebPage',
            ],
            [
                'page_key' => 'offer',
                'route_path' => '/offer',
                'seo_title' => 'Special ₹499 Library Listing Offer | FindStudyRoom',
                'meta_description' => 'List your study library on FindStudyRoom for ₹499 to reach serious aspirants across India with a verified badge, Google visibility, and 1-year management tools.',
                'focus_keyword' => 'list study library offer',
                'secondary_keywords' => 'promote reading room India, study library management software, FindStudyRoom library partner',
                'long_tail_keywords' => 'how to list self study library online in India for 499 rupees',
                'seo_heading' => 'Special ₹499 Study Library Partner Listing Offer',
                'seo_content' => "## Grow Student Admissions for Your Study Library\nSerious exam aspirants search online every day for quiet, air-conditioned reading rooms near coaching hubs and residential neighborhoods. Listing your study library on FindStudyRoom places your seat capacity, shift timings, amenities, and direct contact details right in front of local students actively looking to join.\n\n## Verified Profile & 1-Year Library Management Access\nThe introductory ₹499 partner package includes verified marketplace visibility alongside 1-year access to digital seat allocation, shift tracking, student records, and fee reminder workflows built specifically for Indian study centers.",
                'faq_items' => null,
                'meta_robots' => 'index, follow',
                'og_title' => 'Special ₹499 Library Listing Offer | FindStudyRoom',
                'og_description' => 'List your study library on FindStudyRoom for ₹499 to reach serious aspirants across India with a verified badge, Google visibility, and 1-year management tools.',
                'schema_type' => 'WebPage',
            ],
            [
                'page_key' => 'search',
                'route_path' => '/search',
                'seo_title' => 'Search Results | FindStudyRoom',
                'meta_description' => 'Search verified study libraries, reading rooms, and tutors across India on FindStudyRoom.',
                'focus_keyword' => 'search study libraries',
                'secondary_keywords' => 'search tutors, search reading rooms',
                'long_tail_keywords' => null,
                'seo_heading' => 'Search Study Libraries & Tutors',
                'seo_content' => null,
                'faq_items' => null,
                'meta_robots' => 'noindex, nofollow',
                'og_title' => 'Search Results | FindStudyRoom',
                'og_description' => 'Search verified study libraries, reading rooms, and tutors across India on FindStudyRoom.',
                'schema_type' => 'WebPage',
            ],
        ];

        foreach ($pages as $data) {
            SeoPage::updateOrCreate(
                ['page_key' => $data['page_key']],
                $data
            );
        }
    }
}
