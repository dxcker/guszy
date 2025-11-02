<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BM CARRENTAL CHIANG RAI - รถเช่าหรูสปอร์ต</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="styles.css">
</head>
<body class="bg-black">
    <?php include 'header.html'; ?>

    <section class="hero-section-bg py-24 md:py-28 relative overflow-hidden flex items-center justify-center">
        <div class="container mx-auto px-4 relative z-10">
            <div class="flex flex-col lg:flex-row items-center lg:items-start justify-between gap-12 max-w-6xl mx-auto">
                
                <div class="text-center lg:text-left lg:w-1/2">
                    <h1 class="text-4xl md:text-5xl lg:text-6xl font-black mb-6 leading-tight hero-headline">
                        สัมผัสประสบการณ์ขับขี่ระดับพรีเมียมในเชียงราย
                    </h1>
                    <p class="text-lg md:text-xl text-gray-300 mb-10 max-w-xl mx-auto lg:mx-0">
                        บริการรถเช่าคุณภาพสูง ด้วยรถยนต์สภาพดีเยี่ยม พร้อมบริการมาตรฐานระดับสากล
                    </p>
                </div>

                <div class="lg:w-1/2 w-full">
                    <div class="mobile-search-form">
                        <h3 class="text-xl md:text-2xl font-bold text-white text-center mb-4 md:mb-6">จองรถของคุณ</h3>
                        
                        <form action="#" method="POST">
                            <div class="space-y-5 md:space-y-0 md:grid md:grid-cols-2 md:gap-4 mb-6 md:mb-6">
                                <div>
                                    <label for="pickup-date" class="block text-sm font-medium text-gray-300 mb-2 text-left">วันที่รับรถ</label>
                                    <div class="relative">
                                        <input type="date" id="pickup-date" name="pickup-date" class="hero-form-input w-full">
                                        <i class="fas fa-calendar-alt absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 pointer-events-none"></i>
                                    </div>
                                </div>
                                <div>
                                    <label for="dropoff-date" class="block text-sm font-medium text-gray-300 mb-2 text-left">วันที่คืนรถ</label>
                                    <div class="relative">
                                        <input type="date" id="dropoff-date" name="dropoff-date" class="hero-form-input w-full">
                                        <i class="fas fa-calendar-alt absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 pointer-events-none"></i>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="mb-6 md:mb-8">
                                <label for="car-type" class="block text-sm font-medium text-gray-300 mb-2 text-left">ประเภทรถ</label>
                                <div class="relative">
                                    <select id="car-type" name="car-type" class="car-type-select">
                                        <option>เลือกประเภทรถ</option>
                                        <option value="sedan">รถเก๋ง (Sedan)</option>
                                        <option value="suv">รถ SUV</option>
                                        <option value="pickup">รถกระบะ</option>
                                        <option value="van">รถตู้</option>
                                        <option value="sport">รถสปอร์ต</option>
                                    </select>
                                </div>
                            </div>
                            
                            <div>
                                <button type="submit" class="w-full btn-primary py-3 md:py-4 px-6 md:px-8 rounded-lg text-base md:text-lg font-bold">
                                    <i class="fas fa-search mr-2"></i>ค้นหารถ
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-20 bg-gradient-to-b from-gray-900 to-black">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl md:text-4xl font-black text-white mb-2 text-center section-title mx-auto">รถพรีเมียมของเรา</h2>
            <p class="text-gray-400 text-center mb-12 max-w-2xl mx-auto">เลือกจากรถสปอร์ตและหรูหราคุณภาพสูง พร้อมให้บริการในเชียงราย</p>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                
                <div class="car-card rounded-2xl">
                    <div class="h-60 bg-gradient-to-br from-gray-800 to-gray-900 relative overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1503376780353-7e6692767b70?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80" 
                             alt="Porsche 911" class="w-full h-full object-cover transform hover:scale-110 transition duration-700">
                        <div class="absolute bottom-4 left-4 bg-red-600 text-white text-xs font-bold px-2 py-1 rounded">สปอร์ต</div>
                    </div>
                    <div class="p-6">
                        <div class="flex justify-between items-start mb-2">
                            <h3 class="text-xl font-bold text-white">Porsche 911</h3>
                            <div class="text-lg font-bold text-amber-400 whitespace-nowrap">
                                ฿8,500<span class="text-sm font-normal text-gray-400">/วัน</span>
                            </div>
                        </div>
                        <p class="text-gray-400 text-sm mb-4">รถสปอร์ตสุดหรู สำหรับประสบการณ์ขับขี่ระดับพรีเมียม</p>
                        <div class="flex justify-between text-sm text-gray-500 mb-4">
                            <div class="flex items-center">
                                <i class="fas fa-users mr-1"></i>
                                <span>2 ที่นั่ง</span>
                            </div>
                            <div class="flex items-center">
                                <i class="fas fa-horse-head mr-1"></i>
                                <span>450 HP</span>
                            </div>
                            <div class="flex items-center">
                                <i class="fas fa-cog mr-1"></i>
                                <span>ออโต้</span>
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <button class="w-full bg-gray-700 text-gray-200 hover:bg-gray-600 py-3 rounded-lg font-bold transition duration-300 text-sm">
                                ดูรายละเอียด
                            </button>
                            <button class="w-full btn-primary py-3 rounded-lg font-bold text-sm">
                                จองตอนนี้
                            </button>
                        </div>
                    </div>
                </div>
                
                <div class="car-card rounded-2xl">
                    <div class="h-60 bg-gradient-to-br from-gray-800 to-gray-900 relative overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1555215695-3004980ad54e?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80" 
                             alt="Mercedes G-Class" class="w-full h-full object-cover transform hover:scale-110 transition duration-700">
                        <div class="absolute bottom-4 left-4 bg-red-600 text-white text-xs font-bold px-2 py-1 rounded">ลักชัวรี่</div>
                    </div>
                    <div class="p-6">
                        <div class="flex justify-between items-start mb-2">
                            <h3 class="text-xl font-bold text-white">Mercedes G-Class</h3>
                            <div class="text-lg font-bold text-amber-400 whitespace-nowrap">
                                ฿6,500<span class="text-sm font-normal text-gray-400">/วัน</span>
                            </div>
                        </div>
                        <p class="text-gray-400 text-sm mb-4">SUV หรูหรา พลังงานสูง พร้อมสำหรับทุกเส้นทาง</p>
                        <div class="flex justify-between text-sm text-gray-500 mb-4">
                            <div class="flex items-center">
                                <i class="fas fa-users mr-1"></i>
                                <span>5 ที่นั่ง</span>
                            </div>
                            <div class="flex items-center">
                                <i class="fas fa-horse-head mr-1"></i>
                                <span>416 HP</span>
                            </div>
                            <div class="flex items-center">
                                <i class="fas fa-cog mr-1"></i>
                                <span>ออโต้</span>
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <button class="w-full bg-gray-700 text-gray-200 hover:bg-gray-600 py-3 rounded-lg font-bold transition duration-300 text-sm">
                                ดูรายละเอียด
                            </button>
                            <button class="w-full btn-primary py-3 rounded-lg font-bold text-sm">
                                จองตอนนี้
                            </button>
                        </div>
                    </div>
                </div>
                
                <div class="car-card rounded-2xl">
                    <div class="h-60 bg-gradient-to-br from-gray-800 to-gray-900 relative overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1549317661-bd32c8ce0db2?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80" 
                             alt="Lamborghini Huracan" class="w-full h-full object-cover transform hover:scale-110 transition duration-700">
                        <div class="absolute bottom-4 left-4 bg-red-600 text-white text-xs font-bold px-2 py-1 rounded">ซุปเปอร์คาร์</div>
                    </div>
                    <div class="p-6">
                        <div class="flex justify-between items-start mb-2">
                            <h3 class="text-xl font-bold text-white">Lamborghini</h3>
                            <div class="text-lg font-bold text-amber-400 whitespace-nowrap">
                                ฿12,000<span class="text-sm font-normal text-gray-400">/วัน</span>
                            </div>
                        </div>
                        <p class="text-gray-400 text-sm mb-4">สุดยอดซุปเปอร์คาร์ ประสบการณ์ความเร็วที่เหนือระดับ</p>
                        <div class="flex justify-between text-sm text-gray-500 mb-4">
                            <div class="flex items-center">
                                <i class="fas fa-users mr-1"></i>
                                <span>2 ที่นั่ง</span>
                            </div>
                            <div class="flex items-center">
                                <i class="fas fa-horse-head mr-1"></i>
                                <span>640 HP</span>
                            </div>
                            <div class="flex items-center">
                                <i class="fas fa-cog mr-1"></i>
                                <span>ออโต้</span>
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <button class="w-full bg-gray-700 text-gray-200 hover:bg-gray-600 py-3 rounded-lg font-bold transition duration-300 text-sm">
                                ดูรายละเอียด
                            </button>
                            <button class="w-full btn-primary py-3 rounded-lg font-bold text-sm">
                                จองตอนนี้
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-16 bg-gradient-to-r from-gray-900 to-black border-y border-gray-800">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
                <div>
                    <div class="stats-number">50+</div>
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

    <section class="py-20 bg-black">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl md:text-4xl font-black text-white mb-2 text-center section-title mx-auto">ทำไมต้องเลือกเรา</h2>
            <p class="text-gray-400 text-center mb-12 max-w-2xl mx-auto">บริการระดับพรีเมียมที่เหนือระดับ</p>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                <div class="text-center p-6 rounded-2xl bg-gradient-to-b from-gray-900 to-gray-800 border border-gray-800 hover:border-amber-500 transition duration-300">
                    <div class="feature-icon">
                        <i class="fas fa-bolt text-white text-xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-3">บริการรวดเร็ว</h3>
                    <p class="text-gray-400">กระบวนการเช่ารวดเร็ว มั่นใจได้ในทุกการเดินทาง</p>
                </div>
                
                <div class="text-center p-6 rounded-2xl bg-gradient-to-b from-gray-900 to-gray-800 border border-gray-800 hover:border-amber-500 transition duration-300">
                    <div class="feature-icon">
                        <i class="fas fa-shield-alt text-white text-xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-3">ปลอดภัยแน่นอน</h3>
                    <p class="text-gray-400">รถทุกคันผ่านการตรวจสอบอย่างละเอียด พร้อมประกันภัย</p>
                </div>
                
                <div class="text-center p-6 rounded-2xl bg-gradient-to-b from-gray-900 to-gray-800 border border-gray-800 hover:border-amber-500 transition duration-300">
                    <div class="feature-icon">
                        <i class="fas fa-file-alt text-white text-xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-3">เอกสารง่ายๆ</h3>
                    <p class="text-gray-400">ขั้นตอนเอกสารไม่ยุ่งยาก ใช้เวลาไม่นาน</p>
                </div>
                
                <div class="text-center p-6 rounded-2xl bg-gradient-to-b from-gray-900 to-gray-800 border border-gray-800 hover:border-amber-500 transition duration-300">
                    <div class="feature-icon">
                        <i class="fas fa-headset text-white text-xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-3">ช่วยเหลือตลอด 24 ชม.</h3>
                    <p class="text-gray-400">ทีมงานมืออาชีพพร้อมให้คำแนะนำตลอด 24 ชั่วโมง</p>
                </div>
            </div>
        </div>
    </section>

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

    <?php include 'footer.html'; ?>
</body>
</html>
