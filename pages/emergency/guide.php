<?php
require_once dirname(dirname(dirname(__FILE__))) . '/config/config.php';
requireLogin();

$user = getCurrentUser();

// Common emergency contacts - Egypt (can be customized per user)
$emergencyContacts = [
    'الإسعاف' => '123',
    'الشرطة' => '122',
    'الإطفاء' => '180',
    'الدفاع المدني' => '180',
    'الطوارئ الموحد' => '112',
    'النجدة' => '122'
];

// First aid guides by category
$firstAidGuides = [
    'إصابات' => [
        'جروح' => 'ضع ضمادة نظيفة على الجرح واضغط برفق لإيقاف النزيف. نظف الجرح بالماء النظيف وغطيه بضمادة معقمة.',
        'حروق' => 'ضع الجزء المصاب تحت ماء جارٍ بارد لمدة 10-15 دقيقة. لا تستخدم الثلج مباشرةً على الجلد. غطِ الحرق بضمادة غير لاصقة.',
        'كسور' => 'حافظ على الطرف المصاب ثابتًا دون تحريك. استخدم جبيرة أو أي دعم صلب واربطه برفق. اطلب المساعدة الطبية فورًا.'
    ],
    'حالات طبية' => [
        'نوبة قلبية' => 'اتصل بالإسعاف فورًا. اجعل المريض يجلس ويستريح. إذا كان واعيًا، أعطه حبة أسبرين (ما لم يكن لديه حساسية).',
        'سكتة دماغية' => 'تذكر كلمة "سريع": وجه مترنح، ضعف في الذراع، صعوبة في الكلام، حان وقت الاتصال بالإسعاف. سجل وقت ظهور الأعراض.',
        'نوبة صرع' => 'أبعد الأشياء الخطرة من حول المريض. ضع شيئًا ناعمًا تحت رأس المريض. لا تضع أي شيء في فم المريض. اتصل بالإسعاف إذا استمرت النوبة أكثر من 5 دقائق.'
    ],
    'حالات طارئة' => [
        'الغرق' => 'انقِذ الشخص من الماء مع الحفاظ على سلامتك. تحقق من التنفس وابدأ الإنعاش القلبي الرئوي إذا لزم الأمر. اتصل بالإسعاف حتى لو بدا الشخص بخير.',
        'التسمم' => 'اتصل بمركز مكافحة السموم. لا تجبر الشخص على التقيؤ إلا إذا نصحك المختصون بذلك. احتفظ بعبوة المادة السامة ليراها الطاقم الطبي.',
        'لدغات ولدغات الحشرات' => 'نظف المنطقة بالماء والصابون. ضع كمادة باردة لتقليل التورم. راقب ظهور علامات الحساسية مثل صعوبة التنفس أو تورم الوجه.'
    ]
];
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>دليل الإسعافات الأولية - <?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/assets/css/style.css">
    <style>
        .emergency-card {
            transition: transform 0.2s;
            border: none;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
            height: 100%;
        }
        .emergency-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 15px rgba(0, 0, 0, 0.1);
        }
        .emergency-card .card-header {
            font-weight: bold;
            border-bottom: none;
        }
        .emergency-number {
            font-size: 1.5rem;
            font-weight: bold;
            color: #dc3545;
        }
        .first-aid-step {
            margin-bottom: 15px;
            padding-right: 15px;
            border-right: 3px solid #0d6efd;
        }
        .first-aid-step h5 {
            color: #0d6efd;
        }
        .emergency-call-btn {
            font-size: 1.1rem;
            font-weight: bold;
        }
        .emergency-section {
            margin-bottom: 40px;
        }
    </style>
