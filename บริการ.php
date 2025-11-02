<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>บริการเช่ารถ - BM CARRENTAL CHIANG RAI</title>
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
                    บริการเช่ารถ
                </h1>
                <p class="text-lg md:text-xl text-gray-300 mb-8 max-w-2xl mx-auto">
                    ข้อมูลบริการ กฎระเบียบ และข้อกำหนดการเช่ารถของเรา
                </p>
            </div>
        </div>
    </section>

    <!-- Services Overview -->
    <section class="py-20 bg-gradient-to-b from-gray-900 to-black">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl md:text-4xl font-black text-white mb-2 text-center section-title mx-auto">บริการของเรา</h2>
            <p class="text-gray-400 text-center mb-12 max-w-2xl mx-auto">บริการเช่ารถครบวงจร พร้อมความสะดวกและความปลอดภัย</p>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <div class="text-center p-6 rounded-2xl bg-gradient-to-b from-gray-900 to-gray-800 border border-gray-800 hover:border-amber-500 transition duration-300">
                    <div class="feature-icon">
                        <i class="fas fa-car text-white text-xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-3">เช่ารถขับเอง</h3>
                    <p class="text-gray-400">รถยนต์คุณภาพดี พร้อมเอกสารครบถ้วน ให้คุณขับขี่ได้อย่างมั่นใจ</p>
                </div>
                
                <div class="text-center p-6 rounded-2xl bg-gradient-to-b from-gray-900 to-gray-800 border border-gray-800 hover:border-amber-500 transition duration-300">
                    <div class="feature-icon">
                        <i class="fas fa-user-tie text-white text-xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-3">เช่ารถพร้อมคนขับ</h3>
                    <p class="text-gray-400">คนขับมืออาชีพ พร้อมให้บริการเดินทางอย่างสะดวกสบาย</p>
                </div>
                
                <div class="text-center p-6 rounded-2xl bg-gradient-to-b from-gray-900 to-gray-800 border border-gray-800 hover:border-amber-500 transition duration-300">
                    <div class="feature-icon">
                        <i class="fas fa-plane text-white text-xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-3">บริการรับ-ส่งสนามบิน</h3>
                    <p class="text-gray-400">รับส่งสนามบินเชียงราย ตรงเวลา ปลอดภัย</p>
                </div>
                
                <div class="text-center p-6 rounded-2xl bg-gradient-to-b from-gray-900 to-gray-800 border border-gray-800 hover:border-amber-500 transition duration-300">
                    <div class="feature-icon">
                        <i class="fas fa-calendar-alt text-white text-xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-3">เช่าระยะยาว</h3>
                    <p class="text-gray-400">ราคาพิเศษสำหรับการเช่าระยะยาว 1 เดือนขึ้นไป</p>
                </div>
                
                <div class="text-center p-6 rounded-2xl bg-gradient-to-b from-gray-900 to-gray-800 border border-gray-800 hover:border-amber-500 transition duration-300">
                    <div class="feature-icon">
                        <i class="fas fa-shield-alt text-white text-xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-3">ประกันภัยครบวงจร</h3>
                    <p class="text-gray-400">ประกันภัยชั้น 1 พร้อมความคุ้มครองที่ครอบคลุม</p>
                </div>
                
                <div class="text-center p-6 rounded-2xl bg-gradient-to-b from-gray-900 to-gray-800 border border-gray-800 hover:border-amber-500 transition duration-300">
                    <div class="feature-icon">
                        <i class="fas fa-headset text-white text-xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-3">บริการช่วยเหลือ 24 ชม.</h3>
                    <p class="text-gray-400">ทีมงานพร้อมให้ความช่วยเหลือตลอด 24 ชั่วโมง</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Fine Rates Table -->
    <section class="py-20 bg-black">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl md:text-4xl font-black text-white mb-2 text-center section-title mx-auto">อัตราค่าปรับ</h2>
            <p class="text-gray-400 text-center mb-12 max-w-2xl mx-auto">กรุณาอ่านและทำความเข้าใจอัตราค่าปรับต่างๆ เพื่อหลีกเลี่ยงค่าใช้จ่ายเพิ่มเติม</p>
            
            <div class="max-w-6xl mx-auto">
                <div class="bg-gray-900/70 backdrop-blur-md border border-gray-700 rounded-2xl overflow-hidden">
                    <div class="bg-gradient-to-r from-red-600 to-red-800 px-6 py-4">
                        <h3 class="text-xl font-bold text-white flex items-center">
                            <i class="fas fa-exclamation-triangle mr-3"></i>
                            ตารางอัตราค่าปรับ
                        </h3>
                    </div>
                    
                    <!-- Desktop Table -->
                    <div class="hidden md:block overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-gray-800">
                                <tr>
                                    <th class="px-6 py-4 text-left text-white font-bold">สาเหตุ</th>
                                    <th class="px-6 py-4 text-left text-white font-bold">ค่าปรับ</th>
                                    <th class="px-6 py-4 text-left text-white font-bold">หมายเหตุ</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-700">
                                <tr class="hover:bg-gray-800/50 transition duration-300">
                                    <td class="px-6 py-4 text-gray-300">
                                        <div class="flex items-center">
                                            <i class="fas fa-smoking-ban text-red-400 mr-3"></i>
                                            สูบบุหรี่ในรถยนต์
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-amber-400 font-bold">3,000 บาท</td>
                                    <td class="px-6 py-4 text-gray-400">-</td>
                                </tr>
                                
                                <tr class="hover:bg-gray-800/50 transition duration-300">
                                    <td class="px-6 py-4 text-gray-300">
                                        <div class="flex items-center">
                                            <i class="fas fa-tint text-red-400 mr-3"></i>
                                            คราบยางมะตอย
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-amber-400 font-bold">500 - 1,500 บาท</td>
                                    <td class="px-6 py-4 text-gray-400">-</td>
                                </tr>
                                
                                <tr class="hover:bg-gray-800/50 transition duration-300">
                                    <td class="px-6 py-4 text-gray-300">
                                        <div class="flex items-center">
                                            <i class="fas fa-broom text-red-400 mr-3"></i>
                                            อาเจียน หรือคราบสกปรกที่ต้องทำความสะอาดมาก
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-amber-400 font-bold">1,000 - 3,000 บาท</td>
                                    <td class="px-6 py-4 text-gray-400">-</td>
                                </tr>
                                
                                <tr class="hover:bg-gray-800/50 transition duration-300">
                                    <td class="px-6 py-4 text-gray-300">
                                        <div class="flex items-center">
                                            <i class="fas fa-key text-red-400 mr-3"></i>
                                            กุญแจหาย
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-amber-400 font-bold">3,000 - 10,000 บาท</td>
                                    <td class="px-6 py-4 text-gray-400">(หรือตามบิล)</td>
                                </tr>
                                
                                <tr class="hover:bg-gray-800/50 transition duration-300">
                                    <td class="px-6 py-4 text-gray-300">
                                        <div class="flex items-center">
                                            <i class="fas fa-unlock text-red-400 mr-3"></i>
                                            ค่าบริการเปิดรถ กรณีที่ลืมกุญแจ/กุญแจหาย
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-amber-400 font-bold">เริ่มต้น 500 บาท</td>
                                    <td class="px-6 py-4 text-gray-400">(หรือตามระยะทาง)</td>
                                </tr>
                                
                                <tr class="hover:bg-gray-800/50 transition duration-300">
                                    <td class="px-6 py-4 text-gray-300">
                                        <div class="flex items-center">
                                            <i class="fas fa-gas-pump text-red-400 mr-3"></i>
                                            ค่าบริการเติมน้ำมัน กรณีที่ไม่เติมคืนหรือเติมเกินที่กำหนด
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-amber-400 font-bold">300 - 3,000 บาท</td>
                                    <td class="px-6 py-4 text-gray-400">-</td>
                                </tr>
                                
                                <tr class="hover:bg-gray-800/50 transition duration-300">
                                    <td class="px-6 py-4 text-gray-300">
                                        <div class="flex items-center">
                                            <i class="fas fa-truck text-red-400 mr-3"></i>
                                            ค่าบริการรถลาก กรณีที่ยางแตก ยางรั่ว อุบัติเหตุ
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-amber-400 font-bold">เริ่มต้น 2,000 บาท</td>
                                    <td class="px-6 py-4 text-gray-400">-</td>
                                </tr>
                                
                                <tr class="hover:bg-gray-800/50 transition duration-300">
                                    <td class="px-6 py-4 text-gray-300">
                                        <div class="flex items-center">
                                            <i class="fas fa-file-invoice text-red-400 mr-3"></i>
                                            ค่าบริการ ชำระค่าปรับตามใบสั่ง
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-amber-400 font-bold">300 บาท</td>
                                    <td class="px-6 py-4 text-gray-400">(ไม่รวมค่าปรับตามใบสั่ง)</td>
                                </tr>
                                
                                <tr class="hover:bg-gray-800/50 transition duration-300">
                                    <td class="px-6 py-4 text-gray-300">
                                        <div class="flex items-center">
                                            <i class="fas fa-calendar-times text-red-400 mr-3"></i>
                                            คืนรถยนต์ก่อนกำหนด (ต้องแจ้งล่วงหน้า 24 ชม.)
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-amber-400 font-bold">50%</td>
                                    <td class="px-6 py-4 text-gray-400">ของค่าเช่าของจำนวนวันที่เหลือ</td>
                                </tr>
                                
                                <tr class="hover:bg-gray-800/50 transition duration-300">
                                    <td class="px-6 py-4 text-gray-300">
                                        <div class="flex items-center">
                                            <i class="fas fa-car-crash text-red-400 mr-3"></i>
                                            ค่าเสียหายส่วนแรก กรณีเป็นฝ่ายผิด/ไม่มีคู่กรณี
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-amber-400 font-bold">เริ่มต้น 1,000 บาท</td>
                                    <td class="px-6 py-4 text-gray-400">(ดูรายละเอียดด้านหลังสัญญา)</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <!-- Mobile Table -->
                    <div class="md:hidden overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead>
                                <tr class="bg-gray-800">
                                    <th class="px-3 py-3 text-left text-white font-bold text-xs">สาเหตุ</th>
                                    <th class="px-3 py-3 text-right text-white font-bold text-xs">ค่าปรับ</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-700">
                                <tr class="hover:bg-gray-800/50 transition duration-300">
                                    <td class="px-3 py-3 text-gray-300 text-xs">
                                        <div class="flex items-center">
                                            <i class="fas fa-smoking-ban text-red-400 mr-2 text-xs"></i>
                                            สูบบุหรี่ในรถยนต์
                                        </div>
                                    </td>
                                    <td class="px-3 py-3 text-amber-400 font-bold text-xs text-right">3,000 บาท</td>
                                </tr>
                                
                                <tr class="hover:bg-gray-800/50 transition duration-300">
                                    <td class="px-3 py-3 text-gray-300 text-xs">
                                        <div class="flex items-center">
                                            <i class="fas fa-tint text-red-400 mr-2 text-xs"></i>
                                            คราบยางมะตอย
                                        </div>
                                    </td>
                                    <td class="px-3 py-3 text-amber-400 font-bold text-xs text-right">500-1,500 บาท</td>
                                </tr>
                                
                                <tr class="hover:bg-gray-800/50 transition duration-300">
                                    <td class="px-3 py-3 text-gray-300 text-xs">
                                        <div class="flex items-center">
                                            <i class="fas fa-broom text-red-400 mr-2 text-xs"></i>
                                            อาเจียน หรือคราบสกปรก ทําความสะอาดยาก
                                        </div>
                                    </td>
                                    <td class="px-3 py-3 text-amber-400 font-bold text-xs text-right">1,000-3,000 บาท</td>
                                </tr>
                                
                                <tr class="hover:bg-gray-800/50 transition duration-300">
                                    <td class="px-3 py-3 text-gray-300 text-xs">
                                        <div class="flex items-center">
                                            <i class="fas fa-key text-red-400 mr-2 text-xs"></i>
                                            กุญแจหาย
                                        </div>
                                    </td>
                                    <td class="px-3 py-3 text-amber-400 font-bold text-xs text-right">
                                        3,000-10,000 บาท
                                        <div class="mobile-note">(หรือตามบิล)</div>
                                    </td>
                                </tr>
                                
                                <tr class="hover:bg-gray-800/50 transition duration-300">
                                    <td class="px-3 py-3 text-gray-300 text-xs">
                                        <div class="flex items-center">
                                            <i class="fas fa-unlock text-red-400 mr-2 text-xs"></i>
                                            ค่าบริการเปิดรถ กรณีที่ลืมกุญแจ/กุญแจหาย
                                        </div>
                                    </td>
                                    <td class="px-3 py-3 text-amber-400 font-bold text-xs text-right">
                                        เริ่มต้น 500 บาท
                                        <div class="mobile-note">(หรือตามระยะทาง)</div>
                                    </td>
                                </tr>
                                
                                <tr class="hover:bg-gray-800/50 transition duration-300">
                                    <td class="px-3 py-3 text-gray-300 text-xs">
                                        <div class="flex items-center">
                                            <i class="fas fa-gas-pump text-red-400 mr-2 text-xs"></i>
                                            ค่าบริการเติมน้ำมัน กรณีที่ไม่เติมคืนหรือขับเกินที่กำหนด
                                        </div>
                                    </td>
                                    <td class="px-3 py-3 text-amber-400 font-bold text-xs text-right">300-3,000 บาท</td>
                                </tr>
                                
                                <tr class="hover:bg-gray-800/50 transition duration-300">
                                    <td class="px-3 py-3 text-gray-300 text-xs">
                                        <div class="flex items-center">
                                            <i class="fas fa-truck text-red-400 mr-2 text-xs"></i>
                                            ค่าบริการรถลาก กรณียางแตก ยางรั่ว หรือ อุบัติเหตุ
                                        </div>
                                    </td>
                                    <td class="px-3 py-3 text-amber-400 font-bold text-xs text-right">เริ่มต้น 2,000 บาท</td>
                                </tr>
                                
                                <tr class="hover:bg-gray-800/50 transition duration-300">
                                    <td class="px-3 py-3 text-gray-300 text-xs">
                                        <div class="flex items-center">
                                            <i class="fas fa-file-invoice text-red-400 mr-2 text-xs"></i>
                                            ค่าบริการ ชำระค่าปรับตามใบสั่ง
                                        </div>
                                    </td>
                                    <td class="px-3 py-3 text-amber-400 font-bold text-xs text-right">
                                        300 บาท
                                        <div class="mobile-note">(ไม่รวมค่าปรับตามใบสั่ง)</div>
                                    </td>
                                </tr>
                                
                                <tr class="hover:bg-gray-800/50 transition duration-300">
                                    <td class="px-3 py-3 text-gray-300 text-xs">
                                        <div class="flex items-center">
                                            <i class="fas fa-calendar-times text-red-400 mr-2 text-xs"></i>
                                            คืนรถยนต์ก่อนกำหนด (ต้องแจ้งล่วงหน้า 24ชม.)
                                        </div>
                                    </td>
                                    <td class="px-3 py-3 text-amber-400 font-bold text-xs text-right">
                                        50% ของค่าเช่าของจํานวนวันที่เหลือ
                                    </td>
                                </tr>
                                
                                <tr class="hover:bg-gray-800/50 transition duration-300">
                                    <td class="px-3 py-3 text-gray-300 text-xs">
                                        <div class="flex items-center">
                                            <i class="fas fa-car-crash text-red-400 mr-2 text-xs"></i>
                                            ค่าเสียหายส่วนแรก กรณีเป็นฝ่ายผิด/ไม่มีคู่กรณี
                                        </div>
                                    </td>
                                    <td class="px-3 py-3 text-amber-400 font-bold text-xs text-right">
                                        เริ่มต้น 1,000 บาท
                                        <div class="mobile-note">(ดูรายละเอียดด้านหลังสัญญา)</div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Terms and Conditions -->
    <section class="py-20 bg-gradient-to-b from-gray-900 to-black">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl md:text-4xl font-black text-white mb-2 text-center section-title mx-auto">ข้อกำหนดและเงื่อนไข</h2>
            <p class="text-gray-400 text-center mb-12 max-w-2xl mx-auto">กรุณาอ่านข้อกำหนดและเงื่อนไขการเช่ารถอย่างละเอียด</p>
            
            <div class="max-w-4xl mx-auto">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div class="bg-gray-900/70 backdrop-blur-md border border-gray-700 rounded-2xl p-6">
                        <h3 class="text-xl font-bold text-white mb-4 flex items-center">
                            <i class="fas fa-file-contract text-amber-400 mr-3"></i>
                            เอกสารที่ต้องใช้
                        </h3>
                        <ul class="space-y-3 text-gray-300">
                            <li class="flex items-start">
                                <i class="fas fa-check text-green-400 mr-3 mt-1"></i>
                                <span>บัตรประชาชน หรือหนังสือเดินทาง</span>
                            </li>
                            <li class="flex items-start">
                                <i class="fas fa-check text-green-400 mr-3 mt-1"></i>
                                <span>ใบขับขี่ (อายุไม่เกิน 2 ปี)</span>
                            </li>
                            <li class="flex items-start">
                                <i class="fas fa-check text-green-400 mr-3 mt-1"></i>
                                <span>บัตรเครดิต หรือเงินมัดจำ</span>
                            </li>
                            <li class="flex items-start">
                                <i class="fas fa-check text-green-400 mr-3 mt-1"></i>
                                <span>เอกสารยืนยันที่อยู่</span>
                            </li>
                        </ul>
                    </div>
                    
                    <div class="bg-gray-900/70 backdrop-blur-md border border-gray-700 rounded-2xl p-6">
                        <h3 class="text-xl font-bold text-white mb-4 flex items-center">
                            <i class="fas fa-clock text-amber-400 mr-3"></i>
                            เวลาบริการ
                        </h3>
                        <ul class="space-y-3 text-gray-300">
                            <li class="flex items-start">
                                <i class="fas fa-check text-green-400 mr-3 mt-1"></i>
                                <span>เปิดบริการทุกวัน 08:00 - 20:00 น.</span>
                            </li>
                            <li class="flex items-start">
                                <i class="fas fa-check text-green-400 mr-3 mt-1"></i>
                                <span>บริการช่วยเหลือ 24 ชั่วโมง</span>
                            </li>
                            <li class="flex items-start">
                                <i class="fas fa-check text-green-400 mr-3 mt-1"></i>
                                <span>รับ-ส่งรถได้ทุกวัน</span>
                            </li>
                            <li class="flex items-start">
                                <i class="fas fa-check text-green-400 mr-3 mt-1"></i>
                                <span>จองล่วงหน้าได้ 30 วัน</span>
                            </li>
                        </ul>
                    </div>
                    
                    <div class="bg-gray-900/70 backdrop-blur-md border border-gray-700 rounded-2xl p-6">
                        <h3 class="text-xl font-bold text-white mb-4 flex items-center">
                            <i class="fas fa-shield-alt text-amber-400 mr-3"></i>
                            การประกันภัย
                        </h3>
                        <ul class="space-y-3 text-gray-300">
                            <li class="flex items-start">
                                <i class="fas fa-check text-green-400 mr-3 mt-1"></i>
                                <span>ประกันภัยชั้น 1 ครอบคลุม</span>
                            </li>
                            <li class="flex items-start">
                                <i class="fas fa-check text-green-400 mr-3 mt-1"></i>
                                <span>ความคุ้มครองผู้โดยสาร</span>
                            </li>
                            <li class="flex items-start">
                                <i class="fas fa-check text-green-400 mr-3 mt-1"></i>
                                <span>ความคุ้มครองทรัพย์สินบุคคลที่ 3</span>
                            </li>
                            <li class="flex items-start">
                                <i class="fas fa-check text-green-400 mr-3 mt-1"></i>
                                <span>ความคุ้มครองรถยนต์</span>
                            </li>
                        </ul>
                    </div>
                    
                    <div class="bg-gray-900/70 backdrop-blur-md border border-gray-700 rounded-2xl p-6">
                        <h3 class="text-xl font-bold text-white mb-4 flex items-center">
                            <i class="fas fa-exclamation-circle text-amber-400 mr-3"></i>
                            ข้อควรระวัง
                        </h3>
                        <ul class="space-y-3 text-gray-300">
                            <li class="flex items-start">
                                <i class="fas fa-times text-red-400 mr-3 mt-1"></i>
                                <span>ห้ามสูบบุหรี่ในรถ</span>
                            </li>
                            <li class="flex items-start">
                                <i class="fas fa-times text-red-400 mr-3 mt-1"></i>
                                <span>ห้ามดื่มแอลกอฮอล์ขณะขับขี่</span>
                            </li>
                            <li class="flex items-start">
                                <i class="fas fa-times text-red-400 mr-3 mt-1"></i>
                                <span>ห้ามนำสัตว์เลี้ยงขึ้นรถ</span>
                            </li>
                            <li class="flex items-start">
                                <i class="fas fa-times text-red-400 mr-3 mt-1"></i>
                                <span>ห้ามขับขี่นอกเส้นทางที่กำหนด</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="py-20 bg-gray-900 relative overflow-hidden">
        <div class="absolute inset-0 bg-black/30"></div>
        <div class="container mx-auto px-4 relative z-10 text-center">
            <h2 class="text-3xl md:text-4xl font-black text-white mb-4">มีคำถามเพิ่มเติม?</h2>
            <p class="text-xl text-amber-100 mb-8 max-w-2xl mx-auto">ทีมงานของเราพร้อมให้คำปรึกษาและตอบคำถามทุกข้อสงสัย</p>
            
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="tel:065-356-4549" class="btn-primary py-4 px-8 rounded-lg text-lg font-bold transition duration-300 transform hover:scale-105">
                    <i class="fas fa-phone mr-2"></i>โทรสอบถาม
                </a>
                <a href="https://line.me/ti/p/1ZApD7SSAq" target="_blank" class="bg-transparent border-2 border-white text-white hover:bg-white hover:text-amber-600 font-black py-4 px-8 rounded-lg text-lg transition duration-300 transform hover:scale-105">
                    <i class="fab fa-line mr-2"></i>แชทผ่าน LINE
                </a>
            </div>
        </div>
        
        <div class="absolute top-0 left-0 w-32 h-32 bg-white/10 rounded-full filter blur-xl animate-pulse"></div>
        <div class="absolute bottom-0 right-0 w-48 h-48 bg-white/10 rounded-full filter blur-xl animate-pulse delay-1000"></div>
    </section>

    <?php include 'footer.html'; ?>
</body>
</html>
