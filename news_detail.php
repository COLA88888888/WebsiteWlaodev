<?php
session_start();
require_once 'config/db.php';

// Visitor tracking logic (optional for subpage, but let's keep it to count views)
try {
    $visitor_ip = $_SERVER['REMOTE_ADDR'] ?? 'Unknown';
    $user_agent = $_SERVER['HTTP_USER_AGENT'] ?? '';
    $visit_date = date('Y-m-d');
    
    $v_stmt = $pdo->prepare("INSERT IGNORE INTO site_visitors (ip_address, visit_date, user_agent) VALUES (?, ?, ?)");
    $v_stmt->execute([$visitor_ip, $visit_date, $user_agent]);
    
    $total_visitors = $pdo->query("SELECT COUNT(*) FROM site_visitors")->fetchColumn() ?: 0;
} catch (Exception $e) {
    $total_visitors = 0;
}

// Fetch dynamic news items for the sidebar list
try {
    $news_stmt = $pdo->query("SELECT * FROM site_news ORDER BY id DESC");
    $news_items = $news_stmt->fetchAll();
} catch (Exception $e) {
    $news_items = [];
}

// Language selection logic
if (isset($_GET['lang'])) {
    $_SESSION['lang'] = $_GET['lang'];
}
$current_lang = $_SESSION['lang'] ?? 'la';
$lang_file = "lang/{$current_lang}.php";
if (file_exists($lang_file)) {
    include $lang_file;
} else {
    include "lang/la.php";
}

// Flags data
$flags = [
    'la' => ['src' => 'assets/img/flags/Laos.png', 'text' => 'ລາວ'],
    'en' => ['src' => 'assets/img/flags/uk.png', 'text' => 'EN'],
    'cn' => ['src' => 'assets/img/flags/China.png', 'text' => '中文'],
];

// Determine dashboard redirect path if logged in
$dashboard_link = '#';
if (isset($_SESSION['checked']) && $_SESSION['checked'] === 1) {
    $dashboard_link = ($_SESSION['status'] === 'ຜູ້ບໍລິຫານ') ? 'menu_admin.php' : 'menu_user.php';
}

// Get the requested news ID
$requested_id = $_GET['id'] ?? '';

