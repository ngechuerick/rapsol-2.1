<?php

namespace App\Http\Controllers;

class ServicesController extends Controller
{
    /**
     * The five areas the services are organised into, in the order they are
     * shown. The wording follows the 2026 company profile. Each has a photo
     * (in public/images/photos) shown beside it on the home page.
     */
    public static function areas(): array
    {
        return [
            'technology' => [
                'title' => 'Technology and Digital',
                'desc'  => 'The core of what we do: the systems, networks and software that organisations run on.',
                'photo' => 'software-development.jpg',
                'photo_alt' => 'Developers working together at a laptop showing code',
            ],
            'consulting' => [
                'title' => 'Business Consulting',
                'desc'  => 'Independent advice and hands-on training that help organisations make good decisions and carry them through.',
                'photo' => 'consulting.jpg',
                'photo_alt' => 'A team in discussion around a meeting room table',
            ],
            'procurement' => [
                'title' => 'Procurement and Supply',
                'desc'  => 'The right equipment and supplies at fair prices, delivered on time and properly documented.',
                'photo' => 'procurement-supply.jpg',
                'photo_alt' => 'A man unpacking delivery boxes',
            ],
            'logistics' => [
                'title' => 'Logistics and Operations',
                'desc'  => 'Moving goods and managing fleets, stock and assets with control and visibility at every step.',
                'photo' => 'logistics-fleet.jpg',
                'photo_alt' => 'Two lorries on a highway',
            ],
            'corporate' => [
                'title' => 'Corporate and Institutional Support',
                'desc'  => 'The everyday services that keep offices, institutions and events running smoothly.',
                'photo' => 'corporate-support.jpg',
                'photo_alt' => 'An audience at a conference watching a speaker on stage',
            ],
        ];
    }

