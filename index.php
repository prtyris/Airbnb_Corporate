<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Airbnb</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            scroll-behavior: smooth;
        }
        .hero-gradient {
            background: linear-gradient(135deg, #FF385C 0%, #FC1E62 50%, #4f46e5 100%);
        }
        .card-hover {
            transition: all 0.3s ease;
        }
        .card-hover:hover {
            transform: translateY(-8px);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        }
        .search-form {
            backdrop-filter: blur(10px);
            background: rgba(255, 255, 255, 0.95);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        }
        .category-card:hover .category-icon {
            transform: scale(1.15) rotate(5deg);
            transition: all 0.3s ease;
        }
        .nav-link {
            position: relative;
            transition: all 0.3s ease;
        }
        .nav-link::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: -5px;
            left: 50%;
            background: linear-gradient(90deg, #FF385C, #4f46e5);
            transition: all 0.3s ease;
            transform: translateX(-50%);
        }
        .nav-link:hover::after {
            width: 100%;
        }
        .floating-elements {
            position: absolute;
            top: 20%;
            left: 10%;
            animation: float 6s ease-in-out infinite;
        }
        .floating-elements:nth-child(2) {
            top: 60%;
            left: 80%;
            animation-delay: -2s;
        }
        .floating-elements:nth-child(3) {
            top: 40%;
            left: 85%;
            animation-delay: -4s;
        }
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }
        .gradient-text {
            background: linear-gradient(135deg, #FF385C, #4f46e5);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .tab-active {
            background: linear-gradient(135deg, #FF385C, #4f46e5);
        }
    </style>
</head>
<body class="bg-gray-50 text-gray-900">
    <!-- Header -->
    <header class="sticky top-0 bg-white z-50 shadow-lg">
        <div class="max-w-7xl mx-auto flex items-center justify-between px-4 py-4">
            <div class="flex items-center space-x-8">
                <a href="#" class="flex items-center space-x-2">
                    <img src="logo.png" alt="Airbnb Logo" class="w-10 h-10 rounded-full object-cover border-2 border-pink-500">
                    <span class="text-2xl font-bold gradient-text">Airbnb</span>
                </a>
                <nav class="hidden lg:flex items-center space-x-8">
                    <a href="#stays" class="nav-link font-medium">Stays</a>
                    <a href="#experiences" class="nav-link font-medium">Experiences</a>
                    <a href="#packages" class="nav-link font-medium">Vacation Packages</a>
                    <a href="#flights" class="nav-link font-medium">Flights</a>
                </nav>
            </div>
            <div class="flex items-center space-x-4">
                <a href="#" class="hidden md:block text-gray-700 hover:text-pink-500 px-4 py-2 rounded-full font-medium transition">Become a Host</a>
                <button class="p-2 rounded-full hover:bg-gray-100 transition">
                    <i class="fas fa-globe text-gray-600"></i>
                </button>
                <button class="flex items-center space-x-2 bg-gradient-to-r from-pink-500 to-indigo-600 text-white rounded-full px-4 py-2 hover:shadow-lg transition">
                    <i class="fas fa-user"></i>
                    <span class="hidden md:block">Account</span>
                </button>
            </div>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="hero-gradient text-white py-20 relative overflow-hidden">
        <div class="floating-elements w-20 h-20 bg-white bg-opacity-10 rounded-full"></div>
        <div class="floating-elements w-12 h-12 bg-white bg-opacity-20 rounded-full"></div>
        <div class="floating-elements w-16 h-16 bg-white bg-opacity-15 rounded-full"></div>
        
        <div class="max-w-7xl mx-auto px-4 relative z-10">
            <div class="max-w-4xl mx-auto text-center">
                <h1 class="text-5xl md:text-7xl font-bold mb-8 leading-tight">
                    Your Journey <br>
                    <span class="text-yellow-300">Starts Here</span>
                </h1>
                <p class="text-xl md:text-2xl mb-12 text-white text-opacity-90">
                    Discover amazing places to stay, unique experiences, and unforgettable vacation packages
                </p>
                
                <div class="search-form rounded-2xl p-8 max-w-5xl mx-auto">

                    <div class="flex justify-center mb-6">
                        <div class="flex bg-gray-100 rounded-full p-1">
                            <button class="tab-active text-white px-6 py-2 rounded-full font-medium transition" onclick="showTab('stays')">
                                <i class="fas fa-home mr-2"></i>Stays
                            </button>
                            <button class="text-gray-600 px-6 py-2 rounded-full font-medium hover:text-gray-900 transition" onclick="showTab('experiences')">
                                <i class="fas fa-map-marked-alt mr-2"></i>Experiences
                            </button>
                            <button class="text-gray-600 px-6 py-2 rounded-full font-medium hover:text-gray-900 transition" onclick="showTab('packages')">
                                <i class="fas fa-suitcase mr-2"></i>Packages
                            </button>
                        </div>
                    </div>

                    <form method="POST" action="search.php" class="grid grid-cols-1 md:grid-cols-5 gap-4">
                        <div class="md:col-span-2">
                            <label class="block text-gray-700 font-semibold mb-2">Where</label>
                            <div class="flex items-center border border-gray-200 rounded-xl px-4 py-4 bg-white hover:shadow-md transition">
                                <i class="fas fa-map-marker-alt text-pink-500 mr-3"></i>
                                <input type="text" name="destination" placeholder="Search destinations" class="w-full focus:outline-none text-gray-700">
                            </div>
                        </div>
                        <div>
                            <label class="block text-gray-700 font-semibold mb-2">Check in</label>
                            <div class="flex items-center border border-gray-200 rounded-xl px-4 py-4 bg-white hover:shadow-md transition">
                                <i class="fas fa-calendar text-pink-500 mr-3"></i>
                                <input type="date" name="checkin" class="w-full focus:outline-none text-gray-700">
                            </div>
                        </div>
                        <div>
                            <label class="block text-gray-700 font-semibold mb-2">Check out</label>
                            <div class="flex items-center border border-gray-200 rounded-xl px-4 py-4 bg-white hover:shadow-md transition">
                                <i class="fas fa-calendar text-pink-500 mr-3"></i>
                                <input type="date" name="checkout" class="w-full focus:outline-none text-gray-700">
                            </div>
                        </div>
                        <div class="flex items-end">
                            <button type="submit" class="w-full bg-gradient-to-r from-pink-500 to-indigo-600 text-white py-4 rounded-xl font-semibold hover:shadow-xl transition-all transform hover:scale-105">
                                <i class="fas fa-search mr-2"></i>Search
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Categories -->
    <section class="py-12 bg-white">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex space-x-8 overflow-x-auto scrollbar-hide py-4">
                <?php
                $categories = [
                    ['icon' => 'fa-umbrella-beach', 'name' => 'Beach', 'color' => 'blue'],
                    ['icon' => 'fa-mountain', 'name' => 'Mountain', 'color' => 'green'],
                    ['icon' => 'fa-city', 'name' => 'City', 'color' => 'purple'],
                    ['icon' => 'fa-home', 'name' => 'Tiny Homes', 'color' => 'yellow'],
                    ['icon' => 'fa-swimming-pool', 'name' => 'Luxury', 'color' => 'pink'],
                    ['icon' => 'fa-tree', 'name' => 'Countryside', 'color' => 'indigo']
                ];
                
                foreach ($categories as $category) {
                    echo '
                    <div class="category-card flex flex-col items-center text-center min-w-[80px] cursor-pointer group">
                        <div class="category-icon w-16 h-16 rounded-full bg-gradient-to-r from-'.$category['color'].'-100 to-'.$category['color'].'-200 flex items-center justify-center mb-3 group-hover:from-'.$category['color'].'-500 group-hover:to-'.$category['color'].'-600 transition-all duration-300">
                            <i class="fas '.$category['icon'].' text-2xl text-'.$category['color'].'-600 group-hover:text-white transition-colors"></i>
                        </div>
                        <span class="text-sm font-medium text-gray-700">'.$category['name'].'</span>
                    </div>';
                }
                ?>
            </div>
        </div>
    </section>

    <!-- Popular Properties -->
    <section id="stays" class="py-16 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex justify-between items-center mb-12">
                <h2 class="text-4xl font-bold gradient-text">Popular Stays</h2>
                <a href="#" class="text-pink-500 font-semibold hover:text-pink-600 transition">View All →</a>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                <?php
                $properties = [
                    [
                        'image' => 'superhost.avif',
                        'title' => 'Modern City Apartment',
                        'location' => 'Cebu City, Philippines',
                        'dates' => 'Nov 12 - 17',
                        'price' => '1,849',
                        'rating' => '4.92',
                        'badge' => 'Superhost',
                        'badge_color' => 'from-pink-500 to-pink-600'
                    ],
                    [
                        'image' => 'trending.avif',
                        'title' => 'Luxury Pool Condo',
                        'location' => 'Manila, Philippines',
                        'dates' => 'Dec 5 - 10',
                        'price' => '2,945',
                        'rating' => '4.88',
                        'badge' => 'Trending',
                        'badge_color' => 'from-green-500 to-green-600'
                    ],
                    [
                        'image' => 'boracay.jpg',
                        'title' => 'Beachfront Villa',
                        'location' => 'Boracay, Philippines',
                        'dates' => 'Jan 3 - 8',
                        'price' => '3,709',
                        'rating' => '4.96',
                        'badge' => '',
                        'badge_color' => ''
                    ],
                    [
                        'image' => 'baguio.jpg',
                        'title' => 'Mountain Retreat',
                        'location' => 'Baguio, Philippines',
                        'dates' => 'Nov 20 - 25',
                        'price' => '2,260',
                        'rating' => '4.85',
                        'badge' => 'New',
                        'badge_color' => 'from-blue-500 to-blue-600'
                    ]
                ];
                
                foreach ($properties as $property) {
                    echo '
                    <article class="card-hover bg-white rounded-2xl overflow-hidden shadow-lg">
                        <div class="relative">
                            <img src="'.$property['image'].'" alt="'.$property['title'].'" class="w-full h-56 object-cover">
                            <button class="absolute top-4 right-4 w-10 h-10 bg-white bg-opacity-80 rounded-full flex items-center justify-center hover:bg-opacity-100 transition">
                                <i class="far fa-heart text-gray-600 hover:text-pink-500 transition"></i>
                            </button>';
                            
                    if ($property['badge']) {
                        echo '<div class="absolute top-4 left-4 bg-gradient-to-r '.$property['badge_color'].' text-white text-xs font-semibold rounded-full px-3 py-1">
                                '.$property['badge'].'
                            </div>';
                    }
                    
                    echo '</div>
                        <div class="p-6">
                            <div class="flex justify-between items-start mb-2">
                                <h3 class="font-semibold text-gray-900 text-lg">'.$property['title'].'</h3>
                                <div class="flex items-center">
                                    <i class="fas fa-star text-yellow-400 text-sm"></i>
                                    <span class="text-sm font-medium ml-1">'.$property['rating'].'</span>
                                </div>
                            </div>
                            <p class="text-gray-600 mb-2">'.$property['location'].'</p>
                            <p class="text-gray-500 text-sm mb-3">'.$property['dates'].'</p>
                            <p class="font-bold text-xl text-gray-900">₱'.$property['price'].' <span class="font-normal text-sm text-gray-500">night</span></p>
                        </div>
                    </article>';
                }
                ?>
            </div>
        </div>
    </section>

    <!-- Vacation Packages -->
    <section id="packages" class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex justify-between items-center mb-12">
                <h2 class="text-4xl font-bold gradient-text">Vacation Packages</h2>
                <a href="#" class="text-pink-500 font-semibold hover:text-pink-600 transition">View All →</a>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <?php
                $packages = [
                    [
                        'image' => 'batanes.jpg',
                        'title' => 'Tropical Paradise Escape',
                        'description' => '7 days all inclusive',
                        'location' => 'Batanes, Philippines',
                        'price' => '89,900',
                        'description_text' => 'Experience pristine beaches, crystal-clear waters, and luxurious accommodations in one of the world\'s most beautiful islands.',
                        'badge' => 'Best Value',
                        'badge_color' => 'bg-yellow-400',
                        'features' => ['Flight Included', 'All Meals', 'Activities']
                    ],
                    [
                        'image' => 'palawan.jpg',
                        'title' => 'Mountain Adventure Tour',
                        'description' => '5 days guided expedition',
                        'location' => 'Palawan, Philippines',
                        'price' => '65,500',
                        'description_text' => 'Discover breathtaking mountain landscapes, traditional villages, and experience thrilling outdoor activities with expert guides.',
                        'badge' => 'Adventure',
                        'badge_color' => 'bg-green-400',
                        'features' => ['Trekking', 'Photography', 'Group Tours']
                    ]
                ];
                
                foreach ($packages as $package) {
                    echo '
                    <div class="card-hover bg-white rounded-2xl overflow-hidden shadow-xl">
                        <div class="h-72 overflow-hidden relative">
                            <img src="'.$package['image'].'" alt="'.$package['title'].'" class="w-full h-full object-cover">
                            <div class="absolute inset-0 bg-gradient-to-t from-black via-transparent to-transparent opacity-80"></div>
                            <div class="absolute bottom-6 left-6 text-white">
                                <h3 class="text-3xl font-bold mb-2">'.$package['title'].'</h3>
                                <p class="text-xl opacity-90">'.$package['description'].'</p>
                            </div>
                            <div class="absolute top-6 right-6 '.$package['badge_color'].' text-gray-900 text-sm font-bold rounded-full px-4 py-2">
                                '.$package['badge'].'
                            </div>
                        </div>
                        <div class="p-8">
                            <div class="flex justify-between items-center mb-4">
                                <div class="flex items-center text-gray-600">
                                    <i class="fas fa-map-marker-alt mr-2 text-pink-500"></i>
                                    <span class="font-medium">'.$package['location'].'</span>
                                </div>
                                <span class="text-3xl font-bold text-pink-500">₱'.$package['price'].'</span>
                            </div>
                            <p class="text-gray-600 mb-6">'.$package['description_text'].'</p>
                            <div class="flex justify-between items-center">
                                <div class="flex items-center space-x-4 text-sm text-gray-500">';
                                
                    foreach ($package['features'] as $feature) {
                        echo '<span><i class="fas fa-'.strtolower(str_replace(' ', '-', $feature)).' mr-1"></i>'.$feature.'</span>';
                    }
                                
                    echo '</div>
                                <button class="bg-gradient-to-r from-pink-500 to-indigo-600 text-white px-6 py-3 rounded-xl font-semibold hover:shadow-lg transition-all transform hover:scale-105">
                                    Book Now
                                </button>
                            </div>
                        </div>
                    </div>';
                }
                ?>
            </div>
        </div>
    </section>

    <!-- Experiences -->
    <section id="experiences" class="py-16 bg-gradient-to-br from-indigo-50 to-pink-50">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex justify-between items-center mb-12">
                <h2 class="text-4xl font-bold gradient-text">Unique Experiences</h2>
                <a href="#" class="text-pink-500 font-semibold hover:text-pink-600 transition">View All →</a>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <?php
                $experiences = [
                    [
                        'image' => 'samal.jpg',
                        'location' => 'Davao City, Philippines',
                        'title' => 'Island Hopping Adventure',
                        'description' => 'Explore pristine islands, snorkel in crystal-clear waters, and enjoy a beach picnic lunch.',
                        'rating' => '4.9',
                        'reviews' => '127',
                        'stars' => 5,
                        'price' => '2,500'
                    ],
                    [
                        'image' => 'palawan2.jpg',
                        'location' => 'Palawan, Philippines',
                        'title' => 'Palawan Tropical Getaway',
                        'description' => 'Take a refreshing dip in a stunning pool and enjoy the relaxing atmosphere of Palawan\'s tropical paradise.',
                        'rating' => '4.7',
                        'reviews' => '89',
                        'stars' => 4.5,
                        'price' => '1,800'
                    ],
                    [
                        'image' => 'hotel.jpg',
                        'location' => 'Davao City, Philippines',
                        'title' => 'Elegant City Hotel',
                        'description' => 'Relax in style with modern rooms, excellent service, and a beautiful pool perfect for unwinding.',
                        'rating' => '5.0',
                        'reviews' => '43',
                        'stars' => 5,
                        'price' => '1,200'
                    ]
                ];
                
                foreach ($experiences as $experience) {
                    echo '
                    <article class="card-hover bg-white rounded-2xl overflow-hidden shadow-lg">
                        <img src="'.$experience['image'].'" alt="'.$experience['title'].'" class="w-full h-56 object-cover">
                        <div class="p-6">
                            <div class="flex items-center text-sm text-pink-500 mb-3">
                                <i class="fas fa-map-marker-alt mr-2"></i>
                                <span class="font-medium">'.$experience['location'].'</span>
                            </div>
                            <h3 class="font-bold text-xl text-gray-900 mb-3">'.$experience['title'].'</h3>
                            <p class="text-gray-600 mb-4">'.$experience['description'].'</p>
                            <div class="flex justify-between items-center">
                                <div class="flex items-center">
                                    <div class="flex text-yellow-400 text-sm">';
                                    
                    for ($i = 1; $i <= 5; $i++) {
                        if ($i <= floor($experience['stars'])) {
                            echo '<i class="fas fa-star"></i>';
                        } elseif ($i == ceil($experience['stars']) && $experience['stars'] != floor($experience['stars'])) {
                            echo '<i class="fas fa-star-half-alt"></i>';
                        } else {
                            echo '<i class="far fa-star"></i>';
                        }
                    }
                                    
                    echo '</div>
                                    <span class="text-gray-600 text-sm ml-2">'.$experience['rating'].' ('.$experience['reviews'].')</span>
                                </div>
                                <span class="font-bold text-xl text-pink-500">₱'.$experience['price'].'</span>
                            </div>
                        </div>
                    </article>';
                }
                ?>
            </div>
        </div>
    </section>

    <!-- Review -->
    <section class="py-16 bg-gradient-to-r from-pink-500 to-indigo-600 text-white">
        <div class="max-w-7xl mx-auto px-4">
            <div class="text-center mb-12">
                <h2 class="text-4xl font-bold mb-4">What Our Travelers Say</h2>
                <p class="text-xl opacity-90">Real stories from real adventures</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <?php
                $reviews = [
                    [
                        'initials' => 'EO',
                        'name' => 'Elena May Olaivar',
                        'rating' => 5,
                        'comment' => '"Airbnb made our dream vacation to Palawan absolutely perfect. Every detail was taken care of, and the experiences were beyond our expectations!"'
                    ],
                    [
                        'initials' => 'NA',
                        'name' => 'Nicole Alvarez',
                        'rating' => 5,
                        'comment' => '"The mountain adventure package was incredible! Professional guides, stunning views, and memories that will last a lifetime. Highly recommend!"'
                    ],
                    [
                        'initials' => 'KH',
                        'name' => 'Kristine Ann Bernadatte Hilario',
                        'rating' => 4.5,
                        'comment' => '"Amazing platform with so many options! From cozy stays to thrilling experiences, Airbnb has everything you need for the perfect trip."'
                    ]
                ];
                
                foreach ($reviews as $review) {
                    echo '
                    <div class="bg-white bg-opacity-10 backdrop-filter backdrop-blur-lg p-8 rounded-2xl">
                        <div class="flex items-center mb-6">
                            <div class="w-14 h-14 rounded-full bg-white bg-opacity-20 flex items-center justify-center text-xl font-bold mr-4">
                                '.$review['initials'].'
                            </div>
                            <div>
                                <h4 class="font-bold text-lg">'.$review['name'].'</h4>
                                <div class="flex text-yellow-300">';
                                
                    for ($i = 1; $i <= 5; $i++) {
                        if ($i <= $review['rating']) {
                            echo '<i class="fas fa-star text-sm"></i>';
                        } elseif ($i == ceil($review['rating']) && $review['rating'] != floor($review['rating'])) {
                            echo '<i class="fas fa-star-half-alt text-sm"></i>';
                        } else {
                            echo '<i class="far fa-star text-sm"></i>';
                        }
                    }
                                
                    echo '</div>
                            </div>
                        </div>
                        <p class="text-white text-opacity-90 italic">'.$review['comment'].'</p>
                    </div>';
                }
                ?>
            </div>
        </div>
    </section>

    <!-- Newsletter Signup -->
    <section class="py-16 bg-white">
        <div class="max-w-4xl mx-auto px-4 text-center">
            <h2 class="text-4xl font-bold gradient-text mb-4">Never Miss a Deal</h2>
            <p class="text-xl text-gray-600 mb-8">Get exclusive offers, travel tips, and destination inspiration delivered to your inbox</p>
            <form method="POST" action="subscribe.php" class="flex flex-col md:flex-row gap-4 max-w-lg mx-auto">
                <input type="email" name="email" placeholder="Enter your email address" class="flex-grow px-6 py-4 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-pink-500 focus:border-transparent">
                <button type="submit" class="bg-gradient-to-r from-pink-500 to-indigo-600 text-white px-8 py-4 rounded-xl font-semibold hover:shadow-lg transition-all transform hover:scale-105 whitespace-nowrap">
                    Subscribe
                </button>
            </form>
            <p class="text-sm text-gray-500 mt-4">No spam, unsubscribe anytime</p>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white py-16">
        <div class="max-w-7xl mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-5 gap-8">
                <div class="md:col-span-2">
                    <div class="flex items-center space-x-2 mb-6">
                        <img src="logo.png" alt="Airbnb Logo" class="w-10 h-10 rounded-full object-cover border-2 border-pink-500">
                        <span class="text-2xl font-bold gradient-text">Airbnb</span>
                    </div>
                    <p class="text-gray-300 mb-6 leading-relaxed">Your ultimate travel companion for discovering amazing destinations, unique experiences, and unforgettable memories around the world.</p>
                    <div class="flex space-x-4">
                        <a href="#" class="w-10 h-10 bg-gray-800 rounded-full flex items-center justify-center hover:bg-pink-500 transition">
                            <i class="fab fa-facebook text-lg"></i>
                        </a>
                        <a href="#" class="w-10 h-10 bg-gray-800 rounded-full flex items-center justify-center hover:bg-pink-500 transition">
                            <i class="fab fa-twitter text-lg"></i>
                        </a>
                        <a href="#" class="w-10 h-10 bg-gray-800 rounded-full flex items-center justify-center hover:bg-pink-500 transition">
                            <i class="fab fa-instagram text-lg"></i>
                        </a>
                        <a href="#" class="w-10 h-10 bg-gray-800 rounded-full flex items-center justify-center hover:bg-pink-500 transition">
                            <i class="fab fa-youtube text-lg"></i>
                        </a>
                    </div>
                </div>

                <div>
                    <h4 class="font-bold text-lg mb-6">Company</h4>
                    <ul class="space-y-3">
                        <li><a href="#" class="text-gray-300 hover:text-white transition">About Us</a></li>
                        <li><a href="#" class="text-gray-300 hover:text-white transition">Careers</a></li>
                        <li><a href="#" class="text-gray-300 hover:text-white transition">Press</a></li>
                        <li><a href="#" class="text-gray-300 hover:text-white transition">Blog</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="font-bold text-lg mb-6">Support</h4>
                    <ul class="space-y-3">
                        <li><a href="#" class="text-gray-300 hover:text-white transition">Help Center</a></li>
                        <li><a href="#" class="text-gray-300 hover:text-white transition">Safety</a></li>
                        <li><a href="#" class="text-gray-300 hover:text-white transition">Cancellation</a></li>
                        <li><a href="#" class="text-gray-300 hover:text-white transition">Contact Us</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="font-bold text-lg mb-6">Hosting</h4>
                    <ul class="space-y-3">
                        <li><a href="#" class="text-gray-300 hover:text-white transition">List Your Property</a></li>
                        <li><a href="#" class="text-gray-300 hover:text-white transition">Host Resources</a></li>
                        <li><a href="#" class="text-gray-300 hover:text-white transition">Community Forum</a></li>
                        <li><a href="#" class="text-gray-300 hover:text-white transition">Host Insurance</a></li>
                    </ul>
                </div>
            </div>  

            <div class="border-t border-gray-800 mt-12 pt-8">
                <div class="flex flex-col md:flex-row justify-between items-center">
                    <div class="flex items-center space-x-6 mb-4 md:mb-0">
                        <span class="text-gray-400">© <?php echo date("Y"); ?> Airbnb. All rights reserved.</span>
                        <div class="flex space-x-4">
                            <a href="#" class="text-gray-400 hover:text-white transition text-sm">Privacy</a>
                            <a href="#" class="text-gray-400 hover:text-white transition text-sm">Terms</a>
                            <a href="#" class="text-gray-400 hover:text-white transition text-sm">Cookies</a>
                        </div>
                    </div>
                    <div class="flex items-center space-x-4">
                        <div class="flex items-center space-x-2">
                            <i class="fas fa-globe text-gray-400"></i>
                            <span class="text-gray-400">English (US)</span>
                        </div>
                        <div class="text-gray-400">₱ PHP</div>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <script>
        let currentDate = new Date();
        let selectedCheckin = null;
        let selectedCheckout = null;

        function showTab(tabName) {
            // Remove active class from all tabs
            document.querySelectorAll('button[onclick^="showTab"]').forEach(tab => {
                tab.classList.remove('tab-active', 'text-white');
                tab.classList.add('text-gray-600', 'hover:text-gray-900');
            });
            
            // Add active class to clicked tab
            event.target.classList.add('tab-active', 'text-white');
            event.target.classList.remove('text-gray-600', 'hover:text-gray-900');
        }

        function toggleCalendar(type) {
            const calendar = document.getElementById(`${type}-calendar`);
            const otherCalendar = document.getElementById(type === 'checkin' ? 'checkout-calendar' : 'checkin-calendar');
            
            // Close other calendar
            otherCalendar.classList.add('hidden');
            
            // Toggle current calendar
            calendar.classList.toggle('hidden');
            
            if (!calendar.classList.contains('hidden')) {
                generateCalendar(type, currentDate);
            }
        }

        function generateCalendar(type, date) {
            const monthNames = ["January", "February", "March", "April", "May", "June",
                "July", "August", "September", "October", "November", "December"];
            
            const monthYear = document.getElementById(`${type}-month-year`);
            const datesContainer = document.getElementById(`${type}-dates`);
            
            monthYear.textContent = `${monthNames[date.getMonth()]} ${date.getFullYear()}`;
            
            const firstDay = new Date(date.getFullYear(), date.getMonth(), 1);
            const lastDay = new Date(date.getFullYear(), date.getMonth() + 1, 0);
            const startDate = new Date(firstDay);
            startDate.setDate(startDate.getDate() - firstDay.getDay());
            
            datesContainer.innerHTML = '';
            
            for (let i = 0; i < 42; i++) {
                const cellDate = new Date(startDate);
                cellDate.setDate(startDate.getDate() + i);
                
                const dayElement = document.createElement('div');
                dayElement.textContent = cellDate.getDate();
                dayElement.className = 'p-2 cursor-pointer rounded-lg hover:bg-gray-100 transition-colors';
                
                // Style for dates outside current month
                if (cellDate.getMonth() !== date.getMonth()) {
                    dayElement.className += ' text-gray-300';
                }
                
                // Style for today
                const today = new Date();
                if (cellDate.toDateString() === today.toDateString()) {
                    dayElement.className += ' bg-gray-200 font-semibold';
                }
                
                // Style for past dates
                if (cellDate < today) {
                    dayElement.className = dayElement.className.replace('cursor-pointer hover:bg-gray-100', 'cursor-not-allowed opacity-50');
                } else {
                    dayElement.addEventListener('click', () => selectDate(type, cellDate));
                }
                
                // Highlight selected dates
                if (selectedCheckin && cellDate.toDateString() === selectedCheckin.toDateString()) {
                    dayElement.className += ' bg-gradient-to-r from-pink-500 to-indigo-600 text-white';
                }
                if (selectedCheckout && cellDate.toDateString() === selectedCheckout.toDateString()) {
                    dayElement.className += ' bg-gradient-to-r from-pink-500 to-indigo-600 text-white';
                }
                
                // Highlight range between checkin and checkout
                if (selectedCheckin && selectedCheckout && cellDate > selectedCheckin && cellDate < selectedCheckout) {
                    dayElement.className += ' bg-pink-100 text-pink-800';
                }
                
                datesContainer.appendChild(dayElement);
            }
        }

        function selectDate(type, date) {
            const today = new Date();
            today.setHours(0, 0, 0, 0);
            date.setHours(0, 0, 0, 0);
            
            if (date < today) return;
            
            if (type === 'checkin') {
                selectedCheckin = date;
                // Clear checkout if it's before new checkin
                if (selectedCheckout && selectedCheckout <= selectedCheckin) {
                    selectedCheckout = null;
                    document.getElementById('checkout-display').value = '';
                }
            } else {
                // Ensure checkout is after checkin
                if (selectedCheckin && date <= selectedCheckin) {
                    return;
                }
                selectedCheckout = date;
            }
            
            // Update display
            const displayField = document.getElementById(`${type}-display`);
            displayField.value = formatDate(date);
            
            // Close calendar
            document.getElementById(`${type}-calendar`).classList.add('hidden');
            
            // Regenerate both calendars to update highlighting
            generateCalendar('checkin', currentDate);
            generateCalendar('checkout', currentDate);
        }

        function changeMonth(type, direction) {
            const newDate = new Date(currentDate);
            newDate.setMonth(currentDate.getMonth() + direction);
            
            // Don't allow going to past months
            const today = new Date();
            if (newDate.getFullYear() < today.getFullYear() || 
                (newDate.getFullYear() === today.getFullYear() && newDate.getMonth() < today.getMonth())) {
                return;
            }
            
            currentDate = newDate;
            generateCalendar(type, currentDate);
        }

        function formatDate(date) {
            const month = String(date.getMonth() + 1).padStart(2, '0');
            const day = String(date.getDate()).padStart(2, '0');
            const year = date.getFullYear();
            return `${month}/${day}/${year}`;
        }

        // Close calendars when clicking outside
        document.addEventListener('click', function(event) {
            const checkinCalendar = document.getElementById('checkin-calendar');
            const checkoutCalendar = document.getElementById('checkout-calendar');
            const checkinContainer = event.target.closest('.relative');
            
            if (!checkinContainer || (!checkinContainer.contains(checkinCalendar) && !checkinContainer.contains(checkoutCalendar))) {
                checkinCalendar.classList.add('hidden');
                checkoutCalendar.classList.add('hidden');
            }
        });

        // Smooth scrolling for navigation links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
    </script>
</body>
</html>