<?php

// 1 Aralık 2026 içerik güncellemesi: yeni bölümler, SEO başlık/açıklamaları ve İngilizce içerik.
// İngilizce bölümler, Türkçe bölümlerle aynı sırayı izler (görseller Türkçe bölümden gelir).

$p = fn (string ...$paras) => implode('', array_map(fn ($t) => '<p>'.$t.'</p>', $paras));

$gotransfer = '<a href="https://gotransfertr.com" target="_blank" rel="noopener">gotransfertr.com</a>';
$sds = '<a href="https://sdscyprus.com/tr/" target="_blank" rel="noopener">sdscyprus.com</a>';
$sdsEn = '<a href="https://sdscyprus.com/en/" target="_blank" rel="noopener">sdscyprus.com</a>';

return [
    // Türkçe sayfalara eklenen yeni bölümler: [hizmet => [[sonrasına eklenecek bölüm başlığı, başlık, metin]]]
    'new_sections' => [
        'kongre-hizmetleri' => [
            ['Stand, Karşılama Deski & Yönlendirme', 'Fuar ve Kongre Standları (SDS Cyprus)', $p(
                'Grup şirketimiz SDS Cyprus (Stand Design Solutions), Kuzey Kıbrıs, Türkiye ve yurt dışındaki fuar ve kongreleriniz için stand tasarımı, üretimi, kiralaması, lojistiği ve kurulumunu tek elden yürütür.',
                'Markanıza özel 3D stand tasarımı, ada standlar, modüler ve light box stand sistemleri, dijital kürsüler, sahne ve backdrop çözümleri ile roll-up, branda ve folyo baskıları kendi atölyemizde hazırlıyor, etkinlikten önce eksiksiz teslim ediyoruz. Yaklaşık 25 yıllık deneyimimizle etkinlik boyunca sahada teknik destek veriyoruz.',
                'Proje örnekleri ve teklif için: '.$sds
            )],
        ],
        'transfer-hizmetleri' => [
            [null, 'Havalimanı VIP Transfer (GoTransfer TR)', $p(
                'GoTransfer TR, STOA Travel’ın havalimanı transfer hizmetidir. Adana, Adıyaman, Diyarbakır, Gaziantep, Hatay, Kahramanmaraş, Malatya, Mardin, Mersin ve Şanlıurfa havalimanlarından şehir merkezlerine ve ilçelere kendi aracımız ve şoförümüzle transfer yapıyoruz.',
                'Fiyatlar sabittir; yakıt, otoyol ve köprü ücretleri ile KDV dahildir. Uçuşunuzu takip ediyor, rötar olursa ücretsiz bekliyoruz. Transfer saatinden 24 saat öncesine kadar ücretsiz iptal edebilirsiniz. Sedan ve Mercedes-Benz Vito VIP araç seçenekleri, 8-16 kişilik gruplar için Sprinter araçlarımız vardır.',
                'Fiyatınızı görmek ve online rezervasyon yapmak için: '.$gotransfer
            )],
            [null, 'Şoförlü Araç Kiralama ve Kurumsal Transfer', $p(
                '4 saat, 8 saat, 12 saat veya günlük şoförlü araç kiralayabilirsiniz. Kongre, sempozyum ve fuar heyetleriniz için havalimanı, otel ve salon arasında planlı grup taşıması yapıyor, VIP misafirlerinizi isim tabelasıyla karşılıyoruz.',
                'Tüm hizmetlerimiz UAB D2 yetki belgesi ve TÜRSAB güvencesiyle verilir; firmalar için kurumsal e-fatura düzenlenir. Teklif için bizi arayabilir ya da '.$gotransfer.' adresinden bilgi alabilirsiniz.'
            )],
        ],
    ],

    // SEO başlıkları ve açıklamaları (Türkçe)
    'meta' => [
        'kongre-hizmetleri' => ['Kongre ve Toplantı Organizasyonu | Hatay, Gaziantep, Adana | STOA Travel', 'Hatay, Gaziantep, Adana ve Mersin’de kongre organizasyonu: personel, ses, ışık, projeksiyon, sahne, stand, baskı, catering ve transfer tek elden.'],
        'rehber-ve-tur-hizmetleri' => ['Rehber ve Tur Hizmetleri | Kültür, Yurt Dışı ve Gurme Turları | STOA Travel', 'Hatay, Gaziantep ve Adana kalkışlı kültür turları, yurt dışı turlar, gurme turları ve kişiye özel turlar. Bölgeyi bilen rehberler ve seyahat sigortası.'],
        'otel-hizmetleri' => ['Otel Rezervasyonu | Tatil, Şehir, Balayı ve Kıbrıs Otelleri | STOA Travel', 'Yurt içi tatil ve şehir otelleri, yurt dışı otel rezervasyonu, balayı otelleri ve Kıbrıs otellerinde erken rezervasyon fırsatları. Hemen bilgi alın.'],
        'vize-hizmetleri' => ['Vize Hizmetleri | Ticari, Turistik ve Öğrenci Vizesi | STOA Travel', 'Hatay ve Gaziantep’te ticari, turistik ve öğrenci vizesi başvurularınızı vize departmanımız yürütür. Evrak ve randevu süreçlerinde destek.'],
        'ucak-bileti-hizmetleri' => ['Uçak Bileti | IATA Acentesi STOA Travel', 'IATA acentesi STOA Travel’dan yurt içi ve yurt dışı uçak bileti. Birçok havayolunun direkt ve aktarmalı uçuşları, uygun fiyatlar ve hızlı rezervasyon.'],
        'transfer-hizmetleri' => ['Transfer Hizmetleri | Havalimanı VIP Transfer ve Araç Tahsisi | STOA Travel', 'Hatay, Gaziantep, Adana ve Mersin’de otobüs, midibüs, VIP ve binek araç tahsisi; GoTransfer TR ile 10 havalimanından sabit fiyatlı VIP transfer.'],
    ],
    'page_meta' => [
        'hakkimizda' => ['Hakkımızda | STOA Travel & Organizasyon', 'STOA Travel & Organizasyon: Gaziantep’te A Grubu seyahat acentesi (TÜRSAB 12818) ve IATA acentesi. Kongre, tur, otel, vize, uçak bileti ve transfer.'],
        'grup-sirketleri' => ['Grup Şirketlerimiz | SDS Cyprus ve GoTransfer TR | STOA Travel', 'STOA Travel grup şirketleri: fuar ve kongre standları için SDS Cyprus, havalimanı VIP transfer için GoTransfer TR.'],
        'iletisim' => ['İletişim | STOA Travel & Organizasyon', 'STOA Travel & Organizasyon iletişim: Sanko Park AVM, Şehitkamil/Gaziantep. Telefon +90 530 997 72 77, e-posta info@stoatravel.com.'],
    ],

    'hakkimizda_body' => $p(
        'Stoa Travel ve Organizasyon Hizmetleri Ltd. Şti., Gaziantep’te A Grubu seyahat acentesi (TÜRSAB belge no 12818) ve IATA acentesi olarak faaliyet gösterir.',
        'Hatay, Gaziantep, Adana ve Mersin bölgesinde kongre ve toplantı organizasyonu, grup transferi, yurt içi ve yurt dışı tur, otel, vize ve uçak bileti hizmetleri sunar. Grup şirketlerimiz SDS Cyprus ile fuar ve kongre standlarını, GoTransfer TR ile havalimanı transferlerini de tek elden yönetiyoruz.',
        'Stoa, Antik Yunan mimarisinde agoranın yanında yer alan, üstü kapalı, sütunlu galeridir.'
    ),

    // Grup şirketleri (logo yolu: uploads diski)
    'brands' => [
        'sds-cyprus' => ['SDS Cyprus', 'https://sdscyprus.com/tr/', 'Fuar ve Kongre Standları', 'Exhibition and Congress Stands', 'media/brands/sds-cyprus.svg', '#0F2448', 10],
        'gotransfertr.com' => ['GoTransfer TR', 'https://gotransfertr.com', 'Havalimanı VIP Transfer', 'Airport VIP Transfers', 'media/brands/gotransfertr.svg', '#1B2A4A', 20],
    ],
    'hide_brands' => ['turunual.com', 'otelinial.com', 'hatayvize.com', 'visithty.com'],

    // İngilizce sayfalar
    'pages_en' => [
        'hakkimizda' => [
            'slug' => 'about-us', 'title' => 'About Us', 'subtitle' => 'Stoa Travel & Organization Services Ltd.',
            'meta_title' => 'About Us | STOA Travel & Organization',
            'meta_description' => 'STOA Travel & Organization: A-Group travel agency (TÜRSAB 12818) and IATA agent in Gaziantep. Congresses, tours, hotels, visas, flights and transfers.',
            'content' => [['type' => 'text', 'data' => ['body' => $p(
                'Stoa Travel & Organization Services Ltd. is an A-Group travel agency (TÜRSAB licence no. 12818) and IATA-accredited agent based in Gaziantep, Türkiye.',
                'We organise congresses and meetings, group transfers, domestic and international tours, hotel stays, visa applications and flight tickets across Hatay, Gaziantep, Adana and Mersin. Through our group companies we also deliver exhibition and congress stands (SDS Cyprus) and airport transfers (GoTransfer TR).',
                'A stoa is a covered, colonnaded walkway that stood beside the agora in ancient Greek architecture.'
            )]]],
        ],
        'grup-sirketleri' => [
            'slug' => 'group-companies', 'title' => 'Group Companies', 'subtitle' => 'Our online services',
            'meta_title' => 'Group Companies | SDS Cyprus and GoTransfer TR | STOA Travel',
            'meta_description' => 'STOA Travel group companies: SDS Cyprus for exhibition and congress stands, GoTransfer TR for fixed-price airport VIP transfers.',
            'content' => [],
        ],
        'iletisim' => [
            'slug' => 'contact', 'title' => 'Contact', 'subtitle' => 'Get in touch for quotes and information',
            'meta_title' => 'Contact | STOA Travel & Organization',
            'meta_description' => 'Contact STOA Travel & Organization: Sanko Park Mall, Şehitkamil/Gaziantep, Türkiye. Phone +90 530 997 72 77, email info@stoatravel.com.',
            'content' => [],
        ],
    ],

    // İngilizce hizmet sayfaları (bölümler Türkçe sayfadaki sırayla)
    'services_en' => [
        'kongre-hizmetleri' => [
            'slug' => 'congress-services', 'title' => 'Congress Services', 'card_title' => "congress\nservices",
            'subtitle' => 'Our Congress Organisation Services',
            'meta_title' => 'Congress & Meeting Organisation in Hatay, Gaziantep and Adana | STOA Travel',
            'meta_description' => 'Congress organisation in Hatay, Gaziantep, Adana and Mersin: staff, sound, lighting, projection, stage, stands, printing, catering and transfers.',
            'sections' => [
                ['Operations Planning & Project Support', $p('For meetings and congresses in Hatay (Antakya), Gaziantep, Adana and Mersin, our young, dynamic and friendly team is your local partner.', 'From the first preparations to the closing day, we support you operationally at every step: planning and budgeting, identifying requirements and preparing programmes, either on your behalf or together with you.')],
                ['Part-time Staff', $p('We select the right staff for your event on the days you need them, brief the team in advance and hold training meetings so that everyone is informed and motivated.', 'Our part-time staff make a real difference with their friendly attitude, attention to your guests, experience and sense of responsibility. Social security procedures for all staff are handled by us and invoiced to you.')],
                ['Sound Systems', $p('We supply all technical equipment locally, saving you significant transport, travel and accommodation costs.', 'For meetings, galas, cocktails, concerts and any event that needs sound, we install a system that fits your needs and take care of everything for a flawless event.')],
                ['Projection Systems', $p('Projectors, LED walls, plasma screens, balloon screens and fog screens: we install the projection solution that makes your event effective.')],
                ['Lighting Systems', $p('Stage and venue lighting for congresses, meetings, galas, cocktails and concerts, designed to give your event the right atmosphere.')],
                ['Computer & Network Systems', $p('Computers, tablets and network systems for meeting, registration and information areas, with technical staff on request to run them.')],
                ['Other Technical Equipment', $p('Indoor and outdoor generator rental and office equipment such as photocopiers, printers and laptops. We can also provide podiums, stages and dance floors.')],
                ['Decoration', $p('Table and chair decoration options for galas and cocktails, indoors or outdoors.')],
                ['Stage Design', $p('Stages built to the size and specification you need for meetings, launches, concerts, galas and congresses, turning your event into a show.')],
                ['Stands, Welcome Desks & Signage', $p('Welcome desks, backdrops, info desks, directional boards and stands for associations and companies, produced locally to keep your costs down.')],
                ['Exhibition & Congress Stands (SDS Cyprus)', $p('Our group company SDS Cyprus (Stand Design Solutions) handles stand design, production, rental, logistics and installation for exhibitions and congresses in North Cyprus, Türkiye and abroad.', 'Custom 3D stand designs, island stands, modular and light box systems, digital lecterns, stage sets and backdrops, roll-ups and prints are built in our own workshop and delivered complete before your event, with on-site technical support throughout. Portfolio and quotes: '.$sdsEn)],
                ['Printed Materials', $p('Promotional items, bags, badges, meeting booklets, congress newspapers, brochures and programme books, as well as plaques, trophies and table flags for meetings and galas.')],
                ['Tours & Guiding', $p('Easy access to tour programmes and professional guides during your event.')],
                ['Restaurants & Catering', $p('We book local restaurants suited to your group size at the best price and conditions and prepare your menus. With the necessary permits, we also provide catering with quality staff at special venues in the region.')],
                ['Concert Organisation', $p('A music programme tailored to your group, taking into account age, background and profession.')],
                ['Gifts for Your Guests', $p('Sourcing, packing and distributing local gifts for congress and meeting participants.')],
                ['Workshops & Activities', $p('Special workshops for your guests, including Antakya mosaic (1 hour), Antakya laurel soap, Antakya künefe and Gaziantep glass workshops.')],
            ],
        ],
        'rehber-ve-tur-hizmetleri' => [
            'slug' => 'guide-and-tour-services', 'title' => 'Guide and Tour Services', 'card_title' => "guide &\ntour services",
            'subtitle' => 'Our Guide & Tour Services',
            'meta_title' => 'Guided Tours | Cultural, International and Food Tours | STOA Travel',
            'meta_description' => 'Cultural tours from Hatay, Gaziantep and Adana, international tours, food tours and tailor-made trips with local guides and travel insurance.',
            'sections' => [
                ['Domestic Cultural Tours', $p('As general sales agent for Jolly Tur, we book all of their tours departing from Hatay, Mersin, Gaziantep, Adana and Kahramanmaraş, by phone or at our office.', 'Cultural tours are the practical way to discover Türkiye’s history, cuisine and nature: day trips, weekend breaks and longer routes such as Cappadocia, the Aegean villages, the Black Sea and the GAP region, all with experienced guides and detailed programmes at affordable prices.')],
                ['International Tours', $p('We also book Jolly Tur’s international tours departing from Hatay, Mersin, Gaziantep, Adana and Istanbul.', 'Visa-free destinations, European city tours, all-inclusive packages, honeymoon tours and New Year trips are organised by experienced teams with contracted hotels and transport, so you can simply enjoy the journey. Early booking brings better prices.', 'Visa and passport rules change from time to time; please check the latest requirements with us before you travel.')],
                ['Regional & Food Tours', $p('Hatay, Gaziantep and Adana are famous for their cuisine. Discover tepsi kebab, künefe and muhammara in Hatay; baklava, ali nazik and beyran in Gaziantep; and the Adana kebab and şalgam of Adana on a gourmet tour planned around your interests. Call us and we will prepare your food tour.')],
                ['Boutique & Tailor-made Tours', $p('Prefer not to travel with a tour group? Tell us where you want to go, or let us choose together, and our travel experts will plan every detail of your private trip, from Hatay, Mersin, Gaziantep, Şanlıurfa, Mardin and Adana to destinations around the world.')],
                ['Guiding & Travel Insurance', $p('We meet all legal requirements for vehicles and documents on our private tours and work with the best local guides in Hatay, Mersin, Gaziantep, Şanlıurfa, Mardin, Adana and Kahramanmaraş, so you save on guide and driver accommodation and benefit from local knowledge.', 'Domestic and international travel insurance is available from our insurance department; contact our sales team for a package that suits you.')],
            ],
        ],
        'otel-hizmetleri' => [
            'slug' => 'hotel-services', 'title' => 'Hotel Services', 'card_title' => "hotel\nservices",
            'subtitle' => 'Our Hotel Services',
            'meta_title' => 'Hotel Booking | Resort, City, Honeymoon and Cyprus Hotels | STOA Travel',
            'meta_description' => 'Resort and city hotels in Türkiye, international hotel bookings, honeymoon hotels and early-booking deals for North Cyprus hotels.',
            'sections' => [
                ['Holiday Hotels in Türkiye', $p('Swim in blue-flag seas, relax in green nature and enjoy Türkiye’s best resorts in Antalya, Bodrum, Marmaris, Fethiye, Alanya and Alaçatı. Call us on 0326 502 00 06 or visit our office to speak to our travel consultants.', 'With early booking you can stay in all-inclusive hotels, holiday villages and boutique hotels at prices well below the season rates, with flexible payment options.')],
                ['City Hotels in Türkiye', $p('Centrally located city hotels across Türkiye for business trips, weekend breaks, thermal stays and ski holidays, with room-only, bed and breakfast, half board, full board and all-inclusive options.')],
                ['International Hotel Booking', $p('Working with 14 global suppliers, we offer quality corporate hotels worldwide and 24/7 online and offline booking for a comfortable business trip.')],
                ['Honeymoon Hotels', $p('From tropical islands such as the Maldives, Phuket and the Seychelles to romantic cities like Rome, Paris and Venice, or Cappadocia, Antalya and Uludağ at home, we help you plan a perfect honeymoon.', 'Many hotels offer honeymoon suites, room decoration, breakfast in the room, early check-in and late check-out. Book early to secure the best prices.')],
                ['North Cyprus Hotels', $p('Kyrenia (Girne), Famagusta (Gazimağusa), Bafra and Nicosia (Lefkoşa) offer all-inclusive resorts, casino hotels, spa hotels and family-friendly hotels for every budget.', 'The season in Cyprus starts earlier and ends later than in Türkiye. Early booking, flexible payment and flight-inclusive packages from Hatay, Gaziantep and Adana help you enjoy the island for less. Turkish citizens can enter North Cyprus with a new-type ID card.')],
            ],
        ],
        'vize-hizmetleri' => [
            'slug' => 'visa-services', 'title' => 'Visa Services', 'card_title' => "visa\nservices",
            'subtitle' => 'Our Visa Services',
            'meta_title' => 'Visa Services | Business, Tourist and Student Visas | STOA Travel',
            'meta_description' => 'Our visa department handles business, tourist and student visa applications for travellers in Hatay and Gaziantep, including documents and appointments.',
            'sections' => [
                ['Business Visas', $p('For business owners and employees in Hatay travelling to trade fairs, business meetings or trade visits in countries that require a visa, our visa department handles the application process.', 'More information online: <a href="https://hatayvize.com" target="_blank" rel="noopener">hatayvize.com</a>')],
                ['Tourist Visas', $p('Our visa department handles tourist visa applications for your trips abroad. Please contact the Stoa visa department for details.')],
                ['Student Visas', $p('For studying or attending courses abroad, our visa department handles the student visa application. Please contact the Stoa visa department for details.')],
            ],
        ],
        'ucak-bileti-hizmetleri' => [
            'slug' => 'flight-ticket-services', 'title' => 'Flight Ticket Services', 'card_title' => "flight ticket\nservices",
            'subtitle' => 'Our Flight Ticket Services',
            'meta_title' => 'Flight Tickets | IATA Agent STOA Travel',
            'meta_description' => 'Domestic and international flight tickets from IATA agent STOA Travel: direct and connecting flights from many airlines at competitive fares.',
            'sections' => [
                ['Affordable Flight Tickets', $p('As an IATA-accredited agent, STOA Travel helps you fly anywhere in Türkiye or the world at a good price, comparing direct and connecting flights from many airlines in one place.', 'Tips for cheaper fares: book 4–10 weeks ahead, stay flexible on dates and airports, prefer midweek and early-morning flights, and travel outside peak periods such as school holidays, New Year and religious holidays.', 'Promotional fares are cheaper but usually cannot be changed or refunded, so choose them only when your plans are certain. Contact us for the best options for your trip.')],
            ],
        ],
        'transfer-hizmetleri' => [
            'slug' => 'transfer-services', 'title' => 'Transfer Services', 'card_title' => "transfer\nservices",
            'subtitle' => 'Our Transfer Services',
            'meta_title' => 'Transfers | Airport VIP Transfers and Vehicle Hire | STOA Travel',
            'meta_description' => 'Coach, midibus, VIP and car hire with driver in Hatay, Gaziantep, Adana and Mersin, plus fixed-price airport VIP transfers from 10 airports with GoTransfer TR.',
            'sections' => [
                ['Coach Hire & Transfers', $p('Coaches for your events in Hatay, Gaziantep, Adana and Mersin, with D2 licence, 40, 46 and 50 seat options, fridge and coffee and tea machine. Contact our sales team for prices.')],
                ['Midibus Hire & Transfers', $p('Midibuses with D2 licence, 27, 31 and 35 seat options, fridge and coffee and tea machine. Contact our sales team for prices.')],
                ['VIP Vehicle Hire & Transfers', $p('VIP vehicles with D2 licence, 4, 9 and 10 seat options, fridge, coffee and tea machine and VIP interior. Contact our sales team for prices.')],
                ['Car Hire & Transfers', $p('Cars with driver for your guests and teams in Hatay, Gaziantep, Adana and Mersin. Contact our sales team for prices.')],
                ['Airport VIP Transfers (GoTransfer TR)', $p('GoTransfer TR is STOA Travel’s airport transfer service, with our own vehicles and drivers at Adana, Adıyaman, Diyarbakır, Gaziantep, Hatay, Kahramanmaraş, Malatya, Mardin, Mersin and Şanlıurfa airports.', 'Fixed prices including fuel, motorway and bridge tolls and VAT; flight tracking and free waiting if your flight is delayed; free cancellation up to 24 hours before pick-up. Sedan, Mercedes-Benz Vito VIP and Sprinter (8–16 passengers) options. See prices and book online at '.$gotransfer.'.')],
                ['Chauffeur Hire & Corporate Transfers', $p('Hire a car with driver for 4, 8 or 12 hours or by the day. We move congress, symposium and trade-fair delegations between airport, hotel and venue and welcome VIP guests with a name sign. Licensed (UAB D2, TÜRSAB) with corporate e-invoicing. Ask us for a quote or visit '.$gotransfer.'.')],
            ],
        ],
    ],
];
