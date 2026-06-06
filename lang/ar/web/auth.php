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
        'description' => 'لتفعيل هذا الحساب والاستمرار في استخدامه، يرجى إدخال رمز التحقق المكوّن من 6 أرقام الذي تم إرساله إلى <span class="fw-bold">:email</span>.',
        'not_received' => 'في حال لم تستلم الرمز!',
        'expire_note' => 'يرجى العلم أن هذا الرمز صالح لمدة 30 دقيقة فقط.',
        'submit_btn' => 'تأكيد'
    ],

    'reset-password-email-form' => [
        'title' => 'يرجى إدخال عنوان بريدك الإلكتروني حتى نتمكن من مساعدتك.',
        'email_label' => 'البريد الإلكتروني',
        'email_placeholder' => 'ادخل بريدك الإلكتروني',
        'email_hint' => 'لن نشارك بريدك الإلكتروني مع أي جهة أخرى.',
        'submit_btn' => 'إرسال'
    ],

    'reset-password-form' => [
        'title' => 'إنشاء كلمة مرور جديدة',
        'password_label' => 'كلمة المرور الجديدة',
        'confirm_password_label' => 'تأكيد كلمة المرور الجديدة',
        'password_placeholder'          => 'أدخل كلمة المرور',
        'confirm_password_placeholder'  => 'تأكيد كلمة المرور',
        'submit_btn' => 'تأكيد'
    ],

    'password-reset' => [
        'title' => 'إعادة تعيين كلمة المرور',
        'description' => 'للمتابعة، يرجى إدخال رمز التحقق المكوّن من 6 أرقام الذي تم إرساله إلى <span class="fw-bold">:email</span>.',
        'not_received' => 'لم يصلك الرمز؟',
        'note' => 'يرجى ملاحظة أن رمز التحقق صالح لمدة 30 دقيقة فقط.',
        'submit_btn' => 'تأكيد'
    ],

    'signin' => [
        'sign_in_title'        => 'تسجيل الدخول',
        'sign_in_desc'         => 'قم بتسجيل الدخول إلى حسابك للوصول إلى لوحة التحكم، والإعدادات، وتجربتك المخصصة.',
        'sign_in_heading'      => 'تسجيل الدخول إلى حسابك',
        'email_address'        => 'البريد الإلكتروني',
        'email_placeholder'    => 'البريد الإلكتروني',
        'password'             => 'كلمة المرور',
        'password_placeholder' => 'ادخل كلمه المرور',
        'keep_signed_in'       => 'تذكرني',
        'forgot_password'      => 'هل نسيت كلمة المرور؟',
        'sign_in_btn'          => 'تسجيل الدخول',
        'no_account'           => 'ليس لديك حساب؟',
        'sign_up_link'         => 'إنشاء حساب',
        'social_sign_in'       => 'سجل دخولك باستخدام شبكات التواصل الاجتماعي للوصول السريع',
        'facebook_sign_in'     => 'المتابعة باستخدام فيسبوك',
        'google_sign_in'       => 'المتابعة باستخدام جوجل',
        'web-limit'            => 'عدد كبير من محاولات تسجيل الدخول. يرجى المحاولة مجددًا بعد 10 دقائق.'
    ],

    'signup' => [
        'sign_up_title'                 => 'إنشاء حساب جديد',
        'sign_up_desc'                  => 'انضم إلينا اليوم! سجل للحصول على حساب جديد لاستكشاف ميزاتنا والبدء.',
        'sign_up_heading'               => 'إنشاء حساب للبدء',
        'first_name'                    => 'الاسم الأول',
        'first_name_placeholder'        => 'اسمك الأول',
        'last_name'                     => 'الاسم الأخير (أختياري)',
        'last_name_placeholder'         => 'اسمك الأخير',
        'email_help'                    => 'لن نقوم بمشاركة بريدك الإلكتروني مع أي جهة أخرى.',
        'email_address'                 => 'البريد الالكتروني',
        'email_placeholder'             => 'ادخل بريدك الالكتروني',
        'password'                      => 'كلمة المرور',
        'password_placeholder'          => 'أدخل كلمة المرور',
        'confirm_password_placeholder'  => 'تأكيد كلمة المرور',
        'confirm_password'              => 'تأكيد كلمة المرور',
        'remember_me'                   => 'تذكرني',
        'sign_up_btn'                   => 'إنشاء حساب',
        'have_account'                  => 'لديك حساب بالفعل؟',
        'sign_in_link'                  => 'تسجيل الدخول',
        'social_sign_up'                => 'سجل حسابك باستخدام شبكات التواصل الاجتماعي للوصول السريع',
        'facebook_sign_up'              => 'المتابعة باستخدام فيسبوك',
        'google_sign_up'                => 'المتابعة باستخدام جوجل',
    ],

    'comments' => [
        'comment-auth' => 'يجب تسجيل الدخول لإضافة تعليق.',
        'regex' => 'يجب أن يحتوي التعليق على نص، ولا يُسمح بالأرقام فقط.',
        'user-verified' => 'يرجى توثيق بريدك الإلكتروني أولًا حتى تتمكن من نشر تعليق.'
    ]
];