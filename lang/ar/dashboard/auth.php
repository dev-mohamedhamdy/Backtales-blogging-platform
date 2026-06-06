<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Authentication Language Lines
    |--------------------------------------------------------------------------
    |
    | The following language lines are used during authentication for various
    | messages that we need to display to the user. You are free to modify
    | these language lines according to your application's requirements.
    |
    */

    'failed' => 'بيانات الدخول غير مطابقة لسجلاتنا.',
    'password' => 'كلمة المرور المدخلة غير صحيحة.',
    'throttle' => 'عدد محاولات تسجيل الدخول كبير جدًا. يرجى المحاولة مرة أخرى بعد :seconds ثانية.',
    'code_incorrect' => 'رمز التحقق الذي أدخلته غير صحيح.',
    'code_expired' => 'انتهت صلاحية رمز التحقق. يرجى طلب رمز جديد.',


    'email-verification' => [
        'title' => 'تأكيد عنوان البريد الإلكتروني',
        'description' => 'لإكمال تسجيلك، أدخل رمز التحقق المكوّن من 6 أرقام الذي تم إرساله إلى <span class="fw-bold">:email</span>.',
        'not_received' => 'في حال لم تستلم الرمز!',
        'expire_note' => 'يرجى العلم أن هذا الرمز صالح لمدة 15 دقيقة فقط.'
    ],

    'reset-password-email-form' => [
        'title' => 'أدخل بريدك الإلكتروني لإعادة تعيين كلمة المرور',
        'email_label' => 'البريد الإلكتروني',
        'email_placeholder' => 'البريد الإلكتروني',
        'email_hint' => 'لن نشارك بريدك الإلكتروني مع أي جهة أخرى.'
    ],

    'reset-password-form' => [
        'title' => 'إنشاء كلمة مرور جديدة',
        'password_label' => 'كلمة المرور',
        'confirm_password_label' => 'تأكيد كلمة المرور',
        'password_placeholder' => '*********'
    ],

    'password-reset' => [
        'title' => 'التحقق من إعادة تعيين كلمة المرور',
        'description' => 'لإعادة تعيين كلمة المرور، أدخل رمز التحقق المكوّن من 6 أرقام الذي أرسلناه إلى <span class="fw-bold">:email</span>.',
        'not_received' => 'في حال لم تستلم الرمز!',
        'note' => 'يرجى العلم أن هذا الرمز صالح لمدة 15 دقيقة فقط.'
    ],

    'signin' => [
        'title' => 'تسجيل الدخول إلى لوحة التحكم',
        'email_label' => 'البريد الإلكتروني',
        'email_placeholder' => 'البريد الإلكتروني',
        'password_label' => 'كلمة المرور',
        'password_placeholder' => '*********',
        'remember_me' => 'تذكرني',
        'no_account' => 'ليس لديك حساب؟ <a href=":url"><u>إنشاء حساب</u></a>',
        'dashboard-limit' => 'محاولات تسجيل دخول كثيرة. تم تعليق الوصول للوحة التحكم لمدة 20 دقيقة.'
    ],

    'signup' => [
        'title' => 'إنشاء حساب لإدارة النظام',
        'first_name_label' => 'الاسم الأول',
        'first_name_placeholder' => 'الاسم الأول',
        'last_name_label' => 'اسم العائلة',
        'last_name_placeholder' => 'اسم العائلة',
        'email_label' => 'البريد الإلكتروني',
        'email_placeholder' => 'البريد الإلكتروني',
        'email_help' => 'لن نشارك بريدك الإلكتروني مع أي جهة أخرى.',
        'password_label' => 'كلمة المرور',
        'confirm_password_label' => 'تأكيد كلمة المرور',
        'password_placeholder' => '*********',
        'remember_me' => 'تذكرني',
        'have_account' => 'لديك حساب بالفعل؟ <a href=":url"><u>تسجيل الدخول</u></a>'
    ]
];