    /**
     * All eleven services, keyed by slug. This one list drives the services
     * page, every service page, the navbar menu, the home page cards, the
     * contact form's tick-boxes and the sitemap.
     *
     * Each service has:
     *   num, slug, area, title
     *   short     one or two sentences; also the search-engine description
     *   problem   the situation the client is in
     *   approach  what we do about it
     *   provide   "What we provide"
     *   benefits  "What it means for you"
     *   suited    who it is for
     *   icon      SVG path(s) for a 24x24 outline icon
     *   photo     file in public/images/photos (licensed stock photography)
     *   photo_alt what the photo shows, for screen readers
     */
    public static function allServices(): array
    {
        $services = [
            [
                'slug'  => 'managed-it-support',
                'area'  => 'technology',
                'title' => 'Managed IT Support and Maintenance',
                'short' => 'A helpdesk and IT team for a predictable monthly fee. We look after your computers, users and systems, and fix problems before they spread.',
                'problem'  => 'When a laptop will not start on the morning of a board meeting, or email stops working during month-end closing, work stops with it. Many organisations cannot justify a full IT department, but they still need people who know their systems, answer quickly and fix problems before they spread.',
                'approach' => 'Our managed IT service gives you that team for a predictable monthly fee. We look after your computers, users and systems, and we keep proper records so that nothing depends on one person\'s memory.',
                'provide' => [
                    'Helpdesk support by phone, email and WhatsApp, with remote assistance and on-site visits',
                    'Preventive maintenance, repairs and upgrades for laptops, desktops, printers and servers',
                    'Microsoft 365 and Google Workspace set-up, licensing, email security and user accounts',
                    'Updates, antivirus and device monitoring so that problems are caught early',
                    'Backup and recovery for files, email and key business systems',
                    'A register of your hardware and software, with warranty and licence tracking',
                    'Laptop and account set-up for new staff, and secure handover when people leave',
                    'A monthly report on support requests, risks and recommended improvements',
                ],
                'benefits' => [
                    'Fewer interruptions and faster fixes',
                    'A fixed monthly cost you can budget for',
                    'Clear records of what you own and what it costs',
                    'One number to call for every IT problem',
                ],
                'suited' => 'Small and medium-sized offices, schools, clinics, NGOs and branch networks that need proper IT support without a full in-house department.',
                'icon'  => '<path d="M9 17.25v1.007a3 3 0 0 1-.879 2.122L7.5 21h9l-.621-.621A3 3 0 0 1 15 18.257V17.25m6-12V15a2.25 2.25 0 0 1-2.25 2.25H5.25A2.25 2.25 0 0 1 3 15V5.25m18 0A2.25 2.25 0 0 0 18.75 3H5.25A2.25 2.25 0 0 0 3 5.25m18 0V12a2.25 2.25 0 0 1-2.25 2.25H5.25A2.25 2.25 0 0 1 3 12V5.25"/>',
                'photo' => 'managed-it-support.jpg',
                'photo_alt' => 'A support technician wearing a headset at a helpdesk',
            ],
            [
                'slug'  => 'networks-cloud-infrastructure',
                'area'  => 'technology',
                'title' => 'Networks, Cloud and ICT Infrastructure',
                'short' => 'Networks, internet links and cloud services designed for local conditions: unreliable power, patchy connectivity and running costs that must stay under control.',
                'problem'  => 'Slow Wi-Fi, a server tucked under someone\'s desk and a single internet line that drops during every power cut are common problems. Each of them costs staff time and puts data at risk.',
                'approach' => 'We design, install and maintain the networks, internet links and cloud services your systems run on, planned for local conditions: unreliable power, patchy connectivity in some areas and the need to keep running costs under control.',
                'provide' => [
                    'Site surveys, network design and structured cabling',
                    'Wired and wireless networks, switches, routers and firewalls',
                    'Connections between branches, secure remote access and backup internet links that switch over automatically',
                    'Power protection, including UPS sizing and backup power for critical equipment',
                    'Server rooms and racks that are tidy, labelled and documented',
                    'Cloud migration and hosting on Microsoft Azure, AWS or Google Cloud, or in Kenyan data centres where data must stay in the country',
                    'Cloud cost reviews that keep monthly bills in line with real use',
                    'Monitoring, maintenance and support once everything is running',
                ],
                'benefits' => [
                    'Reliable connections across offices and branches',
                    'Systems that keep working through power and internet outages',
                    'Room to grow without rebuilding from scratch',
                    'Cloud spending you can predict and control',
                ],
                'suited' => 'New offices and relocations, organisations with several branches, schools and campuses, warehouses, and any organisation moving its systems to the cloud.',
                'icon'  => '<path d="M8.288 15.038a5.25 5.25 0 0 1 7.424 0M5.106 11.856c3.807-3.808 9.98-3.808 13.788 0M1.924 8.674c5.565-5.565 14.587-5.565 20.152 0M12.53 18.22l-.53.53-.53-.53a.75.75 0 0 1 1.06 0Z"/>',
                'photo' => 'networks-cloud.jpg',
                'photo_alt' => 'A technician testing network cables in a cabinet',
            ],
            [
                'slug'  => 'cybersecurity-data-protection',
                'area'  => 'technology',
                'title' => 'Cybersecurity and Data Protection',
                'short' => 'We fix security weaknesses in a sensible order and help you meet Kenya\'s Data Protection Act, 2019 without burying your team in paperwork.',
                'problem'  => 'Many security incidents start with something ordinary: a convincing phishing email, a reused password, an unpatched computer or a lost laptop. At the same time, Kenya\'s Data Protection Act, 2019 requires organisations that handle personal data to protect it properly and, in many cases, to register with the Office of the Data Protection Commissioner.',
                'approach' => 'We help you fix these weaknesses in a sensible order, starting with the risks most likely to hurt you, and meet your legal obligations without burying your team in paperwork.',
                'provide' => [
                    'Security assessments and vulnerability scans for networks, websites and systems',
                    'Penetration testing carried out with qualified specialists',
                    'Set-up and monitoring of firewalls, email protection and endpoint security',
                    'Multi-factor authentication and access control for staff and systems',
                    'Data Protection Act compliance: data mapping, gap assessments, privacy notices, policies and support with registration',
                    'Data protection impact assessments for new systems and projects',
                    'Staff awareness training and simulated phishing exercises',
                    'Incident response support covering containment, recovery and lessons learned',
                ],
                'benefits' => [
                    'Lower risk of fraud, data loss and downtime',
                    'Evidence of compliance for regulators, donors and auditors',
                    'Staff who recognise threats and know how to respond',
                    'A clear, prioritised plan for security spending',
                ],
                'suited' => 'Organisations that hold customer, patient, student or financial data, including SACCOs, microfinance institutions, clinics, schools, NGOs and online businesses.',
                'icon'  => '<path d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z"/>',
                'photo' => 'cybersecurity.jpg',
                'photo_alt' => 'Two engineers reviewing systems beside server racks',
            ],
            [
                'slug'  => 'software-web-app-development',
                'area'  => 'technology',
                'title' => 'Software, Web and App Development',
                'short' => 'Websites, applications and integrations built around how you actually operate, connected to M-Pesa, KRA eTIMS and the systems Kenyan businesses rely on.',
                'problem'  => 'Many organisations still run important work on spreadsheets, paper forms and WhatsApp groups. That works until the business grows, a key person leaves or the auditors ask for records. The right software removes repetitive work and gives you information you can trust.',
                'approach' => 'We design and build websites, applications and integrations around how your organisation actually operates, and we connect them to the payment and tax systems that Kenyan businesses rely on.',
                'provide' => [
                    'Fast, secure websites that are easy to update',
                    'Custom web and mobile applications for operations, sales, field teams and customers',
                    'M-Pesa integration through Safaricom\'s Daraja API for STK Push, paybill, till and bulk payments, with automatic reconciliation',
                    'KRA eTIMS set-up and integration for invoicing, point-of-sale and billing systems, with KRA-approved integrators where required',
                    'USSD, SMS and WhatsApp services for customers, members and field agents',
                    'Microsoft Power Apps and workflow automation for internal processes',
                    'Integration between accounting, ERP, CRM, payment and reporting systems',
                    'Graphic design for brands and marketing materials',
                    'Testing, hosting, maintenance and support after launch',
                ],
                'benefits' => [
                    'Less manual work and fewer errors',
                    'Faster payments and cleaner reconciliation',
                    'Systems your staff and customers find easy to use',
                    'Well-documented software you can build on',
                ],
                'suited' => 'Businesses replacing manual processes, SACCOs and lenders, retailers and distributors, schools, NGOs and start-ups building digital products.',
                'icon'  => '<path d="M17.25 6.75 22.5 12l-5.25 5.25m-10.5 0L1.5 12l5.25-5.25m7.5-3-4.5 16.5"/>',
                'photo' => 'software-development.jpg',
                'photo_alt' => 'Developers working together at a laptop showing code',
            ],
            [
                'slug'  => 'business-systems-asset-management',
                'area'  => 'technology',
                'title' => 'Business Systems and Asset Management',
                'short' => 'Know what you own, where it is and who is using it. Asset tagging and tracking, stock control, and ERP, HR and payroll systems set up for Kenya.',
                'problem'  => 'Knowing what you own, where it is and who is using it sounds simple. For an organisation with hundreds of laptops, vehicles and pieces of equipment spread across several sites, it rarely is. The same is true of stock, staff records and payroll. Without the right systems, managers spend their time chasing information instead of using it.',
                'approach' => 'We implement and support the systems that give you that visibility, from asset tagging and tracking to full ERP, HR and payroll platforms.',
                'provide' => [
                    'Asset tagging with barcode or QR labels, physical verification and a clean asset register',
                    'Asset management software for tracking, assignment, maintenance and depreciation',
                    'Fleet management systems for vehicle tracking, fuel, servicing and driver records',
                    'Inventory and stock control for stores, warehouses and shops',
                    'ERP implementation and support, including Odoo, Microsoft Dynamics 365 Business Central and Sage',
                    'HR and payroll systems set up for Kenyan statutory deductions such as PAYE, NSSF, SHIF and the Affordable Housing Levy',
                    'CRM systems for sales and customer service teams',
                    'Data migration, user training and ongoing support',
                ],
                'benefits' => [
                    'An accurate, audit-ready view of assets and stock',
                    'Less loss, theft and idle equipment',
                    'Payroll and statutory returns you can rely on',
                    'Decisions based on current information',
                ],
                'suited' => 'Organisations with many assets or sites, NGOs accounting for donor-funded equipment, schools and hospitals, distributors and growing companies that have outgrown spreadsheets.',
                'icon'  => '<path d="M9.568 3H5.25A2.25 2.25 0 0 0 3 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 0 0 5.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 0 0 9.568 3Z"/><path d="M6 6h.008v.008H6V6Z"/>',
                'photo' => 'business-systems.jpg',
                'photo_alt' => 'A warehouse worker checking stock on a tablet',
            ],
            [
                'slug'  => 'data-analytics-ai',
                'area'  => 'technology',
                'title' => 'Data, Analytics and AI',
                'short' => 'Turn the data you already have into dashboards and reports people use, with AI applied carefully where it saves real time.',
                'problem'  => 'Many organisations already collect plenty of data in their accounting, sales, HR and programme systems. The difficulty is bringing it together quickly enough to act on it. Reports arrive late, departments quote different numbers and decisions end up resting on instinct.',
                'approach' => 'We help you turn the data you already have into reports and tools that people use, and we apply artificial intelligence carefully, where it saves real time and where your data can be handled responsibly.',
                'provide' => [
                    'Dashboards in Power BI and similar tools for management, finance, sales and programmes',
                    'Data warehouses and automated pipelines that bring separate systems together',
                    'Automated regulatory, board and donor reporting',
                    'Monitoring and evaluation data systems for NGOs and development programmes',
                    'Forecasting and analysis for sales, stock and cash flow',
                    'AI assistants for customer service on WhatsApp and the web, in English and Kiswahili',
                    'Document processing that reads invoices, forms and identity documents automatically',
                    'Data governance, quality checks and responsible AI policies',
                ],
                'benefits' => [
                    'One set of numbers across departments',
                    'Reports that update themselves instead of being rebuilt each month',
                    'Earlier warning of problems and opportunities',
                    'AI that is useful, safe and suited to your data',
                ],
                'suited' => 'Management teams, finance departments, NGOs with reporting obligations, lenders, retailers and distributors, and any organisation holding data it does not yet use.',
                'icon'  => '<path d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 0 1 3 19.875v-6.75ZM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V8.625ZM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V4.125Z"/>',
                'photo' => 'data-analytics-ai.jpg',
                'photo_alt' => 'An analyst reviewing dashboards on two monitors',
            ],
            [
                'slug'  => 'business-technology-consulting',
                'area'  => 'consulting',
                'title' => 'Business and Technology Consulting',
                'short' => 'Advice on which system to buy, how to redesign a process and how to run a project. We recommend what suits you, even when it is not something we sell.',
                'problem'  => 'Growth brings decisions that are hard to get right alone: which system to buy, how to redesign a process, whether to build or outsource, and how to run a project that touches every department. Good advice at the start costs far less than fixing a poor decision later.',
                'approach' => 'Our consultants work alongside your team to understand the problem, test the options and plan realistic next steps. We recommend what suits you, even when it is not something we sell, and we declare any commercial interest.',
                'provide' => [
                    'IT strategy and digital transformation roadmaps',
                    'Business process review and improvement',
                    'Operations advisory to reduce cost, delay and waste',
                    'Financial management and internal controls advisory',
                    'Technology selection, tender specifications and vendor evaluation',
                    'Project management and project office support for system rollouts',
                    'Change management that helps staff adopt new ways of working',
                    'Technology due diligence for investors and partners',
                    'Business continuity and risk planning',
                ],
                'benefits' => [
                    'Decisions based on evidence rather than sales pitches',
                    'Projects that stay closer to time and budget',
                    'Processes that are simpler to run and to audit',
                    'A plan your board and staff understand',
                ],
                'suited' => 'Boards and senior management, growing SMEs, NGOs and donor-funded programmes, public institutions and investors.',
                'icon'  => '<path d="M12 18v-5.25m0 0a6.01 6.01 0 0 0 1.5-.189m-1.5.189a6.01 6.01 0 0 1-1.5-.189m3.75 7.478a12.06 12.06 0 0 1-4.5 0m3.75 2.383a14.406 14.406 0 0 1-3 0M14.25 18v-.192c0-.983.658-1.823 1.508-2.316a7.5 7.5 0 1 0-7.517 0c.85.493 1.509 1.333 1.509 2.316V18"/>',
                'photo' => 'consulting.jpg',
                'photo_alt' => 'A team in discussion around a meeting room table',
            ],
            [
                'slug'  => 'training-capacity-building',
                'area'  => 'consulting',
                'title' => 'Training and Capacity Building',
                'short' => 'Practical training for your staff, at your premises or online, using your own systems and examples wherever we can.',
                'problem'  => 'New systems only pay off when people know how to use them. Skills gaps also show up in quieter ways: staff who avoid the new software, managers who cannot read a dashboard and teams who click on phishing links.',
                'approach' => 'We design practical training for your staff and deliver it at your premises or online, using your own systems and examples wherever we can.',
                'provide' => [
                    'Digital skills training, from computer basics to advanced Microsoft 365, Excel and Google Workspace',
                    'End-user training for new ERP, CRM, payroll and asset systems',
                    'Cybersecurity and data protection awareness for all staff',
                    'Data and reporting skills, including Excel and Power BI',
                    'Briefings for leaders on technology, AI and digital risk',
                    'Project management and process improvement training',
                    'Training of trainers, so that your own champions can support colleagues',
                    'Training needs assessments, course materials and certificates of participation',
                ],
                'benefits' => [
                    'Faster adoption of new systems',
                    'Fewer errors and support calls',
                    'Confident, more productive staff',
                    'Skills that stay in your organisation',
                ],
                'suited' => 'Organisations rolling out new systems, HR and learning teams, NGOs building the capacity of partners, schools and public institutions.',
                'icon'  => '<path d="M4.26 10.147a60.438 60.438 0 0 0-.491 6.347A48.62 48.62 0 0 1 12 20.904a48.62 48.62 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347m-15.482 0a50.636 50.636 0 0 0-2.658-.813A59.906 59.906 0 0 1 12 3.493a59.903 59.903 0 0 1 10.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.717 50.717 0 0 1 12 13.489a50.702 50.702 0 0 1 7.74-3.342M6.75 15a.75.75 0 1 0 0-1.5.75.75 0 0 0 0 1.5Zm0 0v-3.675A55.378 55.378 0 0 1 12 8.443m-7.007 11.55A5.981 5.981 0 0 0 6.75 15.75v-1.5"/>',
                'photo' => 'training.jpg',
                'photo_alt' => 'Colleagues concentrating at computers during a training session',
            ],
            [
                'slug'  => 'procurement-supply',
                'area'  => 'procurement',
                'title' => 'Procurement and Supply',
                'short' => 'We help you specify what you need, source it from reliable suppliers at fair prices and deliver it on time, with the paperwork your auditors require.',
                'problem'  => 'Buying equipment and supplies takes more time than most organisations expect: specifications, quotations, approvals, follow-ups and deliveries that arrive late or incomplete. Get it wrong and you end up with laptops that cannot run your software, or supplies that fail inspection.',
                'approach' => 'We take that work off your hands. We help you specify what you need, source it from reliable suppliers at fair prices and deliver it on time, with the paperwork your finance and audit teams require.',
                'provide' => [
                    'ICT equipment, including laptops, desktops, servers, printers, networking equipment and accessories',
                    'Office equipment, furniture and consumables',
                    'General and specialised supplies for institutions and projects',
                    'Supplier sourcing, comparison of quotations and price negotiation',
                    'Specification advice so that purchases match how they will be used',
                    'Support with tenders, framework agreements and scheduled orders',
                    'Delivery, installation and set-up of equipment',
                    'Delivery notes, warranties and records ready for audit',
                ],
                'benefits' => [
                    'Time saved on sourcing and follow-up',
                    'Equipment that fits its purpose and your budget',
                    'Records that satisfy auditors and donors',
                    'One supplier accountable from order to installation',
                ],
                'suited' => 'Companies, NGOs and projects, schools, hospitals and public institutions that buy regularly or need a supplier they can trust with a specific project.',
                'icon'  => '<path d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272M6 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z"/>',
                'photo' => 'procurement-supply.jpg',
                'photo_alt' => 'A man unpacking delivery boxes',
            ],
            [
                'slug'  => 'logistics-fleet-operations',
                'area'  => 'logistics',
                'title' => 'Logistics, Fleet and Operations',
                'short' => 'We help you plan and control your logistics, combining hands-on coordination on the ground with the technology to see what is happening.',
                'problem'  => 'Getting goods and equipment where they need to be, on time and intact, takes careful planning. Vehicles sit idle or break down, deliveries are hard to track, and stock goes missing somewhere between the warehouse and the customer.',
                'approach' => 'We help you plan and control your logistics, combining hands-on coordination on the ground with the technology to see what is happening.',
                'provide' => [
                    'Transport for goods and equipment through vetted transport partners or your own fleet',
                    'Logistics coordination for projects, distributions and events',
                    'Warehousing and distribution support',
                    'Fleet management covering vehicle tracking, fuel monitoring, servicing schedules and driver records',
                    'Inventory and asset support, including stock counts and reconciliations',
                    'Route planning and delivery scheduling',
                    'Reports on delivery times, costs and vehicle use',
                ],
                'benefits' => [
                    'Deliveries that arrive when promised',
                    'Lower fuel, maintenance and loss costs',
                    'Up-to-date visibility of vehicles and stock',
                    'Less time spent chasing drivers and deliveries',
                ],
                'suited' => 'Distributors and manufacturers, NGOs running relief or programme distributions, organisations with vehicle fleets and projects that move equipment between counties.',
                'icon'  => '<path d="M8.25 18.75a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 0 1-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 0 0-3.213-9.193 2.056 2.056 0 0 0-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 0 0-10.026 0 1.106 1.106 0 0 0-.987 1.106v7.635m12-6.677v6.677m0 4.5v-4.5m0 0h-12"/>',
                'photo' => 'logistics-fleet.jpg',
                'photo_alt' => 'Two lorries on a highway',
            ],
            [
                'slug'  => 'corporate-institutional-support',
                'area'  => 'corporate',
                'title' => 'Corporate and Institutional Support',
                'short' => 'The support services that keep offices, institutions and events running well: supplies, event set-up, cleaning and trained support staff.',
                'problem'  => 'Behind every well-run office, conference and institution are dozens of everyday tasks: supplies to restock, venues to prepare, equipment to set up and spaces to keep clean. Together they shape how clients, staff and visitors experience your organisation.',
                'approach' => 'We provide the support services that keep offices, institutions and events running well, to the same standard at every site.',
                'provide' => [
                    'Corporate supplies, including stationery, branded items, consumables and pantry supplies',
                    'Conference and event support: venue preparation, audio-visual and IT set-up, registration and coordination on the day',
                    'Institutional procurement support: recurring orders, stores management and supplier contracts for schools, hospitals and public bodies',
                    'Outsourced operational support for administrative and facility tasks',
                    'Office, commercial and industrial cleaning, window cleaning and post-construction site clearance',
                    'Trained support staff on flexible contracts',
                ],
                'benefits' => [
                    'Well-organised offices and professional events',
                    'Fewer suppliers to manage',
                    'Support that scales up or down with your needs',
                    'Consistent standards across sites',
                ],
                'suited' => 'Corporate offices, NGOs and development partners, government and public institutions, schools, hospitals and event organisers.',
                'icon'  => '<path d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15M9 21v-3.375c0-.621.504-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125V21"/>',
                'photo' => 'corporate-support.jpg',
                'photo_alt' => 'An audience at a conference watching a speaker on stage',
            ],
        ];

        $out = [];
        foreach ($services as $i => $service) {
            $out[$service['slug']] = ['num' => str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT)] + $service;
        }

