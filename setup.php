<?php
require_once __DIR__ . '/config.php';

$defaults = [
    'site_name' => 'Israel Sabado Ocampo',
    'location_short' => 'Zamboanga City, PH',
    'hero_badge' => 'Available for opportunities • 22yo • Zamboanga City',
    'hero_title' => 'Building real-world ventures & digital workflows.',
    'hero_intro' => "I'm an entrepreneur and professional combining daily retail management (Kalye Tress Sari-Sari Store), logistics fulfillment (GoGo Xpress), and motorcycle parts sourcing with continuous growth through EPIC START 2 and DynEd C1-Bridge.",
    'snapshot_venture' => 'Kalye Tress Store',
    'snapshot_logistics' => 'GoGo Xpress',
    'snapshot_english' => 'DynEd C1-Bridge',
    'snapshot_coursework' => 'EPIC START 2',
    'age' => '22',
    'highlight1_title' => 'Kalye Tress Retail',
    'highlight1_text' => 'Managing daily retail operations, inventory tracking, and customer service in Zamboanga City.',
    'highlight2_title' => 'Logistics & Sourcing',
    'highlight2_text' => 'GoGo Xpress shipments and motorcycle parts sourcing for Wave Alpha, MIO, and CRF230.',
    'highlight3_title' => 'Gaming & Community',
    'highlight3_text' => 'Active in Roblox development, Mobile Legends, Discord ecosystems, and Google Local Guides.',
    'highlight4_title' => 'Communication',
    'highlight4_text' => 'DynEd C1-Bridge certified English proficiency paired with EPIC START 2 development.',
    'about_subtitle' => 'Entrepreneurial journey, community contributions, and professional profile.',
    'about1_title' => 'Kalye Tress Venture',
    'about1_text' => 'Founder and operator of Kalye Tress Sari-Sari Store in Zamboanga City, managing everyday retail operations, customer relations, cash flow, and inventory cataloging.',
    'about1_tags' => 'Retail, Inventory',
    'about2_title' => 'Logistics & Moto Sourcing',
    'about2_text' => 'Experienced in online selling fulfillment via GoGo Xpress. Motorcycle enthusiast specializing in sourcing parts for Wave Alpha 100, MIO Sporty, and CRF230.',
    'about2_tags' => 'GoGo Xpress, Moto Parts',
    'about3_title' => 'Academics & Language',
    'about3_text' => 'Completed EPIC START 2 coursework for structured problem-solving and professional readiness. Certified DynEd C1-Bridge (CEFR) proficient in English.',
    'about3_tags' => 'EPIC START 2, C1-Bridge',
    'community_title' => 'Community & Online Contributions',
    'community_subtitle' => 'Mapping local businesses, active career profiles, and digital communities.',
    'community1_title' => 'Google Local Guides',
    'community1_text' => 'Contributing reviews, coordinates, and updates for local Zamboanga establishments.',
    'community2_title' => 'Job Seeker Profiles',
    'community2_text' => 'Active professional profiles across LinkedIn and JobStreet for career opportunities.',
    'community3_title' => 'Discord Ecosystem',
    'community3_text' => 'Participating in gaming servers, bot configuration, and community collaboration.',
    'ventures_subtitle' => 'Retail operations, logistics fulfillment, motorcycle sourcing, and digital tools.',
    'venture1_title' => 'Kalye Tress Sari-Sari Store',
    'venture1_status' => 'Active',
    'venture1_text' => 'Neighborhood retail store in Zamboanga City covering daily inventory replenishment, supplier coordination, and bookkeeping.',
    'venture1_tags' => 'Retail Ops, Zamboanga City',
    'venture2_title' => 'GoGo Xpress Fulfillment',
    'venture2_status' => 'Logistics',
    'venture2_text' => 'Streamlined online selling and shipping fulfillment utilizing GoGo Xpress courier services for reliable deliveries.',
    'venture2_tags' => 'Shipping, Order Fulfillment',
    'venture3_title' => 'Motorcycle Component Sourcing',
    'venture3_status' => 'Procurement',
    'venture3_text' => 'Specialized parts identification and sourcing for popular models including Wave Alpha 100, MIO Sporty, and CRF230.',
    'venture3_tags' => 'Wave Alpha 100, MIO Sporty, CRF230',
    'venture4_title' => 'Digital Portals & AI Workflows',
    'venture4_status' => 'Digital',
    'venture4_text' => 'Exploration of digital portals like JAI Portal for media generation and Google Gemini integrations for research and productivity.',
    'venture4_tags' => 'JAI Portal, Google Gemini',
    'skills_subtitle' => 'Capabilities spanning business operations, logistics, digital tools, and communication.',
    'skill1_title' => 'Business Operations',
    'skill1_tags' => 'Retail Management, Inventory Control, Customer Relations, Cash Flow Handling',
    'skill2_title' => 'Logistics & Sourcing',
    'skill2_tags' => 'GoGo Xpress, Online Selling, Wave Alpha Parts, MIO & CRF230',
    'skill3_title' => 'Communication & Tools',
    'skill3_tags' => 'DynEd C1-Bridge, EPIC START 2, Google Gemini AI, Discord & Gaming',
    'contact_subtitle' => 'Reach out for business inquiries, collaborations, or opportunities.',
    'contact_location' => 'Zamboanga City, Philippines',
    'contact_status' => 'Open to Opportunities',
    'linkedin_url' => '#',
    'jobstreet_url' => '#',
    'footer_text' => 'Zamboanga City, Philippines',
];

$insert = $pdo->prepare('INSERT IGNORE INTO site_content (content_key, content_value) VALUES (?, ?)');
foreach ($defaults as $key => $value) {
    $insert->execute([$key, $value]);
}

$adminCount = (int)$pdo->query('SELECT COUNT(*) FROM admins')->fetchColumn();
if ($adminCount === 0) {
    $stmt = $pdo->prepare('INSERT INTO admins (username, password_hash) VALUES (?, ?)');
    $stmt->execute(['admin', password_hash('ChangeMe123!', PASSWORD_DEFAULT)]);
}

echo '<h2>Portfolio setup complete.</h2>';
echo '<p>Default admin login: <strong>admin</strong> / <strong>ChangeMe123!</strong></p>';
echo '<p><strong>Important:</strong> Delete setup.php now, then sign in at <a href="admin.php">admin.php</a> and change the default password.</p>';
