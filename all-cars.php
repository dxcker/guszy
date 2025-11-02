<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>รถทั้งหมด - BM CARRENTAL CHIANG RAI</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="styles.css">
</head>
<body class="bg-black">
    <?php include 'header.html'; ?>

    <!-- Hero Section -->
    <section class="hero-section-bg py-20 md:py-24 relative overflow-hidden">
        <div class="container mx-auto px-4 relative z-10">
            <div class="text-center max-w-4xl mx-auto">
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-black mb-6 leading-tight hero-headline">
                    รถทั้งหมดของเรา
                </h1>
                <p class="text-lg md:text-xl text-gray-300 mb-8 max-w-2xl mx-auto">
                    ค้นหารถที่เหมาะกับการเดินทางของคุณในเชียงราย ตั้งแต่รถสปอร์ตหรูไปจนถึงรถครอบครัว
                </p>
            </div>
        </div>
    </section>

    <!-- Cars Grid Section -->
    <section class="py-20 bg-gradient-to-b from-gray-900 to-black">
        <div class="container mx-auto px-4">
            <div class="max-w-7xl mx-auto">
                <div class="mb-8">
                    <h2 class="text-2xl md:text-3xl font-bold text-white mb-2 whitespace-nowrap">รถพรีเมียมของเรา</h2>
                    <p class="text-gray-400 text-sm">พบรถ <span id="car-count" class="text-amber-400 font-bold">8</span> คันให้เลือก</p>
                </div>
                
                <div class="flex flex-col lg:flex-row gap-8">
                    <!-- Filter Sidebar -->
                    <div id="filter-sidebar" class="lg:w-80 flex-shrink-0 hidden lg:block">
                        <div class="bg-gray-900/70 backdrop-blur-md border border-gray-700 rounded-2xl p-6 sticky top-24">
                            <div class="flex justify-between items-center mb-6">
                                <h3 class="text-xl font-bold text-white">ตัวกรองรถ</h3>
                                <div class="flex items-center space-x-2">
                                    <button id="clear-filters" class="text-amber-400 hover:text-amber-300 text-sm font-medium">
                                        <i class="fas fa-times mr-1"></i>ล้างทั้งหมด
                                    </button>
                                    <button id="close-filter-mobile" class="lg:hidden text-gray-400 hover:text-white text-lg">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </div>
                            </div>

                            <!-- Price Range -->
                            <div class="mb-4">
                                <button class="filter-header w-full flex items-center justify-between p-3 bg-gray-800/50 rounded-lg hover:bg-gray-800 transition duration-300" onclick="toggleFilter('price')">
                                    <div class="flex items-center">
                                        <i class="fas fa-tag mr-2 text-amber-400"></i>
                                        <span class="font-semibold text-gray-300">ช่วงราคา</span>
                                    </div>
                                    <i class="fas fa-chevron-down text-gray-400 transition-transform duration-300" id="price-icon"></i>
                                </button>
                                <div class="filter-content hidden mt-3" id="price-content">
                                    <div class="space-y-2">
                                        <label class="flex items-center cursor-pointer">
                                            <input type="radio" name="price-range" value="all" class="text-amber-500 mr-3" checked>
                                            <span class="text-gray-300 text-sm">ทั้งหมด</span>
                                        </label>
                                        <label class="flex items-center cursor-pointer">
                                            <input type="radio" name="price-range" value="0-1000" class="text-amber-500 mr-3">
                                            <span class="text-gray-300 text-sm">฿0 - ฿1,000</span>
                                        </label>
                                        <label class="flex items-center cursor-pointer">
                                            <input type="radio" name="price-range" value="1000-3000" class="text-amber-500 mr-3">
                                            <span class="text-gray-300 text-sm">฿1,000 - ฿3,000</span>
                                        </label>
                                        <label class="flex items-center cursor-pointer">
                                            <input type="radio" name="price-range" value="3000-8000" class="text-amber-500 mr-3">
                                            <span class="text-gray-300 text-sm">฿3,000 - ฿8,000</span>
                                        </label>
                                        <label class="flex items-center cursor-pointer">
                                            <input type="radio" name="price-range" value="8000+" class="text-amber-500 mr-3">
                                            <span class="text-gray-300 text-sm">฿8,000 ขึ้นไป</span>
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <!-- Car Type -->
                            <div class="mb-4">
                                <button class="filter-header w-full flex items-center justify-between p-3 bg-gray-800/50 rounded-lg hover:bg-gray-800 transition duration-300" onclick="toggleFilter('type')">
                                    <div class="flex items-center">
                                        <i class="fas fa-car mr-2 text-amber-400"></i>
                                        <span class="font-semibold text-gray-300">ประเภทรถ</span>
                                    </div>
                                    <i class="fas fa-chevron-down text-gray-400 transition-transform duration-300" id="type-icon"></i>
                                </button>
                                <div class="filter-content hidden mt-3" id="type-content">
                                    <div class="space-y-2">
                                        <label class="flex items-center cursor-pointer">
                                            <input type="checkbox" class="rounded text-amber-500 mr-3" checked>
                                            <span class="text-gray-300 text-sm">รถเก๋ง</span>
                                            <span class="ml-auto text-gray-500 text-xs">(1)</span>
                                        </label>
                                        <label class="flex items-center cursor-pointer">
                                            <input type="checkbox" class="rounded text-amber-500 mr-3" checked>
                                            <span class="text-gray-300 text-sm">รถ SUV</span>
                                            <span class="ml-auto text-gray-500 text-xs">(2)</span>
                                        </label>
                                        <label class="flex items-center cursor-pointer">
                                            <input type="checkbox" class="rounded text-amber-500 mr-3" checked>
                                            <span class="text-gray-300 text-sm">รถกระบะ</span>
                                            <span class="ml-auto text-gray-500 text-xs">(1)</span>
                                        </label>
                                        <label class="flex items-center cursor-pointer">
                                            <input type="checkbox" class="rounded text-amber-500 mr-3" checked>
                                            <span class="text-gray-300 text-sm">รถสปอร์ต</span>
                                            <span class="ml-auto text-gray-500 text-xs">(2)</span>
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <!-- Transmission -->
                            <div class="mb-4">
                                <button class="filter-header w-full flex items-center justify-between p-3 bg-gray-800/50 rounded-lg hover:bg-gray-800 transition duration-300" onclick="toggleFilter('transmission')">
                                    <div class="flex items-center">
                                        <i class="fas fa-cog mr-2 text-amber-400"></i>
                                        <span class="font-semibold text-gray-300">ระบบเกียร์</span>
                                    </div>
                                    <i class="fas fa-chevron-down text-gray-400 transition-transform duration-300" id="transmission-icon"></i>
                                </button>
                                <div class="filter-content hidden mt-3" id="transmission-content">
                                    <div class="space-y-2">
                                        <label class="flex items-center cursor-pointer">
                                            <input type="checkbox" class="rounded text-amber-500 mr-3" checked>
                                            <span class="text-gray-300 text-sm">ออโต้</span>
                                            <span class="ml-auto text-gray-500 text-xs">(6)</span>
                                        </label>
                                        <label class="flex items-center cursor-pointer">
                                            <input type="checkbox" class="rounded text-amber-500 mr-3">
                                            <span class="text-gray-300 text-sm">ธรรมดา</span>
                                            <span class="ml-auto text-gray-500 text-xs">(0)</span>
                                        </label>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Seating Capacity -->
                            <div class="mb-4">
                                <button class="filter-header w-full flex items-center justify-between p-3 bg-gray-800/50 rounded-lg hover:bg-gray-800 transition duration-300" onclick="toggleFilter('seating')">
                                    <div class="flex items-center">
                                        <i class="fas fa-users mr-2 text-amber-400"></i>
                                        <span class="font-semibold text-gray-300">จำนวนที่นั่ง</span>
                                    </div>
                                    <i class="fas fa-chevron-down text-gray-400 transition-transform duration-300" id="seating-icon"></i>
                                </button>
                                <div class="filter-content hidden mt-3" id="seating-content">
                                    <div class="space-y-2">
                                        <label class="flex items-center cursor-pointer">
                                            <input type="checkbox" class="rounded text-amber-500 mr-3" checked>
                                            <span class="text-gray-300 text-sm">2 ที่นั่ง</span>
                                            <span class="ml-auto text-gray-500 text-xs">(2)</span>
                                        </label>
                                        <label class="flex items-center cursor-pointer">
                                            <input type="checkbox" class="rounded text-amber-500 mr-3" checked>
                                            <span class="text-gray-300 text-sm">5 ที่นั่ง</span>
                                            <span class="ml-auto text-gray-500 text-xs">(3)</span>
                                        </label>
                                        <label class="flex items-center cursor-pointer">
                                            <input type="checkbox" class="rounded text-amber-500 mr-3" checked>
                                            <span class="text-gray-300 text-sm">7 ที่นั่ง</span>
                                            <span class="ml-auto text-gray-500 text-xs">(1)</span>
                                        </label>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Features -->
                            <div class="mb-4">
                                <button class="filter-header w-full flex items-center justify-between p-3 bg-gray-800/50 rounded-lg hover:bg-gray-800 transition duration-300" onclick="toggleFilter('features')">
                                    <div class="flex items-center">
                                        <i class="fas fa-star mr-2 text-amber-400"></i>
                                        <span class="font-semibold text-gray-300">ฟีเจอร์พิเศษ</span>
                                    </div>
                                    <i class="fas fa-chevron-down text-gray-400 transition-transform duration-300" id="features-icon"></i>
                                </button>
                                <div class="filter-content hidden mt-3" id="features-content">
                                    <div class="space-y-2">
                                        <label class="flex items-center cursor-pointer">
                                            <input type="checkbox" class="rounded text-amber-500 mr-3" checked>
                                            <span class="text-gray-300 text-sm">แอร์</span>
                                        </label>
                                        <label class="flex items-center cursor-pointer">
                                            <input type="checkbox" class="rounded text-amber-500 mr-3" checked>
                                            <span class="text-gray-300 text-sm">GPS</span>
                                        </label>
                                        <label class="flex items-center cursor-pointer">
                                            <input type="checkbox" class="rounded text-amber-500 mr-3" checked>
                                            <span class="text-gray-300 text-sm">Bluetooth</span>
                                        </label>
                                        <label class="flex items-center cursor-pointer">
                                            <input type="checkbox" class="rounded text-amber-500 mr-3">
                                            <span class="text-gray-300 text-sm">Sunroof</span>
                                        </label>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Sort Options -->
                            <div class="mb-6">
                                <button class="filter-header w-full flex items-center justify-between p-3 bg-gray-800/50 rounded-lg hover:bg-gray-800 transition duration-300" onclick="toggleFilter('sort')">
                                    <div class="flex items-center">
                                        <i class="fas fa-sort mr-2 text-amber-400"></i>
                                        <span class="font-semibold text-gray-300">เรียงตาม</span>
                                    </div>
                                    <i class="fas fa-chevron-down text-gray-400 transition-transform duration-300" id="sort-icon"></i>
                                </button>
                                <div class="filter-content hidden mt-3" id="sort-content">
                                    <select class="hero-form-select w-full text-sm">
                                        <option value="popular">ยอดนิยม</option>
                                        <option value="price-low">ราคาต่ำ - สูง</option>
                                        <option value="price-high">ราคาสูง - ต่ำ</option>
                                        <option value="name">ชื่อรถ A-Z</option>
                                        <option value="newest">ใหม่ล่าสุด</option>
                                    </select>
                                </div>
                            </div>
                            
                            <button class="w-full btn-primary py-3 px-6 rounded-lg font-bold transition duration-300 hidden lg:block">
                                <i class="fas fa-search mr-2"></i>ค้นหารถ
                            </button>
                        </div>
                    </div>
                    
                    <!-- Cars Grid -->
                    <div class="flex-1">
                        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-8">
                    
                            <!-- Car 1: Toyota Yaris -->
                            <div class="car-card rounded-2xl">
                                <div class="h-60 bg-gradient-to-br from-gray-800 to-gray-900 relative overflow-hidden">
                                    <img src="https://images.unsplash.com/photo-1552519507-da3b142c6e3d?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80" 
                                         alt="Toyota Yaris" class="w-full h-full object-cover transform hover:scale-110 transition duration-700">
                                    <div class="absolute bottom-4 left-4 bg-red-600 text-white text-xs font-bold px-2 py-1 rounded">รถเก๋ง</div>
                                </div>
                                <div class="p-6">
                                    <div class="flex justify-between items-start mb-2">
                                        <h3 class="text-xl font-bold text-white">Toyota Yaris</h3>
                                        <div class="text-lg font-bold text-amber-400 whitespace-nowrap">
                                            ฿800<span class="text-sm font-normal text-gray-400">/วัน</span>
                                        </div>
                                    </div>
                                    <p class="text-gray-400 text-sm mb-4">รถเก๋งขนาดกะทัดรัด ประหยัดน้ำมัน เหมาะสำหรับเมือง</p>
                                    <div class="flex justify-between text-sm text-gray-500 mb-4">
                                        <div class="flex items-center"><i class="fas fa-users mr-1"></i><span>5 ที่นั่ง</span></div>
                                        <div class="flex items-center"><i class="fas fa-horse-head mr-1"></i><span>110 HP</span></div>
                                        <div class="flex items-center"><i class="fas fa-cog mr-1"></i><span>ออโต้</span></div>
                                    </div>
                                    <div class="grid grid-cols-2 gap-4">
                                        <button class="w-full bg-gray-700 text-gray-200 hover:bg-gray-600 py-3 rounded-lg font-bold transition duration-300 text-sm">ดูรายละเอียด</button>
                                        <button class="w-full btn-primary py-3 rounded-lg font-bold text-sm">จองตอนนี้</button>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Car 2: Toyota Yaris (Second) -->
                            <div class="car-card rounded-2xl">
                                <div class="h-60 bg-gradient-to-br from-gray-800 to-gray-900 relative overflow-hidden">
                                    <img src="https://images.unsplash.com/photo-1552519507-da3b142c6e3d?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80" 
                                         alt="Toyota Yaris" class="w-full h-full object-cover transform hover:scale-110 transition duration-700">
                                    <div class="absolute bottom-4 left-4 bg-red-600 text-white text-xs font-bold px-2 py-1 rounded">รถเก๋ง</div>
                                </div>
                                <div class="p-6">
                                    <div class="flex justify-between items-start mb-2">
                                        <h3 class="text-xl font-bold text-white">Toyota Yaris</h3>
                                        <div class="text-lg font-bold text-amber-400 whitespace-nowrap">
                                            ฿850<span class="text-sm font-normal text-gray-400">/วัน</span>
                                        </div>
                                    </div>
                                    <p class="text-gray-400 text-sm mb-4">รถเก๋งขนาดกะทัดรัด ประหยัดน้ำมัน เหมาะสำหรับเมือง</p>
                                    <div class="flex justify-between text-sm text-gray-500 mb-4">
                                        <div class="flex items-center"><i class="fas fa-users mr-1"></i><span>5 ที่นั่ง</span></div>
                                        <div class="flex items-center"><i class="fas fa-horse-head mr-1"></i><span>110 HP</span></div>
                                        <div class="flex items-center"><i class="fas fa-cog mr-1"></i><span>ออโต้</span></div>
                                    </div>
                                    <div class="grid grid-cols-2 gap-4">
                                        <button class="w-full bg-gray-700 text-gray-200 hover:bg-gray-600 py-3 rounded-lg font-bold transition duration-300 text-sm">ดูรายละเอียด</button>
                                        <button class="w-full btn-primary py-3 rounded-lg font-bold text-sm">จองตอนนี้</button>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Car 3: MAZDA 2 -->
                            <div class="car-card rounded-2xl">
                                <div class="h-60 bg-gradient-to-br from-gray-800 to-gray-900 relative overflow-hidden">
                                    <img src="https://images.unsplash.com/photo-1542898950-46f93921528b?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80" 
                                         alt="MAZDA 2" class="w-full h-full object-cover transform hover:scale-110 transition duration-700">
                                    <div class="absolute bottom-4 left-4 bg-red-600 text-white text-xs font-bold px-2 py-1 rounded">รถเก๋ง</div>
                                </div>
                                <div class="p-6">
                                    <div class="flex justify-between items-start mb-2">
                                        <h3 class="text-xl font-bold text-white">MAZDA 2</h3>
                                        <div class="text-lg font-bold text-amber-400 whitespace-nowrap">
                                            ฿900<span class="text-sm font-normal text-gray-400">/วัน</span>
                                        </div>
                                    </div>
                                    <p class="text-gray-400 text-sm mb-4">รถเก๋งสไตล์สปอร์ต ขับขี่สนุก ประหยัดน้ำมัน</p>
                                    <div class="flex justify-between text-sm text-gray-500 mb-4">
                                        <div class="flex items-center"><i class="fas fa-users mr-1"></i><span>5 ที่นั่ง</span></div>
                                        <div class="flex items-center"><i class="fas fa-horse-head mr-1"></i><span>120 HP</span></div>
                                        <div class="flex items-center"><i class="fas fa-cog mr-1"></i><span>ออโต้</span></div>
                                    </div>
                                    <div class="grid grid-cols-2 gap-4">
                                        <button class="w-full bg-gray-700 text-gray-200 hover:bg-gray-600 py-3 rounded-lg font-bold transition duration-300 text-sm">ดูรายละเอียด</button>
                                        <button class="w-full btn-primary py-3 rounded-lg font-bold text-sm">จองตอนนี้</button>
                                    </div>
                                </div>
                            </div>

                            <!-- Car 4: Mitsubishi Mirage -->
                            <div class="car-card rounded-2xl">
                                <div class="h-60 bg-gradient-to-br from-gray-800 to-gray-900 relative overflow-hidden">
                                    <img src="https://images.unsplash.com/photo-1555215695-3004980ad54e?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80" 
                                         alt="Mitsubishi Mirage" class="w-full h-full object-cover transform hover:scale-110 transition duration-700">
                                    <div class="absolute bottom-4 left-4 bg-red-600 text-white text-xs font-bold px-2 py-1 rounded">รถเก๋ง</div>
                                </div>
                                <div class="p-6">
                                    <div class="flex justify-between items-start mb-2">
                                        <h3 class="text-xl font-bold text-white">Mitsubishi Mirage</h3>
                                        <div class="text-lg font-bold text-amber-400 whitespace-nowrap">
                                            ฿750<span class="text-sm font-normal text-gray-400">/วัน</span>
                                        </div>
                                    </div>
                                    <p class="text-gray-400 text-sm mb-4">รถเก๋งขนาดเล็ก ประหยัดน้ำมัน เหมาะสำหรับการเดินทางในเมือง</p>
                                    <div class="flex justify-between text-sm text-gray-500 mb-4">
                                        <div class="flex items-center"><i class="fas fa-users mr-1"></i><span>5 ที่นั่ง</span></div>
                                        <div class="flex items-center"><i class="fas fa-horse-head mr-1"></i><span>78 HP</span></div>
                                        <div class="flex items-center"><i class="fas fa-cog mr-1"></i><span>ออโต้</span></div>
                                    </div>
                                    <div class="grid grid-cols-2 gap-4">
                                        <button class="w-full bg-gray-700 text-gray-200 hover:bg-gray-600 py-3 rounded-lg font-bold transition duration-300 text-sm">ดูรายละเอียด</button>
                                        <button class="w-full btn-primary py-3 rounded-lg font-bold text-sm">จองตอนนี้</button>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Car 5: ISUZU D-MAX X-Series -->
                            <div class="car-card rounded-2xl">
                                <div class="h-60 bg-gradient-to-br from-gray-800 to-gray-900 relative overflow-hidden">
                                    <img src="https://images.unsplash.com/photo-1503376780353-7e6692767b70?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80" 
                                         alt="ISUZU D-MAX X-Series" class="w-full h-full object-cover transform hover:scale-110 transition duration-700">
                                    <div class="absolute bottom-4 left-4 bg-red-600 text-white text-xs font-bold px-2 py-1 rounded">กระบะ</div>
                                </div>
                                <div class="p-6">
                                    <div class="flex justify-between items-start mb-2">
                                        <h3 class="text-xl font-bold text-white">ISUZU D-MAX X-Series</h3>
                                        <div class="text-lg font-bold text-amber-400 whitespace-nowrap">
                                            ฿1,200<span class="text-sm font-normal text-gray-400">/วัน</span>
                                        </div>
                                    </div>
                                    <p class="text-gray-400 text-sm mb-4">รถกระบะหรูหรา พร้อมลุยทุกเส้นทาง ขนของได้เยอะ</p>
                                    <div class="flex justify-between text-sm text-gray-500 mb-4">
                                        <div class="flex items-center"><i class="fas fa-users mr-1"></i><span>5 ที่นั่ง</span></div>
                                        <div class="flex items-center"><i class="fas fa-horse-head mr-1"></i><span>190 HP</span></div>
                                        <div class="flex items-center"><i class="fas fa-cog mr-1"></i><span>ออโต้</span></div>
                                    </div>
                                    <div class="grid grid-cols-2 gap-4">
                                        <button class="w-full bg-gray-700 text-gray-200 hover:bg-gray-600 py-3 rounded-lg font-bold transition duration-300 text-sm">ดูรายละเอียด</button>
                                        <button class="w-full btn-primary py-3 rounded-lg font-bold text-sm">จองตอนนี้</button>
                                    </div>
                                </div>
                            </div>

                            <!-- Car 6: Honda Mobilio -->
                            <div class="car-card rounded-2xl">
                                <div class="h-60 bg-gradient-to-br from-gray-800 to-gray-900 relative overflow-hidden">
                                    <img src="https://images.unsplash.com/photo-1549317661-bd32c8ce0db2?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80" 
                                         alt="Honda Mobilio" class="w-full h-full object-cover transform hover:scale-110 transition duration-700">
                                    <div class="absolute bottom-4 left-4 bg-red-600 text-white text-xs font-bold px-2 py-1 rounded">SUV</div>
                                </div>
                                <div class="p-6">
                                    <div class="flex justify-between items-start mb-2">
                                        <h3 class="text-xl font-bold text-white">Honda Mobilio</h3>
                                        <div class="text-lg font-bold text-amber-400 whitespace-nowrap">
                                            ฿1,100<span class="text-sm font-normal text-gray-400">/วัน</span>
                                        </div>
                                    </div>
                                    <p class="text-gray-400 text-sm mb-4">รถครอบครัว 7 ที่นั่ง กว้างขวาง เหมาะสำหรับการเดินทาง</p>
                                    <div class="flex justify-between text-sm text-gray-500 mb-4">
                                        <div class="flex items-center"><i class="fas fa-users mr-1"></i><span>7 ที่นั่ง</span></div>
                                        <div class="flex items-center"><i class="fas fa-horse-head mr-1"></i><span>120 HP</span></div>
                                        <div class="flex items-center"><i class="fas fa-cog mr-1"></i><span>ออโต้</span></div>
                                    </div>
                                    <div class="grid grid-cols-2 gap-4">
                                        <button class="w-full bg-gray-700 text-gray-200 hover:bg-gray-600 py-3 rounded-lg font-bold transition duration-300 text-sm">ดูรายละเอียด</button>
                                        <button class="w-full btn-primary py-3 rounded-lg font-bold text-sm">จองตอนนี้</button>
                                    </div>
                                </div>
                            </div>

                            <!-- Car 7: Honda City -->
                            <div class="car-card rounded-2xl">
                                <div class="h-60 bg-gradient-to-br from-gray-800 to-gray-900 relative overflow-hidden">
                                    <img src="https://images.unsplash.com/photo-1555215695-3004980ad54e?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80" 
                                         alt="Honda City" class="w-full h-full object-cover transform hover:scale-110 transition duration-700">
                                    <div class="absolute bottom-4 left-4 bg-red-600 text-white text-xs font-bold px-2 py-1 rounded">รถเก๋ง</div>
                                </div>
                                <div class="p-6">
                                    <div class="flex justify-between items-start mb-2">
                                        <h3 class="text-xl font-bold text-white">Honda City</h3>
                                        <div class="text-lg font-bold text-amber-400 whitespace-nowrap">
                                            ฿950<span class="text-sm font-normal text-gray-400">/วัน</span>
                                        </div>
                                    </div>
                                    <p class="text-gray-400 text-sm mb-4">รถเก๋งหรูหรา ขับขี่สบาย ปลอดภัยสูง</p>
                                    <div class="flex justify-between text-sm text-gray-500 mb-4">
                                        <div class="flex items-center"><i class="fas fa-users mr-1"></i><span>5 ที่นั่ง</span></div>
                                        <div class="flex items-center"><i class="fas fa-horse-head mr-1"></i><span>130 HP</span></div>
                                        <div class="flex items-center"><i class="fas fa-cog mr-1"></i><span>ออโต้</span></div>
                                    </div>
                                    <div class="grid grid-cols-2 gap-4">
                                        <button class="w-full bg-gray-700 text-gray-200 hover:bg-gray-600 py-3 rounded-lg font-bold transition duration-300 text-sm">ดูรายละเอียด</button>
                                        <button class="w-full btn-primary py-3 rounded-lg font-bold text-sm">จองตอนนี้</button>
                                    </div>
                                </div>
                            </div>

                            <!-- Car 8: Mitsubishi Pajero -->
                            <div class="car-card rounded-2xl">
                                <div class="h-60 bg-gradient-to-br from-gray-800 to-gray-900 relative overflow-hidden">
                                    <img src="https://images.unsplash.com/photo-1542898950-46f93921528b?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80" 
                                         alt="Mitsubishi Pajero" class="w-full h-full object-cover transform hover:scale-110 transition duration-700">
                                    <div class="absolute bottom-4 left-4 bg-red-600 text-white text-xs font-bold px-2 py-1 rounded">SUV</div>
                                </div>
                                <div class="p-6">
                                    <div class="flex justify-between items-start mb-2">
                                        <h3 class="text-xl font-bold text-white">Mitsubishi Pajero</h3>
                                        <div class="text-lg font-bold text-amber-400 whitespace-nowrap">
                                            ฿1,500<span class="text-sm font-normal text-gray-400">/วัน</span>
                                        </div>
                                    </div>
                                    <p class="text-gray-400 text-sm mb-4">SUV หรูหรา พร้อมลุยทุกเส้นทาง ปลอดภัยสูง</p>
                                    <div class="flex justify-between text-sm text-gray-500 mb-4">
                                        <div class="flex items-center"><i class="fas fa-users mr-1"></i><span>7 ที่นั่ง</span></div>
                                        <div class="flex items-center"><i class="fas fa-horse-head mr-1"></i><span>200 HP</span></div>
                                        <div class="flex items-center"><i class="fas fa-cog mr-1"></i><span>ออโต้</span></div>
                                    </div>
                                    <div class="grid grid-cols-2 gap-4">
                                        <button class="w-full bg-gray-700 text-gray-200 hover:bg-gray-600 py-3 rounded-lg font-bold transition duration-300 text-sm">ดูรายละเอียด</button>
                                        <button class="w-full btn-primary py-3 rounded-lg font-bold text-sm">จองตอนนี้</button>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="py-16 bg-gradient-to-r from-gray-900 to-black border-y border-gray-800">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
                <div>
                    <div class="stats-number">8</div>
                    <div class="text-gray-400 font-medium">รถให้เลือก</div>
                </div>
                <div>
                    <div class="stats-number">1000+</div>
                    <div class="text-gray-400 font-medium">ลูกค้าพึงพอใจ</div>
                </div>
                <div>
                    <div class="stats-number">24/7</div>
                    <div class="text-gray-400 font-medium">บริการช่วยเหลือ</div>
                </div>
                <div>
                    <div class="stats-number">5</div>
                    <div class="text-gray-400 font-medium">ดาวรีวิว</div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-20 bg-gray-900 relative overflow-hidden">
        <div class="absolute inset-0 bg-black/30"></div>
        <div class="container mx-auto px-4 relative z-10 text-center">
            <h2 class="text-3xl md:text-4xl font-black text-white mb-4">พร้อมสัมผัสประสบการณ์แล้วหรือยัง?</h2>
            <p class="text-xl text-amber-100 mb-8 max-w-2xl mx-auto">จองรถสปอร์ตหรูของคุณตอนนี้และรับประสบการณ์การขับขี่ที่เหนือระดับ</p>
            
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <button class="btn-primary py-4 px-8 rounded-lg text-lg font-bold transition duration-300 transform hover:scale-105">
                    <i class="fas fa-calendar-check mr-2"></i>จองรถตอนนี้
                </button>
                <button class="bg-transparent border-2 border-white text-white hover:bg-white hover:text-amber-600 font-black py-4 px-8 rounded-lg text-lg transition duration-300 transform hover:scale-105">
                    <i class="fas fa-phone-alt mr-2"></i>065-356-4549
                </button>
            </div>
        </div>
        
        <div class="absolute top-0 left-0 w-32 h-32 bg-white/10 rounded-full filter blur-xl animate-pulse"></div>
        <div class="absolute bottom-0 right-0 w-48 h-48 bg-white/10 rounded-full filter blur-xl animate-pulse delay-1000"></div>
    </section>

    <!-- Mobile Fixed Search Button -->
    <div class="lg:hidden fixed bottom-0 left-0 right-0 z-[60] p-4 bg-gradient-to-t from-gray-900 via-gray-900/95 to-transparent backdrop-blur-md">
        <div class="flex items-center justify-between mb-2">
            <span class="text-sm text-gray-400">พบรถ <span id="mobile-car-count" class="text-amber-400 font-bold">8</span> คัน</span>
            <span class="text-xs text-gray-500">กดเพื่อค้นหา</span>
        </div>
        <div class="flex space-x-2">
            <button id="mobile-filter-btn" class="flex-1 bg-gray-700 hover:bg-gray-600 text-white py-3 px-4 rounded-lg text-base font-bold transition-all duration-300">
                <i class="fas fa-filter mr-2"></i>ตัวกรอง
            </button>
            <button id="mobile-search-btn" class="flex-1 bg-gradient-to-r from-amber-500 to-yellow-500 hover:from-amber-400 hover:to-yellow-400 text-black py-3 px-4 rounded-lg text-base font-bold transition-all duration-300 shadow-lg transform hover:scale-105 active:scale-95">
                <i class="fas fa-search mr-2"></i>ค้นหา
            </button>
        </div>
    </div>
    
    <?php include 'footer.html'; ?>

    <script>
        // Toggle filter accordion
        function toggleFilter(filterType) {
            const content = document.getElementById(filterType + '-content');
            const icon = document.getElementById(filterType + '-icon');
            
            if (content.classList.contains('hidden')) {
                content.classList.remove('hidden');
                icon.style.transform = 'rotate(180deg)';
            } else {
                content.classList.add('hidden');
                icon.style.transform = 'rotate(0deg)';
            }
        }
        
        // Filter functionality
        document.addEventListener('DOMContentLoaded', function() {
            const filterToggle = document.getElementById('filter-toggle');
            const filterSidebar = document.getElementById('filter-sidebar');
            const clearFilters = document.getElementById('clear-filters');
            
            // Ensure filter sidebar is hidden on mobile when page loads
            if (window.innerWidth <= 1023 && filterSidebar) {
                filterSidebar.classList.add('hidden');
            }
            
            // Handle window resize to ensure proper filter visibility
            window.addEventListener('resize', function() {
                if (window.innerWidth <= 1023 && filterSidebar) {
                    filterSidebar.classList.add('hidden');
                } else if (window.innerWidth > 1023 && filterSidebar) {
                    filterSidebar.classList.remove('hidden');
                }
            });
            
            // Mobile filter button functionality
            const mobileFilterBtn = document.getElementById('mobile-filter-btn');
            if (mobileFilterBtn) {
                mobileFilterBtn.addEventListener('click', function() {
                    // Toggle filter sidebar
                    filterSidebar.classList.toggle('hidden');
                });
            }
            
            // Mobile search button functionality
            const mobileSearchBtn = document.getElementById('mobile-search-btn');
            if (mobileSearchBtn) {
                mobileSearchBtn.addEventListener('click', function() {
                    // Apply filters and show results
                    applyFilters();
                    
                    // Close filter sidebar if open
                    if (window.innerWidth <= 1023) {
                        filterSidebar.classList.add('hidden');
                    }
                    
                    // Scroll to cars section
                    const carsSection = document.querySelector('.grid.grid-cols-1.md\\:grid-cols-2.xl\\:grid-cols-3');
                    if (carsSection) {
                        carsSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
                    }
                });
            }
            
            // Close filter button for mobile
            const closeFilterMobile = document.getElementById('close-filter-mobile');
            if (closeFilterMobile && filterSidebar) {
                closeFilterMobile.addEventListener('click', function() {
                    filterSidebar.classList.add('hidden');
                });
            }
            
            // Close filter sidebar when clicking outside on mobile
            document.addEventListener('click', function(event) {
                if (window.innerWidth <= 1023) {
                    if (!filterSidebar.contains(event.target) && !filterToggle.contains(event.target)) {
                        filterSidebar.classList.add('hidden');
                    }
                }
            });
            
            // Close filter sidebar when pressing escape key
            document.addEventListener('keydown', function(event) {
                if (event.key === 'Escape' && window.innerWidth <= 1023) {
                    filterSidebar.classList.add('hidden');
                }
            });
            
            // Clear all filters
            if (clearFilters) {
                clearFilters.addEventListener('click', function() {
                    // Reset all checkboxes
                    const checkboxes = filterSidebar.querySelectorAll('input[type="checkbox"]');
                    checkboxes.forEach(checkbox => {
                        checkbox.checked = true;
                    });
                    
                    // Reset radio buttons
                    const radios = filterSidebar.querySelectorAll('input[type="radio"]');
                    radios.forEach(radio => {
                        if (radio.value === 'all') {
                            radio.checked = true;
                        } else {
                            radio.checked = false;
                        }
                    });
                    
                    // Reset select
                    const select = filterSidebar.querySelector('select');
                    if (select) {
                        select.value = 'popular';
                    }
                });
            }
            
            // Filter functionality
            const filterInputs = filterSidebar.querySelectorAll('input, select');
            filterInputs.forEach(input => {
                input.addEventListener('change', function() {
                    applyFilters();
                });
            });
            
            function applyFilters() {
                const cars = document.querySelectorAll('.car-card');
                let visibleCount = 0;
                
                cars.forEach(car => {
                    let shouldShow = true;
                    
                    // Get car data attributes (you can add these to each car card)
                    const carPrice = parseInt(car.querySelector('.text-amber-400').textContent.replace(/[^\d]/g, ''));
                    const carType = car.querySelector('.bg-red-600').textContent.trim();
                    
                    // Price range filter
                    const selectedPriceRange = filterSidebar.querySelector('input[name="price-range"]:checked');
                    if (selectedPriceRange && selectedPriceRange.value !== 'all') {
                        const range = selectedPriceRange.value;
                        if (range === '0-1000' && carPrice > 1000) shouldShow = false;
                        if (range === '1000-3000' && (carPrice < 1000 || carPrice > 3000)) shouldShow = false;
                        if (range === '3000-8000' && (carPrice < 3000 || carPrice > 8000)) shouldShow = false;
                        if (range === '8000+' && carPrice < 8000) shouldShow = false;
                    }
                    
                    // Car type filter
                    const carTypeCheckboxes = filterSidebar.querySelectorAll('input[type="checkbox"]');
                    let typeMatch = false;
                    carTypeCheckboxes.forEach(checkbox => {
                        if (checkbox.checked) {
                            const label = checkbox.nextElementSibling.textContent.trim();
                            if (carType.includes(label) || label.includes(carType)) {
                                typeMatch = true;
                            }
                        }
                    });
                    
                    if (!typeMatch) shouldShow = false;
                    
                    // Show/hide car
                    if (shouldShow) {
                        car.style.display = 'block';
                        visibleCount++;
                    } else {
                        car.style.display = 'none';
                    }
                });
                
                // Update car count
                const carCountElement = document.querySelector('.text-amber-400.font-bold');
                if (carCountElement) {
                    carCountElement.textContent = visibleCount;
                }
                
                // Update mobile car count
                const mobileCarCount = document.getElementById('mobile-car-count');
                if (mobileCarCount) {
                    mobileCarCount.textContent = visibleCount;
                }
            }
            
            // Sort functionality
            const sortSelect = filterSidebar.querySelector('select');
            if (sortSelect) {
                sortSelect.addEventListener('change', function() {
                    sortCars(this.value);
                });
            }
            
            function sortCars(sortBy) {
                const carsContainer = document.querySelector('.grid.grid-cols-1.md\\:grid-cols-2.xl\\:grid-cols-3');
                const cars = Array.from(carsContainer.querySelectorAll('.car-card'));
                
                cars.sort((a, b) => {
                    const priceA = parseInt(a.querySelector('.text-amber-400').textContent.replace(/[^\d]/g, ''));
                    const priceB = parseInt(b.querySelector('.text-amber-400').textContent.replace(/[^\d]/g, ''));
                    const nameA = a.querySelector('h3').textContent.trim();
                    const nameB = b.querySelector('h3').textContent.trim();
                    
                    switch(sortBy) {
                        case 'price-low':
                            return priceA - priceB;
                        case 'price-high':
                            return priceB - priceA;
                        case 'name':
                            return nameA.localeCompare(nameB);
                        case 'popular':
                        default:
                            return 0; // Keep original order
                    }
                });
                
                // Re-append sorted cars
                cars.forEach(car => {
                    carsContainer.appendChild(car);
                });
            }
        });
    </script>
</body>
</html>
