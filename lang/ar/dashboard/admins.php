<?php

/*
|--------------------------------------------------------------------------
| Admin Language Lines
|--------------------------------------------------------------------------
|
| The following language lines are used across the dashboard for admin
| management, profiles, requests, and settings. They are organized by
| sections such as roles, general info, profile details, requests, and
| forms to provide consistent text throughout the admin interface.
|
*/

return [
    'admin-roles' => [
        'owner' => 'مالك',
        'admin' => 'مشرف',
        'writer' => 'كاتب',
        'request' => 'طلب',
        'owner-title' => ' لمدونة Back Tales',
        'admin-writer-title' => ' في مدونة Back Tales',
        'request-title' => ' قيد المراجعة'
    ],

    'admin-general' => [
        'by' => 'بواسطة ',
        'admin' => 'المسؤول',
        'email' => 'البريد الإلكتروني',
        'action' => 'الإجراء'
    ],

    'admin-details' => [
        'follow' => ' متابعة',
        'posts' => ' مقالات',
        'full-name' => 'الاسم الكامل:',
        'email-id' => 'البريد الإلكتروني:',
        'state' => 'الحالة:',
        'date' => 'تاريخ الانضمام:',
        'description' => 'الوصف:',
        'popular-blog' => 'أكثر المنشورات رواجًا هذا الشهر',
        'views' => ' مشاهدة',
        'recent-comments' => 'أحدث التعليقات',
        'monthly-earning' => 'تحليلات الأرباح الشهرية',
        'post_views' => 'مشاهدات المنشورات'
    ],

    'admin-list' => [
        'title' => 'قائمة المسؤولين',
        'search_placeholder' => 'بحث',
        'search_aria' => 'بحث',
        'join_date' => 'تاريخ الانضمام',
        'role' => 'الدور',
        'status' => 'الحالة',
        'active' => 'نشط',
        'suspended' => 'موقوف', 
        'edit' => 'تعديل', 
        'delete' => 'حذف', 
        'no_admin_found' => 'لا يوجد مسؤول بهذه البيانات.',
        'delete_message' => 'هل أنت متأكد أنك تريد حذف المسؤول',
        'delete_header' => 'حذف مسؤول',
        'delete_btn' => 'حذف'
    ],

    'admin-loading-request' => [
        'title' => 'تم استلام طلبك',
        'content' => 'سيقوم المالك بمراجعة طلبك في أقرب وقت ممكن. نتمنى لك يوماً سعيداً.'
    ],

    'admin-profile-settings' => [
        'profile_title' => 'الملف الشخصي',
        'profile_picture' => 'صورة الملف الشخصي',
        'avatar_alt' => 'الصورة الرمزية',
        'delete_avatar' => 'حذف',
        'full_name' => 'الاسم الكامل',
        'first_name' => 'الاسم الأول',
        'last_name' => 'اسم العائلة',
        'description' => 'الوصف',
        'description_hint' => 'وصف مختصر لملفك الشخصي.',
        'gender' => 'النوع',
        'male' => 'ذكر',
        'female' => 'أنثى',
        'personal_info_title' => 'المعلومات الشخصية',
        'email' => 'البريد الإلكتروني',
        'address' => 'العنوان',
        'state' => 'الحالة',
        'social_links_title' => 'روابط التواصل الاجتماعي',
        'facebook' => 'فيسبوك',
        'linkedin' => 'لينكدإن',
        'twitter' => 'تويتر',
        'update_password_title' => 'تحديث كلمة المرور',
        'current_password' => 'كلمة المرور الحالية',
        'current_password_placeholder' => 'كلمة المرور الحالية',
        'new_password' => 'كلمة المرور الجديدة',
        'new_password_placeholder' => 'كلمة المرور الجديدة',
        'confirm_password' => 'تأكيد كلمة المرور الجديدة',
        'confirm_password_placeholder' => 'تأكيد كلمة المرور',
        'notifications_title' => 'الإشعارات',
        'notifications_description' => 'اختر نوع الإشعارات التي ترغب في استلامها',
        'daily_activity' => 'ملخص النشاط اليومي',
        'weekly_report' => 'تقرير أسبوعي',
        'password_change_alert' => 'تنبيه تغيير كلمة المرور',
        'failed_login_attempts' => 'محاولات تسجيل الدخول الفاشلة',
        'login_alert' => 'تنبيه تسجيل الدخول',
        'account_created' => 'تم إنشاء هذا الحساب في :date',
        'settings_title' => 'الإعدادات',
        'settings_description' => 'اختر نوع الإعدادات التي ترغب في تفعيلها',
        'show_email' => 'عرض البريد الإلكتروني في الملف الشخصي',
        'show_followers_count' => 'عرض عدد المتابعين في الملف الشخصي',
        'show_articles_count' => 'عرض عدد المقالات التي قمت بكتابتها'
    ],

    'admin-profile' => [
        'latest_from' => 'أحدث المقالات من'
    ],

    'admin-requests' => [
        'title' => 'طلبات المسؤولين',
        'search_placeholder' => 'بحث',
        'search_aria' => 'بحث',
        'apply_date' => 'تاريخ التقديم',
        'accept_message' => 'هل أنت متأكد من اضافة هذا المسؤول',
        'accept_header' => 'قبول المسؤول',
        'reject_message' => 'هل أنت متأكد من رفض هذا المسؤول',
        'reject_header' => 'رفض المسؤول',
        'no_admin' => 'لا توجد طلبات إدارية حتى الآن'
    ],

    'admin-suspended' => [
        'title' => 'تم إيقاف حسابك',
        'content' => 'تم إيقاف حسابك بواسطة المالك. لا يمكنك تنفيذ أي أنشطة في الوقت الحالي. يمكنك التواصل مع المالك لإعادة تفعيل حسابك.'
    ],

    'admin-verify-owner' => [
        'title' => 'التحقق من صلاحيات المالك',
        'description' => 'للتحقق من أن الطلب صادر من المالك، يرجى إدخال كلمة المرور.',
        'password_label' => 'كلمة المرور',
        'password_placeholder' => '*********'
    ],

    'create-admin' => [
        'title' => 'تسجيل مسؤول جديد'
    ],

    'update-admin' => [
        'title' => 'إدارة المسؤول',
        'ownership_alert' => 'أنت على وشك فقدان ملكيتك لهذا الموقع ومنح دور المالك إلى :name.'
    ],

    'admin-form' => [
        'first_name' => 'الاسم الأول',
        'first_name_placeholder' => 'الاسم الأول',
        'last_name' => 'اسم العائلة',
        'last_name_placeholder' => 'اسم العائلة',
        'email' => 'البريد الإلكتروني',
        'email_placeholder' => 'example@gmail.com',
        'password' => 'كلمة المرور',
        'password_placeholder' => '*********',
        'confirm_password' => 'تأكيد كلمة المرور',
        'confirm_password_placeholder' => '*********',
        'role' => 'الدور',
        'gender' => 'النوع',
        'gender_male' => 'ذكر',
        'gender_female' => 'أنثى',
        'show_in_team' => 'عرضه كجزء من الفريق'
    ]
];
?>
