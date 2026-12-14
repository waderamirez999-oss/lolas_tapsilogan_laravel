<?php

return [
    'promo_code' => 'TAYUGFIRST',
    'promo_amount' => 40,
    'delivery_fee' => 50,

    // Choices shown on the food details page: label => extra price
    'options' => [
        'egg' => [
            'Malasado (Runny Yolk)' => 0,
            'Crispy Edges & Runny Yolk' => 0,
            'Well-done / Baked' => 0,
            'Scrambled with Onions' => 15,
        ],
        'rice' => [
            'Signature Toasted Garlic Sinangag' => 0,
            'Plain Steamed Chinese Rice' => 0,
            'Extra Double Sinangag Mountain' => 30,
        ],
        'sauces' => [
            'Sukang Iloko with Birdseye Chili & Garlic' => 0,
            "Lola's Calamansi-Soya Sauce" => 0,
            'Homemade Papaya Atchara (Extra Pickle)' => 20,
        ],
        'extras' => [
            'Extra Angus Beef Tapa Cuts (100g)' => 85,
            'Sizzling Sisig Side Cup' => 60,
            'Extra Fried Malasado Egg' => 20,
        ],
    ],

    // ---------- Catering ----------
    'catering' => [
        'per_guest' => 130,
        'events' => ['Birthday', 'Wedding', 'Family Reunion', 'Barangay Fiesta', 'Corporate Event'],
        'tiles' => [30, 50, 80, 100, 150],
        'times' => ['8:00 AM', '10:00 AM', '12:00 NN', '3:00 PM', '6:00 PM'],
        // extra = additional pesos per guest
        'dishes' => [
            'Pancit Canton Bilao' => ['desc' => 'Stir-fried noodles with vegetables.', 'badge' => 'Best seller', 'extra' => 0],
            'Lumpia Shanghai' => ['desc' => 'Crispy pork rolls with sweet chili.', 'badge' => 'Crowd favorite', 'extra' => 0],
            'Kare-Kare' => ['desc' => 'Oxtail peanut stew with bagoong.', 'badge' => 'Signature', 'extra' => 0],
            'Lechon Kawali' => ['desc' => 'Crispy fried pork belly.', 'badge' => '+₱10/guest', 'extra' => 10],
            'Sizzling Sisig' => ['desc' => 'Chopped pork with onions and chili.', 'badge' => '', 'extra' => 0],
            'Dinuguan' => ['desc' => 'Pork blood stew, served with puto.', 'badge' => '', 'extra' => 0],
            'Chicken Inasal' => ['desc' => 'Grilled chicken with annatto oil.', 'badge' => '', 'extra' => 0],
            'Bicol Express' => ['desc' => 'Spicy coconut pork stew.', 'badge' => 'Spicy', 'extra' => 0],
        ],
        'services' => [
            'Buffet Styling Setup' => ['desc' => 'Chafing dishes, table styling and serving utensils.', 'flat' => 350, 'per_guest' => 0, 'label' => '+₱350'],
            'Individual Boxed Meals' => ['desc' => 'Each guest gets a packed meal box.', 'flat' => 0, 'per_guest' => 15, 'label' => '+₱15/guest'],
            'Self-Pickup / Tray Only' => ['desc' => 'Pick up trays at Tayug kitchen.', 'flat' => 0, 'per_guest' => 0, 'label' => 'Free'],
        ],
    ],

    'tiers' => [
        ['name' => 'Barkada Silog Feast', 'desc' => 'Bilao silog meals for small get-togethers.', 'serves' => 'Serves 10–15', 'price' => 3500, 'pax' => 15,
            'perks' => ['Tapsilog, Longsilog & Tosilog bilao', 'Garlic rice and fried eggs', 'Dipping condiments included', 'Free pickup at Tayug kitchen'],
            'events' => ['Birthdays', 'Family Reunions']],
        ['name' => 'Solo Boda Catering', 'desc' => 'Full ulam spread with rice for weddings and milestones.', 'serves' => 'Serves 40–50', 'price' => 12000, 'pax' => 50,
            'perks' => ['Choice of 4 ulam dishes', 'Unlimited steamed rice', 'Pancit & lumpia bilao', 'Serving utensils & chafing dishes', 'Delivery within Tayug'],
            'events' => ['Birthdays', 'Fiestas']],
        ['name' => 'Fiesta Buffet Setup', 'desc' => 'Complete buffet line with staff, ready for the whole barangay.', 'serves' => 'Serves 80–100', 'price' => 24000, 'pax' => 100,
            'perks' => ['6 ulam dishes + dessert', 'Buffet tables & chafing setup', 'Service crew for 4 hours', 'Free tasting for the host'],
            'events' => ['Fiestas', 'Corporate']],
        ['name' => 'Grand Reunion Celebration', 'desc' => 'Big-batch favorites for large family reunions.', 'serves' => 'Serves 60–80', 'price' => 18500, 'pax' => 80,
            'perks' => ['Lechon kawali & sisig trays', 'Pancit, lumpia and kare-kare', 'Halo-halo station add-on', 'Delivery & setup included'],
            'events' => ['Family Reunions']],
        ['name' => 'Corporate & Team Lunch Banquet', 'desc' => 'Boxed or buffet lunches for meetings and company events.', 'serves' => 'Serves 20–60', 'price' => 9000, 'pax' => 40,
            'perks' => ['Individual boxed silog meals', 'Invoice & official receipt', 'On-time scheduled delivery', 'Flexible headcount'],
            'events' => ['Corporate']],
    ],

    'packages' => [
        ['name' => 'Salo-Salo', 'desc' => 'Cozy table for small family gatherings.', 'price' => 3450, 'was' => 3900, 'pax' => 12, 'featured' => false,
            'perks' => ['3 ulam dishes + pancit', 'Steamed rice for 10–12', 'Free pickup in Tayug'], 'events' => ['Birthdays', 'Reunions']],
        ['name' => 'Family Fiesta', 'desc' => 'Our most loved package for family celebrations.', 'price' => 6800, 'was' => 7600, 'pax' => 25, 'featured' => true,
            'perks' => ['4 ulam dishes + pancit & lumpia', 'Steamed rice for 20–25', 'Free delivery within Tayug', 'Dessert tray included'], 'events' => ['Birthdays', 'Reunions', 'Fiestas']],
        ['name' => 'Barangay Handaan', 'desc' => 'A full buffet spread for big community events.', 'price' => 18250, 'was' => 20500, 'pax' => 60, 'featured' => false,
            'perks' => ['6 ulam dishes + dessert', 'Rice for 50–60', 'Buffet setup & 4-hour crew'], 'events' => ['Fiestas', 'Corporate']],
    ],

    // Payment options shown at checkout
    'payments' => ['GCash (Scan QR)', 'Cash on Pickup / COD'],

    // Menu management
    'dish_categories' => ['Silog', 'Sizzling', 'Ulam', 'Bilao Trays', 'Dessert'],
];
