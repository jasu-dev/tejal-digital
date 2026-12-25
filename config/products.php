<?php

/*
| Products shown on the home page and /products.
| To add one: add an entry here, a route named "products.<key>" and its page in resources/views/products.
*/

$img = 'assets/products/sanchay-card/';

return [
    'items' => [
        'sanchay-card' => [
            'name' => 'Sanchay Card',
            'category' => 'Petrol Pump Software',
            'tagline' => 'Petrol pump management and loyalty software',
            'summary' => 'Run the whole pump from one system: fuel sales, shifts, nozzles, stock, staff and credit customers, plus a loyalty program that brings customers back.',
            'image' => $img . 'cover-product.webp',
            'alt' => 'Sanchay Card petrol pump dashboard with the customer loyalty app',
            'website' => 'https://sanchaycard.com',
            'highlights' => [
                'Sales, shifts, nozzles and fuel stock',
                'Loyalty points, gifts and QR cards',
                'Staff attendance, credit accounts and reports',
                'Android and iOS apps for customers and staff',
            ],
        ],
        'shift-setu' => [
            'name' => 'ShiftSetu',
            'category' => 'Packers & Movers Software',
            'tagline' => 'Software for packers and movers',
            'summary' => 'Manage every move from booking to delivery: orders, packing, vehicles, staff, payments and invoices, with a tracking page your customers can follow.',
            'image' => 'assets/products/shift-setu/cover-product.webp',
            'alt' => 'ShiftSetu dashboard for packers and movers with the customer tracking page on a phone',
            'website' => 'https://shiftsetu.com',
            'highlights' => [
                'Quick booking with GST, advance and balance',
                'Tracking link for every customer, no login needed',
                'Packing checklist, vehicles and staff',
                'Payments, invoices and reports',
            ],
        ],
    ],

    // The two Sanchay Card mobile apps: used on the product page, the portfolio and their case studies
    'apps' => [
        'customer' => [
            'route' => 'portfolio.sanchay-card-app',
            'name' => 'Sanchay Card Customer App',
            'short' => 'Customer App',
            'cover' => $img . 'cover-customer.webp',
            'seo_description' => 'Case study: the Sanchay Card customer app for Android and iOS. A Flutter loyalty app with a digital QR card, points, rewards and order tracking.',
            'summary' => 'A loyalty app for petrol pump customers. They carry a digital QR card, watch their points grow with every fill and redeem them for rewards.',
            'challenge' => 'Paper coupons and stamp cards get lost, and customers never know how many points they have. They needed a card that is always with them and a balance they can trust.',
            'solution' => 'We built one Flutter app for Android and iOS, connected to the Sanchay Card Laravel platform. Points given at the pump show up in the app along with the full history.',
            'features' => [
                ['icon' => 'plugin', 'title' => 'Digital QR card', 'description' => 'Staff scan the card from the phone. The screen brightens by itself so it scans quickly.'],
                ['icon' => 'activity', 'title' => 'Points and history', 'description' => 'Available points on the home screen, with every fill, credit and redemption listed.'],
                ['icon' => 'shopping-bag', 'title' => 'Rewards catalogue', 'description' => 'Browse gifts, add them to a cart, redeem points and follow the order until pickup.'],
                ['icon' => 'users', 'title' => 'Refer a friend', 'description' => 'Customers can invite others to the pump with their own referral code.'],
                ['icon' => 'star', 'title' => 'Ratings', 'description' => 'Rate the last fill anonymously, so the owner sees the score but not the name.'],
                ['icon' => 'tools', 'title' => 'Support tickets', 'description' => 'Raise an issue and follow the replies inside the app.'],
            ],
            'screens' => [
                ['image' => $img . 'customer-home.webp', 'alt' => 'Sanchay Card customer app home screen with QR loyalty card and points'],
                ['image' => $img . 'customer-rewards.webp', 'alt' => 'Sanchay Card customer app rewards catalogue'],
                ['image' => $img . 'customer-history.webp', 'alt' => 'Sanchay Card customer app points history'],
            ],
            'tags' => ['Flutter', 'Android', 'iOS', 'Laravel API', 'QR Code'],
            'play_store' => 'https://play.google.com/store/apps/details?id=com.td.sanchaycard',
            'app_store' => 'https://apps.apple.com/in/app/sanchay-card/id6816062668',
        ],
        'staff' => [
            'route' => 'portfolio.sanchay-card-staff-app',
            'name' => 'Sanchay Card Pump Staff App',
            'short' => 'Pump Staff App',
            'cover' => $img . 'cover-staff.webp',
            'seo_description' => 'Case study: the Sanchay Card staff app for Android and iOS. Petrol pump employees add points, mark attendance and manage shifts and nozzles.',
            'summary' => 'The work app for petrol pump employees. They scan customer cards, add points, mark attendance and handle their shift and nozzles from a phone.',
            'challenge' => 'Attendance registers, meter readings and loyalty points were separate jobs at a busy pump, and there was no easy way to check any of them later.',
            'solution' => 'We built a separate Flutter app for staff on the same Laravel platform. Points need a meter photo and attendance checks the phone’s location, so each entry can be verified.',
            'features' => [
                ['icon' => 'plugin', 'title' => 'Scan and add points', 'description' => 'Scan the customer’s QR card or search by phone, enter the sale and add points.'],
                ['icon' => 'check', 'title' => 'Meter photo proof', 'description' => 'Staff take a photo of the meter when adding points, so an entry can be checked later.'],
                ['icon' => 'map-pin', 'title' => 'Location-based attendance', 'description' => 'Attendance checks the distance from the pump and includes a selfie.'],
                ['icon' => 'time', 'title' => 'Shifts and nozzles', 'description' => 'See today’s shift and nozzles, record meter readings and close the shift.'],
                ['icon' => 'shopping-bag', 'title' => 'Gift handover', 'description' => 'Redeem points and hand over gifts at the counter with a photo.'],
                ['icon' => 'activity', 'title' => 'Daily sales', 'description' => 'Record the day’s sales from the phone instead of a register.'],
            ],
            'screens' => [
                ['image' => $img . 'staff-dashboard.webp', 'alt' => 'Sanchay Card staff app dashboard with points given and fuel sold'],
                ['image' => $img . 'staff-today.webp', 'alt' => 'Sanchay Card staff app showing the shift and assigned nozzles'],
                ['image' => $img . 'staff-attendance.webp', 'alt' => 'Sanchay Card staff app attendance screen with distance from the pump'],
            ],
            'tags' => ['Flutter', 'Android', 'iOS', 'Laravel API', 'GPS Attendance'],
            'play_store' => 'https://play.google.com/store/apps/details?id=com.td.sanchaystaff',
            'app_store' => 'https://apps.apple.com/in/app/sanchaycard-pump-staff/id6839574939',
        ],
    ],
];
