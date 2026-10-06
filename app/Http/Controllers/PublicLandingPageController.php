<?php

namespace App\Http\Controllers;

use App\Services\PublicStatisticsService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicLandingPageController extends Controller
{
    protected PublicStatisticsService $statisticsService;

    public function __construct(PublicStatisticsService $statisticsService)
    {
        $this->statisticsService = $statisticsService;
    }

    /**
     * Render the public landing page.
     *
     * @return View
     */
    public function index(): View
    {
        $stats = $this->statisticsService->getLiveStats();
        $milestones = $this->statisticsService->getDocumentedMilestones();

        // Authentic student testimonials documented in published press coverage (Dainik Bhaskar 02-09-2026)
        $testimonials = [
            [
                'name'    => 'Aditi Chaurasiya',
                'name_hi' => 'अदिति चौरसिया',
                'role'    => 'Student, Government Senior Secondary School',
                'role_hi' => 'छात्रा, राजकीय उच्च माध्यमिक विद्यालय, बारां',
                'quote'   => 'The smart classroom environment is excellent. We are learning spoken English and general knowledge systematically. It has immensely increased our confidence.',
                'quote_hi'=> 'क्लास का वातावरण बहुत अच्छा है। गांव में रहकर इंग्लिश स्पोकन और सामान्य ज्ञान सीख रहे हैं। व्यवस्थित तरीके से पढ़ने के बाद इंग्लिश बोलने में आत्मविश्वास बढ़ रहा है।',
                'badge'   => 'Samarth Yuva',
            ],
            [
                'name'    => 'Rishika Sharma',
                'name_hi' => 'रिशिका शर्मा',
                'role'    => 'Student, Government Senior Secondary School',
                'role_hi' => 'छात्रा, राजकीय उच्च माध्यमिक विद्यालय, बारां',
                'quote'   => 'Since the spoken English classes started, our hesitation has disappeared. We are gradually speaking conversational English with ease.',
                'quote_hi'=> 'जब से इंग्लिश स्पोकन क्लास शुरू हुई है, बोलने की हिचक खत्म हो गई है। धीरे-धीरे सामान्य बोलचाल की भाषा में इंग्लिश बोलना सीख रहे हैं।',
                'badge'   => 'Spoken English',
            ],
            [
                'name'    => 'Niyati Gupta',
                'name_hi' => 'नियति गुप्ता',
                'role'    => 'Student, Government Senior Secondary School',
                'role_hi' => 'छात्रा, राजकीय उच्च माध्यमिक विद्यालय, बारां',
                'quote'   => 'We never imagined that spoken English would be taught in government schools. It has given us moral strength and broader competitive knowledge.',
                'quote_hi'=> 'सपने में भी नहीं सोचा था कि हमें सरकारी स्कूल में इंग्लिश बोलना सिखाया जाएगा। इंग्लिश स्पोकन क्लास से हमें आत्मबल मिला है और सामान्य ज्ञान भी बढ़ रहा है।',
                'badge'   => 'Career Guidance',
            ],
        ];

        // Verified programme milestones / news items
        $updates = [
            [
                'date'     => '17 August 2026',
                'title'    => 'Gram Shri Mart Inaugurated',
                'title_hi' => 'ग्रामश्री मार्ट का भव्य शुभारंभ',
                'desc'     => 'Gram Shri Rajsakhi Mart formally inaugurated by Hon’ble Chief Minister, Rajasthan to market SHG products directly to citizens and institutions.',
                'desc_hi'  => 'माननीय मुख्यमंत्री, राजस्थान द्वारा ग्रामश्री मार्ट का उद्घाटन; स्वयं सहायता समूह (SHG) के स्थानीय उत्पादों को प्रत्यक्ष बाजार उपलब्ध कराया गया।',
                'category' => 'Saksham Sakhi',
            ],
            [
                'date'     => '15 August 2026',
                'title'    => 'Smart Classes Launched in 12 Centres',
                'title_hi' => 'जिले के 12 सामर्थ्य केंद्रों पर स्मार्ट क्लासेज शुरू',
                'desc'     => 'Technology-enabled two-way video conferencing classes launched across 8 blocks with NTPC CSR infrastructure support.',
                'desc_hi'  => 'एनटीपीसी सीएसआर सहयोग से 8 ब्लॉकों के 12 स्कूलों में हाई-स्पीड इंटरनेट एवं स्मार्ट वीडियो कॉन्फ्रेंसिंग कक्षाओं का शुभारंभ।',
                'category' => 'Samarth Yuva',
            ],
            [
                'date'     => '30 July – 21 September 2026',
                'title'    => '4,917 Children Screened under Swastha Bachpan',
                'title_hi' => 'स्वस्थ बचपन: 4,917 बच्चों की संपूर्ण स्वास्थ्य स्क्रीनिंग',
                'desc'     => 'Comprehensive CBC, height, weight & BMI screening completed in Kishanganj and Shahbad blocks; IFA Pink supplementation continuing.',
                'desc_hi'  => 'किशनगंज व शाहबाद ब्लॉक में माँ-बाड़ी केंद्रों पर 4,917 बच्चों की स्क्रीनिंग व कृमिनाशन पूर्ण; शक्ति दिवस पर सतत निगरानी जारी।',
                'category' => 'Swastha Bachpan',
            ],
        ];

        // Categorized real gallery assets
        $gallery = [
            [
                'image'       => 'images/landing/samarth_yuva_classroom.jpeg',
                'caption'     => 'Live Video Conferencing Class Session at Samarthya Kendra',
                'caption_hi'  => 'सामर्थ्य केंद्र पर लाइव वीडियो कॉन्फ्रेंसिंग क्लास सत्र',
                'category'    => 'samarth-yuva',
                'domain'      => 'Samarth Yuva',
            ],
            [
                'image'       => 'images/landing/samarth_yuva_students.jpg',
                'caption'     => 'Rural students attending online career & English sessions',
                'caption_hi'  => 'डिजिटल कक्षाओं में भाग लेते ग्रामीण विद्यार्थी',
                'category'    => 'samarth-yuva',
                'domain'      => 'Samarth Yuva',
            ],
            [
                'image'       => 'images/landing/swastha_bachpan_1.jpg',
                'caption'     => 'Health worker administering nutrition support at Rani Barod',
                'caption_hi'  => 'रानी बड़ौद में पोषण एवं स्वास्थ्य अनुपूरण वितरण',
                'category'    => 'swastha-bachpan',
                'domain'      => 'Swastha Bachpan',
            ],
            [
                'image'       => 'images/landing/swastha_bachpan_2.jpg',
                'caption'     => 'Maa-Badi screening and growth monitoring activity',
                'caption_hi'  => 'माँ-बाड़ी केंद्र पर बच्चों की स्वास्थ्य जाँच व निगरानी',
                'category'    => 'swastha-bachpan',
                'domain'      => 'Swastha Bachpan',
            ],
            [
                'image'       => 'images/landing/saksham_sakhi_mart.png',
                'caption'     => 'Gram Shri Rajsakhi Mart selling SHG-produced local goods',
                'caption_hi'  => 'ग्रामश्री राजसखी मार्ट: स्वयं सहायता समूह उत्पाद केंद्र',
                'category'    => 'saksham-sakhi',
                'domain'      => 'Saksham Sakhi',
            ],
            [
                'image'       => 'images/landing/saksham_sakhi_collector_visit.png',
                'caption'     => 'District Collector & SP reviewing SHG products at the Mart',
                'caption_hi'  => 'जिला कलक्टर व पुलिस अधीक्षक द्वारा ग्रामश्री मार्ट का अवलोकन',
                'category'    => 'saksham-sakhi',
                'domain'      => 'Saksham Sakhi',
            ],
            [
                'image'       => 'images/landing/news_dainik_bhaskar.jpeg',
                'caption'     => 'Dainik Bhaskar Report on rural students learning Spoken English',
                'caption_hi'  => 'दैनिक भास्कर समाचार: ग्रामीण विद्यार्थी सीख रहे अंग्रेजी व सामान्य ज्ञान',
                'category'    => 'media',
                'domain'      => 'Media & Press',
            ],
            [
                'image'       => 'images/landing/news_disha_asawa.jpeg',
                'caption'     => 'Disha News coverage on Smart Learning Centers in Baran',
                'caption_hi'  => 'दिशा न्यूज़: बारां के सरकारी स्कूल बने स्मार्ट लर्निंग सेंटर',
                'category'    => 'media',
                'domain'      => 'Media & Press',
            ],
        ];

        return view('public.index', compact('stats', 'milestones', 'testimonials', 'updates', 'gallery'));
    }

    /**
     * Public API endpoint for live aggregate statistics (rate limited).
     * Exposes only safe scalar aggregate integers.
     *
     * @return JsonResponse
     */
    public function statistics(): JsonResponse
    {
        $stats = $this->statisticsService->getLiveStats();

        return response()->json([
            'success' => true,
            'data'    => $stats,
        ]);
    }
}