</head>
<body>
    <?php include dirname(dirname(dirname(__FILE__))) . '/includes/navbar.php'; ?>

    <div class="container py-5">
        <div class="text-center mb-5">
            <h1 class="display-5 fw-bold text-primary">
                <i class="fas fa-first-aid me-2"></i> دليل الإسعافات الأولية
            </h1>
            <p class="lead text-muted">معلومات وإرشادات للتعامل مع الحالات الطارئة</p>
        </div>

        <!-- Emergency Contacts -->
        <div class="emergency-section">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="h4 fw-bold">
                    <i class="fas fa-phone-alt text-danger me-2"></i> أرقام الطوارئ
                </h2>
                <a href="sos.php" class="btn btn-outline-danger">
                    <i class="fas fa-exclamation-triangle me-1"></i> طلب مساعدة طارئة
                </a>
            </div>
            
            <div class="row g-4">
                <?php foreach ($emergencyContacts as $name => $number): ?>
                <div class="col-md-4 col-lg-3">
                    <div class="card emergency-card h-100">
                        <div class="card-body text-center p-4">
                            <div class="mb-3">
                                <i class="fas fa-phone-alt fa-2x text-danger"></i>
                            </div>
                            <h5 class="card-title fw-bold"><?php echo $name; ?></h5>
                            <div class="emergency-number mb-3"><?php echo $number; ?></div>
                            <a href="tel:<?php echo $number; ?>" class="btn btn-outline-danger w-100 emergency-call-btn">
                                <i class="fas fa-phone-alt me-1"></i> اتصل الآن
                            </a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- First Aid Guides -->
        <div class="emergency-section">
            <h2 class="h4 fw-bold mb-4">
                <i class="fas fa-book-medical text-primary me-2"></i> إرشادات الإسعافات الأولية
            </h2>
            
            <div class="accordion" id="firstAidAccordion">
                <?php $i = 0; foreach ($firstAidGuides as $category => $guides): $i++; ?>
                <div class="accordion-item mb-3 border-0 shadow-sm">
                    <h2 class="accordion-header" id="heading<?php echo $i; ?>">
                        <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse" 
                                data-bs-target="#collapse<?php echo $i; ?>" aria-expanded="false" 
                                aria-controls="collapse<?php echo $i; ?>">
                            <i class="fas fa-folder-open me-2 text-primary"></i> <?php echo $category; ?>
                        </button>
                    </h2>
                    <div id="collapse<?php echo $i; ?>" class="accordion-collapse collapse" 
                         aria-labelledby="heading<?php echo $i; ?>" data-bs-parent="#firstAidAccordion">
                        <div class="accordion-body">
                            <div class="row g-4">
                                <?php foreach ($guides as $title => $description): ?>
                                <div class="col-md-6">
                                    <div class="first-aid-step">
                                        <h5 class="fw-bold"><?php echo $title; ?></h5>
                                        <p class="text-muted"><?php echo $description; ?></p>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Emergency Tips -->
        <div class="emergency-section">
            <h2 class="h4 fw-bold mb-4">
                <i class="fas fa-lightbulb text-warning me-2"></i> نصائح مهمة في حالات الطوارئ
            </h2>
            
            <div class="row g-4">
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body">
                            <div class="d-flex align-items-center mb-3">
                                <div class="bg-primary bg-opacity-10 p-2 rounded-circle me-3">
                                    <i class="fas fa-1 text-primary"></i>
                                </div>
                                <h5 class="mb-0">حافظ على هدوئك</h5>
                            </div>
                            <p class="text-muted mb-0">
                                التنفس بعمق وحاول أن تبقى هادئًا. سيساعدك ذلك على التفكير بوضوح واتخاذ القرارات الصحيحة.
                            </p>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body">
                            <div class="d-flex align-items-center mb-3">
                                <div class="bg-primary bg-opacity-10 p-2 rounded-circle me-3">
                                    <i class="fas fa-2 text-primary"></i>
                                </div>
                                <h5 class="mb-0">اطلب المساعدة</h5>
                            </div>
                            <p class="text-muted mb-0">
                                اتصل برقم الطوارئ المحلي فورًا. قدم معلومات دقيقة عن الموقع وطبيعة الحالة.
                            </p>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body">
                            <div class="d-flex align-items-center mb-3">
                                <div class="bg-primary bg-opacity-10 p-2 rounded-circle me-3">
                                    <i class="fas fa-3 text-primary"></i>
                                </div>
                                <h5 class="mb-0">لا تعرض نفسك للخطر</h5>
                            </div>
                            <p class="text-muted mb-0">
                                تأكد من أنك في مكان آمن قبل تقديم المساعدة. لا تعرض نفسك للخطر في محاولة لمساعدة الآخرين.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Emergency Kit Section -->
        <div class="emergency-section">
            <h2 class="h4 fw-bold mb-4">
                <i class="fas fa-first-aid text-danger me-2"></i> محتويات حقيبة الإسعافات الأولية
            </h2>
            
            <div class="alert alert-info">
                <i class="fas fa-info-circle me-2"></i> تأكد من وجود هذه الأدوات الأساسية في حقيبة الإسعافات الأولية في منزلك وسيارتك.
            </div>
            
            <div class="row g-4">
                <div class="col-md-6">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-header bg-light">
                            <h5 class="mb-0">مواد أساسية</h5>
                        </div>
                        <div class="card-body">
                            <ul class="list-group list-group-flush">
                                <li class="list-group-item border-0">
                                    <i class="fas fa-check-circle text-success me-2"></i> ضمادات لاصقة بمقاسات مختلفة
                                </li>
                                <li class="list-group-item border-0">
                                    <i class="fas fa-check-circle text-success me-2"></i> شاش وقطن طبي
                                </li>
                                <li class="list-group-item border-0">
                                    <i class="fas fa-check-circle text-success me-2"></i> لاصق طبي
                                </li>
                                <li class="list-group-item border-0">
                                    <i class="fas fa-check-circle text-success me-2"></i> مقص وملقاط
                                </li>
                                <li class="list-group-item border-0">
                                    <i class="fas fa-check-circle text-success me-2"></i> قفازات طبية معقمة
                                </li>
                                <li class="list-group-item border-0">
                                    <i class="fas fa-check-circle text-success me-2"></i> ميزان حرارة
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-header bg-light">
                            <h5 class="mb-0">أدوية أساسية</h5>
                        </div>
                        <div class="card-body">
                            <ul class="list-group list-group-flush">
                                <li class="list-group-item border-0">
                                    <i class="fas fa-check-circle text-success me-2"></i> مسكنات الألم (مثل الباراسيتامول)
                                </li>
                                <li class="list-group-item border-0">
                                    <i class="fas fa-check-circle text-success me-2"></i> كريم للحروق
                                </li>
                                <li class="list-group-item border-0">
                                    <i class="fas fa-check-circle text-success me-2"></i> مرهم مضاد حيوي
                                </li>
                                <li class="list-group-item border-0">
                                    <i class="fas fa-check-circle text-success me-2"></i> مضاد للحساسية
                                </li>
                                <li class="list-group-item border-0">
                                    <i class="fas fa-check-circle text-success me-2"></i> أقراص لعلاج الإسهال
                                </li>
                                <li class="list-group-item border-0">
                                    <i class="fas fa-check-circle text-success me-2"></i> محلول معالجة الجفاف
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-light py-4 mt-5">
        <div class="container text-center">
            <p class="mb-0 text-muted">
                &copy; <?php echo date('Y'); ?> <?php echo SITE_NAME; ?>. جميع الحقوق محفوظة
            </p>
        </div>
    </footer>

    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
