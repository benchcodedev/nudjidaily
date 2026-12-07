<?php

/*
|--------------------------------------------------------------------------
| Nudji Daily FAQ (8 Neutral Questions)
|--------------------------------------------------------------------------
| Answers strictly rely on verified facts. Items needing client sign-off
| include needs_confirmation => true and a clear TODO note.
*/

return [
    [
        'question' => 'Do I need hot water to prepare Nudji Daily?',
        'answer' => 'Not at all! Nudji Daily is made to mix or shake directly with cold water or room-temperature water. No kettle or hot water dispenser needed — ideal for commutes, office desks, travel, and gym days.',
        'needs_confirmation' => false,
    ],
    [
        'question' => 'How much water should I use per sachet?',
        'answer' => 'You can adjust cold or room-temp water to your preferred thickness, then shake until smooth. For the official recommended water measurement, please follow the preparation guide printed on the sachet.',
        'needs_confirmation' => true, // TODO: confirm exact recommended ml water with client
        'todo_note' => 'TODO: confirm official recommended water volume (ml) per sachet with client.',
    ],
    [
        'question' => 'What are the key nutrition numbers per sachet?',
        'answer' => 'Each oatmeal-based Nudji Daily sachet provides balanced nutrition of approximately 240 kcal, 14g of protein, 9g of fiber, and around 1.5g of fat.',
        'needs_confirmation' => false,
    ],
    [
        'question' => 'Which flavors and pack sizes are available?',
        'answer' => 'Nudji Daily comes in Hojicha, Taro, and Mix Pack options in a 6-sachet pack (approx. Rp134,000) and a 12-sachet pack (approx. Rp247,000). Check our official Shopee store for live stock and promos.',
        'needs_confirmation' => true, // TODO: confirm active flavor lineup & official pricing with client
        'todo_note' => 'TODO: confirm active variants and official 6- & 12-sachet pricing with client.',
    ],
    [
        'question' => 'Can I mix it in a regular glass if I don’t have a shaker?',
        'answer' => 'Yes! Pour the sachet into a glass, stir first with a small splash of cold or room-temp water until smooth, then add the remaining water. A shaker bottle simply makes the process even faster on the go.',
        'needs_confirmation' => false,
    ],
    [
        'question' => 'When is the best time to enjoy Nudji Daily?',
        'answer' => 'Whenever your schedule gets tight — many people enjoy it as a quick morning option before commuting, an easy post-workout shake, during travel, or between busy work meetings.',
        'needs_confirmation' => false,
    ],
    [
        'question' => 'Where can I check the full ingredient list and allergen details?',
        'answer' => 'Full ingredients, storage guidance, and allergen notices are printed directly on the official Nudji Daily packaging. Feel free to message us via WhatsApp or Instagram @nudjidaily if you’d like a photo of the latest pack label.',
        'needs_confirmation' => true, // TODO: confirm official ingredients, allergens & storage note with client
        'todo_note' => 'TODO: confirm official ingredient list, allergen details, and storage guide with client.',
    ],
    [
        'question' => 'How do ordering and shipping work?',
        'answer' => 'You can order directly through any "Shop Now" button, which takes you to our Shopee store. For bulk orders, office pantry inquiries, or collaborations, reach out via our Contact page or DM @nudjidaily.',
        'needs_confirmation' => true, // TODO: confirm shipping schedule & dispatch city with client
        'todo_note' => 'TODO: confirm shipping cutoff times and dispatch location with client.',
    ],
];
