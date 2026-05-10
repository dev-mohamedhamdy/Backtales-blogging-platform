<?php 

/*
|--------------------------------------------------------------------------
| Post Management Language Lines
|--------------------------------------------------------------------------
|
| The following language lines are used for creating, updating, listing,
| and viewing posts in the dashboard. They include labels, placeholders,
| action messages, statuses, and roles for administrators managing posts.
| These lines are designed to work for both English and Arabic versions.
|
*/

return [
    'create-post' => [
        'create_post_title' => 'إنشاء مقال',
        'english' => 'الإنجليزية',
        'arabic' => 'العربية',
        'post_name' => 'عنوان المقال باللغة الإنجليزية',
        'post_name_ar' => 'عنوان المقال باللغة العربية',
        'short_description' => 'وصف مختصر باللغة الإنجليزية',
        'short_description_ar' => 'وصف مختصر باللغة العربية',
        'add_description' => 'إضافة وصف',
        'add_description_ar' => 'إضافة وصف',
        'post_body' => 'محتوى المقال',
        'add_blog_image' => 'إضافة صورة للمقال',
        'note_image' => 'ملاحظة: يُسمح فقط بصيغ JPG وJPEG وPNG. الأبعاد المقترحة هي 600×450 بكسل. سيتم قص الصور الأكبر إلى نسبة 2:3 لتناسب الصور المصغّرة والمعاينات.',
        'tags' => 'الوسوم',
        'delete' => 'حذف',
        'type_and_enter' => 'اكتب ثم اضغط Enter',
        'tags_note' => 'الحد الأقصى 14 كلمة مفتاحية. يجب أن تكون جميع الكلمات بحروف صغيرة ومفصولة بفواصل.',
        'category' => 'التصنيف',
        'publish_directly' => 'نشر المقال مباشرة على المدونة',
        'view_in_header' => 'عرض المقال في السلايدر أعلى الصفحة'
    ],

    'post-list' => [
        'post_list' => 'قائمة المقالات',
        'search' => 'بحث',
        'sort_by' => 'ترتيب حسب',
        'newest' => 'الأحدث',
        'oldest' => 'الأقدم',
        'post_name' => 'عنوان المقال',
        'author_name' => 'اسم الكاتب',
        'published_date' => 'تاريخ النشر',
        'category' => 'التصنيف',
        'status' => 'الحالة',
        'action' => 'الإجراء',
        'post-status' => [
            'live' => 'منشور',
            'draft' => 'مسودة',
        ],
        'edit' => 'تعديل',
        'delete' => 'حذف',
        'delete_header' => 'حذف المقال',
        'delete_message' => 'هل أنت متأكد من قرار حذف المقال بعنوان',
        'no_posts' => 'لا توجد مقالات هنا.'
    ],

    'post-single' => [
        'views' => 'المشاهدات',
        'comments_title' => ':count تعليق',
        'comments_report' => 'إبلاغ',
        'comments_delete_ban' => 'حظر',
        'share_title' => 'مشاركة هذا المقال',
        'admin-roles' => [
            'owner' => 'المالك',
            'admin' => 'المدير',
            'writer' => 'الكاتب',
            'request' => 'طلب',
            'owner-title' => ' لمدونة Back Tales',
            'admin-writer-title' => ' في مدونة Back Tales',
            'request-title' => ' قيد المراجعة'
        ],
        'comments'        => 'تعليقات',
        'be_the_first'    => 'كن أول من يعلق على هذا المنشور',
        'no_comments_yet' => 'لا توجد تعليقات حتى الآن. شاركنا رأيك وابدأ النقاش',
    ],

    'update-post' => [
        'edit_post' => 'تعديل مقال',
        'create_post' => 'إنشاء مقال',
        'english' => 'الإنجليزية',
        'arabic' => 'العربية',
        'post_name' => 'عنوان المقال باللغة الإنجليزية',
        'post_name_ar' => 'عنوان المقال باللغة العربية',
        'short_description' => 'وصف مختصر باللغة الإنجليزية',
        'short_description_ar' => 'وصف مختصر باللغة العربية',
        'add_description' => 'إضافة وصف',
        'post_body' => 'محتوى المقال',
        'edit_image' => 'تعديل صورة المقال',
        'image_alt' => 'صورة المقال',
        'note' => 'ملاحظة',
        'image_note' => 'يُسمح فقط بـ :formats. الأبعاد المقترحة هي :width × :height. سيتم قص الصور الأكبر إلى نسبة :ratio لتناسب الصور المصغّرة والمعاينات.',
        'tags_label' => 'الوسوم',
        'tags_placeholder' => 'اكتب ثم اضغط Enter',
        'delete_tag' => 'حذف',
        'tags_note' => 'الحد الأقصى 14 كلمة مفتاحية. يجب أن تكون جميع الكلمات بحروف صغيرة ومفصولة بفواصل.',
        'category_label' => 'التصنيف',
        'status_label' => 'المقال مباشرة على المدونة',
        'show_in_header_label' => 'عرض المقال في السلايدر أعلى الصفحة',
    ]
];
