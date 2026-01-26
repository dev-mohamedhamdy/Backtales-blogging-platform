<?php

/*
|--------------------------------------------------------------------------
| Admin, Category, Post & Settings Notification Language Lines
|--------------------------------------------------------------------------
|
| The following language lines are used to provide feedback messages
| throughout the dashboard. They include notifications for CRUD actions
| on admins, categories, posts, and page settings (about, contact, home, web).
| Customize these messages to better match your application's UI and tone.
|
*/

return [
    'create-admin' => [
        'creation_failed_title' => 'فشل إنشاء المسؤول',
        'creation_failed_message' => 'تعذر إنشاء حساب المسؤول. يرجى المحاولة مرة أخرى.',
        'created_title' => 'تم إنشاء المسؤول',
        'created_message' => 'تم إنشاء حساب المسؤول بنجاح.'
    ],

    'update-admin' => [
        'access_denied_title' => 'تم رفض الوصول',
        'access_denied_message' => 'غير مصرح لك بتعديل هذا المسؤول.',
        'permission_denied_title' => 'تم رفض الإذن',
        'permission_denied_message' => 'يمكن للمالك فقط تحديث بيانات المسؤول الحساسة.',
        'action_blocked_title' => 'تم حظر الإجراء',
        'action_blocked_message' => 'لا يمكن للمالك تعديل دوره الخاص. يمكنك تعيين الملكية لمسؤول آخر بدلاً من ذلك.',
        'updated_title' => 'تم تحديث المسؤول',
        'updated_message' => 'تم تحديث حساب المسؤول بنجاح.',
        'update_failed_title' => 'فشل التحديث',
        'update_failed_message' => 'تعذر تحديث حساب المسؤول. يرجى المحاولة مرة أخرى.' 
    ],

    'delete-admin' => [
        'permission_denied_title' => 'تم رفض الإذن',
        'permission_denied_message' => 'يمكن للمالك فقط حذف مسؤول.',
        'not_found_title' => 'المسؤول غير موجود',
        'not_found_message' => 'المسؤول المحدد غير موجود.',
        'action_blocked_title' => 'تم حظر الإجراء',
        'action_blocked_message' => 'لا يمكنك حذف حساب المالك.',
        'deleted_title' => 'تم حذف المسؤول',
        'deleted_message' => 'تم حذف حساب المسؤول بنجاح.'
    ],

    'admin-management' => [
        'permission_denied_title' => 'تم رفض الصلاحية',
        'permission_denied_message' => 'فقط المالك يمكنه تحديث حالة الأدمن.',
        'not_found_title' => 'الأدمن غير موجود',
        'not_found_message' => 'الأدمن الذي تحاول إدارته غير موجود.',
        'request_approved_title' => 'تمت الموافقة على الطلب',
        'request_approved_message' => 'تمت الموافقة على طلب الأدمن وتم تعيين دوره ككاتب.',
        'admin_deleted_title' => 'تم حذف الأدمن',
        'admin_deleted_message' => 'تم رفض طلب الأدمن وتم حذف الأدمن.'
    ],

    'admin-profile' => [
        'updated_title' => 'تم تحديث الملف الشخصي',
        'updated_message' => 'تم تحديث ملفك الشخصي بنجاح.',
        'update_failed_title' => 'فشل التحديث',
        'update_failed_message' => 'حدث خطأ أثناء تحديث ملفك الشخصي. يرجى المحاولة لاحقًا.',
        'info_updated_title' => 'تم تحديث المعلومات',
        'info_updated_message' => 'تم تحديث معلوماتك الشخصية بنجاح.',
        'info_update_failed_message' => 'تعذر تحديث معلوماتك الشخصية. يرجى المحاولة لاحقًا.',
        'social_updated_title' => 'تم تحديث روابط التواصل الاجتماعي',
        'social_updated_message' => 'تم تحديث روابط حساباتك على وسائل التواصل الاجتماعي بنجاح.',
        'social_update_failed_message' => 'تعذر تحديث روابط وسائل التواصل الاجتماعي. يرجى المحاولة لاحقًا.',
        'password_updated_title' => 'تم تحديث كلمة المرور',
        'password_updated_message' => 'تم تحديث كلمة المرور بنجاح.',
        'operation_failed_title' => 'فشلت العملية',
        'operation_failed_message' => 'حدث خطأ أثناء معالجة طلبك. يرجى المحاولة مرة أخرى.'
    ],

    'create-category' => [
        'created_title' => 'تم إنشاء التصنيف',
        'created_message' => 'تم إنشاء التصنيف بنجاح.',
        'creation_failed_title' => 'فشل الإنشاء',
        'creation_failed_message' => 'تعذر إنشاء التصنيف. يرجى المحاولة مرة أخرى.'
    ],

    'update-category' => [
        'updated_title' => 'تم تحديث التصنيف',
        'updated_message' => 'تم تحديث التصنيف بنجاح.',
        'update_failed_title' => 'فشل التحديث',
        'update_failed_message' => 'تعذر تحديث التصنيف. يرجى المحاولة مرة أخرى.',
        'default_other_name_message' => 'لا يمكنك تعديل اسم التصنيف الافتراضي "other".'
    ],

    'delete-category' => [
        'deleted_title' => 'تم حذف التصنيف',
        'deleted_message' => 'تم حذف التصنيف بنجاح.',
        'action_blocked_title' => 'تم حظر الإجراء',
        'action_blocked_message' => 'لا يمكنك حذف هذا التصنيف.'   
    ],

    'create-post' => [
        'created_title' => 'تم إنشاء المقال',
        'created_message' => 'تم إنشاء المقال بنجاح.',
        'creation_failed_title' => 'فشل الإنشاء',
        'creation_failed_message' => 'تعذر إنشاء المقال. يرجى المحاولة مرة أخرى.'
    ],

    'update-post' => [
        'updated_title' => 'تم تحديث المقال',
        'updated_message' => 'تم تحديث المقال بنجاح.',
        'update_failed_title' => 'فشل التحديث',
        'update_failed_message' => 'تعذر تحديث المقال.'
    ],

    'delete-post' => [
        'deleted_title' => 'تم حذف المقال',
        'deleted_message' => 'تم حذف المقال بنجاح.'
    ],

    'about-setting' => [
        'settings_updated_title' => 'تم تحديث الإعدادات',
        'settings_updated_message' => 'تم تحديث إعدادات صفحة "من نحن" بنجاح.',
        'update_failed_title' => 'فشل التحديث',
        'update_failed_message' => 'فشل تحديث إعدادات صفحة "من نحن". يرجى المحاولة مرة أخرى.'
    ],

    'contact-setting' => [
        'settings_updated_title' => 'تم تحديث الإعدادات',
        'settings_updated_message' => 'تم تحديث إعدادات صفحة "اتصل بنا" بنجاح.',
        'update_failed_title' => 'فشل التحديث',
        'update_failed_message' => 'فشل تحديث إعدادات صفحة "اتصل بنا". يرجى المحاولة مرة أخرى.'
    ],

    'home-setting' => [
        'settings_updated_title' => 'تم تحديث الإعدادات',
        'settings_updated_message' => 'تم تحديث إعدادات الصفحة الرئيسية بنجاح.',
        'update_failed_title' => 'فشل التحديث',
        'update_failed_message' => 'فشل تحديث إعدادات الصفحة الرئيسية. يرجى المحاولة مرة أخرى.'
    ],

    'web-setting' => [
        'settings_updated_title' => 'تم تحديث الإعدادات',
        'settings_updated_message' => 'تم تحديث إعدادات الموقع بنجاح.',
        'update_failed_title' => 'فشل التحديث',
        'update_failed_message' => 'فشل تحديث إعدادات الموقع. يرجى المحاولة مرة أخرى.'
    ]
];