// Mock details database for the systems shown in the screenshots/request
$mock_details = [
    'mock_warehouse' => [
        'title_la' => 'ລະບົບສາງຂາຍສິນຄ້າ (Beer Warehouse & Distribution)',
        'title_en' => 'Beer Warehouse & Distribution System',
        'title_cn' => '啤酒仓库与配送管理系统',
        'desc_la' => 'ລະບົບອອກແບບສໍາລັບຮ້ານຂາຍສົ່ງເບຍ, ຕົວແທນຈໍາໜ່າຍ, ສາງສິນຄ້າ ແລະ ລົດສົ່ງເບຍ ເພື່ອຄວບຄຸມ ແລະ ບໍລິຫານຈັດການຢ່າງມີປະສິດທິພາບ. ຕັດສະຕັອກສິນຄ້າຂາຍສົ່ງ/ຂາຍຍ່ອຍ ແລະ ຄຳນວນຈຳນວນລັງ/ແກ້ວອັດຕະໂນມັດ.',
        'desc_en' => 'System designed for beer wholesalers, distributors, warehouses, and delivery trucks to control and manage operations efficiently. Staggered wholesales/retail stock control and auto calculation of crates/bottles.',
        'desc_cn' => '专为啤酒批发商、分销商、仓库和配送车辆设计的管理系统，旨在实现高效控制和管理。支持批发/零售双重库存管理，自动计算箱数/瓶数。',
        'image' => 'assets/img/coding_development.jpg',
        'screenshots' => [
            'assets/img/coding_development.jpg',
            'assets/img/restaurant_pos.jpg',
            'assets/img/hotel_system.jpg'
        ],
        'date' => '29/04/2026',
        'icon' => '📦',
        'capabilities' => [
            'la' => [
                '📦 ການຈັດການສາງສິນຄ້າ (Inventory)' => [
                    '✅ ຈັດການສະຕັອກສິນຄ້າຂາຍສົ່ງ/ຂາຍຍ່ອຍ ແຍກອອກຈາກກັນຢ່າງຊັດເຈນ',
                    '✅ ລະບົບຄຳນວນຈຳນວນລັງ ແລະ ແກ້ວອັດຕະໂນມັດ ຫຼຸດຜ່ອນຄວາມຜິດພາດ',
                    '✅ ແຈ້ງເຕືອນອັດຕະໂນມັດເມື່ອສິນຄ້າໃກ້ໝົດສາງ ຫຼື ຮອດຈຸດສັ່ງຊື້ຄືນ'
                ],
                '🚚 ລະບົບຈັດສົ່ງ ແລະ ລົດຂົນສົ່ງ (Distribution)' => [
                    '✅ ຈັດການສະຕັອກເທິງລົດຈັດສົ່ງແຕ່ລະຄັນ (Van Sales/Mobile Stock)',
                    '✅ ບັນທຶກລາຍການຂາຍ, ພິມໃບບິນ ແລະ ຮັບເງິນຜ່ານມືຖື/ແທັບເລັດເທິງລົດ',
                    '✅ ຕິດຕາມສະຖານະການຈັດສົ່ງ ແລະ ຍອດຂາຍຂອງລົດແຕ່ລະຄັນແບບ Real-time'
                ],
                '📊 ບັນຊີ ແລະ ການເງິນ (Accounting)' => [
                    '✅ ຈັດການໜີ້ສິນລູກຄ້າ, ໃບບິນຄ້າງຈ່າຍ ແລະ ວົງເງິນສິນເຊື່ອ (Credit Limit)',
                    '✅ ລາຍງານຍອດຂາຍ, ກຳໄລຂາດທຶນເບື້ອງຕົ້ນປະຈຳວັນ, ເດືອນ, ປີ',
                    '✅ ຕິດຕາມລາຍຮັບ-ລາຍຈ່າຍຂອງສາງ ແລະ ຄ່າໃຊ້ຈ່າຍຂອງລົດຈັດສົ່ງ'
                ]
            ],
            'en' => [
                '📦 Inventory Management' => [
                    '✅ Separate wholesale and retail stock control clearly',
                    '✅ Automatic conversion and calculation of crates and bottles',
                    '✅ Automated alerts for low stock levels or reorder points'
                ],
                '🚚 Distribution & Delivery Fleet' => [
                    '✅ Manage mobile stock for each delivery truck (Van Sales)',
                    '✅ Record sales, print bills, and receive payments on mobile devices',
                    '✅ Track delivery status and sales summary per truck in real-time'
                ],
                '📊 Accounting & Finance' => [
                    '✅ Manage customer receivables, outstanding invoices, and credit limits',
                    '✅ Detailed sales reports and gross profit margin analysis',
                    '✅ Track warehouse operational expenses and fleet fuel costs'
                ]
            ],
            'cn' => [
                '📦 仓库与库存管理' => [
                    '✅ 清晰区分批发和零售库存，实现独立控制',
                    '✅ 箱与瓶数量自动转换计算，减少人工误差',
                    '✅ 库存不足或达到重订货点时自动发出警报通知'
                ],
                '🚚 配送与车辆销售' => [
                    '✅ 管理每辆配送车辆的移动库存（车销模式）',
                    '✅ 在车上通过手机/平板记录销售、打印票据并收款',
                    '✅ 实时跟踪配送状态和每辆车的销售总额'
                ],
                '📊 财务与报表' => [
                    '✅ 管理客户欠款、未付账单以及信用额度控制',
                    '✅ 每日、每月、每年的销售业绩和毛利分析报表',
                    '✅ 监控仓库运营成本及配送车辆的费用支出'
                ]
            ]
        ]
    ],
    'mock_minimart' => [
        'title_la' => 'ລະບົບມິນິມາດ (Mini Mart POS System)',
        'title_en' => 'Mini Mart POS System',
        'title_cn' => '超市便利店收银系统',
        'desc_la' => 'ລະບົບ POS ສຳລັບຮ້ານມິນິມາດ, ຮ້ານຂາຍຍ່ອຍ, ຊຸບເປີມາເກັດ ແລະ ຮ້ານຄ້າທົ່ວໄປ ທີ່ຊ່ວຍໃຫ້ການຂາຍ ແລະ ການບໍລິຫານຮ້ານເປັນໄປຢ່າງມີປະສິດທິພາບ. ຮອງຮັບ Barcode ແລະ ລະບົບສະມາຊິກ.',
        'desc_en' => 'POS system for mini marts, retail stores, supermarkets, and general shops to streamline sales and store management efficiently. Supports barcode scanning and membership system.',
        'desc_cn' => '适用于便利店、零售店、超市和通用商店的POS收银系统，助力高效销售与店铺管理。支持条码扫描及会员积分系统。',
        'image' => 'assets/img/restaurant_pos.jpg',
        'screenshots' => [
            'assets/img/restaurant_pos.jpg',
            'assets/img/coding_development.jpg',
            'assets/img/hotel_system.jpg'
        ],
        'date' => '29/04/2026',
        'icon' => '🏪',
        'capabilities' => [
            'la' => [
                '🛒 ຂາຍໜ້າຮ້ານ (POS)' => [
                    '✅ ຂາຍສິນຄ້າດ້ວຍເຄື່ອງສະແກນ Barcode ວ່ອງໄວ ແລະ ຖືກຕ້ອງ',
                    '✅ ຄົ້ນຫາສິນຄ້າດ້ວຍຊື່, ລະຫັດ ຫຼື ໝວດໝູ່ໄດ້ຢ່າງງ່າຍດາຍ',
                    '✅ ຮອງຮັບການໃຫ້ສ່ວນຫຼຸດ, ຈັດໂປຣໂມຊັນ ແລະ ພິມໃບບິນຮັບເງິນຍ້ອນຫຼັງ'
                ],
                '📦 ການຈັດການສະຕັອກ (Stock Control)' => [
                    '✅ ຕັດສະຕັອກອັດຕະໂນມັດທັນທີເມື່ອມີການຂາຍໜ້າຮ້ານ',
                    '✅ ລະບົບນຳເຂົ້າສິນຄ້າ (PO) ແລະ ປັບປຸງສະຕັອກ (Stock Adjustment) ໄດ້ງ່າຍ',
                    '✅ ແຈ້ງເຕືອນສິນຄ້າໃກ້ໝົດສະຕັອກ ແລະ ລະບົບເຕືອນສິນຄ້າໝົດອາຍຸ (Expiry Alert)'
                ],
                '👥 ຈັດການສະມາຊິກ ແລະ ລູກຄ້າ (Membership)' => [
                    '✅ ບັນທຶກຂໍ້ມູນລູກຄ້າ, ປະຫວັດການຊື້ ແລະ ເບີໂທລະສັບ',
                    '✅ ລະບົບສະສົມຄະແນນແລກຂອງລາງວັນ (Loyalty Points) ເພື່ອກະຕຸ້ນຍອດຂາຍ',
                    '✅ ສ້າງລະດັບສະມາຊິກ (Classic, Gold, Platinum) ເພື່ອຮັບສ່ວນຫຼຸດພິເສດ'
                ]
            ],
            'en' => [
                '🛒 Front-end POS Billing' => [
                    '✅ Fast and accurate checkout using barcode scanner integration',
                    '✅ Easily search products by name, barcode, or category',
                    '✅ Support discounts, multi-buy promotions, and reprint receipt features'
                ],
                '📦 Stock & Inventory Control' => [
                    '✅ Real-time automatic stock deduction upon front-end checkout',
                    '✅ Manage purchase orders (PO) and manual stock adjustments easily',
                    '✅ Automated alerts for low stock levels and product expiration dates'
                ],
                '👥 Membership & Loyalty Program' => [
                    '✅ Save customer contact info, purchase history, and demographics',
                    '✅ Earn-and-redeem points loyalty program to drive repeat purchases',
                    '✅ Configure membership tiers (Gold, Platinum) for targeted discounts'
                ]
            ],
            'cn' => [
                '🛒 前台收银 (POS)' => [
                    '✅ 支持条码枪快速扫码收银，出单准确快捷',
                    '✅ 可通过拼音首字母、条码或商品分类快速检索',
                    '✅ 支持单品打折、整单折让、促销活动及重打小票功能'
                ],
                '📦 库存与供应链管理' => [
                    '✅ 前台销售时实时自动扣减后台库存，数据同步',
                    '✅ 便捷的商品采购入库、盘点以及库存手动修正',
                    '✅ 临期食品/商品失效预警以及库存不足红色提醒'
                ],
                '👥 会员与积分营销 (Membership)' => [
                    '✅ 登记会员基本资料、联系方式及历史消费轨迹',
                    '✅ 消费自动累计积分，积分可兑换商品或抵扣现金',
                    '✅ 支持配置不同会员等级（金卡、白金卡）享受专属折扣'
                ]
            ]
        ]
    ],
    'mock_motorspa' => [
        'title_la' => 'ລະບົບຮ້ານມໍເຕີສະປາ (Motor Spa & Car Wash)',
        'title_en' => 'Motor Spa & Car Wash System',
        'title_cn' => '汽车美容洗车店管理系统',
        'desc_la' => 'ລະບົບບໍລິຫານຈັດການຮ້ານລ້າງລົດ, ປະດັບຍົນ ແລະ ສະປາລົດຄົບວົງຈອນ ຊ່ວຍຕິດຕາມຄິວລູກຄ້າ, ການບໍລິການ ແລະ ຕິດຕາມຄ່ານາຍໜ້າ (Commission) ຂອງພະນັກງານ.',
        'desc_en' => 'Comprehensive management system for car wash, detailing, and motor spa centers. Track customer queues, detailing services, and staff commission payouts.',
        'desc_cn' => '一站式汽车美容、精洗、洗车店管理系统。支持客户排队进度追踪、汽车保养项目选择以及员工提成工资自动统计。',
        'image' => 'assets/img/hotel_system.jpg',
        'screenshots' => [
            'assets/img/hotel_system.jpg',
            'assets/img/coding_development.jpg',
            'assets/img/restaurant_pos.jpg'
        ],
        'date' => '29/04/2026',
        'icon' => '🚗',
        'capabilities' => [
            'la' => [
                '🚗 ຈັດການຄິວ ແລະ ບໍລິການ (Queue & Service)' => [
                    '✅ ລະບົບຈັດຄິວລ້າງລົດ ແລະ ສະແດງສະຖານະການເຮັດວຽກເທິງໜ້າຈໍ TV',
                    '✅ ເລືອກປະເພດບໍລິການ (ລ້າງດູດຝຸ່ນ, ເຄືອບແກ້ວ, ຊັກເບາະ) ຕາມຂະໜາດລົດ',
                    '✅ ລະບົບແຈ້ງເຕືອນລູກຄ້າຜ່ານ SMS ຫຼື WhatsApp ເມື່ອລົດລ້າງສຳເລັດ'
                ],
                '💳 ລະບົບຂາຍ ແລະ ຄິດເງິນ (Billing & POS)' => [
                    '✅ ອອກບິນຮັບເງິນຊົ່ວຄາວ (Temporary Bill) ແລະ ໃບບິນຮັບເງິນຕົວຈິງ',
                    '✅ ຮອງຮັບການຈ່າຍເງິນຫຼາຍຮູບແບບ (ເງິນສົດ, ເງິນໂອນ, ສະແກນ QR Code)',
                    '✅ ລະບົບຂາຍແພັກເກັດ/ຄູປ໋ອງ (ເຊັ່ນ: ຊື້ 10 ຄັ້ງ ຟຣີ 1 ຄັ້ງ) ສຳລັບລູກຄ້າປະຈຳ'
                ],
                '👥 ຄ່ານາຍໜ້າ ແລະ ພະນັກງານ (Commission)' => [
                    '✅ ຄຳນວນຄ່ານາຍໜ້າ (Commission) ໃຫ້ຊ່າງລ້າງລົດແຕ່ລະຄົນອັດຕະໂນມັດ',
                    '✅ ຕິດຕາມການເຂົ້າວຽກ ແລະ ປະສິດທິພາບການເຮັດວຽກຂອງພະນັກງານ',
                    '✅ ລາຍງານລາຍຮັບ ແລະ ຍອດບໍລິການແຍກຕາມຊ່າງແຕ່ລະຄົນ'
                ]
            ],
            'en' => [
                '🚗 Queue & Service Management' => [
                    '✅ Digital queue board showing washing status on lobby screen/TV',
                    '✅ Select services (basic wash, detailing, waxing) based on vehicle size',
                    '✅ Automated WhatsApp/SMS alerts when vehicle is ready for pickup'
                ],
                '💳 POS Billing & Packages' => [
                    '✅ Issue job cards, temporary work orders, and tax invoices',
                    '✅ Multi-payment integration (cash, bank transfer, scan QR)',
                    '✅ Manage loyalty packages (e.g., Buy 10 washes get 1 free coupon)'
                ],
                '👥 Commission & Staff Management' => [
                    '✅ Automated commission calculation per worker based on services completed',
                    '✅ Track staff attendance, work shifts, and service speed',
                    '✅ Dynamic reporting on sales performance per service technician'
                ]
            ],
            'cn' => [
                '🚗 排队与施工管理' => [
                    '✅ 电子排队看板，大屏/电视同步显示车辆清洗与美容进度',
                    '✅ 根据车型大小自由配置洗车、打蜡、内饰精洗等不同项目资费',
                    '✅ 车辆完工后，系统可自动发送微信/短信提醒客户前来提车'
                ],
                '💳 收银结算与会员套餐' => [
                    '✅ 支持开具接车单、预检单、结算收据以及正式发票',
                    '✅ 支持多元化支付（现金、银行转账、一键扫码支付）',
                    '✅ 支持预售卡及储值套餐管理（如：充值10次送1次次卡）'
                ],
                '👥 提成统计与员工管理' => [
                    '✅ 系统根据施工技师自动计算项目提成，省去人工核算烦恼',
                    '✅ 跟踪员工考勤、排班班次以及服务效率统计',
                    '✅ 提供细化到每个技师的业绩排行榜及工资提成明细表'
                ]
            ]
        ]
    ]
];