        return $out;
    }

    /**
     * Addresses of service pages from before the 2026 profile, and the page
     * that replaced each. Old links and search results are sent on with a
     * permanent redirect instead of landing on "page not found".
     */
    public static function retiredSlugs(): array
    {
        return [
            'app-development'     => 'software-web-app-development',
            'seo'                 => 'software-web-app-development',
            'ui-ux-design'        => 'software-web-app-development',
            'ai-integration'      => 'data-analytics-ai',
            'asset-management'    => 'business-systems-asset-management',
            'tech-consulting'     => 'business-technology-consulting',
            'business-consulting' => 'business-technology-consulting',
            'hardware-consulting' => 'managed-it-support',
        ];
    }

    /**
     * Show the services index page.
     */
    public function index()
    {
        return view('services', [
            'areas'    => self::areas(),
            'services' => self::allServices(),
        ]);
    }

    /**
     * Show an individual service page.
     */
    public function show(string $slug)
    {
        $all = self::allServices();

        if (isset(self::retiredSlugs()[$slug])) {
            return redirect()->route('services.show', self::retiredSlugs()[$slug], 301);
        }

        $service = $all[$slug] ?? null;

        abort_if(!$service, 404);

        // Up to three other services: the same area first, then the rest.
        $related = collect($all)
            ->reject(fn (array $s) => $s['slug'] === $slug)
            ->sortBy(fn (array $s) => $s['area'] === $service['area'] ? 0 : 1)
            ->take(3)
            ->values()
            ->all();

        return view('service-detail', [
            'service' => $service,
            'area'    => self::areas()[$service['area']],
            'related' => $related,
        ]);
    }
}
