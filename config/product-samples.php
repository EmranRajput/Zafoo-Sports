<?php

// Catalog samples supplement the team kits. Feature coordinates are percentages of each image.
return [
    'football-uniforms' => [
        'slug' => 'blackout-24', 'name' => 'Blackout 24 Football Set',
        'desc' => 'A black V-neck jersey with two red sleeve bands and an outlined 24. The matching padded pants carry a red stripe down the outside leg.',
        'customize' => 'Choose a number outline that stands out against your team color. Leave space above the number for your club name and match the stripe on the pants to the sleeves.',
        'points' => [
            'front' => [[37, 34, 'Block number', 'Light outline on red'], [85, 73, 'Leg padding', 'Shaped panels']],
            'side' => [[46, 21, 'Sleeve bands', 'Two red stripes'], [62, 68, 'Leg stripe', 'Red outer stripe']],
            'back' => [[42, 28, 'Jersey back', 'Player number placement']],
        ],
    ],
    'basketball-uniforms' => [
        'slug' => 'court-20', 'name' => 'Court 20 Basketball Set',
        'desc' => 'A bright orange mesh jersey with dark trim and a matching pair of shorts. The chevrons on each leg echo the navy number on the chest.',
        'customize' => 'Adjust the depth of the neckline, the inseam of the shorts and the width of the chevrons. Set the number size for home and away kits.',
        'points' => [
            'front' => [[31, 17, 'Contrast binding', 'Navy and white neckline'], [88, 73, 'Leg chevrons', 'Two angled bands']],
            'side' => [[56, 72, 'Shorts trim', 'Side panel graphics']],
            'back' => [[39, 31, 'Back panel', 'Player number placement']],
        ],
    ],
    'hoodies-joggers' => [
        'slug' => 'oatmeal-warmup', 'name' => 'Oatmeal Warmup Set',
        'desc' => 'A light pullover with a deep red hood lining, striped sleeves and a front pouch pocket. A single stripe runs down the matching cuffed joggers.',
        'customize' => 'Match the hood lining to the stripe on the joggers and use the second sleeve band for an accent color. Add a chest crest or a small thigh logo.',
        'points' => [
            'front' => [[36, 9, 'Hood lining', 'Deep red contrast'], [84, 94, 'Ribbed cuffs', 'Tapered ankle']],
            'side' => [[64, 68, 'Leg stripe', 'Contrast outer seam']],
            'back' => [[38, 12, 'Hood shape', 'Room for a back print below the hood']],
        ],
    ],
    'varsity-jackets' => [
        'slug' => 'letter-z', 'name' => 'Letter Z Varsity Jacket',
        'desc' => 'Cream sleeves frame a scarlet body with a raised Z patch. Black and cream stripes run around the collar, cuffs and waistband.',
        'customize' => 'Swap the Z for your school initial and match the pocket trim to the sleeves. The plain back has room for an arched team name or a graduating class year.',
        'points' => [
            'front' => [[65, 36, 'Letter patch', 'Cream initial with a dark border'], [26, 65, 'Welt pocket', 'Angled cream trim']],
            'side' => [[53, 44, 'Contrast sleeve', 'Cream panel from shoulder to cuff'], [48, 89, 'Striped cuff', 'Twin cream bands']],
            'back' => [[50, 14, 'Ribbed collar', 'Black and cream stripes'], [50, 55, 'Back panel', 'Unbroken scarlet field']],
        ],
    ],
    't-shirts' => [
        'slug' => 'forest-stripe', 'name' => 'Forest Stripe T-Shirt',
        'desc' => 'An emerald crewneck with a straight hem and two narrow cream stripes on each sleeve. The plain body keeps the front clear for a club graphic.',
        'customize' => 'Pair your team colors on the sleeve bands. Place a small logo below the shoulder or use the full chest for a tournament print.',
        'points' => [
            'front' => [[51, 22, 'Crewneck', 'Matching green trim'], [17, 40, 'Twin bands', 'Cream sleeve stripes']],
            'side' => [[53, 39, 'Sleeve edge', 'Stripes follow the hem']],
            'back' => [[50, 15, 'Back neck', 'High round neckline']],
        ],
    ],
    'polo-shirts' => [
        'slug' => 'navy-piped', 'name' => 'Navy Trim Polo',
        'desc' => 'A two-button navy polo with narrow white piping on the collar and sleeve edges. The clean chest panel suits a small embroidered crest.',
        'customize' => 'Choose a contrasting trim to match your club or staff uniform. Set the crest width and thread colors before reviewing a sample.',
        'points' => [
            'front' => [[50, 33, 'Button placket', 'Two navy buttons'], [75, 19, 'Collar edge', 'Fine white piping']],
            'side' => [[54, 42, 'Sleeve cuff', 'Matching white line']],
            'back' => [[50, 12, 'Folded collar', 'Contrast edge across the back']],
        ],
    ],
    'sweatshirts' => [
        'slug' => 'forest-raglan', 'name' => 'Forest Raglan Sweatshirt',
        'desc' => 'Forest green sleeves meet the heather gray body at diagonal shoulder seams. The ribbed neck and cuffs pick up the sleeve color.',
        'customize' => 'Keep the gray center or choose a different base to frame a full chest print. Customize the cuffs and waistband independently.',
        'points' => [
            'front' => [[31, 27, 'Raglan seam', 'Diagonal shoulder panel'], [54, 82, 'Waistband', 'Heather gray ribbing']],
            'side' => [[38, 88, 'Sleeve cuff', 'Deep green ribbing']],
            'back' => [[35, 24, 'Back seam', 'Raglan sleeve join']],
        ],
    ],
    'shorts' => [
        'slug' => 'sand-cargo', 'name' => 'Sand Cargo Shorts',
        'desc' => 'Sand-colored cargo shorts with a gathered waist and a matching drawcord. Two flap pockets sit below the slanted hand pockets.',
        'customize' => 'Set the pocket depth and leg length for your collection. Add a small woven label to the flap or use a contrasting drawcord.',
        'points' => [
            'front' => [[49, 25, 'Drawcord', 'Adjustable waist'], [17, 58, 'Cargo pocket', 'Wide flap opening']],
            'side' => [[45, 32, 'Hand pocket', 'Slanted opening'], [50, 53, 'Pocket flap', 'Side placement']],
            'back' => [[45, 18, 'Waistband', 'Gathered finish']],
        ],
    ],
    'leggings' => [
        'slug' => 'teal-contour', 'name' => 'Teal Contour Leggings',
        'desc' => 'Deep teal leggings with a wide waistband and curved seams down the legs. The solid color keeps the panel lines visible from hip to ankle.',
        'customize' => 'Choose a full or cropped inseam. Place a small logo on the back of the waistband or add a vertical print to the lower leg.',
        'points' => [
            'front' => [[51, 12, 'High waist', 'Broad waistband'], [30, 54, 'Panel seam', 'Curved leg line']],
            'side' => [[50, 34, 'Side panel', 'Contoured seam']],
            'back' => [[50, 17, 'Waist seam', 'Full-width band']],
        ],
    ],
    'tank-tops' => [
        'slug' => 'royal-mesh', 'name' => 'Royal Mesh Tank',
        'desc' => 'A royal blue training tank with white binding around the scoop neck and armholes. The mesh body finishes in a straight hem.',
        'customize' => 'Set the armhole depth for your training sessions. Choose a contrasting binding color, then size a front graphic or team number to fit the chest.',
        'points' => [
            'front' => [[48, 21, 'Scoop neck', 'Narrow white binding'], [64, 55, 'Mesh body', 'Royal blue knit']],
            'side' => [[51, 40, 'Armhole', 'White edge binding']],
            'back' => [[50, 10, 'Back neckline', 'Higher than the front']],
        ],
    ],
];