// Set default item
$current_item = null;
$is_mock = false;

if (array_key_exists($requested_id, $mock_details)) {
    $current_item = $mock_details[$requested_id];
    $is_mock = true;
} else {
    // Try fetching from database
    if (!empty($requested_id) && is_numeric($requested_id)) {
        try {
            $stmt = $pdo->prepare("SELECT * FROM site_news WHERE id = ?");
            $stmt->execute([$requested_id]);
            $db_item = $stmt->fetch();
            if ($db_item) {
                // Map db columns to match $current_item structure
                $current_item = [
                    'title_la' => $db_item['title_la'],
                    'title_en' => $db_item['title_en'] ?: $db_item['title_la'],
                    'title_cn' => $db_item['title_cn'] ?: $db_item['title_la'],
                    'desc_la' => $db_item['content_la'],
                    'desc_en' => $db_item['content_en'] ?: $db_item['content_la'],
                    'desc_cn' => $db_item['content_cn'] ?: $db_item['content_la'],
                    'image' => 'uploads/' . $db_item['image'],
                    'screenshots' => [
                        'uploads/' . $db_item['image'],
                        'assets/img/coding_development.jpg',
                        'assets/img/restaurant_pos.jpg'
                    ],
                    'date' => date('d/m/Y', strtotime($db_item['created_at'])),
                    'icon' => '🛡️',
                    'capabilities' => [
                        'la' => [
                            '📋 ລາຍລະອຽດຄວາມສາມາດ (System Features)' => [
                                '✅ ' . nl2br(htmlspecialchars($db_item['content_la']))
                            ]
                        ],
                        'en' => [
                            '📋 System Features' => [
                                '✅ ' . nl2br(htmlspecialchars($db_item['content_en'] ?: $db_item['content_la']))
                            ]
                        ],
                        'cn' => [
                            '📋 系统特点 (System Features)' => [
                                '✅ ' . nl2br(htmlspecialchars($db_item['content_cn'] ?: $db_item['content_la']))
                            ]
                        ]
                    ]
                ];
            }
        } catch (Exception $e) {
            $current_item = null;
        }
    }
}

