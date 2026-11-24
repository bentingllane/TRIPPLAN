<?php

namespace Database\Seeders;

use App\Models\TouristDestination;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Throwable;

class TouristDestinationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $entranceFees = [
            'intramuros' => 'Free to enter the district; Fort Santiago: ₱75 adult, ₱50 student/senior',
            'rizal-park' => 'Free',
            'national-museum-of-natural-history' => 'Free',
            'ayala-museum' => '₱650 adult; discounts available',
            'quezon-memorial-circle' => 'Free park entry; shrine admission may apply',
            'mount-pulag' => 'From ₱655 per Filipino hiker; registration and guide fees vary',
            'batad-rice-terraces' => 'Environmental fee: about ₱50; guide fees extra',
            'sumaguing-cave' => 'Guide fee: about ₱800 per group; local fees may apply',
            'paoay-church' => 'Free church entry; donations welcome',
            'vigan-heritage-village' => 'Free to walk around; museum fees vary',
            'hundred-islands-national-park' => 'Environmental fee: about ₱100; boat rental extra',
            'callao-cave' => 'About ₱50; local guide fee extra',
            'ditumabo-mother-falls' => 'Environmental fee: about ₱30; guide fee extra',
            'mount-samat-national-shrine' => 'About ₱30',
            'barasoain-church' => 'Free church entry; museum fee may apply',
            'minalungao-national-park' => 'Environmental fee: about ₱100; activities extra',
            'anawangin-cove' => 'About ₱50 environmental fee; boat and camping extra',
            'las-casas-filipinas-de-acuzar' => 'Day tour from about ₱1,500; package rates vary',
            'aguinaldo-shrine' => 'Free',
            'pagsanjan-falls' => 'Boat tour from about ₱1,500 per person; rates vary',
            'hinulugang-taktak' => 'About ₱50',
            'apo-reef-natural-park' => 'Park and boat fees vary; arrange through Sablayan tourism office',
            'puerto-princesa-underground-river' => 'About ₱500 including standard fees; transport extra',
            'el-nido-and-bacuit-bay' => '₱200 environmental fee; island-hopping tours extra',
            'tubbataha-reefs-natural-park' => 'Liveaboard packages required; prices vary by operator',
            'cagsawa-ruins' => 'About ₱50 adult; rates may change',
            'butuan-national-museum' => 'Free admission',
            'national-museum-of-fine-arts' => 'Free admission; check visitor guidelines before group visits',
            'bencab-museum' => 'Admission from PHP 200; confirm current rates with the museum',
            'pinto-art-museum' => 'Admission fee applies; confirm current rates with the museum',
            'the-farm-at-san-benito' => 'Spa and day-visit rates vary by treatment and package',
            'nurture-wellness-village' => 'Spa and day-visit rates vary by treatment and package',
            'luljettas-hanging-gardens-spa' => 'Day packages from about PHP 1,399; confirm current rates directly with the venue',
            'magpupungko-rock-pools' => 'Local entrance and parking fees may apply; confirm locally',
            'kalanggaman-island' => 'Environmental and boat fees vary; confirm with the local tourism office',
            'fort-san-pedro' => 'Entrance fee may apply; check current rates locally',
            'rizal-shrine-dapitan' => 'Check current visitor information with the NHCP museum',
            'mount-ulap' => 'Registration, guide, and environmental fees vary by itinerary',
            'mount-pinatubo' => 'Guided 4x4 and registration fees vary by operator',
            'osmena-peak' => 'Local guide and environmental fees may apply; confirm locally',
        ];

        $regions = [
            'National Capital Region' => ['national-capital-region', [
                ['National Museum of Fine Arts', null, 'Manila', 'Art Museums & Galleries', 'A national museum with galleries of Philippine paintings, sculpture, and visual art.', 'The National Museum of Fine Arts in Ermita, Manila presents works from the National Fine Arts Collection and is part of the National Museum of the Philippines.'],
                ['Intramuros', null, 'Manila', 'Historical & Heritage', 'A historic walled district with Spanish-era landmarks and museums.', 'Intramuros is Manila’s historic walled city and home to heritage streets, churches, museums, and Fort Santiago.'],
                ['Rizal Park', null, 'Manila', 'Historical & Heritage', 'A landmark urban park beside Manila Bay and the National Museum complex.', 'Rizal Park is a major civic and historical park in central Manila, named for national hero José Rizal.'],
                ['National Museum of Natural History', null, 'Manila', 'Museums & Culture', 'A national museum presenting the Philippines’ natural history and biodiversity.', 'The National Museum of Natural History is part of the National Museum of the Philippines complex in Manila.'],
                ['Binondo Chinatown', null, 'Manila', 'Cultural Attractions', 'A historic commercial district known for Filipino-Chinese heritage and food.', 'Binondo is Manila’s historic Chinatown and a long-standing center of Filipino-Chinese culture and commerce.'],
                ['The Manila Hotel', null, 'Manila', 'Hotels & Resorts', 'A historic hotel beside Rizal Park and Manila Bay, with dining and city-stay options.', 'The Manila Hotel is a landmark hotel in Manila and a convenient base for exploring nearby Philippine history and culture.'],
                ['Ayala Museum', null, 'Makati City', 'Museums & Culture', 'A museum featuring Philippine history, art, and cultural collections.', 'Ayala Museum is a privately operated museum in Makati with exhibitions on Philippine history, art, and culture.'],
                ['Quezon Memorial Circle', null, 'Quezon City', 'Nature & Parks', 'A national park and memorial complex in the heart of Quezon City.', 'Quezon Memorial Circle is a public park surrounding the Quezon Memorial Shrine in Quezon City.'],
            ]],
            'Cordillera Administrative Region' => ['cordillera-administrative-region', [
                ['Mount Ulap', 'Benguet', 'Itogon', 'Mountains & Hiking', 'A scenic Cordillera trek with grasslands, pine forest, and mountain viewpoints.', 'Mount Ulap is a popular hiking destination in Benguet. Follow current registration, guide, trail, and weather advisories before hiking.'],
                ['BenCab Museum', 'Benguet', 'Tuba', 'Art Museums & Galleries', 'A Baguio-area art museum featuring Filipino contemporary art and Cordillera collections.', 'BenCab Museum is on Asin Road in Tuba, Benguet, with galleries for Filipino contemporary art and Cordillera culture. Check its official visitor information before traveling.'],
                ['Kaparkan Falls', 'Abra', 'Tineg', 'Waterfalls', 'A multi-tiered limestone waterfall system in Abra.', 'Kaparkan Falls is a seasonal cascade of limestone terraces in the municipality of Tineg.'],
                ['Lussok Cave and Underground River', 'Apayao', 'Luna', 'Caves', 'A cave and underground river destination in Apayao.', 'Lussok Cave and Underground River is among the natural cave attractions promoted in Apayao.'],
                ['Mount Pulag', 'Benguet', 'Kabayan', 'Mountains & Hiking', 'A high mountain landscape and protected area in the Cordillera.', 'Mount Pulag is a protected mountain landscape in Benguet and a prominent highland destination.'],
                ['Batad Rice Terraces', 'Ifugao', 'Banaue', 'Cultural Landscapes', 'A UNESCO-listed terrace cluster set around a traditional Ifugao village.', 'The Batad cluster is one of the five inscribed clusters of the Rice Terraces of the Philippine Cordilleras.'],
                ['Buscalan Village', 'Kalinga', 'Tinglayan', 'Cultural Attractions', 'A highland community in Kalinga known for indigenous cultural traditions.', 'Buscalan is a barangay in Tinglayan, Kalinga, and part of the Cordillera highland cultural landscape.'],
                ['Sumaguing Cave', 'Mountain Province', 'Sagada', 'Caves', 'A limestone cave attraction in Sagada.', 'Sumaguing Cave is a natural cave destination in Sagada, Mountain Province.'],
                ['Baguio City', 'Benguet', 'Baguio City', 'Cities & Urban Attractions', 'A highland city and regional center surrounded by Cordillera mountain scenery.', 'Baguio is the Cordillera regional center and a highland city with parks, museums, and cultural attractions.'],
            ]],
            'Ilocos Region' => ['ilocos-region', [
                ['Paoay Church', 'Ilocos Norte', 'Paoay', 'Churches & Heritage', 'A UNESCO-listed Baroque church in Ilocos Norte.', 'The Church of San Agustin in Paoay is part of the UNESCO-listed Baroque Churches of the Philippines.'],
                ['Vigan Heritage Village', 'Ilocos Sur', 'Vigan City', 'Historical & Heritage', 'A UNESCO-listed historic city with preserved colonial-era streets.', 'The Historic City of Vigan is recognized by UNESCO for its preserved urban heritage and architecture.'],
                ['Urbiztondo Surfing Area', 'La Union', 'San Juan', 'Beaches & Islands', 'A well-known coastal surfing area in San Juan, La Union.', 'San Juan’s Urbiztondo area is a coastal destination associated with surfing and beach tourism.'],
                ['Hundred Islands National Park', 'Pangasinan', 'Alaminos City', 'Beaches & Islands', 'A national park of islands and marine landscapes in Lingayen Gulf.', 'Hundred Islands National Park is located off Alaminos City in Pangasinan.'],
            ]],
            'Cagayan Valley' => ['cagayan-valley', [
                ['Basco Lighthouse', 'Batanes', 'Basco', 'Historical & Heritage', 'A lighthouse and viewpoint in the Batanes provincial capital.', 'Basco Lighthouse stands on Naidi Hills and overlooks Basco and the surrounding coastline.'],
                ['Callao Cave', 'Cagayan', 'Peñablanca', 'Caves', 'A limestone cave system in the Peñablanca protected landscape.', 'Callao Cave is a limestone cave attraction in Peñablanca, Cagayan.'],
                ['Ilagan Japanese Tunnel', 'Isabela', 'Ilagan City', 'Historical & Heritage', 'A World War II-era tunnel and local heritage attraction in Ilagan.', 'The Ilagan Japanese Tunnel is a historical site in Ilagan City, Isabela. Confirm access and current visitor details locally.'],
                ['Imugan Falls', 'Nueva Vizcaya', 'Santa Fe', 'Waterfalls', 'A waterfall destination in the highland municipality of Santa Fe.', 'Imugan Falls is a natural attraction in Santa Fe, Nueva Vizcaya.'],
                ['Aglipay Caves', 'Quirino', 'Aglipay', 'Caves', 'A cave system and nature attraction in Quirino Province.', 'Aglipay Caves are located in the municipality of Aglipay, Quirino.'],
            ]],
            'Central Luzon' => ['central-luzon', [
                ['Mount Pinatubo', 'Zambales', 'Botolan', 'Mountains & Hiking', 'A volcanic landscape and crater-lake trek reached through guided local tours.', 'Mount Pinatubo is accessed through local tour operators and designated routes. Confirm current access, weather, and safety advisories before booking.'],
                ['Ditumabo Mother Falls', 'Aurora', 'San Luis', 'Waterfalls', 'A major waterfall destination in Aurora’s forested interior.', 'Ditumabo Falls, also called Mother Falls, is located in San Luis, Aurora.'],
                ['Mount Samat National Shrine', 'Bataan', 'Pilar', 'Historical & Heritage', 'A national shrine commemorating the Bataan campaign of World War II.', 'The Mount Samat National Shrine is located in Pilar, Bataan.'],
                ['Barasoain Church', 'Bulacan', 'Malolos City', 'Churches & Heritage', 'A historic church associated with the First Philippine Republic.', 'Barasoain Church in Malolos is a major Philippine historical and religious landmark.'],
                ['Minalungao National Park', 'Nueva Ecija', 'General Tinio', 'Nature & Parks', 'A protected river and limestone landscape in General Tinio.', 'Minalungao National Park follows the Peñaranda River through limestone formations in Nueva Ecija.'],
                ['Mount Arayat National Park', 'Pampanga', 'Arayat', 'Mountains & Hiking', 'A prominent mountain and protected natural area in Pampanga.', 'Mount Arayat National Park is centered on Mount Arayat in Pampanga.'],
                ['Monasterio de Tarlac', 'Tarlac', 'San Jose', 'Churches & Heritage', 'A hilltop monastery and pilgrimage destination in Tarlac.', 'Monasterio de Tarlac is located on Mount Resurrection in San Jose, Tarlac.'],
                ['Anawangin Cove', 'Zambales', 'San Antonio', 'Beaches & Islands', 'A coastal cove reached by boat or trail from San Antonio.', 'Anawangin Cove is a beach and camping destination in San Antonio, Zambales.'],
                ['Las Casas Filipinas de Acuzar', 'Bataan', 'Bagac', 'Historical & Heritage', 'A heritage resort and collection of restored historic Filipino houses.', 'Las Casas Filipinas de Acuzar is a heritage attraction in Bagac, Bataan.'],
            ]],
            'CALABARZON' => ['calabarzon', [
                ['Pintô Art Museum', 'Rizal', 'Antipolo City', 'Art Museums & Galleries', 'A contemporary Filipino art museum set among galleries and botanical gardens.', 'Pintô Art Museum is a contemporary art museum in Antipolo, Rizal, with rotating exhibitions and a botanical garden setting. Check its official visitor information for current hours and fees.'],
                ['Luljetta’s Hanging Gardens Spa', 'Rizal', 'Antipolo City', 'Wellness & Spa', 'A hillside wellness destination with spa treatments and relaxing garden views.', 'Luljetta’s Hanging Gardens Spa is a wellness destination in Antipolo, Rizal. Confirm current packages, access, and reservation requirements with the venue.'],
                ['Nurture Wellness Village', 'Cavite', 'Tagaytay City', 'Wellness & Spa', 'A Tagaytay wellness resort offering Filipino spa services and ecotherapy.', 'Nurture Wellness Village in Tagaytay offers Filipino massage and spa services. Confirm current treatments, rates, and reservation requirements with the venue.'],
                ['The Farm at San Benito', 'Batangas', 'Lipa City', 'Wellness & Spa', 'A wellness retreat with spa treatments, hydrotherapy, yoga, and guided nature activities.', 'The Farm at San Benito in Lipa City offers wellness programs, a spa, hydrotherapy, mindful movement, and nature activities. Check current access and rates with the venue.'],
                ['Taal Heritage Town', 'Batangas', 'Taal', 'Historical & Heritage', 'A heritage town with historic houses and religious landmarks.', 'Taal is a heritage town in Batangas with a preserved historic center.'],
                ['Aguinaldo Shrine', 'Cavite', 'Kawit', 'Historical & Heritage', 'The ancestral home and museum associated with Philippine independence.', 'The Aguinaldo Shrine in Kawit is a National Shrine administered by the National Historical Commission of the Philippines.'],
                ['Pagsanjan Falls', 'Laguna', 'Cavinti', 'Waterfalls', 'A waterfall destination reached through the Pagsanjan-Cavinti river gorge.', 'Pagsanjan Falls, also known as Cavinti Falls, is accessed in Cavinti, Laguna.'],
                ['Kamay ni Hesus Shrine', 'Quezon', 'Lucban', 'Churches & Heritage', 'A pilgrimage and religious site in Lucban.', 'Kamay ni Hesus is a Catholic pilgrimage site in Lucban, Quezon.'],
                ['Hinulugang Taktak', 'Rizal', 'Antipolo City', 'Waterfalls', 'A protected waterfall and recreation area in Antipolo.', 'Hinulugang Taktak Protected Landscape is located in Antipolo City, Rizal.'],
            ]],
            'MIMAROPA' => ['mimaropa', [
                ['Bathala Caves', 'Marinduque', 'Santa Cruz', 'Caves', 'A cave attraction in the municipality of Santa Cruz.', 'Bathala Caves are a natural cave destination in Marinduque. Confirm access arrangements with local tourism officials.'],
                ['Apo Reef Natural Park', 'Occidental Mindoro', 'Sablayan', 'Marine & Diving', 'A protected reef and island park off the coast of Occidental Mindoro.', 'Apo Reef Natural Park is a protected marine destination administered from Sablayan.'],
                ['Puerto Galera', 'Oriental Mindoro', 'Puerto Galera', 'Beaches & Islands', 'A coastal municipality known for bays, beaches, and marine destinations.', 'Puerto Galera is a coastal destination in Oriental Mindoro. The municipality includes several bays and marine attractions.'],
                ['Puerto Princesa Underground River', 'Palawan', 'Puerto Princesa City', 'Caves & Nature Parks', 'A UNESCO-listed national park featuring an underground river.', 'Puerto-Princesa Subterranean River National Park is a UNESCO World Heritage property in Palawan.'],
                ['Bonbon Beach', 'Romblon', 'Romblon', 'Beaches & Islands', 'A beach and sandbar destination near Romblon town.', 'Bonbon Beach is a coastal destination in Romblon, Romblon.'],
                ['El Nido and Bacuit Bay', 'Palawan', 'El Nido', 'Beaches & Islands', 'Limestone islands, lagoons, beaches, and marine landscapes in northern Palawan.', 'The Department of Tourism describes El Nido for its limestone cliffs, lagoons, beaches, and island destinations.'],
                ['Tubbataha Reefs Natural Park', 'Palawan', 'Cagayancillo', 'Marine & Diving', 'A UNESCO-listed marine protected area in the Sulu Sea.', 'Tubbataha Reefs Natural Park is a UNESCO World Heritage property located in the Sulu Sea.'],
            ]],
            'Bicol Region' => ['bicol-region', [
                ['Cagsawa Ruins', 'Albay', 'Daraga', 'Historical & Heritage', 'A church ruin with a well-known view of Mayon Volcano.', 'The Cagsawa Church ruins in Daraga are a historic landmark in the Mayon landscape.'],
                ['Calaguas Islands', 'Camarines Norte', 'Vinzons', 'Beaches & Islands', 'An island and beach destination off the coast of Camarines Norte.', 'Calaguas is a group of islands reached from Vinzons, Camarines Norte.'],
                ['Caramoan Islands', 'Camarines Sur', 'Caramoan', 'Beaches & Islands', 'An island and coastal destination in the Caramoan Peninsula.', 'Caramoan is a coastal municipality in Camarines Sur with island and beach destinations.'],
                ['Binurong Point', 'Catanduanes', 'Baras', 'Nature & Parks', 'A coastal viewpoint over the Pacific in Catanduanes.', 'Binurong Point is a coastal landscape and viewpoint in Baras, Catanduanes.'],
                ['Buntod Reef Marine Sanctuary', 'Masbate', 'Masbate City', 'Marine & Diving', 'A marine sanctuary and island destination near Masbate City.', 'Buntod Reef Marine Sanctuary is a protected marine attraction near Masbate City.'],
                ['Donsol Whale Shark Interaction Area', 'Sorsogon', 'Donsol', 'Marine & Diving', 'A community-managed whale shark interaction destination.', 'Donsol is known for regulated whale shark interaction activities. Follow current local conservation and tour guidance.'],
            ]],
            'Western Visayas' => ['western-visayas', [
                ['Boracay White Beach', 'Aklan', 'Malay', 'Beaches & Islands', 'A long white-sand beach on Boracay Island.', 'White Beach is a major beach destination in Malay, Aklan.'],
                ['Malumpati Cold Spring', 'Antique', 'Pandan', 'Rivers & Lakes', 'A spring-fed swimming destination in Pandan, Antique.', 'Malumpati Cold Spring is a freshwater attraction in Pandan, Antique.'],
                ['Baybay Beach', 'Capiz', 'Roxas City', 'Beaches & Islands', 'A coastal beach area in Roxas City.', 'Baybay Beach is located in Roxas City, Capiz.'],
                ['Guisi Lighthouse', 'Guimaras', 'Nueva Valencia', 'Historical & Heritage', 'A historic lighthouse overlooking the Guimaras Strait.', 'Guisi Lighthouse is a historic coastal landmark in Nueva Valencia, Guimaras.'],
                ['Miagao Church', 'Iloilo', 'Miagao', 'Churches & Heritage', 'A UNESCO-listed Baroque church in Iloilo Province.', 'Miagao Church is part of the UNESCO-listed Baroque Churches of the Philippines.'],
            ]],
            'Negros Island Region' => ['negros-island-region', [
                ['The Ruins', 'Negros Occidental', 'Talisay City', 'Historical & Heritage', 'The remains of a historic mansion in Talisay, Negros Occidental.', 'The Ruins is a heritage attraction in Talisay City, Negros Occidental.'],
                ['Apo Island Protected Landscape and Seascape', 'Negros Oriental', 'Dauin', 'Marine & Diving', 'A protected island and marine destination off Negros Oriental.', 'Apo Island is a marine reserve and island destination associated with Dauin, Negros Oriental.'],
                ['Cambugahay Falls', 'Siquijor', 'Lazi', 'Waterfalls', 'A multi-tiered waterfall destination in Lazi, Siquijor.', 'Cambugahay Falls is a natural attraction in Lazi, Siquijor.'],
            ]],
            'Central Visayas' => ['central-visayas', [
                ['Fort San Pedro', 'Cebu', 'Cebu City', 'Historical & Heritage', 'A historic triangular stone fort beside Plaza Independencia in Cebu City.', 'Fort San Pedro is a historical fortification in Cebu City recorded in the National Historical Commission of the Philippines registry. Confirm current visitor access and fees locally.'],
                ['Osmeña Peak', 'Cebu', 'Dalaguete', 'Mountains & Hiking', 'A highland trail and viewpoint in southern Cebu with jagged mountain scenery.', 'Osmeña Peak is a highland hiking destination in Dalaguete, Cebu. Check weather, trail conditions, and local guide arrangements before visiting.'],
                ['Chocolate Hills', 'Bohol', 'Carmen', 'Nature & Parks', 'A geological formation of grass-covered hills across central Bohol.', 'Chocolate Hills span several towns in Bohol. The Department of Tourism identifies the Carmen viewing area and its viewing deck.'],
                ['Kawasan Falls', 'Cebu', 'Badian', 'Waterfalls', 'A multi-level waterfall and freshwater destination in southern Cebu.', 'Kawasan Falls is located in Badian, Cebu. Check current local access and safety guidance before visiting.'],
                ['Magellan’s Cross', 'Cebu', 'Cebu City', 'Historical & Heritage', 'A historic religious landmark in Cebu City.', 'Magellan’s Cross is a historic landmark in Cebu City, near the Basilica Minore del Santo Niño.'],
                ['Sugbo Mercado', 'Cebu', 'Cebu City', 'Food & Dining', 'A Cebu food market where visitors can sample local dishes and street food.', 'Sugbo Mercado is a food market in Cebu City featuring local vendors and a range of Cebuano dishes. Check its official site for current location and operating days.'],
            ]],
            'Eastern Visayas' => ['eastern-visayas', [
                ['Kalanggaman Island', 'Leyte', 'Palompon', 'Beaches & Islands', 'A protected island known for a long white-sand sandbar and clear coastal water.', 'Kalanggaman Island is managed by the Municipality of Palompon. Check current environmental rules, visitor limits, and boat arrangements before traveling.'],
                ['Sambawan Island', 'Biliran', 'Maripipi', 'Beaches & Islands', 'An island destination in the municipality of Maripipi.', 'Sambawan Island is a coastal destination in Biliran Province.'],
                ['Divinubo Island', 'Eastern Samar', 'Borongan City', 'Beaches & Islands', 'An island and coastal destination off Borongan.', 'Divinubo Island is reached from Borongan City in Eastern Samar.'],
                ['San Juanico Bridge', 'Leyte', 'Tacloban City', 'Historical & Heritage', 'A landmark bridge connecting Leyte and Samar.', 'San Juanico Bridge links the islands of Leyte and Samar across the San Juanico Strait.'],
                ['Biri Rock Formations', 'Northern Samar', 'Biri', 'Nature & Parks', 'Coastal rock formations shaped by the Pacific Ocean.', 'The Biri Rock Formations are located on Biri Island in Northern Samar.'],
                ['Sohoton Natural Bridge National Park', 'Samar', 'Basey', 'Nature & Parks', 'A protected karst and cave landscape in Basey, Samar.', 'Sohoton Natural Bridge National Park is a protected natural attraction in Basey.'],
                ['Limasawa Island', 'Southern Leyte', 'Limasawa', 'Historical & Heritage', 'An island municipality recognized for its place in Philippine history.', 'Limasawa is an island municipality in Southern Leyte and a Philippine historical site.'],
            ]],
            'Zamboanga Peninsula' => ['zamboanga-peninsula', [
                ['Rizal Shrine, Dapitan', 'Zamboanga del Norte', 'Dapitan City', 'Historical & Heritage', 'A national shrine and museum at the site of José Rizal’s exile in Dapitan.', 'Rizal Shrine in Dapitan is a national shrine and NHCP museum in Zamboanga del Norte. Check the NHCP museum page for current visitor information.'],
                ['Lake Seit', 'Sulu', 'Panamao', 'Rivers & Lakes', 'A heart-shaped lake landscape in Sulu.', 'The Department of Tourism identifies Lake Seit in Panamao, Sulu. Verify local travel advisories before arranging travel.'],
                ['Dakak Park Beach', 'Zamboanga del Norte', 'Dapitan City', 'Beaches & Islands', 'A coastal beach destination near Dapitan City.', 'Dakak is a coastal destination in Dapitan City, Zamboanga del Norte.'],
                ['Dao Dao Islands', 'Zamboanga del Sur', 'Pagadian City', 'Beaches & Islands', 'An island destination off Pagadian City.', 'Dao Dao Islands are located off Pagadian City in Zamboanga del Sur.'],
                ['Kabug Mangrove Park and Wetlands', 'Zamboanga Sibugay', 'Siay', 'Nature & Parks', 'A mangrove and wetland destination in Zamboanga Sibugay.', 'The Department of Tourism identifies Kabug Mangrove Park and Wetlands as an attraction in Zamboanga Sibugay.'],
                ['Fort Pilar', null, 'Zamboanga City', 'Historical & Heritage', 'A historic Spanish-era fort and museum in Zamboanga City.', 'Fort Pilar is a historic fort and museum in Zamboanga City. Zamboanga City is an independent highly urbanized city.'],
            ]],
            'Northern Mindanao' => ['northern-mindanao', [
                ['Dahilayan Adventure Park', 'Bukidnon', 'Manolo Fortich', 'Adventure Destinations', 'A mountain recreation and adventure destination in Bukidnon.', 'Dahilayan Adventure Park is located in the highlands of Manolo Fortich, Bukidnon.'],
                ['White Island', 'Camiguin', 'Mambajao', 'Beaches & Islands', 'A white-sandbar destination off the coast of Camiguin.', 'White Island is a sandbar reached by boat from Mambajao, Camiguin.'],
                ['Cathedral Falls', 'Lanao del Norte', 'Kapatagan', 'Waterfalls', 'A waterfall destination in Kapatagan, Lanao del Norte.', 'Cathedral Falls is a natural attraction associated with Kapatagan, Lanao del Norte. Confirm local access before travel.'],
                ['Hoyohoy Highland Stone Chapel Adventure Park', 'Misamis Occidental', 'Tangub City', 'Nature & Parks', 'A highland viewpoint and recreation area in Tangub City.', 'Hoyohoy Highland Stone Chapel Adventure Park is located in Tangub City, Misamis Occidental.'],
                ['Agutayan Island', 'Misamis Oriental', 'Jasaan', 'Beaches & Islands', 'A small island destination off the coast of Misamis Oriental.', 'Agutayan Island is off Jasaan, Misamis Oriental.'],
                ['Tinago Falls', null, 'Iligan City', 'Waterfalls', 'A waterfall reached by a stairway in Iligan City.', 'Tinago Falls is in Iligan City, a highly urbanized city within Northern Mindanao.'],
            ]],
            'Davao Region' => ['davao-region', [
                ['Awao Falls', 'Davao de Oro', 'Monkayo', 'Waterfalls', 'A multi-tier waterfall destination in Monkayo.', 'Awao Falls is a natural attraction in Monkayo, Davao de Oro.'],
                ['Samal Island', 'Davao del Norte', 'Island Garden City of Samal', 'Beaches & Islands', 'An island city with beaches and coastal attractions.', 'The Island Garden City of Samal is an island city in Davao del Norte.'],
                ['Mount Apo', 'Davao del Sur', 'Digos City', 'Mountains & Hiking', 'The Philippines’ highest mountain and a protected landscape.', 'Mount Apo Natural Park spans parts of Davao del Sur and neighboring provinces. Access requires checking current park and trail rules.'],
                ['Sarangani Island', 'Davao Occidental', 'Sarangani', 'Beaches & Islands', 'An island destination in the municipality of Sarangani.', 'Sarangani Island is in Davao Occidental. Coordinate access with local authorities.'],
                ['Aliwagwag Falls', 'Davao Oriental', 'Cateel', 'Waterfalls', 'A waterfall system in the municipality of Cateel.', 'Aliwagwag Falls is a protected landscape and waterfall destination in Cateel, Davao Oriental.'],
                ['People’s Park', null, 'Davao City', 'Nature & Parks', 'A landscaped public park in central Davao City.', 'People’s Park is a public urban park in Davao City, an independent highly urbanized city.'],
            ]],
            'SOCCSKSARGEN' => ['soccsksargen', [
                ['Asik-Asik Falls', 'Cotabato', 'Alamada', 'Waterfalls', 'A curtain-like waterfall in the municipality of Alamada.', 'Asik-Asik Falls is a natural attraction in Alamada, Cotabato Province.'],
                ['Lake Sebu', 'South Cotabato', 'Lake Sebu', 'Rivers & Lakes', 'A lake and cultural destination in the highlands of South Cotabato.', 'Lake Sebu is a municipality and lake destination in South Cotabato, associated with T’boli culture and waterfalls.'],
                ['Baras Bird Sanctuary', 'Sultan Kudarat', 'Tacurong City', 'Nature & Parks', 'A bird sanctuary and wetland attraction in Tacurong City.', 'Baras Bird Sanctuary is located in Tacurong City, Sultan Kudarat.'],
                ['Gumasa Beach', 'Sarangani', 'Glan', 'Beaches & Islands', 'A coastal beach destination in Glan, Sarangani.', 'Gumasa Beach is located in Glan, Sarangani Province.'],
                ['Sanchez Peak', 'Sarangani', 'Maitum', 'Mountains & Hiking', 'A mountain viewpoint and trekking destination in Maitum.', 'Sanchez Peak is a highland trekking destination associated with Maitum, Sarangani. Confirm trail access locally.'],
            ]],
            'Caraga' => ['caraga', [
                ['Magpupungko Rock Pools', 'Surigao del Norte', 'Pilar', 'Beaches & Islands', 'Natural tidal pools and rock formations on Siargao’s eastern coast.', 'Magpupungko is a coastal rock-pool destination in Pilar, Siargao. Visit only during safe low-tide conditions and check local advisories.'],
                ['Butuan National Museum', 'Agusan del Norte', 'Butuan City', 'Museums & Culture', 'A museum presenting archaeology and local history in Butuan.', 'Butuan National Museum exhibits archaeological material and heritage from the Agusan area.'],
                ['Agusan Marsh Wildlife Sanctuary', 'Agusan del Sur', 'Bunawan', 'Nature & Parks', 'A protected wetland and wildlife sanctuary in Agusan del Sur.', 'Agusan Marsh Wildlife Sanctuary is a protected wetland landscape in Agusan del Sur.'],
                ['Lake Bababu', 'Dinagat Islands', 'Basilisa', 'Rivers & Lakes', 'A lake and nature destination on Dinagat Island.', 'Lake Bababu is a natural attraction in Basilisa, Dinagat Islands.'],
                ['Cloud 9', 'Surigao del Norte', 'General Luna', 'Beaches & Islands', 'A coastal surf break and boardwalk in Siargao.', 'Cloud 9 is a surfing area in General Luna on Siargao Island.'],
                ['Tinuy-an Falls', 'Surigao del Sur', 'Bislig City', 'Waterfalls', 'A wide waterfall destination in Bislig City.', 'Tinuy-an Falls is a natural attraction in Bislig City, Surigao del Sur.'],
            ]],
            'Bangsamoro Autonomous Region in Muslim Mindanao' => ['bangsamoro-autonomous-region-in-muslim-mindanao', [
                ['Balagtasan Falls', 'Basilan', 'Lamitan City', 'Waterfalls', 'A waterfall attraction in Lamitan City, Basilan.', 'Balagtasan Falls is a natural destination associated with Lamitan City, Basilan. Confirm current local access.'],
                ['Lake Lanao', 'Lanao del Sur', 'Marawi City', 'Rivers & Lakes', 'A large freshwater lake and important cultural landscape in Lanao del Sur.', 'Lake Lanao is a major natural and cultural feature of Lanao del Sur.'],
                ['Liguasan Marsh', 'Maguindanao del Sur', 'Pagalungan', 'Nature & Parks', 'A large wetland ecosystem in the Cotabato basin.', 'Liguasan Marsh is an extensive wetland in central Mindanao; parts lie in Maguindanao del Sur.'],
                ['Blue Lagoon', 'Maguindanao del Norte', 'Datu Odin Sinsuat', 'Rivers & Lakes', 'A local freshwater and nature destination in Maguindanao del Norte.', 'Blue Lagoon is a locally promoted nature destination in Datu Odin Sinsuat. Check with the municipal tourism office before travel.'],
                ['Bud Bongao', 'Tawi-Tawi', 'Bongao', 'Mountains & Hiking', 'A forested mountain and cultural landmark overlooking Bongao.', 'Bud Bongao is a protected mountain landscape in Bongao, Tawi-Tawi. Visitors should follow local community guidance.'],
            ]],
        ];

        $featuredDetails = [
            'national-museum-of-fine-arts' => [
                'activities' => ['Explore the Spoliarium Hall', 'View Filipino painting and sculpture galleries', 'Take a Philippine art history walk'],
                'source_name' => 'National Museum of the Philippines',
                'source_url' => 'https://www.nationalmuseum.gov.ph/our-museums/national-museum-of-fine-arts/',
            ],
            'bencab-museum' => [
                'activities' => ['Explore BenCab’s art galleries', 'View Cordillera arts and crafts', 'Walk the EcoTrail and gardens'],
                'source_name' => 'BenCab Museum',
                'source_url' => 'https://bencabmuseum.org/location-info/',
            ],
            'pinto-art-museum' => [
                'activities' => ['Explore contemporary Filipino art galleries', 'Walk through the sculpture gardens', 'Join a photo walk around Silangan Gardens'],
                'source_name' => 'Pintô Art Museum',
                'source_url' => 'https://pintoart.org/museum/',
            ],
            'mount-ulap' => [
                'activities' => ['Hike the Mount Ulap trail', 'Visit Gungal Rock viewpoint', 'Watch sunrise over the Cordillera'],
                'source_name' => 'Department of Tourism - Benguet',
                'source_url' => 'https://tourism.gov.ph/destination/cordillera-administrative-region/benguet/',
            ],
            'mount-pinatubo' => [
                'activities' => ['Join a guided 4x4 ride to the trailhead', 'Hike to the crater lake viewpoint', 'Take a guided landscape and geology walk'],
                'source_name' => 'Department of Tourism - Central Luzon',
                'source_url' => 'https://tourism.gov.ph/destination/central-luzon/',
            ],
            'osmena-peak' => [
                'activities' => ['Hike to the Osmeña Peak viewpoint', 'Take a guided mountain photo walk', 'Enjoy the sunrise over southern Cebu'],
                'source_name' => 'Department of Tourism - Central Visayas',
                'source_url' => 'https://tourism.gov.ph/destination/central-visayas/',
            ],
            'magpupungko-rock-pools' => [
                'activities' => ['Explore the tidal pools at safe low tide', 'Swim in the natural rock pools', 'Walk the coastal rock formations'],
                'source_name' => 'Department of Tourism - Caraga',
                'source_url' => 'https://tourism.gov.ph/destination/caraga/',
            ],
            'kalanggaman-island' => [
                'activities' => ['Walk the island sandbar', 'Swim and relax by the beach', 'Join a local boat excursion'],
                'source_name' => 'Department of Tourism - Eastern Visayas',
                'source_url' => 'https://tourism.gov.ph/destination/eastern-visayas/',
            ],
            'nurture-wellness-village' => [
                'activities' => ['Book a Filipino massage or hilot treatment', 'Try an ecotherapy walk', 'Enjoy a wellness meal and quiet garden time'],
                'source_name' => 'Nurture Wellness Village',
                'source_url' => 'https://nurture.com.ph/',
            ],
            'the-farm-at-san-benito' => [
                'activities' => ['Book a Healing Sanctuary spa treatment', 'Relax in the hydrotherapy sanctuary', 'Join yoga or a guided nature walk'],
                'source_name' => 'The Farm at San Benito',
                'source_url' => 'https://www.marriott.com/en-us/hotels/mnlfs-the-farm-at-san-benito-autograph-collection/spa/',
            ],
            'luljettas-hanging-gardens-spa' => [
                'activities' => ['Book a spa or massage treatment', 'Relax in the garden and pool areas', 'Enjoy a wellness break with Antipolo views'],
                'source_name' => 'Luljetta’s Hanging Gardens Spa',
                'source_url' => 'https://www.luljettas.com/wellness/',
            ],
            'fort-san-pedro' => [
                'activities' => ['Explore the historic fort walls', 'Visit the fort museum exhibits', 'Take a heritage photo walk at Plaza Independencia'],
                'source_name' => 'National Historical Commission of the Philippines',
                'source_url' => 'https://philhistoricsites.nhcp.gov.ph/registry_database/fort-san-pedro/',
            ],
            'rizal-shrine-dapitan' => [
                'activities' => ['Visit the Rizal Shrine museum', 'Explore the historic grounds', 'Join a Dapitan heritage walk'],
                'source_name' => 'National Historical Commission of the Philippines',
                'source_url' => 'https://philhistoricsites.nhcp.gov.ph/registry_database/rizal-shrine-dapitan/',
            ],
            'the-manila-hotel' => [
                'source_url' => 'https://www.manila-hotel.com.ph/',
                'source_name' => 'The Manila Hotel',
            ],
            'sugbo-mercado' => [
                'source_url' => 'https://www.sugbomercado.com/',
                'source_name' => 'Sugbo Mercado',
            ],
            'intramuros' => [
                'image_file' => 'Intramuros Manila.jpg',
                'image_credit' => 'Arman E. Barbuco / Wikimedia Commons, CC BY-SA 3.0',
                'image_source_url' => 'https://commons.wikimedia.org/wiki/File:Intramuros_Manila.jpg',
            ],
            'rizal-park' => [
                'image_file' => 'RizalParkManila.jpg',
                'image_credit' => 'Wikimedia Commons contributor (see file page)',
                'image_source_url' => 'https://commons.wikimedia.org/wiki/File:RizalParkManila.jpg',
            ],
            'basco-lighthouse' => [
                'image_file' => 'Basco Batanes Lighthouse.png',
                'image_credit' => 'bingbing / Wikimedia Commons (public domain; see file page)',
                'image_source_url' => 'https://commons.wikimedia.org/wiki/File:Basco_Batanes_Lighthouse.png',
            ],
            'mount-pulag' => [
                'image_file' => 'Mount Pulag.jpg',
                'image_credit' => 'FranzSeph / Wikimedia Commons, CC BY-SA 4.0',
                'image_source_url' => 'https://commons.wikimedia.org/wiki/File:Mount_Pulag.jpg',
            ],
            'paoay-church' => [
                'image_file' => 'Paoay Church in Paoay, Ilocos Norte.jpg',
                'image_credit' => 'Herbertkikoy / Wikimedia Commons, CC BY-SA 4.0',
                'image_source_url' => 'https://commons.wikimedia.org/wiki/File:Paoay_Church_in_Paoay,_Ilocos_Norte.jpg',
                'source_name' => 'UNESCO World Heritage Centre and Wikimedia Commons',
            ],
            'vigan-heritage-village' => [
                'image_file' => 'Vigan The Great Heritage.jpg',
                'image_credit' => 'Wikimedia Commons contributor (see file page)',
                'image_source_url' => 'https://commons.wikimedia.org/wiki/File:Vigan_The_Great_Heritage.jpg',
                'source_name' => 'UNESCO World Heritage Centre and Wikimedia Commons',
            ],
            'hundred-islands-national-park' => [
                'image_file' => 'Hundred Islands National Park, Philippines (181769932).jpg',
                'image_credit' => 'Kok Leng Yeo / Wikimedia Commons, CC BY 2.0',
                'image_source_url' => 'https://commons.wikimedia.org/wiki/File:Hundred_Islands_National_Park,_Philippines_(181769932).jpg',
            ],
            'callao-cave' => [
                'image_file' => 'CallaoCave.jpg',
                'image_credit' => 'Klienneeco / Wikimedia Commons, CC BY-SA 4.0',
                'image_source_url' => 'https://commons.wikimedia.org/wiki/File:CallaoCave.jpg',
            ],
            'sumaguing-cave' => [
                'image_file' => 'Sumaguing Cave 2018.jpg',
                'image_credit' => 'Wikimedia Commons contributor (see file page)',
                'image_source_url' => 'https://commons.wikimedia.org/wiki/Category:Sumaguing_Cave',
            ],
            'ditumabo-mother-falls' => [
                'image_file' => 'Ditumabo Fall.jpg',
                'image_credit' => 'Jevvei88 / Wikimedia Commons, CC BY-SA 4.0',
                'image_source_url' => 'https://commons.wikimedia.org/wiki/File:Ditumabo_Fall.jpg',
            ],
            'anawangin-cove' => [
                'image_file' => 'Anawangin Cove.jpg',
                'image_credit' => 'Urville86 / Wikimedia Commons, CC BY-SA 3.0',
                'image_source_url' => 'https://commons.wikimedia.org/wiki/File:Anawangin_Cove.jpg',
            ],
            'aguinaldo-shrine' => [
                'image_file' => 'Aguinaldo Shrine in Kawit Cavite.jpg',
                'image_credit' => 'Ira Villanueva / Wikimedia Commons, CC BY-SA 4.0',
                'image_source_url' => 'https://commons.wikimedia.org/wiki/File:Aguinaldo_Shrine_in_Kawit_Cavite.jpg',
            ],
            'barasoain-church' => [
                'image_file' => 'Barasoain Church.jpg',
                'image_credit' => 'Chicodj / Wikimedia Commons',
                'image_source_url' => 'https://commons.wikimedia.org/wiki/File:Barasoain_Church.jpg',
            ],
            'hinulugang-taktak' => [
                'image_file' => 'HinulugangTaktakjf5206 08.JPG',
                'image_credit' => 'Wikimedia Commons contributor (see file page)',
                'image_source_url' => 'https://commons.wikimedia.org/wiki/File:HinulugangTaktakjf5206_08.JPG',
            ],
            'pagsanjan-falls' => [
                'image_file' => 'Pagsanjan Falls.jpg',
                'image_credit' => 'Angelo Juan Ramos / Wikimedia Commons, CC BY 2.0',
                'image_source_url' => 'https://commons.wikimedia.org/wiki/File:Pagsanjan_Falls.jpg',
            ],
            'calaguas-islands' => [
                'image_file' => 'Calaguas, Camarines Norte.jpg',
                'image_credit' => 'Superenricolo / Wikimedia Commons (see file page for license)',
                'image_source_url' => 'https://commons.wikimedia.org/wiki/File:Calaguas,_Camarines_Norte.jpg',
            ],
            'puerto-princesa-underground-river' => [
                'image_file' => 'Entrance Puerto Princesa Subterranean River.jpg',
                'image_credit' => 'Francisco M. Pajares, Jr. / Wikimedia Commons, CC BY-SA 4.0',
                'image_source_url' => 'https://commons.wikimedia.org/wiki/File:Entrance_Puerto_Princesa_Subterranean_River.jpg',
                'source_name' => 'UNESCO World Heritage Centre and Wikimedia Commons',
            ],
            'chocolate-hills' => [
                'image_file' => 'Chocolate Hills, Bohol.jpg',
                'image_credit' => 'Chazelbryce / Wikimedia Commons, CC BY-SA 4.0',
                'image_source_url' => 'https://commons.wikimedia.org/wiki/File:Chocolate_Hills,_Bohol.jpg',
            ],
            'kawasan-falls' => [
                'image_file' => 'Kawasan Falls Cebu Island.jpg',
                'image_credit' => 'Wikimedia Commons contributor (see file page)',
                'image_source_url' => 'https://commons.wikimedia.org/wiki/Category:Kawasan_Falls_(Badian,_Cebu)',
            ],
            'white-island' => [
                'image_file' => 'The White Island of Camiguin.jpg',
                'image_credit' => 'Wilborne Ian Lustre / Wikimedia Commons, CC BY-SA 4.0',
                'image_source_url' => 'https://commons.wikimedia.org/wiki/File:The_White_Island_of_Camiguin.jpg',
            ],
            'cloud-9' => [
                'image_file' => 'Cloud 9 Boardwalk, Siargao.jpg',
                'image_credit' => 'JupitReyes / Wikimedia Commons (see file page for license)',
                'image_source_url' => 'https://commons.wikimedia.org/wiki/File:Cloud_9_Boardwalk,_Siargao.jpg',
            ],
            'the-ruins' => [
                'image_file' => 'TheRuins.jpg',
                'image_credit' => 'Bien Orellana Bacarra Jr / Wikimedia Commons, CC BY-SA 4.0',
                'image_source_url' => 'https://commons.wikimedia.org/wiki/File:TheRuins.jpg',
            ],
            'apo-island-protected-landscape-and-seascape' => [
                'image_file' => 'Apo Island.jpg',
                'image_credit' => 'Tom Bishop / Wikimedia Commons, CC BY 2.0',
                'image_source_url' => 'https://commons.wikimedia.org/wiki/File:Apo_Island.jpg',
            ],
            'cambugahay-falls' => [
                'image_file' => 'Siquijor - Cambugahay Falls.jpg',
                'image_credit' => 'Adam Nicholson / Wikimedia Commons (see file page for license)',
                'image_source_url' => 'https://commons.wikimedia.org/wiki/File:Siquijor_-_Cambugahay_Falls.jpg',
            ],
            'tinuy-an-falls' => [
                'image_file' => 'Tinuy-an Waterfalls of Bislig.jpg',
                'image_credit' => 'Bro. Jeffrey Pioquinto, SJ / Wikimedia Commons, CC BY 2.0',
                'image_source_url' => 'https://commons.wikimedia.org/wiki/File:Tinuy-an_Waterfalls_of_Bislig.jpg',
            ],
            'asik-asik-falls' => [
                'image_file' => 'Asik-Asik Falls, Alamada, Cotabato, Philippines.jpg',
                'image_credit' => 'Jyppe A. Quidores / Wikimedia Commons, CC BY-SA 4.0',
                'image_source_url' => 'https://commons.wikimedia.org/wiki/File:Asik-Asik_Falls,_Alamada,_Cotabato,_Philippines.jpg',
            ],
            'lake-sebu' => [
                'image_file' => 'The picturesque view of Lake Sebu..JPG',
                'image_credit' => 'Wikimedia Commons contributor (see file page)',
                'image_source_url' => 'https://commons.wikimedia.org/wiki/File:The_picturesque_view_of_Lake_Sebu..JPG',
            ],
            'magellan-s-cross' => [
                'image_file' => "Magellan's Cross Pavilion.jpg",
                'image_credit' => 'Wikimedia Commons contributor (see file page)',
                'image_source_url' => 'https://commons.wikimedia.org/wiki/File:Magellan%27s_Cross_Pavilion.jpg',
            ],
            'fort-pilar' => [
                'image_file' => 'Fort pilar in zamboanga city 010035.jpg',
                'image_credit' => 'LuzViMindaLife / Wikimedia Commons (see file page for license)',
                'image_source_url' => 'https://commons.wikimedia.org/wiki/File:Fort_pilar_in_zamboanga_city_010035.jpg',
            ],
            'el-nido-and-bacuit-bay' => [
                'activities' => ['Island hopping', 'Kayaking', 'Snorkeling', 'Hiking to viewpoints'],
                'source_name' => 'Department of Tourism - El Nido',
                'source_url' => 'https://www.tourism.gov.ph/destination/mimaropa/el-nido/',
                'image_url' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/b/b8/Limestone_island_in_Bacuit_Bay%2C_El_Nido%2C_Palawan%2C_Philippines.jpg/1280px-Limestone_island_in_Bacuit_Bay%2C_El_Nido%2C_Palawan%2C_Philippines.jpg',
                'image_credit' => 'Vyacheslav Argenberg / Wikimedia Commons',
                'image_source_url' => 'https://commons.wikimedia.org/wiki/File:Limestone_island_in_Bacuit_Bay,_El_Nido,_Palawan,_Philippines.jpg',
            ],
            'batad-rice-terraces' => [
                'source_name' => 'UNESCO World Heritage Centre',
                'source_url' => 'https://whc.unesco.org/en/list/722/',
                'image_url' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/5/50/Banaue_Philippines_Banaue-Rice-Terraces-01.jpg/960px-Banaue_Philippines_Banaue-Rice-Terraces-01.jpg',
                'image_credit' => 'Uwe Aranas / Wikimedia Commons, CC BY-SA 3.0',
                'image_source_url' => 'https://commons.wikimedia.org/wiki/File:Banaue_Philippines_Banaue-Rice-Terraces-01.jpg',
            ],
            'vigan-heritage-village' => [
                'source_name' => 'UNESCO World Heritage Centre',
                'source_url' => 'https://whc.unesco.org/en/list/502/',
                'image_file' => 'Vigan Heritage Village Calle Crisologo, Casa Feril sunset (Vigan Ilocos Sur; 11-14-2022).jpg',
                'image_credit' => 'Wikimedia Commons contributor (see file page)',
                'image_source_url' => 'https://commons.wikimedia.org/wiki/File:Vigan_Heritage_Village_Calle_Crisologo,_Casa_Feril_sunset_(Vigan_Ilocos_Sur;_11-14-2022).jpg',
            ],
            'paoay-church' => [
                'source_name' => 'UNESCO World Heritage Centre',
                'source_url' => 'https://whc.unesco.org/en/list/677/',
                'image_file' => 'Paoay Church in Paoay, Ilocos Norte.jpg',
                'image_credit' => 'Herbertkikoy / Wikimedia Commons, CC BY-SA 4.0',
                'image_source_url' => 'https://commons.wikimedia.org/wiki/File:Paoay_Church_in_Paoay,_Ilocos_Norte.jpg',
            ],
            'miagao-church' => [
                'source_name' => 'UNESCO World Heritage Centre',
                'source_url' => 'https://whc.unesco.org/en/list/677/',
            ],
            'puerto-princesa-underground-river' => [
                'source_name' => 'UNESCO World Heritage Centre',
                'source_url' => 'https://whc.unesco.org/en/list/652/',
                'image_file' => 'Entrance Puerto Princesa Subterranean River.jpg',
                'image_credit' => 'Francisco M. Pajares, Jr. / Wikimedia Commons, CC BY-SA 4.0',
                'image_source_url' => 'https://commons.wikimedia.org/wiki/File:Entrance_Puerto_Princesa_Subterranean_River.jpg',
            ],
            'tubbataha-reefs-natural-park' => [
                'source_name' => 'UNESCO World Heritage Centre',
                'source_url' => 'https://whc.unesco.org/en/list/653/',
            ],
            'chocolate-hills' => [
                'activities' => ['Climb to the viewing deck', 'Sightseeing'],
                'source_name' => 'Department of Tourism - Bohol',
                'source_url' => 'https://www.tourism.gov.ph/destination/central-visayas/bohol/',
                'image_file' => 'Chocolate Hills, Bohol.jpg',
                'image_credit' => 'Chazelbryce / Wikimedia Commons, CC BY-SA 4.0',
                'image_source_url' => 'https://commons.wikimedia.org/wiki/File:Chocolate_Hills,_Bohol.jpg',
            ],
            'boracay-white-beach' => [
                'source_name' => 'Department of Tourism - Philippines',
                'source_url' => 'https://www.tourism.gov.ph/',
                'image_url' => 'https://upload.wikimedia.org/wikipedia/commons/c/c7/Boracay_White_Beach_Station_2_7_%28Malay%2C_Aklan%3B_04-06-2024%29.jpg',
                'image_credit' => 'Wikimedia Commons - Boracay White Beach Station 2 (2024)',
                'image_source_url' => 'https://commons.wikimedia.org/wiki/File:Boracay_White_Beach_Station_2_7_(Malay,_Aklan;_04-06-2024).jpg',
            ],
            'cagsawa-ruins' => [
                'activities' => ['Heritage sightseeing', 'Views of Mayon Volcano'],
                'source_name' => 'Department of Tourism - Bicol Region',
                'source_url' => 'https://www.tourism.gov.ph/destination/bicol-region/',
                'image_url' => 'https://upload.wikimedia.org/wikipedia/commons/8/83/Mount_Mayon%2C_Cagsawa_Ruins_wide_with_tourists_%28Busay%2C_Daraga%2C_Albay%3B_04-21-2023%29.jpg',
                'image_credit' => 'Patrickroque01 / Wikimedia Commons',
                'image_source_url' => 'https://commons.wikimedia.org/wiki/File:Mount_Mayon,_Cagsawa_Ruins_wide_with_tourists_(Busay,_Daraga,_Albay;_04-21-2023).jpg',
            ],
            'lake-seit' => [
                'source_name' => 'Department of Tourism - Sulu',
                'source_url' => 'https://www.tourism.gov.ph/destination/zamboanga-peninsula/sulu/',
            ],
            'urbiztondo-surfing-area' => [
                'image_file' => 'Surf’s up.jpg',
                'image_credit' => 'Psalm91st / Wikimedia Commons, CC BY-SA 4.0',
                'image_source_url' => 'https://commons.wikimedia.org/wiki/File:Surf%E2%80%99s_up.jpg',
            ],
            'mount-samat-national-shrine' => [
                'image_file' => 'Mt. Samat National Shrine, Pilar Bataan.jpg',
                'image_credit' => 'Leomerlubo / Wikimedia Commons, CC BY-SA 4.0',
                'image_source_url' => 'https://commons.wikimedia.org/wiki/File:Mt._Samat_National_Shrine,_Pilar_Bataan.jpg',
            ],
            'minalungao-national-park' => [
                'image_file' => 'Minalungao National Park.jpg',
                'image_credit' => 'Wikimedia Commons contributor (see file page)',
                'image_source_url' => 'https://commons.wikimedia.org/wiki/File:Minalungao_National_Park.jpg',
            ],
            'las-casas-filipinas-de-acuzar' => [
                'image_file' => 'Las Casas Filipinas de Acuzar, Bagac, Philippines (Unsplash).jpg',
                'image_credit' => 'Wikimedia Commons contributor (see file page)',
                'image_source_url' => 'https://commons.wikimedia.org/wiki/File:Las_Casas_Filipinas_de_Acuzar,_Bagac,_Philippines_(Unsplash).jpg',
            ],
            'caramoan-islands' => [
                'image_file' => 'View of Caramoan Group of Islands, Camarines Sur, Philippines.jpg',
                'image_credit' => 'Tyrll Adolf Itong / Wikimedia Commons (see file page for license)',
                'image_source_url' => 'https://commons.wikimedia.org/wiki/File:View_of_Caramoan_Group_of_Islands,_Camarines_Sur,_Philippines.jpg',
            ],
            'binurong-point' => [
                'image_file' => 'Binurong Point, Catanduanes Island.jpg',
                'image_credit' => 'FroyAgta / Wikimedia Commons, CC BY-SA 4.0',
                'image_source_url' => 'https://commons.wikimedia.org/wiki/File:Binurong_Point,_Catanduanes_Island.jpg',
            ],
            'buntod-reef-marine-sanctuary' => [
                'image_file' => 'Buntod Reef Marine Sanctuary.jpg',
                'image_credit' => 'Bert Andone / Wikimedia Commons (see file page for license)',
                'image_source_url' => 'https://commons.wikimedia.org/wiki/File:Buntod_Reef_Marine_Sanctuary.jpg',
            ],
            'tubbataha-reefs-natural-park' => [
                'image_file' => 'Tubbataha Reefs Natural Park-112049.jpg',
                'image_credit' => 'UNESCO / Wikimedia Commons, CC BY-SA 3.0 IGO',
                'image_source_url' => 'https://commons.wikimedia.org/wiki/File:Tubbataha_Reefs_Natural_Park-112049.jpg',
                'source_name' => 'UNESCO World Heritage Centre',
                'source_url' => 'https://whc.unesco.org/en/list/653/',
            ],
            'malumpati-cold-spring' => [
                'image_file' => 'Cold Spring.jpg',
                'image_credit' => 'Rodel L. Bartolome Jr. / Wikimedia Commons, CC BY-SA 4.0',
                'image_source_url' => 'https://commons.wikimedia.org/wiki/File:Cold_Spring.jpg',
            ],
            'baybay-beach' => [
                'image_file' => 'Baybay Beach.png',
                'image_credit' => 'DavidCostell44 / Wikimedia Commons (see file page for license)',
                'image_source_url' => 'https://commons.wikimedia.org/wiki/File:Baybay_Beach.png',
            ],
            'guisi-lighthouse' => [
                'image_file' => 'Ruins of the Guisi Lighthouse.jpg',
                'image_credit' => 'Wikimedia Commons contributor (see file page)',
                'image_source_url' => 'https://commons.wikimedia.org/wiki/File:Ruins_of_the_Guisi_Lighthouse.jpg',
            ],
            'miagao-church' => [
                'image_file' => 'Miagao Church in Iloilo.jpg',
                'image_credit' => 'Mikedelescapada / Wikimedia Commons (see file page for license)',
                'image_source_url' => 'https://commons.wikimedia.org/wiki/File:Miagao_Church_in_Iloilo.jpg',
                'source_name' => 'UNESCO World Heritage Centre and Wikimedia Commons',
                'source_url' => 'https://whc.unesco.org/en/list/677/',
            ],
            'sambawan-island' => [
                'image_file' => 'An Island of the Philippines.jpg',
                'image_credit' => 'Xivjericho / Wikimedia Commons (see file page for license)',
                'image_source_url' => 'https://commons.wikimedia.org/wiki/File:An_Island_of_the_Philippines.jpg',
            ],
            'san-juanico-bridge' => [
                'image_file' => 'Aerial view of San Juanico Bridge.jpg',
                'image_credit' => 'Rabosajr / Wikimedia Commons, public domain in the Philippines',
                'image_source_url' => 'https://commons.wikimedia.org/wiki/File:Aerial_view_of_San_Juanico_Bridge.jpg',
            ],
            'sohoton-natural-bridge-national-park' => [
                'image_file' => 'Sohoton Natural Bridge National Park 2.JPG',
                'image_credit' => 'Wikimedia Commons contributor (see file page)',
                'image_source_url' => 'https://commons.wikimedia.org/wiki/Category:Sohoton_Natural_Bridge_National_Park',
            ],
            'limasawa-island' => [
                'image_file' => 'Limasawa island - panoramio.jpg',
                'image_credit' => 'Wikimedia Commons contributor (see file page)',
                'image_source_url' => 'https://commons.wikimedia.org/wiki/Category:Limasawa',
            ],
            'dao-dao-islands' => [
                'image_file' => 'Dao dao Islands.jpg',
                'image_credit' => 'Razzmatazz1234 / Wikimedia Commons, public domain',
                'image_source_url' => 'https://commons.wikimedia.org/wiki/File:Dao_dao_Islands.jpg',
            ],
            'dakak-park-beach' => [
                'image_file' => 'Dakak Beach Resort.jpg',
                'image_credit' => 'Jose B. Cabajar / Wikimedia Commons, CC BY-SA 3.0',
                'image_source_url' => 'https://commons.wikimedia.org/wiki/File:Dakak_Beach_Resort.jpg',
            ],
            'tinago-falls' => [
                'image_file' => 'Tinago falls in Iligan City.jpg',
                'image_credit' => 'Muel04 / Wikimedia Commons, CC BY-SA 4.0',
                'image_source_url' => 'https://commons.wikimedia.org/wiki/File:Tinago_falls_in_Iligan_City.jpg',
            ],
            'aliwagwag-falls' => [
                'image_file' => 'Aliwagwag Falls, 2018 01.jpg',
                'image_credit' => 'Wikimedia Commons contributor (see file page)',
                'image_source_url' => 'https://commons.wikimedia.org/wiki/File:Aliwagwag_Falls,_2018_01.jpg',
            ],
            'mount-apo' => [
                'image_file' => 'Mount Apo.JPG',
                'image_credit' => 'Wikimedia Commons contributor (see file page)',
                'image_source_url' => 'https://commons.wikimedia.org/wiki/File:Mount_Apo.JPG',
            ],
            'kaparkan-falls' => [
                'image_url' => 'https://pd.w.org/2024/11/450672f0fd9897e77.73873104.jpg',
                'image_credit' => 'WordPress Photo contributor, CC0',
                'image_source_url' => 'https://wordpress.org/photos/photo/450672f0fd/',
            ],
            'lussok-cave-and-underground-river' => [
                'image_url' => 'https://lunaapayao.gov.ph/wp-content/uploads/2024/12/61527958_2314408708824321_6240961954991570944_n.webp',
                'image_credit' => 'Municipality of Luna, Apayao',
                'image_source_url' => 'https://lunaapayao.gov.ph/tourism/lussok-cave-and-underground-river/',
            ],
            'buscalan-village' => [
                'image_file' => 'JIG0438.jpg',
                'image_credit' => 'Heigen Villacarlos / Wikimedia Commons, CC BY-SA 4.0',
                'image_source_url' => 'https://commons.wikimedia.org/wiki/File:JIG0438.jpg',
            ],
            'baguio-city' => [
                'image_file' => 'Baguio City Philippines.jpg',
                'image_credit' => 'Edpan newyork / Wikimedia Commons, CC BY-SA 3.0',
                'image_source_url' => 'https://commons.wikimedia.org/wiki/File:Baguio_City_Philippines.jpg',
            ],
            'ilagan-japanese-tunnel' => [
                'image_file' => 'IlaganJapT05.jpg',
                'image_credit' => 'Cray Ideas / Wikimedia Commons, CC BY-SA 4.0',
                'image_source_url' => 'https://commons.wikimedia.org/wiki/File:IlaganJapT05.jpg',
            ],
            'imugan-falls' => [
                'image_file' => 'Imugan Falls in Nueva Vizcaya.jpg',
                'image_credit' => 'Aerous / Wikimedia Commons, CC BY-SA 4.0',
                'image_source_url' => 'https://commons.wikimedia.org/wiki/File:Imugan_Falls_in_Nueva_Vizcaya.jpg',
            ],
            'magellans-cross' => [
                'image_file' => "Magellan's Cross Pavilion.jpg",
                'image_credit' => 'Wikimedia Commons contributor (see file page)',
                'image_source_url' => 'https://commons.wikimedia.org/wiki/File:Magellan%27s_Cross_Pavilion.jpg',
            ],
            'puerto-galera' => [
                'image_file' => 'PH - Puerto Galera - White Beach - sunset 1.jpg',
                'image_credit' => 'Eugene Alvin Villar / Wikimedia Commons',
                'image_source_url' => 'https://commons.wikimedia.org/wiki/File:PH_-_Puerto_Galera_-_White_Beach_-_sunset_1.jpg',
            ],
            'dahilayan-adventure-park' => [
                'image_url' => 'https://static.wixstatic.com/media/d62bd8_9c4694cc98c047078f1b6fbac7750b06~mv2.jpg/v1/fill/w_980,h_653,al_c,q_85,usm_0.66_1.00_0.01,enc_auto/d62bd8_9c4694cc98c047078f1b6fbac7750b06~mv2.jpg',
                'image_credit' => 'Dahilayan Adventure Park',
                'image_source_url' => 'https://www.dahilayanadventurepark.com/rides',
            ],
            'aglipay-caves' => [
                'image_url' => 'https://i0.wp.com/www.traveling-up.com/wp-content/uploads/2014/12/quirino-province-aglipay-caves.jpg?resize=1200%2C800',
                'image_credit' => 'Travel Up (see source page for photo attribution)',
                'image_source_url' => 'https://www.traveling-up.com/adventure-in-aglipay-caves-quirino/',
            ],
            'bonbon-beach' => [
                'image_file' => 'Bonbon Beach Romblon.jpg',
                'image_credit' => 'The Poor Traveler (see source page)',
                'image_source_url' => 'https://www.thepoortraveler.net/romblon-tourist-spots/',
                'image_url' => 'https://www.thepoortraveler.net/wp-content/uploads/2022/10/Bonbon-Beach-Romblon.jpg',
            ],
            'divinubo-island' => [
                'image_url' => 'https://i0.wp.com/riley.ph/wp-content/uploads/2018/06/eastern-samar-borongan-city-divinubo-island-7-5.jpg?resize=1200%2C800',
                'image_credit' => 'Riley Philippines (see source page)',
                'image_source_url' => 'https://riley.ph/eastern-samar/',
            ],
            'biri-rock-formations' => [
                'image_url' => 'https://static.wixstatic.com/media/1bce5d_82f8b6468a4b4318bb799c21b82cb8b6~mv2.jpg/v1/fill/w_1280,h_676,al_c,q_85,enc_auto/1bce5d_82f8b6468a4b4318bb799c21b82cb8b6~mv2.jpg',
                'image_credit' => 'KGM Resorts (see source page)',
                'image_source_url' => 'https://www.kgmresorts.com/post/biri-rock-formations',
            ],
            'hoyohoy-highland-stone-chapel-adventure-park' => [
                'image_url' => 'https://4.bp.blogspot.com/--bc3bFO_868/Ux9IFB_2NcI/AAAAAAAAAFM/L32a3hGrXFQ/s1600/IMG_9539.jpg',
                'image_credit' => 'Kasakay Mo (see source page)',
                'image_source_url' => 'https://kasakaymo.blogspot.com/2014/03/hoyohoy-highland-adventure-park.html',
            ],
            'agutayan-island' => [
                'image_url' => 'https://dot-marketing.s3.ap-southeast-1.amazonaws.com/2024/10/R10_Misamis-Oriental_Jasaan_Agutayan-Island-1024x576.jpg',
                'image_credit' => 'Department of Tourism Philippines',
                'image_source_url' => 'https://www.tourism.gov.ph/destination/northern-mindanao/misamis-oriental/',
            ],
            'samal-island' => [
                'image_url' => 'https://www.lakbaypilipinas.com/travel_philippines/davao/images/Samal3.JPG',
                'image_credit' => 'Lakbay Pilipinas (see source page)',
                'image_source_url' => 'https://lakbaypilipinas.com/travel_philippines/davao/davao_get_there.html',
            ],
            'peoples-park' => [
                'image_url' => 'https://www.hotelemilia.ph/public/img/attraction/peoplespark1.jpg',
                'image_credit' => 'Hotel Emilia Davao (see source page)',
                'image_source_url' => 'https://www.hotelemilia.ph/attraction',
            ],
            'gumasa-beach' => [
                'image_url' => 'https://farm2.static.flickr.com/1072/3172545905_8100d0bce4_o.jpg',
                'image_credit' => 'Lantaw / Flickr (see source page)',
                'image_source_url' => 'https://www.lantaw.com/2009/01/gumasa-getaway.html',
            ],
            'lake-bababu' => [
                'image_url' => 'https://filipinocavers.files.wordpress.com/2015/04/bababu-lake.jpg',
                'image_credit' => 'Filipino Cave Divers (see source page)',
                'image_source_url' => 'https://filipinocavers.wordpress.com/2015/04/11/rapid-source-assessment-bababu-lake-of-dinagat-islands/',
            ],
            'agusan-marsh-wildlife-sanctuary' => [
                'image_url' => 'https://4.bp.blogspot.com/_FciryQEDwdM/TPcbVrwTThI/AAAAAAAAAAY/d1-gl94HqKs/s1600/5.jpg',
                'image_credit' => 'MikeLigalig.com (see source page)',
                'image_source_url' => 'https://tubagbohol.mikeligalig.com/photo/agusan-marsh-wildlife-sanctuary/',
            ],
            'lake-lanao' => [
                'image_file' => 'Lake Lanao Marawi City.jpg',
                'image_credit' => 'Wikimedia Commons contributor (see file page)',
                'image_source_url' => 'https://commons.wikimedia.org/wiki/File:Lake_Lanao_Marawi_City.jpg',
            ],
            'liguasan-marsh' => [
                'image_url' => 'https://mindtrip.ai/attractions/331c/fd82/e822/955b/176c/f64b/8bda/8e61',
                'image_credit' => 'Mindtrip (see source page)',
                'image_source_url' => 'https://mindtrip.ai/attraction/kipolot-mindanao/liguasan-marsh/at-8hokubOn',
            ],
            'blue-lagoon' => [
                'image_url' => 'https://ak-d.tripcdn.com/images/1mi1e224x93c35ycvCE09.jpg?proc=source%2Ftrip',
                'image_credit' => 'Trip.com (see source page)',
                'image_source_url' => 'https://www.trip.com/moments/detail/pagudpud-14636-134106359/',
            ],
            'bud-bongao' => [
                'image_url' => 'https://i0.wp.com/jayexiomo.com/wp-content/uploads/2025/05/bud-bongao-summit.jpg?fit=1200%2C900&ssl=1',
                'image_credit' => 'The Tourist Gaze (see source page)',
                'image_source_url' => 'https://jayexiomo.com/2025/05/09/bud-bongao-highest-peak-tawi-tawi-lessons/',
            ],
            'kabug-mangrove-park-and-wetlands' => [
                'image_url' => 'https://phworldexpo.tpb.gov.ph/wp-content/uploads/2025/04/kabug.png',
                'image_credit' => 'Tourism Promotions Board Philippines',
                'image_source_url' => 'https://phworldexpo.tpb.gov.ph/kabug-mangrove/',
            ],
            'awao-falls' => [
                'image_url' => 'https://riley.ph/wp-content/uploads/2018/07/davao-de-oro-monkayo-awao-falls-3-5.jpg',
                'image_credit' => 'Riley Philippines (see source page)',
                'image_source_url' => 'https://riley.ph/davao-de-oro-awao-falls/',
            ],
            'sarangani-island' => [
                'image_url' => 'https://images.mindtrip.ai/attractions/0b8c/c755/611b/10e2/c43f/2fbf/a77e/1c8a',
                'image_credit' => 'Mindtrip (see source page)',
                'image_source_url' => 'https://mindtrip.ai/attraction/mindanao/sarangani-island/at-JjbByr54',
            ],
            'baras-bird-sanctuary' => [
                'image_file' => 'Baras Bird Sanctuary 01.jpg',
                'image_credit' => 'Teemu Väisänen / Wikimedia Commons, CC BY-SA 4.0',
                'image_source_url' => 'https://commons.wikimedia.org/wiki/File:Baras_Bird_Sanctuary_01.jpg',
            ],
            'sanchez-peak' => [
                'image_file' => 'View from sanchez peak trail - panoramio.jpg',
                'image_credit' => 'Jessie Inocencio / Wikimedia Commons, CC BY 3.0',
                'image_source_url' => 'https://commons.wikimedia.org/wiki/File:View_from_sanchez_peak_trail_-_panoramio.jpg',
            ],
            'butuan-national-museum' => [
                'source_name' => 'National Museum of the Philippines - Butuan',
                'source_url' => 'https://www.nationalmuseum.gov.ph/our-museums/regional-area-and-site-museums/butuan/',
                'image_file' => 'Butuan National Museum (Butuan, Mindanao).jpg',
                'image_credit' => 'Paolobon140 / Wikimedia Commons, CC BY-SA 4.0',
                'image_source_url' => 'https://commons.wikimedia.org/wiki/File:Butuan_National_Museum_(Butuan,_Mindanao).jpg',
            ],
            'balagtasan-falls' => [
                'image_url' => 'https://photos.worldtravelserver.com/photo/1920/thumb/23868549.jpg',
                'image_credit' => 'Panoramio contributor (see gallery source; all rights belong to the photographer)',
                'image_source_url' => 'https://www.worldtravelserver.com/travel/en/philippines/lamitan/gallery_lamitan.html',
            ],
        ];

        foreach ($regions as $regionName => [$regionSlug, $places]) {
            $regionSourceUrl = 'https://www.tourism.gov.ph/destination/'.$regionSlug.'/';

            foreach ($places as [$name, $province, $municipality, $category, $summary, $description]) {
                $slug = Str::slug($name);
                $details = $featuredDetails[$slug] ?? [];
                $imageUrl = $details['image_url'] ?? (isset($details['image_file'])
                    ? 'https://commons.wikimedia.org/wiki/Special:FilePath/'.rawurlencode($details['image_file']).'?width=1280'
                    : null);
                $photo = [
                    'image_url' => $imageUrl,
                    'image_credit' => $details['image_credit'] ?? null,
                    'image_source_url' => $details['image_source_url'] ?? null,
                ];

                if ($photo['image_url'] === null) {
                    $photo = $this->findCommonsPhoto($name, $municipality, $province);
                }

                $sourceUrl = $details['source_url'] ?? $regionSourceUrl;
                $sourceName = $details['source_name'] ?? 'Department of Tourism - '.$regionName;

                TouristDestination::query()->updateOrCreate(
                    ['slug' => $slug],
                    [
                        'name' => $name,
                        'region_name' => $regionName,
                        'province_name' => $province,
                        'municipality_name' => $municipality,
                        'category' => $category,
                        'summary' => $summary,
                        'description' => $description,
                        'activities' => $details['activities'] ?? null,
                        'best_time' => null,
                        'entrance_fee' => $entranceFees[$slug] ?? 'Free or locally collected fees may apply; confirm with the local tourism office.',
                        'operating_hours' => null,
                        'travel_tips' => 'Check current access, weather, conservation rules, and local travel advisories with the municipal or provincial tourism office before visiting.',
                        'nearby_attractions' => null,
                        ...$photo,
                        'source_url' => $sourceUrl,
                        'source_name' => $sourceName,
                        'is_published' => true,
                    ],
                );
            }
        }
    }

    /**
     * @return array{image_url: ?string, image_credit: ?string, image_source_url: ?string}
     */
    private function findCommonsPhoto(string $name, ?string $municipality, ?string $province): array
    {
        $searches = array_unique(array_filter([
            trim($name.' '.($municipality ?? '').' '.($province ?? '').' Philippines'),
            trim($name.' '.($province ?? '').' Philippines'),
            trim($name.' Philippines'),
        ]));

        try {
            foreach ($searches as $search) {
                $response = Http::withUserAgent('TripPlan destination directory photo catalog')
                    ->acceptJson()
                    ->connectTimeout(4)
                    ->timeout(8)
                    ->get('https://commons.wikimedia.org/w/api.php', [
                        'action' => 'query',
                        'generator' => 'search',
                        'gsrsearch' => $search,
                        'gsrnamespace' => 6,
                        'gsrlimit' => 5,
                        'prop' => 'imageinfo',
                        'iiprop' => 'url|extmetadata',
                        'iiurlwidth' => 1280,
                        'format' => 'json',
                    ]);

                if (! $response->successful()) {
                    continue;
                }

                foreach ($response->json('query.pages', []) as $page) {
                    $imageInfo = data_get($page, 'imageinfo.0');
                    $imageUrl = data_get($imageInfo, 'thumburl') ?? data_get($imageInfo, 'url');
                    $sourceUrl = data_get($imageInfo, 'descriptionurl');

                    if (! is_string($imageUrl) || ! is_string($sourceUrl)) {
                        continue;
                    }

                    $artist = html_entity_decode(strip_tags((string) data_get($imageInfo, 'extmetadata.Artist.value', '')), ENT_QUOTES | ENT_HTML5);
                    $license = (string) data_get($imageInfo, 'extmetadata.LicenseShortName.value', '');
                    $credit = trim($artist) !== '' ? trim($artist).' / Wikimedia Commons' : 'Wikimedia Commons contributor';

                    if ($license !== '') {
                        $credit .= ', '.$license;
                    }

                    return [
                        'image_url' => $imageUrl,
                        'image_credit' => $credit,
                        'image_source_url' => $sourceUrl,
                    ];
                }
            }
        } catch (Throwable) {
            return ['image_url' => null, 'image_credit' => null, 'image_source_url' => null];
        }

        return ['image_url' => null, 'image_credit' => null, 'image_source_url' => null];
    }
}