// Fallback to Mini Mart if no item found
if (!$current_item) {
    $current_item = $mock_details['mock_minimart'];
    $is_mock = true;
    $requested_id = 'mock_minimart';
}

// Determine active title and desc based on language
$active_title = $current_item['title_' . $current_lang] ?? $current_item['title_la'];
$active_desc = $current_item['desc_' . $current_lang] ?? $current_item['desc_la'];
?>
<!DOCTYPE html>
<html lang="<?php echo $current_lang; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WLaoDev | <?php echo htmlspecialchars($active_title); ?></title>
    <!-- Google Font: Noto Sans Lao Looped -->
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Lao+Looped:wght@400;500;700&display=swap" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="plugins/fontawesome-free/css/all.min.css">
    <!-- Bootstrap 4 / AdminLTE -->
    <link rel="stylesheet" href="dist/css/adminlte.min.css">
    <!-- Custom Styles -->
    <link rel="stylesheet" href="assets/css/pages/landing.css?v=<?= time(); ?>">
    <!-- AOS Library for animations -->
    <link rel="stylesheet" href="https://unpkg.com/aos@2.3.1/dist/aos.css">
    <style>
        .news-detail-section {
            padding-top: 120px;
            padding-bottom: 80px;
        }
        .screenshot-main {
            border-radius: 6px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            margin-bottom: 20px;
        }
        .screenshot-main img {
            width: 100%;
            height: auto;
            max-height: 320px;
            object-fit: cover;
            transition: transform 0.5s ease;
        }
        .screenshot-main:hover img {
            transform: scale(1.02);
        }
        .screenshot-thumbnail-wrapper {
            width: 100%;
            height: 120px;
            border-radius: 4px;
            overflow: hidden;
            cursor: pointer;
            border: 2px solid transparent;
            transition: all 0.3s ease;
            box-shadow: 0 4px 10px rgba(0,0,0,0.04);
        }
        .screenshot-thumbnail-wrapper.active, .screenshot-thumbnail-wrapper:hover {
            border-color: #2ecc71;
        }
        .screenshot-thumbnail-wrapper img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s ease;
        }
        .screenshot-thumbnail-wrapper:hover img {
            transform: scale(1.08);
        }
        .feature-card {
            border-radius: 6px;
            border: 1px solid rgba(0,0,0,0.05);
            background: #fff;
            transition: all 0.3s;
        }
        .feature-card:hover {
            border-color: rgba(46, 204, 113, 0.2);
            box-shadow: 0 8px 24px rgba(46, 204, 113, 0.04);
        }
        .recent-news-sidebar-card {
            border-radius: 6px;
            background: #fff;
            box-shadow: 0 10px 30px rgba(0,0,0,0.03);
            border: 1px solid rgba(0,0,0,0.02);
        }
        .sidebar-news-link {
            display: flex;
            flex-direction: column;
            padding: 12px 0;
            border-bottom: 1px solid #f0f0f0;
            color: #444;
            transition: all 0.3s;
            text-decoration: none !important;
        }
        .sidebar-news-link:last-child {
            border-bottom: none;
        }
        .sidebar-news-link h6 {
            font-weight: 700;
            margin-bottom: 4px;
            transition: color 0.2s;
        }
        .sidebar-news-link:hover h6, .sidebar-news-link.active h6 {
            color: #2ecc71;
        }
        .sidebar-news-link small {
            color: #999;
        }
        .breadcrumb-item a {
            color: #2ecc71;
            text-decoration: none;
        }
    </style>
</head>
<body>

    <!-- Header / Navigation Bar (Standardized) -->
    <nav class="navbar navbar-expand-xl navbar-landing fixed-top">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <img src="assets/img/logo.png" alt="Logo" style="height: 34px; width: 34px; border-radius: 50%; object-fit: cover;" onerror="this.src='assets/img/image.jpg'">
                <span>WLaoDev</span>
            </a>
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon" style="display: flex; align-items: center; justify-content: center;"><i class="fas fa-bars"></i></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <div class="d-lg-none text-right w-100 mb-3 close-menu-btn-container">
                    <button type="button" class="close-menu-btn" style="background: none; border: none; font-size: 1.5rem; color: #333; cursor: pointer; padding: 5px 10px;">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                <ul class="navbar-nav ml-auto align-items-center">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php#home"><?php echo htmlspecialchars($lang['landing_home'] ?? 'ໜ້າຫຼັກ'); ?></a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php#about"><?php echo htmlspecialchars($lang['landing_about'] ?? 'ກ່ຽວກັບ'); ?></a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php#services"><?php echo htmlspecialchars($lang['landing_services'] ?? 'ບໍລິການຂອງພວກເຮົາ'); ?></a>
                    </li>
                    <li class="nav-item active">
                        <a class="nav-link" href="index.php#news"><?php echo htmlspecialchars($lang['landing_news'] ?? 'ຂ່າວສານ'); ?></a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php#gallery"><?php echo htmlspecialchars($lang['landing_gallery'] ?? 'ຮູບພາບ'); ?></a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php#contact"><?php echo htmlspecialchars($lang['landing_contact'] ?? 'ຕິດຕໍ່'); ?></a>
                    </li>

                    <!-- Language Selector Dropdown -->
                    <li class="nav-item dropdown mx-2">
                        <a class="nav-link dropdown-toggle" href="#" id="langDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <img src="<?php echo $flags[$current_lang]['src']; ?>" alt="<?php echo $current_lang; ?>" style="width: 20px; border-radius: 2px;">
                        </a>
                        <div class="dropdown-menu dropdown-menu-right" aria-labelledby="langDropdown">
                            <?php foreach ($flags as $code => $flag): ?>
                                <a class="dropdown-item d-flex align-items-center" href="?id=<?php echo htmlspecialchars($requested_id); ?>&lang=<?php echo $code; ?>">
                                    <img src="<?php echo $flag['src']; ?>" alt="<?php echo $flag['text']; ?>" style="width: 20px; margin-right: 10px;">
                                    <?php echo $flag['text']; ?>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </li>

                    <!-- Auth Button -->
                    <li class="nav-item ml-2">
                        <?php if (isset($_SESSION['checked']) && $_SESSION['checked'] === 1): ?>
                            <a class="nav-link btn-dashboard-nav" href="<?php echo $dashboard_link; ?>">
                                <i class="fas fa-desktop mr-1"></i> <?php echo htmlspecialchars($lang['landing_dashboard'] ?? 'ໄປຫາແຜງຄວບຄຸມ'); ?>
                            </a>
                        <?php else: ?>
                            <a class="nav-link btn-login-nav" href="login.php">
                                <i class="fas fa-sign-in-alt mr-1"></i> <?php echo htmlspecialchars($lang['landing_login'] ?? 'ເຂົ້າສູ່ລະບົບ'); ?>
                            </a>
                        <?php endif; ?>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Detail Section -->
    <section class="news-detail-section bg-light">
        <div class="container">
            <!-- Breadcrumbs -->
            <nav aria-label="breadcrumb" class="mb-4" data-aos="fade-up">
                <ol class="breadcrumb bg-transparent p-0 m-0">
                    <li class="breadcrumb-item"><a href="index.php">ໜ້າຫຼັກ</a></li>
                    <li class="breadcrumb-item"><a href="index.php#news">ຂ່າວສານ & ລະບົບ</a></li>
                    <li class="breadcrumb-item active" aria-current="page"><?php echo htmlspecialchars($active_title); ?></li>
                </ol>
            </nav>

            <div class="row">
                <!-- Left Column: Product Details & Showcase -->
                <div class="col-lg-8 mb-4" data-aos="fade-right">
                    <!-- Image Gallery Showcase -->
                    <div class="card border-0 shadow-sm p-4 mb-4" style="border-radius: 6px;">
                        <div class="screenshot-main">
                            <img id="main-screenshot" src="<?php echo htmlspecialchars($current_item['image']); ?>" alt="Main Screenshot" onerror="this.src='assets/img/image.jpg'">
                        </div>
                        <div class="row">
                            <?php foreach ($current_item['screenshots'] as $index => $screen): ?>
                                <div class="col-4">
                                    <div class="screenshot-thumbnail-wrapper <?php echo $index === 0 ? 'active' : ''; ?>" onclick="changeMainScreenshot(this)">
                                        <img src="<?php echo htmlspecialchars($screen); ?>" 
                                             alt="Screenshot <?php echo $index; ?>" 
                                             onerror="this.src='assets/img/image.jpg'">
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- System Specifications & Capabilities -->
                    <div class="card border-0 shadow-sm p-4 mb-4" style="border-radius: 6px;">
                        <span class="badge-tag-green">CAPABILITIES</span>
                        <h2 class="font-weight-bold text-dark mt-2 mb-3"><?php echo htmlspecialchars($active_title); ?></h2>
                        <small class="text-muted d-block mb-4"><i class="far fa-calendar-alt mr-1"></i> ວັນທີເຜີຍແຜ່: <?php echo htmlspecialchars($current_item['date']); ?></small>
                        
                        <p class="welcome-desc mb-5"><?php echo htmlspecialchars($active_desc); ?></p>
                        
                        <!-- Capability List -->
                        <h3 class="font-weight-bold text-dark mb-4"><i class="fas fa-list-check text-success mr-2"></i> ຈຸດຂາຍ ແລະ ຄວາມສາມາດຂອງລະບົບ</h3>
                        
                        <?php 
                        $caps = $current_item['capabilities'][$current_lang] ?? $current_item['capabilities']['la'] ?? [];
                        foreach ($caps as $category => $items):
                        ?>
                            <div class="card feature-card border-0 p-3 mb-4 bg-light">
                                <h5 class="font-weight-bold text-dark border-bottom pb-2 mb-3"><i class="fas fa-cube text-success mr-2"></i> <?php echo htmlspecialchars($category); ?></h5>
                                <ul class="list-unstyled pl-2">
                                    <?php foreach ($items as $bullet): ?>
                                        <li class="mb-2" style="font-size: 0.98rem; line-height: 1.6; color: #444;"><?php echo $bullet; ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Right Column: Sidebar Recent News/Systems -->
                <div class="col-lg-4 mb-4" data-aos="fade-left" data-aos-delay="150">
                    <div class="card recent-news-sidebar-card border-0 p-4">
                        <span class="badge-tag-green">SYSTEMS</span>
                        <h4 class="font-weight-bold text-dark mt-2 mb-4">ລະບົບອື່ນໆ</h4>
                        <div class="sidebar-news-list">
                            <!-- Mock Items in Sidebar -->
                            <a href="news_detail.php?id=mock_warehouse" class="sidebar-news-link <?php echo $requested_id === 'mock_warehouse' ? 'active' : ''; ?>">
                                <h6>📦 ລະບົບສາງຂາຍສິນຄ້າ</h6>
                                <small><i class="far fa-calendar-alt mr-1"></i> 29/04/2026</small>
                            </a>
                            <a href="news_detail.php?id=mock_minimart" class="sidebar-news-link <?php echo $requested_id === 'mock_minimart' ? 'active' : ''; ?>">
                                <h6>🏪 ລະບົບມິນິມາດ (Mini Mart POS)</h6>
                                <small><i class="far fa-calendar-alt mr-1"></i> 29/04/2026</small>
                            </a>
                            <a href="news_detail.php?id=mock_motorspa" class="sidebar-news-link <?php echo $requested_id === 'mock_motorspa' ? 'active' : ''; ?>">
                                <h6>🚗 ລະບົບຮ້ານມໍເຕີສະປາ</h6>
                                <small><i class="far fa-calendar-alt mr-1"></i> 29/04/2026</small>
                            </a>

                            <!-- Database Items in Sidebar -->
                            <?php foreach ($news_items as $db_n): 
                                $n_title = !empty($db_n['title_' . $current_lang]) ? $db_n['title_' . $current_lang] : $db_n['title_la'];
                                $n_date = date('d/m/Y', strtotime($db_n['created_at']));
                                $n_id = $db_n['id'];
                                if ($requested_id === $n_id) continue; // Skip if currently viewing
                            ?>
                                <a href="news_detail.php?id=<?php echo $n_id; ?>" class="sidebar-news-link">
                                    <h6>🛡️ <?php echo htmlspecialchars($n_title); ?></h6>
                                    <small><i class="far fa-calendar-alt mr-1"></i> <?php echo htmlspecialchars($n_date); ?></small>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-4">
                    <h5 class="text-white">WLaoDev</h5>
                    <p class="mt-3">Transforming business logic into reliable digital systems. Leading IT outsourcing agency in Laos PDR.</p>
                </div>
                <div class="col-md-4 mb-4">
                    <h5>Quick Links</h5>
                    <ul class="footer-links">
                        <li><a href="index.php#home"><?php echo htmlspecialchars($lang['landing_home'] ?? 'ໜ້າຫຼັກ'); ?></a></li>
                        <li><a href="index.php#about"><?php echo htmlspecialchars($lang['landing_about'] ?? 'ກ່ຽວກັບພວກເຮົາ'); ?></a></li>
                        <li><a href="index.php#services"><?php echo htmlspecialchars($lang['landing_services'] ?? 'ບໍລິການຂອງພວກເຮົາ'); ?></a></li>
                        <li><a href="index.php#contact"><?php echo htmlspecialchars($lang['landing_contact'] ?? 'ຕິດຕໍ່ພວກເຮົາ'); ?></a></li>
                    </ul>
                </div>
                <div class="col-md-4 mb-4">
                    <h5>Latest Product</h5>
                    <p>Hotel & Resort Management Suite (v2.1). Accessible for administrators and clerks.</p>
                    <a href="login.php" class="btn btn-outline-success btn-sm mt-2"><?php echo htmlspecialchars($lang['landing_login'] ?? 'ເຂົ້າສູ່ລະບົບ'); ?></a>
                </div>
            </div>
            <div class="footer-bottom text-center">
                <p>&copy; <?php echo date('Y'); ?> WLaoDev Software House. All Rights Reserved.</p>
                <p class="mt-2 text-muted" style="font-size: 13px;">
                    <i class="fas fa-users mr-1"></i> ຈຳນວນຜູ້ເຂົ້າຊົມທັງໝົດ: <span class="badge badge-success px-2 py-1" style="font-size: 12px; font-weight: 700; border-radius: 4px;"><?php echo number_format($total_visitors); ?></span> ຄົນ
                </p>
            </div>
        </div>
    </footer>

    <!-- Bootstrap 4 / jQuery -->
    <script src="plugins/jquery/jquery.min.js"></script>
    <script src="plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
    <!-- AOS JS -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Init AOS
            AOS.init({
                duration: 1000,
                once: false,
                easing: 'ease-out-cubic',
                offset: 80
            });

            // Auto close mobile off-canvas menu on nav-link click
            $('.navbar-nav .nav-link:not(.dropdown-toggle)').on('click', function(){
                $('.navbar-collapse').removeClass('show');
            });
            
            // Close mobile off-canvas menu on close button click
            $('.close-menu-btn').on('click', function(){
                $('.navbar-collapse').removeClass('show');
            });
            
            // Close mobile off-canvas menu when clicking outside the navbar
            $(document).on('click', function(event) {
                if (!$(event.target).closest('.navbar-landing').length) {
                    $('.navbar-collapse').removeClass('show');
                }
            });
        });

        // Function to switch main screenshot from thumbnail click
        function changeMainScreenshot(wrapper) {
            // Remove active class from all thumbnail wrappers
            $('.screenshot-thumbnail-wrapper').removeClass('active');
            
            // Add active class to clicked wrapper
            $(wrapper).addClass('active');
            
            // Get source image URL from the img inside the wrapper
            var newSrc = $(wrapper).find('img').attr('src');
            
            // Fade out, change source, fade in
            $('#main-screenshot').fadeOut(200, function() {
                $(this).attr('src', newSrc).fadeIn(200);
            });
        }
    </script>
</body>
</html>
